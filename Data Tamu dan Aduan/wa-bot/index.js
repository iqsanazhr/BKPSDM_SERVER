const { Client, LocalAuth } = require('whatsapp-web.js');
const qrcodeLib = require('qrcode');
const express = require('express');
const axios = require('axios');
const fs = require('fs');
const path = require('path');

const app = express();
app.use(express.json());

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
        webVersionCache: {
            type: 'remote',
            remotePath: 'https://raw.githubusercontent.com/wppconnect-team/wa-version/main/html/2.2412.54.html',
        },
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
    });

    newClient.on('loading_screen', (percent, message) => {
        console.log(`[WHATSAPP LOADING] ${percent}% - ${message}`);
        botStatus = 'authenticated';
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

        const targetId = (target.includes('@c.us') || target.includes('@lid') || target.includes('@g.us')) 
                            ? target 
                            : `${target}@c.us`;
        await client.sendMessage(targetId, message);
        console.log(`[OUTBOUND] Notifikasi terkirim ke ${target}`);
        
        return res.json({ status: true, message: 'sent' });
    } catch (err) {
        console.error('[OUTBOUND ERROR]', err.message);
        return res.status(500).json({ status: false, error: err.message });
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
