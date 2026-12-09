@extends('layouts.admin')
@php $exists = $slide->exists; @endphp
@section('title', $exists ? 'Edit Slide' : 'Tambah Slide')
@section('crumbs')
    <span class="mx-1">/</span><a href="{{ route('admin.hero-slides.index') }}">Slider Beranda</a>
    <span class="mx-1">/</span><b>{{ $exists ? 'Edit slide' : 'Tambah baru' }}</b>
@endsection

@section('content')
    <form action="{{ $exists ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store') }}" method="POST" enctype="multipart/form-data" data-ajax data-track>
        @csrf
        @if($exists) @method('PUT') @endif

        <div class="page-head">
            <div>
                <h1>{{ $exists ? 'Edit slide' : 'Tambah slide' }}</h1>
                <p>Pratinjau di kanan berubah langsung saat Anda mengetik.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="cardx">
                    <div class="cardx-h"><h2>Teks</h2></div>
                    <div class="cardx-b">
                        <div class="form-group">
                            <label for="sub_title">Teks kecil di atas judul</label>
                            <input type="text" id="sub_title" name="sub_title" class="form-control" maxlength="255" value="{{ old('sub_title', $slide->sub_title) }}" placeholder="opsional, mis. S2 Teknik Sipil UNMUL" data-pv="sub">
                        </div>
                        <div class="form-group">
                            <label for="title">Judul besar <span class="req">*</span> <span class="counter"></span></label>
                            <textarea id="title" name="title" class="form-control" rows="2" maxlength="255" data-count required data-pv="title" placeholder="Tekan Enter untuk pindah baris">{{ old('title', $slide->title) }}</textarea>
                            <div class="help">Judul pendek lebih mudah dibaca — idealnya maksimal ±60 karakter.</div>
                        </div>
                        <div class="form-group">
                            <label for="text">Deskripsi <span class="counter"></span></label>
                            <textarea id="text" name="text" class="form-control" rows="3" maxlength="600" data-count data-pv="text">{{ old('text', $slide->text) }}</textarea>
                        </div>
                        @foreach([1 => 'Tombol utama (oranye)', 2 => 'Tombol kedua (gelap)'] as $n => $lbl)
                            <div class="form-row">
                                <div class="col-sm-5 form-group">
                                    <label for="btn{{ $n }}_text">{{ $lbl }}</label>
                                    <input type="text" id="btn{{ $n }}_text" name="btn{{ $n }}_text" class="form-control" maxlength="60" value="{{ old("btn{$n}_text", $slide->{"btn{$n}_text"}) }}" placeholder="Teks tombol" data-pv="btn{{ $n }}">
                                </div>
                                <div class="col-sm-7 form-group">
                                    <label for="btn{{ $n }}_url">Tujuan</label>
                                    <input type="text" id="btn{{ $n }}_url" name="btn{{ $n }}_url" class="form-control" maxlength="2048" value="{{ old("btn{$n}_url", $slide->{"btn{$n}_url"}) }}" placeholder="https://… atau /kurikulum atau #bagian" list="linkSuggest">
                                </div>
                            </div>
                        @endforeach
                        <div class="help mb-3">Tautan ke situs lain otomatis dibuka di tab baru. Kosongkan teks &amp; tujuan untuk menyembunyikan tombol.</div>
                        @include('admin.partials.status', ['name' => 'is_active', 'value' => $slide->is_active])
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cardx">
                    <div class="cardx-h"><h2>Gambar latar</h2></div>
                    <div class="cardx-b">
                        <x-admin.upload name="image" label="Gambar latar" :current="$slide->image_path" :required="!$exists" preset="hero"
                            ratio="16:9" :max-width="1920" :min-width="1600" :quality="78" recommend="1920 × 1080 px (16:9), objek utama di tengah" />
                    </div>
                </div>
                <div class="cardx">
                    <div class="cardx-h"><h2>Pratinjau</h2><p class="ml-2">perkiraan tampilan</p></div>
                    <div class="cardx-b">
                        <div id="heroPv" style="position:relative;aspect-ratio:16/9;border-radius:10px;overflow:hidden;background:#1c2434 center/cover no-repeat;color:#fff;padding:7% 6%;display:flex;flex-direction:column;justify-content:center">
                            <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,.65),rgba(0,0,0,.15))"></div>
                            <div style="position:relative">
                                <div data-pv-out="sub" style="font-size:11px;font-weight:700;color:#ffb38a;text-transform:uppercase;letter-spacing:.08em"></div>
                                <div data-pv-out="title" style="font-size:clamp(16px,3vw,26px);font-weight:800;line-height:1.15;margin:4px 0 8px;white-space:pre-line"></div>
                                <div data-pv-out="text" style="font-size:11.5px;opacity:.9;max-width:85%"></div>
                                <div style="margin-top:10px;display:flex;gap:6px">
                                    <span data-pv-out="btn1" style="background:var(--brand);font-size:10px;font-weight:700;padding:5px 10px;text-transform:uppercase"></span>
                                    <span data-pv-out="btn2" style="background:#101828;font-size:10px;font-weight:700;padding:5px 10px;text-transform:uppercase"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.partials.savebar', ['back' => route('admin.hero-slides.index'), 'exists' => $exists])
    </form>
    <datalist id="linkSuggest">
        <option value="https://pmb.unmul.ac.id/"><option value="#alur-pendaftaran-s2-sipil"><option value="#visi-misi"><option value="#tentang-program">
        @foreach(\App\Models\Page::ROUTES as $slug => $r)<option value="{{ parse_url(route($r), PHP_URL_PATH) }}">@endforeach
    </datalist>
@endsection

@push('scripts')
    <script>
        (function () {
            var pv = document.getElementById('heroPv');
            function upd() {
                document.querySelectorAll('[data-pv]').forEach(function (el) {
                    var out = pv.querySelector('[data-pv-out="' + el.dataset.pv + '"]');
                    out.textContent = el.value;
                    out.style.display = el.value ? '' : 'none';
                });
                var img = document.querySelector('.up[data-name=image] .up-preview img');
                if (img && img.src && document.querySelector('.up[data-name=image]').classList.contains('has-file')) pv.style.backgroundImage = 'url("' + img.src + '")';
            }
            document.addEventListener('input', upd);
            var img = document.querySelector('.up[data-name=image] .up-preview img');
            if (img) new MutationObserver(upd).observe(img, { attributes: true, attributeFilter: ['src'] });
            setTimeout(upd, 50);
        })();
    </script>
@endpush
