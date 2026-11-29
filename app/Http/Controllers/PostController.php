<?php

namespace App\Http\Controllers;

use App\Models\WebsitePost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request, int $page = 1)
    {
        $submittedQuery = $request->post('q');
        $query = is_string($submittedQuery) ? trim($submittedQuery) : '';

        $posts = WebsitePost::publishedForWebsite()
            ->when($query !== '', function ($posts) use ($query) {
                $pattern = '%'.$query.'%';

                $posts->where(function ($matches) use ($pattern) {
                    $matches->whereLike('title', $pattern)
                        ->orWhereLike('content', $pattern)
                        ->orWhereLike('meta_description', $pattern);
                });
            })
            ->latest()->orderByDesc('id')->paginate(6, ['*'], 'page', $page);

        abort_if($page > $posts->lastPage(), 404);

        $resultsOnly = $request->ajax();
        $recentPosts = $resultsOnly ? collect() : WebsitePost::publishedForWebsite()
            ->latest()->orderByDesc('id')->take(3)->get();

        return view('posts.index', compact('posts', 'query', 'recentPosts'))
            ->fragmentIf($resultsOnly, 'blog-results');
    }

    public function show(string $post)
    {
        $post = WebsitePost::publishedForWebsite()->where('slug', $post)->firstOrFail();

        [$content, $toc] = $this->prepareContent($post->content ?? '');

        $readMinutes = max(1, (int) ceil(str_word_count(strip_tags($content)) / 200));

        $prevPost = WebsitePost::publishedForWebsite()
            ->where(function ($query) use ($post) {
                $query->where('created_at', '<', $post->created_at)
                    ->orWhere(function ($query) use ($post) {
                        $query->where('created_at', $post->created_at)
                            ->where('id', '<', $post->id);
                    });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        $nextPost = WebsitePost::publishedForWebsite()
            ->where(function ($query) use ($post) {
                $query->where('created_at', '>', $post->created_at)
                    ->orWhere(function ($query) use ($post) {
                        $query->where('created_at', $post->created_at)
                            ->where('id', '>', $post->id);
                    });
            })
            ->orderBy('created_at')
            ->orderBy('id')
            ->first();

        $related = WebsitePost::publishedForWebsite()
            ->where('id', '!=', $post->id)
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('posts.show', compact(
            'post',
            'content',
            'toc',
            'readMinutes',
            'prevPost',
            'nextPost',
            'related',
        ));
    }

    /**
     * Add stable ids to the article's H2s, build the table of contents and
     * make wide tables scrollable on small screens.
     *
     * @return array{0: string, 1: array<int, array{id: string, text: string}>}
     */
    private function prepareContent(string $html): array
    {
        $toc = [];
        $used = [];

        $html = preg_replace_callback(
            '/<h2(\s[^>]*)?>(.*?)<\/h2>/is',
            function (array $match) use (&$toc, &$used): string {
                $text = trim(preg_replace('/\s+/u', ' ', strip_tags($match[2])));
                $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

                if ($text === '') {
                    return $match[0];
                }

                $attrs = $match[1] ?? '';

                if (preg_match('/\bid="([^"]+)"/i', $attrs, $existing)) {
                    $id = $existing[1];
                } else {
                    $base = Str::slug($text) ?: 'section';
                    $id = $base;
                    $suffix = 2;

                    while (in_array($id, $used, true)) {
                        $id = $base.'-'.$suffix++;
                    }

                    $attrs .= ' id="'.$id.'"';
                }

                $used[] = $id;
                $toc[] = ['id' => $id, 'text' => $text];

                return '<h2'.$attrs.'>'.$match[2].'</h2>';
            },
            $html,
        );

        $html = preg_replace(
            '/<table\b.*?<\/table>/is',
            '<div class="kv-table-wrap">$0</div>',
            $html,
        );

        return [$this->formatFaqSections($html), $toc];
    }

    private function formatFaqSections(string $html): string
    {
        return preg_replace_callback(
            '/(<h2\b[^>]*>(.*?)<\/h2>)(.*?)(?=<h2\b|\z)/is',
            function (array $section): string {
                $heading = Str::squish(html_entity_decode(strip_tags($section[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                if (!preg_match('/^(?:FAQs?(?: section)?|Frequently Asked Questions)\s*:?$/i', $heading)) {
                    return $section[0];
                }

                $body = $section[3];
                preg_match_all(
                    '/<p\b[^>]*>\s*<(strong|b)\b[^>]*>((?:(?!<\/p>).)*?)<\/\1>\s*<\/p>|<h3\b[^>]*>(.*?)<\/h3>/is',
                    $body,
                    $matches,
                    PREG_SET_ORDER | PREG_OFFSET_CAPTURE | PREG_UNMATCHED_AS_NULL,
                );

                $questions = [];
                foreach ($matches as $match) {
                    $text = Str::squish(html_entity_decode(strip_tags($match[2][0] ?? $match[3][0]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                    if (str_ends_with($text, '?')) {
                        $questions[] = ['text' => $text, 'offset' => $match[0][1], 'end' => $match[0][1] + strlen($match[0][0])];
                    }
                }

                if (!$questions) {
                    return $section[0];
                }

                $items = [];
                foreach ($questions as $index => $question) {
                    $next = $questions[$index + 1]['offset'] ?? strlen($body);
                    $answer = trim(substr($body, $question['end'], $next - $question['end']));
                    if ($answer === '') {
                        return $section[0];
                    }
                    $items[] = ['question' => $question['text'], 'answer' => $answer];
                }

                return $section[1].substr($body, 0, $questions[0]['offset'])
                    .view('partials.kv.blog-faq', ['items' => $items, 'group' => 'blog-faq-'.md5($section[1])])->render();
            },
            $html,
        ) ?? $html;
    }
}
