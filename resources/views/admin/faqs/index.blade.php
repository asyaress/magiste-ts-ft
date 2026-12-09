@extends('layouts.admin')
@section('title', 'Alur Pendaftaran')

@section('content')
    <div class="page-head">
        <div>
            <h1>Alur Pendaftaran</h1>
            <p>Langkah-langkah bernomor (akordeon) di bagian "{{ $alur['subtitle'] }}" pada beranda. Nomor mengikuti urutan.</p>
        </div>
        <div class="actions">
            <a href="{{ route('admin.settings.edit', ['tab' => 'alur']) }}" class="btn btn-soft"><i class="fas fa-heading mr-1"></i> Judul &amp; gambar section</a>
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-brand"><i class="fas fa-plus mr-1"></i> Tambah langkah</a>
        </div>
    </div>

    <div class="cardx" data-table>
        @include('admin.partials.table-toolbar', ['placeholder' => 'Cari langkah…', 'sections' => null, 'reorder' => true])
        <div class="table-responsive">
            <table class="tbl">
                <thead><tr><th style="width:40px"></th><th style="width:50px">No.</th><th>Langkah</th><th>Status</th><th></th></tr></thead>
                <tbody data-reorder-url="{{ route('admin.content.reorder', 'faq') }}">
                    @foreach($faqs as $i => $f)
                        <tr data-row data-id="{{ $f->id }}" data-status="{{ $f->is_active ? 1 : 0 }}" data-text="{{ $f->question }} {{ strip_tags($f->answer) }}">
                            <td><span class="drag-handle" title="Seret untuk mengurutkan"><i class="fas fa-grip-vertical"></i></span></td>
                            <td><span class="badge-x" style="font-weight:700" data-order>{{ $i + 1 }}</span></td>
                            <td style="max-width:560px">
                                <div class="title">{{ $f->question }}</div>
                                <div class="sub text-truncate">{{ \Illuminate\Support\Str::limit(strip_tags(str_replace('</li>', '; ', $f->answer)), 140) ?: '—' }}</div>
                            </td>
                            <td>@include('admin.partials.toggle', ['module' => 'faq', 'id' => $f->id, 'active' => $f->is_active])</td>
                            @include('admin.partials.row-actions', ['edit' => route('admin.faqs.edit', $f), 'destroy' => route('admin.faqs.destroy', $f), 'label' => $f->question])
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($faqs->isEmpty())
                <div class="empty-state"><i class="fas fa-list-ol"></i><b>Belum ada langkah</b><a href="{{ route('admin.faqs.create') }}">Tambah langkah pertama</a></div>
            @endif
            <div class="empty-state" data-no-result style="display:none"><i class="fas fa-search"></i><b>Tidak ditemukan</b></div>
        </div>
    </div>
@endsection
