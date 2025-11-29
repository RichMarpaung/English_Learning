<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Ujian Seluruh Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-800 text-white">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Waktu</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Nama Siswa</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Paket Soal</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Nilai</th>
                                    {{-- KOLOM KHUSUS ADMIN --}}
                                    <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Integritas</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($histories as $history)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $history->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ $history->user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $history->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ $history->package->title }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-lg">
                                        {{ round($history->score) }}
                                    </td>

                                    {{-- INDIKATOR KECURANGAN --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($history->violation_count > 0)
                                            <div class="flex items-center text-red-600 bg-red-50 px-3 py-1 rounded-full w-max border border-red-200">
                                                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                                <span class="font-bold text-xs">{{ $history->violation_count }}x Curang</span>
                                            </div>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                                                Aman
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                        Belum ada data riwayat ujian masuk.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
