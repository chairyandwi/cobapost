@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Data hasil kuesioner (Universitas)</h3>
                </div>

            </div>
        </div>
        <!-- Main content -->
        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h6 class="box-subtitle">Melihat Data hasil kuesioner (Universitas)</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Data hasil kuesioner (Universitas) baru ditampilkan per tahun.</p>
                        </div> <!-- end box-body-->
                    </div>
                    <div class="box-header no-border">
                        <div class="row">
                            <div class="col-sm-2">
                                <label for="tahundosen">&emsp;&emsp;&emsp;Tahun Angkatan:</label>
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
                        <table id="tbkuesioneruniv" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Program Studi</th>
                                    <th>Nim</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Aksi <br>Info</th>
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

            <div class="modal fade" id="modal_list">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">List Hasil Kuesioner Universitas</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <input type="text" class="form-control" name="enim" id="enim">
                            <div class="table-responsive">
                                <table id="tblistkuesioner" class="table table-hover table-sm" width="100%">
                                    <thead>
                                        <tr>
                                            <th>No <br>Pertanyaan</th>
                                            <th>Pertanyaan</th>
                                            <th>1</th>
                                            <th>2</th>
                                            <th>3</th>
                                            <th>4</th>
                                            <th>5</th>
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
                        </div>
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
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";

        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            tahunangkatan();
            programstudi();

            function ubahformattgl(inputDate, format) {
                //parse the input date
                const date = new Date(inputDate);

                //extract the parts of the date
                const day = date.getDate();
                const month = date.getMonth() + 1;
                const year = date.getFullYear();

                //replace the month
                format = format.replace("MM", month.toString().padStart(2, "0"));

                //replace the year
                if (format.indexOf("yyyy") > -1) {
                    format = format.replace("yyyy", year.toString());
                } else if (format.indexOf("yy") > -1) {
                    format = format.replace("yy", year.toString().substr(2, 2));
                }

                //replace the day
                format = format.replace("dd", day.toString().padStart(2, "0"));

                return format;
            }

            function tahunangkatan() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampiltahunmhs",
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
                        tbnilai(thnn);
                    }
                })
            }

            $('#tahunangkatan').on('change', function(event) {
                var thnn = $('#tahunangkatan').val();
                tbnilai(thnn);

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



            var id_kuesioner = $('#id_kuesioner').val();

            function tbnilai(thn, nama_program_studi) {
                var table = $("#tbkuesioneruniv").DataTable({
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
                        url: "{{ config('setting.second_url') }}akademik/datakuesioneruniv",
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
                            data: 'nama_program_studi'
                        },
                        {
                            data: 'nim'
                        },
                        {
                            data: 'nama_mahasiswa'
                        },
                        {
                            data: null,
                            className: 'text-center',
                            render: function(data, type, full, meta) {
                                return '<a href="{{ route('listkuesionerunivakademik') }}?nim=' +
                                    full.nim +
                                    '" class="text-primary mr-10" id="bt_edit2" data-toggle="tooltip" title="Lihat List" data-original-title="Edit"><i class="fa fa-info"></i> List</a>';
                            }
                        },
                        {
                            data: null,
                            className: 'text-center',
                            render: function(data, type, full, meta) {
                                return '<a href="javascript:void(0)" class="text-danger del" data-id="' +
                                    full.id_kuesioner +
                                    '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                            }
                        },

                    ],
                    order: []
                });
                table.on('click', '#bt_modal_list', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    var nim = data['nim'];
                    $('#enim').val(data['nim']);
                    tabellistkuesioner(nim);
                    $('#modal_list').modal('show');
                    $("#" + data.trash).prop("checked", true)

                });
                // var tdetail;
                tabellistkuesioner = function tabellistkuesioner(nim) {
                    $('#tblistkuesioner').DataTable({
                        bInfo: false,
                        bPaginate: false,
                        bLengthChange: false,
                        bFilter: false,
                        destroy: true,
                        order: false,
                        ajax: {
                            type: "GET",
                            url: "{{ config('setting.second_url') }}akademik/list-kuesioner-univ",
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
                                data: "pertanyaan_univ",
                                orderable: false
                            },
                            {
                                data: null,
                                render: function(data, type, full, meta) {
                                    if (full.nilai = '1') {
                                        return '<i class="fa fa-check"></i>';
                                    } else if (full.nilai = '2') {
                                        return ' ';
                                    } else if (full.nilai = '3') {
                                        return ' ';
                                    } else if (full.nilai = '4') {
                                        return ' ';
                                    } else if (full.nilai = '5') {
                                        return ' ';
                                    } else {
                                        return ' ';
                                    }
                                }
                            },
                            {
                                data: null,
                                render: function(data, type, full, meta) {
                                    if (full.nilai = '1') {
                                        return ' ';
                                    } else if (full.nilai = '2') {
                                        return '<i class="fa fa-check"></i>';
                                    } else if (full.nilai = '3') {
                                        return ' ';
                                    } else if (full.nilai = '4') {
                                        return ' ';
                                    } else if (full.nilai = '5') {
                                        return ' ';
                                    } else {
                                        return ' ';
                                    }
                                }
                            },
                            {
                                data: null,
                                render: function(data, type, full, meta) {
                                    if (full.nilai = '1') {
                                        return ' ';
                                    } else if (full.nilai = '2') {
                                        return ' ';
                                    } else if (full.nilai = '3') {
                                        return '<i class="fa fa-check"></i>';
                                    } else if (full.nilai = '4') {
                                        return ' ';
                                    } else if (full.nilai = '5') {
                                        return ' ';
                                    } else {
                                        return ' ';
                                    }
                                }
                            },
                            {
                                data: null,
                                render: function(data, type, full, meta) {
                                    if (full.nilai = '1') {
                                        return ' ';
                                    } else if (full.nilai = '2') {
                                        return ' ';
                                    } else if (full.nilai = '3') {
                                        return ' ';
                                    } else if (full.nilai = '4') {
                                        return '<i class="fa fa-check"></i>';
                                    } else if (full.nilai = '5') {
                                        return ' ';
                                    } else {
                                        return ' ';
                                    }
                                }
                            },
                            {
                                data: null,
                                render: function(data, type, full, meta) {
                                    if (full.nilai = '1') {
                                        return ' ';
                                    } else if (full.nilai = '2') {
                                        return ' ';
                                    } else if (full.nilai = '3') {
                                        return ' ';
                                    } else if (full.nilai = '4') {
                                        return ' ';
                                    } else if (full.nilai = '5') {
                                        return '<i class="fa fa-check"></i>';
                                    } else {
                                        return ' ';
                                    }
                                }
                            },
                        ],
                    });
                }

            }

        });
    </script>
@stop
