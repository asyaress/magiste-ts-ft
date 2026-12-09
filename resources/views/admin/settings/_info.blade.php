@php $icons = ['fa-certificate' => 'Sertifikat', 'fa-book' => 'Buku', 'fa-calendar' => 'Kalender', 'fa-laptop' => 'Laptop', 'fa-graduation-cap' => 'Toga', 'fa-clock-o' => 'Jam', 'fa-map-marker' => 'Lokasi', 'fa-users' => 'Orang', 'fa-trophy' => 'Piala', 'fa-money' => 'Biaya', 'fa-building' => 'Gedung', 'fa-check-circle' => 'Centang']; @endphp
<div class="rep-row" data-rep-row>
    <div class="rep-head">
        <span class="num" data-rep-num></span>
        <span class="ttl">Info</span>
        <div class="tools">
            <button type="button" class="btn btn-ghost btn-sm btn-icon" data-rep-up title="Naikkan"><i class="fas fa-arrow-up"></i></button>
            <button type="button" class="btn btn-ghost btn-sm btn-icon" data-rep-down title="Turunkan"><i class="fas fa-arrow-down"></i></button>
            <button type="button" class="btn btn-danger-soft btn-sm btn-icon" data-rep-remove title="Hapus"><i class="fas fa-trash-alt"></i></button>
        </div>
    </div>
    <div class="rep-body">
        <div class="form-row">
            <div class="col-md-4 form-group">
                <label>Teks utama <span class="req">*</span></label>
                <input type="text" class="form-control" maxlength="40" data-rep-name="info[__i__][value]" value="{{ $it['value'] ?? '' }}" data-rep-label placeholder="mis. 54 SKS">
            </div>
            <div class="col-md-5 form-group">
                <label>Keterangan</label>
                <input type="text" class="form-control" maxlength="80" data-rep-name="info[__i__][label]" value="{{ $it['label'] ?? '' }}" placeholder="mis. Total beban studi">
            </div>
            <div class="col-md-3 form-group">
                <label>Ikon</label>
                <select class="custom-select" data-rep-name="info[__i__][icon]">
                    @foreach($icons as $k => $l)<option value="{{ $k }}" @selected(($it['icon'] ?? '') === $k)>{{ $l }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="form-group mb-0">
            <label>Tautan (opsional)</label>
            <input type="text" class="form-control" maxlength="2048" data-rep-name="info[__i__][url]" value="{{ $it['url'] ?? '' }}" list="linkSuggestSet" placeholder="/kurikulum atau https://…">
        </div>
    </div>
</div>
