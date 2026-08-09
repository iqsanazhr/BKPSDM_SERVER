<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterAsn;

class MasterAsnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $asns = [
            [
                'nip' => '198501012010011001',
                'nama' => 'Budi Santoso, S.Kom',
                'instansi_opd' => 'Dinas Komunikasi dan Informatika',
                'no_hp' => '081234567890',
            ],
            [
                'nip' => '199002022015032002',
                'nama' => 'Siti Aminah, S.E.',
                'instansi_opd' => 'Badan Pengelolaan Pendapatan Daerah',
                'no_hp' => '081298765432',
            ],
            [
                'nip' => '198203032005011003',
                'nama' => 'Agus Pratama, M.Si',
                'instansi_opd' => 'Dinas Pekerjaan Umum dan Penataan Ruang',
                'no_hp' => '082112345678',
            ],
            [
                'nip' => '198804042012122004',
                'nama' => 'Rina Wijayanti, S.Pd',
                'instansi_opd' => 'Dinas Pendidikan Kepemudaan dan Olahraga',
                'no_hp' => '085223344556',
            ],
            [
                'nip' => '199505052020121005',
                'nama' => 'Fajar Nugroho, S.T.',
                'instansi_opd' => 'Dinas Perumahan dan Kawasan Permukiman',
                'no_hp' => '087711223344',
            ],
        ];

        foreach ($asns as $asn) {
            MasterAsn::create($asn);
        }
    }
}
