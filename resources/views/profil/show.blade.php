@extends('layouts.workspace')

@section('title', 'Profil Saya — InspeksiKu')
@section('breadcrumb', 'Ruang kerja  /  Profil')

@section('workspace-content')
    <section class="flex flex-col gap-[4px]">
        <p class="text-[10px] tracking-wide text-[#7a7168]">AKUN PENGGUNA</p>
        <h1 class="font-display text-[28px] font-normal text-[#3e332a]">Profil Saya</h1>
        <p class="text-[14px] text-[#7a7168]">Kelola informasi akun dan keamanan kata sandi Anda.</p>
    </section>

    @if ($errors->any())
        <div class="rounded-[7px] border border-[#e7cfc4] bg-[#fbf1ee] p-3 text-[12px] text-[#a65446]">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="grid gap-[24px] xl:grid-cols-12">
        {{-- Ringkasan Identitas --}}
        <div class="flex flex-col gap-[14px] rounded-[12px] bg-[#f3eee3] p-[24px] xl:col-span-4">
            <p class="font-display text-[22px] text-[#3e332a]">{{ $user->name }}</p>
            <p class="text-[13px] text-[#7a7168]">{{ $user->roleLabel() }} · {{ $settings->nama_sekolah }}</p>

            <div class="mt-2 flex flex-col gap-2 rounded-[8px] bg-white/80 p-4 text-[12px]">
                <div class="flex justify-between">
                    <span class="text-[#7a7168]">Username</span>
                    <span class="font-medium text-[#3e332a]">{{ $user->username }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#7a7168]">NIS / NIP</span>
                    <span class="font-medium text-[#3e332a]">{{ $user->identity_number ?: '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#7a7168]">Email</span>
                    <span class="font-medium text-[#3e332a]">{{ $user->email }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#7a7168]">Tahun ajaran</span>
                    <span class="font-medium text-[#3e332a]">{{ $settings->tahun_ajaran }}</span>
                </div>
            </div>
        </div>

        {{-- Form Edit Profil & Kata Sandi --}}
        <div class="grid gap-[24px] md:grid-cols-2 xl:col-span-8">
            <form method="POST" action="{{ route('profil.update') }}" class="flex flex-col gap-[14px] rounded-[12px] border border-[#e6e0d3] bg-white p-[24px]">
                @csrf
                @method('PUT')
                <h2 class=" text-[18px] font-medium text-[#3e332a]">Informasi Akun</h2>

                <div class="flex flex-col gap-[6px]">
                    <label for="profil-name" class="text-[12px] font-medium text-[#3e332a]">Nama lengkap</label>
                    <input id="profil-name" name="name" value="{{ old('name', $user->name) }}" required class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a]">
                </div>

                <div class="flex flex-col gap-[6px]">
                    <label for="profil-email" class="text-[12px] font-medium text-[#3e332a]">Email</label>
                    <input id="profil-email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a]">
                </div>

                <button type="submit" class="mt-auto w-fit cursor-pointer rounded-[7px] bg-[#3e332a] px-[16px] py-[11px] text-[13px] font-semibold text-[#faf8f2] hover:opacity-90">
                    Simpan Profil
                </button>
            </form>

            <form method="POST" action="{{ route('profil.password') }}" class="flex flex-col gap-[14px] rounded-[12px] border border-[#e6e0d3] bg-white p-[24px]">
                @csrf
                @method('PUT')
                <h2 class=" text-[18px] font-medium text-[#3e332a]">Ubah Kata Sandi</h2>

                <div class="flex flex-col gap-[6px]">
                    <label for="current_password" class="text-[12px] font-medium text-[#3e332a]">Kata sandi saat ini</label>
                    <input id="current_password" name="current_password" type="password" required class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a]">
                </div>

                <div class="flex flex-col gap-[6px]">
                    <label for="new_password" class="text-[12px] font-medium text-[#3e332a]">Kata sandi baru</label>
                    <input id="new_password" name="password" type="password" required minlength="6" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a]">
                </div>

                <div class="flex flex-col gap-[6px]">
                    <label for="password_confirmation" class="text-[12px] font-medium text-[#3e332a]">Konfirmasi kata sandi baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="6" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a]">
                </div>

                <button type="submit" class="mt-auto w-fit cursor-pointer rounded-[7px] border border-[#e6e0d3] bg-white px-[16px] py-[11px] text-[13px] font-semibold text-[#3e332a] hover:bg-[#fcfaf6]">
                    Perbarui Kata Sandi
                </button>
            </form>
        </div>
    </section>
@endsection
