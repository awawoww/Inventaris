@extends('layouts.base')

@section('title', 'Sivens — Sistem Inventaris & Pelaporan Kerusakan Sarpras Sekolah')
@section('body-class', 'bg-[#f9f8f4] text-[#5a4336] min-h-screen')

@section('content')
<div class="flex min-h-screen w-full flex-col bg-[#f9f8f4]">
    {{-- Topbar --}}
    <header class="w-full bg-white">
        <div class="mx-auto flex max-w-[1440px] items-center gap-[20px] px-6 py-[22px] lg:gap-[34px] lg:px-[80px] lg:py-[25px]">
            <a href="{{ route('beranda') }}" class="flex min-w-0 flex-1 items-center gap-[12px]">
                <img src="{{ asset('images/sivens/icon-box.svg') }}" alt="Sivens" class="size-[30px] shrink-0">
                <span class="font-['Lora'] text-[26px] font-semibold leading-[1.45] text-[#5a4336] lg:text-[30px]">Sivens</span>
                <span class="hidden text-[13px] leading-[1.45] text-[#8b8278] sm:inline">Sistem Inventaris Sekolah</span>
            </a>

            <nav class="hidden items-center gap-[28px] text-[14px] text-[#5a4336] md:flex" aria-label="Menu beranda">
                <a href="{{ route('beranda') }}" class="font-bold leading-[1.45]">Beranda</a>
                <a href="#fitur" class="font-normal leading-[1.45] hover:opacity-75">Fitur</a>
                <a href="#cara-kerja" class="font-normal leading-[1.45] hover:opacity-75">Cara kerja</a>
            </nav>

            <button type="button" onclick="toggleBerandaSearch()" class="cursor-pointer rounded p-1 hover:bg-[#f8f8f2]" aria-label="Cari ruangan atau aset">
                <img src="{{ asset('images/sivens/icon-search.svg') }}" alt="Cari" class="size-[22px]">
            </button>

            <button type="button" onclick="toggleBerandaMenu()" class="cursor-pointer rounded p-1 hover:bg-[#f8f8f2]" aria-label="Menu peran">
                <img src="{{ asset('images/sivens/icon-menu.svg') }}" alt="Menu" class="size-[22px]">
            </button>
        </div>

        {{-- Search Bar Dropdown --}}
        <div id="beranda-search-bar" class="{{ $query !== '' ? '' : 'hidden' }} border-t border-[#e7e7dc] bg-[#fafaf5] px-6 py-4 lg:px-[80px]">
            <form method="GET" action="{{ route('beranda') }}" class="mx-auto flex max-w-[1280px] flex-col gap-3 sm:flex-row sm:items-center">
                <input
                    type="search"
                    name="q"
                    value="{{ $query }}"
                    placeholder="Cari nama ruangan (mis. XI IPA 1, Lab IPA) atau aset (mis. Proyektor, Lampu)..."
                    class="flex-1 rounded-[8px] border border-[#e7e7dc] bg-white px-4 py-2.5 text-[13px] text-[#5a4336] placeholder:text-[#8b8278] focus:border-[#9ea378] focus:outline-none"
                >
                <div class="flex gap-2">
                    <button type="submit" class="rounded-[8px] bg-[#9ea378] px-5 py-2.5 text-[13px] font-bold text-[#5a4336] hover:opacity-90">Cari</button>
                    @if ($query !== '')
                        <a href="{{ route('beranda') }}" class="rounded-[8px] border border-[#e7e7dc] bg-white px-4 py-2.5 text-[13px] font-medium text-[#5a4336]">Reset</a>
                    @endif
                </div>
            </form>

            @if ($query !== '')
                <div class="mx-auto mt-4 grid max-w-[1280px] gap-4 md:grid-cols-2">
                    <div class="rounded-[10px] border border-[#e7e7dc] bg-white p-4">
                        <p class="mb-2 text-[12px] font-bold text-[#5a4336]">Ruangan ditemukan ({{ $searchRooms->count() }})</p>
                        @forelse ($searchRooms as $room)
                            <div class="flex items-center justify-between border-b border-[#f8f8f2] py-2 text-[13px] last:border-0">
                                <span>{{ $room->kode_ruangan }} · {{ $room->nama_ruangan }} ({{ $room->gedung?->nama_gedung }})</span>
                                <span class="rounded-[5px] px-2 py-0.5 text-[11px] font-medium {{ $room->kondisi_ruangan === 'baik' ? 'bg-[#edf1e3] text-[#5e714a]' : ($room->kondisi_ruangan === 'perbaikan' ? 'bg-[#f6edd7] text-[#a37c3d]' : 'bg-[#f7e8e1] text-[#ae6254]') }}">
                                    {{ $room->kondisiLabel() }}
                                </span>
                            </div>
                        @empty
                            <p class="text-[12px] text-[#8b8278]">Tidak ada ruangan yang cocok.</p>
                        @endforelse
                    </div>
                    <div class="rounded-[10px] border border-[#e7e7dc] bg-white p-4">
                        <p class="mb-2 text-[12px] font-bold text-[#5a4336]">Aset ditemukan ({{ $searchAssets->count() }})</p>
                        @forelse ($searchAssets as $asset)
                            <div class="flex items-center justify-between border-b border-[#f8f8f2] py-2 text-[13px] last:border-0">
                                <span>{{ $asset->nama_asset }} ({{ $asset->kode_asset }}) · {{ $asset->ruangan?->nama_ruangan }}</span>
                                <span class="text-[11px] text-[#827c71]">{{ $asset->kondisiLabel() }}</span>
                            </div>
                        @empty
                            <p class="text-[12px] text-[#8b8278]">Tidak ada aset yang cocok.</p>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>

        {{-- Quick Role Menu Drawer --}}
        <div id="beranda-role-menu" class="hidden border-t border-[#e7e7dc] bg-white px-6 py-4 lg:px-[80px]">
            <div class="mx-auto flex max-w-[1280px] flex-wrap items-center justify-between gap-3">
                <div class="flex gap-4 text-[13px] md:hidden">
                    <a href="{{ route('beranda') }}" class="font-bold">Beranda</a>
                    <a href="#fitur">Fitur</a>
                    <a href="#cara-kerja">Cara kerja</a>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[12px] text-[#8b8278]">Akses cepat ruang kerja:</span>
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="rounded-[7px] bg-[#9ea378] px-3 py-1.5 text-[12px] font-bold text-[#5a4336]">
                            Buka Dashboard ({{ auth()->user()->name }}) →
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-[7px] bg-[#9ea378] px-3 py-1.5 text-[12px] font-bold text-[#5a4336]">Masuk ke Sivens →</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="w-full bg-[#f5f0ce]">
        <div class="mx-auto flex max-w-[1440px] flex-col items-center gap-[36px] px-6 py-12 lg:flex-row lg:gap-[54px] lg:px-[80px] lg:py-[66px]">
            <div class="flex w-full flex-col items-start gap-[22px] lg:w-[630px] lg:shrink-0">
                <h1 class="font-['Lora'] text-[36px] font-normal leading-[1.19] text-[#5a4336] sm:text-[42px] lg:text-[48px]">
                    Kelola Aset &amp; Laporkan Kerusakan Fasilitas Sekolah Lebih Cepat.
                </h1>
                <p class="text-[16px] font-normal leading-[1.45] text-[#5a4336]">
                    Satu ruang untuk mendata fasilitas, menemukan aset, dan melaporkan kerusakan. Bersama, ciptakan sekolah yang nyaman untuk semua.
                </p>
                <a href="{{ auth()->check() ? route(auth()->user()->dashboardRouteName()) : route('login') }}" class="inline-flex items-center gap-[12px] rounded-[8px] bg-[#9ea378] p-[14px] transition hover:opacity-90">
                    <span class="text-[14px] font-bold leading-[1.45] text-[#5a4336]">Mulai Sekarang</span>
                    <img src="{{ asset('images/sivens/icon-arrow.svg') }}" alt="" class="size-[18px]">
                </a>
            </div>
            <div class="h-[300px] w-full flex-1 overflow-hidden rounded-[18px] sm:h-[380px] lg:h-[430px]">
                <img src="{{ asset('images/sivens/foto-arsip-sekolah.png') }}" alt="Arsip dan inventaris sekolah {{ $settings->nama_sekolah }}" class="size-full object-cover">
            </div>
        </div>
    </section>

    {{-- Fitur Utama --}}
    <section id="fitur" class="w-full bg-white">
        <div class="mx-auto flex max-w-[1440px] flex-col gap-[24px] px-6 pb-[48px] pt-[55px] lg:px-[80px]">
            <div class="flex flex-col justify-between gap-2 md:flex-row md:items-center md:gap-[20px]">
                <h2 class="font-['Lora'] text-[26px] font-normal leading-[1.45] text-[#5a4336] lg:text-[28px]">
                    Sekolah terawat, belajar lebih nyaman.
                </h2>
                <p class="text-[13px] font-normal leading-[1.45] text-[#8b8278]">
                    Semua kebutuhan sarpras, dalam satu tempat.
                </p>
            </div>

            <div class="grid gap-[20px] md:grid-cols-3">
                <div class="flex flex-col items-start gap-[14px] rounded-[12px] bg-[#fafaf5] p-[24px]">
                    <img src="{{ asset('images/sivens/icon-map.svg') }}" alt="" class="size-[28px]">
                    <h3 class="font-['DM_Sans'] text-[19px] font-medium leading-[1.45] text-[#5a4336]">Temukan fasilitas</h3>
                    <p class="text-[14px] font-normal leading-[1.45] text-[#8b8278]">
                        Jelajahi denah sekolah dan lihat kondisi setiap ruangan secara langsung.
                    </p>
                </div>

                <div class="flex flex-col items-start gap-[14px] rounded-[12px] bg-[#fafaf5] p-[24px]">
                    <img src="{{ asset('images/sivens/icon-box-card.svg') }}" alt="" class="size-[28px]">
                    <h3 class="font-['DM_Sans'] text-[19px] font-medium leading-[1.45] text-[#5a4336]">Inventaris lebih rapi</h3>
                    <p class="text-[14px] font-normal leading-[1.45] text-[#8b8278]">
                        Data aset terpusat, lengkap dengan lokasi, kategori, dan kondisinya.
                    </p>
                </div>

                <div class="flex flex-col items-start gap-[14px] rounded-[12px] bg-[#fafaf5] p-[24px]">
                    <img src="{{ asset('images/sivens/icon-check.svg') }}" alt="" class="size-[28px]">
                    <h3 class="font-['DM_Sans'] text-[19px] font-medium leading-[1.45] text-[#5a4336]">Laporan terlacak</h3>
                    <p class="text-[14px] font-normal leading-[1.45] text-[#8b8278]">
                        Laporkan kendala dan ikuti perkembangannya, dari masuk hingga selesai.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Alur Pelaporan --}}
    <section id="cara-kerja" class="w-full bg-[#f9f8f4]">
        <div class="mx-auto flex max-w-[1440px] flex-col gap-[24px] px-6 py-[40px] lg:px-[80px]">
            <h2 class="font-['Lora'] text-[26px] font-normal leading-[1.45] text-[#5a4336] lg:text-[28px]">
                Tiga langkah kecil. Dampak besar.
            </h2>

            <div class="grid gap-[24px] md:grid-cols-3 md:gap-[35px]">
                <div class="flex items-start gap-[16px]">
                    <span class="font-['Lora'] text-[25px] leading-[1.45] text-[#9ea378]">01</span>
                    <div class="flex flex-col gap-[5px]">
                        <p class="text-[15px] font-bold leading-[1.45] text-[#5a4336]">Pilih ruangan &amp; aset</p>
                        <p class="text-[13px] leading-[1.45] text-[#8b8278]">Temukan fasilitas yang perlu ditangani.</p>
                    </div>
                </div>

                <div class="flex items-start gap-[16px]">
                    <span class="font-['Lora'] text-[25px] leading-[1.45] text-[#9ea378]">02</span>
                    <div class="flex flex-col gap-[5px]">
                        <p class="text-[15px] font-bold leading-[1.45] text-[#5a4336]">Ceritakan kendalanya</p>
                        <p class="text-[13px] leading-[1.45] text-[#8b8278]">Tulis deskripsi dan lampirkan foto.</p>
                    </div>
                </div>

                <div class="flex items-start gap-[16px]">
                    <span class="font-['Lora'] text-[25px] leading-[1.45] text-[#9ea378]">03</span>
                    <div class="flex flex-col gap-[5px]">
                        <p class="text-[15px] font-bold leading-[1.45] text-[#5a4336]">Pantau perbaikannya</p>
                        <p class="text-[13px] leading-[1.45] text-[#8b8278]">Terima pembaruan status secara privat.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Akses Peran --}}
    <section class="w-full bg-[#f5f0ce]">
        <div class="mx-auto flex max-w-[1440px] flex-col justify-between gap-6 px-6 py-[34px] lg:flex-row lg:items-center lg:px-[80px]">
            <div class="flex flex-col gap-[5px]">
                <h2 class="font-['Lora'] text-[23px] font-normal leading-[1.45] text-[#5a4336]">
                    Satu sekolah, kolaborasi semua peran.
                </h2>
                <p class="text-[13px] leading-[1.45] text-[#8b8278]">Masuk ke ruang kerja Anda.</p>
            </div>

            <div class="flex flex-wrap items-center gap-[16px]">
                <form method="POST" action="{{ route('login.quick') }}">
                    @csrf
                    <input type="hidden" name="username" value="nadia">
                    <button type="submit" class="inline-flex cursor-pointer items-center gap-[12px] rounded-[8px] bg-[#9ea378] p-[14px] text-[14px] font-bold leading-[1.45] text-[#5a4336] transition hover:opacity-90">
                        <span>Siswa / Guru</span>
                        <img src="{{ asset('images/sivens/icon-arrow.svg') }}" alt="" class="size-[18px]">
                    </button>
                </form>

                <form method="POST" action="{{ route('login.quick') }}">
                    @csrf
                    <input type="hidden" name="username" value="budi">
                    <button type="submit" class="inline-flex cursor-pointer items-center gap-[12px] rounded-[8px] bg-white p-[14px] text-[14px] font-bold leading-[1.45] text-[#5a4336] transition hover:bg-[#fafaf5]">
                        <span>Sarpras</span>
                        <img src="{{ asset('images/sivens/icon-arrow.svg') }}" alt="" class="size-[18px]">
                    </button>
                </form>

                <form method="POST" action="{{ route('login.quick') }}">
                    @csrf
                    <input type="hidden" name="username" value="rina">
                    <button type="submit" class="inline-flex cursor-pointer items-center gap-[12px] rounded-[8px] bg-white p-[14px] text-[14px] font-bold leading-[1.45] text-[#5a4336] transition hover:bg-[#fafaf5]">
                        <span>Admin Sistem</span>
                        <img src="{{ asset('images/sivens/icon-arrow.svg') }}" alt="" class="size-[18px]">
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="mt-auto w-full bg-white">
        <div class="mx-auto flex max-w-[1440px] flex-col justify-between gap-2 px-6 py-[24px] text-[12px] leading-[1.45] text-[#8b8278] sm:flex-row sm:items-center lg:px-[80px]">
            <p>Sivens &nbsp;/&nbsp; Sistem Inventaris &amp; Pelaporan Kerusakan Sarpras Sekolah · {{ $settings->nama_sekolah }}</p>
            <p>Dirawat bersama, untuk semua.</p>
        </div>
    </footer>
</div>

<script>
    function toggleBerandaSearch() {
        document.getElementById('beranda-search-bar').classList.toggle('hidden');
    }

    function toggleBerandaMenu() {
        document.getElementById('beranda-role-menu').classList.toggle('hidden');
    }
</script>
@endsection
