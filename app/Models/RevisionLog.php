<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RevisionLog extends Model
{
    public const CATEGORIES = [
        'fungsi' => 'Fungsi',
        'navigasi' => 'Navigasi',
        'keterbacaan' => 'Keterbacaan',
        'konten' => 'Ketidaksesuaian konten',
        'masukan' => 'Masukan pengguna',
    ];

    protected $fillable = ['category', 'finding', 'revision', 'status', 'created_by'];
}
