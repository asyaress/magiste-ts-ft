@extends('layouts.admin')
@section('title', 'Slider Beranda')

@section('content')
    <div class="page-head">
        <div>
            <h1>Slider Beranda</h1>
            <p>Banner besar paling atas di halaman depan. Slide berganti otomatis sesuai urutan.</p>
        </div>
        <div class="actions">
            <a href="{{ url('/') }}" target="_blank" class="btn btn-soft"><i class="fas fa-eye mr-1"></i> Lihat di website</a>
            <a href="{{ route('admin.hero-slides.create') }}" class="btn btn-brand"><i class="fas fa-plus mr-1"></i> Tambah slide</a>
        </div>
    </div>

    <div class="cardx" data-table>
        @include('admin.partials.table-toolbar', ['placeholder' => 'Cari judul slide…', 'sections' => null, 'reorder' => true])
        <div class="table-responsive">
            <table class="tbl">
                <thead><tr><th style="width:40px"></th><th style="width:40px">#</th><th>Gambar</th><th>Isi slide</th><th class="hide-sm">Tombol</th><th>Status</th><th></th></tr></thead>
                <tbody data-reorder-url="{{ route('admin.content.reorder', 'hero') }}">
                    @foreach($slides as $i => $s)
                        <tr data-row data-id="{{ $s->id }}" data-status="{{ $s->is_active ? 1 : 0 }}" data-text="{{ $s->title }} {{ $s->sub_title }} {{ $s->text }}">
                            <td><span class="drag-handle" title="Seret untuk mengurutkan"><i class="fas fa-grip-vertical"></i></span></td>
                            <td class="text-muted" data-order>{{ $i + 1 }}</td>
                            <td>@if($s->image_url)<img class="thumb" style="width:110px;height:62px" src="{{ $s->image_url }}" alt="" loading="lazy">@else<span class="thumb empty"><i class="fas fa-image"></i></span>@endif</td>
                            <td style="max-width:420px">
                                @if($s->sub_title)<div class="sub">{{ $s->sub_title }}</div>@endif
                                <div class="title">{{ str_replace("\n", ' ', $s->title) }}</div>
                                <div class="sub text-truncate">{{ $s->text }}</div>
                            </td>
                            <td class="hide-sm">
                                @foreach([[$s->btn1_text, $s->btn1_url], [$s->btn2_text, $s->btn2_url]] as [$t, $u])
                                    @if($t)<div><span class="badge-x" title="{{ $u }}">{{ $t }}</span></div>@endif
                                @endforeach
                            </td>
                            <td>@include('admin.partials.toggle', ['module' => 'hero', 'id' => $s->id, 'active' => $s->is_active])</td>
                            @include('admin.partials.row-actions', ['edit' => route('admin.hero-slides.edit', $s), 'destroy' => route('admin.hero-slides.destroy', $s), 'label' => str_replace("\n", ' ', $s->title)])
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($slides->isEmpty())
                <div class="empty-state"><i class="fas fa-panorama"></i><b>Belum ada slide</b><a href="{{ route('admin.hero-slides.create') }}">Tambah slide pertama</a></div>
            @endif
            <div class="empty-state" data-no-result style="display:none"><i class="fas fa-search"></i><b>Tidak ditemukan</b></div>
        </div>
    </div>
@endsection
