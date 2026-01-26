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
                    <h3 class="page-title">Form Input Nilai</h3>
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
            <form id="form_save_nilaikhs" method="POST">
                <div class="box">
                    <div class="box-header with-border">
                        <h6 class="box-subtitle">{{ $child_breadcrumb }}</h6>
                    </div>

                    <div class="box-body">
                        <div class="table-responsive">
                            <input class="form-control" type="hidden" name="tahun" id="tahun"
                                value="{{ $session_tahun }}">
                            <input class="form-control" type="hidden" name="semester" id="semester"
                                value="{{ $session_semester }}">
                            <input class="form-control" type="hidden" name="kode_prodi" id="kode_prodi"
                                value="{{ $session_kode_program_studi }}">
                            <input class="form-control" type="hidden" name="tipe" id="tipe"
                                value="{{ $session_tipe }}">
                            <input class="form-control" type="hidden" name="kode_dosen" id="kode_dosen"
                                value="{{ $session_kode_dosen }}">
                            <input class="form-control" type="hidden" name="id_kelas" id="id_kelas"
                                value="{{ $id_kelas }}">
                            <table id="tbmhs_inputnilai" class="table table-hover table-sm" width="100%">
                                <thead class="bg-primary">
                                    <tr>
                                        <th>Nilai Tugas</th>
                                        <th>NIM</th>
                                        <th>Nama</th>
                                        <th>Mata Kuliah</th>
                                        <th>SKS</th>
                                        <th>Semester</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <a href="javascript: history.back()" type="button" class="btn btn-rounded btn-warning mr-1"
                            data-dismiss="modal">
                            <i class="ti-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-rounded btn-primary" id="btsavenilaikhs">
                            <i class="ti-save-alt"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";

            var id_kelas = $('#id_kelas').val();

            var table = $("#tbmhs_inputnilai").DataTable({
                destroy: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel'
                ],
                autoWidth: false,
                pageLength: -1,
                processing: true,
                ajax: {
                    type: "GET",
                    url: "{{ config('setting.second_url') }}akademik/data-mhs-inputnilai",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_kelas: id_kelas
                    },
                    dataSrc: function(json) {
                        return json;
                    }
                },
                columns: [{
                        name: 'nilai_tugas',
                        width: '100px',
                        className: 'text-center',
                        render: function(data, type, full, meta) {
                            var nilai = (full.nilai_tugas != null ? full.nilai_tugas : '');
                            return '<input type="text" class="form-control p-1 nilai_tugas" name="nilai_tugas[]" value="' +
                                nilai +
                                '" required><input type="hidden" name="tahun_kurikulum[]" value="' +
                                full.tahun_kurikulum +
                                '"><input type="hidden" name="id_detail_krs[]" value="' + full
                                .id_detail_krs +
                                '"><input type="hidden" name="id_matakuliah[]" value="' + full
                                .id_matakuliah + '"><input type="hidden" name="nim[]" value="' +
                                full.nim + '">';
                        }
                    },
                    {
                        data: 'nim'
                    },
                    {
                        data: 'nama_mahasiswa'
                    },
                    {
                        data: 'nama_matakuliah'
                    },
                    {
                        data: 'sks_matakuliah',
                        className: 'text-center'
                    },
                    {
                        data: 'smt_matakuliah',
                        className: 'text-center'
                    },
                ],
                order: []
            });

            $('#form_save_nilaikhs').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/simpan-nilai-tugas",
                    method: "POST",
                    data: form_data,
                    dataType: "json",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    beforeSend: function() {
                        $("#btsavenilaikhs").prop('disabled', true);
                    },
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                            table.ajax.reload();
                            $("#btsavenilaikhs").prop('disabled', false);
                        } else if (data.success) {
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $("#btsavenilaikhs").prop('disabled', false);
                        }
                    }
                })
            });
        });
    </script>
@endsection
