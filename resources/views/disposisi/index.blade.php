@extends('layouts.app')

@section('title', 'Disposisi')

@section('content')
<div class="page-header-row">
    <div class="page-header" style="margin-bottom:0">
        <h2>Antrean Disposisi</h2>
        <p>Kelola penugasan surat yang masuk ke sistem desa.</p>
    </div>
    <div style="display:flex;gap:10px;">
        <button class="btn btn-white">☰ Filter</button>
        <button class="btn btn-white">⇅ Urutkan</button>
    </div>
</div>

<div style="display:flex;gap:16px;margin-top:16px;align-items:flex-start;">

    {{-- SURAT CARDS --}}
    <div class="surat-cards-grid" style="flex:1;padding:0;" id="suratCardContainer">
        @forelse($suratMenunggu as $surat)
        <div class="surat-card" id="card-{{ $surat->id }}" onclick="selectCard({{ $surat->id }}, '{{ addslashes($surat->perihal) }}', '{{ $surat->nomor_surat }}')">
            @if($surat->kategori && $surat->kategori->nama == 'Undangan')
            <span class="card-badge urgent">URGENT</span>
            @endif
            <div class="card-no">No: {{ $surat->nomor_surat }}</div>
            <div class="card-title">{{ $surat->perihal }}</div>
            <div class="card-meta">
                <span>📅 {{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d M Y') }}</span>
                <span>👤 {{ $surat->pengirim }}</span>
            </div>
            <div class="card-action">
                <span class="card-action-badge" style="background:var(--accent);border-color:var(--accent-dark);color:var(--gray-900);">MENUNGGU DISPOSISI</span>
                <span>→</span>
            </div>
        </div>
        @endforeach

        @foreach($disposisis->take(3) as $disp)
        <div class="surat-card" style="opacity:0.8">
            <span class="card-badge done">SUDAH TERDISPOSISI</span>
            <div class="card-no">No: {{ $disp->suratMasuk->nomor_surat ?? '-' }}</div>
            <div class="card-title">{{ $disp->suratMasuk->perihal ?? '-' }}</div>
            <div class="card-meta">
                <span>📅 {{ $disp->tanggal_disposisi ? \Carbon\Carbon::parse($disp->tanggal_disposisi)->format('d M Y') : '-' }}</span>
                <span>👤 {{ $disp->penerima_disposisi }}</span>
            </div>
            <div class="card-action">
                <span class="card-action-badge badge-success">SUDAH TERDISPOSISI</span>
                <div style="display:flex;gap:-4px;">
                    <span class="topbar-avatar" style="width:26px;height:26px;font-size:11px;background:var(--primary);">{{ strtoupper(substr($disp->penerima_disposisi, 0, 1)) }}</span>
                </div>
            </div>
        </div>
        @endforeach

        {{-- Empty slot --}}
        <div class="surat-card empty-slot">
            <div class="empty-icon">✉</div>
            <p>Tarik file surat di sini atau cari di arsip</p>
        </div>
    </div>

    {{-- DETAIL DISPOSISI PANEL --}}
    <div class="disposisi-detail" id="disposisiPanel">
        <div class="detail-header">
            <h3>Detail Disposisi</h3>
            <button class="close-btn" onclick="closePanel()">✕</button>
        </div>
        <div class="detail-body">
            <div class="detail-surat-preview">
                <div class="preview-label">Surat Dipilih</div>
                <div class="preview-title" id="previewTitle">Pilih surat dari daftar antrean →</div>
                <div style="font-size:11px;color:var(--gray-500);margin-top:4px;" id="previewNo"></div>
            </div>

            <form method="POST" action="{{ route('disposisi.store') }}" id="disposisiForm">
                @csrf
                <input type="hidden" name="surat_masuk_id" id="selectedSuratId">

                <div class="form-group">
                    <label class="form-label">Disposisikan Kepada:</label>
                    <div class="penerima-chips" id="penerimaChips">
                        @foreach(['Kasi Pemerintahan', 'Sekretaris Desa', 'Kasi Kesejahteraan', 'Kasi Pelayanan', 'Bendahara Desa'] as $p)
                        <span class="chip" onclick="togglePenerima('{{ $p }}', this)" data-penerima="{{ $p }}">
                            {{ $p }}
                        </span>
                        @endforeach
                        <span class="chip add-chip" onclick="addPenerima()">+ Tambah</span>
                    </div>
                    <input type="hidden" name="penerima_disposisi" id="penerimaInput">
                </div>

                <div class="form-group">
                    <label class="form-label">Instruksi / Catatan:</label>
                    <textarea name="instruksi" class="form-control" placeholder="Tulis instruksi khusus untuk penerima disposisi..." rows="4"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Tingkat Prioritas:</label>
                    <div class="prioritas-row">
                        <button type="button" class="prio-btn sangat-segera" onclick="setPrioritas('Sangat Segera', this)">Sangat Segera</button>
                        <button type="button" class="prio-btn segera active" onclick="setPrioritas('Segera', this)">Segera</button>
                        <button type="button" class="prio-btn biasa" onclick="setPrioritas('Biasa', this)">Biasa</button>
                    </div>
                    <input type="hidden" name="prioritas" id="prioritasInput" value="Segera">
                </div>

                <div class="form-group">
                    <label class="form-label">Tanggal Disposisi:</label>
                    <input type="date" name="tanggal_disposisi" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
            </form>
        </div>
        <div class="disposisi-actions">
            <button type="button" class="btn btn-white" style="flex:1;justify-content:center;" onclick="document.getElementById('disposisiForm').submit()">Simpan Draft</button>
            <button type="button" class="btn btn-primary" style="flex:1;justify-content:center;" onclick="kirimDisposisi()">Kirim Disposisi</button>
        </div>
    </div>
</div>

{{-- RIWAYAT TABLE --}}
<div class="panel" style="margin-top:20px;">
    <div class="panel-header">
        <h3>📋 Riwayat Semua Disposisi</h3>
        <span style="font-size:12px;color:var(--gray-500);">Total: {{ $disposisis->total() }}</span>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No. Surat</th>
                    <th>Perihal</th>
                    <th>Penerima</th>
                    <th>Prioritas</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($disposisis as $d)
                <tr>
                    <td><span class="surat-id-badge">{{ $d->suratMasuk->nomor_surat ?? '-' }}</span></td>
                    <td style="max-width:220px;font-weight:600;">{{ $d->suratMasuk->perihal ?? '-' }}</td>
                    <td style="font-weight:600;">{{ $d->penerima_disposisi }}</td>
                    <td>
                        @php $pc = match($d->prioritas) {'Sangat Segera'=>'badge-danger','Segera'=>'badge-warning',default=>'badge-gray'}; @endphp
                        <span class="badge {{ $pc }}">{{ $d->prioritas }}</span>
                    </td>
                    <td>{{ $d->tanggal_disposisi ? \Carbon\Carbon::parse($d->tanggal_disposisi)->format('d M Y') : '-' }}</td>
                    <td>
                        @php $sc = match($d->status) {'Selesai'=>'badge-success','Menunggu'=>'badge-warning',default=>'badge-gray'}; @endphp
                        <span class="badge {{ $sc }}">{{ $d->status }}</span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('disposisi.edit', $d) }}" class="btn btn-icon btn-white" title="Edit">✏</a>
                            <form method="POST" action="{{ route('disposisi.destroy', $d) }}" onsubmit="return confirm('Hapus disposisi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-icon btn-danger" title="Hapus">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7">
                    <div class="empty-state">
                        <div class="empty-icon">✅</div>
                        <h3>Belum ada disposisi</h3>
                        <p>Pilih surat dari antrean dan kirim disposisi.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">
        @if($disposisis->onFirstPage())<span class="page-link disabled">‹</span>@else<a href="{{ $disposisis->previousPageUrl() }}" class="page-link">‹</a>@endif
        @for($i=1;$i<=$disposisis->lastPage();$i++)<a href="{{ $disposisis->url($i) }}" class="page-link {{ $disposisis->currentPage()==$i?'active':'' }}">{{ $i }}</a>@endfor
        @if($disposisis->hasMorePages())<a href="{{ $disposisis->nextPageUrl() }}" class="page-link">›</a>@else<span class="page-link disabled">›</span>@endif
    </div>
