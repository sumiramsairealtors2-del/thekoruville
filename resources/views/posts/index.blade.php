@extends('layouts.kv')

@section('title', 'Blog | Residential Plots News & Guides – The Koru Ville')
@section('description', 'Read guides and updates on residential plots near Jim Corbett, Kilawali and Kashipur — insights from the team at The Koru Ville on land, location and living.')
@section('hero', '1')

@section('head')
@vite('resources/css/blog.css')
@include('partials.kv.diagonal-hero-styles')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Blog",
  "name": "The Koru Ville Blog",
  "description": "Guides and location intelligence on residential plots near Jim Corbett, Kilawali and Kashipur.",
  "url": "{{ url('/blog') }}",
  "publisher": {
    "@type": "Organization",
    "name": "Sumiram Sai Realtors",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "G-192, Sector 63",
      "addressLocality": "Noida",
      "addressRegion": "Uttar Pradesh",
      "addressCountry": "IN"
    }
  }
}
</script>
@endsection


@section('content')

<div class="blog-page blog-index">
  @include('partials.kv.blog-hero', [
    'heading' => 'The Koru ',
    'headingAccent' => 'Ville Blog',
    'image' => asset('assets/img/kv/kr2.webp'),
  ])

  <section class="blog-shell blog-listing" aria-labelledby="blog-listing-title">
    <div class="blog-listing-heading">
      <span class="kv-eyebrow">Latest Articles</span>
      <h2 id="blog-listing-title">Insights on land, location &amp; living</h2>
      <p>Guides, location intelligence and honest answers for anyone evaluating residential plots near Jim Corbett — written by the team behind The Koru Ville in Kilawali, Uttarakhand.</p>
    </div>

    <div class="blog-layout">
      <aside class="blog-sidebar" aria-label="Explore the blog">
        <div class="blog-sidebar-search">
          <h3>Search</h3>
          <form action="{{ route('posts.index') }}" method="POST" class="blog-search-form" role="search">
            @csrf
            <label class="sr-only" for="blog-search">Search blog</label>
            <input type="search" name="q" id="blog-search" placeholder="Search articles…" value="{{ $query }}" autocomplete="off">
            <button type="submit" aria-label="Search">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            </button>
          </form>
        </div>

        @if($recentPosts->isNotEmpty())
          <div class="blog-recent">
            <h3>Recent Posts</h3>
            <ul>
              @foreach($recentPosts as $entry)
                <li>
                  <a href="{{ route('posts.show', $entry) }}">
                    <img src="{{ $entry->coverImageUrl() ?? asset('assets/img/kv/gallery-900.webp') }}"
                         alt="" loading="lazy" decoding="async">
                    <span>
                      @if($date = $entry->created_at ?? $entry->updated_at)
                        <time datetime="{{ $date->toDateString() }}">{{ $date->format('M d, Y') }}</time>
                      @endif
                      <strong>{{ $entry->title }}</strong>
                    </span>
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        @endif
      </aside>

      <div class="blog-results">
        <p id="blog-search-status" role="status" class="sr-only"></p>
        <div id="blog-search-results">
          @fragment('blog-results')
            <div class="kv-bloggrid" data-current-page="{{ $posts->currentPage() }}" data-result-count="{{ $posts->total().' '.Str::plural('article', $posts->total()) }}">
              @forelse($posts as $post)
                @include('partials.kv.blog-card', ['entry' => $post, 'level' => 'h3'])
              @empty
                <div class="kv-empty">
                  @if($query !== '')
                    No articles found for “{{ $query }}”.
                  @else
                    No articles published yet. Check back soon.
                  @endif
                </div>
              @endforelse
            </div>

            @if($posts->hasPages())
              <div class="kv-pagination">
                {{ $posts->onEachSide(1)->links('pagination.kv', ['query' => $query]) }}
              </div>
            @endif
          @endfragment
        </div>
      </div>
    </div>
  </section>
