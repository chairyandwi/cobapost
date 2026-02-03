@extends('layout')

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
        <!-- Main content -->
        <section class="content">
            <div class="box cekpembayaran">
                <div class="box-header with-border">
                    <h3 class="box-title">Kuesioner (Dosen)</h3>
                    {{-- <h6 class="box-subtitle">Melihat Data Kuesioner (Dosen) berdasarkan per semester</h6> --}}
                </div>
                <div class="box-header no-border">
                    <div class="row no-print">
                        <div class="col-sm-6">
                            <div class="form-group mb-2">
                                <select class="form-control" style="width: 100%;" name="filtertahun"
                                    id="filtertahun"></select>
                            </div>
                            <button type="button" id="filter" class="btn btn-sm btn-primary mb-2">Tampil</button>
                        </div>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <input class="form-control" type="text" name="kode_prodi" id="kode_prodi"
                        value="{{ $session_kode_prodi }}">
                    <input class="form-control" type="text" name="nim" id="nim" value="{{ $session_nim }}">
                    <!-- <input class="form-control" type="text" name="tahun" id="tahun" value="{{ $session_tahun }}"> -->
                    <input class="form-control" type="text" name="semester" id="semester"
                        value="{{ $session_semester }}">
                    <center>
                        <h3 id="judulsemester"></h3>
                    </center>
                    <div class="table-responsive">
                        <table id="tbkuesionerdosen" class="table table-hover table-sm text-nowrap" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th>Kode</th>
                                    <th>Matakuliah</th>
                                    <th>SKS</th>
                                    <th>Dosen</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th> <span></span></th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>


                    <div class="col-12 no-print mb-0 row">
                        <div class="col-3">

                        </div>
                        <div class="col-4">
                            <h5 class="float-right">Kuesioner wajib diisi oleh mahasiswa</h5>
                        </div>
                    </div>

                </div>
                <!-- /.box-body -->
            </div>
            <!-- <iframe id="printff" name="printff" style="display: none;"></iframe> -->

            {{-- modal edit --}}

            <div class="modal fade" id="modal_edit_kuesioner">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Edit Kerja Praktek</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit_kuesioner" method="POST">
                            <div class="modal-body">
                                <input class="form-control" type="text" name="id_krs" id="id_krs"
                                    placeholder="Judul Kerja Praktek">
                                <!-- <div class="form-group">
                                        <label>Kerja Praktek</label>
                                        <input class="form-control" type="text" name="ejudul_kp"
                                            id="ejudul_kp" placeholder="Judul Kerja Praktek">
                                        <input class="form-control" type="text" name="id" id="id"
                                            placeholder="ID Kurikulum">
                                        <input class="form-control" type="text" name="enim" id="enim"
                                            placeholder="ID Kurikulum">
                                        <input class="form-control" type="text" name="eberkas_kp" id="eberkas_kp"
                                            placeholder="ID Kurikulum">
                                    </div>
                                    <div class="form-group">
                                        <label>Pembimbing 1</label>
                                        <select class="form-control" name="epembimbing1" id="epembimbing1">
                                            <option value="">Pilih</option>
                                            <option value=""></option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Pembimbing 2</label>
                                        <select class="form-control" name="epembimbing2" id="epembimbing2">
                                            <option value="">Pilih</option>
                                            <option value=""></option>
                                        </select>
                                    </div> -->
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
        </section>
        <!-- /.content -->
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";

            // var kode_prodi = $('#kode_prodi').val();
            var nim = $('#nim').val();
            // var tahun = $('#tahun').val();
            // var semester = $('#semester').val();
            // var token = $('#token').val();

            var table = $("#tbkuesionerdosen").DataTable({
                destroy: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel'
                ],
                // responsive: true,
                // autoWidth: false,
                pageLength: 10,
                processing: true,
                lengthChange: true,
                info: false,
                paging: false,
                // searching: false,
                // serverSide: true,
                // stateSave: true,
                // scrollX: true,
                // orderable: false,
                ajax: {
                    type: "GET",
                    url: "{{ config('setting.second_url') }}mahasiswa/datakuesionerdosen",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        nim: nim
                    },
                    beforeSend: function() {
                        $('#tbkuesionerdosen tbody').html(
                            '<tr><td colspan="6" class="text-center">Loading...</td></tr>');
                    },
                    success: function(response) {
                        console.log("Response dari API:", response);
                    },
                    dataSrc: function(json) {
                        if (!json || json.length === 0) {
                            console.warn("Data kosong atau tidak ditemukan");
                            return [];
                        }
                        return json;
                    },
                },
                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'kode_matakuliah',
                    },
                    {
                        data: 'nama_matakuliah',
                    },
                    {
                        data: 'sks',
                        className: "text-center",
                    },
                    {
                        data: 'dosen1',
                        className: "text-center",
                    },
                    {
                        data: 'nilai_kuesioner',
                        className: 'text-center',
                        render: function(data, type, full, meta) {
                            if (data == null) {
                                return '<a href="javascript:void(0)" class="btn btn-xs btn-warning" id="bt_edit_kuesioner" data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-plus"></i>' +
                                    'Nilai Kuesioner</a>'
                            } else {
                                return '<button class="btn btn-xs btn-muted" data-toggle="tooltip"  data-original-title="Edit" title="Acc KRS"><i class="fa fa-check-circle"></i></button>'
                            }
                        }
                    }
                ],
                order: []
            });
            table.on('click', '#bt_edit_kuesioner', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                console.log("Data untuk edit:", data); // Debugging

                if (!data || !data['id_krs']) {
                    alert("Data tidak ditemukan!");
                    return;
                }

                $('#modal_edit_kuesioner').modal('show');
                $('#id_krs').val(data['id_krs']);
            });


            // edit
            $('#form_edit_kuesioner').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/edit-kurikulum",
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
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                            table.ajax.reload();
                            $("#btsubmit").prop('disabled', false);
                        } else if (data.success) {
                            $('#modal_edit_kuesioner').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_edit_kuesioner')[0].reset();
                            $("#btsubmit").prop('disabled', false);
                        }
                    }
                })
            });


            $('#filter').click(function() {
                var th = $('#filtertahun').val();
                if (!th) {
                    alert("Pilih Tahun Akademik terlebih dahulu!");
                    return;
                }
                var myarr = th.split(",");
                var myvar = myarr[0];
                var tahun = myarr[1];
                var smt = myarr[2];
                var smstr = smt == "1" ? "Ganjil" : "Genap";
                var tahunak = tahun + "/" + (parseInt(tahun) + 1);

                $('#judulsemester').html("Semester " + smstr + " " + tahunak);

                console.log("Filter - ID:", myvar, "Tahun:", tahun, "Semester:", smt);

                table_khs(myvar);
            });


            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}mahasiswa/select-khs2",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih Tahun Akademik-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].id_heregistrasi + ',' + result[i].tahun +
                            ',' + result[i].semester + '"> ' + result[i]
                            .tahun_ajaran + '</option>';
                        // console.log(result[i].id_heregistrasi);
                    }
                    $('#filtertahun').html(s);
                }
            })



        });
    </script>
@stop
