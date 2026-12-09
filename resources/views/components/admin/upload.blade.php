@props([
    'name',                    // nama field file, mis. "image"
    'label' => 'Gambar',
    'current' => null,         // path tersimpan, mis. "storage/gallery/items/x.webp"
    'required' => false,
    'preset' => null,          // kunci untuk mengingat pengaturan per jenis gambar
    'ratio' => 'free',         // rasio default: free | 1:1 | 4:3 | 3:2 | 16:9 | 3:4 | 2:3
    'maxWidth' => 1600,        // lebar maksimal default (px)
    'minWidth' => 0,           // rekomendasi lebar minimal (px) untuk peringatan
    'quality' => 82,
    'format' => 'webp',
    'recommend' => null,       // teks rekomendasi, mis. "1200 × 800 px (3:2)"
    'help' => null,
    'maxMb' => 10,
])
@php
    $currentUrl = $current ? (\Illuminate\Support\Str::startsWith($current, ['http://', 'https://', '/']) ? $current : asset($current)) : null;
    $uid = 'up_' . $name . '_' . substr(md5(uniqid('', true)), 0, 6);
@endphp
<div class="up" data-upload data-name="{{ $name }}" data-preset="{{ $preset ?: $name }}" data-max-mb="{{ $maxMb }}"
    data-min-width="{{ $minWidth }}" @if($current) data-current="{{ $current }}" data-current-url="{{ $currentUrl }}" @endif
    @if($required) data-required="1" @endif>
    <div class="flabel">
        {{ $label }} @if($required)<span class="req">*</span>@endif
    </div>

    <div class="up-drop" tabindex="0" role="button" aria-label="Pilih atau tarik gambar {{ $label }}">
        <div class="up-empty">
            <div class="ico"><i class="fas fa-cloud-upload-alt"></i></div>
            <b>Tarik &amp; lepas gambar di sini</b>
            <small>atau klik untuk memilih · bisa juga tempel (Ctrl+V)</small>
            <div class="btns">
                <button type="button" class="btn btn-soft btn-sm" data-act="pick"><i class="fas fa-folder-open mr-1"></i> Pilih file</button>
                <button type="button" class="btn btn-soft btn-sm" data-act="library"><i class="fas fa-photo-video mr-1"></i> Media Library</button>
            </div>
        </div>
        <div class="up-preview">
            <img alt="Pratinjau {{ $label }}">
            <span class="up-tag"></span>
        </div>
        <div class="up-busy"><span><i class="fas fa-spinner fa-spin mr-1"></i> Mengoptimasi gambar…</span></div>
    </div>

    <input type="file" name="{{ $name }}" id="{{ $uid }}" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml" hidden>
    <input type="hidden" name="{{ $name }}_library" data-lib>
    <input type="hidden" name="{{ $name }}_remove" data-remove>

    <div class="up-bar">
        <button type="button" class="btn btn-soft btn-sm" data-act="pick"><i class="fas fa-exchange-alt mr-1"></i>Ganti</button>
        <button type="button" class="btn btn-soft btn-sm" data-act="library"><i class="fas fa-photo-video mr-1"></i>Library</button>
        <button type="button" class="btn btn-soft btn-sm" data-act="settings"><i class="fas fa-sliders-h mr-1"></i>Pengaturan</button>
        <button type="button" class="btn btn-danger-soft btn-sm ml-auto" data-act="remove"><i class="fas fa-trash-alt mr-1"></i>Hapus</button>
    </div>

    <div class="up-err"></div>
    <div class="up-warn"></div>
    <div class="up-details"></div>

    <div class="up-settings">
        <div class="d-flex align-items-center mb-2">
            <b style="font-size:13px">Pengaturan upload</b>
            <small class="text-muted ml-2">disimpan otomatis untuk upload berikutnya</small>
        </div>
        <div class="row">
            <div class="col-sm-6 form-group">
                <label>Nama file (SEO)</label>
                <input type="text" class="form-control" name="{{ $name }}_filename" maxlength="120" placeholder="otomatis dari nama file" data-no-dirty>
            </div>
            <div class="col-sm-6 form-group">
                <label>Lebar maksimal</label>
                <select class="custom-select" data-set="maxWidth">
                    @foreach([0 => 'Asli (tidak diubah)', 2560 => '2560 px (layar besar)', 1920 => '1920 px (Full HD / banner)', 1600 => '1600 px (disarankan)', 1200 => '1200 px (konten)', 800 => '800 px (kartu/thumbnail)', 600 => '600 px (foto profil)', 400 => '400 px (ikon/kecil)'] as $w => $t)
                        <option value="{{ $w }}" @selected($w == $maxWidth)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 form-group">
                <label>Format hasil</label>
                <select class="custom-select" data-set="format">
                    <option value="webp" @selected($format === 'webp')>WebP — paling ringan (disarankan)</option>
                    <option value="jpeg" @selected($format === 'jpeg')>JPG — kompatibel luas</option>
                    <option value="png" @selected($format === 'png')>PNG — transparan / grafis</option>
                    <option value="original" @selected($format === 'original')>Sama seperti file asli</option>
                </select>
            </div>
            <div class="col-sm-6 form-group">
                <label>Kualitas: <span class="range-val ml-1" data-out="quality">{{ $quality }}</span>%</label>
                <input type="range" class="custom-range" min="40" max="100" step="1" value="{{ $quality }}" data-set="quality">
            </div>
            <div class="col-sm-6 form-group">
                <label>Potong ke rasio</label>
                <select class="custom-select" data-set="ratio">
                    @foreach(['free' => 'Bebas (tidak dipotong)', '1:1' => '1:1 — persegi', '4:3' => '4:3 — standar', '3:2' => '3:2 — foto', '16:9' => '16:9 — lebar/banner', '3:4' => '3:4 — potret', '2:3' => '2:3 — potret tinggi'] as $v => $t)
                        <option value="{{ $v }}" @selected($v === $ratio)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 form-group">
                <label>Posisi potongan</label>
                <select class="custom-select" data-set="pos">
                    <option value="center">Tengah</option>
                    <option value="start">Atas / kiri</option>
                    <option value="end">Bawah / kanan</option>
                </select>
            </div>
        </div>
        <label class="switch mb-0">
            <input type="checkbox" data-set="optimize" checked>
            <span class="track"></span>
            <span class="txt">Optimasi otomatis sebelum upload (matikan untuk upload file asli)</span>
        </label>
    </div>

    @if($recommend || $help)
        <div class="up-hint">
            @if($recommend)<i class="fas fa-lightbulb mr-1"></i> Rekomendasi: <b>{{ $recommend }}</b>.@endif
            {{ $help }}
        </div>
    @endif
</div>
