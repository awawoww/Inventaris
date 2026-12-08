@extends('layouts.workspace')

@section('title', 'Profil Saya — Sivens')
@section('breadcrumb', 'Ruang kerja  /  Profil')

@section('workspace-content')
    <section class="flex flex-col gap-[4px]">
        <p class="text-[10px] tracking-wide text-[#827c71]">AKUN PENGGUNA</p>
        <h1 class="font-['Lora'] text-[28px] font-normal text-[#5a4336]">Profil Saya</h1>
        <p class="text-[14px] text-[#827c71]">Kelola informasi akun dan keamanan kata sandi Anda.</p>
    </section>

    @if ($errors->any())
        <div class="rounded-[7px] border border-[#e7cfc4] bg-[#f7e8e1] p-3 text-[12px] text-[#ae6254]">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="grid gap-[24px] xl:grid-cols-12">
        {{-- Ringkasan Identitas --}}
        <div class="flex flex-col gap-[14px] rounded-[12px] bg-[#f5f0ce] p-[24px] xl:col-span-4">
            <p class="font-['Lora'] text-[22px] text-[#5a4336]">{{ $user->name }}</p>
            <p class="text-[13px] text-[#827c71]">{{ $user->roleLabel() }} · {{ $settings->nama_sekolah }}</p>

            <div class="mt-2 flex flex-col gap-2 rounded-[8px] bg-white/80 p-4 text-[12px]">
                <div class="flex justify-between">
                    <span class="text-[#827c71]">Username</span>
                    <span class="font-medium text-[#5a4336]">{{ $user->username }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#827c71]">NIS / NIP</span>
                    <span class="font-medium text-[#5a4336]">{{ $user->identity_number ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#827c71]">Email</span>
                    <span class="font-medium text-[#5a4336]">{{ $user->email }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#827c71]">Tahun ajaran</span>
                    <span class="font-medium text-[#5a4336]">{{ $settings->tahun_ajaran }}</span>
                </div>
            </div>
        </div>

        {{-- Form Edit Profil & Kata Sandi --}}
        <div class="grid gap-[24px] md:grid-cols-2 xl:col-span-8">
            <form method="POST" action="{{ route('profil.update') }}" class="flex flex-col gap-[14px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px]">
                @csrf
                @method('PUT')
                <h2 class="font-['DM_Sans'] text-[18px] font-medium text-[#5a4336]">Informasi Akun</h2>

                <div class="flex flex-col gap-[6px]">
                    <label for="profil-name" class="text-[12px] font-medium text-[#5a4336]">Nama lengkap</label>
                    <input id="profil-name" name="name" value="{{ old('name', $user->name) }}" required class="rounded-[7px] border border-[#e7e7dc] bg-[#f8f8f2] p-[12px] text-[13px] text-[#5a4336]">
                </div>

                <div class="flex flex-col gap-[6px]">
                    <label for="profil-email" class="text-[12px] font-medium text-[#5a4336]">Email</label>
                    <input id="profil-email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="rounded-[7px] border border-[#e7e7dc] bg-[#f8f8f2] p-[12px] text-[13px] text-[#5a4336]">
                </div>

                <button type="submit" class="mt-auto w-fit cursor-pointer rounded-[7px] bg-[#9ea378] px-[16px] py-[11px] text-[13px] font-bold text-[#5a4336] hover:opacity-90">
                    Simpan Profil
                </button>
            </form>

            <form method="POST" action="{{ route('profil.password') }}" class="flex flex-col gap-[14px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px]">
                @csrf
                @method('PUT')
                <h2 class="font-['DM_Sans'] text-[18px] font-medium text-[#5a4336]">Ubah Kata Sandi</h2>

                <div class="flex flex-col gap-[6px]">
                    <label for="current_password" class="text-[12px] font-medium text-[#5a4336]">Kata sandi saat ini</label>
                    <input id="current_password" name="current_password" type="password" required class="rounded-[7px] border border-[#e7e7dc] bg-[#f8f8f2] p-[12px] text-[13px] text-[#5a4336]">
                </div>

                <div class="flex flex-col gap-[6px]">
                    <label for="new_password" class="text-[12px] font-medium text-[#5a4336]">Kata sandi baru</label>
                    <input id="new_password" name="password" type="password" required minlength="6" class="rounded-[7px] border border-[#e7e7dc] bg-[#f8f8f2] p-[12px] text-[13px] text-[#5a4336]">
                </div>

                <div class="flex flex-col gap-[6px]">
                    <label for="password_confirmation" class="text-[12px] font-medium text-[#5a4336]">Konfirmasi kata sandi baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="6" class="rounded-[7px] border border-[#e7e7dc] bg-[#f8f8f2] p-[12px] text-[13px] text-[#5a4336]">
                </div>

                <button type="submit" class="mt-auto w-fit cursor-pointer rounded-[7px] border border-[#e7e7dc] bg-white px-[16px] py-[11px] text-[13px] font-bold text-[#5a4336] hover:bg-[#fafaf5]">
                    Perbarui Kata Sandi
                </button>
            </form>
        </div>
    </section>
@endsection
