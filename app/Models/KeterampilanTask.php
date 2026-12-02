<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'kode',
    'level',
    'nama_level',
    'judul',
    'soal',
    'langkah',
    'graph_kunci',
    'feedback_benar',
    'feedback_salah',
])]
class KeterampilanTask extends Model
{
    use HasFactory;

    public const POLA_SEKUENSIAL = 'sekuensial';

    public const POLA_PERCABANGAN = 'percabangan';

    public const POLA_PERULANGAN = 'perulangan';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'langkah' => 'array',
            'graph_kunci' => 'array',
        ];
    }
}
