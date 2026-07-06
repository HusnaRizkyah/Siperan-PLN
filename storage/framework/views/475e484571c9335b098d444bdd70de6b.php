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
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold mb-0" style="font-size: 2rem;">
                            Data Usulan
                        </h3>
                    </div>

                    
                    <div class="card shadow-sm">
                        <div class="card-body">
                        <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div style="width: 350px;">
                                <input
                                    type="text"
                                    id="searchUsulan"
                                    class="form-control"
                                    placeholder="Cari nama usulan...">
                            </div>
                        </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle text-nowrap">
                                    
                                    <thead class="table-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Nomor Usulan</th>
                                            <th>Nama Usulan</th>
                                            <th>Nama Pemohon</th>
                                            <th>Nama Pengusul</th>
                                            <th>ULP</th>
                                            <th>Jenis Usulan</th>
                                            <th>JTM (ms)</th>
                                            <th>JTR (ms)</th>
                                            <th>Trafo (unit)</th>
                                            <th>RAB</th>
                                            <th>Manfaat</th>
                                            <th>Atensi</th>
                                            <th>Program</th>
                                            <th>Tanggal Diajukan</th>
                                            <th class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    
                                    <tbody id="tableUsulan">
                                        <?php $__empty_1 = true; $__currentLoopData = $usulans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usulan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            
                                            <td>
                                                <?php echo e($loop->iteration); ?>

                                            </td>
                                            
                                            <td class="fw-semibold">
                                                <?php echo e($usulan->uid ?? '-'); ?>

                                            </td>
                                            
                                            <td>
                                                <?php echo e($usulan->nama_usulan ?? '-'); ?>

                                            </td>
                                            
                                            <td>
                                                <?php echo e($usulan->permohonan_nama ?? 'Tidak Ada Nama Pemohon'); ?>

                                            </td>
                                            
                                            <td>
                                                <?php echo e($usulan->user->nama ?? '-'); ?>

                                            </td>
                                            
                                            <td>
                                                <?php echo e($usulan->ulp); ?>

                                            </td>
                                            
                                            <td>
                                                <?php echo e($usulan->jenis_usulan); ?>

                                            </td>

                                            
                                            <td>
                                                <?php echo e(($usulan->volume_usulan['sutm_murni'] ?? 0)
                                                    + ($usulan->volume_usulan['sutm_tanpa_tiang'] ?? 0)
                                                    + ($usulan->volume_usulan['sktm'] ?? 0)
                                                    + ($usulan->volume_usulan['mvtic'] ?? 0)); ?>

                                            </td>

                                            
                                            <td>
                                                <?php echo e(($usulan->volume_usulan['sutr_murni'] ?? 0)
                                                    + ($usulan->volume_usulan['sutr_tanpa_tiang'] ?? 0)); ?>

                                            </td>

                                            
                                            <td>
                                                <?php echo e(collect($usulan->volume_usulan['trafos'] ?? [])->sum('jumlah')); ?>

                                            </td>

                                            
                                            <td>
                                                Rp <?php echo e(number_format($usulan->perencanaan_nilai_rab ?? 0, 0, ',', '.')); ?>

                                            </td>

                                            
                                            <td>
                                                <?php echo e($usulan->manfaat_label); ?>

                                            </td>

                                            
                                            <td>
                                                <?php echo e($usulan->prioritas ?? '-'); ?>

                                            </td>

                                            
                                            <td>
                                                <?php echo e($usulan->program_pemerintah_label); ?>

                                            </td>

                                            
                                            <td>
                                                <?php echo e($usulan->created_at->format('d M Y')); ?>

                                            </td>

                                            
                                            <td class="text-center">
                                                <?php if($usulan->status == 'Verifikasi ULP'): ?>
                                                    <span class="badge bg-primary">
                                                        Verifikasi UP3
                                                    </span>
                                                <?php elseif($usulan->status == 'Dikembalikan ULP'): ?>
                                                    <span class="badge bg-danger">
                                                        Dikembalikan UP3
                                                    </span>
                                                <?php elseif($usulan->status == 'Selesai'): ?>
                                                    <span class="badge bg-success">
                                                        Selesai
                                                    </span>

                                                <?php elseif($usulan->status == 'Proses Perencanaan'): ?>
                                                    <span class="badge bg-primary">
                                                        Proses Perencanaan
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">
                                                        <?php echo e($usulan->status); ?>

                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                           <td colspan="16" class="text-center py-4">
                                                Tidak ada data usulan.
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
    document.getElementById('searchUsulan').addEventListener('keyup', function () {

        let keyword = this.value.toLowerCase();
        let rows = document.querySelectorAll('#tableUsulan tr');

        rows.forEach(function(row) {

            let namaUsulan = row.children[2]?.textContent.toLowerCase() || '';

            if (namaUsulan.includes(keyword)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }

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
<?php endif; ?><?php /**PATH C:\xampp2\htdocs\siperan-pln\resources\views/prioritas/data-usulan.blade.php ENDPATH**/ ?>