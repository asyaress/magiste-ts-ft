<div class="rep-row" data-rep-row>
    <div class="rep-head">
        <span class="num" data-rep-num></span>
        <div class="d-flex flex-wrap flex-fill" style="gap:8px">
            <input type="text" class="form-control form-control-sm" style="width:110px;min-height:32px" maxlength="20" data-rep-name="stats[__i__][value]" value="{{ $st['value'] ?? '' }}" placeholder="mis. 180+" data-stat-value>
            <input type="text" class="form-control form-control-sm flex-fill" style="min-width:140px;min-height:32px" maxlength="60" data-rep-name="stats[__i__][label]" value="{{ $st['label'] ?? '' }}" placeholder="Label, mis. Mahasiswa Aktif" data-rep-label>
            <select class="custom-select custom-select-sm" style="width:auto" data-rep-name="stats[__i__][auto]" data-stat-auto>
                @foreach(\App\Models\SiteSetting::AUTO_STATS as $k => $lbl)<option value="{{ $k }}" @selected(($st['auto'] ?? '') === $k)>{{ $lbl }}</option>@endforeach
            </select>
        </div>
        <div class="tools">
            <button type="button" class="btn btn-ghost btn-sm btn-icon" data-rep-up title="Naikkan"><i class="fas fa-arrow-up"></i></button>
            <button type="button" class="btn btn-ghost btn-sm btn-icon" data-rep-down title="Turunkan"><i class="fas fa-arrow-down"></i></button>
            <button type="button" class="btn btn-danger-soft btn-sm btn-icon" data-rep-remove title="Hapus"><i class="fas fa-trash-alt"></i></button>
        </div>
    </div>
</div>
