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
                            Hasil Prioritas SAW
                        </h3>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                    <div style="width: 350px;">
                        <input
                            type="text"
                            id="searchInput"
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
                                        <th>Nilai Preferensi (Vi)</th>
                                        <th>RKAP</th>
                                        <th>Ranking</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $hasilSaw; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                        <td>
                                            <?php echo e($item['alternatif']); ?>

                                        </td>

                                        <td>
                                            <?php echo e($item['nama_usulan']); ?>

                                        </td>
                                        <td>
                                            <?php echo e(number_format($item['vi'], 3)); ?>

                                        </td>
                                        <td>
                                            <?php echo e($item['rkap']); ?>

                                        </td>
                                        <td class="fw-bold">
                                            <?php echo e($loop->iteration); ?>

                                        </td>
                                        
                                        <td>
                                            <a href="<?php echo e(route('prioritas.cetak', [
                                            'id' => $item['id_usulan'],
                                            'rkap' => $item['rkap'],
                                            'ranking' => $loop->iteration,
                                            'vi' => $item['vi']
                                        ])); ?>"
                                        class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-printer"></i>
                                            Cetak
                                        </a>
                                        </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="6" class="text-center">
                                                    Belum ada data prioritas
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
    document.getElementById('searchInput')
    .addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        document.querySelectorAll('tbody tr')
            .forEach(row => {
                row.style.display =
                    row.innerText.toLowerCase().includes(value)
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
<?php endif; ?><?php /**PATH C:\xampp2\htdocs\siperan-pln\resources\views/prioritas/hasil-prioritas.blade.php ENDPATH**/ ?>