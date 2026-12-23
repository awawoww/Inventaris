@extends('layouts.workspace')

@section('title', 'Cetak PDF — InspeksiKu')
@section('breadcrumb', 'Ruang kerja  /  Admin Sarpras  /  Cetak PDF')

@section('workspace-content')
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#7a7168]">REKAPITULASI &amp; EKSPOR</p>
            <h1 class="font-display text-[28px] font-normal text-[#3e332a]">Cetak Laporan PDF</h1>
            <p class="text-[14px] text-[#7a7168]">Saring rekap laporan inventaris dan kerusakan sebelum mencetak atau menyimpan PDF.</p>
        </div>

        <form method="GET" action="{{ route('sarpras.cetak-pdf') }}" class="flex flex-wrap gap-2">
            <select name="gedung_id" onchange="this.form.submit()" class="rounded-[7px] border border-[#e6e0d3] bg-white px-3 py-2 text-[13px]">
                <option value="">Semua gedung</option>
                @foreach ($gedungs as $g)
                    <option value="{{ $g->id }}" @selected($gedungId === $g->id)>{{ $g->nama_gedung }}</option>
                @endforeach
            </select>
            <select name="bulan" onchange="this.form.submit()" class="rounded-[7px] border border-[#e6e0d3] bg-white px-3 py-2 text-[13px] font-bold">
                <option value="2026-11" @selected($bulan === '2026-11')>November 2026</option>
                <option value="2026-10" @selected($bulan === '2026-10')>Oktober 2026</option>
                <option value="2026-09" @selected($bulan === '2026-09')>September 2026</option>
                <option value="semua" @selected($bulan === 'semua')>Semua bulan</option>
            </select>
        </form>
    </section>

    <section class="flex flex-col gap-[20px]">
        <div class="flex flex-col justify-between gap-4 rounded-[12px] bg-[#f3eee3] p-[24px] sm:flex-row sm:items-center">
            <div class="flex flex-col gap-[5px]">
                <h2 class="font-display text-[23px] font-normal text-[#3e332a]">Rekap rapi, siap dibagikan.</h2>
                <p class="text-[12px] text-[#7a7168]">
                    Laporan kerusakan · {{ $laporans->count() }} laporan · {{ $totalAset }} aset · {{ $totalRuangan }} ruangan
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('sarpras.laporan.pdf', ['bulan' => $bulan, 'gedung_id' => $gedungId]) }}" target="_blank" class="rounded-[7px] bg-[#3e332a] px-[16px] py-[12px] text-[13px] font-semibold text-[#faf8f2] hover:opacity-90">
                    ↓&nbsp;&nbsp;Unduh / Cetak PDF
                </a>
            </div>
        </div>

        <div class="flex flex-col gap-[14px] rounded-[10px] border border-[#e6e0d3] bg-white p-[28px] text-[#3e332a]">
            <p class="text-[11px] font-bold tracking-wider">INSPEKSIKU &nbsp;/&nbsp; PRATINJAU REKAP LAPORAN KERUSAKAN</p>
            <p class="text-[22px] font-medium">{{ $bulan === 'semua' ? 'Semua Periode' : $bulan }} · {{ $gedungs->firstWhere('id', $gedungId)?->nama_gedung ?: 'Semua gedung' }}</p>
            <p class="text-[13px]">{{ $laporans->count() }} laporan &nbsp;•&nbsp; {{ $totalAset }} aset &nbsp;•&nbsp; {{ $totalRuangan }} ruangan</p>

            <div class="overflow-x-auto text-[12px]">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-[#e6e0d3] text-[#7a7168]">
                            <th class="py-2 pr-4">Kode</th>
                            <th class="py-2 pr-4">Fasilitas</th>
                            <th class="py-2 pr-4">Ruangan</th>
                            <th class="py-2 pr-4">Pelapor</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporans as $lap)
                            <tr class="border-b border-[#f8f8f2]">
                                <td class="py-2 pr-4 font-medium">{{ $lap->kode_laporan }}</td>
                                <td class="py-2 pr-4">{{ $lap->asset?->nama_asset ?: $lap->judul_laporan }}</td>
                                <td class="py-2 pr-4">{{ $lap->ruangan?->nama_ruangan }}</td>
                                <td class="py-2 pr-4">{{ $lap->user?->name }}</td>
                                <td class="py-2">{{ $lap->statusLabel() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-[#7a7168]">Tidak ada laporan pada filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
