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
                    <h3 class="page-title">Menu RPL Mahasiswa</h3>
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
                    <h6 class="box-subtitle">Melihat Data Mahasiswa (Jalur RPL)</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Data Mahasiswa (Jalur RPL) yang ditampilkan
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
                            <!-- <div class="col-sm-9">
                                                                            <div class="text-right">
                                                                                <div class="btn-group mb-5">
                                                                                    <button type="button"
                                                                                        class="waves-effect waves-light btn btn-sm btn-dark dropdown-toggle"
                                                                                        data-toggle="dropdown"><i class="ti-plus"></i> Tambah</button>
                                                                                    <div class="dropdown-menu dropdownprodi">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div> -->
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="tbmakulpenawaran" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Aksi</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Tahun</th>
                                    <th>Prodi</th>
                                    <th>Fakultas</th>
                                    <th>Program Pendidikan</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>

                </div>
                <!-- /.box-body -->
            </div>

            {{-- modal show data nilai Transkrip --}}
            <div class="modal fade" id="modal_show_nilai_transkrip" tabindex="-1">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Input Nilai RPL Mahasiswa</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_show_nilai_transkrip" method="POST">
                            <div class="modal-body">
                                <div class="modal-body-show-nilai-transkrip">
                                    <div class="box box-solid bg-info">
                                        <div class="box-header">
                                            <b><label id="nama_mhs"></label></b>
                                            <hr>
                                            <h4>*Silahkan tambahkan Matakuliah yang akan ditambahkan sesuai konversi pada
                                                RPL.</h4>
                                        </div>

                                        <div class="box-body">
                                            <div class="form-group">
                                                <input class="form-control" type="hidden" name="kode_prodi"
                                                    id="kode_prodi">
                                                <input class="form-control" type="hidden" name="nim" id="nim">
                                                <input class="form-control" type="hidden" name="no_pendaftaran" id="no_pendaftaran">

                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-3 col-12">
                                                    <div class="form-group">
                                                        <label>Kode Mata Kuliah (*Asal)</label>
                                                        <input class="form-control" type="text" name="kode_matakuliah" id="kode_matakuliah">
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-12">
                                                    <div class="form-group">
                                                        <label>Mata Kuliah (*Asal)</label>
                                                        <input class="form-control" type="text" name="nama_matakuliah_konversi" id="nama_matakuliah_konversi">
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-12">
                                                    <div class="form-group">
                                                        <label>SKS (*Asal)</label>
                                                        <input class="form-control" type="number" name="sks_konversi" id="sks_konversi">
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-12">
                                                    <div class="form-group">
                                                        <label>Nilai (*Asal)</label>
                                                        <select class="form-control selectnilai" style="width: 100%;" name="nilai_konversi"
                                                            id="nilai_konversi"></select>
                                                    </div>
                                                </div>
                                            </div><hr>
                                            <div class="row">
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label>Mata Kuliah (*Diakui)</label>
                                                        <select class="form-control select2" style="width: 100%;"
                                                            name="emakul" id="emakul"></select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label>Nilai (*Diakui)</label>
                                                        <select class="form-control selectnilai" style="width: 100%;" name="nilai"
                                                            id="nilai">
                                                        </select>
                                                    </div>
                                                </div>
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
                                                    <h4 class="box-title">List <strong>RPL</strong></h4>
                                                </div>

                                                <div class="box-body">
                                                    <div class="form-group table-responsive">
                                                        <table id="tblistrpl" class="table table-striped table-bordered display"
                                                            width="100%">
                                                            <thead>
                                                                <tr>
                                                                    <th rowspan="2">No</th>
                                                                    <th colspan="4"><center>Matakuliah Asal</center></th>
                                                                    <th colspan="4"><center>Matakuliah Diakui</center></th>
                                                                    <th rowspan="2">Aksi</th>
                                                                </tr>
                                                                <tr>
                                                                    <th>Kode Mata Kuliah</th>
                                                                    <th>Mata Kuliah</th>
                                                                    <th>SKS</th>
                                                                    <th>Nilai</th>
                                                                    <th>Kode Mata Kuliah</th>
                                                                    <th>Mata Kuliah</th>
                                                                    <th>SKS</th>
                                                                    <th>Nilai</th>
                                                                </tr>
                                                            </thead>
                                                            <tfoot>
                                                                <tr>
                                                                    <th colspan="6" style="text-align:right">Total SKS:</th>
                                                                    <th id="total_sks"></th>
                                                                    <th colspan="2"></th>
                                                                </tr>
                                                            </tfoot>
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
                            <!-- <input type="text" class="form-control" id="id_transkrip" name="id_transkrip"> -->
                            <input type="hidden" class="form-control" id="eid_rpl" name="eid_rpl">
                            <input type="hidden" class="form-control" id="ekode_matakuliah" name="ekode_matakuliah">
                            <input type="hidden" class="form-control" id="eno_pendaftaran" name="eno_pendaftaran">
                            <input type="text" class="form-control" id="field_mata_kuliah" name="field_mata_kuliah"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label for="nilai">Nilai</label>
                            <select class="form-control selectnilai1" style="width: 100%;" name="enilai"
                                id="enilai"></select>
                        </div>
                        <div class="form-group">
                            <label for="mata_kuliah">Kode Mata Kuliah (*Asal)</label>
                            <input type="text" class="form-control" id="ekode_mata_kuliah_konv" name="ekode_mata_kuliah_konv">
                        </div>
                        <div class="form-group">
                            <label for="mata_kuliah">Nama Mata Kuliah (*Asal)</label>
                            <input type="text" class="form-control" id="enama_mata_kuliah_konv" name="enama_mata_kuliah_konv">
                        </div>
                        <div class="form-group">
                            <label for="mata_kuliah">SKS (*Asal)</label>
                            <input type="text" class="form-control" id="esks_konv" name="esks_konv">
                        </div>

                        <div class="form-group">
                            <label for="nilai">Nilai (*Asal)</label>
                            <select class="form-control selectnilai1" style="width: 100%;" name="enilai_konv"
                                id="enilai_konv"></select>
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

            // Cache modal (biar rapi)
            const $modalRPL = $('#modal_show_nilai_transkrip');
            const $modalEdit = $('#modal_edit_nilai_transkrip');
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

        function selectnilai() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/select-nilai-rpl",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].nilai_huruf_akhir + '"> ' + result[i]
                            .nilai_huruf_akhir + '</option>';
                    }
                    // console.log(result);
                    $('#nilai').html(s);
                    $('#nilai_konversi').html(s);
                }
            })
        }
        selectnilai();
        
        function selectnilai1() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/select-nilai-rpl",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].nilai_huruf_akhir + '"> ' + result[i]
                            .nilai_huruf_akhir + '</option>';
                    }
                    // console.log(result);
                    $('#enilai').html(s);
                    $('#enilai_konv').html(s);
                }
            })
        }
        selectnilai1();
        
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
                        url: "{{ config('setting.second_url') }}akademik/select_all_mhs",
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
                                return '<a href="javascript:void(0)" class="btn btn-info btn-edit"  data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-random"></i> Konversi RPL</a>';
                            }
                        },
                        {
                            data: 'nim'
                        },
                        {
                            data: 'nama_mahasiswa'
                        },
                        {
                            data: 'tahun_angkatan'
                        },
                        {
                            data: 'nama_program_studi'
                        },
                        {
                            data: 'nama_fakultas'
                        },
                        {
                            data: 'nama_program_pendidikan'
                        },

                    ],
                    order: []
                });
                

                $('#tbmakulpenawaran tbody').on('click', '.btn-edit', function() {
                    var table = $("#tbmakulpenawaran").DataTable();
                    var row = table.row($(this).closest('tr'));
                    var data = row.data();

                    if (!data) {
                        console.error("Data row tidak ditemukan");
                        return;
                    }

                    var nim = data.nim;
                    var no_pendaftaran = data.no_pendaftaran;
                    var mhs = data.nama_mahasiswa;
                    var kode_prodi = data.kode_prodi;

                    console.log("Row diklik:", data);

                    $('#kode_prodi').val(kode_prodi);
                    $('#nim').val(nim);
                    $('#no_pendaftaran').val(no_pendaftaran);
                    $('#modal_show_nilai_transkrip').modal('show');
                    $(".modal-body-show-nilai-transkrip #nama_mhs").text(
                        'Mahasiswa: ' + nim + ' - ' + mhs
                    );

                    tblistrpl(no_pendaftaran);
                });

                $(document).off('submit', '#form_show_nilai_transkrip').on('submit', '#form_show_nilai_transkrip', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    form_data += '&session_nama=' + "{{ session('nama') }}";

                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/insert_rpl_mahasiswa",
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
                            } else if (data.success) {
                                showToastr('success', 'Success!', data.success);
                                $('#tblistrpl').DataTable().ajax.reload(null, false);
                                $('#emakul').val('').trigger('change');
                                $('#nilai').val('').trigger('change');
                            }
                            $("#btsubmit").prop('disabled', false);
                        }
                    });
                });

                // Select MAKUL (di modal RPL)
                if (!$('.select2').data('select2')) {
                    $('.select2').select2({
                        width: '100%',
                        allowClear: true,
                        placeholder: '-Select Makul-',
                        dropdownParent: $modalRPL,
                        ajax: {
                            dataType: 'json',
                            delay: 100,
                            url: "{{ config('setting.second_url') }}akademik/select-makul",
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: function(params) {
                                return {
                                    kode_prodi: $('#kode_prodi').val(),
                                    search: params.term
                                };
                            },
                            processResults: function(data) {
                                const list = (data && data.data) ? data.data : (Array.isArray(data) ?
                                    data : []);
                                return {
                                    results: list.map(v => ({
                                        id: v.id,
                                        text: v.text
                                    }))
                                };
                            }
                        }
                    }).on('select2:select', function(evt) {
                        console.log("Makul terpilih:", evt.params.data);
                    });
                }
                // edit
                $(document).off('submit', '#form_edit_nilai').on('submit', '#form_edit_nilai', function(event) {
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
                                tableRPL = $("#tblistrpl").DataTable()
                            } else if (data.success) {
                                showToastr('success', 'Success!', data.success);
                                $('#tblistrpl').DataTable().ajax.reload(null, false); // refresh tabel RPL
                                $modalEdit.modal('hide');
                                $('#modal_edit_nilai_transkrip').on('hidden.bs.modal', function () {
                                $('body').removeClass('modal-open');
                                $('.modal-backdrop').remove();
                            });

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



                }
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


            let tableRPL;

            function tblistrpl(no_pendaftaran) {
                tableRPL = $("#tblistrpl").DataTable({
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
                        url: "{{ config('setting.second_url') }}akademik/list-RPL-mhs",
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
                            data: 'id_matakuliah_konv'
                        },
                        {
                            data: 'nama_matakuliah_konv'
                        },
                        {
                            data: 'sks_konv'
                        },
                        {
                            data: 'nilai_konv'
                        },
                        {
                            data: 'kode_matakuliah'
                        },
                        {
                            data: 'nama_matakuliah'
                        },
                        {
                            data: 'sks_matakuliah'
                        },
                        {
                            data: 'nilai1'
                        },

                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                return `
                                <a href="javascript:void(0)" class="text-info mr-10 bt_edit" data-dismiss="modal" data-row="${meta.row}" data-toggle="tooltip" data-original-title="Edit">
                                    <i class="ti-marker-alt"></i>
                                </a>
                                <a href="javascript:void(0)" class="text-danger del" data-id="${full.id_rpl}" data-toggle="tooltip" title="Hapus">
                                    <i class="ti-trash"></i>
                                </a>
                                `;
                            }
                        },


                    ],
                    order: [],
                     footerCallback: function ( row, data, start, end, display ) {
                        var api = this.api();

                        // Fungsi helper untuk parse angka
                        var intVal = function ( i ) {
                            return typeof i === 'string' ?
                                i.replace(/[\$,]/g, '')*1 :
                                typeof i === 'number' ?
                                    i : 0;
                        };

                        // Ambil total dari SEMUA data (bukan cuma halaman aktif)
                        var total = api
                            .column(7)       // index kolom SKS
                            .data()
                            .reduce( function (a, b) {
                                return intVal(a) + intVal(b);
                            }, 0 );

                        // Tampilkan total SKS di footer tabel
                        $( api.column(7).footer() ).html(total);
                    }

                });

                // hapus
                tableRPL.on('click', '.del[data-id]', function(e) {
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
                                url: "{{ config('setting.second_url') }}akademik/hapus-rpl-mhs",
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
                                        tableRPL.ajax.reload();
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
                    var row = tableRPL.row(rowIndex).node();
                    var data = $("#tblistrpl").DataTable().row(row).data();
                    var kodeMataKuliah = data.kode_matakuliah;
                    var id_matakuliah = data.id_matakuliah;
                    var mataKuliah = data.nama_matakuliah;
                    var id_rpl = data.id_rpl;
                    var no_pendaftaran = data.no_pendaftaran;
                    var id_matakuliah_konv = data.id_matakuliah_konv;
                    var nama_matakuliah_konv = data.nama_matakuliah_konv;
                    var nilai_konv = data.nilai_konv;
                    var nilai1 = data.nilai1;
                    $('#eid_rpl').val(id_rpl);
                    $('#ekode_matakuliah').val(id_matakuliah);
                    $('#eno_pendaftaran').val(no_pendaftaran);
                    $('#ekode_mata_kuliah_konv').val(id_matakuliah_konv);
                    $('#enama_mata_kuliah_konv').val(nama_matakuliah_konv);
                    $('#enilai_konv').val(nilai_konv);
                    $('#enilai').val(nilai1);
                    $('#field_mata_kuliah').val(kodeMataKuliah + "-" + mataKuliah);


                    // Enable input jika perlu
                    $(row).find('.nilai-input').prop('disabled', false).focus();
                    // ✅ Buka modal baru (misalnya #modal_edit)
                    $('#modal_edit_nilai_transkrip').modal('show');
                });
                // Pastikan modal edit tidak tumpang tindih dengan modal utama
                $('#btn_close, #btn_cancel_nilai, #btn_save_nilai').on('click', function() {
                    $('#modal_edit_nilai_transkrip').modal('hide');
                    setTimeout(function () {
                        $('#modal_show_nilai_transkrip').modal('show');
                    }, 300);
                });

            }

        });
    </script>
@stop
