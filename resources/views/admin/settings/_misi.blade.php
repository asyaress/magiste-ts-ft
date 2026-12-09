<div class="rep-row" data-rep-row>
    <div class="rep-head">
        <span class="num" data-rep-num></span>
        <span class="ttl">Misi</span>
        <div class="tools">
            <button type="button" class="btn btn-ghost btn-sm btn-icon" data-rep-up title="Naikkan"><i class="fas fa-arrow-up"></i></button>
            <button type="button" class="btn btn-ghost btn-sm btn-icon" data-rep-down title="Turunkan"><i class="fas fa-arrow-down"></i></button>
            <button type="button" class="btn btn-danger-soft btn-sm btn-icon" data-rep-remove title="Hapus"><i class="fas fa-trash-alt"></i></button>
        </div>
    </div>
    <div class="rep-body">
        <div class="form-row">
            <div class="col-md-8 form-group">
                <label>Judul <span class="req">*</span></label>
                <input type="text" class="form-control" maxlength="120" data-rep-name="misi[__i__][title]" value="{{ $m['title'] ?? '' }}" data-rep-label>
            </div>
            <div class="col-md-4 form-group">
                <label>Ikon</label>
                <select class="custom-select" data-rep-name="misi[__i__][icon]">
                    @php $icons = ['flaticon-architect' => 'Arsitek', 'flaticon-chemical' => 'Riset / lab', 'flaticon-garage-owner' => 'Kemitraan', 'flaticon-manufacture' => 'Industri', 'flaticon-worker' => 'Pekerja', 'flaticon-crane' => 'Konstruksi']; @endphp
                    @foreach($icons as $k => $lbl)<option value="{{ $k }}" @selected(($m['icon'] ?? '') === $k)>{{ $lbl }}</option>@endforeach
                    @if(!empty($m['icon']) && !isset($icons[$m['icon']]))<option value="{{ $m['icon'] }}" selected>{{ $m['icon'] }}</option>@endif
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Penjelasan</label>
            <textarea class="form-control" rows="2" maxlength="600" data-rep-name="misi[__i__][text]">{{ $m['text'] ?? '' }}</textarea>
        </div>
    </div>
</div>
