@extends('layouts.app')

@section('title', 'Edit Disposisi')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('disposisi.index') }}">✅ Disposisi</a>
    <span>›</span>
    <strong>Edit Disposisi</strong>
</div>
<div class="page-header"><h2>Edit Disposisi</h2></div>
<div class="panel" style="max-width:580px;">
    <div class="panel-header"><h3>✏ Form Edit Disposisi</h3></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('disposisi.update', $disposisi) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Surat Terkait</label>
                <div class="form-control" style="background:var(--gray-100);cursor:default;">
                    {{ $disposisi->suratMasuk->nomor_surat ?? '-' }} — {{ $disposisi->suratMasuk->perihal ?? '-' }}
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Penerima Disposisi *</label>
                <input type="text" name="penerima_disposisi" class="form-control" value="{{ old('penerima_disposisi', $disposisi->penerima_disposisi) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Instruksi / Catatan</label>
                <textarea name="instruksi" class="form-control" rows="4">{{ old('instruksi', $disposisi->instruksi) }}</textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Prioritas *</label>
                    <select name="prioritas" class="form-control form-select" required>
                        @foreach(['Sangat Segera','Segera','Biasa'] as $p)
                        <option value="{{ $p }}" {{ $disposisi->prioritas==$p?'selected':'' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-control form-select" required>
                        @foreach(['Menunggu','Selesai'] as $s)
                        <option value="{{ $s }}" {{ $disposisi->status==$s?'selected':'' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal_disposisi" class="form-control" value="{{ old('tanggal_disposisi', $disposisi->tanggal_disposisi) }}">
                </div>
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
                <a href="{{ route('disposisi.index') }}" class="btn btn-white">✕ Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
