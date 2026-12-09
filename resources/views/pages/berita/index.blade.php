@extends('layouts.app')
@section('title', 'Berita & Kegiatan - Magister Teknik Sipil Universitas Mulawarman')

@section('content')
    @include('partials.breadcrumb', ['title' => 'Berita & Kegiatan'])

    <section class="blog-style1-area pdt120 pdb120">
        <div class="container">
            <div class="sec-title text-center">
                <div class="sub-title"><p>Kabar terbaru Program Magister (S2) Teknik Sipil Universitas Mulawarman</p></div>
                <h2>Berita &amp; Kegiatan</h2>
            </div>
            <div class="row text-right-rtl">
                @forelse($posts as $post)
                    <div class="col-xl-4 col-lg-4 col-md-6 mb-4">@include('partials.news-card', ['post' => $post])</div>
                @empty
                    <div class="col-12 text-center text-muted py-5">Belum ada berita.</div>
                @endforelse
            </div>
            @if($posts->hasPages())
                <div class="d-flex justify-content-center mt-4">{{ $posts->links() }}</div>
            @endif
        </div>
    </section>
@endsection
