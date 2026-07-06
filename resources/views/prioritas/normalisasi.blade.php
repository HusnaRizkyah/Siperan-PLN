<x-app-layout>
    <x-slot name="header">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </x-slot>
    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Header --}}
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

                    @if(empty($alternatifs))
                        <div class="alert alert-info">
                            Belum ada data usulan yang berstatus Selesai.
                        </div>
                    @else

                        @php
                            $minC1 = min(array_column($alternatifs, 'c1'));
                            $maxC2 = max(array_column($alternatifs, 'c2'));
                            $maxC3 = max(array_column($alternatifs, 'c3'));
                            $maxC4 = max(array_column($alternatifs, 'c4'));
                            $maxC5 = max(array_column($alternatifs, 'c5'));

                        @endphp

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

                                    @foreach($alternatifs as $item)

                                        @php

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

                                        @endphp
                                        <tr>
                                            <td>{{ $item['alternatif'] }}</td>
                                            <td>
                                                {{ $item['nama_usulan'] }}
                                            </td>
                                            <td>{{ rtrim(rtrim(number_format($r1, 3), '0'), '.') }}</td>
                                            <td>{{ rtrim(rtrim(number_format($r2, 3), '0'), '.') }}</td>
                                            <td>{{ rtrim(rtrim(number_format($r3, 3), '0'), '.') }}</td>
                                            <td>{{ rtrim(rtrim(number_format($r4, 3), '0'), '.') }}</td>
                                            <td>{{ rtrim(rtrim(number_format($r5, 3), '0'), '.') }}</td>
                                        </tr>
                                    @endforeach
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

                                            @foreach($alternatifs as $item)
                                                @php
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
                                                @endphp
                                                <tr>
                                                    <td>{{ $item['alternatif'] }}</td>
                                                    <td>{{ $item['nama_usulan'] }}</td>
                                                    <td>
                                                        <strong>
                                                            {{ rtrim(rtrim(number_format($vi, 3), '0'), '.') }}
                                                        </strong>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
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
</x-app-layout>