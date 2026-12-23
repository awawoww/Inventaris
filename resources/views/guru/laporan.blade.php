@extends('layouts.workspace')

@section('title', 'Laporan Saya — InspeksiKu')
@section('breadcrumb', 'Ruang kerja  /  '.auth()->user()->roleLabel().'  /  Laporan Saya')
@section('search-action', route('pengguna.laporan'))

@section('workspace-content')
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#7a7168]">RIWAYAT PELAPORAN</p>
            <h1 class="font-display text-[28px] font-normal text-[#3e332a]">Laporan Saya</h1>
            <p class="text-[14px] text-[#7a7168]">Pantau status verifikasi dan proses perbaikan fasilitas yang Anda laporkan.</p>
        </div>
        <a href="{{ route('pengguna.buat-laporan') }}" class="inline-flex w-fit items-center rounded-[7px] bg-[#3e332a] px-[14px] py-[12px] text-[13px] font-semibold text-[#faf8f2] hover:opacity-90">
            ＋&nbsp;&nbsp;Buat Laporan
        </a>
    </section>

    {{-- Filter --}}
    <section class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pengguna.laporan', ['q' => $search]) }}" class="rounded-[6px] px-3 py-1.5 text-[12px] {{ $statusFilter === '' ? 'bg-[#eef3ea] font-bold text-[#3e332a]' : 'bg-white text-[#3e332a] border border-[#e6e0d3]' }}">Semua</a>
            <a href="{{ route('pengguna.laporan', ['status' => 'menunggu', 'q' => $search]) }}" class="rounded-[6px] px-3 py-1.5 text-[12px] {{ $statusFilter === 'menunggu' ? 'bg-[#eef3ea] font-bold text-[#3e332a]' : 'bg-white text-[#3e332a] border border-[#e6e0d3]' }}">Menunggu</a>
            <a href="{{ route('pengguna.laporan', ['status' => 'diproses', 'q' => $search]) }}" class="rounded-[6px] px-3 py-1.5 text-[12px] {{ $statusFilter === 'diproses' ? 'bg-[#eef3ea] font-bold text-[#3e332a]' : 'bg-white text-[#3e332a] border border-[#e6e0d3]' }}">Diproses</a>
            <a href="{{ route('pengguna.laporan', ['status' => 'selesai', 'q' => $search]) }}" class="rounded-[6px] px-3 py-1.5 text-[12px] {{ $statusFilter === 'selesai' ? 'bg-[#eef3ea] font-bold text-[#3e332a]' : 'bg-white text-[#3e332a] border border-[#e6e0d3]' }}">Selesai</a>
        </div>
        <p class="text-[12px] text-[#7a7168]">{{ $myLaporans->count() }} laporan · Klik baris untuk lihat linimasa</p>
    </section>

    {{-- Tabel Riwayat --}}
    <section class="overflow-x-auto rounded-[12px] border border-[#e6e0d3] bg-white px-[20px] py-[10px]">
        <div class="min-w-[700px]">
            <div class="grid grid-cols-12 items-center gap-[12px] bg-[#f6f4ee] p-[12px] text-[11px] font-medium text-[#7a7168]">
                <span class="col-span-2">ID laporan</span>
                <span class="col-span-4">Fasilitas</span>
                <span class="col-span-2">Ruangan</span>
                <span class="col-span-2">Tanggal</span>
                <span class="col-span-2">Status</span>
            </div>

            @forelse ($myLaporans as $lap)
                @php
                    $badgeClass = match ($lap->status_perbaikan) {
                        'selesai' => 'bg-[#eef3ea] text-[#5f7f5f]',
                        'diproses' => 'bg-[#faf3df] text-[#8a6830]',
                        'dibatalkan' => 'bg-[#fbf1ee] text-[#a65446]',
                        default => 'bg-[#f6f4ee] text-[#7a7168]',
                    };
                    $isActiveRow = $selectedLaporan && $selectedLaporan->id === $lap->id;
                @endphp
                <div class="grid grid-cols-12 items-center gap-[12px] border-b border-[#f8f8f2] p-[12px] text-[12px] last:border-0 hover:bg-[#fcfaf6] {{ $isActiveRow ? 'bg-[#fcfaf6]' : '' }}">
                    <a href="{{ route('pengguna.laporan', ['laporan_id' => $lap->id, 'status' => $statusFilter]) }}" class="col-span-2 font-medium text-[#3e332a] hover:underline">
                        {{ $lap->kode_laporan }}
                    </a>
                    <a href="{{ route('pengguna.laporan', ['laporan_id' => $lap->id, 'status' => $statusFilter]) }}" class="col-span-4 text-[#3e332a]">
                        {{ $lap->asset?->nama_asset ?: $lap->judul_laporan }}
                    </a>
                    <span class="col-span-2 text-[#3e332a]">{{ $lap->ruangan?->nama_ruangan }}</span>
                    <span class="col-span-2 text-[#3e332a]">{{ $lap->tanggal_laporan->format('d M Y') }}</span>
                    <div class="col-span-2 flex items-center justify-between gap-2">
                        <span class="rounded-[5px] px-[9px] py-[5px] text-[11px] font-medium {{ $badgeClass }}">
                            {{ $lap->statusLabel() }}
                        </span>
                        @if ($lap->status_perbaikan === 'menunggu')
                            <form method="POST" action="{{ route('pengguna.laporan.batalkan', $lap) }}" onsubmit="return confirm('Batalkan laporan {{ $lap->kode_laporan }}?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="cursor-pointer text-[11px] font-medium text-[#a65446] hover:underline">Batalkan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="p-4 text-[12px] text-[#7a7168]">Belum ada laporan pada kategori ini.</p>
            @endforelse
        </div>
    </section>

    {{-- Linimasa Status --}}
    @if ($selectedLaporan)
        <section class="flex flex-col gap-[10px] rounded-[12px] bg-[#eef3ea] p-[22px]">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-[13px] font-semibold text-[#3e332a]">Riwayat status · {{ $selectedLaporan->kode_laporan }} ({{ $selectedLaporan->ruangan?->nama_ruangan }})</p>
                @if ($selectedLaporan->foto_bukti)
                    <a href="{{ asset('storage/'.$selectedLaporan->foto_bukti) }}" target="_blank" class="text-[11px] font-bold text-[#5f7f5f] underline">Lihat foto bukti ↗</a>
                @endif
            </div>

            <p class="text-[12px] text-[#3e332a]">{{ $selectedLaporan->deskripsi }}</p>

            @php
                $isVerified = $selectedLaporan->status_verifikasi === 'terverifikasi' || $selectedLaporan->verified_at !== null;
                $isProcessing = in_array($selectedLaporan->status_perbaikan, ['diproses', 'selesai'], true);
                $isDone = $selectedLaporan->status_perbaikan === 'selesai';
            @endphp

            <div class="mt-2 grid gap-[14px] sm:grid-cols-4">
                <div class="flex flex-col gap-[3px]">
                    <p class="text-[12px] font-medium text-[#3e332a]">✓ &nbsp;Dikirim</p>
                    <p class="text-[10px] text-[#7a7168]">{{ $selectedLaporan->tanggal_laporan->format('d M · H.i') }}</p>
                </div>
                <div class="flex flex-col gap-[3px]">
                    <p class="text-[12px] font-medium text-[#3e332a]">{{ $isVerified ? '✓' : '○' }} &nbsp;Diverifikasi</p>
                    <p class="text-[10px] text-[#7a7168]">{{ $selectedLaporan->verified_at ? $selectedLaporan->verified_at->format('d M · H.i') : 'Menunggu tinjauan' }}</p>
                </div>
                <div class="flex flex-col gap-[3px]">
                    <p class="text-[12px] font-medium text-[#3e332a]">{{ $isDone ? '✓' : ($isProcessing ? '●' : '○') }} &nbsp;Diproses</p>
                    <p class="text-[10px] text-[#7a7168]">{{ $selectedLaporan->processed_at ? $selectedLaporan->processed_at->format('d M · H.i') : 'Menunggu teknisi' }}</p>
                </div>
                <div class="flex flex-col gap-[3px]">
                    <p class="text-[12px] font-medium text-[#3e332a]">{{ $isDone ? '✓' : '○' }} &nbsp;Selesai</p>
                    <p class="text-[10px] text-[#7a7168]">{{ $selectedLaporan->completed_at ? $selectedLaporan->completed_at->format('d M · H.i') : 'Menunggu perbaikan' }}</p>
                </div>
            </div>

            @if ($selectedLaporan->catatan_tindak_lanjut)
                <p class="mt-2 rounded-[6px] bg-white/80 px-3 py-2 text-[12px] text-[#3e332a]">
                    <strong>Catatan Sarpras:</strong> {{ $selectedLaporan->catatan_tindak_lanjut }}
                </p>
            @endif
        </section>
    @endif
@endsection
