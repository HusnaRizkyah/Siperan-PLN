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

                    {{-- Table --}}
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
                                        @forelse($usulans as $usulan)
                                            <tr>
                                                <td>A{{ $loop->iteration }}</td>
                                                <td>
                                                    {{ $usulan->nama_usulan ?? $usulan->uid }}
                                                </td>
                                                <td>
                                                    @php
                                                        $rab = $usulan->perencanaan_nilai_rab ?? 0;
                                                    @endphp
                                                    @if($rab < 50000000)
                                                        5
                                                    @elseif($rab <= 200000000)
                                                        4
                                                    @elseif($rab <= 350000000)
                                                        3
                                                    @elseif($rab <= 500000000)
                                                        2
                                                    @else
                                                        1
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $usulan->manfaat_usulan ?? 0 }}
                                                </td>
                                                <td>
                                                    @php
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
                                                    @endphp
                                                    {{ $c3 }} 
                                                </td>
                                                <td>
                                                    @if($usulan->prioritas == 'External')
                                                        5
                                                    @elseif($usulan->prioritas == 'Internal')
                                                        3
                                                    @else
                                                        1
                                                    @endif
                                                </td>

                                                <td>
                                                    {{ $usulan->program_pemerintah ?? 0 }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">
                                                    Belum ada data usulan selesai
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
</x-app-layout>