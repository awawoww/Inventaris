@extends('layouts.base')

@section('title', 'Rekap Laporan Sarpras (PDF) — Sivens')
@section('body-class', 'bg-white text-[#5a4336] min-h-screen')

@section('content')
<div class="mx-auto max-w-4xl p-8">
    <div class="no-print mb-6 flex items-center justify-between rounded-[10px] border border-[#e7e7dc] bg-[#f8f8f2] p-4">
        <a href="{{ route('sarpras.dashboard') }}" class="text-[13px] font-bold text-[#5a4336] hover:underline">← Kembali ke Admin Sarpras</a>
        <button type="button" onclick="window.print()" class="cursor-pointer rounded-[7px] bg-[#9ea378] px-4 py-2 text-[13px] font-bold text-[#5a4336]">
            Cetak / Simpan sebagai PDF
        </button>
    </div>

    <header class="border-b border-[#e7e7dc] pb-5">
        <p class="text-[11px] font-bold tracking-wider text-[#827c71]">SIVENS &nbsp;/&nbsp; REKAP INVENTARIS &amp; LAPORAN KERUSAKAN</p>
        <h1 class="mt-1 font-['Lora'] text-[28px] text-[#5a4336]">{{ $settings->nama_sekolah }} · Tahun Ajaran {{ $settings->tahun_ajaran }}</h1>
        <p class="mt-2 text-[13px] text-[#827c71]">
            {{ $laporans->count() }} laporan tercatat &nbsp;•&nbsp; {{ $totalAset }} unit aset &nbsp;•&nbsp; {{ $totalRuangan }} ruangan &nbsp;•&nbsp; Dicetak oleh {{ $generatedBy }} ({{ now()->format('d M Y H.i') }})
        </p>
    </header>

    <section class="mt-6">
        <h2 class="mb-3 font-['Lora'] text-[18px] text-[#5a4336]">Daftar Laporan Kerusakan</h2>
        <table class="w-full border-collapse text-left text-[12px]">
            <thead>
                <tr class="border-b border-[#e7e7dc] bg-[#f8f8f2] text-[#827c71]">
                    <th class="p-2.5">Kode</th>
                    <th class="p-2.5">Fasilitas</th>
                    <th class="p-2.5">Ruangan</th>
                    <th class="p-2.5">Pelapor</th>
                    <th class="p-2.5">Tingkat</th>
                    <th class="p-2.5">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($laporans as $lap)
                    <tr class="border-b border-[#f0efe8]">
                        <td class="p-2.5 font-medium">{{ $lap->kode_laporan }}</td>
                        <td class="p-2.5">{{ $lap->asset?->nama_asset ?? $lap->judul_laporan }}</td>
                        <td class="p-2.5">{{ $lap->ruangan?->nama_ruangan }}</td>
                        <td class="p-2.5">{{ $lap->user?->name }}</td>
                        <td class="p-2.5">{{ $lap->tingkatLabel() }}</td>
                        <td class="p-2.5">{{ $lap->statusLabel() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <section class="mt-8">
        <h2 class="mb-3 font-['Lora'] text-[18px] text-[#5a4336]">Ringkasan Inventaris Aset</h2>
        <table class="w-full border-collapse text-left text-[12px]">
            <thead>
                <tr class="border-b border-[#e7e7dc] bg-[#f8f8f2] text-[#827c71]">
                    <th class="p-2.5">Kode Aset</th>
                    <th class="p-2.5">Nama Aset</th>
                    <th class="p-2.5">Ruangan</th>
                    <th class="p-2.5">Kategori</th>
                    <th class="p-2.5">Jumlah</th>
                    <th class="p-2.5">Kondisi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($assets as $asset)
                    <tr class="border-b border-[#f0efe8]">
                        <td class="p-2.5 font-medium">{{ $asset->kode_asset }}</td>
                        <td class="p-2.5">{{ $asset->nama_asset }}</td>
                        <td class="p-2.5">{{ $asset->ruangan?->nama_ruangan }}</td>
                        <td class="p-2.5">{{ $asset->kategori?->nama_kategori }}</td>
                        <td class="p-2.5">{{ $asset->jumlah }}</td>
                        <td class="p-2.5">{{ $asset->kondisiLabel() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</div>
@endsection
