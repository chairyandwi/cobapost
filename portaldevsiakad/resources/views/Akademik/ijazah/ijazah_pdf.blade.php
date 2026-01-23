<html>
@php
    $pecah = explode('-', $nim);
@endphp

@php $top=count($pecah); @endphp


<head>
    <meta charset="utf-8">
    <!-- <title>Ijazah Mahasiswa</title> -->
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
    <input type="hidden" name="lutane" id="lutane" value="0">
    <input type="hidden" name="topane" id="topane" value="{{ $top }}">
    <input class="form-control" type="hidden" name="patokan" id="patokan" value="{{ $pecah[$top - 1] }}">
    @foreach ($pecah as $row)
        <input class="form-control" type="hidden" name="nim" id="nim{{ $row }}"
            value="{{ $row }}">
    <div style="width: 100%; margin: 0; padding: 0;">
        <!-- isi ijazah -->
        <table>
            <tr>
                <td style="text-align: left;">
                    <strong>Nomor Seri Ijazah</strong><br>
                    <i>Certificate Serial Number</i>
                </td>
                <td style="text-align: left; padding-left: 5px;">
                    : <span class="no_ijazah_nasional{{ $row }}"></span>
                </td>
                <td style="text-align: left;">
                    <strong>Nomor Induk Kependudukan</strong><br>
                    <i>Personnel Registration Number</i>
                </td>
                <td style="text-align: left; padding-left: 5px;">
                    : <span class="nik{{ $row }}"></span>
                </td>
            </tr>
        </table><br><br><br>

        <div class="center">
            <p style="font-size: 14px;"><b>IJAZAH</b><br><small><i>CERTIFICATE</i></small></p>
            <p>Dengan ini menyatakan<br><i>This is to certify that</i></p>
            <p style="font-size: 16px;"><b><span class="nama_mhs{{ $row }}"></span></b></p>
            <p>Nomor Registrasi Mahasiswa <span class="nim{{ $row }}"></span><br><i>Student Registration Number <span class="nim{{ $row }}"></span></i>
            </p>
            <p>Lahir di <span class="tempat_lahir{{ $row }}"></span>,
                <span id="tanggal_lahir{{ $row }}"></span><br>
                <i>Born in <span class="tempat_lahir{{ $row }}"></span> on
                    <span id="tanggal_lahir_en{{ $row }}"></span></i>
            </p>
            <p>telah menyelesaikan pendidikan Sarjana pada Program Studi <span class="nama_program_studi{{ $row }}"></span>, Fakultas
                <span class="nama_fakultas{{ $row }}"></span><br>
                <i>Has completed the Undergraduate Program in <span class="nama_program_studi_en{{ $row }}"></span>, Faculty of
                    <span class="nama_fakultas_en{{ $row }}"></span></i>
            </p>
            <p>Diterima tahun <span class="tahun{{ $row }}"></span>, dan lulus pada
                <span id="tgl_yudisium{{ $row }}"></span><br>
                <i>Enrolled <span class="tahun{{ $row }}"></span>, and graduated on
                    <span id="tgl_yudisium_en{{ $row }}"></span></i>
            </p>
            <p>Kepadanya diberikan gelar <b><span class="keterangan{{ $row }}"></span> (<span class="gelar{{ $row }}"></span>)</b><br><i>Awarded the degree
                    of <b><span class="gelar_en{{ $row }}"></span></b></i></p>
            <p>Dengan segala hak dan kewajiban melekat pada gelar tersebut<br><i>With all the rights and
                    responsibilities attached on that degree.</i></p>
            <p>Diberikan di Yogyakarta pada
                <span id="tgl_wisuda{{ $row }}"></span><br>
                <i>Given in Yogyakarta on <span id="tgl_wisuda_eng{{ $row }}"></span></i>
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
                <span class="no_akreditasi{{ $row }}"></span></i></p>
    </div>
    @endforeach
</body>

</html>
<script src="{{ URL::asset('js/jquery.min.js') }}"></script>

