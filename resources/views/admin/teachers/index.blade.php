@extends('layouts.admin')
@section('title', 'Dosen')

@section('content')
    <div class="page-head">
        <div>
            <h1>Dosen Pengajar</h1>
            <p>Profil dosen yang tampil di halaman depan dan halaman Tim.</p>
        </div>
        <div class="actions">
            <a href="{{ route('admin.teachers.create') }}" class="btn btn-brand"><i class="fas fa-user-plus mr-1"></i> Tambah dosen</a>
        </div>
    </div>

    <div class="cardx" data-table>
        @include('admin.partials.table-toolbar', ['placeholder' => 'Cari nama atau jabatan…', 'sections' => $sections, 'reorder' => true])
        <div class="table-responsive">
            <table class="tbl">
                <thead><tr><th style="width:40px"></th><th style="width:40px">#</th><th>Dosen</th><th class="hide-sm">Tautan</th><th>Status</th><th></th></tr></thead>
                <tbody data-reorder-url="{{ route('admin.content.reorder', 'teacher') }}">
                    @foreach($teachers as $i => $t)
                        <tr data-row data-id="{{ $t->id }}" data-section="{{ $t->teacher_section_id }}" data-status="{{ $t->is_active ? 1 : 0 }}" data-text="{{ $t->name }} {{ $t->tagline }}">
                            <td><span class="drag-handle" title="Seret untuk mengurutkan"><i class="fas fa-grip-vertical"></i></span></td>
                            <td class="text-muted" data-order>{{ $i + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center" style="gap:12px">
                                    @if($t->photo_url)
                                        <img class="thumb round" src="{{ $t->photo_url }}" alt="" loading="lazy">
                                    @else
                                        <span class="thumb round empty"><i class="fas fa-user"></i></span>
                                    @endif
                                    <div>
                                        <div class="title">{{ $t->name }}</div>
                                        <div class="sub">{{ $t->tagline ?: '—' }}</div>
                                        @unless($t->photo_path)<span class="badge-x warn mt-1">Belum ada foto</span>@endunless
                                    </div>
                                </div>
                            </td>
                            <td class="hide-sm">
                                @foreach(['profile_url' => 'fa-id-badge', 'scholar_url' => 'fa-graduation-cap', 'linkedin_url' => 'fa-linkedin-in', 'website_url' => 'fa-globe'] as $k => $ic)
                                    @if($t->$k)<a href="{{ $t->$k }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm btn-icon" title="{{ $t->$k }}"><i class="{{ $k === 'linkedin_url' ? 'fab' : 'fas' }} {{ $ic }}"></i></a>@endif
                                @endforeach
                            </td>
                            <td>@include('admin.partials.toggle', ['module' => 'teacher', 'id' => $t->id, 'active' => $t->is_active])</td>
                            @include('admin.partials.row-actions', ['edit' => route('admin.teachers.edit', $t), 'destroy' => route('admin.teachers.destroy', $t), 'label' => $t->name])
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($teachers->isEmpty())
                <div class="empty-state"><i class="fas fa-chalkboard-teacher"></i><b>Belum ada dosen</b><a href="{{ route('admin.teachers.create') }}">Tambah dosen pertama</a></div>
            @endif
            <div class="empty-state" data-no-result style="display:none"><i class="fas fa-search"></i><b>Tidak ditemukan</b></div>
        </div>
    </div>
@endsection
