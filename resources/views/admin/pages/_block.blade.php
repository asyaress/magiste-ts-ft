{{-- Satu blok isi halaman. $b = PageBlock|null (null = template baris baru) --}}
@php
    $type = $b->type ?? 'pdf';
    $src = $b ? $b->src : null;
@endphp
<div class="rep-row" data-rep-row>
    <div class="rep-head">
        <span class="num" data-rep-num></span>
        <select class="custom-select custom-select-sm" style="width:auto" data-rep-name="blocks[__i__][type]" data-block-type>
            @foreach($types as $k => $t)<option value="{{ $k }}" @selected($k === $type)>{{ $t }}</option>@endforeach
        </select>
        <div class="tools">
            <button type="button" class="btn btn-ghost btn-sm btn-icon" data-rep-up title="Naikkan"><i class="fas fa-arrow-up"></i></button>
            <button type="button" class="btn btn-ghost btn-sm btn-icon" data-rep-down title="Turunkan"><i class="fas fa-arrow-down"></i></button>
            <button type="button" class="btn btn-danger-soft btn-sm btn-icon" data-rep-remove title="Hapus blok"><i class="fas fa-trash-alt"></i></button>
        </div>
    </div>
    <div class="rep-body">
        <div class="form-row" data-only="data">
            <div class="col-md-5 form-group">
                <label>Jenis data</label>
                <select class="custom-select" data-rep-name="blocks[__i__][source]">
                    @foreach(\App\Models\Publication::TYPES as $k => $t)<option value="{{ $k }}" @selected(($b->source ?? '') === $k)>{{ $t['label'] }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-7 form-group">
                <label>Judul tabel</label>
                <input type="text" class="form-control" maxlength="255" data-rep-name="blocks[__i__][title]" data-rep-label value="{{ $b->title ?? '' }}" placeholder="kosongkan = nama jenis data">
            </div>
            <div class="col-12 help" style="margin-top:-6px">Tabel berisi data dari menu <a href="{{ route('admin.publications.index') }}" target="_blank">Kinerja &amp; Publikasi</a>, lengkap dengan angka ringkasan, pencarian, dan filter tahun.</div>
        </div>
        <div class="form-row" data-only="pdf,embed,image,text">
            <div class="col-md-6 form-group">
                <label>Judul blok</label>
                <input type="text" class="form-control" maxlength="255" data-rep-name="blocks[__i__][title]" data-rep-label value="{{ $b->title ?? '' }}" placeholder="mis. SK Kurikulum">
            </div>
            <div class="col-md-6 form-group">
                <label>Keterangan singkat</label>
                <input type="text" class="form-control" maxlength="255" data-rep-name="blocks[__i__][subtitle]" value="{{ $b->subtitle ?? '' }}" placeholder="opsional">
            </div>
        </div>

        {{-- File (PDF / gambar) --}}
        <div data-only="pdf,image">
            <input type="hidden" data-rep-name="blocks[__i__][path]" value="{{ $b->file_path ?? '' }}" data-block-path>
            <div class="form-group">
                <label><span data-only="pdf">File PDF</span><span data-only="image">File gambar</span></label>
                <div class="d-flex flex-wrap align-items-center" style="gap:8px">
                    <input type="file" class="form-control-file" style="max-width:280px" data-rep-name="blocks[__i__][file]" accept="application/pdf,image/*" data-block-file>
                    <button type="button" class="btn btn-soft btn-sm" data-only="image" data-block-library><i class="fas fa-photo-video mr-1"></i> Media Library</button>
                </div>
                <div class="help" data-block-current>
                    @if($b && $b->file_path)
                        File saat ini: <a href="{{ $src }}" target="_blank" rel="noopener">{{ basename($b->file_path) }}</a> — pilih file baru untuk mengganti.
                    @else
                        <span data-only="pdf">PDF maks. 30 MB. Akan tampil sebagai pratinjau + tombol unduh.</span><span data-only="image">Gambar tampil selebar konten (cocok untuk bagan/jadwal).</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- URL --}}
        <div class="form-group" data-only="pdf,image,embed">
            <label><span data-only="embed">URL embed <span class="req">*</span></span><span data-only="pdf,image">…atau URL file (jika tidak upload)</span></label>
            <input type="text" class="form-control" maxlength="2048" data-rep-name="blocks[__i__][url]" value="{{ $b->url ?? '' }}" placeholder="https://…">
            <div class="help" data-only="embed">Google Sheets: <em>File → Bagikan → Publikasikan ke web</em>, salin tautannya. Mendukung juga Google Drive, Google Maps, dan YouTube.</div>
        </div>

        <div class="form-row">
            <div class="col-md-8 form-group" data-only="pdf,image,embed">
                <label><span data-only="image">Teks alternatif (alt)</span><span data-only="pdf,embed">Catatan di bawah blok</span></label>
                <input type="text" class="form-control" maxlength="1000" data-rep-name="blocks[__i__][body]" value="{{ ($b && $b->type !== 'text') ? $b->body : '' }}" placeholder="opsional">
            </div>
            <div class="col-md-4 form-group" data-only="pdf,embed">
                <label>Tinggi tampilan</label>
                <div class="input-group">
                    <input type="number" class="form-control" min="150" max="3000" step="50" data-rep-name="blocks[__i__][height]" value="{{ $b->height ?? '' }}" placeholder="{{ $type === 'embed' ? 800 : 600 }}">
                    <div class="input-group-append"><span class="input-group-text">px</span></div>
                </div>
            </div>
        </div>

        <div class="form-group" data-only="text">
            <label>Isi teks</label>
            <div data-rte><textarea data-rep-name="blocks[__i__][body]" rows="6" placeholder="Tulis paragraf, daftar, atau tautan…">{{ ($b && $b->type === 'text') ? $b->body : '' }}</textarea></div>
        </div>
    </div>
</div>
