@extends('layouts.workspace')

@section('title', 'Denah Sekolah — Sivens')
@section('breadcrumb', 'Ruang kerja  /  '.auth()->user()->roleLabel().'  /  Denah')
@section('search-action', route('pengguna.denah'))

@section('workspace-content')
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#827c71]">PETA FASILITAS SEKOLAH</p>
            <h1 class="font-['Lora'] text-[28px] font-normal text-[#5a4336]">Denah Sekolah Interaktif</h1>
            <p class="text-[14px] text-[#827c71]">Klik ruangan pada denah untuk melihat detail inventaris dan kondisi terkini.</p>
        </div>
        <a href="{{ route('pengguna.buat-laporan', ['ruangan_id' => $selectedRuangan?->id]) }}" class="inline-flex w-fit items-center rounded-[7px] bg-[#9ea378] px-[14px] py-[12px] text-[13px] font-bold text-[#5a4336] hover:opacity-90">
            ＋&nbsp;&nbsp;Laporkan Ruangan Ini
        </a>
    </section>

    {{-- Denah & Kalender --}}
    <section class="grid gap-[24px] xl:grid-cols-12">
        <div class="flex flex-col gap-[18px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px] xl:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-['DM_Sans'] text-[19px] font-medium text-[#5a4336]">Jelajahi denah sekolah</h2>
                <p class="text-[12px] text-[#827c71]">Klik ruangan untuk detail</p>
            </div>

            <form method="GET" action="{{ route('pengguna.denah') }}" class="flex flex-wrap gap-[8px]">
                <input type="hidden" name="bulan" value="{{ $calendarMonth->format('Y-m') }}">
                @if ($search !== '')
                    <input type="hidden" name="q" value="{{ $search }}">
                @endif
                <select name="gedung_id" onchange="this.form.submit()" class="cursor-pointer rounded-[7px] border border-[#e7e7dc] bg-white px-[12px] py-[10px] text-[13px] font-bold text-[#5a4336]">
                    @foreach ($gedungs as $gedung)
                        <option value="{{ $gedung->id }}" @selected($selectedGedungId === $gedung->id)>{{ $gedung->nama_gedung }}</option>
                    @endforeach
                </select>

                @php
                    $currentGedung = $gedungs->firstWhere('id', $selectedGedungId);
                    $maxLantai = $currentGedung?->jumlah_lantai ?? 2;
                @endphp
                <select name="lantai" onchange="this.form.submit()" class="cursor-pointer rounded-[7px] border border-[#e7e7dc] bg-white px-[12px] py-[10px] text-[13px] font-bold text-[#5a4336]">
                    @for ($l = 1; $l <= $maxLantai; $l++)
                        <option value="{{ $l }}" @selected($selectedLantai === $l)>Lantai {{ $l }}</option>
                    @endfor
                </select>

                <select name="kondisi" onchange="this.form.submit()" class="cursor-pointer rounded-[7px] border border-[#e7e7dc] bg-white px-[12px] py-[10px] text-[13px] font-bold text-[#5a4336]">
                    <option value="">Semua kondisi</option>
                    <option value="baik" @selected($selectedKondisi === 'baik')>Baik</option>
                    <option value="perbaikan" @selected($selectedKondisi === 'perbaikan')>Perbaikan</option>
                    <option value="rusak_berat" @selected($selectedKondisi === 'rusak_berat')>Rusak berat</option>
                </select>
            </form>

            <div class="flex flex-col gap-[10px] rounded-[8px] bg-[#f8f8f2] p-[16px]">
                <div class="grid gap-[10px] sm:grid-cols-3">
                    @forelse ($ruangansUtara as $room)
                        @php
                            $isSelected = $selectedRuangan && $selectedRuangan->id === $room->id;
                            $cardStyle = match ($room->kondisi_ruangan) {
                                'perbaikan' => $isSelected ? 'bg-[#f6edd7] border-2 border-[#cdb789]' : 'bg-[#f6edd7] border border-[#e4d5b2]',
                                'rusak_berat' => $isSelected ? 'bg-[#f7e8e1] border-2 border-[#b97b6a]' : 'bg-[#f7e8e1] border border-[#ebd2c6]',
                                default => $isSelected ? 'bg-[#edf1e3] border-2 border-[#9ea378]' : 'bg-[#edf1e3] border border-[#d8dfca]',
                            };
                            $statusTextColor = match ($room->kondisi_ruangan) {
                                'perbaikan' => 'text-[#a37c3d]',
                                'rusak_berat' => 'text-[#ae6254]',
                                default => 'text-[#5e714a]',
                            };
                        @endphp
                        <a
                            href="{{ route('pengguna.denah', ['gedung_id' => $selectedGedungId, 'lantai' => $selectedLantai, 'kondisi' => $selectedKondisi, 'ruangan_id' => $room->id, 'bulan' => $calendarMonth->format('Y-m')]) }}#detail-ruangan"
                            class="flex flex-col gap-[3px] rounded-[5px] p-[16px] text-left transition hover:brightness-[0.98] {{ $cardStyle }}"
                        >
                            <span class="text-[10px] font-medium text-[#827c71]">{{ $room->kode_ruangan }}</span>
                            <span class="text-[13px] font-bold text-[#5a4336]">{{ $room->nama_ruangan }}</span>
                            <span class="text-[11px] {{ $statusTextColor }}">{{ $room->kondisiShortLabel() }}</span>
                        </a>
                    @empty
                        <div class="col-span-3 rounded-[5px] border border-dashed border-[#e7e7dc] bg-white p-4 text-center text-[12px] text-[#827c71]">
                            Tidak ada ruangan di sisi utara untuk filter ini.
                        </div>
                    @endforelse
                </div>

                <p class="py-1 text-center text-[9px] tracking-[0.22em] text-[#827c71]">KORIDOR &nbsp;•&nbsp; PINTU MASUK &nbsp;→</p>

                @if ($ruangansSelatan->isNotEmpty())
                    <div class="grid gap-[10px] sm:grid-cols-3">
                        @foreach ($ruangansSelatan as $room)
                            @php
                                $isSelected = $selectedRuangan && $selectedRuangan->id === $room->id;
                                $cardStyle = match ($room->kondisi_ruangan) {
                                    'perbaikan' => $isSelected ? 'bg-[#f6edd7] border-2 border-[#cdb789]' : 'bg-[#f6edd7] border border-[#e4d5b2]',
                                    'rusak_berat' => $isSelected ? 'bg-[#f7e8e1] border-2 border-[#b97b6a]' : 'bg-[#f7e8e1] border border-[#ebd2c6]',
                                    default => $isSelected ? 'bg-[#edf1e3] border-2 border-[#9ea378]' : 'bg-[#edf1e3] border border-[#d8dfca]',
                                };
                                $statusTextColor = match ($room->kondisi_ruangan) {
                                    'perbaikan' => 'text-[#a37c3d]',
                                    'rusak_berat' => 'text-[#ae6254]',
                                    default => 'text-[#5e714a]',
                                };
                            @endphp
                            <a
                                href="{{ route('pengguna.denah', ['gedung_id' => $selectedGedungId, 'lantai' => $selectedLantai, 'kondisi' => $selectedKondisi, 'ruangan_id' => $room->id, 'bulan' => $calendarMonth->format('Y-m')]) }}#detail-ruangan"
                                class="flex flex-col gap-[3px] rounded-[5px] p-[15px] text-left transition hover:brightness-[0.98] {{ $cardStyle }}"
                            >
                                <span class="text-[10px] text-[#827c71]">{{ $room->kode_ruangan }}</span>
                                <span class="text-[13px] font-medium text-[#5a4336]">{{ $room->nama_ruangan }}</span>
                                <span class="text-[11px] {{ $statusTextColor }}">{{ $room->kondisiShortLabel() }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-[20px] text-[11px]">
                <span class="text-[#5e714a]">● &nbsp;Baik</span>
                <span class="text-[#a37c3d]">● &nbsp;Perbaikan</span>
                <span class="text-[#ae6254]">● &nbsp;Rusak berat</span>
            </div>
        </div>

        {{-- Kalender Bulanan --}}
        <div class="flex flex-col justify-between gap-[12px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px] xl:col-span-4">
            <div class="flex flex-col gap-[12px]">
                @php
                    $prevMonth = $calendarMonth->copy()->subMonth()->format('Y-m');
                    $nextMonth = $calendarMonth->copy()->addMonth()->format('Y-m');
                    $monthNames = [
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                    ];
                    $monthLabel = $monthNames[$calendarMonth->month].' '.$calendarMonth->year;
                    $startOffset = $calendarMonth->dayOfWeekIso - 1;
                    $daysInMonth = $calendarMonth->daysInMonth;
                    $eventDays = $jadwals->pluck('tanggal')->map(fn ($d) => (int) $d->format('j'))->all();
                @endphp

                <div class="flex items-center justify-between">
                    <h2 class="font-['DM_Sans'] text-[19px] font-medium text-[#5a4336]">{{ $monthLabel }}</h2>
                    <div class="flex items-center gap-3 text-[14px] text-[#827c71]">
                        <a href="{{ route('pengguna.denah', ['gedung_id' => $selectedGedungId, 'lantai' => $selectedLantai, 'kondisi' => $selectedKondisi, 'bulan' => $prevMonth]) }}" class="rounded px-1.5 py-0.5 hover:bg-[#f8f8f2]">‹</a>
                        <a href="{{ route('pengguna.denah', ['gedung_id' => $selectedGedungId, 'lantai' => $selectedLantai, 'kondisi' => $selectedKondisi, 'bulan' => $nextMonth]) }}" class="rounded px-1.5 py-0.5 hover:bg-[#f8f8f2]">›</a>
                    </div>
                </div>
                <p class="text-[12px] text-[#827c71]">Agenda &amp; pemeliharaan</p>

                <div class="grid grid-cols-7 text-center text-[11px] font-medium text-[#827c71]">
                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                </div>

                <div class="grid grid-cols-7 gap-y-1 text-center text-[12px]">
                    @for ($i = 0; $i < $startOffset; $i++)
                        <span class="p-[3px]">&nbsp;</span>
                    @endfor
                    @for ($day = 1; $day <= $daysInMonth; $day++)
                        @php $hasEvent = in_array($day, $eventDays, true); @endphp
                        <span class="rounded-[5px] p-[4px] {{ $hasEvent ? 'bg-[#9ea378] font-bold text-[#5a4336]' : 'text-[#5a4336]' }}">{{ $day }}</span>
                    @endfor
                </div>
            </div>

            @if ($jadwals->isNotEmpty())
                @php $nearest = $jadwals->first(); @endphp
                <div class="flex flex-col gap-[4px] rounded-[7px] bg-[#f5f0ce] p-[12px]">
                    <p class="text-[12px] font-medium text-[#5a4336]">
                        {{ $nearest->tanggal->format('d') }} {{ $monthNames[$nearest->tanggal->month] }} &nbsp;•&nbsp; {{ $nearest->judul }}
                    </p>
                    <p class="text-[11px] text-[#827c71]">{{ $nearest->ruangan?->nama_ruangan }} · {{ $nearest->waktu }}</p>
                </div>
            @else
                <div class="rounded-[7px] bg-[#f8f8f2] p-[12px] text-[11px] text-[#827c71]">
                    Belum ada jadwal pemeliharaan di bulan ini.
                </div>
            @endif
        </div>
    </section>

    {{-- Detail Ruangan Terpilih --}}
    @if ($selectedRuangan)
        <section id="detail-ruangan" class="flex flex-col gap-[14px]">
            <h2 class="font-['Lora'] text-[21px] text-[#5a4336]">Detail ruangan &amp; aset</h2>

            <div class="flex flex-col gap-[28px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px] lg:flex-row">
                <div class="flex w-full flex-col gap-[10px] lg:w-[250px] lg:shrink-0">
                    <p class="text-[10px] uppercase tracking-wide text-[#827c71]">
                        {{ $selectedRuangan->gedung?->nama_gedung }} &nbsp;/&nbsp; Lantai {{ $selectedRuangan->lantai }} &nbsp;/&nbsp; {{ $selectedRuangan->kode_ruangan }}
                    </p>
                    <h3 class="font-['Lora'] text-[23px] font-normal text-[#5a4336]">{{ $selectedRuangan->nama_ruangan }}</h3>
                    <div>
                        <span class="inline-block rounded-[5px] px-[9px] py-[5px] text-[11px] font-medium {{ $selectedRuangan->kondisi_ruangan === 'baik' ? 'bg-[#edf1e3] text-[#5e714a]' : ($selectedRuangan->kondisi_ruangan === 'perbaikan' ? 'bg-[#f6edd7] text-[#a37c3d]' : 'bg-[#f7e8e1] text-[#ae6254]') }}">
                            {{ $selectedRuangan->kondisiLabel() }}
                        </span>
                    </div>
                    <p class="text-[12px] text-[#827c71]">
                        {{ $selectedRuangan->assets->sum('jumlah') }} aset · Penanggung jawab: {{ $selectedRuangan->penanggung_jawab ?? 'Tim Sarpras' }}
                    </p>
                </div>

                <div class="min-w-0 flex-1 overflow-x-auto">
                    <div class="min-w-[520px]">
                        <div class="grid grid-cols-12 gap-[12px] bg-[#f8f8f2] p-[10px] text-[11px] font-medium text-[#827c71]">
                            <span class="col-span-5">Aset / kode</span>
                            <span class="col-span-3">Kategori</span>
                            <span class="col-span-2">Kondisi</span>
                            <span class="col-span-2">Aksi</span>
                        </div>
                        @forelse ($selectedRuangan->assets as $asset)
                            <div class="grid grid-cols-12 items-center gap-[12px] border-b border-[#f8f8f2] p-[10px] text-[12px] last:border-0">
                                <span class="col-span-5 font-medium text-[#5a4336]">{{ $asset->nama_asset }} · {{ $asset->kode_asset }}</span>
                                <span class="col-span-3 text-[#827c71]">{{ $asset->kategori?->nama_kategori }}</span>
                                <span class="col-span-2">
                                    <span class="inline-block rounded-[5px] px-[8px] py-[4px] text-[11px] font-medium {{ $asset->kondisi_asset === 'baik' ? 'bg-[#edf1e3] text-[#5e714a]' : ($asset->kondisi_asset === 'rusak_berat' ? 'bg-[#f7e8e1] text-[#ae6254]' : 'bg-[#f6edd7] text-[#a37c3d]') }}">
                                        {{ $asset->kondisiLabel() }}
                                    </span>
                                </span>
                                <span class="col-span-2">
                                    <a href="{{ route('pengguna.buat-laporan', ['ruangan_id' => $selectedRuangan->id, 'asset_id' => $asset->id]) }}" class="font-bold text-[#5a4336] hover:underline">
                                        Laporkan →
                                    </a>
                                </span>
                            </div>
                        @empty
                            <p class="p-4 text-[12px] text-[#827c71]">Belum ada data aset terdaftar di ruangan ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
