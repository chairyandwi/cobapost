@extends('layout')

@section('css')
    <style>
        th,
        td {
            white-space: nowrap;
        }
    </style>
@endsection

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Menu RPL CAMABA</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">{{ $parent_breadcrumb }}</li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $child_breadcrumb }}</li>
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
                    {{-- <h3 class="box-title">Tahun Ajaran</h3> --}}
                    <h6 class="box-subtitle">Melihat Data Calon Mahasiswa Baru (Jalur RPL)</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Data Calon Mahasiswa Baru (Jalur RPL) yang ditampilkan
                                {{ $session_nama_tahunakademik }}</p>
                        </div> <!-- end box-body-->

                    </div>
                    <div class="box-header no-border">
                        <div class="row">
                            <div class="col-sm-2">
                                <label for="tahunangkatan">&emsp;&emsp;&emsp;Tahun Angkatan :</label>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <select class="form-control" name="tahunangkatan" id="tahunangkatan">
                                    </select>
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
                    <div class="table-responsive">
                        <table id="tbmakulpenawaran" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Aksi</th>
                                    <th>No Pendaftaran</th>
                                    <th>Nama</th>
                                    <th>Tahun</th>
                                    <th>Prodi</th>
                                    <th>Fakultas</th>
                                    <!-- <th>Aksi</th> -->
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
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Input Penawaran Matakuliah</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label id="nama_prodi"></label>
                                    <input class="form-control" type="hidden" name="kode_prodi" id="kode_prodi">

                                </div>
                                <div class="pull-right">
                                    <button type="button" class="btn btn-sm btn-primary" id="addrow"><i
                                            class="ti-plus"></i></button>
                                </div>
                                <div class="form-group table-responsive">
                                    <input class="form-control" type="hidden" name="tahun" id="tahun"
                                        value="{{ $session_tahun }}">
                                    <input class="form-control" type="hidden" name="semester" id="semester"
                                        value="{{ $session_semester }}">
                                    <input class="form-control" type="hidden" name="kode_fakultas" id="kode_fakultas"
                                        value="{{ $session_kode_fakultas }}">
                                    <input class="form-control" type="hidden" name="jabatan" id="jabatan"
                                        value="{{ $session_jabatan }}">

                                    <table id="blanktable" class="table table-hover table-sm" width="100%">
                                        <thead>
                                            <tr>
                                                <th>Mata Kuliah</th>
                                                <th class="w-25">Hari</th>
                                                <th>Jam Mulai</th>
                                                <th>Jam Selesai</th>
                                                <th class="w-25">Ruang</th>
                                                <th class="w-25">Kelas</th>
                                                <th>Dosen</th>
                                                <th>Dosen 2</th>
                                                <th>Kaps.</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                    </table>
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

            {{-- modal show data nilai Transkrip --}}
            <div class="modal fade" id="modal_show_nilai_transkrip">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Input Penawaran Matakuliah</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_show_nilai_transkrip" method="POST">
                            <div class="modal-body">
                                <div class="modal-body-show-nilai-transkrip">
                                    <div class="box box-solid bg-info">
                                        <div class="box-header">
                                                <b><label id="nama_mhs"></label></b><hr>
                                                <h4>*Silahkan tambahkan Matakuliah yang akan ditambahkan sesuai konversi pada RPL.</h4>
                                        </div>

                                        <div class="box-body">
                                            <div class="form-group">
                                                <input class="form-control" type="hidden" name="kode_prodi" id="kode_prodi">
                                                <input class="form-control" type="text" name="no_pendaftaran" id="no_pendaftaran" readonly>

                                            </div>
                                            <div class="form-group">
                                                <label>Mata Kuliah</label>
                                                <select class="form-control eselectmakul1" style="width: 100%;" name="emakul"
                                                    id="emakul"></select>
                                            </div>
                                            <div class="form-group">
                                                <label>Nilai</label>
                                                <select class="form-control selectnilai" style="width: 100%;" name="nilai"
                                                    id="nilai"></select>
                                            </div>
                                            <div class="form-group">
                                                <center>
                                                <button type="submit" class="btn btn-rounded btn-primary btn-outline" id="btsubmit">
                                                    <i class="ti-save-alt"></i> Save
                                                </button>
                                                </center>
                                            </div>
                                            <div class="box bt-3 border-info">
                                                <div class="box-header">
                                                    <h4 class="box-title">List <strong>RPL</strong></h4>
                                                </div>

                                                <div class="box-body">
                                                    <div class="form-group table-responsive">
                                                        <table id="tblistrpl" class="table table-hover table-sm" width="100%">
                                                            <thead>
                                                                <tr>
                                                                    <th>No</th>
                                                                    <th>Kode Mata Kuliah</th>
                                                                    <th>Mata Kuliah</th>
                                                                    <th>Nilai</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                                </div>
                                        </div>
                                    </div>
                                
                                    <!-- <div class="pull-right">
                                        <button type="button" class="btn btn-sm btn-primary" id="addrow"><i
                                                class="ti-plus"></i></button>
                                    </div> -->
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

        </section>
        <!-- /.content -->
    </div>

    {{-- modal edit data nilai Transkrip --}}
    <div class="modal fade" id="modal_edit_nilai_transkrip" tabindex="-1" role="dialog"
        aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditLabel">Edit Nilai Mata Kuliah</h5>
                    <button type="button" class="close" id="btn_close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="form_edit_nilai" method="POST">

                    <div class="modal-body">

                            <div class="form-group">
                                <label for="mata_kuliah">Mata Kuliah</label>
                                <input type="hidden" class="form-control" id="id_rpl" name="id_rpl">
                                <input type="text" class="form-control" id="field_mata_kuliah" name="field_mata_kuliah"
                                    readonly>
                            </div>

                            <div class="form-group">
                                <label for="nilai">Nilai</label>
                                <select class="form-control selectnilai1" style="width: 100%;" name="enilai" id="enilai"></select>
                            </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" id="btn_cancel_nilai"
                            data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="btn_save_nilai">Simpan</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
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
                            s = s + '<option value="' + result[i].tahun_angkatan + '"> ' + result[i]
                                .tahun_angkatan +
                                '</option>';
                        }
                        s = s + '<option value="">Semua Tahun</option>';
                        // console.log(result);
                        $('#tahunangkatan').html(s);
                        var thnn = $('#tahunangkatan').val();
                        var nama_program_studi = $('#programstudi').val();
                        tbnilai(thnn, nama_program_studi);
                    }
                })
            }

            $('#tahunangkatan').on('change', function(event) {
                var thnn = $('#tahunangkatan').val();
                var nama_program_studi = $('#programstudi').val();
                tbnilai(thnn, nama_program_studi);

            });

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

            var kd_prodi = $('#kode_prodi').val();

            function dropdown_prodi() {
                $.ajax({
                    type: "POST",
                    url: "{{ config('setting.second_url') }}akademik/dropdown-prodi",
                    dataType: "json",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(data) {
                        // $('.test').fadeOut();
                        let target = $(".dropdownprodi")
                        $.each(data, function(index, value) {
                            var el = data[index];
                            var flag = 0;
                            target.append(
                                '<a href="#" class="dropdown-item" id="btmodal_add" data-id=' +
                                el.kode_program_studi + ' data-prodi="' + el
                                .nama_program_studi +
                                '" data-toggle="modal" data-target="#modal_add">' + el
                                .nama_program_studi + '</a>')
                        });
                    },
                    error: function(error) {
                        alert(error);
                    }
                });
            }
            dropdown_prodi();


            $(document).on("click", "#btmodal_add", function() {
                var kode_prodi = $(this).data('id');
                var nama_prodi = $(this).data('prodi');
                $(".modal-body #kode_prodi").val(kode_prodi);
                $(".modal-body #nama_prodi").text('Program Studi: ' + nama_prodi);
                // $('#addBookDialog').modal('show');
            });
            var table;

            function tbnilai(thn, nama_program_studi) {
                table = $("#tbmakulpenawaran").DataTable({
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
                        url: "{{ config('setting.second_url') }}akademik/select_all_camaba",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            tahunangkatan: thn,
                            nama_program_studi: nama_program_studi,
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
                            data: null,
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },
                        
                        {
                            data: null,
                            className: 'text-center',
                            render: function(data, type, full, meta) {
                                return '<a href="javascript:void(0)" class="btn btn-info btn-edit"  data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-random"></i> Konversi RPL</a>';
                            }
                        },
                        {
                            data: 'no_pendaftaran'
                        },
                        {
                            data: 'nama_camaba'
                        },
                        {
                            data: 'tahun'
                        },
                        {
                            data: 'nama_program_studi'
                        },
                        {
                            data: 'nama_fakultas'
                        },
                        // {
                        //     data: null,
                        //     className: 'text-center',
                        //     render: function(data, type, full, meta) {
                        //         return '<a href="javascript:void(0)" class="text-danger del" data-id="' +
                        //             full.no_pendaftaran +
                        //             '"data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                        //     }
                        // },

                    ],
                    order: []
                });

                $('.selectnilai').select2({
                    allowClear: true,
                    placeholder: '-Select Nilai-',
                    ajax: {
                        dataType: 'json',
                        url: "{{ config('setting.second_url') }}akademik/select-nilai",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                        delay: 100,
                        data: function(params) {
                            // var kd_prodi = $('#kode_prodi').val();
                            return {
                                // kode_prodi: kd_prodi,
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
                }).on('selectnilai:select', function(evt) {
                    $(".selectnilai option:selected").val();
                });
                $('.selectnilai1').select2({
                    allowClear: true,
                    placeholder: '-Select Nilai-',
                    ajax: {
                        dataType: 'json',
                        url: "{{ config('setting.second_url') }}akademik/select-nilai",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                        delay: 100,
                        data: function(params) {
                            // var kd_prodi = $('#kode_prodi').val();
                            return {
                                // kode_prodi: kd_prodi,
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
                }).on('selectnilai1:select', function(evt) {
                    $(".selectnilai1 option:selected").val();
                });
           
            $('#tbmakulpenawaran tbody').on('click', '.btn-edit', function() {
                var table = $("#tbmakulpenawaran").DataTable();
                var row = table.row($(this).closest('tr'));
                var data = row.data();

                if (!data) {
                    console.error("Data row tidak ditemukan");
                    return;
                }

                var no_pendaftaran = data.no_pendaftaran;
                var mhs = data.nama_camaba;
                var kode_prodi = data.kode_prodi;

                console.log("Row diklik:", data);

                $('#kode_prodi').val(kode_prodi);
                $('#no_pendaftaran').val(no_pendaftaran);
                $('#modal_show_nilai_transkrip').modal('show');
                $(".modal-body-show-nilai-transkrip #nama_mhs").text(
                    'Mahasiswa: ' + no_pendaftaran + ' - ' + mhs
                );

                tblistrpl(no_pendaftaran);
            });


            $('#form_show_nilai_transkrip').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                // Tambahkan session_nama
                form_data += '&session_nama=' + "{{ session('nama') }}";
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/insert_rpl_camaba",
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
                            showToastr('success', 'Success!', data.success);
                                // reload tabel RPL mahasiswa
                                $('#tblistrpl').DataTable().ajax.reload(null, false);
                                $("#btsubmit").prop('disabled', false);

                                // reset input nilai & mata kuliah
                                $('#emakul').val('').trigger('change');
                                $('#nilai').val('').trigger('change');
                        }
                    }
                })
            });
                // edit
                $('#form_edit_nilai').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    // Tambahkan session_nama
                    form_data += '&session_nama=' + "{{ session('nama') }}";
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-rpl-mahasiswa",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: form_data,
                        dataType: "json",
                        beforeSend: function() {
                            // $("#btsubmit").prop('disabled', true);
                        },
                        success: function(data) {
                            $("#btn_save_nilai").prop('disabled', false);
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                            } else if (data.success) {
                                $('#modal_edit_nilai_transkrip').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                $('#tblistrpl').DataTable().ajax.reload(null, false);
                                $('#form_edit_nilai')[0].reset();
                                // $("#btsubmit").prop('disabled', false);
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
                                url: "{{ config('setting.second_url') }}akademik/hapus-rpl-camaba",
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
            var tdetail = $('#blanktable').DataTable({
                bInfo: false,
                bPaginate: false,
                bLengthChange: false,
                bFilter: false,
                //   select: true,
                bAutoWidth: false,
                order: false,
                columns: [{
                        name: "makul",
                        width: '30%',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "hari",
                        width: '20%',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "jam_mulai",
                        width: '7%',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "jam_selesai",
                        width: '7%',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "ruang",
                        width: '20%',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "kelas",
                        width: '20%',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "dosen",
                        width: '10%',
                        orderable: false
                    },
                    {
                        name: "dosen2",
                        width: '10%',
                        orderable: false
                    },
                    {
                        name: "kapasitas",
                        width: '10%',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "aksi",
                        width: '5%',
                        "sClass": "text-center",
                        orderable: false,
                        render: (data, type, row) => {
                            return '<a href="#" id="delrow"><i class="ti-trash"></i></a>';
                        }
                    }
                ],
                drawCallback: function() {

                    $('.selectmakul1').select2({
                        allowClear: true,
                        placeholder: '-Select Makul-',
                        ajax: {
                            dataType: 'json',
                            url: "{{ config('setting.second_url') }}akademik/select-makul",
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            delay: 100,
                            data: function(params) {
                                var kd_prodi = $('#kode_prodi').val();
                                return {
                                    kode_prodi: kd_prodi,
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
                    }).on('selectmakul:select', function(evt) {
                        $(".selectmakul option:selected").val();
                    });

            $('.eselectmakul1').select2({
                allowClear: true,
                placeholder: '-Select Makul-',
                ajax: {
                    dataType: 'json',
                    url: "{{ config('setting.second_url') }}akademik/select-makul",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    delay: 100,
                    data: function(params) {
                        var kode_prodi = $('#kode_prodi').val();
                        return {
                            kode_prodi: kode_prodi,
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
            }).on('eselectmakul:select', function(evt) {
                $(".eselectmakul option:selected").val();
            });

                    $('.selectdosen').select2({
                        allowClear: true,
                        placeholder: '-Select Dosen-',
                        ajax: {
                            dataType: 'json',
                            url: "{{ config('setting.second_url') }}akademik/select-dosen",
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            delay: 100,
                            data: function(params) {
                                var kd_prodi = $('#kode_prodi').val();
                                return {
                                    kode_prodi: kd_prodi,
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
                    }).on('selectdosen:select', function(evt) {
                        $(".selectdosen option:selected").val();
                    });

                }
            });
            $('#addrow').on('click', function() {


                tdetail.row.add([
                    '<select class="form-control selectmakul1" style="width: 100%;" name="makul[]" id="makul"></select>',
                    '<select class="form-control" style="width: 120px;" name="hari[]" id="hari"><option value="Senin">Senin</option><option value="Selasa">Selasa</option><option value="Rabu">Rabu</option><option value="Kamis">Kamis</option><option value="Jumat">Jumat</option><option value="Sabtu">Sabtu</option><option value="Minggu">Minggu</option></select>',
                    '<input type="time" class="form-control" name="jam_mulai[]" id="jam_mulai" placeholder="Jam Mulai">',
                    '<input type="time" class="form-control" name="jam_selesai[]" id="jam_selesai" placeholder="Jam Selesai">',
                    '<input type="text" class="form-control" style="width: 80px;" name="ruang[]" id="ruang" placeholder="Ruang">',
                    '<input type="text" class="form-control" style="width: 80px;" name="kelas[]" id="kelas" placeholder="Kelas">',
                    '<select class="form-control selectdosen" style="width: 100%;" name="kode_dosen[]" id="kode_dosen"></select>',
                    '<select class="form-control selectdosen" style="width: 100%;" name="kode_dosen2[]" id="kode_dosen2"></select>',
                    '<input type="text" class="form-control" name="kapasitas[]" id="kapasitas" placeholder="Kapasitas">'
                ]).draw();
            });

            tdetail.on('click', '#delrow', function() {
                tdetail.row($(this).parents('tr'))
                    .remove()
                    .draw();
            });


            $('#modal_add').on('hidden.bs.modal', function(e) {
                tdetail.clear().draw();
                $(".selectmakul1,.selectmakul2").val([]).trigger("change");
            });


            //select Dosen
            $('.selectdosen').select2({
                allowClear: true,
                placeholder: '-Select Dosen-',
                ajax: {
                    dataType: 'json',
                    url: "{{ config('setting.second_url') }}akademik/select-dosen",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    delay: 100,
                    data: function(params) {
                        var kd_prodi = $('#ekode_prodi').val();
                        return {
                            kode_prodi: kd_prodi,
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
            }).on('selectdosen:select', function(evt) {
                $(".selectdosen option:selected").val();
            });


            //save
            $('#form_add').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                // Tambahkan session_nama
                form_data += '&session_nama=' + "{{ session('nama') }}";
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/simpan-makulpenawaran",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: form_data,
                    dataType: "json",
                    beforeSend: function() {
                        // $("#btsubmit").prop('disabled', true);
                    },
                    success: function(data) {
                        $("#btsubmit").prop('disabled', false);
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                            table.ajax.reload();
                        } else if (data.success) {
                            $('#modal_add').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_add')[0].reset();
                        }
                    }
                })
            });

            function tblistrpl(no_pendaftaran) {
                console.log("AJAX response no_pendaftaran:", no_pendaftaran);
                table = $("#tblistrpl").DataTable({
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
                        url: "{{ config('setting.second_url') }}mahasiswa/list-RPL",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            no_pendaftaran: no_pendaftaran,
                        },
                        dataSrc: function(json) {
                            console.log("AJAX response:", json);
                            return json;
                        }
                    },
                    columns: [{
                            data: null,
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'kode_matakuliah'
                        },
                        {
                            data: 'nama_matakuliah'
                        },
                        {
                            data: 'nilai_huruf_akhir'
                        },

                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                return `
                                <a href="javascript:void(0)" class="text-info mr-10 bt_edit" data-dismiss="modal" data-row="${meta.row}" data-toggle="tooltip" data-original-title="Edit">
                                    <i class="ti-marker-alt"></i>
                                </a>`;
                            }
                        },


                    ],
                    order: []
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
                                url: "{{ config('setting.second_url') }}akademik/hapus-makulpenawaran",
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

                $('#tblistrpl tbody').on('click', '.bt_edit', function() {
                    var rowIndex = $(this).data('row');
                    var row = table.row(rowIndex).node();
                    var data = $("#tblistrpl").DataTable().row(row).data();
                    var kodeMataKuliah = data.kode_matakuliah;
                    var mataKuliah = data.nama_matakuliah;
                    var id_rpl = data.id_rpl;
                    $('#id_rpl').val(id_rpl);
                    $('#field_mata_kuliah').val(kodeMataKuliah + "-" + mataKuliah);


                    // Enable input jika perlu
                    $(row).find('.nilai-input').prop('disabled', false).focus();
                    // ✅ Buka modal baru (misalnya #modal_edit)
                    $('#modal_edit_nilai_transkrip').modal('show');
                });

                $('#btn_close').on('click', function() {
                    $('#modal_show_nilai_transkrip').modal('show');
                });

                $('#btn_cancel_nilai').on('click', function() {
                    $('#modal_show_nilai_transkrip').modal('show');
                });

                $('#btn_save_nilai').on('click', function() {
                    $('#modal_show_nilai_transkrip').modal('show');
                });

            }

        });
    </script>
@stop
