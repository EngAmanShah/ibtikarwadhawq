@extends('site.layout')

@php
  $cityArticles = [
    'hofuf'    => ['decoration-hofuf-ahsa', 'gypsum-board-hofuf', 'kitchen-design-ahsa', 'wallpaper-ahsa'],
    'jubail'   => ['decoration-company-jubail', 'gypsum-jubail', 'bedroom-decoration-jubail', 'finishing-contractor-jubail'],
    'mubarraz' => ['kitchen-ahsa', 'wardrobes-ahsa', 'bedroom-decoration-ahsa', 'wallpaper-ahsa'],
    'dammam'   => ['painting-ahsa', 'landscaping-ahsa', 'ceramics-jubail', 'home-finishing-steps'],
  ];
  $relatedSlugs = $cityArticles[$slug] ?? [];
  $relatedArticles = \App\Support\Articles::all()->filter(fn($a) => in_array($a['slug'], $relatedSlugs))->values();
@endphp

@section('content')
<section class="sp-hero service-category-hero" style="min-height:340px;display:flex;align-items:center;">
  <div class="sp-hero-overlay"></div>
  <div class="container" style="position:relative;z-index:2;padding-top:40px;padding-bottom:40px;">
    <div class="sp-hero-body">
      <nav class="sp-breadcrumb">
        <a href="{{ url('/') }}">الرئيسية</a>
        <i class="fa-solid fa-chevron-left"></i>
        <span>{{ $city['name'] }}</span>
      </nav>
      <h1>ديكور {{ $city['name'] }} — تصميم داخلي وتشطيب في {{ $city['region'] }}</h1>
      <p>{{ $city['intro'] }}</p>
      <div class="sp-hero-actions">
        <a class="sp-btn-primary" href="{{ url('/contact') }}"><i class="fa-solid fa-paper-plane"></i> احجز معاينة مجانية في {{ $city['name'] }}</a>
        <a class="sp-btn-ghost" href="{{ url('/services') }}"><i class="fa-solid fa-border-all"></i> نطاق أعمالنا</a>
      </div>
    </div>
  </div>
</section>

<section class="section soft">
  <div class="container">
    <div class="section-head" data-reveal="">
      <div>
        <div class="section-label"><i class="fa-solid fa-briefcase" style="margin-left:6px"></i> خدماتنا في {{ $city['name'] }}</div>
        <h2 class="section-title">خدمات الديكور والتشطيب في {{ $city['name'] }}</h2>
        <p class="section-desc">نقدم في {{ $city['name_full'] }} حزمة متكاملة من خدمات التصميم الداخلي والتشطيب والأثاث المدمج تحت مظلة واحدة.</p>
      </div>
    </div>
    <div class="scope-grid main-services-grid">
      @foreach($services as $s)
        @include('site.partials.service-card', ['s' => $s])
      @endforeach
    </div>
  </div>
</section>

<section class="section">
  <div class="container about-profile equal-frame-grid" data-reveal="">
    <div class="about-frame equal-frame-card">
      <div class="section-label"><i class="fa-solid fa-star" style="margin-left:6px"></i> لماذا ابتكار وذوق في {{ $city['name'] }}؟</div>
      <h2 class="section-title">مميزات خدمتنا في {{ $city['region'] }}</h2>
      <ul class="service-points" style="margin-top:16px">
        @foreach($city['why_points'] as $point)
          <li>{{ $point }}</li>
        @endforeach
      </ul>
      <div class="section-actions" style="margin-top:24px">
        <a class="btn btn-primary" href="{{ url('/contact') }}">تواصل معنا <i class="fa-solid fa-arrow-left"></i></a>
      </div>
    </div>
    <div class="about-frame equal-frame-card" style="background:var(--soft);border-radius:16px;padding:32px;">
      <div class="section-label"><i class="fa-solid fa-location-dot" style="margin-left:6px"></i> نغطي {{ $city['region'] }}</div>
      <h3 class="section-title" style="font-size:1.3rem">خدمات الديكور في {{ $city['name'] }}</h3>
      <ul class="service-points" style="margin-top:12px">
        <li>تصميم داخلي للفلل والشقق والمكاتب</li>
        <li>تشطيبات متكاملة: دهانات، سيراميك، لياسة</li>
        <li>أعمال جبس بورد في الأسقف والجدران</li>
        <li>مطابخ وخزائن مفصّلة على المقاس</li>
        <li>أبواب خشبية وWPC مقاومة للرطوبة</li>
        <li>تنسيق حدائق وأعمال لاندسكيب</li>
      </ul>
    </div>
  </div>
</section>

<section class="section soft">
  <div class="container" data-reveal="">
    <div class="section-head compact-head">
      <div>
        <div class="section-label"><i class="fa-solid fa-circle-question" style="margin-left:6px"></i> أسئلة شائعة</div>
        <h2 class="section-title">أسئلة عن ديكور {{ $city['name'] }}</h2>
      </div>
    </div>
    <div class="faq-list" style="margin-top:28px">
      @foreach($city['faq'] as $i => [$q, $a])
      <details class="faq-item" @if($i === 0) open @endif>
        <summary><h3>{{ $q }}</h3></summary>
        <p>{{ $a }}</p>
      </details>
      @endforeach
    </div>
  </div>
</section>

@if($relatedArticles->isNotEmpty())
<section class="section">
  <div class="container">
    <div class="section-head compact-head" data-reveal="">
      <div>
        <div class="section-label"><i class="fa-solid fa-newspaper" style="margin-left:6px"></i> مقالات مفيدة</div>
        <h2 class="section-title">نصائح ومعلومات عن {{ $city['region'] }}</h2>
      </div>
    </div>
    <div class="article-grid" style="margin-top:24px">
      @foreach($relatedArticles as $a)
        @include('site.partials.article-card', ['a' => $a])
      @endforeach
    </div>
  </div>
</section>
@endif

<section class="sp-contact-strip">
  <div class="container">
    <p>جاهزون لخدمتك في {{ $city['name'] }} — تواصل معنا لمعاينة مجانية وعرض سعر بدون التزام.</p>
    <a class="sp-btn-primary" href="{{ url('/contact') }}"><i class="fa-solid fa-comment-dots"></i> تواصل معنا الآن</a>
  </div>
</section>
@endsection
