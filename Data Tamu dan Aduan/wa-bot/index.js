const { Client, LocalAuth } = require('whatsapp-web.js');
const qrcodeLib = require('qrcode');
const express = require('express');
const axios = require('axios');
const fs = require('fs');
const path = require('path');

const app = express();
app.use(express.json());

// In-Memory Terminal Log Buffer
const MAX_LOGS = 250;
const terminalLogs = [];

function addTerminalLog(type, message) {
    const timestamp = new Date().toLocaleTimeString('id-ID', { hour12: false });
    const logItem = {
        id: Date.now() + '_' + Math.random().toString(36).substr(2, 4),
        time: timestamp,
        type: type, // 'info', 'success', 'error', 'warn', 'cmd'
        message: typeof message === 'string' ? message : JSON.stringify(message)
    };
    terminalLogs.push(logItem);
    if (terminalLogs.length > MAX_LOGS) {
        terminalLogs.shift();
    }
    return logItem;
}

// Hook console log methods to capture real-time terminal output
const origLog = console.log;
const origError = console.error;
const origWarn = console.warn;

console.log = (...args) => {
    origLog(...args);
    const msg = args.map(a => (typeof a === 'object' ? JSON.stringify(a) : a)).join(' ');
    let type = 'info';
    if (msg.includes('berhasil') || msg.includes('ready') || msg.includes('connected') || msg.includes('SUCCESS') || msg.includes('siap')) {
        type = 'success';
    }
    addTerminalLog(type, msg);
};

console.error = (...args) => {
    origError(...args);
    const msg = args.map(a => (typeof a === 'object' ? JSON.stringify(a) : a)).join(' ');
    addTerminalLog('error', msg);
};

console.warn = (...args) => {
    origWarn(...args);
    const msg = args.map(a => (typeof a === 'object' ? JSON.stringify(a) : a)).join(' ');
    addTerminalLog('warn', msg);
};

