@extends('layouts.admin')
@section('title', 'Edit Halaman')
@section('crumbs')
    <span class="mx-1">/</span><a href="{{ route('admin.pages.index') }}">Halaman</a>
    <span class="mx-1">/</span><b>{{ $page->title }}</b>
@endsection

@section('content')
    <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data" data-ajax data-track>
        @csrf @method('PUT')

        <div class="page-head">
            <div>
                <h1>{{ $page->title }}</h1>
                <p>Alamat: <a href="{{ $page->url }}" target="_blank" rel="noopener">{{ $page->url }} <i class="fas fa-external-link-alt" style="font-size:11px"></i></a></p>
            </div>
            <div class="actions">
                <a href="{{ $page->url }}" target="_blank" rel="noopener" class="btn btn-soft"><i class="fas fa-eye mr-1"></i> Lihat halaman</a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="cardx">
                    <div class="cardx-h"><h2>Pembuka</h2></div>
                    <div class="cardx-b">
                        <div class="form-row">
                            <div class="col-md-6 form-group">
                                <label for="title">Judul halaman <span class="req">*</span></label>
                                <input type="text" id="title" name="title" class="form-control" maxlength="255" required value="{{ old('title', $page->title) }}">
                                <div class="help">Tampil di banner atas & tab browser.</div>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="heading">Judul isi</label>
                                <input type="text" id="heading" name="heading" class="form-control" maxlength="255" value="{{ old('heading', $page->heading) }}" placeholder="opsional">
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label>Paragraf pembuka</label>
                            <div data-rte><textarea name="intro" rows="5" placeholder="Jelaskan singkat isi halaman ini…">{{ old('intro', $page->intro) }}</textarea></div>
                        </div>
                    </div>
                </div>

                <div class="cardx">
                    <div class="cardx-h">
                        <h2>Blok isi</h2>
                        <p class="ml-2">ditampilkan berurutan di bawah paragraf pembuka</p>
                    </div>
                    <div class="cardx-b">
                        <div data-repeater data-max="20" id="blocks">
                            <div data-items>
                                @foreach($page->blocks as $b)
                                    @include('admin.pages._block', ['b' => $b])
                                @endforeach
                            </div>
                            <div class="empty-state" data-rep-empty style="padding:24px"><i class="fas fa-th-large"></i><b>Belum ada blok</b>Tambahkan PDF, gambar, embed, atau teks.</div>
                            <template>@include('admin.pages._block', ['b' => null])</template>
                            <button type="button" class="btn btn-soft" data-rep-add><i class="fas fa-plus mr-1"></i> Tambah blok</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cardx">
                    <div class="cardx-h"><h2>Publikasi</h2></div>
                    <div class="cardx-b">
                        @include('admin.partials.status', ['name' => 'is_active', 'value' => $page->is_active])
                        <div class="help mt-n2">Halaman yang disembunyikan menampilkan "tidak ditemukan" bagi pengunjung.</div>
                    </div>
                </div>
                <div class="cardx">
                    <div class="cardx-h"><h2>SEO</h2></div>
                    <div class="cardx-b">
                        <div class="form-group mb-0">
                            <label for="meta_description">Deskripsi untuk Google <span class="counter"></span></label>
                            <textarea id="meta_description" name="meta_description" class="form-control" rows="4" maxlength="300" data-count placeholder="Kosong = diambil otomatis dari paragraf pembuka">{{ old('meta_description', $page->meta_description) }}</textarea>
                            <div class="help">Ideal 120–155 karakter.</div>
                        </div>
                    </div>
                </div>
                <div class="cardx">
                    <div class="cardx-h"><h2>Banner atas</h2></div>
                    <div class="cardx-b">
                        <x-admin.upload name="banner" label="Gambar banner" :current="$page->banner_path" preset="page-banner" ratio="16:9" :max-width="1920" :quality="75"
                            help="Kosong = memakai banner bawaan situs." />
                    </div>
                </div>
            </div>
        </div>

        @include('admin.partials.savebar', ['back' => route('admin.pages.index'), 'exists' => true])
    </form>
@endsection

@push('scripts')
    <script>
        (function () {
            function applyType(row) {
                var type = row.querySelector('[data-block-type]').value;
                row.querySelectorAll('[data-only]').forEach(function (el) {
                    el.style.display = el.dataset.only.split(',').indexOf(type) > -1 ? '' : 'none';
                });
                // Field yang tersembunyi tidak ikut dikirim (agar tidak bentrok nama)
                row.querySelectorAll('input,select,textarea').forEach(function (inp) {
                    if (inp.hasAttribute('data-block-type')) return;
                    var hidden = inp.closest('[data-only]') && Array.prototype.some.call(row.querySelectorAll('[data-only]'), function (o) { return o.style.display === 'none' && o.contains(inp); });
                    inp.disabled = !!hidden;
                });
            }
            var wrap = document.getElementById('blocks');
            wrap.querySelectorAll('[data-rep-row]').forEach(applyType);
            wrap.addEventListener('change', function (e) {
                if (e.target.matches('[data-block-type]')) applyType(e.target.closest('[data-rep-row]'));
                if (e.target.matches('[data-block-file]') && e.target.files[0]) {
                    var f = e.target.files[0];
                    e.target.closest('[data-rep-row]').querySelector('[data-block-current]').textContent = 'File baru: ' + f.name + ' (' + adminFmtBytes(f.size) + ') — akan diupload saat disimpan.';
                }
            });
            wrap.addEventListener('rep-added', function (e) { applyType(e.target); });
            wrap.addEventListener('click', function (e) {
                var b = e.target.closest('[data-block-library]'); if (!b) return;
                var row = b.closest('[data-rep-row]');
                openMediaPicker(function (item) {
                    row.querySelector('[data-block-path]').value = item.path;
                    row.querySelector('[data-block-file]').value = '';
                    row.querySelector('[data-block-current]').innerHTML = 'Dipilih dari Media Library: <a href="' + item.url + '" target="_blank">' + item.name + '</a>';
                    var form = row.closest('form'); form._dirty = true;
                });
            });
        })();
    </script>
@endpush
