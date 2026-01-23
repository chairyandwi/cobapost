@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Draft Ijazah & Transkrip</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">{{ $parent_breadcrumb }}</li>
                                <li class="breadcrumb-item active" aria-current="page">Draft Ijazah & Transkrip</li>
                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>
        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-12">
                    <div class="box bg-danger bg-temple-dark">
                        <div class="box-body mt-100">
                            <h2 class="font-weight-200 mb-0" id="nama_lengkap_profil"></h2>
                            <h6 class="widget-user-desc">Program Studi : <span
                                    class="badge badge-info"id="nama_prodi_profil"></span></h6>
                        </div>
                        <div class="row">
                            <!-- col -->
                            <div class="col-lg-3 col-md-1">
                                <div class="box bg-gradient-primary box-inverse">
                                    <div class="box-body">
                                        <h6 class="mt-0">Total Tagihan Anda:</h6>
                                        <h2 class="tghnmahasiswa"></h2>
                                        <span class="pull-right"><a href="#"
                                                class="btn btn-danger status-tagihan"></a></span>
                                        <span class="font-500">Status :</span>
                                    </div>
                                </div>
                            </div>
                            <!-- /col -->
                            <!-- col -->
                            <div class="col-lg-3 col-md-1">
                                <div class="box bg-gradient-warning box-inverse">
                                    <div class="box-body">
                                        <h6 class="mt-0">Info Akademik</h6>
                                        <h3>IPK : <span class="ipkmahasiswa">0.00</span></h3>
                                        <span class="pull-right">
                                            <a href="#" class="btn status-ipk btn-secondary">-</a>
                                        </span>
                                        <span class="font-500">Min IPK : 3,25</span>
                                    </div>
                                </div>
                            </div>

                            <!-- col -->
                            <div class="col-lg-3 col-md-1">
                                <div class="box bg-gradient-info box-inverse">
                                    <div class="box-body">
                                        <h6 class="mt-0">Info Akademik</h6>
                                        <h3>Jumlah SKS Anda : <span class="totalsks">0</span></h3>
                                        <span class="pull-right"><a href="#"
                                                class="btn btn-warning status-sks"></a></span>
                                        <span class="font-500">Total SKS : 144 SKS</span>
                                    </div>
                                </div>
                            </div>
                            <!-- col -->
                            <div class="col-lg-3 col-md-1" id="info-akademik" style="display:none;">
                                <div class="box bg-gradient-success box-inverse">
                                    <div class="box-body">
                                        <h6 class="mt-0">Info Akademik</h6>
                                        <h3 class="row-ta">TA (Tugas Akhir) <span class="pull-right ta-nilai"></span></h3>
                                        <h3 class="row-kp">SKRIPSI <span class="pull-right skripsi-nilai"></span></h3>
                                        <h3 class="row-kp">KP <span class="pull-right kp-nilai"></span></h3>
                                        <h3 class="row-kkn">KKN <span class="pull-right kkn-nilai"></span></h3>
                                        <h3 class="row-magang">Magang <span class="pull-right magang-nilai"></span></h3>

                                        <span class="font-500"><i>*Nilai wajib sudah keluar</i></span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- col -->
                <div class="col-lg-6 col-md-1">
                    <div class="box box-widget widget-user">
                        <!-- Add the bg color to the header using any of the bg-* classes -->
                        <div class="widget-user-header bg-black" style="background-color: rgb(120, 136, 226)"><br>
                            <div class="flexbox mb-1">
                                <span>
                                    <span class="icon-Group-folders font-size-40"><span class="path1"></span><span
                                            class="path2"></span></span><br>
                                </span>
                                <h2 class="widget-user-username">Draft Ijazah</h2>
                            </div>
                        </div>
                        <input class="form-control" type="hidden" name="nim" id="nim"
                            value="{{ $session_nim }}">
                        <input type="hidden" class="form-control" id="no_pendaftaran" name="no_pendaftaran">
                        <div class="box-footer">
                            <form id="form_catatan_ijazah" method="POST">
                                <button type="button" class="btn btn-danger btn-sm float-left" onclick="cetakijazah(this);"
                                    data-nim="{{ $session_nim }}"><i class="ti-download"></i> View PDF</button><br><br>
                                <p id="info_ijazah"></p>
                                <input class="form-control" type="hidden" name="nim_ijazah" id="nim_ijazah"
                                    value="{{ $session_nim }}">
                                <textarea class="form-control" name="catatan_ijazah" id="catatan_ijazah"></textarea>
                                <!-- <button type="button" class="btn btn-primary btn-sm btn-review-ijazah" data-nim="{{ $session_nim }}" data-toggle="modal" data-target="#modal_add"><i class="ti-eye"></i> Review</button> -->
                                <div class="modal-footer float-right">
                                    <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                        id="btsubmit">
                                        <i class="glyphicon glyphicon-edit"></i> Beri Catatan
                                    </button>
                                    <button type="submit" class="btn btn-rounded btn-success btn-outline"
                                        id="approved">
                                        <i class="glyphicon glyphicon-ok-sign"></i> Approved
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-1">
                    <div class="box box-widget widget-user">
                        <!-- Add the bg color to the header using any of the bg-* classes -->
                        <div class="widget-user-header bg-black" style="background-color: rgb(120, 136, 226)"><br>
                            <div class="flexbox mb-1">
                                <span>
                                    <span class="icon-Selected-file font-size-40"><span class="path1"></span><span
                                            class="path2"></span></span><br>
                                </span>
                                <h2 class="widget-user-username">Draft Transkrip</h2>
                            </div>
                        </div>

                        <div class="box-footer">
                            <form id="form_catatan_transkrip" method="POST">
                                <div class="description-block">
                                    <input class="form-control" type="hidden" name="nim_transkrip" id="nim_transkrip"
                                        value="{{ $session_nim }}">
                                    <input type="hidden" class="form-control" id="no_pendaftaran"
                                        name="no_pendaftaran">
                                    <button type="button" class="btn btn-danger btn-sm float-left"
                                        onclick="cetak(this);" data-nim="{{ $session_nim }}"><i class="ti-download"></i>
                                        View PDF</button><br><br>
                                    <!-- <p><i>*Beri catatan jika ada kesalahan dalam transkrip.</i></p> -->
                                    <p id="info_transkrip"></p>
                                    <textarea class="form-control" name="catatan_transkrip" id="catatan_transkrip"></textarea>
                                    <!-- <button type="button" class="btn btn-primary btn-sm btn-review-ijazah" data-nim="{{ $session_nim }}" data-toggle="modal" data-target="#modal_add"><i class="ti-eye"></i> Review</button> -->

                                    <div class="modal-footer float-right">
                                        <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                            id="btsubmittranskrip">
                                            <i class="glyphicon glyphicon-edit"></i> Beri Catatan
                                        </button>
                                        <button type="submit" class="btn btn-rounded btn-success btn-outline"
                                            id="approvedtranskrip">
                                            <i class="glyphicon glyphicon-ok-sign"></i> Approved
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <!-- /.description-block -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modal_add" tabindex="-1" role="dialog" aria-labelledby="modalTitle"
                aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Preview Ijazah Mahasiswa</h5>
                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body" id="ijazah-content"
                            style="padding: 30px; font-family: 'Times New Roman', serif;">
                            <!-- Ijazah preview content akan diinject via JS -->
                        </div>
                    </div>
                </div>
            </div>

        </section>
        <!-- /.content -->
    </div>
