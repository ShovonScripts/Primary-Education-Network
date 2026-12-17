<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'opinion_approved',
        'opinion_rejected',
        'opinion_published',
        'event_registration',
        'event_reminder',
        'resource_published',
    ];

    protected function casts(): array
    {
        return [
            'opinion_approved' => 'boolean',
            'opinion_rejected' => 'boolean',
            'opinion_published' => 'boolean',
            'event_registration' => 'boolean',
            'event_reminder' => 'boolean',
            'resource_published' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function getDefaults(int $userId): self
    {
        return static::firstOrCreate(
            ['user_id' => $userId],
            [
                'opinion_approved' => true,
                'opinion_rejected' => true,
                'opinion_published' => true,
                'event_registration' => true,
                'event_reminder' => true,
                'resource_published' => true,
            ]
        );
    }

    public function isAllowed(string $type): bool
    {
        $map = [
            'opinion_approved' => $this->opinion_approved,
            'opinion_rejected' => $this->opinion_rejected,
            'opinion_published' => $this->opinion_published,
            'event_registration' => $this->event_registration,
            'event_reminder' => $this->event_reminder,
            'resource_published' => $this->resource_published,
        ];

        return $map[$type] ?? true;
    }
}
