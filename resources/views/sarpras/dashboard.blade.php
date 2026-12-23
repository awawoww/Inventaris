@extends('layouts.workspace')

@section('title', 'Beranda Sarpras - InspeksiKu')
@section('breadcrumb', 'Beranda')

@section('workspace-content')
    <section class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
        <div>
            <p class="text-[13px] font-medium text-[#8a6830]">Halo, {{ explode(' ', $user->name)[0] }}</p>
            <h1 class="mt-2 font-display text-[34px] leading-[1.1] tracking-[-0.02em] text-[#3e332a] sm:text-[40px]">Beranda</h1>
            <p class="mt-3 max-w-[560px] text-[15px] leading-[1.75] text-[#6b655f]">Ringkasan cepat sarpras dan laporan yang perlu ditindaklanjuti.</p>
        </div>
        <a href="{{ route('sarpras.laporan') }}" class="btn-primary w-fit">Lihat laporan masuk</a>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Total aset</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['total_aset'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">aset terdata</p>
        </div>
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Ruangan</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['total_ruangan'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">ruangan tercatat</p>
        </div>
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Laporan bulan ini</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['laporan_bulan_ini'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">laporan masuk</p>
        </div>
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Perlu dicek</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#b45d4c]">{{ $stats['menunggu_verifikasi'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">menunggu verifikasi</p>
        </div>
    </section>

    <section class="panel p-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="font-display text-[24px] leading-tight text-[#3e332a]">Laporan perlu tindak lanjut</h2>
                <p class="mt-1 text-[13px] text-[#7a7168]">Beberapa laporan terbaru yang masih berjalan.</p>
            </div>
            <a href="{{ route('sarpras.laporan') }}" class="text-[13px] font-semibold text-[#5f7f5f] hover:underline">Lihat semua</a>
        </div>
        <div class="mt-5 divide-y divide-[#efe9de]">
            @forelse ($pendingLaporans as $lap)
                <a href="{{ route('sarpras.laporan', ['laporan_id' => $lap->id]) }}" class="flex flex-wrap items-center justify-between gap-3 py-4 first:pt-0 last:pb-0 hover:bg-[#fcfaf6]">
                    <div class="min-w-0">
                        <p class="truncate text-[14px] font-semibold text-[#3e332a]">{{ $lap->asset?->nama_asset ?? $lap->judul_laporan }}</p>
                        <p class="mt-1 text-[12px] text-[#7a7168]">{{ $lap->kode_laporan }} · {{ $lap->ruangan?->nama_ruangan }} · {{ $lap->tingkatLabel() }}</p>
                    </div>
                    <span class="chip {{ $lap->status_perbaikan === 'diproses' ? 'chip-warn' : 'chip-neutral' }}">{{ $lap->status_perbaikan === 'diproses' ? 'Diproses' : 'Menunggu' }}</span>
                </a>
            @empty
                <p class="py-4 text-[13px] text-[#7a7168]">Tidak ada laporan yang menunggu saat ini.</p>
            @endforelse
        </div>
    </section>
@endsection
