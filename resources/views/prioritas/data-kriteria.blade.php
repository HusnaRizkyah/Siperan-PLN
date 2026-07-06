<x-app-layout>
    <x-slot name="header">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </x-slot>
    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Header --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold mb-0" style="font-size: 2rem;">
                            Data Kriteria
                        </h3>

                    </div>
                    {{-- Card Table --}}
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    {{-- Header Table --}}
                                    <thead class="table-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Kriteria</th>
                                            <th>Nama Kriteria</th>
                                            <th>Atribut</th>
                                            <th>Bobot</th>
                                        </tr>
                                    </thead>

                                    {{-- Isi Table --}}
                                    <tbody>
                                        @forelse ($kriterias as $kriteria)
                                        <tr>
                                            {{-- No --}}
                                            <td>
                                                {{ $loop->iteration }}
                                            </td>
                                            {{-- Kode --}}
                                            <td class="fw-semibold">
                                                {{ $kriteria->kode_kriteria }}
                                            </td>
                                            {{-- Nama --}}
                                            <td>
                                                {{ $kriteria->nama_kriteria }}
                                            </td>
                                            {{-- Atribut --}}
                                            <td>
                                                @if ($kriteria->atribut == 'Benefit')
                                                    <span class="badge bg-success">
                                                        Benefit
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        Cost
                                                    </span>
                                                @endif
                                            </td>
                                            {{-- Bobot --}}
                                            <td>
                                                {{ $kriteria->bobot }}
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                Data kriteria belum tersedia.
                                            </td>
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

    {{-- Skala Penilaian --}}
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
                            {{-- C1 --}}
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

                            {{-- C2 --}}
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

                            {{-- C3 --}}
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

                            {{-- C4 --}}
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

                            {{-- C5 --}}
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
            </x-app-layout>