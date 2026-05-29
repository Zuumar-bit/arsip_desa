@extends('layouts.app')

@section('title', 'Surat Masuk')

@section('content')
<div class="breadcrumb">
    <span>📋 Manajemen Arsip</span>
    <span>›</span>
    <strong style="color:var(--gray-700)">Surat Masuk</strong>
</div>

<div class="page-header-row">
    <div class="page-header" style="margin-bottom:0">
        <h2>Surat Masuk</h2>
        <p>Kelola semua arsip surat masuk yang diterima desa.</p>
    </div>
    <div style="display:flex;gap:10px;">
        <button class="btn btn-white" onclick="toggleFilter()">☰ Filter</button>
        <button class="btn btn-white">⬇ Export</button>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="stats-grid" style="margin: 16px 0;">
    <div class="stat-card">
        <div class="stat-label">Total Bulan Ini</div>
        <div class="stat-value">{{ str_pad($totalBulanIni, 2, '0', STR_PAD_LEFT) }}</div>
        <div class="stat-badge">↑ +12% dari lalu</div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-label">Menunggu Disposisi</div>
        <div class="stat-value">{{ str_pad($menungguDisposisi, 2, '0', STR_PAD_LEFT) }}</div>
        <div class="stat-badge" style="color:var(--danger);">⚡ Butuh Tindakan</div>
    </div>
    <div class="stat-card blue" style="grid-column: span 2;">
        <div class="stat-label" style="color:white;opacity:0.8">Automasi Arsip</div>
        <div style="font-size:14px;font-weight:700;color:white;margin-bottom:6px;">Scan dokumen fisik dan biarkan AI mendata nomor surat secara otomatis.</div>
        <button class="btn btn-white btn-sm" style="width:fit-content;">✨ Coba AI Scan</button>
    </div>
</div>

{{-- TABLE PANEL --}}
<div class="panel">
    {{-- TABS --}}
    <div class="tab-bar">
        <span class="tab-item {{ !request('tab') || request('tab')=='semua' ? 'active' : '' }}" onclick="setTab('semua')">Semua Surat</span>
        <span class="tab-item {{ request('tab')=='penting' ? 'active' : '' }}" onclick="setTab('penting')">Penting</span>
        <span class="tab-item {{ request('tab')=='arsip' ? 'active' : '' }}" onclick="setTab('arsip')">Arsip</span>
        <span style="margin-left:auto;font-size:12px;color:var(--gray-500);line-height:44px;padding:0 10px;">
            Menampilkan {{ $suratMasuks->firstItem() }}–{{ $suratMasuks->lastItem() }} dari {{ $suratMasuks->total() }} surat
        </span>
    </div>

    {{-- FILTER BAR (hidden by default) --}}
    <div class="filter-bar" id="filterBar" style="display:none;">
        <form method="GET" action="{{ route('surat_masuk.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;width:100%;">
            <div class="filter-item">
                <span class="filter-label">Status:</span>
                <select name="status" class="form-control form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" {{ request('status')=='Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Terdisposisi" {{ request('status')=='Terdisposisi' ? 'selected' : '' }}>Terdisposisi</option>
                    <option value="Selesai" {{ request('status')=='Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="filter-item">
                <span class="filter-label">Kategori:</span>
                <select name="kategori" class="form-control form-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ request('kategori')==$k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            @if(request('status') || request('kategori'))
            <a href="{{ route('surat_masuk.index') }}" class="btn btn-sm btn-white">✕ Reset</a>
            @endif
        </form>
    </div>

    {{-- TABLE --}}
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID Surat</th>
                    <th>Pengirim / Perihal</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratMasuks as $surat)
                <tr>
                    <td>
                        <span class="surat-id-badge">#{{ $surat->nomor_surat }}</span>
                    </td>
                    <td style="max-width:320px;">
                        <div style="font-weight:700;color:var(--gray-900);margin-bottom:3px;">{{ $surat->pengirim }}</div>
                        <div style="font-size:12px;color:var(--gray-600);margin-bottom:5px;white-space:normal;">{{ $surat->perihal }}</div>
                        @if($surat->kategori)
                        <span class="badge badge-primary">{{ $surat->kategori->nama }}</span>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600;color:var(--gray-700);">{{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d M Y') }}</div>
                        @if($surat->waktu_surat)
                        <div style="font-size:11px;color:var(--gray-400);">Diterima: {{ substr($surat->waktu_surat, 0, 5) }} WIB</div>
                        @endif
                    </td>
                    <td>
                        @php
                            $cls = match($surat->status) {
                                'Menunggu'     => 'badge-warning',
                                'Terdisposisi' => 'badge-primary',
                                'Selesai'      => 'badge-success',
                                default        => 'badge-gray',
                            };
                        @endphp
                        <span class="badge {{ $cls }}">{{ $surat->status }}</span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('surat_masuk.show', $surat) }}" class="btn btn-icon btn-white" title="Detail">👁</a>
                            <a href="{{ route('surat_masuk.edit', $surat) }}" class="btn btn-icon btn-white" title="Edit">✏</a>
                            <form method="POST" action="{{ route('surat_masuk.destroy', $surat) }}" onsubmit="return confirm('Hapus surat ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-icon btn-danger" title="Hapus">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-icon">📭</div>
                            <h3>Belum ada surat masuk</h3>
                            <p>Tambahkan surat masuk baru dengan menekan tombol + Surat Baru</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="pagination-wrapper">
        <button class="btn btn-sm btn-white" onclick="history.back()">← Sebelumnya</button>
        <div class="pagination">
            @if($suratMasuks->onFirstPage())
                <span class="page-link disabled">‹</span>
            @else
                <a href="{{ $suratMasuks->previousPageUrl() }}" class="page-link">‹</a>
            @endif

            @for($i = 1; $i <= $suratMasuks->lastPage(); $i++)
                <a href="{{ $suratMasuks->url($i) }}" class="page-link {{ $suratMasuks->currentPage() == $i ? 'active' : '' }}">{{ $i }}</a>
            @endfor

            @if($suratMasuks->hasMorePages())
                <a href="{{ $suratMasuks->nextPageUrl() }}" class="page-link">›</a>
            @else
                <span class="page-link disabled">›</span>
            @endif
        </div>
        <a href="{{ route('surat_masuk.index') }}" class="btn btn-sm btn-white">Berikutnya →</a>
    </div>
</div>

{{-- FAB --}}
<a href="{{ route('surat_masuk.create') }}" id="fab" title="Tambah Surat Masuk" style="
    position:fixed;bottom:28px;right:28px;
    width:52px;height:52px;
    background:var(--accent);border:var(--border);
    box-shadow:var(--shadow);
    display:flex;align-items:center;justify-content:center;
    font-size:24px;cursor:pointer;
    border-radius:50%;
    transition:all 0.15s;z-index:50;
    text-decoration:none;
">+</a>
@endsection

@push('scripts')
<script>
function toggleFilter() {
    const bar = document.getElementById('filterBar');
    bar.style.display = bar.style.display === 'none' ? 'flex' : 'none';
}
function setTab(tab) {
    const url = new URL(window.location.href);
    url.searchParams.set('tab', tab);
    window.location.href = url.toString();
}
document.getElementById('fab').addEventListener('mouseenter', function() {
    this.style.transform = 'scale(1.1)';
    this.style.boxShadow = '6px 6px 0px var(--gray-800)';
});
document.getElementById('fab').addEventListener('mouseleave', function() {
    this.style.transform = '';
    this.style.boxShadow = '';
});
</script>
@endpush
