@extends('layouts.workspace')

@section('title', 'Buat Laporan Kerusakan — Sivens')
@section('breadcrumb', 'Ruang kerja  /  '.auth()->user()->roleLabel().'  /  Buat Laporan')

@section('workspace-content')
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#827c71]">PELAPORAN FASILITAS</p>
            <h1 class="font-['Lora'] text-[28px] font-normal text-[#5a4336]">Buat Laporan Kerusakan</h1>
            <p class="text-[14px] text-[#827c71]">Laporkan fasilitas atau aset sekolah yang memerlukan perbaikan.</p>
        </div>
        <a href="{{ route('pengguna.denah') }}" class="inline-flex w-fit items-center rounded-[7px] border border-[#e7e7dc] bg-white px-[14px] py-[11px] text-[13px] font-bold text-[#5a4336] hover:bg-[#fafaf5]">
            ← Pilih dari Denah
        </a>
    </section>

    <section class="grid gap-[24px] xl:grid-cols-12">
        <div class="flex flex-col gap-[18px] rounded-[12px] border border-[#e7e7dc] bg-white p-[24px] xl:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-['DM_Sans'] text-[19px] font-medium text-[#5a4336]">Formulir pelaporan</h2>
                <span class="text-[12px] text-[#827c71]">01 / Identifikasi fasilitas</span>
            </div>

            <p class="text-[12px] text-[#827c71]">Data ruangan menyaring daftar aset yang dapat Anda pilih.</p>

            @if ($errors->any())
                <div class="rounded-[7px] border border-[#e7cfc4] bg-[#f7e8e1] p-3 text-[12px] text-[#ae6254]">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('pengguna.laporan.store') }}" enctype="multipart/form-data" class="flex flex-col gap-[16px]">
                @csrf
                <div class="grid gap-[16px] sm:grid-cols-2">
                    <div class="flex flex-col gap-[7px]">
                        <label for="report-ruangan" class="text-[12px] font-medium text-[#5a4336]">Ruangan</label>
                        <select id="report-ruangan" name="ruangan_id" required onchange="syncAssetOptions(this.value)" class="rounded-[7px] border border-[#e7e7dc] bg-[#f8f8f2] p-[12px] text-[13px] text-[#5a4336] focus:border-[#9ea378] focus:bg-white focus:outline-none">
                            @foreach ($allRuangans as $room)
                                <option value="{{ $room->id }}" @selected((int) old('ruangan_id', $selectedRuangan?->id) === $room->id)>
                                    {{ $room->nama_ruangan }} · {{ $room->kode_ruangan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-[7px]">
                        <label for="report-asset" class="text-[12px] font-medium text-[#5a4336]">Aset di ruangan ini</label>
                        <select id="report-asset" name="asset_id" class="rounded-[7px] border border-[#e7e7dc] bg-[#f8f8f2] p-[12px] text-[13px] text-[#5a4336] focus:border-[#9ea378] focus:bg-white focus:outline-none">
                            @foreach ($selectedRuangan?->assets ?? [] as $asset)
                                <option value="{{ $asset->id }}" @selected((int) old('asset_id', $selectedAssetId) === $asset->id)>
                                    {{ $asset->nama_asset }} · {{ $asset->kode_asset }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-col gap-[8px]">
                    <span class="text-[12px] font-medium text-[#5a4336]">Tingkat kerusakan</span>
                    <div class="grid grid-cols-3 gap-[10px]">
                        @foreach (['ringan' => 'Ringan', 'sedang' => 'Sedang', 'berat' => 'Berat'] as $val => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="tingkat_kerusakan" value="{{ $val }}" class="peer sr-only" @checked(old('tingkat_kerusakan', 'sedang') === $val)>
                                <span class="flex items-center gap-2 rounded-[6px] bg-[#f8f8f2] p-[10px] text-[12px] font-medium text-[#5a4336] transition peer-checked:bg-[#f6edd7] peer-checked:font-bold">
                                    <span class="inline-block size-2 rounded-full border border-[#5a4336]/50"></span>
                                    {{ $label }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col gap-[7px]">
                    <label for="report-deskripsi" class="text-[12px] font-medium text-[#5a4336]">Deskripsi kerusakan</label>
                    <textarea
                        id="report-deskripsi"
                        name="deskripsi"
                        rows="4"
                        required
                        placeholder="Jelaskan kondisi kerusakan fasilitas secara singkat dan jelas..."
                        class="rounded-[7px] border border-[#e7e7dc] bg-[#f8f8f2] p-[12px] text-[13px] text-[#5a4336] placeholder:text-[#827c71] focus:border-[#9ea378] focus:bg-white focus:outline-none"
                    >{{ old('deskripsi') }}</textarea>
                </div>

                <label for="foto_bukti" class="flex cursor-pointer flex-col gap-[3px] rounded-[7px] border border-dashed border-[#cecfbd] bg-[#f8f8f2] p-[18px] transition hover:bg-[#fafaf5]">
                    <span id="file-label-title" class="text-[13px] font-medium text-[#5a4336]">↑ &nbsp;Klik untuk unggah atau tarik foto/video ke sini</span>
                    <span class="text-[11px] text-[#827c71]">JPG, PNG, WEBP, atau MP4 · Maks. 5 MB</span>
                    <input id="foto_bukti" name="foto_bukti" type="file" accept=".jpg,.jpeg,.png,.webp,.mp4" class="hidden" onchange="updateFileLabel(this)">
                </label>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-[11px] text-[#827c71]">Laporan hanya terlihat oleh Anda dan Sarpras.</p>
                    <button type="submit" class="cursor-pointer rounded-[7px] bg-[#9ea378] px-[16px] py-[12px] text-[13px] font-bold text-[#5a4336] transition hover:opacity-90">
                        Kirim Laporan &nbsp;→
                    </button>
                </div>
            </form>
        </div>

        {{-- Panduan Pelaporan --}}
        <div class="flex flex-col gap-[16px] rounded-[12px] border border-[#e7e7dc] bg-[#f5f0ce] p-[24px] xl:col-span-4">
            <h2 class="font-['Lora'] text-[20px] text-[#5a4336]">Alur Penanganan</h2>
            <div class="flex flex-col gap-4 text-[13px]">
                <div class="flex gap-3">
                    <span class="font-['Lora'] text-[20px] text-[#9ea378]">01</span>
                    <div>
                        <p class="font-bold text-[#5a4336]">Laporan Diterima</p>
                        <p class="text-[12px] text-[#827c71]">Laporan masuk secara privat ke antrean verifikasi Admin Sarpras.</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <span class="font-['Lora'] text-[20px] text-[#9ea378]">02</span>
                    <div>
                        <p class="font-bold text-[#5a4336]">Verifikasi &amp; Penanganan</p>
                        <p class="text-[12px] text-[#827c71]">Tim Sarpras meninjau bukti dan menjadwalkan teknisi perbaikan.</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <span class="font-['Lora'] text-[20px] text-[#9ea378]">03</span>
                    <div>
                        <p class="font-bold text-[#5a4336]">Pembaruan Status</p>
                        <p class="text-[12px] text-[#827c71]">Anda dapat memantau progres perbaikan di halaman Laporan Saya &amp; Notifikasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    const assetsByRoom = @json($assetsByRoom);

    function syncAssetOptions(ruanganId) {
        const select = document.getElementById('report-asset');
        if (!select) return;
        const items = assetsByRoom[ruanganId] || [];
        select.innerHTML = '';

        if (items.length === 0) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = 'Fasilitas umum ruangan';
            select.appendChild(opt);
            return;
        }

        items.forEach((asset) => {
            const opt = document.createElement('option');
            opt.value = asset.id;
            opt.textContent = `${asset.nama_asset} · ${asset.kode_asset}`;
            select.appendChild(opt);
        });
    }

    function updateFileLabel(input) {
        const label = document.getElementById('file-label-title');
        if (label && input.files && input.files.length > 0) {
            label.textContent = `✓ File dipilih: ${input.files[0].name}`;
        }
    }
</script>
@endpush
