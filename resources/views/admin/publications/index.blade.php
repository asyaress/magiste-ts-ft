@extends('layouts.admin')
@php
    use App\Models\Publication;
    $cfg = Publication::TYPES[$type];
    $fields = $cfg['fields'];
@endphp
@section('title', 'Kinerja & Publikasi')

@section('content')
    <div class="page-head">
        <div>
            <h1>Kinerja &amp; Publikasi</h1>
            <p>Data ini tampil sebagai tabel di halaman publik. Angka ringkasan dihitung otomatis dari data yang <b>tampil</b>.</p>
        </div>
        <div class="actions">
            <a href="{{ route('admin.publications.export', ['type' => $type]) }}" class="btn btn-soft"><i class="fas fa-file-excel mr-1"></i> Ekspor Excel</a>
            <button type="button" class="btn btn-soft" data-toggle="modal" data-target="#importModal"><i class="fas fa-cloud-download-alt mr-1"></i> Impor Google Sheets</button>
            <a href="{{ route('admin.publications.create', ['type' => $type]) }}" class="btn btn-brand"><i class="fas fa-plus mr-1"></i> Tambah {{ strtolower(Publication::typeLabel($type, true)) }}</a>
        </div>
    </div>

    <nav class="nav-tabs-x">
        @foreach(Publication::TYPES as $key => $t)
            <a href="{{ route('admin.publications.index', ['type' => $key]) }}" class="{{ $type === $key ? 'active' : '' }}">
                <i class="fas {{ $t['icon'] }} mr-1"></i> {{ $t['short'] ?? $t['label'] }} <span class="badge-x ml-1">{{ $counts[$key] ?? 0 }}</span>
            </a>
        @endforeach
    </nav>

    <div class="stats">
        @foreach($summary as $s)
            <div class="cardx stat" style="cursor:default" @isset($s['hint']) title="Rumus: {{ $s['hint'] }}" @endisset>
                <div class="num">{{ $s['value'] }}</div>
                <div class="lbl">{{ $s['label'] }} @isset($s['hint'])<i class="fas fa-info-circle text-muted" style="font-size:12px"></i>@endisset</div>
            </div>
        @endforeach
    </div>

    <div class="cardx" data-table>
        @include('admin.partials.table-toolbar', ['placeholder' => 'Cari judul, nama, sumber dana…', 'sections' => null, 'reorder' => true])
        <div class="table-responsive">
            <table class="tbl">
                <thead>
                    <tr>
                        <th style="width:40px"></th><th style="width:44px">No.</th>
                        <th>{{ $cfg['title'] }}</th>
                        @if(in_array('funding_source', $fields))<th>Dana</th>@endif
                        @if(in_array('citations', $fields))<th class="text-center">Sitasi</th>@endif
                        @if(in_array('level', $fields))<th>Tingkat</th>@endif
                        <th class="text-center">Tahun</th><th>Bukti</th><th>Status</th><th></th>
                    </tr>
                </thead>
                <tbody data-reorder-url="{{ route('admin.content.reorder', 'publication') }}">
                    @foreach($items as $i => $p)
                        @php $people = $p->listOf('authors'); $stud = $p->listOf('students'); @endphp
                        <tr data-row data-id="{{ $p->id }}" data-status="{{ $p->is_active ? 1 : 0 }}" data-text="{{ $p->title }} {{ $p->authors }} {{ $p->students }} {{ $p->funding_source }} {{ $p->activity }} {{ $p->year }}">
                            <td><span class="drag-handle" title="Seret untuk mengurutkan"><i class="fas fa-grip-vertical"></i></span></td>
                            <td><span class="badge-x" data-order>{{ $i + 1 }}</span></td>
                            <td style="min-width:300px;max-width:520px">
                                <div class="title" style="white-space:normal">{{ $p->title }}</div>
                                <div class="sub" style="white-space:normal">
                                    @if($people){{ \Illuminate\Support\Str::limit(implode(', ', $people), 120) }}@endif
                                    @if($p->activity){{ \Illuminate\Support\Str::limit($p->activity, 120) }}@endif
                                    @if($stud)<br><i class="fas fa-user-graduate mr-1"></i>{{ count($stud) }} mahasiswa @endif
                                </div>
                            </td>
                            @if(in_array('funding_source', $fields))<td class="nowrap"><div>{{ $p->funding_source ?: '—' }}</div><div class="sub">{{ $p->rupiah }}</div></td>@endif
                            @if(in_array('citations', $fields))<td class="text-center"><b>{{ $p->citations ?? '—' }}</b></td>@endif
                            @if(in_array('level', $fields))<td>{{ $p->level ?: '—' }}</td>@endif
                            <td class="text-center">{{ $p->year ?: '—' }}</td>
                            <td>@if($p->link)<a href="{{ $p->link }}" target="_blank" rel="noopener" title="{{ $p->link }}"><i class="fas fa-external-link-alt"></i> Buka</a>@else<span class="text-muted">—</span>@endif</td>
                            <td>@include('admin.partials.toggle', ['module' => 'publication', 'id' => $p->id, 'active' => $p->is_active])</td>
                            @include('admin.partials.row-actions', ['edit' => route('admin.publications.edit', $p), 'destroy' => route('admin.publications.destroy', $p), 'label' => \Illuminate\Support\Str::limit($p->title, 60)])
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($items->isEmpty())
                <div class="empty-state"><i class="fas {{ $cfg['icon'] }}"></i><b>Belum ada data {{ strtolower(Publication::typeLabel($type, true)) }}</b>
                    <a href="{{ route('admin.publications.create', ['type' => $type]) }}">Tambah data pertama</a></div>
            @endif
            <div class="empty-state" data-no-result style="display:none"><i class="fas fa-search"></i><b>Tidak ditemukan</b></div>
        </div>
    </div>

    <div class="help mt-3"><i class="fas fa-lightbulb mr-1"></i> Tabel ini tampil di halaman
        @foreach(\App\Models\PageBlock::where('type', 'data')->where('source', $type)->with('page')->get() as $b)
            @if($b->page)<a href="{{ $b->page->url }}" target="_blank">{{ $b->page->title }}</a>@endif
        @endforeach
        — atur teks pengantarnya di menu <a href="{{ route('admin.pages.index') }}">Halaman</a>.</div>

    <div class="modal fade" id="importModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" action="{{ route('admin.publications.import', ['type' => $type]) }}" method="POST" data-ajax>
                @csrf
                <div class="modal-header"><h5 class="modal-title">Impor {{ Publication::typeLabel($type) }} dari Google Sheets</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button></div>
                <div class="modal-body">
                    <p class="mb-3">Mengambil data dari spreadsheet lama (tab "{{ Publication::typeLabel($type) }}"). Gunakan jika data masih diisi di spreadsheet.</p>
                    <label class="d-flex mb-2" style="gap:8px"><input type="radio" name="mode" value="replace" checked> <span><b>Ganti semua</b> — data {{ strtolower(Publication::typeLabel($type, true)) }} di admin dihapus lalu diganti isi spreadsheet.</span></label>
                    <label class="d-flex" style="gap:8px"><input type="radio" name="mode" value="append"> <span><b>Tambahkan</b> — isi spreadsheet ditambahkan di bawah data yang sudah ada.</span></label>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brand"><i class="fas fa-cloud-download-alt mr-1"></i> Impor sekarang</button>
                </div>
            </form>
        </div>
    </div>
@endsection
