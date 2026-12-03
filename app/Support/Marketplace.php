<?php

namespace App\Support;

/**
 * Links to the Uzum Market shop where NEO-LABS products are sold.
 *
 * A product points at its own listing through `external_purchase_url` (admin → product →
 * sales mode "external"); the shop itself is configured in config/seo.php.
 */
class Marketplace
{
    public static function isUzum(?string $url): bool
    {
        $host = strtolower((string) parse_url((string) $url, PHP_URL_HOST));

        return in_array($host, ['uzum.uz', 'www.uzum.uz'], true);
    }

    /**
     * Uzum Market serves its pages under /uz and /ru and resolves a listing by the id at the end
     * of the slug, so the same link can be sent to the visitor's language. English falls back to Russian.
     */
    public static function localize(?string $url, ?string $locale = null): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }
        if (!self::isUzum($url)) {
            return $url;
        }

        $language = ($locale ?: app()->getLocale()) === 'uz' ? 'uz' : 'ru';

        return preg_replace('#^(https?://(?:www\.)?uzum\.uz)/(?:uz|ru)(?=/|$)#i', '$1/' . $language, $url);
    }

    public static function shopUrl(?string $locale = null): ?string
    {
        return self::localize(config('seo.uzum_shop_url'), $locale);
    }

    public static function shopName(): string
    {
        return (string) config('seo.uzum_shop_name', 'Uzum Market');
    }

    /** True when the product's purchase link leads to its Uzum Market listing. */
    public static function sellsOnUzum($product): bool
    {
        return $product->effective_sales_mode === 'external' && self::isUzum($product->external_purchase_url);
    }
}
