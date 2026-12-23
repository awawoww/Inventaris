@extends('layouts.workspace')

@section('title', 'Gedung & Ruangan — InspeksiKu')
@section('breadcrumb', 'Ruang kerja  /  Admin Sarpras  /  Gedung & Ruangan')
@section('search-action', route('sarpras.ruangan'))

@section('workspace-content')
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#7a7168]">MASTER DATA LOKASI</p>
            <h1 class="font-display text-[28px] font-normal text-[#3e332a]">Gedung &amp; Ruangan</h1>
            <p class="text-[14px] text-[#7a7168]">Kelola daftar gedung, ruangan, dan perbarui indikator warna kondisi ruangan.</p>
        </div>
    </section>

    {{-- Indikator Ruangan + Form Tambah Gedung & Ruangan --}}
    <section class="grid gap-[24px] xl:grid-cols-12">
        {{-- Indikator Ruangan --}}
        <div class="flex flex-col justify-between gap-[18px] rounded-[12px] border border-[#e6e0d3] bg-white p-[24px] xl:col-span-5">
            @if ($indikatorRuangan)
                <div class="flex flex-col gap-[16px]">
                    <h2 class=" text-[19px] font-medium text-[#3e332a]">Indikator ruangan</h2>

                    <form method="GET" action="{{ route('sarpras.ruangan') }}" class="flex flex-col gap-[7px]">
                        <label for="indikator_ruangan_select" class="text-[12px] font-medium text-[#3e332a]">Pilih ruangan</label>
                        <select id="indikator_ruangan_select" name="indikator_ruangan_id" onchange="this.form.submit()" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a]">
                            @foreach ($allRuangans as $room)
                                <option value="{{ $room->id }}" @selected($indikatorRuangan->id === $room->id)>
                                    {{ $room->nama_ruangan }} · {{ $room->kode_ruangan }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    <form method="POST" action="{{ route('sarpras.ruangan.kondisi', $indikatorRuangan) }}" class="flex flex-col gap-[14px]">
                        @csrf
                        @method('PATCH')
                        <p class="text-[12px] font-medium text-[#3e332a]">Kondisi ruangan</p>

                        <div class="flex flex-wrap gap-[8px]">
                            <label class="cursor-pointer">
                                <input type="radio" name="kondisi_ruangan" value="baik" class="peer sr-only" @checked($indikatorRuangan->kondisi_ruangan === 'baik')>
                                <span class="inline-block rounded-[5px] bg-[#eef3ea] px-[10px] py-[6px] text-[11px] font-medium text-[#5f7f5f] peer-checked:ring-2 peer-checked:ring-[#8fa07a]">
                                    {{ $indikatorRuangan->kondisi_ruangan === 'baik' ? '●' : '○' }} Baik
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="kondisi_ruangan" value="perbaikan" class="peer sr-only" @checked($indikatorRuangan->kondisi_ruangan === 'perbaikan')>
                                <span class="inline-block rounded-[5px] bg-[#faf3df] px-[10px] py-[6px] text-[11px] font-medium text-[#8a6830] peer-checked:ring-2 peer-checked:ring-[#cdb789]">
                                    {{ $indikatorRuangan->kondisi_ruangan === 'perbaikan' ? '●' : '○' }} Perbaikan
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="kondisi_ruangan" value="rusak_berat" class="peer sr-only" @checked($indikatorRuangan->kondisi_ruangan === 'rusak_berat')>
                                <span class="inline-block rounded-[5px] bg-[#fbf1ee] px-[10px] py-[6px] text-[11px] font-medium text-[#a65446] peer-checked:ring-2 peer-checked:ring-[#b97b6a]">
                                    {{ $indikatorRuangan->kondisi_ruangan === 'rusak_berat' ? '●' : '○' }} Rusak berat
                                </span>
                            </label>
                        </div>

                        <p class="text-[12px] leading-[1.45] text-[#7a7168]">
                            Gunakan “Baik” setelah seluruh perbaikan di ruangan dinyatakan selesai.
                        </p>

                        <div>
                            <button type="submit" class="cursor-pointer rounded-[7px] bg-[#3e332a] px-[14px] py-[11px] text-[13px] font-semibold text-[#faf8f2] hover:opacity-90">
                                Perbarui Indikator
                            </button>
                        </div>
                    </form>
                </div>

                <p class="text-[10px] text-[#7a7168]">
                    Terakhir diperbarui: {{ $user->name }} · {{ $indikatorRuangan->updated_at->format('d M Y') }}
                </p>
            @endif
        </div>

        {{-- Form Tambah Gedung & Ruangan --}}
        <div class="grid gap-[20px] rounded-[12px] border border-[#e6e0d3] bg-white p-[24px] md:grid-cols-2 xl:col-span-7">
            <form method="POST" action="{{ route('sarpras.gedung.store') }}" class="flex flex-col gap-3 rounded-[10px] bg-[#f6f4ee] p-4">
                @csrf
                <h2 class="text-[15px] font-medium text-[#3e332a]">Tambah Gedung Baru</h2>
                <input name="kode_gedung" required placeholder="Kode Gedung (mis. D)" class="rounded-[7px] border border-[#e6e0d3] bg-white p-2.5 text-[12px]">
                <input name="nama_gedung" required placeholder="Nama Gedung (mis. Gedung D)" class="rounded-[7px] border border-[#e6e0d3] bg-white p-2.5 text-[12px]">
                <input name="jumlah_lantai" type="number" min="1" value="1" required placeholder="Jumlah lantai" class="rounded-[7px] border border-[#e6e0d3] bg-white p-2.5 text-[12px]">
                <button type="submit" class="mt-auto cursor-pointer rounded-[7px] bg-[#3e332a] px-4 py-2.5 text-[12px] font-semibold text-[#faf8f2]">Simpan Gedung</button>
            </form>

            <form method="POST" action="{{ route('sarpras.ruangan.store') }}" class="flex flex-col gap-3 rounded-[10px] bg-[#f6f4ee] p-4">
                @csrf
                <h2 class="text-[15px] font-medium text-[#3e332a]">Tambah Ruangan Baru</h2>
                <div class="grid grid-cols-2 gap-2">
                    <select name="gedung_id" required class="rounded-[7px] border border-[#e6e0d3] bg-white p-2.5 text-[12px]">
                        @foreach ($gedungs as $g)
                            <option value="{{ $g->id }}">{{ $g->nama_gedung }}</option>
                        @endforeach
                    </select>
                    <select name="jenis_ruangan_id" required class="rounded-[7px] border border-[#e6e0d3] bg-white p-2.5 text-[12px]">
                        @foreach ($jenisRuangans as $jr)
                            <option value="{{ $jr->id }}">{{ $jr->nama_jenis }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <input name="kode_ruangan" required placeholder="Kode (mis. A.107)" class="rounded-[7px] border border-[#e6e0d3] bg-white p-2.5 text-[12px]">
                    <input name="lantai" type="number" min="1" value="1" required placeholder="Lantai" class="rounded-[7px] border border-[#e6e0d3] bg-white p-2.5 text-[12px]">
                </div>
                <input name="nama_ruangan" required placeholder="Nama Ruangan" class="rounded-[7px] border border-[#e6e0d3] bg-white p-2.5 text-[12px]">
                <div class="grid grid-cols-2 gap-2">
                    <select name="kondisi_ruangan" class="rounded-[7px] border border-[#e6e0d3] bg-white p-2.5 text-[12px]">
                        <option value="baik">Baik</option>
                        <option value="perbaikan">Perbaikan</option>
                        <option value="rusak_berat">Rusak berat</option>
                    </select>
                    <input name="penanggung_jawab" placeholder="Penanggung jawab" class="rounded-[7px] border border-[#e6e0d3] bg-white p-2.5 text-[12px]">
                </div>
                <button type="submit" class="cursor-pointer rounded-[7px] bg-[#3e332a] px-4 py-2.5 text-[12px] font-semibold text-[#faf8f2]">Tambah Ruangan</button>
            </form>
        </div>
    </section>

    {{-- Daftar Ruangan --}}
    <section class="flex flex-col gap-[16px] rounded-[12px] border border-[#e6e0d3] bg-white p-[24px]">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-display text-[21px] text-[#3e332a]">Daftar Ruangan ({{ $ruangans->count() }})</h2>
            <form method="GET" action="{{ route('sarpras.ruangan') }}" class="flex flex-wrap gap-2">
                <select name="gedung_id" onchange="this.form.submit()" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] px-3 py-2 text-[12px]">
                    <option value="">Semua gedung</option>
                    @foreach ($gedungs as $g)
                        <option value="{{ $g->id }}" @selected($gedungId === $g->id)>{{ $g->nama_gedung }}</option>
                    @endforeach
                </select>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari kode / ruangan..." class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] px-3 py-2 text-[12px]">
            </form>
        </div>

        <div class="overflow-x-auto">
            <div class="min-w-[700px]">
                <div class="grid grid-cols-12 gap-[10px] bg-[#f6f4ee] p-[12px] text-[11px] font-medium text-[#7a7168]">
                    <span class="col-span-2">Kode</span>
                    <span class="col-span-3">Nama Ruangan</span>
                    <span class="col-span-2">Gedung / Lantai</span>
                    <span class="col-span-2">Penanggung Jawab</span>
                    <span class="col-span-1">Aset</span>
                    <span class="col-span-2">Kondisi &amp; Aksi</span>
                </div>

                @foreach ($ruangans as $room)
                    <div class="grid grid-cols-12 items-center gap-[10px] border-b border-[#f8f8f2] p-[12px] text-[12px] last:border-0">
                        <span class="col-span-2 font-medium text-[#3e332a]">{{ $room->kode_ruangan }}</span>
                        <span class="col-span-3 text-[#3e332a]">{{ $room->nama_ruangan }}</span>
                        <span class="col-span-2 text-[#7a7168]">{{ $room->gedung?->nama_gedung }} · Lt.{{ $room->lantai }}</span>
                        <span class="col-span-2 text-[#7a7168]">{{ $room->penanggung_jawab ?: '-' }}</span>
                        <span class="col-span-1 text-[#3e332a]">{{ $room->assets_count }}</span>
                        <div class="col-span-2 flex items-center justify-between gap-2">
                            <span class="rounded-[5px] px-[8px] py-[4px] text-[11px] font-medium {{ $room->kondisi_ruangan === 'baik' ? 'bg-[#eef3ea] text-[#5f7f5f]' : ($room->kondisi_ruangan === 'perbaikan' ? 'bg-[#faf3df] text-[#8a6830]' : 'bg-[#fbf1ee] text-[#a65446]') }}">
                                {{ $room->kondisiShortLabel() }}
                            </span>
                            <form method="POST" action="{{ route('sarpras.ruangan.destroy', $room) }}" onsubmit="return confirm('Hapus ruangan {{ $room->nama_ruangan }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer text-[11px] text-[#a65446] hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
