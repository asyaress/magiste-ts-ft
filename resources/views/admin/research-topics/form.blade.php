@extends('layouts.admin')
@php $exists = $topic->exists; @endphp
@section('title', $exists ? 'Edit Topik Riset' : 'Tambah Topik Riset')
@section('crumbs')
    <span class="mx-1">/</span><a href="{{ route('admin.research-topics.index') }}">Riset</a>
    <span class="mx-1">/</span><b>{{ $exists ? $topic->title : 'Tambah baru' }}</b>
@endsection

@section('content')
    <form action="{{ $exists ? route('admin.research-topics.update', $topic) : route('admin.research-topics.store') }}" method="POST" enctype="multipart/form-data" data-ajax data-track>
        @csrf
        @if($exists) @method('PUT') @endif

        <div class="page-head">
            <div>
                <h1>{{ $exists ? 'Edit topik riset' : 'Tambah topik riset' }}</h1>
                <p>{{ $exists ? 'Terakhir diubah ' . $topic->updated_at->diffForHumans() : 'Judul wajib diisi.' }}</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-7">
                <div class="cardx">
                    <div class="cardx-b">
                        <div class="form-group">
                            <label for="title">Judul topik <span class="req">*</span> <span class="counter"></span></label>
                            <input type="text" id="title" name="title" class="form-control" maxlength="255" data-count required autofocus value="{{ old('title', $topic->title) }}" placeholder="mis. Rekayasa Geoteknik">
                        </div>
                        <div class="form-group">
                            <label for="slug">Slug URL</label>
                            <input type="text" id="slug" name="slug" class="form-control" data-slug-from="#title" value="{{ old('slug', $topic->slug) }}">
                            <div class="slug-preview">/riset/<b></b></div>
                        </div>
                        <div class="form-group">
                            <label for="description">Deskripsi <span class="counter"></span></label>
                            <textarea id="description" name="description" class="form-control" rows="6" data-count placeholder="Jelaskan singkat cakupan topik riset">{{ old('description', $topic->description) }}</textarea>
                        </div>
                        <div class="form-row">
                            <div class="col-md-6 form-group">
                                <label for="research_section_id">Section</label>
                                <select id="research_section_id" name="research_section_id" class="custom-select" required>
                                    @foreach($sections as $sec)
                                        <option value="{{ $sec->id }}" @selected(old('research_section_id', $topic->research_section_id) == $sec->id)>{{ $sec->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">@include('admin.partials.status', ['name' => 'is_active', 'value' => $topic->is_active])</div>
                        </div>
                        <details class="adv">
                            <summary>Pengaturan tampilan lanjutan</summary>
                            <div class="form-row">
                                <div class="col-md-6 form-group">
                                    <label for="icon_class">Ikon</label>
                                    <input type="text" id="icon_class" name="icon_class" class="form-control" placeholder="flaticon-architect" value="{{ old('icon_class', $topic->icon_class) }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="bg_color_class">Warna latar</label>
                                    <input type="text" id="bg_color_class" name="bg_color_class" class="form-control" placeholder="bgclr1" value="{{ old('bg_color_class', $topic->bg_color_class) }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="sort_order">Urutan</label>
                                    <input type="number" id="sort_order" name="sort_order" class="form-control" min="0" required value="{{ old('sort_order', $topic->sort_order ?? 0) }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="animation_delay_ms">Jeda animasi</label>
                                    <div class="input-group"><input type="number" id="animation_delay_ms" name="animation_delay_ms" class="form-control" min="0" max="60000" step="50" value="{{ old('animation_delay_ms', $topic->animation_delay_ms) }}"><div class="input-group-append"><span class="input-group-text">ms</span></div></div>
                                </div>
                            </div>
                        </details>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="cardx">
                    <div class="cardx-h"><h2>Gambar</h2></div>
                    <div class="cardx-b">
                        <x-admin.upload name="image" label="Gambar kartu" :current="$topic->image_path" preset="research" ratio="4:3" :max-width="1200" :min-width="600" recommend="1200 × 900 px (4:3)" />
                        <div class="form-group">
                            <label for="image_alt">Teks alternatif (alt)</label>
                            <input type="text" id="image_alt" name="image_alt" class="form-control" maxlength="255" value="{{ old('image_alt', $topic->image_alt) }}" placeholder="Kosong = memakai judul">
                        </div>
                        <x-admin.upload name="gallery_image" label="Gambar popup (opsional)" :current="$topic->gallery_image_path" preset="research-popup" :max-width="1920" help="Ditampilkan saat kartu diklik. Kosong = memakai gambar kartu." />
                    </div>
                </div>
            </div>
        </div>

        @include('admin.partials.savebar', ['back' => route('admin.research-topics.index'), 'exists' => $exists])
    </form>
@endsection
