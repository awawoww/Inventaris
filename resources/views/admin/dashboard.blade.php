@extends('layouts.workspace')

@section('title', 'Beranda Admin - InspeksiKu')
@section('breadcrumb', 'Beranda')

@section('workspace-content')
    <section class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
        <div>
            <p class="text-[13px] font-medium text-[#7a7168]">Halo, {{ explode(' ', $user->name)[0] }}</p>
            <h1 class="mt-2 font-display text-[34px] leading-[1.1] tracking-[-0.02em] text-[#3e332a] sm:text-[40px]">Beranda</h1>
            <p class="mt-3 max-w-[560px] text-[15px] leading-[1.75] text-[#6b655f]">Ringkasan singkat akun pengguna InspeksiKu.</p>
        </div>
        <a href="{{ route('admin.pengguna') }}" class="btn-primary w-fit">Kelola pengguna</a>
    </section>

    <section class="grid gap-4 sm:grid-cols-3">
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Akun terkelola</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['total'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">total pengguna</p>
        </div>
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Aktif</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['aktif'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">bisa masuk</p>
        </div>
        <div class="panel p-5">
            <p class="text-[12px] font-medium text-[#7a7168]">Nonaktif</p>
            <p class="mt-3 font-display text-[34px] leading-none text-[#3e332a]">{{ $stats['nonaktif'] }}</p>
            <p class="mt-3 text-[12px] text-[#8a8279]">akses ditahan</p>
        </div>
    </section>

    <section class="panel p-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="font-display text-[24px] leading-tight text-[#3e332a]">Pengguna terbaru</h2>
                <p class="mt-1 text-[13px] text-[#7a7168]">Akun yang baru ditambahkan atau diperbarui.</p>
            </div>
            <a href="{{ route('admin.pengguna') }}" class="text-[13px] font-semibold text-[#5f7f5f] hover:underline">Lihat semua</a>
        </div>
        <div class="mt-5 divide-y divide-[#efe9de]">
            @forelse ($recentUsers as $item)
                <a href="{{ route('admin.pengguna', ['user_id' => $item->id]) }}" class="flex flex-wrap items-center justify-between gap-3 py-4 first:pt-0 last:pb-0 hover:bg-[#fcfaf6]">
                    <div class="min-w-0">
                        <p class="truncate text-[14px] font-semibold text-[#3e332a]">{{ $item->name }}</p>
                        <p class="mt-1 text-[12px] text-[#7a7168]">{{ $item->identity_number ?? $item->username }} · {{ $item->roleLabel() }}</p>
                    </div>
                    <span class="chip {{ $item->status === 'aktif' ? 'chip-good' : 'chip-warn' }}">{{ $item->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}</span>
                </a>
            @empty
                <p class="py-4 text-[13px] text-[#7a7168]">Belum ada data pengguna.</p>
            @endforelse
        </div>
    </section>
@endsection
