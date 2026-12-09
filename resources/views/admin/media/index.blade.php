@extends('layouts.admin')
@section('title', 'Media Library')

@section('content')
    <div class="page-head">
        <div>
            <h1>Media Library</h1>
            <p>Semua file yang pernah diupload. Gambar di sini bisa dipakai ulang di form mana pun lewat tombol "Media Library".</p>
        </div>
        <div class="actions">
            <button class="btn btn-brand" type="button" onclick="document.getElementById('mediaUpload').open=true;document.getElementById('mediaUpload').scrollIntoView({behavior:'smooth'})"><i class="fas fa-cloud-upload-alt mr-1"></i> Upload file</button>
        </div>
    </div>

    <details class="cardx mb-4" id="mediaUpload" style="padding:0">
        <summary class="cardx-h" style="cursor:pointer;list-style:none">
            <h2><i class="fas fa-cloud-upload-alt mr-1" style="color:var(--brand)"></i> Upload ke Media Library</h2>
            <p class="ml-2 hide-sm">Banyak file sekaligus · gambar dioptimasi otomatis</p>
            <i class="fas fa-chevron-down ml-auto text-muted"></i>
        </summary>
        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" data-ajax>
            @csrf
            <div class="cardx-b">
                <div class="form-group" style="max-width:320px">
                    <label for="folder">Simpan ke folder</label>
                    <select id="folder" name="folder" class="custom-select">
                        @foreach($uploadFolders as $dir => $label)
                            <option value="{{ $dir }}" @selected(($filters['folder'] ?? 'media') === $dir)>{{ $label }} ({{ $dir }})</option>
                        @endforeach
                    </select>
                </div>
                <div data-bulk data-preset="media-bulk" data-max="30">
                    <input type="file" name="files[]" multiple hidden accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
                    <div class="up-drop" tabindex="0" style="min-height:130px">
                        <div class="up-empty">
                            <div class="ico"><i class="fas fa-cloud-upload-alt"></i></div>
                            <b>Tarik file ke sini, atau klik untuk memilih</b>
                            <small>JPG, PNG, WebP, GIF, SVG · maks 30 file</small>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center mt-3" style="gap:12px">
                        <div class="d-flex align-items-center" style="gap:8px">
                            <small class="text-muted">Lebar maks</small>
                            <select class="custom-select custom-select-sm" data-set="maxWidth" style="width:auto">
                                <option value="2560">2560 px</option><option value="1920">1920 px</option>
                                <option value="1600" selected>1600 px</option><option value="1200">1200 px</option>
                                <option value="800">800 px</option><option value="0">Asli</option>
                            </select>
                        </div>
                        <div class="d-flex align-items-center" style="gap:8px">
                            <small class="text-muted">Format</small>
                            <select class="custom-select custom-select-sm" data-set="format" style="width:auto">
                                <option value="webp" selected>WebP</option><option value="jpeg">JPG</option><option value="png">PNG</option><option value="original">Asli</option>
                            </select>
                        </div>
                        <div class="d-flex align-items-center" style="gap:8px">
                            <small class="text-muted">Kualitas <b data-out="quality">82</b>%</small>
                            <input type="range" class="custom-range" min="40" max="100" value="82" data-set="quality" style="width:120px">
                        </div>
                        <label class="switch mb-0"><input type="checkbox" data-set="optimize" checked><span class="track"></span><span class="txt">Optimasi</span></label>
                        <span class="ml-auto text-muted" style="font-size:13px" data-bulk-summary></span>
                    </div>
                    <div class="bulk-list"></div>
                </div>
            </div>
            <div class="cardx-f text-right">
                <button class="btn btn-brand"><i class="fas fa-cloud-upload-alt mr-1"></i> Upload</button>
            </div>
        </form>
    </details>

    <div class="media-layout">
        <div>
            <div class="cardx">
                <div class="cardx-b folder-list" style="padding:10px">
                    <a href="{{ route('admin.media.index', array_merge($filters, ['folder' => null])) }}" class="{{ empty($filters['folder']) ? 'active' : '' }}"><span style="color:inherit"><i class="fas fa-folder-open mr-2"></i>Semua</span></a>
                    @foreach($folders as $dir => $f)
                        <a href="{{ route('admin.media.index', array_merge($filters, ['folder' => $dir])) }}" class="{{ ($filters['folder'] ?? '') === $dir ? 'active' : '' }}">
                            <span style="color:inherit"><i class="fas fa-folder mr-2"></i>{{ $f['label'] }}</span><span>{{ $f['count'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="cardx mt-3">
                <div class="cardx-b" style="font-size:13px">
                    <div class="text-muted">Ditampilkan</div>
                    <div style="font-size:20px;font-weight:700">{{ $files->count() }} file</div>
                    <div class="text-muted">{{ number_format($totalBytes / 1048576, 2) }} MB</div>
                </div>
            </div>
        </div>

        <div class="cardx">
            <form class="toolbar" method="GET">
                @if(!empty($filters['folder']))<input type="hidden" name="folder" value="{{ $filters['folder'] }}">@endif
                <div class="search">
                    <i class="fas fa-search"></i>
                    <input type="search" name="q" class="form-control" placeholder="Cari nama file…" value="{{ $filters['q'] ?? '' }}">
                </div>
                <select name="type" class="custom-select" onchange="this.form.submit()">
                    <option value="">Semua file</option>
                    <option value="image" @selected(($filters['type'] ?? '') === 'image')>Hanya gambar</option>
                    <option value="unused" @selected(($filters['type'] ?? '') === 'unused')>Tidak dipakai</option>
                    <option value="large" @selected(($filters['type'] ?? '') === 'large')>File besar (&gt; 800 KB)</option>
                </select>
                <select name="sort" class="custom-select" onchange="this.form.submit()">
                    <option value="">Terbaru</option>
                    <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Nama A–Z</option>
                    <option value="size" @selected(($filters['sort'] ?? '') === 'size')>Ukuran terbesar</option>
                </select>
            </form>

            @if($files->isEmpty())
                <div class="empty-state"><i class="fas fa-photo-video"></i><b>Tidak ada file</b>Upload file baru atau ubah filter.</div>
            @else
                <div class="media-grid" id="mediaGrid">
                    @foreach($files as $i => $f)
                        <button type="button" class="m-item" data-i="{{ $i }}">
                            <span class="flag">
                                @if(empty($f['used_by']))<span class="badge-x">Tidak dipakai</span>@endif
                                @if($f['size'] > 800 * 1024)<span class="badge-x warn">Besar</span>@endif
                            </span>
                            <div class="im">
                                @if($f['is_image'])<img src="{{ $f['url'] }}" alt="" loading="lazy">@else<i class="fas fa-file-alt"></i>@endif
                            </div>
                            <div class="cap">
                                <div class="nm" title="{{ $f['name'] }}">{{ $f['name'] }}</div>
                                <div class="mt">{{ $f['width'] ? $f['width'] . '×' . $f['height'] . ' · ' : '' }}{{ number_format($f['size'] / 1024, 0) }} KB</div>
                            </div>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Detail file --}}
    <div class="modal fade" id="mediaDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-truncate" style="font-weight:700" id="mdName"></h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body m-detail">
                    <div class="row">
                        <div class="col-md-7" id="mdPreview"></div>
                        <div class="col-md-5">
                            <div class="up-details" style="display:block" id="mdInfo"></div>
                            <div class="form-group mt-3">
                                <label>URL publik</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="mdUrl" readonly>
                                    <div class="input-group-append"><button class="btn btn-soft" type="button" id="mdCopy"><i class="fas fa-copy"></i></button></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <form action="{{ route('admin.media.destroy') }}" method="POST" class="mr-auto" data-ajax data-reload id="mdDelete" data-confirm="File akan dihapus permanen dari server.">
                        @csrf @method('DELETE')
                        <input type="hidden" name="path" id="mdPath">
                        <button class="btn btn-danger-soft"><i class="fas fa-trash-alt mr-1"></i> Hapus file</button>
                    </form>
                    <a href="#" class="btn btn-soft" id="mdOpen" target="_blank" rel="noopener"><i class="fas fa-external-link-alt mr-1"></i> Buka</a>
                    <a href="#" class="btn btn-soft" id="mdDownload" download><i class="fas fa-download mr-1"></i> Unduh</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var files = @json($files);
            var fmt = window.adminFmtBytes;
            var grid = document.getElementById('mediaGrid');
            if (location.search.indexOf('folder=') > -1 && !files.length) document.getElementById('mediaUpload').open = true;
            if (!grid) return;
            function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
            grid.addEventListener('click', function (e) {
                var b = e.target.closest('.m-item'); if (!b) return;
                var f = files[b.dataset.i];
                document.getElementById('mdName').textContent = f.name;
                document.getElementById('mdPreview').innerHTML = f.is_image ? '<img src="' + f.url + '" alt="">' : '<div class="empty-state"><i class="fas fa-file-alt"></i>' + f.ext.toUpperCase() + '</div>';
                var row = function (k, v) { return '<div class="row-d"><div class="k">' + k + '</div><div class="v">' + v + '</div></div>'; };
                document.getElementById('mdInfo').innerHTML =
                    row('Ukuran', fmt(f.size) + (f.size > 819200 ? ' <span class="save-pill bad">besar</span>' : '')) +
                    (f.width ? row('Dimensi', f.width + ' × ' + f.height + ' px') : '') +
                    row('Format', f.ext.toUpperCase()) +
                    row('Folder', esc(f.folder)) +
                    row('Diupload', new Date(f.modified * 1000).toLocaleString('id-ID')) +
                    row('Dipakai di', f.used_by.length ? esc(f.used_by.join(', ')) : '<span class="text-muted">Tidak dipakai — aman dihapus</span>');
                document.getElementById('mdUrl').value = f.url;
                document.getElementById('mdPath').value = f.path;
                document.getElementById('mdOpen').href = f.url;
                document.getElementById('mdDownload').href = f.url;
                document.getElementById('mdDelete').dataset.confirm = f.used_by.length
                    ? 'File ini masih dipakai di ' + f.used_by.join(', ') + '. Server akan menolak penghapusan sampai file tidak dipakai lagi.'
                    : '"' + f.name + '" akan dihapus permanen dari server.';
                $('#mediaDetail').modal('show');
            });
            document.getElementById('mdCopy').addEventListener('click', function () {
                navigator.clipboard.writeText(document.getElementById('mdUrl').value).then(function () { adminToast('URL disalin.'); });
            });
        })();
    </script>
@endpush
