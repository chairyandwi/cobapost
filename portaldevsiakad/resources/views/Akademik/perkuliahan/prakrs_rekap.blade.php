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
                                <li class="breadcrumb-item active" aria-current="page">{{ $child_breadcrumb }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h6 class="box-subtitle">Filter wajib: tahun, semester, program studi.</h6>
                </div>
                <div class="box-body">
                    <input type="hidden" id="default_tahun" value="{{ $session_tahun }}">
                    <input type="hidden" id="default_semester" value="{{ $session_semester }}">
                    <input type="hidden" id="default_tahun_label" value="{{ $session_nama_tahunakademik }}">

                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="filter_tahun">Tahun Akademik</label>
                                <select id="filter_tahun" class="form-control">
                                    <option value="">Pilih Tahun</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="filter_semester">Semester</label>
                                <select id="filter_semester" class="form-control">
                                    <option value="">Pilih Semester</option>
                                    <option value="1">Ganjil (1)</option>
                                    <option value="2">Genap (2)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="filter_prodi">Program Studi</label>
                                <select id="filter_prodi" class="form-control">
                                    <option value="">Pilih Program Studi</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3 d-flex align-items-end">
                            <div class="form-group mb-0">
                                <button id="btn_tampilkan" class="btn btn-primary">Tampilkan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <div class="box-header with-border">
                    <div class="d-flex align-items-center">
                        <h6 class="box-subtitle mb-0">Rekap minat PRA KRS (urut minat terbanyak).</h6>
                        <div class="ml-auto">
                            <button id="btn_export_pdf" class="btn btn-outline-primary btn-sm mr-1">Export PDF</button>
                            <button id="btn_export_excel" class="btn btn-outline-success btn-sm">Export Excel</button>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table id="tbprakrs_rekap" class="table table-sm table-bordered table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Matakuliah</th>
                                    <th>Kelas</th>
                                    <th>Prodi</th>
                                    <th>SMT</th>
                                    <th>SKS</th>
                                    <th>Minat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="modal fade" id="modal_detail_prakrs" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Detail Mahasiswa Minat PRA KRS</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table id="tbprakrs_detail" class="table table-sm table-bordered table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Prodi</th>
                                    <th>Kelas</th>
                                    <th>Waktu Booking</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer text-right">
                    <button type="button" class="btn btn-rounded btn-warning btn-outline" data-dismiss="modal">
                        <i class="fa fa-times"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            var tableRekap = null;
            var tableDetail = null;
            var prodiMap = {};
            var prodiFakultasMap = {};
            var fakultasMap = {};

            function showError(msg) {
                if (typeof showToastr === 'function') {
                    showToastr('error', 'Error!', msg);
                } else {
                    alert(msg);
                }
            }

            function loadProdi() {
                return $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampilprogramstudi",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    }
                }).done(function(result) {
                    var s = '<option value="">Pilih Program Studi</option>';
                    for (var i = 0; i < result.length; i++) {
                        var item = result[i];
                        prodiMap[item.kode_program_studi] = item.nama_program_studi;
                        prodiFakultasMap[item.kode_program_studi] = item.kode_fakultas;
                        s += '<option value="' + item.kode_program_studi + '">' + item.nama_program_studi +
                            '</option>';
                    }
                    $('#filter_prodi').html(s);
                });
            }

            function loadFakultas() {
                return $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampilfakultas",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    }
                }).done(function(result) {
                    for (var i = 0; i < result.length; i++) {
                        var item = result[i];
                        fakultasMap[item.kode_fakultas] = item.nama_fakultas;
                    }
                });
            }

            function loadTahun() {
                return $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampil-tahunajaran",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    }
                }).done(function(result) {
                    var mapTahun = {};
                    for (var i = 0; i < result.length; i++) {
                        var item = result[i];
                        var tahunKey = item.tahun;
                        if (!mapTahun[tahunKey]) {
                            mapTahun[tahunKey] = item.tahun_akademik || item.tahun;
                        }
                    }
                    var s = '<option value="">Pilih Tahun</option>';
                    Object.keys(mapTahun).sort().forEach(function(key) {
                        s += '<option value="' + key + '">' + mapTahun[key] + '</option>';
                    });
                    $('#filter_tahun').html(s);
                });
            }

            function setDefaultFilter() {
                var defTahun = $('#default_tahun').val();
                var defSemester = $('#default_semester').val();
                if (defTahun) {
                    $('#filter_tahun').val(defTahun);
                }
                if (defSemester) {
                    $('#filter_semester').val(defSemester);
                }
            }

            function getFilters() {
                return {
                    tahun: $('#filter_tahun').val(),
                    semester: $('#filter_semester').val(),
                    kode_prodi: $('#filter_prodi').val()
                };
            }

            function validateFilters() {
                var f = getFilters();
                if (!f.tahun) {
                    showError('Tahun akademik wajib dipilih.');
                    return false;
                }
                if (!f.semester) {
                    showError('Semester wajib dipilih.');
                    return false;
                }
                if (!f.kode_prodi) {
                    showError('Program studi wajib dipilih.');
                    return false;
                }
                return true;
            }

            function initTableRekap() {
                tableRekap = $("#tbprakrs_rekap").DataTable({
                    destroy: true,
                    pageLength: 50,
                    processing: true,
                    lengthChange: false,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}akademik/pra-krs/rekap",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: function(d) {
                            var f = getFilters();
                            d.tahun = f.tahun;
                            d.semester = f.semester;
                            d.kode_prodi = f.kode_prodi;
                        },
                        dataSrc: ""
                    },
                    columns: [{
                            data: null,
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'kode_matakuliah'
                        },
                        {
                            data: 'nama_matakuliah'
                        },
                        {
                            data: 'nama_kelas',
                            render: function(data) {
                                return data ? data : '-';
                            }
                        },
                        {
                            data: 'kode_program_studi',
                            render: function(data) {
                                return prodiMap[data] || data || '-';
                            }
                        },
                        {
                            data: 'smt_matakuliah'
                        },
                        {
                            data: 'sks_matakuliah'
                        },
                        {
                            data: 'jumlah_minat'
                        },
                        {
                            data: null,
                            render: function() {
                                return '<button class="btn btn-xs btn-primary btn-detail">Detail</button>';
                            }
                        }
                    ],
                    order: []
                });

                $('#tbprakrs_rekap').on('click', '.btn-detail', function() {
                    var data = tableRekap.row($(this).parents('tr')).data();
                    if (!data || !data.id_tawar) {
                        showError('Data tidak valid.');
                        return;
                    }
                    loadDetail(data.id_tawar);
                });
            }

            function loadDetail(idTawar) {
                if (!validateFilters()) {
                    return;
                }
                var f = getFilters();
                $('#modal_detail_prakrs').modal('show');

                if (tableDetail) {
                    tableDetail.destroy();
                }

                tableDetail = $("#tbprakrs_detail").DataTable({
                    destroy: true,
                    pageLength: 50,
                    processing: true,
                    lengthChange: false,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}akademik/pra-krs/detail",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            tahun: f.tahun,
                            semester: f.semester,
                            kode_prodi: f.kode_prodi,
                            id_tawar: idTawar
                        },
                        dataSrc: ""
                    },
                    columns: [{
                            data: null,
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'nim'
                        },
                        {
                            data: 'nama_mahasiswa'
                        },
                        {
                            data: null,
                            render: function(row) {
                                return row.nama_program_studi || prodiMap[row.kode_program_studi] || row
                                    .kode_program_studi || '-';
                            }
                        },
                        {
                            data: 'nama_kelas',
                            render: function(data) {
                                return data ? data : '-';
                            }
                        },
                        {
                            data: 'created_at'
                        }
                    ],
                    order: []
                });
            }

            function getRekapRows() {
                if (!tableRekap) {
                    return [];
                }
                return tableRekap.rows({
                    search: 'applied'
                }).data().toArray();
            }

            function buildExportHtml(rows, filters) {
                var title = '** LAPORAN PRA KRS **';
                var prodiLabel = prodiMap[filters.kode_prodi] || filters.kode_prodi || '-';
                var kodeFakultas = prodiFakultasMap[filters.kode_prodi] || '';
                var namaFakultas = fakultasMap[kodeFakultas] || '';
                var namaFakultasUpper = namaFakultas ? String(namaFakultas).toUpperCase() : '';
                var tahunText = $('#filter_tahun option:selected').text() || (filters.tahun || '-');
                var semesterText = (filters.semester === '1') ? 'Semester Ganjil' :
                    (filters.semester === '2') ? 'Semester Genap' : 'Semester';
                var semesterLabel = semesterText + ' ' + tahunText;
                var now = new Date();
                var printedAt = now.toLocaleString();
                var logoUrl = "{{ url('imageup45/logo_up.png') }}";
                var html = '' +
                    '<html>' +
                    '<head>' +
                    '<title>' + title + '</title>' +
                    '<style>' +
                    '@page{margin:18px 18px 18px 18px;}' +
                    '*{box-sizing:border-box;}' +
                    'body{font-family:"Courier New",monospace;font-size:11px;line-height:1.1;color:#000;}' +
                    'table{width:100%;border-collapse:collapse;}' +
                    '.header-line{border-bottom:1px solid #000;}' +
                    '.title{text-align:center;font-size:14px;margin-top:8px;margin-bottom:6px;}' +
                    '.meta-table td{padding:2px 2px;font-size:11px;}' +
                    '.report-table th,.report-table td{padding:4px 4px;vertical-align:top;word-wrap:break-word;border:1px solid #000;font-size:11px;}' +
                    '.center{text-align:center;}' +
                    '</style>' +
                    '</head>' +
                    '<body>' +
                    '<table border="0" rules="all0" style="width:100%;">' +
                    '<tr>' +
                    '<td style="padding-right:10px;width:80px;"><img src="' + logoUrl + '" style="width:80px;"></td>' +
                    '<td style="font-size:20px;padding-left:5px;font-weight:bold;">UNIVERSITAS PROKLAMASI 45' +
                    '<div style="font-size:20px;margin-top:2px;">FAKULTAS ' + namaFakultasUpper + '</div>' +
                    '<div class="header-line" style="font-size:10px;padding-bottom:3px;margin-top:-3px;">' +
                    'Jl. Proklamasi No. 1, Babarsari, Yogyakarta 55281. Telp : (0274) 485517, 485535. Fax : (0274) 486008' +
                    '</div>' +
                    '</td>' +
                    '</tr>' +
                    '</table>' +
                    '<div class="title"><span>' + title + '</span></div>' +
                    '<table class="meta-table" border="0" rules="all0" width="100%" style="margin-bottom:6px;">' +
                    '<tr>' +
                    '<td style="width:120px;">Semester</td><td style="width:8px;">:</td><td>' + semesterLabel + '</td>' +
                    '</tr>' +
                    '<tr>' +
                    '<td>Program Studi</td><td>:</td><td>' + prodiLabel + '</td>' +
                    '</tr>' +
                    '</table>' +
                    '<table class="report-table" border="1" rules="all">' +
                    '<thead>' +
                    '<tr>' +
                    '<td colspan="8" style="border-top:2px solid black;"></td>' +
                    '</tr>' +
                    '<tr>' +
                    '<td style="width:28px;text-align:center;">NO</td>' +
                    '<td style="width:90px;text-align:center;">KODE</td>' +
                    '<td style="padding-left:5px;">MATA KULIAH</td>' +
                    '<td style="width:70px;text-align:center;">KELAS</td>' +
                    '<td style="width:120px;text-align:center;">PRODI</td>' +
                    '<td style="width:40px;text-align:center;">SMT</td>' +
                    '<td style="width:40px;text-align:center;">SKS</td>' +
                    '<td style="width:50px;text-align:center;">MINAT</td>' +
                    '</tr>' +
                    '</thead>' +
                    '<tbody>';

                rows.forEach(function(r, i) {
                    var prodi = prodiMap[r.kode_program_studi] || r.kode_program_studi || '';
                    html += '<tr>' +
                        '<td style="text-align:center;">' + (i + 1) + '</td>' +
                        '<td style="text-align:center;">' + (r.kode_matakuliah || '') + '</td>' +
                        '<td style="padding-left:5px;">' + (r.nama_matakuliah || '') + '</td>' +
                        '<td style="text-align:center;">' + (r.nama_kelas || '-') + '</td>' +
                        '<td style="text-align:center;">' + prodi + '</td>' +
                        '<td style="text-align:center;">' + (r.smt_matakuliah || '') + '</td>' +
                        '<td style="text-align:center;">' + (r.sks_matakuliah || '') + '</td>' +
                        '<td style="text-align:center;">' + (r.jumlah_minat || 0) + '</td>' +
                        '</tr>';
                });

                html += '</tbody></table>' +
                    '<div style="float:right;margin-top:20px;">' +
                    '<table border="0" rules="all0" style="line-height:10px;font-family:Courier New;font-size:12px;">' +
                    '<tr><td>Yogyakarta, ' + now.toLocaleDateString() + '</td></tr>' +
                    '<tr><td>Bagian Akademik</td></tr>' +
                    '<tr><td style="height:60px;">&nbsp;</td></tr>' +
                    '<tr><td>__________________________</td></tr>' +
                    '</table>' +
                    '</div>' +
                    '</body></html>';
                return html;
            }

            function exportPdf() {
                var rows = getRekapRows();
                if (!rows.length) {
                    showError('Tidak ada data untuk diexport.');
                    return;
                }
                var f = getFilters();
                var html = buildExportHtml(rows, f);
                var win = window.open('', '_blank');
                win.document.open();
                win.document.write(html);
                win.document.close();
                win.focus();
                win.print();
            }

            function exportExcel() {
                if (!validateFilters()) {
                    return;
                }
                var f = getFilters();
                var url = "{{ url('akademik/perkuliahan/pra-krs/export-excel') }}" +
                    '?tahun=' + encodeURIComponent(f.tahun) +
                    '&semester=' + encodeURIComponent(f.semester) +
                    '&kode_prodi=' + encodeURIComponent(f.kode_prodi);
                window.location.href = url;
            }

            $('#btn_tampilkan').on('click', function() {
                if (!validateFilters()) {
                    return;
                }
                if (tableRekap) {
                    tableRekap.ajax.reload();
                } else {
                    initTableRekap();
                }
            });

            $('#btn_export_pdf').on('click', function() {
                exportPdf();
            });

            $('#btn_export_excel').on('click', function() {
                exportExcel();
            });

            $.when(loadProdi(), loadTahun(), loadFakultas()).done(function() {
                setDefaultFilter();
            });
        });
    </script>
@stop
