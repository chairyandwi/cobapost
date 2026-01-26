<html>

<head>
    <style>
        @page {
            size: A4 landscape;
        }

        @page {
            margin: 10mm 10mm 10mm 10mm;
        }
    </style>
</head>

<body>
    <input class="form-control" type="hidden" name="id_kelas" id="id_kelas" value="{{ $id_kelas }}">

    <div class='row'>
        <div class='col-xs-12'>
            <table style='width:100%;'>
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

    <div style='font-family:Courier New;height:948px;'>
        <div style='margin-top:10px;text-align:center;'>
            <span style='font-size:20px;'>Rekap Presensi Mahasiswa</span>
        </div>
        <div style='text-align:center;font-size:12px;margin-top:-5px;'>
            {{ $session_nama_tahunakademik }}
        </div>
        <div style='margin-top:20px;font-size:11px;line-height:10px;'>
            <table border='0' rules='all0' width='100%'>
                <tr>
                    <td style='width:20%;'>Mata Kuliah</td>
                    <td style='width:5%;'>:</td>
                    <td><span class="nama_matakuliah"></span></td>
                    <td style='width:8px;'>&nbsp;</td>
                    <td style='width:20%;'>KodeMK/SKS/Kelas</td>
                    <td style='width:5%;'>:</td>
                    <td><span class="kodemk"></span></td>
                </tr>
                <tr>
                    <td>Dosen</td>
                    <td>:</td>
                    <td><span class="dosen"></span></td>
                    <td style='width:8px;'>&nbsp;</td>
                    <td>HARI/JAM/RUANG</td>
                    <td>:</td>
                    <td><span class="harijamruang"></span></td>
                </tr>
            </table>
        </div>
        <div style='margin-top:5px;'>
            <table border='1' rules='all' width='100%' style='font-size:10px;'>
                <tr>
                    <th rowspan="2">NIM</th>
                    <th rowspan="2">Nama</th>
                    <th colspan="16">Pertemuan</th>
                    <th rowspan="2">Persen</th>
                </tr>
                <tr>
                    <th width="40px">i</th>
                    <th width="40px">ii</th>
                    <th width="40px">iii</th>
                    <th width="40px">iv</th>
                    <th width="40px">v</th>
                    <th width="40px">vi</th>
                    <th width="40px">vii</th>
                    <th width="40px">viii</th>
                    <th width="40px">ix</th>
                    <th width="40px">x</th>
                    <th width="40px">xi</th>
                    <th width="40px">xii</th>
                    <th width="40px">xiii</th>
                    <th width="40px">xiv</th>
                    <th width="40px">xv</th>
                    <th width="40px">xvi</th>
                </tr>
                <tbody id="beritaacara" style='font-size:10px;'>
                </tbody>
            </table>
        </div>
        <div style='margin-top:50px;font-size:12px;float:right;'>
            <table border='0' rules='all0'>
                <tr>
                    <td>Yogyakarta, <span id="tanggalwaktu"></span></td>
                </tr>
                <tr>
                    <td>Kepala Program Studi</td>
                </tr>
                 <tr>
                    <td style='height:150px;'>
                        <img id="img_ttd_kaprodi" 
                            src="{{ url('imageup45/UP_45.png') }}" 
                            width="480" height="140" 
                            style="object-fit:contain;display:block;margin:0 auto;">
                    </td>

                </tr>

                <tr>
                    <td><span class="nama_kaprodi"></span></td>
                </tr>
            </table>

            </table>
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
        var id_kelas = $('#id_kelas').val();

        $.ajax({
            type: 'POST',
            dataType: "json",
            url: "{{ config('setting.second_url') }}akademik/get-kelas-mk",
            headers: {
                "Authorization": 'Bearer ' + token,
                "username": userlogin
            },
            data: {
                id_kelas: id_kelas
            },
            success: function(result) {
                console.log(result);
                $('.nama_matakuliah').html(result.nama_matakuliah);
                $('.kodemk').html(result.kode_matakuliah + '/' + result.sks_matakuliah + '/' +
                    result.nama_kelas);
                $('.harijamruang').html(result.hari + '/' + result.jam_mulai + '-' + result
                    .jam_selesai + '/' + result.kode_ruang);
                $('.dosen').html(result.dosen);
                $('.nama_kaprodi').html(result.nama_kaprodi);
                $('#nama_fakultas').html('FAKULTAS ' + result.nama_fakultas.toUpperCase());
                if (result.ttd_kaprodi && result.ttd_kaprodi !== '') {
                    let ttdPath = `{{ url('ttd_prodi/ttd_kaprodi') }}/${result.ttd_kaprodi}`;
                    $('#img_ttd_kaprodi')
                        .attr('src', ttdPath)
                        .attr('width', '480')
                        .attr('height', '140')
                        .css({
                            'object-fit': 'contain',
                            'display': 'block',
                            'margin': '0 auto',
                            'background-color': '#ffffff',
                            'padding': '5px',
                            'border-radius': '8px'
                        });
                } else {
                    $('#img_ttd_kaprodi')
                        .attr('src', "{{ url('imageup45/UP_45.png') }}")
                        .attr('width', '300')
                        .attr('height', '100')
                        .css({
                            'object-fit': 'contain',
                            'display': 'block',
                            'margin': '0 auto',
                            'background-color': '#ffffff'
                        });
                }
                get_table();
            }
        });

        function get_table() {
            $.ajax({
                type: 'GET',
                dataType: "json",
                url: "{{ config('setting.second_url') }}akademik/presensi-permakul",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    id_kelas: id_kelas
                },
                success: function(data) {
                    var jml = data.length;

                    var no = 1;
                    var tampil = '';


                    for (var i = 0; i < jml; i++) {

                        var hadir = (data[i].hadir == null || data[i].hadir == 0) ? "0" : data[i]
                            .hadir.split("#").length;
                        var kehadiran = data[i].peserta_hadir == null ? hadir : data[i]
                            .peserta_hadir;
                        tampil = tampil +
                            '<tr style="font-size:10px;"><td style="text-align:center;">' +
                            data[i].nim + '</td><td style="padding-left:5px;">' + data[i]
                            .nama_mahasiswa +
                            '</td><td style="text-align:center;">' + data[i].i +
                            '</td><td style="text-align:center;">' + data[i].ii +
                            '</td><td style="text-align:center;">' + data[i].iii +
                            '</td><td style="text-align:center;">' + data[i].iv +
                            '</td><td style="text-align:center;">' + data[i].v +
                            '</td><td style="text-align:center;">' + data[i].vi +
                            '</td><td style="text-align:center;">' + data[i].vii +
                            '</td><td style="text-align:center;">' + data[i].viii +
                            '</td><td style="text-align:center;">' + data[i].ix +
                            '</td><td style="text-align:center;">' + data[i].x +
                            '</td><td style="text-align:center;">' + data[i].xi +
                            '</td><td style="text-align:center;">' + data[i].xii +
                            '</td><td style="text-align:center;">' + data[i].xiii +
                            '</td><td style="text-align:center;">' + data[i].xiv +
                            '</td><td style="text-align:center;">' + data[i].xv +
                            '</td><td style="text-align:center;">' + data[i].xvi +
                            '</td><td style="text-align:center;">' + (data[i].persen === null || data[i].persen === undefined ? '' : data[i].persen + '%') +
                            '</td></tr>';
                    }

                    $('#beritaacara').html(tampil);
                    window.print();
                }
            });

        }


    });
</script>
