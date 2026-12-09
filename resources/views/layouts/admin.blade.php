@php
    $nav = [
        ['grp' => 'Ringkasan'],
        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'fa-th-large', 'label' => 'Dashboard'],
        ['grp' => 'Konten Website'],
        ['route' => 'admin.gallery-items.index', 'match' => 'admin.gallery-items.*', 'icon' => 'fa-images', 'label' => 'Galeri'],
        ['route' => 'admin.teachers.index', 'match' => 'admin.teachers.*', 'icon' => 'fa-chalkboard-teacher', 'label' => 'Dosen'],
        ['route' => 'admin.blog-posts.index', 'match' => 'admin.blog-posts.*', 'icon' => 'fa-newspaper', 'label' => 'Berita'],
        ['route' => 'admin.research-topics.index', 'match' => 'admin.research-topics.*', 'icon' => 'fa-flask', 'label' => 'Riset Tesis'],
        ['route' => 'admin.video-items.index', 'match' => 'admin.video-items.*', 'icon' => 'fa-play-circle', 'label' => 'Video'],
        ['route' => 'admin.publications.index', 'match' => 'admin.publications.*', 'icon' => 'fa-award', 'label' => 'Kinerja & Publikasi'],
        ['grp' => 'Tampilan Website'],
        ['route' => 'admin.hero-slides.index', 'match' => 'admin.hero-slides.*', 'icon' => 'fa-panorama', 'label' => 'Slider Beranda'],
        ['route' => 'admin.faqs.index', 'match' => 'admin.faqs.*', 'icon' => 'fa-list-ol', 'label' => 'Alur Pendaftaran'],
        ['route' => 'admin.announcements.index', 'match' => 'admin.announcements.*', 'icon' => 'fa-bullhorn', 'label' => 'Popup Pengumuman'],
        ['route' => 'admin.pages.index', 'match' => 'admin.pages.*', 'icon' => 'fa-file-alt', 'label' => 'Halaman'],
        ['route' => 'admin.settings.edit', 'match' => 'admin.settings.*', 'icon' => 'fa-sliders-h', 'label' => 'Pengaturan Situs'],
        ['grp' => 'File & Lainnya'],
        ['route' => 'admin.media.index', 'match' => 'admin.media.*', 'icon' => 'fa-photo-video', 'label' => 'Media Library'],
        ['route' => 'admin.blog-sections.index', 'match' => 'admin.blog-sections.*', 'icon' => 'fa-layer-group', 'label' => 'Section Berita'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') · Admin MTS UNMUL</title>
    <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/admin.css') }}?v={{ filemtime(public_path('admin-assets/admin.css')) }}">
    @stack('styles')
</head>

<body class="adm">
    <div class="progress-top" id="progressTop"></div>

    <aside class="adm-sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="adm-brand">
            <span class="logo">TS</span>
            <span><b>Admin Panel</b><small>Magister Teknik Sipil</small></span>
        </a>
        <nav class="adm-nav">
            @foreach($nav as $n)
                @isset($n['grp'])
                    <div class="grp">{{ $n['grp'] }}</div>
                @else
                    <a href="{{ route($n['route']) }}" class="{{ request()->routeIs($n['match']) ? 'active' : '' }}">
                        <i class="fas {{ $n['icon'] }}"></i> {{ $n['label'] }}
                    </a>
                @endisset
            @endforeach
        </nav>
        <div class="adm-side-foot">
            <div class="d-flex align-items-center" style="gap:10px">
                <span style="width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.1);color:#fff;display:grid;place-items:center;font-weight:700;flex:none">{{ strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                <div style="min-width:0;flex:1">
                    <div class="text-truncate" style="color:#fff;font-weight:600">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="text-truncate">{{ auth()->user()->email ?? '' }}</div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm" style="color:var(--side-ink)" title="Keluar"><i class="fas fa-sign-out-alt"></i></button>
                </form>
            </div>
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="d-block mt-2"><i class="fas fa-external-link-alt mr-1"></i> Lihat website</a>
        </div>
    </aside>

    <div class="adm-main">
        <header class="adm-topbar">
            <button class="burger" type="button" data-side-toggle aria-label="Buka menu"><i class="fas fa-bars"></i></button>
            <div class="crumbs">
                <a href="{{ route('admin.dashboard') }}">Admin</a>
                @hasSection('crumbs') @yield('crumbs') @else <span class="mx-1">/</span><b>@yield('title', 'Dashboard')</b> @endif
            </div>
            <div class="tools">
                <form action="{{ route('admin.clear-cache') }}" method="POST" data-ajax class="hide-sm">
                    @csrf
                    <button class="btn btn-ghost btn-sm" title="Paksa perubahan langsung tampil di website"><i class="fas fa-sync-alt mr-1"></i> Refresh cache</button>
                </form>
                <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-soft btn-sm"><i class="fas fa-globe mr-1"></i> <span class="hide-sm">Website</span></a>
            </div>
        </header>

        <main class="adm-content">
            @yield('content')
        </main>
    </div>

    {{-- Toast container --}}
    <div class="toasts" id="toasts" aria-live="polite"></div>

    {{-- Overlay progress upload --}}
    <div class="upload-overlay" id="uploadOverlay">
        <div class="upload-box">
            <b id="uploadTitle">Mengunggah…</b>
            <div class="bar"><span id="uploadBar"></span></div>
            <small id="uploadText">Menyiapkan…</small>
        </div>
    </div>

    {{-- Konfirmasi hapus --}}
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="mb-3" style="width:52px;height:52px;border-radius:50%;background:var(--danger-50);color:var(--danger);display:grid;place-items:center;margin:auto;font-size:20px"><i class="fas fa-trash-alt"></i></div>
                    <h5 class="mb-1" style="font-weight:700">Hapus data ini?</h5>
                    <p class="text-muted mb-0" id="confirmText" style="font-size:14px"></p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0 pb-4">
                    <button type="button" class="btn btn-soft" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="confirmYes">Ya, hapus</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Pemilih Media Library --}}
    <div class="modal fade" id="mediaPicker" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header align-items-center">
                    <h5 class="modal-title" style="font-weight:700">Pilih dari Media Library</h5>
                    <div class="search ml-auto mr-3" style="position:relative;width:260px">
                        <input type="search" class="form-control" id="mediaPickerSearch" placeholder="Cari nama file…">
                    </div>
                    <button type="button" class="close ml-0" data-dismiss="modal" aria-label="Tutup"><span>&times;</span></button>
                </div>
                <div class="modal-body p-0">
                    <div class="media-grid" id="mediaPickerGrid"></div>
                </div>
                <div class="modal-footer">
                    <small class="text-muted mr-auto" id="mediaPickerInfo">Klik gambar untuk memilih.</small>
                    <button type="button" class="btn btn-soft" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-brand" id="mediaPickerUse" disabled>Gunakan gambar ini</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('lte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('lte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        window.ADMIN = {
            mediaJson: @json(route('admin.media.json')),
            flash: @json(session('success')),
            errors: @json($errors->any() ? $errors->all() : []),
        };
    </script>
    <script src="{{ asset('admin-assets/admin.js') }}?v={{ filemtime(public_path('admin-assets/admin.js')) }}"></script>
    @stack('scripts')
</body>

</html>
