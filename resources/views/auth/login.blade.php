@extends('layouts.base')

@section('title', 'Masuk - InspeksiKu')
@section('body-class', 'bg-[#faf8f2] text-[#3e332a] min-h-screen')

@section('content')
@php
    $settings = \App\Models\PengaturanSistem::current();
@endphp
<div class="flex min-h-screen flex-col bg-[#faf8f2]">
    <header class="border-b border-[#e6e0d3]">
        <div class="mx-auto flex max-w-[1180px] items-center justify-between gap-4 px-5 py-4 sm:px-8">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                <span class="flex size-9 items-center justify-center rounded-[10px] bg-[#5f7f5f] text-[15px] font-bold text-[#f7f6f1]">S</span>
                <span class="font-display text-[24px] font-semibold tracking-[-0.01em] text-[#3e332a]">InspeksiKu</span>
            </a>
            <a href="{{ route('beranda') }}" class="text-[13px] font-medium text-[#6b655f] hover:text-[#3e332a]">Kembali ke beranda</a>
        </div>
    </header>

    <main class="flex flex-1 items-center px-5 py-10 sm:px-8 sm:py-14">
        <div class="mx-auto w-full max-w-[460px]">
            <div class="text-center">
                <p class="text-[13px] font-semibold text-[#6a7a63]">Masuk ke ruang kerja</p>
                <h1 class="mt-3 font-display text-[38px] leading-[1.1] tracking-[-0.02em] text-[#3e332a] sm:text-[46px]">Lanjutkan urusan sarpras.</h1>
                <p class="mt-4 text-[15px] leading-[1.8] text-[#6b655f]">Masukkan username atau email sekolah dan password. Setelah masuk, kamu akan langsung diarahkan ke halaman utama.</p>
            </div>

            @if ($errors->any())
                <div class="mt-6 flex items-start gap-3 rounded-xl border border-[#ecd7d2] bg-[#fbf1ee] px-4 py-3 text-[13px] text-[#a65446]">
                    <span class="mt-0.5 inline-block size-1.5 shrink-0 rounded-full bg-[#c96e5a]"></span>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="identity" class="field-label">Username atau email</label>
                    <input id="identity" name="identity" type="text" value="{{ old('identity') }}" required autofocus
                        placeholder="mis. nadia atau nadia@sekolah.sch.id"
                        class="field-input mt-2">
                </div>

                <div>
                    <label for="password" class="field-label">Kata sandi</label>
                    <input id="password" name="password" type="password" required placeholder="Masukkan kata sandi"
                        class="field-input mt-2">
                </div>

                <label class="flex items-center gap-2.5 text-[13px] text-[#6b655f]">
                    <input type="checkbox" name="remember" class="size-4 rounded border-[#ccc4b6] text-[#5f7f5f] focus:ring-[#8fa07a]">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center sm:justify-between">
                    <button type="submit" class="btn-primary justify-center">
                        Masuk
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </button>
                    <span class="text-[12px] text-[#8a8279]">Akun belum terdaftar? hubungi admin sekolah.</span>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection
