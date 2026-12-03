<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Imports the December 2026 set of trilingual NEO-LABS articles (data/neo_labs_articles_2026_12.json).
 *
 * Idempotent: articles are matched by their English slug, so a second run updates them instead of
 * creating duplicates. The cover is the photo of the linked product, copied into public/articles
 * together with its optimized variants so the article pages stay local and responsive.
 *
 * Run: php artisan db:seed --class=NeoLabsArticlesSeeder --force
 */
class NeoLabsArticlesSeeder extends Seeder
{
    private const DATA_FILE = __DIR__ . '/data/neo_labs_articles_2026_12.json';
    private const LOCALES = ['uz', 'ru', 'en'];

    public function run(): void
    {
        $items = json_decode((string) file_get_contents(self::DATA_FILE), true, 512, JSON_THROW_ON_ERROR);
        $created = 0;
        $updated = 0;

        foreach ($items as $item) {
            $attributes = [
                'photo' => $this->coverFor($item['cover_product_id'] ?? null),
                'schema_type' => $item['schema_type'] ?? 'BlogPosting',
                'robots' => 'index,follow',
            ];

            $references = array_map(fn (array $ref) => [
                '@type' => 'CreativeWork',
                'name' => $ref['name'],
                'url' => $ref['url'],
            ], $item['references'] ?? []);

            foreach (self::LOCALES as $locale) {
                $content = $item[$locale];
                $attributes["title_{$locale}"] = $content['title'];
                $attributes["description_{$locale}"] = $content['body_html'];
                $attributes["seo_title_{$locale}"] = $content['seo_title'];
                $attributes["meta_description_{$locale}"] = $content['meta_description'];
                $attributes["schema_description_{$locale}"] = $content['schema_description'];
                $attributes["og_title_{$locale}"] = $content['og_title'];
                $attributes["og_description_{$locale}"] = $content['og_description'];
                $attributes["image_alt_{$locale}"] = $content['image_alt'];
                $attributes["focus_keyword_{$locale}"] = $content['focus_keyword'];
                $attributes["keywords_{$locale}"] = array_values($content['keywords']);
                $attributes["faqs_{$locale}"] = array_values($content['faqs']);
                $attributes["references_{$locale}"] = $references;
                $attributes["slug_{$locale}"] = Str::slug($content['title']);
            }

            $article = Article::query()->updateOrCreate(['slug_en' => $attributes['slug_en']], $attributes);
            $article->wasRecentlyCreated ? $created++ : $updated++;
        }

        $this->command?->info("NEO-LABS articles: {$created} created, {$updated} updated.");
    }

    /** Copy the product photo (and its optimized variants) into public/articles and return the stored path. */
    private function coverFor($productId): ?string
    {
        $product = $productId ? Product::query()->find($productId) : null;
        $source = $product ? ltrim(str_replace('\\', '/', (string) $product->image), '/') : '';
        if ($source === '' || Str::startsWith($source, ['http://', 'https://'])) {
            return null;
        }

        $file = basename($source);
        $from = public_path(Str::startsWith($source, 'products/') ? $source : 'products/' . $file);
        if (!is_file($from)) {
            return null;
        }

        if (!is_dir(public_path('articles/optimized'))) {
            mkdir(public_path('articles/optimized'), 0755, true);
        }
        if (!is_file(public_path('articles/' . $file))) {
            copy($from, public_path('articles/' . $file));
        }

        $stem = pathinfo($file, PATHINFO_FILENAME);
        foreach (glob(public_path('products/optimized/' . $stem . '-*')) ?: [] as $variant) {
            $target = public_path('articles/optimized/' . basename($variant));
            if (!is_file($target)) {
                copy($variant, $target);
            }
        }

        return 'articles/' . $file;
    }
}
