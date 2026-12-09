<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhraseTemplate extends Model
{
    public const CATEGORIES = [
        'keluhan' => 'Keluhan',
        'alergi' => 'Alergi',
        'obat' => 'Obat',
        'pemahaman' => 'Pemahaman',
        'bantuan' => 'Bantuan',
        'umum' => 'Umum',
    ];

    protected $fillable = ['category', 'text', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}