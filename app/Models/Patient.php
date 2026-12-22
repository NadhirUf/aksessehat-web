<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Patient extends Model
{
    protected $fillable = ['name', 'birth_date'];

    protected function casts(): array
    {
        return ['birth_date' => 'date'];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function caregivers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'caregiver_links')->withTimestamps();
    }

    public function communicationProfile(): HasOne
    {
        return $this->hasOne(CommunicationProfile::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }
}