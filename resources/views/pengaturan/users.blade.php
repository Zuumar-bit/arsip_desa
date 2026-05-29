@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="page-header-row">
    <div class="page-header" style="margin-bottom:0">
        <h2>Manajemen Pengguna</h2>
        <p>Kelola akun pengguna yang memiliki akses ke sistem.</p>
    </div>
    <button class="btn btn-primary" onclick="toggleModal('addUserModal')">+ Tambah Pengguna</button>
</div>

<div class="panel" style="margin-top:16px;">
    <div class="panel-header">
        <h3>👥 Daftar Pengguna</h3>
        <span style="font-size:12px;color:var(--gray-500);">Total: {{ $users->total() }}</span>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Email</th>
                    <th>Role / Jabatan</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div class="topbar-avatar" style="width:36px;height:36px;font-size:14px;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div style="font-weight:700;">{{ $user->name }}</div>
                        </div>
                    </td>
                    <td style="color:var(--gray-600);">{{ $user->email }}</td>
                    <td><span class="badge badge-primary">{{ $user->role }}</span></td>
                    <td style="color:var(--gray-500);font-size:12px;">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <button onclick="editUser({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->email }}', '{{ $user->role }}')" class="btn btn-icon btn-white" title="Edit">✏</button>
                            @if(auth()->id() !== $user->id)
                            <form method="POST" action="{{ route('pengaturan.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-icon btn-danger" title="Hapus">🗑</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5">
                    <div class="empty-state">
                        <div class="empty-icon">👥</div>
                        <h3>Belum ada pengguna</h3>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">
        @if($users->onFirstPage())<span class="page-link disabled">‹</span>@else<a href="{{ $users->previousPageUrl() }}" class="page-link">‹</a>@endif
        @for($i=1;$i<=$users->lastPage();$i++)<a href="{{ $users->url($i) }}" class="page-link {{ $users->currentPage()==$i?'active':'' }}">{{ $i }}</a>@endfor
        @if($users->hasMorePages())<a href="{{ $users->nextPageUrl() }}" class="page-link">›</a>@else<span class="page-link disabled">›</span>@endif
    </div>
</div>
@endsection

@push('modals')
{{-- MODAL TAMBAH --}}
<div class="modal-overlay" id="addUserModal">
    <div class="modal">
        <div class="modal-header">
            <h3>+ Tambah Pengguna</h3>
            <button class="modal-close" onclick="toggleModal('addUserModal')">✕</button>
        </div>
        <form method="POST" action="{{ route('pengaturan.users.store') }}">
            @csrf
            <div class="modal-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="form-group" style="grid-column:span 2;">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group" style="grid-column:span 2;">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group" style="grid-column:span 2;">
                        <label class="form-label">Role / Jabatan *</label>
                        <select name="role" class="form-control form-select" required>
                            @foreach(['Administrator','Sekretaris Desa','Kasi Pemerintahan','Kasi Kesejahteraan','Kasi Pelayanan','Bendahara Desa'] as $role)
                            <option value="{{ $role }}">{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kata Sandi *</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Sandi *</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" onclick="toggleModal('addUserModal')">Batal</button>
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal-overlay" id="editUserModal">
    <div class="modal">
        <div class="modal-header">
            <h3>✏ Edit Pengguna</h3>
            <button class="modal-close" onclick="toggleModal('editUserModal')">✕</button>
        </div>
        <form method="POST" id="editUserForm">
            @csrf @method('PUT')
            <div class="modal-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="form-group" style="grid-column:span 2;">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="name" id="editUserName" class="form-control" required>
                    </div>
                    <div class="form-group" style="grid-column:span 2;">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" id="editUserEmail" class="form-control" required>
                    </div>
                    <div class="form-group" style="grid-column:span 2;">
                        <label class="form-label">Role / Jabatan *</label>
                        <select name="role" id="editUserRole" class="form-control form-select" required>
                            @foreach(['Administrator','Sekretaris Desa','Kasi Pemerintahan','Kasi Kesejahteraan','Kasi Pelayanan','Bendahara Desa'] as $role)
                            <option value="{{ $role }}">{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kata Sandi Baru (kosongkan jika tidak diganti)</label>
                        <input type="password" name="password" class="form-control" minlength="6">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" onclick="toggleModal('editUserModal')">Batal</button>
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
function toggleModal(id) {
    document.getElementById(id).classList.toggle('open');
}
function editUser(id, name, email, role) {
    document.getElementById('editUserName').value = name;
    document.getElementById('editUserEmail').value = email;
    document.getElementById('editUserRole').value = role;
    document.getElementById('editUserForm').action = '/pengaturan/users/' + id;
    toggleModal('editUserModal');
}
</script>
@endpush
