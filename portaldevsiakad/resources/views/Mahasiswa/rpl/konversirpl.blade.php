
@extends('layout')

@section('css')
    <style>
        th, td {
            white-space: nowrap;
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
                                <li class="breadcrumb-item active" aria-current="page">Konversi RPL</li>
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
                    <h3 class="box-title">Daftar Konversi RPL {{ $session_nama_tahunakademik }}</h3>
                </div>
                <div class="box-body">
                    <div class="box box-solid bg-info">
                        <div class="box-header">
                            <p class="mb-0">
                                No Pendaftaran: <b><span id="no_pendaftaran_text">-</span></b>
                            </p>
                            <p class="mb-0">
                                Total SKS Diakui: <b><span id="total_sks_diakui">0</span></b>
                            </p>
                        </div>
                    </div>

                    <input class="form-control" type="hidden" name="nim" id="nim" value="{{ $session_nim }}">
                    <input class="form-control" type="hidden" name="no_pendaftaran" id="no_pendaftaran" value="">

                    <div class="row">
                        <div class="col-12 table-responsive">
                            <table id="tblrpl" class="table table-hover table-sm text-nowrap" width="100%">
                                <thead class="bg-primary">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode MK Asal</th>
                                        <th>Mata Kuliah Asal</th>
                                        <th>SKS Asal</th>
                                        <th>Nilai Asal</th>
                                        <th>Kode MK Diakui</th>
                                        <th>Mata Kuliah Diakui</th>
                                        <th>SKS Diakui</th>
                                        <th>Nilai Diakui</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- /.box-body -->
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
            var nim = $('#nim').val();

            function initTable(noPendaftaran) {
                $('#tblrpl').DataTable({
                    destroy: true,
                    dom: 'Bfrtip',
                    buttons: ['copy', 'csv', 'excel'],
                    pageLength: 10,
                    processing: true,
                    lengthChange: true,
                    info: false,
                    paging: false,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}mahasiswa/list-RPL",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            no_pendaftaran: noPendaftaran
                        },
                        dataSrc: function(json) {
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
                            render: function(data) {
                                return data.id_matakuliah_konv || data.kode_matakuliah_konv || data.kode_matakuliah || '-';
                            }
                        },
                        {
                            data: 'nama_matakuliah_konv',
                            defaultContent: '-'
                        },
                        {
                            data: 'sks_konv',
                            className: "text-center",
                            defaultContent: 0
                        },
                        {
                            data: 'nilai_konv',
                            className: "text-center",
                            defaultContent: '-'
                        },
                        {
                            data: 'kode_matakuliah',
                            defaultContent: '-'
                        },
                        {
                            data: 'nama_matakuliah',
                            defaultContent: '-'
                        },
                        {
                            data: 'sks_matakuliah',
                            className: "text-center",
                            defaultContent: 0
                        },
                        {
                            data: null,
                            className: "text-center",
                            render: function(data) {
                                return data.nilai1 || data.nilai || '-';
                            }
                        }
                    ],
                    footerCallback: function(row, data, start, end, display) {
                        var api = this.api();
                        var intVal = function(i) {
                            return typeof i === 'string' ?
                                i.replace(/[^0-9.-]/g, '') * 1 :
                                typeof i === 'number' ? i : 0;
                        };
                        var totalSks = api
                            .column(7)
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);
                        $('#total_sks_diakui').html(totalSks + ' sks');
                    }
                });
            }

            $.ajax({
                type: 'POST',
                dataType: "json",
                url: "{{ config('setting.second_url') }}mahasiswa/profil-personal",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                },
                success: function(result) {
                    var noPendaftaran = result && result.no_pendaftaran ? result.no_pendaftaran : '';
                    if (!noPendaftaran) {
                        $('#no_pendaftaran_text').html('-');
                        $('.box-body').prepend('<div class="alert alert-warning">No pendaftaran tidak ditemukan. Hubungi admin untuk melengkapi data.</div>');
                        return;
                    }
                    $('#no_pendaftaran').val(noPendaftaran);
                    $('#no_pendaftaran_text').html(noPendaftaran);
                    initTable(noPendaftaran);
                }
            });
        });
    </script>
@endsection
