<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Services\ThemeService;

class LogoController extends Controller
{
    public function index()
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Akses ditolak. Halaman ini khusus Super Admin.');
        }

        $logoPath = public_path('logo.png');
        $backupPath = public_path('logo_default_backup.png');

        // Pastikan backup bawaan ada saat pertama kali halaman diakses
        if (File::exists($logoPath) && !File::exists($backupPath)) {
            File::copy($logoPath, $backupPath);
        }

        $logoInfo = [
            'exists' => File::exists($logoPath),
            'size' => File::exists($logoPath) ? round(File::size($logoPath) / 1024, 2) . ' KB' : '0 KB',
            'last_modified' => File::exists($logoPath) ? date('d M Y H:i:s', File::lastModified($logoPath)) : '-',
            'has_backup' => File::exists($backupPath),
        ];

        $themePresets = ThemeService::getPresets();
        $currentTheme = ThemeService::getThemeConfig();

        return view('admin.logo.index', compact('logoInfo', 'themePresets', 'currentTheme'));
    }

    public function update(Request $request)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Akses ditolak. Halaman ini khusus Super Admin.');
        }

        $request->validate([
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
            'theme_color' => 'nullable|string',
            'custom_hex' => 'nullable|string|regex:/^#[a-fA-F0-9]{6}$/',
        ], [
            'logo.image' => 'File yang diunggah harus berupa gambar.',
            'logo.mimes' => 'Format logo harus PNG, JPG, JPEG, WEBP, atau SVG.',
            'logo.max' => 'Ukuran file logo maksimal 2 MB.',
            'custom_hex.regex' => 'Format warna custom hex harus valid (contoh: #4F46E5).',
        ]);

        $updatedItems = [];

        // Update logo jika diunggah
        if ($request->hasFile('logo')) {
            $logoPath = public_path('logo.png');
            $backupPath = public_path('logo_default_backup.png');

            if (File::exists($logoPath) && !File::exists($backupPath)) {
                File::copy($logoPath, $backupPath);
            }

            $file = $request->file('logo');
            $file->move(public_path(), 'logo.png');
            $updatedItems[] = 'Logo Aplikasi';
        }

        // Update tema warna jika diisi
        if ($request->filled('theme_color')) {
            ThemeService::saveTheme($request->input('theme_color'), $request->input('custom_hex'));
            $updatedItems[] = 'Tema Warna Aplikasi';
        }

        $msg = !empty($updatedItems) 
            ? implode(' & ', $updatedItems) . ' berhasil diperbarui!'
            : 'Pengaturan berhasil disimpan!';

        return redirect()->route('admin.logo.index')->with('success', $msg);
    }

    public function reset(Request $request)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Akses ditolak. Halaman ini khusus Super Admin.');
        }

        $target = $request->input('target', 'all');

        if (in_array($target, ['logo', 'all'])) {
            $logoPath = public_path('logo.png');
            $backupPath = public_path('logo_default_backup.png');

            if (File::exists($backupPath)) {
                File::copy($backupPath, $logoPath);
            }
        }

        if (in_array($target, ['theme', 'all'])) {
            ThemeService::resetTheme();
        }

        return redirect()->route('admin.logo.index')->with('success', 'Pengaturan berhasil dikembalikan ke default bawaan.');
    }
}
