@extends('layouts.workspace')

@section('title', 'Laporan Saya — Sivens')
@section('breadcrumb', 'Ruang kerja  /  '.auth()->user()->roleLabel().'  /  Laporan Saya')
@section('search-action', route('pengguna.laporan'))

@section('workspace-content')
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#827c71]">RIWAYAT PELAPORAN</p>
            <h1 class="font-['Lora'] text-[28px] font-normal text-[#5a4336]">Laporan Saya</h1>
            <p class="text-[14px] text-[#827c71]">Pantau status verifikasi dan proses perbaikan fasilitas yang Anda laporkan.</p>
        </div>
        <a href="{{ route('pengguna.buat-laporan') }}" class="inline-flex w-fit items-center rounded-[7px] bg-[#9ea378] px-[14px] py-[12px] text-[13px] font-bold text-[#5a4336] hover:opacity-90">
            ＋&nbsp;&nbsp;Buat Laporan
        </a>
    </section>

    {{-- Filter --}}
    <section class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pengguna.laporan', ['q' => $search]) }}" class="rounded-[6px] px-3 py-1.5 text-[12px] {{ $statusFilter === '' ? 'bg-[#edf1e3] font-bold text-[#5a4336]' : 'bg-white text-[#5a4336] border border-[#e7e7dc]' }}">Semua</a>
            <a href="{{ route('pengguna.laporan', ['status' => 'menunggu', 'q' => $search]) }}" class="rounded-[6px] px-3 py-1.5 text-[12px] {{ $statusFilter === 'menunggu' ? 'bg-[#edf1e3] font-bold text-[#5a4336]' : 'bg-white text-[#5a4336] border border-[#e7e7dc]' }}">Menunggu</a>
            <a href="{{ route('pengguna.laporan', ['status' => 'diproses', 'q' => $search]) }}" class="rounded-[6px] px-3 py-1.5 text-[12px] {{ $statusFilter === 'diproses' ? 'bg-[#edf1e3] font-bold text-[#5a4336]' : 'bg-white text-[#5a4336] border border-[#e7e7dc]' }}">Diproses</a>
            <a href="{{ route('pengguna.laporan', ['status' => 'selesai', 'q' => $search]) }}" class="rounded-[6px] px-3 py-1.5 text-[12px] {{ $statusFilter === 'selesai' ? 'bg-[#edf1e3] font-bold text-[#5a4336]' : 'bg-white text-[#5a4336] border border-[#e7e7dc]' }}">Selesai</a>
        </div>
        <p class="text-[12px] text-[#827c71]">{{ $myLaporans->count() }} laporan · Klik baris untuk lihat linimasa</p>
    </section>

    {{-- Tabel Riwayat --}}
    <section class="overflow-x-auto rounded-[12px] border border-[#e7e7dc] bg-white px-[20px] py-[10px]">
        <div class="min-w-[700px]">
            <div class="grid grid-cols-12 items-center gap-[12px] bg-[#f8f8f2] p-[12px] text-[11px] font-medium text-[#827c71]">
                <span class="col-span-2">ID laporan</span>
                <span class="col-span-4">Fasilitas</span>
                <span class="col-span-2">Ruangan</span>
                <span class="col-span-2">Tanggal</span>
                <span class="col-span-2">Status</span>
            </div>

            @forelse ($myLaporans as $lap)
                @php
                    $badgeClass = match ($lap->status_perbaikan) {
                        'selesai' => 'bg-[#edf1e3] text-[#5e714a]',
                        'diproses' => 'bg-[#f6edd7] text-[#a37c3d]',
                        'dibatalkan' => 'bg-[#f7e8e1] text-[#ae6254]',
                        default => 'bg-[#f8f8f2] text-[#827c71]',
                    };
                    $isActiveRow = $selectedLaporan && $selectedLaporan->id === $lap->id;
                @endphp
                <div class="grid grid-cols-12 items-center gap-[12px] border-b border-[#f8f8f2] p-[12px] text-[12px] last:border-0 hover:bg-[#fafaf5] {{ $isActiveRow ? 'bg-[#fafaf5]' : '' }}">
                    <a href="{{ route('pengguna.laporan', ['laporan_id' => $lap->id, 'status' => $statusFilter]) }}" class="col-span-2 font-medium text-[#5a4336] hover:underline">
                        {{ $lap->kode_laporan }}
                    </a>
                    <a href="{{ route('pengguna.laporan', ['laporan_id' => $lap->id, 'status' => $statusFilter]) }}" class="col-span-4 text-[#5a4336]">
                        {{ $lap->asset?->nama_asset ?? $lap->judul_laporan }}
                    </a>
                    <span class="col-span-2 text-[#5a4336]">{{ $lap->ruangan?->nama_ruangan }}</span>
                    <span class="col-span-2 text-[#5a4336]">{{ $lap->tanggal_laporan->format('d M Y') }}</span>
                    <div class="col-span-2 flex items-center justify-between gap-2">
                        <span class="rounded-[5px] px-[9px] py-[5px] text-[11px] font-medium {{ $badgeClass }}">
                            {{ $lap->statusLabel() }}
                        </span>
                        @if ($lap->status_perbaikan === 'menunggu')
                            <form method="POST" action="{{ route('pengguna.laporan.batalkan', $lap) }}" onsubmit="return confirm('Batalkan laporan {{ $lap->kode_laporan }}?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="cursor-pointer text-[11px] font-medium text-[#ae6254] hover:underline">Batalkan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="p-4 text-[12px] text-[#827c71]">Belum ada laporan pada kategori ini.</p>
            @endforelse
        </div>
    </section>

    {{-- Linimasa Status --}}
    @if ($selectedLaporan)
        <section class="flex flex-col gap-[10px] rounded-[12px] bg-[#edf1e3] p-[22px]">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-[13px] font-bold text-[#5a4336]">Riwayat status · {{ $selectedLaporan->kode_laporan }} ({{ $selectedLaporan->ruangan?->nama_ruangan }})</p>
                @if ($selectedLaporan->foto_bukti)
                    <a href="{{ asset('storage/'.$selectedLaporan->foto_bukti) }}" target="_blank" class="text-[11px] font-bold text-[#5e714a] underline">Lihat foto bukti ↗</a>
                @endif
            </div>

            <p class="text-[12px] text-[#5a4336]">{{ $selectedLaporan->deskripsi }}</p>

            @php
                $isVerified = $selectedLaporan->status_verifikasi === 'terverifikasi' || $selectedLaporan->verified_at !== null;
                $isProcessing = in_array($selectedLaporan->status_perbaikan, ['diproses', 'selesai'], true);
                $isDone = $selectedLaporan->status_perbaikan === 'selesai';
            @endphp

            <div class="mt-2 grid gap-[14px] sm:grid-cols-4">
                <div class="flex flex-col gap-[3px]">
                    <p class="text-[12px] font-medium text-[#5a4336]">✓ &nbsp;Dikirim</p>
                    <p class="text-[10px] text-[#827c71]">{{ $selectedLaporan->tanggal_laporan->format('d M · H.i') }}</p>
                </div>
                <div class="flex flex-col gap-[3px]">
                    <p class="text-[12px] font-medium text-[#5a4336]">{{ $isVerified ? '✓' : '○' }} &nbsp;Diverifikasi</p>
                    <p class="text-[10px] text-[#827c71]">{{ $selectedLaporan->verified_at ? $selectedLaporan->verified_at->format('d M · H.i') : 'Menunggu tinjauan' }}</p>
                </div>
                <div class="flex flex-col gap-[3px]">
                    <p class="text-[12px] font-medium text-[#5a4336]">{{ $isDone ? '✓' : ($isProcessing ? '●' : '○') }} &nbsp;Diproses</p>
                    <p class="text-[10px] text-[#827c71]">{{ $selectedLaporan->processed_at ? $selectedLaporan->processed_at->format('d M · H.i') : 'Menunggu teknisi' }}</p>
                </div>
                <div class="flex flex-col gap-[3px]">
                    <p class="text-[12px] font-medium text-[#5a4336]">{{ $isDone ? '✓' : '○' }} &nbsp;Selesai</p>
                    <p class="text-[10px] text-[#827c71]">{{ $selectedLaporan->completed_at ? $selectedLaporan->completed_at->format('d M · H.i') : 'Menunggu perbaikan' }}</p>
                </div>
            </div>

            @if ($selectedLaporan->catatan_tindak_lanjut)
                <p class="mt-2 rounded-[6px] bg-white/80 px-3 py-2 text-[12px] text-[#5a4336]">
                    <strong>Catatan Sarpras:</strong> {{ $selectedLaporan->catatan_tindak_lanjut }}
                </p>
            @endif
        </section>
    @endif
@endsection
