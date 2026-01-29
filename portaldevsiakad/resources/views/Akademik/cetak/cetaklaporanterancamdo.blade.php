@php
    $tanggalCetak = $tanggal_cetak ?? date('Y-m-d');
    $bulan = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];
    $tglParts = explode('-', $tanggalCetak);
    $tanggalIndo = count($tglParts) === 3
        ? $tglParts[2] . ' ' . ($bulan[$tglParts[1]] ?? $tglParts[1]) . ' ' . $tglParts[0]
        : $tanggalCetak;
    $logoPath = public_path('imageup45/logo_up.png');
    $logoData = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : '';
@endphp
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        @page {
            margin: 18px 18px 18px 18px;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: "Courier New", monospace;
            font-size: 10px;
            line-height: 1.1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-left: auto;
            margin-right: auto;
        }
        .header-line {
            border-bottom: 1px solid #000;
        }
        .title {
            text-align: center;
            font-size: 14px;
            margin-top: 8px;
            margin-bottom: 6px;
        }
        .meta-table td {
            padding: 2px 2px;
            font-size: 11px;
        }
        .report-table th,
        .report-table td {
            padding: 3px 3px;
            vertical-align: top;
            word-wrap: break-word;
        }
        .report-table {
            table-layout: fixed;
        }
    </style>
</head>

<body>
    <div class='row'>
        <div class='col-xs-12'>
            <table border='0' rules='all0' style='width:100%;'>
                <tr>
                    <td style='padding-right:10px;width:80px;'><img src='{{ $logoData }}' style='width:80px;'></td>
                    <td style='font-size:20px;padding-left:5px;font-weight:bold;'>UNIVERSITAS PROKLAMASI 45
                        <div class="header-line" style='font-size:10px;padding-bottom:3px;margin-top:-3px;'>
                            Jl. Proklamasi No. 1, Babarsari, Yogyakarta 55281. Telp : (0274) 485517, 485535. Fax :
                            (0274) 486008</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="title">
        <span>** LAPORAN TERANCAM DO **</span>
    </div>

    <div style='margin-top:6px;'>
        <table class="meta-table" border='0' rules='all0' width='100%'>
            <tr>
                <td style='width:120px;'>Periode</td>
                <td style='width:8px;'>:</td>
                <td colspan='2'><span>{{ $periode_label }}</span></td>
                <td style='width:6px;'></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>Tanggal Cetak</td>
                <td>:</td>
                <td colspan="2"><span>{{ $tanggalIndo }}</span></td>
                <td style='width:6px;'></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
        </table>
    </div>

    @if (!empty($error))
        <div style="margin-top:8px;">{{ $error }}</div>
    @else
        <div style='margin-top:6px;'>
            <table class="report-table" border='1' rules='all'>
                <thead>
                    <tr>
                        <td colspan='11' style='border-top:2px solid black;'></td>
                    </tr>
                    <tr>
                        <td style='width:4%;text-align:center;'>No</td>
                        <td style='width:9%;text-align:center;'>NIM</td>
                        <td style='width:16%;padding-left:5px;'>Nama</td>
                        <td style='width:12%;text-align:center;'>Program Studi</td>
                        <td style='width:6%;text-align:center;'>Tahun Angkatan</td>
                        <td style='width:6%;text-align:center;'>Status</td>
                        <td style='width:12%;text-align:center;'>Dosen Pembimbing Akademik</td>
                        <td style='width:9%;text-align:center;'>Tanggal Diterima</td>
                        <td style='width:6%;text-align:center;'>Total Cuti (Semester)</td>
                        <td style='width:10%;text-align:center;'>Batas Awal Terancam</td>
                        <td style='width:10%;text-align:center;'>Batas Akhir Studi</td>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $index => $row)
                        <tr style="font-size:11px;">
                            <td style="text-align:center;">{{ $index + 1 }}</td>
                            <td style="padding-left:5px;">{{ $row['nim'] ?? $row->nim ?? '-' }}</td>
                            <td style="padding-left:5px;">{{ $row['nama_mahasiswa'] ?? $row->nama_mahasiswa ?? '-' }}</td>
                            <td style="padding-left:5px;">{{ $row['nama_program_studi'] ?? $row->nama_program_studi ?? '-' }}</td>
                            <td style="text-align:center;">{{ $row['tahun_angkatan'] ?? $row->tahun_angkatan ?? '-' }}</td>
                            <td style="text-align:center;">{{ $row['status_mahasiswa'] ?? $row->status_mahasiswa ?? '-' }}</td>
                            <td style="padding-left:5px;">{{ $row['dosen_pembimbing_akademik'] ?? $row->dosen_pembimbing_akademik ?? '-' }}</td>
                            <td style="text-align:center;">{{ $row['tanggal_diterima'] ?? $row->tanggal_diterima ?? '-' }}</td>
                            <td style="text-align:center;">{{ $row['total_cuti_semester'] ?? $row->total_cuti_semester ?? 0 }}</td>
                            <td style="text-align:center;">{{ $row['batas_awal_terancam'] ?? $row->batas_awal_terancam ?? '-' }}</td>
                            <td style="text-align:center;">{{ $row['batas_akhir_studi'] ?? $row->batas_akhir_studi ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr style="font-size:11px;">
                            <td colspan="10" style="text-align:center;">Data mahasiswa belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</body>

</html>
