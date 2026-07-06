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
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <h2 class="font-semibold text-3xl text-black">
            <?php echo e(__('Dashboard')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="fs-1 text-primary bg-primary-subtle p-3 rounded me-3"><i class="bi bi-journal-text"></i></div>
                                        <div>
                                            <h6 class="card-subtitle mb-2 text-muted">Total Usulan</h6>
                                            <h4 class="card-title fw-bold"><?php echo e($totalUsulan); ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    
                    <div class="row">
                        
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-header fw-bold">Ringkasan Status Usulan</div>
                                <div class="card-body d-flex justify-content-center align-items-center">
                                    <canvas id="usulanStatusChart"></canvas>
                                </div>
                            </div>
                        </div>

                        
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-header fw-bold">Usulan per Bulan</div>
                                <div class="card-body d-flex justify-content-center align-items-center">
                                    <canvas id="usulanMonthlyChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-header fw-bold">Aktivitas Terbaru</div>
                                <div class="card-body">
                                    
                                    <h6 class="text-muted">5 Usulan Terbaru</h6>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Nama Permohonan</th>
                                                    <th>Oleh</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__empty_1 = true; $__currentLoopData = $recentUsulans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usulan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <tr>
                                                        <td>
                                                            <?php if(empty($usulan->permohonan_nama)): ?>
                                                                Tidak Ada Nama Pemohon
                                                            <?php else: ?>
                                                                <?php echo e($usulan->permohonan_nama); ?>

                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?php echo e($usulan->user->nama ?? 'N/A'); ?></td>
                                                        <td>
                                                        <span class="badge bg-primary">

                                                            <?php if($usulan->status == 'Verifikasi ULP'): ?>
                                                                Verifikasi UP3

                                                            <?php elseif($usulan->status == 'Dikembalikan ULP'): ?>
                                                                Dikembalikan UP3

                                                            <?php else: ?>
                                                                <?php echo e($usulan->status); ?>


                                                            <?php endif; ?>
                                                        </span>
                                                    </td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <tr>
                                                        <td colspan="3">Tidak ada data usulan.</td>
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
        </div>
    </div>
    
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('usulanStatusChart');
            const usulanData = <?php echo json_encode($usulanStatusCounts, 15, 512) ?>;

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(usulanData),
                    datasets: [{
                        label: 'Jumlah Usulan',
                        data: Object.values(usulanData),
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.7)', // Merah
                            'rgba(54, 162, 235, 0.7)', // Biru
                            'rgba(255, 206, 86, 0.7)', // Kuning
                            'rgba(75, 192, 192, 0.7)', // Hijau
                            'rgba(153, 102, 255, 0.7)', // Ungu
                            'rgba(255, 159, 64, 0.7)'  // Oranye
                        ],
                        borderColor: '#fff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed !== null) {
                                        label += context.parsed;
                                    }
                                    return label + ' Usulan';
                                }
                            }
                        }
                    }
                }
            });

            // Script untuk menginisialisasi Chart.js untuk Usulan per Bulan
            const usulanMonthlyCtx = document.getElementById('usulanMonthlyChart');
            const usulanMonthlyData = <?php echo json_encode($usulanMonthlyCounts, 15, 512) ?>;

            new Chart(usulanMonthlyCtx, {
                type: 'bar',
                data: {
                    labels: Object.keys(usulanMonthlyData),
                    datasets: [{
                        label: 'Jumlah Usulan',
                        data: Object.values(usulanMonthlyData),
                        backgroundColor: 'rgba(75, 192, 192, 0.7)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Jumlah Usulan'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Bulan'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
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
<?php endif; ?>

<?php /**PATH C:\xampp2\htdocs\siperan-pln\resources\views/dashboard.blade.php ENDPATH**/ ?>