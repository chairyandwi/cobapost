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
                    <h3 class="page-title">Mata Kuliah Penawaran</h3>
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
                    <h6 class="box-subtitle">Melihat Mata Kuliah Penawaran</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Penawaran mata kuliah yang ditampilkan
                                {{ $session_nama_tahunakademik }}</p>
                        </div> <!-- end box-body-->

                    </div>
                    <div class="table-responsive">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <select class="form-control" name="programstudi" id="programstudi">
                                </select>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="btn-group mb-5">
                                <button class="btn btn-rounded btn-dark dropdown-toggle" type="button"
                                    data-toggle="dropdown"><i class="ti-plus"></i> Tambah</button>
                                <div class="dropdown-menu dataprodi">
                                </div>
                            </div>
                        </div>
                        <table id="tbmakulpenawaran" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Host</th>
                                    <th>Peserta</th>
                                    <th>Proses</th>
                                    <th>Kode</th>
                                    <th>Kurikulum</th>
                                    <th>Matakuliah</th>
                                    <th>SKS</th>
                                    <th>Hari</th>
                                    <th>Kelas</th>
                                    <th>Ruang</th>
                                    <th>Waktu</th>
                                    <th>Smt</th>
                                    <th>Dosen 1</th>
                                    <th>Dosen 2</th>
                                    <th>Prodi</th>
                                    <th>Kapasitas</th>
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
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline" id="btsubmit_add">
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
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmit_edit">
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
            <div class="modal fade" id="modal_show_peserta">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Input Penawaran Matakuliah</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_show_peserta" method="POST">
                            <div class="modal-body">
                                <div class="modal-body-show-peserta">
                                    <div class="box box-solid bg-info">
                                        <div class="box-header">
                                            <h4>*Silahkan tambahkan Mahasiswa yang akan ditambahkan sesuai Penawaran
                                                Matakuliah.</h4>
                                            <div class="box-body bg-light py-12">
                                                <b><label id="nama_matakuliah"></label></b><br>
                                                <b><label id="nama_dosen"></label></b><br>
                                                <hr>
                                                <label id="keterangan"></label>
                                            </div>
                                        </div>

                                        <div class="box-body">
                                            <div class="form-group">
                                                <input class="form-control" type="hidden" name="kode_prodi2"
                                                    id="kode_prodi2">
                                                <input class="form-control" type="hidden" name="id_tawar_mhs"
                                                    id="id_tawar_mhs">
                                                <input class="form-control" type="hidden" name="id_matakuliah_mhs"
                                                    id="id_matakuliah_mhs">
                                                <input class="form-control" type="hidden" name="tahun_mhs"
                                                    id="tahun_mhs">
                                                <input class="form-control" type="hidden" name="id_kelas_mhs"
                                                    id="id_kelas_mhs">
                                                <input class="form-control" type="hidden" name="semester_mhs"
                                                    id="semester_mhs">
                                                <input class="form-control" type="hidden" name="tahun_akademik"
                                                    id="tahun_akademik" value="{{ $session_tahun }}">
                                                <input class="form-control" type="hidden" name="semester_akademik"
                                                    id="semester_akademik" value="{{ $session_semester }}">

                                            </div>
                                            <div class="form-group">
                                                <label>Mahasiswa</label>
                                                <select class="form-control eselectmhspeserta" style="width: 100%;"
                                                    name="eselectmhs" id="eselectmhs"></select>
                                            </div>
                                            <div class="form-group">
                                                <center>
                                                    <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                                        id="btsubmit">
                                                        <i class="ti-save-alt"></i> Save
                                                    </button>
                                                </center>
                                            </div>
                                            <div class="box bt-3 border-info">
                                                <div class="box-header">
                                                    <h4 class="box-title">List <strong>Peserta</strong></h4>
                                                </div>

                                                <div class="box-body">
                                                    <div class="form-group table-responsive">
                                                        <table id="tblistpeserta" class="table table-hover table-sm"
                                                            width="100%">
                                                            <thead>
                                                                <tr>
                                                                    <th>No</th>
                                                                    <th>NIM</th>
                                                                    <th>Nama Mhs</th>
                                                                    <th>Angkatan</th>
                                                                    <th>Prodi</th>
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
            <div class="modal fade" id="modal_host_prodi" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Tentukan Prodi Host</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="host_id_tawar">
                            <div class="form-group">
                                <label for="host_prodi">Prodi Host</label>
                                <select id="host_prodi" class="form-control" style="width:100%;"></select>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                data-dismiss="modal">
                                <i class="fa fa-times"></i> Close
                            </button>
                            <button type="button" class="btn btn-rounded btn-primary btn-outline" id="btn_save_host">
                                <i class="ti-save-alt"></i> Simpan
                            </button>
                        </div>
                    </div>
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
            var prodiList = [];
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
                        prodiList = result || [];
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

            var kd_prodi = $('#kode_prodi').val();

            function dropdown_prodifakultas() {
                $.ajax({
                    type: "POST",
                    url: "{{ config('setting.second_url') }}akademik/dropdown-prodifakultas",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    dataType: "json",
                    success: function(data) {
                        let target = $(".dataprodi");
                        target.empty(); // bersihkan dulu

                        $.each(data, function(index, el) {
                            target.append(
                                '<a href="#" class="dropdown-item" id="btmodal_add" ' +
                                'data-id="' + el.kode_program_studi + '" ' +
                                'data-id_fakultas="' + el.kode_fakultas + '" ' +
                                'data-prodi="' + el.nama_program_studi + '" ' +
                                'data-fakultas="' + el.nama_fakultas + '" ' +
                                'data-toggle="modal" data-target="#modal_add">' +
                                el.nama_program_studi + '</a>'
                            );
                        });
                    },
                    error: function(error) {
                        alert(error);
                    }
                });
            }

            dropdown_prodifakultas();
            // function dropdown_prodi() {
            //     $.ajax({
            //         type: "POST",
            //         url: "{{ config('setting.second_url') }}akademik/dropdown-prodi",
            //         dataType: "json",
            //         headers: {
            //             "Authorization": 'Bearer ' + token,
            //             "username": userlogin
            //         },
            //         success: function(data) {
            //             // $('.test').fadeOut();
            //             let target = $(".dropdownprodi")
            //             $.each(data, function(index, value) {
            //                 var el = data[index];
            //                 var flag = 0;
            //                 target.append(
            //                     '<a href="#" class="dropdown-item" id="btmodal_add" data-id=' +
            //                     el.kode_program_studi + ' data-prodi="' + el
            //                     .nama_program_studi +
            //                     '" data-toggle="modal" data-target="#modal_add">' + el
            //                     .nama_program_studi + '</a>')
            //             });
            //         },
            //         error: function(error) {
            //             alert(error);
            //         }
            //     });
            // }
            // dropdown_prodi();


            $(document).on("click", "#btmodal_add", function(event) {
                event.preventDefault();
                var kode_prodi = $(this).data('id');
                var nama_prodi = $(this).data('prodi');
                $(".modal-body #kode_prodi").val(kode_prodi);
                $(".modal-body #nama_prodi").text('Program Studi: ' + nama_prodi);
                // $('#addBookDialog').modal('show');
            });
            var table;

            function tbnilai(nama_program_studi) {
                if (table) {
                    table.off('click', '#bt_edit');
                    table.off('click', '.del[data-id]');
                }
                var kode_fakultas = $('#kode_fakultas').val();
                var tahun = $('#tahun').val();
                var semester = $('#semester').val();
                var jabatan = $('#jabatan').val();
                table = $("#tbmakulpenawaran").DataTable({
                    destroy: true,
                    dom: 'l<br>Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel'
                    ],
                    processing: true,
                    lengthChange: true,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}akademik/makulpenawaran",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nama_program_studi: nama_program_studi,
                            tahun: tahun,
                            semester: semester,
                            kode_fakultas: kode_fakultas,
                            jabatan: jabatan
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
                                var prodiName = (full.nama_program_studi || '');
                                var isUniversitas = prodiName.toUpperCase().indexOf('UNIVERSITAS') !== -1;
                                if (!isUniversitas) {
                                    return '-';
                                }
                                var hostLabel = (full.kode_prodi_host_label || full.nama_prodi_host || '').trim();
                                if (!hostLabel) {
                                    return '<button class="btn btn-xs btn-outline-primary btn-host" data-id="' +
                                        full.id_tawar +
                                        '" data-host=""><i class="fa fa-building"></i> Tentukan</button>';
                                }
                                return '<span class="badge badge-info mr-1">' + hostLabel +
                                    '</span><button class="btn btn-xs btn-outline-secondary btn-host" data-id="' +
                                    full.id_tawar +
                                    '" data-host="' + (full.kode_prodi_host || '') +
                                    '"><i class="fa fa-pencil"></i></button>';
                            }
                        },
                        {
                            data: null,
                            className: 'text-center',
                            render: function(data, type, full, meta) {
                                if (full.jumlah_peserta < '0') {
                                    return '<a href="javascript:void(0)" class="text-info mr-10" data-toggle="tooltip" data-original-title="Edit">0</a>';
                                } else {
                                    return '<a href="javascript:void(0)" class="text-info mr-10 btn-list-peserta"  data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-eye"></i> ' +
                                        full.jumlah_peserta + '</a>';

                                }
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit"><i class="ti-marker-alt"></i></a> | <a href="javascript:void(0)" class="text-danger del" data-id="' +
                                    full.id_tawar +
                                    '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                            }
                        },
                        {
                            data: 'kode_matakuliah'
                        },
                        {
                            data: 'tahun_kurikulum'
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
                            data: 'waktu'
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


                    ],
                    order: []
                });

                $('#tbmakulpenawaran tbody').on('click', '.btn-host', function() {
                    var idTawar = $(this).data('id');
                    var hostVal = $(this).data('host') || '';
                    $('#host_id_tawar').val(idTawar);
                    var options = '<option value="">- Pilih Prodi Host -</option>';
                    for (var i = 0; i < prodiList.length; i++) {
                        var p = prodiList[i];
                        var label = (p.kode_prodi_forlab ? p.kode_prodi_forlab + ' - ' : '') + p.nama_program_studi;
                        options += '<option value="' + p.kode_program_studi + '">' + label + '</option>';
                    }
                    $('#host_prodi').html(options);
                    if (hostVal) {
                        $('#host_prodi').val(hostVal);
                    }
                    $('#modal_host_prodi').modal('show');
                });

                $('#tbmakulpenawaran tbody').on('click', '.btn-list-peserta', function() {
                    var table = $("#tbmakulpenawaran").DataTable();
                    var row = table.row($(this).closest('tr'));
                    var data = row.data();

                    if (!data) {
                        console.error("Data row tidak ditemukan");
                        return;
                    }

                    var id_tawar = data.kd_tawar;
                    var dosen1 = data.dosen1;
                    var dosen2 = data.dosen2;
                    var kode_matakuliah = data.kode_matakuliah;
                    var nama_matakuliah = data.nama_matakuliah;
                    var sks_matakuliah = data.sks_matakuliah;
                    var mhs = data.nama_mahasiswa;
                    var kode_prodi = data.kode_prodi;
                    var tahun = data.tahun;
                    var hari = data.hari;
                    var nama_kelas = data.nama_kelas;
                    var kd_ruang = data.kode_ruang;
                    var waktu = data.waktu;
                    var semester = data.semester;
                    var id_kelas_mhs = data.id_kelas_mhs;
                    var id_matakuliah_mhs = data.id_matakuliah;

                    console.log("Row diklik:", data);

                    $('#kode_prodi2').val(kode_prodi);
                    $('#id_tawar_mhs').val(id_tawar);
                    $('#id_kelas_mhs').val(id_kelas_mhs);
                    $('#id_matakuliah_mhs').val(id_matakuliah_mhs);
                    $('#tahun_mhs').val(tahun);
                    $('#semester_mhs').val(semester);
                    $('#modal_show_peserta').modal('show');
                    $(".modal-body-show-peserta #nama_matakuliah").text(
                        'Matakuliah : ' + kode_matakuliah + ' - ' + nama_matakuliah + ' | ' +
                        sks_matakuliah + ' SKS'
                    );
                    $(".modal-body-show-peserta #nama_dosen").text(
                        'Dosen Pengampu : ' + dosen1 + ' | ' + dosen2
                    );
                    $(".modal-body-show-peserta #keterangan").text(
                        'Jadwal : ' + hari + ' | ' + waktu + ', Ruang :' + kd_ruang + ' | ' + nama_kelas
                    );

                    tblistpeserta(id_tawar, id_kelas_mhs);
                });


                // show data edit
                table.on('click', '#bt_edit', function(event) {
                    event.preventDefault();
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
                            $("#btsubmit_edit").prop('disabled', false);
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload(null, false);
                            } else if (data.success) {
                                $('#modal_edit').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload(null, false);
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
                                        table.ajax.reload(null, false);
                                    }
                                }
                            })
                        } else {
                            swal("Cancelled", "Data kamu aman! :)", "error");
                        }
                    });
                });

                $(document).off('submit', '#form_show_peserta').on('submit', '#form_show_peserta', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    form_data += '&session_nama=' + "{{ session('nama') }}";

                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/update-peserta-krs",
                        method: "POST",
                        data: form_data,
                        dataType: "json",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        beforeSend: function() {
                            $("#btsubmit").prop('disabled', true); // supaya gak dobel klik
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                            } else if (data.success) {
                                showToastr('success', 'Success!', data.success);
                                $('#eselectmhs').val('').trigger('change');
                            }
                            $('#tblistpeserta').DataTable().ajax.reload(null, false);
                            $("#btsubmit").prop('disabled', false);
                        }
                    });
                });

                $('.eselectmhspeserta').select2({
                    allowClear: true,
                    placeholder: '-Select Mahasiswa-',
                    minimumInputLength: 2,
                    dropdownParent: $('#eselectmhs').parent(), // 👈 pastikan dropdown ikut parent
                    ajax: {
                        dataType: 'json',
                        url: "{{ config('setting.second_url') }}akademik/select-mhs-peserta",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        delay: 300,
                        data: function(params) {
                            var kode_prodi = $('#kode_prodi2').val();
                            return {
                                kode_prodi: kode_prodi,
                                search: params.term || ''
                            };
                        }
                    }
                });



            }
            $('#btn_save_host').on('click', function() {
                var idTawar = $('#host_id_tawar').val();
                var kodeHost = $('#host_prodi').val();
                if (!idTawar || !kodeHost) {
                    showToastr('error', 'Error!', 'Prodi host wajib dipilih.');
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: "{{ config('setting.second_url') }}akademik/set-host-penawaran",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_tawar: idTawar,
                        kode_prodi_host: kodeHost,
                        session_nama: "{{ session('nama') }}"
                    },
                    success: function(resp) {
                        if (resp.error) {
                            showToastr('error', 'Error!', resp.error);
                            return;
                        }
                        $('#modal_host_prodi').modal('hide');
                        $('#tbmakulpenawaran').DataTable().ajax.reload(null, false);
                        showToastr('success', 'Success!', 'Host perkuliahan disimpan.');
                    }
                });
            });

            var tbdetail2;

            function tblistpeserta(id_tawar, id_kelas) {
                tbdetail2 = $('#tblistpeserta').DataTable({
                    bInfo: false,
                    bPaginate: false,
                    bLengthChange: false,
                    bFilter: false,
                    destroy: true,
                    order: false,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}akademik/list-peserta-kuliah",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            id_tawar: id_tawar,
                            id_kelas: id_kelas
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
                            data: "nim",
                            orderable: false
                        },
                        {
                            data: "nama_mahasiswa",
                            orderable: false
                        },
                        {
                            data: "tahun_angkatan",
                            orderable: false
                        },
                        {
                            data: "nama_program_studi",
                            className: "text-center",
                            orderable: false
                        },
                        {
                            name: "aksi",
                            width: '5%',
                            className: "text-center",
                            orderable: false,
                            render: (data, type, row) => {
                                return '<a href="javascript:void(0)" class="text-danger" id="bthps_peserta" data-id="' +
                                    row.id_detail_krs +
                                    '" title="Hapus Presensi"><i class="fa fa-trash-o"></i></a>';
                            }
                        }
                    ],
                });

                tbdetail2.on('click', '#bthps_peserta', function(e) {
                    e.preventDefault();
                    var id_detail_krs = $(this).data('id');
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
                                url: "{{ config('setting.second_url') }}akademik/hapus-peserta",
                                type: 'GET',
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id_detail_krs: id_detail_krs
                                },
                                dataType: 'json',
                                success: function(data) {
                                    if (data.gagal) {
                                        showToastr('error', 'Error!', data.gagal);
                                    } else if (data.berhasil) {
                                        showToastr('success', 'Success!', data
                                            .berhasil);
                                        tbdetail2.ajax.reload();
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
                        $("#btsubmit_add").prop('disabled', false);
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
