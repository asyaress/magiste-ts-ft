@extends('layouts.admin')
@php $exists = $teacher->exists; @endphp
@section('title', $exists ? 'Edit Dosen' : 'Tambah Dosen')
@section('crumbs')
    <span class="mx-1">/</span><a href="{{ route('admin.teachers.index') }}">Dosen</a>
    <span class="mx-1">/</span><b>{{ $exists ? $teacher->name : 'Tambah baru' }}</b>
@endsection

@section('content')
    <form action="{{ $exists ? route('admin.teachers.update', $teacher) : route('admin.teachers.store') }}" method="POST" enctype="multipart/form-data" data-ajax data-track>
        @csrf
        @if($exists) @method('PUT') @endif

        <div class="page-head">
            <div>
                <h1>{{ $exists ? 'Edit data dosen' : 'Tambah dosen' }}</h1>
                <p>{{ $exists ? 'Terakhir diubah ' . $teacher->updated_at->diffForHumans() : 'Nama wajib diisi; foto sangat disarankan.' }}</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-5">
                <div class="cardx">
                    <div class="cardx-h"><h2>Foto profil</h2></div>
                    <div class="cardx-b">
                        <x-admin.upload name="photo" label="Foto dosen" :current="$teacher->photo_path" preset="teacher"
                            ratio="3:4" :max-width="600" :min-width="400" recommend="potret 3:4, minimal 400 × 533 px"
                            help="Foto dipotong otomatis ke 3:4 agar semua kartu dosen seragam." />
                        <div class="form-group mb-0">
                            <label for="photo_alt">Teks alternatif (alt)</label>
                            <input type="text" id="photo_alt" name="photo_alt" class="form-control" maxlength="255" value="{{ old('photo_alt', $teacher->photo_alt) }}" placeholder="Kosong = memakai nama dosen">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="cardx">
                    <div class="cardx-h"><h2>Identitas</h2></div>
                    <div class="cardx-b">
                        <div class="form-group">
                            <label for="name">Nama lengkap & gelar <span class="req">*</span></label>
                            <input type="text" id="name" name="name" class="form-control" maxlength="255" required autofocus value="{{ old('name', $teacher->name) }}" placeholder="Dr. Ir. Nama Dosen, S.T., M.T.">
                        </div>
                        <div class="form-group">
                            <label for="tagline">Jabatan / bidang keahlian <span class="counter"></span></label>
                            <input type="text" id="tagline" name="tagline" class="form-control" maxlength="255" data-count value="{{ old('tagline', $teacher->tagline) }}" placeholder="mis. Rekayasa Struktur · Lektor Kepala">
                        </div>
                        <div class="form-row">
                            <div class="col-md-6 form-group">
                                <label for="teacher_section_id">Section</label>
                                <select id="teacher_section_id" name="teacher_section_id" class="custom-select" required>
                                    @foreach($sections as $sec)
                                        <option value="{{ $sec->id }}" @selected(old('teacher_section_id', $teacher->teacher_section_id) == $sec->id)>{{ $sec->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">@include('admin.partials.status', ['name' => 'is_active', 'value' => $teacher->is_active])</div>
                        </div>
                    </div>
                </div>

                <div class="cardx">
                    <div class="cardx-h"><h2>Tautan</h2><p class="ml-2">Semua opsional</p></div>
                    <div class="cardx-b">
                        @foreach([
                            'profile_url' => ['Profil (SINTA / web kampus)', 'fas fa-id-badge', 'https://sinta.kemdikbud.go.id/authors/profile/…'],
                            'scholar_url' => ['Google Scholar', 'fas fa-graduation-cap', 'https://scholar.google.com/citations?user=…'],
                            'linkedin_url' => ['LinkedIn', 'fab fa-linkedin-in', 'https://linkedin.com/in/…'],
                            'website_url' => ['Website pribadi', 'fas fa-globe', 'https://…'],
                        ] as $f => [$lbl, $ic, $ph])
                            <div class="form-group">
                                <label for="{{ $f }}">{{ $lbl }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="{{ $ic }}"></i></span></div>
                                    <input type="url" id="{{ $f }}" name="{{ $f }}" class="form-control" value="{{ old($f, $teacher->$f) }}" placeholder="{{ $ph }}">
                                </div>
                            </div>
                        @endforeach

                        <details class="adv mt-2">
                            <summary>Pengaturan tampilan lanjutan</summary>
                            <div class="form-row">
                                <div class="col-md-6 form-group">
                                    <label for="slug">Slug URL</label>
                                    <input type="text" id="slug" name="slug" class="form-control" data-slug-from="#name" value="{{ old('slug', $teacher->slug) }}">
                                    <div class="slug-preview">/dosen/<b></b></div>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="sort_order">Urutan</label>
                                    <input type="number" id="sort_order" name="sort_order" class="form-control" min="0" required value="{{ old('sort_order', $teacher->sort_order ?? 0) }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="col_classes">Lebar kartu</label>
                                    <select id="col_classes" name="col_classes" class="custom-select">
                                        @foreach(['col-xl-3 col-lg-6 col-md-6' => '4 per baris (default)', 'col-xl-4 col-lg-6 col-md-6' => '3 per baris', 'col-xl-6 col-lg-6 col-md-6' => '2 per baris'] as $v => $t)
                                            <option value="{{ $v }}" @selected(old('col_classes', $teacher->col_classes) === $v)>{{ $t }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="wow_animation_class">Animasi muncul</label>
                                    <select id="wow_animation_class" name="wow_animation_class" class="custom-select">
                                        @foreach(['wow fadeInUp' => 'Naik (fade up)', 'wow fadeInDown' => 'Turun (fade down)', 'wow fadeInLeft' => 'Dari kiri', 'wow fadeInRight' => 'Dari kanan', 'wow fadeIn' => 'Memudar'] as $v => $t)
                                            <option value="{{ $v }}" @selected(old('wow_animation_class', $teacher->wow_animation_class) === $v)>{{ $t }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="animation_delay_ms">Jeda animasi</label>
                                    <div class="input-group"><input type="number" id="animation_delay_ms" name="animation_delay_ms" class="form-control" min="0" max="60000" step="50" value="{{ old('animation_delay_ms', $teacher->animation_delay_ms) }}"><div class="input-group-append"><span class="input-group-text">ms</span></div></div>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="animation_duration_ms">Durasi animasi</label>
                                    <div class="input-group"><input type="number" id="animation_duration_ms" name="animation_duration_ms" class="form-control" min="0" max="60000" step="50" value="{{ old('animation_duration_ms', $teacher->animation_duration_ms) }}"><div class="input-group-append"><span class="input-group-text">ms</span></div></div>
                                </div>
                            </div>
                        </details>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.partials.savebar', ['back' => route('admin.teachers.index'), 'exists' => $exists])
    </form>
@endsection
