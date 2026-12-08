<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLog;
use App\Models\Asset;
use App\Models\Gedung;
use App\Models\JenisRuangan;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\Notifikasi;
use App\Models\PengaturanSistem;
use App\Models\Ruangan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SarprasDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $gedungs = Gedung::withCount('ruangans')->orderBy('kode_gedung')->get();
        $ruangans = Ruangan::orderBy('kode_ruangan')->get();
        $kategoris = Kategori::withSum('assets', 'jumlah')->orderBy('nama_kategori')->get();

        $totalRuangan = max(1, $ruangans->count());
        $baikCount = $ruangans->where('kondisi_ruangan', 'baik')->count();
        $perbaikanCount = $ruangans->where('kondisi_ruangan', 'perbaikan')->count();
        $rusakBeratCount = $ruangans->where('kondisi_ruangan', 'rusak_berat')->count();

        $novStart = Carbon::create(2026, 11, 1)->startOfMonth();
        $novEnd = Carbon::create(2026, 11, 30)->endOfMonth();
        $novReports = LaporanKerusakan::whereBetween('tanggal_laporan', [$novStart, $novEnd])->get();

        $trendMonths = collect([
            ['label' => 'September', 'year' => 2026, 'month' => 9, 'highlight' => false],
            ['label' => 'Oktober', 'year' => 2026, 'month' => 10, 'highlight' => false],
            ['label' => 'November', 'year' => 2026, 'month' => 11, 'highlight' => true],
        ])->map(function (array $item): array {
            $count = LaporanKerusakan::whereYear('tanggal_laporan', $item['year'])
                ->whereMonth('tanggal_laporan', $item['month'])
                ->count();

            return [
                'label' => $item['label'],
                'count' => $count,
                'highlight' => $item['highlight'],
            ];
        });

        $maxTrend = max(1, (int) $trendMonths->max('count'));

        $pendingLaporans = LaporanKerusakan::with(['user', 'ruangan', 'asset'])
            ->whereIn('status_perbaikan', ['menunggu', 'diproses'])
            ->orderByDesc('tanggal_laporan')
            ->limit(4)
            ->get();

        return view('sarpras.dashboard', [
            'user' => $user,
            'gedungs' => $gedungs,
            'kategoris' => $kategoris,
            'trendMonths' => $trendMonths,
            'maxTrend' => $maxTrend,
            'pendingLaporans' => $pendingLaporans,
            'stats' => [
                'total_aset' => (int) Asset::sum('jumlah'),
                'aset_baik' => (int) Asset::where('kondisi_asset', 'baik')->sum('jumlah'),
                'total_ruangan' => $ruangans->count(),
                'total_gedung' => $gedungs->count(),
                'laporan_bulan_ini' => $novReports->count(),
                'laporan_selesai_bulan_ini' => $novReports->where('status_perbaikan', 'selesai')->count(),
                'laporan_diproses_bulan_ini' => $novReports->where('status_perbaikan', 'diproses')->count(),
                'laporan_menunggu_bulan_ini' => $novReports->where('status_perbaikan', 'menunggu')->count(),
                'menunggu_verifikasi' => LaporanKerusakan::where('status_verifikasi', 'menunggu')
                    ->where('status_perbaikan', '!=', 'dibatalkan')
                    ->count(),
            ],
            'kondisiStats' => [
                'baik' => $baikCount,
                'perbaikan' => $perbaikanCount,
                'rusak_berat' => $rusakBeratCount,
                'baik_pct' => (int) round(($baikCount / $totalRuangan) * 100),
                'perbaikan_pct' => (int) round(($perbaikanCount / $totalRuangan) * 100),
                'rusak_berat_pct' => (int) round(($rusakBeratCount / $totalRuangan) * 100),
            ],
        ]);
    }

    public function ruangan(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('q', ''));
        $gedungId = $request->integer('gedung_id');

        $gedungs = Gedung::withCount('ruangans')->orderBy('kode_gedung')->get();
        $jenisRuangans = JenisRuangan::orderBy('nama_jenis')->get();
        $ruangans = Ruangan::with(['gedung', 'jenisRuangan'])
            ->withCount('assets')
            ->when($gedungId > 0, fn ($query) => $query->where('gedung_id', $gedungId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('nama_ruangan', 'like', "%{$search}%")
                        ->orWhere('kode_ruangan', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode_ruangan')
            ->get();

        $allRuangans = Ruangan::orderBy('kode_ruangan')->get();
        $selectedRuanganId = $request->integer('indikator_ruangan_id') ?: ($allRuangans->firstWhere('kode_ruangan', 'A.102')?->id ?? ($allRuangans->first()?->id ?? 0));
        $indikatorRuangan = $allRuangans->firstWhere('id', $selectedRuanganId) ?? $allRuangans->first();

        return view('sarpras.ruangan', [
            'user' => $user,
            'gedungs' => $gedungs,
            'jenisRuangans' => $jenisRuangans,
            'ruangans' => $ruangans,
            'allRuangans' => $allRuangans,
            'indikatorRuangan' => $indikatorRuangan,
            'search' => $search,
            'gedungId' => $gedungId,
        ]);
    }

    public function aset(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $ruanganId = $request->integer('ruangan_id');
        $kategoriId = $request->integer('kategori_id');

        $kategoris = Kategori::withSum('assets', 'jumlah')->orderBy('nama_kategori')->get();
        $ruangans = Ruangan::with('gedung')->orderBy('kode_ruangan')->get();
        $assets = Asset::with(['ruangan.gedung', 'kategori'])
            ->when($ruanganId > 0, fn ($query) => $query->where('ruangan_id', $ruanganId))
            ->when($kategoriId > 0, fn ($query) => $query->where('kategori_id', $kategoriId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('nama_asset', 'like', "%{$search}%")
                        ->orWhere('kode_asset', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode_asset')
            ->paginate(10)
            ->withQueryString();

        return view('sarpras.aset', [
            'kategoris' => $kategoris,
            'ruangans' => $ruangans,
            'assets' => $assets,
            'search' => $search,
            'ruanganId' => $ruanganId,
            'kategoriId' => $kategoriId,
        ]);
    }

    public function laporan(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $bulan = (string) $request->query('bulan', '2026-11');
        $statusFilter = (string) $request->query('status', '');

        $laporansQuery = LaporanKerusakan::with(['user', 'ruangan', 'asset'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('kode_laporan', 'like', "%{$search}%")
                        ->orWhere('judul_laporan', 'like', "%{$search}%")
                        ->orWhereHas('ruangan', fn ($r) => $r->where('nama_ruangan', 'like', "%{$search}%"))
                        ->orWhereHas('asset', fn ($a) => $a->where('nama_asset', 'like', "%{$search}%"));
                });
            })
            ->when($bulan !== '' && $bulan !== 'semua', function ($query) use ($bulan): void {
                try {
                    $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
                    $end = $start->copy()->endOfMonth();
                    $query->whereBetween('tanggal_laporan', [$start, $end]);
                } catch (\Throwable) {
                    // Ignore invalid month
                }
            })
            ->when($statusFilter !== '', fn ($query) => $query->where('status_perbaikan', $statusFilter))
            ->orderByDesc('tanggal_laporan');

        $laporans = $laporansQuery->paginate(6)->withQueryString();

        $selectedLaporanId = $request->integer('laporan_id');
        $selectedLaporan = $selectedLaporanId
            ? LaporanKerusakan::with(['user', 'ruangan', 'asset'])->find($selectedLaporanId)
            : ($laporans->first() ?? LaporanKerusakan::with(['user', 'ruangan', 'asset'])->orderByDesc('tanggal_laporan')->first());

        return view('sarpras.laporan', [
            'laporans' => $laporans,
            'selectedLaporan' => $selectedLaporan,
            'search' => $search,
            'bulan' => $bulan,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function cetakPdf(Request $request): View
    {
        $bulan = (string) $request->query('bulan', '2026-11');
        $gedungId = $request->integer('gedung_id');

        $laporans = LaporanKerusakan::with(['user', 'ruangan.gedung', 'asset'])
            ->when($bulan !== '' && $bulan !== 'semua', function ($query) use ($bulan): void {
                try {
                    $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
                    $end = $start->copy()->endOfMonth();
                    $query->whereBetween('tanggal_laporan', [$start, $end]);
                } catch (\Throwable) {
                }
            })
            ->when($gedungId > 0, fn ($query) => $query->whereHas('ruangan', fn ($r) => $r->where('gedung_id', $gedungId)))
            ->orderByDesc('tanggal_laporan')
            ->get();

        return view('sarpras.cetak-pdf', [
            'gedungs' => Gedung::orderBy('kode_gedung')->get(),
            'laporans' => $laporans,
            'bulan' => $bulan,
            'gedungId' => $gedungId,
            'totalAset' => (int) Asset::sum('jumlah'),
            'totalRuangan' => Ruangan::count(),
        ]);
    }

    public function updateLaporan(Request $request, LaporanKerusakan $laporan): RedirectResponse
    {
        $validated = $request->validate([
            'status_verifikasi' => ['required', 'in:menunggu,terverifikasi,ditolak'],
            'status_perbaikan' => ['required', 'in:menunggu,diproses,selesai'],
            'catatan_tindak_lanjut' => ['nullable', 'string', 'max:1500'],
        ]);

        $updates = [
            'status_verifikasi' => $validated['status_verifikasi'],
            'status_perbaikan' => $validated['status_perbaikan'],
            'catatan_tindak_lanjut' => $validated['catatan_tindak_lanjut'],
        ];

        if ($validated['status_verifikasi'] === 'terverifikasi' && $laporan->verified_at === null) {
            $updates['verified_at'] = now();
        }

        if ($validated['status_perbaikan'] === 'diproses' && $laporan->processed_at === null) {
            $updates['processed_at'] = now();
        }

        if ($validated['status_perbaikan'] === 'selesai') {
            $updates['processed_at'] = $laporan->processed_at ?? now();
            $updates['completed_at'] = now();
            if ($laporan->asset !== null) {
                $laporan->asset->update(['kondisi_asset' => 'baik']);
            }
        }

        $laporan->update($updates);

        $notifJudul = match ($validated['status_perbaikan']) {
            'diproses' => 'Perbaikan sedang berlangsung',
            'selesai' => 'Laporan telah selesai',
            default => 'Status verifikasi diperbarui',
        };

        $notifStatus = match ($validated['status_perbaikan']) {
            'diproses' => 'proses',
            'selesai' => 'selesai',
            default => 'info',
        };

        Notifikasi::create([
            'user_id' => $laporan->user_id,
            'laporan_id' => $laporan->id,
            'judul' => $notifJudul,
            'deskripsi' => ($laporan->asset?->nama_asset ?? $laporan->judul_laporan).' di '.$laporan->ruangan?->nama_ruangan.': '.($validated['catatan_tindak_lanjut'] ?: 'Status diperbarui ke '.ucfirst($validated['status_perbaikan']).'.'),
            'status' => $notifStatus,
            'is_read' => false,
            'tanggal' => now(),
        ]);

        AktivitasLog::create([
            'user_id' => $request->user()->id,
            'deskripsi' => 'Sarpras memperbarui laporan '.$laporan->kode_laporan.' ke '.ucfirst($validated['status_perbaikan']),
        ]);

        return redirect()
            ->route('sarpras.laporan', ['laporan_id' => $laporan->id])
            ->with('success', 'Tindak lanjut laporan '.$laporan->kode_laporan.' berhasil disimpan.');
    }

    public function updateKondisiRuangan(Request $request, Ruangan $ruangan): RedirectResponse
    {
        $validated = $request->validate([
            'kondisi_ruangan' => ['required', 'in:baik,perbaikan,rusak_berat'],
        ]);

        $ruangan->update(['kondisi_ruangan' => $validated['kondisi_ruangan']]);

        AktivitasLog::create([
            'user_id' => $request->user()->id,
            'deskripsi' => 'Indikator '.$ruangan->nama_ruangan.' diperbarui ke '.$ruangan->kondisiLabel(),
        ]);

        return redirect()
            ->route('sarpras.ruangan', ['indikator_ruangan_id' => $ruangan->id])
            ->with('success', 'Indikator ruangan '.$ruangan->nama_ruangan.' diperbarui.');
    }

    public function storeGedung(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_gedung' => ['required', 'string', 'max:10', 'unique:gedungs,kode_gedung'],
            'nama_gedung' => ['required', 'string', 'max:100'],
            'jumlah_lantai' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        Gedung::create($validated);

        return redirect()->route('sarpras.ruangan')
            ->with('success', 'Gedung '.$validated['nama_gedung'].' berhasil ditambahkan.');
    }

    public function storeRuangan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'gedung_id' => ['required', 'exists:gedungs,id'],
            'jenis_ruangan_id' => ['required', 'exists:jenis_ruangans,id'],
            'kode_ruangan' => ['required', 'string', 'max:20', 'unique:ruangans,kode_ruangan'],
            'nama_ruangan' => ['required', 'string', 'max:120'],
            'lantai' => ['required', 'integer', 'min:1', 'max:10'],
            'kondisi_ruangan' => ['required', 'in:baik,perbaikan,rusak_berat'],
            'penanggung_jawab' => ['nullable', 'string', 'max:100'],
        ]);

        $validated['baris_posisi'] = 'utara';
        $validated['urutan'] = Ruangan::where('gedung_id', $validated['gedung_id'])->count() + 1;

        Ruangan::create($validated);

        return redirect()->route('sarpras.ruangan')
            ->with('success', 'Ruangan '.$validated['nama_ruangan'].' berhasil ditambahkan.');
    }

    public function updateRuangan(Request $request, Ruangan $ruangan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_ruangan' => ['required', 'string', 'max:120'],
            'lantai' => ['required', 'integer', 'min:1', 'max:10'],
            'kondisi_ruangan' => ['required', 'in:baik,perbaikan,rusak_berat'],
            'penanggung_jawab' => ['nullable', 'string', 'max:100'],
        ]);

        $ruangan->update($validated);

        return redirect()->route('sarpras.ruangan')
            ->with('success', 'Data ruangan '.$ruangan->nama_ruangan.' diperbarui.');
    }

    public function destroyRuangan(Ruangan $ruangan): RedirectResponse
    {
        $name = $ruangan->nama_ruangan;
        $ruangan->delete();

        return redirect()->route('sarpras.ruangan')
            ->with('success', 'Ruangan '.$name.' berhasil dihapus.');
    }

    public function storeKategori(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        Kategori::create($validated);

        return redirect()->route('sarpras.aset')
            ->with('success', 'Kategori '.$validated['nama_kategori'].' ditambahkan.');
    }

    public function storeAsset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ruangan_id' => ['required', 'exists:ruangans,id'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'kode_asset' => ['required', 'string', 'max:30', 'unique:assets,kode_asset'],
            'nama_asset' => ['required', 'string', 'max:120'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi_asset' => ['required', 'in:baik,rusak_ringan,rusak_sedang,rusak_berat'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        Asset::create($validated);

        return redirect()->route('sarpras.aset')
            ->with('success', 'Aset '.$validated['nama_asset'].' berhasil ditambahkan.');
    }

    public function updateAsset(Request $request, Asset $asset): RedirectResponse
    {
        $validated = $request->validate([
            'nama_asset' => ['required', 'string', 'max:120'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi_asset' => ['required', 'in:baik,rusak_ringan,rusak_sedang,rusak_berat'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        $asset->update($validated);

        return redirect()->route('sarpras.aset')
            ->with('success', 'Aset '.$asset->nama_asset.' berhasil diperbarui.');
    }

    public function destroyAsset(Asset $asset): RedirectResponse
    {
        $name = $asset->nama_asset;
        $asset->delete();

        return redirect()->route('sarpras.aset')
            ->with('success', 'Aset '.$name.' berhasil dihapus.');
    }

    public function exportPdf(Request $request): View
    {
        $bulan = (string) $request->query('bulan', 'semua');
        $gedungId = $request->integer('gedung_id');

        $laporans = LaporanKerusakan::with(['user', 'ruangan.gedung', 'asset'])
            ->when($bulan !== '' && $bulan !== 'semua', function ($query) use ($bulan): void {
                try {
                    $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
                    $end = $start->copy()->endOfMonth();
                    $query->whereBetween('tanggal_laporan', [$start, $end]);
                } catch (\Throwable) {
                }
            })
            ->when($gedungId > 0, fn ($query) => $query->whereHas('ruangan', fn ($r) => $r->where('gedung_id', $gedungId)))
            ->orderByDesc('tanggal_laporan')
            ->get();

        $assets = Asset::with(['ruangan', 'kategori'])
            ->when($gedungId > 0, fn ($query) => $query->whereHas('ruangan', fn ($r) => $r->where('gedung_id', $gedungId)))
            ->orderBy('kode_asset')
            ->get();

        return view('sarpras.pdf', [
            'settings' => PengaturanSistem::current(),
            'laporans' => $laporans,
            'assets' => $assets,
            'totalAset' => (int) $assets->sum('jumlah'),
            'totalRuangan' => Ruangan::count(),
            'generatedBy' => $request->user()->name,
        ]);
    }
}
