<?php

namespace App\Models;

use App\Enums\EventStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory, SoftDeletes, \App\Models\Traits\HasSeo;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'banner',
        'location',
        'event_type',
        'event_category',
        'allow_registration',
        'start_date',
        'end_date',
        'registration_deadline',
        'capacity',
        'current_participants',
        'status',
        'is_featured',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'status' => EventStatus::class,
            'is_featured' => 'boolean',
            'allow_registration' => 'boolean',
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'registration_deadline' => 'datetime',
            'capacity' => 'integer',
            'current_participants' => 'integer',
            'meta' => 'json',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Event $event) {
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->title) . '-' . Str::random(6);
            }
        });
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function participants()
    {
        return $this->belongsToMany(User::class, 'event_registrations')
            ->withPivot(['status', 'registered_at', 'attended_at'])
            ->withTimestamps();
    }

    public function scopePublished($query)
    {
        return $query->where('status', EventStatus::Published);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', EventStatus::Draft);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', now());
    }

    public function scopePast($query)
    {
        return $query->where('end_date', '<', now());
    }

    public function scopeOngoing($query)
    {
        return $query->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('event_type', $type);
    }
}