</div>
@endsection

@push('scripts')
<script>
let selectedPenerima = [];
let selectedPrioritas = 'Segera';

function selectCard(id, perihal, nomor) {
    document.querySelectorAll('.surat-card').forEach(c => c.classList.remove('selected'));
    document.getElementById('card-' + id)?.classList.add('selected');
    document.getElementById('selectedSuratId').value = id;
    document.getElementById('previewTitle').textContent = perihal;
    document.getElementById('previewNo').textContent = 'Nomor: ' + nomor;
}

function togglePenerima(nama, el) {
    if (el.classList.contains('selected')) {
        el.classList.remove('selected');
        selectedPenerima = selectedPenerima.filter(p => p !== nama);
    } else {
        el.classList.add('selected');
        selectedPenerima.push(nama);
    }
    document.getElementById('penerimaInput').value = selectedPenerima.join(', ');
}

function addPenerima() {
    const nama = prompt('Nama penerima disposisi:');
    if (nama && nama.trim()) {
        const chips = document.getElementById('penerimaChips');
        const chip = document.createElement('span');
        chip.className = 'chip selected';
        chip.textContent = nama.trim();
        chip.onclick = () => togglePenerima(nama.trim(), chip);
        chips.insertBefore(chip, chips.lastElementChild);
        selectedPenerima.push(nama.trim());
        document.getElementById('penerimaInput').value = selectedPenerima.join(', ');
    }
}

function setPrioritas(val, btn) {
    document.querySelectorAll('.prio-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    selectedPrioritas = val;
    document.getElementById('prioritasInput').value = val;
}

function kirimDisposisi() {
    const suratId = document.getElementById('selectedSuratId').value;
    const penerima = document.getElementById('penerimaInput').value;
    if (!suratId) { alert('Pilih surat dari antrean terlebih dahulu!'); return; }
    if (!penerima) { alert('Pilih penerima disposisi!'); return; }
    if (confirm('Kirim disposisi sekarang?')) {
        document.getElementById('disposisiForm').submit();
    }
}

function closePanel() {
    document.getElementById('disposisiPanel').style.opacity = '0.5';
    document.getElementById('disposisiPanel').style.pointerEvents = 'none';
}
</script>
@endpush
