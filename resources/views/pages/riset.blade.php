@extends('layouts.app')
@section('title', 'Topik Riset & Tesis - Magister Teknik Sipil Universitas Mulawarman')

@section('content')
    @include('partials.breadcrumb', ['title' => 'Topik Riset & Tesis'])
    <div class="pdt120">
        @if($section)
            @include('partials.sections.projects', ['section' => $section, 'listing' => true])
        @else
            <p class="text-center text-muted py-5">Topik riset belum tersedia.</p>
        @endif
        <div class="container text-center pb-5">
            <p class="mb-3">Lihat juga data penelitian dosen dan pelibatan mahasiswa.</p>
            <a class="btn-one" href="{{ route('penelitiandanpengabdian.index') }}"><span class="txt">Penelitian &amp; Pengabdian<i class="flaticon-right-arrow-1 arrow1"></i></span></a>
        </div>
    </div>
@endsection
