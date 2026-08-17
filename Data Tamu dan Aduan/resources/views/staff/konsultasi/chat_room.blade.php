<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Live Chat Konsultasi - ') . $konsultasi->kode_tiket }}
        </h2>
    </x-slot>

    <div class="py-2">
        <div class="max-w-7xl mx-auto space-y-4">
            
            <!-- Top Profile Header (Dynamic Theme) -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-indigo-600 bg-theme-primary text-white p-4 rounded-2xl shadow-md border border-white/20">
                <div class="flex items-center gap-3">
                    <a href="{{ route('staff.konsultasi.index') }}" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition shrink-0" title="Kembali ke Daftar">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    </a>

                    <!-- ASN Pemohon Profile Avatar & Info -->
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <div class="w-11 h-11 rounded-full bg-white text-indigo-600 font-extrabold text-base flex items-center justify-center shadow-md uppercase border-2 border-white/40">
                                {{ substr($konsultasi->nama_pemohon ?? ($konsultasi->asn->name ?? 'ASN'), 0, 2) }}
                            </div>
                            <span class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-emerald-400 border-2 border-white rounded-full" title="Active ASN"></span>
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
                        <h3 class="font-extrabold text-xs text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">Detail Pemohon & Permasalahan</h3>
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
                        <div class="bg-gradient-to-br from-indigo-50 to-blue-50 dark:from-indigo-950/40 dark:to-blue-950/40 p-5 rounded-2xl border border-indigo-200 dark:border-indigo-800 space-y-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Jadwal Penanganan Pertemuan</span>
                            <p class="text-sm font-extrabold text-gray-900 dark:text-white">
                                {{ $konsultasi->jadwal_pertemuan->format('d M Y - H:i') }} WIB
                            </p>
                            @if($konsultasi->link_gmeet)
                                <a href="{{ $konsultasi->link_gmeet }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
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
                                $groupedMessages = [];
                                $currentGroup = null;

                                foreach ($messages as $msg) {
                                    $ext = strtolower(pathinfo($msg->attachment_path ?? '', PATHINFO_EXTENSION));
                                    $isImg = $msg->attachment_path && ($msg->attachment_type === 'image' || in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']));
                                    $isVideo = $msg->attachment_path && ($msg->attachment_type === 'video' || in_array($ext, ['mp4', 'webm', 'mov', 'avi', 'mkv']));

                                    if ($isImg && trim((string)$msg->message) === '' && $currentGroup && $currentGroup['sender_type'] === $msg->sender_type && count($currentGroup['images']) > 0) {
                                        $currentGroup['images'][] = $msg;
                                        $currentGroup['latest_msg'] = $msg;
                                    } else {
                                        if ($currentGroup) {
                                            $groupedMessages[] = $currentGroup;
                                        }
                                        $currentGroup = [
                                            'main_msg' => $msg,
                                            'latest_msg' => $msg,
                                            'sender_type' => $msg->sender_type,
                                            'images' => $isImg ? [$msg] : [],
                                            'isVideo' => $isVideo,
                                            'isOtherDoc' => !$isImg && !$isVideo && !empty($msg->attachment_path),
                                        ];
                                    }
                                }
                                if ($currentGroup) {
                                    $groupedMessages[] = $currentGroup;
                                }

                                $lastDateLabel = null;
                                $today = \Carbon\Carbon::today('Asia/Jakarta');
                                $yesterday = \Carbon\Carbon::yesterday('Asia/Jakarta');
                            @endphp

                            @foreach($groupedMessages as $group)
                                @php
                                    $mainMsg = $group['main_msg'];
                                    $latestMsg = $group['latest_msg'];
                                    $imgList = $group['images'];
                                    $imgCount = count($imgList);
                                    $isStaff = $group['sender_type'] === 'staff';

                                    $msgDate = $mainMsg->created_at->copy()->timezone('Asia/Jakarta');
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

                                <div class="flex flex-col {{ $isStaff ? 'items-end' : 'items-start' }}">
                                    <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl px-4 py-3 shadow-xs relative {{ $isStaff ? 'bg-indigo-600 bg-theme-primary text-white rounded-tr-none' : 'bg-white text-slate-900 rounded-tl-none border border-slate-200' }}">
                                        <div class="text-[11px] font-extrabold mb-1 {{ $isStaff ? 'text-blue-100 text-right' : 'text-indigo-600' }}">
                                            {{ $isStaff ? ($mainMsg->sender->name ?? 'Anda (Staf BKPSDM)') : ($konsultasi->nama_pemohon ?? 'ASN Pemohon') }}
                                        </div>
                                        @if(trim((string)$mainMsg->message) !== '')
                                            <div class="text-sm whitespace-pre-line leading-relaxed mb-1.5">
                                                {{ $mainMsg->message }}
                                            </div>
                                        @endif

                                        <!-- Image Grid Gallery (WhatsApp/Telegram Style) -->
                                        @if($imgCount > 0)
                                            @php
                                                $imgUrls = array_values(array_map(function($m) {
                                                    return $m->attachment_url ?? ('/storage/' . ($m->attachment_path ?? ''));
                                                }, $imgList));
                                                $imgUrlsJson = htmlspecialchars(json_encode($imgUrls), ENT_QUOTES, 'UTF-8');
                                            @endphp
                                            <div class="mt-1">
                                                @if($imgCount === 1)
                                                    <button type="button" onclick="openStaffLightbox({{ $imgUrlsJson }}, 0)" class="block w-full text-left rounded-xl overflow-hidden border border-white/20 cursor-pointer group relative">
                                                        <img src="{{ $imgUrls[0] }}" alt="Gambar" class="max-h-64 sm:max-h-72 w-full object-cover group-hover:scale-[1.01] transition duration-200">
                                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition"></div>
                                                    </button>
                                                @elseif($imgCount === 2)
                                                    <div class="grid grid-cols-2 gap-1 rounded-xl overflow-hidden border border-white/20">
                                                        @foreach($imgUrls as $idx => $url)
                                                            <button type="button" onclick="openStaffLightbox({{ $imgUrlsJson }}, {{ $idx }})" class="block h-32 sm:h-36 w-full cursor-pointer group relative overflow-hidden text-left">
                                                                <img src="{{ $url }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                                            </button>
                                                        @endforeach
                                                    </div>
                                                @elseif($imgCount === 3)
                                                    <div class="grid grid-cols-2 gap-1 rounded-xl overflow-hidden border border-white/20">
                                                        <button type="button" onclick="openStaffLightbox({{ $imgUrlsJson }}, 0)" class="block row-span-2 h-full w-full cursor-pointer group relative overflow-hidden text-left">
                                                            <img src="{{ $imgUrls[0] }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                                        </button>
                                                        <button type="button" onclick="openStaffLightbox({{ $imgUrlsJson }}, 1)" class="block h-20 sm:h-24 w-full cursor-pointer group relative overflow-hidden text-left">
                                                            <img src="{{ $imgUrls[1] }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                                        </button>
                                                        <button type="button" onclick="openStaffLightbox({{ $imgUrlsJson }}, 2)" class="block h-20 sm:h-24 w-full cursor-pointer group relative overflow-hidden text-left">
                                                            <img src="{{ $imgUrls[2] }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                                        </button>
                                                    </div>
                                                @else
                                                    <div class="grid grid-cols-2 gap-1 rounded-xl overflow-hidden border border-white/20">
                                                        @foreach(array_slice($imgUrls, 0, 3) as $idx => $url)
                                                            <button type="button" onclick="openStaffLightbox({{ $imgUrlsJson }}, {{ $idx }})" class="block h-24 sm:h-28 w-full cursor-pointer group relative overflow-hidden text-left">
                                                                <img src="{{ $url }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                                            </button>
                                                        @endforeach
                                                        <button type="button" onclick="openStaffLightbox({{ $imgUrlsJson }}, 3)" class="relative block h-24 sm:h-28 w-full cursor-pointer group overflow-hidden text-left">
                                                            <img src="{{ $imgUrls[3] }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                                            @if($imgCount > 4)
                                                                <div class="absolute inset-0 bg-black/65 group-hover:bg-black/75 backdrop-blur-xs flex flex-col items-center justify-center text-white font-extrabold text-base sm:text-lg transition">
                                                                    <span>+{{ $imgCount - 3 }}</span>
                                                                    <span class="text-[9px] text-slate-200 font-bold uppercase tracking-wider">Foto</span>
                                                                </div>
                                                            @else
                                                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition flex items-center justify-center">
                                                                    <svg class="w-4 h-4 text-white/70 group-hover:scale-125 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                                                </div>
                                                            @endif
                                                        </button>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif

                                        <!-- Video Attachment (if any) -->
                                        @if($group['isVideo'])
                                            <div class="mt-2.5 pt-2 border-t {{ $isStaff ? 'border-white/20' : 'border-slate-200' }}">
                                                <video controls class="max-h-60 rounded-xl w-full border border-slate-200">
                                                    <source src="{{ $mainMsg->attachment_url ?? ('/storage/' . $mainMsg->attachment_path) }}">
                                                </video>
                                            </div>
                                        @endif

                                        <!-- Document Attachment (if any) -->
                                        @if($group['isOtherDoc'])
                                            <div class="mt-2.5 pt-2 border-t {{ $isStaff ? 'border-white/20' : 'border-slate-200' }}">
                                                <a href="{{ $mainMsg->attachment_url ?? ('/storage/' . $mainMsg->attachment_path) }}" target="_blank" class="inline-flex items-center gap-2 p-2 bg-slate-100 rounded-xl text-xs text-indigo-600 font-bold hover:bg-slate-200 transition border border-slate-200">
                                                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                    <span>Unduh Lampiran Dokumen</span>
                                                </a>
                                            </div>
                                        @endif

                                        <div class="flex items-center justify-end gap-1 text-[10px] {{ $isStaff ? 'text-blue-100' : 'text-slate-400' }} mt-1.5">
                                            <span>{{ $latestMsg->created_at->format('H:i') }}</span>
                                            @if($isStaff)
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
                            <label class="cursor-pointer p-2.5 rounded-full hover:bg-slate-100 text-slate-500 hover:text-indigo-600 transition shrink-0 relative" title="Lampirkan Beberapa Gambar / Dokumen (Maks. 50MB)">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                <input type="file" id="attachmentInput" name="attachments[]" multiple accept="image/*,video/*,.pdf,.doc,.docx" class="hidden" onchange="updateFilePreview(this)">
                            </label>

                            <div id="filePreview" class="hidden flex items-center gap-1.5 bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-xl border border-indigo-200 text-xs font-bold shrink-0 max-w-[150px]">
                                <span id="fileName" class="truncate">📎 Lampiran</span>
                                <button type="button" onclick="clearAttachments()" class="w-4 h-4 rounded-full bg-red-100 hover:bg-red-500 text-red-600 hover:text-white flex items-center justify-center text-[9px] font-bold transition shrink-0 cursor-pointer" title="Hapus">✕</button>
                            </div>

                            <input type="text" id="messageInput" name="message" placeholder="Ketik balasan pesan untuk ASN..." class="flex-1 rounded-xl border-slate-200 text-sm p-3 focus:ring-indigo-500 focus:border-indigo-500" autocomplete="off">
                            
                            <button type="submit" id="sendBtn" class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700 bg-theme-primary text-white font-extrabold text-xs rounded-xl shadow-md transition flex items-center gap-1.5 shrink-0 cursor-pointer">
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

    <!-- WhatsApp-Style Fullscreen Image Lightbox Modal for Staff -->
    <div id="staffLightboxModal" class="hidden fixed inset-0 z-[999999] bg-slate-950/60 backdrop-blur-2xl flex flex-col justify-between select-none">
        <!-- Top Controls Bar -->
        <div class="flex items-center justify-between px-4 sm:px-6 py-4 bg-gradient-to-b from-black/60 to-transparent text-white z-20">
            <div class="flex items-center gap-3">
                <button type="button" onclick="closeStaffLightbox()" class="p-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition cursor-pointer backdrop-blur-md" title="Tutup (Esc)">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </button>
                <div id="staffLightboxCounter" class="text-sm font-bold tracking-wide px-3 py-1 bg-white/10 rounded-full backdrop-blur-md border border-white/10">
                    1 / 1
                </div>
            </div>

            <div class="flex items-center gap-2">
                <!-- Zoom Toggle -->
                <button type="button" onclick="toggleStaffLightboxZoom()" class="p-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition cursor-pointer backdrop-blur-md" title="Zoom In/Out">
                    <svg id="staffZoomIcon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                </button>

                <!-- Download Button -->
                <a id="staffLightboxDownload" href="#" target="_blank" download class="p-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition no-underline flex items-center justify-center backdrop-blur-md" title="Unduh Gambar">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                </a>

                <!-- Close Button -->
                <button type="button" onclick="closeStaffLightbox()" class="p-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition cursor-pointer backdrop-blur-md" title="Tutup (Esc)">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- Main Image Container -->
        <div class="flex-1 flex items-center justify-center p-2 sm:p-4 relative overflow-hidden" onclick="if(event.target === this) closeStaffLightbox()">
            <!-- Left Arrow (Prev) -->
            <button type="button" id="staffLightboxPrevBtn" onclick="staffLightboxPrev()" class="absolute left-3 sm:left-6 z-20 w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-black/40 hover:bg-black/70 border border-white/20 text-white flex items-center justify-center transition cursor-pointer shadow-2xl backdrop-blur-md">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>

            <!-- Active Image -->
            <div id="staffLightboxZoomContainer" class="max-w-full max-h-full flex items-center justify-center overflow-auto transition-transform duration-250 ease-out">
                <img id="staffLightboxImg" src="" alt="Preview Foto" class="max-h-[82vh] sm:max-h-[88vh] max-w-[94vw] w-auto h-auto object-contain rounded-2xl shadow-2xl transition duration-200 pointer-events-auto border border-white/10">
            </div>

            <!-- Right Arrow (Next) -->
            <button type="button" id="staffLightboxNextBtn" onclick="staffLightboxNext()" class="absolute right-3 sm:right-6 z-20 w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-black/40 hover:bg-black/70 border border-white/20 text-white flex items-center justify-center transition cursor-pointer shadow-2xl backdrop-blur-md">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>

        <!-- Bottom Thumbnails Strip (WhatsApp style) -->
        <div id="staffLightboxThumbnails" class="p-3.5 bg-gradient-to-t from-black/60 to-transparent flex items-center justify-center gap-2.5 overflow-x-auto z-20">
            <!-- Dynamic Thumbnails Rendered by JS -->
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
                <div x-data="{
                    openStaff: false,
                    selectedStaff: '',
                    selectedStaffLabel: '-- Pilih Staf BKPSDM --'
                }">
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Pilih Staf Penerima *</label>
                    <input type="hidden" name="target_staff_id" :value="selectedStaff" required>
                    <div class="relative">
                        <button type="button" @click="openStaff = !openStaff" @click.outside="openStaff = false"
                                class="w-full rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 px-4 py-2.5 text-left text-sm text-gray-900 dark:text-white shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                            <span class="truncate" x-text="selectedStaffLabel"></span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openStaff ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="openStaff"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                             class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-60 overflow-y-auto space-y-0.5"
                             style="display: none;">
                            <div @click="selectedStaff = ''; selectedStaffLabel = '-- Pilih Staf BKPSDM --'; openStaff = false;"
                                 class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition flex items-center justify-between cursor-pointer">
                                <span>-- Pilih Staf BKPSDM --</span>
                                <svg x-show="selectedStaff === ''" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            @foreach($allStaff as $staf)
                                <div @click="selectedStaff = '{{ $staf->id }}'; selectedStaffLabel = '{{ addslashes($staf->name) }} {{ $staf->bidang ? '('.addslashes($staf->bidang->nama_bidang).')' : '' }}'; openStaff = false;"
                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                    <span>{{ $staf->name }} {{ $staf->bidang ? '('.$staf->bidang->nama_bidang.')' : '' }}</span>
                                    <svg x-show="selectedStaff == '{{ $staf->id }}'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            @endforeach
                        </div>
                    </div>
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
                <div x-data="{
                    openMetode: false,
                    selectedMetode: '{{ $konsultasi->metode_penanganan ?? 'gmeet' }}',
                    metodeLabels: {
                        'gmeet': 'Google Meet Online',
                        'tatap_muka': 'Pertemuan Tatap Muka ke Kantor',
                        'chat_only': 'Cukup Selesai via Chat'
                    },
                    setMetode(val) {
                        this.selectedMetode = val;
                        this.openMetode = false;
                        const gmeet = document.getElementById('gmeetGroup');
                        const jadwal = document.getElementById('jadwalGroup');
                        if (val === 'chat_only') {
                            if (gmeet) gmeet.style.display = 'none';
                            if (jadwal) jadwal.style.display = 'none';
                        } else if (val === 'tatap_muka') {
                            if (gmeet) gmeet.style.display = 'none';
                            if (jadwal) jadwal.style.display = 'block';
                        } else {
                            if (gmeet) gmeet.style.display = 'block';
                            if (jadwal) jadwal.style.display = 'block';
                        }
                    }
                }">
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Metode Penanganan</label>
                    <input type="hidden" name="metode_penanganan" :value="selectedMetode">
                    <div class="relative">
                        <button type="button" @click="openMetode = !openMetode" @click.outside="openMetode = false"
                                class="w-full rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 px-4 py-2.5 text-left text-sm text-gray-900 dark:text-white shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                            <span class="truncate" x-text="metodeLabels[selectedMetode]"></span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="openMetode ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="openMetode"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                             class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 space-y-0.5"
                             style="display: none;">
                            <template x-for="(label, key) in metodeLabels" :key="key">
                                <div @click="setMetode(key)"
                                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                    <span x-text="label"></span>
                                    <svg x-show="selectedMetode === key" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </template>
                        </div>
                    </div>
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
        const asnName = "{{ $konsultasi->nama_pemohon ?? ($konsultasi->asn->name ?? 'ASN Pemohon') }}";

        // Lightbox Controller
        let staffLightboxImages = [];
        let staffLightboxCurrentIndex = 0;
        let staffLightboxZoomed = false;

        function openStaffLightbox(images, index = 0) {
            if (typeof images === 'string') {
                try { images = JSON.parse(images); } catch(e) { images = [images]; }
            }
            if (!Array.isArray(images) || images.length === 0) return;

            staffLightboxImages = images;
            staffLightboxCurrentIndex = Math.max(0, Math.min(index, images.length - 1));
            staffLightboxZoomed = false;
            
            updateStaffLightboxUI();
            const modal = document.getElementById('staffLightboxModal');
            if (modal && modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeStaffLightbox() {
            const modal = document.getElementById('staffLightboxModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
            staffLightboxZoomed = false;
            document.getElementById('staffLightboxZoomContainer').style.transform = 'scale(1)';
        }

        function staffLightboxNext() {
            if (staffLightboxCurrentIndex < staffLightboxImages.length - 1) {
                staffLightboxCurrentIndex++;
                staffLightboxZoomed = false;
                updateStaffLightboxUI();
            }
        }

        function staffLightboxPrev() {
            if (staffLightboxCurrentIndex > 0) {
                staffLightboxCurrentIndex--;
                staffLightboxZoomed = false;
                updateStaffLightboxUI();
            }
        }

        function toggleStaffLightboxZoom() {
            staffLightboxZoomed = !staffLightboxZoomed;
            document.getElementById('staffLightboxZoomContainer').style.transform = staffLightboxZoomed ? 'scale(1.75)' : 'scale(1)';
        }

        function updateStaffLightboxUI() {
            const currentUrl = staffLightboxImages[staffLightboxCurrentIndex];
            const imgEl = document.getElementById('staffLightboxImg');
            const counterEl = document.getElementById('staffLightboxCounter');
            const downloadEl = document.getElementById('staffLightboxDownload');
            const prevBtn = document.getElementById('staffLightboxPrevBtn');
            const nextBtn = document.getElementById('staffLightboxNextBtn');
            const thumbContainer = document.getElementById('staffLightboxThumbnails');

            imgEl.src = currentUrl;
            counterEl.textContent = `${staffLightboxCurrentIndex + 1} / ${staffLightboxImages.length}`;
            downloadEl.href = currentUrl;

            document.getElementById('staffLightboxZoomContainer').style.transform = 'scale(1)';

            prevBtn.style.display = (staffLightboxImages.length > 1 && staffLightboxCurrentIndex > 0) ? 'flex' : 'none';
            nextBtn.style.display = (staffLightboxImages.length > 1 && staffLightboxCurrentIndex < staffLightboxImages.length - 1) ? 'flex' : 'none';

            if (staffLightboxImages.length > 1) {
                thumbContainer.style.display = 'flex';
                let thumbsHtml = '';
                staffLightboxImages.forEach((url, idx) => {
                    const isActive = idx === staffLightboxCurrentIndex;
                    thumbsHtml += `
                        <button type="button" onclick="staffLightboxCurrentIndex = ${idx}; updateStaffLightboxUI();" 
                            class="w-12 h-12 sm:w-14 sm:h-14 rounded-lg overflow-hidden shrink-0 transition-all duration-150 cursor-pointer border border-white/20 ${isActive ? 'ring-2 ring-blue-500 opacity-100 scale-105' : 'opacity-50 hover:opacity-80 scale-100'}">
                            <img src="${url}" class="w-full h-full object-cover">
                        </button>
                    `;
                });
                thumbContainer.innerHTML = thumbsHtml;
            } else {
                thumbContainer.style.display = 'none';
            }
        }

        window.addEventListener('keydown', (e) => {
            const modal = document.getElementById('staffLightboxModal');
            if (modal && !modal.classList.contains('hidden')) {
                if (e.key === 'Escape') closeStaffLightbox();
                if (e.key === 'ArrowRight') staffLightboxNext();
                if (e.key === 'ArrowLeft') staffLightboxPrev();
            }
        });

        function updateFilePreview(input) {
            const filePreview = document.getElementById('filePreview');
            const fileName = document.getElementById('fileName');
            if (input.files && input.files.length > 0) {
                fileName.textContent = input.files.length === 1 ? '📎 1 Berkas' : `📎 ${input.files.length} Berkas`;
                filePreview.classList.remove('hidden');
                filePreview.classList.add('flex');
            } else {
                filePreview.classList.add('hidden');
                filePreview.classList.remove('flex');
            }
        }

        function clearAttachments() {
            const fileInput = document.getElementById('attachmentInput');
            if (fileInput) fileInput.value = '';
            const filePreview = document.getElementById('filePreview');
            if (filePreview) {
                filePreview.classList.add('hidden');
                filePreview.classList.remove('flex');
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
                        clearAttachments();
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

        // Real-time Polling for Incoming Messages with WhatsApp-Style Grouping
        let lastMessageFingerprint = '';
        let lastMessageCount = 0;
        const isCurrentActiveStaff = @json($konsultasi->staff_id === Auth::id());
        
        async function fetchMessages() {
            if (!isCurrentActiveStaff) return;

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

                    // Group messages like WhatsApp
                    const grouped = [];
                    let currentGrp = null;

                    data.messages.forEach(msg => {
                        const path = msg.attachment_path || '';
                        const ext = path.split('.').pop().toLowerCase();
                        const isImg = !!path && (msg.attachment_type === 'image' || ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'].includes(ext));
                        const isVideo = !!path && (msg.attachment_type === 'video' || ['mp4', 'webm', 'mov', 'avi', 'mkv'].includes(ext));
                        const isOtherDoc = !!path && !isImg && !isVideo;
                        const hasNoText = !msg.message || msg.message.trim() === '';

                        const storageUrl = msg.attachment_url || (path.startsWith('http') ? path : ('/storage/' + path));

                        if (isImg && hasNoText && currentGrp && currentGrp.sender_type === msg.sender_type && currentGrp.images.length > 0) {
                            currentGrp.images.push(storageUrl);
                            currentGrp.latest_msg = msg;
                        } else {
                            if (currentGrp) grouped.push(currentGrp);
                            currentGrp = {
                                main_msg: msg,
                                latest_msg: msg,
                                sender_type: msg.sender_type,
                                sender_name: msg.sender ? msg.sender.name : null,
                                images: isImg ? [storageUrl] : [],
                                isVideo: isVideo,
                                isOtherDoc: isOtherDoc,
                                storageUrl: storageUrl
                            };
                        }
                    });
                    if (currentGrp) grouped.push(currentGrp);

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

                    // Window global storage for dynamically rendered message image groups
                    window._chatImageGroups = window._chatImageGroups || {};

                    grouped.forEach((grp, grpIdx) => {
                        const isStaff = grp.sender_type === 'staff';
                        const senderDisplayName = isStaff ? (grp.sender_name || 'Anda (Staf BKPSDM)') : asnName;
                        const dateLabel = getChatDateLabel(grp.main_msg.created_at);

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

                        // Save image group to window cache
                        window._chatImageGroups[grpIdx] = grp.images;

                        let imgGridHtml = '';
                        const imgCount = grp.images.length;
                        if (imgCount === 1) {
                            imgGridHtml = `
                                <div class="mt-1">
                                    <button type="button" onclick="openStaffLightbox(window._chatImageGroups[${grpIdx}], 0)" class="block w-full text-left rounded-xl overflow-hidden border border-white/20 cursor-pointer group relative">
                                        <img src="${grp.images[0]}" alt="Gambar" class="max-h-64 sm:max-h-72 w-full object-cover group-hover:scale-[1.01] transition duration-200">
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition"></div>
                                    </button>
                                </div>
                            `;
                        } else if (imgCount === 2) {
                            imgGridHtml = `
                                <div class="mt-1 grid grid-cols-2 gap-1 rounded-xl overflow-hidden border border-white/20">
                                    <button type="button" onclick="openStaffLightbox(window._chatImageGroups[${grpIdx}], 0)" class="block h-32 sm:h-36 w-full cursor-pointer group relative overflow-hidden text-left">
                                        <img src="${grp.images[0]}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                    </button>
                                    <button type="button" onclick="openStaffLightbox(window._chatImageGroups[${grpIdx}], 1)" class="block h-32 sm:h-36 w-full cursor-pointer group relative overflow-hidden text-left">
                                        <img src="${grp.images[1]}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                    </button>
                                </div>
                            `;
                        } else if (imgCount === 3) {
                            imgGridHtml = `
                                <div class="mt-1 grid grid-cols-2 gap-1 rounded-xl overflow-hidden border border-white/20">
                                    <button type="button" onclick="openStaffLightbox(window._chatImageGroups[${grpIdx}], 0)" class="block row-span-2 h-full w-full cursor-pointer group relative overflow-hidden text-left">
                                        <img src="${grp.images[0]}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                    </button>
                                    <button type="button" onclick="openStaffLightbox(window._chatImageGroups[${grpIdx}], 1)" class="block h-20 sm:h-24 w-full cursor-pointer group relative overflow-hidden text-left">
                                        <img src="${grp.images[1]}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                    </button>
                                    <button type="button" onclick="openStaffLightbox(window._chatImageGroups[${grpIdx}], 2)" class="block h-20 sm:h-24 w-full cursor-pointer group relative overflow-hidden text-left">
                                        <img src="${grp.images[2]}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                    </button>
                                </div>
                            `;
                        } else if (imgCount >= 4) {
                            const extra = imgCount - 3;
                            imgGridHtml = `
                                <div class="mt-1 grid grid-cols-2 gap-1 rounded-xl overflow-hidden border border-white/20">
                                    <button type="button" onclick="openStaffLightbox(window._chatImageGroups[${grpIdx}], 0)" class="block h-24 sm:h-28 w-full cursor-pointer group relative overflow-hidden text-left">
                                        <img src="${grp.images[0]}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                    </button>
                                    <button type="button" onclick="openStaffLightbox(window._chatImageGroups[${grpIdx}], 1)" class="block h-24 sm:h-28 w-full cursor-pointer group relative overflow-hidden text-left">
                                        <img src="${grp.images[1]}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                    </button>
                                    <button type="button" onclick="openStaffLightbox(window._chatImageGroups[${grpIdx}], 2)" class="block h-24 sm:h-28 w-full cursor-pointer group relative overflow-hidden text-left">
                                        <img src="${grp.images[2]}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                    </button>
                                    <button type="button" onclick="openStaffLightbox(window._chatImageGroups[${grpIdx}], 3)" class="relative block h-24 sm:h-28 w-full cursor-pointer group overflow-hidden text-left">
                                        <img src="${grp.images[3]}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                        ${imgCount > 4 ? `
                                            <div class="absolute inset-0 bg-black/65 group-hover:bg-black/75 backdrop-blur-xs flex flex-col items-center justify-center text-white font-extrabold text-base sm:text-lg transition">
                                                <span>+${extra}</span>
                                                <span class="text-[9px] text-slate-200 font-bold uppercase tracking-wider">Foto</span>
                                            </div>
                                        ` : `
                                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition flex items-center justify-center">
                                                <svg class="w-4 h-4 text-white/70 group-hover:scale-125 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                            </div>
                                        `}
                                    </button>
                                </div>
                            `;
                        }

                        let videoHtml = grp.isVideo ? `
                            <div class="mt-2.5 pt-2 border-t ${isStaff ? 'border-white/20' : 'border-slate-200'}">
                                <video controls class="max-h-60 rounded-xl w-full border border-slate-200"><source src="${grp.storageUrl}"></video>
                            </div>
                        ` : '';

                        let docHtml = grp.isOtherDoc ? `
                            <div class="mt-2.5 pt-2 border-t ${isStaff ? 'border-white/20' : 'border-slate-200'}">
                                <a href="${grp.storageUrl}" target="_blank" class="inline-flex items-center gap-2 p-2 bg-slate-100 rounded-xl text-xs text-indigo-600 font-bold hover:bg-slate-200 transition border border-slate-200">
                                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Unduh Lampiran Dokumen</span>
                                </a>
                            </div>
                        ` : '';

                        const createdTime = new Date(grp.latest_msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false });
                        const textMsg = (grp.main_msg.message && grp.main_msg.message.trim() !== '') ? `
                            <div class="text-sm whitespace-pre-line leading-relaxed mb-1.5">
                                ${grp.main_msg.message}
                            </div>
                        ` : '';

                        html += `
                            <div class="flex flex-col ${isStaff ? 'items-end' : 'items-start'}">
                                <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl px-4 py-3 shadow-xs relative ${isStaff ? 'bg-indigo-600 bg-theme-primary text-white rounded-tr-none' : 'bg-white text-slate-900 rounded-tl-none border border-slate-200'}">
                                    <div class="text-[11px] font-extrabold mb-1 ${isStaff ? 'text-blue-100 text-right' : 'text-indigo-600'}">
                                        ${senderDisplayName}
                                    </div>
                                    ${textMsg}
                                    ${imgGridHtml}
                                    ${videoHtml}
                                    ${docHtml}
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
