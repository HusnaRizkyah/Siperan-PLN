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

                    {{-- Table --}}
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
                                        @forelse($hasilSaw as $index => $item)
                                        <tr>
                                        <td>
                                            {{ $item['alternatif'] }}
                                        </td>

                                        <td>
                                            {{ $item['nama_usulan'] }}
                                        </td>
                                        <td>
                                            {{ number_format($item['vi'], 3) }}
                                        </td>
                                        <td>
                                            {{ $item['rkap'] }}
                                        </td>
                                        <td class="fw-bold">
                                            {{ $loop->iteration }}
                                        </td>
                                        
                                        <td>
                                            <a href="{{ route('prioritas.cetak', [
                                            'id' => $item['id_usulan'],
                                            'rkap' => $item['rkap'],
                                            'ranking' => $loop->iteration,
                                            'vi' => $item['vi']
                                        ]) }}"
                                        class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-printer"></i>
                                            Cetak
                                        </a>
                                        </td>
                                        </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">
                                                    Belum ada data prioritas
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
</x-app-layout>