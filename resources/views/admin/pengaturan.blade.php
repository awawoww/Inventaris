@extends('layouts.workspace')

@section('title', 'Pengaturan Sistem — InspeksiKu')
@section('breadcrumb', 'Ruang kerja  /  Admin Sistem  /  Pengaturan Sistem')

@section('workspace-content')
    <section class="flex flex-col gap-[4px]">
        <p class="text-[10px] tracking-wide text-[#7a7168]">KONFIGURASI APLIKASI</p>
        <h1 class="font-display text-[28px] font-normal text-[#3e332a]">Pengaturan Sistem</h1>
        <p class="text-[14px] text-[#7a7168]">Atur identitas sekolah, tahun ajaran aktif, dan kebijakan privasi pelaporan.</p>
    </section>

    <section class="grid gap-[24px] xl:grid-cols-12">
        <div class="flex flex-col gap-[18px] rounded-[12px] border border-[#e6e0d3] bg-white p-[24px] xl:col-span-7">
            <div class="flex items-center justify-between">
                <h2 class=" text-[19px] font-medium text-[#3e332a]">Pengaturan umum</h2>
                <span class="text-[12px] text-[#7a7168]">Aktif</span>
            </div>

            <form method="POST" action="{{ route('admin.settings.update') }}" class="flex flex-col gap-[16px]">
                @csrf
                @method('PUT')

                <div class="grid gap-[16px] sm:grid-cols-2">
                    <div class="flex flex-col gap-[7px]">
                        <label for="nama_sekolah" class="text-[12px] font-medium text-[#3e332a]">Nama sekolah</label>
                        <input id="nama_sekolah" name="nama_sekolah" value="{{ old('nama_sekolah', $settings->nama_sekolah) }}" required class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a] focus:border-[#8fa07a] focus:bg-white focus:outline-none">
                    </div>

                    <div class="flex flex-col gap-[7px]">
                        <label for="tahun_ajaran" class="text-[12px] font-medium text-[#3e332a]">Tahun ajaran</label>
                        <select id="tahun_ajaran" name="tahun_ajaran" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a]">
                            @foreach (['2025 / 2026', '2026 / 2027', '2027 / 2028'] as $ta)
                                <option value="{{ $ta }}" @selected($settings->tahun_ajaran === $ta)>{{ $ta }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-col gap-[7px]">
                    <label for="nama_aplikasi" class="text-[12px] font-medium text-[#3e332a]">Nama aplikasi</label>
                    <input id="nama_aplikasi" name="nama_aplikasi" value="{{ old('nama_aplikasi', $settings->nama_aplikasi) }}" required class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a] focus:border-[#8fa07a] focus:bg-white focus:outline-none">
                </div>

                <label class="flex cursor-pointer items-center justify-between gap-[12px] rounded-[7px] bg-[#f6f4ee] p-[14px]">
                    <span class="flex flex-col gap-[4px]">
                        <span class="text-[13px] font-medium text-[#3e332a]">Notifikasi laporan privat</span>
                        <span class="text-[11px] text-[#7a7168]">Hanya pelapor dan Sarpras yang dapat mengakses.</span>
                    </span>
                    <input type="checkbox" name="notifikasi_privat" value="1" class="peer sr-only" @checked($settings->notifikasi_privat)>
                    <span class="rounded-[5px] bg-[#faf3df] px-[9px] py-[5px] text-[11px] font-medium text-[#8a6830] peer-checked:bg-[#eef3ea] peer-checked:text-[#5f7f5f]">
                        {{ $settings->notifikasi_privat ? '✓ Aktif' : 'Nonaktif' }}
                    </span>
                </label>

                <div>
                    <button type="submit" class="cursor-pointer rounded-[7px] bg-[#3e332a] px-[16px] py-[12px] text-[13px] font-semibold text-[#faf8f2] transition hover:opacity-90">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>

        <div class="flex flex-col gap-[16px] rounded-[12px] border border-[#e6e0d3] bg-white p-[24px] xl:col-span-5">
            <h2 class=" text-[19px] font-medium text-[#3e332a]">Riwayat aktivitas sistem</h2>
            @forelse ($aktivitas as $log)
                <div class="flex flex-col gap-[3px] border-b border-[#f8f8f2] pb-2.5 last:border-0 last:pb-0">
                    <p class="text-[12px] font-medium text-[#3e332a]">{{ $log->deskripsi }}</p>
                    <p class="text-[10px] text-[#7a7168]">{{ $log->created_at->format('d M Y · H.i') }}</p>
                </div>
            @empty
                <p class="text-[12px] text-[#7a7168]">Belum ada catatan aktivitas.</p>
            @endforelse
        </div>
    </section>
@endsection
