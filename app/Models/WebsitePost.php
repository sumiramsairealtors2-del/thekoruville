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
        if (!$this->cover_image) {
            return null;
        }

        $path = ltrim($this->cover_image, '/');
        if (str_starts_with($path, 'blog_images/')
            && config('database.connections.live_blog.database')
            && !is_file(public_path('storage/'.$path))) {
            return rtrim(config('database.connections.live_blog.image_base_url'), '/').'/'.$path;
        }

        return asset('storage/'.$path);
    }

    public function homepageImageUrl(): ?string
    {
        return $this->homepage_image ? asset('storage/'.ltrim($this->homepage_image, '/')) : null;
    }
}
