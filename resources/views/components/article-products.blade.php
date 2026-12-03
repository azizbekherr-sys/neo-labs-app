@props(['products'])

@php
  $locale = in_array(app()->getLocale(), ['uz', 'ru', 'en'], true) ? app()->getLocale() : 'ru';
@endphp

@if($products->isNotEmpty())
  <aside class="article-products" aria-labelledby="article-products-title">
    <h2 id="article-products-title">{{ __('content.market.article_title') }}</h2>
    <ul class="article-products__list">
      @foreach($products as $product)
        @php
          $name = trim((string) (\App\Support\Content::localized($product, 'name', $locale) ?: 'NEO-LABS'));
          $type = trim((string) (\App\Support\Content::localized($product, 'type', $locale) ?: \App\Support\Content::localized($product, 'form', $locale) ?: ''));
          $primaryImage = is_array($product->images) && count($product->images) ? $product->images[0] : ($product->image ?? null);
          $media = \App\Support\Media::responsive(is_string($primaryImage) ? $primaryImage : null, 'products', [320, 640]);
          $url = route('product.show', ['product' => $product, 'slug' => \Illuminate\Support\Str::slug($name)]);
          $buyUrl = $product->effective_sales_mode === 'external'
              ? \App\Support\Marketplace::localize($product->external_purchase_url, $locale)
              : null;
          $buyLabel = \App\Support\Marketplace::sellsOnUzum($product) ? __('content.market.buy') : __('content.product.external_buy');
        @endphp
        <li class="article-product">
          <a class="article-product__media" href="{{ $url }}" tabindex="-1" aria-hidden="true">
            <img src="{{ $media['src'] }}" @if($media['srcset']) srcset="{{ $media['srcset'] }}" sizes="160px" @endif alt="" width="{{ $media['width'] }}" height="{{ $media['height'] }}" loading="lazy" decoding="async">
          </a>
          <div class="article-product__body">
            @if($type !== '')<p class="article-product__type">{{ $type }}</p>@endif
            <h3 class="article-product__name"><a href="{{ $url }}">{{ $name }}</a></h3>
            <div class="article-product__actions">
              @if($buyUrl)
                <a class="primary-action" href="{{ $buyUrl }}" target="_blank" rel="nofollow sponsored noopener">{{ $buyLabel }} <span aria-hidden="true">→</span></a>
              @endif
              <a class="secondary-action" href="{{ $url }}">{{ __('content.product.details') }}</a>
            </div>
          </div>
        </li>
      @endforeach
    </ul>
    <p class="article-products__note">{{ __('content.product.disclaimer') }}</p>
  </aside>
@endif
