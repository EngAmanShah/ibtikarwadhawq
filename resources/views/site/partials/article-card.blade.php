@php $d = media_dimensions($a['image']); @endphp
<article class="article-card">
  <a class="article-card-media" href="{{ url('/articles/' . $a['slug']) }}" tabindex="-1" aria-hidden="true">
    <img alt="{{ $a['title'] }}" src="{{ media($a['image']) }}"@if($d) width="{{ $d['width'] }}" height="{{ $d['height'] }}"@endif loading="lazy" decoding="async"{!! img_srcset($a['image']) !!} sizes="(max-width: 900px) 92vw, 380px" />
  </a>
  <div class="article-card-body">
    <h3><a href="{{ url('/articles/' . $a['slug']) }}">{{ $a['title'] }}</a></h3>
    <p>{{ \Illuminate\Support\Str::limit($a['description'], 130) }}</p>
    <a class="article-card-more" href="{{ url('/articles/' . $a['slug']) }}">اقرأ المقال<span class="sr-only"> {{ $a['title'] }}</span> <i class="fa-solid fa-arrow-left"></i></a>
  </div>
</article>
