<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommunicationProfile extends Model
{
    public const DISABILITY_TYPES = [
        'tuli' => 'Tuli / Gangguan Pendengaran',
        'wicara' => 'Tuna Wicara / Kesulitan Bicara',
        'netra' => 'Tuna Netra / Gangguan Penglihatan',
        'daksa' => 'Tuna Daksa / Disabilitas Fisik',
        'lainnya' => 'Lainnya',
    ];

    public const PREFERRED_METHODS = [
        'bisindo' => 'Bahasa Isyarat (BISINDO)',
        'tulisan' => 'Tulisan / Ketik Teks',
        'gambar' => 'Kartu Gambar / Simbol',
        'teks_besar' => 'Teks Berukuran Besar',
    ];

    protected $fillable = [
        'disability_types', 'preferred_methods',
        'needs_interpreter', 'needs_companion', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'disability_types' => 'array',
            'preferred_methods' => 'array',
            'needs_interpreter' => 'boolean',
            'needs_companion' => 'boolean',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}