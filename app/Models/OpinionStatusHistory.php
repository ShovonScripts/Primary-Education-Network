<?php

namespace App\Models;

use App\Enums\OpinionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpinionStatusHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'opinion_id',
        'user_id',
        'from_status',
        'to_status',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'from_status' => OpinionStatus::class,
            'to_status' => OpinionStatus::class,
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
