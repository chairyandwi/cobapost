@extends('layout')

@section('css')
    <style>
        th,
        td {
            white-space: nowrap;
        }

        #btnExportPdf.dt-button {
            background: #f4511e;
            border-color: #f4511e;
            color: #fff;
        }

        #btnExportPdf.dt-button:hover {
            background: #e64a19;
            border-color: #e64a19;
        }

        .dataTables_length select {
            width: 90px;
            min-width: 90px;
            padding-right: 24px;
            text-align: left;
            text-align-last: left;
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
        <!-- Main content -->
        <section class="content">
            <div class="box">
                <div class="box-header with-border">
                    <h6 class="box-subtitle">Laporan Mahasiswa Terancam DO</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">
                                Laporan menampilkan mahasiswa yang berada di 1 tahun terakhir masa studi (7 tahun),
                                dihitung sejak tanggal diterima dan sudah memperhitungkan cuti.
                            </p>
                        </div>
                    </div>

                    <div class="box-header no-border">
                        <div class="row">
                            <div class="col-sm-3">
                                <label for="tahunakademik_do">Periode (Tahun | Semester)</label>
                                <div class="form-group">
                                    <select class="form-control" name="tahunakademik_do" id="tahunakademik_do">
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <label for="filter_prodi">Filter Prodi</label>
                                <select class="form-control" id="filter_prodi">
                                    <option value="">Semua</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mb-2">
                        <button type="button" class="btn btn-sm btn-danger" id="btnExportPdf">
                            <i class="ti-printer"></i> Export PDF
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table id="tblTerancamDo" class="table table-hover table-sm text-nowrap" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Program Studi</th>
                                    <th>Tahun Angkatan</th>
                                    <th>Status</th>
                                    <th>Dosen Pembimbing Akademik</th>
                                    <th>Tanggal Diterima</th>
                                    <th>Total Cuti (Semester)</th>
                                    <th>Batas Awal Terancam</th>
                                    <th>Batas Akhir Studi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
                <!-- /.box-body -->
            </div>
        </section>
        <!-- /.content -->
    </div>
@endsection

@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            var sessionTahun = "{{ $session_tahun }}";
            var sessionSemester = "{{ $session_semester }}";

            function loadTahunAkademik() {
                $('#tahunakademik_do').html('<option value="" selected>Memuat periode...</option>');
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/select-tahunakademik",
                    dataType: 'json',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        search: ''
                    },
                    success: function(result) {
                        var list = (result && Array.isArray(result.data)) ? result.data : [];
                        var select = document.getElementById('tahunakademik_do');
                        if (!select) {
                            return;
                        }
                        select.options.length = 0;
                        select.add(new Option('-- Pilih Periode --', '', true, true));

                        for (var i = 0; i < list.length; i++) {
                            var item = list[i];
                            if (!item || !item.text) {
                                continue;
                            }
                            // Expect format: "2025/2026 Ganjil" or "2025/2026 Genap"
                            var match = String(item.text).match(/(\d{4})\/(\d{4})\s+(Ganjil|Genap)/i);
                            if (!match) {
                                continue;
                            }
                            var tahun = match[1];
                            var semester = (match[3].toLowerCase() === 'ganjil') ? '1' : '2';
                            var value = tahun + '|' + semester;
                            select.add(new Option(item.text, value, false, false));
                        }

                        if (sessionTahun && sessionSemester) {
                            select.value = sessionTahun + '|' + sessionSemester;
                        } else if (select.options.length > 1) {
                            select.selectedIndex = 1;
                        }

                        if (window.jQuery && jQuery.fn && jQuery.fn.select2) {
                            var $select = jQuery(select);
                            if ($select.data('select2')) {
                                $select.select2('destroy');
                            }
                            $select.removeClass('select2-hidden-accessible');
                            $select.next('.select2').remove();
                        }

                        reloadTable(select.value);
                    },
                    error: function() {
                        var fallback = (sessionTahun && sessionSemester) ?
                            '<option value="' + sessionTahun + '|' + sessionSemester + '" selected>' + sessionTahun +
                            ' | ' + sessionSemester + '</option>' :
                            '<option value="" selected disabled>-- Pilih Periode --</option>';
                        $('#tahunakademik_do').html(fallback);
                        reloadTable($('#tahunakademik_do').val());
                    }
                })
            }

            function reloadTable(val) {
                var parts = (val || '0|0').split('|');
                var tahun = parts[0];
                var semester = parts[1];

                var table = $("#tblTerancamDo").DataTable({
                    destroy: true,
                    dom: 'l<br>Bfrtip',
                    buttons: ['copy', 'csv', 'excel'],
                    lengthMenu: [10, 20, 50, 100],
                    pageLength: 10,
                    processing: true,
                    lengthChange: true,
                    searching: true,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}akademik/laporan-terancam-do",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            tahun: tahun,
                            semester: semester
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
                            data: 'nama_program_studi'
                        },
                        {
                            data: 'tahun_angkatan'
                        },
                        {
                            data: 'status_mahasiswa'
                        },
                        {
                            data: 'dosen_pembimbing_akademik',
                            defaultContent: '-'
                        },
                        {
                            data: 'tanggal_diterima'
                        },
                        {
                            data: 'total_cuti_semester'
                        },
                        {
                            data: 'batas_awal_terancam'
                        },
                        {
                            data: 'batas_akhir_studi'
                        }
                    ],
                    order: []
                });

                $('#btnExportPdf').off('click').on('click', function() {
                    if (tahun === '0' || semester === '0') {
                        showToastr('error', 'Error!', 'Pilih tahun akademik terlebih dahulu.');
                        return;
                    }
                    var url = "{{ route('cetak_lap_terancam_do_pdf') }}" + "?tahun=" + tahun +
                        "&semester=" + semester;
                    window.open(url, '_blank');
                });

                if (table.buttons && table.buttons().container().length) {
                    $('#btnExportPdf').addClass('dt-button');
                }

                function escapeRegex(text) {
                    return text.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                }

                function refreshFilterOptions() {
                    var data = table.rows().data().toArray();
                    var prodi = data.map(function(row) { return row.nama_program_studi; });
                    var current = $('#filter_prodi').val();
                    $('#filter_prodi').empty().append('<option value="">Semua</option>');
                    Array.from(new Set(prodi)).sort().forEach(function(val) {
                        if (val === null || val === undefined || val === '') {
                            return;
                        }
                        $('#filter_prodi').append('<option value="' + val + '">' + val + '</option>');
                    });
                    if (current) {
                        $('#filter_prodi').val(current);
                    }
                }

                table.on('xhr.dt', function() {
                    refreshFilterOptions();
                });

                table.on('draw.dt', function() {
                    if ($('#filter_prodi option').length <= 1) {
                        refreshFilterOptions();
                    }
                });

                $('#filter_prodi').off('change').on('change', function() {
                    var val = $(this).val();
                    table.column(3).search(val ? '^' + escapeRegex(val) + '$' : '', true, false).draw();
                });

            }

            $('#tahunakademik_do').on('change', function() {
                reloadTable($(this).val());
            });

            loadTahunAkademik();
        });
    </script>
@endsection
