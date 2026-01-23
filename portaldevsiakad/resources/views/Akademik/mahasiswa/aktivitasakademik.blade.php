@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Data Aktivitas Mahasiswa</h3>
                </div>

            </div>
        </div>
        <!-- Main content -->
        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h6 class="box-subtitle">Melihat Data Aktivitas Mahasiswa</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Data Aktivitas mahasiswa ditampilkan per tahun angkatan. Untuk menambahkan
                                mahasiswa baru
                                dapat menggunakan menu import dari data PMB atau mengisi formulir tambah calon mahasiswa
                                baru. Proses penambahan data mahasiswa harus melalui penambahan calon mahasiswa baru.</p>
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
                            <div class="col-sm-3">
                                <div class="text-center">
                                    <button type="button" class="btn btn-warning btn-sm float-right" data-toggle="modal"
                                        data-target="#modal_add"><i class="fa fa-print"></i> Export to Excel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="kgtdaftarmahasiswa" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Proses</th>
                                    <th>NIM</th>
                                    <th>Program Studi</th>
                                    <th>Nama</th>
                                    <th>Angkatan</th>
                                    <th>SMT</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /.box-body -->
            </div>


            <div class="modal fade" id="modal_edit2">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Aktivitas Akademik Mahasiswa</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit2" method="POST" enctype="multipart/form-data">

                            <!-- /.box-body -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="box box-solid bg-primary">
                                        <div class="box-header">
                                            <div class="row show-grid">
                                                <div class="col-md-2">
                                                    <h4 class="box-title">NIM</h4>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="box-title"><span class="nim111"></span></h4>
                                                </div>
                                                <div class="col-md-2"></div>
                                                <div class="col-md-2">
                                                    <h4 class="box-title">Dosen Wali</h4>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="box-title"><span class="id_dosen_wali11"></span></h4>
                                                </div>
                                            </div>
                                            <div class="row show-grid">
                                                <div class="col-md-2">
                                                    <h4 class="box-title">Nama Mahasiswa/i</h4>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="box-title"><span class="nama_mahasiswa12"></span></h4>
                                                </div>
                                                <div class="col-md-2"></div>
                                                <div class="col-md-2">
                                                    <h4 class="box-title">Program Studi</h4>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="box-title"><span class="nama_program_studi111"></span></h4>
                                                </div>
                                            </div>
                                            <div class="row show-grid">
                                                <div class="col-md-2">
                                                    <h4 class="box-title">Semester</h4>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="box-title">Ke- <span class="semester111"></span></h4>
                                                </div>
                                                <div class="col-md-2"></div>
                                                <div class="col-md-2">
                                                    <h4 class="box-title">Fakultas</h4>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="box-title"><span class="nama_fakultas111"></span></h4>
                                                </div>
                                            </div>
                                            <div class="row show-grid">
                                                <div class="col-md-2">
                                                    <h4 class="box-title">Tahun Angkatan</h4>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="box-title"><span class="tahun_angkatan111"></span></h4>
                                                </div>
                                                <div class="col-md-2"></div>
                                                <div class="col-md-2">
                                                    <h4 class="box-title">Status Mahasiswa</h4>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="box-title"><span class="status_mhs11"></span></h4>
                                                </div>
                                            </div>
                                            <div class="row show-grid">
                                                <div class="col-md-2">
                                                    <h4 class="box-title">SKS Ditempuh</h4>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="box-title"><span class="totalsksmhs"></span> SKS</h4>
                                                </div>
                                                <div class="col-md-2"></div>
                                                <div class="col-md-2">
                                                    <h4 class="box-title">IPK</h4>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="box-title"><span class="ipk_mhs"></span></h4>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="box-body">
                                            <div class="modal-body">
                                                <div class="table-responsive">
                                                    <table id="tbaktivitasakademik"
                                                        class="table table-striped table-bordered table-sm"
                                                        cellspacing="0" width="100%">
                                                        <thead class="bg-primary">
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Tahun (SMT)</th>
                                                                <th>Batas SKS</th>
                                                                <th>SKS diambil</th>
                                                                <th>IPS</th>
                                                                <th>Status KRS</th>
                                                            </tr>
                                                        </thead>
                                                        <tfoot>
                                                            <tr>
                                                                <th colspan="2" style="text-align:right">Total:</th>
                                                                <th></th>
                                                                <th></th>
                                                                <th></th>
                                                                <th></th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <!-- <button type="submit" class="btn btn-rounded btn-primary btn-outline" id="btsubmit">
                                <i class="ti-save-alt"></i> Save
                            </button> -->
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal">
                                    <i class="fa fa-times"></i> Close
                                </button>
                            </div>
                            <!-- <center><button type="submit" class="btn btn-rounded btn-info">Simpan Data Camaba</button></center> -->
                            <br>
                        </form>
                        <!-- /.box -->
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

        function editprogramstudi() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/edittampilprogramstudi",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih Program Studi-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_program_studi + '"> ' + result[i]
                            .nama_program_studi + '</option>';
                    }
                    // console.log(result);
                    $('#editprogramstudi').html(s);
                }
            })
        }
        editprogramstudi();

        function editfakultas() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/edittampilfakultas",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_fakultas + '"> ' + result[i]
                            .nama_fakultas + '</option>';
                    }
                    // console.log(result);
                    $('#nama_fakultas11').html(s);
                }
            })
        }
        editfakultas();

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



            // function dropdown_angkatan() {
            //     $.ajax({
            //         type: "POST",
            //         url: "{{ config('setting.second_url') }}akademik/dropdown-angkatan",
            //         dataType: "json",
            //         headers: {
            //             "Authorization": 'Bearer ' + token,
            //             "username": userlogin
            //         },
            //         success: function(data) {
            //             // $('.test').fadeOut();
            //             let target = $(".dropdown-prodi")
            //             $.each(data, function(index, value) {
            //                 var el = data[index];
            //                 var flag = 0;
            //                 target.append(
            //                     '<option class="dropdown-item">' + el
            //                     .tahun_angkatan + '</option>')
            //             });
            //         },
            //         error: function(error) {
            //             alert(error);
            //         }
            //     });
            // }
            // dropdown_angkatan();
            var table;

            function tbnilai(thn, nama_program_studi) {
                table = $("#kgtdaftarmahasiswa").DataTable({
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
                        url: "{{ config('setting.second_url') }}akademik/aktivitas_akademik",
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
                                return '<a href="javascript:void(0)" class="text-info mr-10" data-id="' +
                                    full.nim +
                                    '" id="bt_edit2" title="Cek Status"><i class="fa fa-info-circle"></i></a>';
                            }
                        },

                        {
                            data: 'nim'
                        },
                        {
                            data: 'nama_program_studi'
                        },
                        {
                            data: 'nama_mahasiswa'
                        },

                        {
                            data: 'tahun_angkatan'
                        },
                        {
                            data: 'semester_ke'
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                if (full.stt_lulus == '0') {
                                    return '<label style="color:green"><i class="fa fa-check-circle-o"></i> Aktif</label>';
                                } else if (full.stt_lulus == '1') {
                                    return '<label style="color:blue"><i class="fa fa-check-circle-o"></i> Sudah Lulus</label>';
                                } else if (full.stt_lulus == '2') {
                                    return '<label style="color:red"><i class="fa fa-minus-circle"></i> Mengundurkan Diri</label>';
                                } else if (full.stt_lulus == '3') {
                                    return '<label style="color:red"><i class="fa fa-minus-circle"></i> Dikeluarkan</label>';
                                } else {
                                    return '';

                                }
                            }
                        },


                    ],
                    order: []
                });

                // show data edit


                // show data edit



                // edit
                $('#form_edit2').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    // Tambahkan session_nama
                    form_data += '&session_nama=' + "{{ session('nama') }}";
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-mahasiswa",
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
            }

            $('#kgtdaftarmahasiswa tbody').on('click', '#bt_edit2', function() {
                $tr = $(this).closest('tr');
                console.log(table.row($tr));
                var data = table.row($tr).data();
                console.log(data['nim']);
                var nim = $(this).data('id');
                // var nim = $(this).data('id');
                $('#modal_edit2').modal('show');
                $('.id_mhs11').html(data['id_mhs']);
                $('.nama_mahasiswa11').html(data['nama_mahasiswa']);
                $('.nama_mahasiswa111').html(data['nama_mahasiswa']);
                $('.nama_ayah11').html(data['nama_ayah']);
                $('.nisn_mhs11').html(data['nisn']);
                $('.nama_ibu11').html(data['nama_ibu']);
                $('.no_pendaftaran11').html(data['pendaftaran_mhs']);
                $('.no_pendaftaran111').html(data['pendaftaran_mhs']);
                $('.tgl_registrasi11').html(data['tgl_registrasi']);
                $('.nim11').html(data['nim']);
                $('.nim111').html(data['nim']);
                $('.nik11').html(data['nik_mhs']);
                $('.nama_mahasiswa12').html(data['nama_mahasiswa']);
                $('.id_dosen_wali11').html(data['dosen_wali_mhs']);
                $('.status_nikah11').html(data['status_pernikahan']);
                $('.editjalurpmb').html(data['kode_jalur_pmb']);
                $('.kode_jk_kelamin11').html(data['jk_mhs']);
                $('.provinsi11').html(data['provinsi_mhs']);
                $('.kabupaten11').html(data['kabupaten_mhs']);
                $('.jenis_kelamin11').html(data['jenis_kelamin']);
                $('.tempat_lahir11').html(data['tempat_lahir_mhs']);
                $('.tempat_lahir111').html(data['tempat_lahir_mhs']);
                $('.tgl_lahir11').html(data['tanggal_lahir_mhs']);
                $('.tanggal_lahir111').html(data['tanggal_lahir_mhs']);
                $('.alamat_asal11').html(data['alamat_asal_mhs']);
                $('.alamat_asal111').html(data['alamat_asal_mhs']);
                $('.semester11').html(data['semester']);
                $('.semester111').html(data['semester_ke']);
                $('.tahun_angkatan11').html(data['tahun_angkatan']);
                $('.tahun_angkatan111').html(data['tahun_angkatan']);
                $('.status_mhs11').html(data['status_lulus']);
                $('.kode_kewarganegaraan11').html(data['kode_kewarganegaraan']);
                $('.nama_kewarganegaraan11').html(data['nama_kewarganegaraan']);
                $('.nama_kewarganegaraan111').html(data['nama_kewarganegaraan']);
                $('.editagama').html(data['agama_mhs']);
                $('.telp111').html(data['telp']);
                $('.email11').html(data['email_mhs']);
                $('.email111').html(data['email_mhs']);
                $('.nama_program_pendidikan11').html(data['kode_program_pendidikan']);
                $('.nama_program_pendidikan111').html(data['nama_program_pendidikan']);
                $('.nama_fakultas11').html(data['kode_fakultas']);
                $('.nama_fakultas111').html(data['nama_fakultas']);
                $('.nama_program_studi11').html(data['kode_program_studi']);
                $('.nama_program_studi111').html(data['nama_program_studi']);
                $('.totalsksmhs').html(data['total_sks_ditempuh']);
                $('.ipk_mhs').html(data['ipk']);
                // get_sks_ipk(nim);
                tbaktivitasakademik(nim);
            });
        });

        function tbaktivitasakademik(nim) {
            var tdetail = $('#tbaktivitasakademik').DataTable({
                bInfo: false,
                destroy: true,
                bPaginate: false,
                bLengthChange: false,
                bFilter: false,
                // "rowHeight": 'auto',      
                order: false,
                ajax: {
                    type: "GET",
                    url: "{{ config('setting.second_url') }}akademik/tampil-aktivitas-mhs",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        nim: nim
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
                        className: "text-center",
                        render: function(data, type, full, meta) {
                            let smt = '';
                            if (full.semester == 1) {
                                smt = 'Gasal';
                            } else if (full.semester == 2) {
                                smt = 'Genap';
                            } else {
                                smt = 'Tidak Diketahui';
                            }
                            return full.tahun + ' / ' + smt;
                        }
                    },
                    {
                        data: "batas_sks",
                        className: "text-center",
                        orderable: false
                    },
                    {
                        data: "sks_ambil",
                        className: "text-center",
                        orderable: false
                    },
                    {
                        data: "ips",
                        className: "text-center",
                        orderable: false
                    },
                    {
                        data: "status_krs",
                        className: "text-center",
                        orderable: false
                    },
                ],
                "footerCallback": function(row, data, start, end, display) {
                    var api = this.api();

                    // Helper function untuk mengubah nilai ke angka
                    var intVal = function(i) {
                        return typeof i === 'string' ? parseFloat(i.replace(/[\$,]/g, '')) :
                            typeof i === 'number' ? i : 0;
                    };

                    // Hitung total batas SKS
                    var totalBatasSKS = api.column(2).data().reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                    // Hitung total SKS diambil
                    var totalSKSAmbil = api.column(3).data().reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                    // Hitung total IPS x SKS diambil
                    var totalIpkXSKS = 0;
                    for (var i = 0; i < data.length; i++) {
                        var sks = intVal(data[i].sks_ambil);
                        var ips = intVal(data[i].ips);
                        totalIpkXSKS += (sks * ips);
                    }

                    // Hitung IPK (jika SKS diambil > 0)
                    var ipk = totalSKSAmbil > 0 ? (totalIpkXSKS / totalSKSAmbil).toFixed(2) : 0;

                    // Update nilai di footer tabel
                    $(api.column(2).footer()).html('Batas SKS= ' + totalBatasSKS);
                    $(api.column(3).footer()).html('SKS Ambil= ' + totalSKSAmbil);
                    $(api.column(4).footer()).html('IPK= ' + ipk);
                }

            });
        }
    </script>
@stop
