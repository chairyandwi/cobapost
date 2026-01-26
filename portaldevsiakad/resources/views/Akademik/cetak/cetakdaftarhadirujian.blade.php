<html>

<body>
    {{-- <input class="form-control" type="text" name="nim" id="nim" value="{{ $nim }}"> --}}
    {{-- <input class="form-control" type="text" name="tahun" id="tahun" value="{{ $tahun }}">
    <input class="form-control" type="text" name="semester" id="semester" value="{{ $semester }}"> --}}
    <input class="form-control" type="hidden" name="id_tawar" id="id_tawar" value="{{ $id_tawar }}">
    <div class='row'>
        <div class='col-xs-12'>
            <table border='0' rules='all0' style='width:100%;'>
                <tr>
                    <td style='padding-right:10px;width:80px;'><img src='{{ url('imageup45/logo_up.png') }}'
                            style='width:80px;'></td>
                    <td style='font-size:20px;padding-left:5px;font-weight:bold;'>UNIVERSITAS PROKLAMASI 45
                        <div id='nama_fakultas' style='font-size:20px;margin-top:-5px;'></div>
                        <div style='font-size:10px;border-bottom:1px solid black;padding-bottom:3px;margin-top:-3px;'>
                            Jl. Proklamasi No. 1, Babarsari, Yogyakarta 55281. Telp : (0274) 485517, 485535. Fax :
                            (0274) 486008</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div style='font-family:Courier New;height:648px;line-height:10px;'>
        <div style='margin-top:10px;text-align:center;'>
            <span class='nama_matkul_' style='font-size:18px;'></span>
        </div>

        <div style='margin-top:20px;font-size:14px;'>
            <table border='0' rules='all0' width='100%'>
                <tr>
                    <td style='width:150px;'>Semester</td>
                    <td style='width:10px;'>:</td>
                    <td colspan='2'><span>{{ Session::get('session_nama_tahunakademik') }}</span></td>
                    <td style='width:8px;'>&nbsp;</td>
                    <td>Hal</td>
                    <td style='width:10px;'>:</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>Program Studi</td>
                    <td>:</td>
                    <td style='width:65px;'><span class="kodeforlab_"></span></td>
                    <td><span class="namaprodi_"></span></td>
                    <td style='width:8px;'>&nbsp;</td>
                    <td style='width:120px;'>Jenjang</td>
                    <td>:</td>
                    <td>C-S-1</td>
                </tr>
                <tr>
                    <td>Matakuliah</td>
                    <td>:</td>
                    <td><span class="kode_matakuliah_"></span></td>
                    <td><span class="nama_matakuliah_"></span></td>
                    <td style='width:8px;'>&nbsp;</td>
                    <td>Kelas</td>
                    <td>:</td>
                    <td><span class="namakelas_"></span></td>
                </tr>
                <tr>
                    <td>Dosen</td>
                    <td>:</td>
                    <td colspan='2'><span class="nama_dosen_"></span></td>
                    <td style='width:8px;'>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
            </table>
        </div>

        <div style='margin-top:5px;font-size:16px;'>
            <table border='1' rules='all' width='100%' cellpadding="10">
                <thead>
                    <tr>
                        <td
                            style='height:36px;width:50px;padding-left:5px;padding-top:7px;padding-bottom:7px;text-align:center;'>
                            NO</td>
                        <td style='width:130px;padding-left:5px;text-align:center;'>N.I.M</td>
                        <td style='padding-left:5px;text-align:center;'>NAMA MAHASISWA</td>
                        <td style='width:60px;padding-left:5px;text-align:center;'>NILAI</td>
                        <td style='width:130px;padding-left:5px;text-align:center;'>TANDA TANGAN</td>
                    </tr>
                </thead>
                <tbody id="daftarhadirujian">
</body>

</html>
<script src="{{ URL::asset('js/jquery.min.js') }}"></script>
<script>
    $(document).ready(function() {
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";

        var id_tawar = $('#id_tawar').val();
        // var tahun = $('#tahun').val();
        // var semester = $('#semester').val();

        $.ajax({
            type: 'POST',
            dataType: "json",
            url: "{{ config('setting.second_url') }}akademik/cetak-daftarhadirujian1",
            headers: {
                "Authorization": 'Bearer ' + token,
                "username": userlogin
            },
            data: {
                id_tawar: id_tawar
                // tahun: tahun,
                // semester: semester

            },
            success: function(data) {
                var jml = data.length;

                var no = 1;
                var tampil = '';
                // var totalsks = 0;
                for (var i = 0; i < jml; i++) {
                    tampil = tampil + '<tr style="font-size:9px;"><td style="text-align:center;">' +
                        no + '</td><td style="padding-left:5px;">' + data[i].nim +
                        '</td><td style="padding-left:5px;">' + data[i].nama_mahasiswa +
                        '</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
                    no++;
                    // totalsks += data[i].sks_matakuliah;
                }
                $('#daftarhadirujian').html(tampil);

                // $('#totalsks').html(totalsks);
                console.log(tampil);
                window.print();
            }
        });

        $.ajax({
            type: 'POST',
            dataType: "json",
            url: "{{ config('setting.second_url') }}akademik/get-daftarhadirujian",
            headers: {
                "Authorization": 'Bearer ' + token,
                "username": userlogin
            },
            data: {
                id_tawar: id_tawar
            },
            success: function(result) {
                console.log(result);
                // $('.nim_').html(result[0].nim);
                $('.namaprodi_').html(result[0].nama_program_studi);
                $('.namakelas_').html(result[0].nama_kelas);
                $('.semester_').html(result[0].semester);
                $('.nama_matakuliah_').html(result[0].nama_matakuliah);
                $('.kode_matakuliah_').html(result[0].kode_matakuliah);
                // $('.nama_dosen_').html(result[0].nama_dosen);
                if (result[0].nama_dosen2 == true, result[0].nama_dosen == false) {
                    $('.nama_dosen_').html(result[0].nama_dosen2);
                } else if (result[0].nama_dosen == true, result[0].nama_dosen2 == false) {
                    $('.nama_dosen_').html(result[0].nama_dosen);
                } else {
                    $('.nama_dosen_').html(result[0].nama_dosen + '/' + result[0].nama_dosen2);
                }
                $('.kodeforlab_').html(result[0].kode_prodi_forlab);
                $('#nama_fakultas').html('FAKULTAS ' + result[0].nama_fakultas.toUpperCase());
                $('.nama_matkul_').html('** DAFTAR HADIR UJIAN ' + result[0].nama_matakuliah +
                    ' **');
                // $forlab = result[0].kode_prodi_forlab;
                // $forlap1 = substr($forlab, 0, 2);
                // $forlap2 = substr($forlab, 2, 3);
                // $('.kodeforlab_').html($forlap1.
                //     "-".$forlap2);
            }
        });


    });
</script>
