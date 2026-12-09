@extends('layouts.admin')
@section('title', 'Halaman')

@section('content')
    <div class="page-head">
        <div>
            <h1>Halaman</h1>
            <p>Halaman informasi akademik & data. Setiap halaman berisi judul, paragraf pembuka, dan blok (PDF, gambar, embed, teks).</p>
        </div>
    </div>

    <div class="cardx" data-table>
        <div class="toolbar">
            <div class="search"><i class="fas fa-search"></i><input type="search" class="form-control" placeholder="Cari halaman…" data-search></div>
            <span class="meta"><span data-count-rows></span></span>
        </div>
        <div class="table-responsive">
            <table class="tbl">
                <thead><tr><th>Halaman</th><th class="hide-sm">Alamat</th><th>Isi</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @foreach($pages as $p)
                        <tr data-row data-status="{{ $p->is_active ? 1 : 0 }}" data-text="{{ $p->title }} {{ $p->heading }} {{ $p->slug }}">
                            <td>
                                <div class="title">{{ $p->title }}</div>
                                <div class="sub">Diubah {{ $p->updated_at->diffForHumans() }}</div>
                            </td>
                            <td class="hide-sm"><a href="{{ $p->url }}" target="_blank" rel="noopener" class="sub">{{ parse_url($p->url, PHP_URL_PATH) }} <i class="fas fa-external-link-alt" style="font-size:10px"></i></a></td>
                            <td><span class="badge-x">{{ $p->blocks_count }} blok</span></td>
                            <td>{!! $p->is_active ? '<span class="badge-x ok"><span class="dot"></span>Tampil</span>' : '<span class="badge-x"><span class="dot"></span>Disembunyikan</span>' !!}</td>
                            <td class="acts"><a href="{{ route('admin.pages.edit', $p) }}" class="btn btn-soft btn-sm"><i class="fas fa-pen mr-1"></i>Edit</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="empty-state" data-no-result style="display:none"><i class="fas fa-search"></i><b>Tidak ditemukan</b></div>
        </div>
    </div>
@endsection
