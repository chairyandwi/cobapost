@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Validasi Mahasiswa (Aktif/Non Aktif)</h3>
                </div>

            </div>
        </div>
        <!-- Main content -->
        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h6 class="box-subtitle">Melihat Data Mahasiswa</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Data mahasiswa ditampilkan per tahun angkatan. Form ini digunakan untuk
                                memvalidasi Mahasiswa (Aktif/Non Aktif) dalam mengikuti kegiatan Akademik.</p>
                        </div> <!-- end box-body-->
                    </div>
                    <div class="box-header no-border">
                        <div class="row">

                            <input class="form-control" type="hidden" name="semester" id="semester"
                                value="{{ $session_semester }}">
                            <input class="form-control" type="hidden" name="tahun" id="tahun"
                                value="{{ $session_tahun }}">
                            <div class="col-sm-2">
                                <label for="tahunangkatan">&emsp;&emsp;&emsp;Tahun Angkatan :</label>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <select class="form-control" name="tahunangkatan" id="tahunangkatan">
                                        <option value="">Pilih Tahun Angkatan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <label for="prgstudi">&emsp;&emsp;&emsp;Program Studi :</label>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select class="form-control" name="programstudi" id="programstudi">
                                        <option value="">Pilih Program Studi</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="text-center">
                                    <button type="button" id="btgenerateE" class="btn btn-warning btn-sm float-right"><i
                                            class="mdi mdi-lumx"></i> Generate All</button>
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
                                    <th>Tgl Registrasi</th>
                                    <th>Program Studi</th>
                                    <th>Nama</th>
                                    <th>Status Mhs</th>
                                    <th>Status Her</th>
                                    <th>Status KRS</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /.box-body -->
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
            tahunangkatan();
            programstudi();
            tbnilai('', '', '', ''); // panggil tanpa filter untuk tampil semua mahasiswa cuti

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
                        var tahunangkatan = $('#tahunangkatan').val();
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
                        var tahunangkatan = $('#tahunangkatan').val();
                        var nama_program_studi = $('#programstudi').val();
                    }
                })
            }
            $('#tahunangkatan, #programstudi').on('change', function(event) {
                var tahunangkatan = $('#tahunangkatan').val() || '';
                var nama_program_studi = $('#programstudi').val() || '';
                var semester = $('#semester').val() || '';
                var tahun = $('#tahun').val() || '';
                tbnilai(tahunangkatan, nama_program_studi, semester, tahun);
            });

            $('#btgenerateE').on('click', function() {

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/generate-non-aktif",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    // data: {

                    // },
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

            var table;

            function tbnilai(tahunangkatan, nama_program_studi, semester, tahun) {
                table = $("#kgtdaftarmahasiswa").DataTable({
                    destroy: true,
                    dom: 'l<br>Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel'
                    ],
                    processing: true,
                    lengthChange: true,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}akademik/validasi-mahasiswa",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            tahunangkatan: tahunangkatan,
                            nama_program_studi: nama_program_studi,
                            semester: semester,
                            tahun: tahun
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
                            render: function(data, type, row, meta) {
                                if (row.status_mhs == '1') {
                                    return `<i class="ti-power-off"></i> | <a href="#" class="text-danger btn-non-aktif-batal" data-id="${row.nim}" data-original-title="Batalkan"> Batalkan</a>`;
                                } else {
                                    return `<a href="#" class="text-warning btn-non-aktif" data-id="${row.nim}" data-original-title="Aktifkan"><i class="ti-power-off"></i> Non Aktifkan</a>`;

                                }
                            }
                        },

                        {
                            data: 'nim'
                        },
                        {
                            data: 'tgl_registrasi'
                        },
                        {
                            data: 'nama_program_studi'
                        },
                        {
                            data: 'nama_mahasiswa'
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                if (full.lulus == '0') {
                                    return '<label style="color:green"><i class="fa fa-check-circle-o"></i> Aktif</label>';
                                } else if (full.lulus == '1') {
                                    return '<label style="color:blue"><i class="fa fa-check-circle-o"></i> Sudah Lulus</label>';
                                } else if (full.lulus == '2') {
                                    return '<label style="color:red"><i class="fa fa-minus-circle"></i> Mengundurkan Diri</label>';
                                } else if (full.lulus == '3') {
                                    return '<label style="color:red"><i class="fa fa-minus-circle"></i> Dikeluarkan</label>';
                                } else {
                                    return '';

                                }
                            }
                        },
                        {
                            data: 'status_her'
                        },
                        {
                            data: 'status_krs'
                        },


                    ],
                    order: []
                });

                $('#kgtdaftarmahasiswa tbody').on('click', '.btn-non-aktif', function() {
                    const id = $(this).data('id');

                    if (!confirm("Yakin ingin MenonAktifkan Mahasiswa ini?")) return;

                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/reset-non-aktif",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nim: id
                        },
                        success: function(response) {
                            showToastr('success', 'Berhasil!',
                                'Mahasiswa telah di Non Aktifkan.');
                            $('#kgtdaftarmahasiswa').DataTable().ajax.reload(null, false);
                        },
                        error: function() {
                            showToastr('error', 'Gagal!',
                                'Terjadi kesalahan saat membatalkan Non Aktif Mahasiswa.');
                        }
                    });
                });
                $('#kgtdaftarmahasiswa tbody').on('click', '.btn-non-aktif-batal', function() {
                    const id = $(this).data('id');

                    if (!confirm("Yakin ingin Me-Aktifkan Kembali Mahasiswa ini?")) return;

                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/reset-non-aktif-batal",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nim: id
                        },
                        success: function(response) {
                            showToastr('success', 'Berhasil!',
                                'Mahasiswa telah di Non Aktifkan.');
                            $('#kgtdaftarmahasiswa').DataTable().ajax.reload(null, false);
                        },
                        error: function() {
                            showToastr('error', 'Gagal!',
                                'Terjadi kesalahan saat membatalkan Non Aktif Mahasiswa.');
                        }
                    });
                });
            }
        });
    </script>
@stop
