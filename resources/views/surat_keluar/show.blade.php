@extends('layouts.app')

@section('title', 'Detail Surat Keluar')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('surat_keluar.index') }}">📤 Surat Keluar</a>
    <span>›</span>
    <strong>#{{ $suratKeluar->nomor_surat }}</strong>
</div>
<div class="page-header-row">
    <div class="page-header" style="margin-bottom:0;">
        <h2>{{ $suratKeluar->perihal }}</h2>
        <p>Nomor: {{ $suratKeluar->nomor_surat }}</p>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('surat_keluar.edit', $suratKeluar) }}" class="btn btn-white">✏ Edit</a>
        <form method="POST" action="{{ route('surat_keluar.destroy', $suratKeluar) }}" onsubmit="return confirm('Hapus surat ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑 Hapus</button>
        </form>
    </div>
</div>
<div class="panel" style="max-width:600px;margin-top:16px;">
    <div class="panel-header"><h3>📄 Informasi Surat Keluar</h3></div>
    <div class="panel-body">
        <table style="border-collapse:separate;border-spacing:0 8px;">
            <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;padding-right:24px;width:140px;">Nomor</td><td style="font-weight:700;">{{ $suratKeluar->nomor_surat }}</td></tr>
            <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Penerima</td><td style="font-weight:700;">{{ $suratKeluar->penerima }}</td></tr>
            <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Perihal</td><td>{{ $suratKeluar->perihal }}</td></tr>
            <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Tanggal</td><td>{{ \Carbon\Carbon::parse($suratKeluar->tanggal_surat)->format('d F Y') }}</td></tr>
            <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Waktu</td><td>{{ $suratKeluar->waktu_surat ? substr($suratKeluar->waktu_surat,0,5).' WIB' : '-' }}</td></tr>
            <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Kategori</td><td><span class="badge badge-primary">{{ $suratKeluar->kategori->nama ?? '-' }}</span></td></tr>
            <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Status</td><td>
                @php $cls = match($suratKeluar->status) {'Terkirim'=>'badge-success','Pending TTD'=>'badge-warning',default=>'badge-gray'}; @endphp
                <span class="badge {{ $cls }}">{{ $suratKeluar->status }}</span>
            </td></tr>
            @if($suratKeluar->file)
            <tr><td style="color:var(--gray-500);font-weight:700;font-size:12px;text-transform:uppercase;">Lampiran</td><td><a href="{{ asset('storage/'.$suratKeluar->file) }}" target="_blank" class="btn btn-sm btn-white">📎 Buka File</a></td></tr>
            @endif
        </table>
    </div>
</div>
@endsection
