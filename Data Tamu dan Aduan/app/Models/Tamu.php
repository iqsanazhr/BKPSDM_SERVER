<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $guarded = [];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class);
    }

    /**
     * Resolve or Create Tamu for Visit based on Admin Save Settings (save_tamu_asn, save_tamu_umum)
     */
    public static function resolveGuestForVisit(array $data, string $jenisTamu = 'umum')
    {
        // 1. If tamu_id is provided directly
        if (!empty($data['tamu_id'])) {
            $existing = static::find($data['tamu_id']);
            if ($existing) {
                $isUpdated = false;
                if (!empty($data['instansi_opd']) && $existing->instansi_opd !== $data['instansi_opd']) {
                    $existing->instansi_opd = $data['instansi_opd'];
                    $isUpdated = true;
                }
                if (!empty($data['no_hp']) && $existing->no_hp !== $data['no_hp']) {
                    $existing->no_hp = $data['no_hp'];
                    $isUpdated = true;
                }
                if ($isUpdated) {
                    $existing->save();
                }
                return $existing;
            }
        }

        $isAsn = ($jenisTamu === 'asn' || !empty($data['nip']));

        if ($isAsn) {
            // Check if existing ASN Tamu with same NIP already exists
            if (!empty($data['nip'])) {
                $existing = static::where('nip', $data['nip'])->first();
                if ($existing) {
                    return $existing;
                }
            }

            // Check setting save_tamu_asn
            $shouldSave = AppSetting::getValue('save_tamu_asn', '1') === '1';

            if ($shouldSave) {
                return static::create([
                    'nama' => $data['nama'] ?? 'ASN',
                    'nip' => $data['nip'] ?? null,
                    'instansi_opd' => $data['instansi_opd'] ?? 'ASN Pemkab Banjarnegara',
                    'no_hp' => $data['no_hp'] ?? '-',
                    'alamat' => '-',
                ]);
            } else {
                // Return fallback Tamu ASN
                return static::firstOrCreate(
                    ['nip' => '000000000000000000'],
                    [
                        'nama' => 'Tamu ASN (Non-Master)',
                        'instansi_opd' => 'ASN Pemkab Banjarnegara',
                        'no_hp' => '08000000000',
                        'alamat' => '-',
                    ]
                );
            }
        } else {
            // Check if existing Tamu Umum with same phone number already exists
            if (!empty($data['no_hp']) && $data['no_hp'] !== '-') {
                $existing = static::where('no_hp', $data['no_hp'])->first();
                if ($existing) {
                    return $existing;
                }
            }

            // Check setting save_tamu_umum
            $shouldSave = AppSetting::getValue('save_tamu_umum', '1') === '1';

            if ($shouldSave) {
                return static::create([
                    'nama' => $data['nama'] ?? 'Tamu Umum',
                    'nip' => null,
                    'instansi_opd' => $data['instansi_opd'] ?? 'Masyarakat Umum',
                    'no_hp' => $data['no_hp'] ?? '-',
                    'alamat' => '-',
                ]);
            } else {
                // Return fallback Tamu Umum
                return static::firstOrCreate(
                    ['nama' => 'Tamu Umum (Non-Master)', 'instansi_opd' => 'Masyarakat Umum'],
                    [
                        'nip' => null,
                        'no_hp' => '08000000000',
                        'alamat' => '-',
                    ]
                );
            }
        }
    }
}
