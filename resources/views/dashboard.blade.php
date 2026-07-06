<x-app-layout>
    <x-slot name="header">
        {{-- Aset untuk Bootstrap & Chart.js --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <h2 class="font-semibold text-3xl text-black">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Baris untuk Kartu Statistik --}}
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="fs-1 text-primary bg-primary-subtle p-3 rounded me-3"><i class="bi bi-journal-text"></i></div>
                                        <div>
                                            <h6 class="card-subtitle mb-2 text-muted">Total Usulan</h6>
                                            <h4 class="card-title fw-bold">{{ $totalUsulan }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    {{-- Baris untuk Grafik --}}
                    <div class="row">
                        {{-- Kolom Grafik 1 (existing) --}}
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-header fw-bold">Ringkasan Status Usulan</div>
                                <div class="card-body d-flex justify-content-center align-items-center">
                                    <canvas id="usulanStatusChart"></canvas>
                                </div>
                            </div>
                        </div>

                        {{-- Kolom Grafik 2 (new) --}}
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-header fw-bold">Usulan per Bulan</div>
                                <div class="card-body d-flex justify-content-center align-items-center">
                                    <canvas id="usulanMonthlyChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Baris untuk Aktivitas Terbaru (moved) --}}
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
                                                @forelse($recentUsulans as $usulan)
                                                    <tr>
                                                        <td>
                                                            @if (empty($usulan->permohonan_nama))
                                                                Tidak Ada Nama Pemohon
                                                            @else
                                                                {{ $usulan->permohonan_nama }}
                                                            @endif
                                                        </td>
                                                        <td>{{ $usulan->user->nama ?? 'N/A' }}</td>
                                                        <td>
                                                        <span class="badge bg-primary">

                                                            @if ($usulan->status == 'Verifikasi ULP')
                                                                Verifikasi UP3

                                                            @elseif ($usulan->status == 'Dikembalikan ULP')
                                                                Dikembalikan UP3

                                                            @else
                                                                {{ $usulan->status }}

                                                            @endif
                                                        </span>
                                                    </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="3">Tidak ada data usulan.</td>
                                                    </tr>
                                                @endforelse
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
    
    {{-- Script untuk menginisialisasi Chart.js --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('usulanStatusChart');
            const usulanData = @json($usulanStatusCounts);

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
            const usulanMonthlyData = @json($usulanMonthlyCounts);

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
</x-app-layout>

