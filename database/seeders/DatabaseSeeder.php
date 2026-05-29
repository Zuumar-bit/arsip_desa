<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KategoriSurat;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Models\Disposisi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create([
            'name'     => 'Admin Desa',
            'email'    => 'admin@desa.id',
            'role'     => 'Administrator',
            'password' => Hash::make('password'),
        ]);
        User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@desa.id',
            'role'     => 'Sekretaris Desa',
            'password' => Hash::make('password'),
        ]);
        User::create([
            'name'     => 'Siti Rahayu',
            'email'    => 'siti@desa.id',
            'role'     => 'Kasi Pemerintahan',
            'password' => Hash::make('password'),
        ]);

        // Kategori Surat
        $kategoriData = ['Resmi', 'Undangan', 'Internal', 'Bisnis', 'Permohonan', 'Laporan', 'Pengumuman'];
        $kategoris = [];
        foreach ($kategoriData as $k) {
            $kategoris[$k] = KategoriSurat::create(['nama' => $k]);
        }

        // Surat Masuk (20 data)
        $suratMasukData = [
            ['SM-2023-001', 'Kementerian Desa (PDTT)', 'Pemberitahuan Penyaluran Dana Desa Tahap III Tahun 2023', '2023-10-24', '10:10', 'Terdisposisi', 'Resmi'],
            ['SM-2023-002', 'Kecamatan Suka Maju', 'Undangan Rapat Koordinasi Musyawarah Perencanaan Pembangunan', '2023-10-22', '14:45', 'Menunggu', 'Undangan'],
            ['SM-2023-003', 'PT. Sejahtera Bersama', 'Permohonan Izin Lokasi Pembangunan Gudang Logistik', '2023-10-21', '09:15', 'Selesai', 'Bisnis'],
            ['SM-2023-004', 'Dinas Pendidikan Kab.', 'Surat Edaran Program Beasiswa Siswa Berprestasi 2023', '2023-10-20', '08:00', 'Terdisposisi', 'Resmi'],
            ['SM-2023-005', 'Puskesmas Suka Maju', 'Laporan Bulanan Kesehatan Warga Desa', '2023-10-19', '10:30', 'Selesai', 'Laporan'],
            ['SM-2023-006', 'BPD Desa', 'Undangan Rapat Paripurna BPD Bulan Oktober', '2023-10-18', '11:00', 'Menunggu', 'Undangan'],
            ['SM-2023-007', 'Dinas Sosial Kab.', 'Data Penerima Bantuan Sosial Triwulan IV 2023', '2023-10-17', '09:00', 'Terdisposisi', 'Resmi'],
            ['SM-2023-008', 'CV. Maju Jaya', 'Penawaran Pengadaan Seragam Petugas Desa', '2023-10-16', '14:00', 'Menunggu', 'Bisnis'],
            ['SM-2023-009', 'Kelurahan Makmur', 'Pemberitahuan Kegiatan Gotong Royong Antar Desa', '2023-10-15', '08:30', 'Selesai', 'Internal'],
            ['SM-2023-010', 'Dinas PU Kab. Bandung', 'Rencana Perbaikan Jalan Desa Tahap II', '2023-10-14', '13:00', 'Terdisposisi', 'Permohonan'],
            ['SM-2023-011', 'Camat Suka Maju', 'Undangan Musyawarah Perencanaan Pembangunan Kecamatan', '2023-10-14', '09:00', 'Menunggu', 'Undangan'],
            ['SM-2023-012', 'Ketua RW 04', 'Permohonan Izin Keramaian HUT RI ke-78 RW 04', '2023-10-12', '10:00', 'Terdisposisi', 'Permohonan'],
            ['SM-2023-013', 'Bendahara Desa', 'Laporan Realisasi Dana Desa Tahap II Tahun 2023', '2023-10-10', '08:00', 'Selesai', 'Laporan'],
            ['SM-2023-014', 'Polsek Suka Maju', 'Surat Keterangan Aman Untuk Kegiatan 17 Agustus', '2023-10-09', '11:30', 'Selesai', 'Resmi'],
            ['SM-2023-015', 'Kominfo Kab.', 'Permintaan Update Data Profil Desa di Portal Resmi', '2023-10-08', '14:00', 'Menunggu', 'Internal'],
            ['SM-2023-016', 'Yayasan Peduli Desa', 'Permohonan Kerjasama Program CSR untuk Warga', '2023-10-07', '09:45', 'Terdisposisi', 'Permohonan'],
            ['SM-2023-017', 'Disdukcapil Kab.', 'Jadwal Jemput Bola Perekaman E-KTP', '2023-10-06', '10:00', 'Selesai', 'Pengumuman'],
            ['SM-2023-018', 'BPBD Kab. Bandung', 'Peringatan Dini Musim Penghujan dan Antisipasi Bencana', '2023-10-05', '13:00', 'Terdisposisi', 'Pengumuman'],
            ['SM-2023-019', 'Kementerian Pertanian', 'Program Bantuan Bibit Unggul Tahun 2023', '2023-10-04', '11:00', 'Menunggu', 'Resmi'],
            ['SM-2023-020', 'Dinas Pariwisata Kab.', 'Undangan Festival Desa Wisata Tingkat Kabupaten', '2023-10-03', '09:00', 'Selesai', 'Undangan'],
        ];

        $createdSuratMasuk = [];
        foreach ($suratMasukData as $row) {
            $createdSuratMasuk[] = SuratMasuk::create([
                'nomor_surat'   => $row[0],
                'pengirim'      => $row[1],
                'perihal'       => $row[2],
                'tanggal_surat' => $row[3],
                'waktu_surat'   => $row[4],
                'status'        => $row[5],
                'kategori_id'   => $kategoris[$row[6]]->id,
            ]);
        }

        // Surat Keluar (15 data)
        $suratKeluarData = [
            ['SK-2023-001', 'Camat Sukasari', 'Laporan Realisasi Dana Desa Q3', '2023-10-24', '14:30', 'Terkirim', 'Laporan'],
            ['SK-2023-002', 'Seluruh Ketua RW', 'Undangan Musyawarah Desa Luar Biasa', '2023-10-25', '09:15', 'Pending TTD', 'Undangan'],
            ['SK-2023-003', 'Kepala DPU Kab. Bandung', 'Permohonan Perbaikan Jalan Desa', '2023-10-26', '11:00', 'Terkirim', 'Permohonan'],
            ['SK-2023-004', 'Dinas Sosial Kab.', 'Rekomendasi Penerima Bantuan Sosial', '2023-10-23', '10:00', 'Terkirim', 'Resmi'],
            ['SK-2023-005', 'BPS Kab. Bandung', 'Data Kependudukan Semester II 2023', '2023-10-22', '09:30', 'Terkirim', 'Laporan'],
            ['SK-2023-006', 'PT. Karya Mandiri', 'Surat Pengantar Pemenang Tender Pengadaan ATK', '2023-10-21', '14:00', 'Pending TTD', 'Bisnis'],
            ['SK-2023-007', 'Camat Suka Maju', 'Laporan Kegiatan PKK Bulan Oktober 2023', '2023-10-20', '11:30', 'Terkirim', 'Laporan'],
            ['SK-2023-008', 'Warga Desa Makmur', 'Pengumuman Jadwal Posyandu Bulan November', '2023-10-19', '08:00', 'Terkirim', 'Pengumuman'],
            ['SK-2023-009', 'Polsek Suka Maju', 'Permohonan Pengamanan Kegiatan Desa', '2023-10-18', '10:00', 'Terkirim', 'Permohonan'],
            ['SK-2023-010', 'Dinas Pertanian Kab.', 'Permohonan Bantuan Pupuk Bersubsidi', '2023-10-17', '09:00', 'Pending TTD', 'Permohonan'],
            ['SK-2023-011', 'Disdukcapil Kab.', 'Rekapitulasi Permohonan KTP dan KK Bulan Oktober', '2023-10-16', '14:00', 'Terkirim', 'Resmi'],
            ['SK-2023-012', 'BPBD Kab. Bandung', 'Laporan Kondisi Infrastruktur Pasca Hujan', '2023-10-15', '11:00', 'Terkirim', 'Laporan'],
            ['SK-2023-013', 'Seluruh Warga', 'Pemberitahuan Gotong Royong Pekan Depan', '2023-10-14', '08:00', 'Terkirim', 'Pengumuman'],
            ['SK-2023-014', 'Kominfo Kab.', 'Update Profil dan Potensi Desa 2023', '2023-10-13', '10:30', 'Terkirim', 'Internal'],
            ['SK-2023-015', 'Sekretaris Desa', 'Surat Undangan Rapat Musrenbang 2024', '2023-10-12', '09:00', 'Terkirim', 'Undangan'],
        ];

        foreach ($suratKeluarData as $row) {
            SuratKeluar::create([
                'nomor_surat'   => $row[0],
                'penerima'      => $row[1],
                'perihal'       => $row[2],
                'tanggal_surat' => $row[3],
                'waktu_surat'   => $row[4],
                'status'        => $row[5],
                'kategori_id'   => $kategoris[$row[6]]->id,
            ]);
        }

        // Disposisi (10 data)
        $disposisiData = [
            [$createdSuratMasuk[0], 'Kasi Pemerintahan', 'Segera tindak lanjuti dan koordinasi dengan BPD', 'Sangat Segera', 'Selesai', '2023-10-25'],
            [$createdSuratMasuk[1], 'Sekretaris Desa', 'Hadiri rapat dan buat notulen', 'Segera', 'Menunggu', '2023-10-23'],
            [$createdSuratMasuk[3], 'Kasi Kesejahteraan', 'Sosialisasikan kepada warga yang bersangkutan', 'Biasa', 'Selesai', '2023-10-21'],
            [$createdSuratMasuk[6], 'Kasi Pelayanan', 'Verifikasi data dan koordinasi dengan Dinsos', 'Segera', 'Selesai', '2023-10-18'],
            [$createdSuratMasuk[9], 'Kasi Pemerintahan', 'Tindak lanjut dengan DPU terkait anggaran', 'Sangat Segera', 'Menunggu', '2023-10-15'],
            [$createdSuratMasuk[10], 'Sekretaris Desa', 'Persiapkan bahan untuk musrenbang', 'Segera', 'Menunggu', '2023-10-15'],
            [$createdSuratMasuk[11], 'Kasi Pemerintahan', 'Proses izin keramaian sesuai prosedur', 'Biasa', 'Selesai', '2023-10-13'],
            [$createdSuratMasuk[15], 'Sekretaris Desa', 'Review proposal CSR dan buat tanggapan', 'Biasa', 'Menunggu', '2023-10-08'],
            [$createdSuratMasuk[17], 'Kasi Pelayanan', 'Sampaikan ke seluruh warga dan RT/RW', 'Segera', 'Selesai', '2023-10-06'],
            [$createdSuratMasuk[18], 'Kasi Pemerintahan', 'Daftarkan kelompok tani yang membutuhkan bibit', 'Biasa', 'Menunggu', '2023-10-05'],
        ];

        foreach ($disposisiData as $row) {
            Disposisi::create([
                'surat_masuk_id'     => $row[0]->id,
                'penerima_disposisi' => $row[1],
                'instruksi'          => $row[2],
                'prioritas'          => $row[3],
                'status'             => $row[4],
                'tanggal_disposisi'  => $row[5],
            ]);
        }
    }
}
