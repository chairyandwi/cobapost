@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Pengajuan MBKM Mahasiswa</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Pengajuan</li>
                                <li class="breadcrumb-item active" aria-current="page">MBKM Mahasiswa</li>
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
                    <h6 class="box-subtitle">Melihat Data Pengajuan MBKM Mahasiswa</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Pengajuan MBKM Mahasiswa menjadi acuan penambahan data mata kuliah.</p>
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
                        <table id="tblpengajuanmbkmmahasiswa" class="table table-hover table-striped">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kegiatan</th>
                                    <th>TA</th>
                                    <th>Semester</th>
                                    <th>Dosen Pembimbing</th>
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
                            <h4 class="modal-title">Input MBKM Mahasiswa</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Keterangan Kegiatan</label>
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
                                </div>
                                <div class="form-group">
                                    <label>Pembimbing</label>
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
                                    id="btsubmitmbkmmahasiswa"><i class="ti-save-alt"></i> Save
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
                            <h4 class="modal-title">Edit MBKM Mahasiswa</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="eid" id="eid"
                                        placeholder="ID Kurikulum">
                                    <input class="form-control" type="hidden" name="enim" id="enim"
                                        placeholder="ID Kurikulum">
                                    <input class="form-control" type="hidden" name="eberkas_kegiatan" id="eberkas_kegiatan"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="form-group">
                                    <label>MBKM Mahasiswa</label>
                                    <select class="form-control" name="eketerangan_kegiatan" id="eketerangan_kegiatan">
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
                                </div>
                                <div class="form-group">
                                    <label>Pembimbing</label>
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
            <div class="modal fade" id="modal_upload_berkaskegiatan" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <form id="form_upload_mbkmmahasiswa" method="POST">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Upload Berkas <b id="jenis_ujian_label"></b></h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <strong>MBKM Mahasiswa:</strong>
                                    <span id="info_kegiatan">-</span>
                                </div>
                                <input type="hidden" name="id" id="id_upload">

                                <div class="form-group">
                                    <label>Upload Berkas (PDF/DOC/DOCX - max 2MB)</label>
                                    <input type="file" name="berkas_kegiatan" class="form-control" accept=".pdf,.doc,.docx"
                                        required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="btnSubmitPengajuanmbkm">Upload</button>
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

        function openUploadModal(id, nim, nama_mahasiswa, keterangan_kegiatan) {
            $('#modal_upload_berkaskegiatan').modal('show');
            $('#id_upload').val(id);

            // Format tampilan info matakuliah
            let info =
                ` ${nim} |  ${nama_mahasiswa} <br>MBKM Mahasiswa : ("<b>${keterangan_kegiatan}</b>")`;
            $('#info_kegiatan').html(info);
        }
        $(document).ready(function() {

            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            var kode_program_studi = $("#kode_program_studi").val(); // Ambil kode_program_studi dari input hidden
            var nim = $("#nim").val(); // Ambil kode_program_studi dari input hidden

            $('#kode_dosen2').select2(); // Aktifkan Select2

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

            var table = $("#tblpengajuanmbkmmahasiswa").DataTable({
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
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            let fileSoal = row.berkas_kegiatan;

                            if (!fileSoal) {
                                return `<button class="btn btn-sm btn-info" onclick="openUploadModal(${row.id}, '${row.nim}', '${row.nama_mahasiswa}', '${row.keterangan_kegiatan}')"><i class="glyphicon glyphicon-open"></i> Upload Berkas</button>`;
                            }

                            // Case 3: Offline + soal belum upload
                            else {
                                const fileURL = `{{ url('berkas_kegiatan') }}/${fileSoal}`;
                                return `<a href="${fileURL}" target="_blank" class="btn btn-sm btn-primary" download title="Cek File Kegiatan"><i class="glyphicon glyphicon-save"></i> Cek File</a> <a href="javascript:void(0)" class="btn btn-xs btn-danger delberkas" data-id="${row.id}">
                                        <i class="glyphicon glyphicon-remove"></i></a>`;
                            }

                            // Default fallback
                            return `<span class="text-muted">-</span>`;
                        }
                    },
                    {
                        data: 'status_validasi_doswal',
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



            $('#form_upload_mbkmmahasiswa').on('submit', function(e) {
                e.preventDefault();
                let fileData = new FormData(this);

                // Step 1: Upload file ke server lokal
                $.ajax({
                    url: "{{ url('/mahasiswa/upload-local-mbkm-mahasiswa') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: fileData,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#btsubmitmbkmmahasiswa').prop('disabled', true);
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
                                url: "{{ config('setting.second_url') }}mahasiswa/upload-berkas-mbkm-mahasiswa",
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
                                    $('#modal_upload_berkaskegiatan').modal('hide');
                                    showToastr('success', 'Upload Berhasil!',
                                        'Berkas MBKM Mahasiswa berhasil disimpan.'
                                        );
                                    $('#form_upload_mbkmmahasiswa')[0].reset();
                                    $('#tblpengajuanmbkmmahasiswa').DataTable().ajax
                                        .reload();
                                    $('#btnSubmitPengajuanmbkm').prop('disabled', false);
                                },
                                error: function(err) {
                                    showToastr('error', 'Gagal Simpan Metadata!',
                                        'Gagal mengirim data ke API.');
                                    $('#btnSubmitPengajuanmbkm').prop('disabled', false);
                                }
                            });
                        }
                    },
                    error: function() {
                        showToastr('error', 'Gagal Upload!',
                            'Gagal mengunggah file ke server lokal.');
                        $('#btnSubmitPengajuanmbkm').prop('disabled', false);
                    }
                });
            });

            //save
            $('#form_add').on('submit', function(event) {
                event.preventDefault();
                console.log("MBKM Mahasiswa:", $('#keterangan_kegiatan').val()); // Debug
                var formData = new FormData($('#form_add')[0]);

                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/simpan_mbkmmahasiswa",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: formData,
                    // dataType: "json",
                    processData: false, // Tambahkan di sini
                    contentType: false, // Tambahkan di sini
                    beforeSend: function() {
                        $("#btsubmitmbkmmahasiswa").prop('disabled', true);
                    },
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                            table.ajax.reload();
                            $("#btsubmitmbkmmahasiswa").prop('disabled', false);
                        } else if (data.success) {
                            $('#modal_add').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_add')[0].reset();
                            $("#btsubmitmbkmmahasiswa").prop('disabled', false);
                        }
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
                $('#eketerangan_kegiatan').val(data['keterangan_kegiatan']);
                // $('#epembimbing2').val(data['id_pembimbing']);
                $('#enim').val(data['nim']);
                $('#eid').val(data['id']);
                $('#eberkas_kegiatan').val(data['berkas_kegiatan']);
                // load daftar dosen dulu baru set value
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
                        $('#epembimbing2').empty().append(
                            '<option value="">-- Pilih Dosen Pembimbing --</option>'
                        );
                        $.each(result.data, function(key, pegawai) {
                            $('#epembimbing2').append('<option value="' + pegawai.id + '">' +
                                pegawai.text + '</option>');
                        });

                        // setelah option terisi, baru set nilai dari row yg diedit
                        $('#epembimbing2').val(data['id_pembimbing']).trigger('change');
                    }
                });
                $("#" + data.trash).prop("checked", true)
            });

            // edit
            $('#form_edit').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/edit-mbkm-mahasiswa",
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

            $('#tblpengajuanmbkmmahasiswa tbody').on('click', '.delberkas', function() {
                const id = $(this).data('id');

                if (!confirm("Yakin ingin menghapus BERKAS ini?")) return;

                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/hapus-berkas-mbkm-mahasiswa",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id: id
                    },
                    success: function(response) {
                        showToastr('success', 'Berhasil!',
                            'Berkas MBKM Mahasiswa telah dibatalkan.');
                        $('#tblpengajuanmbkmmahasiswa').DataTable().ajax.reload(null, false);
                    },
                    error: function() {
                        showToastr('error', 'Gagal!',
                            'Terjadi kesalahan saat membatalkan.');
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


        });
    </script>
@stop
