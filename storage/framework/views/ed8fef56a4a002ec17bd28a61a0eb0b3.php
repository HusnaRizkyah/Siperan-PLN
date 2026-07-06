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
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
     <?php $__env->endSlot(); ?>
    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold mb-0" style="font-size: 2rem;">
                            Data Kriteria
                        </h3>

                    </div>
                    
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    
                                    <thead class="table-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Kriteria</th>
                                            <th>Nama Kriteria</th>
                                            <th>Atribut</th>
                                            <th>Bobot</th>
                                        </tr>
                                    </thead>

                                    
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $kriterias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kriteria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            
                                            <td>
                                                <?php echo e($loop->iteration); ?>

                                            </td>
                                            
                                            <td class="fw-semibold">
                                                <?php echo e($kriteria->kode_kriteria); ?>

                                            </td>
                                            
                                            <td>
                                                <?php echo e($kriteria->nama_kriteria); ?>

                                            </td>
                                            
                                            <td>
                                                <?php if($kriteria->atribut == 'Benefit'): ?>
                                                    <span class="badge bg-success">
                                                        Benefit
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">
                                                        Cost
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            
                                            <td>
                                                <?php echo e($kriteria->bobot); ?>

                                            </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                Data kriteria belum tersedia.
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

    
    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="d-flex justify-content-between align-items-center mb-0">
                        <h4 class="fw-bold mb-0" style="font-size: 2rem;">
                            Skala Penilaian Kriteria
                        </h4>
                        </div>
                        </div>
                        <div class="card-body p-4">
                            
                            <div class="mb-2">
                            <h5 class="fw-bold mb-2">
                                    C1 - Biaya Investasi
                                </h5>
                                <div class="table-responsive rounded-3 overflow-hidden border">
                                <table class="table table-hover align-middle mb-0" style="table-layout: fixed;">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 25%;">Nilai</th>
                                            <th style="width: 75%;">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>5</td>
                                            <td>< 50 juta</td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td>100 - 200 juta</td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>200 - 350 juta</td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>350 - 500 juta</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>> 500 juta</td>
                                        </tr>
                                    </tbody>
                                </table>
                                </div>
                            </div>

                            
                            <div class="mb-2">
                            <h5 class="fw-bold mb-2">
                                    C2 - Manfaat Usulan
                                </h5>
                                <div class="table-responsive rounded-3 overflow-hidden border">
                                <table class="table table-hover align-middle mb-0" style="table-layout: fixed;">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 25%;">Nilai</th>
                                            <th style="width: 75%;">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>5</td>
                                            <td>Sangat Bermanfaat</td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td>Bermanfaat</td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Cukup Bermanfaat</td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Kurang Bermanfaat</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Tidak Bermanfaat</td>
                                        </tr>
                                    </tbody>
                                </table>
                                </div>
                            </div>

                            
                            <div class="mb-2">
                            <h5 class="fw-bold mb-2">
                                    C3 - Potensi Penurunan Losses
                                </h5>
                                <div class="table-responsive rounded-3 overflow-hidden border">
                                <table class="table table-hover align-middle mb-0" style="table-layout: fixed;">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 25%;">Nilai</th>
                                            <th style="width: 75%;">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <tbody>
                                        <tr>
                                            <td>5</td>
                                            <td>Potensi Penurunan Losses Sangat Tinggi (Total Volume ≥ 120)</td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td>Potensi Penurunan Losses Tinggi (Total Volume 80 – 119)</td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Potensi Penurunan Losses Sedang (Total Volume 40 – 79)</td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Potensi Penurunan Losses Rendah (Total Volume 10 – 39)</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Potensi Penurunan Losses Sangat Rendah (Total Volume < 10)</td>
                                        </tr>
                                    </tbody>
                                </table>
                                </div>
                            </div>

                            
                            <div class="mb-2">
                            <h5 class="fw-bold mb-2">
                                    C4 - Tingkat Atensi
                                </h5>
                                <div class="table-responsive rounded-3 overflow-hidden border">
                                <table class="table table-hover align-middle mb-0" style="table-layout: fixed;">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 25%;">Nilai</th>
                                            <th style="width: 75%;">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>5</td>
                                            <td>Eksternal</td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Internal</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Tanpa Atensi</td>
                                        </tr>
                                    </tbody>
                                </table>
                                </div>
                            </div>

                            
                            <div>
                            <h5 class="fw-bold mb-2">
                                    C5 - Program Pemerintah
                                </h5>
                                <div class="table-responsive rounded-3 overflow-hidden border">
                                <table class="table table-hover align-middle mb-0" style="table-layout: fixed;">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 25%;">Nilai</th>
                                            <th style="width: 75%;">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>5</td>
                                            <td>Program Nasional</td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td>Program Provinsi</td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Program Kabupaten</td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Program Pendukung</td>
                                        </tr>
                                        <tr>
                                            <td>1</td>
                                            <td>Tidak Termasuk Program</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\xampp2\htdocs\siperan-pln\resources\views/prioritas/data-kriteria.blade.php ENDPATH**/ ?>