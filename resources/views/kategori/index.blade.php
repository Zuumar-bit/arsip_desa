@extends('layouts.app')

@section('title', 'Kategori Surat')

@section('content')
<div class="page-header-row">
    <div class="page-header" style="margin-bottom:0">
        <h2>Kategori Surat</h2>
        <p>Kelola kategori untuk pengklasifikasian surat masuk dan keluar.</p>
    </div>
    <button class="btn btn-primary" onclick="toggleModal('addKategoriModal')">+ Tambah Kategori</button>
</div>

<div class="panel" style="margin-top:16px;">
    <div class="panel-header">
        <h3>🗂 Daftar Kategori</h3>
        <span style="font-size:12px;color:var(--gray-500);">Total: {{ $kategoris->total() }}</span>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Surat Masuk</th>
                    <th>Surat Keluar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $k)
                <tr>
                    <td style="color:var(--gray-400);font-weight:600;">{{ $k->id }}</td>
                    <td>
                        <span class="badge badge-primary">{{ $k->nama }}</span>
                    </td>
                    <td style="font-weight:700;color:var(--primary);">{{ $k->surat_masuks_count }}</td>
                    <td style="font-weight:700;color:var(--success);">{{ $k->surat_keluars_count }}</td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <button onclick="editKategori({{ $k->id }}, '{{ $k->nama }}')" class="btn btn-icon btn-white" title="Edit">✏</button>
                            <form method="POST" action="{{ route('kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini? Semua surat terkait akan terpengaruh.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-icon btn-danger" title="Hapus">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5">
                    <div class="empty-state">
                        <div class="empty-icon">🗂</div>
                        <h3>Belum ada kategori</h3>
                        <p>Tambahkan kategori untuk mengklasifikasikan surat.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">
        @if($kategoris->onFirstPage())<span class="page-link disabled">‹</span>@else<a href="{{ $kategoris->previousPageUrl() }}" class="page-link">‹</a>@endif
        @for($i=1;$i<=$kategoris->lastPage();$i++)<a href="{{ $kategoris->url($i) }}" class="page-link {{ $kategoris->currentPage()==$i?'active':'' }}">{{ $i }}</a>@endfor
        @if($kategoris->hasMorePages())<a href="{{ $kategoris->nextPageUrl() }}" class="page-link">›</a>@else<span class="page-link disabled">›</span>@endif
    </div>
</div>
@endsection

@push('modals')
{{-- MODAL TAMBAH --}}
<div class="modal-overlay" id="addKategoriModal">
    <div class="modal">
        <div class="modal-header">
            <h3>+ Tambah Kategori</h3>
            <button class="modal-close" onclick="toggleModal('addKategoriModal')">✕</button>
        </div>
        <form method="POST" action="{{ route('kategori.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Kategori *</label>
                    <input type="text" name="nama" class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}" placeholder="Contoh: Resmi, Undangan, Bisnis..." required autofocus>
                    @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" onclick="toggleModal('addKategoriModal')">Batal</button>
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal-overlay" id="editKategoriModal">
    <div class="modal">
        <div class="modal-header">
            <h3>✏ Edit Kategori</h3>
            <button class="modal-close" onclick="toggleModal('editKategoriModal')">✕</button>
        </div>
        <form method="POST" id="editKategoriForm">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Kategori *</label>
                    <input type="text" name="nama" id="editNamaInput" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" onclick="toggleModal('editKategoriModal')">Batal</button>
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
function toggleModal(id) {
    const m = document.getElementById(id);
    m.classList.toggle('open');
}
function editKategori(id, nama) {
    document.getElementById('editNamaInput').value = nama;
    document.getElementById('editKategoriForm').action = '/kategori/' + id;
    toggleModal('editKategoriModal');
}
@if($errors->any())
document.getElementById('addKategoriModal').classList.add('open');
@endif
</script>
@endpush
