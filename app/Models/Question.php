<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id',
        'type',             // 'multiple_choice' atau 'essay'
        'question_text',    // Teks soal
        'options',          // Pilihan A, B, C, D (disimpan sbg JSON)
        'correct_answer',   // Kunci jawaban
    ];

    // PENTING: Mengubah JSON di database otomatis jadi Array di PHP
    protected $casts = [
        'options' => 'array',
    ];

    // Relasi: Soal milik satu Paket
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
