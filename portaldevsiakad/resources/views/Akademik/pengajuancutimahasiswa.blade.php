@extends('layout')

@section('css')
    <style>
        table.dataTable th,
        table.dataTable td {
            padding: 3px 6px;
            font-size: 0.8em;
            /* e.g. change 8x to 4px here */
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
                                <li class="breadcrumb-item active" aria-current="page"></li>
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
                    <h3 class="box-title">Pengajuan Cuti Mahasiswa {{ $session_nama_tahunakademik }}</h3>
                    {{-- <h6 class="box-subtitle">Melihat Data Pengajuan Cuti Mahasiswa</h6> --}}
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <input class="form-control" type="hidden" name="tahun" id="tahun" value="{{ $session_tahun }}">
                    <input class="form-control" type="hidden" name="semester" id="semester"
                        value="{{ $session_semester }}">
                    <input class="form-control" type="hidden" name="kode_prodi" id="kode_prodi"
                        value="{{ $session_kode_program_studi }}">
                    <input class="form-control" type="hidden" name="kode_fakultas" id="kode_fakultas"
                        value="{{ $session_kode_fakultas }}">
                    <div class="table-responsive">
                        <table id="tbakademikcutimahasiswa" class="table table-hover table-sm" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Alasan</th>
                                    <th>TA</th>
                                    <th>SMT</th>
                                    <th>Program Studi</th>
                                    <th>Surat Permohonan</th>
                                    <th>Perpustakaan</th>
                                    <th>Administrator</th>
                                    <th>Wakil Rektor</th>
                                    <th>Status | Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /.box-body -->
            </div>
            <iframe id="printff" name="printff" style="display: none;"></iframe>

            <div class="modal fade" id="modal_sks_ambil">
                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">List SKS Diambil</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table id="tbsksambil" class="table table-striped table-bordered table-sm" cellspacing="0"
                                    width="100%">
                                    <thead class="bg-primary">
                                        <tr>
                                            <th>No</th>
                                            <th>Mata Kuliah</th>
                                            <th>SKS</th>
                                            <th>Semester</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th colspan="2" style="text-align:right">Total:</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                        </div>
                        <div class="modal-footer text-right">
                            <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                data-dismiss="modal">
                                <i class="fa fa-times"></i> Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modal_sks_bayar">
                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">List SKS Dibayar</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table id="tbsksbayar" class="table table-striped table-bordered table-sm" cellspacing="0"
                                    width="100%">
                                    <thead class="bg-primary">
                                        <tr>
                                            <th>No</th>
                                            <th>Mata Kuliah</th>
                                            <th>SKS</th>
                                            <th>Semester</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th colspan="2" style="text-align:right">Total:</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                        </div>
                        <div class="modal-footer text-right">
                            <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                data-dismiss="modal">
                                <i class="ti-trash"></i> Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modal_transkrip">
                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Transkrip Mahasiswa</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 no-print mb-0">
                                <span>SKS Ditempuh : <b><span class="text-success" id="totalsks"></span></b></span><br>
                                <span>IPK : <b><span class="text-success" id="nilai_ipk"></span></b></span>
                            </div>
                            <div class="table-responsive">
                                <table id="tbmbkmmhs" class="table table-hover table-sm text-nowrap" width="100%">
                                    <thead class="bg-primary">
                                        <tr>
                                            <th>No</th>
                                            <th>Semester</th>
                                            <th>Kode</th>
                                            <th>Matakuliah</th>
                                            <th>SKS</th>
                                            <th>Nilai</th>
                                            <th>Bobot</th>
                                            <th>Kum</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                data-dismiss="modal">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Upload Soal -->
            <div class="modal fade bs-example-modal-lg" id="modal_statuspengajuan" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg" role="document">
                    <form id="form_status_cutimahasiswa" method="POST">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Status Pengajuan Cuti Mahasiswa <b id="jenis_ujian_label"></b></h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <strong>Cuti Mahasiswa:</strong>
                                    <span id="info_status">-</span>
                                </div>
                                <input type="hidden" name="id" id="id_status">
                                
                                <div class="box">
                                    <div class="box-header">
                                        <h4 class="box-title">Status Pengajuan</h4>
                                    </div>
                                    <div class="box-body">
                                        <div class="timeline timeline-line-dotted">
                                            <!-- timeline items akan masuk sini -->

                                        </div>

                                    </div>                
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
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
        function cetak_krs(nim, tahun, semester) {
            var link = ""
            $("#printff")

                .attr("src", "{{ url('akademik/cetak/cetakkrs') }}/" + nim + "/" + tahun + "/" + semester + "")
                .appendTo("body");
        }

            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";

        function openUploadModal1(id_cuti, nim, nama_mahasiswa, alasan_cuti, tahun_akademik, semester, tgl_validasi, status_validasi) {

        $("#modal_statuspengajuan").modal("show");
        $("#id_status").val(id_cuti);

        let info = `${nim} | ${nama_mahasiswa} <br>Cuti Mahasiswa : ("<b>${alasan_cuti}</b>")`;
        $("#info_status").html(info);

                $.ajax({
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    url: "{{ config('setting.second_url') }}akademik/tampil-status-detail-cuti-mahasiswa",
                    data: {
                         id_cuti: id_cuti,
                    },
                    success: function(data) {
                         console.log("PARAM:", nim, tahun_akademik, semester);
                        let timeline = "";

                        data.forEach(item => {
                            timeline += `
                            <span class="timeline-label">
                                <span class="badge badge-pill badge-primary badge-lg">${item.tgl_validasi}</span>
                            </span>
                            <div class="timeline-item">
                                <div class="timeline-point timeline-point-success">
                                    <i class="fa fa-check"></i>
                                </div>
                                <div class="timeline-event">
                                    <div class="timeline-heading">
                                        <h4 class="timeline-title">${item.status_validasi}</h4>
                                    </div>
                                    <div class="timeline-body">
                                        <p>Pengajuan Cuti oleh <b>${item.nim} - ${item.nama_mahasiswa}</b><br>${item.keterangan_desc}</p>
                                    </div>
                                    <div class="timeline-footer">
                                        <p class="text-right">${item.tgl_validasi}</p>
                                    </div>
                                </div>
                            </div>
                            <span class="timeline-label">
                                <a href="#" class="btn btn-info btn-rounded" title="More...">
                                    <i class="fa fa-fw fa-history"></i>
                                </a>
                            </span>`;
                        });

                        $(".timeline.timeline-line-dotted").html(timeline);
                    },
                    error: function() {
                        alert("Terjadi kesalahan saat mengambil data.");
                    }
                });
        
    }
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
            // var kode_fakultas = $('#kode_fakultas').val();
            // var tahun = $('#tahun').val();
            // var semester = $('#semester').val();

            // var token = $('#token').val();
            var table = $("#tbakademikcutimahasiswa").DataTable({
                destroy: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel'
                ],
                // responsive: true,
                // autoWidth: false,
                pageLength: 20,
                processing: true,
                lengthChange: true,
                // searching: false,
                // serverSide: true,
                // stateSave: true,
                // scrollX: true,
                // orderable: false,
                ajax: {
                    type: "GET",
                    url: "{{ config('setting.second_url') }}akademik/akademik_tampil_pengajuancutimahasiswa",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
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
                        data: 'nim'
                    },
                    {
                        data: 'nama_mahasiswa'
                    },
                    {
                        data: 'alasan_cuti'
                    },
                    {
                        data: 'tahun_akademik'
                    },
                    {
                        data: 'semester'
                    },
                    {
                        data: 'nama_program_studi'
                    },
                    {
                        data: 'status_validasi',
                        className: 'text-center',
                        render: function(data, type, full, meta) {
                            let fileformcuti = full.berkas_kegiatan1;
                            if (data == null) {
                                return '<button class="btn btn-xs btn-success" data-toggle="tooltip"  data-original-title="Edit">Belum Upload</button>'
                            } else {
                                const fileURL = `{{ url('pengajuan_cuti/berkas_kegiatan1') }}/${fileformcuti}`;
                            return `<a href="${fileURL}" target="_blank" class="btn btn-sm btn-primary" download title="Cek File Surat Permohonan"><i class="glyphicon glyphicon-save"></i> Cek File</a>`;
                            }
                        }
                    },
                    {
                        data: 'status_dekanat',
                        className: 'text-center',
                        render: function(data, type, full, meta) {

                            // ============================
                            // 1. DITERIMA DEKANAT + status_dekanat = 1
                            // ============================
                            if (data == 1 && full.status_validasi == 'Diterima Dekanat') {
                                return '<button class="btn btn-xs btn-warning cancelaccperpus" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Diterima Perpustakaan" title="Acc?"><i class="glyphicon glyphicon-ok"></i> Acc?</button> ' +
                                    '<button class="btn btn-xs btn-success accperpus" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Ditolak Perpustakaan" title="Tolak?"><i class="glyphicon glyphicon-remove"></i> Tolak?</button>';
                            }

                            // ============================
                            // 2. DITERIMA PERPUSTAKAAN + status_perpustakaan = 1
                            // ============================
                            else if (full.status_perpustakaan == 1) {
                                return '<button class="btn btn-xs btn-success accperpus" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Ditolak Perpustakaan" title="Batal Acc"><i class="glyphicon glyphicon-exclamation-sign"></i> Batal Acc?</button>';
                            }

                            // ============================
                            // 3. DITOLAK PERPUSTAKAAN + status_perpustakaan = 0
                            // ============================
                            else if (full.status_perpustakaan == 0) {
                                return '<button class="btn btn-xs btn-success accperpus" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Diterima Perpustakaan" title="Batal Ditolak"><i class="glyphicon glyphicon-exclamation-sign"></i> Batal Ditolak?</button>';
                            }

                            // ============================
                            // DEFAULT
                            // ============================
                            else {
                                return '<button class="btn btn-xs btn-warning accperpus" title="Menunggu"><i class="glyphicon glyphicon-eye-close"></i> Menunggu</button>';
                            }
                        }
                    },
                    {
                        data: 'status_perpustakaan',
                        className: 'text-center',
                        render: function(data, type, full, meta) {
                            if (data == 1 && full.status_validasi == 'Diterima Perpustakaan') {
                                return '<button class="btn btn-xs btn-warning cancelaccakd" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Diterima Akademik" title="Acc?"><i class="glyphicon glyphicon-ok"></i> Acc?</button> ' +
                                    '<button class="btn btn-xs btn-success accakd" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Ditolak Akademik" title="Tolak?"><i class="glyphicon glyphicon-remove"></i> Tolak?</button>';
                            }
                            else if (full.status_akademik == 1) {
                                return '<button class="btn btn-xs btn-success accakd" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Ditolak Akademik" title="Batal Acc"><i class="glyphicon glyphicon-exclamation-sign"></i> Batal Acc?</button>';
                            }
                            else if (full.status_akademik == 0) {
                                return '<button class="btn btn-xs btn-success accakd" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Diterima Akademik" title="Batal Ditolak"><i class="glyphicon glyphicon-exclamation-sign"></i> Batal Ditolak?</button>';
                            }
                            else {
                                return '<button class="btn btn-xs btn-warning accakd" title="Menunggu"><i class="glyphicon glyphicon-eye-close"></i> Menunggu</button>';
                            }
                        }
                    },
                    {
                        data: 'status_akademik',
                        className: 'text-center',
                        render: function(data, type, full, meta) {
                            if (data == 1 && full.status_validasi == 'Diterima Akademik') {
                                return '<button class="btn btn-xs btn-warning cancelaccwarek" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Diterima Wakil Rektor I" title="Acc?"><i class="glyphicon glyphicon-ok"></i> Acc?</button> ' +
                                    '<button class="btn btn-xs btn-success accwarek" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Ditolak Wakil Rektor I" title="Tolak?"><i class="glyphicon glyphicon-remove"></i> Tolak?</button>';
                            }
                            else if (full.status_wakilrektor == 1) {
                                return '<button class="btn btn-xs btn-success accwarek" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Ditolak Wakil Rektor I" title="Batal Acc"><i class="glyphicon glyphicon-exclamation-sign"></i> Batal Acc?</button>';
                            }
                            else if (full.status_wakilrektor == 0) {
                                return '<button class="btn btn-xs btn-success accwarek" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Diterima Wakil Rektor I" title="Batal Ditolak"><i class="glyphicon glyphicon-exclamation-sign"></i> Batal Ditolak?</button>';
                            }
                            else {
                                return '<button class="btn btn-xs btn-warning accwarek" title="Menunggu"><i class="glyphicon glyphicon-eye-close"></i> Menunggu</button>';
                            }
                        }
                    },
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                                return `<button class="btn btn-sm btn-info" onclick="openUploadModal1(${row.id_cuti}, '${row.nim}', '${row.nama_mahasiswa}', '${row.alasan_cuti}', '${row.tahun_akademik}', '${row.semester}', '${row.tgl_validasi}', '${row.status_validasi}')"><i class="glyphicon glyphicon-tasks"></i> Cek Status Pengajuan</button>`;
                        }
                    },

                ],
                order: []
            });


            table.on('click', '#btsksambil', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                $('#modal_sks_ambil').modal('show');
                var id_krs = $(this).data('id');

                tbsksambil(id_krs);
            });

            table.on('click', '#btsksbayar', function() {
                $tr2 = $(this).closest('tr');
                var data2 = table.row($tr2).data();
                $('#modal_sks_bayar').modal('show');
                var id_krs2 = $(this).data('id');

                tbsksbayar(id_krs2);
            });

            table.on('click', '.accakd[data-id], .cancelaccakd[data-id]', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var send_value = $(this).data('nilai');

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/ubahstatus-pengajuancutimahasiswa",
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_cuti: id,
                        value: send_value,
                        uploaded_by: "{{ session('nama') }}"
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
            });
            table.on('click', '.accwarek[data-id], .cancelaccwarek[data-id]', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var send_value = $(this).data('nilai');

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/ubahstatus-pengajuancutimahasiswa-warek",
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_cuti: id,
                        value: send_value,
                        uploaded_by: "{{ session('nama') }}"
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
            });
            table.on('click', '.accperpus[data-id], .cancelaccperpus[data-id]', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var send_value = $(this).data('nilai');

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/ubahstatus-pengajuancutimahasiswa-perpus",
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_cuti: id,
                        value: send_value,
                        uploaded_by: "{{ session('nama') }}"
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
            });

        });
    </script>
@stop
