@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Detail Transkip ICT</h3>
                </div>

            </div>
        </div>
        <!-- Main content -->
        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h6 class="box-subtitle">Nilai saat ini & nilai terbaik (Transkip ICT)</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <input class="form-control" type="hidden" name="nim" id="nim" value="{{ $nim }}">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">
                                Halaman ini merangkum nilai terbaik dari seluruh KHS. Anda bisa melakukan
                                <b>hitung ulang</b> untuk memastikan transkip sudah konsisten, lalu cetak.
                            </p>
                        </div>
                    </div>

                    <div class="row mb-10">
                        <div class="col-sm-12">
                            <div class="summary-card">
                                <div class="summary-item">
                                    <div class="summary-label">Nama Lengkap</div>
                                    <div class="summary-value" id="summary_nama">-</div>
                                </div>
                                <div class="summary-item">
                                    <div class="summary-label">NIM</div>
                                    <div class="summary-value" id="summary_nim">-</div>
                                </div>
                                <div class="summary-item">
                                    <div class="summary-label">Prodi</div>
                                    <div class="summary-value" id="summary_prodi">-</div>
                                </div>
                                <div class="summary-item">
                                    <div class="summary-label">Jenjang</div>
                                    <div class="summary-value" id="summary_jenjang">-</div>
                                </div>
                                <div class="summary-item">
                                    <div class="summary-label">Tahun Angkatan</div>
                                    <div class="summary-value" id="summary_angkatan">-</div>
                                </div>
                                <div class="summary-item highlight">
                                    <div class="summary-label">Total SKS</div>
                                    <div class="summary-value" id="summary_sks">-</div>
                                </div>
                                <div class="summary-item highlight">
                                    <div class="summary-label">IPK (Transkip ICT)</div>
                                    <div class="summary-value" id="summary_ipk">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="nav nav-tabs customtab2 tab-bordered" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#tab_transkrip" role="tab">
                                <span class="hidden-sm-up"><i class="ti-file"></i></span>
                                <span class="hidden-xs-down">Transkip ICT</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab_khs" role="tab">
                                <span class="hidden-sm-up"><i class="ti-list"></i></span>
                                <span class="hidden-xs-down">KHS Semua Semester</span>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab_transkrip" role="tabpanel">

                            <div class="row mb-10 mt-10">
                                <div class="col-sm-12">
                                    <button type="button" class="btn btn-info btn-sm" id="btn_generate" onclick="previewGenerate();">
                                        <i class="fa fa-refresh"></i> Hitung Ulang
                                    </button>
                                </div>
                            </div>
                    <div class="row mb-10" id="generate_alert" style="display:none;">
                        <div class="col-sm-12">
                            <div class="alert alert-warning mb-0" id="generate_info"></div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="table_current_ict">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Mata Kuliah</th>
                                    <th>SKS</th>
                                    <th id="col_nilai_title">Nilai Saat Ini</th>
                                    <th>Mutu</th>
                                    <th>Tahun/Smt</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

                    <div class="text-left">
                        <button type="button" class="btn btn-warning btn-sm float-left" onclick="cetak();">
                            <i class="fa fa-print"></i> Print
                        </button>
                    </div>
                        </div>
                        <div class="tab-pane" id="tab_khs" role="tabpanel">
                            <div class="table-responsive mt-10">
                                <table class="table table-bordered table-striped" id="table_khs_all">
                                    <thead class="bg-primary">
                                        <tr>
                                            <th>No</th>
                                            <th>Tahun</th>
                                            <th>Semester</th>
                                            <th>Kode</th>
                                            <th>Mata Kuliah</th>
                                            <th>SKS</th>
                                            <th>Nilai</th>
                                            <th>Mutu</th>
                                            <th>Kelas</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.box-body -->
                <iframe id="printff" name="printff" style="display: none;"></iframe>
            </div>

    </div>
    </section>
    <!-- /.content -->
    </div>
