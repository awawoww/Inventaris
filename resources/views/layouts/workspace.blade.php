@extends('layouts.base')

@section('body-class', 'bg-[#f8f8f2] text-[#5a4336] min-h-screen')

@section('content')
@php
    $authUser = auth()->user();
    $settings = \App\Models\PengaturanSistem::current();
    $unreadCount = $authUser ? $authUser->notifikasis()->where('is_read', false)->count() : 0;

    $roleTitle = match ($authUser->role) {
        'siswa' => 'Siswa',
        'guru' => 'Guru',
        'sarpras' => 'Admin Sarpras',
        'admin_sistem' => 'Admin Sistem',
        default => $authUser->roleLabel(),
    };

    $defaultSearchAction = match ($authUser->role) {
        'sarpras' => route('sarpras.laporan'),
        'admin_sistem' => route('admin.pengguna'),
        default => route('pengguna.aset'),
    };

    $navLinkClass = fn (bool $active): string => $active
        ? 'flex items-center justify-between gap-[12px] rounded-[7px] bg-[#edf0e2] p-[12px] text-[13px] font-bold text-[#5a4336]'
        : 'flex items-center justify-between gap-[12px] rounded-[7px] p-[12px] text-[13px] font-normal text-[#5a4336] transition hover:bg-[#f8f8f2]';
@endphp

