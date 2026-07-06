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
     <?php $__env->endSlot(); ?>

    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="fw-bold">Detail Usulan</h3>
                                <p class="text-muted mb-0">Pemohon: <?php echo e($usulan->permohonan_nama); ?></p>
                            </div>
                            <a href="<?php echo e(route('usulan.index')); ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                            </a>
                        </div>
                        <hr>
                        <?php if(session('success')): ?>
                            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                        <?php endif; ?>
                        <?php if($errors->any()): ?>
                            <div class="alert alert-danger">
                                <ul>
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Status Saat Ini:</small>
                                <h5 class="fw-bold mb-0"><span class="badge <?php echo e(getUsulanStatusClass($usulan->status)); ?>">
                                    <?php if($usulan->status == 'Verifikasi ULP'): ?>
                                        Verifikasi UP3
                                    <?php elseif($usulan->status == 'Dikembalikan ULP'): ?>
                                        Dikembalikan UP3
                                    <?php else: ?>
                                        <?php echo e($usulan->status); ?>

                                    <?php endif; ?>
                                </span></h5>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4">
                    <div class="card-header fw-bold">
                        Status & Tindak Lanjut
                    </div>

                    
                    <?php if($usulan->status == \App\Models\Usulan::STATUS_VERIFIKASI_ULP): ?>

                        <?php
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
                        ?>

                        <?php if($user->hasRole('Superadmin') || $boleh): ?>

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
                        <?php else: ?>
                            <div class="card-body">
                                <p class="text-muted fst-italic mb-0">
                                    Menunggu verifikasi dari tim UP3 yang berwenang.
                                </p>
                            </div>
                            </div>
                        <?php endif; ?>
                        <?php endif; ?>
                        
                        
                        <?php if($usulan->status == \App\Models\Usulan::STATUS_DIKEMBALIKAN_ULP): ?>
                            <div class="alert alert-warning mx-2 mt-2 mb-2">
                                <h5 class="alert-heading">Usulan Dikembalikan!</h5>
                                <p>Catatan dari verifikator:</p>
                                <p class="mb-2">
                                    <em>"<?php echo e($usulan->catatan_pengembalian); ?>"</em>
                                </p>
                            </div>
                            </div>

                            <?php if(auth()->id() == $usulan->user_id): ?>
                                <div class="mx-2 mt-1 mb-2">
                                    <a href="<?php echo e(route('usulan.edit', $usulan)); ?>"
                                        class="btn btn-primary">
                                        <i class="bi bi-pencil-square me-1"></i>
                                        Perbaiki Usulan Anda
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        
                        <?php if(
                            trim($usulan->status) == 'Proses Perencanaan'
                            || trim($usulan->status) == 'Selesai'
                        ): ?>
                            <?php if(auth()->id() != 9 && !auth()->user()->hasRole('Superadmin')): ?>
                                <div class="card-body">
                                    <p class="text-muted fst-italic mb-0">
                                        Sedang dalam proses kajian oleh tim Perencanaan.
                                    </p>
                                </div>
                                </div>
                            <?php endif; ?>

                            <?php if(auth()->id() == 9 || auth()->user()->hasRole('Superadmin')): ?>
                            <div class="card border-0 mb-4">
                                    <div class="card-body">
                                        <h5 class="fw-bold mb-2">
                                            Proses Kajian & RAB
                                        </h5>
                                        <p class="text-muted mb-3">
                                            Masukkan nilai RAB sebagai hasil kajian perencanaan.
                                        </p>
                                        <form action="<?php echo e(route('usulan.prosesPerencanaan', $usulan)); ?>"
                                            method="POST">
                                            <?php echo csrf_field(); ?>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">
                                                    Nilai RAB (Rp)
                                                </label>
                                                <input type="text"
                                                name="perencanaan_nilai_rab"
                                                id="rupiah"
                                                class="form-control"
                                                placeholder="Masukkan Nilai RAB"
                                                value="<?php echo e(old('perencanaan_nilai_rab', $usulan->perencanaan_nilai_rab ? number_format($usulan->perencanaan_nilai_rab, 0, ',', '.') : '')); ?>">
                                            </div>
                                            <button type="submit"
                                            class="btn <?php echo e($usulan->perencanaan_nilai_rab ? 'btn-warning' : 'btn-primary'); ?> px-4">
                                            <?php echo e($usulan->perencanaan_nilai_rab ? 'Edit RAB' : 'Simpan RAB'); ?>

                                        </button>
                                        </form>
                                    </div>
                                </div>
                                </div>
                            <?php endif; ?>
                            <?php endif; ?>
                                                    
                        <ul class="nav nav-tabs mt-4" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#detail" type="button">Detail Usulan</button></li>
                        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#verifikasi" type="button">Verifikasi UP3</button></li>
                        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#perencanaan" type="button">Kajian Perencanaan</button></li>
                    </ul>

                    <div class="tab-content card shadow-sm card-body" id="myTabContent">
                        <div class="tab-pane fade show active" id="detail" role="tabpanel">
                            <h5 class="mb-3">Informasi Awal Usulan</h5>
                            <div class="row">
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Pengusul:</strong> <?php echo e($usulan->user->nama ?? 'N/A'); ?></div>
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Tanggal Diajukan:</strong> <?php echo e(\Carbon\Carbon::parse($usulan->created_at)->locale('id')->translatedFormat('d F Y')); ?></div>
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">ULP:</strong> <?php echo e($usulan->ulp); ?></div>
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Nama Usulan:</strong><?php echo e($usulan->nama_usulan ?? '-'); ?></div>
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Jenis Usulan:</strong> <?php echo e($usulan->jenis_usulan); ?></div>

                                <?php if($usulan->jenis_usulan == 'Keandalan'): ?>
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Detail Keandalan:</strong> <?php echo e($usulan->detail_jenis); ?></div>
                                <?php endif; ?>

                                <?php if($usulan->jenis_usulan == 'PPK'): ?>
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Detail PPK:</strong> <?php echo e($usulan->detail_jenis); ?></div>
                                <?php endif; ?>

                                <?php if($usulan->jenis_usulan == 'Efisiensi'): ?>
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Detail Efisiensi:</strong> <?php echo e($usulan->detail_jenis); ?></div>
                                <?php endif; ?>

                                <?php if($usulan->jenis_usulan == 'Pemasaran' && is_array($usulan->pemasaran_details)): ?>
                                    <?php $__currentLoopData = $usulan->pemasaran_details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pemasaran): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-12 mt-2"><strong>Detail Pemasaran:</strong></div>
                                        <div class="col-md-6 mb-2"><strong class="text-muted d-block">Sub Jenis:</strong> <?php echo e($pemasaran['pemasaran_sub_jenis']); ?></div>
                                        <div class="col-md-6 mb-2"><strong class="text-muted d-block">Nama Pemohon:</strong> <?php echo e($pemasaran['pemasaran_nama']); ?></div>
                                        <?php if($pemasaran['pemasaran_sub_jenis'] == 'Perubahan Daya'): ?>
                                            <div class="col-md-6 mb-2"><strong class="text-muted d-block">Daya Awal:</strong> <?php echo e($pemasaran['pemasaran_daya_awal']); ?> VA</div>
                                            <div class="col-md-6 mb-2"><strong class="text-muted d-block">Daya Akhir:</strong> <?php echo e($pemasaran['pemasaran_daya_akhir']); ?> VA</div>
                                        <?php else: ?>
                                            <div class="col-md-6 mb-2"><strong class="text-muted d-block">Daya:</strong> <?php echo e($pemasaran['pemasaran_daya_akhir']); ?> VA</div>
                                        <?php endif; ?>
                                        <div class="col-md-6 mb-2"><strong class="text-muted d-block">Jumlah Pelanggan:</strong> <?php echo e($pemasaran['jumlah_pelanggan']); ?></div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>

                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Prioritas Atensi:</strong> <?php echo e($usulan->prioritas); ?></div>

                                <div class="col-md-6 mb-2">
                                <strong class="text-muted d-block">Manfaat Usulan:</strong>

                                <?php switch($usulan->manfaat_usulan):
                                    case (5): ?>
                                        Sangat Bermanfaat
                                        <?php break; ?>
                                    <?php case (4): ?>
                                        Bermanfaat
                                        <?php break; ?>
                                    <?php case (3): ?>
                                        Cukup Bermanfaat
                                        <?php break; ?>
                                    <?php case (2): ?>
                                        Kurang Bermanfaat
                                        <?php break; ?>
                                    <?php case (1): ?>
                                        Tidak Bermanfaat
                                        <?php break; ?>
                                    <?php default: ?>
                                        -
                                <?php endswitch; ?>
                            </div>

                            <div class="col-md-6 mb-2">
                                <strong class="text-muted d-block">Program Pemerintah:</strong>

                                <?php switch($usulan->program_pemerintah):
                                    case (5): ?>
                                        Program Nasional
                                        <?php break; ?>
                                    <?php case (4): ?>
                                        Program Provinsi
                                        <?php break; ?>
                                    <?php case (3): ?>
                                        Program Kabupaten
                                        <?php break; ?>
                                    <?php case (2): ?>
                                        Program Pendukung
                                        <?php break; ?>
                                    <?php case (1): ?>
                                        Tidak Termasuk Program
                                        <?php break; ?>
                                    <?php default: ?>
                                        -
                                <?php endswitch; ?>
                            </div>

                                <?php if($usulan->prioritas != 'No Atensi'): ?>
                                <div class="col-md-6 mb-2"><strong class="text-muted d-block">Nama Perusahaan/Pemohon Atensi:</strong> <?php echo e($usulan->permohonan_nama); ?></div>
                                <div class="col-12 mb-2"><strong class="text-muted d-block">Uraian Keluhan/Permohonan Atensi:</strong><p><?php echo e($usulan->permohonan_uraian); ?></p></div>
                                <?php endif; ?>

                                <div class="col-12 mt-3"><strong class="text-muted d-block">Lokasi:</strong></div>
                                <div class="col-md-6 mb-2"><?php echo e($usulan->lokasi_jalan); ?>, <?php echo e($usulan->lokasi_desa); ?>, <?php echo e($usulan->lokasi_kecamatan); ?>, <?php echo e($usulan->lokasi_kabupaten_kota); ?>, <?php echo e($usulan->lokasi_provinsi); ?></div>

                                <div class="col-12 mt-3"><strong class="text-muted d-block">Volume Usulan:</strong></div>
                                <?php if(!empty($usulan->volume_usulan['sutm_murni'])): ?>
                                <div class="col-md-6 mb-2">SUTM Murni: <?php echo e($usulan->volume_usulan['sutm_murni']); ?> KMS</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['sutm_tanpa_tiang'])): ?>
                                <div class="col-md-6 mb-2">SUTM Tanpa Tiang: <?php echo e($usulan->volume_usulan['sutm_tanpa_tiang']); ?> KMS</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['sktm'])): ?>
                                <div class="col-md-6 mb-2">SKTM: <?php echo e($usulan->volume_usulan['sktm']); ?> KMS</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['mvtc'])): ?>
                                <div class="col-md-6 mb-2">MVTIC: <?php echo e($usulan->volume_usulan['mvtc']); ?> KMS</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['sutr_murni'])): ?>
                                <div class="col-md-6 mb-2">SUTR Murni: <?php echo e($usulan->volume_usulan['sutr_murni']); ?> KMS</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['sutr_tanpa_tiang'])): ?>
                                <div class="col-md-6 mb-2">SUTR Tanpa Tiang: <?php echo e($usulan->volume_usulan['sutr_tanpa_tiang']); ?> KMS</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['tiang_tm'])): ?>
                                <div class="col-md-6 mb-2">Tiang TM: <?php echo e($usulan->volume_usulan['tiang_tm']); ?> BTG</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['tiang_tr'])): ?>
                                <div class="col-md-6 mb-2">Tiang TR: <?php echo e($usulan->volume_usulan['tiang_tr']); ?> BTG</div>
                                <?php endif; ?>

                                <?php if(isset($usulan->volume_usulan['trafos']) && is_array($usulan->volume_usulan['trafos'])): ?>
                                    <?php $__currentLoopData = $usulan->volume_usulan['trafos']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trafo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(!empty($trafo['gardu']) || !empty($trafo['jumlah']) || !empty($trafo['kapasitas'])): ?>
                                        <div class="col-12 mt-2"><strong>Gardu/Trafo:</strong></div>
                                            <?php if(!empty($trafo['gardu'])): ?>
                                            <div class="col-md-4 mb-2">Gardu: <?php echo e($trafo['gardu']); ?> Set</div>
                                            <?php endif; ?>
                                            <?php if(!empty($trafo['jumlah'])): ?>
                                            <div class="col-md-4 mb-2">Jumlah Trafo: <?php echo e($trafo['jumlah']); ?> Unit</div>
                                            <?php endif; ?>
                                            <?php if(!empty($trafo['kapasitas'])): ?>
                                            <div class="col-md-4 mb-2">Kapasitas: <?php echo e($trafo['kapasitas']); ?> KVA</div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>

                                <?php if(!empty($usulan->volume_usulan['gh_dimensi_x']) || !empty($usulan->volume_usulan['gh_dimensi_y'])): ?>
                                <div class="col-12 mt-2"><strong>Gardu Hubung:</strong></div>
                                    <?php if(!empty($usulan->volume_usulan['gh_dimensi_x'])): ?>
                                    <div class="col-md-6 mb-2">Dimensi X: <?php echo e($usulan->volume_usulan['gh_dimensi_x']); ?> Meter</div>
                                    <?php endif; ?>
                                    <?php if(!empty($usulan->volume_usulan['gh_dimensi_y'])): ?>
                                    <div class="col-md-6 mb-2">Dimensi Y: <?php echo e($usulan->volume_usulan['gh_dimensi_y']); ?> Meter</div>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if(!empty($usulan->volume_usulan['kubikel_incoming']) || !empty($usulan->volume_usulan['kubikel_outgoing']) || !empty($usulan->volume_usulan['kubikel_coupling']) || !empty($usulan->volume_usulan['kubikel_metering'])): ?>
                                <div class="col-12 mt-2"><strong>Kubikel:</strong></div>
                                    <?php if(!empty($usulan->volume_usulan['kubikel_incoming'])): ?>
                                    <div class="col-md-6 mb-2">Incoming: <?php echo e($usulan->volume_usulan['kubikel_incoming']); ?> Cell</div>
                                    <?php endif; ?>
                                    <?php if(!empty($usulan->volume_usulan['kubikel_outgoing'])): ?>
                                    <div class="col-md-6 mb-2">Outgoing: <?php echo e($usulan->volume_usulan['kubikel_outgoing']); ?> Cell</div>
                                    <?php endif; ?>
                                    <?php if(!empty($usulan->volume_usulan['kubikel_metering'])): ?>
                                    <div class="col-md-6 mb-2">Metering: <?php echo e($usulan->volume_usulan['kubikel_metering']); ?> Cell</div>
                                    <?php endif; ?>
                                    <?php if(!empty($usulan->volume_usulan['kubikel_coupling'])): ?>
                                    <div class="col-md-6 mb-2">Coupling: <?php echo e($usulan->volume_usulan['kubikel_coupling']); ?> Cell</div>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if(!empty($usulan->volume_usulan['keypoint_recloser']) || !empty($usulan->volume_usulan['keypoint_pmcb']) || !empty($usulan->volume_usulan['keypoint_lbs_fi']) || !empty($usulan->volume_usulan['keypoint_mof']) || !empty($usulan->volume_usulan['keypoint_lbs_three_ways']) || !empty($usulan->volume_usulan['keypoint_acos_tm']) || !empty($usulan->volume_usulan['keypoint_fiohl'])): ?>
                                <div class="col-12 mt-2"><strong>Keypoint:</strong></div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['keypoint_recloser'])): ?>
                                <div class="col-md-6 mb-2">Recloser: <?php echo e($usulan->volume_usulan['keypoint_recloser']); ?> Set</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['keypoint_pmcb'])): ?>
                                <div class="col-md-6 mb-2">PMCB: <?php echo e($usulan->volume_usulan['keypoint_pmcb']); ?> Set</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['keypoint_lbs_fi'])): ?>
                                <div class="col-md-6 mb-2">LBS-FI: <?php echo e($usulan->volume_usulan['keypoint_lbs_fi']); ?> Set</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['keypoint_mof'])): ?>
                                <div class="col-md-6 mb-2">MOF: <?php echo e($usulan->volume_usulan['keypoint_mof']); ?> Set</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['keypoint_lbs_three_ways'])): ?>
                                <div class="col-md-6 mb-2">LBS Three Ways: <?php echo e($usulan->volume_usulan['keypoint_lbs_three_ways']); ?> Set</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['keypoint_acos_tm'])): ?>
                                <div class="col-md-6 mb-2">ACOS TM: <?php echo e($usulan->volume_usulan['keypoint_acos_tm']); ?> Set</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['keypoint_fiohl'])): ?>
                                <div class="col-md-6 mb-2">FIOHL: <?php echo e($usulan->volume_usulan['keypoint_fiohl']); ?> Titik</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['keypoint_avr_unit']) || !empty($usulan->volume_usulan['keypoint_avr_kva'])): ?>
                                <div class="col-md-6 mb-2">AVR: <?php echo e($usulan->volume_usulan['keypoint_avr_unit']); ?> Unit <?php echo e($usulan->volume_usulan['keypoint_avr_kva']); ?> KVA</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['keypoint_kapasitor_unit']) || !empty($usulan->volume_usulan['keypoint_kapasitor_kvar'])): ?>
                                <div class="col-md-6 mb-2">Kapasitor: <?php echo e($usulan->volume_usulan['keypoint_kapasitor_unit']); ?> Unit <?php echo e($usulan->volume_usulan['keypoint_kapasitor_kvar']); ?> KVAR</div>
                                <?php endif; ?>

                                <?php if(!empty($usulan->volume_usulan['komponen_isolator_tumpu']) || !empty($usulan->volume_usulan['komponen_isolator_tarik']) || !empty($usulan->volume_usulan['komponen_phbtr_2_jurusan']) || !empty($usulan->volume_usulan['komponen_phbtr_4_jurusan']) || !empty($usulan->volume_usulan['komponen_acos_tr']) || !empty($usulan->volume_usulan['komponen_fco']) || !empty($usulan->volume_usulan['komponen_lighting_arrester']) || !empty($usulan->volume_usulan['komponen_gsw']) || !empty($usulan->volume_usulan['komponen_cld']) || !empty($usulan->volume_usulan['komponen_ground_rod']) || !empty($usulan->volume_usulan['komponen_conductor_cover']) || !empty($usulan->volume_usulan['komponen_cover_isolator']) || !empty($usulan->volume_usulan['komponen_cover_fco']) || !empty($usulan->volume_usulan['komponen_cover_bushing_trafo'])): ?>
                                <div class="col-12 mt-2"><strong>Komponen:</strong></div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_isolator_tumpu'])): ?>
                                <div class="col-md-6 mb-2">Isolator Tumpu: <?php echo e($usulan->volume_usulan['komponen_isolator_tumpu']); ?> Set</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_isolator_tarik'])): ?>
                                <div class="col-md-6 mb-2">Isolator Tarik: <?php echo e($usulan->volume_usulan['komponen_isolator_tarik']); ?> Set</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_phbtr_2_jurusan'])): ?>
                                <div class="col-md-6 mb-2">PHBTR 2 Jurusan: <?php echo e($usulan->volume_usulan['komponen_phbtr_2_jurusan']); ?> Bh</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_phbtr_4_jurusan'])): ?>
                                <div class="col-md-6 mb-2">PHBTR 4 Jurusan: <?php echo e($usulan->volume_usulan['komponen_phbtr_4_jurusan']); ?> Bh</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_acos_tr'])): ?>
                                <div class="col-md-6 mb-2">ACOS TR: <?php echo e($usulan->volume_usulan['komponen_acos_tr']); ?> Set</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_fco'])): ?>
                                <div class="col-md-6 mb-2">FCO: <?php echo e($usulan->volume_usulan['komponen_fco']); ?> Set</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_lighting_arrester'])): ?>
                                <div class="col-md-6 mb-2">Lighting Arrester: <?php echo e($usulan->volume_usulan['komponen_lighting_arrester']); ?> Set</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_gsw'])): ?>
                                <div class="col-md-6 mb-2">GSW: <?php echo e($usulan->volume_usulan['komponen_gsw']); ?> Kms</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_cld'])): ?>
                                <div class="col-md-6 mb-2">CLD: <?php echo e($usulan->volume_usulan['komponen_cld']); ?> Set</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_ground_rod'])): ?>
                                <div class="col-md-6 mb-2">Ground Rod / Arde: <?php echo e($usulan->volume_usulan['komponen_ground_rod']); ?> Btg</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_conductor_cover'])): ?>
                                <div class="col-md-6 mb-2">Conductor Cover / Tree Guard: <?php echo e($usulan->volume_usulan['komponen_conductor_cover']); ?> Bh</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_cover_isolator'])): ?>
                                <div class="col-md-6 mb-2">Cover Isolator: <?php echo e($usulan->volume_usulan['komponen_cover_isolator']); ?> Bh</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_cover_fco'])): ?>
                                <div class="col-md-6 mb-2">Cover FCO: <?php echo e($usulan->volume_usulan['komponen_cover_fco']); ?> Set</div>
                                <?php endif; ?>
                                <?php if(!empty($usulan->volume_usulan['komponen_cover_bushing_trafo'])): ?>
                                <div class="col-md-6 mb-2">Cover Bushing Trafo: <?php echo e($usulan->volume_usulan['komponen_cover_bushing_trafo']); ?> Set Trafo</div>
                                <?php endif; ?>

                                <div class="col-12 mt-3"><strong class="text-muted d-block">Hasil Inspeksi:</strong><p><?php echo e($usulan->hasil_inspeksi); ?></p></div>

                                <div class="col-12 mt-3"><strong class="text-muted d-block">Detail Teknis:</strong></div>
                                <div class="col-md-6 mb-2">Nama Penyulang: <?php echo e($usulan->nama_penyulang); ?></div>
                                <div class="col-md-6 mb-2">GI: <?php echo e($usulan->gi); ?></div>
                                <div class="col-md-6 mb-2">TD: <?php echo e($usulan->td); ?></div>
                                <div class="col-md-6 mb-2">Kode Gardu: <?php echo e($usulan->nama_gardu); ?></div>
                                <div class="col-md-6 mb-2">No Gardu: <?php echo e($usulan->no_gardu); ?></div>
                                <div class="col-md-6 mb-2">Tegangan TR Existing (Volt): <?php echo e($usulan->tegangan_tr_volt); ?></div>
                                <div class="col-md-6 mb-2">Tegangan TR Existing (kV): <?php echo e($usulan->tegangan_tr_kv); ?></div>
                                <div class="col-md-6 mb-2">Beban TM Existing (A): <?php echo e($usulan->beban_tm_existing); ?></div>
                                <div class="col-md-6 mb-2">Beban TR Existing (A): <?php echo e($usulan->beban_tr_existing); ?></div>
                                <?php if(is_array($usulan->koordinat_lokasi)): ?>
                                    <?php $__currentLoopData = $usulan->koordinat_lokasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $koordinat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-6 mb-2">Koordinat Lokasi: <?php echo e($koordinat['awal'] ?? ''); ?> - <?php echo e($koordinat['akhir'] ?? ''); ?></div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <div class="col-md-6 mb-2">Koordinat Lokasi: <?php echo e($usulan->koordinat_lokasi); ?></div>
                                <?php endif; ?>

                                <div class="col-12 mt-3">
                                    <strong class="text-muted d-block">Dokumen Awal:</strong>
                                    <div>
                                        <?php if($usulan->path_gambar_gis): ?>
                                        <a href="<?php echo e(route('usulan.gis', $usulan->id)); ?>"target="_blank"class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-image"></i> Gambar GIS</a>
                                        <?php endif; ?>
                                        <?php if($usulan->path_gambar_sincal): ?>
                                        <a href="<?php echo e(Storage::url($usulan->path_gambar_sincal)); ?>" target="_blank" class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-calculator"></i> Gambar/Perhitungan SINCAL</a>
                                        <?php endif; ?>
                                        <?php if($usulan->path_gambar_visio): ?>
                                        <a href="<?php echo e(Storage::url($usulan->path_gambar_visio)); ?>" target="_blank" class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-diagram-3"></i> Gambar Visio/CAD/Lainnya</a>
                                        <?php endif; ?>
                                        <?php if($usulan->path_data_eam_maximo): ?>
                                        <a href="<?php echo e(Storage::url($usulan->path_data_eam_maximo)); ?>" target="_blank" class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-file-earmark-text"></i> Data EAM Maximo / APKT / Lainnya</a>
                                        <?php endif; ?>
                                        <?php if($usulan->path_surat_pendukung): ?>
                                        <a href="<?php echo e(Storage::url($usulan->path_surat_pendukung)); ?>" target="_blank" class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-file-earmark-pdf"></i> Surat Pendukung</a>
                                        <?php endif; ?>
                                        <?php if($usulan->path_dokumentasi): ?>
                                        <a href="<?php echo e(Storage::url($usulan->path_dokumentasi)); ?>" target="_blank" class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-folder"></i> Dokumentasi</a>
                                        <?php endif; ?>
                                        <?php if(!$usulan->path_gambar_gis && !$usulan->path_gambar_sincal && !$usulan->path_gambar_visio && !$usulan->path_data_eam_maximo && !$usulan->path_surat_pendukung && !$usulan->path_dokumentasi): ?>
                                            <p class="text-muted fst-italic">Tidak ada dokumen terlampir.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="verifikasi" role="tabpanel">
                            <h5 class="mb-3">Hasil Verifikasi UP3</h5>
                            <?php if($usulan->status == \App\Models\Usulan::STATUS_DIKEMBALIKAN_ULP): ?>
                                <p><strong>Status:</strong> <span class="badge bg-warning text-dark">Dikembalikan ke Pengusul</span></p>
                                <p class="mt-3 mb-1"><strong>Catatan Pengembalian:</strong></p>
                                <p class="fst-italic bg-light p-2 rounded">"<?php echo e($usulan->catatan_pengembalian); ?>"</p>
                                <?php elseif(in_array($usulan->status, [
                                    \App\Models\Usulan::STATUS_PROSES_PERENCANAAN,
                                    \App\Models\Usulan::STATUS_SELESAI
                                ])): ?>
                                <p><strong>Status:</strong> <span class="badge bg-success">Diterima dan Diteruskan</span></p>
                                <p><strong>Catatan:</strong> <?php echo e($usulan->verifikasi_catatan ?? 'Tidak ada catatan tambahan.'); ?></p>
                                <div>
                                <p>
                                    <strong>Nomor Nota Dinas:</strong>
                                    <?php echo e($usulan->verifikasi_nomor_nota_dinas ?? '-'); ?>

                                </p>
                                    <strong class="text-muted d-block">Dokumen Terlampir:</strong>
                                    <?php if($usulan->verifikasi_path_nota_dinas): ?>
                                        <a href="<?php echo e(Storage::url($usulan->verifikasi_path_nota_dinas)); ?>" target="_blank" class="btn btn-sm btn-outline-secondary mt-1"><i class="bi bi-file-earmark-text"></i> Nota Dinas UP3</a>
                                    <?php else: ?>
                                        <p class="text-muted fst-italic">Tidak ada nota dinas.</p>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">Belum ada data verifikasi dari UP3.</p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="tab-pane fade" id="perencanaan" role="tabpanel">
                            <h5 class="mb-3">Hasil Kajian Bidang Perencanaan</h5>
                             <?php if($usulan->perencanaan_nilai_rab): ?>
                                <div class="row">
                                    <div class="col-md-12 mb-2"><strong class="text-muted d-block">Nilai RAB:</strong> Rp <?php echo e(number_format($usulan->perencanaan_nilai_rab, 0, ',', '.')); ?></div>
                                </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">Belum ada data kajian dari Bidang Perencanaan.</p>
                            <?php endif; ?>

                            <?php if($usulan->jenis_usulan === 'Pemasaran' && $usulan->perencanaan_start_time): ?>
                                <div class="mt-4 pt-3 border-top">
                                    <h6 class="fw-bold">Waktu Proses Perencanaan</h6>
                                    <?php if($usulan->perencanaan_end_time): ?>
                                        <?php
                                            $startTime = \Carbon\Carbon::parse($usulan->perencanaan_start_time);
                                            $endTime = \Carbon\Carbon::parse($usulan->perencanaan_end_time);
                                            $duration = $startTime->diffForHumans($endTime, true);
                                        ?>
                                        <p>Proses perencanaan selesai dalam: <strong><?php echo e($duration); ?></strong></p>
                                    <?php else: ?>
                                        <p>Proses perencanaan dimulai pada: <strong><?php echo e(\Carbon\Carbon::parse($usulan->perencanaan_start_time)->format('d F Y, H:i')); ?></strong> (Sedang berjalan)</p>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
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
            <form action="<?php echo e(route('usulan.verifikasiUlp', $usulan)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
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
            <form action="<?php echo e(route('usulan.verifikasiUlp', $usulan)); ?>" method="POST">
                <?php echo csrf_field(); ?>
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
    <?php $__env->startPush('scripts'); ?>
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
    <?php $__env->stopPush(); ?>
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
<?php /**PATH C:\xampp2\htdocs\siperan-pln\resources\views/usulan/show.blade.php ENDPATH**/ ?>