<x-app-layout>
    <x-slot name="header">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </x-slot>

    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="fw-bold">Detail Usulan</h3>
                                <p class="text-muted mb-0">Pemohon: {{ $usulan->permohonan_nama }}</p>
                            </div>
                            <a href="{{ route('usulan.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                            </a>
                        </div>
                        <hr>
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Status Saat Ini:</small>
                                <h5 class="fw-bold mb-0"><span class="badge {{ getUsulanStatusClass($usulan->status) }}">
                                    @if ($usulan->status == 'Verifikasi ULP')
                                        Verifikasi UP3
                                    @elseif ($usulan->status == 'Dikembalikan ULP')
                                        Dikembalikan UP3
                                    @else
                                        {{ $usulan->status }}
                                    @endif
                                </span></h5>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4">
                    <div class="card-header fw-bold">
                        Status & Tindak Lanjut
                    </div>

                    {{-- STATUS VERIFIKASI UP3 --}}
                    @if ($usulan->status == \App\Models\Usulan::STATUS_VERIFIKASI_ULP)

                        @php
                            $user = auth()->user();
                            $jenis = $usulan->jenis_usulan;
                            $unit = $user->unit_id;
                            $boleh = false;

                            if (in_array($jenis, ['Keandalan', 'Efisiensi', 'PPK']) && $unit == 2) {
                                $boleh = true;
                            }

                            if ($jenis == 'Pemasaran' && $unit == 3) {
                                $boleh = true;
                            }

                            if ($jenis == 'Keselamatan Ketenagalistrikan' && $unit == 8) {
                                $boleh = true;
                            }
                        @endphp

                        @if ($user->hasRole('Superadmin') || $boleh)

                            <div class="card-body">
                                <h5 class="fw-bold">
                                    Verifikasi Usulan
                                </h5>

                                <p>
                                    Tinjau usulan ini. Anda dapat menerima dan meneruskan ke Perencanaan,
                                    atau mengembalikannya dengan catatan.
                                </p>

                                <div class="d-flex gap-2 mt-3">

                                    <button class="btn btn-success"
                                        data-bs-toggle="modal"
                                        data-bs-target="#verifikasiTerimaModal">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Terima & Teruskan
                                    </button>

                                    <button class="btn btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#verifikasiKembalikanModal">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Kembalikan Usulan
                                    </button>
                                </div>
                            </div>
                            </div>
                        @else
                            <div class="card-body">
                                <p class="text-muted fst-italic mb-0">
                                    Menunggu verifikasi dari tim UP3 yang berwenang.
                                </p>
                            </div>
                            </div>
                        @endif
                        @endif
                        
                        {{-- STATUS DIKEMBALIKAN --}}
                        @if ($usulan->status == \App\Models\Usulan::STATUS_DIKEMBALIKAN_ULP)
                            <div class="alert alert-warning mx-2 mt-2 mb-2">
                                <h5 class="alert-heading">Usulan Dikembalikan!</h5>
                                <p>Catatan dari verifikator:</p>
                                <p class="mb-2">
                                    <em>"{{ $usulan->catatan_pengembalian }}"</em>
                                </p>
                            </div>
                            </div>

                            @if(auth()->id() == $usulan->user_id)
                                <div class="mx-2 mt-1 mb-2">
                                    <a href="{{ route('usulan.edit', $usulan) }}"
                                        class="btn btn-primary">
                                        <i class="bi bi-pencil-square me-1"></i>
                                        Perbaiki Usulan Anda
                                    </a>
                                </div>
                            @endif
                        @endif

                        {{-- STATUS PROSES PERENCANAAN --}}
                        @if (
                            trim($usulan->status) == 'Proses Perencanaan'
                            || trim($usulan->status) == 'Selesai'
                        )
                            @if(auth()->id() != 9 && !auth()->user()->hasRole('Superadmin'))
                                <div class="card-body">
                                    <p class="text-muted fst-italic mb-0">
                                        Sedang dalam proses kajian oleh tim Perencanaan.
                                    </p>
                                </div>
                                </div>
                            @endif

                            @if(auth()->id() == 9 || auth()->user()->hasRole('Superadmin'))
                            <div class="card border-0 mb-4">
                                    <div class="card-body">
                                        <h5 class="fw-bold mb-2">
                                            Proses Kajian & RAB
                                        </h5>
                                        <p class="text-muted mb-3">
                                            Masukkan nilai RAB sebagai hasil kajian perencanaan.
                                        </p>
                                        <form action="{{ route('usulan.prosesPerencanaan', $usulan) }}"
                                            method="POST">
                                            @csrf
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">
                                                    Nilai RAB (Rp)
                                                </label>
                                                <input type="text"
                                                name="perencanaan_nilai_rab"
                                                id="rupiah"
                                                class="form-control"
                                                placeholder="Masukkan Nilai RAB"
                                                value="{{ old('perencanaan_nilai_rab', $usulan->perencanaan_nilai_rab ? number_format($usulan->perencanaan_nilai_rab, 0, ',', '.') : '') }}">
                                            </div>
                                            <button type="submit"
                                            class="btn {{ $usulan->perencanaan_nilai_rab ? 'btn-warning' : 'btn-primary' }} px-4">
                                            {{ $usulan->perencanaan_nilai_rab ? 'Edit RAB' : 'Simpan RAB' }}
                                        </button>
                                        </form>
                                    </div>
                                </div>
                                </div>
                            @endif
                            @endif
                                                    
                        <ul class="nav nav-tabs mt-4" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#detail" type="button">Detail Usulan</button></li>
                        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#verifikasi" type="button">Verifikasi UP3</button></li>
                        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#perencanaan" type="button">Kajian Perencanaan</button></li>
                    </ul>

                    <div class="tab-content card shadow-sm card-body" id="myTabContent">
                        <div class="tab-pane fade show active" id="detail" role="tabpanel">
                            <h5 class="mb-3">Informasi Awal Usulan</h5>
                            <div class="row">
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Pengusul:</strong> {{ $usulan->user->nama ?? 'N/A' }}</div>
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Tanggal Diajukan:</strong> {{ \Carbon\Carbon::parse($usulan->created_at)->locale('id')->translatedFormat('d F Y') }}</div>
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">ULP:</strong> {{ $usulan->ulp }}</div>
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Nama Usulan:</strong>{{ $usulan->nama_usulan ?? '-' }}</div>
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Jenis Usulan:</strong> {{ $usulan->jenis_usulan }}</div>

                                @if($usulan->jenis_usulan == 'Keandalan')
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Detail Keandalan:</strong> {{ $usulan->detail_jenis }}</div>
                                @endif

                                @if($usulan->jenis_usulan == 'PPK')
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Detail PPK:</strong> {{ $usulan->detail_jenis }}</div>
                                @endif

                                @if($usulan->jenis_usulan == 'Efisiensi')
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Detail Efisiensi:</strong> {{ $usulan->detail_jenis }}</div>
                                @endif

                                @if($usulan->jenis_usulan == 'Pemasaran' && is_array($usulan->pemasaran_details))
                                    @foreach($usulan->pemasaran_details as $pemasaran)
                                        <div class="col-12 mt-2"><strong>Detail Pemasaran:</strong></div>
                                        <div class="col-md-6 mb-2"><strong class="text-muted d-block">Sub Jenis:</strong> {{ $pemasaran['pemasaran_sub_jenis'] }}</div>
                                        <div class="col-md-6 mb-2"><strong class="text-muted d-block">Nama Pemohon:</strong> {{ $pemasaran['pemasaran_nama'] }}</div>
                                        @if($pemasaran['pemasaran_sub_jenis'] == 'Perubahan Daya')
                                            <div class="col-md-6 mb-2"><strong class="text-muted d-block">Daya Awal:</strong> {{ $pemasaran['pemasaran_daya_awal'] }} VA</div>
                                            <div class="col-md-6 mb-2"><strong class="text-muted d-block">Daya Akhir:</strong> {{ $pemasaran['pemasaran_daya_akhir'] }} VA</div>
                                        @else
                                            <div class="col-md-6 mb-2"><strong class="text-muted d-block">Daya:</strong> {{ $pemasaran['pemasaran_daya_akhir'] }} VA</div>
                                        @endif
                                        <div class="col-md-6 mb-2"><strong class="text-muted d-block">Jumlah Pelanggan:</strong> {{ $pemasaran['jumlah_pelanggan'] }}</div>
                                    @endforeach
                                @endif

                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Prioritas Atensi:</strong> {{ $usulan->prioritas }}</div>

                                <div class="col-md-6 mb-2">
                                <strong class="text-muted d-block">Manfaat Usulan:</strong>

                                @switch($usulan->manfaat_usulan)
                                    @case(5)
                                        Sangat Bermanfaat
                                        @break
                                    @case(4)
                                        Bermanfaat
                                        @break
                                    @case(3)
                                        Cukup Bermanfaat
                                        @break
                                    @case(2)
                                        Kurang Bermanfaat
                                        @break
                                    @case(1)
                                        Tidak Bermanfaat
                                        @break
                                    @default
                                        -
                                @endswitch
                            </div>

                            <div class="col-md-6 mb-2">
                                <strong class="text-muted d-block">Program Pemerintah:</strong>

                                @switch($usulan->program_pemerintah)
                                    @case(5)
                                        Program Nasional
                                        @break
                                    @case(4)
                                        Program Provinsi
                                        @break
                                    @case(3)
                                        Program Kabupaten
                                        @break
                                    @case(2)
                                        Program Pendukung
                                        @break
                                    @case(1)
                                        Tidak Termasuk Program
                                        @break
                                    @default
                                        -
                                @endswitch
                            </div>

                                @if($usulan->prioritas != 'No Atensi')
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Nama Perusahaan/Pemohon Atensi:</strong> {{ $usulan->permohonan_nama }}</div>
                                <div class="col-12 mb-2"><strong class="text-muted d-block">Uraian Keluhan/Permohonan Atensi:</strong><p>{{ $usulan->permohonan_uraian }}</p></div>
                                @endif

                                <div class="col-12 mt-3"><strong class="text-muted d-block">Lokasi:</strong></div>
                                <div class="col-md-6 mb-2">{{ $usulan->lokasi_jalan }}, {{ $usulan->lokasi_desa }}, {{ $usulan->lokasi_kecamatan }}, {{ $usulan->lokasi_kabupaten_kota }}, {{ $usulan->lokasi_provinsi }}</div>

                                <div class="col-12 mt-3"><strong class="text-muted d-block">Volume Usulan:</strong></div>
                                @if(!empty($usulan->volume_usulan['sutm_murni']))
                                <div class="col-md-6 mb-2">SUTM Murni: {{ $usulan->volume_usulan['sutm_murni'] }} KMS</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['sutm_tanpa_tiang']))
                                <div class="col-md-6 mb-2">SUTM Tanpa Tiang: {{ $usulan->volume_usulan['sutm_tanpa_tiang'] }} KMS</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['sktm']))
                                <div class="col-md-6 mb-2">SKTM: {{ $usulan->volume_usulan['sktm'] }} KMS</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['mvtc']))
                                <div class="col-md-6 mb-2">MVTIC: {{ $usulan->volume_usulan['mvtc'] }} KMS</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['sutr_murni']))
                                <div class="col-md-6 mb-2">SUTR Murni: {{ $usulan->volume_usulan['sutr_murni'] }} KMS</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['sutr_tanpa_tiang']))
                                <div class="col-md-6 mb-2">SUTR Tanpa Tiang: {{ $usulan->volume_usulan['sutr_tanpa_tiang'] }} KMS</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['tiang_tm']))
                                <div class="col-md-6 mb-2">Tiang TM: {{ $usulan->volume_usulan['tiang_tm'] }} BTG</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['tiang_tr']))
                                <div class="col-md-6 mb-2">Tiang TR: {{ $usulan->volume_usulan['tiang_tr'] }} BTG</div>
                                @endif

                                @if(isset($usulan->volume_usulan['trafos']) && is_array($usulan->volume_usulan['trafos']))
                                    @foreach($usulan->volume_usulan['trafos'] as $trafo)
                                        @if(!empty($trafo['gardu']) || !empty($trafo['jumlah']) || !empty($trafo['kapasitas']))
                                        <div class="col-12 mt-2"><strong>Gardu/Trafo:</strong></div>
                                            @if(!empty($trafo['gardu']))
                                            <div class="col-md-4 mb-2">Gardu: {{ $trafo['gardu'] }} Set</div>
                                            @endif
                                            @if(!empty($trafo['jumlah']))
                                            <div class="col-md-4 mb-2">Jumlah Trafo: {{ $trafo['jumlah'] }} Unit</div>
                                            @endif
                                            @if(!empty($trafo['kapasitas']))
                                            <div class="col-md-4 mb-2">Kapasitas: {{ $trafo['kapasitas'] }} KVA</div>
                                            @endif
                                        @endif
                                    @endforeach
                                @endif

                                @if(!empty($usulan->volume_usulan['gh_dimensi_x']) || !empty($usulan->volume_usulan['gh_dimensi_y']))
                                <div class="col-12 mt-2"><strong>Gardu Hubung:</strong></div>
                                    @if(!empty($usulan->volume_usulan['gh_dimensi_x']))
                                    <div class="col-md-6 mb-2">Dimensi X: {{ $usulan->volume_usulan['gh_dimensi_x'] }} Meter</div>
                                    @endif
                                    @if(!empty($usulan->volume_usulan['gh_dimensi_y']))
                                    <div class="col-md-6 mb-2">Dimensi Y: {{ $usulan->volume_usulan['gh_dimensi_y'] }} Meter</div>
                                    @endif
                                @endif

                                @if(!empty($usulan->volume_usulan['kubikel_incoming']) || !empty($usulan->volume_usulan['kubikel_outgoing']) || !empty($usulan->volume_usulan['kubikel_coupling']) || !empty($usulan->volume_usulan['kubikel_metering']))
                                <div class="col-12 mt-2"><strong>Kubikel:</strong></div>
                                    @if(!empty($usulan->volume_usulan['kubikel_incoming']))
                                    <div class="col-md-6 mb-2">Incoming: {{ $usulan->volume_usulan['kubikel_incoming'] }} Cell</div>
                                    @endif
                                    @if(!empty($usulan->volume_usulan['kubikel_outgoing']))
                                    <div class="col-md-6 mb-2">Outgoing: {{ $usulan->volume_usulan['kubikel_outgoing'] }} Cell</div>
                                    @endif
                                    @if(!empty($usulan->volume_usulan['kubikel_metering']))
                                    <div class="col-md-6 mb-2">Metering: {{ $usulan->volume_usulan['kubikel_metering'] }} Cell</div>
                                    @endif
                                    @if(!empty($usulan->volume_usulan['kubikel_coupling']))
                                    <div class="col-md-6 mb-2">Coupling: {{ $usulan->volume_usulan['kubikel_coupling'] }} Cell</div>
                                    @endif
                                @endif

                                @if(!empty($usulan->volume_usulan['keypoint_recloser']) || !empty($usulan->volume_usulan['keypoint_pmcb']) || !empty($usulan->volume_usulan['keypoint_lbs_fi']) || !empty($usulan->volume_usulan['keypoint_mof']) || !empty($usulan->volume_usulan['keypoint_lbs_three_ways']) || !empty($usulan->volume_usulan['keypoint_acos_tm']) || !empty($usulan->volume_usulan['keypoint_fiohl']))
                                <div class="col-12 mt-2"><strong>Keypoint:</strong></div>
                                @endif
                                @if(!empty($usulan->volume_usulan['keypoint_recloser']))
                                <div class="col-md-6 mb-2">Recloser: {{ $usulan->volume_usulan['keypoint_recloser'] }} Set</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['keypoint_pmcb']))
                                <div class="col-md-6 mb-2">PMCB: {{ $usulan->volume_usulan['keypoint_pmcb'] }} Set</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['keypoint_lbs_fi']))
                                <div class="col-md-6 mb-2">LBS-FI: {{ $usulan->volume_usulan['keypoint_lbs_fi'] }} Set</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['keypoint_mof']))
                                <div class="col-md-6 mb-2">MOF: {{ $usulan->volume_usulan['keypoint_mof'] }} Set</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['keypoint_lbs_three_ways']))
                                <div class="col-md-6 mb-2">LBS Three Ways: {{ $usulan->volume_usulan['keypoint_lbs_three_ways'] }} Set</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['keypoint_acos_tm']))
                                <div class="col-md-6 mb-2">ACOS TM: {{ $usulan->volume_usulan['keypoint_acos_tm'] }} Set</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['keypoint_fiohl']))
                                <div class="col-md-6 mb-2">FIOHL: {{ $usulan->volume_usulan['keypoint_fiohl'] }} Titik</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['keypoint_avr_unit']) || !empty($usulan->volume_usulan['keypoint_avr_kva']))
                                <div class="col-md-6 mb-2">AVR: {{ $usulan->volume_usulan['keypoint_avr_unit'] }} Unit {{ $usulan->volume_usulan['keypoint_avr_kva'] }} KVA</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['keypoint_kapasitor_unit']) || !empty($usulan->volume_usulan['keypoint_kapasitor_kvar']))
                                <div class="col-md-6 mb-2">Kapasitor: {{ $usulan->volume_usulan['keypoint_kapasitor_unit'] }} Unit {{ $usulan->volume_usulan['keypoint_kapasitor_kvar'] }} KVAR</div>
                                @endif

                                @if(!empty($usulan->volume_usulan['komponen_isolator_tumpu']) || !empty($usulan->volume_usulan['komponen_isolator_tarik']) || !empty($usulan->volume_usulan['komponen_phbtr_2_jurusan']) || !empty($usulan->volume_usulan['komponen_phbtr_4_jurusan']) || !empty($usulan->volume_usulan['komponen_acos_tr']) || !empty($usulan->volume_usulan['komponen_fco']) || !empty($usulan->volume_usulan['komponen_lighting_arrester']) || !empty($usulan->volume_usulan['komponen_gsw']) || !empty($usulan->volume_usulan['komponen_cld']) || !empty($usulan->volume_usulan['komponen_ground_rod']) || !empty($usulan->volume_usulan['komponen_conductor_cover']) || !empty($usulan->volume_usulan['komponen_cover_isolator']) || !empty($usulan->volume_usulan['komponen_cover_fco']) || !empty($usulan->volume_usulan['komponen_cover_bushing_trafo']))
                                <div class="col-12 mt-2"><strong>Komponen:</strong></div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_isolator_tumpu']))
                                <div class="col-md-6 mb-2">Isolator Tumpu: {{ $usulan->volume_usulan['komponen_isolator_tumpu'] }} Set</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_isolator_tarik']))
                                <div class="col-md-6 mb-2">Isolator Tarik: {{ $usulan->volume_usulan['komponen_isolator_tarik'] }} Set</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_phbtr_2_jurusan']))
                                <div class="col-md-6 mb-2">PHBTR 2 Jurusan: {{ $usulan->volume_usulan['komponen_phbtr_2_jurusan'] }} Bh</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_phbtr_4_jurusan']))
                                <div class="col-md-6 mb-2">PHBTR 4 Jurusan: {{ $usulan->volume_usulan['komponen_phbtr_4_jurusan'] }} Bh</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_acos_tr']))
                                <div class="col-md-6 mb-2">ACOS TR: {{ $usulan->volume_usulan['komponen_acos_tr'] }} Set</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_fco']))
                                <div class="col-md-6 mb-2">FCO: {{ $usulan->volume_usulan['komponen_fco'] }} Set</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_lighting_arrester']))
                                <div class="col-md-6 mb-2">Lighting Arrester: {{ $usulan->volume_usulan['komponen_lighting_arrester'] }} Set</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_gsw']))
                                <div class="col-md-6 mb-2">GSW: {{ $usulan->volume_usulan['komponen_gsw'] }} Kms</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_cld']))
                                <div class="col-md-6 mb-2">CLD: {{ $usulan->volume_usulan['komponen_cld'] }} Set</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_ground_rod']))
                                <div class="col-md-6 mb-2">Ground Rod / Arde: {{ $usulan->volume_usulan['komponen_ground_rod'] }} Btg</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_conductor_cover']))
                                <div class="col-md-6 mb-2">Conductor Cover / Tree Guard: {{ $usulan->volume_usulan['komponen_conductor_cover'] }} Bh</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_cover_isolator']))
                                <div class="col-md-6 mb-2">Cover Isolator: {{ $usulan->volume_usulan['komponen_cover_isolator'] }} Bh</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_cover_fco']))
                                <div class="col-md-6 mb-2">Cover FCO: {{ $usulan->volume_usulan['komponen_cover_fco'] }} Set</div>
                                @endif
                                @if(!empty($usulan->volume_usulan['komponen_cover_bushing_trafo']))
                                <div class="col-md-6 mb-2">Cover Bushing Trafo: {{ $usulan->volume_usulan['komponen_cover_bushing_trafo'] }} Set Trafo</div>
                                @endif

                                <div class="col-12 mt-3"><strong class="text-muted d-block">Hasil Inspeksi:</strong><p>{{ $usulan->hasil_inspeksi }}</p></div>

                                <div class="col-12 mt-3"><strong class="text-muted d-block">Detail Teknis:</strong></div>
                                <div class="col-md-6 mb-2">Nama Penyulang: {{ $usulan->nama_penyulang }}</div>
                                <div class="col-md-6 mb-2">GI: {{ $usulan->gi }}</div>
                                <div class="col-md-6 mb-2">TD: {{ $usulan->td }}</div>
                                <div class="col-md-6 mb-2">Kode Gardu: {{ $usulan->nama_gardu }}</div>
                                <div class="col-md-6 mb-2">No Gardu: {{ $usulan->no_gardu }}</div>
                                <div class="col-md-6 mb-2">Tegangan TR Existing (Volt): {{ $usulan->tegangan_tr_volt }}</div>
                                <div class="col-md-6 mb-2">Tegangan TR Existing (kV): {{ $usulan->tegangan_tr_kv }}</div>
                                <div class="col-md-6 mb-2">Beban TM Existing (A): {{ $usulan->beban_tm_existing }}</div>
                                <div class="col-md-6 mb-2">Beban TR Existing (A): {{ $usulan->beban_tr_existing }}</div>
                                @if(is_array($usulan->koordinat_lokasi))
                                    @foreach($usulan->koordinat_lokasi as $koordinat)
                                        <div class="col-md-6 mb-2">Koordinat Lokasi: {{ $koordinat['awal'] ?? '' }} - {{ $koordinat['akhir'] ?? '' }}</div>
                                    @endforeach
                                @else
                                    <div class="col-md-6 mb-2">Koordinat Lokasi: {{ $usulan->koordinat_lokasi }}</div>
                                @endif

                                <div class="col-12 mt-3">
                                    <strong class="text-muted d-block">Dokumen Awal:</strong>
                                    <div>
                                        @if($usulan->path_gambar_gis)
                                        <a href="{{ route('usulan.gis', $usulan->id) }}"target="_blank"class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-image"></i> Gambar GIS</a>
                                        @endif
                                        @if($usulan->path_gambar_sincal)
                                        <a href="{{ Storage::url($usulan->path_gambar_sincal) }}" target="_blank" class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-calculator"></i> Gambar/Perhitungan SINCAL</a>
                                        @endif
                                        @if($usulan->path_gambar_visio)
                                        <a href="{{ Storage::url($usulan->path_gambar_visio) }}" target="_blank" class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-diagram-3"></i> Gambar Visio/CAD/Lainnya</a>
                                        @endif
                                        @if($usulan->path_data_eam_maximo)
                                        <a href="{{ Storage::url($usulan->path_data_eam_maximo) }}" target="_blank" class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-file-earmark-text"></i> Data EAM Maximo / APKT / Lainnya</a>
                                        @endif
                                        @if($usulan->path_surat_pendukung)
                                        <a href="{{ Storage::url($usulan->path_surat_pendukung) }}" target="_blank" class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-file-earmark-pdf"></i> Surat Pendukung</a>
                                        @endif
                                        @if($usulan->path_dokumentasi)
                                        <a href="{{ Storage::url($usulan->path_dokumentasi) }}" target="_blank" class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-folder"></i> Dokumentasi</a>
                                        @endif
                                        @if(!$usulan->path_gambar_gis && !$usulan->path_gambar_sincal && !$usulan->path_gambar_visio && !$usulan->path_data_eam_maximo && !$usulan->path_surat_pendukung && !$usulan->path_dokumentasi)
                                            <p class="text-muted fst-italic">Tidak ada dokumen terlampir.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="verifikasi" role="tabpanel">
                            <h5 class="mb-3">Hasil Verifikasi UP3</h5>
                            @if($usulan->status == \App\Models\Usulan::STATUS_DIKEMBALIKAN_ULP)
                                <p><strong>Status:</strong> <span class="badge bg-warning text-dark">Dikembalikan ke Pengusul</span></p>
                                <p class="mt-3 mb-1"><strong>Catatan Pengembalian:</strong></p>
                                <p class="fst-italic bg-light p-2 rounded">"{{ $usulan->catatan_pengembalian }}"</p>
                                @elseif(in_array($usulan->status, [
                                    \App\Models\Usulan::STATUS_PROSES_PERENCANAAN,
                                    \App\Models\Usulan::STATUS_SELESAI
                                ]))
                                <p><strong>Status:</strong> <span class="badge bg-success">Diterima dan Diteruskan</span></p>
                                <p><strong>Catatan:</strong> {{ $usulan->verifikasi_catatan ?? 'Tidak ada catatan tambahan.' }}</p>
                                <div>
                                <p>
                                    <strong>Nomor Nota Dinas:</strong>
                                    {{ $usulan->verifikasi_nomor_nota_dinas ?? '-' }}
                                </p>
                                    <strong class="text-muted d-block">Dokumen Terlampir:</strong>
                                    @if($usulan->verifikasi_path_nota_dinas)
                                        <a href="{{ Storage::url($usulan->verifikasi_path_nota_dinas) }}" target="_blank" class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-file-earmark-text"></i> Nota Dinas UP3</a>
                                    @else
                                        <p class="text-muted fst-italic">Tidak ada nota dinas.</p>
                                    @endif
                                </div>
                            @else
                                <p class="text-muted">Belum ada data verifikasi dari UP3.</p>
                            @endif
                        </div>
                        
                        <div class="tab-pane fade" id="perencanaan" role="tabpanel">
                            <h5 class="mb-3">Hasil Kajian Bidang Perencanaan</h5>
                             @if($usulan->perencanaan_nilai_rab)
                                <div class="row">
                                    <div class="col-md-12 mb-2"><strong class="text-muted d-block">Nilai RAB:</strong> Rp {{ number_format($usulan->perencanaan_nilai_rab, 0, ',', '.') }}</div>
                                </div>
                                    </div>
                                </div>
                            @else
                                <p class="text-muted">Belum ada data kajian dari Bidang Perencanaan.</p>
                            @endif

                            @if ($usulan->jenis_usulan === 'Pemasaran' && $usulan->perencanaan_start_time)
                                <div class="mt-4 pt-3 border-top">
                                    <h6 class="fw-bold">Waktu Proses Perencanaan</h6>
                                    @if ($usulan->perencanaan_end_time)
                                        @php
                                            $startTime = \Carbon\Carbon::parse($usulan->perencanaan_start_time);
                                            $endTime = \Carbon\Carbon::parse($usulan->perencanaan_end_time);
                                            $duration = $startTime->diffForHumans($endTime, true);
                                        @endphp
                                        <p>Proses perencanaan selesai dalam: <strong>{{ $duration }}</strong></p>
                                    @else
                                        <p>Proses perencanaan dimulai pada: <strong>{{ \Carbon\Carbon::parse($usulan->perencanaan_start_time)->format('d F Y, H:i') }}</strong> (Sedang berjalan)</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Modal Terima -->
    <div class="modal fade" id="verifikasiTerimaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content shadow">
            <form action="{{ route('usulan.verifikasiUlp', $usulan) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="action" value="terima">

                <div class="modal-header">
                    <h5 class="modal-title">Terima & Teruskan Usulan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <p class="mb-3">
                        Anda akan meneruskan usulan ini ke Bidang Perencanaan. 
                        Anda dapat melampirkan Nota Dinas sebagai bukti usulan telah diverifikasi.
                    </p>
                    <div class="mb-3">
                        <label class="form-label">Nomor Nota Dinas (Opsional) </label>
                        <input type="text" 
                            class="form-control" 
                            name="verifikasi_nomor_nota_dinas" 
                            placeholder="Contoh: ND-123/UP3/2026">
                    </div>
                    <div class="mb-3">
                        <label for="nota_dinas" class="form-label">
                            Upload Nota Dinas (Opsional)
                        </label>
                        <input class="form-control" type="file" id="nota_dinas" name="nota_dinas">
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary px-4">
                        Ya, Teruskan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
    <!-- Modal Kembalikan -->
    <div class="modal fade" id="verifikasiKembalikanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('usulan.verifikasiUlp', $usulan) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="kembalikan">
                <div class="modal-header">
                    <h5 class="modal-title">Kembalikan Usulan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Anda akan mengembalikan usulan ini kepada pengusul.</p>
                    <div class="mb-3">
                        <label class="form-label">Catatan Pengembalian</label>
                        <textarea class="form-control" name="catatan_pengembalian" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Kembalikan</button>
                </div>
            </form>
        </div>
    </div>
</div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @push('scripts')
    <script>
    function rabForm() {
        return {
            formattedValue: '',
            rawValue: '',

            updateRawValue() {
                // ambil angka saja
                this.rawValue = this.formattedValue.replace(/\D/g, '');
            }
        }
    }
    </script>
    @endpush
</x-app-layout>
