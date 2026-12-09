@extends('layouts.admin')
@section('title', 'Berita')

@section('content')
    <div class="page-head">
        <div>
            <h1>Berita &amp; Artikel</h1>
            <p>Post yang tayang dan memiliki tanggal terbit muncul di bagian Berita halaman depan.</p>
        </div>
        <div class="actions">
            <a href="{{ route('admin.blog-sections.index') }}" class="btn btn-soft"><i class="fas fa-layer-group mr-1"></i> Atur section</a>
            <a href="{{ route('admin.blog-posts.create') }}" class="btn btn-brand"><i class="fas fa-pen-nib mr-1"></i> Tulis berita</a>
        </div>
    </div>

    <div class="cardx" data-table>
        @include('admin.partials.table-toolbar', ['placeholder' => 'Cari judul, penulis…', 'sections' => $sections, 'statusLabels' => ['Terbit', 'Draf'], 'reorder' => true])
        <div class="table-responsive">
            <table class="tbl">
                <thead><tr><th style="width:40px"></th><th>Sampul</th><th>Judul</th><th class="hide-sm">Terbit</th><th>Status</th><th></th></tr></thead>
                <tbody data-reorder-url="{{ route('admin.content.reorder', 'blog') }}">
                    @foreach($posts as $p)
                        <tr data-row data-id="{{ $p->id }}" data-section="{{ $p->blog_section_id }}" data-status="{{ $p->is_published ? 1 : 0 }}" data-text="{{ $p->title }} {{ $p->author_name }} {{ $p->excerpt }}">
                            <td><span class="drag-handle" title="Seret untuk mengurutkan"><i class="fas fa-grip-vertical"></i></span></td>
                            <td>@if($p->image_url)<img class="thumb" src="{{ $p->image_url }}" alt="" loading="lazy">@else<span class="thumb empty"><i class="fas fa-image"></i></span>@endif</td>
                            <td style="max-width:420px">
                                <div class="title">{{ $p->title }}</div>
                                <div class="sub text-truncate">{{ $p->excerpt ?: 'Belum ada ringkasan' }}</div>
                                <div class="sub">{{ $p->author_name ? 'oleh ' . $p->author_name . ' · ' : '' }}{{ optional($p->section)->title }}</div>
                            </td>
                            <td class="hide-sm" style="white-space:nowrap">{{ $p->published_at ? $p->published_at->translatedFormat('d M Y') : '—' }}</td>
                            <td>@include('admin.partials.toggle', ['module' => 'blog', 'id' => $p->id, 'active' => $p->is_published, 'on' => 'Terbit', 'off' => 'Draf'])</td>
                            @include('admin.partials.row-actions', ['edit' => route('admin.blog-posts.edit', $p), 'destroy' => route('admin.blog-posts.destroy', $p), 'label' => $p->title])
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($posts->isEmpty())
                <div class="empty-state"><i class="fas fa-newspaper"></i><b>Belum ada berita</b><a href="{{ route('admin.blog-posts.create') }}">Tulis berita pertama</a></div>
            @endif
            <div class="empty-state" data-no-result style="display:none"><i class="fas fa-search"></i><b>Tidak ditemukan</b></div>
        </div>
    </div>
@endsection
