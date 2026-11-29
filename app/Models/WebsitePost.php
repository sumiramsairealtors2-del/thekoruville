<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class WebsitePost extends Post
{
    protected $table = 'posts_new';

    protected $fillable = [
        'title',
        'slug',
        'meta_title',
        'meta_description',
        'canonical_url',
        'content',
        'cover_image',
        'homepage_image',
        'category_id',
        'tags',
        'schema',
        'is_published',
    ];

    public static function publishedForWebsite(): Builder
    {
        return static::query()->where('is_published', true);
    }

    public function coverImageUrl(): ?string
    {
        return $this->publicImageUrl($this->cover_image);
    }

    public function homepageImageUrl(): ?string
    {
        return $this->publicImageUrl($this->homepage_image);
    }

    private function publicImageUrl(?string $image): ?string
    {
        if (!$image) {
            return null;
        }

        $path = ltrim($image, '/');
        $legacyImageBase = config('database.connections.live_blog.image_base_url');

        if ($legacyImageBase && str_starts_with($path, 'blog_images/')) {
            return rtrim($legacyImageBase, '/').'/'.$path;
        }

        return asset('storage/'.$path);
    }
}
