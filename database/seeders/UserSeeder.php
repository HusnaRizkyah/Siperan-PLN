<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Unit;
use App\Models\Jabatan;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Memulai User Seeder...');

        $usersToCreate = [
            
            [ // 1
                'nama' => 'HAMDATUL ROVIKOH',
                'nip' => '76040028',
                'unit' => 'UP3',       
                'jabatan' => 'Manager UP3',          
                'role' => ['Monitoring Usulan Seluruh ULP'],      
            ],
            [ // 2
                'nama' => 'AKBAR MANADONA',
                'nip' => '8612269ZY',
                'unit' => 'UP3 Bidang Jaringan',
                'jabatan' => 'Asman Jaringan',
                'role' => ['Monitoring Usulan Seluruh ULP','Melanjutkan Usulan Bid Jaringan Ke Bid Perencanaan'],
            ],
            [ // 3
                'nama' => 'ABU BAKAR',
                'nip' => '8508006B',
                'unit' => 'UP3 Bidang Jaringan',
                'jabatan' => 'Pemeliharaan',
                'role' => ['Monitoring Usulan Seluruh ULP', 'Melanjutkan Usulan Bid Jaringan Ke Bid Perencanaan'],
            ],
            [ // 4
                'nama' => 'DEDI ISKANDAR',
                'nip' => '8407013B',
                'unit' => 'UP3 Bidang Jaringan',
                'jabatan' => 'Operasi',
                'role' => ['Monitoring Usulan Seluruh ULP', 'Melanjutkan Usulan Bid Jaringan Ke Bid Perencanaan'],
            ],
            [ // 5
                'nama' => 'RAHMI HADIA PUTRI',
                'nip' => '9115137ZY',
                'unit' => 'UP3 Bidang NPS',
                'jabatan' => 'Asman Niaga dan Pemasaran',
                'role' => ['Monitoring Usulan Seluruh ULP', 'Melanjutkan Usulan Bid NPS ke Bid Perencanaan'],
            ],
            [ // 6
                'nama' => 'WISMOYO HARIS MUNANDAR',
                'nip' => '9416340ZY',
                'unit' => 'UP3 Bidang NPS',
                'jabatan' => 'Pemasaran',
                'role' => ['Monitoring Usulan Seluruh ULP', 'Melanjutkan Usulan Bid NPS ke Bid Perencanaan'],
            ],
            [ // 7
                'nama' => 'KHARISMA ANGKASA RAYA',
                'nip' => '12345',
                'unit' => 'UP3 Bidang Perencanaan',
                'jabatan' => 'Asman Perencanaan',
                'role' => ['Monitoring Usulan Seluruh ULP'],
            ],
            [ // 8
                'nama' => 'SENO PRASETYO',
                'nip' => '8407009B',
                'unit' => 'UP3 Bidang Perencanaan',
                'jabatan' => 'Perencanaan Sistem',
                'role' => ['Input Usulan', 'Monitoring Usulan Seluruh ULP', 'Memproses Usulan dan Bidang Terkait'],
            ],
            [ // 9
                'nama' => 'JAKA SAILENDRA',
                'nip' => '9312016BY',
                'unit' => 'UP3 Bidang Perencanaan',
                'jabatan' => 'Mapping',
                'role' => ['Input Usulan', 'Monitoring Usulan Seluruh ULP'],
            ],
            [ // 10
                'nama' => 'MUSTOFA',
                'nip' => '8404027B',
                'unit' => 'UP3 Bidang TE',
                'jabatan' => 'Asman Transaksi Energi',
                'role' => ['Monitoring Usulan Seluruh ULP'],
            ],
            [ // 11
                'nama' => 'ABDUL ROHMAN',
                'nip' => '93161036ZY',
                'unit' => 'UP3 Bidang TE',
                'jabatan' => 'Transaksi Energi',
                'role' => ['Monitoring Usulan Seluruh ULP'],
            ],
            [ // 12
                'nama' => 'NORMAN FATHONI',
                'nip' => '8206019B',
                'unit' => 'UP3 Bidang K3',
                'jabatan' => 'K3L dan Kam',
                'role' => ['Monitoring Usulan Seluruh ULP'],
            ],
            [ // 13
                'nama' => 'M REZA MARTADINATA', 
                'nip' => '9009035B',
                'unit' => 'ULP Indralaya',
                'jabatan' => 'MULP',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
            [ // 14
                'nama' => 'DODI SETIAWAN',
                'nip' => '9112001BY',
                'unit' => 'ULP Indralaya',
                'jabatan' => 'PUT',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
            [ // 15
                'nama' => 'FERDY IRAWAN',
                'nip' => '9116894ZY',
                'unit' => 'ULP Kayu Agung',
                'jabatan' => 'K3L dan Kam',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
            [ // 16
                'nama' => 'ABID KAUSAR',
                'nip' => '8508030B',
                'unit' => 'ULP Indralaya',
                'jabatan' => 'Teknik',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
            [ // 17
                'nama' => 'ICHSAN RAHMADI',
                'nip' => '9115161ZY',
                'unit' => 'ULP Prabumulih',
                'jabatan' => 'MULP',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
            [ // 18
                'nama' => 'WAHYUDI', //MUHAMMAD WAHYUDI
                'nip' => '9313008BY',
                'unit' => 'ULP Prabumulih',
                'jabatan' => 'Teknik',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
            [ // 19
                'nama' => 'SEPTIAN MANJAYA', 
                'nip' => '9212008BY',
                'unit' => 'ULP Prabumulih',
                'jabatan' => 'K3L dan Kam',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
            [ // 20
                'nama' => 'ODY WIDODO',
                'nip' => '9314412ZY',
                'unit' => 'ULP Kayu Agung',
                'jabatan' => 'Teknik',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
            [ // 21
                'nama' => 'YUDISTIRA',
                'nip' => '9213002BY',
                'unit' => 'ULP Tugu Mulyo',
                'jabatan' => 'K3L dan Kam',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
            [ // 22
                'nama' => 'WAHYUDIN MS', // MUHAMMAD WAHYUDIN MS
                'nip' => '9718006SEY',
                'unit' => 'ULP Tugu Mulyo',
                'jabatan' => 'K3L dan Kam',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
            [ // 23
                'nama' => 'CANDRA',
                'nip' => '9212021BY',
                'unit' => 'ULP Indralaya',
                'jabatan' => 'Teknik',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
            [ // 24
                'nama' => 'NUR SHIDIQ BUDI BOWO NUGROHO',
                'nip' => '8813381ZY',
                'unit' => 'ULP Tugu Mulyo',
                'jabatan' => 'MULP',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
            [ // 25
                'nama' => 'RUBIANSAH',
                'nip' => '78040224B',
                'unit' => 'ULP Kayu Agung',
                'jabatan' => 'MULP',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
            [ // 26
                'nama' => 'M SEPTIAN MANJAYA',
                'nip' => '9212008BY',
                'unit' => 'ULP Prabumulih',
                'jabatan' => 'K3L dan Kam',
                'role' => ['Input Usulan', 'Monitoring Usulan ULP Sendiri'],
            ],
        ];

        foreach ($usersToCreate as $userData) {
            $unit = Unit::where('nama_unit', $userData['unit'])->first();
            $jabatan = Jabatan::where('nama_jabatan', $userData['jabatan'])->first();
            $roles = Role::whereIn('name', $userData['role'])->get();

            if (!$unit) {
                $this->command->error("Unit '{$userData['unit']}' tidak ditemukan untuk user '{$userData['nama']}'. Skipping.");
                continue;
            }
            if (!$jabatan) {
                $this->command->error("Jabatan '{$userData['jabatan']}' tidak ditemukan untuk user '{$userData['nama']}'. Skipping.");
                continue;
            }
            if ($roles->count() != count($userData['role'])) {
                $this->command->error("Satu atau lebih role tidak ditemukan untuk user '{$userData['nama']}'. Skipping.");
                continue;
            }

            $passwordDefault = Str::lower(explode(' ', $userData['nama'])[0]) . '123';

            $user = User::updateOrCreate(
                ['nip' => $userData['nip']],
                [
                    'nama' => $userData['nama'],
                    'unit_id' => $unit->id,
                    'jabatan_id' => $jabatan->id,
                    'password' => Hash::make($passwordDefault),
                ]
            );

            $user->syncRoles($roles->pluck('name'));

            $this->command->info("User '{$user->nama}' (NIP: {$user->nip}) berhasil dibuat/diperbarui dengan password default: '{$passwordDefault}'");
        }

        $this->command->info('User Seeder selesai.');
    }
}
