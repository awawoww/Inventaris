@extends('layouts.base')

@section('body-class', 'bg-[#f6f4ee] text-[#3e332a] min-h-screen')

@section('content')
@php
    $authUser = auth()->user();
    $settings = \App\Models\PengaturanSistem::current();
    $unreadCount = $authUser ? $authUser->notifikasis()->where('is_read', false)->count() : 0;

    $roleTitle = match ($authUser->role) {
        'siswa' => 'Siswa',
        'guru' => 'Guru',
        'sarpras' => 'Tim Sarpras',
        'admin_sistem' => 'Admin Sistem',
        default => $authUser->roleLabel(),
    };

    $defaultSearchAction = match ($authUser->role) {
        'sarpras' => route('sarpras.laporan'),
        'admin_sistem' => route('admin.pengguna'),
        default => route('pengguna.aset'),
    };

    $navLinkClass = fn (bool $active): string => $active ? 'nav-link nav-link-active' : 'nav-link';
@endphp

<div class="flex min-h-screen w-full bg-[#f6f4ee]">
    <div id="sidebar-backdrop" class="no-print fixed inset-0 z-30 hidden bg-[#3e332a]/20 lg:hidden" onclick="toggleMobileSidebar(false)"></div>

    <aside id="workspace-sidebar" class="no-print fixed inset-y-0 left-0 z-40 flex w-[260px] shrink-0 -translate-x-full flex-col overflow-y-auto border-r border-[#e6e0d3] bg-[#fbf9f4] px-5 py-6 transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
        <div class="flex items-center justify-between">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                <span class="flex size-9 items-center justify-center rounded-[10px] bg-[#5f7f5f] text-[15px] font-bold text-[#f7f6f1]">S</span>
                <div class="flex flex-col leading-none">
                    <span class="font-display text-[23px] font-semibold tracking-[-0.01em] text-[#3e332a]">InspeksiKu</span>
                    <span class="mt-1 text-[10px] text-[#8a8279]">{{ $settings->nama_sekolah }}</span>
                </div>
            </a>
            <button type="button" onclick="toggleMobileSidebar(false)" class="rounded-lg p-2 text-[#7a7168] hover:bg-[#f0ece3] lg:hidden" aria-label="Tutup menu">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <div class="mt-8 rounded-2xl bg-[#f1ede3] px-4 py-3.5">
            <p class="text-[13px] font-semibold text-[#3e332a]">{{ $roleTitle }}</p>
            <p class="mt-1 text-[11px] leading-relaxed text-[#7a7168]">{{ $authUser->name }}</p>
        </div>

        <nav class="mt-7 flex flex-1 flex-col gap-1" aria-label="Navigasi ruang kerja">
            @if ($authUser->isPelapor())
                <p class="mb-2 px-3 text-[11px] font-semibold tracking-[0.03em] text-[#8a8279]">Ruang kerja</p>
                <a href="{{ route('pengguna.dashboard') }}" class="{{ $navLinkClass(request()->routeIs('pengguna.dashboard')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-grid.svg') }}" alt="" class="size-[18px] opacity-80"><span>Ringkasan</span></span>
                </a>
                <a href="{{ route('pengguna.denah') }}" class="{{ $navLinkClass(request()->routeIs('pengguna.denah')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-nav-map.svg') }}" alt="" class="size-[18px] opacity-80"><span>Denah ruangan</span></span>
                </a>
                <a href="{{ route('pengguna.aset') }}" class="{{ $navLinkClass(request()->routeIs('pengguna.aset')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-nav-asset.svg') }}" alt="" class="size-[18px] opacity-80"><span>Daftar aset</span></span>
                </a>
                <a href="{{ route('pengguna.buat-laporan') }}" class="{{ $navLinkClass(request()->routeIs('pengguna.buat-laporan')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-plus.svg') }}" alt="" class="size-[18px] opacity-80"><span>Buat laporan</span></span>
                </a>
                <a href="{{ route('pengguna.laporan') }}" class="{{ $navLinkClass(request()->routeIs('pengguna.laporan')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-list.svg') }}" alt="" class="size-[18px] opacity-80"><span>Laporan saya</span></span>
                </a>
                <a href="{{ route('pengguna.notifikasi') }}" class="{{ $navLinkClass(request()->routeIs('pengguna.notifikasi')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-bell.svg') }}" alt="" class="size-[18px] opacity-80"><span>Notifikasi</span></span>
                    @if ($unreadCount > 0)
                        <span class="rounded-full bg-[#efe3a8] px-2 py-0.5 text-[10px] font-bold text-[#6f5a1e]">{{ $unreadCount }}</span>
                    @endif
                </a>
            @elseif ($authUser->isSarpras())
                <p class="mb-2 px-3 text-[11px] font-semibold tracking-[0.03em] text-[#8a8279]">Ruang kerja</p>
                <a href="{{ route('sarpras.dashboard') }}" class="{{ $navLinkClass(request()->routeIs('sarpras.dashboard')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-grid.svg') }}" alt="" class="size-[18px] opacity-80"><span>Ringkasan</span></span>
                </a>
                <a href="{{ route('sarpras.ruangan') }}" class="{{ $navLinkClass(request()->routeIs('sarpras.ruangan')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-nav-map.svg') }}" alt="" class="size-[18px] opacity-80"><span>Gedung & ruangan</span></span>
                </a>
                <a href="{{ route('sarpras.aset') }}" class="{{ $navLinkClass(request()->routeIs('sarpras.aset')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-nav-asset.svg') }}" alt="" class="size-[18px] opacity-80"><span>Aset & kategori</span></span>
                </a>
                <a href="{{ route('sarpras.laporan') }}" class="{{ $navLinkClass(request()->routeIs('sarpras.laporan')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-list.svg') }}" alt="" class="size-[18px] opacity-80"><span>Laporan masuk</span></span>
                </a>
                <a href="{{ route('sarpras.cetak-pdf') }}" class="{{ $navLinkClass(request()->routeIs('sarpras.cetak-pdf')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-pdf.svg') }}" alt="" class="size-[18px] opacity-80"><span>Cetak rekap</span></span>
                </a>
            @elseif ($authUser->isAdminSistem())
                <p class="mb-2 px-3 text-[11px] font-semibold tracking-[0.03em] text-[#8a8279]">Ruang kerja</p>
                <a href="{{ route('admin.dashboard') }}" class="{{ $navLinkClass(request()->routeIs('admin.dashboard')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-grid.svg') }}" alt="" class="size-[18px] opacity-80"><span>Ringkasan</span></span>
                </a>
                <a href="{{ route('admin.pengguna') }}" class="{{ $navLinkClass(request()->routeIs('admin.pengguna')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-user.svg') }}" alt="" class="size-[18px] opacity-80"><span>Pengguna</span></span>
                </a>
                <a href="{{ route('admin.pengaturan') }}" class="{{ $navLinkClass(request()->routeIs('admin.pengaturan')) }}">
                    <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-settings.svg') }}" alt="" class="size-[18px] opacity-80"><span>Pengaturan</span></span>
                </a>
            @endif

            <div class="my-3 border-t border-[#e9e3d8]"></div>
            <a href="{{ route('profil.show') }}" class="{{ $navLinkClass(request()->routeIs('profil.*')) }}">
                <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-user.svg') }}" alt="" class="size-[18px] opacity-80"><span>Profil saya</span></span>
            </a>
            <button type="button" onclick="openLogoutModal()" class="nav-link w-full cursor-pointer text-left text-[#8a5a52] hover:bg-[#fbf1ee] hover:text-[#a65446]">
                <span class="flex items-center gap-3"><img src="{{ asset('images/inspeksiku/icon-out.svg') }}" alt="" class="size-[18px] opacity-75"><span>Keluar</span></span>
            </button>
        </nav>

        <div class="mt-6 rounded-2xl border border-[#e6e0d3] bg-[#fffdfa] p-4">
            <p class="font-display text-[18px] leading-snug text-[#3e332a]">Sekolah rapi, belajar enak.</p>
            <p class="mt-1.5 text-[12px] leading-relaxed text-[#7a7168]">Laporan kecil hari ini mencegah repot besar besok.</p>
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="no-print sticky top-0 z-20 flex items-center gap-4 border-b border-[#e6e0d3]/80 bg-[#f6f4ee]/92 px-5 py-3.5 backdrop-blur-sm lg:px-8">
            <button type="button" onclick="toggleMobileSidebar(true)" class="inline-flex size-10 items-center justify-center rounded-xl border border-[#ddd6c8] bg-[#fffdfa] text-[#5a5048] lg:hidden" aria-label="Buka menu">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>

            <p class="min-w-0 flex-1 truncate text-[13px] text-[#7a7168]">@yield('breadcrumb', $roleTitle)</p>

            <form method="GET" action="@yield('search-action', $defaultSearchAction)" class="hidden items-center gap-2 rounded-full border border-[#ddd6c8] bg-[#fffdfa] px-3.5 py-2 sm:flex">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#8a8279" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari..." class="w-44 bg-transparent text-[13px] text-[#3e332a] placeholder:text-[#9a9288] focus:outline-none lg:w-56">
            </form>

            <a href="{{ $authUser->isPelapor() ? route('pengguna.notifikasi') : ($authUser->isSarpras() ? route('sarpras.laporan') : route('admin.pengaturan')) }}" class="relative inline-flex size-10 items-center justify-center rounded-full border border-[#ddd6c8] bg-[#fffdfa] text-[#5a5048] hover:bg-[#f3eee3]" title="Notifikasi">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path d="M12 4a4 4 0 0 0-4 4v2.5c0 .8-.3 1.5-.8 2L6 14h12l-1.2-1.5c-.5-.5-.8-1.2-.8-2V8a4 4 0 0 0-4-4Z"/><path d="M9 17a3 3 0 0 0 6 0"/></svg>
                @if ($unreadCount > 0)
                    <span class="absolute -right-0.5 -top-0.5 flex min-w-4 items-center justify-center rounded-full bg-[#d9775a] px-1 text-[9px] font-bold text-white">{{ $unreadCount }}</span>
                @endif
            </a>

            <a href="{{ route('profil.show') }}" class="flex items-center gap-3 pl-1">
                <div class="hidden text-right sm:block">
                    <p class="text-[13px] font-semibold leading-tight text-[#3e332a]">{{ $authUser->name }}</p>
                    <p class="mt-0.5 text-[11px] leading-tight text-[#8a8279]">{{ $authUser->subtitle() }}</p>
                </div>
                <span class="flex size-9 items-center justify-center rounded-full bg-[#e7e2d6] text-[13px] font-bold text-[#6a5f54]">{{ strtoupper(substr($authUser->name, 0, 1)) }}</span>
            </a>
        </header>

        <main class="flex flex-1 flex-col gap-6 p-5 lg:gap-7 lg:p-8">
            @yield('workspace-content')
        </main>
    </div>
