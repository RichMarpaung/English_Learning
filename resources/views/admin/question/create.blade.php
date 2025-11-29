<x-app-layout>
    <div class="py-12 max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm sm:rounded-lg">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">Tambah Banyak Soal: {{ $package->title }}</h2>
                <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700">Kembali</a>
            </div>

            {{--
                DATA AWAL ALPINE JS:
                items: Array yang menampung daftar soal. Awalnya kita isi 1 soal kosong.
            --}}
            <form action="{{ route('admin.question.store', $package->id) }}" method="POST"
                  x-data="{
                      items: [{ type: 'multiple_choice', text: '', ans: '', optA: '', optB: '', optC: '', optD: '' }]
                  }">
                @csrf

                {{-- LOOPING FORM SOAL --}}
                <template x-for="(item, index) in items" :key="index">
                    <div class="mb-8 border rounded-lg p-6 bg-gray-50 relative shadow-sm">

                        {{-- Header Nomor Soal & Tombol Hapus --}}
                        <div class="flex justify-between items-center mb-4 border-b pb-2">
                            <h3 class="font-bold text-lg text-blue-600" x-text="`Soal No. ` + (index + 1)"></h3>

                            {{-- Tombol Hapus (Hanya muncul jika lebih dari 1 soal) --}}
                            <button type="button" @click="items.splice(index, 1)" x-show="items.length > 1" class="text-red-500 hover:text-red-700 text-sm font-bold">
                                Hapus Soal Ini
                            </button>
                        </div>

                        {{-- TIPE SOAL --}}
                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 mb-1">Tipe Soal</label>
                            {{-- Perhatikan name-nya: questions[0][type], questions[1][type], dst --}}
                            <select :name="`questions[${index}][type]`" x-model="item.type" class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="multiple_choice">Pilihan Ganda</option>
                                <option value="essay">Essay / Isian</option>
                            </select>
                        </div>

                        {{-- PERTANYAAN --}}
                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 mb-1">Pertanyaan</label>
                            <textarea :name="`questions[${index}][question_text]`" x-model="item.text" rows="2" class="w-full border-gray-300 rounded-md shadow-sm" required></textarea>
                        </div>

                        {{-- AREA PILIHAN GANDA (Muncul jika tipe == multiple_choice) --}}
                        <div x-show="item.type === 'multiple_choice'" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <div class="flex items-center mb-2">
                                    <span class="w-8 font-bold text-gray-500">A.</span>
                                    <input type="text" :name="`questions[${index}][option_a]`" x-model="item.optA" class="w-full border-gray-300 rounded-md shadow-sm">
                                </div>
                                <div class="flex items-center">
                                    <span class="w-8 font-bold text-gray-500">B.</span>
                                    <input type="text" :name="`questions[${index}][option_b]`" x-model="item.optB" class="w-full border-gray-300 rounded-md shadow-sm">
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center mb-2">
                                    <span class="w-8 font-bold text-gray-500">C.</span>
                                    <input type="text" :name="`questions[${index}][option_c]`" x-model="item.optC" class="w-full border-gray-300 rounded-md shadow-sm">
                                </div>
                                <div class="flex items-center">
                                    <span class="w-8 font-bold text-gray-500">D.</span>
                                    <input type="text" :name="`questions[${index}][option_d]`" x-model="item.optD" class="w-full border-gray-300 rounded-md shadow-sm">
                                </div>
                            </div>
                        </div>

                        {{-- KUNCI JAWABAN --}}
                        <div class="mb-2">
                            <label class="block font-medium text-sm text-gray-700 mb-1">Kunci Jawaban</label>

                            {{-- Input Kunci untuk PG --}}
                            <select x-show="item.type === 'multiple_choice'" :name="`questions[${index}][correct_answer]`" class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">-- Pilih Kunci --</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>

                            {{-- Input Kunci untuk Essay --}}
                            <input x-show="item.type === 'essay'" type="text" :name="`questions[${index}][correct_answer]`" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: He does not like you">
                        </div>

                    </div>
                </template>

                {{-- TOMBOL AKSI BAWAH --}}
                <div class="flex justify-between items-center mt-6 sticky bottom-0 bg-white p-4 border-t shadow-lg z-10">
                    {{-- Tombol Tambah Baris --}}
                    <button type="button"
                            @click="items.push({ type: 'multiple_choice', text: '', ans: '', optA: '', optB: '', optC: '', optD: '' })"
                            class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700 transition flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Baris Soal
                    </button>

                    {{-- Tombol Simpan Semua --}}
                    <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded hover:bg-blue-700 font-bold shadow-lg text-lg">
                        SIMPAN SEMUA SOAL
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
