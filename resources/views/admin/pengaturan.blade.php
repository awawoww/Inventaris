@extends('layouts.workspace')

@section('title', 'Pengaturan Sistem — Sivens')
@section('breadcrumb', 'Ruang kerja  /  Admin Sistem  /  Pengaturan Sistem')

@section('workspace-content')
    <section class="flex flex-col gap-[4px]">
        <p class="text-[10px] tracking-wide text-[#827c71]">KONFIGURASI APLIKASI</p>
        <h1 class="font-['Lora'] text-[28px] font-normal text-[#5a4336]">Pengaturan Sistem</h1>
        <p class="text-[14px] text-[#827c71]">Atur identitas sekolah, tahun ajaran aktif, dan kebijakan privasi pelaporan.</p>
    </section>

    <section class="grid gap-[24px] xl:grid-cols-12">
        <div class="flex flex-col gap-[18px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px] xl:col-span-7">
            <div class="flex items-center justify-between">
                <h2 class="font-['DM_Sans'] text-[19px] font-medium text-[#5a4336]">Pengaturan umum</h2>
                <span class="text-[12px] text-[#827c71]">Aktif</span>
            </div>

            <form method="POST" action="{{ route('admin.settings.update') }}" class="flex flex-col gap-[16px]">
                @csrf
                @method('PUT')

                <div class="grid gap-[16px] sm:grid-cols-2">
                    <div class="flex flex-col gap-[7px]">
                        <label for="nama_sekolah" class="text-[12px] font-medium text-[#5a4336]">Nama sekolah</label>
                        <input id="nama_sekolah" name="nama_sekolah" value="{{ old('nama_sekolah', $settings->nama_sekolah) }}" required class="rounded-[7px] border border-[#e7e7dc] bg-[#f8f8f2] p-[12px] text-[13px] text-[#5a4336] focus:border-[#9ea378] focus:bg-white focus:outline-none">
                    </div>

                    <div class="flex flex-col gap-[7px]">
                        <label for="tahun_ajaran" class="text-[12px] font-medium text-[#5a4336]">Tahun ajaran</label>
                        <select id="tahun_ajaran" name="tahun_ajaran" class="rounded-[7px] border border-[#e7e7dc] bg-[#f8f8f2] p-[12px] text-[13px] text-[#5a4336]">
                            @foreach (['2025 / 2026', '2026 / 2027', '2027 / 2028'] as $ta)
                                <option value="{{ $ta }}" @selected($settings->tahun_ajaran === $ta)>{{ $ta }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-col gap-[7px]">
                    <label for="nama_aplikasi" class="text-[12px] font-medium text-[#5a4336]">Nama aplikasi</label>
                    <input id="nama_aplikasi" name="nama_aplikasi" value="{{ old('nama_aplikasi', $settings->nama_aplikasi) }}" required class="rounded-[7px] border border-[#e7e7dc] bg-[#f8f8f2] p-[12px] text-[13px] text-[#5a4336] focus:border-[#9ea378] focus:bg-white focus:outline-none">
                </div>

                <label class="flex cursor-pointer items-center justify-between gap-[12px] rounded-[7px] bg-[#f8f8f2] p-[14px]">
                    <span class="flex flex-col gap-[4px]">
                        <span class="text-[13px] font-medium text-[#5a4336]">Notifikasi laporan privat</span>
                        <span class="text-[11px] text-[#827c71]">Hanya pelapor dan Sarpras yang dapat mengakses.</span>
                    </span>
                    <input type="checkbox" name="notifikasi_privat" value="1" class="peer sr-only" @checked($settings->notifikasi_privat)>
                    <span class="rounded-[5px] bg-[#f6edd7] px-[9px] py-[5px] text-[11px] font-medium text-[#a37c3d] peer-checked:bg-[#edf1e3] peer-checked:text-[#5e714a]">
                        {{ $settings->notifikasi_privat ? '✓ Aktif' : 'Nonaktif' }}
                    </span>
                </label>

                <div>
                    <button type="submit" class="cursor-pointer rounded-[7px] bg-[#9ea378] px-[16px] py-[12px] text-[13px] font-bold text-[#5a4336] transition hover:opacity-90">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>

        <div class="flex flex-col gap-[16px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px] xl:col-span-5">
            <h2 class="font-['DM_Sans'] text-[19px] font-medium text-[#5a4336]">Riwayat aktivitas sistem</h2>
            @forelse ($aktivitas as $log)
                <div class="flex flex-col gap-[3px] border-b border-[#f8f8f2] pb-2.5 last:border-0 last:pb-0">
                    <p class="text-[12px] font-medium text-[#5a4336]">{{ $log->deskripsi }}</p>
                    <p class="text-[10px] text-[#827c71]">{{ $log->created_at->format('d M Y · H.i') }}</p>
                </div>
            @empty
                <p class="text-[12px] text-[#827c71]">Belum ada catatan aktivitas.</p>
            @endforelse
        </div>
    </section>
@endsection
