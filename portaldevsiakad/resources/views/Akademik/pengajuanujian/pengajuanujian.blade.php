@extends('layout')

@section('css')
    <style>
        th,
        td {
            white-space: nowrap;
        }

        td:has(.badge-success.w-100) {
            background-color: #e6f7e6 !important;
            font-weight: bold;
        }

        td span.badge-success.w-100 {
            font-size: 0px;
            padding: 0px;
        }
    </style>
@endsection

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Pengajuan Ujian (UTS/UAS)</h3>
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
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Penawaran mata kuliah yang ditampilkan di Semester
                                {{ $session_nama_tahunakademik }}</p>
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
                                    <th>No</th>
                                    <th>Pengajuan</th>
                                    <th>Matakuliah</th>
                                    <th>Prodi</th>
                                    <th>Smt</th>
                                    <th>Kelas</th>
                                    <th>Dosen</th>
                                    <th>Soal Ujian</th>
                                    <th>Tgl & Hari Ujian</th>
                                    <th>Waktu Ujian</th>
                                    <th>Ruang Ujian</th>
                                    <th>Pengawas Ujian</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>

                </div>
                <!-- /.box-body -->
            </div>

            {{-- modal yudisium --}}
            <div class="modal fade" id="modal_uts">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Pengajuan <b>UTS</b></h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_pengajuan_uts" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="text" name="eid4" id="eid4"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <textarea class="form-control" name="keterangan" id="keterangan"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline" id="btsubmituts"><i
                                        class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            {{-- modal UAS --}}
            <div class="modal fade" id="modal_uas">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Pengajuan <b>UAS</b></h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_pengajuan_uas" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="text" name="id_tawar_uas" id="id_tawar_uas"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <textarea class="form-control" name="keterangan_uas" id="keterangan_uas"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmituas"><i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            <div class="modal fade" id="modal_add">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Berita Acara Perkuliahan</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST">
                            <div class="modal-body">
                                <input class="form-control" type="hidden" name="id_tawar" id="id_tawar">
                                <div class="form-group row">
                                    <label class="col-form-label col-md-3">Date</label>
                                    <div class="col-md-9">
                                        <input class="form-control" type="date" name="tgl">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-form-label col-md-3">Materi Perkuliahan</label>
                                    <div class="col-md-9">
                                        <textarea rows="4" class="form-control" name="materi_makul" placeholder="Materi Perkuliahan"></textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-form-label col-md-3">Pertemuan Ke</label>
                                    <div class="col-md-5">
                                        <input class="form-control" type="number" name="pertemuan" id="pertemuan">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-form-label col-md-3">Peserta Hadir</label>
                                    <div class="col-md-5">
                                        <input class="form-control" type="number" name="peserta_hadir">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="example-time-input" class="col-sm-3 col-form-label">Jam Mulai</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="time" name="jam_mulai" id="jam_mulai">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="example-time-input" class="col-sm-3 col-form-label">Jam Selesai</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="time" name="jam_selesai" id="jam_selesai">
                                    </div>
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

            <div class="modal fade" id="modal_list">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">List Berita Acara Perkuliahan</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table id="tbba" class="table table-hover table-sm" width="100%">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Pertemuan</th>
                                            <th>Materi</th>
                                            <th>Peserta</th>
                                            <th>Jam Mulai</th>
                                            <th>Jam Selesai</th>
                                            {{-- <th>Aksi</th> --}}
                                        </tr>
                                    </thead>
                                </table>
                            </div>

                        </div>
                        <div class="modal-footer text-right">
                            <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                data-dismiss="modal">
                                <i class="fa fa-times"></i> Close
                            </button>
                            {{-- <button type="submit" class="btn btn-rounded btn-primary btn-outline" id="btsubmit">
                        <i class="ti-save-alt"></i> Save
                      </button> --}}
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>

            <div class="modal fade" id="modal_presensi">
                <form id="form_save_presensi" method="POST">
                    <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">

                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">List Mahasiswa Diampu</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span></button>
                            </div>

                            <div class="modal-body">
                                <input type="hidden" class="form-control" name="id_kls_presensi" id="id_kls_presensi">
                                <input type="hidden" class="form-control" name="pertemuan" id="pertemuan_presensi">
                                <div class="table-responsive">
                                    <table id="tblistmhs" class="table table-hover table-sm" width="100%">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>NIM</th>
                                                <th>Nama</th>
                                                <th>Aksi</th>
                                                <th>BantuNIM</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                            <div class="modal-footer text-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal">
                                    <i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsavepresensi">
                                    <i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                </form>
                <!-- /.modal-dialog -->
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


            var kode_prodi = $('#kode_prodi').val();
            var tahun = $('#tahun').val();
            var semester = $('#semester').val();
            var tipe = $('#tipe').val();
            var kode_dosen = $('#kode_dosen').val();

            var table = $("#tbmakulpenawaran").DataTable({
                destroy: true,
                dom: 'Blfrtip',
                buttons: [
                    'copy', 'csv', 'excel'
                ],
                // responsive: true,
                // autoWidth: false,
                pageLength: 10,
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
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
                    url: "{{ config('setting.second_url') }}akademik/pengajuanujian",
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
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        className: 'text-center',
                        data: 'ket_ujian'
                    },
                    {
                        data: null,
                        render: function(data, type, row, meta) {
                                return `<span>${row.nama_matakuliah}</span> | <b>${row.sks_matakuliah} SKS</b>`;
                        }
                    },
                    {
                        data: 'nama_program_studi'
                    },
                    {
                        className: 'text-center',
                        data: 'smt_matakuliah'
                    },
                    {
                        className: 'text-center',
                        data: 'nama_kelas'
                    },
                    {
                        className: 'text-center',
                        data: 'dosen1'
                    },
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            let keterangan = row.keterangan_ujian ? row.keterangan_ujian
                                .toLowerCase() : '';
                            let fileSoal = row.soal_ujian;

                            // Case 1: Online (UTS/UAS Online)
                            if (keterangan.includes('online')) {
                                return `<span class="badge badge-warning">Ujian Online</span>`;
                            }

                            // Case 2: Offline + soal sudah diupload
                            if (keterangan.includes('offline') && fileSoal) {
                                // return `<a href="javascript:void(0)" class="btn btn-sm btn-primary btn-download-soal"  data-filename="${fileSoal}" title="Download Soal Ujian"> <i class="glyphicon glyphicon-save"></i> Download</a>`;
                                const fileURL = `{{ url('soal_ujian') }}/${fileSoal}`;
                                return `<a href="${fileURL}" target="_blank" class="btn btn-sm btn-primary" download title="Download Soal Ujian"><i class="glyphicon glyphicon-save"></i> Download</a>`;
                            }

                            // Case 3: Offline + soal belum upload
                            if (keterangan.includes('offline') && !fileSoal) {
                                return `<span class="badge badge-danger">Belum Upload</span>`;
                            }

                            // Default fallback
                            return `<span class="text-muted">-</span>`;
                        }
                    },

                    // Kolom Tanggal
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            if (row.keterangan_ujian && row.keterangan_ujian.toLowerCase().includes(
                                    'online')) {
                                return `<span class="badge badge-success w-100 d-block"></span>`;
                            }
                            if (row.tgl_ujian && row.hari_ujian) {
                                return `<b>${row.tgl_ujian}</b> 
                                        <span class="badge badge-info">${row.hari_ujian}</span> | 
                                        <a href="#" class="text-danger btn-cancel-tanggal" data-id="${row.id_ujian}">
                                        <i class="fa fa-times"></i> Batal</a>`;
                            } else {
                                return `
                                    <input type="date" class="form-control form-control-sm input-tanggal" data-id="${row.id_ujian}" style="width: 160px; display: inline-block;">
                                    <span class="ml-2 badge badge-secondary label-hari" id="label-hari-${row.id_ujian}">-</span>
                                    <button class="btn btn-sm btn-success btn-simpan-tanggal" data-id="${row.id_ujian}" style="margin-left: 5px;">
                                        <i class="glyphicon glyphicon-floppy-saved"></i>
                                    </button>`;
                            }
                        }
                    },
                    // Kolom Jam
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            if (row.keterangan_ujian && row.keterangan_ujian.toLowerCase().includes(
                                    'online')) {
                                return '<span class="badge badge-success w-100 d-block"></span><label>UJIAN ONLINE</label>'; // kosongkan secara visual
                            }
                            if (row.jam_mulai_ujian && row.jam_selesai_ujian) {
                                return `${row.jam_mulai_ujian} - ${row.jam_selesai_ujian} | 
                                        <a href="#" class="text-danger btn-cancel-jam" data-id="${row.id_ujian}">
                                        <i class="fa fa-times"></i> Batal</a>`;
                            } else {
                                return `
                                    <input type="time" class="form-control form-control-sm input-jam" data-type="mulai" data-id="${row.id_ujian}" style="width: 110px; display: inline-block;" placeholder="Jam Mulai"> S/D
                                    <input type="time" class="form-control form-control-sm input-jam" data-type="selesai" data-id="${row.id_ujian}" style="width: 110px; display: inline-block;" placeholder="Jam Selesai">
                                    <button class="btn btn-sm btn-success btn-simpan-jam" data-id="${row.id_ujian}" style="margin-left: 5px;">
                                        <i class="glyphicon glyphicon-floppy-saved"></i>
                                    </button>`;
                            }
                        }
                    },
                    // Kolom Ruang
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            if (row.keterangan_ujian && row.keterangan_ujian.toLowerCase().includes(
                                    'online')) {
                                return '<span class="badge badge-success w-100 d-block"></span>'; // kosongkan
                            }
                            if (row.kode_ruang_ujian) {
                                return `<b>${row.kode_ruang_ujian}</b> | 
                                        <a href="#" class="text-danger btn-cancel-ruang" data-id="${row.id_ujian}">
                                        <i class="fa fa-times"></i> Batal</a>`;
                            } else {
                                return `
                                    <input type="text" class="form-control form-control-sm input-ruang" data-id="${row.id_ujian}" style="width: 110px;display: inline-block;" placeholder="Isi ruang">
                                    <button class="btn btn-sm btn-success mt-1 btn-simpan-ruang" data-id="${row.id_ujian}" style="margin-left: 5px;">
                                        <i class="glyphicon glyphicon-floppy-saved"></i>
                                    </button>`;
                            }
                        }
                    },
                    // Kolom Pengawas
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            if (row.keterangan_ujian && row.keterangan_ujian.toLowerCase().includes(
                                    'online')) {
                                return '<span class="badge badge-success w-100 d-block"></span>'; // kosongkan
                            }
                            if (row.id_pengawas) {
                                return `<b>${row.pengawas_ujian}</b> | 
                                        <a href="#" class="text-danger btn-cancel-pengawas" data-id="${row.id_ujian}">
                                        <i class="fa fa-times"></i> Batal</a>`;
                            } else {
                                return `<select class="form-control form-control-sm selectpengawas" style="width: 100%;" data-id="${row.id_ujian}"></select>
                                    <button class="btn btn-sm btn-success mt-1 btn-simpan-pengawas" data-id="${row.id_ujian}" style="margin-left: 5px;">
                                        <i class="glyphicon glyphicon-floppy-saved"></i>
                                    </button>`;
                            }
                        }
                    },

                ],
                order: []
            });

            $(document).on('click', '.btn-download-soal', function() {
                let filename = $(this).data('filename');

                $.ajax({
                    url: `{{ config('setting.second_url') }}akademik/soal-ujian/${filename}`,
                    method: 'GET',
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function(data, status, xhr) {
                        const blob = new Blob([data], {
                            type: xhr.getResponseHeader('content-type')
                        });
                        const link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = filename;
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    },
                    error: function() {
                        alert('Gagal mengunduh file.');
                    }
                });
            });

            let tanggalData = {};

            function getNamaHari(dateString) {
                const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const date = new Date(dateString);
                return days[date.getDay()];
            }

            $('#tbmakulpenawaran tbody').on('change', '.input-tanggal', function() {
                const id = $(this).data('id');
                const value = $(this).val();
                if (!value) return;

                const namaHari = getNamaHari(value);
                $(`#label-hari-${id}`).text(namaHari);
                tanggalData[id] = {
                    tanggal: value,
                    hari: namaHari
                };
            });

            $('#tbmakulpenawaran tbody').on('click', '.btn-simpan-tanggal', function() {
                const id = $(this).data('id');
                if (!tanggalData[id]) {
                    alert('Silakan pilih tanggal terlebih dahulu.');
                    return;
                }

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/update-hari-ujian",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_ujian: id,
                        tgl_ujian: tanggalData[id].tanggal,
                        hari: tanggalData[id].hari
                    },
                    success: function(response) {
                        showToastr('success', 'Berhasil!', 'Tanggal ujian berhasil disimpan.');
                        $('#tbmakulpenawaran').DataTable().ajax.reload(null, false);
                    },
                    error: function() {
                        showToastr('error', 'Gagal!',
                            'Terjadi kesalahan saat menyimpan tanggal.');
                    }
                });
            });
            $('#tbmakulpenawaran tbody').on('click', '.btn-cancel-tanggal', function() {
                const id = $(this).data('id');

                if (!confirm("Yakin ingin menghapus tanggal & hari ujian ini?")) return;

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/reset-tanggal-ujian",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_ujian: id
                    },
                    success: function(response) {
                        showToastr('success', 'Berhasil!',
                            'Tanggal dan hari ujian telah dibatalkan.');
                        $('#tbmakulpenawaran').DataTable().ajax.reload(null, false);
                    },
                    error: function() {
                        showToastr('error', 'Gagal!',
                            'Terjadi kesalahan saat membatalkan tanggal.');
                    }
                });
            });

            let waktuData = {}; // menyimpan nilai sementara

            $('#tbmakulpenawaran tbody').on('change', '.input-jam', function() {
                const id = $(this).data('id');
                const type = $(this).data('type');
                const value = $(this).val();

                if (!waktuData[id]) waktuData[id] = {};
                waktuData[id][type] = value;
            });

            $('#tbmakulpenawaran tbody').on('click', '.btn-simpan-jam', function() {
                const id = $(this).data('id');

                if (!waktuData[id] || !waktuData[id].mulai || !waktuData[id].selesai) {
                    alert('Silakan lengkapi jam mulai dan jam selesai!');
                    return;
                }

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/update-waktu-ujian",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_ujian: id,
                        jam_mulai: waktuData[id].mulai,
                        jam_selesai: waktuData[id].selesai
                    },
                    success: function(response) {
                        showToastr('success', 'Berhasil!', 'Waktu ujian berhasil disimpan.');
                        $('#tbmakulpenawaran').DataTable().ajax.reload(null, false);
                    },
                    error: function() {
                        showToastr('error', 'Gagal!',
                            'Terjadi kesalahan saat menyimpan waktu.');
                    }
                });
            });

            $('#tbmakulpenawaran tbody').on('click', '.btn-cancel-jam', function() {
                const id = $(this).data('id');

                if (!confirm("Yakin ingin menghapus jam ujian ini?")) return;

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/reset-jam-ujian",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_ujian: id
                    },
                    success: function(response) {
                        showToastr('success', 'Berhasil!', 'Jam Ujian telah dibatalkan.');
                        $('#tbmakulpenawaran').DataTable().ajax.reload(null, false);
                    },
                    error: function() {
                        showToastr('error', 'Gagal!',
                            'Terjadi kesalahan saat membatalkan Jam Ujian.');
                    }
                });
            });
            $('#tbmakulpenawaran tbody').on('click', '.btn-simpan-ruang', function() {
                const id = $(this).data('id');
                const ruang = $(`.input-ruang[data-id="${id}"]`).val();

                if (!ruang) {
                    alert("Kode ruang tidak boleh kosong.");
                    return;
                }

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/update-ruang-ujian",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_ujian: id,
                        kode_ruang_ujian: ruang
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            showToastr('success', 'Berhasil', 'Ruang ujian disimpan.');
                            $('#tbmakulpenawaran').DataTable().ajax.reload(null, false);
                        } else {
                            showToastr('error', 'Gagal', response.message);
                        }
                    },
                    error: function() {
                        showToastr('error', 'Error', 'Terjadi kesalahan saat menyimpan ruang.');
                    }
                });
            });

            $('#tbmakulpenawaran tbody').on('click', '.btn-cancel-ruang', function() {
                const id = $(this).data('id');

                if (!confirm("Yakin ingin menghapus ruang ujian ini?")) return;

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/reset-ruang-ujian",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_ujian: id
                    },
                    success: function(response) {
                        showToastr('success', 'Berhasil!', 'Ruang Ujian telah dibatalkan.');
                        $('#tbmakulpenawaran').DataTable().ajax.reload(null, false);
                    },
                    error: function() {
                        showToastr('error', 'Gagal!',
                            'Terjadi kesalahan saat membatalkan Ruang Ujian.');
                    }
                });
            });
            $('#tbmakulpenawaran tbody').on('click', '.btn-simpan-pengawas', function() {
                const id = $(this).data('id');
                const pengawas = $(`.selectpengawas[data-id="${id}"]`).val();

                if (!pengawas) {
                    alert("Kode pengawas tidak boleh kosong.");
                    return;
                }

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/update-pengawas-ujian",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_ujian: id,
                        id_pengawas: pengawas
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            showToastr('success', 'Berhasil', 'Pengawas ujian disimpan.');
                            $('#tbmakulpenawaran').DataTable().ajax.reload(null, false);
                        } else {
                            showToastr('error', 'Gagal', response.message);
                        }
                    },
                    error: function() {
                        showToastr('error', 'Error', 'Terjadi kesalahan saat menyimpan pengawas.');
                    }
                });
            });

            $('#tbmakulpenawaran tbody').on('click', '.btn-cancel-pengawas', function() {
                const id = $(this).data('id');

                if (!confirm("Yakin ingin membatalkan pengawas ujian ini?")) return;

                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/reset-pengawas-ujian",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id_ujian: id
                    },
                    success: function(response) {
                        showToastr('success', 'Berhasil!', 'Pengawas Ujian telah dibatalkan.');
                        $('#tbmakulpenawaran').DataTable().ajax.reload(null, false);
                    },
                    error: function() {
                        showToastr('error', 'Gagal!',
                            'Terjadi kesalahan saat membatalkan Pengawas Ujian.');
                    }
                });
            });
            table.on('draw', function () {
                $('.selectpengawas').select2({
                    allowClear: true,
                    placeholder: '-Select Pengawas-',
                    ajax: {
                        dataType: 'json',
                        url: "{{ config('setting.second_url') }}akademik/tampilpengawasujian",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        delay: 250,
                        data: function (params) {
                            return { search: params.term };
                        },
                        processResults: function (data) {
                            return {
                                results: data.data
                            };
                        }
                    }
                });
            });
            $(document).on('select2:select', '.selectpengawas', function(e){
                console.log("Selected pengawas:", e.params.data);
            });


            // show data edit
            table.on('click', '#bt_pengajuan_uts', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                $('#modal_uts').modal('show');
                $('#eid4').val(data['id_penawaran']);
                $("#" + data.trash).prop("checked", true)
            });
            // show data edit
            table.on('click', '#bt_pengajuan_uas', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                $('#modal_uas').modal('show');
                $('#id_tawar_uas').val(data['id_penawaran']);
                $("#" + data.trash).prop("checked", true)
            });
            // edit
            $('#form_pengajuan_uts').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                // Tambahkan session_nama
                form_data += '&session_nama=' + "{{ session('nama') }}";
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/edit-pengajuan_uts",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: form_data,
                    dataType: "json",
                    beforeSend: function() {
                        $("#btsubmituts").prop('disabled', true);
                    },
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                            table.ajax.reload();
                            $("#btsubmituts").prop('disabled', false);
                        } else if (data.success) {
                            $('#modal_uts').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_pengajuan_uts')[0].reset();
                            $("#btsubmituts").prop('disabled', false);
                        }
                    }
                })
            });
            // edit
            $('#form_pengajuan_uas').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                // Tambahkan session_nama
                form_data += '&session_nama=' + "{{ session('nama') }}";
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/edit-pengajuan_uas",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: form_data,
                    dataType: "json",
                    beforeSend: function() {
                        $("#btsubmituas").prop('disabled', true);
                    },
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                            table.ajax.reload();
                            $("#btsubmituas").prop('disabled', false);
                        } else if (data.success) {
                            $('#modal_uas').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_pengajuan_uas')[0].reset();
                            $("#btsubmituas").prop('disabled', false);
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
                            url: "{{ config('setting.second_url') }}akademik/hapus-pengajuan_uts",
                            type: 'GET',
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                id_ujian: id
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
                            url: "{{ config('setting.second_url') }}akademik/hapus-pengajuan_uas",
                            type: 'GET',
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                id_ujian: id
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
