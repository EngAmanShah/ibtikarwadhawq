<?php

namespace App\Support;

use App\Models\Branch;
use App\Models\Setting;

/**
 * بيانات schema.org (JSON-LD) لصفحات الموقع.
 * تُبنى هنا في PHP لأن كلمة @context داخل ملفات Blade تُفسَّر كتوجيه وتُفسد الـ JSON.
 */
class Schema
{
    protected const CONTEXT = 'https://schema.org';

    protected const SOCIAL_KEYS = ['instagram', 'snapchat', 'tiktok', 'x', 'facebook', 'linkedin', 'youtube'];

    public static function graph(array $seo, $branches = null, $services = null): array
    {
        $base = site_base();
        $path = $seo['path'] ?? '/';
        $canonical = $base . ($path === '/' ? '/' : $path);
        $siteName = setting('site_name') ?: setting('brand_name');
        $brand = setting('brand_name') ?: $siteName;
        $pageImage = absolute_media($seo['image'] ?? setting('og_image'));
        $branches ??= self::loadBranches();
        $services ??= self::menuServices();

        $graph = [
            self::business($base, $siteName, $brand, $pageImage, $branches, $services),
            [
                '@type'    => 'WebSite',
                '@id'      => $base . '/#website',
                'url'      => $base . '/',
                'name'     => $siteName,
                'inLanguage' => 'ar-SA',
                'publisher' => ['@id' => $base . '/#business'],
                'potentialAction' => [
                    '@type'       => 'SearchAction',
                    'target'      => ['@type' => 'EntryPoint', 'urlTemplate' => $base . '/articles?q={search_term_string}'],
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            self::webPage($canonical, $seo, $pageImage, $base),
        ];

        if (! empty($seo['crumbs'])) {
            $crumbs = array_merge([['الرئيسية', '/']], $seo['crumbs']);
            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $canonical . '#breadcrumb',
                'itemListElement' => collect($crumbs)->values()->map(fn ($c, $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $c[0],
                    'item' => $base . ($c[1] === '/' ? '/' : $c[1]),
                ])->all(),
            ];
        }

        if (! empty($seo['service'])) {
            $graph[] = self::service($seo['service'], $canonical, $base, $pageImage);
        }

        if (! empty($seo['services'])) {
            $graph[] = [
                '@type' => 'ItemList',
                '@id' => $canonical . '#services',
                'name' => $seo['title'],
                'itemListElement' => collect($seo['services'])->values()->map(fn ($s, $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $s->title,
                    'url' => $base . '/services/' . $s->slug,
                ])->all(),
            ];
        }

        if (! empty($seo['articles'])) {
            $graph[] = [
                '@type' => 'ItemList',
                '@id' => $canonical . '#articles',
                'name' => $seo['title'],
                'itemListElement' => collect($seo['articles'])->values()->map(fn ($a, $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $a['title'],
                    'url' => $base . '/articles/' . $a['slug'],
                ])->all(),
            ];
        }

        if (! empty($seo['article'])) {
            $graph = array_merge($graph, self::article($seo['article'], $canonical, $base, $pageImage));
        }

        return ['@context' => self::CONTEXT, '@graph' => $graph];
    }

    protected static function article(array $a, string $canonical, string $base, string $pageImage): array
    {
        $nodes = [[
            '@type' => 'BlogPosting',
            '@id' => $canonical . '#article',
            'headline' => $a['title'],
            'description' => $a['description'],
            'keywords' => $a['keyword'] ?? null,
            'image' => $pageImage,
            'datePublished' => $a['published'],
            'dateModified' => $a['updated'] ?? $a['published'],
            'inLanguage' => 'ar-SA',
            'mainEntityOfPage' => ['@id' => $canonical . '#webpage'],
            'author' => ['@id' => $base . '/#business'],
            'publisher' => ['@id' => $base . '/#business'],
            'articleSection' => collect($a['sections'])->pluck('h')->all(),
        ]];

        if (! empty($a['faq'])) {
            $nodes[] = [
                '@type' => 'FAQPage',
                '@id' => $canonical . '#faq',
                'mainEntity' => collect($a['faq'])->map(fn ($f) => [
                    '@type' => 'Question',
                    'name' => $f[0],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
                ])->all(),
            ];
        }

        if (! empty($a['steps'])) {
            $nodes[] = [
                '@type' => 'HowTo',
                '@id' => $canonical . '#howto',
                'name' => $a['title'],
                'description' => $a['description'],
                'inLanguage' => 'ar-SA',
                'step' => collect($a['steps'])->values()->map(fn ($s, $i) => [
                    '@type' => 'HowToStep',
                    'position' => $i + 1,
                    'name' => $s['name'],
                    'text' => $s['text'],
                ])->all(),
            ];
        }

        return array_map(fn ($n) => array_filter($n, fn ($v) => $v !== null && $v !== ''), $nodes);
    }

    protected static function business(string $base, string $siteName, string $brand, string $pageImage, $branches, $services): array
    {
        $logoPath = setting('logo_icon');
        $logo = [
            '@type' => 'ImageObject',
            '@id' => $base . '/#logo',
            'url' => absolute_media($logoPath),
            'contentUrl' => absolute_media($logoPath),
        ];
        $logoDims = media_dimensions($logoPath);
        if ($logoDims) {
            $logo['width'] = $logoDims['width'];
            $logo['height'] = $logoDims['height'];
        }

        $areas = array_values(array_filter(Setting::list('seo_areas')));
        $socials = [];
        foreach (self::SOCIAL_KEYS as $key) {
            $url = trim((string) setting('social_' . $key));
            if ($url !== '') $socials[] = $url;
        }

        $lat = trim((string) setting('seo_lat'));
        $lng = trim((string) setting('seo_lng'));
        $mapUrl = trim((string) setting('seo_map_url'));
        $openingHours = trim((string) setting('seo_opening_hours'));
        $priceRange = trim((string) setting('seo_price_range'));
        $foundingYear = trim((string) setting('seo_founding_year'));

        $node = [
            '@type' => ['GeneralContractor', 'HomeAndConstructionBusiness', 'InteriorDesigner', 'FurnitureStore'],
            '@id' => $base . '/#business',
            'name' => $siteName,
            'alternateName' => $brand,
            'url' => $base . '/',
            'description' => setting('seo_home_description') ?: setting('footer_text'),
            'logo' => $logo,
            'image' => $pageImage ? ['@type' => 'ImageObject', 'url' => $pageImage] : $logo,
            'email' => setting('email'),
            'telephone' => setting('phone_main'),
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'addressLocality' => setting('seo_city'),
                'addressRegion' => setting('seo_region'),
                'postalCode' => setting('seo_postal'),
                'addressCountry' => 'SA',
            ]),
            'geo' => ($lat && $lng) ? [
                '@type' => 'GeoCoordinates',
                'latitude'  => (float) $lat,
                'longitude' => (float) $lng,
            ] : null,
            'hasMap'          => $mapUrl ?: null,
            'openingHours'    => $openingHours ?: null,
            'priceRange'      => $priceRange ?: null,
            'foundingDate'    => $foundingYear ?: null,
            'areaServed'      => array_map(fn ($city) => ['@type' => 'City', 'name' => $city], $areas),
            'sameAs'          => $socials,
            'contactPoint'    => $branches->map(fn ($b) => array_filter([
                '@type'             => 'ContactPoint',
                'name'              => $b->title,
                'telephone'         => $b->phone_link,
                'contactType'       => 'customer service',
                'areaServed'        => 'SA',
                'availableLanguage' => 'Arabic',
            ]))->values()->all(),
            'knowsLanguage'      => ['ar', 'en'],
            'currenciesAccepted' => 'SAR',
            'slogan'             => setting('brand_suffix') ?: null,
            'potentialAction'    => [
                '@type'  => 'ReserveAction',
                'target' => $base . '/contact',
                'name'   => 'احجز معاينة مجانية',
                'object' => ['@type' => 'Service', 'name' => 'استشارة ومعاينة ميدانية'],
            ],
        ];

