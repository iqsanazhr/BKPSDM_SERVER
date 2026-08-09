<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manajemen Survei Kepuasan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Daftar Pertanyaan Survei -->
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Daftar Pertanyaan Survei</h3>
                </div>

                <form method="POST" action="{{ route('survey_admin.questions.store') }}" class="mb-6 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg flex items-end gap-4">
                    @csrf
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-1">Pertanyaan Baru</label>
                        <input type="text" name="pertanyaan" required placeholder="Contoh: Bagaimana pelayanan kami hari ini?" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none shadow-sm">
                    </div>
                    <div class="w-48">
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider mb-1">Tipe</label>
                        <select name="tipe" required class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-gray-200 focus:border-indigo-500 focus:outline-none shadow-sm">
                            <option value="rating">Rating Bintang (1-5)</option>
                            <option value="text">Teks Bebas / Esai</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-sm">Tambah</button>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs uppercase text-gray-700 dark:text-gray-300">
                            <tr>
                                <th class="px-4 py-3">Pertanyaan</th>
                                <th class="px-4 py-3 text-center">Tipe</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($questions as $q)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-750 transition">
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $q->pertanyaan }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-indigo-900 dark:text-indigo-300 uppercase">{{ $q->tipe }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="text-xs font-medium px-2.5 py-0.5 rounded {{ $q->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-900 dark:text-rose-300' }} uppercase">{{ $q->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="px-4 py-3 text-right flex justify-end gap-2">
                                    <form method="POST" action="{{ route('survey_admin.questions.toggle', $q->id) }}">
                                        @csrf @method('PATCH')
                                        <button class="text-xs font-semibold px-2 py-1 rounded border {{ $q->is_active ? 'border-amber-500 text-amber-600 hover:bg-amber-50' : 'border-green-500 text-green-600 hover:bg-green-50' }} transition">
                                            {{ $q->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('survey_admin.questions.destroy', $q->id) }}" onsubmit="return confirm('Yakin hapus pertanyaan ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-xs font-semibold px-2 py-1 rounded border border-rose-500 text-rose-600 hover:bg-rose-50 transition">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada pertanyaan survei.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Laporan Hasil Survei -->
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Hasil Respons Pengunjung</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($responses as $res)
                    <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-4 bg-gray-50/50 dark:bg-gray-900/50">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="font-bold text-sm text-gray-900 dark:text-white">{{ $res->tamu ? $res->tamu->nama : 'Anonim' }}</h4>
                                <p class="text-xs text-gray-500">{{ $res->created_at->translatedFormat('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <div class="space-y-3 mb-3">
                            @foreach($res->answers as $ans)
                            <div>
                                <p class="text-[11px] font-semibold text-gray-600 dark:text-gray-400 uppercase">{{ $ans->question->pertanyaan ?? 'Pertanyaan Dihapus' }}</p>
                                @if($ans->question && $ans->question->tipe === 'rating')
                                    <div class="flex text-amber-400 text-sm mt-0.5">
                                        @for($i=1; $i<=5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $ans->nilai ? 'fill-current' : 'text-gray-300 dark:text-gray-700 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                @else
                                    <p class="text-sm text-gray-900 dark:text-gray-200 mt-0.5">{{ $ans->nilai }}</p>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @if($res->saran_masukan)
                        <div class="pt-3 border-t border-gray-200 dark:border-gray-700">
                            <p class="text-[11px] font-semibold text-indigo-600 dark:text-indigo-400 uppercase">Saran & Masukan:</p>
                            <p class="text-xs text-gray-700 dark:text-gray-300 mt-1 italic">"{{ $res->saran_masukan }}"</p>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="col-span-full py-8 text-center text-gray-500">
                        Belum ada respons survei.
                    </div>
                    @endforelse
                </div>
                
                <div class="mt-6">
                    {{ $responses->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
