<?php

namespace App\Http\Controllers;

use App\Models\Usulan;
use Barryvdh\DomPDF\Facade\Pdf;

class PrioritasController extends Controller
{
    public function penilaianAlternatif()
    {
        if (auth()->id() != 9) {
            abort(403, 'Anda tidak memiliki akses.');
        }
    
        $usulans = Usulan::where('status', 'Selesai')
            ->orderBy('created_at', 'desc')
            ->get();
    
        return view(
            'prioritas.penilaian-alternatif',
            compact('usulans')
        );
    }

    public function normalisasi()
    {
        if (auth()->id() != 9) {
            abort(403, 'Anda tidak memiliki akses.');
        }
    
        $usulans = Usulan::where('status', 'Selesai')
            ->orderBy('created_at', 'desc')
            ->get();

        $alternatifs = [];

        foreach ($usulans as $index => $usulan) {

            /*===================C1===================*/

            $rab = $usulan->perencanaan_nilai_rab ?? 0;
            if ($rab < 50000000) {
                $c1 = 5;
            } elseif ($rab <= 200000000) {
                $c1 = 4;
            } elseif ($rab <= 350000000) {
                $c1 = 3;
            } elseif ($rab <= 500000000) {
                $c1 = 2;
            } else {
                $c1 = 1;
            }

            /*===================C2===================*/

            $c2 = $usulan->manfaat_usulan ?? 0;

            /*===================C3===================*/

            $volume = is_array($usulan->volume_usulan)
                ? $usulan->volume_usulan
                : json_decode($usulan->volume_usulan, true);

            $jtm =
                ($volume['sutm_murni'] ?? 0) +
                ($volume['sutm_tanpa_tiang'] ?? 0) +
                ($volume['sktm'] ?? 0);

            $jtr =
                ($volume['sutr_murni'] ?? 0) +
                ($volume['sutr_tanpa_tiang'] ?? 0);

            $trafo = 0;

            if (!empty($volume['trafos'])) {
                foreach ($volume['trafos'] as $item) {
                    $trafo += (int) ($item['jumlah'] ?? 0);
                }
            }

            $totalVolume =
                $jtm +
                $jtr +
                $trafo +
                (float)($volume['tiang_tm'] ?? 0) +
                (float)($volume['tiang_tr'] ?? 0) +
                (float)($volume['komponen_isolator_tumpu'] ?? 0) +
                (float)($volume['komponen_isolator_tarik'] ?? 0);

                if ($totalVolume >= 120) {
                    $c3 = 5;
                } elseif ($totalVolume >= 80) {
                    $c3 = 4;
                } elseif ($totalVolume >= 40) {
                    $c3 = 3;
                } elseif ($totalVolume >= 10) {
                    $c3 = 2;
                } else {
                    $c3 = 1;
                }

            /*===================C4===================*/

            if ($usulan->prioritas == 'External') {
                $c4 = 5;
            } elseif ($usulan->prioritas == 'Internal') {
                $c4 = 3;
            } else {
                $c4 = 1;
            }

            /*===================C5===================*/

            $c5 = $usulan->program_pemerintah ?? 0;

            $alternatifs[] = [
                'alternatif' => 'A' . ($index + 1),
                'nama_usulan' => $usulan->nama_usulan,
                'c1' => $c1,
                'c2' => $c2,
                'c3' => $c3,
                'c4' => $c4,
                'c5' => $c5,
            ];
        }

        if (empty($alternatifs)) {
            return view(
                'prioritas.normalisasi',
                compact('alternatifs')
            );
        }

        return view(
            'prioritas.normalisasi',
            compact('alternatifs')
        );
    }

