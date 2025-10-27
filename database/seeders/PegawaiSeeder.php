<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pegawai;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data_kesehatan = [
            [
                'nik' => '3201234567890123',
                'nama' => 'Dr. Ahmad Wijaya, S.T., M.T.',
                'riwayat_penyakit' => 'Penyakit Jantung',
                'vaksinasi_ke' => '1',
                'hasil_pemeriksaan' => 'Normal',
                'jenis_kelamin' => 'L'
            ],
            [
                'nik' => '3201234567890124',
                'nama' => 'Ir. Siti Nurhaliza, M.Eng.',
                'riwayat_penyakit' => 'Penyakit Diabetes',
                'vaksinasi_ke' => '2',
                'hasil_pemeriksaan' => 'Normal',
                'jenis_kelamin' => 'P'
            ],
            [
                'nik' => '3201234567890125',
                'nama' => 'Budi Santoso, S.T.',
                'riwayat_penyakit' => 'Penyakit Liver',
                'vaksinasi_ke' => '3',
                'hasil_pemeriksaan' => 'Normal',
                'jenis_kelamin' => 'L'
            ],
            [
                'nik' => '3201234567890126',
                'nama' => 'Maya Sari, S.T., M.Sc.',
                'riwayat_penyakit' => 'Penyakit Paru',
                'vaksinasi_ke' => '4',
                'hasil_pemeriksaan' => 'Normal',
                'jenis_kelamin' => 'P'
            ],
            [
                'nik' => '3201234567890127',
                'nama' => 'Rizki Pratama, S.T.',
                'jabatan' => 'Kepala Bidang Air Minum',
                'vaksinasi_ke' => '5',
                'hasil_pemeriksaan' => 'Normal',
                'jenis_kelamin' => 'L'
            ]
        ];

        // foreach ($data_kesehatan as $data) {
        //     DataKesehatan::create($data);
        // }
    }
}
