@extends('layouts.app')

@section('title', 'Tambah Surat Keluar')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('surat_keluar.index') }}">📤 Surat Keluar</a>
    <span>›</span>
    <strong>Tambah Baru</strong>
</div>
<div class="page-header">
    <h2>Buat Surat Keluar</h2>
    <p>Isi form di bawah untuk membuat surat keluar baru.</p>
</div>
<div class="panel" style="max-width:680px;">
    <div class="panel-header"><h3>📤 Form Surat Keluar</h3></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('surat_keluar.store') }}" enctype="multipart/form-data">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Nomor Surat *</label>
                    <input type="text" name="nomor_surat" class="form-control {{ $errors->has('nomor_surat') ? 'is-invalid' : '' }}" value="{{ old('nomor_surat') }}" placeholder="SK-2024-001" required>
                    @error('nomor_surat')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Surat *</label>
                    <input type="date" name="tanggal_surat" class="form-control" value="{{ old('tanggal_surat', date('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Penerima *</label>
                <input type="text" name="penerima" class="form-control {{ $errors->has('penerima') ? 'is-invalid' : '' }}" value="{{ old('penerima') }}" placeholder="Nama penerima surat" required>
                @error('penerima')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Perihal *</label>
                <input type="text" name="perihal" class="form-control {{ $errors->has('perihal') ? 'is-invalid' : '' }}" value="{{ old('perihal') }}" placeholder="Isi perihal surat" required>
                @error('perihal')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Waktu</label>
                    <input type="time" name="waktu_surat" class="form-control" value="{{ old('waktu_surat') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori *</label>
                    <select name="kategori_id" class="form-control form-select" required>
                        <option value="">Pilih...</option>
                        @foreach($kategoris as $k)
                        <option value="{{ $k->id }}" {{ old('kategori_id')==$k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-control form-select" required>
                        <option value="Pending TTD">Pending TTD</option>
                        <option value="Terkirim">Terkirim</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Lampiran (PDF / Gambar)</label>
                <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary">💾 Simpan Surat Keluar</button>
                <a href="{{ route('surat_keluar.index') }}" class="btn btn-white">✕ Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
