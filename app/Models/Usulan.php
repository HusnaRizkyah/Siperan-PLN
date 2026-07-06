<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usulan extends Model
{
    use HasFactory;

    const STATUS_VERIFIKASI_ULP = 'Verifikasi ULP';
    const STATUS_DIKEMBALIKAN_ULP = 'Dikembalikan ULP';
    const STATUS_PROSES_PERENCANAAN = 'Proses Perencanaan';
    const STATUS_SELESAI = 'Pekerjaan Selesai';

    protected $guarded = [];

    protected $casts = [
        'volume_usulan' => 'array',
        'pemasaran_details' => 'array',
        'koordinat_lokasi' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
        public function getManfaatLabelAttribute()
    {
        return match ((int) $this->manfaat_usulan) {
            5 => 'Sangat Bermanfaat',
            4 => 'Bermanfaat',
            3 => 'Cukup Bermanfaat',
            2 => 'Kurang Bermanfaat',
            1 => 'Tidak Bermanfaat',
            default => '-',
        };
    }

    public function getProgramPemerintahLabelAttribute()
    {
        return match ((int) $this->program_pemerintah) {
            5 => 'Program Nasional',
            4 => 'Program Provinsi',
            3 => 'Program Kabupaten',
            2 => 'Program Pendukung',
            1 => 'Tidak Termasuk Program',
            default => '-',
        };
    }
}