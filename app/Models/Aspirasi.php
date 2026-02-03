<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    // field yang boleh diisi
    protected $fillable = [
        'user_id',
        'kategori',
        'isi',
        'foto',
        'status',
        'umpan_balik'
    ];

    // relasi ke tabel user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}