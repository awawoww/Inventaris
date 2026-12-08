@extends('layouts.workspace')

@section('title', 'Ringkasan Akun — Sivens')
@section('breadcrumb', 'Ruang kerja  /  Admin Sistem  /  Ringkasan Akun')

@section('workspace-content')
    {{-- Sambutan Administrator --}}
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#827c71]">ADMINISTRATOR SISTEM</p>
            <h1 class="font-['Lora'] text-[28px] font-normal leading-[1.35] text-[#5a4336] lg:text-[32px]">
                Akses tertata, kolaborasi terjaga.
            </h1>
            <p class="text-[14px] text-[#827c71]">Kelola pengguna dan pengaturan Sivens dalam satu ruang.</p>
        </div>
        <a href="{{ route('admin.pengguna') }}" class="inline-flex w-fit items-center rounded-[7px] bg-[#9ea378] px-[14px] py-[12px] text-[13px] font-bold text-[#5a4336] transition hover:opacity-90">
            ＋&nbsp;&nbsp;Kelola / Tambah Pengguna
        </a>
    </section>

    {{-- Statistik Akun --}}
    <section class="grid gap-[18px] sm:grid-cols-2 xl:grid-cols-4">
        <div class="flex flex-col gap-[4px] rounded-[12px] border border-[#e7e7dc] bg-white px-[24px] py-[18px]">
            <p class="text-[12px] text-[#827c71]">Akun terkelola</p>
            <p class="font-['Lora'] text-[30px] leading-[1.45] text-[#5a4336]">{{ $stats['total'] }}</p>
            <p class="text-[11px] text-[#827c71]">{{ $stats['aktif'] }} aktif · {{ $stats['nonaktif'] }} nonaktif</p>
        </div>
        <div class="flex flex-col gap-[4px] rounded-[12px] border border-[#e7e7dc] bg-white px-[24px] py-[18px]">
            <p class="text-[12px] text-[#827c71]">Siswa</p>
            <p class="font-['Lora'] text-[30px] leading-[1.45] text-[#5a4336]">{{ $stats['siswa'] }}</p>
            <p class="text-[11px] text-[#827c71]">Akses pelaporan fasilitas</p>
        </div>
        <div class="flex flex-col gap-[4px] rounded-[12px] border border-[#e7e7dc] bg-white px-[24px] py-[18px]">
            <p class="text-[12px] text-[#827c71]">Guru</p>
            <p class="font-['Lora'] text-[30px] leading-[1.45] text-[#5a4336]">{{ $stats['guru'] }}</p>
            <p class="text-[11px] text-[#827c71]">Akses pelaporan fasilitas</p>
        </div>
        <div class="flex flex-col gap-[4px] rounded-[12px] border border-[#e7e7dc] bg-white px-[24px] py-[18px]">
            <p class="text-[12px] text-[#827c71]">Sarpras</p>
            <p class="font-['Lora'] text-[30px] leading-[1.45] text-[#5a4336]">{{ $stats['sarpras'] }}</p>
            <p class="text-[11px] text-[#827c71]">Akses pengelolaan sarpras</p>
        </div>
    </section>

    {{-- Ringkasan Pengguna, Pengaturan, dan Aktivitas --}}
    <section class="grid gap-[24px] xl:grid-cols-12">
        <div class="flex flex-col gap-[16px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px] xl:col-span-7">
            <div class="flex items-center justify-between">
                <h2 class="font-['DM_Sans'] text-[19px] font-medium text-[#5a4336]">Akun pengguna terbaru</h2>
                <a href="{{ route('admin.pengguna') }}" class="text-[12px] font-bold text-[#5a4336] hover:underline">Kelola semua →</a>
            </div>

            <div class="flex flex-col gap-2">
                @foreach ($recentUsers as $item)
                    <a href="{{ route('admin.pengguna', ['user_id' => $item->id]) }}" class="flex items-center justify-between rounded-[8px] border border-[#f0efe8] p-3 transition hover:bg-[#fafaf5]">
                        <div>
                            <p class="text-[13px] font-bold text-[#5a4336]">{{ $item->name }} · {{ $item->identity_number ?? $item->username }}</p>
                            <p class="text-[11px] text-[#827c71]">{{ $item->roleLabel() }} · {{ $item->email }}</p>
                        </div>
                        <span class="rounded-[5px] px-[9px] py-[5px] text-[11px] font-medium {{ $item->status === 'aktif' ? 'bg-[#edf1e3] text-[#5e714a]' : 'bg-[#f6edd7] text-[#a37c3d]' }}">
                            {{ $item->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="flex flex-col gap-[20px] xl:col-span-5">
            <div class="flex flex-col gap-[12px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px]">
                <div class="flex items-center justify-between">
                    <h2 class="font-['DM_Sans'] text-[18px] font-medium text-[#5a4336]">Konfigurasi sistem</h2>
                    <a href="{{ route('admin.pengaturan') }}" class="text-[12px] font-bold text-[#5a4336] hover:underline">Ubah →</a>
                </div>
                <div class="flex flex-col gap-2 rounded-[8px] bg-[#f8f8f2] p-3.5 text-[12px]">
                    <div class="flex justify-between">
                        <span class="text-[#827c71]">Sekolah</span>
                        <span class="font-medium text-[#5a4336]">{{ $settings->nama_sekolah }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#827c71]">Tahun ajaran</span>
                        <span class="font-medium text-[#5a4336]">{{ $settings->tahun_ajaran }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#827c71]">Notifikasi privat</span>
                        <span class="font-medium text-[#5e714a]">{{ $settings->notifikasi_privat ? '✓ Aktif' : 'Nonaktif' }}</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-[14px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px]">
                <h2 class="font-['DM_Sans'] text-[18px] font-medium text-[#5a4336]">Aktivitas terbaru</h2>
                @forelse ($aktivitas as $log)
                    <div class="flex flex-col gap-[2px] border-b border-[#f8f8f2] pb-2 last:border-0 last:pb-0">
                        <p class="text-[12px] font-medium text-[#5a4336]">{{ $log->deskripsi }}</p>
                        <p class="text-[10px] text-[#827c71]">{{ $log->created_at->format('d M Y · H.i') }}</p>
                    </div>
                @empty
                    <p class="text-[12px] text-[#827c71]">Belum ada catatan aktivitas.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
