@extends('layouts.workspace')

@section('title', 'Dashboard Pengguna — Sivens')
@section('breadcrumb', 'Ruang kerja  /  '.auth()->user()->roleLabel().'  /  Dashboard')

@section('workspace-content')
    {{-- Sambutan Pengguna --}}
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#827c71]">DASHBOARD {{ strtoupper($user->roleLabel()) }}</p>
            <h1 class="font-['Lora'] text-[28px] font-normal leading-[1.35] text-[#5a4336] lg:text-[32px]">
                Selamat pagi, {{ explode(' ', $user->name)[0] }}.
            </h1>
            <p class="text-[14px] text-[#827c71]">Mari jaga fasilitas sekolah, mulai dari hal kecil.</p>
        </div>
        <a href="{{ route('pengguna.buat-laporan') }}" class="inline-flex w-fit items-center rounded-[7px] bg-[#9ea378] px-[14px] py-[12px] text-[13px] font-bold text-[#5a4336] transition hover:opacity-90">
            ＋&nbsp;&nbsp;Buat Laporan
        </a>
    </section>

    {{-- Statistik Pengguna --}}
    <section class="grid gap-[18px] sm:grid-cols-2 xl:grid-cols-4">
        <div class="flex flex-col gap-[4px] rounded-[12px] border border-[#e7e7dc] bg-white px-[24px] py-[18px]">
            <p class="text-[12px] text-[#827c71]">Ruangan</p>
            <p class="font-['Lora'] text-[30px] leading-[1.45] text-[#5a4336]">{{ str_pad((string) $stats['total_ruangan'], 2, '0', STR_PAD_LEFT) }}</p>
            <p class="text-[11px] text-[#827c71]">Tersebar di {{ $stats['total_gedung'] }} gedung</p>
        </div>
        <div class="flex flex-col gap-[4px] rounded-[12px] border border-[#e7e7dc] bg-white px-[24px] py-[18px]">
            <p class="text-[12px] text-[#827c71]">Aset terdaftar</p>
            <p class="font-['Lora'] text-[30px] leading-[1.45] text-[#5a4336]">{{ $stats['total_aset'] }}</p>
            <p class="text-[11px] text-[#827c71]">Inventaris sekolah</p>
        </div>
        <div class="flex flex-col gap-[4px] rounded-[12px] border border-[#e7e7dc] bg-white px-[24px] py-[18px]">
            <p class="text-[12px] text-[#827c71]">Laporan saya</p>
            <p class="font-['Lora'] text-[30px] leading-[1.45] text-[#5a4336]">{{ str_pad((string) $stats['laporan_saya'], 2, '0', STR_PAD_LEFT) }}</p>
            <p class="text-[11px] text-[#827c71]">{{ $stats['sedang_ditangani'] }} sedang ditangani</p>
        </div>
        <div class="flex flex-col gap-[4px] rounded-[12px] border border-[#e7e7dc] bg-white px-[24px] py-[18px]">
            <p class="text-[12px] text-[#827c71]">Selesai diperbaiki</p>
            <p class="font-['Lora'] text-[30px] leading-[1.45] text-[#5a4336]">{{ str_pad((string) $stats['selesai_diperbaiki'], 2, '0', STR_PAD_LEFT) }}</p>
            <p class="text-[11px] text-[#827c71]">Terima kasih sudah peduli</p>
        </div>
    </section>

    {{-- Ringkasan Terstruktur (Pintasan + Laporan + Notifikasi) --}}
    <section class="grid gap-[24px] xl:grid-cols-12">
        <div class="flex flex-col gap-[24px] xl:col-span-8">
            {{-- Pintasan Denah & Aset --}}
            <div class="grid gap-[18px] md:grid-cols-2">
                <a href="{{ route('pengguna.denah') }}" class="flex flex-col justify-between gap-4 rounded-[12px] border border-[#e7e7dc] bg-white p-[24px] transition hover:border-[#9ea378]">
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center justify-between">
                            <span class="font-['DM_Sans'] text-[18px] font-medium text-[#5a4336]">Denah Sekolah Interaktif</span>
                            <span class="text-[13px] font-bold text-[#5a4336]">Buka →</span>
                        </div>
                        <p class="text-[12px] leading-[1.5] text-[#827c71]">
                            Pantau kondisi fisik setiap ruangan secara visual melalui indikator warna.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2 text-[11px]">
                        <span class="rounded-[5px] bg-[#edf1e3] px-2.5 py-1 font-medium text-[#5e714a]">● {{ $kondisiSummary['baik'] }} Baik</span>
                        <span class="rounded-[5px] bg-[#f6edd7] px-2.5 py-1 font-medium text-[#a37c3d]">● {{ $kondisiSummary['perbaikan'] }} Perbaikan</span>
                        <span class="rounded-[5px] bg-[#f7e8e1] px-2.5 py-1 font-medium text-[#ae6254]">● {{ $kondisiSummary['rusak_berat'] }} Rusak berat</span>
                    </div>
                </a>

                <a href="{{ route('pengguna.aset') }}" class="flex flex-col justify-between gap-4 rounded-[12px] border border-[#e7e7dc] bg-white p-[24px] transition hover:border-[#9ea378]">
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center justify-between">
                            <span class="font-['DM_Sans'] text-[18px] font-medium text-[#5a4336]">Aset &amp; Fasilitas</span>
                            <span class="text-[13px] font-bold text-[#5a4336]">Lihat →</span>
                        </div>
                        <p class="text-[12px] leading-[1.5] text-[#827c71]">
                            Telusuri daftar inventaris di setiap ruangan dan laporkan kendala secara langsung.
                        </p>
                    </div>
                    <div class="text-[11px] text-[#827c71]">
                        {{ $stats['total_aset'] }} unit aset terdaftar di {{ $stats['total_ruangan'] }} ruangan
                    </div>
                </a>
            </div>

            {{-- Laporan Saya Terbaru --}}
            <div class="flex flex-col gap-[14px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px]">
                <div class="flex items-center justify-between">
                    <h2 class="font-['DM_Sans'] text-[19px] font-medium text-[#5a4336]">Laporan terbaru saya</h2>
                    <a href="{{ route('pengguna.laporan') }}" class="text-[12px] font-bold text-[#5a4336] hover:underline">Lihat semua →</a>
                </div>

                @forelse ($recentLaporans as $lap)
                    @php
                        $badgeClass = match ($lap->status_perbaikan) {
                            'selesai' => 'bg-[#edf1e3] text-[#5e714a]',
                            'diproses' => 'bg-[#f6edd7] text-[#a37c3d]',
                            'dibatalkan' => 'bg-[#f7e8e1] text-[#ae6254]',
                            default => 'bg-[#f8f8f2] text-[#827c71]',
                        };
                    @endphp
                    <a href="{{ route('pengguna.laporan', ['laporan_id' => $lap->id]) }}" class="flex flex-wrap items-center justify-between gap-3 rounded-[8px] border border-[#f0efe8] p-3 transition hover:bg-[#fafaf5]">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[13px] font-bold text-[#5a4336]">{{ $lap->asset?->nama_asset ?? $lap->judul_laporan }}</span>
                            <span class="text-[11px] text-[#827c71]">{{ $lap->kode_laporan }} · {{ $lap->ruangan?->nama_ruangan }} · {{ $lap->tanggal_laporan->format('d M Y') }}</span>
                        </div>
                        <span class="rounded-[5px] px-[9px] py-[5px] text-[11px] font-medium {{ $badgeClass }}">
                            {{ $lap->statusLabel() }}
                        </span>
                    </a>
                @empty
                    <p class="rounded-[8px] bg-[#f8f8f2] p-4 text-[12px] text-[#827c71]">Anda belum mengirimkan laporan kerusakan.</p>
                @endforelse
            </div>
        </div>

        {{-- Notifikasi & Agenda --}}
        <div class="flex flex-col gap-[24px] xl:col-span-4">
            <div class="flex flex-col gap-[14px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px]">
                <div class="flex items-center justify-between">
                    <h2 class="font-['DM_Sans'] text-[19px] font-medium text-[#5a4336]">Notifikasi</h2>
                    <a href="{{ route('pengguna.notifikasi') }}" class="text-[12px] font-bold text-[#5a4336] hover:underline">{{ $unreadCount }} baru →</a>
                </div>

                @forelse ($notifikasis as $notif)
                    @php
                        $notifBg = match ($notif->status) {
                            'proses' => 'bg-[#f6edd7]',
                            'selesai' => 'bg-[#edf1e3]',
                            default => 'bg-[#f8f8f2]',
                        };
                    @endphp
                    <div class="flex flex-col gap-1 rounded-[7px] p-[12px] {{ $notifBg }}">
                        <p class="text-[12px] font-bold text-[#5a4336]">{{ $notif->judul }}</p>
                        <p class="text-[11px] text-[#827c71]">{{ $notif->deskripsi }}</p>
                        <p class="text-[10px] text-[#827c71]">{{ $notif->tanggal->format('d M Y · H.i') }}</p>
                    </div>
                @empty
                    <p class="text-[12px] text-[#827c71]">Belum ada notifikasi.</p>
                @endforelse
            </div>

            <div class="flex flex-col gap-[12px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px]">
                <div class="flex items-center justify-between">
                    <h2 class="font-['DM_Sans'] text-[17px] font-medium text-[#5a4336]">Agenda pemeliharaan</h2>
                    <a href="{{ route('pengguna.denah') }}" class="text-[12px] font-bold text-[#5a4336] hover:underline">Kalender →</a>
                </div>
                @forelse ($jadwals as $jadwal)
                    <div class="rounded-[7px] bg-[#f5f0ce] p-[12px]">
                        <p class="text-[12px] font-medium text-[#5a4336]">{{ $jadwal->tanggal->format('d M') }} · {{ $jadwal->judul }}</p>
                        <p class="text-[11px] text-[#827c71]">{{ $jadwal->ruangan?->nama_ruangan }} · {{ $jadwal->waktu }}</p>
                    </div>
                @empty
                    <p class="text-[12px] text-[#827c71]">Belum ada agenda terjadwal.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
