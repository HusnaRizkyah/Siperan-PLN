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
                            Matriks Normalisasi
                        </h3>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div style="width: 350px;">
                            <input
                                type="text"
                                id="searchNormalisasi"
                                class="form-control"
                                placeholder="Cari nama usulan...">
                        </div>
                    </div>

                    <?php if(empty($alternatifs)): ?>
                        <div class="alert alert-info">
                            Belum ada data usulan yang berstatus Selesai.
                        </div>
                    <?php else: ?>

                        <?php
                            $minC1 = min(array_column($alternatifs, 'c1'));
                            $maxC2 = max(array_column($alternatifs, 'c2'));
                            $maxC3 = max(array_column($alternatifs, 'c3'));
                            $maxC4 = max(array_column($alternatifs, 'c4'));
                            $maxC5 = max(array_column($alternatifs, 'c5'));

                        ?>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Alternatif</th>
                                        <th>Nama Usulan</th>
                                        <th>R1</th>
                                        <th>R2</th>
                                        <th>R3</th>
                                        <th>R4</th>
                                        <th>R5</th>
                                    </tr>
                                </thead>

                                <tbody id="tableNormalisasi">

                                    <?php $__currentLoopData = $alternatifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                        <?php

                                            $r1 = $minC1 / $item['c1'];

                                            $r2 = $maxC2 > 0
                                                ? $item['c2'] / $maxC2
                                                : 0;

                                            $r3 = $maxC3 > 0
                                                ? $item['c3'] / $maxC3
                                                : 0;

                                            $r4 = $maxC4 > 0
                                                ? $item['c4'] / $maxC4
                                                : 0;

                                            $r5 = $maxC5 > 0
                                                ? $item['c5'] / $maxC5
                                                : 0;

                                        ?>
                                        <tr>
                                            <td><?php echo e($item['alternatif']); ?></td>
                                            <td>
                                                <?php echo e($item['nama_usulan']); ?>

                                            </td>
                                            <td><?php echo e(rtrim(rtrim(number_format($r1, 3), '0'), '.')); ?></td>
                                            <td><?php echo e(rtrim(rtrim(number_format($r2, 3), '0'), '.')); ?></td>
                                            <td><?php echo e(rtrim(rtrim(number_format($r3, 3), '0'), '.')); ?></td>
                                            <td><?php echo e(rtrim(rtrim(number_format($r4, 3), '0'), '.')); ?></td>
                                            <td><?php echo e(rtrim(rtrim(number_format($r5, 3), '0'), '.')); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                        </div>
                        <div class="card shadow-sm border-0 rounded-4 mt-4">
                            <div class="card-body">
                                <h3 class="fw-bold mb-4">
                                    Nilai Preferensi SAW
                                </h3>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Alternatif</th>
                                                <th>Nama Usulan</th>
                                                <th>Nilai Preferensi (Vi)</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tablePreferensi">

                                            <?php $__currentLoopData = $alternatifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $r1 = $minC1 / $item['c1'];

                                                    $r2 = $maxC2 > 0
                                                        ? $item['c2'] / $maxC2
                                                        : 0;

                                                    $r3 = $maxC3 > 0
                                                        ? $item['c3'] / $maxC3
                                                        : 0;

                                                    $r4 = $maxC4 > 0
                                                        ? $item['c4'] / $maxC4
                                                        : 0;

                                                    $r5 = $maxC5 > 0
                                                        ? $item['c5'] / $maxC5
                                                        : 0;

                                                    $vi =
                                                        ($r1 * 0.22) +
                                                        ($r2 * 0.22) +
                                                        ($r3 * 0.28) +
                                                        ($r4 * 0.17) +
                                                        ($r5 * 0.11);
                                                ?>
                                                <tr>
                                                    <td><?php echo e($item['alternatif']); ?></td>
                                                    <td><?php echo e($item['nama_usulan']); ?></td>
                                                    <td>
                                                        <strong>
                                                            <?php echo e(rtrim(rtrim(number_format($vi, 3), '0'), '.')); ?>

                                                        </strong>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('searchNormalisasi')
    .addEventListener('keyup', function() {

        let value = this.value.toLowerCase();

        document.querySelectorAll('#tableNormalisasi tr')
            .forEach(row => {

                let namaUsulan =
                    row.children[1]?.innerText.toLowerCase() || '';

                row.style.display =
                    namaUsulan.includes(value)
                    ? ''
                    : 'none';
            });

        document.querySelectorAll('#tablePreferensi tr')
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
<?php endif; ?><?php /**PATH C:\xampp2\htdocs\siperan-pln\resources\views/prioritas/normalisasi.blade.php ENDPATH**/ ?>