</div>

<section class="kv-subsection blog-visit" aria-labelledby="blog-visit-title">
  <div class="kv-shell">
    <div class="blog-visit__card">
      <div class="blog-visit__content">
        <p class="blog-visit__location">Kilawali, Kashipur · Uttarakhand</p>
        <h2 class="kv-display" id="blog-visit-title">See the plots for yourself</h2>
        <p class="blog-visit__description">Walk the site with our team, compare plot sizes and ask about current availability and pricing.</p>
        <div class="blog-visit__actions">
          <button type="button" class="kv-btn kv-btn--olive" data-kv-open="enquiry">Request a Site Visit</button>
          <a class="kv-btn kv-btn--ghost" href="{{ route('pricing') }}">View Layout &amp; Price</a>
        </div>
      </div>
      <figure class="blog-visit__media">
        <img src="{{ asset('assets/img/kv/kr2.webp') }}" width="1672" height="941" alt="Architectural rendering of The Koru Ville in Kilawali" loading="lazy" decoding="async">
        <figcaption>Architectural rendering</figcaption>
      </figure>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
  (() => {
    const input = document.getElementById('blog-search');
    const form = input.form;
    const results = document.getElementById('blog-search-results');
    const status = document.getElementById('blog-search-status');
    let timer;
    let pending;
    function scheduleSearch(delay) {
      scheduleUpdate(form.action, { method: 'POST', body: new FormData(form) }, delay);
    }
    function scheduleUpdate(url, options, delay = 0, isPagination = false) {
      clearTimeout(timer);
      pending?.abort();
      status.classList.add('sr-only');
      status.textContent = isPagination ? 'Loading articles…' : 'Searching…';
      results.setAttribute('aria-busy', 'true');
      timer = setTimeout(() => updateResults(url, options, isPagination), delay);
    }
    async function updateResults(url, options, isPagination) {
      const request = new AbortController();
      pending = request;
      try {
        const response = await fetch(url, {
          ...options,
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          signal: request.signal,
        });
        if (!response.ok) throw new Error('Blog results request failed');
        const fragment = document.createElement('template');
        fragment.innerHTML = await response.text();
        if (request.signal.aborted) return;
        const grid = fragment.content.querySelector('[data-result-count]');
        if (!grid) throw new Error('Missing blog results');
        const restoreFocus = isPagination && results.contains(document.activeElement);
        results.replaceChildren(fragment.content);
        status.textContent = isPagination
          ? `Page ${grid.dataset.currentPage}. ${grid.dataset.resultCount} found.`
          : `${grid.dataset.resultCount} found.`;
        if (restoreFocus) {
          const currentPage = results.querySelector('[aria-current="page"]');
          if (currentPage) {
            currentPage.tabIndex = -1;
            currentPage.focus({ preventScroll: true });
          }
        }
        if (!isPagination) window.history.replaceState(window.history.state, '', form.action);
      } catch {
        if (request.signal.aborted) return;
        status.classList.remove('sr-only');
        status.textContent = 'Blog results could not be updated. Try again.';
      } finally {
        if (!request.signal.aborted) results.removeAttribute('aria-busy');
      }
    }
    results.addEventListener('click', (event) => {
      const link = event.target.closest('.kv-pagination a');
      if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey
        || event.ctrlKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      scheduleUpdate(link.href, {}, 0, true);
    });
    results.addEventListener('submit', (event) => {
      if (!event.target.closest('.kv-pagination')) return;
      event.preventDefault();
      scheduleUpdate(event.submitter?.formAction || event.target.action, {
        method: 'POST',
        body: new FormData(event.target),
      }, 0, true);
    });
    input.addEventListener('input', (event) => {
      if (!event.isComposing) scheduleSearch(250);
    });
    input.addEventListener('compositionend', () => scheduleSearch(250));
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      scheduleSearch(0);
    });
  })();
</script>
@endpush
