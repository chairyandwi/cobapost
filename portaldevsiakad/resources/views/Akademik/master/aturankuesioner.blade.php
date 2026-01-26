@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Aturan Kuesioner</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Master</li>
                                <li class="breadcrumb-item active" aria-current="page">Aturan Kuesioner</li>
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
                    <h6 class="box-subtitle">Melihat Data Aturan Kuesioner</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Aturan Kuesioner digunakan untuk dasar pembuatan Kalender Akademik.
                                Silahkan
                                isikan daftar Aturan Kuesioner yang menjadi kegiatan rutin di Universitas Proklamasi.</p>
                        </div> <!-- end box-body-->
                        <div class="box-header no-border">
                            <div class="row">
                                <div class="col-sm-12 text-right">
                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                        data-target="#modal_add"><i class="ti-plus"></i> Tambah</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="tblaturankuesioner" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Aturan</th>
                                    <th>Kuesioner</th>
                                    <th>Status</th>
                                    <th>Action</th>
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
                            <h4 class="modal-title">Input Aturan Kuesioner</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Aturan untuk :</label>
                                    <select class="form-control" name="aturan" id="aturan">
                                        <option value="UTS">UTS</option>
                                        <option value="UAS">UAS</option>
                                        <option value="KHS">KHS</option>
                                        <option value="KRS">KRS</option>
                                        <option value="Transkrip">Transkrip</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Jenis Kuesioner :</label>
                                    <div class="demo-radio-button">
                                        <input class="form-control" type="hidden" name="name_created" id="name_created"
                                            value="{{ $session_nama }}">
                                        <input name="jenis_kuesioner" type="radio" id="kue_semua"
                                            value="3" checked/>
                                        <label for="kue_semua">Semua Kuesioner</label>
                                        <input name="jenis_kuesioner" type="radio" id="kue_univ"
                                            value="1"/>
                                        <label for="kue_univ">Kuesioner Universitas</label>
                                        <input name="jenis_kuesioner" type="radio" id="kue_dos"
                                            value="2" />
                                        <label for="kue_dos">Kuesioner Dosen</label>
                                        <input name="jenis_kuesioner" type="radio" id="kue_tidak"
                                            value="0" />
                                        <label for="kue_tidak">Kuesioner Tidak Perlu</label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Status :</label>
                                    <div class="demo-radio-button">
                                        <input name="status" type="radio" id="radio_9" class="radio-col-success"
                                            value="0" checked/>
                                        <label for="radio_9">Aktif</label>
                                        <input name="status" type="radio" id="radio_13" class="radio-col-danger"
                                            value="1" />
                                        <label for="radio_13">Non Aktif</label>
                                    </div>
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
                            <h4 class="modal-title">Edit Aturan Kuesioner</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Kode Aturan</label>
                                    <input class="form-control" type="hidden" name="ename_created" id="ename_created"
                                        value="{{ $session_nama }}">
                                    <input class="form-control" type="text" name="eid" id="eid"
                                        readonly>
                                </div>
                                <div class="form-group">
                                    <label>Aturan untuk :</label>
                                    <select class="form-control" name="eaturan" id="eaturan">
                                        <option value="UTS">UTS</option>
                                        <option value="UAS">UAS</option>
                                        <option value="KHS">KHS</option>
                                        <option value="KRS">KRS</option>
                                        <option value="Transkrip">Transkrip</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Jenis Kuesioner :</label>
                                    <div class="demo-radio-button">
                                        <input name="ejenis_kuesioner" type="radio" id="ekue_semua"
                                            value="3" checked/>
                                        <label for="ekue_semua">Semua Kuesioner</label>
                                        <input name="ejenis_kuesioner" type="radio" id="ekue_univ"
                                            value="1"/>
                                        <label for="ekue_univ">Kuesioner Universitas</label>
                                        <input name="ejenis_kuesioner" type="radio" id="ekue_dos"
                                            value="2" />
                                        <label for="ekue_dos">Kuesioner Dosen</label>
                                        <input name="ejenis_kuesioner" type="radio" id="ekue_tidak"
                                            value="0" />
                                        <label for="ekue_tidak">Kuesioner Tidak Perlu</label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="demo-radio-button">
                                        <input name="estatus" type="radio" id="0" class="radio-col-success"
                                            value="0" />
                                        <label for="0">Aktif</label>
                                        <input name="estatus" type="radio" id="1" class="radio-col-danger"
                                            value="1" />
                                        <label for="1">Non Aktif</label>
                                    </div>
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
            var table = $("#tblaturankuesioner").DataTable({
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
                    url: "{{ config('setting.second_url') }}akademik/tampil_aturankuesioner",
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
                        data: 'aturan'
                    },
                    {
                        data: 'jenis_kuesioner',
                        render: function(data, type, full, meta) {
                            if (full.jenis_kuesioner == '3') {
                                return "Semua Kuesioner";
                            }else if (full.jenis_kuesioner == '2') {
                                return "Kuesioner Dosen";
                            }else if (full.jenis_kuesioner == '1') {
                                return "Kuesioner Univ";
                            } else {
                                return "Kuesioner Tidak Perlu";

                            }
                        }
                    },
                    {
                        data: 'status',
                        render: function(data, type, full, meta) {
                            if (full.status == '1') {
                                return "Tidak Aktif";
                            } else {
                                return "Aktif";

                            }
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            if (full.status == '1') {
                                return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit"><i class="ti-marker-alt"></i></a> | <a href="javascript:void(0)" class="text-danger del" data-id="' +
                                    full.id +
                                    '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                            } else {
                                return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip"  data-original-title="Edit"><i class="ti-marker-alt"></i></a> | <a href="javascript:void(0)" class="text-danger del" data-id="' +
                                    full.id +
                                    '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';

                            }
                        }
                    },

                ],
                order: []
            });


            //save
            $('#form_add').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/simpan-aturankuesioner",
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
            // Show data edit
            table.on('click', '#bt_edit', function() {
                let $tr = $(this).closest('tr');
                let data = table.row($tr).data();

                // Buka modal
                $('#modal_edit').modal('show');

                // Isi input field
                $('#eid').val(data['id']);
                $('#eaturan').val(data['aturan']); // otomatis select sesuai value option

                // Set radio button jenis_kuesioner
                $(`input[name="ejenis_kuesioner"][value="${data['jenis_kuesioner']}"]`).prop('checked', true);

                // Set radio button status
                $(`input[name="estatus"][value="${data['status']}"]`).prop('checked', true);
            });


            // edit
            $('#form_edit').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/edit-aturankuesioner",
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
                            url: "{{ config('setting.second_url') }}akademik/hapus-aturankuesioner",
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
                            url: "{{ config('setting.second_url') }}akademik/ubahstatus-kegiatanakademik",
                            type: 'GET',
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                kode_kegiatan: id,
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


        });
    </script>
@stop