</div>

{{-- Konfirmasi logout --}}
<div id="logout-modal" class="no-print fixed inset-0 z-[60] hidden" aria-hidden="true">
    <div id="logout-backdrop" class="absolute inset-0 bg-[#3e332a]/35 opacity-0 transition-opacity duration-200" onclick="closeLogoutModal()"></div>
    <div class="absolute inset-0 flex items-center justify-center p-5">
        <div id="logout-panel" role="dialog" aria-modal="true" aria-labelledby="logout-title" class="w-full max-w-[420px] translate-y-3 scale-[0.98] rounded-[22px] border border-[#e6e0d3] bg-[#fffdfa] p-6 opacity-0 shadow-[0_24px_60px_rgba(62,51,42,0.18)] transition-all duration-200 sm:p-7">
            <div class="flex items-start gap-4">
                <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-[#fbf1ee] text-[#c96e5a]">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <path d="M16 17l5-5-5-5"/>
                        <path d="M21 12H9"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-[12px] font-semibold tracking-[0.02em] text-[#8a8279]">Keluar dari InspeksiKu</p>
                    <h2 id="logout-title" class="mt-2 font-display text-[26px] leading-[1.2] tracking-[-0.01em] text-[#3e332a]">Yakin mau keluar?</h2>
                    <p class="mt-2 text-[14px] leading-[1.75] text-[#6b655f]">Sesi kamu akan diakhiri. Kamu bisa masuk lagi kapan saja.</p>
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" onclick="closeLogoutModal()" class="btn-secondary justify-center">Batal</button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-[10px] bg-[#b85c4c] px-5 py-[11px] text-[14px] font-semibold text-[#fffaf8] transition hover:bg-[#a94f40]">
                        Ya, keluar
                    </button>
                </form>
            </div>
        </div>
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

    function openLogoutModal() {
        const modal = document.getElementById('logout-modal');
        const backdrop = document.getElementById('logout-backdrop');
        const panel = document.getElementById('logout-panel');
        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            panel.classList.remove('opacity-0', 'translate-y-3', 'scale-[0.98]');
        });
        document.body.style.overflow = 'hidden';
    }

    function closeLogoutModal() {
        const modal = document.getElementById('logout-modal');
        const backdrop = document.getElementById('logout-backdrop');
        const panel = document.getElementById('logout-panel');
        backdrop.classList.add('opacity-0');
        panel.classList.add('opacity-0', 'translate-y-3', 'scale-[0.98]');
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 200);
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const modal = document.getElementById('logout-modal');
            if (modal && !modal.classList.contains('hidden')) closeLogoutModal();
        }
    });
</script>
@endsection
