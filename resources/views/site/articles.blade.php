@extends('site.layout')

@section('content')
<section class="section soft articles-page">
  <div class="container">
    <nav class="sp-breadcrumb sp-breadcrumb--dark" aria-label="مسار التنقل">
      <a href="{{ url('/') }}">الرئيسية</a>
      <i class="fa-solid fa-chevron-left"></i>
      <span>المقالات</span>
    </nav>
    <div class="section-head">
      <div>
        <div class="section-label"><i class="fa-solid fa-newspaper" style="margin-left:6px;"></i> المقالات والنصائح</div>
        <h1 class="section-title">مقالات عن التصميم الداخلي والتشطيبات والديكور</h1>
        <p class="section-desc">نصائح عملية من فريق {{ setting('brand_name') }} تساعدك على اتخاذ قرارات أفضل في تصميم وتشطيب منزلك، من توزيع المساحات حتى اختيار الخامات.</p>
      </div>
    </div>
    <div class="article-grid">
      @foreach($articles as $a)
        @include('site.partials.article-card', ['a' => $a])
      @endforeach
    </div>
  </div>
</section>
@endsection
