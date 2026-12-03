{{--
  Public-site pagination. Laravel's default view is Tailwind markup, which this site does not load,
  so it rendered unstyled with giant arrows. Rendered in a div with role="navigation" on purpose:
  site.css styles every bare <nav> and <nav> link as the header menu.
--}}
@if ($paginator->hasPages())
  <div class="site-pagination" role="navigation" aria-label="{{ __('pagination.label') }}">
    <p class="site-pagination__summary">{{ __('pagination.summary', ['from' => $paginator->firstItem(), 'to' => $paginator->lastItem(), 'total' => $paginator->total()]) }}</p>
    <ul class="site-pagination__list">
      <li>
        @if ($paginator->onFirstPage())
          <span class="site-pagination__step is-disabled" aria-disabled="true">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M10 3 5 8l5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>{{ __('pagination.prev_label') }}</span>
          </span>
        @else
          <a class="site-pagination__step" href="{{ $paginator->previousPageUrl() }}" rel="prev">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M10 3 5 8l5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>{{ __('pagination.prev_label') }}</span>
          </a>
        @endif
      </li>

      @foreach ($elements as $element)
        @if (is_string($element))
          <li class="site-pagination__gap" aria-hidden="true">…</li>
        @endif

        @if (is_array($element))
          @foreach ($element as $page => $url)
            <li>
              @if ($page == $paginator->currentPage())
                <span class="site-pagination__page is-current" aria-current="page" aria-label="{{ __('pagination.current', ['page' => $page]) }}">{{ $page }}</span>
              @else
                <a class="site-pagination__page" href="{{ $url }}" aria-label="{{ __('pagination.page', ['page' => $page]) }}">{{ $page }}</a>
              @endif
            </li>
          @endforeach
        @endif
      @endforeach

      <li>
        @if ($paginator->hasMorePages())
          <a class="site-pagination__step" href="{{ $paginator->nextPageUrl() }}" rel="next">
            <span>{{ __('pagination.next_label') }}</span>
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m6 3 5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        @else
          <span class="site-pagination__step is-disabled" aria-disabled="true">
            <span>{{ __('pagination.next_label') }}</span>
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m6 3 5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
        @endif
      </li>
    </ul>
  </div>
@endif
