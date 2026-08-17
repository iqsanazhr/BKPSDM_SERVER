<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Live Chat Konsultasi - ') . $konsultasi->kode_tiket }}
        </h2>
    </x-slot>

    <div class="py-2">
        <div class="max-w-7xl mx-auto space-y-4">
            
            <!-- Top Profile Header (Royal Blue #2b4bab Theme) -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#2b4bab] text-white p-4 rounded-2xl shadow-md border border-blue-400/30">
                <div class="flex items-center gap-3">
                    <a href="{{ route('staff.konsultasi.index') }}" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition shrink-0" title="Kembali ke Daftar">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    </a>

                    <!-- ASN Pemohon Profile Avatar & Info -->
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <div class="w-11 h-11 rounded-full bg-white text-[#2b4bab] font-extrabold text-base flex items-center justify-center shadow-md uppercase border-2 border-blue-200">
                                {{ substr($konsultasi->nama_pemohon ?? ($konsultasi->asn->name ?? 'ASN'), 0, 2) }}
                            </div>
                            <span class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-emerald-400 border-2 border-[#2b4bab] rounded-full" title="Active ASN"></span>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="font-extrabold text-base text-white leading-tight">
                                    {{ $konsultasi->nama_pemohon ?? ($konsultasi->asn->name ?? 'ASN Pemohon') }}
                                </h2>
                                <span class="font-mono text-xs font-bold text-blue-100 bg-white/20 px-2 py-0.5 rounded border border-white/20">
                                    {{ $konsultasi->kode_tiket }}
                                </span>
                            </div>
                            <p class="text-xs text-blue-100 font-medium mt-0.5 flex items-center gap-1 opacity-90">
                                <span>Instansi: {{ $konsultasi->instansi_pemohon ?? 'OPD Kabupaten Banjarnegara' }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons for Staff (Clean & Streamlined Dropdown Menu) -->
                <div class="flex items-center gap-2" x-data="{ menuOpen: false }">
                    @if($konsultasi->staff_id === Auth::id())
                        @if($konsultasi->status !== 'closed')
                            <!-- Primary Action Button: Selesaikan -->
                            <form action="{{ route('staff.konsultasi.close', $konsultasi->id) }}" method="POST" onsubmit="return confirm('Akhiri dan selesaikan konsultasi ini?')">
                                @csrf
                                <button type="submit" class="px-3.5 py-2 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs rounded-xl transition shadow-sm flex items-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Selesaikan</span>
                                </button>
                            </form>

                            <!-- Dropdown Menu Options for Secondary Actions -->
                            <div class="relative">
                                <button type="button" @click="menuOpen = !menuOpen" @click.away="menuOpen = false" class="px-3 py-2 bg-white/15 hover:bg-white/25 text-white font-extrabold text-xs rounded-xl transition flex items-center gap-1.5 border border-white/20 shadow-sm cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v.01M12 12v.01M12 18v.01"/></svg>
                                    <span class="hidden sm:inline">Aksi Lainnya</span>
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>

                                <div x-show="menuOpen" x-transition class="absolute right-0 mt-2 w-52 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-slate-100 dark:border-gray-700 py-1.5 z-50 text-slate-800 dark:text-gray-200">
                                    <button type="button" @click="menuOpen = false; document.getElementById('scheduleModal').classList.remove('hidden')" class="w-full px-4 py-2.5 text-left text-xs font-bold hover:bg-slate-50 dark:hover:bg-gray-700 flex items-center gap-2.5 text-amber-600 dark:text-amber-400">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>Atur Metode Pertemuan</span>
                                    </button>
                                    <button type="button" @click="menuOpen = false; document.getElementById('transferModal').classList.remove('hidden')" class="w-full px-4 py-2.5 text-left text-xs font-bold hover:bg-slate-50 dark:hover:bg-gray-700 flex items-center gap-2.5 text-indigo-600 dark:text-indigo-400 border-t border-slate-100 dark:border-gray-700">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                        <span>Alihkan Penanganan</span>
                                    </button>
                                </div>
                            </div>
                        @endif
                    @else
                        <span class="px-3 py-1.5 bg-white/20 text-white font-bold text-xs rounded-xl border border-white/20 flex items-center gap-1.5">
                            🔄 Dialihkan ke {{ $konsultasi->staff->name ?? 'Staf Lain' }}
                        </span>
                    @endif
                </div>
            </div>



            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Details Side Panel (Telegram Style) -->
                <div class="space-y-4">
                    <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 space-y-3">
                        <h3 class="font-extrabold text-xs text-[#0088CC] uppercase tracking-wider">Detail Pemohon & Permasalahan</h3>
                        <div class="space-y-3 text-xs">
                            <div>
                                <span class="text-[11px] text-gray-400 block uppercase font-bold">Nama Pemohon ASN</span>
                                <span class="font-extrabold text-gray-900 dark:text-white text-sm">{{ $konsultasi->nama_pemohon ?? ($konsultasi->asn->name ?? 'ASN') }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-gray-400 block uppercase font-bold">NIP</span>
                                <span class="font-mono font-bold text-gray-700 dark:text-gray-300">{{ $konsultasi->nip_pemohon ?? ($konsultasi->asn->nip ?? '-') }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-gray-400 block uppercase font-bold">Instansi / Unit Kerja</span>
                                <span class="font-medium text-gray-700 dark:text-gray-300">{{ $konsultasi->instansi_pemohon ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-gray-400 block uppercase font-bold">No. WhatsApp</span>
                                <span class="font-mono text-emerald-600 font-extrabold">{{ $konsultasi->no_hp_pemohon ?? '-' }}</span>
                            </div>
                            <div class="pt-2 border-t border-gray-100 dark:border-gray-700">
                                <span class="text-[11px] text-gray-400 block uppercase font-bold mb-1">Deskripsi Permasalahan Awal</span>
                                <p class="text-gray-600 dark:text-gray-300 leading-relaxed whitespace-pre-line bg-gray-50 dark:bg-gray-900 p-3 rounded-xl border border-gray-100 dark:border-gray-700">{{ $konsultasi->deskripsi }}</p>
                            </div>
                        </div>
                    </div>

                    @if($konsultasi->jadwal_pertemuan)
                        <div class="bg-gradient-to-br from-sky-50 to-indigo-50 dark:from-sky-950/40 dark:to-indigo-950/40 p-5 rounded-2xl border border-sky-200 dark:border-sky-800 space-y-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-[#0088CC]">Jadwal Penanganan Pertemuan</span>
                            <p class="text-sm font-extrabold text-gray-900 dark:text-white">
                                {{ $konsultasi->jadwal_pertemuan->format('d M Y - H:i') }} WIB
                            </p>
                            @if($konsultasi->link_gmeet)
                                <a href="{{ $konsultasi->link_gmeet }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#0088CC] text-white text-xs font-bold rounded-xl shadow-sm hover:bg-[#0077B5] transition">
                                    Buka Link Google Meet Online
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Telegram Blue Chat Window Panel -->
                <div class="lg:col-span-2 flex flex-col bg-[#D1DCE5] dark:bg-[#0E1621] rounded-2xl shadow-sm border border-slate-300 dark:border-slate-800 h-[550px] overflow-hidden">
                    <div id="staffChatContainer" class="flex-1 p-4 sm:p-6 overflow-y-auto space-y-3.5">
                        
                        <!-- Date Divider Telegram Style -->
                        <div class="flex justify-center my-2">
                            <span class="px-3.5 py-1 bg-slate-700/60 backdrop-blur-md text-white text-[11px] font-bold rounded-full shadow-xs uppercase tracking-wider">
                                Ruang Workspace Staf BKPSDM
                            </span>
                        </div>

                        <!-- Chat Messages List (Dynamic AJAX Payload) -->
                        <div id="messagesList" class="space-y-3.5">
                            @php
                                $lastDateLabel = null;
                                $today = \Carbon\Carbon::today('Asia/Jakarta');
                                $yesterday = \Carbon\Carbon::yesterday('Asia/Jakarta');
                            @endphp
                            @foreach($messages as $msg)
                                @php
                                    $msgDate = $msg->created_at->copy()->timezone('Asia/Jakarta');
                                    if ($msgDate->isSameDay($today)) {
                                        $dateLabel = 'Hari Ini';
                                    } elseif ($msgDate->isSameDay($yesterday)) {
                                        $dateLabel = 'Kemarin';
                                    } else {
                                        $dateLabel = $msgDate->translatedFormat('d F Y');
                                    }
                                @endphp

                                @if($dateLabel !== $lastDateLabel)
                                    @php $lastDateLabel = $dateLabel; @endphp
                                    <div class="flex justify-center my-3">
                                        <span class="px-3.5 py-1 bg-slate-700/80 backdrop-blur-md text-white text-[11px] font-bold rounded-full shadow-xs tracking-wide">
                                            {{ $dateLabel }}
                                        </span>
                                    </div>
                                @endif

                                <div class="flex flex-col {{ $msg->sender_type === 'staff' ? 'items-end' : 'items-start' }}">
                                    <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl px-4 py-3 shadow-xs relative {{ $msg->sender_type === 'staff' ? 'bg-[#2b4bab] text-white rounded-tr-none' : 'bg-white text-slate-900 rounded-tl-none border border-slate-200' }}">
                                        <div class="text-[11px] font-extrabold mb-1 {{ $msg->sender_type === 'staff' ? 'text-blue-100 text-right' : 'text-[#2b4bab]' }}">
                                            {{ $msg->sender_type === 'staff' ? ($msg->sender->name ?? 'Anda (Staf BKPSDM)') : ($konsultasi->nama_pemohon ?? 'ASN Pemohon') }}
                                        </div>
                                        <div class="text-sm whitespace-pre-line leading-relaxed">
                                            {{ $msg->message }}
                                        </div>
                                        @if($msg->attachment_path)
                                            <div class="mt-2.5 pt-2 border-t {{ $msg->sender_type === 'staff' ? 'border-white/20' : 'border-slate-200' }}">
                                                @if($msg->attachment_type === 'image')
                                                    <a href="{{ $msg->attachment_url }}" target="_blank">
                                                        <img src="{{ $msg->attachment_url }}" class="max-h-60 rounded-xl object-cover hover:opacity-95 transition border border-slate-200">
                                                    </a>
                                                @elseif($msg->attachment_type === 'video')
                                                    <video controls class="max-h-60 rounded-xl w-full border border-slate-200">
                                                        <source src="{{ $msg->attachment_url }}">
                                                    </video>
                                                @else
                                                    <a href="{{ $msg->attachment_url }}" target="_blank" class="inline-flex items-center gap-2 p-2 bg-slate-100 rounded-xl text-xs text-[#2b4bab] font-bold hover:bg-slate-200 transition border border-slate-200">
                                                        <svg class="w-4 h-4 text-[#2b4bab]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                        <span>Unduh Lampiran Dokumen</span>
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                        <div class="flex items-center justify-end gap-1 text-[10px] {{ $msg->sender_type === 'staff' ? 'text-blue-100' : 'text-slate-400' }} mt-1.5">
                                            <span>{{ $msg->created_at->format('H:i') }}</span>
                                            @if($msg->sender_type === 'staff')
                                                <span class="font-bold text-white">✓✓</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Input Form AJAX Telegram Style -->
                    @if($konsultasi->staff_id === Auth::id() && $konsultasi->status !== 'closed')
                        <form id="chatSubmitForm" class="p-3 bg-white border-t border-slate-200 flex items-center gap-2.5">
                            @csrf
                            <label class="cursor-pointer p-2.5 rounded-full hover:bg-slate-100 text-slate-500 hover:text-[#2b4bab] transition shrink-0" title="Lampirkan Dokumen/Foto">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                <input type="file" id="attachmentInput" name="attachment" class="hidden" onchange="updateFileName(this)">
                            </label>

                            <div id="filePreview" class="hidden px-3 py-1 bg-blue-50 text-[#2b4bab] text-xs font-bold rounded-lg border border-blue-200 truncate max-w-[150px]">
                                <span id="fileName">📎 Lampiran</span>
                            </div>

                            <input type="text" id="messageInput" name="message" placeholder="Ketik balasan pesan untuk ASN..." class="flex-1 rounded-xl border-slate-200 text-sm p-3 focus:ring-[#2b4bab] focus:border-[#2b4bab]" autocomplete="off">
                            
                            <button type="submit" id="sendBtn" class="px-5 py-3 bg-[#2b4bab] hover:bg-[#223d8f] text-white font-extrabold text-xs rounded-xl shadow-md transition flex items-center gap-1.5 shrink-0">
                                <span>Kirim</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            </button>
                        </form>
                    @elseif($konsultasi->staff_id !== Auth::id())
                        <div class="p-4 bg-amber-50 dark:bg-amber-950/40 text-center text-xs text-amber-700 dark:text-amber-300 font-bold border-t border-amber-200">
                            🔄 Penanganan permohonan ini telah dialihkan ke {{ $konsultasi->staff->name ?? 'Staf Lain' }}. Chat bersifat read-only bagi Anda.
                        </div>
                    @else
                        <div class="p-4 bg-gray-100 dark:bg-gray-900 text-center text-xs text-gray-500 font-bold border-t border-gray-200">
                            Konsultasi ini telah ditutup & diselesaikan. Chat bersifat read-only.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Alihkan Penanganan Staf -->
    <div id="transferModal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center">
        <div class="bg-white dark:bg-gray-800 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-700 pb-3">
                <h3 class="font-bold text-lg text-gray-900 dark:text-white flex items-center gap-2">
                    <span>🔄</span> Alihkan Penanganan ke Staf Lain
                </h3>
                <button type="button" onclick="document.getElementById('transferModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>
            <form action="{{ route('staff.konsultasi.transfer', $konsultasi->id) }}" method="POST" class="space-y-4" onsubmit="return confirm('Apakah Anda yakin ingin mengalihkan penanganan konsultasi ini ke staf terpilih?')">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Pilih Staf Penerima *</label>
                    <select name="target_staff_id" required class="w-full rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-900 text-sm">
                        <option value="">-- Pilih Staf BKPSDM --</option>
                        @foreach($allStaff as $staf)
                            <option value="{{ $staf->id }}">
                                {{ $staf->name }} {{ $staf->bidang ? '('.$staf->bidang->nama_bidang.')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-gray-500 mt-1">
                        💡 Penanganan aktif Anda akan berakhir dan permohonan ini akan diteruskan ke Staf yang Anda pilih. Notifikasi WA akan dikirimkan ke Staf penerima.
                    </p>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('transferModal').classList.add('hidden')" class="px-4 py-2 text-gray-600 dark:text-gray-400 text-xs font-semibold hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm">Proses Pengalihan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Atur Jadwal -->
    <div id="scheduleModal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center">
        <div class="bg-white dark:bg-gray-800 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-700 pb-3">
                <h3 class="font-bold text-lg text-gray-900 dark:text-white">Atur Metode Penanganan</h3>
                <button type="button" onclick="document.getElementById('scheduleModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>
            <form action="{{ route('staff.konsultasi.schedule', $konsultasi->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Metode Penanganan</label>
                    <select name="metode_penanganan" id="metodeSelect" onchange="toggleScheduleFields()" class="w-full rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-900 text-sm">
                        <option value="gmeet" {{ $konsultasi->metode_penanganan === 'gmeet' ? 'selected' : '' }}>Google Meet Online</option>
                        <option value="tatap_muka" {{ $konsultasi->metode_penanganan === 'tatap_muka' ? 'selected' : '' }}>Pertemuan Tatap Muka ke Kantor</option>
                        <option value="chat_only" {{ $konsultasi->metode_penanganan === 'chat_only' ? 'selected' : '' }}>Cukup Selesai via Chat</option>
                    </select>
                </div>
                <div id="jadwalGroup">
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Tanggal & Jam Pertemuan</label>
                    <input type="datetime-local" name="jadwal_pertemuan" value="{{ $konsultasi->jadwal_pertemuan ? $konsultasi->jadwal_pertemuan->format('Y-m-d\TH:i') : '' }}" class="w-full rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-900 text-sm">
                </div>
                <div id="gmeetGroup">
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Link Google Meet</label>
                    <input type="url" name="link_gmeet" value="{{ $konsultasi->link_gmeet }}" placeholder="https://meet.google.com/xxx-xxxx-xxx" class="w-full rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-900 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Catatan Tambahan untuk ASN</label>
                    <textarea name="catatan_staff" rows="2" class="w-full rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-900 text-sm" placeholder="Catatan berkas...">{{ $konsultasi->catatan_staff }}</textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('scheduleModal').classList.add('hidden')" class="px-4 py-2 text-gray-600 dark:text-gray-400 text-xs font-semibold hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-[#0088CC] hover:bg-[#0077B5] text-white text-xs font-semibold rounded-lg shadow-sm">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const sendUrl = "{{ route('staff.konsultasi.send', $konsultasi->id) }}";
        const fetchUrl = "{{ route('staff.konsultasi.messages', $konsultasi->id) }}";
        const csrfToken = "{{ csrf_token() }}";
        const currentStaffName = "{{ Auth::user()->name }}";

        function updateFileName(input) {
            const filePreview = document.getElementById('filePreview');
            const fileName = document.getElementById('fileName');
            if (input.files && input.files[0]) {
                fileName.textContent = '📎 ' + input.files[0].name;
                filePreview.classList.remove('hidden');
            } else {
                filePreview.classList.add('hidden');
            }
        }

        function toggleScheduleFields() {
            const val = document.getElementById('metodeSelect').value;
            document.getElementById('jadwalGroup').style.display = (val === 'chat_only') ? 'none' : 'block';
            document.getElementById('gmeetGroup').style.display = (val === 'gmeet') ? 'block' : 'none';
        }

        function scrollToBottom() {
            const container = document.getElementById('staffChatContainer');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        }

        // Real-time Message Submission via Native Fetch AJAX
        const chatForm = document.getElementById('chatSubmitForm');
        if (chatForm) {
            chatForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const msgInput = document.getElementById('messageInput');
                const fileInput = document.getElementById('attachmentInput');
                const sendBtn = document.getElementById('sendBtn');

                if (!msgInput.value.trim() && (!fileInput.files || fileInput.files.length === 0)) {
                    return;
                }

                const formData = new FormData(chatForm);
                sendBtn.disabled = true;
                sendBtn.style.opacity = '0.6';

                try {
                    const response = await fetch(sendUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await response.json();
                    if (data.status) {
                        msgInput.value = '';
                        fileInput.value = '';
                        document.getElementById('filePreview').classList.add('hidden');
                        await fetchMessages();
                        scrollToBottom();
                    } else {
                        alert('⚠️ Gagal mengirim pesan: ' + (data.error || 'Terjadi kesalahan.'));
                    }
                } catch (err) {
                    console.error('Fetch error:', err);
                } finally {
                    sendBtn.disabled = false;
                    sendBtn.style.opacity = '1';
                }
            });
        }

        // Real-time Polling for Incoming Messages
        let lastMessageFingerprint = '';
        const isCurrentActiveStaff = @json($konsultasi->staff_id === Auth::id());
        
        async function fetchMessages() {
            if (!isCurrentActiveStaff) return; // Staf A (pengalih) tidak perlu polling real-time lagi

            try {
                const res = await fetch(fetchUrl, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.status && data.messages) {
                    const fingerprint = data.messages.length + '_' + (data.messages.length > 0 ? data.messages[data.messages.length - 1].id : 0);
                    if (fingerprint === lastMessageFingerprint) {
                        return;
                    }
                    lastMessageFingerprint = fingerprint;

                    const messagesList = document.getElementById('messagesList');
                    let html = '';
                    let lastDateLabel = null;

                    function getChatDateLabel(dateStr) {
                        if (!dateStr) return 'Hari Ini';
                        const msgDate = new Date(dateStr);
                        const now = new Date();
                        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
                        const yesterday = new Date(now.getFullYear(), now.getMonth(), now.getDate() - 1);
                        const target = new Date(msgDate.getFullYear(), msgDate.getMonth(), msgDate.getDate());
                        
                        if (target.getTime() === today.getTime()) {
                            return 'Hari Ini';
                        } else if (target.getTime() === yesterday.getTime()) {
                            return 'Kemarin';
                        } else {
                            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            return `${target.getDate()} ${months[target.getMonth()]} ${target.getFullYear()}`;
                        }
                    }

                    data.messages.forEach(msg => {
                        const isStaff = msg.sender_type === 'staff';
                        const senderName = isStaff ? (msg.sender ? msg.sender.name : 'Anda (Staf BKPSDM)') : '{{ $konsultasi->nama_pemohon ?? "ASN Pemohon" }}';
                        const dateLabel = getChatDateLabel(msg.created_at);

                        if (dateLabel !== lastDateLabel) {
                            lastDateLabel = dateLabel;
                            html += `
                                <div class="flex justify-center my-3">
                                    <span class="px-3.5 py-1 bg-slate-700/80 backdrop-blur-md text-white text-[11px] font-bold rounded-full shadow-xs tracking-wide">
                                        ${dateLabel}
                                    </span>
                                </div>
                            `;
                        }
                        
                        let attachmentHtml = '';
                        if (msg.attachment_url || msg.attachment_path) {
                            const storageUrl = msg.attachment_url || ("/storage/" + msg.attachment_path);
                            if (msg.attachment_type === 'image') {
                                attachmentHtml = `<div class="mt-2.5 pt-2 border-t ${isStaff ? 'border-white/20' : 'border-slate-200'}">
                                    <a href="${storageUrl}" target="_blank">
                                        <img src="${storageUrl}" class="max-h-48 rounded-xl object-cover hover:opacity-95 transition border border-slate-200">
                                    </a>
                                </div>`;
                            } else if (msg.attachment_type === 'video') {
                                attachmentHtml = `<div class="mt-2.5 pt-2 border-t ${isStaff ? 'border-white/20' : 'border-slate-200'}">
                                    <video controls class="max-h-48 rounded-xl w-full border border-slate-200"><source src="${storageUrl}"></video>
                                </div>`;
                            } else {
                                attachmentHtml = `<div class="mt-2.5 pt-2 border-t ${isStaff ? 'border-white/20' : 'border-slate-200'}">
                                    <a href="${storageUrl}" target="_blank" class="inline-flex items-center gap-2 p-2 bg-slate-100 rounded-xl text-xs text-[#0088CC] font-bold hover:bg-slate-200 transition border border-slate-200">
                                        📎 Unduh Lampiran Dokumen
                                    </a>
                                </div>`;
                            }
                        }

                        const createdTime = new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false });

                        html += `
                            <div class="flex flex-col ${isStaff ? 'items-end' : 'items-start'}">
                                <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl px-4 py-3 shadow-xs relative ${isStaff ? 'bg-[#2b4bab] text-white rounded-tr-none' : 'bg-white text-slate-900 rounded-tl-none border border-slate-200'}">
                                    <div class="text-[11px] font-extrabold mb-1 ${isStaff ? 'text-blue-100 text-right' : 'text-[#2b4bab]'}">
                                        ${senderName}
                                    </div>
                                    <div class="text-sm whitespace-pre-line leading-relaxed">
                                        ${msg.message || ''}
                                    </div>
                                    ${attachmentHtml}
                                    <div class="flex items-center justify-end gap-1 text-[10px] ${isStaff ? 'text-blue-100' : 'text-slate-400'} mt-1.5">
                                        <span>${createdTime}</span>
                                        ${isStaff ? '<span class="font-bold text-white">✓✓</span>' : ''}
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    const container = document.getElementById('staffChatContainer');
                    const isNearBottom = container ? (container.scrollHeight - container.scrollTop - container.clientHeight < 150) : true;

                    messagesList.innerHTML = html;
                    if (data.messages.length > lastMessageCount) {
                        if (isNearBottom) {
                            scrollToBottom();
                        }
                        lastMessageCount = data.messages.length;
                    }
                }
            } catch (e) {
                console.error('Polling error:', e);
            }
        }

        function scrollToBottom() {
            const container = document.getElementById('staffChatContainer');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            scrollToBottom();
            setTimeout(scrollToBottom, 50);
            setTimeout(scrollToBottom, 200);
            setTimeout(scrollToBottom, 500);
            toggleScheduleFields();
            setInterval(fetchMessages, 2000);
        });

        window.addEventListener('load', () => {
            scrollToBottom();
            setTimeout(scrollToBottom, 150);
        });
    </script>
</x-app-layout>
