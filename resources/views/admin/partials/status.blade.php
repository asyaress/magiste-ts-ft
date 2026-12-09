{{-- Pilihan status tayang. Param: $name, $value (bool), $on, $off --}}
@php $v = (string) old($name, $value ? '1' : '0'); $id = $name . '_' . substr(md5(uniqid()), 0, 5); @endphp
<div class="form-group">
    <div class="flabel">Status</div>
    <div class="seg">
        <input type="radio" name="{{ $name }}" id="{{ $id }}_1" value="1" @checked($v === '1')>
        <label for="{{ $id }}_1"><i class="fas fa-eye mr-1"></i>{{ $on ?? 'Tampil' }}</label>
        <input type="radio" name="{{ $name }}" id="{{ $id }}_0" value="0" @checked($v === '0')>
        <label for="{{ $id }}_0"><i class="fas fa-eye-slash mr-1"></i>{{ $off ?? 'Sembunyikan' }}</label>
    </div>
</div>