@endsection
@section('script-master')
    <style>
        .summary-card {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            padding: 14px;
            border-radius: 12px;
            background: #f8fbff;
            border: 1px solid #e2ecff;
        }
        .summary-item {
            padding: 10px 12px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #edf2ff;
        }
        .summary-item.highlight {
            background: #0d6efd0f;
            border-color: #cfe0ff;
        }
        .summary-label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 4px;
        }
        .summary-value {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
        }
        .tab-bordered {
            border: 1px solid #e5eaf5;
            border-radius: 8px;
            padding: 6px 8px;
            background: #f8fafc;
        }
        .tab-bordered .nav-link {
            border-radius: 6px;
        }
        @media (max-width: 992px) {
            .summary-card {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 576px) {
            .summary-card {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <script type="text/javascript">
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";
        var nim = "{{ $nim }}";

        function cetak(nim, tahunangkatan) {
            var nim = $('#nim').val();
            var link = "{{ url('akademik/cetak/cetaktranskipict') }}/" + nim;
            window.open(link, '_blank').focus();
        }

        var lastChanged = 0;
        function previewGenerate() {
            if (!bestRows.length) {
                return;
            }
            if (lastChanged > 0) {
                $('#generate_info').text('Ada perbedaan nilai ditemukan. Nilai terbaik sudah diterapkan pada tabel.');
                $('#generate_alert').show();
            } else {
                $('#generate_alert').hide();
            }
            $('#col_nilai_title').text('Nilai Terbaik');
            renderTable(bestRows, true);
        }

        var currentRows = [];
        var bestRows = [];
        function renderTable(rows, useBest) {
            var tampil = '';
            for (var i = 0; i < rows.length; i++) {
                var nilai = useBest ? rows[i].nilai_terbaik : rows[i].nilai_terbaru;
                var mutu = useBest ? rows[i].mutu_terbaik : rows[i].mutu_terbaru;
                var tahun = useBest ? rows[i].tahun_terbaik : rows[i].tahun_terbaru;
                var semester = useBest ? rows[i].semester_terbaik : rows[i].semester_terbaru;
                tampil += '<tr>' +
                    '<td>' + (i + 1) + '</td>' +
                    '<td>' + (rows[i].kode_matakuliah || '') + '</td>' +
                    '<td>' + (rows[i].nama_matakuliah || '') + '</td>' +
                    '<td>' + (rows[i].sks_matakuliah || '') + '</td>' +
                    '<td>' + (nilai || '-') + '</td>' +
                    '<td>' + (mutu || '-') + '</td>' +
                    '<td>' + (tahun || '-') + '/' + (semester || '-') + '</td>' +
                    '</tr>';
            }
            $('#table_current_ict tbody').html(tampil);
        }

        $(document).ready(function() {
            $('#detail_nim').text(nim);
            $.ajax({
                type: 'POST',
                dataType: "json",
                url: "{{ config('setting.second_url') }}akademik/get-transkipnilai",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                },
                success: function(info) {
                    if (info && info[0]) {
                        $('#detail_nama').text(info[0].nama_mahasiswa || '');
                        $('#detail_prodi').text(info[0].nama_program_studi || '');
                        $('#detail_jenjang').text(info[0].ket_pendidikan || 'Strata 1');
                        $('#summary_nama').text(info[0].nama_mahasiswa || '-');
                        $('#summary_nim').text(nim || '-');
                        $('#summary_prodi').text(info[0].nama_program_studi || '-');
                        $('#summary_jenjang').text(info[0].ket_pendidikan || 'Strata 1');
                        $('#summary_angkatan').text(info[0].tahun_angkatan || '-');
                    }
                }
            });
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/transkipict-preview",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                },
                success: function(result) {
                    var rows = result.data || [];
                    var changed = result.changed || 0;
                    currentRows = rows;
                    bestRows = rows;
                    var totalSks = 0;
                    var totalBobot = 0;
                    for (var i = 0; i < rows.length; i++) {
                        var sks = parseFloat(rows[i].sks_matakuliah || 0);
                        var mutuBest = parseFloat(rows[i].mutu_terbaik || 0);
                        totalSks += sks;
                        totalBobot += (sks * mutuBest);
                    }
                    var ipk = totalSks > 0 ? (totalBobot / totalSks) : 0;
                    $('#summary_sks').text(totalSks > 0 ? totalSks : '-');
                    $('#summary_ipk').text(totalSks > 0 ? ipk.toFixed(2) : '-');
                    $('#col_nilai_title').text('Nilai Saat Ini');
                    renderTable(currentRows, false);
                    lastChanged = changed;
                    $('#btn_generate').prop('disabled', false);
                    $('#generate_alert').hide();
                    if (changed === 0) {
                        // no-op
                    }
                }
            });

            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/khs-all",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                },
                success: function(rows) {
                    var tampil = '';
                    var lastPeriod = '';
                    var counter = 1;
                    var normalizeGrade = function(value) {
                        if (!value) {
                            return '';
                        }
                        var text = String(value).trim();
                        if (!text) {
                            return '';
                        }
                        // kosongkan nilai placeholder (contoh: 'a' atau nilai non-standar)
                        var upper = text.toUpperCase();
                        if (text === text.toLowerCase()) {
                            return '';
                        }
                        if (!/^(A|A-|B\+|B|B-|C\+|C|C-|D|E|T|K)$/.test(upper)) {
                            return '';
                        }
                        return upper;
                    };
                    for (var i = 0; i < rows.length; i++) {
                        var tahun = rows[i].tahun || '';
                        var semester = rows[i].semester || '';
                        var period = tahun + '/' + semester;
                        if (period !== lastPeriod) {
                            tampil += '<tr class="bg-light">' +
                                '<td colspan="9"><b>Periode: ' + period + '</b></td>' +
                                '</tr>';
                            lastPeriod = period;
                            counter = 1;
                        }
                        var nilai = normalizeGrade(rows[i].nilai_akhir_huruf);
                        tampil += '<tr>' +
                            '<td>' + counter + '</td>' +
                            '<td>' + tahun + '</td>' +
                            '<td>' + semester + '</td>' +
                            '<td>' + (rows[i].kode_matakuliah || '') + '</td>' +
                            '<td>' + (rows[i].nama_matakuliah || '') + '</td>' +
                            '<td>' + (rows[i].sks || '') + '</td>' +
                            '<td>' + nilai + '</td>' +
                            '<td>' + (nilai ? (rows[i].mutu || '') : '') + '</td>' +
                            '<td>' + (rows[i].nama_kelas || '') + '</td>' +
                            '</tr>';
                        counter++;
                    }
                    $('#table_khs_all tbody').html(tampil);
                }
            });
        });
    </script>
@stop

