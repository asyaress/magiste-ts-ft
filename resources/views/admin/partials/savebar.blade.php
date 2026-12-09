{{-- Bar simpan yang menempel di bawah layar. Param: $back (url), $exists (bool) --}}
<div class="savebar">
    <a href="{{ $back }}" class="btn btn-ghost"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
    <span class="dirty"><i class="fas fa-circle" style="font-size:7px"></i> Ada perubahan yang belum disimpan</span>
    <span class="spacer"></span>
    <span class="text-muted hide-sm" style="font-size:12.5px"><span class="kbd">Ctrl</span> + <span class="kbd">S</span> untuk simpan</span>
    @if($exists)
        <button type="submit" name="_after" value="stay" class="btn btn-soft">Simpan &amp; tetap di sini</button>
    @else
        <button type="submit" name="_after" value="new" class="btn btn-soft">Simpan &amp; tambah lagi</button>
    @endif
    <button type="submit" name="_after" value="index" class="btn btn-brand"><i class="fas fa-check mr-1"></i> Simpan</button>
</div>
