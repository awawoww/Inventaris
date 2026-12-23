@extends('layouts.workspace')

@section('title', 'Beranda - InspeksiKu')
@section('breadcrumb', 'Beranda')

@section('workspace-content')
    <section class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
        <div>
            <p class="text-[13px] font-medium text-[#7a8a72]">Halo, {{ explode(' ', $user->name)[0] }}</p>
            <h1 class="mt-2 font-display text-[34px] leading-[1.1] tracking-[-0.02em] text-[#3e332a] sm:text-[40px]">Beranda</h1>
            <p class="mt-3 max-w-[560px] text-[15px] leading-[1.75] text-[#6b655f]">Ringkasan cepat fasilitas dan laporanmu hari ini.</p>
        </div>
        <a href="{{ route('pengguna.buat-laporan') }}" class="btn-primary w-fit">
            Buat laporan
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
        </a>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Ruangan tercatat</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['total_ruangan'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">di {{ $stats['total_gedung'] }} gedung</p>
        </div>
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Aset terdata</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['total_aset'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">siap dicek</p>
        </div>
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Laporan kamu</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['laporan_saya'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">{{ $stats['sedang_ditangani'] }} sedang ditangani</p>
        </div>
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Sudah selesai</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['selesai_diperbaiki'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">selesai</p>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2">
        <a href="{{ route('pengguna.denah') }}" class="panel group p-6 transition hover:border-[#cfc6b5]">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[12px] font-semibold text-[#6a7a63]">Denah sekolah</p>
                    <h2 class="mt-2 font-display text-[24px] leading-tight text-[#3e332a]">Lihat kondisi tiap ruangan</h2>
                </div>
                <span class="mt-1 text-[#8a8279] transition-transform group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
            </div>
            <p class="mt-3 text-[14px] leading-[1.75] text-[#6b655f]">Cari ruangan lewat denah, lalu cek aset di dalamnya.</p>
            <div class="mt-5 flex flex-wrap gap-2">
                <span class="chip chip-good">{{ $kondisiSummary['baik'] }} baik</span>
                <span class="chip chip-warn">{{ $kondisiSummary['perbaikan'] }} perbaikan</span>
                <span class="chip chip-bad">{{ $kondisiSummary['rusak_berat'] }} rusak berat</span>
            </div>
        </a>
        <a href="{{ route('pengguna.aset') }}" class="panel group p-6 transition hover:border-[#cfc6b5]">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[12px] font-semibold text-[#8a6830]">Daftar aset</p>
                    <h2 class="mt-2 font-display text-[24px] leading-tight text-[#3e332a]">Telusuri barang inventaris</h2>
                </div>
                <span class="mt-1 text-[#8a8279] transition-transform group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
            </div>
            <p class="mt-3 text-[14px] leading-[1.75] text-[#6b655f]">Filter ruangan/kategori/kondisi. Langsung lapor jika bermasalah.</p>
            <p class="mt-5 text-[12px] text-[#7a7168]">{{ $stats['total_aset'] }} aset di {{ $stats['total_ruangan'] }} ruangan</p>
        </a>
    </section>

    <section class="panel p-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="font-display text-[24px] leading-tight text-[#3e332a]">Laporan terakhirmu</h2>
                <p class="mt-1 text-[13px] text-[#7a7168]">Beberapa laporan terakhir yang kamu kirim.</p>
            </div>
            <a href="{{ route('pengguna.laporan') }}" class="text-[13px] font-semibold text-[#5f7f5f] hover:underline">Lihat semua</a>
        </div>
        <div class="mt-5 divide-y divide-[#efe9de]">
            @forelse ($recentLaporans as $laporan)
                <a href="{{ route('pengguna.laporan', ['laporan_id' => $laporan->id]) }}" class="flex flex-wrap items-center justify-between gap-3 py-4 first:pt-0 last:pb-0 hover:bg-[#fcfaf6]">
                    <div class="min-w-0">
                        <p class="truncate text-[14px] font-semibold text-[#3e332a]">{{ $laporan->asset?->nama_asset ?: $laporan->judul_laporan }}</p>
                        <p class="mt-1 text-[12px] text-[#7a7168]">{{ $laporan->kode_laporan }} · {{ $laporan->ruangan?->nama_ruangan }} · {{ $laporan->tanggal_laporan->translatedFormat('d M Y') }}</p>
                    </div>
                    @php
                        $statusClass = match ($laporan->status_perbaikan) {
                            'selesai' => 'chip chip-good',
                            'diproses' => 'chip chip-warn',
                            'menunggu' => 'chip chip-neutral',
                            default => 'chip chip-bad',
                        };
                    @endphp
                    <span class="{{ $statusClass }}">{{ $laporan->statusLabel() }}</span>
                </a>
            @empty
                <p class="py-4 text-[13px] text-[#7a7168]">Belum ada laporan yang kamu kirim.</p>
            @endforelse
        </div>
    </section>
@endsection