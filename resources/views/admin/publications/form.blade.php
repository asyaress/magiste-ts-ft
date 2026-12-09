@extends('layouts.admin')
@php
    use App\Models\Publication;
    $exists = $pub->exists;
    $cfg = Publication::TYPES[$type];
    $has = fn ($f) => in_array($f, $cfg['fields'], true);
    $tl = Publication::typeLabel($type, true);
@endphp
@section('title', ($exists ? 'Edit ' : 'Tambah ') . $tl)
@section('crumbs')
    <span class="mx-1">/</span><a href="{{ route('admin.publications.index', ['type' => $type]) }}">{{ Publication::typeLabel($type) }}</a>
    <span class="mx-1">/</span><b>{{ $exists ? \Illuminate\Support\Str::limit($pub->title, 50) : 'Tambah baru' }}</b>
@endsection

@section('content')
    <form action="{{ $exists ? route('admin.publications.update', $pub) : route('admin.publications.store', ['type' => $type]) }}" method="POST" data-ajax data-track>
        @csrf
        @if($exists) @method('PUT') @endif

        <div class="page-head">
            <div>
                <h1><i class="fas {{ $cfg['icon'] }} mr-2" style="color:var(--brand)"></i>{{ $exists ? 'Edit' : 'Tambah' }} {{ strtolower(Publication::typeLabel($type)) }}</h1>
                <p>Kolom yang dikosongkan tidak ditampilkan di website.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="cardx">
                    <div class="cardx-b">
                        <div class="form-group">
                            <label for="title">{{ $cfg['title'] }} <span class="req">*</span></label>
                            <textarea id="title" name="title" class="form-control" rows="2" maxlength="2000" required autofocus>{{ old('title', $pub->title) }}</textarea>
                        </div>

                        @if($has('activity'))
                            <div class="form-group">
                                <label for="activity">Bentuk kegiatan</label>
                                <textarea id="activity" name="activity" class="form-control" rows="2" maxlength="2000">{{ old('activity', $pub->activity) }}</textarea>
                            </div>
                        @endif

                        @if($has('authors'))
                            <div class="form-group">
                                <label for="authors">{{ Publication::fieldLabel($type, 'authors') }}</label>
                                <textarea id="authors" name="authors" class="form-control" rows="{{ in_array($type, ['penelitian', 'pengabdian']) ? 5 : 2 }}" maxlength="5000"
                                    placeholder="{{ in_array($type, ['penelitian', 'pengabdian']) ? 'Satu nama per baris' : 'mis. Mardewi Jamal, Indra Ariani' }}">{{ old('authors', $pub->authors) }}</textarea>
                                @if(in_array($type, ['penelitian', 'pengabdian']))<div class="help">Satu nama per baris. Ketua ditulis paling atas.</div>@endif
                            </div>
                        @endif

                        @if($has('students'))
                            <div class="form-group">
                                <label for="students">Mahasiswa terlibat <span class="text-muted" id="studCount"></span></label>
                                <textarea id="students" name="students" class="form-control" rows="4" maxlength="5000" placeholder="Satu nama per baris">{{ old('students', $pub->students) }}</textarea>
                                <div class="help">Dipakai untuk menghitung persentase pelibatan mahasiswa secara otomatis.</div>
                            </div>
                        @endif

                        @if($has('benefit'))
                            <div class="form-group">
                                <label for="benefit">Manfaat</label>
                                <textarea id="benefit" name="benefit" class="form-control" rows="3" maxlength="3000">{{ old('benefit', $pub->benefit) }}</textarea>
                            </div>
                        @endif

                        <div class="form-group mb-0">
                            <label for="link">Link bukti</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-link"></i></span></div>
                                <input type="url" id="link" name="link" class="form-control" maxlength="2048" value="{{ old('link', $pub->link) }}" placeholder="https://drive.google.com/… atau https://scholar.google.com/…">
                            </div>
                            <div class="help">Dokumen di Google Drive harus diatur "Siapa saja yang memiliki link dapat melihat".</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cardx">
                    <div class="cardx-h"><h2>Detail</h2></div>
                    <div class="cardx-b">
                        <div class="form-group">
                            <label for="year">Tahun</label>
                            <input type="number" id="year" name="year" class="form-control" min="1950" max="{{ date('Y') + 2 }}" value="{{ old('year', $pub->year) }}" placeholder="{{ date('Y') }}">
                            <div class="help">Dipakai untuk filter tahun di website.</div>
                        </div>
                        @if($has('funding_source'))
                            <div class="form-group">
                                <label for="funding_source">Sumber dana</label>
                                <input type="text" id="funding_source" name="funding_source" class="form-control" list="fundList" maxlength="255" value="{{ old('funding_source', $pub->funding_source) }}">
                                <datalist id="fundList">@foreach(['Mandiri', 'Hibah PT', 'Dalam Negeri', 'Luar Negeri'] as $o)<option value="{{ $o }}">@endforeach</datalist>
                            </div>
                            <div class="form-group">
                                <label for="funding_amount">Jumlah dana</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                    <input type="text" inputmode="numeric" id="funding_amount" name="funding_amount" class="form-control" maxlength="30"
                                        value="{{ old('funding_amount', $pub->funding_amount ? number_format($pub->funding_amount, 0, ',', '.') : '') }}" placeholder="10.000.000">
                                </div>
                            </div>
                        @endif
                        @if($has('citations'))
                            <div class="form-group">
                                <label for="citations">Jumlah sitasi</label>
                                <input type="number" id="citations" name="citations" class="form-control" min="0" value="{{ old('citations', $pub->citations) }}">
                            </div>
                        @endif
                        @if($has('field'))
                            <div class="form-group">
                                <label for="field">Bidang</label>
                                <input type="text" id="field" name="field" class="form-control" list="fieldList" maxlength="255" value="{{ old('field', $pub->field) }}">
                                <datalist id="fieldList">@foreach(['Pendidikan', 'Penelitian', 'Pengabdian kepada Masyarakat'] as $o)<option value="{{ $o }}">@endforeach</datalist>
                            </div>
                        @endif
                        @if($has('level'))
                            <div class="form-group">
                                <label for="level">Tingkat</label>
                                <select id="level" name="level" class="custom-select">
                                    <option value="">—</option>
                                    @foreach(Publication::LEVELS as $lv)<option value="{{ $lv }}" @selected(old('level', $pub->level) === $lv)>{{ $lv }}</option>@endforeach
                                </select>
                            </div>
                        @endif
                        @include('admin.partials.status', ['name' => 'is_active', 'value' => $pub->is_active])
                    </div>
                </div>
            </div>
        </div>

        @include('admin.partials.savebar', ['back' => route('admin.publications.index', ['type' => $type]), 'exists' => $exists])
    </form>
@endsection

@push('scripts')
    <script>
        (function () {
            var amt = document.getElementById('funding_amount');
            if (amt) amt.addEventListener('input', function () {
                var d = amt.value.replace(/\D/g, '');
                amt.value = d ? Number(d).toLocaleString('id-ID') : '';
            });
            var st = document.getElementById('students'), sc = document.getElementById('studCount');
            if (st) {
                var upd = function () { var n = st.value.split(/\n/).filter(function (x) { return x.trim(); }).length; sc.textContent = n ? '(' + n + ' orang)' : ''; };
                st.addEventListener('input', upd); upd();
            }
        })();
    </script>
@endpush
