@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header-row">
    <div class="page-header">
        <h2>Ringkasan Arsip</h2>
        <p style="color:var(--primary);font-weight:600;">Data terbaru per tanggal {{ now()->translatedFormat('d F Y') }}</p>
    </div>
    <div style="display:flex;gap:10px;">
        <button class="btn btn-white">☰ Filter</button>
        <button class="btn btn-white">⬇ Export</button>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card blue">
        <div class="stat-label">Surat Masuk</div>
        <div class="stat-value">{{ number_format($totalSuratMasuk) }}</div>
        <div class="stat-badge">+12% Minggu ini</div>
        <div class="stat-icon">📥</div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-label">Surat Keluar</div>
        <div class="stat-value">{{ number_format($totalSuratKeluar) }}</div>
        <div class="stat-badge">+5% Minggu ini</div>
        <div class="stat-icon">📤</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Disposisi</div>
        <div class="stat-value">{{ number_format($totalDisposisi) }}</div>
        <a href="{{ route('disposisi.index') }}" class="stat-action">Butuh Tindakan Segera</a>
        <div class="stat-icon">✅</div>
    </div>
</div>

{{-- BOTTOM ROW --}}
<div style="display:grid;grid-template-columns:1fr 340px;gap:16px;align-items:start;">

    {{-- AKTIVITAS TERKINI --}}
    <div class="panel">
        <div class="panel-header">
            <div>
                <h3>Aktivitas Terkini</h3>
                <div class="panel-subtitle">Pergerakan surat masuk & keluar terbaru</div>
            </div>
            <a href="{{ route('surat_masuk.index') }}" class="btn btn-sm btn-white">Lihat Semua</a>
        </div>
        <div class="panel-body" style="padding: 0 18px;">
            @forelse($aktivitasTerkini as $surat)
            <div class="activity-item">
                <div class="activity-icon masuk">📨</div>
                <div class="activity-content">
                    <div class="act-title">{{ $surat->perihal }}</div>
                    <div class="act-meta">
                        Nomor: {{ $surat->nomor_surat }} &bull; Oleh: {{ $surat->pengirim }}
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:4px;">
                    @php
                        $statusColor = match($surat->status) {
                            'Menunggu'     => 'badge-warning',
                            'Terdisposisi' => 'badge-primary',
                            'Selesai'      => 'badge-success',
                            default        => 'badge-gray',
                        };
                    @endphp
                    <span class="badge {{ $statusColor }}">{{ $surat->status }}</span>
                    <span class="activity-time">{{ $surat->created_at->diffForHumans() }}</span>
                </div>
            </div>
            @empty
            <div class="empty-state" style="padding:28px">
                <div class="empty-icon">📭</div>
                <p>Belum ada aktivitas</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- CHART --}}
    <div class="panel" style="overflow:hidden;">
        <div class="panel-header" style="background:var(--gray-900);border-color:var(--gray-700);">
            <div>
                <h3 style="color:white;">Alur Surat</h3>
                <div class="panel-subtitle" style="color:var(--gray-400);">Distribusi bulanan</div>
            </div>
        </div>
        <div class="chart-area">
            <div class="bar-chart" id="barChart">
                @php
                    $maxVal = collect($chartData)->max(fn($d) => max($d['masuk'], $d['keluar']));
                    $maxVal = max($maxVal, 1);
                @endphp
                @foreach($chartData as $d)
                @if($d['masuk'] > 0 || $d['keluar'] > 0)
                <div class="bar-group">
                    <div class="bars">
                        <div class="bar masuk" style="height:{{ round(($d['masuk'] / $maxVal) * 100) }}px" title="{{ $d['masuk'] }} masuk"></div>
                        <div class="bar keluar" style="height:{{ round(($d['keluar'] / $maxVal) * 100) }}px" title="{{ $d['keluar'] }} keluar"></div>
                    </div>
                    <div class="bar-month-label">{{ $d['bulan'] }}</div>
                </div>
                @endif
                @endforeach
            </div>
            <div style="display:flex;gap:16px;margin-top:12px;">
                <div style="display:flex;align-items:center;gap:5px;font-size:10px;color:var(--gray-400);">
                    <div style="width:12px;height:12px;background:#9ba8e8;"></div> Masuk
                </div>
                <div style="display:flex;align-items:center;gap:5px;font-size:10px;color:var(--gray-400);">
                    <div style="width:12px;height:12px;background:#a8e6d0;"></div> Keluar
                </div>
            </div>
        </div>
    </div>
</div>

{{-- STATUS BAR --}}
<div style="margin-top:16px;padding:10px 0;display:flex;align-items:center;justify-content:space-between;border-top:var(--border);font-size:12px;color:var(--gray-500);">
    <div style="display:flex;align-items:center;gap:6px;">
        <span style="width:8px;height:8px;background:var(--success);border-radius:50%;display:inline-block;"></span>
        Server Status: Online
        &nbsp;&nbsp;
        <span>Versi Aplikasi: v2.4.1-Stable</span>
    </div>
    <div>© 2024 PT. Inovasi Digital. Hak Cipta Dilindungi.</div>
</div>
@endsection
