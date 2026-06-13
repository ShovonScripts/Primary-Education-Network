<?php

namespace App\Models;

use Database\Factories\OpinionCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OpinionCategory extends Model
{
    /** @use HasFactory<OpinionCategoryFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'name_bn', 'slug', 'description',
        'icon', 'color', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function opinions(): HasMany
    {
        return $this->hasMany(Opinion::class, 'category_id');
    }

    public function publishedOpinions(): HasMany
    {
        return $this->hasMany(Opinion::class, 'category_id')
            ->where('status', 'published');
    }
}