let rawWebhookUrl = process.env.LARAVEL_WEBHOOK_URL || 'http://localhost:8000/api/wa-webhook';
rawWebhookUrl = rawWebhookUrl.trim().replace(/^['"]|['"]$/g, '');
if (!rawWebhookUrl.startsWith('http://') && !rawWebhookUrl.startsWith('https://')) {
    rawWebhookUrl = 'https://' + rawWebhookUrl;
}
const LARAVEL_WEBHOOK_URL = rawWebhookUrl;
const BOT_PORT = process.env.PORT || 3000;

// State Management Global
let botStatus = 'initializing'; // initializing, waiting_for_qr, connected, disconnected
let qrCodeBase64 = null;
let isRestarting = false;
let client = null;

// Helper untuk membersihkan folder sesi auth ketika logout / terputus
function cleanAuthFolder() {
    try {
        const authPath = path.join(__dirname, '.wwebjs_auth');
        if (fs.existsSync(authPath)) {
            fs.rmSync(authPath, { recursive: true, force: true });
            console.log('[AUTH CLEANUP] Sesi .wwebjs_auth berhasil dibersihkan.');
        }
        const cachePath = path.join(__dirname, '.wwebjs_cache');
        if (fs.existsSync(cachePath)) {
            fs.rmSync(cachePath, { recursive: true, force: true });
            console.log('[CACHE CLEANUP] Cache .wwebjs_cache berhasil dibersihkan.');
        }
    } catch (err) {
        console.error('[AUTH CLEANUP ERROR] Gagal menghapus folder sesi:', err.message);
    }
}

function createClient() {
    isRestarting = false;
    botStatus = 'initializing';
    qrCodeBase64 = null;

    const newClient = new Client({
        authStrategy: new LocalAuth(),
        puppeteer: {

            executablePath: process.env.PUPPETEER_EXECUTABLE_PATH || undefined,
            args: [
                '--no-sandbox', 
                '--disable-setuid-sandbox',
                '--disable-dev-shm-usage',
                '--disable-accelerated-2d-canvas',
                '--disable-gpu',
                '--no-first-run',
                '--no-default-browser-check',
                '--disable-extensions',
                '--user-agent=Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36'
            ],
        }
    });

    newClient.on('qr', async (qr) => {
        console.log('[QR] Menunggu scan QR code dari user...');
        botStatus = 'waiting_for_qr';
        
        try {
            qrCodeBase64 = await qrcodeLib.toDataURL(qr);
        } catch (err) {
            console.error('[QR ERROR] Gagal generate gambar QR:', err.message);
        }
    });

    newClient.on('authenticated', () => {
        console.log('[WHATSAPP] QR Code berhasil discan! Sedang menyinkronkan sesi...');
        botStatus = 'authenticated';
        qrCodeBase64 = null;

        // Auto-check connection state after auth jika event ready terlambat
        let checkCount = 0;
        const checkInterval = setInterval(async () => {
            checkCount++;
            if (botStatus === 'connected') {
                clearInterval(checkInterval);
                return;
            }
            try {
                if (newClient.info && newClient.info.wid) {
                    console.log('[WHATSAPP] Akun terautentikasi (' + newClient.info.wid.user + ')! Bot siap digunakan.');
                    botStatus = 'connected';
                    clearInterval(checkInterval);
                    return;
                }
                const state = await newClient.getState().catch(() => null);
                if (state === 'CONNECTED') {
                    console.log('[WHATSAPP] State CONNECTED berhasil terverifikasi!');
                    botStatus = 'connected';
                    clearInterval(checkInterval);
                    return;
                }
            } catch (e) {}

            if (checkCount >= 20) {
                clearInterval(checkInterval);
            }
        }, 1500);
    });

    newClient.on('loading_screen', (percent, message) => {
        console.log(`[WHATSAPP LOADING] ${percent}% - ${message}`);
        if (percent === 100 || percent === '100') {
            setTimeout(async () => {
                try {
                    if (newClient.info && newClient.info.wid) {
                        console.log('[WHATSAPP] Client siap (' + newClient.info.wid.user + ')');
                        botStatus = 'connected';
                    } else {
                        const state = await newClient.getState().catch(() => null);
                        if (state === 'CONNECTED') {
                            botStatus = 'connected';
                        }
                    }
                } catch(e) {}
            }, 1500);
        } else {
            botStatus = 'authenticated';
        }
    });

    newClient.on('ready', () => {
        console.log('[WHATSAPP] Bot berhasil terkoneksi dan siap digunakan!');
        botStatus = 'connected';
        qrCodeBase64 = null;
    });

    newClient.on('auth_failure', async (msg) => {
        console.error('[WHATSAPP AUTH FAILURE] Autentikasi gagal (Sesi terputus/logout dari HP):', msg);
        botStatus = 'disconnected';
        qrCodeBase64 = null;

        if (isRestarting) return;
        isRestarting = true;

        console.log('[SYSTEM] Menghapus sesi lama dan membuat QR Code baru dalam 3 detik...');
        setTimeout(async () => {
            try { await newClient.destroy(); } catch (e) {}
            cleanAuthFolder();
            client = createClient();
        }, 3000);
    });

    newClient.on('disconnected', (reason) => {
        console.log('[WHATSAPP] Bot terputus! Alasan:', reason);
        botStatus = 'disconnected';
        qrCodeBase64 = null;

        if (isRestarting) return;
        isRestarting = true;

        console.log('[SYSTEM] Terputus. Membersihkan sesi & menyiapkan QR baru dalam 3 detik...');
        setTimeout(async () => {
            try { await newClient.destroy(); } catch (e) {}
            cleanAuthFolder();
            client = createClient();
        }, 3000);
    });

    newClient.on('message', msg => {
        if (msg.isGroupMsg || msg.isStatus) return; 

        const sender = msg.from;
        const text = msg.body;

        console.log(`[INCOMING] Meneruskan pesan dari ${sender} ke Webhook Laravel...`);
        // Kirim non-blocking agar antrean pesan di bot tidak tertahan
        axios.post(LARAVEL_WEBHOOK_URL, { sender, message: text })
            .catch(err => console.error('[WEBHOOK ERROR] Gagal menghubungi Laravel:', err.message));
    });

    newClient.initialize().catch(err => {
        console.error('[WHATSAPP INITIALIZE ERROR]', err.message);
        botStatus = 'disconnected';

        if (isRestarting) return;
        isRestarting = true;

        console.log('[SYSTEM] Gagal inisialisasi. Membersihkan sesi & restart dalam 3 detik...');
        setTimeout(async () => {
            try { await newClient.destroy(); } catch (e) {}
            cleanAuthFolder();
            client = createClient();
        }, 3000);
    });
    
    return newClient;
}

// ----------------------------------------------------------------------
// ENDPOINTS API
// ----------------------------------------------------------------------

// 1. Endpoint Cek Status untuk Laravel Frontend UI
app.get('/status', (req, res) => {
    res.json({
        status: botStatus,
        qr_code: qrCodeBase64
    });
});

// 2. Endpoint Restart (Menghancurkan client lama, hapus sesi, dan buat baru)
app.post('/restart', async (req, res) => {
    console.log('[RESTART] Memulai ulang WhatsApp Client & membersihkan sesi...');
    botStatus = 'initializing';
    qrCodeBase64 = null;
    
    try {
        if (client) {
            await client.destroy();
        }
    } catch (e) {
        console.error('Gagal destroy client (bisa diabaikan jika belum init)', e.message);
    }
    
    cleanAuthFolder();
    client = createClient();
    res.json({ status: true, message: 'restarting' });
});

// 3. Endpoint Kirim Notifikasi (Outbound)
app.post('/send', async (req, res) => {
    if (botStatus !== 'connected') {
        return res.status(503).json({ status: false, error: 'Bot belum terkoneksi ke WhatsApp' });
    }

    try {
        let { target, message } = req.body;
        if (!target || !message) {
            return res.status(400).json({ status: false, error: 'target dan message harus diisi' });
        }

        let targetId = target.trim();
        if (targetId.includes('@')) {
            await client.sendMessage(targetId, message);
        } else {
            let digits = targetId.replace(/[^0-9]/g, '');
            if (digits.startsWith('0')) {
                digits = '62' + digits.slice(1);
            }
            try {
                const numberDetails = await client.getNumberId(digits);
                if (numberDetails && numberDetails._serialized) {
                    targetId = numberDetails._serialized;
                } else {
                    targetId = `${digits}@c.us`;
                }
            } catch (e) {
                targetId = `${digits}@c.us`;
            }
            await client.sendMessage(targetId, message);
        }
        console.log(`[OUTBOUND] Notifikasi terkirim ke ${targetId}`);

        return res.json({ status: true, message: 'sent' });

    } catch (err) {
        console.error('[OUTBOUND ERROR]', err.message);
        return res.status(500).json({ status: false, error: err.message });
    }
});

// 4. Endpoint Request Pairing Code (Tautkan dengan Nomor Telepon)
app.post('/pairing-code', async (req, res) => {
    try {
        let { phoneNumber } = req.body;
        if (!phoneNumber) {
            return res.status(400).json({ status: false, error: 'Nomor HP harus diisi' });
        }

        // Format nomor HP ke 62...
        let cleanPhone = phoneNumber.replace(/[^0-9]/g, '');
        if (cleanPhone.startsWith('0')) {
            cleanPhone = '62' + cleanPhone.slice(1);
        }

        if (!client) {
            return res.status(503).json({ status: false, error: 'Client WhatsApp belum diinisialisasi' });
        }

        console.log(`[PAIRING] Meminta kode pairing untuk nomor: ${cleanPhone}`);
        
        if (!client.pupPage) {
            return res.status(503).json({ status: false, error: 'Browser WhatsApp belum siap. Harap tunggu sebentar.' });
        }

        const page = client.pupPage;

        // 0. Cek apakah halaman WhatsApp Web SUDAH menampilkan kode pairing aktif
        let existingCode = await page.evaluate(() => {
            const linkCodeEl = document.querySelector('[data-link-code]');
            if (linkCodeEl) {
                return linkCodeEl.getAttribute('data-link-code') || linkCodeEl.innerText;
            }
            return null;
        });

        if (existingCode) {
            let rawCodeStr = Array.isArray(existingCode) ? existingCode.join('') : String(existingCode);
            let cleanCode = rawCodeStr.replace(/[^A-Z0-9]/gi, '').toUpperCase();
            if (cleanCode.length === 8) {
                cleanCode = cleanCode.slice(0, 4) + '-' + cleanCode.slice(4);
                console.log(`[PAIRING] Menggunakan kode pairing aktif pada halaman: ${cleanCode}`);
                return res.json({ status: true, code: cleanCode, phoneNumber: cleanPhone });
            }
        }

        // Buka WhatsApp Web jika tertahan di halaman banner ("Continue to WhatsApp Web" / "Lanjutkan ke WhatsApp Web")
        await page.evaluate(() => {
            const elements = Array.from(document.querySelectorAll('span, button, a, div'));
            for (const el of elements) {
                const txt = (el.innerText || el.textContent || '').trim().toLowerCase();
                if (txt === 'continue to whatsapp web' || txt.includes('lanjutkan ke whatsapp web') || txt.includes('continue to whatsapp')) {
                    el.click();
                    break;
                }
                if (txt.includes('log in with qr') || txt.includes('masuk dengan kode qr')) {
                    el.click();
                    break;
                }
            }
        }).catch(() => {});

        await new Promise(r => setTimeout(r, 1500));

        // 1. Cari & Klik tombol "Link with phone number" / "Tautkan dengan nomor telepon" dengan retry
        let clicked = false;
        for (let attempt = 0; attempt < 8; attempt++) {
            clicked = await page.evaluate(() => {
                const banner = Array.from(document.querySelectorAll('span, button, a, div')).find(el => {
                    const txt = (el.innerText || el.textContent || '').trim().toLowerCase();
                    return txt === 'continue to whatsapp web' || txt.includes('lanjutkan ke whatsapp web');
                });
                if (banner) banner.click();

                const elements = Array.from(document.querySelectorAll('span, div[role="button"], button, a'));
                for (const el of elements) {
                    const txt = (el.innerText || el.textContent || '').trim().toLowerCase();
                    if (
                        txt.includes('link with phone') || 
                        txt.includes('tautkan dengan nomor') ||
                        txt.includes('link with phone number') ||
                        txt === 'tautkan dengan nomor telepon'
                    ) {
                        el.click();
                        return true;
                    }
                }
                return false;
            });
            if (clicked) break;
            await new Promise(r => setTimeout(r, 1500));
        }



        if (!clicked) {
            const pageText = await page.evaluate(() => document.body.innerText).catch(() => '');
            console.log('[DEBUG WA WEB PAGE TEXT]:', pageText.replace(/\s+/g, ' ').slice(0, 400));
            return res.status(400).json({ status: false, error: 'Tombol penautan nomor HP belum siap. Harap tunggu QR code selesai dimuat lalu coba lagi.' });
        }



        // 3. Masukkan nomor telepon & Klik Next / Lanjut dengan retry
        let phoneSubmitted = false;
        for (let attempt = 0; attempt < 6; attempt++) {
            await new Promise(r => setTimeout(r, 1000));
            phoneSubmitted = await page.evaluate((phone) => {
                const inputs = Array.from(document.querySelectorAll('input[type="text"]'));
                if (inputs.length === 0) return false;
                
                const phoneInput = inputs[inputs.length - 1];
                phoneInput.focus();
                
                // Set nomor HP
                const nativeInputValueSetter = Object.getOwnPropertyDescriptor(window.HTMLInputElement.prototype, 'value').set;
                nativeInputValueSetter.call(phoneInput, phone);
                phoneInput.dispatchEvent(new Event('input', { bubbles: true }));

                // Klik Next
                setTimeout(() => {
                    const btns = Array.from(document.querySelectorAll('button, div[role="button"]'));
                    for (const b of btns) {
                        const t = (b.innerText || b.textContent || '').trim().toLowerCase();
                        if (t === 'next' || t === 'lanjut') {
                            b.click();
                            break;
                        }
                    }
                }, 500);

                return true;
            }, cleanPhone);

            if (phoneSubmitted) break;
        }

        if (!phoneSubmitted) {

            return res.status(400).json({ status: false, error: 'Gagal menginput nomor HP di halaman WhatsApp Web' });
        }


        // 4. Polling membaca 8 karakter kode pairing
        let code = null;
        for (let i = 0; i < 20; i++) {
            await new Promise(r => setTimeout(r, 600));
            code = await page.evaluate(() => {
                const linkCodeEl = document.querySelector('[data-link-code]');
                if (linkCodeEl) {
                    return linkCodeEl.getAttribute('data-link-code') || linkCodeEl.innerText;
                }
                const codeContainers = Array.from(document.querySelectorAll('div[aria-details], div[data-ref]'));
                for (const c of codeContainers) {
                    const attr = c.getAttribute('data-link-code');
                    if (attr) return attr;
                }
                return null;
            });

            if (code) break;
        }

        if (!code) {
            const pageText = await page.evaluate(() => document.body.innerText).catch(() => '');
            console.log('[DEBUG CODE WAIT TEXT]:', pageText.replace(/\s+/g, ' ').slice(0, 400));
            
            if (pageText.includes('Too many attempts') || pageText.includes('Terlalu banyak percobaan')) {
                return res.status(429).json({
                    status: false,
                    error: 'WhatsApp membatasi percobaan penautan nomor HP (Too Many Attempts). Silakan gunakan tab "Scan QR Code" atau coba beberapa menit lagi.'
                });
            }

            return res.status(500).json({ status: false, error: 'Kode pairing tidak berhasil didapatkan dari WhatsApp Web. Silakan coba lagi.' });
        }



        let rawCodeStr = Array.isArray(code) ? code.join('') : String(code);
        let cleanCode = rawCodeStr.replace(/[^A-Z0-9]/gi, '').toUpperCase();
        if (cleanCode.length === 8) {
            cleanCode = cleanCode.slice(0, 4) + '-' + cleanCode.slice(4);
        }

        console.log(`[PAIRING] Kode pairing berhasil dibuat: ${cleanCode}`);

        return res.json({ status: true, code: cleanCode, phoneNumber: cleanPhone });


    } catch (err) {
        console.error('[PAIRING CODE ERROR]', err.message);
        return res.status(500).json({ status: false, error: err.message || 'Gagal meminta kode pairing' });
    }
});

// Endpoint Membaca Log Terminal Realtime
app.get('/logs', (req, res) => {
    const since = req.query.since;
    let logs = terminalLogs;
    if (since) {
        const sinceIdx = terminalLogs.findIndex(l => l.id === since);
        if (sinceIdx !== -1) {
            logs = terminalLogs.slice(sinceIdx + 1);
        }
    }
    const memMB = Math.round(process.memoryUsage().rss / 1024 / 1024);
    res.json({
        status: true,
        botStatus: botStatus,
        uptime: Math.round(process.uptime()),
        memoryRssMb: memMB,
        logs: logs,
    });
});

// Endpoint Membersihkan Log Terminal
app.post('/clear-logs', (req, res) => {
    terminalLogs.length = 0;
    addTerminalLog('info', '[TERMINAL] Layar terminal dibersihkan.');
    res.json({ status: true });
});

// Endpoint Eksekusi Perintah CLI Terminal Mode
app.post('/exec-command', async (req, res) => {
    const rawCmd = (req.body.command || '').trim();
    if (!rawCmd) return res.json({ status: false, error: 'Perintah kosong' });
    
    addTerminalLog('cmd', `bkpsdm-bot@node:~$ ${rawCmd}`);
    const parts = rawCmd.split(' ');
    const action = parts[0].toLowerCase();
    const arg = parts.slice(1).join(' ');

    switch(action) {
        case 'help':
            addTerminalLog('info', 'Daftar perintah yang tersedia:\n  • status            - Cek status bot, uptime & penggunaan memori RAM\n  • ping <no_hp>      - Tes kirim pesan WhatsApp ke nomor HP\n  • clear             - Bersihkan layar log terminal\n  • restart           - Restart ulang engine WhatsApp Bot\n  • qr                - Refresh request QR code');
            return res.json({ status: true, output: 'help executed' });
        case 'status':
            const memMB = Math.round(process.memoryUsage().rss / 1024 / 1024);
            const heapMB = Math.round(process.memoryUsage().heapUsed / 1024 / 1024);
            addTerminalLog('info', `Status: ${botStatus.toUpperCase()} | Uptime: ${Math.round(process.uptime())} detik | RSS: ${memMB} MB | Heap: ${heapMB} MB | Port: ${BOT_PORT}`);
            return res.json({ status: true });
        case 'clear':
            terminalLogs.length = 0;
            addTerminalLog('info', '[TERMINAL] Layar terminal dibersihkan.');
            return res.json({ status: true });
        case 'restart':
            addTerminalLog('warn', '[SYSTEM] Menjalankan restart engine atas permintaan terminal...');
            setTimeout(async () => {
                try { if (client) await client.destroy(); } catch (e) {}
                cleanAuthFolder();
                client = createClient();
            }, 1000);
            return res.json({ status: true });
        case 'ping':
            if (!arg) {
                addTerminalLog('error', 'Format salah! Gunakan: ping <nomor_hp> (contoh: ping 081234567890)');
                return res.json({ status: false, error: 'Nomor HP diperlukan' });
            }
            if (botStatus !== 'connected' || !client) {
                addTerminalLog('error', 'Bot belum terhubung! Silakan scan QR code terlebih dahulu.');
                return res.json({ status: false, error: 'Bot not connected' });
            }
            try {
                let num = arg.replace(/[^0-9]/g, '');
                if (num.startsWith('0')) num = '62' + num.slice(1);
                const chatId = num.includes('@c.us') ? num : `${num}@c.us`;
                addTerminalLog('info', `[PING] Mengirim pesan tes ke ${num}...`);
                await client.sendMessage(chatId, '🔔 [PING TEST] Pesan uji coba koneksi dari Terminal Mode BKPSDM Bot.');
                addTerminalLog('success', `[PING OK] Pesan tes berhasil terkirim ke ${num}!`);
                return res.json({ status: true });
            } catch (e) {
                addTerminalLog('error', `[PING GAGAL] Error: ${e.message}`);
                return res.json({ status: false, error: e.message });
            }
        default:
            addTerminalLog('error', `Perintah '${action}' tidak dikenal. Ketik 'help' untuk daftar perintah.`);
            return res.json({ status: false, error: 'Perintah tidak dikenal' });
    }
});

// Inisialisasi awal client
client = createClient();

app.listen(BOT_PORT, '0.0.0.0', () => {
    console.log(`[API SERVER] Bot API berjalan di port ${BOT_PORT}`);
});

// Global Error Handling
process.on('unhandledRejection', (reason, promise) => {
    console.error('[GLOBAL ERROR] Unhandled Rejection:', reason);
    if (reason && reason.message && (reason.message.includes('Execution context was destroyed') || reason.message.includes('Session closed'))) {
        console.log('[SYSTEM] Mendeteksi fatal crash pada Puppeteer. Melakukan restart paksa & hapus sesi...');
        botStatus = 'disconnected';
        setTimeout(async () => {
            try { if (client) await client.destroy(); } catch (e) {}
            cleanAuthFolder();
            client = createClient();
        }, 3000);
    }
});

process.on('uncaughtException', (err) => {
    console.error('[GLOBAL ERROR] Uncaught Exception:', err.message);
});
