@extends('layouts.app')

@section('title', $page->title . ' - Magister Teknik Sipil Universitas Mulawarman')

@if($page->meta_description)
    @section('meta-added', '1')
    @push('meta')
        <meta name="description" content="{{ $page->meta_description }}">
        <meta name="robots" content="index, follow, max-image-preview:large">
    @endpush
@endif

@section('content')
    @php
        $banner = \App\Models\SiteSetting::asset($page->banner_path) ?: asset('assets/images/breadcrumb/breadcrumb-1.jpg');
        $pdfCount = $page->blocks->where('type', 'pdf')->count();
    @endphp

    <section class="breadcrumb-area" style="background-image: url('{{ $banner }}');">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="inner-content">
                        <div class="title mt-20"><h2>{{ $page->title }}</h2></div>
                        <div class="breadcrumb-menu">
                            <ul>
                                <li><a href="{{ url('/') }}">Home</a></li>
                                <li><span class="fa fa-angle-right"></span></li>
                                <li class="active">{{ $page->title }} <i class="flaticon-right-arrow-1 arrow1"></i></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="team-style1-area pdt120 pdb120" id="{{ $page->slug }}">
        <div class="container">
            @if($page->heading)
                <div class="sec-title text-center pt-4"><h2>{{ $page->heading }}</h2></div>
            @endif

            <div class="row justify-content-center">
                <div class="{{ $page->blocks->contains('type', 'data') ? 'col-12' : 'col-xl-10 col-lg-10' }}">
                    @if($page->intro)
                        <div class="text-center mb-4 page-intro">{!! $page->intro !!}</div>
                    @endif

                    <div class="row mt-4">
                        @forelse($page->blocks as $block)
                            @switch($block->type)
                                @case('pdf')
                                    <div class="{{ $pdfCount > 1 ? 'col-md-6' : 'col-12' }} mb-4">
                                        <div class="h-100 page-card">
                                            <div class="p-3 p-md-4">
                                                @if($block->title)<h4 class="mb-2 text-center">{{ $block->title }}</h4>@endif
                                                @if($block->subtitle)<p class="small text-muted text-center mb-3">{{ $block->subtitle }}</p>@endif
                                                @if($block->src)
                                                    <div class="text-center mb-3">
                                                        <a href="{{ $block->src }}" class="btn btn-primary btn-sm" download>
                                                            <i class="fa fa-download"></i> Download {{ $block->title ?: 'PDF' }}
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                            @if($block->src)
                                                <div style="border-top:1px solid #eee">
                                                    <iframe src="{{ $block->src }}#toolbar=1" title="{{ $block->title ?: 'Dokumen PDF' }}" loading="lazy"
                                                        style="width:100%;height:{{ $block->height ?: 450 }}px;border:none"></iframe>
                                                </div>
                                                <p class="small text-muted text-center p-2 mb-0">PDF tidak tampil? <a href="{{ $block->src }}" target="_blank" rel="noopener">Buka di tab baru</a>.</p>
                                            @endif
                                        </div>
                                    </div>
                                    @break

                                @case('image')
                                    @if($block->src)
                                        <div class="col-12 mb-4 text-center">
                                            @if($block->title)<h4 class="mb-3">{{ $block->title }}</h4>@endif
                                            <a href="{{ $block->src }}" target="_blank" rel="noopener">
                                                <img src="{{ $block->src }}" class="img-fluid page-card" loading="lazy" decoding="async"
                                                    alt="{{ $block->subtitle ?: ($block->title ?: $page->title) }}">
                                            </a>
                                            @if($block->subtitle)<p class="small text-muted mt-2 mb-0">{{ $block->subtitle }}</p>@endif
                                        </div>
                                    @endif
                                    @break

                                @case('embed')
                                    <div class="col-12 mb-4">
                                        <div class="page-card">
                                            @if($block->title || $block->subtitle)
                                                <div class="p-3 p-md-4 text-center">
                                                    @if($block->title)<h4 class="mb-2">{{ $block->title }}</h4>@endif
                                                    @if($block->subtitle)<p class="small text-muted mb-0">{{ $block->subtitle }}</p>@endif
                                                </div>
                                            @endif
                                            @if($block->src)
                                                <iframe src="{{ $block->src }}" title="{{ $block->title ?: $page->title }}" loading="lazy" allowfullscreen
                                                    style="width:100%;height:{{ $block->height ?: 800 }}px;border:none;border-top:1px solid #eee"></iframe>
                                            @endif
                                            @if($block->body)<div class="small text-muted p-3">{!! $block->body !!}</div>@endif
                                        </div>
                                    </div>
                                    @break

                                @case('data')
                                    <div class="col-12 mb-4">
                                        @include('partials.publication-table', ['type' => $block->source ?: 'penelitian', 'title' => $block->title])
                                    </div>
                                    @break

                                @default
                                    <div class="col-12 mb-4">
                                        @if($block->title)<h4 class="mb-2">{{ $block->title }}</h4>@endif
                                        <div class="page-text">{!! $block->body !!}</div>
                                    </div>
                            @endswitch
                        @empty
                            <div class="col-12 text-center text-muted py-5">Konten halaman ini sedang disiapkan.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .page-card { border: 1px solid #eee; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,.05); background: #fff; }
        .page-intro p:last-child, .page-text p:last-child { margin-bottom: 0; }
    </style>
@endpush
