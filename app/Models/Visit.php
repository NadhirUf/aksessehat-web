<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;


class Visit extends Model
{
    public const STATUS_TERJADWAL = 'terjadwal';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const STATUS_LABELS = [
        self::STATUS_TERJADWAL => 'Terjadwal',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_DIBATALKAN => 'Dibatalkan',
    ];

    protected $fillable = ['hospital_id', 'department', 'scheduled_at', 'notes'];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
    }

    public function canBeModifiedByCaregiver(): bool
    {
        return $this->status === self::STATUS_TERJADWAL;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }

    public function serviceRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function reads(): HasMany
{
    return $this->hasMany(VisitRead::class);
}

public function unreadCountFor(User $user): int
{
    return $this->messages()->unreadFor($user)->count();
}

public function markReadBy(User $user): void
{
    $this->reads()->updateOrCreate(
        ['user_id' => $user->id],
        ['last_read_at' => now()]
    );
}

public function scopeWithUnreadFor(Builder $query, User $user): Builder
{
    return $query->withCount([
        'messages as unread_count' => fn ($q) => $q->unreadFor($user),
    ]);
}
}