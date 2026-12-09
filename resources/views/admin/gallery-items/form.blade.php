@extends('layouts.admin')
@php $exists = $item->exists; @endphp
@section('title', $exists ? 'Edit Galeri' : 'Tambah Galeri')
@section('crumbs')
    <span class="mx-1">/</span><a href="{{ route('admin.gallery-items.index') }}">Galeri</a>
    <span class="mx-1">/</span><b>{{ $exists ? $item->title : 'Tambah baru' }}</b>
@endsection

@section('content')
    <form action="{{ $exists ? route('admin.gallery-items.update', $item) : route('admin.gallery-items.store') }}" method="POST" enctype="multipart/form-data" data-ajax data-track>
        @csrf
        @if($exists) @method('PUT') @endif

        <div class="page-head">
            <div>
                <h1>{{ $exists ? 'Edit item galeri' : 'Tambah item galeri' }}</h1>
                <p>{{ $exists ? 'Terakhir diubah ' . $item->updated_at->diffForHumans() : 'Isi judul dan pilih foto. Kolom lain opsional.' }}</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-7">
                <div class="cardx">
                    <div class="cardx-h"><h2>Foto</h2></div>
                    <div class="cardx-b">
                        <x-admin.upload name="image" label="Foto utama" :current="$item->image_path" :required="true" preset="gallery"
                            ratio="4:3" :max-width="1200" :min-width="800" recommend="minimal 800 px lebar, rasio 4:3"
                            help="Foto akan dipotong & diperkecil otomatis; atur di tombol Pengaturan." />

                        <div class="form-group mb-0">
                            <label for="image_alt">Teks alternatif (alt) <span class="counter"></span></label>
                            <input type="text" id="image_alt" name="image_alt" class="form-control" maxlength="255" data-count
                                value="{{ old('image_alt', $item->image_alt) }}" placeholder="Deskripsikan isi foto, mis. Mahasiswa menguji beton di Lab Struktur">
                            <div class="help">Penting untuk SEO & pembaca layar. Kosong = memakai judul.</div>
                        </div>
                    </div>
                </div>

                <div class="cardx">
                    <div class="cardx-h"><h2>Gambar popup (lightbox)</h2><p class="ml-2">Opsional — default memakai foto utama.</p></div>
                    <div class="cardx-b">
                        @php $overlayIsFile = $item->overlay_link_path && \Illuminate\Support\Str::startsWith($item->overlay_link_path, 'storage/'); @endphp
                        <x-admin.upload name="overlay_image" label="Gambar resolusi tinggi" :current="$overlayIsFile ? $item->overlay_link_path : null" preset="gallery-overlay" :max-width="1920" />
                        <div class="form-group mb-0">
                            <label for="overlay_link_url">…atau tautan eksternal</label>
                            <input type="url" id="overlay_link_url" name="overlay_link_url" class="form-control" placeholder="https://…"
                                value="{{ old('overlay_link_url', $overlayIsFile ? '' : $item->overlay_link_path) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="cardx">
                    <div class="cardx-h"><h2>Informasi</h2></div>
                    <div class="cardx-b">
                        <div class="form-group">
                            <label for="title">Judul <span class="req">*</span> <span class="counter"></span></label>
                            <input type="text" id="title" name="title" class="form-control" maxlength="255" data-count required autofocus
                                value="{{ old('title', $item->title) }}" placeholder="mis. Laboratorium Struktur & Bahan">
                        </div>
                        <div class="form-group">
                            <label for="slug">Slug URL</label>
                            <input type="text" id="slug" name="slug" class="form-control" data-slug-from="#title" value="{{ old('slug', $item->slug) }}">
                            <div class="slug-preview">/galeri/<b></b></div>
                        </div>
                        <div class="form-group">
                            <label for="category_label">Label kategori</label>
                            <input type="text" id="category_label" name="category_label" class="form-control" list="catList"
                                value="{{ old('category_label', $item->category_label) }}" placeholder="Laboratorium / Studio / Kegiatan">
                        </div>
                        <div class="form-group">
                            <label for="gallery_section_id">Section</label>
                            <select id="gallery_section_id" name="gallery_section_id" class="custom-select" required>
                                @foreach($sections as $sec)
                                    <option value="{{ $sec->id }}" @selected(old('gallery_section_id', $item->gallery_section_id) == $sec->id)>{{ $sec->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        @include('admin.partials.status', ['name' => 'is_active', 'value' => $item->is_active])

                        <details class="adv">
                            <summary>Pengaturan tampilan lanjutan</summary>
                            <div class="form-group">
                                <label for="sort_order">Urutan</label>
                                <input type="number" id="sort_order" name="sort_order" class="form-control" min="0" required value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                                <div class="help">Angka kecil tampil lebih dulu. Bisa juga diatur dengan seret di daftar.</div>
                            </div>
                            <div class="form-group">
                                <label for="col_classes">Lebar kartu</label>
                                <select id="col_classes" name="col_classes" class="custom-select">
                                    @foreach(['col-xl-4 col-lg-6 col-md-6' => '1/3 lebar (3 per baris) — default', 'col-xl-6 col-lg-6 col-md-6' => '1/2 lebar (2 per baris)', 'col-xl-8 col-lg-12 col-md-12' => '2/3 lebar (sorotan)', 'col-xl-12' => 'Penuh'] as $v => $t)
                                        <option value="{{ $v }}" @selected(old('col_classes', $item->col_classes) === $v)>{{ $t }}</option>
                                    @endforeach
                                    @if($item->col_classes && !in_array($item->col_classes, ['col-xl-4 col-lg-6 col-md-6', 'col-xl-6 col-lg-6 col-md-6', 'col-xl-8 col-lg-12 col-md-12', 'col-xl-12']))
                                        <option value="{{ $item->col_classes }}" selected>Kustom: {{ $item->col_classes }}</option>
                                    @endif
                                </select>
                            </div>
                            <div class="form-row">
                                <div class="col form-group">
                                    <label for="icon_class">Ikon</label>
                                    <input type="text" id="icon_class" name="icon_class" class="form-control" placeholder="flaticon-architect" value="{{ old('icon_class', $item->icon_class) }}">
                                </div>
                                <div class="col form-group">
                                    <label for="icon_color_class">Warna ikon</label>
                                    <select id="icon_color_class" name="icon_color_class" class="custom-select">
                                        <option value="">Default</option>
                                        @foreach(['clr1', 'clr2', 'clr3', 'clr4', 'clr5', 'clr6'] as $c)
                                            <option value="{{ $c }}" @selected(old('icon_color_class', $item->icon_color_class) === $c)>{{ $c }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </details>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.partials.savebar', ['back' => route('admin.gallery-items.index'), 'exists' => $exists])
    </form>
    <datalist id="catList">@foreach(\App\Models\GalleryItem::query()->whereNotNull('category_label')->distinct()->pluck('category_label') as $c)<option value="{{ $c }}">@endforeach</datalist>
@endsection
