@extends('layouts.app')
@section('title', $post->title . ' - Magister Teknik Sipil Universitas Mulawarman')
@section('meta-added', '1')
@push('meta')
    @php $desc = \Illuminate\Support\Str::limit($post->excerpt ?: strip_tags((string) $post->body), 155); @endphp
    <meta name="description" content="{{ $desc }}">
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $post->title }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:image" content="{{ $post->image_url ?? asset('assets/images/og-image.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="{{ url()->current() }}">
@endpush

@section('content')
    @include('partials.breadcrumb', ['title' => $post->title, 'parent' => ['Berita', route('berita.index')]])

    <section class="pdt120 pdb120 news-detail">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-9">
                    <ul class="news-meta">
                        <li><i class="flaticon-calendar"></i> {{ optional($post->published_at)->translatedFormat('l, d F Y') }}</li>
                        @if($post->author_name)<li><i class="flaticon-user"></i> {{ $post->author_name }}</li>@endif
                    </ul>
                    <h1 class="news-title">{{ $post->title }}</h1>
                    @if($post->image_url)
                        <img class="news-cover" src="{{ $post->image_url }}" alt="{{ $post->image_alt ?? $post->title }}">
                    @endif
                    <div class="news-body">
                        @if($post->body)
                            @if($post->body !== strip_tags($post->body))
                                {!! \App\Support\HtmlSanitizer::clean($post->body) !!}
                            @else
                                {!! nl2br(e($post->body)) !!}
                            @endif
                        @elseif($post->excerpt)
                            <p>{{ $post->excerpt }}</p>
                        @endif
                    </div>
                    @php $shareUrl = urlencode(url()->current()); $shareText = urlencode($post->title); @endphp
                    <div class="news-share">
                        <span>Bagikan:</span>
                        <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa fa-whatsapp"></i></a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank" rel="noopener" aria-label="X / Twitter"><i class="fa fa-twitter"></i></a>
                        <a href="#" onclick="navigator.clipboard&&navigator.clipboard.writeText(location.href);this.querySelector('i').className='fa fa-check';return false" aria-label="Salin tautan"><i class="fa fa-link"></i></a>
                    </div>
                    <a href="{{ route('berita.index') }}" class="news-back"><i class="fa fa-angle-left"></i> Semua berita</a>
                </div>
            </div>

            @if($others->isNotEmpty())
                <div class="sec-title text-center mt-5 pt-4"><h2>Berita Lainnya</h2></div>
                <div class="row">
                    @foreach($others as $o)
                        <div class="col-xl-4 col-lg-4 col-md-6 mb-4">@include('partials.news-card', ['post' => $o])</div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .news-meta{list-style:none;padding:0;margin:0 0 10px;display:flex;flex-wrap:wrap;gap:18px;color:#64748b;font-size:14px}
        .news-meta i{color:#ff6b00;margin-right:6px}
        .news-title{font-size:34px;line-height:1.3;margin:0 0 24px}
        .news-cover{width:100%;border-radius:14px;margin-bottom:28px;aspect-ratio:16/9;object-fit:cover}
        .news-body{font-size:17px;line-height:1.85;color:#334155}
        .news-body p{margin-bottom:1.1em}
        .news-body h4{margin:1.4em 0 .6em}
        .news-body ul,.news-body ol{padding-left:22px;margin-bottom:1.1em}
        .news-body ul li{list-style:disc}.news-body ol li{list-style:decimal}
        .news-body a{color:#ff6b00;text-decoration:underline}
        .news-share{display:flex;align-items:center;gap:10px;margin:32px 0 20px;padding-top:20px;border-top:1px solid #eef2f6}
        .news-share span{font-weight:600;color:#334155}
        .news-share a{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;background:#f1f5f9;color:#334155}
        .news-share a:hover{background:#ff6b00;color:#fff}
        .news-back{font-weight:600;color:#ff6b00}
        @media (max-width:767px){.news-title{font-size:25px}}
    </style>
@endpush