@endsection
@section('script-master')
    @php
        $statusIjazah = DB::table('akd_draft_transkrip_ijazah')->where('nim', $session_nim)->value('status_ijazah');
        $statusTranskrip = DB::table('akd_draft_transkrip_ijazah')
            ->where('nim', $session_nim)
            ->value('status_transkrip');
        $catatanIjazah = DB::table('akd_draft_transkrip_ijazah')->where('nim', $session_nim)->value('catatan_ijazah');
        $catatanTranskrip = DB::table('akd_draft_transkrip_ijazah')
            ->where('nim', $session_nim)
            ->value('catatan_transkrip');
    @endphp

    <script type="text/javascript">
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";

        function formatRupiah(angka, prefix) {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            // tambahkan titik jika yang di input sudah menjadi angka ribuan
            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
        }

        function cetak(btn) {
            var nim = $(btn).data("nim");
            if (!nim) {
                alert("NIM tidak ditemukan.");
                return;
            }
            var link = "/mahasiswa/cetak/cetaktranskipnilai/" + nim;
            window.open(link, '_blank').focus();
        }

        function cetakijazah(btn) {
            var nim = $(btn).data("nim");
            if (!nim) {
                alert("NIM tidak ditemukan.");
                return;
            }
            var link = "/mahasiswa/cetak/cetakijazah/" + nim;
            window.open(link, '_blank').focus();
        }


        $(document).ready(function() {
            // ==== Ijazah ====
            if ("{{ $statusIjazah }}" == 'acc') {
                $('#info_ijazah').html(
                    `<h3><b>Ijazah DISETUJUI</b></h3> 
                    <br>*Mahasiswa menyatakan bahwa Ijazah disetujui untuk Dicetak dan jika ada kesalahan kedepannya maka Mahasiswa tidak bisa menuntut Kampus sebagaimana persetujuan yang sudah dilakukan.`
                );
                $('#catatan_ijazah, #btsubmit').hide();
                $('#approved').text("Batalkan Approved");
            } else if ("{{ $statusIjazah }}" == 'revisi') {
                let catatan =
                    `{{ DB::table('akd_draft_transkrip_ijazah')->where('nim', $session_nim)->value('catatan_ijazah') }}`;
                let responAdmin =
                    `{{ DB::table('akd_draft_transkrip_ijazah')->where('nim', $session_nim)->value('respon_admin_ijazah') ?? '' }}`;

                let html = `*Perubahan sedang diajukan, revisi adalah <b>${catatan}</b>`;
                if (responAdmin) {
                    html += `<br><br><b>Respon Admin:</b> ${responAdmin}`;
                }

                $('#info_ijazah').html(html);
                $('#btsubmit').text('Ubah Catatan');
                $('#catatan_ijazah').val(catatan);
            } else { // default
                $('#info_ijazah').html(
                    `*Beri catatan jika ada kesalahan dalam Ijazah <br>*<b>Approved</b> jika tidak ada revisi/catatan`
                );
                $('#btsubmit').text('Beri Catatan');
                $('#catatan_ijazah').val(
                    `{{ DB::table('akd_draft_transkrip_ijazah')->where('nim', $session_nim)->value('catatan_ijazah') }}`
                );
            }

            // ==== Transkrip ====
            if ("{{ $statusTranskrip }}" == 'acc') {
                $('#info_transkrip').html(
                    `<h3><b>Transkrip Nilai DISETUJUI</b></h3> 
                    <br>*Mahasiswa menyatakan bahwa Transkrip disetujui untuk Dicetak dan jika ada kesalahan kedepannya maka Mahasiswa tidak bisa menuntut Kampus sebagaimana persetujuan yang sudah dilakukan.`
                );
                $('#catatan_transkrip, #btsubmittranskrip').hide();
                $('#approvedtranskrip').text("Batalkan Approved");
            } else if ("{{ $statusTranskrip }}" == 'revisi') {
                let catatan =
                    `{{ DB::table('akd_draft_transkrip_ijazah')->where('nim', $session_nim)->value('catatan_transkrip') }}`;
                $('#info_transkrip').html(`*Perubahan sedang diajukan, revisi adalah <b>${catatan}</b>`);
                $('#btsubmittranskrip').text('Ubah Catatan');
                $('#catatan_transkrip').val(catatan);
            } else { // default
                $('#info_transkrip').html(
                    `*Beri catatan jika ada kesalahan dalam Transkrip Nilai <br>*<b>Approved</b> jika tidak ada revisi/catatan`
                );
                $('#btsubmittranskrip').text('Beri Catatan');
                $('#catatan_transkrip').val(
                    `{{ DB::table('akd_draft_transkrip_ijazah')->where('nim', $session_nim)->value('catatan_transkrip') }}`
                );
            }
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            var nim = $('#nim').val();
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}mahasiswa/totaltagihan",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                },
                success: function(response) {
                    let total = parseInt(response.total_tagihan);

                    if (!isNaN(total) && total > 0) {
                        // ada tagihan → belum lunas
                        $('.tghnmahasiswa').html("Rp " + total.toLocaleString('id-ID'));
                        $('.status-tagihan') // pastikan class="status-tagihan" dipakai di tombol
                            .removeClass('btn-success')
                            .addClass('btn-danger')
                            .text('BELUM LUNAS');
                    } else {
                        // tidak ada tagihan → lunas
                        $('.tghnmahasiswa').html('<i class="cc VTC-alt" title="Selesai"></i> Selesai');
                        $('.status-tagihan')
                            .removeClass('btn-danger')
                            .addClass('btn-success')
                            .text('LUNAS');
                    }
                },
                error: function(err) {
                    console.log('Gagal mengambil data tagihan');
                    $('.tghnmahasiswa').text("(Gagal memuat)");
                }
            });


            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}mahasiswa/tampilstatuspembayaran",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '';
                    if (jml == 0) {
                        s = "<tr><td colspan='5' align='center'>Anda belum memiliki tagihan.</td></tr>";
                    }
                    var ttagihan = 0;
                    var tbayar = 0;
                    for (i = 0; i < jml; i++) {
                        var smthrf;
                        var stthrf;
                        if (result[i].semester == '1') {
                            smthrf = "Ganjil";
                        } else {
                            smthrf = "Genap";
                        }
                        if (result[i].status == '0') {
                            stthrf =
                                "<center><span class='badge badge-warning'>Belum Lunas</span></center>";
                        } else {
                            stthrf = "<center><span class='badge badge-success'>Lunas</span></center>";
                        }

                        bayarmhs = result[i].jumbayar;

                        ttagihan = ttagihan + result[i].biaya;
                        tbayar = tbayar + parseInt(result[i].jumbayar);

                        var hasilhit = parseInt(result[i].biaya);
                        var bilangan = hasilhit.toString();
                        var number_string = bilangan.toString(),
                            sisa = number_string.length % 3,
                            rupiah = number_string.substr(0, sisa),
                            ribuan = number_string.substr(sisa).match(/\d{3}/g);

                        if (ribuan) {
                            separator = sisa ? '.' : '';
                            rupiah += separator + ribuan.join('.');
                        }

                        var hasilhit1 = parseInt(bayarmhs);
                        var bilangan1 = hasilhit1.toString();
                        var number_string1 = bilangan1.toString(),
                            sisa1 = number_string1.length % 3,
                            rupiah1 = number_string1.substr(0, sisa1),
                            ribuan1 = number_string1.substr(sisa1).match(/\d{3}/g);

                        if (ribuan1) {
                            separator1 = sisa1 ? '.' : '';
                            rupiah1 += separator1 + ribuan1.join('.');
                        }
                        s = s + '<tr><td><center>' + (i + 1) + '</center></td><td> ' + result[i].tahun +
                            ' ' + smthrf +
                            '</td><td> ' + result[i].nama_biaya + '</td><td> <center>' + rupiah +
                            '</center></td><td> <center>' + rupiah1 +
                            '</center></td><td> ' + stthrf + '</td></tr>';
                        // console.log(result[i].id_heregistrasi);
                    }
                    var hasilhit2 = parseInt(ttagihan);
                    var bilangan2 = hasilhit2.toString();
                    var number_string2 = bilangan2.toString(),
                        sisa2 = number_string2.length % 3,
                        rupiah2 = number_string2.substr(0, sisa2),
                        ribuan2 = number_string2.substr(sisa2).match(/\d{3}/g);

                    if (ribuan2) {
                        separator2 = sisa2 ? '.' : '';
                        rupiah2 += separator2 + ribuan2.join('.');
                    }

                    var hasilhit3 = parseInt(tbayar);
                    var bilangan3 = hasilhit3.toString();
                    var number_string3 = bilangan3.toString(),
                        sisa3 = number_string3.length % 3,
                        rupiah3 = number_string3.substr(0, sisa3),
                        ribuan3 = number_string3.substr(sisa3).match(/\d{3}/g);

                    if (ribuan3) {
                        separator3 = sisa3 ? '.' : '';
                        rupiah3 += separator3 + ribuan3.join('.');
                    }

                    var hasilhit5 = parseInt(ttagihan) - parseInt(tbayar);
                    var bilangan5 = hasilhit5.toString();
                    var number_string5 = bilangan5.toString(),
                        sisa5 = number_string5.length % 3,
                        rupiah5 = number_string5.substr(0, sisa5),
                        ribuan5 = number_string5.substr(sisa5).match(/\d{3}/g);

                    if (ribuan5) {
                        separator5 = sisa5 ? '.' : '';
                        rupiah5 += separator5 + ribuan5.join('.');
                    }

                    s = s + '<tr><td colspan="3"><b><center>Total</center></b></td><td><b><center>' +
                        rupiah2 +
                        '</center></b></td><td><center><b>' + rupiah3 +
                        '</center></b></td></tr><tr><td colspan="3" style="background-color:#ddd;"><b><center>Sisa Saldo</center></b></td><td style="background-color:#ddd;"></td><td style="background-color:#ddd;"><center><b>' +
                        rupiah5 +
                        '</center></b></td></tr>';
                    $('#isinya').html(s);


                    var hasilhit4 = parseInt(ttagihan) - parseInt(tbayar);
                    var bilangan4 = hasilhit4.toString();
                    var number_string4 = bilangan4.toString(),
                        sisa4 = number_string4.length % 3,
                        rupiah4 = number_string4.substr(0, sisa4),
                        ribuan4 = number_string4.substr(sisa4).match(/\d{3}/g);

                    if (ribuan4) {
                        separator4 = sisa4 ? '.' : '';
                        rupiah4 += separator4 + ribuan4.join('.');
                    }
                    $('.tghnmhs').html("Rp. " + rupiah4);

                }
            })
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}mahasiswa/ipkMahasiswa",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                },
                success: function(response) {
                    // isi nilai IPK
                    $('.ipkmahasiswa').text(response.ipk);
                    // isi total sks
                    $('.totalsks').text(response.total_sks);

                    // cek status
                    if (response.ipk >= 3.25) {
                        $('.status-ipk')
                            .removeClass('btn-danger btn-secondary')
                            .addClass('btn-info')
                            .text('Memenuhi');
                    } else {
                        $('.status-ipk')
                            .removeClass('btn-info btn-secondary')
                            .addClass('btn-danger')
                            .text('Belum Memenuhi');
                    }
                    // cek status
                    if (response.total_sks >= 144) {
                        $('.status-sks')
                            .removeClass('btn-danger btn-secondary')
                            .addClass('btn-info')
                            .text('Memenuhi');
                    } else {
                        $('.status-sks')
                            .removeClass('btn-info btn-secondary')
                            .addClass('btn-danger')
                            .text('Belum Memenuhi');
                    }
                },
                error: function(err) {
                    console.log('Gagal hitung IPK');
                    $('.ipkmahasiswa').text("(Error)");
                    $('.totalsks').text("(Error)");
                }
            });
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}mahasiswa/infoAkademik",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                },
                success: function(response) {
                    if (response.show) {
                        $('#info-akademik').show();

                        // reset dulu semua jadi hide
                        $('.row-ta').hide();
                        $('.row-kp').hide();
                        $('.row-kkn').hide();
                        $('.row-magang').hide();
                        // isi nilai TA

                        // cek & tampilkan hanya yang ada datanya
                        if (response.ta) {
                            $('.row-ta').show();
                            $('.ta-nilai').text(response.ta);
                        }
                        if (response.kp) {
                            $('.row-kp').show();
                            $('.kp-nilai').text(response.kp);
                        }
                        if (response.kkn) {
                            $('.row-kkn').show();
                            $('.kkn-nilai').text(response.kkn);
                        }
                        if (response.magang) {
                            $('.row-magang').show();
                            $('.magang-nilai').text(response.magang);
                        }
                        if (response.skripsi) {
                            $('.row-skripsi').show();
                            $('.skripsi-nilai').text(response.skripsi);
                        }

                    } else {
                        $('#info-akademik').hide();
                    }
                },
                error: function(err) {
                    console.log('Gagal cek Info Akademik');
                    $('#info-akademik').hide();
                }
            });

            $.ajax({
                type: 'POST',
                dataType: "json",
                url: "{{ config('setting.second_url') }}mahasiswa/profil-personal",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                },
                success: function(result) {
                    console.log(result);
                    $('#nim_side').html(result.nim);
                    $('#nama_program_pendidikan_side').html(result.nama_program_pendidikan);
                    $('#tahun_angkatan_side').html(result.tahun_angkatan);
                    $('#email_side').html(result.email);
                    $('#phone_side').html(result.telp);
                    $('#prodi_side').html(result.nama_program_studi);
                    $('#nama_prodi_profil').html(result.nama_program_studi);
                    $('#fakultas_side').html(result.nama_fakultas);
                    $('#tahun_kurikulum_side').html(result.tahun_kurikulum);
                    $('#nama_lengkap').html(result.nama_mahasiswa);
                    $('#no_pendaftaran').html(result.no_pendaftaran);
                    $('#no_pendaftaran2').val(result.no_pendaftaran);
                    $('#no_pendaftaran3').val(result.no_pendaftaran);
                    $('#no_pendaftaran4').val(result.no_pendaftaran);
                    $('#nama_lengkap_profil').html(result.nama_mahasiswa);
                    $('#ttl').html(result.ttl);
                    $('#nik_ktp').html(result.nik);
                    $('#tempat_lahir').html(result.tempat_lahir);
                    $('#tgl_lahir').html(result.tanggal_lahir);
                    $('#alamat_lengkap').html(result.alamat_lengkap);
                    $('#alamat_asal').text(result.alamat_asal);
                    $('#rt').html(result.rt);
                    $('#rw').html(result.rw);
                    $('#kode_pos').html(result.kode_pos);
                    // $('#jk').html(result.jk);
                    $('#jenis_kelamin').html(result.jk);
                    $('#agama').html(result.nama_agama);
                    $('#editagama').html(result.kode_agama);
                    $('#status_mhs').val(result.status_mhs);
                    $('#kode_provinsi').html(result.kode_provinsi);
                    $('#kode_kabupaten').html(result.kode_kabupaten);
                    $('#kode_kabupaten1').val(result.kode_kabupaten);
                    $('#kwg').html(result.nama_kewarganegaraan);
                    $('#kode_kewarganegaraan11').val(result.kode_kewarganegaraan);

                    $('#pendidikan_terakhir').html(result.pendidikan_nama);
                    $('#jurusan_slta').html(result.jurusan_slta);
                    $('#alamat_slta').html(result.alamat_slta);
                    $('#no_ijazah_slta').html(result.no_ijazah_slta);
                    $('#tahun_ijazah_slta').html(result.tahun_ijazah_slta);

                    profil_ayah(result.no_pendaftaran);
                    profil_ibu(result.no_pendaftaran);
                }
            });
            // Form Catatan Ijazah
            $('#form_catatan_ijazah').on('submit', function(e) {
                e.preventDefault();
                let catatan = $('#catatan_ijazah').val();

                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/draftijazah-catatan",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: $(this).serialize(),
                    dataType: "json",
                    beforeSend: function() {
                        $("#btsubmit").prop('disabled', true);
                    },
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                        } else if (data.success) {
                            showToastr('success', 'Sukses!', data.success);
                            // Ubah teks info
                            $('#form_catatan_ijazah p')
                                .html(
                                    `*Perubahan sedang diajukan, revisi adalah <b>${catatan}</b>`
                                );
                            // Ubah tombol
                            $('#btsubmit')
                                .text('Ubah Catatan')
                                .prop('disabled', false);
                            // Simpan catatan di textarea untuk diedit lagi
                            $('#catatan_ijazah').val(catatan);
                        }
                    }
                });
            });

            // Form Catatan Transkrip
            $('#form_catatan_transkrip').on('submit', function(e) {
                e.preventDefault();
                let catatan = $('#catatan_transkrip').val();

                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/drafttranskrip-catatan",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: $(this).serialize(),
                    dataType: "json",
                    beforeSend: function() {
                        $("#btsubmittranskrip").prop('disabled', true);
                    },
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                        } else if (data.success) {
                            showToastr('success', 'Sukses!', data.success);
                            // Ubah teks info
                            $('#form_catatan_transkrip p')
                                .html(
                                    `*Perubahan sedang diajukan, revisi adalah <b>${catatan}</b>`
                                );
                            // Ubah tombol
                            $('#btsubmittranskrip')
                                .text('Ubah Catatan')
                                .prop('disabled', false);
                            // Simpan catatan di textarea untuk diedit lagi
                            $('#catatan_transkrip').val(catatan);
                        }
                    }
                });
            });


            // Tombol Approved / Batalkan Approved
            $('#approved').on('click', function(e) {
                e.preventDefault();

                let isApproved = $(this).text().includes("Batalkan");
                let catatan = $('#catatan_ijazah').val();

                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/draftijazah-approval",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        nim_ijazah: nim,
                        action: isApproved ? 'batal' : 'approve',
                        _token: "{{ csrf_token() }}"
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status === 'approved') {
                            $('#catatan_ijazah, #btsubmit').hide();
                            $('#approved').text('Batalkan Approved');
                            showToastr('success', 'Approved!', response.message);
                            // Ubah teks info
                            $('#form_catatan_ijazah p')
                                .html(
                                    `<h3><b>Ijazah DISETUJUI</b></h3> 
            <br>*Mahasiswa menyatakan bahwa Ijazah disetujui untuk Dicetak dan jika ada kesalahan kedepannya maka Mahasiswa tidak bisa menuntut Kampus sebagaimana persetujuan yang sudah dilakukan.`
                                );
                        } else if (response.status === 'revisi') {
                            $('#catatan_ijazah, #btsubmit').show();
                            $('#approved').text('Approved');
                            showToastr('info', 'Revisi!', response.message);
                            $('#form_catatan_ijazah p')
                                .html(
                                    `*Perubahan sedang diajukan, revisi adalah <b>${catatan}</b>`
                                );
                        }
                    }
                });
            });
            // Tombol Approved / Batalkan Approved
            $('#approvedtranskrip').on('click', function(e) {
                e.preventDefault();

                let isApproved = $(this).text().includes("Batalkan");
                let catatan = $('#catatan_transkrip').val();

                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/drafttranskrip-approval",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        nim_transkrip: nim,
                        action: isApproved ? 'batal' : 'approve',
                        _token: "{{ csrf_token() }}"
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status === 'approved') {
                            $('#catatan_transkrip, #btsubmittranskrip').hide();
                            $('#approvedtranskrip').text('Batalkan Approved');
                            showToastr('success', 'Approved!', response.message);
                            // Ubah teks info
                            $('#form_catatan_transkrip p')
                                .html(
                                    `<h3><b>Transkrip Nilai DISETUJUI</b></h3> 
            <br>*Mahasiswa menyatakan bahwa Transkrip Nilai disetujui untuk Dicetak dan jika ada kesalahan kedepannya maka Mahasiswa tidak bisa menuntut Kampus sebagaimana persetujuan yang sudah dilakukan.`
                                );
                        } else if (response.status === 'revisi') {
                            $('#catatan_transkrip, #btsubmittranskrip').show();
                            $('#approvedtranskrip').text('Approved');
                            showToastr('info', 'Revisi!', response.message);
                            $('#form_catatan_transkrip p')
                                .html(
                                    `*Perubahan sedang diajukan, revisi adalah <b>${catatan}</b>`
                                );
                        }
                    }
                });
            });
            $('.btn-review-ijazah').on('click', function() {
                const nim = $(this).data('nim');
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}mahasiswa/detail-ijazah",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        nim: nim
                    },
                    success: function(res) {
                        const m = res.data;
                        const html = `
                    <table width="100%" style="border-collapse: collapse;">
                        <tr>
                            <!-- Label kiri -->
                            <td style="text-align: left; white-space: nowrap;">
                            <strong>Nomor Seri Ijazah</strong><br>
                            <i>Certificate Serial Number</i>
                            </td>

                            <!-- Nilai kiri (gunakan rowspan agar sejajar vertikal) -->
                            <td style="text-align: left; padding-left: 8px; white-space: nowrap;">
                            : ${m.no_ijazah_nasional}
                            </td>
                            <!-- Spacer -->
                            <td style="width: 10%;"></td>

                            <!-- Label kanan -->
                            <td style="text-align: left; white-space: nowrap;">
                            <strong>Nomor Induk Kependudukan</strong><br>
                            <i>Personnel Registration Number</i>
                            </td>

                            <!-- Nilai kanan -->
                            <td style="text-align: left; padding-left: 8px; white-space: nowrap;">
                            : ${m.nik}
                            </td>
                        </tr>
                    </table>

                        <div style="text-align: center;">
                            <h2 style="font-family: 'Times New Roman', Times, serif;">IJAZAH<br><small>CERTIFICATE</small></h2>
                            <p>Dengan ini menyatakan<br><i>This is to certify that</i></p>
                            <h3 style="font-family: 'Times New Roman', Times, serif;">${m.nama_mahasiswa}</h3>
                            <p>Nomor Registrasi Mahasiswa ${m.nim}<br><i>Student Registration Number ${m.nim}</i></p>
                            <p>Lahir di ${m.tempat_lahir}, ${m.tanggal_lahir}<br><i>Born in ${m.tempat_lahir} on ${m.tanggal_lahir_eng}</i></p>
                            <p>telah menyelesaikan pendidikan Sarjana pada Program Studi ${m.nama_program_studi}<br>
                            <i>Has completed the Undergraduate Program in ${m.nama_program_studi_en}</i></p>
                            <p>Diterima tahun ${m.tahun_masuk}, dan lulus pada ${m.tanggal_lulus}<br>
                            <i>Enrolled ${m.tahun_masuk}, and graduated on ${m.tanggal_lulus_eng}</i></p>
                            <p>Kepadanya diberikan gelar ${m.gelar}<br><i>Awarded the degree of ${m.gelar_en}</i></p>
                            <p>Dengan segala hak dan kewajiban melekat pada gelar tersebut<br><i>With all the rights and responsibilities attached on that degree.</i></p>
                            <p>Diberikan di Yogyakarta pada ${m.tgl_wisuda}<br><i>Given in Yogyakarta on ${m.tgl_wisuda_eng}</i></p>
                            <br><br><br>
                            <table width="100%" style="margin-top: 30px;">
                                <tr>
                                    <td style="width: 33%; text-align: center;">
                                        Dekan,
                                    </td>
                                    <td style="width: 33%; text-align: center;" rowspan="2">
                                        <div style="display: inline-block; width: 120px; height: 160px; border: 1px solid #000; line-height: 160px; font-size: 12px;">
                                            Holder's Photo
                                        </div>
                                    </td>
                                    <td style="width: 33%; text-align: center;">
                                        Rektor,
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; padding-top: 80px;">
                                        <u>Dr. Ir. Sugeng Riyono, M.Phil</u><br>
                                        NIK. 1.178/D.Y/UP.45
                                    </td>
                                    <td style="text-align: center; padding-top: 80px;">
                                        <u>Dr. Benedictus Renny See, S.H., S.E., M.H.</u><br>
                                        NIK. 1.179/D.Y/UP.45
                                    </td>
                                </tr>
                            </table>


                        </div>
                    `;
                        $('#ijazah-content').html(html);
                        $('#modal_add').modal('show');
                    }
                });
            });


            function startSpinner() {
                $("#btsubmit").prop("disabled", true);
                $("#btsubmit").html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...'
                );
            }

            function stopSpinner() {
                $("#btsubmit").prop("disabled", false);
                $("#btsubmit").html('<i class="fa fa-upload"></i> Upload');
            }

        });
    </script>
@stop
