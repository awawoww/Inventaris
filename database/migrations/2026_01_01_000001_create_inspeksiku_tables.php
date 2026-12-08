<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('username')->unique()->after('name');
            $table->string('identity_number')->nullable()->after('username');
            $table->string('role')->default('siswa')->after('identity_number');
            $table->string('status')->default('aktif')->after('role');
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
        });

        Schema::create('siswa_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nis')->unique();
            $table->string('nama_siswa');
            $table->string('kelas');
            $table->string('jenis_kelamin')->default('L');
            $table->timestamps();
        });

        Schema::create('guru_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nip')->unique();
            $table->string('nama_guru');
            $table->string('jenis_kelamin')->default('L');
            $table->timestamps();
        });

        Schema::create('sarpras_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode_sarpras')->unique();
            $table->string('nama_sarpras');
            $table->timestamps();
        });

        Schema::create('gedungs', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_gedung')->unique();
            $table->string('nama_gedung');
            $table->unsignedTinyInteger('jumlah_lantai')->default(1);
            $table->timestamps();
        });

        Schema::create('jenis_ruangans', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_jenis');
            $table->timestamps();
        });

        Schema::create('ruangans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('gedung_id')->constrained('gedungs')->cascadeOnDelete();
            $table->foreignId('jenis_ruangan_id')->constrained('jenis_ruangans')->cascadeOnDelete();
            $table->string('kode_ruangan')->unique();
            $table->string('nama_ruangan');
            $table->unsignedTinyInteger('lantai')->default(1);
            $table->string('kondisi_ruangan')->default('baik');
            $table->string('penanggung_jawab')->nullable();
            $table->string('baris_posisi')->default('utara');
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });

        Schema::create('kategoris', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_kategori');
            $table->timestamps();
        });

        Schema::create('assets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('ruangan_id')->constrained('ruangans')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategoris')->cascadeOnDelete();
            $table->string('kode_asset')->unique();
            $table->string('nama_asset');
            $table->unsignedInteger('jumlah')->default(1);
            $table->string('kondisi_asset')->default('baik');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('laporan_kerusakans', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_laporan')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('ruangan_id')->constrained('ruangans')->cascadeOnDelete();
            $table->foreignId('asset_id')->nullable()->constrained('assets')->nullOnDelete();
            $table->string('judul_laporan');
            $table->text('deskripsi');
            $table->string('tingkat_kerusakan')->default('sedang');
            $table->string('foto_bukti')->nullable();
            $table->string('status_verifikasi')->default('menunggu');
            $table->string('status_perbaikan')->default('menunggu');
            $table->text('catatan_tindak_lanjut')->nullable();
            $table->timestamp('tanggal_laporan')->useCurrent();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('notifikasis', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('laporan_id')->nullable()->constrained('laporan_kerusakans')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('status')->default('info');
            $table->boolean('is_read')->default(false);
            $table->timestamp('tanggal')->useCurrent();
            $table->timestamps();
        });

        Schema::create('jadwal_pemeliharaans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('ruangan_id')->constrained('ruangans')->cascadeOnDelete();
            $table->string('judul');
            $table->string('waktu')->default('10.00–11.00');
            $table->date('tanggal');
            $table->timestamps();
        });

        Schema::create('pengaturan_sistems', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_sekolah')->default('SMKN 11 Bandung');
            $table->string('tahun_ajaran')->default('2026 / 2027');
            $table->string('nama_aplikasi')->default('InspeksiKu — Sistem Inventaris Sekolah');
            $table->boolean('notifikasi_privat')->default(true);
            $table->timestamps();
        });

        Schema::create('aktivitas_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('deskripsi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aktivitas_logs');
        Schema::dropIfExists('pengaturan_sistems');
        Schema::dropIfExists('jadwal_pemeliharaans');
        Schema::dropIfExists('notifikasis');
        Schema::dropIfExists('laporan_kerusakans');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('kategoris');
        Schema::dropIfExists('ruangans');
        Schema::dropIfExists('jenis_ruangans');
        Schema::dropIfExists('gedungs');
        Schema::dropIfExists('sarpras_profiles');
        Schema::dropIfExists('guru_profiles');
        Schema::dropIfExists('siswa_profiles');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['username', 'identity_number', 'role', 'status', 'last_login_at']);
        });
    }
};
