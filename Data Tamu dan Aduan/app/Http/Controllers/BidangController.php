<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bidang;
use App\Models\Pegawai;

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

        return view('admin.bidang.index', compact('bidangs', 'pegawais', 'totalPegawai'));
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

        Bidang::create([
            'nama_bidang' => $request->nama_bidang,
            'kepala_bidang_id' => $request->kepala_bidang_id,
            'is_active' => true,
        ]);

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

        $bidang->update([
            'nama_bidang' => $request->nama_bidang,
            'kepala_bidang_id' => $request->kepala_bidang_id,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.bidang.index')->with('success', 'Bidang "' . $request->nama_bidang . '" berhasil diperbarui.');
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

        // Lepas relasi pegawai (set bidang_id = null)
        Pegawai::where('bidang_id', $bidang->id)->update(['bidang_id' => null]);

        $bidang->delete();

        return redirect()->route('admin.bidang.index')->with('success', 'Bidang "' . $nama . '" berhasil dihapus.');
    }
}
