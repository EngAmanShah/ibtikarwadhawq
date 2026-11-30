<?php

namespace App\Support;

use Illuminate\Support\Collection;

/** مقالات الموقع — محفوظة في resources/content/articles.php */
class Articles
{
    protected static ?Collection $cache = null;

    public static function all(): Collection
    {
        if (static::$cache === null) {
            $file = resource_path('content/articles.php');
            $items = is_file($file) ? require $file : [];

            static::$cache = collect($items)
                ->map(fn ($a, $slug) => $a + ['slug' => $slug])
                ->sortByDesc('published')
                ->values();
        }

        return static::$cache;
    }

    public static function find(string $slug): ?array
    {
        return static::all()->firstWhere('slug', $slug);
    }

    /** مقالات أخرى، تُقدَّم المقالات المرتبطة بنفس الخدمة */
    public static function related(array $article, int $limit = 3): Collection
    {
        return static::all()
            ->reject(fn ($a) => $a['slug'] === $article['slug'])
            ->sortByDesc(fn ($a) => ($a['service'] ?? null) === ($article['service'] ?? null) ? 1 : 0)
            ->take($limit)
            ->values();
    }

    /** نص آمن مع تحويل [نص](/رابط) إلى رابط داخلي */
    public static function format(string $text): string
    {
        $html = e($text);

        return preg_replace_callback('/\[([^\]]+)\]\((\/[^)\s]*)\)/u', function ($m) {
            return '<a href="' . url($m[2]) . '">' . $m[1] . '</a>';
        }, $html);
    }

    public static function plain(string $text): string
    {
        return preg_replace('/\[([^\]]+)\]\((\/[^)\s]*)\)/u', '$1', $text);
    }

    public static function readingMinutes(array $article): int
    {
        $text = $article['intro'] . ' ' . json_encode($article['sections'], JSON_UNESCAPED_UNICODE);
        $words = count(preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY));

        return max(3, (int) ceil($words / 200));
    }
}
