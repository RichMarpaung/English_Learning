<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Header Section --}}
            <div class="mb-8 flex flex-col md:flex-row justify-between items-center">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
                    <p class="text-gray-500 mt-2">Pilih paket ujian di bawah ini untuk mengasah kemampuan bahasa Inggrismu.</p>
                </div>
                {{-- Statistik Ringkas (Opsional) --}}
                <div class="mt-4 md:mt-0 flex space-x-4">
                    <div class="bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-100">
                        <span class="block text-xs text-gray-400 font-bold uppercase">Status</span>
                        <span class="block text-green-600 font-bold">Siap Ujian</span>
                    </div>
                </div>
            </div>

            {{-- Grid Paket Soal --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($packages as $package)
                    <div class="group bg-white rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-transparent hover:border-blue-100 relative overflow-hidden">

                        {{-- Dekorasi Latar Belakang --}}
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-blue-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>

                        {{-- Icon & Title --}}
                        <div class="relative z-10">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-blue-100 text-blue-600 p-3 rounded-xl">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <span class="bg-indigo-50 text-indigo-700 text-xs font-bold px-2 py-1 rounded-full border border-indigo-100">
                                    {{ $package->questions->count() }} Soal
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors">{{ $package->title }}</h3>
                            <div class="flex items-center text-gray-500 text-sm mb-6">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $package->duration }} Menit
                            </div>

                            <a href="{{ route('exam.start', $package->id) }}"
                               class="block w-full text-center bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 shadow-md hover:shadow-lg transition-all duration-300">
                                Mulai Kerjakan
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($packages->isEmpty())
                <div class="text-center py-20">
                    <div class="bg-gray-100 p-6 rounded-full inline-block mb-4">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-600">Belum ada paket soal.</h3>
                    <p class="text-gray-500">Silakan hubungi admin untuk menambahkan ujian.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
