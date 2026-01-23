@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Kuesioner Pertanyaan (Universitas)</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Master</li>
                                <li class="breadcrumb-item active" aria-current="page">Kuesioner Pertanyaan (Universitas)
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>
        <!-- Main content -->
        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h6 class="box-subtitle">Melihat Data Kuesioner Pertanyaan (Universitas)</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Master data Kuesioner Pertanyaan menampilkan data Kuesioner Pertanyaan.</p>
                        </div> <!-- end box-body-->
                        <div class="box-header no-border">
                            <div class="row">
                                <div class="text-left">
                                    <!-- Tombol Non Aktif -->
                                    <button type="button" id="btgeneratenonaktif" class="btn btn-warning btn-sm float-right" style="display:none">
                                        <i class="mdi mdi-lumx"></i> Generate | Non Aktifkan Kuesioner
                                    </button>

                                    <!-- Tombol Aktif -->
                                    <button type="button" id="btgenerateaktif" class="btn btn-warning btn-sm float-right" style="display:none">
                                        <i class="mdi mdi-lumx"></i> Generate | Aktifkan Kuesioner
                                    </button>
                                </div>
                                <div class="col-sm-12 text-right">
                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                        data-target="#modal_add"><i class="ti-plus"></i> Tambah</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="kgtpertanyaanuniv" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Pertanyaan</th>
                                    <th>Pertanyaan</th>
                                    <th>Status</th>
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
                            <h4 class="modal-title">Input Pertanyaan</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="name_created" id="name_created"
                                        value="{{ $session_nama }}">
                                </div>
                                <div class="form-group">
                                    <label>Pertanyaan</label>
                                    <textarea class="form-control" name="pertanyaan_univ" id="pertanyaan_univ"></textarea>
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
                            <h4 class="modal-title">Edit Pertanyaan</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Kode Pertanyaan</label>
                                    <input class="form-control" type="hidden" name="ename_created" id="ename_created"
                                        value="{{ $session_nama }}">
                                    <input class="form-control" type="text" name="id_pertanyaan" id="id_pertanyaan"
                                        placeholder="ID Fakultas" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Pertanyaan</label>
                                    <textarea class="form-control" name="epertanyaan_univ" id="epertanyaan_univ"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Aktif</label>
                                    <select class="form-control" name="eaktif" id="eaktif">
                                        <option value="1">Aktif</option>
                                        <option value="0">Non Aktif</option>
                                    </select>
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
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";

        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";

            // $(".tst3").on("click", function () {
            //     // $.toast({
            //     //     heading: 'Welcome to my EduAdmin',
            //     //     text: 'Use the predefined ones, or specify a custom position object.',
            //     //     position: 'top-right',
            //     //     loaderBg: '#ff6849',
            //     //     icon: 'success',
            //     //     hideAfter: 3500,
            //     //     stack: 6
            //     // });
            //     showToastr('error', 'Success!', 'Data telah disimpan');
            // });

            // var nim = $('#nim').val();
            // var ta = $('#ta').val();
            // var smt = $('#smt').val();
            // var token = $('#token').val();
            var table = $("#kgtpertanyaanuniv").DataTable({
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
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    url: "{{ config('setting.second_url') }}akademik/tampil_pertanyaanuniv",
                    // data: {
                    //     nim: nim,
                    // },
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
                        data: 'id_pertanyaan'
                    },
                    {
                        data: 'pertanyaan_univ'
                    },
                    {
                        data: null,
                        className: 'text-center',
                        orderable: true,
                        render: function(data, type, row) {
                            if (row.aktif == 1) {
                                return '<i class="glyphicon glyphicon-ok text-success"></i>';
                            } else {
                                return '<i class="glyphicon glyphicon-remove text-danger"></i>';
                            }
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit"><i class="ti-marker-alt"></i></a> | <a href="javascript:void(0)" class="text-danger del" data-id="' +
                                full.id_pertanyaan +
                                '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                        }
                    },

                ],
                order: [],
                drawCallback: function(settings) {
                    var data = this.api().data().toArray();

                    if (data.length > 0) {
                        // cek apakah ada yang aktif = 1
                        var adaAktif = data.some(function(row) {
                            return row.aktif == 1;
                        });

                        if (adaAktif) {
                            // Kalau ada yang aktif, munculkan tombol Non Aktifkan
                            $('#btgeneratenonaktif').show();
                            $('#btgenerateaktif').hide();
                        } else {
                            // Kalau tidak ada yang aktif, munculkan tombol Aktifkan
                            $('#btgeneratenonaktif').hide();
                            $('#btgenerateaktif').show();
                        }
                    }
                }
            });


            //save
            $('#form_add').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/simpan-pertanyaanuniv",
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


            // show data edit
            table.on('click', '#bt_edit', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                $('#modal_edit').modal('show');
                $('#id_pertanyaan').val(data['id_pertanyaan']);
                $('#epertanyaan_univ').val(data['pertanyaan_univ']);
                $('#eaktif').val(data['aktif']).trigger('change'); 
            });

            // edit
            $('#form_edit').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/edit-pertanyaanuniv",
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
                            url: "{{ config('setting.second_url') }}akademik/hapus-pertanyaanuniv",
                            type: 'GET',
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                id_pertanyaan: id
                            },
                            dataType: 'json',
                            success: function(data) {
                                if (data.gagal) {
                                    showToastr('error', 'Error!', data.gagal);
                                } else if (data.berhasil) {
                                    showToastr('success', 'Success!', data.berhasil);
                                    table.ajax.reload();
                                }
                            }
                        })
                    } else {
                        swal("Cancelled", "Data kamu aman! :)", "error");
                    }
                });
            });


            table.on('click', '.aktif[data-id], .nonaktif[data-id]', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var send_value = $(this).data('nilai');

                swal({
                    title: "Apa anda yakin?",
                    text: "Data akan dubah statusnya !",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Ya, ubah !",
                    cancelButtonText: "Tidak, batal !",
                    closeOnCancel: false
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ config('setting.second_url') }}akademik/ubahstatus-pertanyaanuniv",
                            type: 'GET',
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                id_pertanyaan: id,
                                send_value: send_value
                            },
                            dataType: 'json',
                            success: function(data) {
                                if (data.error) {
                                    showToastr('error', 'Error!', data.error);
                                } else if (data.success) {
                                    showToastr('success', 'Success!', data.success);
                                    table.ajax.reload();
                                }
                            }
                        })
                    } else {
                        swal("Cancelled", "Data kamu aman! :)", "error");
                    }
                });

            });
            $('#btgeneratenonaktif').on('click', function() {
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/generate-non-aktif-kuesioner-univ",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    // data: {
                    //     nama_program_studi: nama_program_studi,
                    // },
                    dataType: "json",
                    beforeSend: function() {
                        $('#btgeneratenonaktif').prop('disabled', true);
                    },
                    success: function(response) {
                        $('#btgeneratenonaktif').prop('disabled', false);
                        if (response.success) {
                            showToastr('success', 'Success!', response.success);
                            table.ajax.reload();
                        } else if (response.error) {
                            showToastr('error', 'Error!', response.error);
                        }
                    },
                    error: function(xhr) {
                        $('#btgeneratenonaktif').prop('disabled', false);
                        showToastr('error', 'Error!', 'Terjadi kesalahan saat proses.');
                    }
                });
            });
            $('#btgenerateaktif').on('click', function() {
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/generate-aktif-kuesioner-univ",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    // data: {
                    //     nama_program_studi: nama_program_studi,
                    // },
                    dataType: "json",
                    beforeSend: function() {
                        $('#btgenerateaktif').prop('disabled', true);
                    },
                    success: function(response) {
                        $('#btgenerateaktif').prop('disabled', false);
                        if (response.success) {
                            showToastr('success', 'Success!', response.success);
                            table.ajax.reload();
                        } else if (response.error) {
                            showToastr('error', 'Error!', response.error);
                        }
                    },
                    error: function(xhr) {
                        $('#btgenerateaktif').prop('disabled', false);
                        showToastr('error', 'Error!', 'Terjadi kesalahan saat proses.');
                    }
                });
            });
        });
    </script>
@stop
