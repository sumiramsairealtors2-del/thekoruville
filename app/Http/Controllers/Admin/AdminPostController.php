<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsitePost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class AdminPostController extends Controller
{
    public function index()
    {
        $posts = WebsitePost::latest()->get();

        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $this->savePost($request, new WebsitePost);

        return redirect()->route('admin.posts.index')->with('success', 'Blog post created successfully!');
    }

    public function show(WebsitePost $post)
    {
        return view('admin.posts.show', compact('post'));
    }

    public function edit(WebsitePost $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, WebsitePost $post)
    {
        $this->savePost($request, $post);

        return redirect()->route('admin.posts.index')->with('success', 'Blog post updated successfully!');
    }

    public function destroy(WebsitePost $post)
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Blog post deleted successfully!');
    }

    private function savePost(Request $request, WebsitePost $post): void
    {
        $slugRule = Rule::unique(WebsitePost::class, 'slug');
        if ($post->exists) {
            $slugRule->ignore($post);
        }

        $imageRule = ($post->exists ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png,webp|max:2048';

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'canonical_url' => 'nullable|url:http,https|max:255',
            'content' => 'required|string',
            'cover_image' => $imageRule,
            'homepage_image' => $imageRule,
            'category_id' => 'nullable|integer|min:1',
            'tags' => 'nullable|string',
            'schema' => 'nullable|string',
            'is_published' => 'nullable|boolean',
        ]);

        $slug = Str::slug($validated['slug'] ?? $validated['title']);
        validator(['slug' => $slug], ['slug' => ['required', 'max:255', $slugRule]])->validate();

        $validated['slug'] = $slug;
        $validated['canonical_url'] ??= route('posts.show', ['post' => $slug]);
        $validated['is_published'] = $request->boolean('is_published');

        $uploadedPaths = [];

        try {
            foreach (['cover_image', 'homepage_image'] as $field) {
                unset($validated[$field]);

                if ($request->hasFile($field)) {
                    $path = $request->file($field)->store('website_blog_images', 'public');

                    if ($path === false) {
                        throw new RuntimeException('Could not store the blog image.');
                    }

                    $validated[$field] = $path;
                    $uploadedPaths[] = $path;
                }
            }

            $post->fill($validated)->save();
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($uploadedPaths);

            throw $exception;
        }
    }
}
