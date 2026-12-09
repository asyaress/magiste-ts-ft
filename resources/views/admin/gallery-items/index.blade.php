@extends('layouts.admin')
@section('title', 'Galeri')

@section('content')
    <div class="page-head">
        <div>
            <h1>Galeri</h1>
            <p>Foto fasilitas & kegiatan yang tampil di bagian Galeri halaman depan.</p>
        </div>
        <div class="actions">
            <a href="#bulk" class="btn btn-soft" onclick="document.getElementById('bulk').open=true"><i class="fas fa-layer-group mr-1"></i> Upload banyak</a>
            <a href="{{ route('admin.gallery-items.create') }}" class="btn btn-brand"><i class="fas fa-plus mr-1"></i> Tambah item</a>
        </div>
    </div>

    {{-- Upload banyak sekaligus --}}
    <details class="cardx mb-4" id="bulk" style="padding:0">
        <summary class="cardx-h" style="cursor:pointer;list-style:none">
            <h2><i class="fas fa-layer-group mr-1" style="color:var(--brand)"></i> Upload banyak foto sekaligus</h2>
            <p class="ml-2 hide-sm">Tiap foto otomatis menjadi satu item galeri — judul bisa diedit sebelum upload.</p>
            <i class="fas fa-chevron-down ml-auto text-muted"></i>
        </summary>
        <form action="{{ route('admin.gallery-items.bulk') }}" method="POST" enctype="multipart/form-data" data-ajax>
            @csrf
            <div class="cardx-b">
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Section <span class="req">*</span></label>
                        <select name="gallery_section_id" class="custom-select" required>
                            @foreach($sections as $sec)<option value="{{ $sec->id }}">{{ $sec->title }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Label kategori (untuk semua)</label>
                        <input type="text" name="category_label" class="form-control" placeholder="mis. Laboratorium" list="catList">
                    </div>
                    <div class="col-md-4">
                        @include('admin.partials.status', ['name' => 'is_active', 'value' => true])
                    </div>
                </div>

                <div data-bulk data-bulk-titles data-preset="gallery-bulk" data-max="30">
                    <input type="file" name="images[]" multiple hidden accept="image/jpeg,image/png,image/webp,image/gif">
                    <div class="up-drop" tabindex="0" style="min-height:130px">
                        <div class="up-empty">
                            <div class="ico"><i class="fas fa-images"></i></div>
                            <b>Tarik banyak foto ke sini, atau klik untuk memilih</b>
                            <small>Maks 30 foto per upload · dioptimasi otomatis di browser sebelum dikirim</small>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center mt-3" style="gap:12px">
                        <div class="d-flex align-items-center" style="gap:8px">
                            <small class="text-muted">Lebar maks</small>
                            <select class="custom-select custom-select-sm" data-set="maxWidth" style="width:auto">
                                <option value="2560">2560 px</option><option value="1920">1920 px</option>
                                <option value="1600">1600 px</option><option value="1200" selected>1200 px</option>
                                <option value="800">800 px</option><option value="0">Asli</option>
                            </select>
                        </div>
                        <div class="d-flex align-items-center" style="gap:8px">
                            <small class="text-muted">Format</small>
                            <select class="custom-select custom-select-sm" data-set="format" style="width:auto">
                                <option value="webp" selected>WebP</option><option value="jpeg">JPG</option><option value="original">Asli</option>
                            </select>
                        </div>
                        <div class="d-flex align-items-center" style="gap:8px">
                            <small class="text-muted">Rasio</small>
                            <select class="custom-select custom-select-sm" data-set="ratio" style="width:auto">
                                <option value="free">Bebas</option><option value="4:3">4:3</option><option value="3:2">3:2</option>
                                <option value="16:9">16:9</option><option value="1:1">1:1</option>
                            </select>
                        </div>
                        <div class="d-flex align-items-center" style="gap:8px">
                            <small class="text-muted">Kualitas <b data-out="quality">80</b>%</small>
                            <input type="range" class="custom-range" min="40" max="100" value="80" data-set="quality" style="width:120px">
                        </div>
                        <span class="ml-auto text-muted" style="font-size:13px" data-bulk-summary></span>
                    </div>
                    <div class="bulk-list"></div>
                </div>
            </div>
            <div class="cardx-f text-right">
                <button class="btn btn-brand"><i class="fas fa-cloud-upload-alt mr-1"></i> Upload semua</button>
            </div>
        </form>
    </details>
    <datalist id="catList">@foreach($items->pluck('category_label')->filter()->unique() as $c)<option value="{{ $c }}">@endforeach</datalist>

    <div class="cardx" data-table>
        @include('admin.partials.table-toolbar', ['placeholder' => 'Cari judul atau kategori…', 'sections' => $sections, 'reorder' => true])
        <div class="table-responsive">
            <table class="tbl">
                <thead>
                    <tr><th style="width:40px"></th><th style="width:40px">#</th><th>Foto</th><th>Judul</th><th class="hide-sm">Kategori</th><th>Status</th><th></th></tr>
                </thead>
                <tbody data-reorder-url="{{ route('admin.content.reorder', 'gallery') }}">
                    @foreach($items as $i => $it)
                        <tr data-row data-id="{{ $it->id }}" data-section="{{ $it->gallery_section_id }}" data-status="{{ $it->is_active ? 1 : 0 }}" data-text="{{ $it->title }} {{ $it->category_label }} {{ $it->slug }}">
                            <td><span class="drag-handle" title="Seret untuk mengurutkan"><i class="fas fa-grip-vertical"></i></span></td>
                            <td class="text-muted" data-order>{{ $i + 1 }}</td>
                            <td><img class="thumb" src="{{ $it->image_url }}" alt="" loading="lazy"></td>
                            <td>
                                <div class="title">{{ $it->title }}</div>
                                <div class="sub">{{ optional($it->section)->title }} · /{{ $it->slug }}</div>
                            </td>
                            <td class="hide-sm">{!! $it->category_label ? '<span class="badge-x">' . e($it->category_label) . '</span>' : '<span class="text-muted">—</span>' !!}</td>
                            <td>@include('admin.partials.toggle', ['module' => 'gallery', 'id' => $it->id, 'active' => $it->is_active])</td>
                            @include('admin.partials.row-actions', ['edit' => route('admin.gallery-items.edit', $it), 'destroy' => route('admin.gallery-items.destroy', $it), 'label' => $it->title])
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($items->isEmpty())
                <div class="empty-state"><i class="fas fa-images"></i><b>Belum ada foto galeri</b>Mulai dengan <a href="{{ route('admin.gallery-items.create') }}">menambah item</a> atau upload banyak sekaligus.</div>
            @endif
            <div class="empty-state" data-no-result style="display:none"><i class="fas fa-search"></i><b>Tidak ditemukan</b>Coba kata kunci atau filter lain.</div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>if (location.hash === '#bulk') document.getElementById('bulk').open = true;</script>
@endpush
