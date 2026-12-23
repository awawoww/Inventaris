<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLog;
use App\Models\GuruProfile;
use App\Models\Notifikasi;
use App\Models\PengaturanSistem;
use App\Models\SarprasProfile;
use App\Models\SiswaProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminSistemController extends Controller
{
    public function index(Request $request): View
    {
        $authUser = $request->user();

        return view('admin.dashboard', [
            'user' => $authUser,
            'recentUsers' => User::latest()->limit(5)->get(),
            'stats' => [
                'total' => User::count(),
                'aktif' => User::where('status', 'aktif')->count(),
                'nonaktif' => User::where('status', 'nonaktif')->count(),
            ],
        ]);
    }

    public function notifikasi(Request $request): View
    {
        $user = $request->user();
        $notifikasis = Notifikasi::where('user_id', $user->id)
            ->orderByDesc('tanggal')
            ->paginate(12);

        return view('admin.notifikasi', [
            'user' => $user,
            'notifikasis' => $notifikasis,
            'unreadCount' => Notifikasi::where('user_id', $user->id)->where('is_read', false)->count(),
        ]);
    }

    public function markNotificationsRead(Request $request): RedirectResponse
    {
        Notifikasi::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function pengguna(Request $request): View
    {
        $authUser = $request->user();
        $roleFilter = (string) $request->query('role', '');
        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($roleFilter !== '', fn ($query) => $query->where('role', $roleFilter))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('identity_number', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        $selectedUserId = $request->integer('user_id');
        $selectedUser = $selectedUserId
            ? User::find($selectedUserId)
            : ($users->first() ?? User::first());

        return view('admin.pengguna', [
            'user' => $authUser,
            'roleFilter' => $roleFilter,
            'search' => $search,
            'users' => $users,
            'selectedUser' => $selectedUser,
            'totalUsers' => User::count(),
        ]);
    }

    public function pengaturan(Request $request): View
    {
        return view('admin.pengaturan', [
            'user' => $request->user(),
            'settings' => PengaturanSistem::current(),
            'aktivitas' => AktivitasLog::with('user')->latest()->limit(8)->get(),
        ]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'unique:users,username'],
            'identity_number' => ['nullable', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'role' => ['required', 'in:siswa,guru,sarpras,admin_sistem'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'password' => ['required', 'string', 'min:6'],
            'kelas' => ['nullable', 'string', 'max:40'],
        ]);

        $newUser = User::create([
            'name' => $validated['name'],
            'username' => Str::lower($validated['username']),
            'identity_number' => $validated['identity_number'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $validated['status'],
            'password' => $validated['password'],
        ]);

        if ($newUser->role === 'siswa') {
            SiswaProfile::create([
                'user_id' => $newUser->id,
                'nis' => $newUser->identity_number ?: 'NIS-'.$newUser->id,
                'nama_siswa' => $newUser->name,
                'kelas' => $validated['kelas'] ?: 'X IPA 1',
            ]);
        } elseif ($newUser->role === 'guru') {
            GuruProfile::create([
                'user_id' => $newUser->id,
                'nip' => $newUser->identity_number ?: 'NIP-'.$newUser->id,
                'nama_guru' => $newUser->name,
            ]);
        } elseif ($newUser->role === 'sarpras') {
            SarprasProfile::create([
                'user_id' => $newUser->id,
                'kode_sarpras' => 'SPR-'.str_pad((string) $newUser->id, 3, '0', STR_PAD_LEFT),
                'nama_sarpras' => $newUser->name,
            ]);
        }

        AktivitasLog::create([
            'user_id' => $request->user()->id,
            'deskripsi' => 'Akun '.$newUser->roleLabel().' '.$newUser->name.' ditambahkan',
        ]);

        return redirect()
            ->route('admin.pengguna', ['user_id' => $newUser->id])
            ->with('success', 'Pengguna '.$newUser->name.' berhasil ditambahkan.');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'identity_number' => ['nullable', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email,'.$user->id],
            'role' => ['required', 'in:siswa,guru,sarpras,admin_sistem'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $oldRole = $user->role;
        $user->update($validated);

        $deskripsi = $oldRole !== $user->role
            ? 'Peran '.$user->name.' diperbarui ke '.$user->roleLabel()
            : 'Data akun '.$user->name.' ('.$user->status.') diperbarui';

        AktivitasLog::create([
            'user_id' => $request->user()->id,
            'deskripsi' => $deskripsi,
        ]);

        return redirect()
            ->route('admin.pengguna', ['user_id' => $user->id])
            ->with('success', 'Perubahan akun '.$user->name.' berhasil disimpan.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $user->update([
            'password' => Hash::make('inspeksiku2026'),
        ]);

        AktivitasLog::create([
            'user_id' => $request->user()->id,
            'deskripsi' => 'Kata sandi '.$user->name.' diatur ulang',
        ]);

        return redirect()
            ->route('admin.pengguna', ['user_id' => $user->id])
            ->with('success', 'Kata sandi '.$user->name.' direset ke: inspeksiku2026');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $name = $user->name;
        $user->delete();

        AktivitasLog::create([
            'user_id' => $request->user()->id,
            'deskripsi' => 'Akun pengguna '.$name.' dihapus',
        ]);

        return redirect()
            ->route('admin.pengguna')
            ->with('success', 'Akun '.$name.' berhasil dihapus.');
    }

    public function importUsers(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'csv_lines' => ['required', 'string'],
        ], [
            'csv_lines.required' => 'Masukkan minimal satu baris data pengguna.',
        ]);

        $lines = preg_split('/\r\n|\r|\n/', trim($validated['csv_lines'])) ?: [];
        $imported = 0;

        foreach ($lines as $line) {
            $cols = array_map('trim', explode(',', $line));
            if (count($cols) < 4) {
                continue;
            }
            [$name, $username, $email, $role] = $cols;
            $identity = $cols[4] ?? null;

            if (! in_array($role, ['siswa', 'guru', 'sarpras', 'admin_sistem'], true)) {
                $role = 'siswa';
            }

            if (User::where('username', $username)->orWhere('email', $email)->exists()) {
                continue;
            }

            User::create([
                'name' => $name,
                'username' => Str::lower($username),
                'email' => $email,
                'role' => $role,
                'identity_number' => $identity,
                'status' => 'aktif',
                'password' => 'password',
            ]);
            $imported++;
        }

        AktivitasLog::create([
            'user_id' => $request->user()->id,
            'deskripsi' => "Impor {$imported} akun pengguna baru",
        ]);

        return redirect()->route('admin.pengguna')
            ->with('success', "{$imported} akun pengguna berhasil diimpor.");
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_sekolah' => ['required', 'string', 'max:120'],
            'tahun_ajaran' => ['required', 'string', 'max:40'],
            'nama_aplikasi' => ['required', 'string', 'max:160'],
            'notifikasi_privat' => ['nullable', 'boolean'],
        ]);

        $settings = PengaturanSistem::first();
        $payload = [
            'nama_sekolah' => $validated['nama_sekolah'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'nama_aplikasi' => $validated['nama_aplikasi'],
            'notifikasi_privat' => $request->boolean('notifikasi_privat'),
        ];

        if ($settings === null) {
            PengaturanSistem::create($payload);
        } else {
            $settings->update($payload);
        }

        AktivitasLog::create([
            'user_id' => $request->user()->id,
            'deskripsi' => 'Pengaturan tahun ajaran & sistem diperbarui ('.$validated['tahun_ajaran'].')',
        ]);

        return redirect()->route('admin.pengaturan')
            ->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
