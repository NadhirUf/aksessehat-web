<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitRead extends Model
{
    protected $fillable = ['visit_id', 'user_id', 'last_read_at'];

    protected function casts(): array
    {
        return ['last_read_at' => 'datetime'];
    }
}