    public function hasilPrioritas()
    {
        if (
            !in_array(auth()->id(), [2,3,6,8,9,15])
        ) {
            abort(403, 'Anda tidak memiliki akses.');
        }

    $usulans = Usulan::where('status', 'Selesai')
        ->orderBy('created_at', 'desc')
        ->get();
        $alternatifs = [];
        foreach ($usulans as $index => $usulan) {

            /*==================C1==================*/

            $rab = $usulan->perencanaan_nilai_rab ?? 0;

            if ($rab < 50000000) {
                $c1 = 5;
            } elseif ($rab <= 200000000) {
                $c1 = 4;
            } elseif ($rab <= 350000000) {
                $c1 = 3;
            } elseif ($rab <= 500000000) {
                $c1 = 2;
            } else {
                $c1 = 1;
            }

            /*==================C2==================*/

            $c2 = $usulan->manfaat_usulan ?? 0;

            /*==================C3==================*/

            $volume = is_array($usulan->volume_usulan)
                ? $usulan->volume_usulan
                : json_decode($usulan->volume_usulan, true);

            $jtm =
                ($volume['sutm_murni'] ?? 0) +
                ($volume['sutm_tanpa_tiang'] ?? 0) +
                ($volume['sktm'] ?? 0);

            $jtr =
                ($volume['sutr_murni'] ?? 0) +
                ($volume['sutr_tanpa_tiang'] ?? 0);

            $trafo = 0;
            if (!empty($volume['trafos'])) {
                foreach ($volume['trafos'] as $item) {
                    $trafo += (int) ($item['jumlah'] ?? 0);
                }
            }

            $totalVolume =
                $jtm +
                $jtr +
                $trafo +
                (float)($volume['tiang_tm'] ?? 0) +
                (float)($volume['tiang_tr'] ?? 0) +
                (float)($volume['komponen_isolator_tumpu'] ?? 0) +
                (float)($volume['komponen_isolator_tarik'] ?? 0);

                if ($totalVolume >= 120) {
                    $c3 = 5;
                } elseif ($totalVolume >= 80) {
                    $c3 = 4;
                } elseif ($totalVolume >= 40) {
                    $c3 = 3;
                } elseif ($totalVolume >= 10) {
                    $c3 = 2;
                } else {
                    $c3 = 1;
                }

            /*==================C4==================*/

            if ($usulan->prioritas == 'External') {
                $c4 = 5;
            } elseif ($usulan->prioritas == 'Internal') {
                $c4 = 3;  
            } else {
                $c4 = 1;
            }

            /*==================C5==================*/

            $c5 = $usulan->program_pemerintah ?? 0;
            $alternatifs[] = [
                'id_usulan' => $usulan->id,
                'alternatif' => 'A' . ($index + 1),
                'nama_usulan' => $usulan->nama_usulan,
                'rkap' => $usulan->status,
                'created_at' => $usulan->created_at,
                'c1' => $c1,
                'c2' => $c2,
                'c3' => $c3,
                'c4' => $c4,
                'c5' => $c5,
            ];
        }

        if (empty($alternatifs)) {
            return view(
                'prioritas.hasil-prioritas',
                ['hasilSaw' => []]
            );
        }

        $minC1 = min(array_column($alternatifs, 'c1'));

        $maxC2 = max(array_column($alternatifs, 'c2'));
        $maxC3 = max(array_column($alternatifs, 'c3'));
        $maxC4 = max(array_column($alternatifs, 'c4'));
        $maxC5 = max(array_column($alternatifs, 'c5'));

        $hasilSaw = [];

        foreach ($alternatifs as $item) {

            $r1 = $minC1 / $item['c1'];
            $r2 = $maxC2 != 0 ? $item['c2'] / $maxC2 : 0;
            $r3 = $maxC3 != 0 ? $item['c3'] / $maxC3 : 0;
            $r4 = $maxC4 != 0 ? $item['c4'] / $maxC4 : 0;
            $r5 = $maxC5 != 0 ? $item['c5'] / $maxC5 : 0;

            $vi =
                ($r1 * 0.22) +
                ($r2 * 0.22) +
                ($r3 * 0.28) +
                ($r4 * 0.17) +
                ($r5 * 0.11);

                $hasilSaw[] = [
                    'id_usulan' => $item['id_usulan'],
                    'alternatif' => $item['alternatif'],
                    'nama_usulan' => $item['nama_usulan'],
                    'rkap' => $item['rkap'],
                    'created_at' => $item['created_at'],
                    'vi' => $vi,
                ];
        }

        usort($hasilSaw, function ($a, $b) {

            if ($a['vi'] == $b['vi']) {
                return strtotime($a['created_at']) <=> strtotime($b['created_at']);
            }
        
            return $b['vi'] <=> $a['vi'];
        });

        foreach ($hasilSaw as $index => &$item) {
            $ranking = $index + 1;
            if ($ranking <= 20) {
                $item['rkap'] = 'RKAP 2026';
            } elseif ($ranking <= 40) {
                $item['rkap'] = 'RKAP 2027';
            } elseif ($ranking <= 60) {
                $item['rkap'] = 'RKAP 2028';
            } elseif ($ranking <= 80) {
                $item['rkap'] = 'RKAP 2029';
            } else {
                $item['rkap'] = 'RKAP 2030';
            }
        }

        return view(
            'prioritas.hasil-prioritas',
            compact('hasilSaw')
        );
    }

    public function cetakPrioritas($id)
    {
        if (
            !in_array(auth()->id(), [2,3,6,8,9,15])
        ) {
            abort(403, 'Anda tidak memiliki akses.');
        }
    
        $usulan = Usulan::findOrFail($id);

        $rkap = request('rkap');
        $ranking = request('ranking');
        $vi = request('vi');

        $pdf = Pdf::loadView(
            'prioritas.cetak-prioritas',
            compact(
                'usulan',
                'rkap',
                'ranking',
                'vi'
            )
        );

        return $pdf->download(
            'Laporan_Prioritas_'.$usulan->nama_usulan.'.pdf'
        );
    }
}