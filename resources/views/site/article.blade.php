@extends('site.layout')

@php use App\Support\Articles; $img = $article['image']; @endphp

@section('content')
<section class="sp-hero article-hero">
  <img alt="{{ $article['title'] }}" decoding="async" fetchpriority="high" src="{{ media($img) }}"@if($d = media_dimensions($img)) width="{{ $d['width'] }}" height="{{ $d['height'] }}"@endif{!! img_srcset($img) !!} sizes="100vw" />
  <div class="sp-hero-overlay"></div>
  <div class="container">
    <div class="sp-hero-body">
      <nav class="sp-breadcrumb" aria-label="مسار التنقل">
        <a href="{{ url('/') }}">الرئيسية</a>
        <i class="fa-solid fa-chevron-left"></i>
        <a href="{{ url('/articles') }}">المقالات</a>
        <i class="fa-solid fa-chevron-left"></i>
        <span>{{ $article['keyword'] ?? $article['title'] }}</span>
      </nav>
      <h1>{{ $article['title'] }}</h1>
      <div class="article-meta">
        <span><i class="fa-regular fa-calendar"></i> <time datetime="{{ $article['updated'] ?? $article['published'] }}">{{ \Illuminate\Support\Carbon::parse($article['updated'] ?? $article['published'])->format('Y/m/d') }}</time></span>
        <span><i class="fa-regular fa-clock"></i> {{ Articles::readingMinutes($article) }} دقائق قراءة</span>
        <span><i class="fa-solid fa-pen-nib"></i> {{ setting('site_name') }}</span>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container article-layout">
    <article class="article-body">
      <p class="article-intro">{!! Articles::format($article['intro']) !!}</p>

      <nav class="article-toc" aria-label="محتويات المقال">
        <strong><i class="fa-solid fa-list-ul"></i> محتويات المقال</strong>
        <ol>
          @foreach($article['sections'] as $i => $s)
            <li><a href="#s{{ $i + 1 }}">{{ $s['h'] }}</a></li>
          @endforeach
          @if(! empty($article['faq']))<li><a href="#faq">أسئلة شائعة</a></li>@endif
        </ol>
      </nav>

      @foreach($article['sections'] as $i => $s)
        <h2 id="s{{ $i + 1 }}">{{ $s['h'] }}</h2>
        @foreach($s['blocks'] as $block)
          @if(is_array($block))
            <ul>@foreach($block as $li)<li>{!! Articles::format($li) !!}</li>@endforeach</ul>
          @else
            <p>{!! Articles::format($block) !!}</p>
          @endif
        @endforeach
      @endforeach

      @if(! empty($article['faq']))
        <h2 id="faq">أسئلة شائعة</h2>
        <div class="article-faq">
          @foreach($article['faq'] as $f)
            <details>
              <summary>{{ $f[0] }}</summary>
              <p>{{ $f[1] }}</p>
            </details>
          @endforeach
        </div>
      @endif
    </article>

    <aside class="article-aside">
      <div class="article-cta">
        <i class="fa-solid fa-comments"></i>
        <h3>تخطط لمشروع تشطيب أو ديكور؟</h3>
        <p>أرسل لنا تفاصيل مساحتك، ونرتّب معك معاينة في الجبيل أو الأحساء.</p>
        <a class="sp-btn-primary" href="{{ url('/contact') }}"><i class="fa-solid fa-paper-plane"></i> اطلب معاينة</a>
        @if($service)
          <a class="article-service-link" href="{{ url('/services/' . $service->slug) }}"><i class="{{ fa($service->icon) }}"></i> {{ $service->title }}</a>
        @endif
      </div>
    </aside>
  </div>
</section>

@if($related->count())
<section class="section soft">
  <div class="container">
    <div class="section-head"><div><h2 class="section-title">مقالات ذات صلة</h2></div></div>
    <div class="article-grid">
      @foreach($related as $a)
        @include('site.partials.article-card', ['a' => $a])
      @endforeach
    </div>
  </div>
</section>
@endif
@endsection
