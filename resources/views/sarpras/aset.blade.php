@extends('layouts.workspace')

@section('title', 'Aset & Kategori — InspeksiKu')
@section('breadcrumb', 'Ruang kerja  /  Admin Sarpras  /  Aset & Kategori')
@section('search-action', route('sarpras.aset'))

@section('workspace-content')
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#7a7168]">MASTER DATA INVENTARIS</p>
            <h1 class="font-display text-[28px] font-normal text-[#3e332a]">Aset &amp; Kategori</h1>
            <p class="text-[14px] text-[#7a7168]">Kelola kategori barang dan data inventaris di setiap ruangan sekolah.</p>
        </div>
    </section>

    {{-- Form Tambah Kategori & Tambah Aset --}}
    <section class="grid gap-[24px] lg:grid-cols-12">
        <form method="POST" action="{{ route('sarpras.kategori.store') }}" class="flex flex-col gap-3 rounded-[12px] border border-[#e6e0d3] bg-white p-[24px] lg:col-span-4">
            @csrf
            <h2 class="text-[16px] font-medium text-[#3e332a]">Tambah Kategori Aset</h2>
            <input name="nama_kategori" required placeholder="Nama kategori (mis. Alat Laboratorium)" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
            <button type="submit" class="cursor-pointer rounded-[7px] bg-[#3e332a] px-4 py-2.5 text-[13px] font-semibold text-[#faf8f2]">Simpan Kategori</button>

            <div class="mt-3 border-t border-[#f8f8f2] pt-3">
                <p class="mb-2 text-[12px] font-medium text-[#7a7168]">Kategori terdaftar</p>
                @foreach ($kategoris as $kat)
                    <div class="flex justify-between py-1 text-[12px]">
                        <span>{{ $kat->nama_kategori }}</span>
                        <span class="text-[#7a7168]">{{ (int) ($kat->assets_sum_jumlah ?? 0) }} unit</span>
                    </div>
                @endforeach
            </div>
        </form>

        <form method="POST" action="{{ route('sarpras.aset.store') }}" class="flex flex-col gap-3 rounded-[12px] border border-[#e6e0d3] bg-white p-[24px] lg:col-span-8">
            @csrf
            <h2 class="text-[16px] font-medium text-[#3e332a]">Tambah Aset Inventaris</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                <select name="ruangan_id" required class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
                    @foreach ($ruangans as $r)
                        <option value="{{ $r->id }}">{{ $r->kode_ruangan }} · {{ $r->nama_ruangan }}</option>
                    @endforeach
                </select>
                <select name="kategori_id" required class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid gap-3 sm:grid-cols-3">
                <input name="kode_asset" required placeholder="Kode (mis. AST-130)" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
                <input name="nama_asset" required placeholder="Nama Aset" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
                <input name="jumlah" type="number" min="1" value="1" required placeholder="Jumlah" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <select name="kondisi_asset" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
                    <option value="baik">Baik</option>
                    <option value="rusak_ringan">Rusak ringan</option>
                    <option value="rusak_sedang">Rusak sedang</option>
                    <option value="rusak_berat">Rusak berat</option>
                </select>
                <input name="keterangan" placeholder="Keterangan tambahan (opsional)" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
            </div>
            <div>
                <button type="submit" class="cursor-pointer rounded-[7px] bg-[#3e332a] px-5 py-2.5 text-[13px] font-semibold text-[#faf8f2]">Tambah Aset</button>
            </div>
        </form>
    </section>

    {{-- Daftar Aset --}}
    <section class="flex flex-col gap-[16px] rounded-[12px] border border-[#e6e0d3] bg-white p-[24px]">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-display text-[21px] text-[#3e332a]">Daftar Aset Terdaftar</h2>
            <form method="GET" action="{{ route('sarpras.aset') }}" class="flex flex-wrap gap-2">
                <select name="ruangan_id" onchange="this.form.submit()" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] px-3 py-2 text-[12px]">
                    <option value="">Semua ruangan</option>
                    @foreach ($ruangans as $r)
                        <option value="{{ $r->id }}" @selected($ruanganId === $r->id)>{{ $r->kode_ruangan }} · {{ $r->nama_ruangan }}</option>
                    @endforeach
                </select>
                <select name="kategori_id" onchange="this.form.submit()" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] px-3 py-2 text-[12px]">
                    <option value="">Semua kategori</option>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}" @selected($kategoriId === $k->id)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari aset..." class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] px-3 py-2 text-[12px]">
            </form>
        </div>

        <div class="overflow-x-auto">
            <div class="min-w-[740px]">
                <div class="grid grid-cols-12 gap-[10px] bg-[#f6f4ee] p-[12px] text-[11px] font-medium text-[#7a7168]">
                    <span class="col-span-2">Kode</span>
                    <span class="col-span-3">Nama Aset</span>
                    <span class="col-span-2">Ruangan</span>
                    <span class="col-span-2">Kategori</span>
                    <span class="col-span-1">Jumlah</span>
                    <span class="col-span-2">Kondisi &amp; Aksi</span>
                </div>

                @foreach ($assets as $asset)
                    <div class="grid grid-cols-12 items-center gap-[10px] border-b border-[#f8f8f2] p-[12px] text-[12px] last:border-0">
                        <span class="col-span-2 font-medium text-[#3e332a]">{{ $asset->kode_asset }}</span>
                        <span class="col-span-3 text-[#3e332a]">{{ $asset->nama_asset }}</span>
                        <span class="col-span-2 text-[#7a7168]">{{ $asset->ruangan?->nama_ruangan }}</span>
                        <span class="col-span-2 text-[#7a7168]">{{ $asset->kategori?->nama_kategori }}</span>
                        <span class="col-span-1 text-[#3e332a]">{{ $asset->jumlah }}</span>
                        <div class="col-span-2 flex items-center justify-between gap-2">
                            <span class="rounded-[5px] px-[8px] py-[4px] text-[11px] font-medium {{ $asset->kondisi_asset === 'baik' ? 'bg-[#eef3ea] text-[#5f7f5f]' : ($asset->kondisi_asset === 'rusak_berat' ? 'bg-[#fbf1ee] text-[#a65446]' : 'bg-[#faf3df] text-[#8a6830]') }}">
                                {{ $asset->kondisiLabel() }}
                            </span>
                            <form method="POST" action="{{ route('sarpras.aset.destroy', $asset) }}" onsubmit="return confirm('Hapus aset {{ $asset->nama_asset }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer text-[11px] text-[#a65446] hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach

                <div class="flex flex-wrap items-center justify-between gap-2 pt-3 text-[11px] text-[#7a7168]">
                    <span>Menampilkan {{ $assets->firstItem() ?? 0 }}–{{ $assets->lastItem() ?? 0 }} dari {{ $assets->total() }} aset</span>
                    <div>{{ $assets->links() }}</div>
                </div>
            </div>
        </div>
    </section>
@endsection
