<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OpinionModerationNote extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'opinion_id',
        'user_id',
        'type',
        'note',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'json',
        ];
    }

    public function opinion(): BelongsTo
    {
        return $this->belongsTo(Opinion::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
