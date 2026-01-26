@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Data hasil kuesioner</h3>
                </div>

            </div>
        </div>
        <!-- Main content -->
        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h6 class="box-subtitle">Melihat Data hasil kuesioner</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Data hasil kuesioner baru ditampilkan per tahun angkatan.</p>
                        </div> <!-- end box-body-->
                    </div>
                    <div class="box-header no-border">
                        <div class="row">
                            <div class="col-sm-2">
                                <label for="tahunakademik">&emsp;&emsp;&emsp;Tahun :</label>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="id_dosen" id="id_dosen"
                                        value="{{ $session_id_dosen }}">
                                    <select class="form-control" name="tahunpenawaran" id="tahunpenawaran">
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="tbkuesionerdosen" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Program Studi</th>
                                    <th>Matakuliah</th>
                                    <th>SKS</th>
                                    <th>Dosen</th>
                                    <th>Jenis Kelas</th>
                                    <th>Aksi <br>Info</th>
                                    <th>Proses</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /.box-body -->
            </div>

            {{-- modal edit --}}

            <div class="modal fade" id="modal_edit">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Edit Fakultas</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div id="image-popups" class="row">
                                            <center>
                                                <div class="col-sm-5">
                                                    <a href="{{ url('images/gallery/thumb/10.jpg') }}"
                                                        data-effect="mfp-zoom-in"><img
                                                            src="{{ url('images/gallery/thumb/10.jpg') }}" class="img-fluid"
                                                            alt="" /></a>
                                                </div>
                                            </center>
                                        </div><br><br>
                                        <div class="form-group row">
                                            <label class="col-form-label col-md-2">Nama</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" name="nama_camaba"
                                                    id="nama_camaba" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-form-label col-md-2">No Pendaftaran</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" name="no_pendaftaran"
                                                    id="no_pendaftaran" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-form-label col-md-2">Jenis Kelamin</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" name="jenis_kelamin"
                                                    id="jenis_kelamin" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="box box-default">
                                            <!-- /.box-header -->
                                            <div class="box-body">
                                                <!-- Nav tabs -->
                                                <ul class="nav nav-tabs" role="tablist">
                                                    <li class="nav-item"> <a class="nav-link active" data-toggle="tab"
                                                            href="#home8" role="tab"><span><i
                                                                    class="ion-home mr-15"></i>Data
                                                                Mahasiswa</span></a>
                                                    </li>
                                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab"
                                                            href="#profile8" role="tab"><span><i
                                                                    class="ion-person mr-15"></i>Pendidikan</span></a>
                                                    </li>
                                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab"
                                                            href="#messages8" role="tab"><span><i
                                                                    class="ion-email mr-15"></i>Orang
                                                                Tua</span></a> </li>
                                                </ul>
                                                <!-- Tab panes -->
                                                <div class="tab-content tabcontent-border">
                                                    <div class="tab-pane active" id="home8" role="tabpanel">
                                                        <div class="p-15">
                                                            <table>
                                                                <tr>
                                                                    <td>Nama</td>
                                                                    <td>:</td>
                                                                    <td>Nama</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Nama</td>
                                                                    <td>:</td>
                                                                    <td>Nama</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Nama</td>
                                                                    <td>:</td>
                                                                    <td>Nama</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Nama</td>
                                                                    <td>:</td>
                                                                    <td>Nama</td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="profile8" role="tabpanel">
                                                        <div class="p-15">
                                                            <table>
                                                                <tr>
                                                                    <td>Nama</td>
                                                                    <td>:</td>
                                                                    <td>Nama</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Nama</td>
                                                                    <td>:</td>
                                                                    <td>Nama</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Nama</td>
                                                                    <td>:</td>
                                                                    <td>Nama</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Nama</td>
                                                                    <td>:</td>
                                                                    <td>Nama</td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="messages8" role="tabpanel">
                                                        <div class="p-15">
                                                            <table>
                                                                <tr>
                                                                    <td>Nama</td>
                                                                    <td>:</td>
                                                                    <td>Nama</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Nama</td>
                                                                    <td>:</td>
                                                                    <td>Nama</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Nama</td>
                                                                    <td>:</td>
                                                                    <td>Nama</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Nama</td>
                                                                    <td>:</td>
                                                                    <td>Nama</td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- /.box-body -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal">
                                    <i class="fa fa-times"></i> Close
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->

            </div>

    </div>
    </section>
    <!-- /.content -->
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";

        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            tahunpenawaran();

            function ubahformattgl(inputDate, format) {
                //parse the input date
                const date = new Date(inputDate);

                //extract the parts of the date
                const day = date.getDate();
                const month = date.getMonth() + 1;
                const year = date.getFullYear();

                //replace the month
                format = format.replace("MM", month.toString().padStart(2, "0"));

                //replace the year
                if (format.indexOf("yyyy") > -1) {
                    format = format.replace("yyyy", year.toString());
                } else if (format.indexOf("yy") > -1) {
                    format = format.replace("yy", year.toString().substr(2, 2));
                }

                //replace the day
                format = format.replace("dd", day.toString().padStart(2, "0"));

                return format;
            }


            function tahunpenawaran() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampiltahunpenawaran",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].tahun + '"> ' + result[i]
                                .tahun +
                                '</option>';
                        }
                        s = s + '<option value="">Semua Tahun</option>';
                        // console.log(result);
                        $('#tahunpenawaran').html(s);
                        var thnn = $('#tahunpenawaran').val();
                        tbnilai(thnn);
                    }
                })
            }

            $('#tahunpenawaran').on('change', function(event) {
                var thnn = $('#tahunpenawaran').val();
                tbnilai(thnn);

            });


            var id_kuesioner = $('#id_kuesioner').val();

            function tbnilai(thn) {
                var table = $("#tbkuesionerdosen").DataTable({
                    destroy: true,
                    dom: 'l<br>Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel'
                    ],
                    // responsive: true,
                    // autoWidth: false,
                    // lengthMenu: [
                    //     [10, 25, 50, -1],
                    //     [10, 25, 50, "All"]
                    // ],
                    processing: true,
                    lengthChange: true,
                    // searching: false,
                    // serverSide: true,
                    // stateSave: true,
                    // scrollX: true,
                    // orderable: false,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}dekanat/datakuesionerdosen",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            tahun: thn,
                        },
                        dataSrc: function(json) {
                            return json;
                        }
                    },
                    columns: [{
                            data: null,
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },

                        {
                            data: 'nama_program_studi'
                        },
                        {
                            data: 'nama_matakuliah'
                        },
                        {
                            data: 'sks_matakuliah'
                        },
                        {
                            data: 'dosen1'
                        },
                        {
                            data: 'nama_kelas'
                        },
                        {
                            data: null,
                            orderable: false,
                            render: function(data, type, full, meta) {

                                return '<a href="{{ route('listkuesionerdosenakademik') }}?id_tawar=' +
                                    full.id_tawar +
                                    '" class="text-primary mr-10" id="bt_edit2" data-toggle="tooltip" title="Lihat List" data-original-title="Edit"><i class="fa fa-info"></i> List</a>';

                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                if (full.id_kuesioner < '0') {
                                    return '<a href="javascript:void(0)" class="text-primary mr-10" id="bt_edit2" data-toggle="tooltip" data-original-title="Edit"><i class="ti-marker-alt"></i></a>';
                                } else {
                                    return '<a href="javascript:void(0)" class="text-primary mr-10" id="bt_edit2" data-toggle="tooltip" data-original-title="Edit"><i class="ti-marker-alt"></i></a> | <a href="javascript:void(0)" class="text-danger del" data-id="' +
                                        full.id_kuesioner +
                                        '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';

                                }
                            }
                        },

                    ],
                    order: []
                });


                // show data edit
                table.on('click', '#bt_edit', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_edit').modal('show');
                    $('#nama_camaba').val(data['nama_camaba']);
                    $('#no_pendaftaran').val(data['no_pendaftaran']);
                    $('#jenis_kelamin').val(data['jenis_kelamin']);
                    $('#tempat_lahir').val(data['tempat_lahir']);
                    $('#tanggal_lahir').val(data['tanggal_lahir']);
                    $('#alamat_asal').val(data['alamat_asal']);
                    $('#semester').val(data['semester']);
                    $('#tahun').val(data['tahun']);
                    $('#kode_kewarganegaraan').val(data['kode_kewarganegaraan']);
                    $('#kode_agama').val(data['kode_agama']);
                    $('#rt').val(data['rt']);
                    $('#rw').val(data['rw']);
                    $('#telp').val(data['telp']);
                    $('#email').val(data['email']);
                });

                // show data edit
                table.on('click', '#bt_edit2', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_edit2').modal('show');
                    $('#nama_mahasiswa11').val(data['nama_camaba']);
                    $('#nama_mahasiswa111').val(data['nama_camaba']);
                    $('#id_kuesioner').val(data['id_kuesioner']);
                    $('#nama_ayah11').val(data['nama_ayah']);
                    $('#nisn_mhs11').val(data['nisn']);
                    $('#nama_ibu11').val(data['nama_ibu']);
                    $('#no_pendaftaran11').val(data['pendaftaran_mhs']);
                    $('#no_pendaftaran111').val(data['pendaftaran_mhs']);
                    $('#tgl_registrasi11').val(data['tgl_registrasi']);
                    $('#nim11').val(data['nim']);
                    $('#nim111').val(data['nim']);
                    $('#nik11').val(data['nik_mhs']);
                    $('.nama_mahasiswa12').html(data['nama_camaba']);
                    $('#editjalurpmb').val(data['kode_jalur_pmb']);
                    $('#editjkmhs').val(data['jk_mhs']);
                    $('#provinsi11').val(data['provinsi_mhs']);
                    $('#kabupaten11').val(data['kabupaten_mhs']);
                    $('#jenis_kelamin111').val(data['jk_mhs']);
                    $('#tempat_lahir11').val(data['tempat_lahir_mhs']);
                    $('#tempat_lahir111').val(data['tempat_lahir_mhs']);
                    $('#tgl_lahir11').val(data['tanggal_lahir_mhs']);
                    $('#tanggal_lahir111').val(data['tanggal_lahir_mhs']);
                    $('#alamat_asal11').val(data['alamat_mhs']);
                    $('#alamat_asal111').val(data['alamat_mhs']);
                    $('#semester11').val(data['semester']);
                    $('#semester111').val(data['semester']);
                    $('#tahun_angkatan11').val(data['tahun_angkatan']);
                    $('#tahun_angkatan111').val(data['tahun_angkatan']);
                    $('#status_mhs11').val(data['status_mhs']);
                    $('#kode_kewarganegaraan11').val(data['kode_kewarganegaraan']);
                    $('#nama_kewarganegaraan11').val(data['nama_kewarganegaraan']);
                    $('#nama_kewarganegaraan111').val(data['nama_kewarganegaraan']);
                    $('#editagama').val(data['agama_mhs']);
                    console.log(data['kode_agama']);
                    $('#nama_agama111').val(data['kode_agama']);
                    $('#agama_ayah11').val(data['kode_agama']);
                    $('#agama_ibu11').val(data['kode_agama']);
                    $('#kode_agama_ayah11').val(data['agama_ayah']);
                    $('#kode_agama_ibu11').val(data['agama_ibu']);
                    $('#rt11').val(data['rt_mhs']);
                    $('#rt111').val(data['rt_mhs']);
                    $('#rt_ayah11').val(data['rt_ayah']);
                    $('#rw_ayah11').val(data['rw_ayah']);
                    $('#rw11').val(data['rw_mhs']);
                    $('#rw111').val(data['rw_mhs']);
                    $('#rw_ibu11').val(data['rw_ibu']);
                    $('#telp11').val(data['telp']);
                    $('#kode_pos_ayah11').val(data['kode_pos_ayah']);
                    $('#kode_pos_mhs').val(data['kode_pos_mhs']);
                    $('#jenjang_pendidikan_ayah11').val(data['jenjangpendidikan_ayah']);
                    $('#jenjang_pendidikan_ibu11').val(data['jenjangpendidikan_ibu']);
                    $('#pekerjaan_ayah11').val(data['kode_pekerjaan_ayah']);
                    $('#pekerjaan_ibu11').val(data['kode_pekerjaan_ibu']);
                    $('#kode_jenis_pekerjaan_ayah11').val(data['kode_pekerjaan_ayah']);
                    $('#kode_jenis_pekerjaan_ibu11').val(data['kode_pekerjaan_ibu']);
                    $('#kode_penghasilan_ayah11').val(data['kode_penghasilan_ayah']);
                    $('#kode_penghasilan_ibu11').val(data['kode_penghasilan_ibu']);
                    $('#kode_pos_ibu11').val(data['kode_pos_ibu']);
                    $('#telepon_ayah11').val(data['telepon_ayah']);
                    $('#telepon_ibu11').val(data['telepon']);
                    $('#alamat_ayah11').val(data['alamat_ayah']);
                    $('#alamat_ibu11').val(data['alamat_ibu']);
                    $('#telp111').val(data['telp']);
                    $('#email11').val(data['email_mhs']);
                    $('#email111').val(data['email_mhs']);
                    $('#nama_program_pendidikan11').val(data['kode_program_pendidikan']);
                    $('#nama_program_pendidikan111').val(data['nama_program_pendidikan']);
                    $('#nama_fakultas11').val(data['kode_fakultas']);
                    $('#nama_fakultas111').val(data['nama_fakultas']);
                    $('#nama_program_studi11').val(data['kode_program_studi']);
                    $('#nama_program_studi111').val(data['nama_program_studi']);
                    $('#tahun_kurikulum11').val(data['tahun_kurikulum']);
                    $('#pendidikan_terakhir11').val(data['pendidikan_terakhir']);
                    $('#jurusan_slta11').val(data['jurusan_slta']);
                    $('#alamat_slta11').val(data['alamat_slta']);
                    $('#no_ijazah_slta11').val(data['no_ijazah_slta']);
                    $('#tahun_ijazah_slta11').val(data['tahun_ijazah_slta']);
                    $('#editprogramstudi').val(data['kode_program_studi']);
                });

                // edit
                $('#form_edit2').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    // Tambahkan session_nama
                    form_data += '&session_nama=' + "{{ session('nama') }}";
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-camaba",
                        method: "POST",
                        data: form_data,
                        dataType: "json",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        beforeSend: function() {
                            $("#btsubmit").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                                $("#btsubmit").prop('disabled', false);
                            } else if (data.success) {
                                $('#modal_edit2').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_edit2')[0].reset();
                                $("#btsubmit").prop('disabled', false);
                            }
                        }
                    })
                });

                // hapus
                table.on('click', '.del[data-id]', function(e) {
                    e.preventDefault();
                    var id = $(this).data('id');
                    swal({
                        title: "Apa anda yakin?",
                        text: "Kamu tidak akan bisa mengembalikan data!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Ya, hapus !",
                        cancelButtonText: "Tidak, batal !",
                        closeOnCancel: false
                    }, function(isConfirm) {
                        if (isConfirm) {
                            $.ajax({
                                url: "{{ config('setting.second_url') }}akademik/ubahstatus-camaba",
                                type: 'GET',
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id_kuesioner: id
                                },
                                dataType: 'json',
                                success: function(data) {
                                    if (data.gagal) {
                                        showToastr('error', 'Error!', data.gagal);
                                    } else if (data.berhasil) {
                                        showToastr('success', 'Success!', data
                                            .berhasil);
                                        table.ajax.reload();
                                    }
                                }
                            })
                        } else {
                            swal("Cancelled", "Data kamu aman! :)", "error");
                        }
                    });
                });
            }
        });

        function provinsi11() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/tampilprovinsi",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_provinsi + '"> ' + result[i]
                            .nama_provinsi + '</option>';
                    }
                    // console.log(result);
                    $('#provinsi11').html(s);
                }
            })
        }
        provinsi11();

        function provinsiortu() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/tampilprovinsi",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_provinsi + '"> ' + result[i]
                            .nama_provinsi + '</option>';
                    }
                    // console.log(result);
                    $('#provinsiortu11').html(s);
                }
            })
        }
        provinsiortu();

        function tampilkabupaten(kd_provinsi) {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/tampilkabupaten",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    kd_provinsi: kd_provinsi
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_kabupaten + '"> ' + result[i]
                            .nama_kabupaten + '</option>';
                    }
                    // console.log(result);
                    $('#kabupaten11').html(s);
                }
            })
        }
        // tampilkabupaten();

        tampilkabupatenortu();

        function tampilkabupatenortu(kd_provinsi) {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/tampilkabupaten",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    kd_provinsi: kd_provinsi
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_kabupaten + '"> ' + result[i]
                            .nama_kabupaten + '</option>';
                    }
                    // console.log(result);
                    $('#kabupatenortu11').html(s);
                    console.log(s);
                }
            })
        }
    </script>
@stop
