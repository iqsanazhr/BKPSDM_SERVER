<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bidang;
use App\Models\Pegawai;
use App\Models\User;

class BidangController extends Controller
{
    /**
     * API: Get pegawais for a specific bidang (existing).
     */
    public function getPegawais(Bidang $bidang)
    {
        $pegawais = $bidang->pegawais()->get(['id', 'nama', 'jabatan']);
        return response()->json($pegawais);
    }

    /**
     * Admin: Display list of all bidang.
     */
    public function index()
    {
        $bidangs = Bidang::withCount('pegawais')
            ->with('kepalaBidang')
            ->orderBy('nama_bidang')
            ->get();

        $pegawais = Pegawai::orderBy('nama')->get(['id', 'nama', 'jabatan']);
        $totalPegawai = Pegawai::count();

        // Semua user non-super-admin untuk kelola anggota staff
        $allUsers = User::with('roles', 'bidang')
            ->whereDoesntHave('roles', function ($q) {
                $q->whereIn('name', ['Super Admin', 'Kepala BKPSDM', 'Resepsionis']);
            })
            ->orderBy('name')
            ->get();

        return view('admin.bidang.index', compact('bidangs', 'pegawais', 'totalPegawai', 'allUsers'));
    }

    /**
     * Admin: Store a new bidang.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_bidang' => 'required|string|max:255|unique:bidangs,nama_bidang',
            'kepala_bidang_id' => 'nullable|exists:pegawais,id',
        ]);

        $bidang = Bidang::create([
            'nama_bidang' => $request->nama_bidang,
            'kepala_bidang_id' => $request->kepala_bidang_id,
            'is_active' => true,
        ]);

        // Sinkronisasi role untuk kepala bidang baru
        if ($request->kepala_bidang_id) {
            $this->syncKepalaBidangRole(null, $request->kepala_bidang_id);
        }

        return redirect()->route('admin.bidang.index')->with('success', 'Bidang "' . $request->nama_bidang . '" berhasil ditambahkan.');
    }

    /**
     * Admin: Update an existing bidang.
     */
    public function update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'nama_bidang' => 'required|string|max:255|unique:bidangs,nama_bidang,' . $bidang->id,
            'kepala_bidang_id' => 'nullable|exists:pegawais,id',
            'is_active' => 'required|boolean',
        ]);

        $oldKepalaBidangId = $bidang->kepala_bidang_id;
        $newKepalaBidangId = $request->kepala_bidang_id;

        $bidang->update([
            'nama_bidang' => $request->nama_bidang,
            'kepala_bidang_id' => $newKepalaBidangId,
            'is_active' => $request->is_active,
        ]);

        // Sinkronisasi role jika kepala bidang berubah
        if ($oldKepalaBidangId != $newKepalaBidangId) {
            $this->syncKepalaBidangRole($oldKepalaBidangId, $newKepalaBidangId);
        }

        return redirect()->route('admin.bidang.index')->with('success', 'Bidang "' . $request->nama_bidang . '" berhasil diperbarui.');
    }

    /**
     * Sinkronisasi role 'Admin Bidang' saat kepala bidang berubah.
     * - Kepala bidang lama: role diubah ke 'Pegawai' (jika tidak jadi kepala bidang di bidang lain)
     * - Kepala bidang baru: role diubah ke 'Admin Bidang'
     */
    private function syncKepalaBidangRole($oldPegawaiId, $newPegawaiId)
    {
        // Cabut role Admin Bidang dari kepala bidang lama
        if ($oldPegawaiId) {
            $oldPegawai = Pegawai::find($oldPegawaiId);
            if ($oldPegawai && $oldPegawai->user_id) {
                $oldUser = User::find($oldPegawai->user_id);
                if ($oldUser) {
                    // Cek apakah user ini masih jadi kepala bidang di bidang lain
                    $masihKepalaBidangLain = Bidang::where('kepala_bidang_id', $oldPegawaiId)
                        ->exists();

                    if (!$masihKepalaBidangLain && $oldUser->hasRole('Admin Bidang')) {
                        $oldUser->syncRoles(['Pegawai']);
                    }
                }
            }
        }

        // Berikan role Admin Bidang ke kepala bidang baru
        if ($newPegawaiId) {
            $newPegawai = Pegawai::find($newPegawaiId);
            if ($newPegawai && $newPegawai->user_id) {
                $newUser = User::find($newPegawai->user_id);
                if ($newUser && !$newUser->hasAnyRole(['Super Admin', 'Kepala BKPSDM'])) {
                    $newUser->syncRoles(['Admin Bidang']);
                }
            }
        }
    }

    /**
     * API: Get staff data for a bidang (AJAX).
     */
    public function getStaffData(Bidang $bidang)
    {
        $staffIds = User::where('bidang_id', $bidang->id)
            ->whereDoesntHave('roles', function ($q) {
                $q->whereIn('name', ['Super Admin', 'Kepala BKPSDM', 'Resepsionis']);
            })
            ->pluck('id');

        return response()->json(['staff_ids' => $staffIds]);
    }

    /**
     * Admin: Update staff members of a bidang.
     */
    public function updateStaff(Request $request, Bidang $bidang)
    {
        $request->validate([
            'staff_ids' => 'nullable|array',
            'staff_ids.*' => 'exists:users,id',
        ]);

        $newStaffIds = $request->staff_ids ?? [];

        // Validasi: cek apakah ada user yang sudah di bidang lain
        $conflicts = User::whereIn('id', $newStaffIds)
            ->where('bidang_id', '!=', $bidang->id)
            ->whereNotNull('bidang_id')
            ->with('bidang')
            ->get();

        if ($conflicts->isNotEmpty()) {
            $names = $conflicts->map(fn($u) => $u->name . ' (sudah di ' . ($u->bidang->nama_bidang ?? 'bidang lain') . ')')->join(', ');
            return redirect()->route('admin.bidang.index')
                ->with('error', 'Gagal: ' . $names . '. Pindahkan dulu dari bidang lama sebelum menambahkan.');
        }

        // Hapus user lama dari bidang ini (yang tidak ada di list baru)
        User::where('bidang_id', $bidang->id)
            ->whereDoesntHave('roles', function ($q) {
                $q->whereIn('name', ['Super Admin', 'Kepala BKPSDM', 'Resepsionis']);
            })
            ->whereNotIn('id', $newStaffIds)
            ->update(['bidang_id' => null]);

        // Sinkronisasi pegawai: hapus dari bidang lama
        $oldUserIds = User::where('bidang_id', $bidang->id)
            ->whereDoesntHave('roles', function ($q) {
                $q->whereIn('name', ['Super Admin', 'Kepala BKPSDM', 'Resepsionis']);
            })
            ->pluck('id');

        Pegawai::whereIn('user_id', User::where('bidang_id', $bidang->id)
            ->whereDoesntHave('roles', function ($q) {
                $q->whereIn('name', ['Super Admin', 'Kepala BKPSDM', 'Resepsionis']);
            })
            ->whereNotIn('id', $newStaffIds)
            ->pluck('id'))
            ->update(['bidang_id' => null]);

        // Set user baru ke bidang ini
        if (!empty($newStaffIds)) {
            User::whereIn('id', $newStaffIds)->update(['bidang_id' => $bidang->id]);

            // Sinkronisasi pegawai
            foreach ($newStaffIds as $userId) {
                Pegawai::where('user_id', $userId)->update(['bidang_id' => $bidang->id]);
            }
        }

        return redirect()->route('admin.bidang.index')
            ->with('success', 'Anggota staff bidang "' . $bidang->nama_bidang . '" berhasil diperbarui.');
    }

    /**
     * Admin: Toggle active status.
     */
    public function toggle(Bidang $bidang)
    {
        $bidang->update(['is_active' => !$bidang->is_active]);

        $status = $bidang->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('admin.bidang.index')->with('success', 'Bidang "' . $bidang->nama_bidang . '" berhasil ' . $status . '.');
    }

    /**
     * Admin: Delete a bidang.
     */
    public function destroy(Bidang $bidang)
    {
        $nama = $bidang->nama_bidang;

        // Cabut role Admin Bidang dari kepala bidang yang akan dihapus
        if ($bidang->kepala_bidang_id) {
            $this->syncKepalaBidangRole($bidang->kepala_bidang_id, null);
        }

        // Lepas relasi pegawai (set bidang_id = null)
        Pegawai::where('bidang_id', $bidang->id)->update(['bidang_id' => null]);

        $bidang->delete();

        return redirect()->route('admin.bidang.index')->with('success', 'Bidang "' . $nama . '" berhasil dihapus.');
    }
}
