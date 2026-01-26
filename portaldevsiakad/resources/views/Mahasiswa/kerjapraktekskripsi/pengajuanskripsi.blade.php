@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Skripsi</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Skripsi/SKRIPSI</li>
                                <li class="breadcrumb-item active" aria-current="page">Skripsi</li>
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
                    <h6 class="box-subtitle">Melihat Data Pengajuan Skripsi</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Pengajuan Skripsi menjadi acuan penambahan data mata kuliah.</p>
                        </div> <!-- end box-body-->
                        <div class="box-header no-border">
                            <div class="row">
                                <div class="col-sm-12 text-right">
                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                        data-target="#modal_add"><i class="ti-plus"></i> Tambah</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <table id="tblpengajuanskripsi" class="table table-hover table-striped">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Judul Skripsi</th>
                                    <th>Pembimbing 1</th>
                                    <th>Pembimbing 2</th>
                                    <th>TA</th>
                                    <th>Semester</th>
                                    <th>Berkas</th>
                                    <th>Status</th>
                                    <th>Status Pengajuan</th>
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

            {{-- modal add --}}
            <div class="modal fade" id="modal_add">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Input Skripsi</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Judul</label>
                                    <textarea class="textarea" name="judul_skripsi" id="judul_skripsi" placeholder="Tulis Judul Skripsi"
							  style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"></textarea>
                                    <!-- <input class="form-control" type="text" name="judul_skripsi" id="judul_skripsi"
                                        placeholder="Tulis Judul Skripsi" required> -->
                                    <input class="form-control" type="hidden" name="nim" id="nim"
                                        value="{{ $session_nim }}">
                                    <input class="form-control" type="hidden" name="tahun" id="tahun"
                                        value="{{ $session_tahun }}">
                                    <input class="form-control" type="hidden" name="kode_program_studi"
                                        id="kode_program_studi" value="{{ $session_kode_program_studi }}">
                                    <input class="form-control" type="hidden" name="semester" id="semester"
                                        value="{{ $session_semester }}">
                                    <input class="form-control" type="hidden" name="tahun_ajaran" id="tahun_ajaran"
                                        value="{{ $session_nama_tahunakademik }}">
                                </div>
                                <div class="form-group">
                                    <label>Pembimbing 1</label>
                                    <select class="form-control" id="kode_dosen" name="kode_dosen"
                                        style="width: 100%;">
                                        <option>Pilih</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Pembimbing 2</label>
                                    <select class="form-control" id="kode_dosen2" name="kode_dosen2"
                                        style="width: 100%;">
                                        <option>Pilih</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="date" value="<?php echo DATE(NOW()); ?>"
                                        placeholder="Kurikulum">
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmitskripsi"><i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>

            {{-- modal edit --}}

            <div class="modal fade" id="modal_edit">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Edit Skripsi</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <textarea class="textarea" name="ejudul_skripsi" id="ejudul_skripsi" placeholder="Tulis Judul Skripsi"
							  style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"></textarea>
                                    <!-- <input class="form-control" type="text" name="ejudul_skripsi" id="ejudul_skripsi"
                                        placeholder="Judul Skripsi"> -->
                                    <input class="form-control" type="hidden" name="eid" id="eid"
                                        placeholder="ID Kurikulum">
                                    <input class="form-control" type="hidden" name="enim" id="enim"
                                        placeholder="ID Kurikulum">
                                    <input class="form-control" type="hidden" name="eberkas_skripsi"
                                        id="eberkas_skripsi" placeholder="ID Kurikulum">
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
                                </div>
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

            <!-- Modal Upload Soal -->
            <div class="modal fade" id="modal_upload_skripsi" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <form id="form_upload_berkasskripsi" method="POST">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Upload Berkas <b id="jenis_ujian_label"></b></h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <strong>Skripsi:</strong>
                                    <span id="info_judul">-</span>
                                </div>
                                <input type="hidden" name="id" id="id_upload">

                                <div class="form-group">
                                    <label>Upload Berkas (PDF/DOC/DOCX - max 2MB)</label>
                                    <input type="file" name="berkas_skripsi" class="form-control"
                                        accept=".pdf,.doc,.docx" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary"
                                    id="btnSubmitBerkasskripsi">Upload</button>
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
        // var token = "{{ Session::get('token') }}";
        // var userlogin = "{{ Session::get('username') }}";

        function openUploadModal(id, nim, nama_mahasiswa, judul) {
            $('#modal_upload_skripsi').modal('show');
            $('#id_upload').val(id);

            // Format tampilan info matakuliah
            let info =
                ` ${nim} |  ${nama_mahasiswa} <br>Judul Skripsi : ("<b>${judul}</b>")`;
            $('#info_judul').html(info);
        }
        $(document).ready(function() {

        $(function () {
            $('.textarea').wysihtml5();
        });
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            var kode_program_studi = $("#kode_program_studi").val(); // Ambil kode_program_studi dari input hidden
            var nim = $("#nim").val(); // Ambil kode_program_studi dari input hidden



            $('#kode_dosen').select2(); // Aktifkan Select2
            $('#kode_dosen2').select2(); // Aktifkan Select2

                $.ajax({
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    url: "{{ config('setting.second_url') }}mahasiswa/select_pembimbing",
                    success: function(result) {
                        $('#kode_dosen').empty().append(
                            '<option value="">-- Pilih Dosen Pembimbing --</option>');
                        if (result && Array.isArray(result.data)) {
                            $.each(result.data, function(key, pegawai) {
                                $('#kode_dosen').append('<option value="' + pegawai.id + '">' +
                                    pegawai.text + '</option>');
                            });
                        }
                    },
                    error: function() {
                        alert("Terjadi kesalahan saat mengambil data dosen.");
                    }
                });

                $.ajax({
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    url: "{{ config('setting.second_url') }}mahasiswa/select_pembimbing",
                    success: function(result) {
                        $('#kode_dosen2').empty().append(
                            '<option value="">-- Pilih Dosen Pembimbing --</option>');
                        $.each(result.data, function(key, pegawai) {
                            $('#kode_dosen2').append('<option value="' + pegawai.id + '">' +
                                pegawai.text + '</option>');
                        });
                    },
                    error: function() {
                        alert("Terjadi kesalahan saat mengambil data dosen.");
                    }
                });

            var table = $("#tblpengajuanskripsi").DataTable({
                destroy: true,
                dom: 'l<br>Bfrtip',
                buttons: ['copy', 'csv', 'excel'],
                processing: true,
                lengthChange: true,
                ajax: {
                    type: "GET",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    url: "{{ config('setting.second_url') }}mahasiswa/tampilskripsi",
                    data: {
                        nim: nim,
                        // tahun: tahun,
                        // kode_prodi: kode_program_studi,
                        // semester: semester,
                        // id_her: id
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
                        data: 'judul',
                        defaultContent: '-'
                    },
                    {
                        data: 'pembimbing1',
                        defaultContent: '-'
                    },
                    {
                        data: 'pembimbing2',
                        defaultContent: '-'
                    },
                    {
                        data: 'tahun_akademik',
                        defaultContent: '-'
                    },
                    {
                        data: 'semester',
                        defaultContent: '-'
                    },
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            let fileSoal = row.berkas_skripsi;

                            if (!fileSoal) {
                                return `<button class="btn btn-sm btn-info" onclick="openUploadModal(${row.id}, '${row.nim}', '${row.nama_mahasiswa}', '${row.judul}')"><i class="glyphicon glyphicon-open"></i> Upload Berkas</button>`;
                            }

                            // Case 3: Offline + soal belum upload
                            else {
                                const fileURL = `{{ url('berkas_skripsi') }}/${fileSoal}`;
                                return `<a href="${fileURL}" target="_blank" class="btn btn-sm btn-primary" download title="Cek File Skripsi"><i class="glyphicon glyphicon-save"></i> Cek File</a> <a href="javascript:void(0)" class="btn btn-xs btn-danger delberkas" data-id="${row.id_skripsi}">
                                        <i class="glyphicon glyphicon-remove"></i></a>`;
                            }

                            // Default fallback
                            return `<span class="text-muted">-</span>`;
                        }
                    },
                    {
                        data: 'status_skripsi',
                        className: 'text-center',
                        render: function(data, type, full, meta) {
                            if (data == '1') {
                                return '<button class="btn btn-xs btn-info" data-toggle="tooltip"  data-original-title="Edit">Baru</button>'
                            } else if (data == '2') {
                                return '<button class="btn btn-xs btn-warning" data-toggle="tooltip"  data-original-title="Edit">Perpanjang</button>'
                            } else {
                                return '<button class="btn btn-xs btn-muted" data-toggle="tooltip"  data-original-title="Edit" title="Status Tidak Diketahui">Status Tidak Diketahui</button>'
                            }
                        }
                    },
                    {
                        data: 'status_validasi_pembimbing',
                        defaultContent: '-'
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            if (!full) return '-';
                            return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit">' +
                                '<i class="ti-marker-alt"></i></a> | ' +
                                '<a href="javascript:void(0)" class="text-danger del" data-id="' + (
                                    full.id || '') +
                                '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                        }
                    }
                ],
                order: []
            });

            $('#tblpengajuanskripsi tbody').on('click', '.delberkas', function() {
                const id_skripsi = $(this).data('id');

                if (!confirm("Yakin ingin menghapus BERKAS ini?")) return;

                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/hapus-berkas-skripsi",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_skripsi: id_skripsi
                    },
                    success: function(response) {
                        showToastr('success', 'Berhasil!',
                            'Berkas Skripsi telah dibatalkan.');
                        $('#tblpengajuanskripsi').DataTable().ajax.reload(null, false);
                    },
                    error: function() {
                        showToastr('error', 'Gagal!',
                            'Terjadi kesalahan saat membatalkan.');
                    }
                });
            });

            $('#form_upload_berkasskripsi').on('submit', function(e) {
                e.preventDefault();
                let fileData = new FormData(this);

                // Step 1: Upload file ke server lokal
                $.ajax({
                    url: "{{ url('/mahasiswa/upload-local-skripsi') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: fileData,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#btsubmitskripsi').prop('disabled', true);
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            // Step 2: Kirim data ke API
                            const payload = {
                                id: $('#id_upload').val(),
                                nama_file: res.filename,
                                lokasi_file: res.url,
                                uploaded_by: "{{ session('nama') }}"
                            };

                            $.ajax({
                                url: "{{ config('setting.second_url') }}mahasiswa/upload-berkas-skripsi",
                                method: "POST",
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id: $('#id_upload').val(),
                                    nama_file: res
                                        .filename, // dari hasil upload lokal sebelumnya
                                    lokasi_file: res.url, // URL file di public/uploads
                                    uploaded_by: "{{ session('nama') }}"
                                },
                                dataType: "json",
                                success: function(result) {
                                    $('#modal_upload_skripsi').modal('hide');
                                    showToastr('success', 'Upload Berhasil!',
                                        'Berkas Skripsi berhasil disimpan.');
                                    $('#form_upload_berkasskripsi')[0].reset();
                                    $('#tblpengajuanskripsi').DataTable().ajax
                                        .reload();
                                    $('#btnSubmitBerkasskripsi').prop('disabled',
                                        false);
                                },
                                error: function(err) {
                                    showToastr('error', 'Gagal Simpan Metadata!',
                                        'Gagal mengirim data ke API.');
                                    $('#btnSubmitBerkasskripsi').prop('disabled',
                                        false);
                                }
                            });
                        }
                    },
                    error: function() {
                        showToastr('error', 'Gagal Upload!',
                            'Gagal mengunggah file ke server lokal.');
                        $('#btnSubmitBerkasskripsi').prop('disabled', false);
                    }
                });
            });


            //save
            $('#form_add').on('submit', function(event) {
                event.preventDefault();
                var formData = new FormData($('#form_add')[0]);

                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/simpan_skripsi",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $("#btsubmitskripsi").prop('disabled', true);
                    },
                    success: function(data) {
                        if (data.error) {
                            // 🔔 tampilkan error dari backend
                            showToastr('error', 'Error!', data.error);
                            $("#btsubmitskripsi").prop('disabled', false);
                        } else if (data.success) {
                            $('#modal_add').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_add')[0].reset();
                            $("#btsubmitskripsi").prop('disabled', false);
                        }
                    },
                    error: function(xhr) {
                        // 🔔 kalau backend return 400/500, ambil pesan error JSON
                        let res = xhr.responseJSON;
                        if (res && res.error) {
                            showToastr('error', 'Error!', res.error);
                        } else {
                            showToastr('error', 'Error!', 'Terjadi kesalahan pada server');
                        }
                        $("#btsubmitskripsi").prop('disabled', false);
                    }
                });
            });

            $('#modal_add').on('hidden.bs.modal', function(e) {
                $(".select_pembimbing").val([]).trigger("change");
            });


            $('.eselectprodi1').select2({
                allowClear: true,
                placeholder: '-Select Program Studi-',
                ajax: {
                    dataType: 'json',
                    url: "{{ config('setting.second_url') }}akademik/tampilprogramstudi",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    delay: 100,
                    data: function(params) {
                        return {
                            search: params.term
                        }
                    },
                    processResults: function(data) {
                        var data_array = [];
                        data.data.forEach(function(value, key) {
                            data_array.push({
                                id: value.id,
                                text: value.text
                            })
                        });

                        return {
                            results: data_array
                        }
                    }
                }
            }).on('eselectprodi1:select', function(evt) {
                $(".eselectprodi1 option:selected").val();
            });


            // show data edit
            table.on('click', '#bt_edit', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                $('#modal_edit').modal('show');
                // $('#ejudul_skripsi').val(data['judul']);
                
                // pastikan editor sudah siap dulu
                $('#modal_edit').on('shown.bs.modal', function () {
                    $('#ejudul_skripsi').data("wysihtml5").editor.composer.setValue(data['judul']);
                });

                $('#epembimbing1').val(data['pembimbing1']);
                $('#epembimbing2').val(data['pembimbing2']);
                $('#enim').val(data['nim']);
                $('#eid').val(data['id']);
                $('#eberkas_skripsi').val(data['berkas_skripsi']);

                $.ajax({
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    url: "{{ config('setting.second_url') }}mahasiswa/select_pembimbing",
                    success: function(result) {
                        $('#epembimbing1').empty().append(
                            '<option value="">-- Pilih Dosen Pembimbing --</option>'
                        );
                        $.each(result.data, function(key, pegawai) {
                            $('#epembimbing1').append('<option value="' + pegawai.id + '">' +
                                pegawai.text + '</option>');
                        });

                        // setelah option terisi, baru set nilai dari row yg diedit
                        if (data['id_pembimbing1']) {
                            $('#epembimbing1').val(data['id_pembimbing1']).trigger('change');
                        }
                    }
                });
                $.ajax({
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    url: "{{ config('setting.second_url') }}mahasiswa/select_pembimbing",
                    success: function(result) {
                        $('#epembimbing2').empty().append(
                            '<option value="">-- Pilih Dosen Pembimbing --</option>'
                        );
                        $.each(result.data, function(key, pegawai) {
                            $('#epembimbing2').append('<option value="' + pegawai.id + '">' +
                                pegawai.text + '</option>');
                        });

                        // setelah option terisi, baru set nilai dari row yg diedit
                        if (data['id_pembimbing2']) {
                            $('#epembimbing2').val(data['id_pembimbing2']).trigger('change');
                        }
                    }
                });
                $("#" + data.trash).prop("checked", true)
            });

            // edit
            $('#form_edit').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/edit-skripsi",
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
                            $('#modal_edit').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_edit')[0].reset();
                            $("#btsubmit").prop('disabled', false);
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
                            url: "{{ config('setting.second_url') }}mahasiswa/hapus-skripsi",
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


            table.on('click', '.aktif[data-id], .nonaktif[data-id]', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var send_value = $(this).data('nilai');

                swal({
                    title: "Apa anda yakin?",
                    text: "Data akan dubah statusnya !",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Ya, ubah !",
                    cancelButtonText: "Tidak, batal !",
                    closeOnCancel: false
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ config('setting.second_url') }}akademik/ubahstatus-kurikulum",
                            type: 'GET',
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                id_fak: id,
                                send_value: send_value
                            },
                            dataType: 'json',
                            success: function(data) {
                                if (data.error) {
                                    showToastr('error', 'Error!', data.error);
                                } else if (data.success) {
                                    showToastr('success', 'Success!', data.success);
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
