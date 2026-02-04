@extends('layout')

@section('css')
    <style>
        .dataTables_wrapper {
            font-family: tahoma;
            font-size: 0.75em;
            position: relative;
            clear: both;
            *zoom: 1;
            zoom: 1;
        }

        .sembunyi {
            display: none;
        }
    </style>
@endsection

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">{{ $title }}</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">{{ $parent_breadcrumb }}</li>
                                <li class="breadcrumb-item active" aria-current="page"></li>
                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>
        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">PRA KRS {{ $session_nama_tahunakademik }}</h3>
                    <p class="mb-0">
                        PRA KRS hanya untuk booking minat mata kuliah. Data ini tidak mengubah KRS resmi dan
                        digunakan sebagai bahan prediksi pembukaan kelas.
                    </p>
                    <input class="form-control" type="hidden" name="kode_prodi" id="kode_prodi"
                        value="{{ $session_kode_prodi }}">
                    <input class="form-control" type="hidden" name="nim" id="nim" value="{{ $session_nim }}">
                    <input class="form-control" type="hidden" name="tahun" id="tahun" value="{{ $session_tahun }}">
                    <input class="form-control" type="hidden" name="semester" id="semester"
                        value="{{ $session_semester }}">
                </div>
                <div class="box-body">
                    <div class="row mb-10">
                        <div class="col-sm-3">
                            <select id="filter_semester" class="form-control">
                                <option value="">Semua Semester</option>
                                @for ($i = 1; $i <= 8; $i++)
                                    <option value="{{ $i }}">Semester {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="tbprakrs" class="table table-sm table-bordered table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>Aksi</th>
                                    <th>Kode</th>
                                    <th>Matakuliah</th>
                                    <th>Kelas</th>
                                    <th>SMT</th>
                                    <th>SKS</th>
                                    <th>Minat</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Booking Saya</h3>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table id="tbprakrslist" class="table table-sm table-bordered table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>Aksi</th>
                                    <th>Kode</th>
                                    <th>Matakuliah</th>
                                    <th>Kelas</th>
                                    <th>SMT</th>
                                    <th>SKS</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            var kode_prodi = $('#kode_prodi').val();
            var nim = $('#nim').val();
            var tahun = $('#tahun').val();
            var semester = $('#semester').val();
            var tablePenawaran;
            var tableBooking;

            function initPenawaran() {
                tablePenawaran = $("#tbprakrs").DataTable({
                    destroy: true,
                    pageLength: 50,
                    processing: true,
                    lengthChange: false,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}mahasiswa/pra-krs/penawaran",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: function(d) {
                            d.nim = nim;
                            d.tahun = tahun;
                            d.semester = semester;
                            d.kode_prodi = kode_prodi;
                            d.smt_matakuliah = $('#filter_semester').val();
                        },
                        dataSrc: ""
                    },
                    columns: [{
                            data: null,
                            render: function(data, type, row, meta) {
                                if (row.cek_pilih == 1) {
                                    return '<button class="btn btn-xs btn-default" disabled>Terpilih</button>';
                                }
                                return '<button class="btn btn-xs btn-primary book">Booking</button>';
                            }
                        },
                        {
                            data: 'kode_matakuliah'
                        },
                        {
                            data: 'nama_matakuliah'
                        },
                        {
                            data: 'nama_kelas',
                            render: function(data) {
                                return data ? data : '-';
                            }
                        },
                        {
                            data: 'smt_matakuliah'
                        },
                        {
                            data: 'sks_matakuliah'
                        },
                        {
                            data: 'jumlah_minat'
                        }
                    ],
                    order: []
                });

                tablePenawaran.on('click', '.book', function() {
                    var data = tablePenawaran.row($(this).parents('tr')).data();
                    var button = $(this);

                    $.ajax({
                        url: "{{ config('setting.second_url') }}mahasiswa/pra-krs/simpan",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nim: nim,
                            tahun: tahun,
                            semester: semester,
                            kode_prodi: kode_prodi,
                            id_tawar: data.id_tawar
                        },
                        dataType: "json",
                        beforeSend: function() {
                            button.prop('disabled', true);
                        },
                        success: function(res) {
                            if (res.error) {
                                showToastr('error', 'Error!', res.error);
                                button.prop('disabled', false).text('Booking');
                            } else {
                                showToastr('success', 'Success!', 'Booking berhasil disimpan.');
                                reloadTables();
                            }
                        },
                        error: function() {
                            showToastr('error', 'Error!', 'Terjadi kesalahan server');
                            button.prop('disabled', false).text('Booking');
                        }
                    });
                });
            }

            function initBooking() {
                tableBooking = $("#tbprakrslist").DataTable({
                    destroy: true,
                    pageLength: 50,
                    processing: true,
                    lengthChange: false,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}mahasiswa/pra-krs/list",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nim: nim,
                            tahun: tahun,
                            semester: semester
                        },
                        dataSrc: ""
                    },
                    columns: [{
                            data: null,
                            render: function(data, type, row, meta) {
                                return '<button class="btn btn-xs btn-danger hapus">Hapus</button>';
                            }
                        },
                        {
                            data: 'kode_matakuliah'
                        },
                        {
                            data: 'nama_matakuliah'
                        },
                        {
                            data: 'nama_kelas',
                            render: function(data) {
                                return data ? data : '-';
                            }
                        },
                        {
                            data: 'smt_matakuliah'
                        },
                        {
                            data: 'sks_matakuliah'
                        },
                        {
                            data: 'created_at'
                        }
                    ],
                    order: []
                });

                tableBooking.on('click', '.hapus', function() {
                    var data = tableBooking.row($(this).parents('tr')).data();
                    var button = $(this);

                    $.ajax({
                        url: "{{ config('setting.second_url') }}mahasiswa/pra-krs/hapus",
                        method: "GET",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nim: nim,
                            tahun: tahun,
                            semester: semester,
                            id_tawar: data.id_tawar
                        },
                        dataType: "json",
                        beforeSend: function() {
                            button.prop('disabled', true);
                        },
                        success: function(res) {
                            if (res.error) {
                                showToastr('error', 'Error!', res.error);
                                button.prop('disabled', false).text('Hapus');
                            } else {
                                showToastr('success', 'Success!', 'Booking berhasil dihapus.');
                                reloadTables();
                            }
                        },
                        error: function() {
                            showToastr('error', 'Error!', 'Terjadi kesalahan server');
                            button.prop('disabled', false).text('Hapus');
                        }
                    });
                });
            }

            function reloadTables() {
                if (tablePenawaran) {
                    tablePenawaran.ajax.reload(null, false);
                }
                if (tableBooking) {
                    tableBooking.ajax.reload(null, false);
                }
            }

            $('#filter_semester').on('change', function() {
                if (tablePenawaran) {
                    tablePenawaran.ajax.reload();
                }
            });

            initPenawaran();
            initBooking();
        });
    </script>
@stop
