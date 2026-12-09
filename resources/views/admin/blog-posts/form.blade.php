@extends('layouts.admin')
@php $exists = $post->exists; @endphp
@section('title', $exists ? 'Edit Berita' : 'Tulis Berita')
@section('crumbs')
    <span class="mx-1">/</span><a href="{{ route('admin.blog-posts.index') }}">Berita</a>
    <span class="mx-1">/</span><b>{{ $exists ? \Illuminate\Support\Str::limit($post->title, 40) : 'Tulis baru' }}</b>
@endsection

@section('content')
    <form action="{{ $exists ? route('admin.blog-posts.update', $post) : route('admin.blog-posts.store') }}" method="POST" enctype="multipart/form-data" data-ajax data-track>
        @csrf
        @if($exists) @method('PUT') @endif

        <div class="page-head">
            <div>
                <h1>{{ $exists ? 'Edit berita' : 'Tulis berita' }}</h1>
                <p>{{ $exists ? 'Terakhir diubah ' . $post->updated_at->diffForHumans() : 'Judul wajib; sampul & ringkasan membuat berita lebih menarik.' }}</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="cardx">
                    <div class="cardx-b">
                        <div class="form-group">
                            <label for="title">Judul <span class="req">*</span> <span class="counter"></span></label>
                            <input type="text" id="title" name="title" class="form-control form-control-lg" maxlength="255" data-count required autofocus value="{{ old('title', $post->title) }}" placeholder="Judul berita yang jelas dan informatif">
                        </div>
                        <div class="form-group">
                            <label for="slug">Slug URL</label>
                            <input type="text" id="slug" name="slug" class="form-control" data-slug-from="#title" value="{{ old('slug', $post->slug) }}">
                            <div class="slug-preview">/berita/<b></b></div>
                        </div>
                        <div class="form-group">
                            <label for="excerpt">Ringkasan <span class="counter"></span></label>
                            <textarea id="excerpt" name="excerpt" class="form-control" rows="3" maxlength="500" data-count placeholder="1–2 kalimat yang tampil di kartu berita halaman depan">{{ old('excerpt', $post->excerpt) }}</textarea>
                        </div>
                        <div class="form-group mb-0">
                            <label for="body">Isi berita</label>
                            <div data-rte><textarea id="body" name="body" rows="14" placeholder="Tulis isi lengkap berita…">{{ old('body', $post->body !== strip_tags((string) $post->body) ? $post->body : nl2br(e($post->body))) }}</textarea></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cardx">
                    <div class="cardx-h"><h2>Publikasi</h2></div>
                    <div class="cardx-b">
                        @include('admin.partials.status', ['name' => 'is_published', 'value' => $post->is_published, 'on' => 'Terbit', 'off' => 'Draf'])
                        <div class="form-group">
                            <label for="published_at">Tanggal terbit</label>
                            <input type="datetime-local" id="published_at" name="published_at" class="form-control" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}">
                            <div class="help">Kosong + Terbit = otomatis sekarang.</div>
                        </div>
                        <div class="form-group">
                            <label for="author_name">Penulis</label>
                            <input type="text" id="author_name" name="author_name" class="form-control" value="{{ old('author_name', $post->author_name) }}" placeholder="mis. Admin Prodi">
                        </div>
                        <div class="form-group mb-0">
                            <label for="blog_section_id">Section</label>
                            <select id="blog_section_id" name="blog_section_id" class="custom-select" required>
                                @foreach($sections as $sec)
                                    <option value="{{ $sec->id }}" @selected(old('blog_section_id', $post->blog_section_id) == $sec->id)>{{ $sec->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="cardx">
                    <div class="cardx-h"><h2>Gambar sampul</h2></div>
                    <div class="cardx-b">
                        <x-admin.upload name="image" label="Sampul" :current="$post->image_path" preset="blog"
                            ratio="3:2" :max-width="1200" :min-width="800" recommend="1200 × 800 px (3:2)" />
                        <div class="form-group mb-0">
                            <label for="image_alt">Teks alternatif (alt)</label>
                            <input type="text" id="image_alt" name="image_alt" class="form-control" maxlength="255" value="{{ old('image_alt', $post->image_alt) }}" placeholder="Kosong = memakai judul">
                        </div>
                    </div>
                </div>

                <details class="adv">
                    <summary>Pengaturan lanjutan</summary>
                    <div class="form-group">
                        <label for="sort_order">Urutan</label>
                        <input type="number" id="sort_order" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $post->sort_order ?? 0) }}">
                    </div>
                    <div class="form-group">
                        <label for="comment_count">Jumlah komentar (tampilan)</label>
                        <input type="number" id="comment_count" name="comment_count" class="form-control" min="0" value="{{ old('comment_count', $post->comment_count ?? 0) }}">
                    </div>
                    <div class="form-group">
                        <label for="overlay_icon_class">Ikon overlay</label>
                        <input type="text" id="overlay_icon_class" name="overlay_icon_class" class="form-control" value="{{ old('overlay_icon_class', $post->overlay_icon_class) }}">
                    </div>
                    <div class="form-group">
                        <label for="animation_duration_ms">Durasi animasi</label>
                        <div class="input-group"><input type="number" id="animation_duration_ms" name="animation_duration_ms" class="form-control" min="0" max="60000" step="50" value="{{ old('animation_duration_ms', $post->animation_duration_ms) }}"><div class="input-group-append"><span class="input-group-text">ms</span></div></div>
                    </div>
                </details>
            </div>
        </div>

        @include('admin.partials.savebar', ['back' => route('admin.blog-posts.index'), 'exists' => $exists])
    </form>
@endsection
