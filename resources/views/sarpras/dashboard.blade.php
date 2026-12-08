@extends('layouts.workspace')

@section('title', 'Ringkasan Sarpras - InspeksiKu')
@section('breadcrumb', 'Ringkasan sarpras')

@section('workspace-content')
    <section class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
        <div>
            <p class="text-[13px] font-medium text-[#8a6830]">Tim sarana & prasarana</p>
            <h1 class="mt-2 font-display text-[34px] leading-[1.1] tracking-[-0.02em] text-[#3e332a] sm:text-[40px]">Yang perlu ditangani, terlihat jelas.</h1>
            <p class="mt-3 max-w-[560px] text-[15px] leading-[1.75] text-[#6b655f]">Pantau kondisi aset, cek laporan masuk, dan tindak lanjuti perbaikan dari satu tempat.</p>
        </div>
        <a href="{{ route('sarpras.cetak-pdf') }}" class="btn-secondary w-fit">
            Cetak rekap
        </a>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Total aset</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['total_aset'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">{{ $stats['aset_baik'] }} dalam kondisi baik</p>
        </div>
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Ruangan</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['total_ruangan'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">di {{ $stats['total_gedung'] }} gedung</p>
        </div>
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Laporan bulan ini</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['laporan_bulan_ini'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">{{ $stats['laporan_selesai_bulan_ini'] }} sudah selesai</p>
        </div>
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Perlu dicek</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#b45d4c]">{{ $stats['menunggu_verifikasi'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">menunggu verifikasi</p>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-12">
        <div class="panel p-6 xl:col-span-7">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="font-display text-[24px] leading-tight text-[#3e332a]">Laporan masuk per bulan</h2>
                    <p class="mt-1 text-[13px] text-[#7a7168]">Tiga bulan terakhir, supaya polanya kebaca.</p>
                </div>
                <span class="text-[12px] text-[#8a8279]">Sep - Nov 2026</span>
            </div>

            <div class="mt-8 grid grid-cols-3 items-end gap-6 sm:gap-10">
                @foreach ($trendMonths as $bar)
                    @php $heightPx = max(18, (int) round(($bar['count'] / $maxTrend) * 150)); @endphp
                    <div class="flex flex-col items-center gap-3">
                        <span class="text-[13px] font-semibold text-[#3e332a]">{{ $bar['count'] }}</span>
                        <div class="w-full max-w-[110px] rounded-t-[10px] {{ $bar['highlight'] ? 'bg-[#7d9a72]' : 'bg-[#d8d3c6]' }}" style="height: {{ $heightPx }}px;"></div>
                        <span class="text-[12px] text-[#7a7168]">{{ $bar['label'] }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap gap-2">
                <span class="chip chip-good">{{ $stats['laporan_selesai_bulan_ini'] }} selesai</span>
                <span class="chip chip-warn">{{ $stats['laporan_diproses_bulan_ini'] }} diproses</span>
                <span class="chip chip-neutral">{{ $stats['laporan_menunggu_bulan_ini'] }} menunggu</span>
            </div>
        </div>

        <div class="panel p-6 xl:col-span-5">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <h2 class="font-display text-[24px] leading-tight text-[#3e332a]">Kondisi ruangan</h2>
                    <p class="mt-1 text-[13px] text-[#7a7168]">Gambaran cepat kondisi {{ $stats['total_ruangan'] }} ruangan.</p>
                </div>
            </div>

            <div class="mt-6 space-y-5">
                <div>
                    <div class="mb-2 flex justify-between text-[13px]">
                        <span class="text-[#5f5851]">Baik</span>
                        <span class="font-semibold text-[#3e332a]">{{ $kondisiStats['baik'] }}</span>
                    </div>
                    <div class="h-2.5 w-full rounded-full bg-[#edf2e8]">
                        <div class="h-full rounded-full bg-[#7d9a72]" style="width: {{ $kondisiStats['baik_pct'] }}%;"></div>
                    </div>
                </div>
                <div>
                    <div class="mb-2 flex justify-between text-[13px]">
                        <span class="text-[#5f5851]">Dalam perbaikan</span>
                        <span class="font-semibold text-[#3e332a]">{{ $kondisiStats['perbaikan'] }}</span>
                    </div>
                    <div class="h-2.5 w-full rounded-full bg-[#faf3df]">
                        <div class="h-full rounded-full bg-[#dcb969]" style="width: {{ $kondisiStats['perbaikan_pct'] }}%;"></div>
                    </div>
                </div>
                <div>
                    <div class="mb-2 flex justify-between text-[13px]">
                        <span class="text-[#5f5851]">Rusak berat</span>
                        <span class="font-semibold text-[#3e332a]">{{ $kondisiStats['rusak_berat'] }}</span>
                    </div>
                    <div class="h-2.5 w-full rounded-full bg-[#f8ece8]">
                        <div class="h-full rounded-full bg-[#d98a7a]" style="width: {{ $kondisiStats['rusak_berat_pct'] }}%;"></div>
                    </div>
                </div>
            </div>

            <a href="{{ route('sarpras.ruangan') }}" class="mt-7 inline-flex text-[13px] font-semibold text-[#5f7f5f] hover:underline">Perbarui kondisi ruangan</a>
        </div>
    </section>

    <section class="grid gap-6 md:grid-cols-2">
        <div class="panel p-6">
            <div class="flex items-end justify-between gap-3">
                <h2 class="font-display text-[22px] leading-tight text-[#3e332a]">Gedung & ruangan</h2>
                <a href="{{ route('sarpras.ruangan') }}" class="text-[13px] font-semibold text-[#5f7f5f] hover:underline">Kelola</a>
            </div>
            <div class="mt-4 divide-y divide-[#efe9de]">
                @foreach ($gedungs as $gedung)
                    <div class="flex items-center justify-between gap-4 py-3 text-[13px]">
                        <span class="font-medium text-[#3e332a]">{{ $gedung->nama_gedung }}</span>
                        <span class="text-[#7a7168]">{{ $gedung->ruangans_count }} ruangan · {{ $gedung->jumlah_lantai }} lantai</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="panel p-6">
            <div class="flex items-end justify-between gap-3">
                <h2 class="font-display text-[22px] leading-tight text-[#3e332a]">Aset per kategori</h2>
                <a href="{{ route('sarpras.aset') }}" class="text-[13px] font-semibold text-[#5f7f5f] hover:underline">Kelola</a>
            </div>
            <div class="mt-4 divide-y divide-[#efe9de]">
                @foreach ($kategoris as $kat)
                    <div class="flex items-center justify-between gap-4 py-3 text-[13px]">
                        <span class="font-medium text-[#3e332a]">{{ $kat->nama_kategori }}</span>
                        <span class="text-[#7a7168]">{{ (int) ($kat->assets_sum_jumlah ?? 0) }} unit</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="panel p-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="font-display text-[24px] leading-tight text-[#3e332a]">Laporan yang perlu tindak lanjut</h2>
                <p class="mt-1 text-[13px] text-[#7a7168]">Prioritaskan yang sudah menunggu paling lama.</p>
            </div>
            <a href="{{ route('sarpras.laporan') }}" class="text-[13px] font-semibold text-[#5f7f5f] hover:underline">Lihat semua laporan</a>
        </div>

        <div class="mt-5 grid gap-3 md:grid-cols-2">
            @forelse ($pendingLaporans as $lap)
                <a href="{{ route('sarpras.laporan', ['laporan_id' => $lap->id]) }}" class="flex items-center justify-between gap-4 rounded-xl border border-[#ece6da] bg-[#fcfaf6] p-4 hover:border-[#d8d0c0]">
                    <div class="min-w-0">
                        <p class="truncate text-[14px] font-semibold text-[#3e332a]">{{ $lap->asset?->nama_asset ?? $lap->judul_laporan }}</p>
                        <p class="mt-1 text-[12px] text-[#7a7168]">{{ $lap->kode_laporan }} · {{ $lap->ruangan?->nama_ruangan }} · {{ $lap->tingkatLabel() }}</p>
                    </div>
                    <span class="chip {{ $lap->status_perbaikan === 'diproses' ? 'chip-warn' : 'chip-neutral' }}">{{ $lap->status_perbaikan === 'menunggu' ? 'Verifikasi' : 'Tinjau' }}</span>
                </a>
            @empty
                <p class="col-span-2 rounded-xl bg-[#f8f6f1] px-4 py-5 text-[13px] text-[#7a7168]">Tidak ada laporan yang menunggu. Semua aman untuk sekarang.</p>
            @endforelse
        </div>
    </section>
@endsection
