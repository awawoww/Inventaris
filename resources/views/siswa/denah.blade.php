@extends('layouts.workspace')

@section('title', 'Denah Sekolah — InspeksiKu')
@section('breadcrumb', 'Ruang kerja  /  '.auth()->user()->roleLabel().'  /  Denah')
@section('search-action', route('pengguna.denah'))

@section('workspace-content')
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#7a7168]">PETA FASILITAS SEKOLAH</p>
            <h1 class="font-display text-[28px] font-normal text-[#3e332a]">Denah Sekolah</h1>
            <p class="text-[14px] text-[#7a7168]">Pilih ruangan untuk melihat data aset dan kondisinya.</p>
        </div>
        <a href="{{ route('pengguna.buat-laporan', ['ruangan_id' => $selectedRuangan?->id]) }}" class="inline-flex w-fit items-center rounded-[7px] bg-[#3e332a] px-[14px] py-[12px] text-[13px] font-semibold text-[#faf8f2] hover:opacity-90">
            ＋&nbsp;&nbsp;Laporkan Ruangan Ini
        </a>
    </section>

    <section class="flex flex-col gap-[18px] rounded-[12px] border border-[#e6e0d3] bg-white p-[24px]">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-[19px] font-medium text-[#3e332a]">Daftar ruangan</h2>
            <p class="text-[12px] text-[#7a7168]">{{ $ruangans->count() }} ruangan ditampilkan</p>
        </div>

        <form method="GET" action="{{ route('pengguna.denah') }}" class="flex flex-wrap gap-[8px]">
            @if ($search !== '')
                <input type="hidden" name="q" value="{{ $search }}">
            @endif
            <select name="gedung_id" onchange="this.form.submit()" class="cursor-pointer rounded-[7px] border border-[#e6e0d3] bg-white px-[12px] py-[10px] text-[13px] text-[#3e332a]">
                @foreach ($gedungs as $gedung)
                    <option value="{{ $gedung->id }}" @selected($selectedGedungId === $gedung->id)>{{ $gedung->nama_gedung }}</option>
                @endforeach
            </select>

            @php
                $currentGedung = $gedungs->firstWhere('id', $selectedGedungId);
                $maxLantai = $currentGedung?->jumlah_lantai ?? 2;
            @endphp
            <select name="lantai" onchange="this.form.submit()" class="cursor-pointer rounded-[7px] border border-[#e6e0d3] bg-white px-[12px] py-[10px] text-[13px] text-[#3e332a]">
                @for ($l = 1; $l <= $maxLantai; $l++)
                    <option value="{{ $l }}" @selected($selectedLantai === $l)>Lantai {{ $l }}</option>
                @endfor
            </select>

            <select name="kondisi" onchange="this.form.submit()" class="cursor-pointer rounded-[7px] border border-[#e6e0d3] bg-white px-[12px] py-[10px] text-[13px] text-[#3e332a]">
                <option value="">Semua kondisi</option>
                <option value="baik" @selected($selectedKondisi === 'baik')>Baik</option>
                <option value="perbaikan" @selected($selectedKondisi === 'perbaikan')>Perbaikan</option>
                <option value="rusak_berat" @selected($selectedKondisi === 'rusak_berat')>Rusak berat</option>
            </select>
        </form>

        <div class="grid gap-[12px] sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($ruangans as $room)
                @php
                    $isSelected = $selectedRuangan && $selectedRuangan->id === $room->id;
                    $cardStyle = match ($room->kondisi_ruangan) {
                        'perbaikan' => $isSelected ? 'bg-[#faf3df] border-2 border-[#cdb789]' : 'bg-[#faf3df] border border-[#e4d5b2]',
                        'rusak_berat' => $isSelected ? 'bg-[#fbf1ee] border-2 border-[#b97b6a]' : 'bg-[#fbf1ee] border border-[#ebd2c6]',
                        default => $isSelected ? 'bg-[#eef3ea] border-2 border-[#9ea378]' : 'bg-[#eef3ea] border border-[#d8dfca]',
                    };
                    $statusTextColor = match ($room->kondisi_ruangan) {
                        'perbaikan' => 'text-[#8a6830]',
                        'rusak_berat' => 'text-[#a65446]',
                        default => 'text-[#5f7f5f]',
                    };
                @endphp
                <a
                    href="{{ route('pengguna.denah', ['gedung_id' => $selectedGedungId, 'lantai' => $selectedLantai, 'kondisi' => $selectedKondisi, 'ruangan_id' => $room->id]) }}#detail-ruangan"
                    class="flex min-h-[118px] flex-col justify-between gap-3 rounded-[8px] p-[16px] text-left transition hover:brightness-[0.98] {{ $cardStyle }}"
                >
                    <div class="flex flex-col gap-[3px]">
                        <span class="text-[10px] font-medium uppercase tracking-wide text-[#7a7168]">{{ $room->kode_ruangan }}</span>
                        <span class="text-[15px] font-semibold text-[#3e332a]">{{ $room->nama_ruangan }}</span>
                    </div>
                    <div class="flex items-end justify-between gap-2">
                        <span class="text-[11px] {{ $statusTextColor }}">{{ $room->kondisiShortLabel() }}</span>
                        <span class="text-[11px] text-[#7a7168]">{{ $room->assets_count }} aset</span>
                    </div>
                </a>
            @empty
                <div class="col-span-full rounded-[8px] border border-dashed border-[#e6e0d3] bg-[#f6f4ee] p-6 text-center text-[12px] text-[#7a7168]">
                    Tidak ada ruangan yang sesuai dengan filter ini.
                </div>
            @endforelse
        </div>

        <div class="flex flex-wrap items-center gap-[20px] text-[11px]">
            <span class="text-[#5f7f5f]">● &nbsp;Baik</span>
            <span class="text-[#8a6830]">● &nbsp;Perbaikan</span>
            <span class="text-[#a65446]">● &nbsp;Rusak berat</span>
        </div>
    </section>

    @if ($selectedRuangan)
        <section id="detail-ruangan" class="flex flex-col gap-[14px]">
            <h2 class="font-display text-[21px] text-[#3e332a]">Detail ruangan &amp; aset</h2>

            <div class="flex flex-col gap-[28px] rounded-[12px] border border-[#e6e0d3] bg-white p-[24px] lg:flex-row">
                <div class="flex w-full flex-col gap-[10px] lg:w-[250px] lg:shrink-0">
                    <p class="text-[10px] uppercase tracking-wide text-[#7a7168]">
                        {{ $selectedRuangan->gedung?->nama_gedung }} &nbsp;/&nbsp; Lantai {{ $selectedRuangan->lantai }} &nbsp;/&nbsp; {{ $selectedRuangan->kode_ruangan }}
                    </p>
                    <h3 class="font-display text-[23px] font-normal text-[#3e332a]">{{ $selectedRuangan->nama_ruangan }}</h3>
                    <div>
                        <span class="inline-block rounded-[5px] px-[9px] py-[5px] text-[11px] font-medium {{ $selectedRuangan->kondisi_ruangan === 'baik' ? 'bg-[#eef3ea] text-[#5f7f5f]' : ($selectedRuangan->kondisi_ruangan === 'perbaikan' ? 'bg-[#faf3df] text-[#8a6830]' : 'bg-[#fbf1ee] text-[#a65446]') }}">
                            {{ $selectedRuangan->kondisiLabel() }}
                        </span>
                    </div>
                    <p class="text-[12px] text-[#7a7168]">
                        {{ $selectedRuangan->assets->sum('jumlah') }} aset · Penanggung jawab: {{ $selectedRuangan->penanggung_jawab ?: 'Tim Sarpras' }}
                    </p>
                </div>

                <div class="min-w-0 flex-1 overflow-x-auto">
                    <div class="min-w-[520px]">
                        <div class="grid grid-cols-12 gap-[12px] bg-[#f6f4ee] p-[10px] text-[11px] font-medium text-[#7a7168]">
                            <span class="col-span-5">Aset / kode</span>
                            <span class="col-span-3">Kategori</span>
                            <span class="col-span-2">Kondisi</span>
                            <span class="col-span-2">Aksi</span>
                        </div>
                        @forelse ($selectedRuangan->assets as $asset)
                            <div class="grid grid-cols-12 items-center gap-[12px] border-b border-[#f8f8f2] p-[10px] text-[12px] last:border-0">
                                <span class="col-span-5 font-medium text-[#3e332a]">{{ $asset->nama_asset }} · {{ $asset->kode_asset }}</span>
                                <span class="col-span-3 text-[#7a7168]">{{ $asset->kategori?->nama_kategori }}</span>
                                <span class="col-span-2">
                                    <span class="inline-block rounded-[5px] px-[8px] py-[4px] text-[11px] font-medium {{ $asset->kondisi_asset === 'baik' ? 'bg-[#eef3ea] text-[#5f7f5f]' : ($asset->kondisi_asset === 'rusak_berat' ? 'bg-[#fbf1ee] text-[#a65446]' : 'bg-[#faf3df] text-[#8a6830]') }}">
                                        {{ $asset->kondisiLabel() }}
                                    </span>
                                </span>
                                <span class="col-span-2">
                                    <a href="{{ route('pengguna.buat-laporan', ['ruangan_id' => $selectedRuangan->id, 'asset_id' => $asset->id]) }}" class="font-bold text-[#3e332a] hover:underline">
                                        Laporkan →
                                    </a>
                                </span>
                            </div>
                        @empty
                            <p class="p-4 text-[12px] text-[#7a7168]">Belum ada data aset terdaftar di ruangan ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
