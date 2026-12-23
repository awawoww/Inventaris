@extends('layouts.workspace')

@section('title', 'Aset & Fasilitas — InspeksiKu')
@section('breadcrumb', 'Ruang kerja  /  '.auth()->user()->roleLabel().'  /  Aset / Fasilitas')
@section('search-action', route('pengguna.aset'))

@section('workspace-content')
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#7a7168]">INVENTARIS SEKOLAH</p>
            <h1 class="font-display text-[28px] font-normal text-[#3e332a]">Aset &amp; Fasilitas</h1>
            <p class="text-[14px] text-[#7a7168]">Telusuri aset di setiap ruangan dan laporkan kerusakan dengan cepat.</p>
        </div>
        <a href="{{ route('pengguna.buat-laporan') }}" class="inline-flex w-fit items-center rounded-[7px] bg-[#3e332a] px-[14px] py-[12px] text-[13px] font-semibold text-[#faf8f2] hover:opacity-90">
            ＋&nbsp;&nbsp;Buat Laporan
        </a>
    </section>

    {{-- Filter Aset --}}
    <section class="rounded-[12px] border border-[#e6e0d3] bg-white p-[20px]">
        <form method="GET" action="{{ route('pengguna.aset') }}" class="grid gap-3 md:grid-cols-4">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau kode aset..." class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[11px] text-[13px] text-[#3e332a] focus:border-[#8fa07a] focus:bg-white focus:outline-none">

            <select name="ruangan_id" onchange="this.form.submit()" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[11px] text-[13px] text-[#3e332a]">
                <option value="">Semua ruangan</option>
                @foreach ($ruangans as $r)
                    <option value="{{ $r->id }}" @selected($ruanganId === $r->id)>{{ $r->kode_ruangan }} · {{ $r->nama_ruangan }}</option>
                @endforeach
            </select>

            <select name="kategori_id" onchange="this.form.submit()" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[11px] text-[13px] text-[#3e332a]">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" @selected($kategoriId === $k->id)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <select name="kondisi" onchange="this.form.submit()" class="flex-1 rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[11px] text-[13px] text-[#3e332a]">
                    <option value="">Semua kondisi</option>
                    <option value="baik" @selected($kondisi === 'baik')>Baik</option>
                    <option value="rusak_ringan" @selected($kondisi === 'rusak_ringan')>Rusak ringan</option>
                    <option value="rusak_sedang" @selected($kondisi === 'rusak_sedang')>Rusak sedang</option>
                    <option value="rusak_berat" @selected($kondisi === 'rusak_berat')>Rusak berat</option>
                </select>
                <button type="submit" class="rounded-[7px] bg-[#3e332a] px-4 text-[12px] font-semibold text-[#faf8f2]">Cari</button>
            </div>
        </form>
    </section>

    {{-- Tabel Aset --}}
    <section class="overflow-x-auto rounded-[12px] border border-[#e6e0d3] bg-white px-[20px] py-[12px]">
        <div class="min-w-[740px]">
            <div class="grid grid-cols-12 gap-[12px] bg-[#f6f4ee] p-[12px] text-[11px] font-medium text-[#7a7168]">
                <span class="col-span-2">Kode</span>
                <span class="col-span-3">Nama Aset</span>
                <span class="col-span-2">Ruangan</span>
                <span class="col-span-2">Kategori</span>
                <span class="col-span-1">Jumlah</span>
                <span class="col-span-2">Kondisi &amp; Aksi</span>
            </div>

            @forelse ($assets as $asset)
                <div class="grid grid-cols-12 items-center gap-[12px] border-b border-[#f8f8f2] p-[12px] text-[12px] last:border-0">
                    <span class="col-span-2 font-medium text-[#3e332a]">{{ $asset->kode_asset }}</span>
                    <span class="col-span-3 text-[#3e332a]">{{ $asset->nama_asset }}</span>
                    <span class="col-span-2 text-[#7a7168]">{{ $asset->ruangan?->nama_ruangan }}</span>
                    <span class="col-span-2 text-[#7a7168]">{{ $asset->kategori?->nama_kategori }}</span>
                    <span class="col-span-1 text-[#3e332a]">{{ $asset->jumlah }}</span>
                    <div class="col-span-2 flex items-center justify-between gap-2">
                        <span class="rounded-[5px] px-[8px] py-[4px] text-[11px] font-medium {{ $asset->kondisi_asset === 'baik' ? 'bg-[#eef3ea] text-[#5f7f5f]' : ($asset->kondisi_asset === 'rusak_berat' ? 'bg-[#fbf1ee] text-[#a65446]' : 'bg-[#faf3df] text-[#8a6830]') }}">
                            {{ $asset->kondisiLabel() }}
                        </span>
                        <a href="{{ route('pengguna.buat-laporan', ['ruangan_id' => $asset->ruangan_id, 'asset_id' => $asset->id]) }}" class="font-bold text-[#3e332a] hover:underline">Lapor →</a>
                    </div>
                </div>
            @empty
                <p class="p-4 text-[12px] text-[#7a7168]">Tidak ada aset yang cocok dengan pencarian Anda.</p>
            @endforelse

            <div class="flex flex-wrap items-center justify-between gap-2 p-[12px] text-[11px] text-[#7a7168]">
                <span>Menampilkan {{ $assets->firstItem() ?? 0 }}–{{ $assets->lastItem() ?? 0 }} dari {{ $assets->total() }} aset</span>
                <div>{{ $assets->links() }}</div>
            </div>
        </div>
    </section>
@endsection
