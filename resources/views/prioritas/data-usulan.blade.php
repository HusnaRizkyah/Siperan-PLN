<x-app-layout>
    <x-slot name="header">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </x-slot>
    <div class="py-2">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Header --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold mb-0" style="font-size: 2rem;">
                            Data Usulan
                        </h3>
                    </div>

                    {{-- Card Table --}}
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
                                    {{-- Header Table --}}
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
                                    {{-- Isi Table --}}
                                    <tbody id="tableUsulan">
                                        @forelse ($usulans as $usulan)
                                        <tr>
                                            {{-- No --}}
                                            <td>
                                                {{ $loop->iteration }}
                                            </td>
                                            {{-- UID --}}
                                            <td class="fw-semibold">
                                                {{ $usulan->uid ?? '-' }}
                                            </td>
                                            {{-- Nama Usulan --}}
                                            <td>
                                                {{ $usulan->nama_usulan ?? '-' }}
                                            </td>
                                            {{-- Nama Pemohon --}}
                                            <td>
                                                {{ $usulan->permohonan_nama ?? 'Tidak Ada Nama Pemohon' }}
                                            </td>
                                            {{-- Nama Pengusul --}}
                                            <td>
                                                {{ $usulan->user->nama ?? '-' }}
                                            </td>
                                            {{-- ULP --}}
                                            <td>
                                                {{ $usulan->ulp }}
                                            </td>
                                            {{-- Jenis Usulan --}}
                                            <td>
                                                {{ $usulan->jenis_usulan }}
                                            </td>

                                            {{-- JTM --}}
                                            <td>
                                                {{
                                                    ($usulan->volume_usulan['sutm_murni'] ?? 0)
                                                    + ($usulan->volume_usulan['sutm_tanpa_tiang'] ?? 0)
                                                    + ($usulan->volume_usulan['sktm'] ?? 0)
                                                    + ($usulan->volume_usulan['mvtic'] ?? 0)
                                                }}
                                            </td>

                                            {{-- JTR --}}
                                            <td>
                                                {{
                                                    ($usulan->volume_usulan['sutr_murni'] ?? 0)
                                                    + ($usulan->volume_usulan['sutr_tanpa_tiang'] ?? 0)
                                                }}
                                            </td>

                                            {{-- Trafo --}}
                                            <td>
                                                {{ collect($usulan->volume_usulan['trafos'] ?? [])->sum('jumlah') }}
                                            </td>

                                            {{-- RAB --}}
                                            <td>
                                                Rp {{ number_format($usulan->perencanaan_nilai_rab ?? 0, 0, ',', '.') }}
                                            </td>

                                            {{-- Manfaat --}}
                                            <td>
                                                {{ $usulan->manfaat_label }}
                                            </td>

                                            {{-- Atensi --}}
                                            <td>
                                                {{ $usulan->prioritas ?? '-' }}
                                            </td>

                                            {{-- Program Pemerintah --}}
                                            <td>
                                                {{ $usulan->program_pemerintah_label }}
                                            </td>

                                            {{-- Tanggal --}}
                                            <td>
                                                {{ $usulan->created_at->format('d M Y') }}
                                            </td>

                                            {{-- Status --}}
                                            <td class="text-center">
                                                @if ($usulan->status == 'Verifikasi ULP')
                                                    <span class="badge bg-primary">
                                                        Verifikasi UP3
                                                    </span>
                                                @elseif ($usulan->status == 'Dikembalikan ULP')
                                                    <span class="badge bg-danger">
                                                        Dikembalikan UP3
                                                    </span>
                                                @elseif ($usulan->status == 'Selesai')
                                                    <span class="badge bg-success">
                                                        Selesai
                                                    </span>

                                                @elseif ($usulan->status == 'Proses Perencanaan')
                                                    <span class="badge bg-primary">
                                                        Proses Perencanaan
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        {{ $usulan->status }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                           <td colspan="16" class="text-center py-4">
                                                Tidak ada data usulan.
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
</x-app-layout>