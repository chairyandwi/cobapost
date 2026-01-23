@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Program Studi</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Master</li>
                                <li class="breadcrumb-item active" aria-current="page">Program Studi</li>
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
                    <h6 class="box-subtitle">Melihat Data Program Studi</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Program Studi berada di bawah Fakultas, sehingga untuk menambah data
                                program
                                studi / jurusan harus sudah ada data Fakultas.</p>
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
                        <table id="kgtprogramstudi" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Prodi</th>
                                    <th>Kode Prodi Forlab</th>
                                    <th>Nama Prodi</th>
                                    <th>Gelar Lulusan</th>
                                    <th>No Akreditasi</th>
                                    <th>Nama Fakultas</th>
                                    <th>Pimpinan</th>
                                    <th>TTD Kaprodi</th>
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
                            <h4 class="modal-title">Input Program Studi</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Kode Jurusan</label>
                                    <input class="form-control" type="hidden" name="name_created" id="name_created"
                                        value="{{ $session_nama }}">
                                    <input class="form-control" type="text" name="kode_program_studi"
                                        placeholder="Kode Jurusan">
                                </div>
                                <div class="form-group">
                                    <label>Kode Prodi Forlab</label>
                                    <input class="form-control" type="text" name="kode_prodi_forlab"
                                        placeholder="Kode Prodi Forlab">
                                </div>
                                <div class="form-group">
                                    <label>Nama Jurusan</label>
                                    <input class="form-control" type="text" name="nama_program_studi"
                                        placeholder="Nama Jurusan">
                                </div>
                                <div class="form-group">
                                    <label>Gelar Lulusan</label>
                                    <input class="form-control" type="text" name="gelar" placeholder="Gelar Lulusan">
                                </div>
                                <div class="form-group">
                                    <label>Kepanjangan Gelar</label>
                                    <input class="form-control" type="text" name="keterangan"
                                        placeholder="Kepanjangan Gelar">
                                </div>
                                <div class="form-group">
                                    <label>Gelar Lulusan (English)</label>
                                    <input class="form-control" type="text" name="gelar_en"
                                        placeholder="Gelar Lulusan (English)">
                                </div>
                                <div class="form-group">
                                    <label>No Akreditasi</label>
                                    <input class="form-control" type="text" name="no_akreditasi"
                                        placeholder="No Akreditasi">
                                </div>
                                <div class="form-group">
                                    <label>Nama Fakultas</label>
                                    <select class="form-control" name="kode_fakultas" id="kode_fakultas">
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Pimpinan Fakultas</label>
                                    <select class="form-control" name="pimpinan_prodi" id="pimpinan_prodi">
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

            {{-- modal edit --}}

            <div class="modal fade" id="modal_edit">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Edit Program Studi</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Kode Prodi</label>
                                    <input class="form-control" type="hidden" name="ename_created" id="ename_created"
                                        value="{{ $session_nama }}">
                                    <input class="form-control" type="text" name="ekode_program_studi"
                                        id="ekode_program_studi" placeholder="Kode Prodi">
                                    <input class="form-control" type="hidden" name="id_program_studi"
                                        id="id_program_studi" placeholder="ID Program Studi">
                                </div>
                                <div class="form-group">
                                    <label>Kode Prodi Forlab</label>
                                    <input class="form-control" type="text" name="ekode_prodi_forlab"
                                        id="ekode_prodi_forlab" placeholder="Kode Prodi Forlab">
                                </div>
                                <div class="form-group">
                                    <label>Nama Fakultas</label>
                                    <select class="form-control" name="ekode_fakultas" id="ekode_fakultas">
                                        <option value="">Pilih</option>
                                        <option value=""></option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Nama Prodi</label>
                                    <input class="form-control" type="text" name="enama_program_studi"
                                        id="enama_program_studi" placeholder="Nama Prodi">
                                </div>
                                <div class="form-group">
                                    <label>Gelar Lulusan</label>
                                    <input class="form-control" type="text" name="egelar" id="egelar"
                                        placeholder="Gelar Lulusan">
                                </div>
                                <div class="form-group">
                                    <label>Gelar Lulusan (English)</label>
                                    <input class="form-control" type="text" name="egelar_en" id="egelar_en"
                                        placeholder="Gelar Lulusan (English)">
                                </div>
                                <div class="form-group">
                                    <label>Kepanjangan Gelar</label>
                                    <input class="form-control" type="text" name="eketerangan" id="eketerangan"
                                        placeholder="Kepanjangan Gelar">
                                </div>
                                <div class="form-group">
                                    <label>No Akreditasi</label>
                                    <input class="form-control" type="text" name="eno_akreditasi" id="eno_akreditasi"
                                        placeholder="No Akreditasi">
                                </div>
                                <div class="form-group">
                                    <label>Pimpinan Fakultas</label>
                                    <select class="form-control" name="epimpinan_prodi" id="epimpinan_prodi">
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
            <div class="modal fade" id="modal_upload_ttdkaprodi" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <form id="form_upload_ttdkaprodi" method="POST">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Upload Berkas <b id="jenis_ujian_label"></b></h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <strong>Data Kaprodi:</strong>
                                    <span id="info_kaprodi">-</span>
                                </div>
                                <input type="hidden" name="id_program_studi" id="id_program_studi">

                                <div class="form-group">
                                    <label>Upload Tanda Tangan Kaprodi (PNG/JPG/JPEG - max 2MB)</label>
                                    <input type="file" name="ttd_kaprodi" class="form-control" accept=".png,.jpg,.jpeg"
                                        required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="btnSubmitttd">Upload</button>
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
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";

        function openUploadModal(id_program_studi, kode_program_studi, kode_fakultas, pimpinan_prodi, nama_lengkap_kaprodi, nama_program_studi, nama_fakultas) {
            $('#modal_upload_ttdkaprodi').modal('show');
            $('#id_program_studi').val(id_program_studi);
            $('#surat_kode_program_studi').val(kode_program_studi);
            $('#surat_kode_fakultas').val(kode_fakultas);
            $('#surat_pimpinan_prodi').val(pimpinan_prodi);
            $('#surat_nama_program_studi').val(nama_program_studi);
            $('#surat_nama_fakultas').val(nama_fakultas);

            // Format tampilan info matakuliah
            let info =
                `<br> Nama Pimpinan : <b>${nama_lengkap_kaprodi}</b> <br>Prodi : <b>${nama_program_studi}</b> <br>Fakultas : <b>${nama_fakultas}</b>`;
            $('#info_kaprodi').html(info);
        }
        function pimpinan() {
            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                url: "{{ config('setting.second_url') }}akademik/tampilpimpinan",
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih Pimpinan-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].id + '"> ' + result[i].nama + '</option>';
                    }
                    // console.log(result);
                    $('#pimpinan_prodi').html(s);
                }
            })
        }
        pimpinan();

        function editpimpinan() {
            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                url: "{{ config('setting.second_url') }}akademik/edittampilpimpinan",
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih Pimpinan-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].id + '"> ' + result[i].nama + '</option>';
                    }
                    // console.log(result);
                    $('#epimpinan_prodi').html(s);
                }
            })
        }
        editpimpinan();

        function fakultas() {
            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                url: "{{ config('setting.second_url') }}akademik/tampilfakultas",
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_fakultas + '"> ' + result[i]
                            .nama_fakultas + '</option>';
                    }
                    // console.log(result);
                    $('#kode_fakultas').html(s);
                }
            })
        }
        fakultas();

        function editfakultas() {
            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                url: "{{ config('setting.second_url') }}akademik/edittampilfakultas",
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_fakultas + '"> ' + result[i]
                            .nama_fakultas + '</option>';
                    }
                    // console.log(result);
                    $('#ekode_fakultas').html(s);
                }
            })
        }
        editfakultas();
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";

            // $(".tst3").on("click", function () {
            //     // $.toast({
            //     //     heading: 'Welcome to my EduAdmin',
            //     //     text: 'Use the predefined ones, or specify a custom position object.',
            //     //     position: 'top-right',
            //     //     loaderBg: '#ff6849',
            //     //     icon: 'success',
            //     //     hideAfter: 3500,
            //     //     stack: 6
            //     // });
            //     showToastr('error', 'Success!', 'Data telah disimpan');
            // });

            // var kode_program_studi = $('#kode_program_studi').val();
            // var ta = $('#ta').val();
            // var smt = $('#smt').val();
            // var token = $('#token').val();
            var table = $("#kgtprogramstudi").DataTable({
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
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    url: "{{ config('setting.second_url') }}akademik/programstudi",
                    // data: {
                    //     kode_program_studi: kode_program_studi,
                    // },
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
                        data: 'kode_program_studi'
                    },
                    {
                        data: 'kode_prodi_forlab'
                    },
                    {
                        data: 'nama_program_studi'
                    },
                    {
                        data: 'gelar'
                    },
                    {
                        data: 'no_akreditasi'
                    },
                    {
                        data: 'nama_fakultas'
                    },
                    {
                        data: 'nama_lengkap_kaprodi'
                    },
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            let filettd = row.ttd_kaprodi;

                            if (!filettd) {
                                return `<button class="btn btn-sm btn-info" onclick="openUploadModal(${row.id_program_studi}, '${row.kode_program_studi}', '${row.kode_fakultas}', '${row.pimpinan_prodi}', '${row.nama_lengkap_kaprodi}', '${row.nama_program_studi}', '${row.nama_fakultas}')"><i class="glyphicon glyphicon-open"></i> Upload TTD</button>`;
                            }

                            // Case 3: Offline + soal belum upload
                            else {
                                const fileURL = `{{ url('ttd_prodi/ttd_kaprodi') }}/${filettd}`;
                                return `<a href="${fileURL}" target="_blank" class="btn btn-sm btn-primary" download title="Cek File Kegiatan"><i class="glyphicon glyphicon-save"></i> Cek File</a> <a href="javascript:void(0)" class="btn btn-xs btn-danger delberkaspermohonan" data-id="${row.id_program_studi}">
                                        <i class="glyphicon glyphicon-remove"></i></a>`;
                            }

                            // Default fallback
                            return `<span class="text-muted">-</span>`;
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            if (full.trash == '1') {
                                return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit"><i class="ti-marker-alt"></i></a> | <a href="javascript:void(0)" class="text-danger del" data-id="' +
                                    full.id_program_studi +
                                    '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                            } else {
                                return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip"  data-original-title="Edit"><i class="ti-marker-alt"></i></a> | <a href="javascript:void(0)" class="text-danger del" data-id="' +
                                    full.id_program_studi +
                                    '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';

                            }
                        }
                    },

                ],
                order: []
            });

            $('#form_upload_ttdkaprodi').on('submit', function(e) {
                e.preventDefault();
                let fileData = new FormData(this);

                // Step 1: Upload file ke server lokal
                $.ajax({
                    url: "{{ url('/akademik/upload-local-ttd-kaprodi') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: fileData,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#btsubmit').prop('disabled', true);
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            // Step 2: Kirim data ke API
                            const payload = {
                                id_program_studi: $('#id_program_studi').val(),
                                nama_file: res.filename,
                                lokasi_file: res.url,
                                uploaded_by: "{{ session('nama') }}"
                            };

                            $.ajax({
                                url: "{{ config('setting.second_url') }}akademik/upload-ttd-kaprodi-akademik",
                                method: "POST",
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id_program_studi: $('#id_program_studi').val(),
                                    nama_file: res
                                        .filename, // dari hasil upload lokal sebelumnya
                                    lokasi_file: res.url, // URL file di public/uploads
                                    uploaded_by: "{{ session('nama') }}"
                                },
                                dataType: "json",
                                success: function(result) {
                                    $('#modal_upload_ttdkaprodi').modal('hide');
                                    showToastr('success', 'Upload Berhasil!',
                                        'Tanda Tangan berhasil disimpan.'
                                        );
                                    $('#form_upload_ttdkaprodi')[0].reset();
                                    $('#kgtprogramstudi').DataTable().ajax
                                        .reload();
                                    $('#btnSubmitttd').prop('disabled', false);
                                },
                                error: function(err) {
                                    showToastr('error', 'Gagal Simpan Metadata!',
                                        'Gagal mengirim data ke API.');
                                    $('#btnSubmitttd').prop('disabled', false);
                                }
                            });
                        }
                    },
                    error: function() {
                        showToastr('error', 'Gagal Upload!',
                            'Gagal mengunggah file ke server lokal.');
                        $('#btnSubmitttd').prop('disabled', false);
                    }
                });
            });

            //save
            $('#form_add').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/simpan-programstudi",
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
                            $('#modal_add').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_add')[0].reset();
                            $("#btsubmit").prop('disabled', false);
                        }
                    }
                })
            });


            // show data edit
            table.on('click', '#bt_edit', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                $('#modal_edit').modal('show');
                $('#id_program_studi').val(data['id_program_studi']);
                $('#ekode_program_studi').val(data['kode_program_studi']);
                $('#ekode_prodi_forlab').val(data['kode_prodi_forlab']);
                $('#ekode_fakultas').val(data['kode_fakultas']);
                $('#enama_program_studi').val(data['nama_program_studi']);
                $('#egelar').val(data['gelar']);
                $('#eketerangan').val(data['keterangan']);
                $('#egelar_en').val(data['gelar_en']);
                $('#eno_akreditasi').val(data['no_akreditasi']);
                $('#epimpinan_prodi').val(data['pimpinan_prodi']);
                $("#" + data.trash).prop("checked", true)
            });

            // edit
            $('#form_edit').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/edit-programstudi",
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
                            url: "{{ config('setting.second_url') }}akademik/hapus-programstudi",
                            type: 'GET',
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                id_program_studi: id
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
                            url: "{{ config('setting.second_url') }}akademik/ubahstatus-programstudi",
                            type: 'GET',
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                id_program_studi: id,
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


            // $("#jadwalperkul").on('click', '.aksidetailjad', function(event) {


            //     event.preventDefault();
            //     var datafull = table.row($(this).parents('tr')).data();
            //     var nama = datafull['nama_mk'];

            //     $.ajax({
            //         type: 'POST',
            //         headers: {
            //             "Authorization": 'Bearer ' + token
            //         },
            //         dataType: "json",
            //         url: "{{ config('setting.second_url') }}perkuliahan/jadwaldetailmhs",
            //         data: {
            //             nama: nama
            //         },
            //         success: function(data) {
            //             var jml = data.data.length;
            //             var no = 1;
            //             var tampil = '';
            //             for (var i = 0; i < jml; i++) {
            //                 tampil = tampil + '<tr><td>' + data.data[i].ke + '</td><td>' + data
            //                     .data[i].dosen1 + '</td><td><center>' + data.data[i].hari +
            //                     '</center></td><td><center>' + data.data[i].jam +
            //                     '</center></td><td><center>' + data.data[i].tgl +
            //                     '</center></td></tr>';
            //                 no++;
            //             }
            //             $('#detailjadwal').html(tampil);
            //             console.log(jml)
            //             $('#lihatdetailjad').modal();
            //         }
            //     })
            // })

            // $("#jadwalperkul").on('click', '.aksidetailpes', function(event) {


            //     event.preventDefault();
            //     var datafull = table.row($(this).parents('tr')).data();
            //     var kdmk = datafull['kd_mk'];

            //     $.ajax({
            //         type: 'POST',
            //         headers: {
            //             "Authorization": 'Bearer ' + token
            //         },
            //         dataType: "json",
            //         url: "{{ config('setting.second_url') }}perkuliahan/cekpeserta",
            //         data: {
            //             kd_mk: kdmk,
            //             ta: ta,
            //             smt: smt
            //         },
            //         success: function(data) {
            //             var jml = data.data.length;
            //             var no = 1;
            //             var tampil = '';
            //             for (var i = 0; i < jml; i++) {
            //                 tampil = tampil + '<tr><td>' + data.data[i].kode_program_studi + '</td><td>' + data
            //                     .data[i].nama + '</td></tr>';
            //                 no++;
            //             }
            //             $('#detailpeserta').html(tampil);
            //             console.log(kdmk)
            //             $('#lihatdetailpes').modal();
            //         }
            //     })
            // })

        });
    </script>
@stop
