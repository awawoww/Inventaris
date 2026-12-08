<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\PengaturanSistem;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $searchRooms = collect();
        $searchAssets = collect();

        if ($query !== '') {
            $searchRooms = Ruangan::with('gedung')
                ->where(function ($builder) use ($query): void {
                    $builder->where('nama_ruangan', 'like', "%{$query}%")
                        ->orWhere('kode_ruangan', 'like', "%{$query}%");
                })
                ->limit(6)
                ->get();

            $searchAssets = Asset::with(['ruangan', 'kategori'])
                ->where(function ($builder) use ($query): void {
                    $builder->where('nama_asset', 'like', "%{$query}%")
                        ->orWhere('kode_asset', 'like', "%{$query}%");
                })
                ->limit(6)
                ->get();
        }

        return view('beranda', [
            'settings' => PengaturanSistem::current(),
            'query' => $query,
            'searchRooms' => $searchRooms,
            'searchAssets' => $searchAssets,
            'stats' => [
                'total_ruangan' => Ruangan::count(),
                'total_aset' => Asset::count(),
            ],
        ]);
    }
}
