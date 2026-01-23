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
                    <h3 class="page-title">Nilai Matakuliah Mahasiswa</h3>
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
                    <h6 class="box-subtitle">Melihat Nilai Mahasiswa</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Nilai Matakuliah Mahasiswa ditujukan bagi Admin untuk mengecek penilaian yang
                                dilakukan oleh Dosen, Administrator berhak <b>GENERATE</b> Nilai jika Mahasiswa ada yang
                                belum mendapatkan Nilai dengan Nilai (E).</p>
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
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <select class="form-control" name="programstudi" id="programstudi">
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="text-center">
                                    <button type="button" id="btgenerateE" class="btn btn-warning btn-sm float-right"><i
                                            class="mdi mdi-lumx"></i> Generate All (E) | Per Prodi</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="tbmakulpenawaran" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Nilai</th>
                                    <th>Rekap Excel</th>
                                    <th>Kode</th>
                                    <th>Matakuliah</th>
                                    <th>SKS</th>
                                    <th>Hari</th>
                                    <th>Kelas</th>
                                    <th>Ruang</th>
                                    <th>Smt</th>
                                    <th>Dosen 1</th>
                                    <th>Dosen 2</th>
                                    <th>Prodi</th>
                                    <th>Kapasitas</th>
                                    <th>Peserta</th>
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

            {{-- modal edit --}}

            <div class="modal fade" id="modal_edit">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Edit Mata Kuliah Penawaran</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Kode Matakuliah</label>
                                    <input class="form-control" type="hidden" name="id_tawar" id="id_tawar">
                                    <input class="form-control" type="hidden" name="id_kelas" id="id_kelas">
                                    <input class="form-control" type="hidden" name="ekode_prodi" id="ekode_prodi"
                                        readonly>
                                    <input class="form-control" type="text" name="ekode_matakuliah"
                                        id="ekode_matakuliah" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Nama Mata Kuliah</label>
                                    <input class="form-control" type="text" name="enama_matakuliah"
                                        id="enama_matakuliah" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Nama Kelas</label>
                                    <input class="form-control" type="text" name="enama_kelas" id="enama_kelas">
                                </div>
                                <div class="form-group">
                                    <label>Ruang</label>
                                    <input type="text" class="form-control" name="eruang" id="eruang"
                                        placeholder="Ruang">
                                </div>
                                <div class="form-group">
                                    <label>Hari</label>
                                    <input type="text" class="form-control" name="ehari" id="ehari"
                                        placeholder="Hari">
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Jam Mulai</label>
                                            <input type="text" class="form-control" name="ejam_mulai" id="ejam_mulai"
                                                placeholder="Jam Mulai">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Jam Selesai</label>
                                            <input type="text" class="form-control" name="ejam_selesai"
                                                id="ejam_selesai" placeholder="Jam Selesai">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Kapasitas Ruang</label>
                                    <input type="text" class="form-control" name="ekapasitas_ruang"
                                        id="ekapasitas_ruang" placeholder="Kapasitas Ruang">
                                </div>
                                <div class="form-group">
                                    <label>Nama Dosen</label>
                                    <select class="form-control selectdosen" style="width: 100%;" name="enama_dosen"
                                        id="enama_dosen"></select>
                                </div>
                                <div class="form-group">
                                    <label>Nama Dosen 2</label>
                                    <select class="form-control selectdosen" style="width: 100%;" name="enama_dosen2"
                                        id="enama_dosen2"></select>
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

            <div class="modal fade" id="modal_list">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <form id="form_list" method="POST">
                            <div class="modal-header">
                                <h4 class="modal-title">List Nilai Mahasiswa-Per Matakuliah</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="id_kelasmhs" id="id_kelasmhs">
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline" id="btsubmit">
                                    <i class="ti-save-alt"></i> Generate (E)
                                </button>
                                <div class="table-responsive">
                                    <table id="tbnilaimhs" class="table table-hover table-sm" width="100%">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nilai</th>
                                                <th>NIM</th>
                                                <th>Nama Mahasiswa</th>
                                                <th>Kelas</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>

                            </div>
                            <div class="modal-footer text-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal">
                                    <i class="fa fa-times"></i> Close
                                </button>
                                {{-- <button type="submit" class="btn btn-rounded btn-primary btn-outline" id="btsubmit">
                        <i class="ti-save-alt"></i> Save
                      </button> --}}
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
            tahunangkatan();
            programstudi();

            function tahunangkatan() {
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
                var namaProdi = $('#programstudi option:selected').text().trim();

                if (namaProdi === '' || namaProdi === 'Semua Program Studi') {
                    $('#btgenerateE').html('<i class="mdi mdi-lumx"></i> Generate All (E) | Per Prodi');
                } else {
                    $('#btgenerateE').html('<i class="mdi mdi-lumx"></i> Generate All (E) | (' + namaProdi +
                        ')');
                }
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

            $('#btgenerateE').on('click', function() {
                var nama_program_studi = $('#programstudi').val();
                if (nama_program_studi == '' || nama_program_studi == null) {
                    showToastr('error', 'Error!', 'Silakan pilih Program Studi terlebih dahulu.');
                    return;
                }

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/generate-nilai-e-prodi",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        nama_program_studi: nama_program_studi,
                    },
                    dataType: "json",
                    beforeSend: function() {
                        $('#btgenerateE').prop('disabled', true);
                    },
                    success: function(response) {
                        $('#btgenerateE').prop('disabled', false);
                        if (response.success) {
                            showToastr('success', 'Success!', response.success);
                            table.ajax.reload();
                        } else if (response.error) {
                            showToastr('error', 'Error!', response.error);
                        }
                    },
                    error: function(xhr) {
                        $('#btgenerateE').prop('disabled', false);
                        showToastr('error', 'Error!', 'Terjadi kesalahan saat proses.');
                    }
                });
            });

            $(document).on("click", "#btmodal_add", function() {
                var kode_prodi = $(this).data('id');
                var nama_prodi = $(this).data('prodi');
                $(".modal-body #kode_prodi").val(kode_prodi);
                $(".modal-body #nama_prodi").text('Program Studi: ' + nama_prodi);
                // $('#addBookDialog').modal('show');
            });
            var table;

            function tbnilai(thn, nama_program_studi) {
                var kode_fakultas = $('#kode_fakultas').val();
                // var jabatan = $('#jabatan').val();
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
                        url: "{{ config('setting.second_url') }}akademik/nilai-matakuliah-mahasiswa",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            tahunangkatan: thn,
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
                            data: null,
                            className: 'text-center',
                            render: function(data, type, full, meta) {
                                return '<a href="javascript:void(0)" class="waves-effect waves-light btn btn-xs btn-outline btn-warning" id="bt_modal_list" data-id="' +
                                    full.id_kelas +
                                    '" data-original-title="List BA" data-toggle="tooltip" title="List Nilai"><i class="fa fa-list"></i></a>';

                                //button add presensi
                                // <a href="javascript:void(0)" class="waves-effect waves-light btn btn-xs btn-outline btn-success" id="bt_modal_presensi" data-id="' + full.id_kelas + '" data-nama="' + full.nama_matakuliah + '" data-original-title="Presensi Mahasiswa" data-toggle="tooltip" title="Presensi Mahasiswa"><i class="fa fa-user"></i></a> |
                            }
                        },
                        {
                            data: null,
                            className: 'text-center',
                            render: function(data, type, row, meta) {
                                let fileKegiatan = row.nilai_excel;


                                // Case 2: Offline + soal sudah diupload
                                if (fileKegiatan) {
                                    const fileURL = `{{ url('nilai_excel') }}/${fileKegiatan}`;
                                    return `<a href="${fileURL}" target="_blank" class="btn btn-sm btn-primary" download title="Download Rekap Excel"><i class="glyphicon glyphicon-save"></i> Download</a>`;
                                }

                                if (!fileKegiatan) {
                                    return `<span class="badge badge-danger">Belum Upload</span>`;
                                }

                                // Default fallback
                                return `<span class="text-muted">-</span>`;
                            }
                        },


                        {
                            data: 'kd_matkul'
                        },
                        {
                            data: 'nama_matakuliah'
                        },
                        {
                            data: 'sks_matakuliah'
                        },
                        {
                            data: 'hari'
                        },
                        {
                            data: 'nama_kelas'
                        },
                        {
                            data: 'kode_ruang'
                        },
                        {
                            data: 'smt_matakuliah'
                        },
                        {
                            data: 'dosen1'
                        },
                        {
                            data: 'dosen2'
                        },
                        {
                            data: 'nama_program_studi'
                        },
                        {
                            data: 'kapasitas_ruang'
                        },
                        {
                            data: 'jumlah_peserta'
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit"><i class="ti-marker-alt"></i></a> | <a href="javascript:void(0)" class="text-danger del" data-id="' +
                                    full.id_tawar +
                                    '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                            }
                        },

                    ],
                    order: []
                });


                table.on('click', '#bt_modal_list', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    var id_kelas = data['id_kelas'];
                    window.current_kelas_id = id_kelas; // global agar dipakai saat klik "Generate E"
                    $('#id_kelasmhs').val(data['id_kelas']);
                    tabelnilaimhs(id_kelas);
                    $('#modal_list').modal('show');
                });

                function tabelnilaimhs(id) {
                    tdetail = $('#tbnilaimhs').DataTable({
                        bInfo: false,
                        bPaginate: false,
                        bLengthChange: false,
                        bFilter: false,
                        destroy: true,
                        order: false,
                        ajax: {
                            type: "GET",
                            url: "{{ config('setting.second_url') }}akademik/list-nilai",
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                id_kelas: id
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
                                data: "nilai_akhir_huruf",
                                orderable: false
                            },
                            {
                                data: "nim",
                                orderable: false
                            },
                            {
                                data: "nama_mahasiswa",
                                className: "text-center",
                                orderable: false
                            },
                            {
                                data: "nama_kelas",
                                className: "text-center",
                                orderable: false
                            }
                        ],
                    });
                }
                $('#form_list').on('submit', function(event) {
                    event.preventDefault();

                    var id_kelasmhs = window.current_kelas_id; // ambil dari global var
                    if (!id_kelasmhs) {
                        alert('ID Kelas tidak ditemukan!');
                        return;
                    }

                    var form_data = 'id_kelasmhs=' + id_kelasmhs;


                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/generate-nilai-e",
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
                            $("#btsubmit").prop('disabled', false);
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                            } else if (data.success) {
                                showToastr('success', 'Success!', data.success);
                                $('#tbnilaimhs').DataTable().ajax
                            .reload(); // reload data mahasiswa
                            }
                        },
                        error: function(xhr, status, error) {
                            $("#btsubmit").prop('disabled', false);
                            showToastr('error', 'Error!',
                                'Terjadi kesalahan saat generate nilai E.');
                        }
                    });
                });



                // show data edit
                table.on('click', '#bt_edit', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_edit').modal('show');
                    $('#id_tawar').val(data['id_tawar']);
                    $('#id_kelas').val(data['id_kelas']);
                    $('#ekode_matakuliah').val(data['kode_matakuliah']);
                    $('#enama_matakuliah').val(data['nama_matakuliah']);
                    $('#enama_kelas').val(data['nama_kelas']);
                    $('#eruang').val(data['kode_ruang']);
                    $('#ehari').val(data['hari']);
                    $('#ejam_mulai').val(data['jam_mulai']);
                    $('#ejam_selesai').val(data['jam_selesai']);
                    $('#ekapasitas_ruang').val(data['kapasitas_ruang']);
                    $(".modal-body #ekode_prodi").val(data['kode_program_studi']);
                    $("#enama_dosen").empty().append('<option value="' + data['id_dosen1'] + '">' + data[
                            'nidn_dosen1'] +
                        '/' + data['dosen1'] + '</option>').val(data['id_dosen1']).trigger('change');
                    $("#enama_dosen2").empty().append('<option value="' + data['id_dosen2'] + '">' + data[
                            'nidn_dosen2'] +
                        '/' + data['dosen2'] + '</option>').val(data['id_dosen2']).trigger('change');
                });

                // edit
                $('#form_edit').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    // Tambahkan session_nama
                    form_data += '&session_nama=' + "{{ session('nama') }}";
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-makulpenawaran",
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
                                $('#modal_edit').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_edit')[0].reset();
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


            $('.eselectmakul1, .eselectmakul2').select2({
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
                        // var kd_prodi = $('#ekode_prodi').val();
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
            }).on('eselectmakul:select', function(evt) {
                $(".eselectmakul option:selected").val();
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

        });
    </script>
@stop
