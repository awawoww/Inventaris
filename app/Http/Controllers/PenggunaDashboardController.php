<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Gedung;
use App\Models\JadwalPemeliharaan;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\Notifikasi;
use App\Models\Ruangan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PenggunaDashboardController extends Controller
{
    private function pelaporViewPrefix(): string
    {
        $role = auth()->user()?->role;

        return $role === 'guru' ? 'guru' : 'siswa';
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $gedungs = Gedung::orderBy('kode_gedung')->get();

        $myLaporans = LaporanKerusakan::with(['ruangan', 'asset'])
            ->where('user_id', $user->id)
            ->orderByDesc('tanggal_laporan')
            ->get();

        $notifikasis = Notifikasi::where('user_id', $user->id)
            ->orderByDesc('tanggal')
            ->limit(3)
            ->get();

        $jadwals = JadwalPemeliharaan::with('ruangan')
            ->orderBy('tanggal')
            ->limit(3)
            ->get();

        $ruangans = Ruangan::with('gedung')->orderBy('kode_ruangan')->get();

        return view($this->pelaporViewPrefix().'.dashboard', [
            'user' => $user,
            'stats' => [
                'total_ruangan' => $ruangans->count(),
                'total_gedung' => $gedungs->count(),
                'total_aset' => (int) Asset::sum('jumlah'),
                'laporan_saya' => $myLaporans->count(),
                'sedang_ditangani' => $myLaporans->whereIn('status_perbaikan', ['menunggu', 'diproses'])->count(),
                'selesai_diperbaiki' => $myLaporans->where('status_perbaikan', 'selesai')->count(),
            ],
            'kondisiSummary' => [
                'baik' => $ruangans->where('kondisi_ruangan', 'baik')->count(),
                'perbaikan' => $ruangans->where('kondisi_ruangan', 'perbaikan')->count(),
                'rusak_berat' => $ruangans->where('kondisi_ruangan', 'rusak_berat')->count(),
            ],
            'recentLaporans' => $myLaporans->take(4),
            'notifikasis' => $notifikasis,
            'unreadCount' => Notifikasi::where('user_id', $user->id)->where('is_read', false)->count(),
            'jadwals' => $jadwals,
        ]);
    }

    public function denah(Request $request): View
    {
        $gedungs = Gedung::orderBy('kode_gedung')->get();
        $selectedGedungId = $request->integer('gedung_id') ?: ($gedungs->first()?->id ?? 0);
        $selectedLantai = $request->integer('lantai') ?: 1;
        $selectedKondisi = (string) $request->query('kondisi', '');
        $search = trim((string) $request->query('q', ''));

        $ruanganQuery = Ruangan::with(['gedung', 'jenisRuangan', 'assets.kategori'])
            ->where('gedung_id', $selectedGedungId)
            ->where('lantai', $selectedLantai);

        if ($selectedKondisi !== '') {
            $ruanganQuery->where('kondisi_ruangan', $selectedKondisi);
        }

        if ($search !== '') {
            $ruanganQuery->where(function ($builder) use ($search): void {
                $builder->where('nama_ruangan', 'like', "%{$search}%")
                    ->orWhere('kode_ruangan', 'like', "%{$search}%")
                    ->orWhereHas('assets', function ($assetQuery) use ($search): void {
                        $assetQuery->where('nama_asset', 'like', "%{$search}%")
                            ->orWhere('kode_asset', 'like', "%{$search}%");
                    });
            });
        }

        $ruangans = $ruanganQuery->withCount('assets')->orderBy('kode_ruangan')->get();
        $allRuangans = Ruangan::with(['gedung', 'assets.kategori'])->orderBy('kode_ruangan')->get();

        $selectedRuanganId = $request->integer('ruangan_id');
        $selectedRuangan = $allRuangans->firstWhere('id', $selectedRuanganId)
            ?? $ruangans->first()
            ?? $allRuangans->first();

        $monthParam = (string) $request->query('bulan', '2026-11');
        try {
            $calendarMonth = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
        } catch (\Throwable) {
            $calendarMonth = Carbon::create(2026, 11, 1);
        }

        $jadwals = JadwalPemeliharaan::with('ruangan')
            ->whereBetween('tanggal', [$calendarMonth->copy()->startOfMonth(), $calendarMonth->copy()->endOfMonth()])
            ->orderBy('tanggal')
            ->get();

        return view($this->pelaporViewPrefix().'.denah', [
            'gedungs' => $gedungs,
            'selectedGedungId' => $selectedGedungId,
            'selectedLantai' => $selectedLantai,
            'selectedKondisi' => $selectedKondisi,
            'search' => $search,
            'ruangans' => $ruangans,
            'selectedRuangan' => $selectedRuangan,
            'calendarMonth' => $calendarMonth,
            'jadwals' => $jadwals,
        ]);
    }

    public function aset(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $ruanganId = $request->integer('ruangan_id');
        $kategoriId = $request->integer('kategori_id');
        $kondisi = (string) $request->query('kondisi', '');

        $assets = Asset::with(['ruangan.gedung', 'kategori'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('nama_asset', 'like', "%{$search}%")
                        ->orWhere('kode_asset', 'like', "%{$search}%")
                        ->orWhereHas('ruangan', fn ($r) => $r->where('nama_ruangan', 'like', "%{$search}%"));
                });
            })
            ->when($ruanganId > 0, fn ($query) => $query->where('ruangan_id', $ruanganId))
            ->when($kategoriId > 0, fn ($query) => $query->where('kategori_id', $kategoriId))
            ->when($kondisi !== '', fn ($query) => $query->where('kondisi_asset', $kondisi))
            ->orderBy('kode_asset')
            ->paginate(10)
            ->withQueryString();

        return view($this->pelaporViewPrefix().'.aset', [
            'assets' => $assets,
            'ruangans' => Ruangan::with('gedung')->orderBy('kode_ruangan')->get(),
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
            'search' => $search,
            'ruanganId' => $ruanganId,
            'kategoriId' => $kategoriId,
            'kondisi' => $kondisi,
        ]);
    }

    public function createLaporan(Request $request): View
    {
        $allRuangans = Ruangan::with(['gedung', 'assets'])->orderBy('kode_ruangan')->get();
        $selectedRuanganId = $request->integer('ruangan_id') ?: ($allRuangans->firstWhere('kode_ruangan', 'A.102')?->id ?? ($allRuangans->first()?->id ?? 0));
        $selectedRuangan = $allRuangans->firstWhere('id', $selectedRuanganId) ?? $allRuangans->first();
        $selectedAssetId = $request->integer('asset_id');

        $assetsByRoom = $allRuangans->mapWithKeys(fn (Ruangan $ruangan): array => [
            $ruangan->id => $ruangan->assets->map(fn (Asset $asset): array => [
                'id' => $asset->id,
                'kode_asset' => $asset->kode_asset,
                'nama_asset' => $asset->nama_asset,
                'kondisi' => $asset->kondisiLabel(),
            ])->values(),
        ]);

        return view($this->pelaporViewPrefix().'.buat-laporan', [
            'allRuangans' => $allRuangans,
            'selectedRuangan' => $selectedRuangan,
            'selectedAssetId' => $selectedAssetId,
            'assetsByRoom' => $assetsByRoom,
        ]);
    }

    public function laporan(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', '');

        $myLaporans = LaporanKerusakan::with(['ruangan', 'asset'])
            ->where('user_id', $user->id)
            ->when($statusFilter !== '', fn ($query) => $query->where('status_perbaikan', $statusFilter))
            ->when($search !== '', function ($builder) use ($search): void {
                $builder->where(function ($sub) use ($search): void {
                    $sub->where('kode_laporan', 'like', "%{$search}%")
                        ->orWhere('judul_laporan', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('tanggal_laporan')
            ->get();

        $selectedLaporanId = $request->integer('laporan_id');
        $selectedLaporan = $myLaporans->firstWhere('id', $selectedLaporanId) ?? $myLaporans->first();

        return view($this->pelaporViewPrefix().'.laporan', [
            'myLaporans' => $myLaporans,
            'selectedLaporan' => $selectedLaporan,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function notifikasi(Request $request): View
    {
        $user = $request->user();
        $notifikasis = Notifikasi::with('laporan')
            ->where('user_id', $user->id)
            ->orderByDesc('tanggal')
            ->paginate(10);

        return view($this->pelaporViewPrefix().'.notifikasi', [
            'user' => $user,
            'notifikasis' => $notifikasis,
            'unreadCount' => Notifikasi::where('user_id', $user->id)->where('is_read', false)->count(),
        ]);
    }

    public function storeLaporan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ruangan_id' => ['required', 'exists:ruangans,id'],
            'asset_id' => ['nullable', 'exists:assets,id'],
            'tingkat_kerusakan' => ['required', 'in:ringan,sedang,berat'],
            'deskripsi' => ['required', 'string', 'min:8', 'max:1500'],
            'foto_bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,mp4', 'max:5120'],
        ], [
            'ruangan_id.required' => 'Silakan pilih ruangan.',
            'deskripsi.required' => 'Deskripsi kerusakan wajib diisi.',
            'deskripsi.min' => 'Deskripsi kerusakan minimal 8 karakter.',
            'foto_bukti.max' => 'Ukuran berkas bukti maksimal 5 MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_bukti')) {
            $fotoPath = $request->file('foto_bukti')->store('laporan', 'public');
        }

        $asset = ! empty($validated['asset_id']) ? Asset::find($validated['asset_id']) : null;
        $ruangan = Ruangan::findOrFail($validated['ruangan_id']);

        $nextNumber = (LaporanKerusakan::max('id') ?? 0) + 1;
        $kodeLaporan = sprintf('LPR-%s-%03d', now()->format('Y'), $nextNumber);

        $judul = $asset
            ? $asset->nama_asset.' — '.Str::limit($validated['deskripsi'], 42)
            : Str::limit($validated['deskripsi'], 55);

        $laporan = LaporanKerusakan::create([
            'kode_laporan' => $kodeLaporan,
            'user_id' => $request->user()->id,
            'ruangan_id' => $ruangan->id,
            'asset_id' => $asset?->id,
            'judul_laporan' => $judul,
            'deskripsi' => $validated['deskripsi'],
            'tingkat_kerusakan' => $validated['tingkat_kerusakan'],
            'foto_bukti' => $fotoPath,
            'status_verifikasi' => 'menunggu',
            'status_perbaikan' => 'menunggu',
            'tanggal_laporan' => now(),
        ]);

        Notifikasi::create([
            'user_id' => $request->user()->id,
            'laporan_id' => $laporan->id,
            'judul' => 'Laporan diterima',
            'deskripsi' => 'Terima kasih. Laporan '.$kodeLaporan.' untuk '.$ruangan->nama_ruangan.' masuk ke antrean verifikasi.',
            'status' => 'info',
            'is_read' => false,
            'tanggal' => now(),
        ]);

        $sarprasUsers = User::where('role', 'sarpras')->where('status', 'aktif')->get();
        foreach ($sarprasUsers as $sarprasUser) {
            Notifikasi::create([
                'user_id' => $sarprasUser->id,
                'laporan_id' => $laporan->id,
                'judul' => 'Laporan baru: '.$kodeLaporan,
                'deskripsi' => $request->user()->name.' melaporkan '.($asset?->nama_asset ?? 'fasilitas').' di '.$ruangan->nama_ruangan.'.',
                'status' => 'proses',
                'is_read' => false,
                'tanggal' => now(),
            ]);
        }

        return redirect()
            ->route('pengguna.laporan', ['laporan_id' => $laporan->id])
            ->with('success', 'Laporan '.$kodeLaporan.' berhasil dikirim ke tim Sarpras.');
    }

    public function batalkanLaporan(Request $request, LaporanKerusakan $laporan): RedirectResponse
    {
        if ($laporan->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($laporan->status_perbaikan !== 'menunggu') {
            return back()->with('error', 'Hanya laporan yang masih menunggu verifikasi yang dapat dibatalkan.');
        }

        $laporan->update([
            'status_perbaikan' => 'dibatalkan',
        ]);

        Notifikasi::create([
            'user_id' => $request->user()->id,
            'laporan_id' => $laporan->id,
            'judul' => 'Laporan dibatalkan',
            'deskripsi' => 'Laporan '.$laporan->kode_laporan.' telah Anda batalkan.',
            'status' => 'info',
            'is_read' => false,
            'tanggal' => now(),
        ]);

        return redirect()->route('pengguna.laporan')
            ->with('success', 'Laporan '.$laporan->kode_laporan.' berhasil dibatalkan.');
    }

    public function markNotificationsRead(Request $request): RedirectResponse
    {
        Notifikasi::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function notificationsJson(Request $request): JsonResponse
    {
        $items = Notifikasi::where('user_id', $request->user()->id)
            ->orderByDesc('tanggal')
            ->limit(6)
            ->get();

        return response()->json([
            'unread_count' => $items->where('is_read', false)->count(),
            'items' => $items->map(fn (Notifikasi $n): array => [
                'id' => $n->id,
                'judul' => $n->judul,
                'deskripsi' => $n->deskripsi,
                'status' => $n->status,
                'is_read' => $n->is_read,
                'tanggal' => $n->tanggal->translatedFormat('d M Y · H.i'),
            ]),
        ]);
    }
}
