@extends('layouts.admin')
@php $exists = $item->exists; @endphp
@section('title', $exists ? 'Edit Video' : 'Tambah Video')
@section('crumbs')
    <span class="mx-1">/</span><a href="{{ route('admin.video-items.index') }}">Video</a>
    <span class="mx-1">/</span><b>{{ $exists ? $item->title : 'Tambah baru' }}</b>
@endsection

@section('content')
    <form action="{{ $exists ? route('admin.video-items.update', $item) : route('admin.video-items.store') }}" method="POST" data-ajax data-track>
        @csrf
        @if($exists) @method('PUT') @endif

        <div class="page-head">
            <div>
                <h1>{{ $exists ? 'Edit video' : 'Tambah video' }}</h1>
                <p>Tempel tautan YouTube — pratinjau akan muncul otomatis.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-7">
                <div class="cardx">
                    <div class="cardx-b">
                        <div class="form-group">
                            <label for="video_url">Tautan video <span class="req">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fab fa-youtube"></i></span></div>
                                <input type="url" id="video_url" name="video_url" class="form-control" required value="{{ old('video_url', $item->video_url) }}" placeholder="https://www.youtube.com/watch?v=…">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="title">Judul <span class="req">*</span> <span class="counter"></span></label>
                            <input type="text" id="title" name="title" class="form-control" maxlength="255" data-count required value="{{ old('title', $item->title) }}" placeholder="mis. Profil Magister Teknik Sipil UNMUL">
                        </div>
                        <div class="form-row">
                            <div class="col-md-6 form-group">
                                <label for="video_gallery_section_id">Section</label>
                                <select id="video_gallery_section_id" name="video_gallery_section_id" class="custom-select" required>
                                    @foreach($sections as $sec)
                                        <option value="{{ $sec->id }}" @selected(old('video_gallery_section_id', $item->video_gallery_section_id) == $sec->id)>{{ $sec->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">@include('admin.partials.status', ['name' => 'is_active', 'value' => $item->is_active])</div>
                        </div>
                        <details class="adv">
                            <summary>Pengaturan tampilan lanjutan</summary>
                            <div class="form-row">
                                <div class="col-md-4 form-group">
                                    <label for="sort_order">Urutan</label>
                                    <input type="number" id="sort_order" name="sort_order" class="form-control" min="0" required value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="play_icon_class">Ikon play</label>
                                    <input type="text" id="play_icon_class" name="play_icon_class" class="form-control" value="{{ old('play_icon_class', $item->play_icon_class) }}">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="animation_delay_ms">Jeda animasi</label>
                                    <div class="input-group"><input type="number" id="animation_delay_ms" name="animation_delay_ms" class="form-control" min="0" max="60000" step="50" value="{{ old('animation_delay_ms', $item->animation_delay_ms) }}"><div class="input-group-append"><span class="input-group-text">ms</span></div></div>
                                </div>
                            </div>
                        </details>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="cardx">
                    <div class="cardx-h"><h2>Pratinjau</h2></div>
                    <div class="cardx-b">
                        <div id="ytPreview" style="aspect-ratio:16/9;background:#101828;border-radius:10px;overflow:hidden;display:grid;place-items:center;color:#667085">
                            <span><i class="fas fa-film mr-1"></i> Tempel tautan untuk melihat pratinjau</span>
                        </div>
                        <div class="help mt-2" id="ytInfo"></div>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.partials.savebar', ['back' => route('admin.video-items.index'), 'exists' => $exists])
    </form>
@endsection

@push('scripts')
    <script>
        (function () {
            var input = document.getElementById('video_url'), box = document.getElementById('ytPreview'), info = document.getElementById('ytInfo'), last = null;
            function upd() {
                var m = input.value.match(/(?:youtu\.be\/|v=|embed\/|shorts\/)([A-Za-z0-9_-]{11})/);
                var id = m ? m[1] : null;
                if (id === last) return; last = id;
                if (!id) { box.innerHTML = '<span><i class="fas fa-film mr-1"></i> ' + (input.value ? 'Bukan tautan YouTube — pratinjau tidak tersedia' : 'Tempel tautan untuk melihat pratinjau') + '</span>'; info.textContent = ''; return; }
                box.innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + id + '" style="width:100%;height:100%;border:0" allowfullscreen loading="lazy"></iframe>';
                info.textContent = 'ID video: ' + id;
                var title = document.getElementById('title');
                if (!title.value) fetch('https://noembed.com/embed?url=https://www.youtube.com/watch?v=' + id).then(function (r) { return r.json(); }).then(function (d) { if (d.title && !title.value) { title.value = d.title; title.dispatchEvent(new Event('input', { bubbles: true })); } }).catch(function () { });
            }
            input.addEventListener('input', upd); upd();
        })();
    </script>
@endpush
