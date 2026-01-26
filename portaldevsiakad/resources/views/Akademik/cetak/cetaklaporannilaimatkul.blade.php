@php
    $infoRow = $info ?? null;
    $namaFakultas = strtoupper((string) data_get($infoRow, 'nama_fakultas', ''));
    $namaProdi = data_get($infoRow, 'nama_program_studi', '');
    $kodeProdi = data_get($infoRow, 'kode_prodi_forlab', '');
    $kodeMatkul = data_get($infoRow, 'kode_matakuliah', '');
    $namaMatkul = data_get($infoRow, 'nama_matakuliah', '');
    $namaKelas = data_get($infoRow, 'nama_kelas', '');
    $sksMatkul = data_get($infoRow, 'sks_matakuliah', data_get($infoRow, 'sks_penawaran', ''));
    $dosen1 = data_get($infoRow, 'dosen1', '');
    $dosen2 = data_get($infoRow, 'dosen2', '');
    $namaDosen = trim($dosen1 . ($dosen2 ? ' / ' . $dosen2 : ''));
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
    <style>
        @page {
            margin: 18px 18px 18px 18px;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: "Courier New", monospace;
            font-size: 11px;
            line-height: 1.1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .report-table th,
        .report-table td {
            padding: 4px 4px;
            vertical-align: top;
            word-wrap: break-word;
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
    </style>
</head>

<body>
    <div class='row'>
        <div class='col-xs-12'>
            <table border='0' rules='all0' style='width:100%;'>
                <tr>
                    <td style='padding-right:10px;width:80px;'><img src='{{ $logoData }}' style='width:80px;'></td>
                    <td style='font-size:20px;padding-left:5px;font-weight:bold;'>UNIVERSITAS PROKLAMASI 45
                        <div id='nama_fakultas' style='font-size:20px;margin-top:2px;'>FAKULTAS {{ $namaFakultas }}</div>
                        <div class="header-line" style='font-size:10px;padding-bottom:3px;margin-top:-3px;'>
                            Jl. Proklamasi No. 1, Babarsari, Yogyakarta 55281. Telp : (0274) 485517, 485535. Fax :
                            (0274) 486008</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div style='height:auto;'>
        <div class="title">
            <span>** LAPORAN NILAI PER MATA KULIAH **</span>
        </div>

        <div style='margin-top:6px;'>
            <table class="meta-table" border='0' rules='all0' width='100%'>
                <tr>
                    <td style='width:120px;'>Semester</td>
                    <td style='width:8px;'>:</td>
                    <td colspan='2'><span>{{ $session_nama_tahunakademik ?? '' }}</span></td>
                    <td style='width:6px;'></td>
                    <td>Hal</td>
                    <td style='width:8px;'>:</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>Program Studi</td>
                    <td>:</td>
                    <td colspan="2"><span class="namaprodi_">{{ $namaProdi }}</span></td>
                    <td style='width:6px;'></td>
                    <td style='width:70px;'>Jenjang</td>
                    <td>:</td>
                    <td>C-S-1</td>
                </tr>
                <tr>
                    <td>Mata Kuliah</td>
                    <td>:</td>
                    <td colspan="2"><span class="kode_matakuliah_">{{ $kodeMatkul }}</span> <span class="nama_matakuliah_">{{ $namaMatkul }}</span></td>
                    <td style='width:6px;'></td>
                    <td>SKS</td>
                    <td>:</td>
                    <td><span class="sks_matakuliah_">{{ $sksMatkul }}</span></td>
                </tr>
                <tr>
                    <td>Kelas</td>
                    <td>:</td>
                    <td colspan='2'><span class="namakelas_">{{ $namaKelas }}</span></td>
                    <td style='width:4px;'>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Dosen</td>
                    <td>:</td>
                    <td colspan='6'><span class="nama_dosen_">{{ $namaDosen }}</span></td>
                </tr>
            </table>
        </div>
        <div style='margin-top:6px;'>
            <table class="report-table" border='1' rules='all'>
                <thead>
                    <tr>
                        <td colspan='10' style='border-top:2px solid black;'></td>
                    </tr>
                    <tr>
                        <td style='width:28px;text-align:center;'>NO</td>
                        <td style='width:90px;text-align:center;'>NIM</td>
                        <td style='padding-left:5px;'>Nama Mahasiswa</td>
                        <td style='width:56px;text-align:center;'>Kehadiran</td>
                        <td style='width:48px;text-align:center;'>Tugas</td>
                        <td style='width:48px;text-align:center;'>UTS</td>
                        <td style='width:48px;text-align:center;'>UAS</td>
                        <td style='width:60px;text-align:center;'>Nilai Akhir</td>
                        <td style='width:42px;text-align:center;'>Huruf</td>
                        <td style='width:42px;text-align:center;'>Mutu</td>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $index => $row)
                        <tr style="font-size:11px;">
                            @php
                                $kehadiran = data_get($row, 'nilai_kehadiran');
                            @endphp
                            <td style="text-align:center;">{{ $index + 1 }}</td>
                            <td style="padding-left:5px;">{{ data_get($row, 'nim') }}</td>
                            <td style="padding-left:5px;">{{ data_get($row, 'nama_mahasiswa') }}</td>
                            <td style="text-align:center;">{{ $kehadiran === null ? '' : $kehadiran . '%' }}</td>
                            <td style="text-align:center;">{{ data_get($row, 'nilai_tugas') }}</td>
                            <td style="text-align:center;">{{ data_get($row, 'nilai_uts') }}</td>
                            <td style="text-align:center;">{{ data_get($row, 'nilai_uas') }}</td>
                            <td style="text-align:center;">{{ data_get($row, 'nilai_akhir_angka') }}</td>
                            <td style="text-align:center;">{{ data_get($row, 'nilai_akhir_huruf') }}</td>
                            <td style="text-align:center;">{{ data_get($row, 'mutu') }}</td>
                        </tr>
                    @empty
                        <tr style="font-size:11px;">
                            <td colspan="10" style="text-align:center;">Data mahasiswa belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div style='float:right;margin-top:20px;'>
            <table border='0' rules='all0' style='line-height:10px;font-family:Courier New;font-size:12px;'>
                <tr>
                    <td>Yogyakarta, <span id="tanggal_cetak">{{ $tanggalIndo }}</span></td>
                </tr>
                <tr>
                    <td>Dosen Pengajar</td>
                </tr>
                <tr>
                    <td style='height:60px;'>&nbsp;</td>
                </tr>
                <tr>
                    <td><span id="dosen_ttd">{{ $dosen1 ?: $dosen2 }}</span></td>
                </tr>
            </table>
        </div>

</body>

</html>
