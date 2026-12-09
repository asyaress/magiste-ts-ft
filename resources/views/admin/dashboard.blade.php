@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Selamat datang 👋</h1>
            <p>Kelola konten website Magister Teknik Sipil dari satu tempat.</p>
        </div>
        <div class="actions">
            <a href="{{ route('admin.media.index') }}" class="btn btn-soft"><i class="fas fa-cloud-upload-alt mr-1"></i> Upload ke Media</a>
            <a href="{{ route('admin.gallery-items.index') }}#bulk" class="btn btn-brand"><i class="fas fa-images mr-1"></i> Upload banyak foto galeri</a>
        </div>
    </div>

    <div class="stats">
        @foreach($stats as $s)
            <a href="{{ route($s['route']) }}" class="cardx stat">
                <div class="ic c-{{ $s['color'] }}"><i class="fas {{ $s['icon'] }}"></i></div>
                <div class="num">{{ $s['total'] }}</div>
                <div class="lbl">{{ $s['label'] }}</div>
                <div class="sub">{{ $s['active'] }} tampil · {{ $s['total'] - $s['active'] }} disembunyikan</div>
            </a>
        @endforeach
        <a href="{{ route('admin.media.index') }}" class="cardx stat">
            <div class="ic" style="background:#f2f4f7;color:#475467"><i class="fas fa-hdd"></i></div>
            <div class="num">{{ $fileCount }}</div>
            <div class="lbl">File media</div>
            <div class="sub">{{ number_format($storageBytes / 1048576, 1) }} MB terpakai</div>
        </a>
    </div>

    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="cardx">
                <div class="cardx-h">
                    <h2><i class="fas fa-clipboard-check mr-1 text-muted"></i> Perlu perhatian</h2>
                    <span class="badge-x {{ $issues->count() ? 'warn' : 'ok' }} ml-auto">{{ $issues->count() ?: 'Semua beres' }}</span>
                </div>
                @if($issues->isEmpty())
                    <div class="empty-state"><i class="fas fa-check-circle" style="color:var(--ok)"></i><b>Tidak ada masalah</b>Semua konten sudah lengkap dan gambar sudah ringan.</div>
                @else
                    <ul class="list-x">
                        @foreach($issues->take(10) as $i)
                            <li>
                                <span class="ph" style="background:var(--warn-50);color:var(--warn)"><i class="fas fa-exclamation"></i></span>
                                <div class="flex-fill" style="min-width:0">
                                    <div class="t text-truncate">{{ $i['title'] }}</div>
                                    <div class="s">{{ $i['type'] }} · {{ $i['msg'] }}</div>
                                </div>
                                <a href="{{ $i['url'] }}" class="btn btn-soft btn-sm">Perbaiki</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
        <div class="col-lg-5 mb-4">
            <div class="cardx">
                <div class="cardx-h"><h2><i class="fas fa-bolt mr-1 text-muted"></i> Tambah cepat</h2></div>
                <div class="cardx-b quick">
                    <a href="{{ route('admin.gallery-items.create') }}"><i class="fas fa-image"></i> Foto galeri</a>
                    <a href="{{ route('admin.teachers.create') }}"><i class="fas fa-user-plus"></i> Dosen</a>
                    <a href="{{ route('admin.blog-posts.create') }}"><i class="fas fa-pen-nib"></i> Berita</a>
                    <a href="{{ route('admin.research-topics.create') }}"><i class="fas fa-flask"></i> Topik riset</a>
                    <a href="{{ route('admin.video-items.create') }}"><i class="fas fa-video"></i> Video</a>
                    <a href="{{ route('admin.media.index') }}"><i class="fas fa-photo-video"></i> Media</a>
                </div>
            </div>
            <div class="cardx">
                <div class="cardx-h"><h2><i class="fas fa-history mr-1 text-muted"></i> Terakhir diubah</h2></div>
                <ul class="list-x">
                    @forelse($recent as $r)
                        <li>
                            @if($r['img'])<img src="{{ asset($r['img']) }}" alt="" loading="lazy">@else<span class="ph"><i class="fas fa-image"></i></span>@endif
                            <div class="flex-fill" style="min-width:0">
                                <div class="t text-truncate">{{ $r['title'] }}</div>
                                <div class="s">{{ $r['type'] }} · {{ optional($r['at'])->diffForHumans() }}</div>
                            </div>
                            <a href="{{ $r['url'] }}" class="btn btn-ghost btn-sm btn-icon" title="Edit"><i class="fas fa-pen"></i></a>
                        </li>
                    @empty
                        <li class="text-muted">Belum ada data.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