<div class="flex min-h-screen w-full bg-[#f8f8f2]">
    {{-- Mobile Backdrop --}}
    <div id="sidebar-backdrop" class="no-print fixed inset-0 z-30 hidden bg-[#5a4336]/20 lg:hidden" onclick="toggleMobileSidebar(false)"></div>

    {{-- Sidebar --}}
    <aside id="workspace-sidebar" class="no-print fixed inset-y-0 left-0 z-40 flex w-[248px] shrink-0 -translate-x-full flex-col gap-[28px] overflow-y-auto rounded-r-[10px] border border-[#e8e6dc] bg-white px-[20px] py-[32px] transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:rounded-[10px]">
        <div class="flex items-center justify-between p-[8px]">
            <a href="{{ route('beranda') }}" class="flex items-center gap-[10px]">
                <img src="{{ asset('images/sivens/icon-sivens-logo.svg') }}" alt="Sivens" class="size-[27px] shrink-0">
                <span class="font-['Lora'] text-[27px] font-semibold leading-[1.45] text-[#5a4336]">Sivens</span>
            </a>
            <button type="button" onclick="toggleMobileSidebar(false)" class="rounded p-1 text-[#847d72] lg:hidden">✕</button>
        </div>

        <div class="flex flex-col gap-[2px] rounded-[8px] bg-[#f5f0ce] p-[12px]">
            <p class="text-[12px] font-bold leading-[1.45] text-[#5a4336]">{{ $roleTitle }}</p>
            <p class="text-[11px] leading-[1.45] text-[#847d72]">{{ $settings->nama_sekolah }}</p>
        </div>

        <nav class="flex flex-1 flex-col gap-[6px]" aria-label="Navigasi ruang kerja">
            @if ($authUser->isPelapor())
                <a href="{{ route('pengguna.dashboard') }}" class="{{ $navLinkClass(request()->routeIs('pengguna.dashboard')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-grid.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Dashboard</span>
                    </span>
                </a>
                <a href="{{ route('pengguna.denah') }}" class="{{ $navLinkClass(request()->routeIs('pengguna.denah')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-nav-map.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Denah</span>
                    </span>
                </a>
                <a href="{{ route('pengguna.aset') }}" class="{{ $navLinkClass(request()->routeIs('pengguna.aset')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-nav-asset.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Aset/Fasilitas</span>
                    </span>
                </a>
                <a href="{{ route('pengguna.buat-laporan') }}" class="{{ $navLinkClass(request()->routeIs('pengguna.buat-laporan')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-plus.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Buat Laporan</span>
                    </span>
                </a>
                <a href="{{ route('pengguna.laporan') }}" class="{{ $navLinkClass(request()->routeIs('pengguna.laporan')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-list.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Laporan Saya</span>
                    </span>
                </a>
                <a href="{{ route('pengguna.notifikasi') }}" class="{{ $navLinkClass(request()->routeIs('pengguna.notifikasi')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-bell.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Notifikasi</span>
                    </span>
                    @if ($unreadCount > 0)
                        <span class="rounded-full bg-[#f5f0ce] px-2 py-0.5 text-[10px] font-bold text-[#5a4336]">{{ $unreadCount }}</span>
                    @endif
                </a>
            @elseif ($authUser->isSarpras())
                <a href="{{ route('sarpras.dashboard') }}" class="{{ $navLinkClass(request()->routeIs('sarpras.dashboard')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-grid.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Ringkasan Statistik</span>
                    </span>
                </a>
                <a href="{{ route('sarpras.ruangan') }}" class="{{ $navLinkClass(request()->routeIs('sarpras.ruangan')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-nav-map.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Gedung &amp; Ruangan</span>
                    </span>
                </a>
                <a href="{{ route('sarpras.aset') }}" class="{{ $navLinkClass(request()->routeIs('sarpras.aset')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-nav-asset.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Aset &amp; Kategori</span>
                    </span>
                </a>
                <a href="{{ route('sarpras.laporan') }}" class="{{ $navLinkClass(request()->routeIs('sarpras.laporan')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-list.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Laporan Kerusakan</span>
                    </span>
                </a>
                <a href="{{ route('sarpras.cetak-pdf') }}" class="{{ $navLinkClass(request()->routeIs('sarpras.cetak-pdf')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-pdf.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Cetak PDF</span>
                    </span>
                </a>
            @elseif ($authUser->isAdminSistem())
                <a href="{{ route('admin.dashboard') }}" class="{{ $navLinkClass(request()->routeIs('admin.dashboard')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-grid.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Ringkasan Akun</span>
                    </span>
                </a>
                <a href="{{ route('admin.pengguna') }}" class="{{ $navLinkClass(request()->routeIs('admin.pengguna')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-user.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Kelola Pengguna</span>
                    </span>
                </a>
                <a href="{{ route('admin.pengaturan') }}" class="{{ $navLinkClass(request()->routeIs('admin.pengaturan')) }}">
                    <span class="flex items-center gap-[12px]">
                        <img src="{{ asset('images/sivens/icon-settings.svg') }}" alt="" class="size-[19px] shrink-0">
                        <span>Pengaturan Sistem</span>
                    </span>
                </a>
            @endif

            <a href="{{ route('profil.show') }}" class="{{ $navLinkClass(request()->routeIs('profil.*')) }}">
                <span class="flex items-center gap-[12px]">
                    <img src="{{ asset('images/sivens/icon-user.svg') }}" alt="" class="size-[19px] shrink-0">
                    <span>Profil</span>
                </span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="flex w-full cursor-pointer items-center gap-[12px] rounded-[7px] p-[12px] text-left text-[13px] font-normal text-[#5a4336] transition hover:bg-[#f7e8e1]/60">
                    <img src="{{ asset('images/sivens/icon-out.svg') }}" alt="" class="size-[19px] shrink-0">
                    <span>Keluar</span>
                </button>
            </form>
        </nav>

        <div class="flex flex-col gap-[9px] rounded-[10px] bg-[#f8f8f2] p-[16px]">
            <p class="font-['Lora'] text-[17px] leading-[1.45] text-[#5a4336]">Dirawat bersama.</p>
            <p class="text-[12px] leading-[1.45] text-[#847d72]">Setiap laporan membantu sekolah menjadi lebih baik.</p>
            <a href="{{ route('beranda') }}" class="text-[12px] font-bold leading-[1.45] text-[#5a4336] hover:underline">← Kembali ke beranda</a>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex min-w-0 flex-1 flex-col">
        {{-- Topbar --}}
        <header class="no-print sticky top-0 z-20 flex flex-wrap items-center gap-4 border-b border-[#e8e6dc]/60 bg-white px-5 py-4 lg:gap-[24px] lg:px-[36px] lg:py-[20px]">
            <button type="button" onclick="toggleMobileSidebar(true)" class="rounded-[7px] border border-[#e7e7dc] p-2 lg:hidden" aria-label="Buka menu">
                <img src="{{ asset('images/sivens/icon-menu.svg') }}" alt="Menu" class="size-[18px]">
            </button>

            <p class="min-w-0 flex-1 text-[13px] leading-[1.45] text-[#847d72]">@yield('breadcrumb', 'Ruang kerja  /  '.$roleTitle)</p>

            <form method="GET" action="@yield('search-action', $defaultSearchAction)" class="hidden w-[252px] items-center gap-[10px] rounded-[7px] bg-[#f8f8f2] px-[10px] py-[9px] sm:flex">
                <img src="{{ asset('images/sivens/icon-topbar-search.svg') }}" alt="" class="size-[18px] shrink-0">
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari di Sivens..."
                    class="w-full bg-transparent text-[12px] text-[#5a4336] placeholder:text-[#847d72] focus:outline-none"
                >
            </form>

            <a href="{{ $authUser->isPelapor() ? route('pengguna.notifikasi') : ($authUser->isSarpras() ? route('sarpras.laporan') : route('admin.pengaturan')) }}" class="relative shrink-0" title="Notifikasi">
                <img src="{{ asset('images/sivens/icon-topbar-bell.svg') }}" alt="Notifikasi" class="size-[21px]">
                @if ($unreadCount > 0)
                    <span class="absolute -right-1.5 -top-1.5 flex size-4 items-center justify-center rounded-full bg-[#9ea378] text-[9px] font-bold text-[#5a4336]">{{ $unreadCount }}</span>
                @endif
            </a>

            <a href="{{ route('profil.show') }}" class="flex flex-col items-start gap-px text-left hover:opacity-80">
                <span class="text-[13px] font-bold leading-[1.45] text-[#5a4336]">{{ $authUser->name }}</span>
                <span class="text-[11px] leading-[1.45] text-[#847d72]">{{ $authUser->subtitle() }}</span>
            </a>
        </header>

        {{-- Workspace Content --}}
        <main class="flex flex-1 flex-col gap-[28px] p-5 lg:p-[36px]">
            @yield('workspace-content')
        </main>
    </div>
</div>

<script>
    function toggleMobileSidebar(show) {
        const sidebar = document.getElementById('workspace-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (show) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }
    }
</script>
@endsection
