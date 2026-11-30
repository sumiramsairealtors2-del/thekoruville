<div class="blog-hero-frame">
  <section class="blog-hero kv-diagonal-hero" aria-labelledby="blog-hero-title">
    <div class="kv-diagonal-hero-copy">
      <span class="kv-diagonal-hero-label">The Koru Ville · Journal</span>
      <h1 id="blog-hero-title">{{ $heading }}@isset($headingAccent) <span>{{ $headingAccent }}</span>@endisset</h1>
      <nav aria-label="Breadcrumb" class="blog-crumbs">
        <ol>
          <li><a href="{{ url('/') }}">Home</a></li>
          <li aria-current="page">Blog</li>
        </ol>
      </nav>
    </div>
    @if($image)
      <img class="kv-diagonal-hero-image" src="{{ $image }}" alt="" fetchpriority="high">
    @endif
  </section>
</div>
