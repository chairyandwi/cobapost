@php
    $logoPath = public_path('imageup45/logo_up.png');
    $logoData = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : '';
@endphp
<html>

<head>
    <style>
        .page-break {
            page-break-before: always;
        }

        .khs-page {
            font-family: Courier New;
            page-break-inside: avoid;
        }
    </style>
</head>

<body>
    <input class="form-control" type="hidden" name="nim" id="nim" value="{{ $nim }}">

    <div id="khs_all_container"></div>
</body>

</html>
<script src="{{ URL::asset('js/jquery.min.js') }}"></script>
<script>
    $(document).ready(function() {
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";
        var nim = $('#nim').val();

        var mhsInfo = null;

        function getTanggalWaktu() {
            var tw = new Date();
            if (tw.getTimezoneOffset() == 0)(a = tw.getTime() + (7 * 60 * 60 * 1000))
            else(a = tw.getTime());
            tw.setTime(a);
            var tahun = tw.getFullYear();
            var bulan = tw.getMonth();
            var tanggal = tw.getDate();
            var bulanarray = new Array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus",
                "September", "Oktober", "Nopember", "Desember");
            return tanggal + " " + bulanarray[bulan] + " " + tahun;
        }

        function batasSksDariIps(ips) {
            if (ips >= 3.00) {
                return 24;
            } else if (ips >= 2.50) {
                return 21;
            } else if (ips >= 2.00) {
                return 18;
            } else if (ips >= 1.50) {
                return 15;
            }
            return 12;
        }

        function buildHeader(tahunAjaran) {
            var header = '';
            header += "<div class='row'><div class='col-xs-12'>";
            header += "<table style='width:100%;'><tr>";
            header += "<td style='padding-right:10px;width:80px;'><img src='{{ $logoData }}' style='width:80px;'></td>";
            header += "<td style='font-size:20px;padding-left:5px;font-weight:bold;'>UNIVERSITAS PROKLAMASI 45";
            header += "<div style='font-size:20px;margin-top:-5px;' id='nama_fakultas'>" + (mhsInfo ? ('FAKULTAS ' + mhsInfo.nama_fakultas.toUpperCase()) : '') + "</div>";
            header += "<div style='font-size:10px;border-bottom:1px solid black;padding-bottom:3px;margin-top:-3px;'>";
            header += "Jl. Proklamasi No. 1, Babarsari, Yogyakarta 55281. Telp : (0274) 485517, 485535. Fax : (0274) 486008";
            header += "</div></td></tr></table></div></div>";

            header += "<div class='khs-page'>";
            header += "<div style='margin-top:10px;text-align:center;'><span style='font-size:20px;'>KARTU HASIL STUDI</span></div>";
            header += "<div style='text-align:center;font-size:12px;margin-top:-5px;'>" + tahunAjaran + "</div>";

            header += "<div style='margin-top:20px;font-size:11px;line-height:10px;'>";
            header += "<table border='0' rules='all0' width='100%' style='font-size:11px;'>";
            header += "<tr><td style='width:50px;'>Nama</td><td style='width:10px;'>:</td><td><span>" + (mhsInfo ? mhsInfo.nama_mahasiswa : '') + "</span></td>";
            header += "<td style='width:8px;'>&nbsp;</td><td style='width:115px;'>Status Jurusan</td><td style='width:10px;'>:</td><td style='width:120px;'>Terakreditasi</td></tr>";
            header += "<tr><td>NIM</td><td>:</td><td><span>" + (mhsInfo ? mhsInfo.nim : '') + "</span></td>";
            header += "<td style='width:8px;'>&nbsp;</td><td>Jenjang Studi</td><td>:</td><td>" + (mhsInfo && mhsInfo.kode_jenjang_pendidikan == 'S1' ? 'Strata 1 (S1)' : 'Strata 1 (S1)') + "</td></tr>";
            header += "<tr><td>Jurusan/Prodi</td><td>:</td><td><span>" + (mhsInfo ? mhsInfo.nama_program_studi : '') + "</span></td>";
            header += "<td style='width:8px;'>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>";
            header += "</table></div>";
            return header;
        }

        function buildTable(rows) {
            var tampil = '';
            var totalsks = 0;
            var bobot = 0;
            var total_nilai = 0;
            var no = 1;

            rows.forEach(function(r) {
                tampil += '<tr style="font-size:10px;">' +
                    '<td style="text-align:center;">' + no + '</td>' +
                    '<td style="padding-left:5px;">' + (r.kode_matakuliah || '') + '</td>' +
                    '<td style="padding-left:5px;">' + (r.nama_matakuliah || '') + '</td>' +
                    '<td style="text-align:center;">' + (r.sks || 0) + '</td>' +
                    '<td style="text-align:center;">' + (r.nilai_huruf_akhir || '') + '</td>' +
                    '<td style="text-align:center;">' + (r.nilai_akhir_angka || '') + '</td>' +
                    '<td style="text-align:center;">' + (r.total_nilai || 0) + '</td>' +
                    '<td style="padding-left:5px;">' + (r.nama_dosen || '') + '</td>' +
                    '</tr>';
                totalsks += Number(r.sks) || 0;
                bobot += (Number(r.nilai_akhir_angka) || 0) * (Number(r.sks) || 0);
                total_nilai += Number(r.total_nilai) || 0;
                no++;
            });

            var ip = totalsks === 0 ? 0 : (total_nilai / totalsks);
            var batas = batasSksDariIps(ip);

            var table = '';
            table += "<div style='margin-top:5px;font-size:12px;'>";
            table += "<table border='0' rules='all0' width='100%' style='font-size:11px;'>";
            table += "<tr><td colspan='8' style='border-top:1px solid black;'></td></tr>";
            table += "<tr>";
            table += "<td style='width:20px;padding-left:5px;'>NO</td>";
            table += "<td style='width:50px;padding-left:5px;'>Kode MK</td>";
            table += "<td style='width:200px;padding-left:5px;text-align:center;'>Matakuliah</td>";
            table += "<td style='width:20px;padding-left:5px;'>SKS</td>";
            table += "<td style='width:30px;padding-left:5px;'>Nilai</td>";
            table += "<td style='width:30px;padding-left:5px;'>Mutu</td>";
            table += "<td style='width:30px;padding-left:5px;'>Bobot</td>";
            table += "<td style='width:200px;padding-left:5px;text-align:center;'>Dosen</td>";
            table += "</tr>";
            table += "<tr><td colspan='8' style='border-top:1px solid black;'></td></tr>";
            table += "<tbody style='font-size:11px;'>" + tampil + "</tbody>";
            table += "<tr><td colspan='8' style='border-top:1px solid black;'></td></tr>";
            table += "</table></div>";

            table += "<div><table border='0' rules='all0' width:100%; style='font-size:11px;'>";
            table += "<tr>";
            table += "<td style='width:35px;'>IP</td><td style='width:7px;'>:</td><td style='width:30px;'>" + ip.toFixed(2) + "</td>";
            table += "<td style='width:100px;text-align:right;padding-right:4px;'>Jumlah SKS</td><td style='width:7px;'>:</td><td style='width:30px;'>" + totalsks + "</td>";
            table += "<td style='width:95px;text-align:right;padding-right:4px;'>Jumlah Bobot</td><td style='width:7px;'>:</td><td style='width:45px;'>" + bobot.toFixed(2) + "</td>";
            table += "<td style='width:70px;'>Hak SKS</td><td style='width:7px;'>:</td><td style='width:30px;'>" + batas + "</td>";
            table += "</tr></table></div>";

            table += "<div style='margin-top:50px;font-size:12px;float:right;'>";
            table += "<table border='0' rules='all0' style='font-size:11px;'>";
            table += "<tr><td>&nbsp;</td><td style='width:50px;'>&nbsp;</td><td>Yogyakarta, " + getTanggalWaktu() + "</td></tr>";
            table += "<tr><td>Ketua Program Studi</td><td>&nbsp;</td><td>Pembimbing Akademik</td></tr>";
            table += "<tr><td style='height:70px;'>&nbsp;</td><td>&nbsp;</td><td style='height:70px;'>&nbsp;</td></tr>";
            table += "<tr><td>" + (mhsInfo ? mhsInfo.namaprodi : '') + "</td><td>&nbsp;</td><td>" + (mhsInfo ? mhsInfo.dosen_wali : '') + "</td></tr>";
            table += "</table></div>";

            table += "</div>";
            return table;
        }

        function loadData() {
            var reqMhs = $.ajax({
                type: 'POST',
                dataType: "json",
                url: "{{ config('setting.second_url') }}akademik/get-mhs",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                }
            });

            var reqList = $.ajax({
                type: 'GET',
                dataType: "json",
                url: "{{ config('setting.second_url') }}mahasiswa/select-khs",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                }
            });

            $.when(reqMhs, reqList).done(function(mhsRes, listRes) {
                mhsInfo = mhsRes[0];
                var list = listRes[0] || [];
                list.sort(function(a, b) {
                    if (a.tahun === b.tahun) {
                        return Number(a.semester) - Number(b.semester);
                    }
                    return Number(a.tahun) - Number(b.tahun);
                });

                var promises = [];
                list.forEach(function(item) {
                    promises.push($.ajax({
                        type: 'POST',
                        dataType: "json",
                        url: "{{ config('setting.second_url') }}akademik/cetak-khs",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nim: nim,
                            tahun: item.tahun,
                            semester: item.semester,
                            id_her: item.id_heregistrasi
                        }
                    }));
                });

                if (promises.length === 0) {
                    $('#khs_all_container').html('<p>Data KHS belum tersedia.</p>');
                    return;
                }

                $.when.apply($, promises).done(function() {
                    var results = [];
                    if (promises.length === 1) {
                        results = [arguments[0]];
                    } else {
                        results = Array.prototype.slice.call(arguments).map(function(arg) {
                            return arg[0];
                        });
                    }

                    var html = '';
                    for (var i = 0; i < list.length; i++) {
                        var tahunAjaran = list[i].tahun_ajaran || '';
                        html += buildHeader(tahunAjaran);
                        html += buildTable(results[i] || []);
                        if (i < list.length - 1) {
                            html += "<div class='page-break'></div>";
                        }
                    }

                    $('#khs_all_container').html(html);
                    window.print();
                });
            });
        }

        loadData();
    });
</script>
