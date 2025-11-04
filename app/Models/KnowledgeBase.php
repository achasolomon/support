<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KnowledgeBase extends Model
{
    protected $fillable = [
        'product_id',
        'title',
        'slug',
        'content',
        'excerpt',
        'category',
        'tags',
        'zoho_article_id',
        'views',
        'helpful_count',
        'is_published',
    ];

    protected $casts = [
        'tags' => 'array',
        'is_published' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function incrementViews()
    {
        $this->increment('views');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeSearch($query, $searchTerm)
    {
        return $query->whereFullText(['title', 'content', 'excerpt'], $searchTerm)
            ->orWhere('title', 'LIKE', "%{$searchTerm}%");
    }
}