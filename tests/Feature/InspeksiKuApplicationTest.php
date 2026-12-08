<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Gedung;
use App\Models\JenisRuangan;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\PengaturanSistem;
use App\Models\Ruangan;
use App\Models\User;
use Database\Seeders\InspeksiKuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InspeksiKuApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(InspeksiKuSeeder::class);
    }

    public function test_beranda_renders_and_supports_search(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('Kelola Aset & Laporkan Kerusakan Fasilitas Sekolah Lebih Cepat.');
        $response->assertSee('Siswa / Guru');
        $response->assertSee('Sarpras');
        $response->assertSee('Admin Sistem');

        $searchResponse = $this->get('/?q=Proyektor');
        $searchResponse->assertOk();
        $searchResponse->assertSee('Proyektor Epson');
    }

    public function test_login_and_role_access_control(): void
    {
        $this->get('/pengguna')->assertRedirect('/login');

        // Nonaktif user cannot log in
        $this->post('/login', [
            'identity' => 'dina',
            'password' => 'password',
        ])->assertSessionHasErrors('identity');

        // Aktif siswa logs in and is redirected to pengguna dashboard
        $this->post('/login', [
            'identity' => 'nadia',
            'password' => 'password',
        ])->assertRedirect('/pengguna');

        $this->get('/pengguna')->assertOk()->assertSee('Selamat pagi, Nadia.');

        // Siswa cannot access sarpras or admin routes
        $this->get('/sarpras')->assertRedirect('/pengguna');
        $this->get('/admin')->assertRedirect('/pengguna');
    }

    public function test_all_pengguna_pages_render_separately(): void
    {
        $nadia = User::where('username', 'nadia')->firstOrFail();
        $sari = User::where('username', 'sari')->firstOrFail();

        $this->actingAs($nadia)->get('/pengguna')
            ->assertOk()
            ->assertSee('DASHBOARD SISWA')
            ->assertDontSee('Siswa / Guru')
            ->assertSee('Laporan terbaru saya');

        $this->actingAs($sari)->get('/pengguna')
            ->assertOk()
            ->assertSee('DASHBOARD GURU')
            ->assertDontSee('Siswa / Guru');

        $this->actingAs($nadia)->get('/pengguna/denah')->assertOk()->assertSee('Denah Sekolah Interaktif')->assertDontSee('Siswa / Guru');
        $this->actingAs($nadia)->get('/pengguna/aset')->assertOk()->assertSee('Aset & Fasilitas')->assertDontSee('Siswa / Guru');
        $this->actingAs($nadia)->get('/pengguna/buat-laporan')->assertOk()->assertSee('Formulir pelaporan')->assertDontSee('Siswa / Guru');
        $this->actingAs($nadia)->get('/pengguna/laporan')->assertOk()->assertSee('Riwayat status')->assertDontSee('Siswa / Guru');
        $this->actingAs($nadia)->get('/pengguna/notifikasi')->assertOk()->assertSee('Privat · Hanya untuk Anda')->assertDontSee('Siswa / Guru');
        $this->actingAs($nadia)->get('/profil')->assertOk()->assertSee('Profil Saya')->assertDontSee('Siswa / Guru');
    }

    public function test_pengguna_can_submit_and_cancel_damage_report(): void
    {
        Storage::fake('public');
        $nadia = User::where('username', 'nadia')->firstOrFail();
        $ruangan = Ruangan::where('kode_ruangan', 'A.102')->firstOrFail();
        $asset = Asset::where('kode_asset', 'AST-024')->firstOrFail();

        $response = $this->actingAs($nadia)->post('/pengguna/laporan', [
            'ruangan_id' => $ruangan->id,
            'asset_id' => $asset->id,
            'tingkat_kerusakan' => 'sedang',
            'deskripsi' => 'Layar proyektor berkedip merah setiap 5 menit.',
            'foto_bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $laporan = LaporanKerusakan::where('deskripsi', 'Layar proyektor berkedip merah setiap 5 menit.')->first();
        $this->assertNotNull($laporan);
        $response->assertRedirect(route('pengguna.laporan', ['laporan_id' => $laporan->id]));
        $this->assertSame('menunggu', $laporan->status_perbaikan);
        Storage::disk('public')->assertExists($laporan->foto_bukti);

        // Cancel pending report
        $this->actingAs($nadia)
            ->patch('/pengguna/laporan/'.$laporan->id.'/batalkan')
            ->assertRedirect(route('pengguna.laporan'));

        $this->assertSame('dibatalkan', $laporan->fresh()->status_perbaikan);
    }

    public function test_sarpras_pages_and_workflows(): void
    {
        $budi = User::where('username', 'budi')->firstOrFail();
        $this->actingAs($budi)->get('/sarpras')->assertOk()->assertSee('Ruang terjaga, sekolah berdaya.');
        $this->actingAs($budi)->get('/sarpras/ruangan')->assertOk()->assertSee('Indikator ruangan');
        $this->actingAs($budi)->get('/sarpras/aset')->assertOk()->assertSee('Tambah Aset Inventaris');
        $this->actingAs($budi)->get('/sarpras/laporan')->assertOk()->assertSee('Verifikasi & tindak lanjut');
        $this->actingAs($budi)->get('/sarpras/cetak-pdf')->assertOk()->assertSee('Rekap rapi, siap dibagikan.');

        $laporan = LaporanKerusakan::where('kode_laporan', 'LPR-2026-017')->firstOrFail();
        $this->actingAs($budi)->patch('/sarpras/laporan/'.$laporan->id, [
            'status_verifikasi' => 'terverifikasi',
            'status_perbaikan' => 'diproses',
            'catatan_tindak_lanjut' => 'Tim teknisi atap dijadwalkan besok pagi.',
        ])->assertRedirect(route('sarpras.laporan', ['laporan_id' => $laporan->id]));

        $laporan->refresh();
        $this->assertSame('terverifikasi', $laporan->status_verifikasi);
        $this->assertSame('diproses', $laporan->status_perbaikan);

        $ruangan = Ruangan::where('kode_ruangan', 'A.102')->firstOrFail();
        $this->actingAs($budi)->patch('/sarpras/ruangan/'.$ruangan->id.'/kondisi', [
            'kondisi_ruangan' => 'baik',
        ])->assertRedirect(route('sarpras.ruangan', ['indikator_ruangan_id' => $ruangan->id]));
        $this->assertSame('baik', $ruangan->fresh()->kondisi_ruangan);

        // CRUD Ruangan & Aset
        $gedung = Gedung::firstOrFail();
        $jenis = JenisRuangan::firstOrFail();
        $this->actingAs($budi)->post('/sarpras/ruangan', [
            'gedung_id' => $gedung->id,
            'jenis_ruangan_id' => $jenis->id,
            'kode_ruangan' => 'A.109',
            'nama_ruangan' => 'Ruang OSIS',
            'lantai' => 1,
            'kondisi_ruangan' => 'baik',
            'penanggung_jawab' => 'Pembina OSIS',
        ])->assertRedirect(route('sarpras.ruangan'));
        $this->assertDatabaseHas('ruangans', ['kode_ruangan' => 'A.109']);

        $kat = Kategori::firstOrFail();
        $this->actingAs($budi)->post('/sarpras/aset', [
            'ruangan_id' => $ruangan->id,
            'kategori_id' => $kat->id,
            'kode_asset' => 'AST-999',
            'nama_asset' => 'Speaker Kelas',
            'jumlah' => 2,
            'kondisi_asset' => 'baik',
        ])->assertRedirect(route('sarpras.aset'));
        $this->assertDatabaseHas('assets', ['kode_asset' => 'AST-999']);

        // PDF view renders
        $this->actingAs($budi)->get('/sarpras/laporan-pdf')
            ->assertOk()
            ->assertSee('REKAP INVENTARIS', false);
    }

    public function test_admin_sistem_pages_and_workflows(): void
    {
        $rina = User::where('username', 'rina')->firstOrFail();
        $this->actingAs($rina)->get('/admin')->assertOk()->assertSee('Akses tertata, kolaborasi terjaga.');
        $this->actingAs($rina)->get('/admin/pengguna')->assertOk()->assertSee('Detail pengguna');
        $this->actingAs($rina)->get('/admin/pengaturan')->assertOk()->assertSee('Pengaturan umum');

        // Create user
        $this->actingAs($rina)->post('/admin/pengguna', [
            'name' => 'Teguh Wijaya',
            'username' => 'teguh',
            'identity_number' => '1126090',
            'email' => 'teguh@sekolah.sch.id',
            'role' => 'siswa',
            'status' => 'aktif',
            'password' => 'rahasia123',
            'kelas' => 'XI RPL 2',
        ])->assertRedirect();

        $teguh = User::where('username', 'teguh')->firstOrFail();
        $this->assertSame('aktif', $teguh->status);

        // Update user
        $this->actingAs($rina)->put('/admin/pengguna/'.$teguh->id, [
            'name' => 'Teguh Wijaya',
            'identity_number' => '1126090',
            'email' => 'teguh@sekolah.sch.id',
            'role' => 'guru',
            'status' => 'nonaktif',
        ])->assertRedirect(route('admin.pengguna', ['user_id' => $teguh->id]));

        $this->assertSame('guru', $teguh->fresh()->role);
        $this->assertSame('nonaktif', $teguh->fresh()->status);

        // Update settings
        $this->actingAs($rina)->put('/admin/pengaturan', [
            'nama_sekolah' => 'SMKN 11 Bandung',
            'tahun_ajaran' => '2027 / 2028',
            'nama_aplikasi' => 'InspeksiKu — SMKN 11 Bandung',
            'notifikasi_privat' => '1',
        ])->assertRedirect(route('admin.pengaturan'));

        $this->assertSame('2027 / 2028', PengaturanSistem::current()->tahun_ajaran);
    }
}
