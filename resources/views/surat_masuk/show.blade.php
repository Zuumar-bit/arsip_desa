@extends('layouts.app')

@section('title', 'Detail Surat Masuk')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('surat_masuk.index') }}">📥 Surat Masuk</a>
    <span>›</span>
    <strong>#{{ $suratMasuk->nomor_surat }}</strong>
</div>
<div class="page-header-row">
    <div class="page-header" style="margin-bottom:0;">
        <h2>{{ $suratMasuk->perihal }}</h2>
        <p>Nomor Surat: {{ $suratMasuk->nomor_surat }}</p>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('surat_masuk.edit', $suratMasuk) }}" class="btn btn-white">✏ Edit</a>
        <form method="POST" action="{{ route('surat_masuk.destroy', $suratMasuk) }}" onsubmit="return confirm('Hapus surat ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑 Hapus</button>
        </form>
    </div>
</div>
<div style="display:grid;grid-template-columns:1fr 320px;gap:16px;margin-top:16px;">
    <div>
        <div class="panel">
            <div class="panel-header"><h3>📄 Informasi Surat</h3></div>
            <div class="panel-body">
                <table style="border-collapse:separate;border-spacing:0 8px;">
                    <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;padding-right:24px;width:140px;">Nomor Surat</td><td style="font-weight:700;">{{ $suratMasuk->nomor_surat }}</td></tr>
                    <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Pengirim</td><td style="font-weight:700;">{{ $suratMasuk->pengirim }}</td></tr>
                    <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Perihal</td><td>{{ $suratMasuk->perihal }}</td></tr>
                    <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Tanggal</td><td>{{ \Carbon\Carbon::parse($suratMasuk->tanggal_surat)->format('d F Y') }}</td></tr>
                    <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Waktu</td><td>{{ $suratMasuk->waktu_surat ? substr($suratMasuk->waktu_surat, 0, 5) . ' WIB' : '-' }}</td></tr>
                    <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Kategori</td><td><span class="badge badge-primary">{{ $suratMasuk->kategori->nama ?? '-' }}</span></td></tr>
                    <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Status</td><td>
                        @php $cls = match($suratMasuk->status) { 'Menunggu'=>'badge-warning','Terdisposisi'=>'badge-primary','Selesai'=>'badge-success',default=>'badge-gray' }; @endphp
                        <span class="badge {{ $cls }}">{{ $suratMasuk->status }}</span>
                    </td></tr>
                    @if($suratMasuk->file)
                    <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Lampiran</td><td><a href="{{ asset('storage/'.$suratMasuk->file) }}" target="_blank" class="btn btn-sm btn-white">📎 Buka File</a></td></tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
    <div>
        <div class="panel">
            <div class="panel-header"><h3>✅ Riwayat Disposisi</h3></div>
            <div class="panel-body" style="padding: 10px 18px;">
                @forelse($suratMasuk->disposisis as $d)
                <div style="padding:10px 0;border-bottom:1px solid var(--gray-200);">
                    <div style="font-weight:700;font-size:13px;">{{ $d->penerima_disposisi }}</div>
                    <div style="font-size:12px;color:var(--gray-500);margin:3px 0;">{{ $d->instruksi }}</div>
                    <div style="display:flex;gap:6px;">
                        <span class="badge {{ $d->prioritas=='Sangat Segera'?'badge-danger':($d->prioritas=='Segera'?'badge-warning':'badge-gray') }}">{{ $d->prioritas }}</span>
                        <span class="badge {{ $d->status=='Selesai'?'badge-success':'badge-primary' }}">{{ $d->status }}</span>
                    </div>
                </div>
                @empty
                <div class="empty-state" style="padding:20px;">
                    <p>Belum ada disposisi</p>
                </div>
                @endforelse
            </div>
        </div>
        <div style="margin-top:12px;">
            <a href="{{ route('disposisi.create') }}?surat_id={{ $suratMasuk->id }}" class="btn btn-primary" style="width:100%;justify-content:center;">+ Buat Disposisi</a>
        </div>
    </div>
</div>
@endsection
