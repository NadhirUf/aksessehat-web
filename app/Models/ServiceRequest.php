<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceRequest extends Model
{
    public const STATUS_DIMINTA = 'diminta';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const STATUS_LABELS = [
        self::STATUS_DIMINTA => 'Diminta',
        self::STATUS_DIPROSES => 'Diproses',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_DIBATALKAN => 'Dibatalkan',
    ];

    public const TYPES = [
        'juru_bahasa_isyarat' => 'Juru Bahasa Isyarat',
        'pendamping_rs' => 'Pendamping / Pengantar di RS',
        'kursi_roda' => 'Kursi Roda',
        'teks_besar' => 'Teks Besar / Komunikasi Tertulis',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = ['type', 'notes'];

    public function canBeCancelledByCaregiver(): bool
    {
        return $this->status === self::STATUS_DIMINTA;
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}