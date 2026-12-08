@extends('layouts.workspace')

@section('title', 'Ringkasan Statistik Sarpras — Sivens')
@section('breadcrumb', 'Ruang kerja  /  Admin Sarpras  /  Ringkasan Statistik')

@section('workspace-content')
    {{-- Sambutan Sarpras --}}
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#827c71]">ADMIN SARANA &amp; PRASARANA</p>
            <h1 class="font-['Lora'] text-[28px] font-normal leading-[1.35] text-[#5a4336] lg:text-[32px]">
                Ruang terjaga, sekolah berdaya.
            </h1>
            <p class="text-[14px] text-[#827c71]">Pantau kondisi fasilitas dan tuntaskan setiap laporan.</p>
        </div>
        <a href="{{ route('sarpras.cetak-pdf') }}" class="inline-flex w-fit items-center rounded-[7px] border border-[#e7e7dc] bg-white px-[14px] py-[12px] text-[13px] font-bold text-[#5a4336] transition hover:bg-[#fafaf5]">
            ↓&nbsp;&nbsp;Ekspor PDF
        </a>
    </section>

    {{-- Statistik Sarpras --}}
    <section class="grid gap-[18px] sm:grid-cols-2 xl:grid-cols-4">
        <div class="flex flex-col gap-[4px] rounded-[12px] border border-[#e7e7dc] bg-white px-[24px] py-[18px]">
            <p class="text-[12px] text-[#827c71]">Total aset</p>
            <p class="font-['Lora'] text-[30px] leading-[1.45] text-[#5a4336]">{{ $stats['total_aset'] }}</p>
            <p class="text-[11px] text-[#827c71]">{{ $stats['aset_baik'] }} dalam kondisi baik</p>
        </div>
        <div class="flex flex-col gap-[4px] rounded-[12px] border border-[#e7e7dc] bg-white px-[24px] py-[18px]">
            <p class="text-[12px] text-[#827c71]">Ruangan</p>
            <p class="font-['Lora'] text-[30px] leading-[1.45] text-[#5a4336]">{{ str_pad((string) $stats['total_ruangan'], 2, '0', STR_PAD_LEFT) }}</p>
            <p class="text-[11px] text-[#827c71]">{{ $stats['total_gedung'] }} gedung sekolah</p>
        </div>
        <div class="flex flex-col gap-[4px] rounded-[12px] border border-[#e7e7dc] bg-white px-[24px] py-[18px]">
            <p class="text-[12px] text-[#827c71]">Laporan bulan ini</p>
            <p class="font-['Lora'] text-[30px] leading-[1.45] text-[#5a4336]">{{ str_pad((string) $stats['laporan_bulan_ini'], 2, '0', STR_PAD_LEFT) }}</p>
            <p class="text-[11px] text-[#827c71]">{{ $stats['laporan_selesai_bulan_ini'] }} laporan sudah selesai</p>
        </div>
        <div class="flex flex-col gap-[4px] rounded-[12px] border border-[#e7e7dc] bg-white px-[24px] py-[18px]">
            <p class="text-[12px] text-[#827c71]">Menunggu verifikasi</p>
            <p class="font-['Lora'] text-[30px] leading-[1.45] text-[#5a4336]">{{ str_pad((string) $stats['menunggu_verifikasi'], 2, '0', STR_PAD_LEFT) }}</p>
            <p class="text-[11px] text-[#827c71]">Perlu ditinjau hari ini</p>
        </div>
    </section>

    {{-- Analitik & Kondisi Ruangan --}}
    <section class="grid gap-[24px] xl:grid-cols-12">
        <div class="flex flex-col justify-between gap-[18px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px] xl:col-span-7">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-['DM_Sans'] text-[19px] font-medium text-[#5a4336]">Tren laporan kerusakan</h2>
                <span class="text-[12px] text-[#827c71]">September–November 2026</span>
            </div>

            <div class="grid grid-cols-3 items-end gap-[20px] pt-4 lg:gap-[30px]">
                @foreach ($trendMonths as $bar)
                    @php
                        $heightPx = max(24, (int) round(($bar['count'] / $maxTrend) * 120));
                    @endphp
                    <div class="flex flex-col items-center gap-[7px]">
                        <span class="text-[12px] font-medium text-[#5a4336]">{{ $bar['count'] }}</span>
                        <div class="w-full rounded-[5px] {{ $bar['highlight'] ? 'bg-[#9ea378]' : 'bg-[#dfe3d0]' }}" style="height: {{ $heightPx }}px;"></div>
                        <span class="text-[11px] text-[#827c71]">{{ $bar['label'] }}</span>
                    </div>
                @endforeach
            </div>

            <div class="flex flex-wrap gap-[12px]">
                <span class="rounded-[5px] bg-[#edf1e3] px-[9px] py-[5px] text-[11px] font-medium text-[#5e714a]">{{ $stats['laporan_selesai_bulan_ini'] }} Selesai</span>
                <span class="rounded-[5px] bg-[#f6edd7] px-[9px] py-[5px] text-[11px] font-medium text-[#a37c3d]">{{ $stats['laporan_diproses_bulan_ini'] }} Diproses</span>
                <span class="rounded-[5px] bg-[#f8f8f2] px-[9px] py-[5px] text-[11px] font-medium text-[#827c71]">{{ $stats['laporan_menunggu_bulan_ini'] }} Menunggu</span>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-[18px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px] xl:col-span-5">
            <div class="flex items-center justify-between">
                <h2 class="font-['DM_Sans'] text-[19px] font-medium text-[#5a4336]">Kondisi ruangan</h2>
                <span class="text-[12px] text-[#827c71]">{{ $stats['total_ruangan'] }} ruangan</span>
            </div>

            <div class="flex flex-col gap-[14px]">
                <div class="flex flex-col gap-[8px]">
                    <div class="flex justify-between text-[12px]">
                        <span class="text-[#827c71]">Baik</span>
                        <span class="font-medium text-[#5a4336]">{{ $kondisiStats['baik'] }} ruangan</span>
                    </div>
                    <div class="h-[7px] w-full overflow-hidden rounded-[4px] bg-[#edf1e3]">
                        <div class="h-full rounded-[4px] bg-[#9ea378]" style="width: {{ $kondisiStats['baik_pct'] }}%;"></div>
                    </div>
                </div>

                <div class="flex flex-col gap-[8px]">
                    <div class="flex justify-between text-[12px]">
                        <span class="text-[#827c71]">Dalam perbaikan</span>
                        <span class="font-medium text-[#5a4336]">{{ $kondisiStats['perbaikan'] }} ruangan</span>
                    </div>
                    <div class="h-[7px] w-full overflow-hidden rounded-[4px] bg-[#f6edd7]">
                        <div class="h-full rounded-[4px] bg-[#c4aa70]" style="width: {{ $kondisiStats['perbaikan_pct'] }}%;"></div>
                    </div>
                </div>

                <div class="flex flex-col gap-[8px]">
                    <div class="flex justify-between text-[12px]">
                        <span class="text-[#827c71]">Rusak berat</span>
                        <span class="font-medium text-[#5a4336]">{{ $kondisiStats['rusak_berat'] }} ruangan</span>
                    </div>
                    <div class="h-[7px] w-full overflow-hidden rounded-[4px] bg-[#f7e8e1]">
                        <div class="h-full rounded-[4px] bg-[#b97b6a]" style="width: {{ $kondisiStats['rusak_berat_pct'] }}%;"></div>
                    </div>
                </div>
            </div>

            <a href="{{ route('sarpras.ruangan') }}" class="text-[12px] font-bold text-[#5a4336] hover:underline">Perbarui indikator ruangan →</a>
        </div>
    </section>

    {{-- Ringkasan Gedung & Kategori --}}
    <section class="grid gap-[24px] md:grid-cols-2">
        <div class="flex flex-col gap-[10px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px]">
            <div class="mb-1 flex items-center justify-between">
                <h2 class="text-[16px] font-medium text-[#5a4336]">Gedung &amp; ruangan</h2>
                <a href="{{ route('sarpras.ruangan') }}" class="rounded-[6px] border border-[#e7e7dc] bg-[#f8f8f2] px-[10px] py-[8px] text-[12px] font-medium text-[#5a4336] hover:bg-[#f5f0ce]">
                    Kelola &nbsp;→
                </a>
            </div>
            @foreach ($gedungs as $gedung)
                <div class="flex items-center justify-between border-b border-[#f8f8f2] py-1.5 text-[12px] last:border-0">
                    <span class="text-[#5a4336]">{{ $gedung->nama_gedung }}</span>
                    <span class="text-[#827c71]">{{ $gedung->ruangans_count }} ruangan · {{ $gedung->jumlah_lantai }} lantai</span>
                </div>
            @endforeach
        </div>

        <div class="flex flex-col gap-[10px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px]">
            <div class="mb-1 flex items-center justify-between">
                <h2 class="text-[16px] font-medium text-[#5a4336]">Aset &amp; kategori</h2>
                <a href="{{ route('sarpras.aset') }}" class="rounded-[6px] border border-[#e7e7dc] bg-[#f8f8f2] px-[10px] py-[8px] text-[12px] font-medium text-[#5a4336] hover:bg-[#f5f0ce]">
                    Kelola &nbsp;→
                </a>
            </div>
            @foreach ($kategoris as $kat)
                <div class="flex items-center justify-between border-b border-[#f8f8f2] py-1.5 text-[12px] last:border-0">
                    <span class="text-[#5a4336]">{{ $kat->nama_kategori }}</span>
                    <span class="text-[#827c71]">{{ (int) ($kat->assets_sum_jumlah ?? 0) }} aset</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Laporan Perlu Tindak Lanjut --}}
    <section class="flex flex-col gap-[14px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px]">
        <div class="flex items-center justify-between">
            <h2 class="font-['Lora'] text-[21px] font-normal text-[#5a4336]">Laporan perlu tindak lanjut</h2>
            <a href="{{ route('sarpras.laporan') }}" class="text-[12px] font-bold text-[#5a4336] hover:underline">Lihat semua laporan →</a>
        </div>

        <div class="grid gap-3 md:grid-cols-2">
            @forelse ($pendingLaporans as $lap)
                <a href="{{ route('sarpras.laporan', ['laporan_id' => $lap->id]) }}" class="flex items-center justify-between gap-3 rounded-[8px] border border-[#f0efe8] p-3.5 transition hover:bg-[#fafaf5]">
                    <div class="flex flex-col gap-0.5">
                        <span class="text-[13px] font-bold text-[#5a4336]">{{ $lap->asset?->nama_asset ?? $lap->judul_laporan }}</span>
                        <span class="text-[11px] text-[#827c71]">{{ $lap->kode_laporan }} · {{ $lap->ruangan?->nama_ruangan }} · {{ $lap->tingkatLabel() }}</span>
                    </div>
                    <span class="rounded-[5px] px-[9px] py-[5px] text-[11px] font-medium {{ $lap->status_perbaikan === 'diproses' ? 'bg-[#f6edd7] text-[#a37c3d]' : 'bg-[#f8f8f2] text-[#827c71]' }}">
                        {{ $lap->status_perbaikan === 'menunggu' ? 'Verifikasi →' : 'Tinjau →' }}
                    </span>
                </a>
            @empty
                <p class="col-span-2 text-[12px] text-[#827c71]">Seluruh laporan kerusakan telah selesai ditangani.</p>
            @endforelse
        </div>
    </section>
@endsection
