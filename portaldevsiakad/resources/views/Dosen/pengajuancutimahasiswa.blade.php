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
                    <input class="form-control" type="hidden" name="pimpinan_prodi" id="pimpinan_prodi"
                        value="{{ $session_pimpinan_prodi }}">
                    <input class="form-control" type="hidden" name="tipe" id="tipe" value="{{ $session_tipe }}">
                    <input class="form-control" type="hidden" name="kode_dosen" id="kode_dosen"
                        value="{{ $session_kode_dosen }}">
                    <div class="table-responsive">
                        <table id="tbdosencutimahasiswa" class="table table-hover table-sm" width="100%">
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
                                    <th>Form Cuti</th>
                                    <th>Alur Pengajuan</th>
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
                    url: "{{ config('setting.second_url') }}akademik/tampilstatusdetailcutimahasiswa",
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
            var pimpinan_prodi = $('#pimpinan_prodi').val();
            // var tahun = $('#tahun').val();
            // var semester = $('#semester').val();

            // var token = $('#token').val();
            var table = $("#tbdosencutimahasiswa").DataTable({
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
                    url: "{{ config('setting.second_url') }}akademik/dosen_tampil_pengajuancutimahasiswa",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        pimpinan_prodi: pimpinan_prodi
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
                        data: 'status_validasi',
                        className: 'text-center',
                        render: function(data, type, full, meta) {
                            let fileformcuti = full.berkas_kegiatan2;
                            if (data == null) {
                                return '<button class="btn btn-xs btn-success" data-toggle="tooltip"  data-original-title="Edit">Belum Upload</button>'
                            } else {
                                const fileURL = `{{ url('pengajuan_cuti/berkas_kegiatan2') }}/${fileformcuti}`;
                            return `<a href="${fileURL}" target="_blank" class="btn btn-sm btn-primary" download title="Cek File Form Cuti"><i class="glyphicon glyphicon-save"></i> Cek File</a>`;
                            }
                        }
                    },
                    {
                        data: 'status_validasi',
                        className: 'text-center',
                        render: function(data, type, full, meta) {
                            if (data == 'Proses Pengajuan') {
                                return '<button class="btn btn-xs btn-warning cancelacc" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Diterima Kaprodi" data-toggle="tooltip"  data-original-title="Edit" title="Acc?">Acc?</button> <button class="btn btn-xs btn-success acc" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Ditolak Kaprodi" data-toggle="tooltip"  data-original-title="Edit" title="Batal Acc">Tolak?</button>'
                            } else if (data == 'Diterima Kaprodi') {
                                return '<button class="btn btn-xs btn-success acc" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Ditolak Kaprodi" data-toggle="tooltip"  data-original-title="Edit" title="Batal Acc">Batal Acc?</button>'
                            } else {
                                return '<button class="btn btn-xs btn-success acc" data-id="' +
                                    full.id_cuti +
                                    '" data-nilai="Diterima Kaprodi" data-toggle="tooltip"  data-original-title="Edit" title="Ditolak">Batal Ditolak?</button>'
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

            table.on('click', '#bttranskrip', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                $('#modal_transkrip').modal('show');
                var nim = $(this).data('id');

                tbtranskrip(nim);
            });

            function tbtranskrip(nim) {
                var tbtranskrip = $("#tbmbkmmhs").DataTable({
                    destroy: true,
                    // dom: 'Bfrtip',
                    // buttons: [
                    //     'copy', 'csv', 'excel'
                    // ],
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
                        url: "{{ config('setting.second_url') }}akademik/cek-transkrip-krs",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nim: nim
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
                            data: 'smt_matakuliah',
                            className: "text-center"
                        },
                        {
                            data: 'kode_matakuliah'
                        },
                        {
                            data: 'nama_matakuliah'
                        },
                        {
                            data: 'sks_matakuliah',
                            className: "text-center"
                        },
                        {
                            data: 'nilai',
                            className: "text-center"
                        },
                        {
                            data: 'mutu_nilai',
                            visible: false
                        },
                        {
                            data: 'kum_sksmutu',
                            visible: false
                        }
                    ]
                });
                get_sks_ipk(nim);
            }


            function get_sks_ipk(nim) {
                $.ajax({
                    type: 'GET',
                    dataType: "json",
                    url: "{{ config('setting.second_url') }}mahasiswa/transkrip-nilai",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        nim: nim
                    },
                    success: function(data) {
                        var jml = data.length;
                        var totalsks = 0;
                        var bobot = 0;
                        var total_nilai = 0;

                        for (var i = 0; i < jml; i++) {
                            totalsks += data[i].sks_matakuliah;
                            total_nilai += data[i].kum_sksmutu;
                        }

                        $('#totalsks').html(totalsks + ' sks');
                        $('#nilai_ipk').html((total_nilai / totalsks).toFixed(2));
                    }
                });
            }


            function tbsksambil(id) {
                var tdetail = $('#tbsksambil').DataTable({
                    bInfo: false,
                    destroy: true,
                    bPaginate: false,
                    bLengthChange: false,
                    bFilter: false,
                    // "rowHeight": 'auto',      
                    order: false,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}akademik/modal-sks-ambil",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            id_krs: id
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
                            data: "nama_matakuliah",
                            orderable: false
                        },
                        {
                            data: "sks_matakuliah",
                            className: "text-center",
                            orderable: false
                        },
                        {
                            data: "smt_matakuliah",
                            className: "text-center",
                            orderable: false
                        },
                    ],
                    "footerCallback": function(row, data, start, end, display) {
                        var api = this.api(),
                            data;
                        // Remove the formatting to get integer data for summation
                        var intVal = function(i) {
                            return typeof i === 'string' ?
                                i.replace(/[\$,]/g, '') * 1 :
                                typeof i === 'number' ?
                                i : 0;
                        };
                        // Total over all pages
                        total = api
                            .column(2)
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                        // Update footer
                        $(api.column(2).footer()).html(total);
                    }
                });
            }

            function tbsksbayar(id) {
                var tdetail = $('#tbsksbayar').DataTable({
                    bInfo: false,
                    destroy: true,
                    bPaginate: false,
                    bLengthChange: false,
                    bFilter: false,
                    // "rowHeight": 'auto',      
                    order: false,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}akademik/modal-sks-ambil",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            id_krs: id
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
                            data: "nama_matakuliah",
                            orderable: false
                        },
                        {
                            data: "sks_matakuliah",
                            className: "text-center",
                            orderable: false
                        },
                        {
                            data: "smt_matakuliah",
                            className: "text-center",
                            orderable: false
                        },
                    ],
                    "footerCallback": function(row, data, start, end, display) {
                        var api = this.api(),
                            data;
                        // Remove the formatting to get integer data for summation
                        var intVal = function(i) {
                            return typeof i === 'string' ?
                                i.replace(/[\$,]/g, '') * 1 :
                                typeof i === 'number' ?
                                i : 0;
                        };
                        // Total over all pages
                        total = api
                            .column(2)
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                        // Update footer
                        $(api.column(2).footer()).html(total);
                    }
                });
            }

            table.on('click', '.acc[data-id], .cancelacc[data-id]', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var send_value = $(this).data('nilai');

                $.ajax({
                    url: "{{ config('setting.second_url') }}dekanat/ubahstatus-pengajuancutimahasiswa",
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
