<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Ijazah Mahasiswa</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .center {
            text-align: center;
        }

        .signature {
            margin-top: 0px;
            text-align: center;
        }

        .photo-box {
            width: 120px;
            height: 160px;
            border: 0px solid #000;
            display: inline-block;
            line-height: 160px;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div style="width: 100%; margin: 0; padding: 0;">
        <!-- isi ijazah -->
        <table>
            <tr>
                <td style="text-align: left;">
                    <strong>Nomor Seri Ijazah</strong><br>
                    <i>Certificate Serial Number</i>
                </td>
                <td style="text-align: left; padding-left: 5px;">
                    : {{ $data->no_ijazah_nasional ?? '-' }}
                </td>
                <td style="text-align: left;">
                    <strong>Nomor Induk Kependudukan</strong><br>
                    <i>Personnel Registration Number</i>
                </td>
                <td style="text-align: left; padding-left: 5px;">
                    : {{ $data->nik ?? '-' }}
                </td>
            </tr>
        </table><br><br><br>

        <div class="center">
            <p style="font-size: 14px;"><b>IJAZAH</b><br><small><i>CERTIFICATE</i></small></p>
            <p>Dengan ini menyatakan<br><i>This is to certify that</i></p>
            <p style="font-size: 16px;"><b>{{ $data->nama_mahasiswa }}</b></p>
            <p>Nomor Registrasi Mahasiswa {{ $data->nim }}<br><i>Student Registration Number {{ $data->nim }}</i>
            </p>
            <p>Lahir di {{ $data->tempat_lahir }},
                {{ \Carbon\Carbon::parse($data->tanggal_lahir)->translatedFormat('d F Y') }}<br>
                <i>Born in {{ $data->tempat_lahir }} on
                    {{ \Carbon\Carbon::parse($data->tanggal_lahir)->format('F d, Y') }}</i>
            </p>
            <p>telah menyelesaikan pendidikan Sarjana pada Program Studi {{ $data->nama_program_studi }}, Fakultas
                {{ $data->nama_fakultas }}<br>
                <i>Has completed the Undergraduate Program in {{ $data->nama_program_studi_en }}, Faculty of
                    {{ $data->nama_fakultas_en }}</i>
            </p>
            <p>Diterima tahun {{ $data->tahun }}, dan lulus pada
                {{ \Carbon\Carbon::parse($data->tgl_yudisium)->translatedFormat('d F Y') }}<br>
                <i>Enrolled {{ $data->tahun }}, and graduated on
                    {{ \Carbon\Carbon::parse($data->tgl_yudisium)->format('F d, Y') }}</i>
            </p>
            <p>Kepadanya diberikan gelar <b>{{ $data->keterangan }} ({{ $data->gelar }})</b><br><i>Awarded the degree
                    of <b>{{ $data->gelar_en }}</b></i></p>
            <p>Dengan segala hak dan kewajiban melekat pada gelar tersebut<br><i>With all the rights and
                    responsibilities attached on that degree.</i></p>
            <p>Diberikan di Yogyakarta pada
                {{ \Carbon\Carbon::parse($data->tgl_wisuda)->translatedFormat('d F Y') }}<br>
                <i>Given in Yogyakarta on {{ \Carbon\Carbon::parse($data->tgl_wisuda_eng)->format('F d, Y') }}</i>
            </p>
        </div>

        <table>
            <tr>
                <td class="center" style="width: 33%;">
                    Dekan,
                </td>
                <td class="center" style="width: 33%;" rowspan="2">
                    <div class="photo-box">Foto 4x6</div>
                </td>
                <td class="center" style="width: 33%;">
                    Rektor,
                </td>
            </tr>
            <tr>
                <td class="signature">
                    <u>Dr. Ir. Sugeng Riyono, M.Phil</u><br>
                    NIK. 1.178/D.Y/UP.45
                </td>
                <td class="signature">
                    <u>Dr. Benedictus Renny See, S.H., S.E., M.H.</u><br>
                    NIK. 1.179/D.Y/UP.45
                </td>
            </tr>
        </table>
        <p><i>Accredited based on The Decree of The National Accreditation Board for Higher Education No.
                {{ $data->no_akreditasi }}</i></p>
    </div>
</body>

</html>
