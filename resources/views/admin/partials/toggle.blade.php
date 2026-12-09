{{-- Saklar status cepat. Param: $module, $id, $active, $on, $off --}}
<label class="switch">
    <input type="checkbox" data-toggle-url="{{ route('admin.content.toggle', [$module, $id]) }}" data-on="{{ $on ?? 'Tampil' }}" data-off="{{ $off ?? 'Disembunyikan' }}" @checked($active)>
    <span class="track"></span>
    <span class="txt">{{ $active ? ($on ?? 'Tampil') : ($off ?? 'Disembunyikan') }}</span>
</label>
