@extends('layouts.workspace')

@section('title', 'Notifikasi — Sivens')
@section('breadcrumb', 'Ruang kerja  /  '.auth()->user()->roleLabel().'  /  Notifikasi')

@section('workspace-content')
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#827c71]">PEMBARUAN PRIVAT</p>
            <h1 class="font-['Lora'] text-[28px] font-normal text-[#5a4336]">Notifikasi</h1>
            <p class="text-[14px] text-[#827c71]">Pembaruan status laporan kerusakan Anda bersifat privat dan hanya terlihat oleh Anda.</p>
        </div>

        @if ($unreadCount > 0)
            <form method="POST" action="{{ route('pengguna.notifikasi.read') }}">
                @csrf
                <button type="submit" class="cursor-pointer rounded-[7px] border border-[#e7e7dc] bg-white px-[14px] py-[11px] text-[13px] font-bold text-[#5a4336] hover:bg-[#fafaf5]">
                    ✓ Tandai Semua Dibaca ({{ $unreadCount }})
                </button>
            </form>
        @endif
    </section>

    <section class="flex flex-col gap-[14px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px]">
        <div>
            <span class="inline-block rounded-[5px] bg-[#edf1e3] px-[9px] py-[5px] text-[11px] font-medium text-[#5e714a]">
                Privat · Hanya untuk Anda ({{ $user->name }})
            </span>
        </div>

        @forelse ($notifikasis as $notif)
            @php
                $notifBg = match ($notif->status) {
                    'proses' => 'bg-[#f6edd7]',
                    'selesai' => 'bg-[#edf1e3]',
                    default => 'bg-[#f8f8f2]',
                };
            @endphp
            <div class="flex flex-col justify-between gap-2 rounded-[8px] p-[16px] sm:flex-row sm:items-center {{ $notifBg }}">
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-2">
                        <p class="text-[13px] font-bold text-[#5a4336]">{{ $notif->judul }}</p>
                        @if (! $notif->is_read)
                            <span class="rounded bg-[#9ea378] px-1.5 py-0.5 text-[10px] font-bold text-[#5a4336]">Baru</span>
                        @endif
                    </div>
                    <p class="text-[12px] text-[#827c71]">{{ $notif->deskripsi }}</p>
                    <p class="text-[10px] text-[#827c71]">{{ $notif->tanggal->format('d M Y · H.i') }}</p>
                </div>

                @if ($notif->laporan_id)
                    <a href="{{ route('pengguna.laporan', ['laporan_id' => $notif->laporan_id]) }}" class="shrink-0 text-[12px] font-bold text-[#5a4336] hover:underline">
                        Lihat Laporan →
                    </a>
                @endif
            </div>
        @empty
            <p class="rounded-[8px] bg-[#f8f8f2] p-4 text-[12px] text-[#827c71]">Belum ada notifikasi terbaru.</p>
        @endforelse

        <div class="pt-2">
            {{ $notifikasis->links() }}
        </div>
    </section>
@endsection
