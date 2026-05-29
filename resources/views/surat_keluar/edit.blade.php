@extends('layouts.app')

@section('title', 'Edit Surat Keluar')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('surat_keluar.index') }}">📤 Surat Keluar</a>
    <span>›</span>
    <strong>Edit #{{ $suratKeluar->nomor_surat }}</strong>
</div>
<div class="page-header">
    <h2>Edit Surat Keluar</h2>
</div>
<div class="panel" style="max-width:680px;">
    <div class="panel-header"><h3>✏ Form Edit Surat Keluar</h3></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('surat_keluar.update', $suratKeluar) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Nomor Surat *</label>
                    <input type="text" name="nomor_surat" class="form-control" value="{{ old('nomor_surat', $suratKeluar->nomor_surat) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Surat *</label>
                    <input type="date" name="tanggal_surat" class="form-control" value="{{ old('tanggal_surat', $suratKeluar->tanggal_surat) }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Penerima *</label>
                <input type="text" name="penerima" class="form-control" value="{{ old('penerima', $suratKeluar->penerima) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Perihal *</label>
                <input type="text" name="perihal" class="form-control" value="{{ old('perihal', $suratKeluar->perihal) }}" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Waktu</label>
                    <input type="time" name="waktu_surat" class="form-control" value="{{ old('waktu_surat', $suratKeluar->waktu_surat) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori *</label>
                    <select name="kategori_id" class="form-control form-select" required>
                        @foreach($kategoris as $k)
                        <option value="{{ $k->id }}" {{ $suratKeluar->kategori_id==$k->id?'selected':'' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-control form-select" required>
                        @foreach(['Pending TTD','Terkirim'] as $s)
                        <option value="{{ $s }}" {{ $suratKeluar->status==$s?'selected':'' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Ganti Lampiran</label>
                <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                <a href="{{ route('surat_keluar.index') }}" class="btn btn-white">✕ Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
