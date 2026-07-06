<x-app-layout>
    {{-- Slot header untuk CSS, JS, dan judul halaman --}}
    <x-slot name="header">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

        <style>
            .progress-wizard {
                list-style: none;
                padding: 0;
                margin: 0 0 20px;
                display: flex;
            }

            .progress-wizard-step {
                padding: 0 10px;
                border-bottom: 4px solid #ccc;
                flex-grow: 1;
                text-align: center;
                position: relative;
                transition: all 0.3s;
            }

            .progress-wizard-step.active {
                border-bottom-color: #0d6efd;
                color: #0d6efd;
                font-weight: bold;
            }

            .progress-wizard-step.completed {
                border-bottom-color: #198754;
                color: #198754;
            }

            .progress-wizard-step .step-number {
                font-size: 1.5rem;
                font-weight: bold;
                display: block;
            }

            .progress-wizard-step .step-label {
                font-size: 0.9rem;
            }

            [x-cloak] {
                display: none !important;
            }
        </style>
    </x-slot>

    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div x-data="usulanForm()" x-cloak>
                        <!-- Modal -->
                        <div class="modal fade" id="duplicateLocationModal" tabindex="-1"
                            aria-labelledby="duplicateLocationModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="duplicateLocationModalLabel">Peringatan Lokasi Sama
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body" id="duplicateLocationModalBody">
                                        <!-- Warning message will be inserted here -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Batal</button>
                                        <button type="button" class="btn btn-primary"
                                            id="confirm-submit-btn">Lanjutkan</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Validation Error Modal -->
                        <div class="modal fade" id="validationErrorModal" tabindex="-1"
                            aria-labelledby="validationErrorModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="validationErrorModalLabel">Kesalahan Validasi</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body" id="validationErrorModalBody">
                                        <!-- Validation error message will be inserted here -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h3 class="fw-bold mb-4">Edit Usulan Kebutuhan Jaringan</h3>
                        @if($usulan->status == 'Dikembalikan ULP')
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                Usulan dikembalikan oleh UP3. Silakan lakukan perbaikan data lalu simpan perubahan.
                            </div>
                        @endif

                        {{-- Progress Wizard --}}
                        <ul class="progress-wizard">
                            <li class="progress-wizard-step"
                                :class="{'active': currentStep === 1, 'completed': isStep1Valid() && currentStep > 1}">
                                <span class="step-number">1</span><span class="step-label">Info Dasar</span></li>
                            <li class="progress-wizard-step"
                                :class="{'active': currentStep === 2, 'completed': isStep2Valid() && currentStep > 2}">
                                <span class="step-number">2</span><span class="step-label">Detail & Volume</span></li>
                            <li class="progress-wizard-step" :class="{'active': currentStep === 3}"><span
                                    class="step-number">3</span><span class="step-label">Dokumen</span></li>
                        </ul>

                        <div class="card shadow-sm">
                            <div class="card-body p-4">
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <p class="fw-bold">Terdapat kesalahan input:</p>
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form id="usulan-form" action="{{ route('usulan.update', $usulan->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="is_duplicate" id="is_duplicate" value="0">

                                    {{-- ==================== LANGKAH 1: INFO DASAR ==================== --}}
                                    <div x-show="currentStep === 1">
                                        <h5 class="card-title mb-4">Langkah 1: Informasi Dasar & Lokasi</h5>

                                        <div class="mb-4">
                                            <label class="form-label d-block fw-bold">1. Pemilihan ULP <span
                                                    class="text-danger">*</span></label>
                                            <div class="form-check form-check-inline"><input class="form-check-input"
                                                    type="radio" name="ulp" id="ulp_indralaya" value="ULP Indralaya"
                                                    x-model="form.ulp" required><label class="form-check-label"
                                                    for="ulp_indralaya">Indralaya</label></div>
                                            <div class="form-check form-check-inline"><input class="form-check-input"
                                                    type="radio" name="ulp" id="ulp_prabumulih" value="ULP Prabumulih"
                                                    x-model="form.ulp" required><label class="form-check-label"
                                                    for="ulp_prabumulih">Prabumulih</label></div>
                                            <div class="form-check form-check-inline"><input class="form-check-input"
                                                    type="radio" name="ulp" id="ulp_kayuagung" value="ULP Kayu Agung"
                                                    x-model="form.ulp" required><label class="form-check-label"
                                                    for="ulp_kayuagung">Kayu Agung</label></div>
                                            <div class="form-check form-check-inline"><input class="form-check-input"
                                                    type="radio" name="ulp" id="ulp_tugumulyo" value="ULP Tugu Mulyo"
                                                    x-model="form.ulp" required><label class="form-check-label"
                                                    for="ulp_tugumulyo">Tugumulyo</label></div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="jenis_usulan" class="form-label fw-bold">2. Jenis Usulan <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select" id="jenis_usulan" name="jenis_usulan"
                                                x-model="form.jenis_usulan" required>
                                                <option selected disabled value="">Pilih Jenis Usulan...</option>
                                                <option value="Keandalan">Keandalan</option>
                                                <option value="Efisiensi">Efisiensi</option>
                                                <option value="Keselamatan Ketenagalistrikan">Keselamatan
                                                    Ketenagalistrikan</option>
                                                <option value="Pemasaran">Pemasaran</option>
                                                <option value="PPK">PPK (Pekerjaan Pihak Ketiga)</option>
                                            </select>
                                            <div x-show="form.jenis_usulan === 'Keandalan'"
                                                class="mt-3 p-3 bg-light border rounded">
                                                <label for="keandalan_sub_jenis" class="form-label">Detail
                                                    Keandalan</label>
                                                <select class="form-select" id="keandalan_sub_jenis" name="detail_jenis"
                                                    x-model="form.keandalan_sub_jenis">
                                                    <option selected disabled value="">Pilih Detail Keandalan...
                                                    </option>
                                                    <option value="Rekonduktoring JTM">Rekonduktoring JTM</option>
                                                    <option value="Rekonduktoring JTR">Rekonduktoring JTR</option>
                                                    <option value="Rekontruksi JTM">Rekontruksi JTM</option>
                                                    <option value="Rekontruksi JTR">Rekontruksi JTR</option>
                                                    <option value="Perbaikan Komponen JTM">Perbaikan Komponen JTM
                                                    </option>
                                                    <option value="Perbaikan Komponen Gardu">Perbaikan Komponen Gardu
                                                    </option>
                                                    <option value="Perbaikan Komponen JTR">Perbaikan Komponen JTR
                                                    </option>
                                                    <option value="Rekonfigurasi / Evakuasi Daya">Rekonfigurasi /
                                                        Evakuasi Daya</option>
                                                    <option value="Otomatisasai">Otomatisasai</option>
                                                    <option value="Penggantian Trafo Rembes / Bocor">Penggantian Trafo
                                                        Rembes / Bocor</option>
                                                    <option value="Gardu Plus">Gardu Plus</option>
                                                </select>
                                            </div>
                                            <div x-show="form.jenis_usulan === 'PPK'"
                                                class="mt-3 p-3 bg-light border rounded">
                                                <label for="ppk_sub_jenis" class="form-label">Detail PPK</label>
                                                <select class="form-select" id="ppk_sub_jenis" name="detail_jenis"
                                                    x-model="form.ppk_sub_jenis">
                                                    <option selected disabled value="">Pilih Detail PPK...</option>
                                                    <option value="PPK Kepentingan Publik">PPK Kepentingan Publik
                                                    </option>
                                                    <option value="PPK Pribadi/Swasta">PPK Pribadi/Swasta</option>
                                                </select>
                                            </div>
                                            <div x-show="form.jenis_usulan === 'Efisiensi'"
                                                class="mt-3 p-3 bg-light border rounded">
                                                <label for="efisiensi_sub" class="form-label">Detail Efisiensi</label>
                                                <select class="form-select" id="efisiensi_sub" name="efisiensi_sub"
                                                    x-model="form.efisiensi_sub">
                                                    <option>Gardu Sisipan</option>
                                                    <option>Up Rating Trafo</option>
                                                    <option>Up Rating SUTM</option>
                                                    <option>Up Rating SUTR</option>
                                                    <option>Pecah Beban Penyulang</option>
                                                    <option>Pembangunan SUTR</option>
                                                </select>
                                            </div>

                                            <div x-show="form.jenis_usulan === 'Pemasaran'"
                                                class="mt-3 p-3 bg-light border rounded">
                                                <label class="form-label fw-bold">Detail Pemasaran</label>
                                                <template x-for="(pemasaran, index) in form.pemasaran_details"
                                                    :key="index">
                                                    <div class="border p-3 rounded mb-3">
                                                        <div
                                                            class="d-flex justify-content-between align-items-center mb-2">
                                                            <h6 class="mb-0">Pemasaran Detail</h6>
                                                            <button type="button" class="btn btn-danger btn-sm"
                                                                @click="form.pemasaran_details.splice(index, 1)"
                                                                x-show="form.pemasaran_details.length > 1"><i
                                                                    class="bi bi-trash"></i></button>
                                                        </div>
                                                        <select class="form-select mb-2"
                                                            :name="'pemasaran_details[' + index + '][pemasaran_sub_jenis]'"
                                                            x-model="pemasaran.pemasaran_sub_jenis">
                                                            <option selected disabled value="">Pilih Detail Pemasaran...
                                                            </option>
                                                            <option value="Perubahan Daya">Perubahan Daya</option>
                                                            <option value="Penyambungan Baru">Penyambungan Baru</option>
                                                            <option value="Penyambungan Sementara">Penyambungan
                                                                Sementara</option>
                                                        </select>
                                                        <div class="mb-2"><input type="text" class="form-control"
                                                                :name="'pemasaran_details[' + index + '][pemasaran_nama]'"
                                                                placeholder="Nama Pemohon (Perorangan/Perusahaan/Instansi)"
                                                                x-model="pemasaran.pemasaran_nama"></div>
                                                        <div class="row g-2 mb-2">
                                                            <template
                                                                x-if="pemasaran.pemasaran_sub_jenis === 'Perubahan Daya'">
                                                                <div class="col-md-4">
                                                                    <div class="input-group">
                                                                        <input type="number" class="form-control"
                                                                            :name="'pemasaran_details[' + index + '][pemasaran_daya_awal]'"
                                                                            placeholder="Daya Awal"
                                                                            x-model="pemasaran.pemasaran_daya_awal">
                                                                        <span class="input-group-text">VA</span>
                                                                    </div>
                                                                </div>
                                                            </template>
                                                            <div
                                                                :class="pemasaran.pemasaran_sub_jenis === 'Perubahan Daya' ? 'col-md-4' : 'col-md-8'">
                                                                <div class="input-group">
                                                                    <input type="number" class="form-control"
                                                                        :name="'pemasaran_details[' + index + '][pemasaran_daya_akhir]'"
                                                                        :placeholder="pemasaran.pemasaran_sub_jenis === 'Perubahan Daya' ? 'Daya Akhir' : 'Daya'"
                                                                        x-model="pemasaran.pemasaran_daya_akhir">
                                                                    <span class="input-group-text">VA</span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="input-group">
                                                                    <input type="number" class="form-control"
                                                                        :name="'pemasaran_details[' + index + '][jumlah_pelanggan]'"
                                                                        placeholder="Jumlah Pelanggan"
                                                                        x-model="pemasaran.jumlah_pelanggan">
                                                                    <span class="input-group-text">Pelanggan</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </template>
                                                <button type="button" class="btn btn-outline-primary btn-sm"
                                                    @click="form.pemasaran_details.push({ pemasaran_sub_jenis: '', pemasaran_nama: '', pemasaran_daya_awal: '', pemasaran_daya_akhir: '', jumlah_pelanggan: '' })">
                                                    <i class="bi bi-plus"></i> Tambah Detail Pemasaran
                                                </button>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="nama_usulan" class="form-label fw-bold">
                                                3. Nama Usulan <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" id="nama_usulan" name="nama_usulan" class="form-control"
                                                value="{{ old('nama_usulan', $usulan->nama_usulan) }}"
                                                placeholder="Masukkan Nama Usulan..." required>
                                        </div>

                                        <div class="mb-4">
                                            <label for="prioritas" class="form-label fw-bold">4. Prioritas Atensi <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select" id="prioritas" name="prioritas"
                                                x-model="form.prioritas" required>
                                                <option selected disabled value="">Pilih Prioritas...</option>
                                                <option value="Internal">Internal</option>
                                                <option value="External">External</option>
                                                <option value="No Atensi">Tanpa Atensi</option>
                                            </select>
                                            <div x-show="form.prioritas === 'Internal' || form.prioritas === 'External'"
                                                class="mt-3 p-3 bg-light border rounded">
                                                <label class="form-label fw-bold">Detail Atensi (Opsional)</label>
                                                <input type="text" name="permohonan_nama" class="form-control mb-2"
                                                    placeholder="Isi Nama Perusahaan/Pemohon"
                                                    x-model="form.permohonan_nama">
                                                <textarea class="form-control" name="permohonan_uraian" rows="3"
                                                    placeholder="Isi Uraian Keluhan/Permohonan"
                                                    x-model="form.permohonan_uraian"></textarea>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="manfaat_usulan" class="form-label fw-bold">
                                                5. Manfaat Usulan <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select" id="manfaat_usulan" name="manfaat_usulan"
                                                x-model="form.manfaat_usulan" required>
                                                <option disabled value="">Pilih Manfaat Usulan...</option>
                                                <option value="5">Sangat Bermanfaat</option>
                                                <option value="4">Bermanfaat</option>
                                                <option value="3">Cukup Bermanfaat</option>
                                                <option value="2">Kurang Bermanfaat</option>
                                                <option value="1">Tidak Bermanfaat</option>
                                            </select>
                                        </div>

                                        <div class="mb-4">
                                            <label for="program_pemerintah" class="form-label fw-bold">
                                                6. Program Pemerintah <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select" id="program_pemerintah"
                                                name="program_pemerintah" x-model="form.program_pemerintah" required>
                                                <option disabled value="">Pilih Program Pemerintah...</option>
                                                <option value="5">Program Nasional</option>
                                                <option value="4">Program Provinsi</option>
                                                <option value="3">Program Kabupaten</option>
                                                <option value="2">Program Pendukung</option>
                                                <option value="1">Tidak Termasuk Program</option>
                                            </select>
                                        </div>

                                        <div class="d-flex justify-content-end">
                                            <button type="button" class="btn btn-primary" @click="currentStep = 2"
                                                :disabled="!isStep1Valid()">Berikutnya <i
                                                    class="bi bi-arrow-right"></i></button>
                                        </div>
                                    </div>

                                    {{-- ==================== LANGKAH 2: DETAIL & VOLUME ==================== --}}
                                    <div x-show="currentStep === 2">
                                        <h5 class="card-title mb-4">Langkah 2: Detail Lokasi & Volume</h5>
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">7. Detail Lokasi & Teknis <span
                                                    class="text-danger">*</span></label>
                                            <p class="text-muted">Pilih wilayah secara berurutan, lalu lengkapi detail
                                                teknis.</p>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="provinsi" class="form-label">Provinsi</label>
                                                    <select id="provinsi" x-model="selected.province"
                                                        @change="getRegencies" placeholder="Pilih Provinsi..."></select>
                                                    <input type="hidden" name="lokasi_provinsi"
                                                        :value="tomSelect.province.getItem(tomSelect.province.getValue())?.innerText || ''">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="kabupaten" class="form-label">Kabupaten/Kota</label>
                                                    <select id="kabupaten" x-model="selected.regency"
                                                        @change="getDistricts" :disabled="!regions.regencies.length"
                                                        placeholder="Pilih Kabupaten/Kota..."></select>
                                                    <input type="hidden" name="lokasi_kabupaten_kota"
                                                        :value="tomSelect.regency.getItem(tomSelect.regency.getValue())?.innerText || ''">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="kecamatan" class="form-label">Kecamatan</label>
                                                    <select id="kecamatan" x-model="selected.district"
                                                        @change="getVillages" :disabled="!regions.districts.length"
                                                        placeholder="Pilih Kecamatan..."></select>
                                                    <input type="hidden" name="lokasi_kecamatan"
                                                        :value="tomSelect.district.getItem(tomSelect.district.getValue())?.innerText || ''">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="desa" class="form-label">Desa/Kelurahan</label>
                                                    <select id="desa" x-model="selected.village"
                                                        :disabled="!regions.villages.length"
                                                        placeholder="Pilih Desa/Kelurahan..."></select>
                                                    <input type="hidden" name="lokasi_desa"
                                                        :value="tomSelect.village.getItem(tomSelect.village.getValue())?.innerText || ''">
                                                </div>
                                                <div class="col-12">
                                                    <label for="jalan" class="form-label">Jalan</label>
                                                    <input type="text" id="jalan" name="lokasi_jalan"
                                                        class="form-control"
                                                        placeholder="Nama Jalan, Nomor Rumah, RT/RW"
                                                        x-model="selected.jalan"
                                                        value="{{ old('lokasi_jalan', $usulan->lokasi_jalan) }}"
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">8. Volume Usulan</label>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <fieldset class="border p-3 rounded">
                                                        <legend class="fs-6 fw-bold w-auto px-2">JTM</legend>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span class="input-group-text">SUTM
                                                                    Murni</span><input type="number" step="0.01"
                                                                    name="sutm_murni" class="form-control"><span
                                                                    class="input-group-text">KMS</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span class="input-group-text">SUTM
                                                                    Tanpa Tiang</span><input type="number" step="0.01"
                                                                    name="sutm_tanpa_tiang" class="form-control"><span
                                                                    class="input-group-text">KMS</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">SKTM</span><input
                                                                    type="number" step="0.01" name="sktm"
                                                                    class="form-control"><span
                                                                    class="input-group-text">KMS</span></div>
                                                        </div>
                                                        <div>
                                                            <div class="input-group"><span
                                                                    class="input-group-text">MVTIC</span><input
                                                                    type="number" step="0.01" name="mvtc"
                                                                    class="form-control"><span
                                                                    class="input-group-text">KMS</span></div>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <fieldset class="border p-3 rounded">
                                                        <legend class="fs-6 fw-bold w-auto px-2">JTR</legend>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span class="input-group-text">SUTR
                                                                    Murni</span><input type="number" step="0.01"
                                                                    name="sutr_murni" class="form-control"
                                                                    x-model="form.volume_usulan.sutr_murni"><span
                                                                    class="input-group-text">KMS</span></div>
                                                        </div>
                                                        <div>
                                                            <div class="input-group"><span class="input-group-text">SUTR
                                                                    Tanpa Tiang</span><input type="number" step="0.01"
                                                                    name="sutr_tanpa_tiang" class="form-control"
                                                                    x-model="form.volume_usulan.sutr_tanpa_tiang"><span
                                                                    class="input-group-text">KMS</span></div>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <fieldset class="border p-3 rounded">
                                                        <legend class="fs-6 fw-bold w-auto px-2">Tiang</legend>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Tiang TM</span><input
                                                                    type="number" name="tiang_tm" class="form-control"
                                                                    x-model="form.volume_usulan.tiang_tm"><span
                                                                    class="input-group-text">BTG</span></div>
                                                        </div>
                                                        <div>
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Tiang TR</span><input
                                                                    type="number" name="tiang_tr" class="form-control"
                                                                    x-model="form.volume_usulan.tiang_tr"><span
                                                                    class="input-group-text">BTG</span></div>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <fieldset class="border p-3 rounded">
                                                        <legend class="fs-6 fw-bold w-auto px-2 mb-2 d-block">
                                                            Gardu/Trafo</legend>
                                                        <div class="d-flex flex-column gap-2">
                                                            <template x-for="(trafo, index) in form.trafos"
                                                                :key="index">
                                                                <div class="row g-2 mb-2 align-items-center">
                                                                    <div class="col-md-6">
                                                                        <div class="input-group">
                                                                            <span class="input-group-text">Gardu</span>
                                                                            <input type="number"
                                                                                :name="'trafos[' + index + '][gardu]'"
                                                                                class="form-control"
                                                                                x-model="trafo.gardu">
                                                                            <span class="input-group-text">Set</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="input-group">
                                                                            <span class="input-group-text">Jumlah
                                                                                Trafo</span>
                                                                            <input type="number"
                                                                                :name="'trafos[' + index + '][jumlah]'"
                                                                                class="form-control"
                                                                                x-model="trafo.jumlah">
                                                                            <span class="input-group-text">Unit</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="input-group">
                                                                            <span
                                                                                class="input-group-text">Kapasitas</span>
                                                                            <input type="number" step="0.01"
                                                                                :name="'trafos[' + index + '][kapasitas]'"
                                                                                class="form-control"
                                                                                x-model="trafo.kapasitas">
                                                                            <span class="input-group-text">KVA</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-12 text-end">
                                                                        <button type="button"
                                                                            class="btn btn-danger btn-sm"
                                                                            @click="form.trafos.splice(index, 1)"
                                                                            x-show="form.trafos.length > 1">
                                                                            <i class="bi bi-trash"></i> Hapus
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </template>
                                                        </div>
                                                        <button type="button"
                                                            class="btn btn-outline-primary btn-sm mt-2"
                                                            @click="form.trafos.push({ gardu: '', jumlah: '', kapasitas: '' })">
                                                            <i class="bi bi-plus"></i> Tambah Gardu/Trafo
                                                        </button>
                                                    </fieldset>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <fieldset class="border p-3 rounded">
                                                        <legend class="fs-6 fw-bold w-auto px-2">GH (Gardu Hubung)
                                                        </legend>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Dimensi X</span><input
                                                                    type="number" step="0.01" name="gh_dimensi_x"
                                                                    class="form-control"
                                                                    x-model="form.gh_dimensi_x"><span
                                                                    class="input-group-text">Meter</span></div>
                                                        </div>
                                                        <div>
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Dimensi Y</span><input
                                                                    type="number" step="0.01" name="gh_dimensi_y"
                                                                    class="form-control"
                                                                    x-model="form.gh_dimensi_y"><span
                                                                    class="input-group-text">Meter</span></div>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <fieldset class="border p-3 rounded">
                                                        <legend class="fs-6 fw-bold w-auto px-2">Kubikel</legend>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Incoming</span><input
                                                                    type="number" name="kubikel_incoming"
                                                                    class="form-control"
                                                                    x-model="form.kubikel_incoming"><span
                                                                    class="input-group-text">Cell</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Outgoing</span><input
                                                                    type="number" name="kubikel_outgoing"
                                                                    class="form-control"
                                                                    x-model="form.kubikel_outgoing"><span
                                                                    class="input-group-text">Cell</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Metering</span><input
                                                                    type="number" name="kubikel_metering"
                                                                    class="form-control"
                                                                    x-model="form.kubikel_metering"><span
                                                                    class="input-group-text">Cell</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Coupling</span><input
                                                                    type="number" name="kubikel_coupling"
                                                                    class="form-control"
                                                                    x-model="form.kubikel_coupling"><span
                                                                    class="input-group-text">Cell</span></div>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <fieldset class="border p-3 rounded">
                                                        <legend class="fs-6 fw-bold w-auto px-2">Keypoint</legend>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Recloser</span><input
                                                                    type="number" name="keypoint_recloser"
                                                                    class="form-control"
                                                                    x-model="form.keypoint_recloser"><span
                                                                    class="input-group-text">Set</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">PMCB</span><input
                                                                    type="number" name="keypoint_pmcb"
                                                                    class="form-control"
                                                                    x-model="form.keypoint_pmcb"><span
                                                                    class="input-group-text">Set</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">LBS-FI</span><input
                                                                    type="number" name="keypoint_lbs_fi"
                                                                    class="form-control"
                                                                    x-model="form.keypoint_lbs_fi"><span
                                                                    class="input-group-text">Set</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">MOF</span><input
                                                                    type="number" name="keypoint_mof"
                                                                    class="form-control"
                                                                    x-model="form.keypoint_mof"><span
                                                                    class="input-group-text">Set</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span class="input-group-text">LBS
                                                                    Three Ways</span><input type="number"
                                                                    name="keypoint_lbs_three_ways" class="form-control"
                                                                    x-model="form.keypoint_lbs_three_ways"><span
                                                                    class="input-group-text">Set</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span class="input-group-text">ACOS
                                                                    TM</span><input type="number"
                                                                    name="keypoint_acos_tm" class="form-control"
                                                                    x-model="form.keypoint_acos_tm"><span
                                                                    class="input-group-text">Set</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">FIOHL</span><input
                                                                    type="number" name="keypoint_fiohl"
                                                                    class="form-control"
                                                                    x-model="form.keypoint_fiohl"><span
                                                                    class="input-group-text">Titik</span></div>
                                                        </div>
                                                        <div class="row g-2 mb-2">
                                                            <div class="col-md-6">
                                                                <div class="input-group">
                                                                    <span class="input-group-text">AVR</span>
                                                                    <input type="number" name="keypoint_avr_unit"
                                                                        class="form-control"
                                                                        x-model="form.keypoint_avr_unit">
                                                                    <span class="input-group-text">Unit</span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="input-group">
                                                                    <span class="input-group-text">AVR</span>
                                                                    <input type="number" name="keypoint_avr_kva"
                                                                        class="form-control"
                                                                        x-model="form.keypoint_avr_kva">
                                                                    <span class="input-group-text">KVA</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row g-2">
                                                            <div class="col-md-6">
                                                                <div class="input-group">
                                                                    <span class="input-group-text">Kapasitor</span>
                                                                    <input type="number" name="keypoint_kapasitor_unit"
                                                                        class="form-control"
                                                                        x-model="form.keypoint_kapasitor_unit">
                                                                    <span class="input-group-text">Unit</span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="input-group">
                                                                    <span class="input-group-text">Kapasitor</span>
                                                                    <input type="number" name="keypoint_kapasitor_kvar"
                                                                        class="form-control"
                                                                        x-model="form.keypoint_kapasitor_kvar">
                                                                    <span class="input-group-text">KVAR</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <fieldset class="border p-3 rounded">
                                                        <legend class="fs-6 fw-bold w-auto px-2">Komponen</legend>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Isolator Tumpu</span><input
                                                                    type="number" name="komponen_isolator_tumpu"
                                                                    class="form-control"
                                                                    x-model="form.komponen_isolator_tumpu"><span
                                                                    class="input-group-text">Set</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Isolator Tarik</span><input
                                                                    type="number" name="komponen_isolator_tarik"
                                                                    class="form-control"
                                                                    x-model="form.komponen_isolator_tarik"><span
                                                                    class="input-group-text">Set</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">PHBTR 2
                                                                    Jurusan</span><input type="number"
                                                                    name="komponen_phbtr_2_jurusan" class="form-control"
                                                                    x-model="form.komponen_phbtr_2_jurusan"><span
                                                                    class="input-group-text">Bh</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">PHBTR 4
                                                                    Jurusan</span><input type="number"
                                                                    name="komponen_phbtr_4_jurusan" class="form-control"
                                                                    x-model="form.komponen_phbtr_4_jurusan"><span
                                                                    class="input-group-text">Bh</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span class="input-group-text">ACOS
                                                                    TR</span><input type="number"
                                                                    name="komponen_acos_tr" class="form-control"
                                                                    x-model="form.komponen_acos_tr"><span
                                                                    class="input-group-text">Set</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">FCO</span><input
                                                                    type="number" name="komponen_fco"
                                                                    class="form-control"
                                                                    x-model="form.komponen_fco"><span
                                                                    class="input-group-text">Set</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Lighting
                                                                    Arrester</span><input type="number"
                                                                    name="komponen_lighting_arrester"
                                                                    class="form-control"
                                                                    x-model="form.komponen_lighting_arrester"><span
                                                                    class="input-group-text">Set</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">GSW</span><input
                                                                    type="number" name="komponen_gsw"
                                                                    class="form-control"
                                                                    x-model="form.komponen_gsw"><span
                                                                    class="input-group-text">Kms</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">CLD</span><input
                                                                    type="number" name="komponen_cld"
                                                                    class="form-control"
                                                                    x-model="form.komponen_cld"><span
                                                                    class="input-group-text">Set</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Ground Rod /
                                                                    Arde</span><input type="number"
                                                                    name="komponen_ground_rod" class="form-control"
                                                                    x-model="form.komponen_ground_rod"><span
                                                                    class="input-group-text">Btg</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Conductor Cover / Tree
                                                                    Guard</span><input type="number"
                                                                    name="komponen_conductor_cover" class="form-control"
                                                                    x-model="form.komponen_conductor_cover"><span
                                                                    class="input-group-text">Bh</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Cover Isolator</span><input
                                                                    type="number" name="komponen_cover_isolator"
                                                                    class="form-control"
                                                                    x-model="form.komponen_cover_isolator"><span
                                                                    class="input-group-text">Bh</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Cover FCO</span><input
                                                                    type="number" name="komponen_cover_fco"
                                                                    class="form-control"
                                                                    x-model="form.komponen_cover_fco"><span
                                                                    class="input-group-text">Set</span></div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="input-group"><span
                                                                    class="input-group-text">Cover Bushing
                                                                    Trafo</span><input type="number"
                                                                    name="komponen_cover_bushing_trafo"
                                                                    class="form-control"
                                                                    x-model="form.komponen_cover_bushing_trafo"><span
                                                                    class="input-group-text">Set Trafo</span></div>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <button type="button" class="btn btn-outline-secondary"
                                                @click="currentStep = 1"><i class="bi bi-arrow-left"></i>
                                                Sebelumnya</button>
                                            <button type="button" class="btn btn-primary" @click="currentStep = 3"
                                                :disabled="!isStep2Valid()">Berikutnya <i
                                                    class="bi bi-arrow-right"></i></button>
                                        </div>
                                    </div>

                                    {{-- ==================== LANGKAH 3: DOKUMEN ==================== --}}
                                    <div x-show="currentStep === 3">
                                        <h5 class="card-title mb-4">Langkah 3: Dokumen Pendukung</h5>
                                        <div class="mb-4">
                                            <label for="inspeksi" class="form-label fw-bold">9. Hasil Survey & Detail
                                                Teknis</label>
                                            <textarea class="form-control mb-2" id="inspeksi" name="hasil_inspeksi"
                                                rows="4"
                                                placeholder="Uraian hasil survey...">{{ old('hasil_inspeksi', $usulan->hasil_inspeksi) }}</textarea>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="gi" class="form-label">GI</label>
                                                    <input type="text" id="gi" name="gi" class="form-control"
                                                        x-model="form.gi" readonly>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="td" class="form-label">TD</label>
                                                    <input type="text" id="td" name="td" class="form-control"
                                                        x-model="form.td" readonly>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="nama_penyulang" class="form-label">Nama
                                                        Penyulang</label>
                                                    <select id="nama_penyulang" name="nama_penyulang"
                                                        class="form-select" x-model="form.nama_penyulang">
                                                        <option value="">Pilih Penyulang</option>
                                                        <template
                                                            x-for="penyulang in penyulangGarduData[form.ulp]?.penyulang || []"
                                                            :key="penyulang.nama">
                                                            <option :value="penyulang.nama" x-text="penyulang.nama">
                                                            </option>
                                                        </template>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="nama_gardu" class="form-label">Kode Gardu</label>
                                                    <select id="nama_gardu" name="nama_gardu" class="form-select"
                                                        x-model="form.nama_gardu">
                                                        <option value="">Pilih Kode Gardu</option>
                                                        <template
                                                            x-for="gardu in penyulangGarduData[form.ulp]?.gardu || []"
                                                            :key="gardu.kode">
                                                            <option :value="gardu.kode" x-text="gardu.kode"></option>
                                                        </template>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="no_gardu" class="form-label">No Gardu</label>
                                                    <input type="text" id="no_gardu" name="no_gardu"
                                                        class="form-control" x-model="form.no_gardu"
                                                        :class="{ 'is-invalid': !noGarduValidation.valid }"
                                                        list="noGarduOptions">
                                                    <datalist id="noGarduOptions">
                                                        {{-- Options will be populated by AlpineJS --}}
                                                    </datalist>
                                                    <div x-show="!noGarduValidation.valid" class="invalid-feedback"
                                                        x-text="noGarduValidation.message"></div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="tegangan_tr_kv" class="form-label">Tegangan TM Existing
                                                        (kV)</label>
                                                    <input type="text" id="tegangan_tr_kv" name="tegangan_tr_kv"
                                                        class="form-control" x-model="form.tegangan_tr_kv">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="tegangan_tr_volt" class="form-label">Tegangan TR
                                                        Existing (Volt)</label>
                                                    <input type="text" id="tegangan_tr_volt" name="tegangan_tr_volt"
                                                        class="form-control" x-model="form.tegangan_tr_volt">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="beban_tm_existing" class="form-label">Beban TM Existing
                                                        (A)</label>
                                                    <input type="text" id="beban_tm_existing" name="beban_tm_existing"
                                                        class="form-control" x-model="form.beban_tm_existing">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="beban_tr_existing" class="form-label">Beban TR Existing
                                                        (A)</label>
                                                    <input type="text" id="beban_tr_existing" name="beban_tr_existing"
                                                        class="form-control" x-model="form.beban_tr_existing">
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label fw-bold">Koordinat Lokasi</label>
                                                    <template x-for="(koordinat, index) in form.koordinat_lokasi"
                                                        :key="index">
                                                        <div class="row g-2 mb-2 align-items-center">
                                                            <div class="col-md-5">
                                                                <input type="text"
                                                                    :name="'koordinat_lokasi[' + index + '][awal]'"
                                                                    class="form-control" placeholder="Koordinat Awal"
                                                                    x-model="koordinat.awal">
                                                            </div>
                                                            <div class="col-md-5">
                                                                <input type="text"
                                                                    :name="'koordinat_lokasi[' + index + '][akhir]'"
                                                                    class="form-control" placeholder="Koordinat Akhir"
                                                                    x-model="koordinat.akhir">
                                                            </div>
                                                            <div class="col-md-2 text-end">
                                                                <button type="button" class="btn btn-danger btn-sm"
                                                                    @click="form.koordinat_lokasi.splice(index, 1)"
                                                                    x-show="form.koordinat_lokasi.length > 1">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>
                                                    <button type="button" class="btn btn-outline-primary btn-sm"
                                                        @click="form.koordinat_lokasi.push({ awal: '', akhir: '' })">
                                                        <i class="bi bi-plus"></i> Tambah Koordinat
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">10. Dokumen Usulan</label>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="gambar_gis" class="form-label">Gambar GIS</label>
                                                        @if($usulan->path_gambar_gis)
                                                            <div class="mb-2">
                                                                <a href="{{ route('usulan.gis', $usulan->id) }}"
                                                                    target="_blank" class="btn btn-sm btn-outline-primary">
                                                                    Lihat File GIS Lama
                                                                </a>
                                                            </div>
                                                        @endif
                                                        <input class="form-control" type="file" id="gambar_gis"
                                                            name="gambar_gis"
                                                            accept="image/*,application/pdf,.doc,.docx">
                                                        <small class="text-muted">File: .jpg, .png, .pdf, .doc, .docx.
                                                            maks 2MB.</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="gambar_sincal" class="form-label">Gambar/Perhitungan
                                                            SINCAL</label>
                                                        <input class="form-control" type="file" id="gambar_sincal"
                                                            name="gambar_sincal"
                                                            accept="image/*,application/pdf,.doc,.docx">
                                                        <small class="text-muted">File: .jpg, .png, .pdf, .doc, .docx.
                                                            maks 2MB.</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="gambar_visio" class="form-label">Gambar
                                                            Visio/CAD/Lainnya</label>
                                                        <input class="form-control" type="file" id="gambar_visio"
                                                            name="gambar_visio"
                                                            accept="image/*,application/pdf,.doc,.docx">
                                                        <small class="text-muted">File: .jpg, .png, .pdf, .doc, .docx.
                                                            maks 2MB.</small>
                                                    </div>
                                                </div>
                                            </div> <!-- Closes the row div for gambar_gis, sincal, visio -->
                                            <small class="text-danger d-block mb-3">
                                                Wajib mengunggah minimal salah satu dari tiga dokumen di atas (GIS,
                                                SINCAL, atau Visio/CAD) sesuai ketentuan.
                                                <i class="bi bi-info-circle-fill text-primary" style="cursor:pointer;"
                                                    onclick="showKetentuan()"></i>
                                            </small>

                                            <div class="mb-3">
                                                <label for="data_eam_maximo" class="form-label">Data EAM Maximo / APKT /
                                                    Lainnya (Opsional)</label>
                                                <input class="form-control" type="file" id="data_eam_maximo"
                                                    name="data_eam_maximo" accept="image/*,application/pdf,.doc,.docx">
                                                <small class="text-muted">Opsional. File: .jpg, .png, .pdf, .doc, .docx.
                                                    maks 2MB.</small>
                                            </div>

                                            <div class="mb-3"><label for="surat_pendukung" class="form-label">Surat
                                                    Pendukung (Opsional)</label><input class="form-control" type="file"
                                                    id="surat_pendukung" name="surat_pendukung"><small
                                                    class="text-muted">Opsional, maks. 2MB.</small></div>
                                            <div class="mb-3"><label for="dokumentasi" class="form-label">Dokumentasi
                                                    Lapangan (Opsional)</label><input class="form-control" type="file"
                                                    id="dokumentasi" name="dokumentasi"><small
                                                    class="text-muted">Opsional, maks. 2MB.</small></div>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <button type="button" class="btn btn-outline-secondary"
                                                @click="currentStep = 2"><i class="bi bi-arrow-left"></i>
                                                Sebelumnya</button>
                                            <button type="button" id="submit-btn" class="btn btn-primary px-4"
                                                :disabled="!noGarduValidation.valid"><i class="bi bi-save"></i> Simpan
                                                Perubahan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
            const popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl)
            });

            const duplicateModal = new bootstrap.Modal(document.getElementById('duplicateLocationModal'));
            const validationModal = new bootstrap.Modal(document.getElementById('validationErrorModal'));
            const confirmSubmitBtn = document.getElementById('confirm-submit-btn');
            const form = document.getElementById('usulan-form');

            function validateFiles() {
                const gambarGis = document.getElementById('gambar_gis').files;
                const gambarSincal = document.getElementById('gambar_sincal').files;
                const gambarVisio = document.getElementById('gambar_visio').files;
                const dataEamMaximo = document.getElementById('data_eam_maximo').files;
                const suratPendukung = document.getElementById('surat_pendukung').files;
                const dokumentasi = document.getElementById('dokumentasi').files;
                const maxSize = 2 * 1024 * 1024; // 2MB (Temporarily set, will adjust after checking server limits)
                const hasOldFile =
                    "{{ $usulan->path_gambar_gis }}" ||
                    "{{ $usulan->path_gambar_sincal }}" ||
                    "{{ $usulan->path_gambar_visio }}";

                if (
                    gambarGis.length === 0 &&
                    gambarSincal.length === 0 &&
                    gambarVisio.length === 0 &&
                    !hasOldFile
                ) {
                    document.getElementById('validationErrorModalBody').innerText =
                        'Wajib mengunggah minimal salah satu dari tiga dokumen: Gambar GIS, Gambar/Perhitungan SINCAL, atau Gambar Visio/CAD/Lainnya.';

                    validationModal.show();
                    return false;
                }

                const filesToValidate = [
                    { file: gambarGis, name: 'Gambar GIS' },
                    { file: gambarSincal, name: 'Gambar/Perhitungan SINCAL' },
                    { file: gambarVisio, name: 'Gambar Visio/CAD/Lainnya' },
                    { file: dataEamMaximo, name: 'Data EAM Maximo / APKT / Lainnya' },
                    { file: suratPendukung, name: 'Surat Pendukung' },
                    { file: dokumentasi, name: 'Dokumentasi Lapangan' }
                ];

                for (const item of filesToValidate) {
                    if (item.file.length > 0 && item.file[0].size > maxSize) {
                        document.getElementById('validationErrorModalBody').innerText = `Ukuran file ${item.name} tidak boleh melebihi ${maxSize / (1024 * 1024)}MB. Silakan kurangi ukuran file atau hubungi administrator server untuk meningkatkan batas ukuran upload.`;
                        validationModal.show();
                        return false;
                    }
                }

                return true;
            }

            document.getElementById('submit-btn').addEventListener('click', function (e) {
                e.preventDefault();

                if (!validateFiles()) {
                    return;
                }
                form.submit();
            });

            confirmSubmitBtn.addEventListener('click', function () {
                document.getElementById('is_duplicate').value = '1';
                form.submit();
            });
        });

        function usulanForm() {
            return {
                currentStep: 1,
                noGarduValidation: {
                    valid: true,
                    message: ''
                },
                penyulangGarduData: {
                    'ULP Indralaya': {
                        penyulang: [
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #1-60 MVA', nama: 'Dieng' },
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #1-60 MVA', nama: 'Kinibalu' },
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #1-60 MVA', nama: 'Kelud' },
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #1-60 MVA', nama: 'Seminung' },
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #1-60 MVA', nama: 'Galunggung' },
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #2-60 MVA', nama: 'Krakatau' },
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #2-60 MVA', nama: 'Merapi' },
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #2-60 MVA', nama: 'Semeru' },
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #2-60 MVA', nama: 'Kawi' },
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #2-60 MVA', nama: 'Kerinci' },
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #3-60 MVA', nama: 'Merbabu' },
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #3-60 MVA', nama: 'Rinjani' },
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #3-60 MVA', nama: 'Singgalang' },
                        ],
                        gardu: [
                            { kode: 'PI', min: 1, max: 2000, digits: 4 },
                            { kode: 'PIX', min: 1, max: 999, digits: 3 }
                        ]
                    },
                    'ULP Prabumulih': {
                        penyulang: [
                            { gi: 'GI PRABUMULIH 2 X 60 MVA + 1 X 30 MVA', td: 'TD #1-60 MVA', nama: 'Cut Mutia' },
                            { gi: 'GI PRABUMULIH 2 X 60 MVA + 1 X 30 MVA', td: 'TD #1-60 MVA', nama: 'Cut Nyak Dien' },
                            { gi: 'GI PRABUMULIH 2 X 60 MVA + 1 X 30 MVA', td: 'TD #1-60 MVA', nama: 'Dewi Sartika' },
                            { gi: 'GI PRABUMULIH 2 X 60 MVA + 1 X 30 MVA', td: 'TD #1-60 MVA', nama: 'Herlina' },
                            { gi: 'GI PRABUMULIH 2 X 60 MVA + 1 X 30 MVA', td: 'TD #1-60 MVA', nama: 'Teuku Umar' },
                            { gi: 'GI PRABUMULIH 2 X 60 MVA + 1 X 30 MVA', td: 'TD #1-60 MVA', nama: 'Pattimura' },
                            { gi: 'GI PRABUMULIH 2 X 60 MVA + 1 X 30 MVA', td: 'TD #1-60 MVA', nama: 'Diponegoro' },
                            { gi: 'GI PRABUMULIH 2 X 60 MVA + 1 X 30 MVA', td: 'TD #2-30 MVA', nama: 'Ekspress Kartini' },
                            { gi: 'GI PRABUMULIH 2 X 60 MVA + 1 X 30 MVA', td: 'TD #2-30 MVA', nama: 'Fatmawati' },
                            { gi: 'GI PRABUMULIH 2 X 60 MVA + 1 X 30 MVA', td: 'TD #3-60 MVA', nama: 'Dewantara' },
                            { gi: 'PLTMG EPE 2 x 6 MVA', td: 'TD #', nama: 'Amalindo' },
                            { gi: 'PLTMG EPE 2 x 6 MVA', td: 'TD #', nama: 'Jaguar' },
                            { gi: 'PLTMG EPE 2 x 6 MVA', td: 'TD #', nama: 'Lexus' },
                            { gi: 'PLTMG EPE 2 x 6 MVA', td: 'TD #', nama: 'Ferari' },
                            { gi: 'GI SIMPANG TIGA 3 X 60 MVA', td: 'TD #3-60 MVA', nama: 'Merapi' },
                            { gi: 'PLTU BATURAJA', td: 'TD #', nama: 'Ukulele' },
                            { gi: 'PLTU BATURAJA', td: 'TD #', nama: 'Gambus' },
                        ],
                        gardu: [
                            { kode: 'LE', min: 1, max: 2000, digits: 4 },
                            { kode: 'LEX', min: 1, max: 999, digits: 3 }
                        ]
                    },
                    'ULP Kayu Agung': {
                        penyulang: [
                            { gi: 'GI KAYUAGUNG 1X60 MVA', td: 'TD #1-60 MVA', nama: 'Sanur' },
                            { gi: 'GI KAYUAGUNG 1X60 MVA', td: 'TD #1-60 MVA', nama: 'Pangandaran' },
                            { gi: 'GI KAYUAGUNG 1X60 MVA', td: 'TD #1-60 MVA', nama: 'Carita' },
                            { gi: 'GI KAYUAGUNG 1X60 MVA', td: 'TD #1-60 MVA', nama: 'Jimbaran' },
                            { gi: 'GI KAYUAGUNG 1X60 MVA', td: 'TD #1-60 MVA', nama: 'Ancol' },
                            { gi: 'GI KAYUAGUNG 1X60 MVA', td: 'TD #1-60 MVA', nama: 'Anyer' },
                            { gi: 'GI KAYUAGUNG 1X60 MVA', td: 'TD #1-60 MVA', nama: 'Parangtritis' },
                            { gi: 'GI KAYUAGUNG 1X60 MVA', td: 'TD #1-60 MVA', nama: 'Sukamade' },
                            { gi: 'GI SEI KEDUKAN', td: 'TD #', nama: 'Tenggiri' },
                        ],
                        gardu: [
                            { kode: 'PE', min: 1, max: 2000, digits: 4 },
                            { kode: 'PEX', min: 1, max: 999, digits: 3 }
                        ]
                    },
                    'ULP Tugu Mulyo': {
                        penyulang: [
                            { gi: 'GI Gumawang 1x60 MVA + 2x30 MVA', td: 'TD #1-60 MVA', nama: 'Kencur' },
                            { gi: 'GI Gumawang 1x60 MVA + 2x30 MVA', td: 'TD #1-60 MVA', nama: 'Jahe' },
                            { gi: 'GI Gumawang 1x60 MVA + 2x30 MVA', td: 'TD #1-60 MVA', nama: 'Laos' },
                            { gi: 'GI Gumawang 1x60 MVA + 2x30 MVA', td: 'TD #1-60 MVA', nama: 'Lempuyang' },

                            { gi: 'GI Gumawang 1x60 MVA + 2x30 MVA', td: 'TD #2-30 MVA', nama: 'Cabe' },
                            { gi: 'GI Gumawang 1x60 MVA + 2x30 MVA', td: 'TD #2-30 MVA', nama: 'Ketumbar' },
                            { gi: 'GI Gumawang 1x60 MVA + 2x30 MVA', td: 'TD #2-30 MVA', nama: 'Merica' },

                            { gi: 'GI Gumawang 1x60 MVA + 2x30 MVA', td: 'TD #3-30 MVA', nama: 'Selasih' },
                            { gi: 'GI Gumawang 1x60 MVA + 2x30 MVA', td: 'TD #3-30 MVA', nama: 'Bawang' },

                            { gi: 'GI Dipasena 1x60 MVA', td: 'TD #1-60 MVA', nama: 'DPS14' }
                        ],
                        gardu: [
                            { kode: 'PJ', min: 1, max: 2000, digits: 4 },
                            { kode: 'PJX', min: 1, max: 999, digits: 3 },
                            { kode: 'PJXX', min: 1, max: 999, digits: 3 }
                        ]
                    }
                },
                form: {
                    ulp: '{{ old("ulp", $usulan->ulp) }}',
                    jenis_usulan: '{{ old("jenis_usulan", $usulan->jenis_usulan) }}',
                    keandalan_sub_jenis: '{{ old("detail_jenis", $usulan->detail_jenis) }}',
                    ppk_sub_jenis: '{{ old("detail_jenis", $usulan->detail_jenis) }}',
                    efisiensi_sub: '{{ old("efisiensi_sub", $usulan->efisiensi_sub) }}',
                    pemasaran_details: [{ pemasaran_sub_jenis: '', pemasaran_nama: '', pemasaran_daya_awal: '', pemasaran_daya_akhir: '', jumlah_pelanggan: '' }],
                    prioritas: '{{ old("prioritas", $usulan->prioritas) }}',
                    manfaat_usulan: '{{ old("manfaat_usulan", $usulan->manfaat_usulan) }}',
                    program_pemerintah: '{{ old("program_pemerintah", $usulan->program_pemerintah) }}',
                    permohonan_nama: '{{ old("permohonan_nama", $usulan->permohonan_nama) }}',
                    permohonan_uraian: '{{ old("permohonan_uraian", $usulan->permohonan_uraian) }}',
                    nama_penyulang: '{{ old("nama_penyulang", $usulan->nama_penyulang) }}',
                    gi: '{{ old("gi", $usulan->gi) }}',
                    td: '{{ old("td", $usulan->td) }}',
                    nama_gardu: '{{ old("nama_gardu", $usulan->nama_gardu) }}',
                    no_gardu: '{{ old("no_gardu", $usulan->no_gardu) }}',
                    tegangan_tr_volt: '{{ old("tegangan_tr_volt", $usulan->tegangan_tr_volt) }}',
                    tegangan_tr_kv: '{{ old("tegangan_tr_kv", $usulan->tegangan_tr_kv) }}',
                    koordinat_lokasi: [{ awal: '', akhir: '' }],
                    gh_dimensi_x: '{{ old("gh_dimensi_x", $usulan->gh_dimensi_x) }}',
                    gh_dimensi_y: '{{ old("gh_dimensi_y", $usulan->gh_dimensi_y) }}',
                    kubikel_incoming: '{{ old("kubikel_incoming", $usulan->kubikel_incoming) }}',
                    kubikel_outgoing: '{{ old("kubikel_outgoing", $usulan->kubikel_outgoing) }}',
                    kubikel_coupling: '{{ old("kubikel_coupling", $usulan->kubikel_coupling) }}',
                    kubikel_metering: '{{ old("kubikel_metering", $usulan->kubikel_metering) }}',
                    keypoint_recloser: '{{ old("keypoint_recloser") }}',
                    keypoint_pmcb: '{{ old("keypoint_pmcb") }}',
                    keypoint_lbs_fi: '{{ old("keypoint_lbs_fi") }}',
                    keypoint_lbs_three_ways: '{{ old("keypoint_lbs_three_ways") }}',
                    keypoint_acos_tm: '{{ old("keypoint_acos_tm") }}',
                    keypoint_fiohl: '{{ old("keypoint_fiohl") }}',
                    keypoint_mof: '{{ old("keypoint_mof") }}',
                    keypoint_avr_unit: '{{ old("keypoint_avr_unit") }}',
                    keypoint_avr_kva: '{{ old("keypoint_avr_kva") }}',
                    keypoint_kapasitor_unit: '{{ old("keypoint_kapasitor_unit") }}',
                    keypoint_kapasitor_kvar: '{{ old("keypoint_kapasitor_kvar") }}',
                    komponen_isolator_tumpu: '{{ old("komponen_isolator_tumpu") }}',
                    komponen_isolator_tarik: '{{ old("komponen_isolator_tarik") }}',
                    komponen_phbtr_2_jurusan: '{{ old("komponen_phbtr_2_jurusan") }}',
                    komponen_phbtr_4_jurusan: '{{ old("komponen_phbtr_4_jurusan") }}',
                    komponen_acos_tr: '{{ old("komponen_acos_tr") }}',
                    komponen_fco: '{{ old("komponen_fco") }}',
                    komponen_lighting_arrester: '{{ old("komponen_lighting_arrester") }}',
                    komponen_gsw: '{{ old("komponen_gsw") }}',
                    komponen_cld: '{{ old("komponen_cld") }}',
                    komponen_ground_rod: '{{ old("komponen_ground_rod") }}',
                    komponen_conductor_cover: '{{ old("komponen_conductor_cover") }}',
                    komponen_cover_isolator: '{{ old("komponen_cover_isolator") }}',
                    komponen_cover_fco: '{{ old("komponen_cover_fco") }}',
                    komponen_cover_bushing_trafo: '{{ old("komponen_cover_bushing_trafo") }}',
                    trafos: [{ gardu: '', jumlah: '', kapasitas: '' }],
                },
                regions: {
                    provinces: [],
                    regencies: [],
                    districts: [],
                    villages: [],
                },
                selected: {
                    province: '{{ old("lokasi_provinsi", $usulan->lokasi_provinsi) }}',
                    regency: '{{ old("lokasi_kabupaten_kota", $usulan->lokasi_kabupaten_kota) }}',
                    district: '{{ old("lokasi_kecamatan", $usulan->lokasi_kecamatan) }}',
                    village: '{{ old("lokasi_desa", $usulan->lokasi_desa) }}',
                    jalan: '{{ old("lokasi_jalan", $usulan->lokasi_jalan) }}',
                },
                tomSelect: {
                    province: null,
                    regency: null,
                    district: null,
                    village: null,
                },
                async init() {
                    const createTomSelect = (id, placeholder) => {
                        return new TomSelect(id, {
                            create: false,
                            placeholder: placeholder,
                            sortField: {
                                field: "text",
                                direction: "asc"
                            }
                        });
                    };

                    this.tomSelect.province = createTomSelect('#provinsi', 'Pilih Provinsi...');
                    this.tomSelect.regency = createTomSelect('#kabupaten', 'Pilih Kabupaten/Kota...');
                    this.tomSelect.district = createTomSelect('#kecamatan', 'Pilih Kecamatan...');
                    this.tomSelect.village = createTomSelect('#desa', 'Pilih Desa/Kelurahan...');

                    this.tomSelect.regency.disable();
                    this.tomSelect.district.disable();
                    this.tomSelect.village.disable();

                    this.validateNoGardu();
                    this.$watch('form.nama_penyulang', (value) => {
                        const selectedPenyulang = (this.penyulangGarduData[this.form.ulp]?.penyulang || []).find(p => p.nama === value);
                        if (selectedPenyulang) {
                            this.form.gi = selectedPenyulang.gi;
                            this.form.td = selectedPenyulang.td;
                        } else {
                            this.form.gi = '';
                            this.form.td = '';
                        }
                    });
                    this.$watch('form.no_gardu', () => this.validateNoGardu());
                    this.$watch('form.nama_gardu', (value) => {
                        this.validateNoGardu();

                        const datalist = document.getElementById('noGarduOptions');
                        datalist.innerHTML = ''; // Clear previous options

                        const ulp = this.form.ulp;
                        const kodeGardu = value;

                        if (!ulp || !kodeGardu) return;

                        const garduRules = (this.penyulangGarduData[ulp]?.gardu || []).find(g => g.kode === kodeGardu);

                        if (!garduRules) return;

                        // To avoid performance issues with very large ranges
                        if (garduRules.max - garduRules.min > 3000) return;

                        for (let i = garduRules.min; i <= garduRules.max; i++) {
                            const option = document.createElement('option');
                            option.value = String(i).padStart(garduRules.digits, '0');
                            datalist.appendChild(option);
                        }
                    });

                    const response = await fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
                    const data = await response.json();
                    const allowedProvinceIds = ["15", "16", "17"];
                    const filteredProvinces = data.filter(province =>
                        allowedProvinceIds.includes(province.id)
                    );
                    this.regions.provinces = filteredProvinces;
                    this.tomSelect.province.clearOptions();
                    filteredProvinces.forEach(p => {
                        this.tomSelect.province.addOption({
                            value: p.id,
                            text: p.name
                        });
                    });
                    this.tomSelect.province.refreshOptions(false);

                    // AUTO SELECT EDIT
                    if (this.selected.province) {
                        const selectedProvinceData = filteredProvinces.find(
                            p => p.name === this.selected.province
                        );
                        if (selectedProvinceData) {

                            this.tomSelect.province.setValue(selectedProvinceData.id);
                            this.selected.province = selectedProvinceData.name;
                            // FETCH KABUPATEN
                            const regencyResponse = await fetch(
                                `https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${selectedProvinceData.id}.json`
                            );
                            this.regions.regencies = await regencyResponse.json();
                            this.tomSelect.regency.clearOptions();
                            this.regions.regencies.forEach(r => {
                                this.tomSelect.regency.addOption({
                                    value: r.id,
                                    text: r.name
                                });
                            });
                            this.tomSelect.regency.enable();
                            const selectedRegencyData = this.regions.regencies.find(
                                r => r.name === '{{ old("lokasi_kabupaten_kota", $usulan->lokasi_kabupaten_kota) }}'
                            );
                            if (selectedRegencyData) {

                                this.tomSelect.regency.setValue(selectedRegencyData.id);
                                this.selected.regency = selectedRegencyData.name;
                                // FETCH KECAMATAN
                                const districtResponse = await fetch(
                                    `https://www.emsifa.com/api-wilayah-indonesia/api/districts/${selectedRegencyData.id}.json`
                                );
                                this.regions.districts = await districtResponse.json();
                                this.tomSelect.district.clearOptions();
                                this.regions.districts.forEach(d => {
                                    this.tomSelect.district.addOption({
                                        value: d.id,
                                        text: d.name
                                    });
                                });

                                this.tomSelect.district.enable();
                                const selectedDistrictData = this.regions.districts.find(
                                    d => d.name === '{{ old("lokasi_kecamatan", $usulan->lokasi_kecamatan) }}'
                                );
                                if (selectedDistrictData) {

                                    this.tomSelect.district.setValue(selectedDistrictData.id);
                                    this.selected.district = selectedDistrictData.name;

                                    // FETCH DESA
                                    const villageResponse = await fetch(
                                        `https://www.emsifa.com/api-wilayah-indonesia/api/villages/${selectedDistrictData.id}.json`
                                    );
                                    this.regions.villages = await villageResponse.json();
                                    this.tomSelect.village.clearOptions();
                                    this.regions.villages.forEach(v => {
                                        this.tomSelect.village.addOption({
                                            value: v.id,
                                            text: v.name
                                        });
                                    });

                                    this.tomSelect.village.enable();
                                    const selectedVillageData = this.regions.villages.find(
                                        v => v.name === '{{ old("lokasi_desa", $usulan->lokasi_desa) }}'
                                    );
                                    if (selectedVillageData) {

                                        this.tomSelect.village.setValue(selectedVillageData.id);
                                        this.selected.village = selectedVillageData.name;
                                    }
                                }
                            }
                        }
                    }

                    this.tomSelect.province.on('change', (value) => {
                        this.selected.province = value;
                        this.getRegencies();
                    });
                    this.tomSelect.regency.on('change', (value) => {
                        this.selected.regency = value;
                        this.getDistricts();
                    });
                    this.tomSelect.district.on('change', (value) => {
                        this.selected.district = value;
                        this.getVillages();
                    });
                    this.tomSelect.village.on('change', (value) => {
                        this.selected.village = value;
                    });
                },
                getRegencies() {
                    this.regions.regencies = [];
                    this.regions.districts = [];
                    this.regions.villages = [];
                    this.selected.regency = '';
                    this.selected.district = '';
                    this.selected.village = '';

                    this.tomSelect.regency.clear();
                    this.tomSelect.regency.clearOptions();
                    this.tomSelect.district.clear();
                    this.tomSelect.district.clearOptions();
                    this.tomSelect.village.clear();
                    this.tomSelect.village.clearOptions();

                    if (this.selected.province) {
                        this.tomSelect.regency.enable();
                        fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${this.selected.province}.json`)
                            .then(response => response.json())
                            .then(data => {
                                this.regions.regencies = data;
                                data.forEach(r => {
                                    this.tomSelect.regency.addOption({ value: r.id, text: r.name });
                                });
                                this.tomSelect.regency.refreshOptions(false);
                            });
                    } else {
                        this.tomSelect.regency.disable();
                    }
                },
                getDistricts() {
                    this.regions.districts = [];
                    this.regions.villages = [];
                    this.selected.district = '';
                    this.selected.village = '';

                    this.tomSelect.district.clear();
                    this.tomSelect.district.clearOptions();
                    this.tomSelect.village.clear();
                    this.tomSelect.village.clearOptions();

                    if (this.selected.regency) {
                        this.tomSelect.district.enable();
                        fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${this.selected.regency}.json`)
                            .then(response => response.json())
                            .then(data => {
                                this.regions.districts = data;
                                data.forEach(d => {
                                    this.tomSelect.district.addOption({ value: d.id, text: d.name });
                                });
                                this.tomSelect.district.refreshOptions(false);
                            });
                    } else {
                        this.tomSelect.district.disable();
                    }
                },
                getVillages() {
                    this.regions.villages = [];
                    this.selected.village = '';

                    this.tomSelect.village.clear();
                    this.tomSelect.village.clearOptions();

                    if (this.selected.district) {
                        this.tomSelect.village.enable();
                        fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/villages/${this.selected.district}.json`)
                            .then(response => response.json())
                            .then(data => {
                                this.regions.villages = data;
                                data.forEach(v => {
                                    this.tomSelect.village.addOption({ value: v.id, text: v.name });
                                });
                                this.tomSelect.village.refreshOptions(false);
                            });
                    } else {
                        this.tomSelect.village.disable();
                    }
                },
                getSelectedRegionName(type) {
                    switch (type) {
                        case 'province':
                            return this.regions.provinces.find(p => p.id === this.selected.province)?.name || '';
                        case 'regency':
                            return this.regions.regencies.find(r => r.id === this.selected.regency)?.name || '';
                        case 'district':
                            return this.regions.districts.find(d => d.id === this.selected.district)?.name || '';
                        case 'village':
                            return this.regions.villages.find(v => v.id === this.selected.village)?.name || '';
                    }
                    return '';
                },
                validateNoGardu() {
                    const ulp = this.form.ulp;
                    const kodeGardu = this.form.nama_gardu;
                    const noGardu = this.form.no_gardu;

                    if (!ulp || !kodeGardu || !noGardu) {
                        this.noGarduValidation = { valid: true, message: '' };
                        return;
                    }

                    const garduRules = (this.penyulangGarduData[ulp]?.gardu || []).find(g => g.kode === kodeGardu);

                    if (!garduRules) {
                        this.noGarduValidation = { valid: true, message: '' }; // No rules, so no validation
                        return;
                    }

                    const numNoGardu = parseInt(noGardu, 10);

                    if (isNaN(numNoGardu)) {
                        this.noGarduValidation = { valid: false, message: 'Nomor Gardu harus berupa angka.' };
                        return;
                    }

                    if (noGardu.length !== garduRules.digits) {
                        this.noGarduValidation = { valid: false, message: `Nomor Gardu harus ${garduRules.digits} digit.` };
                        return;
                    }

                    if (numNoGardu < garduRules.min || numNoGardu > garduRules.max) {
                        this.noGarduValidation = { valid: false, message: `Nomor Gardu harus antara ${String(garduRules.min).padStart(garduRules.digits, '0')} dan ${String(garduRules.max).padStart(garduRules.digits, '0')}.` };
                        return;
                    }

                    this.noGarduValidation = { valid: true, message: '' };
                },
                isStep1Valid() {
                    if (
                        !this.form.ulp ||
                        !this.form.jenis_usulan ||
                        !this.form.prioritas ||
                        !this.form.manfaat_usulan ||
                        !this.form.program_pemerintah
                    ) {
                        return false;
                    }
                    if (this.form.jenis_usulan === 'PPK' && !this.form.ppk_sub_jenis) {
                        return false;
                    }
                    if (this.form.jenis_usulan === 'Keandalan' && !this.form.keandalan_sub_jenis) {
                        return false;
                    }
                    if (this.form.jenis_usulan === 'Pemasaran') {
                        for (const pemasaran of this.form.pemasaran_details) {
                            if (!pemasaran.pemasaran_sub_jenis || !pemasaran.pemasaran_nama) {
                                return false;
                            }
                            if (pemasaran.pemasaran_sub_jenis === 'Perubahan Daya') {
                                if (!pemasaran.pemasaran_daya_awal || !pemasaran.pemasaran_daya_akhir || !pemasaran.jumlah_pelanggan) {
                                    return false;
                                }
                            } else if (pemasaran.pemasaran_sub_jenis === 'Penyambungan Baru' || pemasaran.pemasaran_sub_jenis === 'Penyambungan Sementara') {
                                if (!pemasaran.pemasaran_daya_akhir || !pemasaran.jumlah_pelanggan) {
                                    return false;
                                }
                            }
                        }
                    }
                    return true;
                },
                isStep2Valid() {
                    return this.selected.province && this.selected.regency && this.selected.district && this.selected.village;
                }
            };
        }
        function showKetentuan() {
            document.getElementById("popupKetentuan").style.display = "flex";
        }

        function closeKetentuan() {
            document.getElementById("popupKetentuan").style.display = "none";
        }
    </script>
    <!-- POPUP -->
    <div id="popupKetentuan" style="
                display:none;
                position:fixed;
                top:0;
                left:0;
                width:100%;
                height:100%;
                background:rgba(0,0,0,0.6);
                z-index:9999;
                justify-content:center;
                align-items:center;
                ">

        <div style="background:white;padding:20px;border-radius:8px;max-width:600px;text-align:center;">

            <h5 class="mb-3">Ketentuan Upload Dokumen</h5>

            <img src="{{ asset('images/ketentuan-upload.jpeg') }}" style="max-width:100%;height:auto;">

            <br><br>

            <button class="btn btn-secondary" onclick="closeKetentuan()">Tutup</button>

        </div>
    </div>
</x-app-layout>