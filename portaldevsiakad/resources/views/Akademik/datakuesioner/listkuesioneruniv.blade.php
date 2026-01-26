@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">List Kuesioner Universitas</h3>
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

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="table-responsive">
                        <input class="form-control" type="hidden" name="nim_mhs" id="nim_mhs"
                            value="{{ $nim }}">
                        <table id="listkuesioner" class="table table-hover table-sm" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Semester</th>
                                    <th>Info</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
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

            var nim_mhs = $('#nim_mhs').val();

            var table = $("#listkuesioner").DataTable({
                destroy: true,
                dom: 'l<br>Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel'
                ],
                // responsive: true,
                autoWidth: false,
                pageLength: -1,
                processing: true,
                ajax: {
                    type: "GET",
                    url: "{{ config('setting.second_url') }}akademik/list-kuesioner-univ2",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        nim_mhs: $('#nim_mhs').val()
                    },
                    dataSrc: function(json) {
                        console.log("Response API:", json);
                        return json; // langsung return array JSON
                    }

                },
                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'nim_mhs'
                    },
                    {
                        data: 'nama_mahasiswa'
                    },
                    {
                        data: 'smt_mhs2'
                    },
                    {
                        data: 'id_kuesioner',
                        className: 'text-center',
                        render: function(data) {
                            if (data == null) {
                                return '<button class="btn btn-xs btn-danger cancelacc"><i class="fa fa-info"></i> Belum Kuesioner</button>';
                            } else {
                                return '<button class="btn btn-xs btn-success" title="Sudah Kuesioner"><i class="fa fa-check"></i></button>';
                            }
                        }
                    },
                ],
                order: []
            });


        });
    </script>
@stop
