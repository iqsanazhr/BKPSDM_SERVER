<x-guest-layout>
    <x-slot name="title">
        Check-In Berhasil — BKPSDM Banjarnegara
    </x-slot>

    <div class="min-h-[80vh] flex items-center justify-center px-4 py-12">
        <div class="max-w-lg w-full bg-white rounded-[2.5rem] shadow-2xl border border-slate-200 p-8 sm:p-10 text-center space-y-8 relative overflow-hidden">
            
            <!-- Confetti / Success Icon -->
            <div class="h-24 w-24 bg-emerald-100 text-emerald-600 rounded-full mx-auto flex items-center justify-center shadow-lg shadow-emerald-600/10">
                <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <div class="space-y-2">
                <span class="inline-block px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-black uppercase tracking-wider">
                    Registration Completed
                </span>
                <h2 class="text-3xl font-black text-slate-900 leading-tight">
                    Check-In Berhasil!
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 font-medium">
                    Data kedatangan Anda telah terdaftar secara otomatis di sistem resepsionis & staf BKPSDM Banjarnegara.
                </p>
            </div>

            <!-- Tiket & Detail Card -->
            <div class="p-6 bg-slate-50 rounded-2xl border border-slate-200 text-left space-y-4">
                <div class="border-b border-slate-200 pb-3 flex justify-between items-center">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nomor Tiket</span>
                    <span class="font-mono font-extrabold text-blue-700 text-sm">
                        {{ $kunjungan->appointment ? $kunjungan->appointment->nomor_tiket : 'REG-'.$kunjungan->id }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="block text-[11px] font-bold text-slate-400 uppercase">Nama Tamu</span>
                        <span class="font-extrabold text-slate-900 block mt-0.5">{{ $kunjungan->tamu->nama }}</span>
                    </div>

                    <div>
                        <span class="block text-[11px] font-bold text-slate-400 uppercase">Instansi / OPD</span>
                        <span class="font-extrabold text-slate-900 block mt-0.5">{{ $kunjungan->tamu->instansi_opd ?? '-' }}</span>
                    </div>

                    <div>
                        <span class="block text-[11px] font-bold text-slate-400 uppercase">Bidang Tujuan</span>
                        <span class="font-extrabold text-slate-900 block mt-0.5">
                            {{ $kunjungan->bidangTujuan ? $kunjungan->bidangTujuan->nama_bidang : 'BKPSDM' }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-[11px] font-bold text-slate-400 uppercase">Waktu Check-In</span>
                        <span class="font-extrabold text-slate-900 block mt-0.5">
                            {{ \Carbon\Carbon::parse($kunjungan->waktu_checkin)->format('H:i') }} WIB
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-4 bg-blue-50 border border-blue-200 rounded-2xl text-left text-xs text-blue-900 space-y-1">
                <p class="font-bold flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Langkah Selanjutnya:
                </p>
                <p class="leading-relaxed">
                    Silakan menuju ke area ruang tunggu atau ruang pelayanan yang dituju. Resepsionis / Staf kami akan segera memanggil nama Anda.
                </p>
            </div>

            <div class="pt-2">
                <a href="{{ route('form-tamu.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-slate-900 hover:bg-black text-white font-extrabold text-xs rounded-xl shadow-lg transition">
                    Selesai & Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>
