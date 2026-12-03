<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class Message extends Model
{
    protected $fillable = ['phrase_template_id', 'body'];

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function phraseTemplate(): BelongsTo
    {
        return $this->belongsTo(PhraseTemplate::class);
    }

    public function scopeUnreadFor(Builder $query, User $user): Builder
{
    return $query
        ->where('messages.user_id', '!=', $user->id)
        ->whereNotExists(function ($sub) use ($user) {
            $sub->select(DB::raw(1))
                ->from('visit_reads')
                ->whereColumn('visit_reads.visit_id', 'messages.visit_id')
                ->where('visit_reads.user_id', $user->id)
                ->whereColumn('visit_reads.last_read_at', '>=', 'messages.created_at');
        });
}
}