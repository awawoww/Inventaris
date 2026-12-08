@extends('layouts.workspace')

@section('title', 'Laporan Kerusakan — InspeksiKu')
@section('breadcrumb', 'Ruang kerja  /  Admin Sarpras  /  Laporan Kerusakan')
@section('search-action', route('sarpras.laporan'))

@section('workspace-content')
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#7a7168]">VERIFIKASI &amp; TINDAK LANJUT</p>
            <h1 class="font-display text-[28px] font-normal text-[#3e332a]">Laporan Kerusakan</h1>
            <p class="text-[14px] text-[#7a7168]">Verifikasi laporan masuk, perbarui status perbaikan, dan kirim catatan ke pelapor.</p>
        </div>

        <form method="GET" action="{{ route('sarpras.laporan') }}" class="flex flex-wrap gap-2">
            @if ($search !== '')
                <input type="hidden" name="q" value="{{ $search }}">
            @endif
            <select name="status" onchange="this.form.submit()" class="cursor-pointer rounded-[7px] border border-[#e6e0d3] bg-white px-[12px] py-[10px] text-[13px] font-medium text-[#3e332a]">
                <option value="">Semua status</option>
                <option value="menunggu" @selected($statusFilter === 'menunggu')>Menunggu</option>
                <option value="diproses" @selected($statusFilter === 'diproses')>Diproses</option>
                <option value="selesai" @selected($statusFilter === 'selesai')>Selesai</option>
            </select>
            <select name="bulan" onchange="this.form.submit()" class="cursor-pointer rounded-[7px] border border-[#e6e0d3] bg-white px-[12px] py-[10px] text-[13px] font-semibold text-[#faf8f2]">
                <option value="2026-11" @selected($bulan === '2026-11')>November 2026</option>
                <option value="2026-10" @selected($bulan === '2026-10')>Oktober 2026</option>
                <option value="2026-09" @selected($bulan === '2026-09')>September 2026</option>
                <option value="semua" @selected($bulan === 'semua')>Semua bulan</option>
            </select>
        </form>
    </section>

    <section class="grid gap-[24px] xl:grid-cols-12">
        {{-- Tabel Laporan Masuk --}}
        <div class="overflow-x-auto rounded-[12px] border border-[#e6e0d3] bg-white px-[16px] py-[12px] xl:col-span-7">
            <div class="min-w-[600px]">
                <div class="grid grid-cols-12 items-center gap-[10px] bg-[#f6f4ee] p-[12px] text-[11px] font-medium text-[#7a7168]">
                    <span class="col-span-3">ID Laporan</span>
                    <span class="col-span-3">Fasilitas</span>
                    <span class="col-span-2">Lokasi</span>
                    <span class="col-span-2">Status</span>
                    <span class="col-span-2">Tindakan</span>
                </div>

                @forelse ($laporans as $lap)
                    @php
                        $badgeClass = match ($lap->status_perbaikan) {
                            'selesai' => 'bg-[#eef3ea] text-[#5f7f5f]',
                            'diproses' => 'bg-[#faf3df] text-[#8a6830]',
                            'dibatalkan' => 'bg-[#fbf1ee] text-[#a65446]',
                            default => 'bg-[#f6f4ee] text-[#7a7168]',
                        };
                        $actionLabel = $lap->status_perbaikan === 'menunggu' ? 'Verifikasi →' : ($lap->status_perbaikan === 'diproses' ? 'Tinjau →' : 'Detail →');
                        $isActive = $selectedLaporan && $selectedLaporan->id === $lap->id;
                    @endphp
                    <a
                        href="{{ route('sarpras.laporan', ['laporan_id' => $lap->id, 'bulan' => $bulan, 'status' => $statusFilter]) }}"
                        class="grid grid-cols-12 items-center gap-[10px] border-b border-[#f8f8f2] p-[12px] text-[12px] last:border-0 hover:bg-[#fcfaf6] {{ $isActive ? 'bg-[#fcfaf6]' : '' }}"
                    >
                        <span class="col-span-3 font-medium text-[#3e332a]">{{ $lap->kode_laporan }}</span>
                        <span class="col-span-3 text-[#3e332a]">{{ $lap->asset?->nama_asset  $lap->judul_laporan }}</span>
                        <span class="col-span-2 text-[#7a7168]">{{ $lap->ruangan?->nama_ruangan }}</span>
                        <span class="col-span-2">
                            <span class="inline-block rounded-[5px] px-[8px] py-[4px] text-[11px] font-medium {{ $badgeClass }}">
                                {{ $lap->statusLabel() }}
                            </span>
                        </span>
                        <span class="col-span-2 font-bold text-[#3e332a]">{{ $actionLabel }}</span>
                    </a>
                @empty
                    <p class="p-4 text-[12px] text-[#7a7168]">Tidak ada laporan pada filter ini.</p>
                @endforelse

                <div class="flex flex-wrap items-center justify-between gap-2 p-[12px] text-[11px] text-[#7a7168]">
                    <span>Menampilkan {{ $laporans->count() }} dari {{ $laporans->total() }} laporan</span>
                    <div>{{ $laporans->links() }}</div>
                </div>
            </div>
        </div>

        {{-- Panel Verifikasi & Tindak Lanjut --}}
        <div class="flex flex-col gap-[18px] rounded-[12px] border border-[#e6e0d3] bg-white p-[24px] xl:col-span-5">
            @if ($selectedLaporan)
                <div class="flex items-center justify-between">
                    <h2 class=" text-[19px] font-medium text-[#3e332a]">Verifikasi &amp; tindak lanjut</h2>
                    <span class="text-[12px] text-[#7a7168]">{{ $selectedLaporan->kode_laporan }}</span>
                </div>

                <div class="flex flex-col gap-[5px] rounded-[7px] bg-[#f6f4ee] p-[14px]">
                    <p class="text-[14px] font-semibold text-[#faf8f2]">{{ $selectedLaporan->judul_laporan }}</p>
                    <p class="text-[11px] text-[#7a7168]">
                        {{ $selectedLaporan->user?->name }} · {{ $selectedLaporan->user?->roleLabel() }} · {{ $selectedLaporan->ruangan?->nama_ruangan }} · {{ $selectedLaporan->tanggal_laporan->format('d M Y') }}
                    </p>
                    <p class="text-[12px] text-[#7a7168]">{{ $selectedLaporan->deskripsi }}</p>
                    @if ($selectedLaporan->foto_bukti)
                        <a href="{{ asset('storage/'.$selectedLaporan->foto_bukti) }}" target="_blank" class="mt-1 text-[11px] font-bold text-[#5f7f5f] underline">Lihat foto/video bukti ↗</a>
                    @endif
                </div>

                <form method="POST" action="{{ route('sarpras.laporan.update', $selectedLaporan) }}" class="flex flex-col gap-[16px]">
                    @csrf
                    @method('PATCH')

                    <div class="grid gap-[14px] sm:grid-cols-2">
                        <div class="flex flex-col gap-[7px]">
                            <label for="status_verifikasi" class="text-[12px] font-medium text-[#3e332a]">Verifikasi laporan</label>
                            <select id="status_verifikasi" name="status_verifikasi" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a]">
                                <option value="menunggu" @selected($selectedLaporan->status_verifikasi === 'menunggu')>Menunggu verifikasi</option>
                                <option value="terverifikasi" @selected($selectedLaporan->status_verifikasi === 'terverifikasi')>✓ Terverifikasi</option>
                                <option value="ditolak" @selected($selectedLaporan->status_verifikasi === 'ditolak')>Ditolak</option>
                            </select>
                        </div>

                        <div class="flex flex-col gap-[7px]">
                            <label for="status_perbaikan" class="text-[12px] font-medium text-[#3e332a]">Status perbaikan</label>
                            <select id="status_perbaikan" name="status_perbaikan" onchange="syncStatusPills(this.value)" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a]">
                                <option value="menunggu" @selected($selectedLaporan->status_perbaikan === 'menunggu')>Menunggu</option>
                                <option value="diproses" @selected($selectedLaporan->status_perbaikan === 'diproses')>Diproses</option>
                                <option value="selesai" @selected($selectedLaporan->status_perbaikan === 'selesai')>Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-[8px]">
                        @foreach (['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $val => $label)
                            <button
                                type="button"
                                onclick="setRepairStatus('{{ $val }}')"
                                data-status-pill="{{ $val }}"
                                class="cursor-pointer rounded-[6px] border border-[#e6e0d3] px-[12px] py-[8px] text-[12px] font-medium text-[#3e332a] {{ $selectedLaporan->status_perbaikan === $val ? 'bg-[#faf3df] font-bold' : 'bg-[#f6f4ee]' }}"
                            >
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    <div class="flex flex-col gap-[7px]">
                        <label for="catatan_tindak_lanjut" class="text-[12px] font-medium text-[#3e332a]">Catatan tindak lanjut</label>
                        <textarea
                            id="catatan_tindak_lanjut"
                            name="catatan_tindak_lanjut"
                            rows="3"
                            placeholder="Tambahkan jadwal teknisi atau catatan perbaikan..."
                            class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a] focus:border-[#8fa07a] focus:bg-white focus:outline-none"
                        >{{ old('catatan_tindak_lanjut', $selectedLaporan->catatan_tindak_lanjut) }}</textarea>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="text-[11px] text-[#7a7168]">Pembaruan dikirim privat ke pelapor.</p>
                        <button type="submit" class="cursor-pointer rounded-[7px] bg-[#3e332a] px-[16px] py-[12px] text-[13px] font-semibold text-[#faf8f2] transition hover:opacity-90">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            @else
                <p class="text-[13px] text-[#7a7168]">Pilih salah satu laporan di sebelah kiri untuk melakukan verifikasi.</p>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function setRepairStatus(value) {
        const select = document.getElementById('status_perbaikan');
        if (select) {
            select.value = value;
            syncStatusPills(value);
        }
    }

    function syncStatusPills(activeValue) {
        document.querySelectorAll('[data-status-pill]').forEach((btn) => {
            if (btn.getAttribute('data-status-pill') === activeValue) {
                btn.classList.remove('bg-[#f6f4ee]');
                btn.classList.add('bg-[#faf3df]', 'font-bold');
            } else {
                btn.classList.remove('bg-[#faf3df]', 'font-bold');
                btn.classList.add('bg-[#f6f4ee]');
            }
        });
    }
</script>
@endpush
