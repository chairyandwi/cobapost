<html>

<body>
    <input class="form-control" type="hidden" name="nim" id="nim" value="{{ $nim }}">
    <input class="form-control" type="hidden" name="tahun" id="tahun" value="{{ $session_tahun }}">
    <input class="form-control" type="hidden" name="semester" id="semester" value="{{ $session_semester }}">

    <div style='padding-bottom:100px;'>
        <div style='margin-top:10px;font-size:13px;'>UNIVERSITAS PROKLAMASI 45</div>
        <div id='nama_fakultas' style='font-size:20px;margin-top:-5px;'></div>

        <div style='font-family:Courier New;'>
            <div style='margin-top:10px;text-align:center;'>
                <span style='font-size:20px;'>KARTU UJIAN TENGAH SEMESTER</span>
            </div>
            <div style='text-align:center;font-size:12px;margin-top:-5px;'>
                {{ Session::get('session_nama_tahunakademik') }}</div>

            <div style='margin-top:20px;font-size:12px;'>
                <table border='0' rules='all0' width='100%' style='line-height:14px;font-size:11px;'>
                    <tr>
                        <td style='width:50px;'>Nama</td>
                        <td style='width:10px;'>:</td>
                        <td><span class="nama_mahasiswa_"></span></td>
                        <td style='width:8px;'>&nbsp;</td>
                        <td style='width:115px;'>Status Jurusan</td>
                        <td style='width:10px;'>:</td>
                        <td style='width:120px;'>Terakreditasi</td>
                    </tr>
                    <tr>
                        <td>NIM</td>
                        <td>:</td>
                        <td><span class="nim_"></span></td>
                        <td style='width:8px;'>&nbsp;</td>
                        <td>Jenjang Studi</td>
                        <td>:</td>
                        <td><span class="kode_jenjang_pendidikan"></span></td>
                    </tr>
                    <tr>
                        <td>Jurusan/Prodi</td>
                        <td>:</td>
                        <td><span class="nama_prodi_"></span></td>
                        <td style='width:8px;'>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                </table>
            </div>

            <div style='margin-top:5px;font-size:11px;'>
                <table border='0' rules='all0' width='100%' style='font-size:11px;'>
                    <thead>
                        <tr>
                            <td colspan='8' style='border-top:2px solid black;'></td>
                        </tr>
                        <tr>
                            <td style='width:20px;padding-left:5px;padding-top:2px;padding-bottom:2px;'>NO</td>
                            <td style='width:50px;padding-left:5px;'>KodeMK</td>
                            <td style='width:200px;padding-left:5px;text-align:center;'>Matakuliah</td>
                            <td style='width:10px;text-align:center;'>SKS</td>
                            <td style='width:20px;text-align:center;'>Kls</td>
                            <td style='width:200px;padding-left:5px;text-align:center;'>Dosen</td>
                            <td style='width:60px;text-align:center;'>Prf UTS</td>
                            <td style='width:60px;text-align:center;'>Prf UAS</td>
                        </tr>
                    </thead>
                    <tbody id="kartuujian">
                    </tbody>
                    <tr>
                        <td colspan='8' style='border-top:1px solid black;'></td>
                    </tr>

                    <tr>
                        <td colspan='8' style='border-bottom:1px solid black;'></td>
                    </tr>
                    <tr>
                        <td colspan='3' style='text-align:right;padding-right:4px;'>Jumlah SKS</td>
                        <td style='width:30px;text-align:center;'><span id="totalsks"></span></td>
                    </tr>
                </table>
            </div>

            <div style='margin-top:5px;font-size:12px;'>
                <table border='0' rules='all1' width='100%' style='font-size:11px;'>
                    <tr>
                        <td rowspan='4'>
                            <div style='margin-top:-18px;'>
                                <table border='1' rules='all'>
                                    <tr>
                                        <td style='width:80px;height:105px; text-align:center;' id='foto_mahasiswa'>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                        <td style='width:20px;'>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td style='width:20px;'>&nbsp;</td>
                        <td style='width:160px;'>Yogyakarta, <span id="tanggalwaktu"></span>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td style='width:160px;'>Keuangan</td>
                        <td>&nbsp;</td>
                        <td>Mahasiswa</td>
                    </tr>
                    <tr>
                        <td style='height:70px;'>&nbsp;</td>
                        <td style='height:70px;'><img src="{{ url('imageup45/VERIFIKASI.png') }}" width="200"
                                height="60"></td>
                        <td style='height:70px;'>&nbsp;</td>
                        <td style='height:70px;'>&nbsp;</td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td><span class="nama_mahasiswa_"></span></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div style='page-break-after:always'></div>
</body>

