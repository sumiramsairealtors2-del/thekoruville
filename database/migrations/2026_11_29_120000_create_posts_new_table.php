<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('posts_new')) {
            return;
        }

        Schema::create('posts_new', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical_url')->nullable();
            $table->longText('content');
            $table->string('cover_image')->nullable();
            $table->string('homepage_image')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->text('tags')->nullable();
            $table->text('schema')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        $columns = [
            'id', 'title', 'slug', 'meta_title', 'meta_description', 'canonical_url',
            'content', 'cover_image', 'category_id', 'tags', 'schema', 'is_published',
            'created_at', 'updated_at',
        ];

        DB::table('posts_new')->insertUsing(
            $columns,
            DB::table('posts')->select(array_map(
                fn (string $column) => $column === 'cover_image' ? 'image' : $column,
                $columns,
            )),
        );
    }

    public function down(): void
    {
        // The table may have been created manually and can contain published posts.
    }
};
