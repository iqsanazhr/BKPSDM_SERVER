<x-guest-layout>
    <x-slot name="title">
        Sesi QR Code Kadaluarsa
    </x-slot>

    <div class="min-h-[75vh] flex items-center justify-center px-4 py-12">
        <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl border border-slate-200 p-8 text-center space-y-6">
            
            <div class="h-20 w-20 bg-amber-100 text-amber-600 rounded-full mx-auto flex items-center justify-center shadow-inner">
                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div class="space-y-2">
                <span class="inline-block px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-black uppercase tracking-wider">
                    Keamanan Akses Onsite
                </span>
                <h2 class="text-2xl font-black text-slate-900 leading-tight">
                    Sesi QR Code Kadaluarsa
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Demi keamanan dan verifikasi kedatangan langsung di lokasi, formulir digital ini diperbarui secara otomatis setiap 5 menit.
                </p>
            </div>

            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 text-left text-xs text-slate-700 space-y-2 font-medium">
                <p class="font-bold text-slate-900">Petunjuk Langkah:</p>
                <ol class="list-decimal list-inside space-y-1">
                    <li>Pastikan Anda sedang berada di kantor BKPSDM Kabupaten Banjarnegara.</li>
                    <li>Lihat layar monitor/TV di meja resepsionis.</li>
                    <li>Scan ulang QR Code terbaru yang sedang tampil di layar.</li>
                </ol>
            </div>

            <div class="pt-2">
                <a href="{{ route('form-tamu.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-slate-900 hover:bg-black text-white font-extrabold text-xs rounded-xl shadow-md transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Coba Refresh Halaman
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>
