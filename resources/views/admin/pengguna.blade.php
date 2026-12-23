@extends('layouts.workspace')

@section('title', 'Kelola Pengguna — InspeksiKu')
@section('breadcrumb', 'Ruang kerja  /  Admin Sistem  /  Kelola Pengguna')
@section('search-action', route('admin.pengguna'))

@section('workspace-content')
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-col gap-[4px]">
            <p class="text-[10px] tracking-wide text-[#7a7168]">MANAJEMEN AKUN</p>
            <h1 class="font-display text-[28px] font-normal text-[#3e332a]">Kelola Pengguna</h1>
            <p class="text-[14px] text-[#7a7168]">Tambah, perbarui peran, aktif/nonaktifkan akun, atau atur ulang kata sandi pengguna.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <button type="button" onclick="openAdminModal('modal-impor-pengguna')" class="cursor-pointer rounded-[7px] border border-[#e6e0d3] bg-white px-[14px] py-[11px] text-[13px] font-semibold text-[#3e332a] hover:bg-[#fcfaf6]">
                ↑&nbsp;&nbsp;Impor pengguna
            </button>
            <button type="button" onclick="openAdminModal('modal-tambah-pengguna')" class="cursor-pointer rounded-[7px] bg-[#3e332a] px-[14px] py-[11px] text-[13px] font-semibold text-[#faf8f2] hover:opacity-90">
                ＋&nbsp;&nbsp;Tambah Pengguna
            </button>
        </div>
    </section>

    @if ($errors->any())
        <div class="rounded-[7px] border border-[#e7cfc4] bg-[#fbf1ee] p-3 text-[12px] text-[#a65446]">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="grid gap-[24px] xl:grid-cols-12">
        {{-- Tabel Daftar Pengguna --}}
        <div class="flex flex-col gap-[18px] rounded-[12px] border border-[#e6e0d3] bg-white px-[18px] py-[24px] xl:col-span-8">
            <div class="flex flex-wrap gap-[10px]">
                <a href="{{ route('admin.pengguna', ['q' => $search]) }}" class="rounded-[6px] p-[8px] text-[12px] {{ $roleFilter === '' ? 'bg-[#eef3ea] font-bold text-[#3e332a]' : 'text-[#3e332a] hover:bg-[#f6f4ee]' }}">
                    Semua ({{ $totalUsers }})
                </a>
                <a href="{{ route('admin.pengguna', ['role' => 'siswa', 'q' => $search]) }}" class="rounded-[6px] p-[8px] text-[12px] {{ $roleFilter === 'siswa' ? 'bg-[#eef3ea] font-bold text-[#3e332a]' : 'text-[#3e332a] hover:bg-[#f6f4ee]' }}">
                    Siswa
                </a>
                <a href="{{ route('admin.pengguna', ['role' => 'guru', 'q' => $search]) }}" class="rounded-[6px] p-[8px] text-[12px] {{ $roleFilter === 'guru' ? 'bg-[#eef3ea] font-bold text-[#3e332a]' : 'text-[#3e332a] hover:bg-[#f6f4ee]' }}">
                    Guru
                </a>
                <a href="{{ route('admin.pengguna', ['role' => 'sarpras', 'q' => $search]) }}" class="rounded-[6px] p-[8px] text-[12px] {{ $roleFilter === 'sarpras' ? 'bg-[#eef3ea] font-bold text-[#3e332a]' : 'text-[#3e332a] hover:bg-[#f6f4ee]' }}">
                    Sarpras
                </a>
            </div>

            <form method="GET" action="{{ route('admin.pengguna') }}" class="flex items-center gap-2 rounded-[7px] bg-[#f6f4ee] px-[11px] py-[10px]">
                @if ($roleFilter !== '')
                    <input type="hidden" name="role" value="{{ $roleFilter }}">
                @endif
                <span class="text-[12px] text-[#7a7168]">⌕</span>
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama, NIS/NIP, atau email..."
                    class="w-full bg-transparent text-[12px] text-[#3e332a] placeholder:text-[#7a7168] focus:outline-none"
                >
            </form>

            <div class="overflow-x-auto">
                <div class="min-w-[560px]">
                    <div class="grid grid-cols-12 items-center gap-[10px] bg-[#f6f4ee] p-[12px] text-[11px] font-medium text-[#7a7168]">
                        <span class="col-span-5">Nama / identitas</span>
                        <span class="col-span-3">Peran</span>
                        <span class="col-span-2">Status</span>
                        <span class="col-span-2">Aksi</span>
                    </div>

                    @forelse ($users as $item)
                        <a
                            href="{{ route('admin.pengguna', ['user_id' => $item->id, 'role' => $roleFilter, 'q' => $search]) }}"
                            class="grid grid-cols-12 items-center gap-[10px] border-b border-[#f8f8f2] p-[12px] text-[12px] last:border-0 hover:bg-[#fcfaf6] {{ $selectedUser && $selectedUser->id === $item->id ? 'bg-[#fcfaf6]' : '' }}"
                        >
                            <span class="col-span-5 text-[#3e332a]">{{ $item->name }} · {{ $item->identity_number ?? $item->username }}</span>
                            <span class="col-span-3 text-[#3e332a]">{{ $item->roleLabel() }}</span>
                            <span class="col-span-2">
                                <span class="inline-block rounded-[5px] px-[9px] py-[5px] text-[11px] font-medium {{ $item->status === 'aktif' ? 'bg-[#eef3ea] text-[#5f7f5f]' : 'bg-[#faf3df] text-[#8a6830]' }}">
                                    {{ $item->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </span>
                            <span class="col-span-2 font-bold text-[#3e332a]">Edit →</span>
                        </a>
                    @empty
                        <p class="p-4 text-[12px] text-[#7a7168]">Tidak ada pengguna yang cocok.</p>
                    @endforelse
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 p-[4px] text-[11px] text-[#7a7168]">
                <span>{{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna</span>
                <div>{{ $users->links() }}</div>
            </div>
        </div>

        {{-- Detail Pengguna --}}
        <div class="flex flex-col gap-[16px] rounded-[12px] border border-[#e6e0d3] bg-white p-[24px] xl:col-span-4">
            @if ($selectedUser)
                <div class="flex items-center justify-between">
                    <h2 class=" text-[19px] font-medium text-[#3e332a]">Detail pengguna</h2>
                    <span class="text-[12px] text-[#7a7168]">Edit akun</span>
                </div>

                <form method="POST" action="{{ route('admin.users.update', $selectedUser) }}" class="flex flex-col gap-[14px]">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-[7px]">
                        <label for="edit-name" class="text-[12px] font-medium text-[#3e332a]">Nama lengkap</label>
                        <input id="edit-name" name="name" value="{{ old('name', $selectedUser->name) }}" required class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a] focus:border-[#8fa07a] focus:bg-white focus:outline-none">
                    </div>

                    <div class="flex flex-col gap-[7px]">
                        <label for="edit-identity" class="text-[12px] font-medium text-[#3e332a]">NIS / NIP</label>
                        <input id="edit-identity" name="identity_number" value="{{ old('identity_number', $selectedUser->identity_number) }}" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a] focus:border-[#8fa07a] focus:bg-white focus:outline-none">
                    </div>

                    <div class="flex flex-col gap-[7px]">
                        <label for="edit-email" class="text-[12px] font-medium text-[#3e332a]">Email</label>
                        <input id="edit-email" name="email" type="email" value="{{ old('email', $selectedUser->email) }}" required class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a] focus:border-[#8fa07a] focus:bg-white focus:outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-[10px]">
                        <div class="flex flex-col gap-[7px]">
                            <label for="edit-role" class="text-[12px] font-medium text-[#3e332a]">Peran</label>
                            <select id="edit-role" name="role" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a]">
                                <option value="siswa" @selected($selectedUser->role === 'siswa')>Siswa</option>
                                <option value="guru" @selected($selectedUser->role === 'guru')>Guru</option>
                                <option value="sarpras" @selected($selectedUser->role === 'sarpras')>Sarpras</option>
                                <option value="admin_sistem" @selected($selectedUser->role === 'admin_sistem')>Admin Sistem</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-[7px]">
                            <label for="edit-status" class="text-[12px] font-medium text-[#3e332a]">Status</label>
                            <select id="edit-status" name="status" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-[12px] text-[13px] text-[#3e332a]">
                                <option value="aktif" @selected($selectedUser->status === 'aktif')>Aktif</option>
                                <option value="nonaktif" @selected($selectedUser->status === 'nonaktif')>Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="w-fit cursor-pointer rounded-[7px] bg-[#3e332a] px-[16px] py-[12px] text-[13px] font-semibold text-[#faf8f2] transition hover:opacity-90">
                        Simpan Pengguna
                    </button>
                </form>

                <div class="flex flex-wrap items-center gap-3 border-t border-[#f8f8f2] pt-3">
                    <form method="POST" action="{{ route('admin.users.reset-password', $selectedUser) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="cursor-pointer text-[12px] font-semibold text-[#3e332a] hover:underline">
                            Atur ulang password
                        </button>
                    </form>
                    @if ($selectedUser->id !== $user->id)
                        <form method="POST" action="{{ route('admin.users.destroy', $selectedUser) }}" onsubmit="return confirm('Hapus akun {{ $selectedUser->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cursor-pointer text-[12px] font-medium text-[#a65446] hover:underline">
                                Hapus akun
                            </button>
                        </form>
                    @endif
                </div>

                <p class="text-[11px] text-[#7a7168]">Akses disesuaikan dengan peran pengguna.</p>
            @endif
        </div>
    </section>

    {{-- Modal Tambah Pengguna --}}
    <div id="modal-tambah-pengguna" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#5a4336]/30 p-4">
        <div class="w-full max-w-lg rounded-[12px] border border-[#e6e0d3] bg-white p-6">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="font-display text-[22px] text-[#3e332a]">Tambah Pengguna Baru</h3>
                <button type="button" onclick="closeAdminModal('modal-tambah-pengguna')" class="text-[#7a7168] hover:text-[#3e332a]">✕</button>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}" class="flex flex-col gap-3">
                @csrf
                <input name="name" required placeholder="Nama lengkap" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
                <div class="grid grid-cols-2 gap-3">
                    <input name="username" required placeholder="Username (tanpa spasi)" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
                    <input name="identity_number" placeholder="NIS / NIP" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
                </div>
                <input name="email" type="email" required placeholder="Email sekolah" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
                <div class="grid grid-cols-3 gap-3">
                    <select name="role" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
                        <option value="siswa">Siswa</option>
                        <option value="guru">Guru</option>
                        <option value="sarpras">Sarpras</option>
                        <option value="admin_sistem">Admin Sistem</option>
                    </select>
                    <select name="status" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                    <input name="kelas" placeholder="Kelas (jika siswa)" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
                </div>
                <input name="password" type="password" required minlength="6" placeholder="Kata sandi awal (min. 6 karakter)" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[13px]">
                <div class="mt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeAdminModal('modal-tambah-pengguna')" class="rounded-[7px] border border-[#e6e0d3] px-4 py-2 text-[13px]">Batal</button>
                    <button type="submit" class="rounded-[7px] bg-[#3e332a] px-4 py-2 text-[13px] font-semibold text-[#faf8f2]">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Impor Pengguna --}}
    <div id="modal-impor-pengguna" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#5a4336]/30 p-4">
        <div class="w-full max-w-lg rounded-[12px] border border-[#e6e0d3] bg-white p-6">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="font-display text-[22px] text-[#3e332a]">Impor Pengguna Massal</h3>
                <button type="button" onclick="closeAdminModal('modal-impor-pengguna')" class="text-[#7a7168] hover:text-[#3e332a]">✕</button>
            </div>
            <form method="POST" action="{{ route('admin.users.import') }}" class="flex flex-col gap-3">
                @csrf
                <p class="text-[12px] text-[#7a7168]">Format per baris: <code class="rounded bg-[#f6f4ee] px-1">Nama,username,email,peran,NIS_NIP</code></p>
                <textarea name="csv_lines" rows="5" required placeholder="Raka Pratama,raka,raka@sekolah.sch.id,siswa,1126099" class="rounded-[7px] border border-[#e6e0d3] bg-[#f6f4ee] p-3 text-[12px]"></textarea>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeAdminModal('modal-impor-pengguna')" class="rounded-[7px] border border-[#e6e0d3] px-4 py-2 text-[13px]">Batal</button>
                    <button type="submit" class="rounded-[7px] bg-[#3e332a] px-4 py-2 text-[13px] font-semibold text-[#faf8f2]">Impor Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openAdminModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.remove('hidden');
            el.classList.add('flex');
        }
    }

    function closeAdminModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.add('hidden');
            el.classList.remove('flex');
        }
    }
</script>
@endpush
