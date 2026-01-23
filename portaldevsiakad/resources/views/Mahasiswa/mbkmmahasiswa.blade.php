@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">MBKM (Merdeka Belajar Kampus Merdeka)</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Mahasiswa</li>
                                <li class="breadcrumb-item active" aria-current="page">MBKM</li>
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
                    <h6 class="box-subtitle">Melihat Data MBKM</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Pengajuan Kerja Praktek menjadi acuan penambahan data mata kuliah.</p>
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
                        <table id="tblakativitasmahasiswa" class="table table-hover table-striped">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kegiatan</th>
                                    <th>TA</th>
                                    <th>Semester</th>
                                    <th>Dosen Pembimbing</th>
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
                            <h4 class="modal-title">Input Aktivitas Kegiatan</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Nama Kegiatan</label>
                                    <select class="form-control" name="keterangan_kegiatan" id="keterangan_kegiatan">
                                        <option value="-">Pilih Nama Kegiatan</option>
                                        <option value="Magang/Praktik Kerja (Kampus Merdeka)">Magang/Praktik Kerja (Kampus
                                            Merdeka)</option>
                                        <option value="Asistensi Mengajar di Satuan Pendidikan (Kampus Merdeka)">Asistensi
                                            Mengajar di Satuan Pendidikan (Kampus Merdeka)</option>
                                        <option value="Penelitian/Riset (Kampus Merdeka)">Penelitian/Riset (Kampus Merdeka)
                                        </option>
                                        <option value="Proyek Kemanusiaan (Kampus Merdeka)">Proyek Kemanusiaan (Kampus
                                            Merdeka)</option>
                                        <option value="Kegiatan Wirausaha (Kampus Merdeka)">Kegiatan Wirausaha (Kampus
                                            Merdeka)</option>
                                        <option value="Studi/Proyek Independen (Kampus Merdeka)">Studi/Proyek Independen
                                            (Kampus Merdeka)</option>
                                        <option value="Membangun Desa/Kuliah Kerja Nyata Tematik (Kampus Merdeka)">Membangun
                                            Desa/Kuliah Kerja Nyata Tematik (Kampus Merdeka)</option>
                                        <option value="Bela Negara (Kampus Merdeka)">Bela Negara (Kampus Merdeka)</option>
                                        <option value="Pertukaran Pelajar (Kampus Merdeka)">Pertukaran Pelajar (Kampus
                                            Merdeka)</option>
                                    </select>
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
                                    <label>Pembimbing</label>
                                    <select class="form-control selectdosen" name="kode_dosen" id="kode_dosen"
                                        style="width: 100%;">
                                        <option value="">Pilih</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Upload Berkas Pengajuan</label>
                                    <input type="file" name="berkas_kegiatan" class="form-control"
                                        accept=".pdf,.doc,.docx" required>
                                    <span class="text-danger" style="font-size: 0.75em">* Silahkan upload berkas dan
                                        maksimal ukuran file 1 MB.</span>
                                </div>
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="date"
                                        value="<?php echo DATE(NOW()); ?>" placeholder="Kurikulum">
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmitaktivitasmhs"><i class="ti-save-alt"></i> Save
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
                            <h4 class="modal-title">Edit MBKM</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Nama Kegiatan</label>
                                    <select class="form-control" name="enama_kegiatan" id="enama_kegiatan">
                                        <option value="-">Pilih Nama Kegiatan</option>
                                        <option value="Magang/Praktik Kerja (Kampus Merdeka)">Magang/Praktik Kerja (Kampus
                                            Merdeka)</option>
                                        <option value="Asistensi Mengajar di Satuan Pendidikan (Kampus Merdeka)">Asistensi
                                            Mengajar di Satuan Pendidikan (Kampus Merdeka)</option>
                                        <option value="Penelitian/Riset (Kampus Merdeka)">Penelitian/Riset (Kampus Merdeka)
                                        </option>
                                        <option value="Proyek Kemanusiaan (Kampus Merdeka)">Proyek Kemanusiaan (Kampus
                                            Merdeka)</option>
                                        <option value="Kegiatan Wirausaha (Kampus Merdeka)">Kegiatan Wirausaha (Kampus
                                            Merdeka)</option>
                                        <option value="Studi/Proyek Independen (Kampus Merdeka)">Studi/Proyek Independen
                                            (Kampus Merdeka)</option>
                                        <option value="Membangun Desa/Kuliah Kerja Nyata Tematik (Kampus Merdeka)">
                                            Membangun Desa/Kuliah Kerja Nyata Tematik (Kampus Merdeka)</option>
                                        <option value="Bela Negara (Kampus Merdeka)">Bela Negara (Kampus Merdeka)</option>
                                        <option value="Pertukaran Pelajar (Kampus Merdeka)">Pertukaran Pelajar (Kampus
                                            Merdeka)</option>
                                    </select>
                                    <input class="form-control" type="hidden" name="eid" id="eid"
                                        placeholder="ID Kurikulum">
                                    <input class="form-control" type="hidden" name="enim" id="enim"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="form-group">
                                    <label>Nama Kegiatan</label>
                                    <input class="form-control" type="text" name="eberkas_kegiatan"
                                        id="eberkas_kegiatan" placeholder="ID Kurikulum">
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
        </section>
        <!-- /.content -->
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        // var token = "{{ Session::get('token') }}";
        // var userlogin = "{{ Session::get('username') }}";

        $(document).ready(function() {

            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            var kode_program_studi = $("#kode_program_studi").val(); // Ambil kode_program_studi dari input hidden
            var nim = $("#nim").val(); // Ambil kode_program_studi dari input hidden

            $('#kode_dosen').select2(); // Aktifkan Select2

            if (kode_program_studi) {
                $.ajax({
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    url: "{{ config('setting.second_url') }}mahasiswa/select_pembimbing",
                    data: {
                        kode_program_studi: kode_program_studi
                    },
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
            }



            var table = $("#tblakativitasmahasiswa").DataTable({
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
                    url: "{{ config('setting.second_url') }}mahasiswa/tampilmbkmmahasiswa",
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
                        data: 'keterangan_kegiatan',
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
                        data: 'pembimbing',
                        defaultContent: '-'
                    },
                    {
                        data: 'status_validasi_doswal',
                        className: 'text-center',
                        render: function(data, type, full, meta) {
                            if (data == 'Pengajuan') {
                                return '<button class="btn btn-xs btn-danger" data-toggle="tooltip"  data-original-title="Edit">Belum Direview</button>'
                            } else if (data == 'Tolak') {
                                return '<button class="btn btn-xs btn-warning warning" data-toggle="tooltip"  data-original-title="Edit">Ditolak Dosen Wali</button><p class="text-success">Silahkan Konsultasi ke Dosen Wali</p>'
                            } else if (data == 'Acc') {
                                return '<button class="btn btn-xs btn-success" data-toggle="tooltip"  data-original-title="Edit" title="Acc KRS">Acc</button>'
                            } else {
                                return '<button class="btn btn-xs btn-muted" data-toggle="tooltip"  data-original-title="Edit" title="Acc KRS">Status Tidak Diketahui</button>'
                            }
                        }
                    },
                    {
                        data: 'status_validasi_doswal',
                        className: 'text-center',
                        render: function(data, type, full, meta) {
                            if (data == 'Pengajuan') {
                                return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit">' +
                                    '<i class="ti-marker-alt"></i></a> | ' +
                                    '<a href="javascript:void(0)" class="text-danger del" data-id="' +
                                    (
                                        full.id || '') +
                                    '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>'
                            } else if (data == 'Tolak') {
                                return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit">' +
                                    '<i class="ti-marker-alt"></i></a> | ' +
                                    '<a href="javascript:void(0)" class="text-danger del disabled" data-id="' +
                                    (full.id || '') +
                                    '" data-original-title="Delete" data-toggle="tooltip" style="pointer-events: none; opacity: 0.5;"><i class="ti-trash"></i></a>'
                            } else if (data == 'Acc') {
                                return '<a href="javascript:void(0)" class="text-info mr-10 disabled" id="bt_edit" data-toggle="tooltip" data-original-title="Edit" style="pointer-events: none; opacity: 0.5;">' +
                                    '<i class="ti-marker-alt"></i></a> | ' +
                                    '<a href="javascript:void(0)" class="text-danger del disabled" data-id="' +
                                    (full.id || '') +
                                    '" data-original-title="Delete" data-toggle="tooltip" style="pointer-events: none; opacity: 0.5;"><i class="ti-trash"></i></a>'
                            } else {
                                return '<button class="btn btn-xs btn-muted" data-toggle="tooltip"  data-original-title="Edit" title="Acc KRS">Status Tidak Diketahui</button>'
                            }
                        }
                    },
                ],
                order: []
            });


            $('#form_add').on('submit', function(e) {
                e.preventDefault();
                let fileInput = $('input[name="berkas_kegiatan"]')[0];
                let file = fileInput.files[0];

                if (file && file.size > 1048576) { // 1 MB = 1048576 bytes
                    showToastr('error', 'File Terlalu Besar', 'Ukuran file maksimal 1 MB.');
                    return false;
                }
                let fileData = new FormData(this);

                // Step 1: Upload file ke server lokal
                $.ajax({
                    url: "{{ url('/mahasiswa/upload-local-mbkm') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: fileData,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#btsubmitaktivitasmhs').prop('disabled', true);
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            // Step 2: Kirim data ke API
                            const payload = {
                                nim: $('#nim').val(),
                                tahun: $('#tahun').val(),
                                semester: $('#semester').val(),
                                kode_program_studi: $('#kode_program_studi').val(),
                                kode_dosen: $('#kode_dosen').val(),
                                nama_file: res.filename,
                                keterangan_kegiatan: $('#keterangan_kegiatan').val(),
                                lokasi_file: res.url,
                                uploaded_by: "{{ session('nama') }}"
                            };

                            $.ajax({
                                url: "{{ config('setting.second_url') }}mahasiswa/simpan_mbkmmahasiswa",
                                method: "POST",
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    nim: $('#nim').val(),
                                    tahun: $('#tahun').val(),
                                    semester: $('#semester').val(),
                                    kode_program_studi: $('#kode_program_studi').val(),
                                    kode_dosen: $('#kode_dosen').val(),
                                    nama_file: res
                                    .filename, // dari hasil upload lokal sebelumnya
                                    keterangan_kegiatan: $('#keterangan_kegiatan')
                                    .val(),
                                    lokasi_file: res.url, // URL file di public/uploads
                                    uploaded_by: "{{ session('nama') }}"
                                },
                                dataType: "json",
                                success: function(result) {
                                    $('#modal_add').modal('hide');
                                    showToastr('success', 'Upload Berhasil!',
                                        'Berkas berhasil disimpan.');
                                    $('#form_add')[0].reset();
                                    $('#tblakativitasmahasiswa').DataTable().ajax
                                        .reload();
                                    $('#btsubmitaktivitasmhs').prop('disabled',
                                        false);
                                },
                                error: function(err) {
                                    showToastr('error', 'Gagal Simpan Metadata!',
                                        'Gagal mengirim data ke API.');
                                    $('#btsubmitaktivitasmhs').prop('disabled',
                                        false);
                                }
                            });
                        }
                    },
                    error: function() {
                        showToastr('error', 'Gagal Upload!',
                            'Gagal mengunggah file ke server lokal.');
                        $('#btsubmitaktivitasmhs').prop('disabled', false);
                    }
                });
            });


            // show data edit
            table.on('click', '#bt_edit', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                $('#modal_edit').modal('show');
                $('#enama_kegiatan').val(data['keterangan_kegiatan']);
                $('#enim').val(data['nim']);
                $('#eid').val(data['id']);
                $('#eberkas_kegiatan').val(data['berkas_kegiatan']);
                // $("#ekode_prodi").empty().append('<option value="' + data['kode_program_studi'] + '">' +
                //     data[
                //         'nama_program_studi'] + '</option>').val(data['kode_program_studi']).trigger(
                //     'change');
                // $('#edate').val(data['date']);
                // $('#etrash').val(data['trash']);
                $("#" + data.trash).prop("checked", true)
            });

            // edit
            $('#form_edit').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/edit-mbkmmahasiswa",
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
                            url: "{{ config('setting.second_url') }}mahasiswa/hapus-mbkmmahasiswa",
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
