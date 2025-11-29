<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- HEADER TITLE --}}
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Riwayat Ujian Siswa</h2>
                <p class="text-gray-500">Pantau hasil nilai dan integritas ujian seluruh siswa.</p>
            </div>

            {{-- TOOLBAR: SEARCH & SORT --}}
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-6">
                <form method="GET" action="{{ route('admin.history') }}" class="flex flex-col md:flex-row md:items-center justify-between gap-4">

                    {{-- SEARCH BAR --}}
                    <div class="relative w-full md:w-1/2">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="pl-10 block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition"
                               placeholder="Cari nama siswa, email, atau nama paket...">
                    </div>

                    {{-- SORT DROPDOWN & BUTTON --}}
                    <div class="flex items-center gap-2 w-full md:w-auto">
                        <select name="sort" onchange="this.form.submit()" class="block w-full md:w-48 rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 text-sm cursor-pointer">
                            <option value="date_desc" {{ request('sort') == 'date_desc' ? 'selected' : '' }}>📅 Terbaru</option>
                            <option value="date_asc" {{ request('sort') == 'date_asc' ? 'selected' : '' }}>📅 Terlama</option>
                            <option value="score_high" {{ request('sort') == 'score_high' ? 'selected' : '' }}>🏆 Nilai Tertinggi</option>
                            <option value="score_low" {{ request('sort') == 'score_low' ? 'selected' : '' }}>📉 Nilai Terendah</option>
                            <option value="violation_high" {{ request('sort') == 'violation_high' ? 'selected' : '' }}>⚠️ Pelanggaran Terbanyak</option>
                        </select>

                        <button type="submit" class="bg-gray-800 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-gray-700 transition shadow-md">
                            Cari
                        </button>

                        {{-- Tombol Reset jika sedang filter --}}
                        @if(request('search') || request('sort'))
                            <a href="{{ route('admin.history') }}" class="bg-gray-100 text-gray-600 px-4 py-2.5 rounded-xl font-bold hover:bg-gray-200 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- DATA TABLE --}}
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-2xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Waktu Selesai</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Informasi Siswa</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Paket Soal</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Nilai Akhir</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Integritas</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($histories as $history)
                            <tr class="hover:bg-blue-50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="font-bold text-gray-700">{{ $history->created_at->format('d M Y') }}</div>
                                    <div class="text-xs">{{ $history->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold mr-3 text-xs">
                                            {{ substr($history->user->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-gray-900">{{ $history->user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $history->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $history->package->title }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($history->score >= 80)
                                        <span class="text-lg font-extrabold text-green-600">{{ round($history->score) }}</span>
                                    @elseif($history->score >= 60)
                                        <span class="text-lg font-extrabold text-yellow-600">{{ round($history->score) }}</span>
                                    @else
                                        <span class="text-lg font-extrabold text-red-600">{{ round($history->score) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($history->violation_count > 0)
                                        <div class="flex items-center bg-red-50 text-red-600 px-3 py-1 rounded-full w-max border border-red-100">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                            <span class="font-bold text-xs">{{ $history->violation_count }}x Curang</span>
                                        </div>
                                    @else
                                        <div class="flex items-center bg-green-50 text-green-700 px-3 py-1 rounded-full w-max border border-green-100">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <span class="font-bold text-xs">Bersih</span>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                        <p class="font-medium">Data tidak ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION LINKS --}}
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                    {{ $histories->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
