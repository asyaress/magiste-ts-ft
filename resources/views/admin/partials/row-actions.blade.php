{{-- Tombol aksi baris. Param: $edit (url), $destroy (url), $label --}}
<td class="acts">
    <a href="{{ $edit }}" class="btn btn-soft btn-sm"><i class="fas fa-pen mr-1"></i>Edit</a>
    <form action="{{ $destroy }}" method="POST" class="d-inline" data-ajax data-inline data-confirm="&quot;{{ $label }}&quot; akan dihapus permanen beserta gambarnya (jika tidak dipakai di tempat lain).">
        @csrf @method('DELETE')
        <button class="btn btn-danger-soft btn-sm btn-icon" title="Hapus"><i class="fas fa-trash-alt"></i></button>
    </form>
</td>
