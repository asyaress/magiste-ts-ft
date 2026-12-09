@extends('layouts.app')

@section('title', 'Kurikulum - Magister Teknik Sipil Universitas Mulawarman')

@section('content')
    {{-- BREADCRUMB --}}
    <section class="breadcrumb-area"
        style="background-image: url({{ asset('assets/images/breadcrumb/breadcrumb-1.jpg') }});">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="inner-content">
                        <div class="title mt-20">
                            <h2>Kurikulum</h2>
                        </div>
                        <div class="breadcrumb-menu">
                            <ul>
                                <li><a href="{{ url('/') }}">Home</a></li>
                                <li><span class="fa fa-angle-right"></span></li>
                                <li class="active">
                                    Kurikulum
                                    <i class="flaticon-right-arrow-1 arrow1"></i>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KURIKULUM (STATIS, 1 FOTO) --}}
    <section class="team-style1-area pdt120 pdb120" id="kurikulum">
        <div class="container">
            <div class="sec-title text-center pt-4">
                <h2>Kurikulum Program Studi</h2>
            </div>

            <div class="row justify-content-center">
                <div class="col-xl-10 col-lg-10">
                    <div class="text-center mb-4">
                        <p>
                            Kurikulum Program Studi Magister (S2) Teknik Sipil Universitas Mulawarman
                            disusun untuk mendukung pengembangan kompetensi di bidang Struktur,
                            Transportasi, serta Keairan &amp; Geoteknik, dengan total beban studi
                            <strong>54 SKS</strong> yang dapat ditempuh dalam minimal empat semester.
                            Rincian lengkap mata kuliah dan distribusi SKS dapat dilihat pada diagram
                            kurikulum berikut.
                        </p>
                    </div>

                    <div class="text-center">
                        {{-- Ganti path gambar di bawah dengan file kurikulum kamu --}}
                        <img src="{{ asset('assets/images/kurikulum/kurikulum-s2-ts.png') }}"
                            alt="Kurikulum Program Studi Magister (S2) Teknik Sipil Universitas Mulawarman"
                            class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
