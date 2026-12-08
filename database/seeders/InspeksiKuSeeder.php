<?php

namespace Database\Seeders;

use App\Models\AktivitasLog;
use App\Models\Asset;
use App\Models\Gedung;
use App\Models\GuruProfile;
use App\Models\JadwalPemeliharaan;
use App\Models\JenisRuangan;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\Notifikasi;
use App\Models\PengaturanSistem;
use App\Models\Ruangan;
use App\Models\SarprasProfile;
use App\Models\SiswaProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class InspeksiKuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PengaturanSistem::create([
            'nama_sekolah' => 'SMKN 11 Bandung',
            'tahun_ajaran' => '2026 / 2027',
            'nama_aplikasi' => 'InspeksiKu — Sistem Inventaris Sekolah',
            'notifikasi_privat' => true,
        ]);

        $nadia = User::create([
            'name' => 'Nadia Putri',
            'username' => 'nadia',
            'identity_number' => '1126041',
            'email' => 'nadia@sekolah.sch.id',
            'role' => 'siswa',
            'status' => 'aktif',
            'password' => 'password',
            'last_login_at' => Carbon::create(2026, 11, 18, 8, 15),
        ]);
        SiswaProfile::create([
            'user_id' => $nadia->id,
            'nis' => '1126041',
            'nama_siswa' => 'Nadia Putri',
            'kelas' => 'XI IPA 1',
            'jenis_kelamin' => 'P',
        ]);

        $ahmad = User::create([
            'name' => 'Ahmad Fauzi',
            'username' => 'ahmad',
            'identity_number' => '1126042',
            'email' => 'ahmad@sekolah.sch.id',
            'role' => 'siswa',
            'status' => 'aktif',
            'password' => 'password',
            'last_login_at' => Carbon::create(2026, 11, 17, 10, 20),
        ]);
        SiswaProfile::create([
            'user_id' => $ahmad->id,
            'nis' => '1126042',
            'nama_siswa' => 'Ahmad Fauzi',
            'kelas' => 'XI IPA 2',
            'jenis_kelamin' => 'L',
        ]);

        $dina = User::create([
            'name' => 'Dina Ayu',
            'username' => 'dina',
            'identity_number' => '1125038',
            'email' => 'dina@sekolah.sch.id',
            'role' => 'siswa',
            'status' => 'nonaktif',
            'password' => 'password',
        ]);
        SiswaProfile::create([
            'user_id' => $dina->id,
            'nis' => '1125038',
            'nama_siswa' => 'Dina Ayu',
            'kelas' => 'XII RPL 1',
            'jenis_kelamin' => 'P',
        ]);

        $sari = User::create([
            'name' => 'Sari Dewi',
            'username' => 'sari',
            'identity_number' => '19860401',
            'email' => 'sari@sekolah.sch.id',
            'role' => 'guru',
            'status' => 'aktif',
            'password' => 'password',
            'last_login_at' => Carbon::create(2026, 11, 18, 7, 30),
        ]);
        GuruProfile::create([
            'user_id' => $sari->id,
            'nip' => '19860401',
            'nama_guru' => 'Sari Dewi',
            'jenis_kelamin' => 'P',
        ]);

        $arif = User::create([
            'name' => 'Arif Rahman',
            'username' => 'arif',
            'identity_number' => '19870819',
            'email' => 'arif@sekolah.sch.id',
            'role' => 'guru',
            'status' => 'aktif',
            'password' => 'password',
            'last_login_at' => Carbon::create(2026, 11, 17, 11, 5),
        ]);
        GuruProfile::create([
            'user_id' => $arif->id,
            'nip' => '19870819',
            'nama_guru' => 'Arif Rahman',
            'jenis_kelamin' => 'L',
        ]);

        $budi = User::create([
            'name' => 'Budi Santoso',
            'username' => 'budi',
            'identity_number' => '19850212',
            'email' => 'budi@sekolah.sch.id',
            'role' => 'sarpras',
            'status' => 'aktif',
            'password' => 'password',
            'last_login_at' => Carbon::create(2026, 11, 18, 7, 50),
        ]);
        SarprasProfile::create([
            'user_id' => $budi->id,
            'kode_sarpras' => 'SPR-001',
            'nama_sarpras' => 'Budi Santoso',
        ]);

        $rina = User::create([
            'name' => 'Rina Wulandari',
            'username' => 'rina',
            'identity_number' => '19840105',
            'email' => 'rina@sekolah.sch.id',
            'role' => 'admin_sistem',
            'status' => 'aktif',
            'password' => 'password',
            'last_login_at' => Carbon::create(2026, 11, 18, 7, 45),
        ]);

        $gedungA = Gedung::create(['kode_gedung' => 'A', 'nama_gedung' => 'Gedung A', 'jumlah_lantai' => 2]);
        $gedungB = Gedung::create(['kode_gedung' => 'B', 'nama_gedung' => 'Gedung B', 'jumlah_lantai' => 2]);
        $gedungC = Gedung::create(['kode_gedung' => 'C', 'nama_gedung' => 'Gedung C', 'jumlah_lantai' => 1]);

        $jenisKelas = JenisRuangan::create(['nama_jenis' => 'Ruang Kelas']);
        $jenisLab = JenisRuangan::create(['nama_jenis' => 'Laboratorium']);
        $jenisPerpus = JenisRuangan::create(['nama_jenis' => 'Perpustakaan']);
        $jenisGuru = JenisRuangan::create(['nama_jenis' => 'Ruang Guru']);
        $jenisUmum = JenisRuangan::create(['nama_jenis' => 'Fasilitas Umum']);

        // Gedung A Lantai 1 (matches Figma interactive map exactly)
        $rA101 = Ruangan::create([
            'gedung_id' => $gedungA->id,
            'jenis_ruangan_id' => $jenisKelas->id,
            'kode_ruangan' => 'A.101',
            'nama_ruangan' => 'Kelas X IPA 1',
            'lantai' => 1,
            'kondisi_ruangan' => 'baik',
            'penanggung_jawab' => 'Bapak Arif',
            'baris_posisi' => 'utara',
            'urutan' => 1,
        ]);

        $rA102 = Ruangan::create([
            'gedung_id' => $gedungA->id,
            'jenis_ruangan_id' => $jenisKelas->id,
            'kode_ruangan' => 'A.102',
            'nama_ruangan' => 'Kelas XI IPA 1',
            'lantai' => 1,
            'kondisi_ruangan' => 'perbaikan',
            'penanggung_jawab' => 'Ibu Sari',
            'baris_posisi' => 'utara',
            'urutan' => 2,
        ]);

        $rA103 = Ruangan::create([
            'gedung_id' => $gedungA->id,
            'jenis_ruangan_id' => $jenisKelas->id,
            'kode_ruangan' => 'A.103',
            'nama_ruangan' => 'Kelas XII IPA 1',
            'lantai' => 1,
            'kondisi_ruangan' => 'baik',
            'penanggung_jawab' => 'Ibu Dewi',
            'baris_posisi' => 'utara',
            'urutan' => 3,
        ]);

        $rA104 = Ruangan::create([
            'gedung_id' => $gedungA->id,
            'jenis_ruangan_id' => $jenisPerpus->id,
            'kode_ruangan' => 'A.104',
            'nama_ruangan' => 'Perpustakaan',
            'lantai' => 1,
            'kondisi_ruangan' => 'baik',
            'penanggung_jawab' => 'Ibu Ratna',
            'baris_posisi' => 'selatan',
            'urutan' => 1,
        ]);

        $rA105 = Ruangan::create([
            'gedung_id' => $gedungA->id,
            'jenis_ruangan_id' => $jenisLab->id,
            'kode_ruangan' => 'A.105',
            'nama_ruangan' => 'Laboratorium IPA',
            'lantai' => 1,
            'kondisi_ruangan' => 'rusak_berat',
            'penanggung_jawab' => 'Bapak Hendra',
            'baris_posisi' => 'selatan',
            'urutan' => 2,
        ]);

        $rA106 = Ruangan::create([
            'gedung_id' => $gedungA->id,
            'jenis_ruangan_id' => $jenisGuru->id,
            'kode_ruangan' => 'A.106',
            'nama_ruangan' => 'Ruang Guru',
            'lantai' => 1,
            'kondisi_ruangan' => 'baik',
            'penanggung_jawab' => 'Ibu Sari',
            'baris_posisi' => 'selatan',
            'urutan' => 3,
        ]);

        // Gedung A Lantai 2
        $rA201 = Ruangan::create([
            'gedung_id' => $gedungA->id,
            'jenis_ruangan_id' => $jenisLab->id,
            'kode_ruangan' => 'A.201',
            'nama_ruangan' => 'Lab Komputer RPL',
            'lantai' => 2,
            'kondisi_ruangan' => 'baik',
            'penanggung_jawab' => 'Bapak Dimas',
            'baris_posisi' => 'utara',
            'urutan' => 1,
        ]);

        $rA202 = Ruangan::create([
            'gedung_id' => $gedungA->id,
            'jenis_ruangan_id' => $jenisKelas->id,
            'kode_ruangan' => 'A.202',
            'nama_ruangan' => 'Kelas XI RPL 1',
            'lantai' => 2,
            'kondisi_ruangan' => 'baik',
            'penanggung_jawab' => 'Ibu Maya',
            'baris_posisi' => 'utara',
            'urutan' => 2,
        ]);

        $rA203 = Ruangan::create([
            'gedung_id' => $gedungA->id,
            'jenis_ruangan_id' => $jenisLab->id,
            'kode_ruangan' => 'A.203',
            'nama_ruangan' => 'Ruang Multimedia',
            'lantai' => 2,
            'kondisi_ruangan' => 'perbaikan',
            'penanggung_jawab' => 'Bapak Fajar',
            'baris_posisi' => 'selatan',
            'urutan' => 1,
        ]);

        // Gedung B
        $rB101 = Ruangan::create([
            'gedung_id' => $gedungB->id,
            'jenis_ruangan_id' => $jenisKelas->id,
            'kode_ruangan' => 'B.101',
            'nama_ruangan' => 'Kelas X TKJ 1',
            'lantai' => 1,
            'kondisi_ruangan' => 'baik',
            'penanggung_jawab' => 'Bapak Teguh',
            'baris_posisi' => 'utara',
            'urutan' => 1,
        ]);

        $rB102 = Ruangan::create([
            'gedung_id' => $gedungB->id,
            'jenis_ruangan_id' => $jenisLab->id,
            'kode_ruangan' => 'B.102',
            'nama_ruangan' => 'Bengkel TKJ',
            'lantai' => 1,
            'kondisi_ruangan' => 'perbaikan',
            'penanggung_jawab' => 'Bapak Rizal',
            'baris_posisi' => 'selatan',
            'urutan' => 1,
        ]);

        $rB201 = Ruangan::create([
            'gedung_id' => $gedungB->id,
            'jenis_ruangan_id' => $jenisLab->id,
            'kode_ruangan' => 'B.201',
            'nama_ruangan' => 'Studio DKV',
            'lantai' => 2,
            'kondisi_ruangan' => 'baik',
            'penanggung_jawab' => 'Ibu Nisa',
            'baris_posisi' => 'utara',
            'urutan' => 1,
        ]);

        // Gedung C
        $rC101 = Ruangan::create([
            'gedung_id' => $gedungC->id,
            'jenis_ruangan_id' => $jenisUmum->id,
            'kode_ruangan' => 'C.101',
            'nama_ruangan' => 'Aula Serbaguna',
            'lantai' => 1,
            'kondisi_ruangan' => 'baik',
            'penanggung_jawab' => 'Bapak Budi',
            'baris_posisi' => 'utara',
            'urutan' => 1,
        ]);

        $rC102 = Ruangan::create([
            'gedung_id' => $gedungC->id,
            'jenis_ruangan_id' => $jenisUmum->id,
            'kode_ruangan' => 'C.102',
            'nama_ruangan' => 'Ruang UKS',
            'lantai' => 1,
            'kondisi_ruangan' => 'baik',
            'penanggung_jawab' => 'Ibu Lia',
            'baris_posisi' => 'selatan',
            'urutan' => 1,
        ]);

        $katElektronik = Kategori::create(['nama_kategori' => 'Elektronik']);
        $katFurnitur = Kategori::create(['nama_kategori' => 'Furnitur']);
        $katPerlengkapan = Kategori::create(['nama_kategori' => 'Perlengkapan']);

        // Assets in Kelas XI IPA 1 (matches Figma)
        $proyektor = Asset::create([
            'ruangan_id' => $rA102->id,
            'kategori_id' => $katElektronik->id,
            'kode_asset' => 'AST-024',
            'nama_asset' => 'Proyektor Epson',
            'jumlah' => 1,
            'kondisi_asset' => 'rusak_sedang',
            'keterangan' => 'Terpasang di plafon tengah kelas XI IPA 1',
        ]);

        $mejaSiswa = Asset::create([
            'ruangan_id' => $rA102->id,
            'kategori_id' => $katFurnitur->id,
            'kode_asset' => 'AST-025',
            'nama_asset' => 'Meja siswa',
            'jumlah' => 30,
            'kondisi_asset' => 'baik',
            'keterangan' => 'Meja kayu standar kelas',
        ]);

        Asset::create([
            'ruangan_id' => $rA102->id,
            'kategori_id' => $katPerlengkapan->id,
            'kode_asset' => 'AST-026',
            'nama_asset' => 'Papan tulis',
            'jumlah' => 1,
            'kondisi_asset' => 'baik',
            'keterangan' => 'Whiteboard magnetik ukuran besar',
        ]);

        $kursiA102 = Asset::create([
            'ruangan_id' => $rA102->id,
            'kategori_id' => $katFurnitur->id,
            'kode_asset' => 'AST-027',
            'nama_asset' => 'Kursi siswa',
            'jumlah' => 30,
            'kondisi_asset' => 'baik',
            'keterangan' => 'Kursi rangka besi kelas XI IPA 1',
        ]);

        // Assets in other rooms
        $kursiA101 = Asset::create([
            'ruangan_id' => $rA101->id,
            'kategori_id' => $katFurnitur->id,
            'kode_asset' => 'AST-011',
            'nama_asset' => 'Kursi siswa',
            'jumlah' => 32,
            'kondisi_asset' => 'rusak_ringan',
            'keterangan' => 'Satu kursi perlu pengencangan baut',
        ]);

        Asset::create([
            'ruangan_id' => $rA101->id,
            'kategori_id' => $katElektronik->id,
            'kode_asset' => 'AST-012',
            'nama_asset' => 'AC Split 1.5 PK',
            'jumlah' => 2,
            'kondisi_asset' => 'baik',
        ]);

        Asset::create([
            'ruangan_id' => $rA103->id,
            'kategori_id' => $katFurnitur->id,
            'kode_asset' => 'AST-031',
            'nama_asset' => 'Set meja & kursi kelas',
            'jumlah' => 32,
            'kondisi_asset' => 'baik',
        ]);

        $lampuPerpus = Asset::create([
            'ruangan_id' => $rA104->id,
            'kategori_id' => $katElektronik->id,
            'kode_asset' => 'AST-041',
            'nama_asset' => 'Lampu LED',
            'jumlah' => 12,
            'kondisi_asset' => 'baik',
            'keterangan' => 'Panel LED langit-langit perpustakaan',
        ]);

        Asset::create([
            'ruangan_id' => $rA104->id,
            'kategori_id' => $katFurnitur->id,
            'kode_asset' => 'AST-042',
            'nama_asset' => 'Rak buku kayu jati',
            'jumlah' => 14,
            'kondisi_asset' => 'baik',
        ]);

        $atapLab = Asset::create([
            'ruangan_id' => $rA105->id,
            'kategori_id' => $katPerlengkapan->id,
            'kode_asset' => 'AST-051',
            'nama_asset' => 'Plafon & Atap Lab',
            'jumlah' => 1,
            'kondisi_asset' => 'rusak_berat',
            'keterangan' => 'Rembesan air hujan di sisi barat lab',
        ]);

        Asset::create([
            'ruangan_id' => $rA105->id,
            'kategori_id' => $katPerlengkapan->id,
            'kode_asset' => 'AST-052',
            'nama_asset' => 'Meja praktikum kimia',
            'jumlah' => 8,
            'kondisi_asset' => 'baik',
        ]);

        Asset::create([
            'ruangan_id' => $rA106->id,
            'kategori_id' => $katElektronik->id,
            'kode_asset' => 'AST-061',
            'nama_asset' => 'Printer Epson L3210',
            'jumlah' => 2,
            'kondisi_asset' => 'baik',
        ]);

        Asset::create([
            'ruangan_id' => $rA201->id,
            'kategori_id' => $katElektronik->id,
            'kode_asset' => 'AST-071',
            'nama_asset' => 'PC Workstation RPL',
            'jumlah' => 36,
            'kondisi_asset' => 'baik',
        ]);

        Asset::create([
            'ruangan_id' => $rA202->id,
            'kategori_id' => $katFurnitur->id,
            'kode_asset' => 'AST-075',
            'nama_asset' => 'Meja & kursi RPL',
            'jumlah' => 34,
            'kondisi_asset' => 'baik',
        ]);

        $speakerA203 = Asset::create([
            'ruangan_id' => $rA203->id,
            'kategori_id' => $katElektronik->id,
            'kode_asset' => 'AST-081',
            'nama_asset' => 'Audio Mixer & Speaker',
            'jumlah' => 2,
            'kondisi_asset' => 'rusak_sedang',
        ]);

        Asset::create([
            'ruangan_id' => $rB101->id,
            'kategori_id' => $katFurnitur->id,
            'kode_asset' => 'AST-091',
            'nama_asset' => 'Meja belajar TKJ',
            'jumlah' => 32,
            'kondisi_asset' => 'baik',
        ]);

        $routerB102 = Asset::create([
            'ruangan_id' => $rB102->id,
            'kategori_id' => $katElektronik->id,
            'kode_asset' => 'AST-095',
            'nama_asset' => 'Rack Server & Switch',
            'jumlah' => 4,
            'kondisi_asset' => 'rusak_ringan',
        ]);

        Asset::create([
            'ruangan_id' => $rB201->id,
            'kategori_id' => $katElektronik->id,
            'kode_asset' => 'AST-101',
            'nama_asset' => 'Pen Display Wacom',
            'jumlah' => 20,
            'kondisi_asset' => 'baik',
        ]);

        Asset::create([
            'ruangan_id' => $rC101->id,
            'kategori_id' => $katPerlengkapan->id,
            'kode_asset' => 'AST-111',
            'nama_asset' => 'Kursi aula lipat',
            'jumlah' => 120,
            'kondisi_asset' => 'baik',
        ]);

        Asset::create([
            'ruangan_id' => $rC102->id,
            'kategori_id' => $katPerlengkapan->id,
            'kode_asset' => 'AST-121',
            'nama_asset' => 'Tempat tidur pemeriksaan',
            'jumlah' => 4,
            'kondisi_asset' => 'baik',
        ]);

        // Reports (November + October + September 2026)
        $lpr18 = LaporanKerusakan::create([
            'kode_laporan' => 'LPR-2026-018',
            'user_id' => $nadia->id,
            'ruangan_id' => $rA102->id,
            'asset_id' => $proyektor->id,
            'judul_laporan' => 'Proyektor tidak menampilkan gambar',
            'deskripsi' => 'Proyektor menyala, tetapi gambar tidak muncul di layar. Sudah mencoba mengganti kabel HDMI.',
            'tingkat_kerusakan' => 'sedang',
            'status_verifikasi' => 'terverifikasi',
            'status_perbaikan' => 'diproses',
            'catatan_tindak_lanjut' => 'Pemeriksaan kabel dan port HDMI dijadwalkan hari ini pukul 10.00 oleh teknisi sekolah.',
            'tanggal_laporan' => Carbon::create(2026, 11, 18, 8, 40),
            'verified_at' => Carbon::create(2026, 11, 18, 9, 0),
            'processed_at' => Carbon::create(2026, 11, 18, 9, 15),
        ]);

        LaporanKerusakan::create([
            'kode_laporan' => 'LPR-2026-017',
            'user_id' => $ahmad->id,
            'ruangan_id' => $rA105->id,
            'asset_id' => $atapLab->id,
            'judul_laporan' => 'Atap bocor',
            'deskripsi' => 'Air menetes dari plafon di atas meja praktikum sisi barat saat hujan deras.',
            'tingkat_kerusakan' => 'berat',
            'status_verifikasi' => 'menunggu',
            'status_perbaikan' => 'menunggu',
            'tanggal_laporan' => Carbon::create(2026, 11, 17, 13, 10),
        ]);

        LaporanKerusakan::create([
            'kode_laporan' => 'LPR-2026-016',
            'user_id' => $sari->id,
            'ruangan_id' => $rA101->id,
            'asset_id' => $kursiA101->id,
            'judul_laporan' => 'Kursi siswa',
            'deskripsi' => 'Baut penyangga kursi baris depan nomor 3 longgar dan goyang saat diduduki.',
            'tingkat_kerusakan' => 'ringan',
            'status_verifikasi' => 'menunggu',
            'status_perbaikan' => 'menunggu',
            'tanggal_laporan' => Carbon::create(2026, 11, 16, 10, 25),
        ]);

        LaporanKerusakan::create([
            'kode_laporan' => 'LPR-2026-015',
            'user_id' => $arif->id,
            'ruangan_id' => $rA203->id,
            'asset_id' => $speakerA203->id,
            'judul_laporan' => 'Audio mixer berdengung',
            'deskripsi' => 'Output speaker mengeluarkan suara dengung konstan saat disambungkan ke mikrofon.',
            'tingkat_kerusakan' => 'sedang',
            'status_verifikasi' => 'menunggu',
            'status_perbaikan' => 'menunggu',
            'tanggal_laporan' => Carbon::create(2026, 11, 15, 16, 0),
        ]);

        $lpr14 = LaporanKerusakan::create([
            'kode_laporan' => 'LPR-2026-014',
            'user_id' => $nadia->id,
            'ruangan_id' => $rA104->id,
            'asset_id' => $lampuPerpus->id,
            'judul_laporan' => 'Lampu LED',
            'deskripsi' => 'Dua buah lampu panel LED di area baca selatan padam.',
            'tingkat_kerusakan' => 'ringan',
            'status_verifikasi' => 'terverifikasi',
            'status_perbaikan' => 'selesai',
            'catatan_tindak_lanjut' => 'Lampu LED sudah diganti unit baru dan berfungsi normal.',
            'tanggal_laporan' => Carbon::create(2026, 11, 15, 9, 10),
            'verified_at' => Carbon::create(2026, 11, 15, 10, 0),
            'processed_at' => Carbon::create(2026, 11, 15, 13, 0),
            'completed_at' => Carbon::create(2026, 11, 16, 14, 30),
        ]);

        LaporanKerusakan::create([
            'kode_laporan' => 'LPR-2026-013',
            'user_id' => $ahmad->id,
            'ruangan_id' => $rB102->id,
            'asset_id' => $routerB102->id,
            'judul_laporan' => 'Kipas rack server bising',
            'deskripsi' => 'Kipas pendingin rack server mengeluarkan bunyi getaran tinggi.',
            'tingkat_kerusakan' => 'ringan',
            'status_verifikasi' => 'terverifikasi',
            'status_perbaikan' => 'diproses',
            'catatan_tindak_lanjut' => 'Pembersihan debu dan penggantian kipas dijadwalkan.',
            'tanggal_laporan' => Carbon::create(2026, 11, 12, 11, 0),
            'verified_at' => Carbon::create(2026, 11, 12, 13, 0),
            'processed_at' => Carbon::create(2026, 11, 13, 9, 0),
        ]);

        LaporanKerusakan::create([
            'kode_laporan' => 'LPR-2026-009',
            'user_id' => $nadia->id,
            'ruangan_id' => $rA102->id,
            'asset_id' => $kursiA102->id,
            'judul_laporan' => 'Kursi siswa',
            'deskripsi' => 'Sandaran kursi belakang terlepas paku kelingnya.',
            'tingkat_kerusakan' => 'ringan',
            'status_verifikasi' => 'terverifikasi',
            'status_perbaikan' => 'selesai',
            'catatan_tindak_lanjut' => 'Sandaran sudah dipasang ulang.',
            'tanggal_laporan' => Carbon::create(2026, 11, 10, 8, 20),
            'verified_at' => Carbon::create(2026, 11, 10, 9, 30),
            'processed_at' => Carbon::create(2026, 11, 10, 11, 0),
            'completed_at' => Carbon::create(2026, 11, 11, 15, 0),
        ]);

        // Historical October & September reports for analytics chart
        LaporanKerusakan::create([
            'kode_laporan' => 'LPR-2026-008',
            'user_id' => $sari->id,
            'ruangan_id' => $rA103->id,
            'asset_id' => $mejaSiswa->id,
            'judul_laporan' => 'Engsel pintu kelas berdecit',
            'deskripsi' => 'Engsel pintu masuk perlu pelumasan.',
            'tingkat_kerusakan' => 'ringan',
            'status_verifikasi' => 'terverifikasi',
            'status_perbaikan' => 'selesai',
            'tanggal_laporan' => Carbon::create(2026, 10, 21, 9, 0),
            'verified_at' => Carbon::create(2026, 10, 21, 10, 0),
            'processed_at' => Carbon::create(2026, 10, 21, 11, 0),
            'completed_at' => Carbon::create(2026, 10, 22, 14, 0),
        ]);

        LaporanKerusakan::create([
            'kode_laporan' => 'LPR-2026-007',
            'user_id' => $arif->id,
            'ruangan_id' => $rA201->id,
            'asset_id' => $proyektor->id,
            'judul_laporan' => 'Kabel LAN meja 12 putus',
            'deskripsi' => 'Konektor RJ45 patah dan perlu crimping ulang.',
            'tingkat_kerusakan' => 'ringan',
            'status_verifikasi' => 'terverifikasi',
            'status_perbaikan' => 'selesai',
            'tanggal_laporan' => Carbon::create(2026, 10, 14, 13, 0),
            'verified_at' => Carbon::create(2026, 10, 14, 14, 0),
            'processed_at' => Carbon::create(2026, 10, 14, 15, 0),
            'completed_at' => Carbon::create(2026, 10, 15, 10, 0),
        ]);

        LaporanKerusakan::create([
            'kode_laporan' => 'LPR-2026-004',
            'user_id' => $ahmad->id,
            'ruangan_id' => $rC101->id,
            'asset_id' => $lampuPerpus->id,
            'judul_laporan' => 'Lampu panggung aula redup',
            'deskripsi' => 'Satu lampu sorot aula mati.',
            'tingkat_kerusakan' => 'ringan',
            'status_verifikasi' => 'terverifikasi',
            'status_perbaikan' => 'selesai',
            'tanggal_laporan' => Carbon::create(2026, 9, 19, 10, 0),
            'verified_at' => Carbon::create(2026, 9, 19, 11, 0),
            'processed_at' => Carbon::create(2026, 9, 19, 13, 0),
            'completed_at' => Carbon::create(2026, 9, 20, 15, 0),
        ]);

        // Notifications for Nadia (matches Figma exactly)
        Notifikasi::create([
            'user_id' => $nadia->id,
            'laporan_id' => $lpr18->id,
            'judul' => 'Perbaikan sedang berlangsung',
            'deskripsi' => 'Proyektor di Kelas XI IPA 1 sedang ditangani tim Sarpras.',
            'status' => 'proses',
            'is_read' => false,
            'tanggal' => Carbon::create(2026, 11, 18, 9, 15),
        ]);

        Notifikasi::create([
            'user_id' => $nadia->id,
            'laporan_id' => $lpr14->id,
            'judul' => 'Laporan telah selesai',
            'deskripsi' => 'Lampu di Perpustakaan sudah diganti dan dapat digunakan.',
            'status' => 'selesai',
            'is_read' => false,
            'tanggal' => Carbon::create(2026, 11, 16, 14, 30),
        ]);

        Notifikasi::create([
            'user_id' => $nadia->id,
            'laporan_id' => $lpr18->id,
            'judul' => 'Laporan diterima',
            'deskripsi' => 'Terima kasih. Laporan Anda masuk ke antrean verifikasi.',
            'status' => 'info',
            'is_read' => true,
            'tanggal' => Carbon::create(2026, 11, 18, 8, 40),
        ]);

        // Notification for Sarpras
        Notifikasi::create([
            'user_id' => $budi->id,
            'laporan_id' => null,
            'judul' => 'Laporan baru menunggu verifikasi',
            'deskripsi' => 'Atap bocor di Laboratorium IPA (Berat) dan 2 laporan lainnya perlu ditinjau.',
            'status' => 'proses',
            'is_read' => false,
            'tanggal' => Carbon::create(2026, 11, 18, 8, 0),
        ]);

        // Maintenance schedule for calendar
        JadwalPemeliharaan::create([
            'ruangan_id' => $rA102->id,
            'judul' => 'Pemeriksaan proyektor',
            'waktu' => '10.00–11.00',
            'tanggal' => Carbon::create(2026, 11, 18),
        ]);

        JadwalPemeliharaan::create([
            'ruangan_id' => $rA105->id,
            'judul' => 'Inspeksi atap & plafon lab',
            'waktu' => '13.30–15.00',
            'tanggal' => Carbon::create(2026, 11, 24),
        ]);

        JadwalPemeliharaan::create([
            'ruangan_id' => $rB102->id,
            'judul' => 'Servis rack server TKJ',
            'waktu' => '09.00–10.30',
            'tanggal' => Carbon::create(2026, 11, 27),
        ]);

        // Activity logs for Admin Sistem
        AktivitasLog::create([
            'user_id' => $rina->id,
            'deskripsi' => 'Peran Budi Santoso diperbarui ke Sarpras',
            'created_at' => Carbon::create(2026, 11, 18, 9, 30),
            'updated_at' => Carbon::create(2026, 11, 18, 9, 30),
        ]);

        AktivitasLog::create([
            'user_id' => $rina->id,
            'deskripsi' => 'Akun siswa Nadia Putri diaktifkan',
            'created_at' => Carbon::create(2026, 11, 18, 8, 15),
            'updated_at' => Carbon::create(2026, 11, 18, 8, 15),
        ]);

        AktivitasLog::create([
            'user_id' => $rina->id,
            'deskripsi' => 'Pengaturan tahun ajaran diperbarui',
            'created_at' => Carbon::create(2026, 11, 17, 15, 20),
            'updated_at' => Carbon::create(2026, 11, 17, 15, 20),
        ]);
    }
}
