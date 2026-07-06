<x-app-layout>
    <x-slot name="header">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </x-slot>

    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Header Halaman --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold mb-0">Daftar Usulan Jaringan</h3>
                        {{-- Tombol ini hanya muncul untuk user dengan role 'Input Usulan' --}}
                        @role('Input Usulan')
                        <a href="{{ route('usulan.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i> Buat Usulan Baru
                        </a>
                        @endrole
                    </div>

                    {{-- Notifikasi Sukses --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Filter dan Pencarian (Fungsionalitas belum diimplementasikan di controller) --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title fw-bold mb-3">Filter & Pencarian</h5>
                            <form action="{{ route('usulan.index') }}" method="GET">
                                <div class="row g-3">
                                    {{-- Baris Pertama: Pencarian, Status, ULP --}}
                                    <div class="col-md-4">
                                        <label for="search_usulan" class="form-label">Cari Nama Usulan</label>
                                        <input type="text" class="form-control" name="nama_usulan" id="search_usulan" placeholder="Masukkan nama usulan..." value="{{ $request->nama_pemohon }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="search_nomor_usulan" class="form-label">Cari Nomor Usulan</label>
                                        <input type="text" class="form-control" name="uid" id="search_nomor_usulan" placeholder="Masukkan nomor usulan..." value="{{ $request->uid }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="filter_status" class="form-label">Status Usulan</label>
                                        <select class="form-select" name="status" id="filter_status">
                                        <option value="">Semua Status</option>
                                        <option value="{{ \App\Models\Usulan::STATUS_VERIFIKASI_ULP }}"
                                            {{ $request->status == \App\Models\Usulan::STATUS_VERIFIKASI_ULP ? 'selected' : '' }}>
                                            Verifikasi UP3
                                        </option>
                                        <option value="{{ \App\Models\Usulan::STATUS_DIKEMBALIKAN_ULP }}"
                                            {{ $request->status == \App\Models\Usulan::STATUS_DIKEMBALIKAN_ULP ? 'selected' : '' }}>
                                            Dikembalikan UP3
                                        </option>
                                        <option value="{{ \App\Models\Usulan::STATUS_PROSES_PERENCANAAN }}"
                                            {{ $request->status == \App\Models\Usulan::STATUS_PROSES_PERENCANAAN ? 'selected' : '' }}>
                                            Proses Perencanaan
                                        </option>
                                        <option value="Selesai"
                                            {{ $request->status == 'Selesai' ? 'selected' : '' }}>
                                            Selesai
                                        </option>
                                    </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="filter_ulp" class="form-label">Unit Layanan (ULP)</label>
                                        <select class="form-select" name="ulp" id="filter_ulp">
                                            <option value="" {{ $request->ulp == '' ? 'selected' : '' }}>Semua ULP</option>
                                            <option value="ULP Indralaya" {{ $request->ulp == 'ULP Indralaya' ? 'selected' : '' }}>ULP Indralaya</option>
                                            <option value="ULP Prabumulih" {{ $request->ulp == 'ULP Prabumulih' ? 'selected' : '' }}>ULP Prabumulih</option>
                                            <option value="ULP Kayu Agung" {{ $request->ulp == 'ULP Kayu Agung' ? 'selected' : '' }}>ULP Kayu Agung</option>
                                            <option value="ULP Tugumulyo" {{ $request->ulp == 'ULP Tugumulyo' ? 'selected' : '' }}>ULP Tugumulyo</option>
                                        </select>
                                    </div>

                                    {{-- Baris Kedua: Jenis Usulan, Jenis Atensi --}}
                                    <div class="col-md-5">
                                        <label for="filter_jenis_usulan" class="form-label">Jenis Usulan</label>
                                        <select class="form-select" name="jenis_usulan" id="filter_jenis_usulan">
                                            <option value="" {{ $request->jenis_usulan == '' ? 'selected' : '' }}>Semua Jenis</option>
                                            <option value="Keandalan" {{ $request->jenis_usulan == 'Keandalan' ? 'selected' : '' }}>Keandalan</option>
                                            <option value="Efisiensi" {{ $request->jenis_usulan == 'Efisiensi' ? 'selected' : '' }}>Efisiensi</option>
                                            <option value="Keselamatan Ketenagalistrikan" {{ $request->jenis_usulan == 'Keselamatan Ketenagalistrikan' ? 'selected' : '' }}>Keselamatan Ketenagalistrikan</option>
                                            <option value="Pemasaran" {{ $request->jenis_usulan == 'Pemasaran' ? 'selected' : '' }}>Pemasaran</option>
                                            <option value="PPK" {{ $request->jenis_usulan == 'PPK' ? 'selected' : '' }}>PPK (Pekerjaan Pihak Ketiga)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <label for="filter_prioritas" class="form-label">Jenis Atensi</label>
                                        <select class="form-select" name="prioritas" id="filter_prioritas">
                                            <option value="" {{ $request->prioritas == '' ? 'selected' : '' }}>Semua Atensi</option>
                                            <option value="Internal" {{ $request->prioritas == 'Internal' ? 'selected' : '' }}>Internal</option>
                                            <option value="External" {{ $request->prioritas == 'External' ? 'selected' : '' }}>External</option>
                                            <option value="No Atensi" {{ $request->prioritas == 'No Atensi' ? 'selected' : '' }}>Tanpa Atensi</option>
                                        </select>
                                    </div>

                                    {{-- Baris Kedua: Filter Tanggal dan Tombol Submit --}}
                                    <div class="col-md-5">
                                        <label for="filter_tanggal_mulai" class="form-label">Dari Tanggal</label>
                                        <input type="date" class="form-control" name="tanggal_mulai" id="filter_tanggal_mulai" value="{{ $request->tanggal_mulai }}">
                                    </div>
                                    <div class="col-md-5">
                                        <label for="filter_tanggal_selesai" class="form-label">Sampai Tanggal</label>
                                        <input type="date" class="form-control" name="tanggal_selesai" id="filter_tanggal_selesai" value="{{ $request->tanggal_selesai }}">
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button class="btn btn-secondary w-100" type="submit">
                                            <i class="bi bi-funnel-fill me-1"></i> Filter
                                        </button>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <a href="{{ route('usulan.export.excel', $request->query()) }}" class="btn btn-success w-100">
                                            <i class="bi bi-file-earmark-excel me-1"></i> Export
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Tabel Daftar Usulan --}}
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col">Nomor Usulan</th>
                                            <th scope="col">Nama Usulan</th>
                                            <th scope="col">Nama Pengusul</th>
                                            <th scope="col">ULP</th>
                                            <th scope="col">Jenis Usulan</th>
                                            <th scope="col">JTM (ms)</th>
                                            <th scope="col">JTR (ms)</th>
                                            <th scope="col">Trafo (unit)</th>
                                            <th scope="col">Tanggal Diajukan</th>
                                            <th scope="col" class="text-center">Status</th>
                                            <th scope="col" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($usulans as $usulan)
                                        <tr>
                                            <td>{{ $usulan->uid ?? 'No UID' }}</td>
                                            <td>{{ $usulan->nama_usulan }}</td>
                                            <td>{{ $usulan->user->nama ?? 'N/A' }}</td>
                                            <td>{{ $usulan->ulp }}</td>
                                            <td>{{ $usulan->jenis_usulan }}</td>
                                            <td>{{ ($usulan->volume_usulan['sutm_murni'] ?? 0) + ($usulan->volume_usulan['sutm_tanpa_tiang'] ?? 0) + ($usulan->volume_usulan['sktm'] ?? 0) + ($usulan->volume_usulan['mvtic'] ?? 0) }}</td>
                                            <td>{{ ($usulan->volume_usulan['sutr_murni'] ?? 0) + ($usulan->volume_usulan['sutr_tanpa_tiang'] ?? 0) }}</td>
                                            <td>{{ collect($usulan->volume_usulan['trafos'] ?? [])->sum('jumlah') }}</td>
                                            <td>{{ $usulan->created_at->format('d M Y') }}</td>
                                            <td class="text-center">
                                                <span class="badge {{ getUsulanStatusClass($usulan->status) }}">
                                                    @if ($usulan->status == 'Verifikasi ULP')
                                                        Verifikasi UP3
                                                    @elseif ($usulan->status == 'Dikembalikan ULP')
                                                        Dikembalikan UP3
                                                    @else
                                                        {{ $usulan->status }}
                                                    @endif
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center justify-content-center gap-2">

                                                    <a href="{{ route('usulan.show', $usulan) }}"
                                                        class="btn btn-sm btn-outline-primary">
                                                        Lihat Detail
                                                    </a>

                                                    @if(auth()->id() == 9)
                                                    <form action="{{ route('usulan.destroy', $usulan) }}"
                                                        method="POST"
                                                        class="d-inline"
                                                        onsubmit="event.preventDefault(); confirmDelete(this, 'usulan');">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="btn btn-sm btn-outline-danger"
                                                                title="Hapus Usulan">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="11" class="text-center py-4">
                                                <p class="mb-0">Belum ada data usulan yang ditemukan.</p>
                                                @role('Input Usulan')
                                                <a href="{{ route('usulan.create') }}" class="btn btn-sm btn-primary mt-2">Buat Usulan Pertama Anda</a>
                                                @endrole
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
</x-app-layout>