@extends('layouts.admin')
@section('title', 'Popup Pengumuman')

@section('content')
    <div class="page-head">
        <div>
            <h1>Popup Pengumuman</h1>
            <p>Muncul sekali per kunjungan saat pengunjung membuka beranda. Hanya popup aktif <b>paling atas</b> yang ditampilkan; matikan semua untuk menyembunyikan popup.</p>
        </div>
        <div class="actions">
            <a href="{{ url('/') }}" target="_blank" class="btn btn-soft"><i class="fas fa-eye mr-1"></i> Lihat di website</a>
            <a href="{{ route('admin.announcements.create') }}" class="btn btn-brand"><i class="fas fa-plus mr-1"></i> Tambah popup</a>
        </div>
    </div>

    <div class="cardx" data-table>
        @include('admin.partials.table-toolbar', ['placeholder' => 'Cari judul popup…', 'sections' => null, 'reorder' => true])
        <div class="table-responsive">
            <table class="tbl">
                <thead><tr><th style="width:40px"></th><th style="width:40px">#</th><th>Poster</th><th>Isi popup</th><th class="hide-sm">Tombol</th><th>Status</th><th></th></tr></thead>
                <tbody data-reorder-url="{{ route('admin.content.reorder', 'popup') }}">
                    @foreach($items as $i => $a)
                        <tr data-row data-id="{{ $a->id }}" data-status="{{ $a->is_active ? 1 : 0 }}" data-text="{{ $a->title }} {{ $a->subtitle }}">
                            <td><span class="drag-handle" title="Seret untuk mengurutkan"><i class="fas fa-grip-vertical"></i></span></td>
                            <td class="text-muted" data-order>{{ $i + 1 }}</td>
                            <td>@if($a->image_url)<img class="thumb" style="width:70px;height:90px;object-fit:cover" src="{{ $a->image_url }}" alt="" loading="lazy">@else<span class="thumb empty"><i class="fas fa-bullhorn"></i></span>@endif</td>
                            <td style="max-width:420px">
                                <div class="title">{{ $a->title }}</div>
                                <div class="sub text-truncate">{{ $a->subtitle }}</div>
                                @if($current && $current->id === $a->id)<span class="badge-x" style="background:#e7f6ec;color:#1a7f3c">Sedang tampil</span>@endif
                            </td>
                            <td class="hide-sm">@if($a->button_text)<span class="badge-x" title="{{ $a->button_url }}">{{ $a->button_text }}</span>@endif</td>
                            <td>@include('admin.partials.toggle', ['module' => 'popup', 'id' => $a->id, 'active' => $a->is_active, 'on' => 'Aktif', 'off' => 'Nonaktif'])</td>
                            @include('admin.partials.row-actions', ['edit' => route('admin.announcements.edit', $a), 'destroy' => route('admin.announcements.destroy', $a), 'label' => $a->title])
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($items->isEmpty())
                <div class="empty-state"><i class="fas fa-bullhorn"></i><b>Belum ada popup</b><a href="{{ route('admin.announcements.create') }}">Buat popup pertama</a></div>
            @endif
            <div class="empty-state" data-no-result style="display:none"><i class="fas fa-search"></i><b>Tidak ditemukan</b></div>
        </div>
    </div>
@endsection
