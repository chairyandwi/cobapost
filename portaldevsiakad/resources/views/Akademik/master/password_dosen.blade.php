@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Ubah Password Dosen</h3>
                </div>

            </div>
        </div>
        <!-- Main content -->
        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h6 class="box-subtitle">Ubah Password Dosen</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Reset password Dosen dengan klik tombol <i
                                    class="ti-key"></i>.</p>
                        </div> <!-- end box-body-->
                    </div>
                    <div class="box-header no-border">
                        <div class="row">
                            <div class="col-sm-2">
                                <label for="nama_program_studi">&emsp;&emsp;&emsp;Program Studi :</label>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <select class="form-control" name="programstudi" id="programstudi">
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="kgtpassworddosen" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>NIDN</th>
                                    <th>Nama</th>
                                    <th>Tempat / Tgl Lahir</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Prodi</th>
                                    <th>Password</th>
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

            <div class="modal fade" id="modal_editdosen">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Edit Password Dosen</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_editdsn" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Password Baru</label>
                                    <div class="input-group">
                                        <input class="form-control" type="password" name="epasswordbaru" id="epasswordbaru"
                                            placeholder="Password Baru">
                                        <div class="input-group-append">
                                            <span class="input-group-text toggle-password" data-target="#epasswordbaru">
                                                <i class="fa fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <input class="form-control" type="text" name="id_pegdosen" id="id_pegdosen" placeholder="ID Mahasiswa">
                                </div>

                                <div class="form-group">
                                    <label>Ulangi Password</label>
                                    <div class="input-group">
                                        <input class="form-control" type="password" name="eulangipassword" id="eulangipassword"
                                            placeholder="Password Baru">
                                        <div class="input-group-append">
                                            <span class="input-group-text toggle-password" data-target="#eulangipassword">
                                                <i class="fa fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal">
                                    <i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline" id="btsubmitdosen">
                                    <i class="ti-save-alt"></i> Save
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
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            // nama_program_studi();
            
            programstudi();

            function programstudi() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampilprogramstudi",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '<option value="">Program Studi</option>';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].nama_program_studi +
                                '"> ' + result[i]
                                .nama_program_studi + '</option>';
                        }
                        // console.log(result);
                        $('#programstudi').html(s);
                        var nama_program_studi = $('#programstudi').val();
                        tbnilai(nama_program_studi);
                    }
                })
            }

            $('#programstudi').on('change', function(event) {
                var nama_program_studi = $('#programstudi').val();
                tbnilai(nama_program_studi);

            });
            $(document).on('click', '.toggle-password', function() {
                var input = $($(this).data('target')); 
                var icon = $(this).find('i');

                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
            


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
            var table;

            function tbnilai(nama_program_studi) {
                table = $("#kgtpassworddosen").DataTable({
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
                        url: "{{ config('setting.second_url') }}akademik/list-password-dosen",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nama_program_studi: nama_program_studi,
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
                        data: 'nidn'
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            return full.gelar_depan + ' ' + full.nama + ' ' + full.gelar_belakang;
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            return full.tempat_lahir + ' ' + full.tanggal_lahir;
                        }
                    },
                    {
                        data: 'jenis_kelamin'
                    },
                    {
                        data: 'nama_program_studi'
                    },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                if (full.trash == '1') {
                                    return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_editdosen" data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-key"></i> Ubah Password</a>';
                                } else {
                                    return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_editdosen" data-toggle="tooltip"  data-original-title="Edit"><i class="fa fa-key"></i> Ubah Password</a>';

                                }
                            }
                        },

                    ],
                    order: []
                });
                // show data edit mhs
                table.on('click', '#bt_editdosen', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_editdosen').modal('show');
                    $('#id_pegdosen').val(data['id_pegdosen']);
                });
            }


            // edit mhs
            $('#form_editdsn').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                // Tambahkan session_nama
                form_data += '&session_nama=' + "{{ session('nama') }}";
                var epassword = $('#epasswordbaru').val();
                var epasswordulang = $('#eulangipassword').val();
                if (epassword == epasswordulang) {

                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-passworddosen",
                        method: "POST",
                        data: form_data,
                        dataType: "json",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        beforeSend: function() {
                            $("#btsubmitdosen").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                $("#btsubmitdosen").prop('disabled', false);
                                table.ajax.reload();
                            } else if (data.success) {
                                $('#modal_editdosen').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                $("#btsubmitdosen").prop('disabled', false);
                                table.ajax.reload();
                                $('#form_editdsn')[0].reset();
                            }
                        }
                    })
                } else {
                    showToastr('error', 'Error!', "Password tidak sama!");
                }
            });

        });
    </script>
@stop
