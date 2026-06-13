<?php

namespace App\Models;

use App\Enums\OpinionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Opinion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'content',
        'summary',
        'featured_image',
        'status',
        'reading_time',
        'view_count',
        'is_featured',
        'is_on_homepage',
        'scheduled_at',
        'submitted_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => OpinionStatus::class,
            'is_featured' => 'boolean',
            'is_on_homepage' => 'boolean',
            'view_count' => 'integer',
            'reading_time' => 'integer',
            'scheduled_at' => 'datetime',
            'submitted_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Opinion $opinion) {
            if (empty($opinion->slug)) {
                $opinion->slug = Str::slug($opinion->title) . '-' . Str::random(6);
            }
            if (empty($opinion->reading_time)) {
                $opinion->reading_time = max(1, (int) ceil(Str::wordCount($opinion->content) / 200));
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(OpinionCategory::class, 'category_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OpinionStatusHistory::class);
    }

    public function moderationNotes(): HasMany
    {
        return $this->hasMany(OpinionModerationNote::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', OpinionStatus::Published);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopePending($query)
    {
        return $query->where('status', OpinionStatus::Pending);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', OpinionStatus::Draft);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', OpinionStatus::Approved);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', OpinionStatus::Rejected);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByAuthor($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopePopular($query)
    {
        return $query->orderBy('view_count', 'desc');
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopeExclude($query, $id)
    {
        return $query->where('id', '!=', $id);
    }

    public function scopeSameCategory($query, $categoryId, $excludeId = null)
    {
        $query->where('category_id', $categoryId);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        return $query;
    }

    public function scopeSameAuthor($query, $userId, $excludeId = null)
    {
        $query->where('user_id', $userId);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        return $query;
    }
}
