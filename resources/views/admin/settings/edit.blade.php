@extends('layouts.admin')
@section('title', 'Pengaturan Situs')

@section('content')
    <div class="page-head">
        <div>
            <h1>Pengaturan Situs</h1>
            <p>Teks dan informasi yang tampil di beberapa bagian website sekaligus.</p>
        </div>
    </div>

    <nav class="nav-tabs-x">
        @foreach($tabs as $key => [$label, $icon])
            <a href="{{ route('admin.settings.edit', ['tab' => $key]) }}" class="{{ $tab === $key ? 'active' : '' }}"><i class="fas {{ $icon }} mr-1"></i> {{ $label }}</a>
        @endforeach
    </nav>

    <form action="{{ route('admin.settings.update', $tab) }}" method="POST" enctype="multipart/form-data" data-ajax data-track>
        @csrf @method('PUT')

        @if($tab === 'beranda')
            @php $be = $s['beranda']; @endphp
            <datalist id="linkSuggestSet">
                @foreach(['/akreditasi', '/kurikulum', '/mata-kuliah', '/jadwal', '/kalender', '/riset', '/berita', '/galeri', '/team', '#alur-pendaftaran-s2-sipil', 'https://pmb.unmul.ac.id/'] as $l)<option value="{{ $l }}">@endforeach
            </datalist>
            <div class="row">
                <div class="col-lg-7">
                    <div class="cardx">
                        <div class="cardx-h"><h2>Strip info di bawah slider</h2><p class="ml-2">maks. 4 kotak</p></div>
                        <div class="cardx-b">
                            @include('admin.partials.status', ['name' => 'info_show', 'value' => $be['info_show'] === '1', 'on' => 'Tampilkan', 'off' => 'Sembunyikan'])
                            <div data-repeater data-max="4">
                                <div data-items>
                                    @foreach(old('info', $be['info']) as $it)
                                        @include('admin.settings._info', ['it' => $it])
                                    @endforeach
                                </div>
                                <template>@include('admin.settings._info', ['it' => ['icon' => 'fa-check-circle', 'value' => '', 'label' => '', 'url' => '']])</template>
                                <button type="button" class="btn btn-soft btn-sm" data-rep-add><i class="fas fa-plus mr-1"></i> Tambah info</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="cardx">
                        <div class="cardx-h"><h2>Section Capaian</h2></div>
                        <div class="cardx-b">
                            <p class="help mt-0">Angka (dosen, penelitian, pengabdian, publikasi, sitasi, buku &amp; HKI) dihitung <b>otomatis</b> dari menu <a href="{{ route('admin.publications.index') }}">Kinerja &amp; Publikasi</a> dan Dosen.</p>
                            @include('admin.partials.status', ['name' => 'capaian_show', 'value' => $be['capaian_show'] === '1', 'on' => 'Tampilkan', 'off' => 'Sembunyikan'])
                            <div class="form-group">
                                <label for="capaian_subtitle">Label kecil</label>
                                <input type="text" id="capaian_subtitle" name="capaian_subtitle" class="form-control" maxlength="100" value="{{ old('capaian_subtitle', $be['capaian_subtitle']) }}">
                            </div>
                            <div class="form-group mb-0">
                                <label for="capaian_title">Judul</label>
                                <input type="text" id="capaian_title" name="capaian_title" class="form-control" maxlength="255" value="{{ old('capaian_title', $be['capaian_title']) }}">
                            </div>
                        </div>
                    </div>
                    <div class="cardx">
                        <div class="cardx-h"><h2>Tombol WhatsApp melayang</h2></div>
                        <div class="cardx-b">
                            @include('admin.partials.status', ['name' => 'wa_float', 'value' => $be['wa_float'] === '1', 'on' => 'Tampilkan', 'off' => 'Sembunyikan'])
                            <div class="form-group mb-0">
                                <label for="wa_message">Pesan awal</label>
                                <textarea id="wa_message" name="wa_message" class="form-control" rows="2" maxlength="300">{{ old('wa_message', $be['wa_message']) }}</textarea>
                                <div class="help">Nomor diambil dari tab <a href="{{ route('admin.settings.edit', ['tab' => 'kontak']) }}">Kontak</a>@if(!$s['kontak']['whatsapp']) — <b class="text-danger">nomor belum diisi, tombol belum muncul</b>@endif.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cardx">
                <div class="cardx-h"><h2>Ajakan mendaftar (sebelum footer, semua halaman)</h2></div>
                <div class="cardx-b">
                    @include('admin.partials.status', ['name' => 'cta_show', 'value' => $be['cta_show'] === '1', 'on' => 'Tampilkan', 'off' => 'Sembunyikan'])
                    <div class="form-row">
                        <div class="col-md-6 form-group">
                            <label for="cta_title">Judul</label>
                            <input type="text" id="cta_title" name="cta_title" class="form-control" maxlength="255" value="{{ old('cta_title', $be['cta_title']) }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="cta_btn_text">Teks tombol</label>
                            <input type="text" id="cta_btn_text" name="cta_btn_text" class="form-control" maxlength="60" value="{{ old('cta_btn_text', $be['cta_btn_text']) }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="cta_btn_url">Tautan tombol</label>
                            <input type="text" id="cta_btn_url" name="cta_btn_url" class="form-control" maxlength="2048" list="linkSuggestSet" value="{{ old('cta_btn_url', $be['cta_btn_url']) }}">
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label for="cta_text">Kalimat pendukung</label>
                        <textarea id="cta_text" name="cta_text" class="form-control" rows="2" maxlength="500">{{ old('cta_text', $be['cta_text']) }}</textarea>
                        <div class="help">Jika nomor WhatsApp sudah diisi, tombol kedua "Tanya via WhatsApp" muncul otomatis.</div>
                    </div>
                </div>
            </div>
        @endif

        @if($tab === 'kontak')
            @php $k = $s['kontak']; $so = $s['sosial']; @endphp
            <div class="row">
                <div class="col-lg-7">
                    <div class="cardx">
                        <div class="cardx-h"><h2>Alamat & kontak</h2><p class="ml-2">tampil di header, footer, dan tombol "Hubungi Kami"</p></div>
                        <div class="cardx-b">
                            <div class="form-group">
                                <label for="institution">Nama instansi</label>
                                <input type="text" id="institution" name="institution" class="form-control" value="{{ old('institution', $k['institution']) }}">
                            </div>
                            <div class="form-row">
                                <div class="col-md-6 form-group">
                                    <label for="address_line1">Alamat baris 1</label>
                                    <input type="text" id="address_line1" name="address_line1" class="form-control" value="{{ old('address_line1', $k['address_line1']) }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="address_line2">Alamat baris 2</label>
                                    <input type="text" id="address_line2" name="address_line2" class="form-control" value="{{ old('address_line2', $k['address_line2']) }}">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-md-6 form-group">
                                    <label for="whatsapp">Nomor WhatsApp admin</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fab fa-whatsapp"></i></span></div>
                                        <input type="text" id="whatsapp" name="whatsapp" class="form-control" value="{{ old('whatsapp', $k['whatsapp']) }}" placeholder="0812-3456-7890">
                                    </div>
                                    <div class="help" id="waHelp">Tombol "Hubungi Kami" membuka chat WhatsApp ke nomor ini.</div>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="email">Email prodi</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $k['email']) }}">
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-md-6 form-group">
                                    <label for="ruang_kuliah">Ruang perkuliahan</label>
                                    <input type="text" id="ruang_kuliah" name="ruang_kuliah" class="form-control" value="{{ old('ruang_kuliah', $k['ruang_kuliah']) }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="ruang_akademik">Ruang akademik prodi</label>
                                    <input type="text" id="ruang_akademik" name="ruang_akademik" class="form-control" value="{{ old('ruang_akademik', $k['ruang_akademik']) }}">
                                </div>
                            </div>
                            <div class="form-group mb-0">
                                <label for="maps_url">Tautan Google Maps</label>
                                <input type="url" id="maps_url" name="maps_url" class="form-control" value="{{ old('maps_url', $k['maps_url']) }}" placeholder="https://maps.app.goo.gl/…">
                                <div class="help">Jika diisi, alamat di header & footer bisa diklik untuk membuka peta.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="cardx">
                        <div class="cardx-h"><h2>Sosial media</h2><p class="ml-2">yang kosong disembunyikan</p></div>
                        <div class="cardx-b">
                            @foreach(['instagram' => 'fab fa-instagram', 'facebook' => 'fab fa-facebook-f', 'youtube' => 'fab fa-youtube', 'linkedin' => 'fab fa-linkedin-in', 'twitter' => 'fab fa-x-twitter fa-twitter'] as $net => $ic)
                                <div class="form-group">
                                    <label for="so_{{ $net }}" class="text-capitalize">{{ $net === 'twitter' ? 'X / Twitter' : $net }}</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text" style="width:40px;justify-content:center"><i class="{{ $ic }}"></i></span></div>
                                        <input type="url" id="so_{{ $net }}" name="sosial[{{ $net }}]" class="form-control" value="{{ old("sosial.$net", $so[$net]) }}" placeholder="https://{{ $net }}.com/…">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($tab === 'tentang')
            @php $t = $s['tentang']; @endphp
            <div class="row">
                <div class="col-lg-7">
                    <div class="cardx">
                        <div class="cardx-h"><h2>Bagian "Tentang Program" di beranda</h2></div>
                        <div class="cardx-b">
                            <div class="form-row">
                                <div class="col-md-4 form-group">
                                    <label for="subtitle">Label kecil</label>
                                    <input type="text" id="subtitle" name="subtitle" class="form-control" maxlength="100" value="{{ old('subtitle', $t['subtitle']) }}">
                                </div>
                                <div class="col-md-8 form-group">
                                    <label for="title">Judul <span class="req">*</span></label>
                                    <textarea id="title" name="title" class="form-control" rows="2" maxlength="255" required>{{ old('title', $t['title']) }}</textarea>
                                    <div class="help">Enter = pindah baris.</div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="lead">Kalimat utama <span class="counter"></span></label>
                                <textarea id="lead" name="lead" class="form-control" rows="3" maxlength="500" data-count>{{ old('lead', $t['lead']) }}</textarea>
                            </div>

                            <div class="flabel mt-4">Angka statistik</div>
                            <div class="help mb-2" style="margin-top:-2px">Pilih <b>Otomatis</b> agar angka selalu sesuai data di admin (mis. jumlah dosen).</div>
                            <div data-repeater data-max="6">
                                <div data-items>
                                    @foreach(old('stats', $t['stats']) as $st)
                                        @include('admin.settings._stat', ['st' => $st])
                                    @endforeach
                                </div>
                                <template>@include('admin.settings._stat', ['st' => ['value' => '', 'label' => '', 'auto' => '']])</template>
                                <button type="button" class="btn btn-soft btn-sm" data-rep-add><i class="fas fa-plus mr-1"></i> Tambah angka</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="cardx">
                        <div class="cardx-h"><h2>Foto</h2></div>
                        <div class="cardx-b">
                            <x-admin.upload name="image" label="Foto bagian Tentang" :current="$t['image_path']" preset="about" ratio="3:4" :max-width="900" :min-width="600"
                                recommend="potret ±760 × 1070 px" help="Jika dihapus, foto bawaan dipakai kembali." />
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($tab === 'visi_misi')
            @php $v = $s['visi_misi']; @endphp
            <div class="row">
                <div class="col-lg-5">
                    <div class="cardx">
                        <div class="cardx-h"><h2>Judul & visi</h2></div>
                        <div class="cardx-b">
                            <div class="form-group">
                                <label for="subtitle">Label kecil</label>
                                <input type="text" id="subtitle" name="subtitle" class="form-control" maxlength="100" value="{{ old('subtitle', $v['subtitle']) }}">
                            </div>
                            <div class="form-group">
                                <label for="title">Judul <span class="req">*</span></label>
                                <input type="text" id="title" name="title" class="form-control" maxlength="255" required value="{{ old('title', $v['title']) }}">
                            </div>
                            <div class="form-group">
                                <label for="title_highlight">Judul baris kedua (berwarna)</label>
                                <input type="text" id="title_highlight" name="title_highlight" class="form-control" maxlength="255" value="{{ old('title_highlight', $v['title_highlight']) }}">
                            </div>
                            <div class="form-group">
                                <label for="visi">Visi <span class="req">*</span> <span class="counter"></span></label>
                                <textarea id="visi" name="visi" class="form-control" rows="6" maxlength="2000" data-count required>{{ old('visi', $v['visi']) }}</textarea>
                            </div>
                            <div class="form-group mb-0">
                                <label for="misi_intro">Pengantar misi</label>
                                <textarea id="misi_intro" name="misi_intro" class="form-control" rows="3" maxlength="1000">{{ old('misi_intro', $v['misi_intro']) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="cardx">
                        <div class="cardx-h"><h2>Butir misi</h2><p class="ml-2">tampil sebagai kartu, 3 per baris</p></div>
                        <div class="cardx-b">
                            <div data-repeater data-max="9">
                                <div data-items>
                                    @foreach(old('misi', $v['misi']) as $m)
                                        @include('admin.settings._misi', ['m' => $m])
                                    @endforeach
                                </div>
                                <template>@include('admin.settings._misi', ['m' => ['icon' => 'flaticon-architect', 'title' => '', 'text' => '']])</template>
                                <button type="button" class="btn btn-soft btn-sm" data-rep-add><i class="fas fa-plus mr-1"></i> Tambah misi</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($tab === 'alur')
            @php $a = $s['alur']; @endphp
            <div class="row">
                <div class="col-lg-7">
                    <div class="cardx">
                        <div class="cardx-h"><h2>Judul section Alur Pendaftaran</h2></div>
                        <div class="cardx-b">
                            <div class="form-group">
                                <label for="subtitle">Label kecil</label>
                                <input type="text" id="subtitle" name="subtitle" class="form-control" maxlength="100" value="{{ old('subtitle', $a['subtitle']) }}">
                            </div>
                            <div class="form-group">
                                <label for="title">Judul <span class="req">*</span></label>
                                <input type="text" id="title" name="title" class="form-control" maxlength="255" required value="{{ old('title', $a['title']) }}">
                            </div>
                            <div class="form-group">
                                <label for="title_highlight">Judul baris kedua (berwarna)</label>
                                <input type="text" id="title_highlight" name="title_highlight" class="form-control" maxlength="255" value="{{ old('title_highlight', $a['title_highlight']) }}">
                            </div>
                            <a href="{{ route('admin.faqs.index') }}"><i class="fas fa-list-ol mr-1"></i> Atur langkah-langkahnya di menu Alur Pendaftaran</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="cardx">
                        <div class="cardx-h"><h2>Gambar</h2></div>
                        <div class="cardx-b">
                            <x-admin.upload name="image" label="Gambar di samping langkah" :current="$a['image_path']" preset="alur" :max-width="1200" help="Jika dihapus, gambar bawaan dipakai kembali." />
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($tab === 'footer')
            @php $f = $s['footer']; @endphp
            <div class="cardx" style="max-width:860px">
                <div class="cardx-h"><h2>Footer (bagian paling bawah semua halaman)</h2></div>
                <div class="cardx-b">
                    <div class="form-group">
                        <label for="about">Deskripsi singkat prodi <span class="counter"></span></label>
                        <textarea id="about" name="about" class="form-control" rows="4" maxlength="1000" data-count>{{ old('about', $f['about']) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="note">Catatan di bawah kontak</label>
                        <input type="text" id="note" name="note" class="form-control" maxlength="500" value="{{ old('note', $f['note']) }}">
                    </div>
                    <div class="form-group mb-0">
                        <label for="copyright">Nama pada hak cipta</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">&copy; {{ date('Y') }}</span></div>
                            <input type="text" id="copyright" name="copyright" class="form-control" maxlength="255" value="{{ old('copyright', $f['copyright']) }}">
                            <div class="input-group-append"><span class="input-group-text">All rights reserved.</span></div>
                        </div>
                        <div class="help">Tahun diperbarui otomatis.</div>
                    </div>
                </div>
            </div>
        @endif

        <div class="savebar">
            <span class="dirty"><i class="fas fa-circle" style="font-size:7px"></i> Ada perubahan yang belum disimpan</span>
            <span class="spacer"></span>
            <a href="{{ url('/') }}" target="_blank" class="btn btn-ghost"><i class="fas fa-eye mr-1"></i> Lihat website</a>
            <button type="submit" class="btn btn-brand"><i class="fas fa-check mr-1"></i> Simpan {{ $tabs[$tab][0] }}</button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        (function () {
            var wa = document.getElementById('whatsapp');
            if (wa) {
                var help = document.getElementById('waHelp');
                var upd = function () {
                    var n = wa.value.replace(/\D/g, '');
                    if (n.indexOf('0') === 0) n = '62' + n.slice(1);
                    help.innerHTML = n ? 'Tautan: <a href="https://wa.me/' + n + '" target="_blank" rel="noopener">wa.me/' + n + '</a> — klik untuk mengetes.' : 'Tombol "Hubungi Kami" membuka chat WhatsApp ke nomor ini.';
                };
                wa.addEventListener('input', upd); upd();
            }
            // Statistik: sembunyikan isian angka bila memilih otomatis
            function syncStat(row) {
                var sel = row.querySelector('[data-stat-auto]'); if (!sel) return;
                var val = row.querySelector('[data-stat-value]');
                val.disabled = !!sel.value;
                val.placeholder = sel.value ? 'otomatis' : 'mis. 180+';
            }
            document.querySelectorAll('[data-rep-row]').forEach(syncStat);
            document.addEventListener('change', function (e) { if (e.target.matches('[data-stat-auto]')) syncStat(e.target.closest('[data-rep-row]')); });
            document.addEventListener('rep-added', function (e) { syncStat(e.target); });
        })();
    </script>
@endpush
