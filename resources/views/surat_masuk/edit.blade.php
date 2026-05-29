@extends('layouts.app')

@section('title', 'Edit Surat Masuk')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('surat_masuk.index') }}">📥 Surat Masuk</a>
    <span>›</span>
    <strong>Edit #{{ $suratMasuk->nomor_surat }}</strong>
</div>

<div class="page-header">
    <h2>Edit Surat Masuk</h2>
    <p>Perbarui data surat masuk yang sudah tersimpan di arsip desa.</p>
</div>

<div class="panel" style="max-width:680px;">
    <div class="panel-header">
        <h3>✏ Form Edit Surat Masuk</h3>
    </div>
    <div class="panel-body">
        <form method="POST" action="{{ route('surat_masuk.update', $suratMasuk) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Nomor Surat *</label>
                    <input type="text" name="nomor_surat" class="form-control {{ $errors->has('nomor_surat') ? 'is-invalid' : '' }}" value="{{ old('nomor_surat', $suratMasuk->nomor_surat) }}" required>
                    @error('nomor_surat')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Surat *</label>
                    <input type="date" name="tanggal_surat" class="form-control" value="{{ old('tanggal_surat', $suratMasuk->tanggal_surat) }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Pengirim *</label>
                <input type="text" name="pengirim" class="form-control" value="{{ old('pengirim', $suratMasuk->pengirim) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Perihal *</label>
                <input type="text" name="perihal" class="form-control" value="{{ old('perihal', $suratMasuk->perihal) }}" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Waktu</label>
                    <input type="time" name="waktu_surat" class="form-control" value="{{ old('waktu_surat', $suratMasuk->waktu_surat) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori *</label>
                    <select name="kategori_id" class="form-control form-select" required>
                        @foreach($kategoris as $k)
                        <option value="{{ $k->id }}" {{ $suratMasuk->kategori_id == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-control form-select" required>
                        @foreach(['Menunggu', 'Terdisposisi', 'Selesai'] as $s)
                        <option value="{{ $s }}" {{ $suratMasuk->status == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Ganti Lampiran (kosongkan jika tidak ingin mengubah)</label>
                <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                @if($suratMasuk->file)
                <div style="margin-top:6px;font-size:12px;color:var(--gray-500);">File saat ini: {{ $suratMasuk->file }}</div>
                @endif
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                <a href="{{ route('surat_masuk.index') }}" class="btn btn-white">✕ Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
