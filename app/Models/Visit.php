<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;


class Visit extends Model
{
    protected $fillable = ['hospital_id', 'department', 'scheduled_at', 'status', 'notes'];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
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