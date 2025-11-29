<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'title',    // Judul Paket
        'duration', // Durasi (menit)
    ];

    // Relasi: Satu Paket punya BANYAK Soal
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
