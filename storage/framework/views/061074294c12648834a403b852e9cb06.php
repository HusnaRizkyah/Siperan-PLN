<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 20px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 2px;
            vertical-align: top;
        }

        .header {
            text-align: center;
        }

        .section-title {
            font-weight: bold;
            background: #f2f2f2;
            padding: 4px;
            margin-top: 8px;
            margin-bottom: 4px;
        }

        .ttd {
            margin-top: 10px;
            text-align: right;
            page-break-inside: avoid;
        }

        hr {
            margin-top: 5px;
            margin-bottom: 8px;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <td width="15%">
                <img src="<?php echo e(public_path('images/logopln.png')); ?>" width="70">
            </td>
            <td class="header">
                <h2>PT PLN (Persero)</h2>
                <h4>UNIT PELAKSANA PELAYANAN PELANGGAN OGAN ILIR</h4>
                <h3>LAPORAN HASIL PRIORITAS USULAN</h3>
            </td>
        </tr>
    </table>

    <hr>
    <div class="section-title">
        INFORMASI USULAN
    </div>
    <table>
        <tr>
            <td width="35%">Nama Usulan</td>
            <td>: <?php echo e($usulan->nama_usulan); ?></td>
        </tr>
        <tr>
            <td>Pengusul</td>
            <td>: <?php echo e($usulan->user->nama ?? '-'); ?></td>
        </tr>
        <tr>
            <td>ULP</td>
            <td>: <?php echo e($usulan->ulp ?? '-'); ?></td>
        </tr>
        <tr>
            <td>Tanggal Pengajuan</td>
            <td>: <?php echo e($usulan->created_at->format('d-m-Y')); ?></td>
        </tr>
        <tr>
            <td>Jenis Usulan</td>
            <td>: <?php echo e($usulan->jenis_usulan); ?></td>
        </tr>
        <tr>
            <td>Detail Efisiensi</td>
            <td>: <?php echo e($usulan->detail_jenis ?? '-'); ?></td>
        </tr>
        <tr>
            <td>Lokasi</td>
            <td>
                :
                <?php echo e(implode(', ', array_filter([
    $usulan->lokasi_kelurahan,
    $usulan->lokasi_kecamatan,
    $usulan->lokasi_kabupaten_kota,
    $usulan->lokasi_provinsi
]))); ?>

            </td>
        </tr>
        <tr>
            <td>Prioritas Atensi</td>
            <td>: <?php echo e($usulan->prioritas ?? '-'); ?></td>
        </tr>
        <tr>
            <td>Manfaat Usulan</td>
            <td>: <?php echo e($usulan->manfaat_label); ?></td>
        </tr>
        <tr>
            <td>Program Pemerintah</td>
            <td>: <?php echo e($usulan->program_pemerintah_label); ?></td>
        </tr>
        <tr>
            <td>Nilai RAB</td>
            <td>: Rp <?php echo e(number_format($usulan->perencanaan_nilai_rab ?? 0, 0, ',', '.')); ?></td>
        </tr>
    </table>

    <div class="section-title">
        DETAIL VOLUME USULAN
    </div>
    <table>
        <?php if(($usulan->volume_usulan['sutm_murni'] ?? 0) > 0): ?>
            <tr>
                <td width="35%">SUTM Murni</td>
                <td>: <?php echo e($usulan->volume_usulan['sutm_murni']); ?> KMS</td>
            </tr>
        <?php endif; ?>

        <?php if(($usulan->volume_usulan['sutr_murni'] ?? 0) > 0): ?>
            <tr>
                <td width="35%">SUTR Murni</td>
                <td>: <?php echo e($usulan->volume_usulan['sutr_murni']); ?> KMS</td>
            </tr>
        <?php endif; ?>

        <?php if(($usulan->volume_usulan['tiang_tm'] ?? 0) > 0): ?>
            <tr>
                <td width="35%">Tiang TM</td>
                <td>: <?php echo e($usulan->volume_usulan['tiang_tm']); ?> BTG</td>
            </tr>
        <?php endif; ?>

        <?php if(($usulan->volume_usulan['tiang_tr'] ?? 0) > 0): ?>
            <tr>
                <td width="35%">Tiang TR</td>
                <td>: <?php echo e($usulan->volume_usulan['tiang_tr']); ?> BTG</td>
            </tr>
        <?php endif; ?>
    </table>

    <div class="section-title">
        GARDU / TRAFO
    </div>
    <table>
        <?php if(!empty($usulan->volume_usulan['trafos'])): ?>
            <?php $__currentLoopData = $usulan->volume_usulan['trafos']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trafo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <?php if(($trafo['gardu'] ?? 0) > 0): ?>
                    <tr>
                        <td width="35%">Gardu</td>
                        <td>: <?php echo e($trafo['gardu']); ?> Set</td>
                    </tr>
                <?php endif; ?>

                <?php if(($trafo['jumlah'] ?? 0) > 0): ?>
                    <tr>
                        <td>Jumlah Trafo</td>
                        <td>: <?php echo e($trafo['jumlah']); ?> Unit</td>
                    </tr>
                <?php endif; ?>

                <?php if(($trafo['kapasitas'] ?? 0) > 0): ?>
                    <tr>
                        <td>Kapasitas</td>
                        <td>: <?php echo e($trafo['kapasitas']); ?> KVA</td>
                    </tr>
                <?php endif; ?>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php endif; ?>

    </table>

    <div class="section-title">
        KOMPONEN
    </div>
    <table>
        <?php if(!empty($usulan->volume_usulan['komponen_phbtr_2_jurusan'])): ?>
            <tr>
                <td width="35%">PHBTR 2 Jurusan</td>
                <td>: 1 Bh</td>
            </tr>
        <?php endif; ?>

        <?php if(!empty($usulan->volume_usulan['komponen_phbtr_4_jurusan'])): ?>
            <tr>
                <td width="35%">PHBTR 4 Jurusan</td>
                <td>: 1 Bh</td>
            </tr>
        <?php endif; ?>
    </table>

    <div class="section-title">
        DETAIL TEKNIS
    </div>
    <table>
        <?php if($usulan->nama_penyulang): ?>
            <tr>
                <td width="35%">Nama Penyulang</td>
                <td>: <?php echo e($usulan->nama_penyulang); ?></td>
            </tr>
        <?php endif; ?>

        <?php if($usulan->gi): ?>
            <tr>
                <td>GI</td>
                <td>: <?php echo e($usulan->gi); ?></td>
            </tr>
        <?php endif; ?>

        <?php if($usulan->td): ?>
            <tr>
                <td>TD</td>
                <td>: <?php echo e($usulan->td); ?></td>
            </tr>
        <?php endif; ?>

        <?php if($usulan->nama_gardu): ?>
            <tr>
                <td>Nama Gardu</td>
                <td>: <?php echo e($usulan->nama_gardu); ?></td>
            </tr>
        <?php endif; ?>

        <?php if($usulan->no_gardu): ?>
            <tr>
                <td>No Gardu</td>
                <td>: <?php echo e($usulan->no_gardu); ?></td>
            </tr>
        <?php endif; ?>

        <?php if($usulan->tegangan_tr_kv): ?>
            <tr>
                <td>Tegangan TR Existing (kV)</td>
                <td>: <?php echo e($usulan->tegangan_tr_kv); ?></td>
            </tr>
        <?php endif; ?>

        <?php if($usulan->tegangan_tr_existing): ?>
            <tr>
                <td>Tegangan TR Existing (Volt)</td>
                <td>: <?php echo e($usulan->tegangan_tr_existing); ?></td>
            </tr>
        <?php endif; ?>

        <?php if($usulan->beban_tm_existing): ?>
            <tr>
                <td>Beban TM Existing (A)</td>
                <td>: <?php echo e($usulan->beban_tm_existing); ?></td>
            </tr>
        <?php endif; ?>

        <?php if($usulan->beban_tr_existing): ?>
            <tr>
                <td>Beban TR Existing (A)</td>
                <td>: <?php echo e($usulan->beban_tr_existing); ?></td>
            </tr>
        <?php endif; ?>

    </table>

    <div class="section-title">
        HASIL PRIORITAS
    </div>
    <table>
        <tr>
            <td width="35%">Status Usulan</td>
            <td>: <?php echo e($usulan->status); ?></td>
        </tr>

        <tr>
            <td>Nilai Preferensi (Vi)</td>
            <td>: <?php echo e(number_format($vi, 3)); ?></td>
        </tr>

        <tr>
            <td>Ranking</td>
            <td>: <?php echo e($ranking); ?></td>
        </tr>

        <tr>
            <td>RKAP</td>
            <td>: <?php echo e($rkap); ?></td>
        </tr>
    </table>

    <div class="ttd">
        Ogan Ilir, <?php echo e(date('d-m-Y')); ?>

        <div style="height:60px;"></div>
        <b>Hamdatul Rovikoh</b>
        <br>
        Manager UP3 Ogan Ilir
    </div>
</body>

</html><?php /**PATH C:\xampp2\htdocs\siperan-pln\resources\views/prioritas/cetak-prioritas.blade.php ENDPATH**/ ?>