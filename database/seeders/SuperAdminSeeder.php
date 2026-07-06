<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Unit;
use App\Models\Jabatan;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::firstOrCreate(['name' => 'Superadmin']);

        $adminUnit = Unit::updateOrCreate(
            ['nama_unit' => 'IT'],
            ['is_for_admin' => true]
        );

        $adminJabatan = Jabatan::updateOrCreate(
            ['nama_jabatan' => 'Administrator'],
            ['is_for_admin' => true]
        );

        $passwordAdmin = 'Akari093';

        $adminUser = User::firstOrCreate(
            ['nip' => '006214083'],
            [
                'nama' => 'Akari Admin',
                'unit_id' => $adminUnit->id,
                'jabatan_id' => $adminJabatan->id,
                'password' => Hash::make($passwordAdmin),
            ]
        );

        $adminUser->assignRole($superAdminRole);
    }
}