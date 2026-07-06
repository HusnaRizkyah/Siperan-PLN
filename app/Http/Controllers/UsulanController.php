<?php

namespace App\Http\Controllers;

use App\Models\Usulan;
use App\Models\Jabatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Exports\UsulansExport;

use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class UsulanController extends Controller
{
    public function exportExcel(Request $request)
    {
        $query = Usulan::with('user');
        $user = auth()->user()->load('unit');

        // Role-based query constraints
        if ($user->hasRole('Superadmin') || $user->hasRole('Monitoring Usulan Seluruh ULP')) {
            // No additional constraints for these roles, they can see everything.
        } elseif ($user->hasRole('Monitoring Usulan ULP Sendiri') && $user->unit) {
            $unitName = $user->unit->nama_unit;
            $baseUnitName = str_replace('ULP ', '', $unitName);
            $possibleNames = [$unitName, $baseUnitName, str_replace(' ', '', $baseUnitName)];
            $query->where(function ($q) use ($possibleNames, $user) {
                $q->whereIn('ulp', $possibleNames)->orWhere('user_id', $user->id);
            });
        } else {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('nama_usulan')) {
            $query->where('nama_usulan', 'like', '%' . $request->nama_usulan . '%');
        }

        if ($request->filled('uid')) {
            $query->where('uid', 'like', '%' . $request->uid . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('jenis_usulan')) {
            $query->where('jenis_usulan', $request->jenis_usulan);
        }
        
        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }
        
        if ($request->filled('ulp')) {
            $query->where('ulp', $request->ulp);
        }
        
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }
        
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        }

        $usulans = $query->latest()->get();

        return Excel::download(new UsulansExport($usulans), 'usulans.xlsx');
    }

    public function index(Request $request)
    {
        $query = Usulan::with('user');
        $user = auth()->user()->load('unit');
        
        // Role-based query constraints
        if ($user->hasRole('Superadmin') || $user->hasRole('Monitoring Usulan Seluruh ULP')) {
            // No additional constraints for these roles, they can see everything.
        } elseif ($user->hasRole('Monitoring Usulan ULP Sendiri') && $user->unit) {
            $unitName = $user->unit->nama_unit;
            $baseUnitName = str_replace('ULP ', '', $unitName);
            $possibleNames = [$unitName, $baseUnitName, str_replace(' ', '', $baseUnitName)];
            $query->where(function ($q) use ($possibleNames, $user) {
                $q->whereIn('ulp', $possibleNames)->orWhere('user_id', $user->id);
            });
        } else {
            $query->where('user_id', $user->id);
        }

        // Filter logic from the view
        if ($request->filled('nama_usulan')) {
            $query->where('nama_usulan', 'like', '%' . $request->nama_usulan . '%');
        }

        if ($request->filled('uid')) {
            $query->where('uid', 'like', '%' . $request->uid . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis_usulan')) {
            $query->where('jenis_usulan', $request->jenis_usulan);
        }

        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        if ($request->filled('ulp')) {
            $query->where('ulp', $request->ulp);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        }


        $usulans = $query->latest()->get();

        return view('usulan.index', [
            'usulans' => $usulans,
            'request' => $request,
        ]);
    }


    public function create()
    {
        return view('usulan.create');
    }

        public function store(Request $request)
    {
        $request->validate([
            'ulp' => 'required',
            'jenis_usulan' => 'required',
            'nama_usulan' => 'required|string|max:255',
            'detail_jenis' => 'required_if:jenis_usulan,Keandalan,PPK',
            'pemasaran_details' => 'required_if:jenis_usulan,Pemasaran|array',
            'pemasaran_details.*.pemasaran_sub_jenis' => 'required_if:jenis_usulan,Pemasaran',
            'pemasaran_details.*.pemasaran_nama' => 'required_if:jenis_usulan,Pemasaran',
            'pemasaran_details.*.pemasaran_daya_awal' => 'required_if:pemasaran_details.*.pemasaran_sub_jenis,Perubahan Daya',
            'pemasaran_details.*.pemasaran_daya_akhir' => 'required_if:jenis_usulan,Pemasaran',
            'pemasaran_details.*.jumlah_pelanggan' => 'required_if:jenis_usulan,Pemasaran',
            'prioritas' => 'required',
            'manfaat_usulan' => 'required',
            'program_pemerintah' => 'required',
            'permohonan_nama' => 'nullable',
            'permohonan_uraian' => 'nullable',
            'hasil_inspeksi' => 'nullable',
            'sutm_murni' => 'nullable|numeric',
            'sutm_tanpa_tiang' => 'nullable|numeric',
            'sktm' => 'nullable|numeric',
            'mvtc' => 'nullable|numeric',
            'sutr_murni' => 'nullable|numeric',
            'sutr_tanpa_tiang' => 'nullable|numeric',
            'tiang_tm' => 'nullable|integer',
            'tiang_tr' => 'nullable|integer',
            'trafos' => 'nullable|array',
            'trafos.*.jumlah' => 'nullable|integer|min:0',
            'trafos.*.kapasitas' => 'nullable|numeric|min:0',
            'trafos.*.gardu' => 'nullable|integer|min:0',
            'jumlah_pelanggan' => 'nullable|integer',
            'gh_dimensi_x' => 'nullable|numeric',
            'gh_dimensi_y' => 'nullable|numeric',
            'kubikel_incoming' => 'nullable|integer',
            'kubikel_outgoing' => 'nullable|integer',
            'kubikel_coupling' => 'nullable|integer',
            'kubikel_metering' => 'nullable|integer',
            'keypoint_recloser' => 'nullable|integer',
            'keypoint_pmcb' => 'nullable|integer',
            'keypoint_lbs_fi' => 'nullable|integer',
            'keypoint_lbs_three_ways' => 'nullable|numeric',
            'keypoint_acos_tm' => 'nullable|numeric',
            'keypoint_fiohl' => 'nullable|numeric',
            'keypoint_mof' => 'nullable|numeric',
            'komponen_isolator_tumpu' => 'nullable|numeric',
            'komponen_isolator_tarik' => 'nullable|numeric',
            'komponen_phbtr_2_jurusan' => 'nullable|numeric',
            'komponen_phbtr_4_jurusan' => 'nullable|numeric',
            'komponen_acos_tr' => 'nullable|numeric',
            'komponen_fco' => 'nullable|numeric',
            'komponen_lighting_arrester' => 'nullable|numeric',
            'komponen_gsw' => 'nullable|numeric',
            'komponen_cld' => 'nullable|numeric',
            'komponen_ground_rod' => 'nullable|numeric',
            'komponen_conductor_cover' => 'nullable|numeric',
            'komponen_cover_isolator' => 'nullable|numeric',
            'komponen_cover_fco' => 'nullable|numeric',
            'komponen_cover_bushing_trafo' => 'nullable|numeric',
            'keypoint_avr_unit' => 'nullable|numeric',
            'keypoint_avr_kva' => 'nullable|numeric',
            'keypoint_kapasitor_unit' => 'nullable|numeric',
            'keypoint_kapasitor_kvar' => 'nullable|numeric',
            'nama_penyulang' => 'nullable',
            'gi' => 'nullable',
            'td' => 'nullable',
            'nama_gardu' => 'nullable',
            'no_gardu' => 'nullable',
            'tegangan_tr_volt' => 'nullable',
            'tegangan_tr_kv' => 'nullable',
            'beban_tm_existing' => 'nullable',
            'beban_tr_existing' => 'nullable',
            'koordinat_lokasi' => 'nullable|array',
            'koordinat_lokasi.*.awal' => 'nullable|string',
            'koordinat_lokasi.*.akhir' => 'nullable|string',
            'gambar_gis' => 'nullable|file|max:2048',
            'gambar_sincal' => 'nullable|file|max:2048',
            'gambar_visio' => 'nullable|file|max:2048',
            'surat_pendukung' => 'nullable|file|max:2048',
            'dokumentasi' => 'nullable|file|max:2048',
            'data_eam_maximo' => 'nullable|file|max:2048',
        ]);

        if (!$request->hasFile('gambar_gis') && !$request->hasFile('gambar_sincal') && !$request->hasFile('gambar_visio')) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'gambar_gis' => 'Wajib mengunggah minimal salah satu dari tiga dokumen: Gambar GIS, Gambar/Perhitungan SINCAL, atau Gambar Visio/CAD/Lainnya.',
            ]);
        }

        $pathGis = $request->hasFile('gambar_gis') ? $request->file('gambar_gis')->store('dokumen_usulan', 'public') : null;
        $namaGis = $request->hasFile('gambar_gis')? $request->file('gambar_gis')->getClientOriginalName(): null;
        $pathSincal = $request->hasFile('gambar_sincal') ? $request->file('gambar_sincal')->store('dokumen_usulan', 'public') : null;
        $pathVisio = $request->hasFile('gambar_visio') ? $request->file('gambar_visio')->store('dokumen_usulan', 'public') : null;
        $pathDataEamMaximo = $request->hasFile('data_eam_maximo') ? $request->file('data_eam_maximo')->store('dokumen_usulan', 'public') : null;
        $pathSurat = $request->hasFile('surat_pendukung') ? $request->file('surat_pendukung')->store('dokumen_usulan', 'public') : null;
        $pathDokumentasi = $request->hasFile('dokumentasi') ? $request->file('dokumentasi')->store('dokumen_usulan', 'public') : null;
        
        // UID Generation
        $jenis_usulan_abbr = '';
        switch ($request->jenis_usulan) {
            case 'Keandalan':
                $jenis_usulan_abbr = 'K';
                break;
            case 'Efisiensi':
                $jenis_usulan_abbr = 'E';
                break;
            case 'Keselamatan Ketenagalistrikan':
                $jenis_usulan_abbr = 'KK';
                break;
            case 'Pemasaran':
                $jenis_usulan_abbr = 'P';
                break;
            case 'PPK':
                $jenis_usulan_abbr = 'PPK';
                break;
        }

        $ulp_abbr = '';
        switch ($request->ulp) {
            case 'ULP Indralaya':
                $ulp_abbr = 'I';
                break;
            case 'ULP Prabumulih':
                $ulp_abbr = 'P';
                break;
            case 'ULP Kayu Agung':
                $ulp_abbr = 'K';
                break;
            case 'ULP Tugu Mulyo':
                $ulp_abbr = 'T';
                break;
        }

        $year = date('Y');
        $count = Usulan::where('jenis_usulan', $request->jenis_usulan)
            ->where('ulp', $request->ulp)
            ->whereYear('created_at', $year)
            ->count();
        
        $next_no = $count + 1;
        $padded_no = str_pad($next_no, 3, '0', STR_PAD_LEFT);

        $volumeData = [
            'sutm_murni' => $request->sutm_murni, 'sutm_tanpa_tiang' => $request->sutm_tanpa_tiang,
            'sktm' => $request->sktm, 'mvtc' => $request->mvtc,
            'sutr_murni' => $request->sutr_murni, 'sutr_tanpa_tiang' => $request->sutr_tanpa_tiang,
            'tiang_tm' => $request->tiang_tm, 'tiang_tr' => $request->tiang_tr,
            'trafos' => $request->trafos,
            'gh_dimensi_x' => $request->gh_dimensi_x,
            'gh_dimensi_y' => $request->gh_dimensi_y,
            'kubikel_incoming' => $request->kubikel_incoming,
            'kubikel_outgoing' => $request->kubikel_outgoing,
            'kubikel_coupling' => $request->kubikel_coupling,
            'kubikel_metering' => $request->kubikel_metering,
            'keypoint_recloser' => $request->keypoint_recloser,
            'keypoint_pmcb' => $request->keypoint_pmcb,
            'keypoint_lbs_fi' => $request->keypoint_lbs_fi,
            'keypoint_lbs_three_ways' => $request->keypoint_lbs_three_ways,
            'keypoint_acos_tm' => $request->keypoint_acos_tm,
            'keypoint_fiohl' => $request->keypoint_fiohl,
            'keypoint_mof' => $request->keypoint_mof,
            'keypoint_avr_unit' => $request->keypoint_avr_unit,
            'keypoint_avr_kva' => $request->keypoint_avr_kva,
            'keypoint_kapasitor_unit' => $request->keypoint_kapasitor_unit,
            'keypoint_kapasitor_kvar' => $request->keypoint_kapasitor_kvar,
            'komponen_isolator_tumpu' => $request->komponen_isolator_tumpu,
            'komponen_isolator_tarik' => $request->komponen_isolator_tarik,
            'komponen_phbtr_2_jurusan' => $request->komponen_phbtr_2_jurusan,
            'komponen_phbtr_4_jurusan' => $request->komponen_phbtr_4_jurusan,
            'komponen_acos_tr' => $request->komponen_acos_tr,
            'komponen_fco' => $request->komponen_fco,
            'komponen_lighting_arrester' => $request->komponen_lighting_arrester,
            'komponen_gsw' => $request->komponen_gsw,
            'komponen_cld' => $request->komponen_cld,
            'komponen_ground_rod' => $request->komponen_ground_rod,
            'komponen_conductor_cover' => $request->komponen_conductor_cover,
            'komponen_cover_isolator' => $request->komponen_cover_isolator,
            'komponen_cover_fco' => $request->komponen_cover_fco,
            'komponen_cover_bushing_trafo' => $request->komponen_cover_bushing_trafo,
        ];

        $uid = "{$jenis_usulan_abbr}.{$ulp_abbr}.{$padded_no}.{$year}";
        $cekUid = Usulan::where('uid', $uid)->exists();
        if ($cekUid) {
            return back()->withErrors([
                'uid' => 'UID sudah ada (duplikasi). Silakan coba lagi.'
            ])->withInput();
        }

        $usulan = Usulan::create([
            'uid' => $uid,
            'user_id' => auth()->id(),
            'ulp' => $request->ulp,
            'jenis_usulan' => $request->jenis_usulan,
            'nama_usulan' => $request->nama_usulan,
            'detail_jenis' => $request->jenis_usulan === 'Efisiensi' ? $request->efisiensi_sub : $request->detail_jenis,
            'pemasaran_details' => $request->pemasaran_details,
            'prioritas' => $request->prioritas,
            'manfaat_usulan' => $request->manfaat_usulan,
            'program_pemerintah' => $request->program_pemerintah,
            'lokasi_provinsi' => $request->lokasi_provinsi,
            'lokasi_kabupaten_kota' => $request->lokasi_kabupaten_kota,
            'lokasi_kecamatan' => $request->lokasi_kecamatan,
            'lokasi_desa' => $request->lokasi_desa,
            'lokasi_jalan' => $request->lokasi_jalan,
            'volume_usulan' => $volumeData,
            'path_gambar_gis' => $pathGis,
            'nama_gambar_gis' => $namaGis,
            'path_gambar_sincal' => $pathSincal,
            'path_gambar_visio' => $pathVisio,
            'path_surat_pendukung' => $pathSurat,
            'path_dokumentasi' => $pathDokumentasi,
            'permohonan_nama' => $request->permohonan_nama,
            'permohonan_uraian' => $request->permohonan_uraian,
            'hasil_inspeksi' => $request->hasil_inspeksi,
            'nama_penyulang' => $request->nama_penyulang,
            'gi' => $request->gi,
            'td' => $request->td,
            'nama_gardu' => $request->nama_gardu,
            'no_gardu' => $request->no_gardu,
            'tegangan_tr_volt' => $request->tegangan_tr_volt,
            'tegangan_tr_kv' => $request->tegangan_tr_kv,
            'beban_tm_existing' => $request->beban_tm_existing,
            'beban_tr_existing' => $request->beban_tr_existing,
            'koordinat_lokasi' => $request->koordinat_lokasi,
            'verifikasi_nomor_nota_dinas' => $request->verifikasi_nomor_nota_dinas,
            'status' => Usulan::STATUS_VERIFIKASI_ULP, 
        ]);

        sendNotificationToUser(
            auth()->user(),
            'Usulan Terkirim',
            'Usulan Anda dengan jenis ' . $usulan->jenis_usulan . ' telah berhasil dikirim dan sedang menunggu verifikasi UP3.',
            route('usulan.show', $usulan->id)
        );

        $notificationMessage = 'Usulan baru dengan jenis ' . $usulan->jenis_usulan . ' dari ' . auth()->user()->name . ' membutuhkan verifikasi Anda.';
        if ($request->input('is_duplicate') == '1') {
            $notificationMessage .= ' Peringatan: Usulan ini memiliki lokasi yang sama dengan usulan lain.';
        }

        sendNotificationToJabatan(
            'Asman Jaringan',
            'Usulan Baru Masuk',
            $notificationMessage,
            route('usulan.show', $usulan->id)
        );

        return redirect()->route('usulan.index')->with('success', 'Usulan berhasil dikirim untuk verifikasi.');
    }

    public function checkLocation(Request $request)
    {
        // Check 1: Based on detailed location, only if all parts are present
        if ($request->filled('lokasi_provinsi') && $request->filled('lokasi_kabupaten_kota') && $request->filled('lokasi_kecamatan') && $request->filled('lokasi_desa') && $request->filled('lokasi_jalan')) {
            $locationQuery = Usulan::query()
                ->where('lokasi_provinsi', $request->lokasi_provinsi)
                ->where('lokasi_kabupaten_kota', $request->lokasi_kabupaten_kota)
                ->where('lokasi_kecamatan', $request->lokasi_kecamatan)
                ->where('lokasi_desa', $request->lokasi_desa)
                ->where('lokasi_jalan', $request->lokasi_jalan);
            
            $existingByLocation = $locationQuery->first();

            if ($existingByLocation) {
                return response()->json([
                    'exists' => true,
                    'reason' => 'lokasi',
                    'usulan' => [
                        'id' => $existingByLocation->id,
                        'uid' => $existingByLocation->uid,
                        'status' => $existingByLocation->status,
                    ]
                ]);
            }
        }

        // Check 2: Based on No Gardu, if it's provided
        if ($request->filled('no_gardu')) {
            $existingByGardu = Usulan::where('no_gardu', $request->no_gardu)->whereNotNull('no_gardu')->first();
            if ($existingByGardu) {
                return response()->json([
                    'exists' => true,
                    'reason' => 'gardu',
                    'usulan' => [
                        'id' => $existingByGardu->id,
                        'uid' => $existingByGardu->uid,
                        'status' => $existingByGardu->status,
                    ]
                ]);
            }
        }

        return response()->json(['exists' => false]);
    }
    

    public function show(Usulan $usulan)
    {
        $usulan->load('user');

        $similarUsulans = Usulan::where('id', '!=', $usulan->id)
            ->where('lokasi_provinsi', $usulan->lokasi_provinsi)
            ->where('lokasi_kabupaten_kota', $usulan->lokasi_kabupaten_kota)
            ->where('lokasi_kecamatan', $usulan->lokasi_kecamatan)
            ->where('lokasi_desa', $usulan->lokasi_desa)
            ->where('lokasi_jalan', $usulan->lokasi_jalan)
            ->get();

        return view('usulan.show', compact('usulan', 'similarUsulans'));
    }

    public function edit(Usulan $usulan)
    {
        $user = auth()->user();
    
        $isReturned = in_array($usulan->status, [
            Usulan::STATUS_DIKEMBALIKAN_ULP,
            'Dikembalikan UP3'
        ]);
    
        if (!$isReturned && $user->id != 8) {
            abort(403, 'Hanya usulan yang dikembalikan yang dapat di-edit.');
        }
    
        if ($user->hasRole('Superadmin') || $user->id == $usulan->user_id || $user->id == 8) {
            return view('usulan.edit', compact('usulan'));
        }
    
        abort(403, 'ANDA TIDAK BERHAK MENGAKSES HALAMAN INI.');
    }

        public function update(Request $request, Usulan $usulan)
    {
        $user = auth()->user();
        $isReturned = in_array($usulan->status, [Usulan::STATUS_DIKEMBALIKAN_ULP, 'Dikembalikan UP3']);

        if (!$isReturned) {
            abort(403, 'Hanya usulan yang dikembalikan yang dapat di-update.');
        }

        if (!$user->hasRole('Superadmin') && $user->id != $usulan->user_id) {
            abort(403, 'ANDA TIDAK BERHAK MELAKUKAN AKSI INI.');
        }

        $request->validate([
            'ulp' => 'required',
            'jenis_usulan' => 'required',
            'nama_usulan' => 'required|string|max:255',
            'detail_jenis' => 'required_if:jenis_usulan,Keandalan,PPK',
            'pemasaran_details' => 'required_if:jenis_usulan,Pemasaran|array',
            'pemasaran_details.*.pemasaran_sub_jenis' => 'required_if:jenis_usulan,Pemasaran',
            'pemasaran_details.*.pemasaran_nama' => 'required_if:jenis_usulan,Pemasaran',
            'pemasaran_details.*.pemasaran_daya_awal' => 'required_if:pemasaran_details.*.pemasaran_sub_jenis,Perubahan Daya',
            'pemasaran_details.*.pemasaran_daya_akhir' => 'required_if:jenis_usulan,Pemasaran',
            'pemasaran_details.*.jumlah_pelanggan' => 'required_if:jenis_usulan,Pemasaran',
            'prioritas' => 'required',
            'manfaat_usulan' => 'required',
            'program_pemerintah' => 'required',
            'lokasi_provinsi' => 'nullable',
            'lokasi_kabupaten_kota' => 'nullable',
            'lokasi_kecamatan' => 'nullable',
            'lokasi_desa' => 'nullable',
            'lokasi_jalan' => 'nullable',
            'gambar_gis' => 'nullable|file|max:2048',
            'gambar_sincal' => 'nullable|file|max:2048',
            'gambar_visio' => 'nullable|file|max:2048',
            'surat_pendukung' => 'nullable|file|max:2048',
            'dokumentasi' => 'nullable|file|max:2048',
            'data_eam_maximo' => 'nullable|file|max:2048',
            'permohonan_nama' => 'nullable',
            'permohonan_uraian' => 'nullable',
            'hasil_inspeksi' => 'nullable',
            'sutm_murni' => 'nullable|numeric',
            'sutm_tanpa_tiang' => 'nullable|numeric',
            'sktm' => 'nullable|numeric',
            'mvtc' => 'nullable|numeric',
            'sutr_murni' => 'nullable|numeric',
            'sutr_tanpa_tiang' => 'nullable|numeric',
            'tiang_tm' => 'nullable|integer',
            'tiang_tr' => 'nullable|integer',
            'trafos' => 'nullable|array',
            'trafos.*.jumlah' => 'nullable|integer|min:0',
            'trafos.*.kapasitas' => 'nullable|numeric|min:0',
            'trafos.*.gardu' => 'nullable|integer|min:0',
            'jumlah_pelanggan' => 'nullable|integer',
            'gh_dimensi_x' => 'nullable|numeric',
            'gh_dimensi_y' => 'nullable|numeric',
            'kubikel_incoming' => 'nullable|integer',
            'kubikel_outgoing' => 'nullable|integer',
            'kubikel_coupling' => 'nullable|integer',
            'kubikel_metering' => 'nullable|integer',
            'keypoint_recloser' => 'nullable|integer',
            'keypoint_pmcb' => 'nullable|integer',
            'keypoint_lbs_fi' => 'nullable|integer',
            'keypoint_lbs_three_ways' => 'nullable|numeric',
            'keypoint_acos_tm' => 'nullable|numeric',
            'keypoint_fiohl' => 'nullable|numeric',
            'keypoint_mof' => 'nullable|numeric',
            'komponen_isolator_tumpu' => 'nullable|numeric',
            'komponen_isolator_tarik' => 'nullable|numeric',
            'komponen_phbtr_2_jurusan' => 'nullable|numeric',
            'komponen_phbtr_4_jurusan' => 'nullable|numeric',
            'komponen_acos_tr' => 'nullable|numeric',
            'komponen_fco' => 'nullable|numeric',
            'komponen_lighting_arrester' => 'nullable|numeric',
            'komponen_gsw' => 'nullable|numeric',
            'komponen_cld' => 'nullable|numeric',
            'komponen_ground_rod' => 'nullable|numeric',
            'komponen_conductor_cover' => 'nullable|numeric',
            'komponen_cover_isolator' => 'nullable|numeric',
            'komponen_cover_fco' => 'nullable|numeric',
            'komponen_cover_bushing_trafo' => 'nullable|numeric',
            'keypoint_avr_unit' => 'nullable|numeric',
            'keypoint_avr_kva' => 'nullable|numeric',
            'keypoint_kapasitor_unit' => 'nullable|numeric',
            'keypoint_kapasitor_kvar' => 'nullable|numeric',
            'nama_penyulang' => 'nullable',
            'gi' => 'nullable',
            'td' => 'nullable',
            'nama_gardu' => 'nullable',
            'no_gardu' => 'nullable',
            'tegangan_tr_volt' => 'nullable',
            'tegangan_tr_kv' => 'nullable',
            'beban_tm_existing' => 'nullable',
            'beban_tr_existing' => 'nullable',
            'koordinat_lokasi' => 'nullable|array',
            'koordinat_lokasi.*.awal' => 'nullable|string',
            'koordinat_lokasi.*.akhir' => 'nullable|string',
        ]);
        
        if (!$request->hasFile('gambar_gis') && !$request->hasFile('gambar_sincal') && !$request->hasFile('gambar_visio') && !$usulan->path_gambar_gis && !$usulan->path_gambar_sincal && !$usulan->path_gambar_visio) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'gambar_gis' => 'Wajib ada minimal salah satu dari tiga dokumen: Gambar GIS, Gambar/Perhitungan SINCAL, atau Gambar Visio/CAD/Lainnya.',
            ]);
        }


        $usulan->fill($request->only([
            'ulp', 'jenis_usulan', 'nama_usulan','detail_jenis', 'prioritas', 'manfaat_usulan','program_pemerintah',
            'lokasi_provinsi', 'lokasi_kabupaten_kota', 'lokasi_kecamatan', 'lokasi_desa', 'lokasi_jalan',
            'permohonan_nama', 'permohonan_uraian', 'hasil_inspeksi',
            'pemasaran_details', 'nama_penyulang', 'gi', 'td', 'nama_gardu', 'no_gardu',
            'tegangan_tr_volt', 'tegangan_tr_kv', 'beban_tm_existing', 'beban_tr_existing', 'koordinat_lokasi'
        ]));

        $volumeData = [
            'sutm_murni' => $request->sutm_murni, 'sutm_tanpa_tiang' => $request->sutm_tanpa_tiang,
            'sktm' => $request->sktm, 'mvtc' => $request->mvtc,
            'sutr_murni' => $request->sutr_murni, 'sutr_tanpa_tiang' => $request->sutr_tanpa_tiang,
            'tiang_tm' => $request->tiang_tm, 'tiang_tr' => $request->tiang_tr,
            'trafos' => $request->trafos,
            'gh_dimensi_x' => $request->gh_dimensi_x,
            'gh_dimensi_y' => $request->gh_dimensi_y,
            'kubikel_incoming' => $request->kubikel_incoming,
            'kubikel_outgoing' => $request->kubikel_outgoing,
            'kubikel_coupling' => $request->kubikel_coupling,
            'kubikel_metering' => $request->kubikel_metering,
            'keypoint_recloser' => $request->keypoint_recloser,
            'keypoint_pmcb' => $request->keypoint_pmcb,
            'keypoint_lbs_fi' => $request->keypoint_lbs_fi,
            'keypoint_lbs_three_ways' => $request->keypoint_lbs_three_ways,
            'keypoint_acos_tm' => $request->keypoint_acos_tm,
            'keypoint_fiohl' => $request->keypoint_fiohl,
            'keypoint_mof' => $request->keypoint_mof,
            'keypoint_avr_unit' => $request->keypoint_avr_unit,
            'keypoint_avr_kva' => $request->keypoint_avr_kva,
            'keypoint_kapasitor_unit' => $request->keypoint_kapasitor_unit,
            'keypoint_kapasitor_kvar' => $request->keypoint_kapasitor_kvar,
            'komponen_isolator_tumpu' => $request->komponen_isolator_tumpu,
            'komponen_isolator_tarik' => $request->komponen_isolator_tarik,
            'komponen_phbtr_2_jurusan' => $request->komponen_phbtr_2_jurusan,
            'komponen_phbtr_4_jurusan' => $request->komponen_phbtr_4_jurusan,
            'komponen_acos_tr' => $request->komponen_acos_tr,
            'komponen_fco' => $request->komponen_fco,
            'komponen_lighting_arrester' => $request->komponen_lighting_arrester,
            'komponen_gsw' => $request->komponen_gsw,
            'komponen_cld' => $request->komponen_cld,
            'komponen_ground_rod' => $request->komponen_ground_rod,
            'komponen_conductor_cover' => $request->komponen_conductor_cover,
            'komponen_cover_isolator' => $request->komponen_cover_isolator,
            'komponen_cover_fco' => $request->komponen_cover_fco,
            'komponen_cover_bushing_trafo' => $request->komponen_cover_bushing_trafo,
        ];
        $usulan->volume_usulan = $volumeData;

        if ($request->hasFile('gambar_gis')) {
            if ($usulan->path_gambar_gis) {
                Storage::disk('public')->delete($usulan->path_gambar_gis);
            }
            $usulan->path_gambar_gis = $request->file('gambar_gis')->store('dokumen_usulan', 'public');
            $usulan->nama_gambar_gis = $request->file('gambar_gis')->getClientOriginalName();
        }
        if ($request->hasFile('gambar_sincal')) {
            if ($usulan->path_gambar_sincal) {
                Storage::disk('public')->delete($usulan->path_gambar_sincal);
            }
            $usulan->path_gambar_sincal = $request->file('gambar_sincal')->store('dokumen_usulan', 'public');
        }
        if ($request->hasFile('gambar_visio')) {
            if ($usulan->path_gambar_visio) {
                Storage::disk('public')->delete($usulan->path_gambar_visio);
            }
            $usulan->path_gambar_visio = $request->file('gambar_visio')->store('dokumen_usulan', 'public');
        }
        if ($request->hasFile('data_eam_maximo')) {
            if ($usulan->path_data_eam_maximo) {
                Storage::disk('public')->delete($usulan->path_data_eam_maximo);
            }
            $usulan->path_data_eam_maximo = $request->file('data_eam_maximo')->store('dokumen_usulan', 'public');
        }

        if ($request->hasFile('surat_pendukung')) {
            if ($usulan->path_surat_pendukung) {
                Storage::disk('public')->delete($usulan->path_surat_pendukung);
            }
            $usulan->path_surat_pendukung = $request->file('surat_pendukung')->store('dokumen_usulan', 'public');
        }

        if ($request->hasFile('dokumentasi')) {
            if ($usulan->path_dokumentasi) {
                Storage::disk('public')->delete($usulan->path_dokumentasi);
            }
            $usulan->path_dokumentasi = $request->file('dokumentasi')->store('dokumen_usulan', 'public');
        }
        
        $usulan->status = Usulan::STATUS_VERIFIKASI_ULP;
        $usulan->save();

        sendNotificationToJabatan(
            
            'Asman Jaringan', 
            'Usulan Diperbaiki & Dikirim Ulang',
            'Usulan dengan jenis ' . $usulan->jenis_usulan . ' dari ' . $usulan->user->name . ' telah diperbaiki dan menunggu verifikasi ulang Anda.',
            route('usulan.show', $usulan->id)
        );

        return redirect()->route('usulan.show', $usulan)->with('success', 'Usulan berhasil diperbarui dan dikirim ulang untuk verifikasi.');
    }


    public function verifikasiUlp(Request $request, Usulan $usulan)
    {
        $request->validate([
            'action' => 'required|in:terima,kembalikan',
            'verifikasi_nomor_nota_dinas' => 'nullable|string|max:255',
            'catatan_pengembalian' => 'required_if:action,kembalikan|string',
            'nota_dinas' => 'nullable|file|mimes:pdf,jpg,png',
        ], [
            'catatan_pengembalian.required_if' => 'Catatan pengembalian wajib diisi saat usulan dikembalikan.',
        ]);

        if ($request->action === 'terima') {
            $pathNotaDinas = null;
            if ($request->hasFile('nota_dinas')) {
                $pathNotaDinas = $request->file('nota_dinas')->store('dokumen_verifikasi', 'public');
            }
            
            $updateData = [
                'verifikasi_nomor_nota_dinas' => $request->verifikasi_nomor_nota_dinas,
                'verifikasi_path_nota_dinas' => $pathNotaDinas,
                'status' => Usulan::STATUS_PROSES_PERENCANAAN,
            ];

            if ($usulan->jenis_usulan === 'Pemasaran') {
                $updateData['perencanaan_start_time'] = now();
            }

            $usulan->update($updateData);

            sendNotificationToUser(
                $usulan->user,
                'Usulan Diterima UP3',
                'Usulan Anda dengan jenis ' . $usulan->jenis_usulan . ' telah diterima oleh UP3 dan diteruskan ke bagian Perencanaan.',
                route('usulan.show', $usulan->id)
            );

            sendNotificationToUnit(
                'UP3 Bidang Perencanaan',
                'Usulan Baru untuk Perencanaan',
                'Usulan baru dengan jenis ' . $usulan->jenis_usulan . ' dari ' . $usulan->user->name . ' telah diteruskan ke bagian Perencanaan.',
                route('usulan.show', $usulan->id)
            );

            return redirect()->route('usulan.show', $usulan)->with('success', 'Usulan diterima dan diteruskan ke Perencanaan.');
        } else {
            $usulan->update([
                'status' => Usulan::STATUS_DIKEMBALIKAN_ULP,
                'catatan_pengembalian' => $request->catatan_pengembalian,
            ]);
            sendNotificationToUser(
                $usulan->user,
                'Usulan Dikembalikan UP3',
                'Usulan Anda dengan jenis ' . $usulan->jenis_usulan . ' telah dikembalikan oleh UP3 dengan catatan: ' . $usulan->catatan_pengembalian . '. Mohon perbaiki dan kirim ulang.',
                route('usulan.show', $usulan->id)
            );
            return redirect()->route('usulan.show', $usulan)->with('success', 'Usulan telah dikembalikan kepada pengusul.');
        }
    }

    public function resubmit(Request $request, Usulan $usulan)
    {
        if (auth()->id() !== $usulan->user_id) {
            abort(403);
        }
        $usulan->update([
            'status' => Usulan::STATUS_VERIFIKASI_ULP, 
        ]);

        sendNotificationToJabatan(
            'Asman Jaringan', 
            'Usulan Dikirim Ulang',
            'Usulan dengan jenis ' . $usulan->jenis_usulan . ' dari ' . $usulan->user->name . ' telah dikirim ulang dan menunggu verifikasi Anda.',
            route('usulan.show', $usulan->id)
        );
        return redirect()->route('usulan.show', $usulan)->with('success', 'Usulan yang diperbaiki telah dikirim ulang.');
    }

    public function prosesPerencanaan(Request $request, Usulan $usulan)
{
    $userId = auth()->id();

    if (!in_array($userId, [8, 9])) {
        abort(403, 'ANDA TIDAK BERHAK MELAKUKAN AKSI INI.');
    }

    $request->validate([
        'perencanaan_nilai_rab' => 'nullable',
    ]);

    $updateData = [];

    if ($request->perencanaan_nilai_rab) {

        $updateData['perencanaan_nilai_rab']
            = str_replace(['Rp ', '.'], '', $request->perencanaan_nilai_rab);
    
        $updateData['status'] = 'Selesai';
    }
   
    if ($usulan->jenis_usulan === 'Pemasaran' && $usulan->perencanaan_start_time) {
        $updateData['perencanaan_end_time'] = now();
    }

    $usulan->update($updateData);

    sendNotificationToUser(
        $usulan->user,
        'Proses Perencanaan Selesai',
        'Usulan Anda telah diproses oleh bagian perencanaan.',
        route('usulan.show', $usulan->id)
    );

    return redirect()
        ->route('usulan.show', $usulan)
        ->with('success', 'Proses perencanaan berhasil diperbarui.');
}

        public function updateRKAP(Request $request, Usulan $usulan)
    {
        $request->validate([
            'status' => 'required'
        ], [
            'status.required' => 'Status wajib diisi.'
        ]);

        $usulan->update([
            'status' => $request->status
        ]);

        return redirect()->route('usulan.show', $usulan)
            ->with('success', 'Status RKAP berhasil diperbarui.');
    }

    public function dataUsulanPrioritas()
    {
        $usulans = Usulan::where('status', 'Selesai')
                    ->latest()
                    ->get();

        return view('prioritas.data-usulan', compact('usulans'));
    }

    public function lihatGis($id)
    {
        $usulan = Usulan::findOrFail($id);

        return view('usulan.lihat-gis', compact('usulan'));
    }

    public function destroy(Usulan $usulan)
    {
        if(auth()->id() != 9){
            abort(403, 'Anda tidak memiliki akses.');
        }

        DB::transaction(function () use ($usulan) {

            $usulan_files = [
                $usulan->path_gambar_gis, $usulan->path_gambar_sincal, $usulan->path_gambar_visio,
                $usulan->path_surat_pendukung, $usulan->path_dokumentasi, $usulan->path_data_eam_maximo,
                $usulan->verifikasi_path_nota_dinas, $usulan->perencanaan_path_rab,
                $usulan->perencanaan_path_kajian, $usulan->perencanaan_path_nota_dinas,
            ];
            foreach ($usulan_files as $file) {
                if ($file) Storage::disk('public')->delete($file);
            }

            $usulan->delete();
        });

        return redirect()->route('usulan.index')->with('success', 'Usulan and associated data deleted successfully.');
    }
}