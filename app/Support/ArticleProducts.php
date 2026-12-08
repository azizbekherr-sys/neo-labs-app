<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Products an article links to in its text (links like /uz/product/3/...), in the order they are
 * first mentioned. Lets the article page offer those products without a separate relation to maintain.
 */
class ArticleProducts
{
    public static function mentionedIn(?string $html, int $limit = 4): Collection
    {
        // Only links to this site's own product pages count: marketplace URLs (uzum.uz/uz/product/...)
        // share the same path shape and must not be mistaken for a product id.
        $host = preg_quote((string) parse_url((string) config('app.url'), PHP_URL_HOST), '#');
        $pattern = '#href=["\'](?:https?://(?:www\.)?' . $host . ')?/(?:uz|ru|en)/product/(\d+)(?=[/"\'?\#])#i';

        if (!preg_match_all($pattern, (string) $html, $matches)) {
            return collect();
        }

        $ids = array_slice(array_values(array_unique(array_map('intval', $matches[1]))), 0, $limit);
        $products = Product::query()->whereIn('id', $ids)->where('status', 'active')->get()->keyBy('id');

        return collect($ids)->map(fn (int $id) => $products->get($id))->filter()->values();
    }
}
