<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    protected $fillable = [
        'blog_category_id',
        'user_id',
        'title',
        'slug',
        'author_name',
        'excerpt',
        'content',
        'thumbnail',
        'external_link',
        'is_featured',
        'is_published',
        'published_at',
        'views_count',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views_count' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function scopeLatestPublished($query)
    {
        return $query->orderByDesc('published_at')->orderByDesc('created_at');
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if (!$this->thumbnail) {
            return null;
        }

        $url = asset('blog-images/' . $this->thumbnail);
        $cpanelPath = '/home/cnnelcmz/public_html/blog-images/' . $this->thumbnail;
        $localPath = public_path('blog-images/' . $this->thumbnail);

        $version = null;
        if (is_file($cpanelPath)) {
            $version = filemtime($cpanelPath);
        } elseif (is_file($localPath)) {
            $version = filemtime($localPath);
        } elseif ($this->updated_at) {
            $version = $this->updated_at->timestamp;
        }

        return $version ? ($url . '?v=' . $version) : $url;
    }

    public function getReadingTimeAttribute(): int
    {
        $wordCount = str_word_count(strip_tags((string) $this->content));

        return max(1, (int) ceil($wordCount / 200));
    }

    public function getDisplayExcerptAttribute(): string
    {
        if ($this->excerpt && trim($this->excerpt) !== '') {
            return trim($this->excerpt);
        }

        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $this->content))), 165);
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'tulisan';
        $slug = $base;
        $counter = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Sanitize rich text HTML from admin editor while preserving safe editorial tags.
     */
    public static function sanitizeContent(string $html): string
    {
        $allowedTags = '<p><br><h2><h3><h4><strong><b><em><i><u><ul><ol><li><blockquote><a><hr>';
        $cleaned = strip_tags($html, $allowedTags);

        // Strip dangerous event handlers and javascript: URLs
        $cleaned = preg_replace('/\s+on\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $cleaned) ?? $cleaned;
        $cleaned = preg_replace('/href\s*=\s*(["\'])\s*javascript:[^"\']*\1/i', 'href="#"', $cleaned) ?? $cleaned;

        return trim($cleaned);
    }
}

