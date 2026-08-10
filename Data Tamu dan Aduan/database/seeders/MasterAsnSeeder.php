<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterAsn;
use Illuminate\Support\Facades\Hash;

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
                'password' => Hash::make('password123'),
            ],
            [
                'nip' => '199002022015032002',
                'nama' => 'Siti Aminah, S.E.',
                'instansi_opd' => 'Badan Pengelolaan Pendapatan Daerah',
                'no_hp' => '081298765432',
                'password' => Hash::make('password123'),
            ],
            [
                'nip' => '198203032005011003',
                'nama' => 'Agus Pratama, M.Si',
                'instansi_opd' => 'Dinas Pekerjaan Umum dan Penataan Ruang',
                'no_hp' => '082112345678',
                'password' => Hash::make('password123'),
            ],
            [
                'nip' => '198804042012122004',
                'nama' => 'Rina Wijayanti, S.Pd',
                'instansi_opd' => 'Dinas Pendidikan Kepemudaan dan Olahraga',
                'no_hp' => '085223344556',
                'password' => Hash::make('password123'),
            ],
            [
                'nip' => '199505052020121005',
                'nama' => 'Fajar Nugroho, S.T.',
                'instansi_opd' => 'Dinas Perumahan dan Kawasan Permukiman',
                'no_hp' => '087711223344',
                'password' => Hash::make('password123'),
            ],
            [
                'nip' => '199005122019031002',
                'nama' => 'Budi Santoso, S.STP',
                'instansi_opd' => 'Dinas Pendidikan dan Kebudayaan',
                'no_hp' => '081234567891',
                'password' => Hash::make('password123'),
            ],
            [
                'nip' => '198508202010012005',
                'nama' => 'Dr. Ratna Sari, M.Si',
                'instansi_opd' => 'Dinas Kesehatan Kabupaten Banjarnegara',
                'no_hp' => '081234567892',
                'password' => Hash::make('password123'),
            ],
            [
                'nip' => '199203152020122008',
                'nama' => 'Siti Rahmawati, S.Pd',
                'instansi_opd' => 'Kecamatan Batur',
                'no_hp' => '081234567893',
                'password' => Hash::make('password123'),
            ],
            [
                'nip' => '198811102014021003',
                'nama' => 'Hendra Setiawan, ST',
                'instansi_opd' => 'Dinas Pekerjaan Umum dan Penataan Ruang',
                'no_hp' => '081234567894',
                'password' => Hash::make('password123'),
            ],
            [
                'nip' => '199507042022031001',
                'nama' => 'Eko Prasetyo, A.Md',
                'instansi_opd' => 'Badan Pengelolaan Keuangan dan Aset Daerah',
                'no_hp' => '081234567895',
                'password' => Hash::make('password123'),
            ]
        ];

        foreach ($asns as $asn) {
            \App\Models\MasterAsn::firstOrCreate(['nip' => $asn['nip']], $asn);

            \App\Models\AsnUser::firstOrCreate(
                ['nip' => $asn['nip']],
                [
                    'nip' => $asn['nip'],
                    'nama' => $asn['nama'],
                    'email' => strtolower(str_replace([' ', ',', '.'], '', $asn['nama'])) . '@gmail.com',
                    'no_hp' => $asn['no_hp'],
                    'instansi_opd' => $asn['instansi_opd'],
                    'jabatan' => 'Fungsional / Staf',
                    'password' => $asn['password'],
                    'is_active' => true,
                ]
            );
        }
    }
}
