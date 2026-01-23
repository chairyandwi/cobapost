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
                    <h3 class="page-title">{{ $title }}</h3>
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
                            <div class="ribbon ribbon-info">Informasi</div>
                            <p class="mb-0">Berikut pilihan Mata Kuliah untuk input nilai KHS Mahasiswa</p>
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
                                    <th>Aksi</th>
                                    <th>Upload Nilai</th>
                                    <th>No</th>
                                    <th>Kode Makul</th>
                                    <th>Matakuliah</th>
                                    <th>Kelas</th>
                                    <th>SKS</th>
                                    <th>Prodi</th>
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
            <!-- Modal Upload Soal -->
            <div class="modal fade" id="modal_upload_rekap" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <form id="form_upload_rekap" method="POST">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Upload Rekap Nilai <b id="nama_matakuliah"></b></h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <strong>Matakuliah:</strong>
                                    <span id="info_matakuliah">-</span>
                                </div>
                                <input type="text" name="id_tawar" id="id_tawar_upload">
                                <!-- <input type="hidden" name="ujian" id="ujian_upload"> -->

                                <div class="form-group">
                                    <label>Upload Rekap Nilai (*Format EXCEL)</label>
                                    <input type="file" name="nilai_excel" class="form-control" accept=".xlsx" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="btnSubmitRekap">Upload</button>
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
            $('#modal_upload_rekap').modal('show');
            $('#id_tawar_upload').val(id_tawar);
            $('#nama_matakuliah').text(nama_matakuliah);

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
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel'
                ],
                // responsive: true,
                // autoWidth: false,
                pageLength: 10,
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
                    url: "{{ config('setting.second_url') }}akademik/makulpenawaran-ba-ujian",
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
                        className: 'text-center',
                        render: function(data, type, full, meta) {

                            var btnkomposisi =
                                '<a href="{{ route('form_komposisi_nilai_dosen') }}?id_kelas=' +
                                full.id_kelas +
                                '" class="btn btn-xs btn-warning" title="Atur Komposisi Nilai"><i class="fa fa-cogs"></i> Komposisi</a>';

                            var btntugas =
                                '<a href="{{ route('form_input_nilai_tugas_dosen') }}?id_kelas=' +
                                full.id_kelas +
                                '" class="btn btn-xs btn-success" title="Lihat Form Input Nilai Tugas"><i class="fa fa-pencil"></i> Tugas</a>';

                            var btnuts = full.bt_uts == 1 ?
                                '<a href="{{ route('form_input_nilai_uts_dosen') }}?id_kelas=' +
                                full.id_kelas +
                                '" class="btn btn-xs btn-info" title="Lihat Form Input Nilai UTS"><i class="fa fa-pencil"></i> UTS</a>' :
                                '<a href="{{ route('berita_acara_ujian_dosen') }}?id_kelas=' + full
                                .id_kelas +
                                '" class="btn btn-xs btn-default" title="Silahkan Input BA UTS terlebih dahulu">Input BA</a>';

                            var btnuas = full.bt_uas == 1 ?
                                '<a href="{{ route('form_input_nilai_uas_dosen') }}?id_kelas=' +
                                full.id_kelas +
                                '" class="btn btn-xs btn-primary" title="Lihat Form Input Nilai UAS (Angka)"><i class="fa fa-pencil"></i> UAS</a>' :
                                '<a href="{{ route('berita_acara_ujian_dosen') }}?id_kelas=' + full
                                .id_kelas +
                                '" class="btn btn-xs btn-default" title="Silahkan Input BA UTS terlebih dahulu">Input BA</a>';

                            return btnkomposisi + ' | ' + btntugas + ' | ' + btnuts + ' | ' + btnuas;
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            let html = '';
                            const isExcelUploaded = row.nilai_excel !== null && row
                                .nilai_excel !== '';

                            if (isExcelUploaded) {
                                html +=
                                    `<span class="badge bg-info mb-1">Rekap Nilai <i class="glyphicon glyphicon-check"></i></span><br>`;

                            }
                            // Jika belum ada yang di-upload
                            else {
                                html +=
                                    `<button class="btn btn-sm btn-warning" onclick="openUploadModal('Rekap Nilai (Excel)', ${row.id_tawar}, '${row.nama_matakuliah}', ${row.sks_matakuliah}, '${row.nama_kelas}', ${row.smt_matakuliah}, '${row.nama_program_studi}')"><i class="glyphicon glyphicon-open"></i> Rekap Nilai</button>`;

                            }

                            return html || '-';
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'kode_matakuliah'
                    },
                    {
                        data: 'nama_matakuliah'
                    },
                    {
                        data: 'nama_kelas'
                    },
                    {
                        data: 'sks_matakuliah'
                    },
                    {
                        data: 'nama_program_studi'
                    },
                    {
                        data: 'jumlah_peserta',
                        className: 'text-center'
                    },

                ],
                order: []
            });

            $('#form_upload_rekap').on('submit', function(e) {
                e.preventDefault();
                let fileData = new FormData(this);

                // Step 1: Upload file ke server lokal
                $.ajax({
                    url: "{{ url('/dosen/upload-local-rekap') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: fileData,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#btnSubmitRekap').prop('disabled', true);
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            // Step 2: Kirim data ke API
                            const payload = {
                                id_tawar: $('#id_tawar_upload').val(),
                                nama_file: res.filename,
                                // tipe_ujian: $('#ujian_upload').val(),
                                lokasi_file: res.url,
                                uploaded_by: "{{ session('nama') }}"
                            };

                            $.ajax({
                                url: "{{ config('setting.second_url') }}akademik/upload-rekap-excel",
                                method: "POST",
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id_tawar: $('#id_tawar_upload').val(),
                                    nama_file: res
                                        .filename, // dari hasil upload lokal sebelumnya
                                    lokasi_file: res.url, // URL file di public/uploads
                                    uploaded_by: "{{ session('nama') }}"
                                },
                                dataType: "json",
                                success: function(result) {
                                    $('#modal_upload_rekap').modal('hide');
                                    showToastr('success', 'Upload Berhasil!',
                                        'Rekap Excel berhasil disimpan.');
                                    $('#form_upload_rekap')[0].reset();
                                    $('#tbmakulpenawaran').DataTable().ajax
                                        .reload();
                                    $('#btnSubmitRekap').prop('disabled', false);
                                },
                                error: function(err) {
                                    showToastr('error', 'Gagal Simpan Metadata!',
                                        'Gagal mengirim data ke API.');
                                    $('#btnSubmitRekap').prop('disabled', false);
                                }
                            });
                        }
                    },
                    error: function() {
                        showToastr('error', 'Gagal Upload!',
                            'Gagal mengunggah file ke server lokal.');
                        $('#btnSubmitRekap').prop('disabled', false);
                    }
                });
            });


        });
    </script>
@stop
