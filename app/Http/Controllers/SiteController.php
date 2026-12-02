<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\Client;
use App\Models\Document;
use App\Models\Lead;
use App\Models\Service;
use App\Models\Slide;
use App\Support\Articles;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('site.home', [
            'seo' => $this->seo('home'),
            'services' => Service::active()->ordered()->get(),
            'slides' => Slide::active()->ordered()->get(),
            'clients' => Client::active()->ordered()->get(),
            'articles' => Articles::all()->take(3),
        ]);
    }

    public function about()
    {
        return view('site.about', [
            'seo' => $this->seo('about', 'من نحن', '/about'),
            'features' => Block::where('group', 'about_feature')->active()->ordered()->get(),
            'cards' => Block::where('group', 'about_card')->active()->ordered()->get(),
            'values' => Block::where('group', 'about_value')->active()->ordered()->get(),
        ]);
    }

    public function services()
    {
        $services = Service::active()->ordered()->get();

        return view('site.services', [
            'seo' => $this->seo('services', 'الخدمات', '/services', ['services' => $services]),
            'services' => $services,
        ]);
    }

    public function service(string $slug)
    {
        if (in_array($slug, ['cabinets', 'doors', 'renovation'])) {
            return redirect('/services/woodworks', 301);
        }

        $service = Service::active()->where('slug', $slug)->firstOrFail();
        $service->load(['items' => fn ($q) => $q->where('is_active', true)]);

        return view('site.service', [
            'service' => $service,
            'seo' => [
                'title' => $service->meta_title ?: $service->title . ' | ' . setting('brand_name'),
                'description' => $service->meta_description ?: $service->excerpt,
                'image' => $service->hero_image ?: $service->card_image,
                'path' => '/services/' . $service->slug,
                'crumbs' => [['الخدمات', '/services'], [$service->title, '/services/' . $service->slug]],
                'service' => $service,
                'type' => 'ItemPage',
                'updated' => $service->updated_at?->toAtomString(),
            ],
        ]);
    }

    public function articles()
    {
        $articles = Articles::all();

        return view('site.articles', [
            'seo' => [
                'title' => 'مقالات ونصائح التشطيب والتصميم الداخلي | ' . setting('brand_name'),
                'description' => 'مقالات ونصائح عملية عن التصميم الداخلي العملي والجميل، مراحل التشطيب، الدهانات، الجبس بورد، الأرضيات وتنسيق الحدائق في الجبيل والأحساء.',
                'image' => setting('og_image'),
                'path' => '/articles',
                'crumbs' => [['المقالات', '/articles']],
                'type' => 'CollectionPage',
                'articles' => $articles,
            ],
            'articles' => $articles,
        ]);
    }

    public function article(string $slug)
    {
        $article = Articles::find($slug);
        abort_if(! $article, 404);

        $path = '/articles/' . $article['slug'];

        return view('site.article', [
            'article' => $article,
            'related' => Articles::related($article),
            'service' => ! empty($article['service']) ? Service::active()->where('slug', $article['service'])->first() : null,
            'seo' => [
                'title' => $article['meta_title'] ?? $article['title'],
                'description' => $article['description'],
                'image' => $article['image'],
                'path' => $path,
                'crumbs' => [['المقالات', '/articles'], [$article['title'], $path]],
                'type' => 'WebPage',
                'og_type' => 'article',
                'updated' => $article['updated'] ?? $article['published'],
                'article' => $article,
            ],
        ]);
    }

    public function documents()
    {
        return view('site.documents', [
            'seo' => $this->seo('documents', 'الوثائق الرسمية', '/documents'),
            'documents' => Document::active()->ordered()->get(),
            'facts' => Block::where('group', 'company_fact')->active()->ordered()->get(),
        ]);
    }

    public function contact()
    {
        return view('site.contact', [
            'seo' => $this->seo('contact', 'تواصل معنا', '/contact'),
            'services' => Service::active()->ordered()->get(),
        ]);
    }

    public function storeLead(Request $request)
    {
        // حقل مخفي لاصطياد برامج السبام
        if ($request->filled('website')) {
            return response()->json(['ok' => true]);
        }

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:40',
            'service' => 'nullable|string|max:191',
            'space' => 'nullable|string|max:191',
            'message' => 'nullable|string|max:3000',
        ]);

        Lead::create($data + ['ip' => $request->ip(), 'status' => 'new']);

        return response()->json(['ok' => true, 'message' => setting('contact_form_success')]);
    }

    public function location(string $slug)
    {
        $cities = [
            'hofuf' => [
                'name'        => 'الهفوف',
                'name_full'   => 'الهفوف — الأحساء',
                'region'      => 'الأحساء',
                'title'       => 'ديكور الهفوف: تصميم داخلي وتشطيب متكامل في الأحساء',
                'description' => 'خدمات ديكور الهفوف: تصميم داخلي، تشطيبات، جبس بورد، أعمال خشبية وأثاث حسب المقاس في الهفوف والأحساء. ابتكار وذوق — معاينة ميدانية مجانية.',
                'intro'       => 'ابتكار وذوق تقدم خدمات الديكور الداخلي والتشطيب المتكامل في الهفوف والأحساء. من تصميم الفلل والشقق إلى تنفيذ مشاريع التشطيب وتفصيل الأثاث المدمج — كل شيء في تعاقد واحد مع فريق متخصص يعمل في المنطقة.',
                'why_points'  => [
                    'فرع في الأحساء يخدم الهفوف والمبرز وعنك مباشرة.',
                    'معاينة ميدانية مجانية في الهفوف دون التزام.',
                    'تسعير واضح قبل بدء العمل بدون مفاجآت.',
                    'تنفيذ متكامل دون الحاجة لمقاولين متعددين.',
                    'خامات مناسبة لمناخ الأحساء الحار والرطب.',
                ],
                'faq' => [
                    ['هل تقدمون خدمات ديكور في الهفوف؟', 'نعم، لدى ابتكار وذوق فرع في الأحساء يقدم خدمات الديكور والتصميم الداخلي والتشطيب في الهفوف والأحساء بالكامل.'],
                    ['ما خدمات الديكور المتوفرة في الهفوف؟', 'نقدم تصميمًا داخليًا، تشطيبًا متكاملًا، أعمالًا خشبية وجبس بورد، وتفصيل مطابخ وخزائن في الهفوف والأحساء.'],
                    ['هل المعاينة في الهفوف مجانية؟', 'نعم، المعاينة الأولية مجانية في الهفوف وجميع أحياء الأحساء.'],
                    ['هل تنفّذون مشاريع تجارية في الهفوف؟', 'نعم، نخدم المكاتب والمحلات والشقق المفروشة والمشاريع التجارية في الهفوف والأحساء.'],
                ],
            ],
            'jubail' => [
                'name'        => 'الجبيل',
                'name_full'   => 'الجبيل الصناعية',
                'region'      => 'الجبيل',
                'title'       => 'ديكور الجبيل: تصميم داخلي وتشطيب متكامل في الجبيل الصناعية',
                'description' => 'خدمات ديكور الجبيل: تصميم داخلي، تشطيبات، جبس بورد، أعمال خشبية وأثاث حسب المقاس في الجبيل الصناعية والمدنية. ابتكار وذوق — معاينة ميدانية مجانية.',
                'intro'       => 'ابتكار وذوق تقدم خدمات الديكور الداخلي والتشطيب المتكامل في الجبيل. من تصميم الفلل والشقق السكنية إلى تجهيزات المنشآت الصناعية والتجارية — فريق متخصص يعمل في الجبيل ويفهم طبيعة المساكن والمشاريع في المنطقة.',
                'why_points'  => [
                    'خبرة في مشاريع سكنية وتجارية بالجبيل الصناعية والمدنية.',
                    'معاينة ميدانية مجانية في الجبيل دون التزام.',
                    'تسعير واضح قبل بدء العمل بدون مفاجآت.',
                    'تنفيذ متكامل من التشطيب حتى الأثاث المدمج.',
                    'خامات تتحمل المناخ الساحلي في الجبيل.',
                ],
                'faq' => [
                    ['هل تقدمون خدمات ديكور في الجبيل؟', 'نعم، ابتكار وذوق تقدم خدمات الديكور والتصميم الداخلي والتشطيب في الجبيل الصناعية والمدنية.'],
                    ['ما خدمات الديكور المتوفرة في الجبيل؟', 'نقدم تصميمًا داخليًا، تشطيبًا متكاملًا، أعمالًا خشبية وجبس بورد، وتفصيل مطابخ وخزائن في الجبيل.'],
                    ['هل المعاينة في الجبيل مجانية؟', 'نعم، المعاينة الأولية مجانية في الجبيل وعموم المنطقة الشرقية.'],
                    ['هل تنفّذون مشاريع سكنية وتجارية في الجبيل الصناعية؟', 'نعم، نخدم الوحدات السكنية والمجمعات والمكاتب والمنشآت التجارية في الجبيل.'],
                ],
            ],
            'mubarraz' => [
                'name'        => 'المبرز',
                'name_full'   => 'المبرز — الأحساء',
                'region'      => 'المبرز',
                'title'       => 'ديكور المبرز: تصميم داخلي وتشطيب في المبرز بالأحساء',
                'description' => 'خدمات ديكور المبرز بالأحساء: تصميم داخلي، تشطيبات، جبس بورد، مطابخ وخزائن مفصّلة في المبرز. ابتكار وذوق — معاينة مجانية في المبرز وجميع أحياء الأحساء.',
                'intro'       => 'ابتكار وذوق تخدم المبرز وجميع أحياء مدينة المبرز في الأحساء بخدمات ديكور داخلي متكامل وتشطيب وأثاث مدمج. فريق متخصص يغطي المبرز ويصل إليك في أسرع وقت.',
                'why_points'  => [
                    'تغطية شاملة لأحياء المبرز في الأحساء.',
                    'معاينة ميدانية مجانية في المبرز دون التزام.',
                    'تسعير واضح قبل بدء العمل.',
                    'تنفيذ متكامل دون مقاولين متعددين.',
                    'خبرة في مشاريع سكنية بالمبرز والأحساء.',
                ],
                'faq' => [
                    ['هل تقدمون خدمات ديكور في المبرز؟', 'نعم، نغطي المبرز وجميع أحياء الأحساء بخدمات الديكور الداخلي والتشطيب والأثاث المدمج.'],
                    ['ما المسافة من الهفوف إلى المبرز؟', 'المبرز تقع في الأحساء مجاورة للهفوف، وفريقنا يغطي كلتا المدينتين بشكل منتظم.'],
                    ['هل المعاينة في المبرز مجانية؟', 'نعم، المعاينة الأولية مجانية في المبرز وعموم الأحساء.'],
                    ['هل تفصّلون مطابخ وخزائن في المبرز؟', 'نعم، ننفذ تفصيل مطابخ وخزائن مدمجة وأثاث على المقاس في المبرز بالأحساء.'],
                ],
            ],
            'dammam' => [
                'name'        => 'الدمام',
                'name_full'   => 'الدمام',
                'region'      => 'الدمام',
                'title'       => 'ديكور الدمام: تصميم داخلي وتشطيب متكامل في الدمام',
                'description' => 'خدمات ديكور الدمام: تصميم داخلي، تشطيبات، جبس بورد، أعمال خشبية وأثاث مفصّل في الدمام والمنطقة الشرقية. ابتكار وذوق — معاينة ميدانية مجانية.',
                'intro'       => 'ابتكار وذوق تقدم خدمات الديكور الداخلي والتشطيب المتكامل في الدمام وعموم المنطقة الشرقية. من الفلل إلى الشقق إلى المكاتب — تنفيذ متكامل بفريق يعمل في المنطقة ويفهم متطلباتها.',
                'why_points'  => [
                    'تغطية الدمام وعموم المنطقة الشرقية.',
                    'معاينة ميدانية مجانية في الدمام دون التزام.',
                    'تسعير شفاف مكتوب قبل بدء العمل.',
                    'تنفيذ متكامل من التصميم حتى التسليم.',
                    'خبرة في مشاريع سكنية وتجارية بالمنطقة الشرقية.',
                ],
                'faq' => [
                    ['هل تقدمون خدمات ديكور في الدمام؟', 'نعم، نغطي الدمام وعموم المنطقة الشرقية بخدمات الديكور الداخلي والتشطيب والأثاث المدمج.'],
                    ['ما خدمات الديكور المتوفرة في الدمام؟', 'تصميم داخلي، تشطيب متكامل، أعمال خشبية وجبس بورد، مطابخ وخزائن مفصّلة في الدمام.'],
                    ['هل المعاينة في الدمام مجانية؟', 'نعم، المعاينة الأولية مجانية في الدمام والمنطقة الشرقية.'],
                    ['هل تنفّذون تشطيب فلل في الدمام؟', 'نعم، ننفذ تشطيبات الفلل والشقق والوحدات التجارية في الدمام بمقاولة متكاملة.'],
                ],
            ],
        ];

        abort_if(! isset($cities[$slug]), 404);

        $city = $cities[$slug];
        $services = Service::active()->ordered()->get();

        return view('site.location', [
            'city'     => $city,
            'slug'     => $slug,
            'services' => $services,
            'seo'      => [
                'title'       => $city['title'],
                'description' => $city['description'],
                'image'       => setting('og_image'),
                'path'        => '/locations/' . $slug,
                'crumbs'      => [[$city['name'], '/locations/' . $slug]],
                'type'        => 'WebPage',
            ],
        ]);
    }

    public function sitemap()
    {
        $base = site_base();
        $services = Service::active()->ordered()->get();

        $pages = [
            ['/', '1.0', 'site/home.blade.php'],
            ['/about', '0.8', 'site/about.blade.php'],
            ['/services', '0.9', 'site/services.blade.php'],
            ['/articles', '0.8', '../content/articles.php'],
            ['/documents', '0.7', 'site/documents.blade.php'],
            ['/contact', '0.8', 'site/contact.blade.php'],
        ];

        $urls = [];
        foreach ($pages as [$path, $priority, $view]) {
            $urls[] = [
                'loc' => $base . $path,
                'lastmod' => $this->lastModified($view),
                'priority' => $priority,
                'image' => null,
                'title' => null,
            ];
        }

        foreach (['hofuf', 'jubail', 'mubarraz', 'dammam'] as $citySlug) {
            $urls[] = [
                'loc'     => $base . '/locations/' . $citySlug,
                'lastmod' => now()->toDateString(),
                'priority' => '0.9',
                'image'   => null,
                'title'   => null,
            ];
        }

        foreach ($services as $service) {
            $urls[] = [
                'loc' => $base . '/services/' . $service->slug,
                'lastmod' => optional($service->updated_at)->toDateString() ?: $this->lastModified('site/service.blade.php'),
                'priority' => '0.8',
                'image' => absolute_media($service->hero_image ?: $service->card_image),
                'title' => $service->title,
            ];
        }

        foreach (Articles::all() as $article) {
            $urls[] = [
                'loc' => $base . '/articles/' . $article['slug'],
                'lastmod' => $article['updated'] ?? $article['published'],
                'priority' => '0.7',
                'image' => absolute_media($article['image']),
                'title' => $article['title'],
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
        foreach ($urls as $url) {
            $xml .= '  <url><loc>' . e($url['loc']) . '</loc>'
                . '<lastmod>' . e($url['lastmod']) . '</lastmod>'
                . '<priority>' . e($url['priority']) . '</priority>';
            if ($url['image']) {
                $xml .= '<image:image><image:loc>' . e($url['image']) . '</image:loc>'
                    . ($url['title'] ? '<image:title>' . e($url['title']) . '</image:title>' : '')
                    . '</image:image>';
            }
            $xml .= '</url>' . "\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /** ملف llms.txt لتعريف وكلاء الذكاء الاصطناعي بمحتوى الموقع */
    public function llms()
    {
        $base = site_base();
        $brand = setting('brand_name');
        $lines = [
            '# ' . (setting('site_name') ?: $brand),
            '',
            '> ' . (setting('seo_home_description') ?: setting('footer_text')),
            '',
            '## نبذة',
            '',
            '- الشركة: ' . $brand . ' — ' . (setting('brand_suffix') ?: 'للمقاولات'),
            '- نطاق الخدمة: ' . implode('، ', \App\Models\Setting::list('seo_areas')),
            '- المدينة: ' . setting('seo_city') . ' — ' . setting('seo_region'),
            '- الهاتف: ' . setting('phone_main'),
            '- البريد: ' . setting('email'),
            '',
            '## الخدمات',
            '',
        ];

        foreach (Service::active()->ordered()->get() as $service) {
            $lines[] = '- [' . $service->title . '](' . $base . '/services/' . $service->slug . '): ' . trim((string) ($service->excerpt ?: $service->subtitle));
        }

        $lines = array_merge($lines, ['', '## المقالات', '']);
        foreach (Articles::all() as $article) {
            $lines[] = '- [' . $article['title'] . '](' . $base . '/articles/' . $article['slug'] . '): ' . $article['description'];
        }

        $lines = array_merge($lines, [
            '',
            '## الصفحات',
            '',
            '- [عن ' . $brand . '](' . $base . '/about)',
            '- [نطاق الأعمال](' . $base . '/services)',
            '- [الوثائق الرسمية](' . $base . '/documents)',
            '- [تواصل معنا](' . $base . '/contact)',
            '',
        ]);

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    protected function lastModified(string $view): string
    {
        $file = resource_path('views/' . $view);

        return is_file($file) ? date('Y-m-d', filemtime($file)) : now()->toDateString();
    }

    protected function seo(string $page, ?string $crumb = null, string $path = '/', array $extra = []): array
    {
        $types = [
            'home' => 'WebPage',
            'about' => 'AboutPage',
            'services' => 'CollectionPage',
            'documents' => 'CollectionPage',
            'contact' => 'ContactPage',
        ];

        return array_merge([
            'title' => setting("seo_{$page}_title"),
            'description' => setting("seo_{$page}_description"),
            'image' => setting('og_image'),
            'path' => $path,
            'crumbs' => $crumb ? [[$crumb, $path]] : [],
            'type' => $types[$page] ?? 'WebPage',
        ], $extra);
    }
}
