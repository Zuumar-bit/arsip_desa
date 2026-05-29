@extends('layouts.app')

@section('title', 'Surat Keluar')

@section('content')
<div class="breadcrumb">
    <span>📋 Manajemen Arsip</span>
    <span>›</span>
    <strong style="color:var(--gray-700)">Surat Keluar</strong>
</div>

<div class="page-header-row">
    <div class="page-header" style="margin-bottom:0">
        <h2>Surat Keluar</h2>
        <p>Pantau dan kelola semua surat yang dikirim dari kantor desa ke instansi luar atau warga.</p>
    </div>
    <a href="{{ route('surat_keluar.create') }}" class="btn btn-accent" id="btnBuatBaru">+ Buat Surat Baru</a>
</div>

{{-- STAT CARDS --}}
<div class="stats-grid" style="margin:16px 0;">
    <div class="stat-card">
        <div class="stat-label">Total Terkirim</div>
        <div class="stat-value">{{ number_format($totalTerkirim) }}</div>
        <div class="stat-badge">+12% ↑</div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-label">Menunggu TTD</div>
        <div class="stat-value">{{ str_pad($menungguTTD, 2, '0', STR_PAD_LEFT) }}</div>
        <div class="stat-badge" style="color:var(--danger);">-2⊝</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Selesai / Arsip</div>
        <div class="stat-value">{{ number_format($selesai) }}</div>
        <div class="stat-badge">✓</div>
    </div>
    <div class="stat-card" style="display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer;">
        <div style="font-size:28px;margin-bottom:6px;">🖨</div>
        <div style="font-size:12px;font-weight:700;text-align:center;">Cetak Laporan Bulanan</div>
    </div>
</div>

{{-- TABLE PANEL --}}
<div class="panel">
    {{-- FILTER BAR --}}
    <div class="filter-bar">
        <form method="GET" action="{{ route('surat_keluar.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;width:100%;">
            <div class="filter-item">
                <span class="filter-label">Filter:</span>
                <select name="status" class="form-control form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Terkirim" {{ request('status')=='Terkirim' ? 'selected' : '' }}>Terkirim</option>
                    <option value="Pending TTD" {{ request('status')=='Pending TTD' ? 'selected' : '' }}>Pending TTD</option>
                </select>
            </div>
            <div class="filter-item">
                <span class="filter-label">Kategori:</span>
                <select name="kategori" class="form-control form-select" onchange="this.form.submit()">
                    <option value="">Semua</option>
                    @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ request('kategori')==$k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-count">Menampilkan {{ $suratKeluars->firstItem() }}–{{ $suratKeluars->lastItem() }} dari {{ $suratKeluars->total() }} surat</div>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID Surat</th>
                    <th>Penerima</th>
                    <th>Subjek / Perihal</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratKeluars as $surat)
                <tr>
                    <td>
                        <a href="{{ route('surat_keluar.show', $surat) }}" class="surat-id-badge">{{ $surat->nomor_surat }}</a>
                    </td>
                    <td>
                        <div style="font-weight:700;">{{ $surat->penerima }}</div>
                        @if($surat->kategori)
                        <div style="font-size:11px;color:var(--gray-500);">{{ $surat->kategori->nama }}</div>
                        @endif
                    </td>
                    <td style="max-width:280px;">
                        <div style="font-weight:600;color:var(--gray-800);margin-bottom:4px;">{{ $surat->perihal }}</div>
                        @if($surat->kategori)
                        <span class="badge badge-gray" style="font-size:10px;">{{ strtoupper($surat->kategori->nama) }}</span>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600;">{{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d M Y') }}</div>
                        @if($surat->waktu_surat)
                        <div style="font-size:11px;color:var(--gray-400);">{{ substr($surat->waktu_surat,0,5) }} WIB</div>
                        @endif
                    </td>
                    <td>
                        @php
                            $cls = match($surat->status) {
                                'Terkirim'    => 'badge-success',
                                'Pending TTD' => 'badge-warning',
                                default       => 'badge-gray',
                            };
                        @endphp
                        <span class="badge {{ $cls }}">{{ $surat->status }}</span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('surat_keluar.show', $surat) }}" class="btn btn-icon btn-white" title="Detail">👁</a>
                            <a href="{{ route('surat_keluar.edit', $surat) }}" class="btn btn-icon btn-white" title="Edit">✏</a>
                            <form method="POST" action="{{ route('surat_keluar.destroy', $surat) }}" onsubmit="return confirm('Hapus surat ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-icon btn-danger" title="Hapus">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-icon">📤</div>
                            <h3>Belum ada surat keluar</h3>
                            <p>Buat surat keluar baru dengan tombol "Buat Surat Baru"</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="pagination-wrapper">
        @if($suratKeluars->onFirstPage())
            <span class="page-link disabled">‹</span>
        @else
            <a href="{{ $suratKeluars->previousPageUrl() }}" class="page-link">‹</a>
        @endif
        @for($i=1;$i<=$suratKeluars->lastPage();$i++)
            <a href="{{ $suratKeluars->url($i) }}" class="page-link {{ $suratKeluars->currentPage()==$i?'active':'' }}">{{ $i }}</a>
        @endfor
        @if($suratKeluars->hasMorePages())
            <a href="{{ $suratKeluars->nextPageUrl() }}" class="page-link">›</a>
        @else
            <span class="page-link disabled">›</span>
        @endif
    </div>

    {{-- BOTTOM BANNERS --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;border-top:var(--border);">
        <div style="padding:18px;border-right:var(--border);display:flex;align-items:center;gap:16px;">
            <div style="width:44px;height:44px;background:var(--primary-light);border:var(--border);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">❓</div>
            <div>
                <div style="font-weight:800;font-size:14px;margin-bottom:3px;">Butuh Bantuan?</div>
                <div style="font-size:12px;color:var(--gray-500);margin-bottom:6px;">Baca panduan teknis penulisan nomor surat sesuai standar Permendagri.</div>
                <a href="#" class="btn btn-sm btn-white">Buka Dokumentasi ↗</a>
            </div>
        </div>
        <div style="padding:18px;display:flex;align-items:center;gap:16px;background:var(--gray-50);">
            <div>
                <div style="font-weight:800;font-size:14px;margin-bottom:3px;">Quick Archiving</div>
                <div style="font-size:12px;color:var(--gray-500);margin-bottom:8px;">Scan fisik surat keluar untuk arsip digital otomatis menggunakan modul AI OCR.</div>
                <button class="btn btn-sm btn-primary">Scan Dokumen</button>
            </div>
        </div>
    </div>
</div>
@endsection
