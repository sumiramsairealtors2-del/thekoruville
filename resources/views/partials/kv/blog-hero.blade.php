<div @class(['blog-hero-frame', 'blog-hero-frame--cover' => $isArticle && $image])>
  <section @class(['blog-hero', 'kv-diagonal-hero' => !$isArticle, 'blog-hero--cover' => $isArticle && $image]) aria-labelledby="blog-hero-title">
    <div class="kv-diagonal-hero-copy">
      <span class="kv-diagonal-hero-label">The Koru Ville · Journal</span>
      <h1 id="blog-hero-title">{{ $heading }}@isset($headingAccent) <span>{{ $headingAccent }}</span>@endisset</h1>
      <nav aria-label="Breadcrumb" class="blog-crumbs">
        <ol>
          <li><a href="{{ url('/') }}">Home</a></li>
          @if($isArticle)
            <li><a href="{{ route('posts.index') }}">Blog</a></li>
            <li aria-current="page" title="{{ $heading }}"><span>{{ $heading }}</span></li>
          @else
            <li aria-current="page">Blog</li>
          @endif
        </ol>
      </nav>
    </div>
    @if($image)
      <img class="{{ $isArticle ? 'blog-hero-cover' : 'kv-diagonal-hero-image' }}" src="{{ $image }}" alt="" fetchpriority="high">
    @endif
  </section>
</div>
