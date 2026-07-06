<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
     <?php $__env->endSlot(); ?>
    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold mb-0" style="font-size: 2rem;">
                            Matriks Keputusan
                        </h3>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div style="width: 350px;">
                            <input
                                type="text"
                                id="searchAlternatif"
                                class="form-control"
                                placeholder="Cari nama usulan...">
                        </div>
                    </div>

                    
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Alternatif</th>
                                            <th>Nama Usulan</th>
                                            <th>C1</th>
                                            <th>C2</th>
                                            <th>C3</th>
                                            <th>C4</th>
                                            <th>C5</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tablePenilaianAlternatif">
                                        <?php $__empty_1 = true; $__currentLoopData = $usulans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usulan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td>A<?php echo e($loop->iteration); ?></td>
                                                <td>
                                                    <?php echo e($usulan->nama_usulan ?? $usulan->uid); ?>

                                                </td>
                                                <td>
                                                    <?php
                                                        $rab = $usulan->perencanaan_nilai_rab ?? 0;
                                                    ?>
                                                    <?php if($rab < 50000000): ?>
                                                        5
                                                    <?php elseif($rab <= 200000000): ?>
                                                        4
                                                    <?php elseif($rab <= 350000000): ?>
                                                        3
                                                    <?php elseif($rab <= 500000000): ?>
                                                        2
                                                    <?php else: ?>
                                                        1
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php echo e($usulan->manfaat_usulan ?? 0); ?>

                                                </td>
                                                <td>
                                                    <?php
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
                                                    ?>
                                                    <?php echo e($c3); ?> 
                                                </td>
                                                <td>
                                                    <?php if($usulan->prioritas == 'External'): ?>
                                                        5
                                                    <?php elseif($usulan->prioritas == 'Internal'): ?>
                                                        3
                                                    <?php else: ?>
                                                        1
                                                    <?php endif; ?>
                                                </td>

                                                <td>
                                                    <?php echo e($usulan->program_pemerintah ?? 0); ?>

                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="7" class="text-center">
                                                    Belum ada data usulan selesai
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('searchAlternatif')
    .addEventListener('keyup', function() {

        let value = this.value.toLowerCase();

        document.querySelectorAll('#tablePenilaianAlternatif tr')
            .forEach(row => {

                let namaUsulan =
                    row.children[1]?.innerText.toLowerCase() || '';

                row.style.display =
                    namaUsulan.includes(value)
                    ? ''
                    : 'none';
            });
    });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\xampp2\htdocs\siperan-pln\resources\views/prioritas/penilaian-alternatif.blade.php ENDPATH**/ ?>