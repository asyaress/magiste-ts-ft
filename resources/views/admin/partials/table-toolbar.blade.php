{{-- Toolbar tabel. Param: $placeholder, $sections (collection|null), $sectionKey, $statusLabels [on, off] --}}
<div class="toolbar">
    <div class="search">
        <i class="fas fa-search"></i>
        <input type="search" class="form-control" placeholder="{{ $placeholder ?? 'Cari…' }}" data-search>
    </div>
    @if(!empty($sections) && $sections->count() > 1)
        <select class="custom-select" data-filter="section">
            <option value="">Semua section</option>
            @foreach($sections as $s)<option value="{{ $s->id }}">{{ $s->title }}</option>@endforeach
        </select>
    @endif
    <select class="custom-select" data-filter="status">
        <option value="">Semua status</option>
        <option value="1">{{ $statusLabels[0] ?? 'Tampil' }}</option>
        <option value="0">{{ $statusLabels[1] ?? 'Disembunyikan' }}</option>
    </select>
    <span class="meta"><span data-count-rows></span>@if(!empty($reorder)) · <i class="fas fa-grip-vertical mx-1"></i>seret untuk mengurutkan @endif</span>
</div>
