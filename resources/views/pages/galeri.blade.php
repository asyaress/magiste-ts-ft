@extends('layouts.app')
@section('title', 'Galeri Kegiatan & Fasilitas - Magister Teknik Sipil Universitas Mulawarman')

@section('content')
    @include('partials.breadcrumb', ['title' => 'Galeri'])
    <div class="pdt120">
        @if($section)
            @include('partials.sections.gallery', ['section' => $section, 'listing' => true])
        @else
            <p class="text-center text-muted py-5">Galeri belum tersedia.</p>
        @endif
    </div>
@endsection