@foreach ($pecah as $row)
    <script>
        $(document).ready(function() {

            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";

            var nim = $('#nim{{ $row }}').val();
            // var tahun = $('#tahun').val();
            // var semester = $('#semester').val();

                    $.ajax({
                        type: 'POST',
                        dataType: "json",
                        url: "{{ config('setting.second_url') }}mahasiswa/cetak-ijazah",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nim: nim
                        },
                        success: function(result) {
                            console.log(result);
                            
                            // Pastikan result bukan array, tapi object
                            // Kalau return pakai ->first(), maka cukup result.nama_mahasiswa
                            $('.nama_mhs{{ $row }}').html(result.nama_mahasiswa);
                            $('.nim{{ $row }}').html(result.nim_mhs);
                            $('.nik{{ $row }}').html(result.nik);
                            $('.nama_program_studi{{ $row }}').html(result.nama_program_studi);
                            $('.nama_fakultas{{ $row }}').html(result.nama_fakultas);
                            $('.nama_fakultas_en{{ $row }}').html(result.nama_fakultas_en);
                            $('.tempat_lahir{{ $row }}').html(result.tempat_lahir);
                            $('.gelar{{ $row }}').html(result.gelar);
                            $('.no_akreditasi{{ $row }}').html(result.no_akreditasi);
                            $('.gelar_en{{ $row }}').html(result.gelar_en);

                            // Parsing tanggal lahir
                            var tglLahir = new Date(result.tanggal_lahir);
                            var tahun = tglLahir.getFullYear();
                            var bulan = tglLahir.getMonth();
                            var tanggal = tglLahir.getDate();
                            var tgl_sk_yudisium = new Date(result.tanggal_lulus_eng);
                            var tahun_y = tgl_sk_yudisium.getFullYear();
                            var bulan_y = tgl_sk_yudisium.getMonth();
                            var tanggal_y = tgl_sk_yudisium.getDate();
                            var tgl_wisuda = new Date(result.tgl_wisuda);
                            var tahun_w = tgl_wisuda.getFullYear();
                            var bulan_w = tgl_wisuda.getMonth();
                            var tanggal_w = tgl_wisuda.getDate();

                            var bulanarrayID = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
                                "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                            var bulanarrayEN = ["January", "February", "March", "April", "May", "June",
                                "July", "August", "September", "October", "November", "December"];

                            var formattedID = tanggal + " " + bulanarrayID[bulan] + " " + tahun;
                            var formattedEN = bulanarrayEN[bulan] + " " + (tanggal < 10 ? "0" + tanggal : tanggal) + ", " + tahun;
                            var formattedY = tanggal_y + " " + bulanarrayID[bulan_y] + " " + tahun_y;
                            var formattedYEN = bulanarrayEN[bulan_y] + " " + (tanggal_y < 10 ? "0" + tanggal_y : tanggal_y) + ", " + tahun_y;
                            var formattedW = tanggal_w + " " + bulanarrayID[bulan_w] + " " + tahun_w;
                            var formattedWEN = bulanarrayEN[bulan_w] + " " + (tanggal_w < 10 ? "0" + tanggal_w : tanggal_w) + ", " + tahun_w;

                            $('#tanggal_lahir{{ $row }}').html(formattedID);
                            $('#tanggal_lahir_en{{ $row }}').html(formattedEN);

                            $('#tgl_sk_yudisium{{ $row }}').html(formattedY);
                            $('#tgl_sk_yudisium_en{{ $row }}').html(formattedYEN);

                            $('#tgl_wisuda{{ $row }}').html(formattedW);
                            $('#tgl_wisuda_eng{{ $row }}').html(formattedWEN);
                            // Tanggal ijazah dan yudisium juga parsingnya di sini
                            var ambil = $('#lutane').val();
                            var hasil = parseInt(ambil) + 1;
                            $('#lutane').val(hasil);
                            if (hasil == $('#topane').val()) {
                                window.print();
                            }
                        }
                    });

        });
    </script>
@endforeach
