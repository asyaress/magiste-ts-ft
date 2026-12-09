@extends('layouts.admin')
@section('title', 'Video')

@php
    $ytId = function ($url) {
        preg_match('~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', (string) $url, $m);
        return $m[1] ?? null;
    };
@endphp

@section('content')
    <div class="page-head">
        <div>
            <h1>Galeri Video</h1>
            <p>Video YouTube/Vimeo yang diputar di bagian Video halaman depan.</p>
        </div>
        <div class="actions">
            <a href="{{ route('admin.video-items.create') }}" class="btn btn-brand"><i class="fas fa-plus mr-1"></i> Tambah video</a>
        </div>
    </div>

    <div class="cardx" data-table>
        @include('admin.partials.table-toolbar', ['placeholder' => 'Cari judul video…', 'sections' => $sections, 'reorder' => true])
        <div class="table-responsive">
            <table class="tbl">
                <thead><tr><th style="width:40px"></th><th style="width:40px">#</th><th>Pratinjau</th><th>Video</th><th>Status</th><th></th></tr></thead>
                <tbody data-reorder-url="{{ route('admin.content.reorder', 'video') }}">
                    @foreach($items as $i => $v)
                        @php $yt = $ytId($v->video_url); @endphp
                        <tr data-row data-id="{{ $v->id }}" data-section="{{ $v->video_gallery_section_id }}" data-status="{{ $v->is_active ? 1 : 0 }}" data-text="{{ $v->title }} {{ $v->video_url }}">
                            <td><span class="drag-handle" title="Seret untuk mengurutkan"><i class="fas fa-grip-vertical"></i></span></td>
                            <td class="text-muted" data-order>{{ $i + 1 }}</td>
                            <td>@if($yt)<img class="thumb" src="https://i.ytimg.com/vi/{{ $yt }}/mqdefault.jpg" alt="" loading="lazy">@else<span class="thumb empty"><i class="fas fa-play"></i></span>@endif</td>
                            <td>
                                <div class="title">{{ $v->title }}</div>
                                <a class="sub" href="{{ $v->video_url }}" target="_blank" rel="noopener">{{ \Illuminate\Support\Str::limit($v->video_url, 60) }} <i class="fas fa-external-link-alt" style="font-size:10px"></i></a>
                            </td>
                            <td>@include('admin.partials.toggle', ['module' => 'video', 'id' => $v->id, 'active' => $v->is_active])</td>
                            @include('admin.partials.row-actions', ['edit' => route('admin.video-items.edit', $v), 'destroy' => route('admin.video-items.destroy', $v), 'label' => $v->title])
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($items->isEmpty())
                <div class="empty-state"><i class="fas fa-play-circle"></i><b>Belum ada video</b><a href="{{ route('admin.video-items.create') }}">Tambah video</a></div>
            @endif
            <div class="empty-state" data-no-result style="display:none"><i class="fas fa-search"></i><b>Tidak ditemukan</b></div>
        </div>
    </div>
@endsection
