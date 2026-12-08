@extends('layouts.base')

@section('title', 'Masuk — Sivens')
@section('body-class', 'bg-[#f8f8f2] text-[#5a4336] min-h-screen')

@section('content')
@php
    $settings = \App\Models\PengaturanSistem::current();
@endphp
<div class="flex min-h-screen flex-col justify-between bg-[#f8f8f2]">
    <header class="border-b border-[#e8e6dc] bg-white px-6 py-5 lg:px-[80px]">
        <div class="mx-auto flex max-w-[1280px] items-center justify-between">
            <a href="{{ route('beranda') }}" class="flex items-center gap-[12px]">
                <img src="{{ asset('images/sivens/icon-box.svg') }}" alt="Sivens" class="size-[28px]">
                <span class="font-['Lora'] text-[26px] font-semibold text-[#5a4336]">Sivens</span>
                <span class="hidden text-[13px] text-[#8b8278] sm:inline">{{ $settings->nama_sekolah }}</span>
            </a>
            <a href="{{ route('beranda') }}" class="text-[13px] font-bold text-[#5a4336] hover:underline">← Kembali ke beranda</a>
        </div>
    </header>

    <main class="mx-auto flex w-full max-w-[1040px] flex-1 items-center px-6 py-10">
        <div class="grid w-full gap-8 lg:grid-cols-12">
            {{-- Login Form Card --}}
            <div class="rounded-[12px] border border-[#e7e7dc] bg-white p-7 lg:col-span-7 lg:p-9">
                <p class="text-[10px] uppercase tracking-wider text-[#827c71]">AUTENTIKASI PENGGUNA</p>
                <h1 class="mt-1 font-['Lora'] text-[30px] leading-[1.25] text-[#5a4336]">Masuk ke ruang kerja Sivens.</h1>
                <p class="mt-2 text-[14px] text-[#827c71]">Gunakan username atau email sekolah Anda untuk mengakses denah, pelaporan, atau pengelolaan sarpras.</p>

                @if ($errors->any())
                    <div class="mt-5 rounded-[8px] border border-[#e7cfc4] bg-[#f7e8e1] px-4 py-3 text-[13px] text-[#ae6254]">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 flex flex-col gap-4">
                    @csrf
                    <div class="flex flex-col gap-[7px]">
                        <label for="identity" class="text-[12px] font-medium text-[#5a4336]">Username atau Email</label>
                        <input
                            id="identity"
                            name="identity"
                            type="text"
                            value="{{ old('identity') }}"
                            required
                            autofocus
                            placeholder="nadia atau nadia@sekolah.sch.id"
                            class="rounded-[7px] border border-[#e7e7dc] bg-[#f8f8f2] p-[12px] text-[13px] text-[#5a4336] placeholder:text-[#827c71] focus:border-[#9ea378] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div class="flex flex-col gap-[7px]">
                        <label for="password" class="text-[12px] font-medium text-[#5a4336]">Kata Sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            placeholder="••••••••"
                            class="rounded-[7px] border border-[#e7e7dc] bg-[#f8f8f2] p-[12px] text-[13px] text-[#5a4336] placeholder:text-[#827c71] focus:border-[#9ea378] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <label class="flex items-center gap-2 text-[12px] text-[#827c71]">
                        <input type="checkbox" name="remember" class="rounded border-[#e7e7dc] text-[#9ea378]">
                        <span>Ingat sesi saya di perangkat ini</span>
                    </label>

                    <button type="submit" class="mt-2 inline-flex cursor-pointer items-center justify-center gap-2 rounded-[8px] bg-[#9ea378] px-5 py-3 text-[14px] font-bold text-[#5a4336] transition hover:opacity-90">
                        <span>Masuk ke Sistem</span>
                        <img src="{{ asset('images/sivens/icon-arrow.svg') }}" alt="" class="size-[18px]">
                    </button>
                </form>
            </div>

            {{-- Role Quick-Switch Panel --}}
            <div class="flex flex-col gap-4 rounded-[12px] border border-[#e7e7dc] bg-[#f5f0ce] p-7 lg:col-span-5">
                <p class="font-['Lora'] text-[22px] text-[#5a4336]">Masuk Cepat Peran</p>
                <p class="text-[12px] leading-[1.5] text-[#827c71]">
                    Pilih salah satu akun peran di bawah untuk langsung meninjau setiap ruang kerja Sivens (kata sandi manual: <code class="rounded bg-white/80 px-1.5 py-0.5 text-[#5a4336]">password</code>).
                </p>

                <div class="mt-1 flex flex-col gap-3">
                    <form method="POST" action="{{ route('login.quick') }}">
                        @csrf
                        <input type="hidden" name="username" value="nadia">
                        <button type="submit" class="flex w-full cursor-pointer items-center justify-between rounded-[8px] border border-[#e7e7dc] bg-white p-3.5 text-left transition hover:border-[#9ea378]">
                            <div>
                                <p class="text-[13px] font-bold text-[#5a4336]">Nadia Putri · Siswa</p>
                                <p class="text-[11px] text-[#827c71]">Kelas XI IPA 1 · username: nadia</p>
                            </div>
                            <span class="rounded-[5px] bg-[#edf1e3] px-2.5 py-1 text-[11px] font-medium text-[#5e714a]">Pelapor →</span>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('login.quick') }}">
                        @csrf
                        <input type="hidden" name="username" value="sari">
                        <button type="submit" class="flex w-full cursor-pointer items-center justify-between rounded-[8px] border border-[#e7e7dc] bg-white p-3.5 text-left transition hover:border-[#9ea378]">
                            <div>
                                <p class="text-[13px] font-bold text-[#5a4336]">Sari Dewi · Guru</p>
                                <p class="text-[11px] text-[#827c71]">NIP 19860401 · username: sari</p>
                            </div>
                            <span class="rounded-[5px] bg-[#edf1e3] px-2.5 py-1 text-[11px] font-medium text-[#5e714a]">Pelapor →</span>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('login.quick') }}">
                        @csrf
                        <input type="hidden" name="username" value="budi">
                        <button type="submit" class="flex w-full cursor-pointer items-center justify-between rounded-[8px] border border-[#e7e7dc] bg-white p-3.5 text-left transition hover:border-[#9ea378]">
                            <div>
                                <p class="text-[13px] font-bold text-[#5a4336]">Budi Santoso · Sarpras</p>
                                <p class="text-[11px] text-[#827c71]">Pengelola Sarpras · username: budi</p>
                            </div>
                            <span class="rounded-[5px] bg-[#f6edd7] px-2.5 py-1 text-[11px] font-medium text-[#a37c3d]">Sarpras →</span>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('login.quick') }}">
                        @csrf
                        <input type="hidden" name="username" value="rina">
                        <button type="submit" class="flex w-full cursor-pointer items-center justify-between rounded-[8px] border border-[#e7e7dc] bg-white p-3.5 text-left transition hover:border-[#9ea378]">
                            <div>
                                <p class="text-[13px] font-bold text-[#5a4336]">Rina Wulandari · Admin Sistem</p>
                                <p class="text-[11px] text-[#827c71]">Administrator Sistem · username: rina</p>
                            </div>
                            <span class="rounded-[5px] bg-[#f8f8f2] px-2.5 py-1 text-[11px] font-medium text-[#5a4336]">Admin →</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
