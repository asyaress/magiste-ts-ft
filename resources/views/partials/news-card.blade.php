{{-- Kartu berita. Param: $post --}}
<div class="single-blog-style1 news-card">
    <div class="img-holder">
        <div class="inner">
            <a href="{{ route('berita.show', $post->slug) }}">
                <img loading="lazy" decoding="async" src="{{ $post->image_url ?? asset('assets/images/depan4.webp') }}" alt="{{ $post->image_alt ?? $post->title }}">
            </a>
        </div>
    </div>
    <div class="text-holder">
        <ul class="meta-info">
            <li><i class="flaticon-calendar"></i> {{ optional($post->published_at)->translatedFormat('d F Y') }}</li>
            @if($post->author_name)<li><i class="flaticon-user"></i> {{ $post->author_name }}</li>@endif
        </ul>
        <h3 class="blog-title"><a href="{{ route('berita.show', $post->slug) }}">{{ $post->title }}</a></h3>
        @if($post->excerpt)<div class="text"><p>{{ \Illuminate\Support\Str::limit($post->excerpt, 150) }}</p></div>@endif
        <a class="news-more" href="{{ route('berita.show', $post->slug) }}">Baca selengkapnya <i class="flaticon-right-arrow-1"></i></a>
    </div>
</div>
@once
    @push('styles')
        <style>
            .news-card{height:100%;display:flex;flex-direction:column}
            .news-card .img-holder .inner{aspect-ratio:16/10;overflow:hidden;border-radius:12px 12px 0 0}
            .news-card .img-holder img{width:100%;height:100%;object-fit:cover;transition:transform .5s}
            .news-card:hover .img-holder img{transform:scale(1.05)}
            .news-card .text-holder{flex:1;display:flex;flex-direction:column}
            .news-card .text{flex:1}
            .news-more{font-weight:600;color:#ff6b00;font-size:14px;display:inline-flex;align-items:center;gap:6px;margin-top:6px}
            .news-more i{font-size:11px}
        </style>
    @endpush
@endonce