        if ($services->isNotEmpty()) {
            $node['hasOfferCatalog'] = [
                '@type' => 'OfferCatalog',
                'name' => 'خدمات ' . $brand,
                'itemListElement' => $services->values()->map(fn ($s) => [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => $s->title,
                        'description' => $s->excerpt,
                        'url' => $base . '/services/' . $s->slug,
                    ],
                ])->all(),
            ];
        }

        return array_filter($node, fn ($value) => $value !== null && $value !== '' && $value !== []);
    }

    protected static function loadBranches()
    {
        try {
            return Branch::active()->ordered()->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    protected static function menuServices()
    {
        try {
            return \App\Models\Service::active()->where('in_menu', true)->ordered()->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    protected static function webPage(string $canonical, array $seo, string $pageImage, string $base): array
    {
        $node = [
            '@type' => $seo['type'] ?? 'WebPage',
            '@id' => $canonical . '#webpage',
            'url' => $canonical,
            'name' => $seo['title'],
            'description' => $seo['description'],
            'inLanguage' => 'ar-SA',
            'isPartOf' => ['@id' => $base . '/#website'],
            'about' => ['@id' => $base . '/#business'],
        ];

        if ($pageImage) {
            $node['primaryImageOfPage'] = ['@type' => 'ImageObject', 'url' => $pageImage];
        }

        if (! empty($seo['updated'])) {
            $node['dateModified'] = $seo['updated'];
        }

        if (! empty($seo['crumbs'])) {
            $node['breadcrumb'] = ['@id' => $canonical . '#breadcrumb'];
        }

        return array_filter($node, fn ($value) => $value !== null && $value !== '');
    }

    protected static function service($service, string $canonical, string $base, string $pageImage): array
    {
        $node = [
            '@type' => 'Service',
            '@id' => $canonical . '#service',
            'name' => $service->title,
            'serviceType' => $service->title,
            'description' => $service->meta_description ?: $service->excerpt,
            'url' => $canonical,
            'image' => absolute_media($service->hero_image ?: $service->card_image) ?: $pageImage,
            'provider' => ['@id' => $base . '/#business'],
            'areaServed' => array_map(
                fn ($city) => ['@type' => 'City', 'name' => $city],
                array_values(array_filter(Setting::list('seo_areas')))
            ),
        ];

        $items = $service->relationLoaded('items') ? $service->items : collect();
        if ($items->isNotEmpty()) {
            $node['hasOfferCatalog'] = [
                '@type' => 'OfferCatalog',
                'name' => $service->title,
                'itemListElement' => $items->values()->map(fn ($item) => [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => $item->title,
                        'description' => collect($item->points)->take(3)->implode('، ') ?: null,
                    ],
                ])->all(),
            ];
        }

        return array_filter($node, fn ($value) => $value !== null && $value !== '' && $value !== []);
    }
}
