@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Beban SKS (Dosen)</h3>
                </div>

            </div>
        </div>
        <!-- Main content -->
        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h6 class="box-subtitle">Melihat Data Beban SKS (Dosen)</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Untuk merubah dan menambah data beban sks dosen silahkan gunakan aplikasi
                                kepegawaian.</p>
                        </div> <!-- end box-body-->
                        <div class="box-header no-border">
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <select class="form-control" name="tampilmreg" id="tampilmreg">
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-9 text-right">
                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                        data-target="#modal_add"><i class="ti-plus"></i> Tambah</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="kgtbebansksdosen" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>NIDN</th>
                                    <th>Nama Dosen</th>
                                    <th>Jumlah SKS</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /.box-body -->
            </div>
            {{-- modal add --}}
            <div class="modal fade" id="modal_add">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Input Beban SKS Dosen</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Nama Dosen</label>
                                    <input class="form-control" type="hidden" name="name_created" id="name_created"
                                        value="{{ $session_nama }}">
                                    <select class="form-control selectdosen" id="id_pegawai" name="id_pegawai"
                                        style="width: 100%;">
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Semester/Tahun Ajaran</label>
                                    <select class="form-control" name="id_mregtambah" id="id_mregtambah"
                                        style="width: 100%;">
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Jumlah SKS</label>
                                    <input class="form-control" type="number" name="jumlah_sks" placeholder="Jumlah SKS">
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal">
                                    <i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline" id="btsubmit">
                                    <i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>

            {{-- modal edit --}}

            <div class="modal fade" id="modal_edit">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Edit Beban SKS | <Span id="enamadosen"></Span></h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Semester/Tahun Ajaran</label>
                                    <select class="form-control" name="eid_mreg" id="eid_mreg" style="width: 100%;">
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Jumlah SKS</label>
                                    <input class="form-control" type="hidden" name="ename_created" id="ename_created"
                                        value="{{ $session_nama }}">
                                    <input class="form-control" type="hidden" name="eid_pegawai" id="eid_pegawai"
                                        placeholder="Jumlah SKS" style="width: 100%;">
                                    <input class="form-control" type="number" name="ejumlah_sks" id="ejumlah_sks"
                                        placeholder="Jumlah SKS" style="width: 100%;">
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal">
                                    <i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline" id="btsubmit">
                                    <i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
        </section>
        <!-- /.content -->
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";


            $('#id_pegawai').select2(); // Aktifkan Select2

            function tampilmreg() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampilmreg",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '<option value="">Pilih</option>';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].id_mreg +
                                '"> Semester (' + result[i]
                                .semester + ') | TA (' + result[i]
                                .tahun_akademik + ')</option>';
                        }
                        // console.log(result);
                        $('#tampilmreg').html(s);
                        var id_mreg = $('#tampilmreg').val();
                        tbnilai(id_mreg);
                    }
                })
            }

            tampilmreg();

            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                url: "{{ config('setting.second_url') }}akademik/select-bebansksdosen", // Ambil semua dosen
                success: function(result) {
                    $('#id_pegawai').empty().append('<option value="">-- Pilih Dosen  --</option>');
                    if (result && Array.isArray(result.data)) {
                        $.each(result.data, function(key, pegawai) {
                            $('#id_pegawai').append('<option value="' + pegawai.id + '">' +
                                pegawai.text + '</option>');
                        });
                    }
                },
                error: function() {
                    alert("Terjadi kesalahan saat mengambil data dosen.");
                }
            });

            function mreg() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampil-tahunajaran",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '<option value="">-Pilih-</option>';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].id_mreg + '"> ' + result[i]
                                .semester + '| ' + result[i]
                                .tahun_akademik + '</option>';
                        }
                        // console.log(result);
                        $('#id_mregtambah').html(s);
                    }
                })
            }
            mreg();

            function editmreg() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampil-tahunajaran",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '<option value="">-Pilih-</option>';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].id_mreg + '"> ' + result[i]
                                .semester + '| ' + result[i]
                                .tahun_akademik + '</option>';
                        }
                        // console.log(result);
                        $('#eid_mreg').html(s);
                    }
                })
            }
            editmreg();
            $('#tampilmreg').on('change', function(event) {
                var id_mreg = $('#tampilmreg').val();
                tbnilai(id_mreg);

            });

            function tbnilai(id_mreg) {
                var table = $("#kgtbebansksdosen").DataTable({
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
                        url: "{{ config('setting.second_url') }}akademik/bebansks-dosen",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            id_mreg: id_mreg,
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
                            data: 'nidn',
                            defaultContent: '-'
                        },

                        {
                            data: 'nama_dosen'
                        },
                        {
                            data: 'jumlah_sks'
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit"><i class="ti-marker-alt"></i></a> | <a href="javascript:void(0)" class="text-danger del" data-id="' +
                                    full.id_pegawai +
                                    '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                            }
                        },

                    ],
                    order: []
                });
                $.ajax({
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    url: "{{ config('setting.second_url') }}akademik/select-bebansksdosen", // Ambil semua dosen
                    success: function(result) {
                        $('#id_pegawai').empty().append('<option value="">-- Pilih Dosen  --</option>');
                        if (result && Array.isArray(result.data)) {
                            $.each(result.data, function(key, pegawai) {
                                $('#id_pegawai').append('<option value="' + pegawai.id + '">' +
                                    pegawai.text + '</option>');
                            });
                        }
                    },
                    error: function() {
                        alert("Terjadi kesalahan saat mengambil data dosen.");
                    }
                });

                function mreg() {
                    $.ajax({
                        type: 'GET',
                        url: "{{ config('setting.second_url') }}akademik/tampil-tahunajaran",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        success: function(result) {
                            var jml = result.length;
                            var s = '<option value="">-Pilih-</option>';
                            for (i = 0; i < jml; i++) {
                                s = s + '<option value="' + result[i].id_mreg + '"> ' + result[i]
                                    .semester + '| ' + result[i]
                                    .tahun_akademik + '</option>';
                            }
                            // console.log(result);
                            $('#id_mreg').html(s);
                        }
                    })
                }
                mreg();

                function editmreg() {
                    $.ajax({
                        type: 'GET',
                        url: "{{ config('setting.second_url') }}akademik/tampil-tahunajaran",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        success: function(result) {
                            var jml = result.length;
                            var s = '<option value="">-Pilih-</option>';
                            for (i = 0; i < jml; i++) {
                                s = s + '<option value="' + result[i].id_mreg + '"> ' + result[i]
                                    .semester + '| ' + result[i]
                                    .tahun_akademik + '</option>';
                            }
                            // console.log(result);
                            $('#eid_mreg').html(s);
                        }
                    })
                }
                editmreg();

                // show data edit
                table.on('click', '#bt_edit', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_edit').modal('show');
                    $('#eid_pegawai').val(data['id_pegawai']);
                    $('#ejumlah_sks').val(data['jumlah_sks']);
                    $('#eid_mreg').val(data['id_mreg']);
                    $('#enamadosen').html(data['nama_dosen']);
                });

                //save
                $('#form_add').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/simpan-bebansksdosen",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: form_data,
                        dataType: "json",
                        beforeSend: function() {
                            $("#btsubmit").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                                $("#btsubmit").prop('disabled', false);
                            } else if (data.success) {
                                $('#modal_add').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_add')[0].reset();
                                $("#btsubmit").prop('disabled', false);
                            }
                        }
                    })
                });




                // edit
                $('#form_edit').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-bebansksdosen",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: form_data,
                        dataType: "json",
                        beforeSend: function() {
                            $("#btsubmit").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                                $("#btsubmit").prop('disabled', false);
                            } else if (data.success) {
                                $('#modal_edit').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_edit')[0].reset();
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
                                url: "{{ config('setting.second_url') }}akademik/hapus-bebansksdosen",
                                type: 'GET',
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id: id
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
    </script>
@stop
