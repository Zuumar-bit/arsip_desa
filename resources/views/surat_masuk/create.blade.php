@extends('layouts.app')

@section('title', 'Tambah Surat Masuk')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('surat_masuk.index') }}">📥 Surat Masuk</a>
    <span>›</span>
    <strong>Tambah Baru</strong>
</div>

<div class="page-header">
    <h2>Tambah Surat Masuk</h2>
    <p>Isi form di bawah untuk menambahkan surat masuk baru ke arsip desa.</p>
</div>

<div class="panel" style="max-width:680px;">
    <div class="panel-header">
        <h3>📥 Form Surat Masuk</h3>
    </div>
    <div class="panel-body">
        <form method="POST" action="{{ route('surat_masuk.store') }}" enctype="multipart/form-data">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label" for="nomor_surat">Nomor Surat *</label>
                    <input type="text" id="nomor_surat" name="nomor_surat" class="form-control {{ $errors->has('nomor_surat') ? 'is-invalid' : '' }}" value="{{ old('nomor_surat') }}" placeholder="SM-2024-001" required>
                    @error('nomor_surat')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="tanggal_surat">Tanggal Surat *</label>
                    <input type="date" id="tanggal_surat" name="tanggal_surat" class="form-control {{ $errors->has('tanggal_surat') ? 'is-invalid' : '' }}" value="{{ old('tanggal_surat', date('Y-m-d')) }}" required>
                    @error('tanggal_surat')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="pengirim">Nama Pengirim *</label>
                <input type="text" id="pengirim" name="pengirim" class="form-control {{ $errors->has('pengirim') ? 'is-invalid' : '' }}" value="{{ old('pengirim') }}" placeholder="Nama instansi atau individu pengirim" required>
                @error('pengirim')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="perihal">Perihal / Subjek *</label>
                <input type="text" id="perihal" name="perihal" class="form-control {{ $errors->has('perihal') ? 'is-invalid' : '' }}" value="{{ old('perihal') }}" placeholder="Isi perihal surat secara lengkap" required>
                @error('perihal')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label" for="waktu_surat">Waktu Diterima</label>
                    <input type="time" id="waktu_surat" name="waktu_surat" class="form-control" value="{{ old('waktu_surat') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="kategori_id">Kategori *</label>
                    <select id="kategori_id" name="kategori_id" class="form-control form-select {{ $errors->has('kategori_id') ? 'is-invalid' : '' }}" required>
                        <option value="">Pilih kategori...</option>
                        @foreach($kategoris as $k)
                        <option value="{{ $k->id }}" {{ old('kategori_id')==$k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="status">Status *</label>
                    <select id="status" name="status" class="form-control form-select" required>
                        <option value="Menunggu" {{ old('status')=='Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Terdisposisi" {{ old('status')=='Terdisposisi' ? 'selected' : '' }}>Terdisposisi</option>
                        <option value="Selesai" {{ old('status')=='Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="file">Lampiran File (PDF / Gambar, max 5MB)</label>
                <input type="file" id="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
            </div>

            <div style="display:flex;gap:10px;margin-top:6px;">
                <button type="submit" class="btn btn-primary">💾 Simpan Surat Masuk</button>
                <a href="{{ route('surat_masuk.index') }}" class="btn btn-white">✕ Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
