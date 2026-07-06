<?php

namespace App\Exports;

use App\Models\Usulan;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsulansExport implements FromCollection, WithHeadings, WithMapping
{
    protected $usulans;

    public function __construct($usulans)
    {
        $this->usulans = $usulans;
    }

    public function collection()
    {
        return $this->usulans;
    }

    public function map($usulan): array
    {
        $volume = $usulan->volume_usulan;

        // TRAFO LIST
        $trafos = '';
        if (isset($volume['trafos']) && is_array($volume['trafos'])) {
            foreach ($volume['trafos'] as $t) {
                $trafos .= 'Gardu: '.($t['gardu'] ?? 0).' Set, ';
                $trafos .= 'Jumlah: '.($t['jumlah'] ?? 0).' Unit, ';
                $trafos .= 'Kapasitas: '.($t['kapasitas'] ?? 0)." KVA; ";
            }
        }

        // KOORDINAT LIST
        $koordinat = '';
        if (isset($usulan->koordinat_lokasi) && is_array($usulan->koordinat_lokasi)) {
            foreach ($usulan->koordinat_lokasi as $pair) {
                $koordinat .= ($pair['awal'] ?? '').' - '.($pair['akhir'] ?? '').'; ';
            }
        }

        // HYPERLINK GENERATOR
        $makeLink = fn($path) =>
            $path ? '=HYPERLINK("'.Storage::url($path).'", "Lihat")' : '';

        return [
            $usulan->uid,
            $usulan->user->nama ?? 'N/A',
            $usulan->created_at->format('d F Y'),
            $usulan->ulp,
            $usulan->jenis_usulan,

            $usulan->jenis_usulan == 'Keandalan' ? $usulan->detail_jenis : '',
            $usulan->jenis_usulan == 'PPK' ? $usulan->detail_jenis : '',
            $usulan->jenis_usulan == 'Efisiensi' ? $usulan->detail_jenis : '',
            $usulan->jenis_usulan == 'Pemasaran' ? $usulan->pemasaran_sub_jenis : '',
            $usulan->jenis_usulan == 'Pemasaran' ? $usulan->pemasaran_nama : '',
            $usulan->jenis_usulan == 'Pemasaran' ? $usulan->pemasaran_daya_awal : '',
            $usulan->jenis_usulan == 'Pemasaran' ? $usulan->pemasaran_daya_akhir : '',
            $usulan->jenis_usulan == 'Pemasaran' ? $usulan->jumlah_pelanggan : '',

            $usulan->prioritas,
            $usulan->permohonan_nama,
            $usulan->permohonan_uraian,

            $usulan->lokasi_jalan.', '.$usulan->lokasi_desa.', '.$usulan->lokasi_kecamatan.', '.$usulan->lokasi_kabupaten_kota.', '.$usulan->lokasi_provinsi,
            $koordinat,

            // 6 kolom dokumentasi (masing-masing hyperlink)
            $makeLink($usulan->path_gambar_gis),
            $makeLink($usulan->path_gambar_sincal),
            $makeLink($usulan->path_gambar_visio),
            $makeLink($usulan->path_data_eam_maximo),
            $makeLink($usulan->path_surat_pendukung),
            $makeLink($usulan->path_dokumentasi),

            $volume['sutm_murni'] ?? 0,
            $volume['sutm_tanpa_tiang'] ?? 0,
            $volume['sktm'] ?? 0,
            $volume['mvtc'] ?? 0,
            $volume['sutr_murni'] ?? 0,
            $volume['sutr_tanpa_tiang'] ?? 0,
            $volume['tiang_tm'] ?? 0,
            $volume['tiang_tr'] ?? 0,
            $trafos,

            $volume['gh_dimensi_x'] ?? 0,
            $volume['gh_dimensi_y'] ?? 0,
            $volume['kubikel_incoming'] ?? 0,
            $volume['kubikel_outgoing'] ?? 0,
            $volume['kubikel_coupling'] ?? 0,
            $volume['kubikel_metering'] ?? 0,
            $volume['keypoint_recloser'] ?? 0,
            $volume['keypoint_pmcb'] ?? 0,
            $volume['keypoint_lbs_fi'] ?? 0,
            $volume['keypoint_lbs_three_ways'] ?? 0,
            $volume['keypoint_acos_tm'] ?? 0,
            $volume['keypoint_fiohl'] ?? 0,
            $volume['keypoint_mof'] ?? 0,
            $volume['keypoint_avr_unit'] ?? 0,
            $volume['keypoint_avr_kva'] ?? 0,
            $volume['keypoint_kapasitor_unit'] ?? 0,
            $volume['keypoint_kapasitor_kvar'] ?? 0,
            $volume['komponen_isolator_tumpu'] ?? 0,
            $volume['komponen_isolator_tarik'] ?? 0,
            $volume['komponen_phbtr_2_jurusan'] ?? 0,
            $volume['komponen_phbtr_4_jurusan'] ?? 0,
            $volume['komponen_acos_tr'] ?? 0,
            $volume['komponen_fco'] ?? 0,
            $volume['komponen_lighting_arrester'] ?? 0,
            $volume['komponen_gsw'] ?? 0,
            $volume['komponen_cld'] ?? 0,
            $volume['komponen_ground_rod'] ?? 0,
            $volume['komponen_conductor_cover'] ?? 0,
            $volume['komponen_cover_isolator'] ?? 0,
            $volume['komponen_cover_fco'] ?? 0,
            $volume['komponen_cover_bushing_trafo'] ?? 0,

            $usulan->hasil_inspeksi,
            $usulan->nama_penyulang,
            $usulan->gi,
            $usulan->td,
            $usulan->nama_gardu,
            $usulan->no_gardu,
            $usulan->tegangan_tr_volt,
            $usulan->tegangan_tr_kv,
            $usulan->status == 'Verifikasi ULP' ? 'Verifikasi UP3' : $usulan->status,
        ];
    }

    public function headings(): array
    {
        return [
            'UID',
            'Pengusul',
            'Tanggal Diajukan',
            'ULP',
            'Jenis Usulan',
            'Detail Keandalan',
            'Detail PPK',
            'Detail Efisiensi',
            'Detail Pemasaran',
            'Nama Pemohon',
            'Daya Awal',
            'Daya Akhir',
            'Jumlah Pelanggan',
            'Prioritas Atensi',
            'Nama Perusahaan/Pemohon Atensi',
            'Uraian Keluhan/Permohonan Atensi',
            'Lokasi',
            'Koordinat Lokasi',

            // 6 kolom hyperlink baru
            'Link Gambar GIS',
            'Link Gambar SINCAL',
            'Link Gambar Visio',
            'Link Data EAM Maximo',
            'Link Surat Pendukung',
            'Link Dokumentasi Awal',

            'SUTM Murni',
            'SUTM Tanpa Tiang',
            'SKTM',
            'MVTIC',
            'SUTR Murni',
            'SUTR Tanpa Tiang',
            'Tiang TM',
            'Tiang TR',
            'Gardu/Trafo',

            'GH Dimensi X',
            'GH Dimensi Y',
            'Kubikel Incoming',
            'Kubikel Outgoing',
            'Kubikel Coupling',
            'Kubikel Metering',
            'Keypoint Recloser',
            'Keypoint PMCB',
            'Keypoint LBS-FI',
            'Keypoint LBS Three Ways',
            'Keypoint ACOS TM',
            'Keypoint FIOHL',
            'Keypoint MOF',
            'Keypoint AVR Unit',
            'Keypoint AVR KVA',
            'Keypoint Kapasitor Unit',
            'Keypoint Kapasitor KVAR',
            'Komponen Isolator Tumpu',
            'Komponen Isolator Tarik',
            'Komponen PHBTR 2 Jurusan',
            'Komponen PHBTR 4 Jurusan',
            'Komponen ACOS TR',
            'Komponen FCO',
            'Komponen Lighting Arrester',
            'Komponen GSW',
            'Komponen CLD',
            'Komponen Ground Rod',
            'Komponen Conductor Cover',
            'Komponen Cover Isolator',
            'Komponen Cover FCO',
            'Komponen Cover Bushing Trafo',

            'Hasil Inspeksi',
            'Nama Penyulang',
            'GI',
            'TD',
            'Kode Gardu',
            'No Gardu',
            'Tegangan TR Existing (Volt)',
            'Tegangan TR Existing (kV)',
            'Status Usulan',
        ];
    }
}
