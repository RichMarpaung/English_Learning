<x-app-layout>
    <div class="py-12 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm sm:rounded-lg">
            <h2 class="text-xl font-bold mb-6">Edit Soal</h2>

            {{--
                INIT ALPINE JS DENGAN DATA DARI DATABASE
                Kita gunakan Optional Chaining ($question->options['A'] ?? '') jaga-jaga kalau null
            --}}
            <form action="{{ route('admin.question.update', $question->id) }}" method="POST"
                  x-data="{ type: '{{ $question->type }}' }">
                @csrf
                @method('PUT') {{-- Wajib untuk Update --}}

                {{-- TIPE SOAL --}}
                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700 mb-2">Tipe Soal</label>
                    <select name="type" x-model="type" class="w-full border-gray-300 rounded-md shadow-sm">
                        <option value="multiple_choice">Pilihan Ganda</option>
                        <option value="essay">Essay / Isian</option>
                    </select>
                </div>

                {{-- PERTANYAAN --}}
                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700 mb-2">Pertanyaan</label>
                    <textarea name="question_text" rows="3" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ $question->question_text }}</textarea>
                </div>

                {{-- AREA PILIHAN GANDA --}}
                <div x-show="type === 'multiple_choice'" class="space-y-3 mb-6 bg-gray-50 p-4 rounded border">
                    <h3 class="font-bold text-gray-600">Opsi Jawaban:</h3>

                    <div class="flex items-center">
                        <span class="w-8 font-bold">A.</span>
                        <input type="text" name="option_a" value="{{ $question->options['A'] ?? '' }}" class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div class="flex items-center">
                        <span class="w-8 font-bold">B.</span>
                        <input type="text" name="option_b" value="{{ $question->options['B'] ?? '' }}" class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div class="flex items-center">
                        <span class="w-8 font-bold">C.</span>
                        <input type="text" name="option_c" value="{{ $question->options['C'] ?? '' }}" class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div class="flex items-center">
                        <span class="w-8 font-bold">D.</span>
                        <input type="text" name="option_d" value="{{ $question->options['D'] ?? '' }}" class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="mt-4">
                        <label class="block font-medium text-sm text-gray-700">Kunci Jawaban Benar</label>
                        <select name="correct_answer" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="A" {{ $question->correct_answer == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ $question->correct_answer == 'B' ? 'selected' : '' }}>B</option>
                            <option value="C" {{ $question->correct_answer == 'C' ? 'selected' : '' }}>C</option>
                            <option value="D" {{ $question->correct_answer == 'D' ? 'selected' : '' }}>D</option>
                        </select>
                    </div>
                </div>

                {{-- AREA ESSAY --}}
                <div x-show="type === 'essay'" class="mb-6 bg-yellow-50 p-4 rounded border">
                    <label class="block font-medium text-sm text-gray-700 mb-2">Kunci Jawaban (Kalimat Benar)</label>
                    <input type="text" name="correct_answer"
                           :disabled="type === 'multiple_choice'"
                           value="{{ $question->correct_answer }}"
                           class="w-full border-gray-300 rounded-md shadow-sm">
                </div>

                <div class="flex justify-end space-x-2">
                    <a href="{{ route('admin.package.show', $question->package_id) }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 font-bold">Update Soal</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
