@extends('layouts.base')

@section('title', 'InspeksiKu - catatan fasilitas sekolah')
@section('body-class', 'bg-[#faf8f2] text-[#3e332a] min-h-screen')

@section('content')
<div class="min-h-screen bg-[#faf8f2]">
    <header class="relative z-20 border-b border-[#e6e0d3]/80 bg-[#faf8f2]/95 backdrop-blur-sm">
        <div class="mx-auto flex max-w-[1180px] items-center gap-4 px-5 py-4 sm:px-8">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                <span class="flex size-9 items-center justify-center rounded-[10px] bg-[#5f7f5f] text-[15px] font-bold text-[#f7f6f1]">S</span>
                <div class="flex flex-col leading-none">
                    <span class="font-display text-[24px] font-semibold tracking-[-0.01em] text-[#3e332a]">InspeksiKu</span>
                    <span class="mt-1 hidden text-[11px] text-[#7a7168] sm:block">catatan fasilitas {{ $settings->nama_sekolah }}</span>
                </div>
            </a>

            <nav class="ml-auto hidden items-center gap-7 text-[14px] text-[#5a5048] md:flex" aria-label="Menu utama">
                <a href="#fitur" class="hover:text-[#3e332a]">Yang bisa dilakukan</a>
                <a href="#cara-kerja" class="hover:text-[#3e332a]">Alurnya</a>
                <a href="{{ route('beranda') }}" class="text-[#3e332a]">Beranda</a>
            </nav>

            <div class="ml-auto flex items-center gap-2 md:ml-6">
                <button type="button" onclick="toggleBerandaSearch()" class="inline-flex size-10 items-center justify-center rounded-full border border-[#ddd6c8] bg-[#fffdfa] text-[#5a5048] hover:bg-[#f3eee3]" aria-label="Cari ruangan atau aset">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                </button>
                <button type="button" onclick="toggleBerandaMenu()" class="inline-flex size-10 items-center justify-center rounded-full border border-[#ddd6c8] bg-[#fffdfa] text-[#5a5048] hover:bg-[#f3eee3] md:hidden" aria-label="Menu">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                @auth
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="hidden rounded-full bg-[#3e332a] px-5 py-2.5 text-[13px] font-semibold text-[#faf8f2] hover:opacity-90 sm:inline-flex">Buka ruang kerja</a>
                @else
                    <a href="{{ route('login') }}" class="hidden rounded-full bg-[#3e332a] px-5 py-2.5 text-[13px] font-semibold text-[#faf8f2] hover:opacity-90 sm:inline-flex">Masuk</a>
                @endauth
            </div>
        </div>

        <div id="beranda-search-bar" class="{{ $query !== '' ? '' : 'hidden' }} border-t border-[#e6e0d3] bg-[#fffdfa]">
            <div class="mx-auto max-w-[1180px] px-5 py-5 sm:px-8">
                <form method="GET" action="{{ route('beranda') }}" class="flex flex-col gap-3 sm:flex-row">
                    <label class="flex-1">
                        <span class="sr-only">Cari ruangan atau aset</span>
                        <input type="search" name="q" value="{{ $query }}" placeholder="Coba cari: Lab IPA, proyektor, XI IPA 1..." class="field-input">
                    </label>
                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary justify-center">Cari</button>
                        @if ($query !== '')
                            <a href="{{ route('beranda') }}" class="btn-secondary">Bersihkan</a>
                        @endif
                    </div>
                </form>

                @if ($query !== '')
                    <div class="mt-5 grid gap-4 md:grid-cols-2">
                        <div class="panel p-5">
                            <div class="mb-3 flex items-baseline justify-between gap-3">
                                <p class="text-[13px] font-semibold text-[#3e332a]">Ruangan</p>
                                <span class="text-[12px] text-[#7a7168]">{{ $searchRooms->count() }} hasil</span>
                            </div>
                            @forelse ($searchRooms as $room)
                                <div class="flex items-center justify-between gap-3 border-b border-[#efe9de] py-2.5 text-[13px] last:border-0 last:pb-0">
                                    <span class="text-[#3e332a]"><span class="text-[#7a7168]">{{ $room->kode_ruangan }}</span> · {{ $room->nama_ruangan }}</span>
                                    <span class="chip {{ $room->kondisi_ruangan === 'baik' ? 'chip-good' : ($room->kondisi_ruangan === 'perbaikan' ? 'chip-warn' : 'chip-bad') }}">{{ $room->kondisiLabel() }}</span>
                                </div>
                            @empty
                                <p class="text-[13px] text-[#7a7168]">Tidak ada ruangan yang cocok.</p>
                            @endforelse
                        </div>
                        <div class="panel p-5">
                            <div class="mb-3 flex items-baseline justify-between gap-3">
                                <p class="text-[13px] font-semibold text-[#3e332a]">Aset</p>
                                <span class="text-[12px] text-[#7a7168]">{{ $searchAssets->count() }} hasil</span>
                            </div>
                            @forelse ($searchAssets as $asset)
                                <div class="flex items-center justify-between gap-3 border-b border-[#efe9de] py-2.5 text-[13px] last:border-0 last:pb-0">
                                    <span class="text-[#3e332a]">{{ $asset->nama_asset }} <span class="text-[#7a7168]">· {{ $asset->ruangan?->nama_ruangan }}</span></span>
                                    <span class="text-[12px] text-[#7a7168]">{{ $asset->kondisiLabel() }}</span>
                                </div>
                            @empty
                                <p class="text-[13px] text-[#7a7168]">Tidak ada aset yang cocok.</p>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div id="beranda-role-menu" class="hidden border-t border-[#e6e0d3] bg-[#fffdfa] md:hidden">
            <div class="mx-auto flex max-w-[1180px] flex-col gap-4 px-5 py-4 sm:px-8">
                <nav class="flex flex-col gap-2 text-[14px] text-[#5a5048]">
                    <a href="#fitur" class="py-1">Yang bisa dilakukan</a>
                    <a href="#cara-kerja" class="py-1">Alurnya</a>
                </nav>
                @auth
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn-primary w-fit">Buka ruang kerja</a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary w-fit">Masuk ke InspeksiKu</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        {{-- Hero --}}
        <section class="mx-auto max-w-[1180px] px-5 pb-10 pt-10 sm:px-8 sm:pt-14 lg:pb-16 lg:pt-16">
            <div class="grid items-end gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-7">
                    <p class="mb-5 inline-flex items-center gap-2 text-[13px] font-medium text-[#6a7a63]">
                        <span class="inline-block size-2 rounded-full bg-[#7d9a72]"></span>
                        Urusan sarpras, jadi lebih ringan
                    </p>
                    <h1 class="font-display text-[42px] leading-[1.08] tracking-[-0.02em] text-[#3e332a] sm:text-[54px] lg:text-[64px]">
                        Kalau ada yang rusak,
                        <span class="relative inline-block text-[#5f7f5f]">sekolah jadi tahu.
                            <svg class="absolute -bottom-1 left-0 w-full" height="10" viewBox="0 0 240 10" fill="none" aria-hidden="true"><path d="M2 7C40 3 80 2 120 4C160 6 200 8 238 5" stroke="#dce6c8" stroke-width="4" stroke-linecap="round"/></svg>
                        </span>
                    </h1>
                    <p class="mt-6 max-w-[560px] text-[17px] leading-[1.75] text-[#6b655f]">
                        InspeksiKu merapikan catatan inventaris, denah ruangan, sampai laporan kerusakan. Jadi siswa, guru, dan petugas sarpras bisa saling bantu tanpa saling kejar kabar.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ auth()->check() ? route(auth()->user()->dashboardRouteName()) : route('login') }}" class="btn-primary">
                            {{ auth()->check() ? 'Lanjut ke ruang kerja' : 'Coba masuk' }}
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                        <a href="#cara-kerja" class="btn-secondary">Lihat alurnya</a>
                    </div>

                    <div class="mt-10 flex flex-wrap gap-x-8 gap-y-3 text-[13px] text-[#766d65]">
                        <span class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-[#9db18a]"></span>{{ $stats['total_ruangan'] ?? '24' }} ruangan tercatat</span>
                        <span class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-[#e3c96a]"></span>{{ $stats['total_aset'] ?? '120+' }} aset dipantau</span>
                        <span class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-[#d89a8b]"></span>laporan bisa dipantau</span>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="relative">
                        <div class="absolute -left-3 -top-3 size-20 rounded-full bg-[#f2e6a8]/70"></div>
                        <div class="absolute -bottom-4 -right-2 size-28 rounded-[28px] bg-[#dfe8d8]/80"></div>
                        <figure class="relative overflow-hidden rounded-[22px] border border-[#ddd6c8] bg-[#efe9de] shadow-[0_18px_50px_rgba(62,51,42,0.08)]">
                            <img src="{{ asset('images/inspeksiku/foto-arsip-sekolah.png') }}" alt="Sudut ruang arsip dan inventaris di {{ $settings->nama_sekolah }}" class="h-[340px] w-full object-cover sm:h-[420px] lg:h-[480px]">
                            <figcaption class="flex items-end justify-between gap-4 border-t border-[#ddd6c8] bg-[#fffdfa]/95 px-5 py-4">
                                <div>
                                    <p class="text-[12px] text-[#7a7168]">Yang lagi dirapikan hari ini</p>
                                    <p class="mt-1 text-[14px] font-medium text-[#3e332a]">Inventaris, ruang kelas, dan laporan masuk</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-[#eef3ea] px-3 py-1 text-[11px] font-semibold text-[#5f7f5f]">{{ $settings->nama_sekolah }}</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
            </div>
        </section>

        {{-- Feature strip --}}
        <section id="fitur" class="border-y border-[#e6e0d3] bg-[#fffdfa]">
            <div class="mx-auto max-w-[1180px] px-5 py-14 sm:px-8 sm:py-16">
                <div class="grid gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-4">
                        <p class="text-[13px] font-semibold tracking-[0.02em] text-[#7a7168]">Yang bisa dilakukan di sini</p>
                        <h2 class="mt-3 font-display text-[34px] leading-[1.15] tracking-[-0.01em] text-[#3e332a] sm:text-[40px]">Bukan sekadar daftar barang.</h2>
                        <p class="mt-4 max-w-[320px] text-[15px] leading-[1.8] text-[#6b655f]">Ini tempat semua orang sekolah ikut menjaga fasilitas, masing-masing dengan perannya.</p>
                    </div>
                    <div class="grid gap-8 sm:grid-cols-3 lg:col-span-8">
                        <div class="flex flex-col">
                            <div class="mb-4 flex size-11 items-center justify-center rounded-full bg-[#f3eee3] text-[#6a7a63]">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><path d="M3 7l9-4 9 4-9 4-9-4Z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/></svg>
                            </div>
                            <h3 class="text-[17px] font-semibold text-[#3e332a]">Lihat denah & kondisi ruang</h3>
                            <p class="mt-2 text-[14px] leading-[1.75] text-[#6b655f]">Pilih gedung, klik ruangannya, langsung kelihatan aset dan kondisinya.</p>
                        </div>
                        <div class="flex flex-col">
                            <div class="mb-4 flex size-11 items-center justify-center rounded-full bg-[#eef3ea] text-[#5f7f5f]">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-1"/><path d="M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2"/><path d="M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2"/><path d="m9 14 2 2 4-5"/></svg>
                            </div>
                            <h3 class="text-[17px] font-semibold text-[#3e332a]">Lapor kerusakan tanpa ribet</h3>
                            <p class="mt-2 text-[14px] leading-[1.75] text-[#6b655f]">Pilih aset, tulis keluhannya, lampirkan foto. Selesai dalam beberapa langkah.</p>
                        </div>
                        <div class="flex flex-col">
                            <div class="mb-4 flex size-11 items-center justify-center rounded-full bg-[#fbf4d9] text-[#8a6830]">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><path d="M12 8v5l3 2"/><circle cx="12" cy="12" r="8"/></svg>
                            </div>
                            <h3 class="text-[17px] font-semibold text-[#3e332a]">Pantau sampai beres</h3>
                            <p class="mt-2 text-[14px] leading-[1.75] text-[#6b655f]">Status laporan diperbarui secara privat, jadi pelapor tahu kapan sudah ditangani.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {{-- Cara kerja --}}
        <section id="cara-kerja" class="mx-auto max-w-[1180px] px-5 py-14 sm:px-8 sm:py-16">
            <div class="max-w-[520px]">
                <p class="text-[13px] font-semibold tracking-[0.02em] text-[#7a7168]">Alurnya sederhana</p>
                <h2 class="mt-3 font-display text-[34px] leading-[1.15] tracking-[-0.01em] text-[#3e332a] sm:text-[40px]">Dari lihat, lapor, sampai beres.</h2>
            </div>

            <div class="mt-10 grid gap-0 border-t border-[#e0d9cb] md:grid-cols-3">
                <div class="border-b border-[#e0d9cb] py-7 md:border-b-0 md:border-r md:pr-8">
                    <p class="font-display text-[28px] text-[#b9c7a8]">1</p>
                    <h3 class="mt-3 text-[16px] font-semibold text-[#3e332a]">Temukan ruang atau asetnya</h3>
                    <p class="mt-2 max-w-[280px] text-[14px] leading-[1.75] text-[#6b655f]">Buka denah, pilih gedung, lalu cari barang yang bermasalah.</p>
                </div>
                <div class="border-b border-[#e0d9cb] py-7 md:border-b-0 md:border-r md:px-8">
                    <p class="font-display text-[28px] text-[#d8c98a]">2</p>
                    <h3 class="mt-3 text-[16px] font-semibold text-[#3e332a]">Tulis laporannya</h3>
                    <p class="mt-2 max-w-[280px] text-[14px] leading-[1.75] text-[#6b655f]">Ceritakan kerusakannya secukupnya. Foto boleh, supaya lebih jelas.</p>
                </div>
                <div class="py-7 md:pl-8">
                    <p class="font-display text-[28px] text-[#d9a79a]">3</p>
                    <h3 class="mt-3 text-[16px] font-semibold text-[#3e332a]">Petugas menindaklanjuti</h3>
                    <p class="mt-2 max-w-[280px] text-[14px] leading-[1.75] text-[#6b655f]">Sarpras memverifikasi dan memperbarui status sampai selesai.</p>
                </div>
            </div>
        </section>

        {{-- Role access / CTA --}}
        <section class="mx-auto max-w-[1180px] px-5 pb-14 sm:px-8 sm:pb-20">
            <div class="grid gap-6 rounded-[24px] border border-[#ddd6c8] bg-[#f3eee3] p-6 sm:p-8 lg:grid-cols-12 lg:items-end lg:gap-10 lg:p-10">
                <div class="lg:col-span-5">
                    <p class="text-[13px] font-semibold tracking-[0.02em] text-[#7a7168]">Masuk sesuai peran</p>
                    <h2 class="mt-3 font-display text-[32px] leading-[1.15] tracking-[-0.01em] text-[#3e332a] sm:text-[38px]">Setiap orang punya pintu masuknya sendiri.</h2>
                    <p class="mt-4 max-w-[380px] text-[15px] leading-[1.8] text-[#6b655f]">Pelapor cukup fokus melapor. Sarpras fokus menangani. Admin fokus menjaga akun dan pengaturan.</p>
                    @guest
                        <a href="{{ route('login') }}" class="btn-primary mt-7">Masuk ke InspeksiKu</a>
                    @else
                        <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn-primary mt-7">Buka ruang kerja</a>
                    @endguest
                </div>

                <div class="grid gap-3 sm:grid-cols-3 lg:col-span-7">
                    <div class="rounded-[16px] bg-[#fffdfa] p-5">
                        <p class="text-[12px] font-semibold text-[#6a7a63]">Siswa / Guru</p>
                        <p class="mt-2 text-[14px] leading-[1.7] text-[#5f5851]">Lihat denah, cek aset, kirim laporan, dan pantau progresnya.</p>
                    </div>
                    <div class="rounded-[16px] bg-[#fffdfa] p-5">
                        <p class="text-[12px] font-semibold text-[#8a6830]">Sarpras</p>
                        <p class="mt-2 text-[14px] leading-[1.7] text-[#5f5851]">Kelola data aset, verifikasi laporan, dan perbarui kondisi ruangan.</p>
                    </div>
                    <div class="rounded-[16px] bg-[#fffdfa] p-5">
                        <p class="text-[12px] font-semibold text-[#a65446]">Admin sistem</p>
                        <p class="mt-2 text-[14px] leading-[1.7] text-[#5f5851]">Atur pengguna, peran, dan pengaturan dasar aplikasi.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-[#e6e0d3]">
        <div class="mx-auto flex max-w-[1180px] flex-col gap-3 px-5 py-7 text-[13px] text-[#7a7168] sm:flex-row sm:items-end sm:justify-between sm:px-8">
            <div>
                <p class="font-display text-[18px] font-semibold text-[#3e332a]">InspeksiKu</p>
                <p class="mt-1">Inventaris dan laporan sarpras untuk {{ $settings->nama_sekolah }}.</p>
            </div>
            <p>Tahun ajaran {{ $settings->tahun_ajaran }}</p>
        </div>
    </footer>
</div>

<script>
    function toggleBerandaSearch() {
        const bar = document.getElementById('beranda-search-bar');
        bar.classList.toggle('hidden');
        if (!bar.classList.contains('hidden')) {
            const input = bar.querySelector('input[name="q"]');
            if (input) input.focus();
        }
    }

    function toggleBerandaMenu() {
        document.getElementById('beranda-role-menu').classList.toggle('hidden');
    }
</script>
@endsection
