<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unit;
use App\Models\Jabatan;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $units = ['UP3', 'UP3 Bidang Jaringan', 'UP3 Bidang NPS', 'UP3 Bidang Perencanaan', 'UP3 Bidang TE', 'UP3 Bidang K3', 'ULP Indralaya', 'ULP Kayu Agung', 'ULP Prabumulih', 'ULP Tugu Mulyo'];
        foreach ($units as $unit) {
            Unit::firstOrCreate(['nama_unit' => $unit]);
        }

        $jabatans = ['Manager UP3', 'Asman Jaringan', 'Pemeliharaan', 'Operasi', 'Asman Niaga dan Pemasaran', 'Pemasaran', 'Asman Perencanaan', 'Perencanaan Sistem', 'Mapping','Asman Transaksi Energi', 'Transaksi Energi', 'K3L dan Kam', 'MULP', 'Teknik', 'PUT'];
        foreach ($jabatans as $jabatan) {
            Jabatan::firstOrCreate(['nama_jabatan' => $jabatan]);
        }
    }
}