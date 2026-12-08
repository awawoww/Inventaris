@extends('layouts.workspace')

@section('title', 'Ringkasan - InspeksiKu')
@section('breadcrumb', 'Ringkasan')

@section('workspace-content')
    <section class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
        <div>
            <p class="text-[13px] font-medium text-[#7a8a72]">Halo, {{ explode(' ', $user->name)[0] }}</p>
            <h1 class="mt-2 font-display text-[34px] leading-[1.1] tracking-[-0.02em] text-[#3e332a] sm:text-[40px]">Ada yang perlu dicek hari ini?</h1>
            <p class="mt-3 max-w-[560px] text-[15px] leading-[1.75] text-[#6b655f]">Lihat kondisi fasilitas, pantau laporanmu, atau kirim laporan baru kalau menemukan sesuatu yang kurang beres.</p>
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
            <p class="mt-3 text-[12px] text-[#8a8279]">siap dicek kondisinya</p>
        </div>
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Laporan kamu</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['laporan_saya'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">{{ $stats['sedang_ditangani'] }} sedang ditangani</p>
        </div>
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Sudah selesai</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['selesai_diperbaiki'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">terima kasih sudah melapor</p>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-12">
        <div class="flex flex-col gap-6 xl:col-span-8">
            <div class="grid gap-4 md:grid-cols-2">
                <a href="{{ route('pengguna.denah') }}" class="panel group p-6 transition hover:border-[#cfc6b5]">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[12px] font-semibold text-[#6a7a63]">Denah sekolah</p>
                            <h2 class="mt-2 font-display text-[24px] leading-tight text-[#3e332a]">Lihat kondisi tiap ruangan</h2>
                        </div>
                        <span class="mt-1 text-[#8a8279] transition-transform group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                    </div>
                    <p class="mt-3 text-[14px] leading-[1.75] text-[#6b655f]">Cari ruangan lewat denah, lalu cek aset yang ada di dalamnya.</p>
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
                    <p class="mt-3 text-[14px] leading-[1.75] text-[#6b655f]">Filter berdasarkan ruangan, kategori, atau kondisi. Kalau ada masalah, langsung laporkan.</p>
                    <p class="mt-5 text-[12px] text-[#7a7168]">{{ $stats['total_aset'] }} aset di {{ $stats['total_ruangan'] }} ruangan</p>
                </a>
            </div>

            <div class="panel p-6">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="font-display text-[24px] leading-tight text-[#3e332a]">Laporan terakhirmu</h2>
                        <p class="mt-1 text-[13px] text-[#7a7168]">Beberapa laporan yang terakhir kamu kirim.</p>
                    </div>
                    <a href="{{ route('pengguna.laporan') }}" class="text-[13px] font-semibold text-[#5f7f5f] hover:underline">Lihat semua</a>
                </div>

                <div class="mt-5 divide-y divide-[#efe9de]">
                    @forelse ($recentLaporans as $lap)
                        @php
                            $badgeClass = match ($lap->status_perbaikan) {
                                'selesai' => 'chip-good',
                                'diproses' => 'chip-warn',
                                'dibatalkan' => 'chip-bad',
                                default => 'chip-neutral',
                            };
                        @endphp
                        <a href="{{ route('pengguna.laporan', ['laporan_id' => $lap->id]) }}" class="flex flex-wrap items-center justify-between gap-3 py-4 first:pt-0 last:pb-0 hover:bg-[#fcfaf6]">
                            <div class="min-w-0">
                                <p class="truncate text-[14px] font-semibold text-[#3e332a]">{{ $lap->asset?->nama_asset ?? $lap->judul_laporan }}</p>
                                <p class="mt-1 text-[12px] text-[#7a7168]">{{ $lap->kode_laporan }} · {{ $lap->ruangan?->nama_ruangan }} · {{ $lap->tanggal_laporan->format('d M Y') }}</p>
                            </div>
                            <span class="chip {{ $badgeClass }}">{{ $lap->statusLabel() }}</span>
                        </a>
                    @empty
                        <p class="rounded-xl bg-[#f8f6f1] px-4 py-5 text-[13px] leading-relaxed text-[#7a7168]">Belum ada laporan. Kalau kamu menemukan fasilitas yang bermasalah, kamu bisa mulai dari tombol "Buat laporan".</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-6 xl:col-span-4">
            <div class="panel p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-[22px] leading-tight text-[#3e332a]">Notifikasi</h2>
                        <p class="mt-1 text-[13px] text-[#7a7168]">Kabar terbaru soal laporanmu.</p>
                    </div>
                    <a href="{{ route('pengguna.notifikasi') }}" class="text-[12px] font-semibold text-[#5f7f5f] hover:underline">{{ $unreadCount }} baru</a>
                </div>

                <div class="mt-5 space-y-3">
                    @forelse ($notifikasis as $notif)
                        @php
                            $dot = match ($notif->status) {
                                'proses' => 'bg-[#e2b85b]',
                                'selesai' => 'bg-[#7d9a72]',
                                default => 'bg-[#c9c1b4]',
                            };
                        @endphp
                        <div class="rounded-xl bg-[#f8f6f1] p-4">
                            <div class="flex items-start gap-2.5">
                                <span class="mt-1.5 inline-block size-1.5 shrink-0 rounded-full {{ $dot }}"></span>
                                <div>
                                    <p class="text-[13px] font-semibold text-[#3e332a]">{{ $notif->judul }}</p>
                                    <p class="mt-1 text-[12px] leading-relaxed text-[#6b655f]">{{ $notif->deskripsi }}</p>
                                    <p class="mt-2 text-[11px] text-[#8a8279]">{{ $notif->tanggal->format('d M Y, H.i') }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-[13px] text-[#7a7168]">Belum ada notifikasi.</p>
                    @endforelse
                </div>
            </div>

            <div class="panel p-6">
                <div class="flex items-start justify-between gap-3">
                    <h2 class="font-display text-[22px] leading-tight text-[#3e332a]">Jadwal pemeliharaan</h2>
                    <a href="{{ route('pengguna.denah') }}" class="text-[12px] font-semibold text-[#5f7f5f] hover:underline">Lihat denah</a>
                </div>
                <div class="mt-4 space-y-4">
                    @forelse ($jadwals as $jadwal)
                        <div class="flex gap-3">
                            <div class="w-12 shrink-0 pt-0.5 text-center">
                                <p class="font-display text-[20px] leading-none text-[#5f7f5f]">{{ $jadwal->tanggal->format('d') }}</p>
                                <p class="mt-1 text-[10px] font-semibold tracking-wide text-[#8a8279]">{{ strtoupper($jadwal->tanggal->translatedFormat('M')) }}</p>
                            </div>
                            <div class="min-w-0 border-l border-[#e7e0d2] pl-3">
                                <p class="text-[13px] font-semibold text-[#3e332a]">{{ $jadwal->judul }}</p>
                                <p class="mt-1 text-[12px] text-[#7a7168]">{{ $jadwal->ruangan?->nama_ruangan }} · {{ $jadwal->waktu }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-[13px] text-[#7a7168]">Belum ada jadwal terdekat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
