<?php

namespace App\Http\Controllers;

use App\Models\AsnUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AsnUserController extends Controller
{
    /**
     * Tampilkan daftar akun ASN Layanan Online.
     */
    public function index(Request $request)
    {
        $query = AsnUser::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('instansi_opd', 'like', "%{$search}%");
            });
        }

        $asnUsers = $query->latest()->paginate(15);

        return view('asn_users.index', compact('asnUsers'));
    }

    /**
     * Tampilkan form pembuatan akun ASN baru.
     */
    public function create()
    {
        return view('asn_users.create');
    }

    /**
     * Simpan akun ASN baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:50|unique:asn_users,nip',
            'nama' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'no_hp' => 'nullable|string|max:20',
            'wa_id' => 'nullable|string|max:255',
            'instansi_opd' => 'nullable|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);

        AsnUser::create([
            'nip' => trim($validated['nip']),
            'nama' => $validated['nama'],
            'email' => $validated['email'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'wa_id' => $validated['wa_id'] ?? null,
            'instansi_opd' => $validated['instansi_opd'] ?? 'Instansi Government',
            'jabatan' => $validated['jabatan'] ?? null,
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        return redirect()->route('asn-users.index')->with('success', 'Akun ASN Layanan Online berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit akun ASN.
     */
    public function edit(AsnUser $asnUser)
    {
        return view('asn_users.edit', compact('asnUser'));
    }

    /**
     * Update akun ASN di database.
     */
    public function update(Request $request, AsnUser $asnUser)
    {
        $validated = $request->validate([
            'nip' => ['required', 'string', 'max:50', Rule::unique('asn_users')->ignore($asnUser->id)],
            'nama' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'no_hp' => 'nullable|string|max:20',
            'wa_id' => 'nullable|string|max:255',
            'instansi_opd' => 'nullable|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
            'is_active' => 'boolean',
        ]);

        $updateData = [
            'nip' => trim($validated['nip']),
            'nama' => $validated['nama'],
            'email' => $validated['email'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'wa_id' => $validated['wa_id'] ?? null,
            'instansi_opd' => $validated['instansi_opd'] ?? 'Instansi Government',
            'jabatan' => $validated['jabatan'] ?? null,
            'is_active' => $request->has('is_active') ? $validated['is_active'] : true,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $asnUser->update($updateData);

        return redirect()->route('asn-users.index')->with('success', 'Data Akun ASN Layanan Online berhasil diperbarui.');
    }

    /**
     * Hapus akun ASN.
     */
    public function destroy(AsnUser $asnUser)
    {
        $asnUser->delete();

        return redirect()->route('asn-users.index')->with('success', 'Akun ASN Layanan Online berhasil dihapus.');
    }
}
