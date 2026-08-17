<div wire:poll.3s="$refresh" class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        
        <!-- Telegram Blue Top Bar Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#0088CC] text-white p-5 rounded-2xl shadow-md border border-sky-400/30">
            <div class="flex items-center gap-3">
                <a href="{{ route('staff.konsultasi.index') }}" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition shrink-0" title="Kembali ke Daftar">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>

                <!-- ASN Pemohon Profile Avatar & Info (Telegram Style) -->
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-11 h-11 rounded-full bg-white text-[#0088CC] font-extrabold text-base flex items-center justify-center shadow-md uppercase border-2 border-sky-200">
                            {{ substr($konsultasi->nama_pemohon ?? ($konsultasi->asn->name ?? 'ASN'), 0, 2) }}
                        </div>
                        <span class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-emerald-400 border-2 border-[#0088CC] rounded-full" title="Active ASN"></span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-extrabold text-base text-white leading-tight">
                                {{ $konsultasi->nama_pemohon ?? ($konsultasi->asn->name ?? 'ASN Pemohon') }}
                            </h2>
                            <span class="font-mono text-xs font-bold text-sky-100 bg-white/20 px-2 py-0.5 rounded border border-white/20">
                                {{ $konsultasi->kode_tiket }}
                            </span>
                        </div>
                        <p class="text-xs text-sky-100 font-medium mt-0.5 flex items-center gap-1 opacity-90">
                            <span>Instansi: {{ $konsultasi->instansi_pemohon ?? 'OPD Kabupaten Banjarnegara' }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons for Staff -->
            <div class="flex items-center gap-2">
                @if($konsultasi->status !== 'closed')
                    <button type="button" wire:click="$set('showScheduleModal', true)" class="px-4 py-2.5 bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold text-xs rounded-xl transition shadow-md flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Atur Metode Pertemuan</span>
                    </button>
                    <button type="button" wire:confirm="Akhiri dan selesaikan konsultasi ini?" wire:click="closeKonsultasi" class="px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs rounded-xl transition shadow-md flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Selesaikan Konsultasi</span>
                    </button>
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
            @endphp

            @foreach($groupedMessages as $group)
                @php
                    $mainMsg = $group['main_msg'];
                    $latestMsg = $group['latest_msg'];
                    $imgList = $group['images'];
                    $imgCount = count($imgList);
                    $senderType = $group['sender_type'];
                @endphp

                <div wire:key="msg-group-{{ $mainMsg->id }}" class="flex flex-col {{ $senderType === 'staff' ? 'items-end' : 'items-start' }}">
                    <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl px-3.5 py-3 shadow-sm relative {{ $senderType === 'staff' ? 'bg-[#2AABEE] text-white rounded-tr-none' : 'bg-white text-slate-900 rounded-tl-none border border-slate-200' }}">
                        <div class="text-[11px] font-extrabold mb-1 {{ $senderType === 'staff' ? 'text-sky-100 text-right' : 'text-[#0088CC]' }}">
                            {{ $senderType === 'staff' ? ($mainMsg->sender->name ?? 'Anda (Staf BKPSDM)') : ($konsultasi->nama_pemohon ?? 'ASN Pemohon') }}
                        </div>

                        <!-- Message Text Content (if present) -->
                        @if(trim((string)$mainMsg->message) !== '')
                            <div class="text-sm leading-relaxed whitespace-pre-line mb-1.5">
                                {{ $mainMsg->message }}
                            </div>
                        @endif

                        <!-- Image Grid Gallery (WhatsApp/Telegram Style) -->
                        @if($imgCount > 0)
                            <div class="mt-1">
                                @if($imgCount === 1)
                                    <!-- Single Image -->
                                    <a href="{{ $imgList[0]->attachment_url }}" target="_blank" class="block rounded-xl overflow-hidden border border-white/20">
                                        <img wire:key="img-{{ $imgList[0]->id }}" src="{{ $imgList[0]->attachment_url }}" alt="Gambar" class="max-h-64 sm:max-h-72 w-full object-cover hover:opacity-95 transition">
                                    </a>
                                @elseif($imgCount === 2)
                                    <!-- 2 Images Grid -->
                                    <div class="grid grid-cols-2 gap-1 rounded-xl overflow-hidden border border-white/20">
                                        @foreach($imgList as $img)
                                            <a href="{{ $img->attachment_url }}" target="_blank" class="block">
                                                <img wire:key="img-{{ $img->id }}" src="{{ $img->attachment_url }}" class="h-32 sm:h-36 w-full object-cover hover:opacity-95 transition">
                                            </a>
                                        @endforeach
                                    </div>
                                @elseif($imgCount === 3)
                                    <!-- 3 Images Grid -->
                                    <div class="grid grid-cols-2 gap-1 rounded-xl overflow-hidden border border-white/20">
                                        <a href="{{ $imgList[0]->attachment_url }}" target="_blank" class="block row-span-2">
                                            <img wire:key="img-{{ $imgList[0]->id }}" src="{{ $imgList[0]->attachment_url }}" class="h-full w-full object-cover hover:opacity-95 transition">
                                        </a>
                                        <a href="{{ $imgList[1]->attachment_url }}" target="_blank" class="block">
                                            <img wire:key="img-{{ $imgList[1]->id }}" src="{{ $imgList[1]->attachment_url }}" class="h-20 sm:h-24 w-full object-cover hover:opacity-95 transition">
                                        </a>
                                        <a href="{{ $imgList[2]->attachment_url }}" target="_blank" class="block">
                                            <img wire:key="img-{{ $imgList[2]->id }}" src="{{ $imgList[2]->attachment_url }}" class="h-20 sm:h-24 w-full object-cover hover:opacity-95 transition">
                                        </a>
                                    </div>
                                @else
                                    <!-- 4 or More Images Grid (Max 4 displayed, 4th image shows +N overlay) -->
                                    <div class="grid grid-cols-2 gap-1 rounded-xl overflow-hidden border border-white/20">
                                        @foreach(array_slice($imgList, 0, 3) as $img)
                                            <a href="{{ $img->attachment_url }}" target="_blank" class="block">
                                                <img wire:key="img-{{ $img->id }}" src="{{ $img->attachment_url }}" class="h-24 sm:h-28 w-full object-cover hover:opacity-95 transition">
                                            </a>
                                        @endforeach

                                        <!-- 4th Image with +N Overlay -->
                                        <div class="relative block h-24 sm:h-28">
                                            <img wire:key="img-{{ $imgList[3]->id }}" src="{{ $imgList[3]->attachment_url }}" class="h-full w-full object-cover">
                                            <a href="{{ $imgList[3]->attachment_url }}" target="_blank" class="absolute inset-0 bg-black/65 hover:bg-black/75 backdrop-blur-xs flex flex-col items-center justify-center text-white font-extrabold text-base sm:text-lg transition no-underline">
                                                @if($imgCount > 4)
                                                    <span>+{{ $imgCount - 3 }}</span>
                                                    <span class="text-[9px] text-slate-200 font-bold uppercase tracking-wider">Foto</span>
                                                @else
                                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-2V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                                @endif
                                            </a>
                                        </div>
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
                                <a href="{{ $mainMsg->attachment_url }}" target="_blank" class="inline-flex items-center gap-2 p-2 bg-slate-100 dark:bg-slate-800 rounded-xl text-xs text-[#0088CC] font-bold hover:bg-slate-200 transition border border-slate-200">
                                    <svg class="w-4 h-4 text-[#0088CC]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Unduh Lampiran Dokumen ({{ strtoupper($docExt) }})</span>
                                </a>
                            </div>
                        @endif

                        <!-- Timestamp & Status Checkmark -->
                        <div class="flex items-center justify-end gap-1 text-[10px] {{ $senderType === 'staff' ? 'text-sky-100' : 'text-slate-400' }} mt-1.5">
                            <span>{{ $latestMsg->created_at->format('H:i') }}</span>
                            @if($senderType === 'staff')
                                <span class="font-bold text-white">✓✓</span>
                            @endif
                        </div>

                    </div>
                </div>
            @endforeach
                </div>

                <!-- Input Form Livewire Telegram Style -->
                @if($konsultasi->status !== 'closed')
                    <form wire:key="staff-chat-form-{{ $konsultasi->id }}" wire:submit="sendMessage" class="p-3 bg-white border-t border-slate-200 flex items-center gap-2.5">
                        <label class="cursor-pointer p-2.5 rounded-full hover:bg-slate-100 text-slate-500 hover:text-[#0088CC] transition shrink-0 relative" title="Lampirkan Beberapa Gambar / Dokumen (Maks. 2MB)">
                            <svg wire:loading.remove wire:target="attachments" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            <svg wire:loading wire:target="attachments" class="w-6 h-6 animate-spin text-[#0088CC]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            <input type="file" wire:model.live="attachments" multiple accept="image/png,image/jpeg,image/jpg,image/webp,image/gif,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" class="hidden">
                        </label>

                        <div wire:loading wire:target="attachments" class="text-xs font-bold text-[#0088CC] animate-pulse">
                            Mengunggah berkas...
                        </div>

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

                            <div wire:loading.remove wire:target="attachments" class="flex items-center gap-1.5 bg-sky-50 text-[#0088CC] pl-1.5 pr-2 py-1 rounded-xl border border-sky-200 shadow-xs shrink-0 max-w-[130px] sm:max-w-[150px]">
                                @if($firstTempUrl)
                                    <img src="{{ $firstTempUrl }}" class="w-6 h-6 rounded-lg object-cover border border-sky-300 shrink-0">
                                @else
                                    <svg class="w-4 h-4 text-[#0088CC] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                @endif

                                <span class="text-[11px] font-extrabold truncate flex-1 min-w-0">
                                    {{ $count > 1 ? "$count Berkas" : "1 Berkas" }}
                                </span>

                                <button type="button" wire:click="$set('attachments', [])" class="w-4 h-4 rounded-full bg-red-100 hover:bg-red-500 text-red-600 hover:text-white flex items-center justify-center text-[9px] font-bold transition shrink-0 cursor-pointer" title="Batalkan Lampiran">✕</button>
                            </div>
                        @endif

                        <input type="text" wire:key="staff-msg-input-{{ $konsultasi->id }}" wire:model.live="message" placeholder="Ketik balasan pesan untuk ASN..." class="flex-1 rounded-xl border-slate-200 text-sm p-3 focus:ring-[#0088CC] focus:border-[#0088CC]">
                        <button type="submit" wire:loading.attr="disabled" class="px-5 py-3 bg-[#0088CC] hover:bg-[#0077B5] text-white font-extrabold text-xs rounded-xl shadow-md transition flex items-center gap-1.5 shrink-0 disabled:opacity-50">
                            <span wire:loading.remove wire:target="sendMessage">Kirim</span>
                            <span wire:loading wire:target="sendMessage">Mengirim...</span>
                            <svg wire:loading.remove wire:target="sendMessage" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </form>
                @else
                    <div class="p-4 bg-gray-100 dark:bg-gray-900 text-center text-xs text-gray-500 font-bold">
                        Konsultasi ini telah ditutup & diselesaikan. Chat bersifat read-only.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Atur Jadwal Livewire -->
    @if($showScheduleModal)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center">
            <div class="bg-white dark:bg-gray-800 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl border border-gray-100 dark:border-gray-700">
                <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-700 pb-3">
                    <h3 class="font-bold text-lg text-gray-900 dark:text-white">Atur Metode Penanganan</h3>
                    <button type="button" wire:click="$set('showScheduleModal', false)" class="text-gray-400 hover:text-gray-600">✕</button>
                </div>
                <form wire:submit.prevent="setSchedule" class="space-y-4">
                    <div x-data="{
                        openMetode: false,
                        labels: {
                            'gmeet': 'Google Meet Online',
                            'tatap_muka': 'Pertemuan Tatap Muka ke Kantor',
                            'chat_only': 'Cukup Selesai via Chat'
                        }
                    }">
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Metode Penanganan</label>
                        <div class="relative">
                            <button type="button" @click="openMetode = !openMetode" @click.outside="openMetode = false"
                                    class="w-full rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-900 px-4 py-2.5 text-left text-sm text-gray-900 dark:text-white shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
                                <span class="truncate" x-text="labels['{{ $metode_penanganan }}'] || 'Pilih Metode'"></span>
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
                                <template x-for="(label, key) in labels" :key="key">
                                    <div @click="$wire.set('metode_penanganan', key); openMetode = false;"
                                         class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                                        <span x-text="label"></span>
                                        <svg x-show="'{{ $metode_penanganan }}' === key" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                    @if($metode_penanganan !== 'chat_only')
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Tanggal & Jam Pertemuan</label>
                            <input type="datetime-local" wire:model="jadwal_pertemuan" class="w-full rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-900 text-sm">
                        </div>
                    @endif
                    @if($metode_penanganan === 'gmeet')
                        <div>
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Link Google Meet</label>
                            <input type="url" wire:model="link_gmeet" placeholder="https://meet.google.com/xxx-xxxx-xxx" class="w-full rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-900 text-sm">
                        </div>
                    @endif
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase mb-1">Catatan Tambahan untuk ASN</label>
                        <textarea wire:model="catatan_staff" rows="2" class="w-full rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-900 text-sm" placeholder="Catatan berkas..."></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showScheduleModal', false)" class="px-4 py-2 text-gray-600 dark:text-gray-400 text-xs font-semibold hover:bg-gray-100 rounded-lg">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-[#0088CC] hover:bg-[#0077B5] text-white text-xs font-semibold rounded-lg shadow-sm">Simpan Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <script>
        function scrollToBottomStaff() {
            const container = document.getElementById('staffChatContainer');
            if (container) {
                const isNearBottom = container.scrollHeight - container.scrollTop - container.clientHeight < 150;
                if (isNearBottom || !container.dataset.hasLoaded) {
                    container.scrollTop = container.scrollHeight;
                    container.dataset.hasLoaded = "true";
                }
            }
        }
        document.addEventListener('livewire:init', () => {
            scrollToBottomStaff();
            Livewire.hook('morph.updated', () => {
                scrollToBottomStaff();
            });
            Livewire.on('messageSent', () => {
                setTimeout(() => {
                    const container = document.getElementById('staffChatContainer');
                    if (container) container.scrollTop = container.scrollHeight;
                }, 100);
            });
        });
    </script>
</div>
