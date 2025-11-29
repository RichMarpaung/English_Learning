<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;
use App\Models\Question;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        // --- HANYA MEMBUAT PAKET & SOAL ---

        // 1. Buat Paket Soal
        $paket1 = Package::create([
            'title' => 'Latihan TOEFL Basic (Paket 1)',
            'duration' => 60,
        ]);

        // 2. Buat Soal Pilihan Ganda
        Question::create([
            'package_id' => $paket1->id,
            'type' => 'multiple_choice',
            'question_text' => 'My brother _____ to the gym every morning.',
            'options' => ['A' => 'go', 'B' => 'goes', 'C' => 'going', 'D' => 'gone'],
            'correct_answer' => 'B',
        ]);

        Question::create([
            'package_id' => $paket1->id,
            'type' => 'multiple_choice',
            'question_text' => 'The scientist made a significant _____ in his research.',
            'options' => ['A' => 'discovery', 'B' => 'discover', 'C' => 'discovers', 'D' => 'discovered'],
            'correct_answer' => 'A',
        ]);

        // 3. Buat Soal Essay (Perbaikan Kalimat)
        Question::create([
            'package_id' => $paket1->id,
            'type' => 'essay',
            'question_text' => 'Perbaiki kalimat berikut: "he do not like you"',
            'options' => null,
            'correct_answer' => 'He does not like you',
        ]);
    }
}
