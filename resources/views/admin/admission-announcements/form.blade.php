@extends('layouts.admin')
@php $exists = $item->exists; @endphp
@section('title', $exists ? 'Edit Popup' : 'Tambah Popup')
@section('crumbs')
    <span class="mx-1">/</span><a href="{{ route('admin.announcements.index') }}">Popup Pengumuman</a>
    <span class="mx-1">/</span><b>{{ $exists ? 'Edit popup' : 'Tambah baru' }}</b>
@endsection

@section('content')
    <form action="{{ $exists ? route('admin.announcements.update', $item) : route('admin.announcements.store') }}" method="POST" enctype="multipart/form-data" data-ajax data-track>
        @csrf
        @if($exists) @method('PUT') @endif

        <div class="page-head">
            <div>
                <h1>{{ $exists ? 'Edit popup' : 'Tambah popup' }}</h1>
                <p>Jika ada poster, popup menampilkan poster saja (judul dipakai sebagai teks alternatif). Tanpa poster, popup menampilkan judul &amp; keterangan.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="cardx">
                    <div class="cardx-h"><h2>Isi</h2></div>
                    <div class="cardx-b">
                        <div class="form-group">
                            <label for="title">Judul <span class="req">*</span> <span class="counter"></span></label>
                            <input type="text" id="title" name="title" class="form-control" maxlength="255" data-count required value="{{ old('title', $item->title) }}" placeholder="mis. Penerimaan Mahasiswa Baru 2027">
                        </div>
                        <div class="form-group">
                            <label for="subtitle">Keterangan singkat <span class="counter"></span></label>
                            <input type="text" id="subtitle" name="subtitle" class="form-control" maxlength="255" data-count value="{{ old('subtitle', $item->subtitle) }}" placeholder="opsional, mis. Pendaftaran gelombang 1 dibuka 1–30 Januari">
                        </div>
                        <div class="form-row">
                            <div class="col-sm-5 form-group">
                                <label for="button_text">Teks tombol</label>
                                <input type="text" id="button_text" name="button_text" class="form-control" maxlength="120" value="{{ old('button_text', $item->button_text) }}" placeholder="mis. Daftar Sekarang">
                            </div>
                            <div class="col-sm-7 form-group">
                                <label for="button_url">Tujuan tombol</label>
                                <input type="text" id="button_url" name="button_url" class="form-control" maxlength="2048" value="{{ old('button_url', $item->button_url) }}" placeholder="https://pmb.unmul.ac.id/">
                            </div>
                        </div>
                        <div class="help mb-3">Jika tujuan diisi, poster juga bisa diklik. Kosongkan untuk popup tanpa tombol.</div>
                        @include('admin.partials.status', ['name' => 'is_active', 'value' => $item->is_active])
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cardx">
                    <div class="cardx-h"><h2>Poster</h2><p class="ml-2">opsional</p></div>
                    <div class="cardx-b">
                        <x-admin.upload name="image" label="Poster pengumuman" :current="$item->image_path" preset="popup"
                            :max-width="1600" :quality="85" recommend="Ukuran bebas: tegak, landscape, atau persegi — popup menyesuaikan bentuk gambar. Lebar ideal 1080–1600 px" />
                        <div class="form-group mt-3">
                            <label for="image_alt">Deskripsi poster (untuk pembaca layar)</label>
                            <input type="text" id="image_alt" name="image_alt" class="form-control" maxlength="255" value="{{ old('image_alt', $item->image_alt) }}" placeholder="opsional — kosong = pakai judul">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.partials.savebar', ['back' => route('admin.announcements.index'), 'exists' => $exists])
    </form>
@endsection
