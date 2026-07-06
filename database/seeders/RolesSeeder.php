<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'Input Usulan',
            'Monitoring Usulan ULP Sendiri',
            'Monitoring Usulan Seluruh ULP',
            'Menverifikasi, Melanjutkan Usulan Bidang Jaringan ke Bid Perencanaan',
            'Melanjutkan Usulan Bid NPS ke Bid Perencanaan',
            'Memproses Usulan dari Bidang Terkait',
            'Superadmin'
        ];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }
    }
}