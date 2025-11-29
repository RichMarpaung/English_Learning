<x-app-layout>
    {{-- CSS Khusus agar tidak bisa di-select text-nya (Mencegah Copy Soal) --}}
    <div class="min-h-screen bg-gray-50 select-none pb-20" id="exam-container">

        {{-- ========================================== --}}
        {{-- 1. HEADER STICKY (JUDUL & TIMER)           --}}
        {{-- ========================================== --}}
        <div class="sticky top-0 z-40 bg-white shadow-md border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">

                    {{-- Info Paket --}}
                    <div class="flex items-center">
                        <div class="bg-blue-600 text-white p-2 rounded-lg mr-3 shadow-lg hidden sm:block">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold text-gray-800 leading-tight line-clamp-1">{{ $session->package->title }}</h1>
                            <span class="text-xs font-semibold text-green-600 bg-green-100 px-2 py-0.5 rounded-full">
                                Ujian Berlangsung
                            </span>
                        </div>
                    </div>

                    {{-- Countdown Timer UI --}}
                    <div class="flex items-center bg-gray-100 px-4 py-2 rounded-lg border shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 mr-2 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-center">
                            <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider leading-none mb-1">Sisa Waktu</p>
                            <span id="countdown" class="font-mono text-xl font-bold text-gray-800 leading-none">
                                Memuat...
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========================================== --}}
        {{-- 2. FORM SOAL                               --}}
        {{-- ========================================== --}}
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <form action="{{ route('exam.submit', $session->id) }}" method="POST" id="examForm">
                @csrf

                @foreach($questions as $index => $question)
                    <div class="mb-8 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">

                        {{-- Header Nomor & Teks Soal --}}
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex items-start">
                            <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded shadow-sm mt-1 mr-4 shrink-0">
                                No. {{ $index + 1 }}
                            </span>
                            <div class="text-gray-800 text-lg font-medium leading-relaxed">
                                {{ $question->question_text }}
                            </div>
                        </div>

                        {{-- Body Jawaban --}}
                        <div class="p-6">
                            @if($question->type == 'multiple_choice')
                                <div class="grid grid-cols-1 gap-3">
                                    @php
                                        // ACAK URUTAN OPSI (A,B,C,D)
                                        $options = $question->options;
                                        $keys = array_keys($options);
                                        shuffle($keys);
                                    @endphp

                                    @foreach($keys as $key)
                                        <label class="relative flex items-center p-4 rounded-lg border-2 border-gray-100 cursor-pointer hover:bg-blue-50 hover:border-blue-200 transition-all group">
                                            <input type="radio"
                                                   name="answers[{{ $question->id }}]"
                                                   value="{{ $key }}"
                                                   class="peer sr-only"> {{-- Sembunyikan radio asli --}}

                                            {{-- Custom Radio Circle --}}
                                            <div class="w-6 h-6 border-2 border-gray-300 rounded-full flex items-center justify-center mr-4 peer-checked:border-blue-600 peer-checked:bg-blue-600 transition-all shrink-0">
                                                <div class="w-2.5 h-2.5 bg-white rounded-full opacity-0 peer-checked:opacity-100"></div>
                                            </div>

                                            {{-- Teks Opsi --}}
                                            <span class="text-gray-700 font-medium peer-checked:text-blue-700">
                                                {{ $options[$key] }}
                                            </span>

                                            {{-- Highlight Border Active --}}
                                            <div class="absolute inset-0 border-2 border-transparent peer-checked:border-blue-500 rounded-lg pointer-events-none"></div>
                                        </label>
                                    @endforeach
                                </div>

                            @elseif($question->type == 'essay')
                                <div class="relative">
                                    <textarea name="answers[{{ $question->id }}]"
                                              rows="4"
                                              class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-4 text-gray-700 text-lg transition"
                                              placeholder="Ketik jawaban essay Anda disini..."></textarea>
                                    <div class="absolute bottom-3 right-3 text-gray-400 text-xs bg-white px-1">
                                        Tekan Enter untuk baris baru
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                {{-- Spacer agar tombol tidak menutupi soal terakhir --}}
                <div class="h-24"></div>

                {{-- ========================================== --}}
                {{-- 3. FLOATING SUBMIT BUTTON                  --}}
                {{-- ========================================== --}}
                <div class="fixed bottom-0 left-0 w-full bg-white border-t shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] p-4 z-50 backdrop-blur-sm bg-white/90">
                    <div class="max-w-5xl mx-auto flex justify-between items-center">
                        <div class="hidden sm:block">
                            <span class="text-sm font-semibold text-gray-500">Total Soal: {{ $questions->count() }}</span>
                            <span class="text-xs text-gray-400 block">Pastikan semua terjawab.</span>
                        </div>

                        <button type="button"
                                id="btnSubmit"
                                class="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-3 px-8 rounded-lg hover:from-blue-700 hover:to-indigo-700 shadow-lg transform hover:-translate-y-0.5 transition-all flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            Selesai & Kumpulkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- File Audio Alert (Pastikan ada di public/sound/alert.mp3) --}}
    <audio id="alertSound" src="{{ asset('sound/alert.mp3') }}" preload="auto"></audio>

    {{-- ========================================== --}}
    {{-- 4. JAVASCRIPT LOGIC                        --}}
    {{-- ========================================== --}}
    <script>
        // -- SETUP VARIABLE --
        let isSubmitting = false;

        // Pastikan totalSeconds dibulatkan dari awal (antisipasi data desimal dari controller)
        let totalSeconds = Math.floor({{ $timeLeft }});

        const timerElement = document.getElementById('countdown');
        const audio = document.getElementById('alertSound');

        // -- 1. COUNTDOWN TIMER LOGIC --
        function updateTimer() {
            if (isSubmitting) return; // Stop timer visual kalau lagi submit

            // Jika Waktu Habis
            if (totalSeconds <= 0) {
                clearInterval(timerInterval);
                timerElement.innerHTML = "00:00:00";
                timerElement.classList.add('text-red-600');

                // AUTO SUBMIT FORCE
                isSubmitting = true;
                Swal.fire({
                    title: 'WAKTU HABIS!',
                    text: 'Sistem sedang mengumpulkan jawaban Anda secara otomatis.',
                    icon: 'warning',
                    timer: 5000,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                        document.getElementById('examForm').submit();
                    }
                });
                return;
            }

            // Formatting Waktu (HH:MM:SS) - SUDAH DIPERBAIKI (Added Math.floor)
            let hours = Math.floor(totalSeconds / 3600);
            let minutes = Math.floor((totalSeconds % 3600) / 60);
            let seconds = Math.floor(totalSeconds % 60); // <--- FIXED: Math.floor disini kuncinya

            // Tambahkan 0 di depan jika angka satuan
            hours = hours < 10 ? '0' + hours : hours;
            minutes = minutes < 10 ? '0' + minutes : minutes;
            seconds = seconds < 10 ? '0' + seconds : seconds;

            timerElement.innerHTML = `${hours}:${minutes}:${seconds}`;

            // Efek Merah jika sisa < 5 menit
            if(totalSeconds < 300) {
                timerElement.classList.add('text-red-600');
                timerElement.parentElement.classList.add('animate-pulse');
            }

            totalSeconds--;
        }

        // Jalankan Timer
        const timerInterval = setInterval(updateTimer, 1000);
        updateTimer(); // Run immediately

        // -- 2. MANUAL SUBMIT BUTTON --
        document.getElementById('btnSubmit').addEventListener('click', function() {
            Swal.fire({
                title: 'Kumpulkan Jawaban?',
                text: "Pastikan Anda sudah memeriksa semua jawaban. Aksi ini tidak bisa dibatalkan.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Kumpulkan!',
                cancelButtonText: 'Batal, Cek lagi'
            }).then((result) => {
                if (result.isConfirmed) {
                    isSubmitting = true; // Flag true biar alarm gak bunyi

                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Jawaban sedang dikirim ke server.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });

                    document.getElementById('examForm').submit();
                }
            })
        });

        // -- 3. ANTI CHEAT: VISIBILITY CHANGE (TAB SWITCH) --
        document.addEventListener("visibilitychange", function() {
            if (isSubmitting) return;

            if (document.hidden) {
                // A. Mainkan Audio
                audio.play().catch(e => console.log('Audio Blocked'));

                // B. LAPORKAN KE SERVER (AJAX) - BAGIAN BARU INI
                fetch("{{ route('exam.violation', $session->id) }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json"
                    }
                }).then(response => {
                    console.log("Pelanggaran tercatat di sistem.");
                });

                // C. Tampilkan Alert
                Swal.fire({
                    title: 'PELANGGARAN TERDETEKSI!',
                    html: `
                        <div class="text-left">
                            <p>Anda meninggalkan halaman ujian.</p>
                            <p class="text-red-600 font-bold mt-2">Sistem telah mencatat pelanggaran ini ke Database Admin.</p>
                            <p class="text-sm text-gray-500 mt-2">Pelanggaran berulang dapat menyebabkan diskualifikasi.</p>
                        </div>
                    `,
                    icon: 'error',
                    confirmButtonText: 'Kembali ke Ujian',
                    confirmButtonColor: '#d33',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    backdrop: `rgba(0,0,0,0.8)`
                }).then((result) => {
                    if(result.isConfirmed){
                        audio.pause();
                        audio.currentTime = 0;
                    }
                });
            }
        });

        // -- 4. ANTI CHEAT: RIGHT CLICK DISABLE --
        document.addEventListener('contextmenu', event => event.preventDefault());

        // -- 5. PREVENT ACCIDENTAL CLOSE --
        // Mencegah user tidak sengaja close tab/refresh saat ujian
        window.addEventListener('beforeunload', function (e) {
            if (!isSubmitting) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

    </script>
</x-app-layout>
