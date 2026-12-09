@extends('layouts.admin')
@section('title', 'Riset Tesis')

@section('content')
    <div class="page-head">
        <div>
            <h1>Topik Riset Tesis</h1>
            <p>Bidang penelitian yang ditampilkan di halaman depan.</p>
        </div>
        <div class="actions">
            <a href="{{ route('admin.research-topics.create') }}" class="btn btn-brand"><i class="fas fa-plus mr-1"></i> Tambah topik</a>
        </div>
    </div>

    <div class="cardx" data-table>
        @include('admin.partials.table-toolbar', ['placeholder' => 'Cari topik…', 'sections' => $sections, 'reorder' => true])
        <div class="table-responsive">
            <table class="tbl">
                <thead><tr><th style="width:40px"></th><th style="width:40px">#</th><th>Gambar</th><th>Topik</th><th>Status</th><th></th></tr></thead>
                <tbody data-reorder-url="{{ route('admin.content.reorder', 'research') }}">
                    @foreach($topics as $i => $t)
                        <tr data-row data-id="{{ $t->id }}" data-section="{{ $t->research_section_id }}" data-status="{{ $t->is_active ? 1 : 0 }}" data-text="{{ $t->title }} {{ $t->description }}">
                            <td><span class="drag-handle" title="Seret untuk mengurutkan"><i class="fas fa-grip-vertical"></i></span></td>
                            <td class="text-muted" data-order>{{ $i + 1 }}</td>
                            <td>@if($t->image_path)<img class="thumb" src="{{ $t->image_url }}" alt="" loading="lazy">@else<span class="thumb empty"><i class="fas fa-image"></i></span>@endif</td>
                            <td style="max-width:460px">
                                <div class="title">{{ $t->title }}</div>
                                <div class="sub text-truncate">{{ \Illuminate\Support\Str::limit(strip_tags($t->description), 120) ?: '—' }}</div>
                            </td>
                            <td>@include('admin.partials.toggle', ['module' => 'research', 'id' => $t->id, 'active' => $t->is_active])</td>
                            @include('admin.partials.row-actions', ['edit' => route('admin.research-topics.edit', $t), 'destroy' => route('admin.research-topics.destroy', $t), 'label' => $t->title])
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($topics->isEmpty())
                <div class="empty-state"><i class="fas fa-flask"></i><b>Belum ada topik riset</b><a href="{{ route('admin.research-topics.create') }}">Tambah topik</a></div>
            @endif
            <div class="empty-state" data-no-result style="display:none"><i class="fas fa-search"></i><b>Tidak ditemukan</b></div>
        </div>
    </div>
@endsection
