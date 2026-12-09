@extends('layouts.admin')

@section('title', 'Section Berita')
@section('content')
    <div class="page-head">
        <div>
            <h1>Section Berita</h1>
            <p>Judul, subjudul, dan tombol "lihat semua" pada blok Berita di halaman depan.</p>
        </div>
        <div class="actions">
            <button class="btn btn-brand" data-toggle="modal" data-target="#modalTambahSection"><i class="fas fa-plus mr-1"></i> Tambah section</button>
        </div>
    </div>

                <div class="cardx">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="tbl">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width:60px;">#</th>
                                        <th>Slug</th>
                                        <th>Title & Subtitle</th>
                                        <th>Tombol</th>
                                        <th>Sort</th>
                                        <th>Status</th>
                                        <th style="width:180px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($sections as $i => $sec)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td><code>{{ $sec->slug }}</code></td>
                                            <td>
                                                <div class="font-weight-bold">{{ $sec->title }}</div>
                                                <small class="text-muted">{{ $sec->subtitle }}</small>
                                            </td>
                                            <td>
                                                @if($sec->button_text)
                                                    <div>{{ $sec->button_text }}</div>
                                                    <small class="text-muted">{{ $sec->button_url }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>{{ $sec->sort_order }}</td>
                                            <td>
                                                @if($sec->is_active)
                                                    <span class="badge badge-success">Aktif</span>
                                                @else
                                                    <span class="badge badge-secondary">Nonaktif</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-soft btn-sm" data-toggle="modal"
                                                    data-target="#modalEditSection{{ $sec->id }}">Edit</button>
                                                <form action="{{ route('admin.blog-sections.destroy', $sec) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('Hapus section ini?')">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-danger-soft btn-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>

                                        {{-- Modal Edit --}}
                                        <div class="modal fade" id="modalEditSection{{ $sec->id }}" tabindex="-1" role="dialog"
                                            aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <form action="{{ route('admin.blog-sections.update', $sec) }}" method="POST"
                                                    class="modal-content">
                                                    @csrf @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Section</h5>
                                                        <button type="button" class="close"
                                                            data-dismiss="modal"><span>&times;</span></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label>Slug</label>
                                                            <input type="text" name="slug" class="form-control"
                                                                value="{{ old('slug', $sec->slug) }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Title</label>
                                                            <input type="text" name="title" class="form-control"
                                                                value="{{ old('title', $sec->title) }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Subtitle</label>
                                                            <input type="text" name="subtitle" class="form-control"
                                                                value="{{ old('subtitle', $sec->subtitle) }}">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Button Text</label>
                                                            <input type="text" name="button_text" class="form-control"
                                                                value="{{ old('button_text', $sec->button_text) }}">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Button URL</label>
                                                            <input type="url" name="button_url" class="form-control"
                                                                value="{{ old('button_url', $sec->button_url) }}">
                                                        </div>
                                                        <div class="form-row">
                                                            <div class="form-group col-md-6">
                                                                <label>Sort Order</label>
                                                                <input type="number" name="sort_order" class="form-control"
                                                                    min="0" value="{{ old('sort_order', $sec->sort_order) }}">
                                                            </div>
                                                            <div class="form-group col-md-6">
                                                                <label>Status</label>
                                                                <select name="is_active" class="form-control" required>
                                                                    <option value="1" {{ old('is_active', $sec->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Aktif</option>
                                                                    <option value="0" {{ old('is_active', $sec->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Nonaktif</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button class="btn btn-brand" type="submit">Simpan</button>
                                                        <button class="btn btn-soft" type="button"
                                                            data-dismiss="modal">Tutup</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">Belum ada section.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

    {{-- Modal Tambah Section --}}
    <div class="modal fade" id="modalTambahSection" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form action="{{ route('admin.blog-sections.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Section</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group"><label>Slug</label><input type="text" name="slug" class="form-control" required
                            placeholder="blog-latest"></div>
                    <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control"
                            required value="Letest News"></div>
                    <div class="form-group"><label>Subtitle</label><input type="text" name="subtitle" class="form-control"
                            value="The standard chunk of used since the is reproduced below for those."></div>
                    <div class="form-group"><label>Button Text</label><input type="text" name="button_text"
                            class="form-control" value="View All Blog"></div>
                    <div class="form-group"><label>Button URL</label><input type="url" name="button_url"
                            class="form-control" placeholder="https://... atau /blog"></div>
                    <div class="form-row">
                        <div class="form-group col-md-6"><label>Sort Order</label><input type="number" name="sort_order"
                                class="form-control" min="0" value="0"></div>
                        <div class="form-group col-md-6">
                            <label>Status</label>
                            <select name="is_active" class="form-control" required>
                                <option value="1" selected>Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-brand" type="submit">Simpan</button>
                    <button class="btn btn-soft" type="button" data-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        @if ($errors->any())
            $('#modalTambahSection').modal('show');
        @endif
    </script>
@endpush
