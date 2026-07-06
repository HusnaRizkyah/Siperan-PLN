<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 20px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 2px;
            vertical-align: top;
        }

        .header {
            text-align: center;
        }

        .section-title {
            font-weight: bold;
            background: #f2f2f2;
            padding: 4px;
            margin-top: 8px;
            margin-bottom: 4px;
        }

        .ttd {
            margin-top: 10px;
            text-align: right;
            page-break-inside: avoid;
        }

        hr {
            margin-top: 5px;
            margin-bottom: 8px;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <td width="15%">
                <img src="{{ public_path('images/logopln.png') }}" width="70">
            </td>
            <td class="header">
                <h2>PT PLN (Persero)</h2>
                <h4>UNIT PELAKSANA PELAYANAN PELANGGAN OGAN ILIR</h4>
                <h3>LAPORAN HASIL PRIORITAS USULAN</h3>
            </td>
        </tr>
    </table>

    <hr>
    <div class="section-title">
        INFORMASI USULAN
    </div>
    <table>
        <tr>
            <td width="35%">Nama Usulan</td>
            <td>: {{ $usulan->nama_usulan }}</td>
        </tr>
        <tr>
            <td>Pengusul</td>
            <td>: {{ $usulan->user->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td>ULP</td>
            <td>: {{ $usulan->ulp ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Pengajuan</td>
            <td>: {{ $usulan->created_at->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <td>Jenis Usulan</td>
            <td>: {{ $usulan->jenis_usulan }}</td>
        </tr>
        <tr>
            <td>Detail Efisiensi</td>
            <td>: {{ $usulan->detail_jenis ?? '-' }}</td>
        </tr>
        <tr>
            <td>Lokasi</td>
            <td>
                :
                {{ implode(', ', array_filter([
    $usulan->lokasi_kelurahan,
    $usulan->lokasi_kecamatan,
    $usulan->lokasi_kabupaten_kota,
    $usulan->lokasi_provinsi
])) }}
            </td>
        </tr>
        <tr>
            <td>Prioritas Atensi</td>
            <td>: {{ $usulan->prioritas ?? '-' }}</td>
        </tr>
        <tr>
            <td>Manfaat Usulan</td>
            <td>: {{ $usulan->manfaat_label }}</td>
        </tr>
        <tr>
            <td>Program Pemerintah</td>
            <td>: {{ $usulan->program_pemerintah_label }}</td>
        </tr>
        <tr>
            <td>Nilai RAB</td>
            <td>: Rp {{ number_format($usulan->perencanaan_nilai_rab ?? 0, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="section-title">
        DETAIL VOLUME USULAN
    </div>
    <table>
        @if(($usulan->volume_usulan['sutm_murni'] ?? 0) > 0)
            <tr>
                <td width="35%">SUTM Murni</td>
                <td>: {{ $usulan->volume_usulan['sutm_murni'] }} KMS</td>
            </tr>
        @endif

        @if(($usulan->volume_usulan['sutr_murni'] ?? 0) > 0)
            <tr>
                <td width="35%">SUTR Murni</td>
                <td>: {{ $usulan->volume_usulan['sutr_murni'] }} KMS</td>
            </tr>
        @endif

        @if(($usulan->volume_usulan['tiang_tm'] ?? 0) > 0)
            <tr>
                <td width="35%">Tiang TM</td>
                <td>: {{ $usulan->volume_usulan['tiang_tm'] }} BTG</td>
            </tr>
        @endif

        @if(($usulan->volume_usulan['tiang_tr'] ?? 0) > 0)
            <tr>
                <td width="35%">Tiang TR</td>
                <td>: {{ $usulan->volume_usulan['tiang_tr'] }} BTG</td>
            </tr>
        @endif
    </table>

    <div class="section-title">
        GARDU / TRAFO
    </div>
    <table>
        @if(!empty($usulan->volume_usulan['trafos']))
            @foreach($usulan->volume_usulan['trafos'] as $trafo)

                @if(($trafo['gardu'] ?? 0) > 0)
                    <tr>
                        <td width="35%">Gardu</td>
                        <td>: {{ $trafo['gardu'] }} Set</td>
                    </tr>
                @endif

                @if(($trafo['jumlah'] ?? 0) > 0)
                    <tr>
                        <td>Jumlah Trafo</td>
                        <td>: {{ $trafo['jumlah'] }} Unit</td>
                    </tr>
                @endif

                @if(($trafo['kapasitas'] ?? 0) > 0)
                    <tr>
                        <td>Kapasitas</td>
                        <td>: {{ $trafo['kapasitas'] }} KVA</td>
                    </tr>
                @endif

            @endforeach

        @endif

    </table>

    <div class="section-title">
        KOMPONEN
    </div>
    <table>
        @if(!empty($usulan->volume_usulan['komponen_phbtr_2_jurusan']))
            <tr>
                <td width="35%">PHBTR 2 Jurusan</td>
                <td>: 1 Bh</td>
            </tr>
        @endif

        @if(!empty($usulan->volume_usulan['komponen_phbtr_4_jurusan']))
            <tr>
                <td width="35%">PHBTR 4 Jurusan</td>
                <td>: 1 Bh</td>
            </tr>
        @endif
    </table>

    <div class="section-title">
        DETAIL TEKNIS
    </div>
    <table>
        @if($usulan->nama_penyulang)
            <tr>
                <td width="35%">Nama Penyulang</td>
                <td>: {{ $usulan->nama_penyulang }}</td>
            </tr>
        @endif

        @if($usulan->gi)
            <tr>
                <td>GI</td>
                <td>: {{ $usulan->gi }}</td>
            </tr>
        @endif

        @if($usulan->td)
            <tr>
                <td>TD</td>
                <td>: {{ $usulan->td }}</td>
            </tr>
        @endif

        @if($usulan->nama_gardu)
            <tr>
                <td>Nama Gardu</td>
                <td>: {{ $usulan->nama_gardu }}</td>
            </tr>
        @endif

        @if($usulan->no_gardu)
            <tr>
                <td>No Gardu</td>
                <td>: {{ $usulan->no_gardu }}</td>
            </tr>
        @endif

        @if($usulan->tegangan_tr_kv)
            <tr>
                <td>Tegangan TR Existing (kV)</td>
                <td>: {{ $usulan->tegangan_tr_kv }}</td>
            </tr>
        @endif

        @if($usulan->tegangan_tr_existing)
            <tr>
                <td>Tegangan TR Existing (Volt)</td>
                <td>: {{ $usulan->tegangan_tr_existing }}</td>
            </tr>
        @endif

        @if($usulan->beban_tm_existing)
            <tr>
                <td>Beban TM Existing (A)</td>
                <td>: {{ $usulan->beban_tm_existing }}</td>
            </tr>
        @endif

        @if($usulan->beban_tr_existing)
            <tr>
                <td>Beban TR Existing (A)</td>
                <td>: {{ $usulan->beban_tr_existing }}</td>
            </tr>
        @endif

    </table>

    <div class="section-title">
        HASIL PRIORITAS
    </div>
    <table>
        <tr>
            <td width="35%">Status Usulan</td>
            <td>: {{ $usulan->status }}</td>
        </tr>

        <tr>
            <td>Nilai Preferensi (Vi)</td>
            <td>: {{ number_format($vi, 3) }}</td>
        </tr>

        <tr>
            <td>Ranking</td>
            <td>: {{ $ranking }}</td>
        </tr>

        <tr>
            <td>RKAP</td>
            <td>: {{ $rkap }}</td>
        </tr>
    </table>

    <div class="ttd">
        Ogan Ilir, {{ date('d-m-Y') }}
        <div style="height:60px;"></div>
        <b>Hamdatul Rovikoh</b>
        <br>
        Manager UP3 Ogan Ilir
    </div>
</body>

</html>