</html>
<script src="{{ URL::asset('js/jquery.min.js') }}"></script>
<script>
    $(document).ready(function() {
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";
        var tw = new Date();
        if (tw.getTimezoneOffset() == 0)(a = tw.getTime() + (7 * 60 * 60 * 1000))
        else(a = tw.getTime());
        tw.setTime(a);
        var tahun = tw.getFullYear();
        var bulan = tw.getMonth();
        var tanggal = tw.getDate();
        var bulanarray = new Array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus",
            "September", "Oktober", "Nopember", "Desember");
        document.getElementById("tanggalwaktu").innerHTML = tanggal + " " + bulanarray[bulan] + " " + tahun;

        var nim = $('#nim').val();
        var tahun = $('#tahun').val();
        var semester = $('#semester').val();

        $.ajax({
            type: 'POST',
            dataType: "json",
            url: "{{ config('setting.second_url') }}akademik/cetak-kartuujian1",
            headers: {
                "Authorization": 'Bearer ' + token,
                "username": userlogin
            },
            data: {
                nim: nim,
                tahun: tahun,
                semester: semester

            },
            success: function(data) {
                var jml = data.length;

                var no = 1;
                var tampil = '';
                var totalsks = 0;
                for (var i = 0; i < jml; i++) {
                    tampil = tampil +
                        '<tr style="font-size:10px;"><td style="text-align:center;">' +
                        no + '</td><td style="padding-left:5px;">' + data[i].kode_matakuliah +
                        '</td><td style="padding-left:5px;">' + data[i].nama_matakuliah +
                        '</td><td style="padding-left:5px;"><center>' + data[i].sks_matakuliah +
                        '</center></td><td style="padding-left:5px;"><center>' + data[i]
                        .nama_kelas +
                        '</center></td><td style="padding-left:5px;"><center>(' + data[i]
                        .nama_dosen + data[i].nama_dosen2 +
                        ')</center></td><td style="padding-left:5px;border-bottom:1px solid black;">&nbsp;</td><td style="padding-left:5px;border-bottom:1px solid black;">&nbsp;</td></tr>';
                    no++;
                    totalsks += data[i].sks_matakuliah;
                }
                $('#kartuujian').html(tampil);

                $('#totalsks').html(totalsks);
                console.log(tampil);
                $.ajax({
                    type: 'POST',
                    dataType: "json",
                    url: "{{ config('setting.second_url') }}akademik/get-mhs",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        nim: nim
                    },
                    success: function(result) {
                        console.log(result);
                        $('.nim_').html(result.nim);
                        $('.nama_prodi_').html(result.nama_program_studi);
                        $('.nama_mahasiswa_').html(result.nama_mahasiswa);
                        $('#kaprodi').html(result.namaprodi);
                        $('#dosenwali').html(result.dosen_wali);
                        $('#nama_fakultas').html('FAKULTAS ' + result.nama_fakultas
                            .toUpperCase());
                        if (result.kode_jenjang_pendidikan == '2') {
                            $('.kode_jenjang_pendidikan').html("Strata 2 (S2)");
                        } else {
                            $('.kode_jenjang_pendidikan').html("Strata 1 (S1)");
                        }
                        if (result.foto == '' || result.foto == null) {
                            $('#foto_mahasiswa').html("2 x 3");
                            window.print();
                        } else {
                            var imgSrc = "{{ url('foto_mahasiswa/') }}/" + result.foto;
                            var img = new Image();
                            img.onload = function() {
                                $('#foto_mahasiswa').empty();
                                $(img).css({
                                    width: '95px',
                                    height: '115px'
                                }).appendTo('#foto_mahasiswa');
                                // beri jeda singkat supaya browser sempat merender gambar sebelum print
                                setTimeout(function() {
                                    window.print();
                                }, 100);
                            };
                            img.onerror = function() {
                                $('#foto_mahasiswa').html("2 x 3");
                                window.print();
                            };
                            // mulai request gambar
                            img.src = imgSrc;
                        }
                        // get_table();
                    }
                });

            }
        });

        // $.ajax({
        //     type: 'POST',
        //     dataType: "json",
        //     url: "{{ config('setting.second_url') }}akademik/get-kartuujian",
        //     headers: {
        //         "Authorization": 'Bearer ' + token,
        //         "username": userlogin
        //     },
        //     data: {
        //         nim: nim,
        //         tahun: tahun,
        //         semester: semester
        //     },
        //     success: function(result) {
        //         console.log(result);
        //         $('.nama_mahasiswa_').html(result[0].nama_mahasiswa);
        //         $('.nim_').html(result[0].nim);
        //         $('.semester_').html(result[0].semester);
        //         $('.nama_prodi_').html(result[0].nama_program_studi);
        //         $('.kode_matakuliah_').html(result[0].kode_matakuliah);
        //         $('#foto_').html(result[0].foto);
        //         $('#dosenwali').html(result[0].dosen_wali);
        //         $('#nama_fakultas').html('FAKULTAS ' + result[0].nama_fakultas.toUpperCase());
        //         // $forlab = result[0].kode_prodi_forlab;
        //         // $forlap1 = substr($forlab, 0, 2);
        //         // $forlap2 = substr($forlab, 2, 3);
        //         // $('.kodeforlab_').html($forlap1.
        //         //     "-".$forlap2);
        //     }
        // });




    });
</script>
