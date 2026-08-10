<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Bidang;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index(Request $request)
    {
        $query = User::with('roles', 'bidang');
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15);
        
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $roles = Role::all();
        $bidangs = Bidang::all();
        
        return view('users.create', compact('roles', 'bidangs'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|exists:roles,name',
            'bidang_id' => 'nullable|exists:bidangs,id',
            'nip' => 'nullable|string|max:50|unique:users',
            'no_hp' => 'nullable|string|max:20',
            'wa_id' => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'bidang_id' => $validated['bidang_id'],
            'nip' => $validated['nip'],
            'no_hp' => $validated['no_hp'],
            'wa_id' => $validated['wa_id'] ?? null,
            'is_active' => true,
        ]);

        $user->assignRole($validated['role']);

        // Sinkronisasi: jika role Admin Bidang, set sebagai kepala bidang
        if ($validated['role'] === 'Admin Bidang' && $validated['bidang_id']) {
            $this->syncBidangKepalaBidang($user, 'Admin Bidang', null);
        }

        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        $bidangs = Bidang::all();
        
        return view('users.edit', compact('user', 'roles', 'bidangs'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|exists:roles,name',
            'bidang_id' => 'nullable|exists:bidangs,id',
            'nip' => ['nullable', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'no_hp' => 'nullable|string|max:20',
            'wa_id' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        // Simpan role lama sebelum update
        $oldRole = $user->getRoleNames()->first();

        $updateData = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'bidang_id' => $validated['bidang_id'],
            'nip' => $validated['nip'],
            'no_hp' => $validated['no_hp'],
            'wa_id' => $validated['wa_id'] ?? null,
            'is_active' => $request->has('is_active') ? $validated['is_active'] : true,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        // Sync role, menggantikan role lama
        $user->syncRoles([$validated['role']]);

        // Sinkronisasi kepala bidang di tabel bidangs
        $newRole = $validated['role'];
        if ($oldRole !== $newRole || $user->wasChanged('bidang_id')) {
            $this->syncBidangKepalaBidang($user, $newRole, $oldRole);
        }

        return redirect()->route('users.index')->with('success', 'Data akun berhasil diperbarui.');
    }

    /**
     * Sinkronisasi kepala bidang di tabel bidangs saat role user berubah.
     * - Jika user diubah KE 'Admin Bidang': set user sebagai kepala_bidang_id di bidangnya
     * - Jika user diubah DARI 'Admin Bidang': hapus user dari kepala_bidang_id
     */
    private function syncBidangKepalaBidang(User $user, string $newRole, ?string $oldRole)
    {
        // Cari pegawai yang terkait dengan user ini
        $pegawai = Pegawai::where('user_id', $user->id)->first();

        // Jika role berubah DARI Admin Bidang ke role lain
        if ($oldRole === 'Admin Bidang' && $newRole !== 'Admin Bidang') {
            // Hapus user dari kepala bidang di semua bidang
            if ($pegawai) {
                Bidang::where('kepala_bidang_id', $pegawai->id)->update(['kepala_bidang_id' => null]);
            }
        }

        // Jika role berubah KE Admin Bidang
        if ($newRole === 'Admin Bidang' && $user->bidang_id) {
            if ($pegawai) {
                // Copot kepala bidang lama di bidang ini (ubah role-nya ke Pegawai)
                $bidang = Bidang::find($user->bidang_id);
                if ($bidang && $bidang->kepala_bidang_id && $bidang->kepala_bidang_id != $pegawai->id) {
                    $oldKepala = Pegawai::find($bidang->kepala_bidang_id);
                    if ($oldKepala && $oldKepala->user_id) {
                        $oldKepalUser = User::find($oldKepala->user_id);
                        if ($oldKepalUser && $oldKepalUser->hasRole('Admin Bidang')) {
                            // Cek apakah masih jadi kepala bidang di bidang lain
                            $masihKepalaLain = Bidang::where('kepala_bidang_id', $oldKepala->id)
                                ->where('id', '!=', $bidang->id)
                                ->exists();
                            if (!$masihKepalaLain) {
                                $oldKepalUser->syncRoles(['Pegawai']);
                            }
                        }
                    }
                }

                // Set user ini sebagai kepala bidang baru
                Bidang::where('id', $user->bidang_id)->update(['kepala_bidang_id' => $pegawai->id]);
            }
        }
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->hasRole('Super Admin') && User::role('Super Admin')->count() <= 1) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus Super Admin terakhir.');
        }

        // Hapus dari kepala bidang jika ada
        $pegawai = Pegawai::where('user_id', $user->id)->first();
        if ($pegawai) {
            Bidang::where('kepala_bidang_id', $pegawai->id)->update(['kepala_bidang_id' => null]);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}

