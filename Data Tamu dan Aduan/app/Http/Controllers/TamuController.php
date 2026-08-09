<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Tamu;
use App\Models\AppSetting;

class TamuController extends Controller
{
    public function index(Request $request)
    {
        $query = Tamu::query();
        
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('instansi_opd', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
        }
        
        $tamus = $query->latest()->paginate(10);
        $saveTamuAsn = AppSetting::getValue('save_tamu_asn', '1') === '1';
        $saveTamuUmum = AppSetting::getValue('save_tamu_umum', '1') === '1';

        return view('tamu.index', compact('tamus', 'saveTamuAsn', 'saveTamuUmum'));
    }

    public function create()
    {
        if (!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Resepsionis')) {
            abort(403, 'Anda tidak memiliki hak akses untuk menambah data tamu.');
        }

        return view('tamu.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Resepsionis')) {
            abort(403, 'Anda tidak memiliki hak akses untuk menambah data tamu.');
        }
        $request->validate([
            'jenis_tamu' => 'required|in:asn,umum',
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'instansi_opd' => 'nullable|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $data = $request->only(['nama', 'nip', 'instansi_opd', 'no_hp', 'alamat']);
        if ($request->jenis_tamu === 'umum') {
            $data['nip'] = null;
        }

        Tamu::create($data);

        return redirect()->route('tamu.index')->with('success', 'Data tamu berhasil disimpan.');
    }

    public function edit(Tamu $tamu)
    {
        if (!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Resepsionis')) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah data tamu.');
        }

        return view('tamu.edit', compact('tamu'));
    }

    public function update(Request $request, Tamu $tamu)
    {
        if (!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Resepsionis')) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah data tamu.');
        }
        $request->validate([
            'jenis_tamu' => 'required|in:asn,umum',
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'instansi_opd' => 'nullable|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $data = $request->only(['nama', 'nip', 'instansi_opd', 'no_hp', 'alamat']);
        if ($request->jenis_tamu === 'umum') {
            $data['nip'] = null;
        }

        $tamu->update($data);

        return redirect()->route('tamu.index')->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy(Tamu $tamu)
    {
        if (!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Resepsionis')) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus data tamu.');
        }
        $tamu->delete();
        return redirect()->route('tamu.index')->with('success', 'Data tamu berhasil dihapus.');
    }

    // Ajax search endpoint
    public function search(Request $request)
    {
        $term = $request->get('q');
        $tamus = Tamu::where('nama', 'like', "%{$term}%")
            ->orWhere('nip', 'like', "%{$term}%")
            ->orWhere('no_hp', 'like', "%{$term}%")
            ->limit(10)
            ->get(['id', 'nama', 'nip', 'instansi_opd', 'no_hp', 'alamat']);

        return response()->json($tamus);
    }

    public function toggleSaveSettings(Request $request)
    {
        if (!auth()->user()->hasAnyRole(['Super Admin', 'Admin', 'Resepsionis'])) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        if ($request->has('save_tamu_asn')) {
            $val = $request->input('save_tamu_asn') === '1' ? '1' : '0';
            AppSetting::setValue('save_tamu_asn', $val);
        }

        if ($request->has('save_tamu_umum')) {
            $val = $request->input('save_tamu_umum') === '1' ? '1' : '0';
            AppSetting::setValue('save_tamu_umum', $val);
        }

        return redirect()->back()->with('success', 'Pengaturan simpan master data tamu berhasil diperbarui.');
    }
}
