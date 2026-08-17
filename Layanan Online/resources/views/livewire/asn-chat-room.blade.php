<div class="w-full h-full flex flex-col space-y-3" 
    x-data="{ 
        showInfo: false,
        lightboxOpen: false,
        lightboxImages: [],
        lightboxIndex: 0,
        zoomLevel: 1,
        openLightbox(images, index = 0) {
            this.lightboxImages = images;
            this.lightboxIndex = index;
            this.zoomLevel = 1;
            this.lightboxOpen = true;
        },
        closeLightbox() {
            this.lightboxOpen = false;
            this.zoomLevel = 1;
        },
        nextImage() {
            if (this.lightboxIndex < this.lightboxImages.length - 1) {
                this.lightboxIndex++;
                this.zoomLevel = 1;
            }
        },
        prevImage() {
            if (this.lightboxIndex > 0) {
                this.lightboxIndex--;
                this.zoomLevel = 1;
            }
        },
        toggleZoom() {
            this.zoomLevel = this.zoomLevel === 1 ? 1.75 : 1;
        }
    }"
    @keydown.window.escape="closeLightbox()"
    @keydown.window.arrow-right="if (lightboxOpen) nextImage()"
    @keydown.window.arrow-left="if (lightboxOpen) prevImage()"
>

    <!-- Top Profile Header (Royal Blue #2b4bab Theme) -->
    <div class="bg-[#2b4bab] text-white rounded-2xl p-3.5 sm:p-4 shadow-md flex items-center justify-between gap-3">
        
        <!-- Left: Staff Profile Avatar & Information -->
        <div class="flex items-center gap-3 min-w-0">
            <div class="relative shrink-0">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white text-[#2b4bab] font-extrabold text-xs sm:text-base flex items-center justify-center shadow-md uppercase border-2 border-blue-200">
                    {{ substr($konsultasi->staff->name ?? ($konsultasi->bidang->nama_bidang ?? 'BK'), 0, 2) }}
                </div>
                <span class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-400 border-2 border-[#2b4bab] rounded-full" title="Online"></span>
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="font-extrabold text-xs sm:text-base text-white leading-tight truncate">
                        {{ $konsultasi->staff->name ?? 'Staf Pelaksana BKPSDM' }}
                    </h2>
                    <span class="px-2 py-0.5 text-[9px] sm:text-[10px] font-extrabold rounded-md bg-white/20 text-blue-100 backdrop-blur-xs border border-white/20 shrink-0">
                        Staf Penanggung Jawab
                    </span>
                </div>
                <p class="text-[11px] sm:text-xs text-blue-100 font-medium mt-0.5 flex items-center gap-1.5 opacity-90 truncate">
                    <i class="fa-solid fa-building-columns text-blue-200 text-[10px]"></i>
                    <span class="truncate">{{ $konsultasi->bidang->nama_bidang ?? 'Bidang Layanan Kepegawaian' }}</span>
                </p>
            </div>
        </div>

        <!-- Right: Status Badge & Detail Tiket Button -->
        <div class="flex items-center gap-2 shrink-0">
            @php
                $statusColors = [
                    'submitted' => 'bg-amber-400 text-slate-950 border-amber-300',
                    'in_chat' => 'bg-blue-300 text-slate-950 border-blue-200',
                    'scheduled_gmeet' => 'bg-purple-300 text-purple-950 border-purple-200',
                    'scheduled_office' => 'bg-indigo-300 text-indigo-950 border-indigo-200',
                    'closed' => 'bg-emerald-400 text-slate-950 border-emerald-300',
                ];
                $statusLabels = [
                    'submitted' => 'Permohonan Baru',
                    'in_chat' => 'Sesi Chat Aktif',
                    'scheduled_gmeet' => 'Google Meet Online',
                    'scheduled_office' => 'Tatap Muka di Kantor',
                    'closed' => 'Selesai (Ditutup)',
                ];
            @endphp
            <span class="hidden sm:inline-block px-3 py-1 text-xs font-extrabold rounded-full border shadow-xs {{ $statusColors[$konsultasi->status] ?? 'bg-white text-slate-800' }}">
                {{ $statusLabels[$konsultasi->status] ?? strtoupper($konsultasi->status) }}
            </span>

            <button type="button" @click="showInfo = !showInfo" class="px-3 sm:px-3.5 py-2 bg-white/15 hover:bg-white/25 text-white font-extrabold text-xs rounded-xl transition flex items-center gap-1.5 backdrop-blur-xs border border-white/20 cursor-pointer">
                <i class="fa-solid fa-circle-info text-blue-200"></i>
                <span class="hidden sm:inline">Detail Tiket</span>
            </button>
        </div>
    </div>

    <!-- Collapsible Ticket Detail Information Card (Light Theme) -->
    <div x-show="showInfo" x-transition class="bg-slate-50 text-slate-900 rounded-2xl p-5 shadow-md border border-slate-200 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-200 pb-3">
            <div class="flex items-center gap-2">
                <span class="font-mono text-xs font-extrabold text-[#2b4bab] bg-blue-100/80 px-2.5 py-1 rounded-lg border border-blue-200 shadow-xs">
                    {{ $konsultasi->kode_tiket }}
                </span>
                <span class="text-xs font-bold text-slate-500">Diajukan: {{ $konsultasi->created_at->format('d M Y - H:i') }} WIB</span>
            </div>
            <button @click="showInfo = false" class="text-slate-400 hover:text-slate-700 text-xs font-bold cursor-pointer transition">✕ Tutup</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-2xs">
                <span class="text-slate-400 block text-[11px] uppercase font-bold tracking-wider mb-0.5">Topik Kategori</span>
                <span class="font-extrabold text-sm text-[#2b4bab]">{{ $konsultasi->kategori->nama_kategori ?? 'Umum' }}</span>
            </div>
            <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-2xs">
                <span class="text-slate-400 block text-[11px] uppercase font-bold tracking-wider mb-0.5">Judul Konsultasi</span>
                <span class="font-extrabold text-sm text-slate-800">{{ $konsultasi->judul }}</span>
            </div>
            <div class="md:col-span-2 bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs">
                <span class="text-slate-400 block text-[11px] uppercase font-bold tracking-wider mb-1">Deskripsi Permasalahan Awal</span>
                <p class="text-slate-700 leading-relaxed whitespace-pre-line text-xs font-medium">{{ $konsultasi->deskripsi }}</p>
            </div>
        </div>

        <!-- Banner Informasi Penanganan / Pertemuan jika ada -->
        @if($konsultasi->jadwal_pertemuan || $konsultasi->catatan_staff)
            <div class="p-4 bg-gradient-to-r from-blue-50 to-indigo-50/70 rounded-xl border border-blue-200 shadow-2xs space-y-2">
                <div class="flex items-center gap-2 font-extrabold text-xs text-[#2b4bab] uppercase tracking-wider">
                    <i class="fa-solid fa-calendar-check text-[#2b4bab]"></i>
                    <span>Informasi Penanganan Pertemuan</span>
                </div>
                @if($konsultasi->jadwal_pertemuan)
                    <p class="text-xs font-bold text-slate-800">
                        Jadwal Pertemuan: <span class="text-blue-700 font-extrabold">{{ $konsultasi->jadwal_pertemuan->format('d M Y - H:i') }} WIB</span>
                    </p>
                @endif
                @if($konsultasi->catatan_staff)
                    <p class="text-xs text-slate-600 font-medium">Catatan Staf: {{ $konsultasi->catatan_staff }}</p>
                @endif
                @if($konsultasi->link_gmeet)
                    <a href="{{ $konsultasi->link_gmeet }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#2b4bab] hover:bg-[#1e3b8a] text-white font-extrabold text-xs rounded-xl shadow-md transition mt-1 no-underline">
                        <i class="fa-solid fa-video text-blue-200"></i>
                        <span>Klik Masuk Ruang Google Meet Online</span>
                    </a>
                @endif
            </div>
        @endif
    </div>

    <!-- Live Chat Canvas Area (Strict Flex-1 Min-H-0 Container) -->
    <div class="flex-1 min-h-0 bg-slate-100 rounded-2xl shadow-inner border border-slate-200 flex flex-col overflow-hidden relative">
        
        <!-- Chat Messages Area -->
        <div wire:poll.3s="$refresh" id="asnChatContainer" class="flex-1 p-4 sm:p-6 overflow-y-auto space-y-3.5">
            
            <!-- Date Divider -->
            <div class="flex justify-center my-2">
                <span class="px-3.5 py-1 bg-slate-700/80 backdrop-blur-md text-white text-[11px] font-bold rounded-full shadow-xs uppercase tracking-wider">
                    Sesi Chat &bull; BKPSDM Banjarnegara
                </span>
            </div>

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
                    $senderType = $group['sender_type'];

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

                <div wire:key="msg-group-{{ $mainMsg->id }}" class="flex flex-col {{ $senderType === 'asn' ? 'items-end' : 'items-start' }}">
                    <div class="max-w-[85%] sm:max-w-[70%] rounded-2xl px-3.5 py-3 shadow-xs relative {{ $senderType === 'asn' ? 'bg-[#2b4bab] text-white rounded-tr-none' : 'bg-white text-slate-900 rounded-tl-none border border-slate-200' }}">
                        
                        <!-- Sender Name -->
                        <div class="text-[11px] font-extrabold mb-1 {{ $senderType === 'asn' ? 'text-blue-100 text-right' : 'text-[#2b4bab]' }}">
                            {{ $senderType === 'asn' ? ($konsultasi->nama_pemohon ?? 'Anda (ASN)') : ($mainMsg->sender->name ?? ($konsultasi->staff->name ?? 'Staf Pelaksana BKPSDM')) }}
                        </div>

                        <!-- Message Text Content (if present) -->
                        @if(trim((string)$mainMsg->message) !== '')
                            <div class="text-sm leading-relaxed whitespace-pre-line mb-1.5">
                                {{ $mainMsg->message }}
                            </div>
                            @if(str_contains($mainMsg->message, 'KONSULTASI TELAH SELESAI') || str_contains(strtolower($mainMsg->message), 'survei'))
                                <div class="mt-2.5 pt-2 border-t border-slate-200/80">
                                    <a href="{{ $surveyUrl }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold rounded-xl shadow-md transition no-underline my-1">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Isi Web Survei Kepuasan</span>
                                        <i class="fa-solid fa-arrow-right-long text-[10px]"></i>
                                    </a>
                                </div>
                            @endif
                        @endif

                        <!-- Image Grid Gallery (WhatsApp/Telegram Style) -->
                        @if($imgCount > 0)
                            @php
                                $imgUrls = array_values(array_map(function($m) {
                                    return $m->attachment_url ?? ('/storage/' . ($m->attachment_path ?? ''));
                                }, $imgList));
                            @endphp
                            <div class="mt-1">
                                @if($imgCount === 1)
                                    <!-- Single Image -->
                                    <button type="button" @click="openLightbox({{ json_encode($imgUrls) }}, 0)" class="block w-full text-left rounded-xl overflow-hidden border border-white/20 cursor-pointer group relative">
                                        <img wire:key="img-{{ $imgList[0]->id }}" src="{{ $imgList[0]->attachment_url }}" alt="Gambar" class="max-h-64 sm:max-h-72 w-full object-cover group-hover:scale-[1.01] transition duration-200">
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition"></div>
                                    </button>
                                @elseif($imgCount === 2)
                                    <!-- 2 Images Grid -->
                                    <div class="grid grid-cols-2 gap-1 rounded-xl overflow-hidden border border-white/20">
                                        @foreach($imgList as $idx => $img)
                                            <button type="button" @click="openLightbox({{ json_encode($imgUrls) }}, {{ $idx }})" class="block h-32 sm:h-36 w-full cursor-pointer group relative overflow-hidden text-left">
                                                <img wire:key="img-{{ $img->id }}" src="{{ $img->attachment_url }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                            </button>
                                        @endforeach
                                    </div>
                                @elseif($imgCount === 3)
                                    <!-- 3 Images Grid -->
                                    <div class="grid grid-cols-2 gap-1 rounded-xl overflow-hidden border border-white/20">
                                        <button type="button" @click="openLightbox({{ json_encode($imgUrls) }}, 0)" class="block row-span-2 h-full w-full cursor-pointer group relative overflow-hidden text-left">
                                            <img wire:key="img-{{ $imgList[0]->id }}" src="{{ $imgList[0]->attachment_url }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                        </button>
                                        <button type="button" @click="openLightbox({{ json_encode($imgUrls) }}, 1)" class="block h-20 sm:h-24 w-full cursor-pointer group relative overflow-hidden text-left">
                                            <img wire:key="img-{{ $imgList[1]->id }}" src="{{ $imgList[1]->attachment_url }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                        </button>
                                        <button type="button" @click="openLightbox({{ json_encode($imgUrls) }}, 2)" class="block h-20 sm:h-24 w-full cursor-pointer group relative overflow-hidden text-left">
                                            <img wire:key="img-{{ $imgList[2]->id }}" src="{{ $imgList[2]->attachment_url }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                        </button>
                                    </div>
                                @else
                                    <!-- 4 or More Images Grid (Max 4 displayed, 4th image shows +N overlay) -->
                                    <div class="grid grid-cols-2 gap-1 rounded-xl overflow-hidden border border-white/20">
                                        @foreach(array_slice($imgList, 0, 3) as $idx => $img)
                                            <button type="button" @click="openLightbox({{ json_encode($imgUrls) }}, {{ $idx }})" class="block h-24 sm:h-28 w-full cursor-pointer group relative overflow-hidden text-left">
                                                <img wire:key="img-{{ $img->id }}" src="{{ $img->attachment_url }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition"></div>
                                            </button>
                                        @endforeach

                                        <!-- 4th Image with +N Overlay -->
                                        <button type="button" @click="openLightbox({{ json_encode($imgUrls) }}, 3)" class="relative block h-24 sm:h-28 w-full cursor-pointer group overflow-hidden text-left">
                                            <img wire:key="img-{{ $imgList[3]->id }}" src="{{ $imgList[3]->attachment_url }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-200">
                                            @if($imgCount > 4)
                                                <div class="absolute inset-0 bg-black/65 group-hover:bg-black/75 backdrop-blur-xs flex flex-col items-center justify-center text-white font-extrabold text-base sm:text-lg transition">
                                                    <span>+{{ $imgCount - 3 }}</span>
                                                    <span class="text-[9px] text-slate-200 font-bold uppercase tracking-wider">Foto</span>
                                                </div>
                                            @else
                                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition flex items-center justify-center">
                                                    <i class="fa-solid fa-expand text-white/70 text-xs group-hover:scale-125 transition"></i>
                                                </div>
                                            @endif
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Video Attachment (if any) -->
                        @if($group['isVideo'])
                            <div class="mt-2">
                                <video controls class="max-h-60 rounded-xl w-full border border-slate-200">
                                    <source src="{{ $mainMsg->attachment_url }}">
                                </video>
                            </div>
                        @endif

                        <!-- Document Attachment (if any) -->
                        @if($group['isOtherDoc'])
                            @php $docExt = strtolower(pathinfo($mainMsg->attachment_path, PATHINFO_EXTENSION)); @endphp
                            <div class="mt-2">
                                <a href="{{ $mainMsg->attachment_url }}" target="_blank" class="inline-flex items-center gap-2 p-2 bg-slate-100 rounded-xl text-xs text-[#2b4bab] font-bold hover:bg-slate-200 transition border border-slate-200">
                                    <i class="fa-solid fa-paperclip text-[#2b4bab]"></i>
                                    <span>Unduh Berkas Lampiran ({{ strtoupper($docExt) }})</span>
                                </a>
                            </div>
                        @endif

                        <!-- Timestamp & Status Checkmark -->
                        <div class="flex items-center justify-end gap-1 text-[10px] {{ $senderType === 'asn' ? 'text-blue-100' : 'text-slate-400' }} mt-1.5">
                            <span>{{ $latestMsg->created_at->format('H:i') }}</span>
                            @if($senderType === 'asn')
                                <span class="font-bold text-white">✓✓</span>
                            @endif
                        </div>

                    </div>
                </div>
            @endforeach

        </div>

        <!-- Chat Input Bar -->
        @if($konsultasi->status !== 'closed')
            <form wire:key="asn-chat-form-{{ $konsultasi->kode_tiket }}" wire:submit="sendMessage" class="p-3 bg-white border-t border-slate-200 flex items-center gap-2.5 shrink-0">
                <label class="cursor-pointer p-2.5 rounded-full hover:bg-slate-100 text-slate-500 hover:text-[#2b4bab] transition shrink-0 relative" title="Lampirkan Beberapa Gambar / Dokumen (Maks. 10MB)">
                    <i wire:loading.remove wire:target="attachments" class="fa-solid fa-paperclip text-lg"></i>
                    <i wire:loading wire:target="attachments" class="fa-solid fa-circle-notch fa-spin text-lg text-blue-600"></i>
                    <input type="file" wire:model.live="attachments" multiple accept="image/png,image/jpeg,image/jpg,image/webp,image/gif,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" class="hidden">
                </label>

                <div wire:loading wire:target="attachments" class="text-xs font-bold text-blue-600 animate-pulse">
                    Mengunggah berkas...
                </div>

                @error('attachments.*')
                    <div class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded-lg border border-red-200">
                        {{ $message }}
                    </div>
                @enderror

                @if(!empty($attachments))
                    @php
                        $count = count($attachments);
                        $firstFile = $attachments[0];
                        $firstTempUrl = null;
                        try {
                            if (str_contains($firstFile->getMimeType(), 'image')) {
                                $firstTempUrl = $firstFile->temporaryUrl();
                            }
                        } catch (\Throwable $e) {}
                    @endphp

                    <div wire:loading.remove wire:target="attachments" class="flex items-center gap-1.5 bg-blue-50/90 text-[#2b4bab] pl-1.5 pr-2 py-1 rounded-xl border border-blue-200 shadow-xs shrink-0 max-w-[130px] sm:max-w-[150px]">
                        @if($firstTempUrl)
                            <img src="{{ $firstTempUrl }}" class="w-6 h-6 rounded-lg object-cover border border-blue-300 shrink-0">
                        @else
                            <i class="fa-solid fa-paperclip text-xs text-[#2b4bab] shrink-0 ml-1"></i>
                        @endif

                        <span class="text-[11px] font-extrabold truncate flex-1 min-w-0">
                            {{ $count > 1 ? "$count Berkas" : "1 Berkas" }}
                        </span>

                        <button type="button" wire:click="$set('attachments', [])" class="w-4 h-4 rounded-full bg-red-100 hover:bg-red-500 text-red-600 hover:text-white flex items-center justify-center text-[9px] font-bold transition shrink-0 cursor-pointer" title="Batalkan Lampiran">✕</button>
                    </div>
                @endif

                <input type="text" wire:key="asn-msg-input-{{ $konsultasi->kode_tiket }}" wire:model="message" placeholder="Ketik pesan konsultasi..." class="flex-1 rounded-xl border-slate-200 text-sm p-3 focus:ring-[#2b4bab] focus:border-[#2b4bab]">

                <button type="submit" wire:loading.attr="disabled" wire:target="sendMessage" class="px-5 py-3 bg-[#2b4bab] hover:bg-[#1e3b8a] text-white font-extrabold text-xs rounded-xl shadow-md transition flex items-center gap-1.5 shrink-0 cursor-pointer disabled:opacity-50">
                    <span wire:loading.remove wire:target="sendMessage">Kirim</span>
                    <span wire:loading wire:target="sendMessage">Mengirim...</span>
                    <i wire:loading.remove wire:target="sendMessage" class="fa-solid fa-paper-plane"></i>
                    <i wire:loading wire:target="sendMessage" class="fa-solid fa-circle-notch fa-spin"></i>
                </button>
            </form>
        @else
            <div class="p-4 bg-gradient-to-r from-emerald-50 to-teal-50 border-t border-emerald-200 flex flex-col sm:flex-row items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-3 text-left">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-lg shrink-0 shadow-sm">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-extrabold text-emerald-950">Konsultasi Telah Selesai</h4>
                        <p class="text-[11px] text-emerald-800 font-medium">Terima kasih telah berkonsultasi. Mohon kesediaannya untuk mengisi survei kepuasan layanan kami.</p>
                    </div>
                </div>
                <a href="{{ $surveyUrl }}" target="_blank" class="w-full sm:w-auto px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-xl shadow-md transition flex items-center justify-center gap-2 shrink-0 no-underline cursor-pointer">
                    <span>Isi Web Survei Kepuasan</span>
                    <i class="fa-solid fa-arrow-right-long text-xs"></i>
                </a>
            </div>
        @endif

    </div>

    <script>
        function scrollToBottomAsn(force = false) {
            const container = document.getElementById('asnChatContainer');
            if (container) {
                if (force) {
                    container.scrollTop = container.scrollHeight;
                } else {
                    const isNearBottom = (container.scrollHeight - container.scrollTop - container.clientHeight < 150);
                    if (isNearBottom) {
                        container.scrollTop = container.scrollHeight;
                    }
                }
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            scrollToBottomAsn(true);
            setTimeout(() => scrollToBottomAsn(true), 50);
            setTimeout(() => scrollToBottomAsn(true), 200);
            setTimeout(() => scrollToBottomAsn(true), 500);
        });

        window.addEventListener('load', () => {
            scrollToBottomAsn(true);
            setTimeout(() => scrollToBottomAsn(true), 150);
        });

        window.addEventListener('scroll-chat-to-bottom', () => {
            scrollToBottomAsn(true);
            setTimeout(() => scrollToBottomAsn(true), 100);
            setTimeout(() => scrollToBottomAsn(true), 300);
        });

        document.addEventListener('livewire:init', () => {
            scrollToBottomAsn(true);
            Livewire.hook('morph.updated', () => {
                scrollToBottomAsn(false);
            });
            Livewire.on('messageSent', () => {
                setTimeout(() => {
                    scrollToBottomAsn(true);
                }, 50);
                setTimeout(() => {
                    scrollToBottomAsn(true);
                }, 200);
            });
        });
    </script>

    <!-- WhatsApp-Style Fullscreen Image Lightbox Modal -->
    <template x-teleport="body">
        <div x-show="lightboxOpen" 
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="fixed inset-0 z-[999999] bg-slate-950/60 backdrop-blur-2xl flex flex-col justify-between select-none"
             style="display: none;">
            
            <!-- Top Controls Bar -->
            <div class="flex items-center justify-between px-4 sm:px-6 py-4 bg-gradient-to-b from-black/60 to-transparent text-white z-20">
                <div class="flex items-center gap-3">
                    <button type="button" @click="closeLightbox()" class="p-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition cursor-pointer backdrop-blur-md" title="Tutup (Esc)">
                        <i class="fa-solid fa-arrow-left text-lg"></i>
                    </button>
                    <div class="text-sm font-bold tracking-wide px-3 py-1 bg-white/10 rounded-full backdrop-blur-md border border-white/10">
                        <span x-text="lightboxIndex + 1"></span> / <span x-text="lightboxImages.length"></span>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <!-- Zoom Toggle -->
                    <button type="button" @click="toggleZoom()" class="p-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition cursor-pointer backdrop-blur-md" title="Zoom In/Out">
                        <i :class="zoomLevel === 1 ? 'fa-solid fa-magnifying-glass-plus' : 'fa-solid fa-magnifying-glass-minus'" class="text-base"></i>
                    </button>

                    <!-- Download Button -->
                    <a :href="lightboxImages[lightboxIndex]" target="_blank" download class="p-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition no-underline flex items-center justify-center backdrop-blur-md" title="Unduh Gambar">
                        <i class="fa-solid fa-download text-base"></i>
                    </a>

                    <!-- Close Button -->
                    <button type="button" @click="closeLightbox()" class="p-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition cursor-pointer backdrop-blur-md" title="Tutup (Esc)">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Main Image Container -->
            <div class="flex-1 flex items-center justify-center p-2 sm:p-4 relative overflow-hidden" @click.self="closeLightbox()">
                
                <!-- Left Arrow (Prev) -->
                <button type="button" 
                        x-show="lightboxImages.length > 1 && lightboxIndex > 0" 
                        @click.stop="prevImage()" 
                        class="absolute left-3 sm:left-6 z-20 w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-black/40 hover:bg-black/70 border border-white/20 text-white flex items-center justify-center transition cursor-pointer shadow-2xl backdrop-blur-md">
                    <i class="fa-solid fa-chevron-left text-lg sm:text-xl"></i>
                </button>

                <!-- Active Image with Smooth Zoom and Pan -->
                <div class="max-w-full max-h-full flex items-center justify-center overflow-auto transition-transform duration-250 ease-out" :style="'transform: scale(' + zoomLevel + ')'">
                    <img :src="lightboxImages[lightboxIndex]" 
                         alt="Preview Foto" 
                         class="max-h-[82vh] sm:max-h-[88vh] max-w-[94vw] w-auto h-auto object-contain rounded-2xl shadow-2xl transition duration-200 pointer-events-auto border border-white/10">
                </div>

                <!-- Right Arrow (Next) -->
                <button type="button" 
                        x-show="lightboxImages.length > 1 && lightboxIndex < lightboxImages.length - 1" 
                        @click.stop="nextImage()" 
                        class="absolute right-3 sm:right-6 z-20 w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-black/40 hover:bg-black/70 border border-white/20 text-white flex items-center justify-center transition cursor-pointer shadow-2xl backdrop-blur-md">
                    <i class="fa-solid fa-chevron-right text-lg sm:text-xl"></i>
                </button>
            </div>

            <!-- Bottom Thumbnails Strip (WhatsApp style) -->
            <div x-show="lightboxImages.length > 1" class="p-3.5 bg-gradient-to-t from-black/60 to-transparent flex items-center justify-center gap-2.5 overflow-x-auto z-20">
                <template x-for="(img, idx) in lightboxImages" :key="idx">
                    <button type="button" 
                            @click="lightboxIndex = idx; zoomLevel = 1"
                            :class="lightboxIndex === idx ? 'ring-2 ring-blue-400 opacity-100 scale-110 shadow-lg' : 'opacity-40 hover:opacity-80 scale-100'"
                            class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl overflow-hidden shrink-0 transition-all duration-200 cursor-pointer border border-white/20 bg-black/30 backdrop-blur-xs">
                        <img :src="img" class="w-full h-full object-cover">
                    </button>
                </template>
            </div>

        </div>
    </template>

</div>
