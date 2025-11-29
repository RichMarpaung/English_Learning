<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_id',
        'start_time',
        'end_time',
        'score',
        'answers', // Jawaban user disimpan disini
        'status',  // 'ongoing' atau 'completed'
    ];

    // PENTING: Jawaban user (JSON) diubah jadi Array
    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
        'answers'    => 'array',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Paket
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
