@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Perkuliahan</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Data Yudisium</li>
                                <li class="breadcrumb-item active" aria-current="page">Daftar Yudisium</li>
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
                    <h6 class="box-subtitle">Melihat Data Pengajuan Daftar Yudisium</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Melihat daftar Yudisium Mahasiswa yang terdaftar.</p>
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
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-header no-border">
                            <div class="row">
                                <div class="col-sm-2">
                                    <label for="tahunangkatan">&emsp;&emsp;&emsp;Tahun Angkatan :</label>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <select class="form-control" name="tahunangkatan" id="tahunangkatan">
                                        </select>
                                        <input class="form-control" type="hidden" name="tahun" id="tahun"
                                            value="{{ $session_tahun }}">
                                        <input class="form-control" type="hidden" name="semester" id="semester"
                                            value="{{ $session_semester }}">
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <label for="prgstudi">&emsp;&emsp;&emsp;Program Studi :</label>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <select class="form-control" name="programstudi" id="programstudi">
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <table id="tbldaftaryudisium" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>Status</th>
                                    <th>No</th>
                                    <th>Periode Yudisium</th>
                                    <th>NIM</th>
                                    <th>Nama Mhs</th>
                                    <th>Status Mhs</th>
                                    <th>No. SK Yudisium</th>
                                    <th>No. Ijazah/ PISN</th>
                                    <th>Smt Ditempuh</th>
                                    <th>Smt Ideal</th>
                                    <th>SKS</th>
                                    <th>IPK</th>
                                    <th>Predikat Kelulusan</th>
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
                            <h4 class="modal-title">Tambah Peserta</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Periode Yudisium</label>
                                    <select class="form-control" name="id_yudisium" id="id_yudisium" style="width: 100%;">
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Mahasiswa</label>
                                    <select class="form-control selectdosen" id="nim" name="nim"
                                        style="width: 100%;">
                                        <option>Pilih</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmityudisiummhs"><i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>

            <div class="modal fade" id="modal_yudisium">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Penomoran SK Yudisium <br>(<span id="editnimmhs"></span>| <span
                                    id="editnamamhs"></span>)</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_yudisium" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>No SK Yudisium</label>
                                    <input class="form-control" type="hidden" name="editnim" id="editnim"
                                        placeholder="No SK Yudisium">
                                    <input class="form-control" type="hidden" name="editid" id="editid"
                                        placeholder="No SK Yudisium">
                                    <input class="form-control" type="text" name="no_sk_yudisium" id="no_sk_yudisium"
                                        placeholder="No SK Yudisium">
                                </div>
                                <div class="form-group">
                                    <label>Tgl SK Yudisium</label>
                                    <input class="form-control" type="date" name="tgl_sk_yudisium"
                                        id="tgl_sk_yudisium" placeholder="Tgl SK Yudisium">
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmitskyudisiummhs"><i class="ti-save-alt"></i> Save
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
                            <h4 class="modal-title">Edit Peserta Yudisium</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit" method="POST">
                            <div class="modal-body">
                                <input class="form-control" type="hidden" name="id" id="id"
                                    placeholder="ID Kurikulum">
                                <div class="form-group">
                                    <label>Periode Yudisium</label>
                                    <select class="form-control" name="eid_yudisium" id="eid_yudisium"
                                        style="width: 100%;">
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Mahasiswa</label>
                                    <select class="form-control" id="enim" name="enim" style="width: 100%;">
                                        <option>Pilih</option>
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
        // var token = "{{ Session::get('token') }}";
        // var userlogin = "{{ Session::get('username') }}";

        $(document).ready(function() {

            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";


            $('#nim').select2(); // Aktifkan Select2
            $('#enim').select2(); // Aktifkan Select2

            tahunangkatan();
            programstudi();

            function tahunangkatan() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampiltahunangkatan",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].tahun_angkatan + '"> ' +
                                result[i]
                                .tahun_angkatan +
                                '</option>';
                        }
                        s = s + '<option value=""> Semua Angkatan</option>';
                        // console.log(result);
                        $('#tahunangkatan').html(s);
                        var thnn = $('#tahunangkatan').val();
                        var nama_program_studi = $('#programstudi').val();
                        tbnilai(thnn, nama_program_studi);
                    }
                })
            }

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
                        var s = '';
                        for (i = 0; i < jml; i++) {
                            if (result[i].nama_program_studi != "Universitas") {
                                s = s + '<option value="' + result[i].nama_program_studi +
                                    '"> ' + result[i]
                                    .nama_program_studi + '</option>';
                            }
                        }
                        var s = s + '<option value="">Semua Program Studi</option>';
                        // console.log(result);
                        $('#programstudi').html(s);
                        var thnn = $('#tahunangkatan').val();
                        var nama_program_studi = $('#programstudi').val();
                        tbnilai(thnn, nama_program_studi);
                    }
                })
            }
            $('#programstudi').on('change', function(event) {
                var thnn = $('#tahunangkatan').val();
                var nama_program_studi = $('#programstudi').val();
                tbnilai(thnn, nama_program_studi);

            });


            $('#tahunangkatan').on('change', function(event) {
                var thnn = $('#tahunangkatan').val();
                var nama_program_studi = $('#programstudi').val();
                tbnilai(thnn, nama_program_studi);

            });
            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                url: "{{ config('setting.second_url') }}akademik/select_mahasiswa_yudisium",
                success: function(result) {
                    $('#nim').empty().append('<option value="">-- Pilih Mahasiswa --</option>');
                    if (result && result.data && Array.isArray(result.data)) {
                        $.each(result.data, function(index, mahasiswa) {
                            $('#nim').append('<option value="' + mahasiswa.nim + '">' +
                                mahasiswa.nim + ' - ' + mahasiswa.nama_mahasiswa +
                                '</option>');
                        });
                    } else {
                        alert("Data mahasiswa tidak ditemukan.");
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                    alert("Terjadi kesalahan saat mengambil data mahasiswa.");
                }
            });

            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                url: "{{ config('setting.second_url') }}akademik/select_mahasiswa_yudisium",
                success: function(result) {
                    $('#enim').empty().append('<option value="">-- Pilih Mahasiswa --</option>');
                    if (result && result.data && Array.isArray(result.data)) {
                        $.each(result.data, function(index, mahasiswa) {
                            $('#enim').append('<option value="' + mahasiswa.nim + '">' +
                                mahasiswa.nim + ' - ' + mahasiswa.nama_mahasiswa +
                                '</option>');
                        });
                    } else {
                        alert("Data mahasiswa tidak ditemukan.");
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                    alert("Terjadi kesalahan saat mengambil data mahasiswa.");
                }
            });

            function tampilperiodeyudisium() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampil-periodeyudisium",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '<option value="">-Pilih-</option>';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].id_mreg + '"> ' + result[i]
                                .periode_akademik + ' - ' + result[i]
                                .nama_periode + ' (Yudisium:  ' + result[i]
                                .tgl_yudisium + ')</option>';
                        }
                        // console.log(result);
                        $('#id_yudisium').html(s);
                    }
                })
            }
            tampilperiodeyudisium();

            function edittampilperiodeyudisium() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampil-periodeyudisium",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '<option value="">-Pilih-</option>';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].kd_mreg + '"> ' + result[i]
                                .periode_akademik + ' - ' + result[i].nama_periode + ' (Yudisium:  ' +
                                result[i].tgl_yudisium + ')</option>';
                        }
                        // console.log(result);
                        $('#eid_yudisium').html(s);
                    }
                })
            }
            edittampilperiodeyudisium();
            var table;

            function tbnilai(thn, nama_prodinya) {
                var tahun = $('#tahun').val();
                // var semester = $('#semester').val();
                table = $("#tbldaftaryudisium").DataTable({
                    destroy: true,
                    dom: 'l<br>Bfrtip',
                    buttons: ['copy', 'csv', 'excel'],
                    processing: true,
                    lengthChange: true,
                    ajax: {
                        type: "GET",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        url: "{{ config('setting.second_url') }}akademik/tampil_daftaryudisium",
                        data: {
                            // nim: nim,
                            tahun: tahun,
                            nama_prodinya: nama_prodinya,
                            // semester: semester,
                            // id_her: id
                        },
                        dataSrc: function(json) {
                            // Pastikan data tidak kosong atau undefined
                            if (!json || !Array.isArray(json)) {
                                return [];
                            }
                            return json;
                        }
                    },
                    columns: [
                        {
                            data: 'total_sks_ditempuh',
                            className: 'text-center',
                            render: function(data, type, row) {
                                if (data >= 144) {
                                    return '<i class="ti ti-check-box"></i>'; // centang hijau
                                } else {
                                    return '<i class="fa fa-exclamation-triangle"></i>'; // tanda merah
                                }
                            },
                            createdCell: function(td, cellData, rowData, row, col) {
                                if (cellData >= 144) {
                                    $(td).css({
                                        'background-color': 'green',
                                        'color': 'white',
                                        'font-weight': 'bold'
                                    });
                                } else {
                                    $(td).css({
                                        'background-color': 'red',
                                        'color': 'white',
                                        'font-weight': 'bold'
                                    });
                                }
                            },
                            defaultContent: '-'
                        },

                        {
                            data: null,
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },

                        {
                            data: 'periode_akademik',
                            defaultContent: '-'
                        },
                        {
                            data: 'nim',
                            defaultContent: '-'
                        },
                        {
                            data: 'nama_mahasiswa',
                            defaultContent: '-'
                        },
                        {
                            data: 'status_mhs',
                            defaultContent: '-'
                        },
                        {
                            data: 'no_sk_yudisium',
                            className: 'text-center',
                            render: function(data, type, full, meta) {
                                if (data == null) {
                                    return '<a href="javascript:void(0)" class="btn btn-xs btn-warning" id="bt_nomor_sk" data-toggle="tooltip" data-original-title="Edit">' +
                                        'Masukkan No SK</a>'
                                } else {
                                    return full.no_sk_yudisium;
                                }
                            }
                        },
                        // {
                        //     data: 'no_sk_yudisium',
                        //     defaultContent: '-'
                        // },
                        {
                            data: 'no_ijazah',
                            defaultContent: '-'
                        },
                        {
                            data: 'total_semester_ditempuh',
                            defaultContent: '-'
                        },
                        {
                            data: 'total_semester_ideal',
                            defaultContent: '-'
                        },
                        {
                            data: 'total_sks_ditempuh',
                            defaultContent: '-'
                        },
                        {
                            data: 'ipk',
                            defaultContent: '-'
                        },
                        {
                            data: 'predikat_lulus',
                            defaultContent: '-'
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                if (!full) return '-';
                                return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit">' +
                                    '<i class="ti-marker-alt"></i></a> | ' +
                                    '<a href="javascript:void(0)" class="text-danger del" data-id="' +
                                    (
                                        full.id || '') +
                                    '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                            }
                        }
                    ],
                    order: []
                });
            $('#form_add').on('submit', function(event) {
                event.preventDefault();
                if ($("#btsubmityudisiummhs").prop('disabled')) return;

                $("#btsubmityudisiummhs").prop('disabled', true);

                var formData = new FormData($('#form_add')[0]);

                // Tambahkan session_nama ke FormData
                formData.append('session_nama', "{{ session('nama') }}");

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/simpan-yudisiummhs",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                        } else if (data.success) {
                            $('#modal_add').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            $('#form_add')[0].reset();
                        }
                        $("#btsubmityudisiummhs").prop('disabled', false);
                    },
                    error: function() {
                        alert("Terjadi kesalahan saat menyimpan data.");
                        $("#btsubmityudisiummhs").prop('disabled', false);
                    }
                });
            });


                $('#modal_add').on('hidden.bs.modal', function(e) {
                    $(".select_pembimbing").val([]).trigger("change");
                });


                $('.eselectprodi1').select2({
                    allowClear: true,
                    placeholder: '-Select Program Studi-',
                    ajax: {
                        dataType: 'json',
                        url: "{{ config('setting.second_url') }}akademik/tampilprogramstudi",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        delay: 100,
                        data: function(params) {
                            return {
                                search: params.term
                            }
                        },
                        processResults: function(data) {
                            var data_array = [];
                            data.data.forEach(function(value, key) {
                                data_array.push({
                                    id: value.id,
                                    text: value.text
                                })
                            });

                            return {
                                results: data_array
                            }
                        }
                    }
                }).on('eselectprodi1:select', function(evt) {
                    $(".eselectprodi1 option:selected").val();
                });


                // show data penomoran SK
                table.on('click', '#bt_nomor_sk', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_yudisium').modal('show');
                    $('#editid').val(data['id']);
                    $('#editnim').val(data['nim']);
                    $('#editnimmhs').html(data['nim']);
                    $('#editnamamhs').html(data['nama_mahasiswa']);
                    $('#editid_yudisium').val(data['id_yudisium']);
                    $("#" + data.trash).prop("checked", true)
                });
                // show data edit
                table.on('click', '#bt_edit', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_edit').modal('show');
                    $('#id').val(data['id']);
                    $('#enim').val(data['nim']).trigger('change');
                    $('#eid_yudisium').val(data['kd_mreg']);
                    $("#" + data.trash).prop("checked", true)
                });

                //save
                $('#form_yudisium').on('submit', function(event) {
                    event.preventDefault();
                    console.log("ID Yudisium:", $('#editid').val()); // Debug
                    var formData = new FormData($('#form_yudisium')[0]);
                    // Tambahkan session_nama
                    formData += '&session_nama=' + "{{ session('nama') }}";

                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-skyudisiummhs",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: formData,
                        // dataType: "json",
                        processData: false, // Tambahkan di sini
                        contentType: false, // Tambahkan di sini
                        beforeSend: function() {
                            $("#btsubmitskyudisiummhs").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                                $("#btsubmitskyudisiummhs").prop('disabled', false);
                            } else if (data.success) {
                                $('#modal_yudisium').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_yudisium')[0].reset();
                                $("#btsubmitskyudisiummhs").prop('disabled', false);
                            }
                        }
                    });
                });
                // edit
                $('#form_edit').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    // Tambahkan session_nama
                    form_data += '&session_nama=' + "{{ session('nama') }}";
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-yudisiummhs",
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
                                url: "{{ config('setting.second_url') }}akademik/hapus-yudisiummhs",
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
                                url: "{{ config('setting.second_url') }}akademik/ubahstatus-kurikulum",
                                type: 'GET',
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id_fak: id,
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
            }


        });
    </script>
@stop
