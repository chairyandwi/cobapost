@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Laporan Nilai Per Mata Kuliah</h3>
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
                    <h6 class="box-subtitle">Melihat laporan nilai per mata kuliah</h6>
                </div>
                <div class="box-body">
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    <div class="box">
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
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Pilih mata kuliah untuk mencetak laporan nilai sesuai kelas yang diampu.</p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mb-2">
                        <form id="batchForm" method="POST" action="{{ route('dsn_cetak_lap_nilai_matkul_batch') }}">
                            @csrf
                            <input type="hidden" name="ids" id="batchIds" value="">
                            <button type="button" class="btn btn-sm btn-warning" id="btnBatch">
                                <i class="fa fa-file-archive-o"></i> Cetak Batch (ZIP)
                            </button>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table id="tbnilaimatkul" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th style="width:40px;"><input type="checkbox" id="checkAll" class="minimal"></th>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Mata Kuliah</th>
                                    <th>Kelas</th>
                                    <th>SKS</th>
                                    <th>Program Studi</th>
                                    <th>Peserta</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";

            var tahun = $('#tahun').val();
            var semester = $('#semester').val();
            var kode_prodi = $('#kode_prodi').val();
            var tipe = $('#tipe').val();
            var kode_dosen = $('#kode_dosen').val();

            $("#tbnilaimatkul").DataTable({
                destroy: true,
                dom: 'l<br>Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel'
                ],
                pageLength: 10,
                processing: true,
                lengthChange: true,
                orderable: false,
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
                        orderable: false,
                        render: function(data, type, full) {
                            var idKelas = full.id_kelas || full.id_tawar || full.id_kelas_mhs || full.id_kelas_kuliah || '';
                            return '<input type="checkbox" class="row-check minimal" value="' + idKelas + '">';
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
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, full) {
                            var idKelas = full.id_kelas || full.id_tawar || full.id_kelas_mhs || full.id_kelas_kuliah || '';
                            return '<button class="btn btn-xs btn-warning" onclick="cetakLaporan(\'' + idKelas +
                                '\')"><i class="fa fa-print"></i> Cetak</button>';
                        }
                    }
                ],
                order: [],
                drawCallback: function() {
                    if (typeof $.fn.iCheck === 'function') {
                        $('#checkAll').iCheck({
                            checkboxClass: 'icheckbox_minimal-blue'
                        });
                        $('.row-check').iCheck({
                            checkboxClass: 'icheckbox_minimal-blue'
                        });
                    }
                }
            });
        });

        function cetakLaporan(id_kelas) {
            if (!id_kelas) {
                if (typeof showToastr === 'function') {
                    showToastr('error', 'Error!', 'ID kelas tidak ditemukan.');
                } else {
                    alert('ID kelas tidak ditemukan.');
                }
                return;
            }
            var link = "{{ url('dosen/cetak/laporan-nilai-matkul') }}/" + id_kelas;
            window.open(link, '_blank').focus();
        }

        $(document).on('change ifChanged', '#checkAll', function(e) {
            var isChecked = $(this).is(':checked');
            if (typeof $.fn.iCheck === 'function') {
                if (isChecked) {
                    $('.row-check').iCheck('check');
                } else {
                    $('.row-check').iCheck('uncheck');
                }
            } else {
                $('.row-check').prop('checked', isChecked);
            }
        });

        $(document).on('click', '#btnBatch', function() {
            var ids = $('.row-check:checked').map(function() {
                return this.value;
            }).get();
            if (!ids.length) {
                if (typeof showToastr === 'function') {
                    showToastr('error', 'Error!', 'Pilih minimal satu kelas untuk batch.');
                } else {
                    alert('Pilih minimal satu kelas untuk batch.');
                }
                return;
            }
            $('#batchIds').val(ids.join(','));
            $('#batchForm').submit();
        });
    </script>
@endsection
