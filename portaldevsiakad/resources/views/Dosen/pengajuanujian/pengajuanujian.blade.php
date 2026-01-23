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
                    <h3 class="page-title">Pengajuan Ujian (UTS/UAS)</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">{{ $parent_breadcrumb }}</li>
                                {{-- <li class="breadcrumb-item active" aria-current="page">{{ $child_breadcrumb }}</li> --}}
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
                    <h6 class="box-subtitle">Melihat Mata Kuliah Diampu</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Penawaran mata kuliah yang ditampilkan di Semester
                                {{ $session_nama_tahunakademik }}</p>
                        </div> <!-- end box-body-->

                    </div>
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
                        <table id="tbmakulpenawaran" class="table table-hover table-sm" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Aksi</th>
                                    <th>Ket Ujian</th>
                                    <th>Matakuliah</th>
                                    <th>Hari</th>
                                    <th>Kelas</th>
                                    <th>Ruang Kelas</th>
                                    <th>Waktu</th>
                                    <th>Smt</th>
                                    <th>Prodi</th>
                                    <th>Kapasitas</th>
                                    <th>Peserta</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>

                </div>
                <!-- /.box-body -->
            </div>

            {{-- modal yudisium --}}
            <div class="modal fade" id="modal_uts">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Pengajuan <b>UTS</b></h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_pengajuan_uts" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="eid4" id="eid4"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <select class="form-control" name="keterangan" id="keterangan">
                                        <option value="UTS Offline">Offline</option>
                                        <option value="UTS Online">Online</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline" id="btsubmituts"><i
                                        class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            {{-- modal UAS --}}
            <div class="modal fade" id="modal_uas">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Pengajuan <b>UAS</b></h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_pengajuan_uas" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="text" name="id_tawar_uas" id="id_tawar_uas"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <select class="form-control" name="keterangan_uas" id="keterangan_uas">
                                        <option value="UAS Offline">Offline</option>
                                        <option value="UAS Online">Online</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmituas"><i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            <!-- Modal Upload Soal -->
            <!-- Modal Upload Soal -->
            <div class="modal fade" id="modal_upload_soal" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <form id="form_upload_soal" method="POST">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Upload Soal <b id="jenis_ujian_label"></b></h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <strong>Matakuliah:</strong>
                                    <span id="info_matakuliah">-</span>
                                </div>
                                <input type="hidden" name="id_tawar" id="id_tawar_upload">
                                <input type="hidden" name="ujian" id="ujian_upload">

                                <div class="form-group">
                                    <label>Upload Soal (PDF/DOC/DOCX - max 2MB)</label>
                                    <input type="file" name="soal_ujian" class="form-control"
                                        accept=".pdf,.doc,.docx" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="btnSubmitSoal">Upload</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </section>
        <!-- /.content -->
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        function openUploadModal(jenis, id_tawar, nama_matakuliah, sks_matakuliah, nama_kelas, smt_matakuliah,
            nama_program_studi) {
            $('#modal_upload_soal').modal('show');
            $('#id_tawar_upload').val(id_tawar);
            $('#ujian_upload').val(jenis);
            $('#jenis_ujian_label').text(jenis);

            // Format tampilan info matakuliah
            let info =
                ` ${nama_matakuliah} | ${sks_matakuliah} SKS | Kelas ${nama_kelas} | SMT (${smt_matakuliah}) | Prodi = ${nama_program_studi}`;
            $('#info_matakuliah').html(info);
        }

        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";


            var kode_prodi = $('#kode_prodi').val();
            var tahun = $('#tahun').val();
            var semester = $('#semester').val();
            var tipe = $('#tipe').val();
            var kode_dosen = $('#kode_dosen').val();

            var table = $("#tbmakulpenawaran").DataTable({
                destroy: true,
                dom: 'Blfrtip',
                buttons: [
                    'copy', 'csv', 'excel'
                ],
                // responsive: true,
                // autoWidth: false,
                pageLength: 10,
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                processing: true,
                lengthChange: true,
                // searching: false,
                // serverSide: true,
                // stateSave: true,
                // scrollX: true,
                orderable: false,
                // order: [[ 1, 'asc' ]],
                // fixedColumns: {
                //   leftColumns: 2
                // },
                ajax: {
                    type: "GET",
                    url: "{{ config('setting.second_url') }}akademik/pengajuanujian",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        tahun: tahun,
                        semester: semester,
                        kode_prodi: kode_prodi,
                        tipe: tipe,
                        kode_dosen: kode_dosen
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
                        data: 'id_tawar',
                        render: function(data, type, full, row) {
                            let btn = 'Pengajuan Tutup';

                            // if (!full.id_ujian_uts && !full.id_ujian_uas) {
                            //     btn = `
                        //         <a href="javascript:void(0)" class="btn btn-xs btn-warning" id="bt_pengajuan_uts">
                        //             <i class="ti-marker-alt"></i> Pengajuan UTS
                        //         </a>
                        //         <a href="javascript:void(0)" class="btn btn-xs btn-info" id="bt_pengajuan_uas">
                        //             <i class="ti-marker-alt"></i> Pengajuan UAS
                        //         </a>`;
                            // } else if (full.id_ujian_uts && !full.id_ujian_uas) {
                            //     btn = `
                        //         <a href="javascript:void(0)" class="btn btn-xs btn-danger del" data-id="${full.id_ujian_uts}">
                        //             <i class="ti-marker-alt"></i> Batalkan UTS
                        //         </a>
                        //         <a href="javascript:void(0)" class="btn btn-xs btn-info" id="bt_pengajuan_uas">
                        //             <i class="ti-marker-alt"></i> Pengajuan UAS
                        //         </a>`;
                            // } else if (!full.id_ujian_uts && full.id_ujian_uas) {
                            //     btn = `
                        //         <a href="javascript:void(0)" class="btn btn-xs btn-warning" id="bt_pengajuan_uts">
                        //             <i class="ti-marker-alt"></i> Pengajuan UTS
                        //         </a>
                        //         <a href="javascript:void(0)" class="btn btn-xs btn-danger del" data-id="${full.id_ujian_uas}">
                        //             <i class="ti-marker-alt"></i> Batalkan UAS
                        //         </a>`;
                            // } else {
                            //     btn = `
                        //         <a href="javascript:void(0)" class="btn btn-xs btn-danger del" data-id="${full.id_ujian_uts}">
                        //             <i class="ti-marker-alt"></i> Batalkan UTS
                        //         </a>
                        //         <a href="javascript:void(0)" class="btn btn-xs btn-danger del" data-id="${full.id_ujian_uas}">
                        //             <i class="ti-marker-alt"></i> Batalkan UAS
                        //         </a>`;
                            // }

                            return btn;
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            let html = '';

                            // const isUTSUploaded = row.file_soal_uts !== null && row
                            //     .file_soal_uts !== '';
                            // const isUASUploaded = row.file_soal_uas !== null && row
                            //     .file_soal_uas !== '';

                            // // Jika kedua soal sudah di-upload
                            // if (isUTSUploaded && isUASUploaded) {
                            //     html +=
                            //         `<span class="badge bg-success">UTS & UAS <i class="glyphicon glyphicon-check"></i></span>`;
                            // }
                            // // Jika hanya UTS yang sudah upload
                            // else if (isUTSUploaded) {
                            //     html +=
                            //         `<span class="badge bg-primary mb-1">UTS <i class="glyphicon glyphicon-check"></i></span><br>`;

                            //     if (row.uas_status === 'Offline') {
                            //         html +=
                            //             `<button class="btn btn-sm btn-info" onclick="openUploadModal('UAS', ${row.id_tawar}, '${row.nama_matakuliah}', ${row.sks_matakuliah}, '${row.nama_kelas}', ${row.smt_matakuliah}, '${row.nama_program_studi}')"><i class="glyphicon glyphicon-open"></i> UAS</button>`;
                            //     } else if (row.uas_status === 'Online') {
                            //         html += `<span class="badge bg-success">UAS Online</span>`;
                            //     }
                            // }
                            // // Jika hanya UAS yang sudah upload
                            // else if (isUASUploaded) {
                            //     html +=
                            //         `<span class="badge bg-info mb-1">UAS <i class="glyphicon glyphicon-check"></i></span><br>`;

                            //     if (row.uts_status === 'Offline') {
                            //         html +=
                            //             `<button class="btn btn-sm btn-primary mb-1" onclick="openUploadModal('UTS', ${row.id_tawar}, '${row.nama_matakuliah}', ${row.sks_matakuliah}, '${row.nama_kelas}', ${row.smt_matakuliah}, '${row.nama_program_studi}')"><i class="glyphicon glyphicon-open"></i> UTS</button><br>`;
                            //     } else if (row.uts_status === 'Online') {
                            //         html +=
                            //             `<span class="badge bg-success mb-1">UTS Online</span><br>`;
                            //     }
                            // }
                            // // Jika belum ada yang di-upload
                            // else {
                            //     if (row.uts_status === 'Offline') {
                            //         html +=
                            //             `<button class="btn btn-sm btn-primary mb-1" onclick="openUploadModal('UTS', ${row.id_tawar}, '${row.nama_matakuliah}', ${row.sks_matakuliah}, '${row.nama_kelas}', ${row.smt_matakuliah}, '${row.nama_program_studi}')"><i class="glyphicon glyphicon-open"></i> UTS</button><br>`;
                            //     } else if (row.uts_status === 'Online') {
                            //         html +=
                            //             `<span class="badge bg-success mb-1">UTS Online</span><br>`;
                            //     }

                            //     if (row.uas_status === 'Offline') {
                            //         html +=
                            //             `<button class="btn btn-sm btn-info" onclick="openUploadModal('UAS', ${row.id_tawar}, '${row.nama_matakuliah}', ${row.sks_matakuliah}, '${row.nama_kelas}', ${row.smt_matakuliah}, '${row.nama_program_studi}')"><i class="glyphicon glyphicon-open"></i> UAS</button>`;
                            //     } else if (row.uas_status === 'Online') {
                            //         html += `<span class="badge bg-success">UAS Online</span>`;
                            //     }
                            // }

                            return html || '-';
                        }
                    },
                    {
                        data: 'nama_matakuliah'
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
                        data: 'nama_program_studi'
                    },
                    {
                        data: 'kapasitas_ruang',
                        className: 'text-center'
                    },
                    {
                        data: 'jumlah_peserta',
                        className: 'text-center'
                    },

                ],
                order: []
            });


            // AJAX submit
            // $('#form_upload_soal').on('submit', function(e) {
            //     e.preventDefault();
            //     let formData = new FormData(this);
            //     formData.append('session_nama', "{{ session('nama') }}");

            //     $.ajax({
            //         url: "{{ config('setting.second_url') }}akademik/upload-soal-ujian",
            //         method: "POST",
            //         // headers: {
            //         //     "Authorization": 'Bearer ' + token,
            //         //     "username": userlogin
            //         // },
            //         data: formData,
            //         contentType: false,
            //         processData: false,
            //         beforeSend: function() {
            //             $('#btnSubmitSoal').prop('disabled', true);
            //         },
            //         success: function(res) {
            //             if (res.error) {
            //                 showToastr('error', 'Upload Gagal!', res.error);
            //             } else {
            //                 $('#modal_upload_soal').modal('hide');
            //                 showToastr('success', 'Upload Berhasil!', res.success);
            //                 $('#form_upload_soal')[0].reset();
            //                 table.ajax.reload();
            //             }
            //             $('#btnSubmitSoal').prop('disabled', false);
            //         },
            //         error: function() {
            //             showToastr('error', 'Upload Gagal!',
            //                 'Terjadi kesalahan saat mengirim data.');
            //             $('#btnSubmitSoal').prop('disabled', false);
            //         }
            //     });
            // });

            $('#form_upload_soal').on('submit', function(e) {
                e.preventDefault();
                let fileData = new FormData(this);

                // Step 1: Upload file ke server lokal
                $.ajax({
                    url: "{{ url('/dosen/upload-local-soal') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: fileData,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#btnSubmitSoal').prop('disabled', true);
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            // Step 2: Kirim data ke API
                            const payload = {
                                id_tawar: $('#id_tawar_upload').val(),
                                nama_file: res.filename,
                                tipe_ujian: $('#ujian_upload').val(),
                                lokasi_file: res.url,
                                uploaded_by: "{{ session('nama') }}"
                            };

                            $.ajax({
                                url: "{{ config('setting.second_url') }}akademik/upload-soal-ujian",
                                method: "POST",
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id_tawar: $('#id_tawar_upload').val(),
                                    nama_file: res
                                        .filename, // dari hasil upload lokal sebelumnya
                                    tipe_ujian: $('#ujian_upload').val(),
                                    lokasi_file: res.url, // URL file di public/uploads
                                    uploaded_by: "{{ session('nama') }}"
                                },
                                dataType: "json",
                                success: function(result) {
                                    $('#modal_upload_soal').modal('hide');
                                    showToastr('success', 'Upload Berhasil!',
                                        'Soal ujian berhasil disimpan.');
                                    $('#form_upload_soal')[0].reset();
                                    $('#tbmakulpenawaran').DataTable().ajax
                                        .reload();
                                    $('#btnSubmitSoal').prop('disabled', false);
                                },
                                error: function(err) {
                                    showToastr('error', 'Gagal Simpan Metadata!',
                                        'Gagal mengirim data ke API.');
                                    $('#btnSubmitSoal').prop('disabled', false);
                                }
                            });
                        }
                    },
                    error: function() {
                        showToastr('error', 'Gagal Upload!',
                            'Gagal mengunggah file ke server lokal.');
                        $('#btnSubmitSoal').prop('disabled', false);
                    }
                });
            });


            // show data edit
            table.on('click', '#bt_pengajuan_uts', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                $('#modal_uts').modal('show');
                $('#eid4').val(data['id_penawaran']);
                $("#" + data.trash).prop("checked", true)
            });
            // show data edit
            table.on('click', '#bt_pengajuan_uas', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                $('#modal_uas').modal('show');
                $('#id_tawar_uas').val(data['id_penawaran']);
                $("#" + data.trash).prop("checked", true)
            });
            // edit
            $('#form_pengajuan_uts').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                // Tambahkan session_nama
                form_data += '&session_nama=' + "{{ session('nama') }}";
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/edit-pengajuan_uts",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: form_data,
                    dataType: "json",
                    beforeSend: function() {
                        $("#btsubmituts").prop('disabled', true);
                    },
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                            table.ajax.reload();
                            $("#btsubmituts").prop('disabled', false);
                        } else if (data.success) {
                            $('#modal_uts').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_pengajuan_uts')[0].reset();
                            $("#btsubmituts").prop('disabled', false);
                        }
                    }
                })
            });
            // edit
            $('#form_pengajuan_uas').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                // Tambahkan session_nama
                form_data += '&session_nama=' + "{{ session('nama') }}";
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/edit-pengajuan_uas",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: form_data,
                    dataType: "json",
                    beforeSend: function() {
                        $("#btsubmituas").prop('disabled', true);
                    },
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                            table.ajax.reload();
                            $("#btsubmituas").prop('disabled', false);
                        } else if (data.success) {
                            $('#modal_uas').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_pengajuan_uas')[0].reset();
                            $("#btsubmituas").prop('disabled', false);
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
                            url: "{{ config('setting.second_url') }}akademik/hapus-pengajuan_uts",
                            type: 'GET',
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                id_ujian: id
                            },
                            dataType: 'json',
                            success: function(data) {
                                if (data.gagal) {
                                    showToastr('error', 'Error!', data.gagal);
                                } else if (data.berhasil) {
                                    showToastr('success', 'Success!', data.berhasil);
                                    table.ajax.reload();
                                }
                            }
                        })
                    } else {
                        swal("Cancelled", "Data kamu aman! :)", "error");
                    }
                });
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
                            url: "{{ config('setting.second_url') }}akademik/hapus-pengajuan_uas",
                            type: 'GET',
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                id_ujian: id
                            },
                            dataType: 'json',
                            success: function(data) {
                                if (data.gagal) {
                                    showToastr('error', 'Error!', data.gagal);
                                } else if (data.berhasil) {
                                    showToastr('success', 'Success!', data.berhasil);
                                    table.ajax.reload();
                                }
                            }
                        })
                    } else {
                        swal("Cancelled", "Data kamu aman! :)", "error");
                    }
                });
            });

        });
    </script>
@stop
