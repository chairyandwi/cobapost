@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Perkuliahan</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Data Ijazah</li>
                                <li class="breadcrumb-item active" aria-current="page">Penomoran Dokumen</li>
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
                    <h6 class="box-subtitle">Melihat Data Penomoran Dokumen</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Melihat penomoran dokumen untuk data Ijazah.</p>
                        </div> <!-- end box-body-->
                    </div>
                    <div class="table-responsive">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-header no-border">
                            <div class="row">
                                <div class="col-sm-2">
                                    <label for="periodeyudisium">&emsp;&emsp;&emsp;Periode Yudisium :</label>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <select class="form-control" name="periodeyudisium" id="periodeyudisium">
                                        </select>
                                        <input class="form-control" type="hidden" name="tahun" id="tahun"
                                            value="{{ $session_tahun }}">
                                        <input class="form-control" type="hidden" name="semester" id="semester"
                                            value="{{ $session_semester }}">
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <label for="prgstudi">&emsp;&emsp;&emsp;Program Studi :</label>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <select class="form-control" name="programstudi" id="programstudi">
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <table id="tblnomordokumen" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Periode Yudisium</th>
                                    <th>Status Ijazah</th>
                                    <th>NIM</th>
                                    <th>Nama Mhs</th>
                                    <th>No. SK Yudisium</th>
                                    <th>Tgl SK Yudisium</th>
                                    <th>No. Ijazah</th>
                                    <th>Tgl Ijazah</th>
                                    <th>No. Transkrip</th>
                                    <th>Tgl Transkrip</th>
                                    <th>No. Ijazah Nasional (PISN)</th>
                                    <th>Tgl Pengambilan Ijazah</th>
                                    <th>Aksi</th>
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
            <div class="modal fade" id="modal_yudisium">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Penomoran SK Yudisium (<span id="editnim4"></span> | <span
                                    id="enama_mahasiswa4"></span>)</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_yudisium" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="eid4" id="eid4"
                                        placeholder="ID Kurikulum">
                                    <input class="form-control" type="text" name="enim4" id="enim4"
                                        placeholder="ID Kurikulum" readonly>
                                </div>
                                <div class="form-group">
                                    <label>No SK Yudisium</label>
                                    <input class="form-control" type="text" name="no_sk_yudisium4" id="no_sk_yudisium4"
                                        placeholder="No SK Yudisium">
                                </div>
                                <div class="form-group">
                                    <label>Tgl SK Yudisium</label>
                                    <input class="form-control" type="date" name="tgl_sk_yudisium4" id="tgl_sk_yudisium4"
                                        placeholder="Tgl SK Yudisium">
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmityudisiummhs"><i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            {{-- modal ijazah --}}
            <div class="modal fade" id="modal_ijazah">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Penomoran SK Ijazah (<span id="editnim"></span> | <span
                                    id="enama_mahasiswa"></span>)</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_ijazah" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="eid" id="eid"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="form-group">
                                    <label>No SK Ijazah</label>
                                    <input class="form-control" type="text" name="no_sk_ijazah" id="no_sk_ijazah"
                                        placeholder="No SK Ijazah">
                                </div>
                                <div class="form-group">
                                    <label>Tgl SK Ijazah</label>
                                    <input class="form-control" type="date" name="tgl_sk_ijazah" id="tgl_sk_ijazah"
                                        placeholder="Tgl SK Ijazah">
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmitijazahmhs"><i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            {{-- modal transkrip --}}
            <div class="modal fade" id="modal_transkrip">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Penomoran SK Transkrip (<span id="editnim5"></span> | <span
                                    id="enama_mahasiswa5"></span>)</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_transkrip" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="eid5" id="eid5"
                                        placeholder="ID Kurikulum">
                                    <input class="form-control" type="hidden" name="enim5" id="enim5"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="form-group">
                                    <label>No SK Transkrip</label>
                                    <input class="form-control" type="text" name="no_sk_transkrip5"
                                        id="no_sk_transkrip5" placeholder="No SK Transkrip">
                                </div>
                                <div class="form-group">
                                    <label>Tgl SK Transkrip</label>
                                    <input class="form-control" type="date" name="tgl_sk_transkrip5"
                                        id="tgl_sk_transkrip5" placeholder="Tgl SK Transkrip">
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmittranskripmhs"><i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            {{-- modal PISN --}}
            <div class="modal fade" id="modal_ijazah_nasional">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Penomoran Ijazah Nasional (PISN)<br>(<span id="editnim2"></span> |
                                <span id="enama_mahasiswa2"></span>)</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_ijazah_nasional" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="eid2" id="eid2"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="form-group">
                                    <label>No Ijazah Nasional (PISN)</label>
                                    <input class="form-control" type="text" name="no_ijazah_nasional"
                                        id="no_ijazah_nasional" placeholder="No Ijazah Nasional (PISN)">
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmitijazahnasionalmhs"><i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            {{-- modal Pengambilan Ijazah --}}
            <div class="modal fade" id="modal_pengambilan_ijazah">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Pengambilan Ijazah <br>(<span id="editnim3"></span> | <span
                                    id="enama_mahasiswa3"></span>)</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_pengambilan_ijazah" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="eid3" id="eid3"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="form-group">
                                    <label>Tgl Pengambilan Ijazah</label>
                                    <input class="form-control" type="date" name="tgl_pengambilan_ijazah"
                                        id="tgl_pengambilan_ijazah" placeholder="Tgl Pengambilan">
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmitpengambilanijazahmhs"><i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            {{-- modal yudisium --}}
            <div class="modal fade" id="modal_edit">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Edit Penomoran Dokumen (<span id="editnim6"></span> | <span
                                    id="enama_mahasiswa6"></span>)</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="eid6" id="eid6"
                                        placeholder="ID Kurikulum">
                                    <input class="form-control" type="text" name="enim6" id="enim6"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="form-group">
                                    <label>No SK Yudisium</label>
                                    <input class="form-control" type="text" name="no_sk_yudisium6"
                                        id="no_sk_yudisium6" placeholder="No SK Yudisium">
                                </div>
                                <div class="form-group">
                                    <label>Tgl SK Yudisium</label>
                                    <input class="form-control" type="date" name="tgl_sk_yudisium6"
                                        id="tgl_sk_yudisium6" placeholder="Tgl SK Yudisium">
                                </div>
                                <div class="form-group">
                                    <label>No SK Ijazah</label>
                                    <input class="form-control" type="text" name="no_sk_ijazah6" id="no_sk_ijazah6"
                                        placeholder="No SK Ijazah">
                                </div>
                                <div class="form-group">
                                    <label>Tgl SK Ijazah</label>
                                    <input class="form-control" type="date" name="tgl_sk_ijazah6" id="tgl_sk_ijazah6"
                                        placeholder="Tgl SK Ijazah">
                                </div>
                                <div class="form-group">
                                    <label>No SK Transkrip</label>
                                    <input class="form-control" type="text" name="no_sk_transkrip6"
                                        id="no_sk_transkrip6" placeholder="No SK Transkrip">
                                </div>
                                <div class="form-group">
                                    <label>Tgl SK Transkrip</label>
                                    <input class="form-control" type="date" name="tgl_sk_transkrip6"
                                        id="tgl_sk_transkrip6" placeholder="Tgl SK Transkrip">
                                </div>
                                <div class="form-group">
                                    <label>No Ijazah Nasional (PISN)</label>
                                    <input class="form-control" type="text" name="no_ijazah_nasional6"
                                        id="no_ijazah_nasional6" placeholder="No Ijazah Nasional (PISN)">
                                </div>
                                <div class="form-group">
                                    <label>Tgl Pengambilan Ijazah</label>
                                    <input class="form-control" type="date" name="tgl_pengambilan_ijazah6"
                                        id="tgl_pengambilan_ijazah6" placeholder="Tgl Pengambilan Ijazah">
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmiteditmhs"><i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            <div class="modal fade" id="modalRevisi" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Info Revisi Ijazah</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <form id="form_respon_ijazah" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <p id="catatan_ijazah_view"></p>
                                    <input class="form-control" type="hidden" name="nim_mhs_ijazah" id="nim_mhs_ijazah" placeholder="ID Kurikulum">
                                        <div class="form-group">
                                            <label>Beri Tanggapan</label>
                                            <textarea class="form-control" name="respon_admin_ijazah" id="respon_admin_ijazah"></textarea>
                                        </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary" id="btsubmitResponIjazah">Respon Tanggapan</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            </div>
                        </form>
                    </div>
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

        $(document).ready(function() {

            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";


            $('#nim').select2(); // Aktifkan Select2
            $('#dit').select2(); // Aktifkan Select2

            periodeyudisium();
            programstudi();

            function periodeyudisium() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampil-periodeyudisium",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].id_mreg + '"> ' + result[i]
                                .periode_akademik + ' - ' + result[i]
                                .nama_periode + ' (Yudisium:  ' + result[i]
                                .tgl_yudisium + ')</option>';
                        }
                        s = s + '<option value=""> Semua Periode</option>';
                        // console.log(result);
                        $('#periodeyudisium').html(s);
                        var thnn = $('#periodeyudisium').val();
                        var nama_program_studi = $('#programstudi').val();
                        tbnilai(thnn, nama_program_studi);
                    }
                })
            }

            function programstudi() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampilprogramstudi",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '';
                        for (i = 0; i < jml; i++) {
                            if (result[i].nama_program_studi != "Universitas") {
                                s = s + '<option value="' + result[i].nama_program_studi +
                                    '"> ' + result[i]
                                    .nama_program_studi + '</option>';
                            }
                        }
                        var s = s + '<option value="">Semua Program Studi</option>';
                        // console.log(result);
                        $('#programstudi').html(s);
                        var thnn = $('#periodeyudisium').val();
                        var nama_program_studi = $('#programstudi').val();
                        tbnilai(thnn, nama_program_studi);
                    }
                })
            }
            $('#programstudi').on('change', function(event) {
                var thnn = $('#periodeyudisium').val();
                var nama_program_studi = $('#programstudi').val();
                tbnilai(thnn, nama_program_studi);

            });


            $('#periodeyudisium').on('change', function(event) {
                var thnn = $('#periodeyudisium').val();
                var nama_program_studi = $('#programstudi').val();
                tbnilai(thnn, nama_program_studi);

            });
            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                url: "{{ config('setting.second_url') }}akademik/select_mahasiswa_yudisium",
                success: function(result) {
                    $('#nim').empty().append('<option value="">-- Pilih Mahasiswa --</option>');
                    if (result && result.data && Array.isArray(result.data)) {
                        $.each(result.data, function(index, mahasiswa) {
                            $('#nim').append('<option value="' + mahasiswa.nim + '">' +
                                mahasiswa.nim + ' - ' + mahasiswa.nama_mahasiswa +
                                '</option>');
                        });
                    } else {
                        alert("Data mahasiswa tidak ditemukan.");
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                    alert("Terjadi kesalahan saat mengambil data mahasiswa.");
                }
            });

            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                url: "{{ config('setting.second_url') }}akademik/select_mahasiswa_yudisium",
                success: function(result) {
                    $('#dit').empty().append('<option value="">-- Pilih Mahasiswa --</option>');
                    if (result && result.data && Array.isArray(result.data)) {
                        $.each(result.data, function(index, mahasiswa) {
                            $('#dit').append('<option value="' + mahasiswa.nim + '">' +
                                mahasiswa.nim + ' - ' + mahasiswa.nama_mahasiswa +
                                '</option>');
                        });
                    } else {
                        alert("Data mahasiswa tidak ditemukan.");
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                    alert("Terjadi kesalahan saat mengambil data mahasiswa.");
                }
            });

            function tampilperiodeyudisium() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampil-periodeyudisium",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '<option value="">-Pilih-</option>';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].id_mreg + '"> ' + result[i]
                                .periode_akademik + ' - ' + result[i]
                                .nama_periode + ' (Yudisium:  ' + result[i]
                                .tgl_yudisium + ')</option>';
                        }
                        // console.log(result);
                        $('#id_yudisium').html(s);
                    }
                })
            }
            tampilperiodeyudisium();

            function edittampilperiodeyudisium() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}akademik/tampil-periodeyudisium",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '<option value="">-Pilih-</option>';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].id_mreg + '"> ' + result[i]
                                .periode_akademik + ' - ' + result[i]
                                .nama_periode + ' (Yudisium:  ' + result[i]
                                .tgl_yudisium + ')</option>';
                        }
                        // console.log(result);
                        $('#eid_yudisium').html(s);
                    }
                })
            }
            edittampilperiodeyudisium();
            var table;

            function formatTanggal(dateString) {
                if (!dateString) return '-'; // Jika tidak ada data, tampilkan "-"

                var dateObj = new Date(dateString);
                if (isNaN(dateObj)) return dateString; // Jika bukan tanggal valid, tampilkan data asli

                var options = {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                };
                return dateObj.toLocaleDateString('id-ID', options);
            }

            function tbnilai(thn, nama_prodinya) {
                var tahun = $('#tahun').val();
                // var semester = $('#semester').val();
                table = $("#tblnomordokumen").DataTable({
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
                        url: "{{ config('setting.second_url') }}akademik/tampil_nomordokumen",
                        data: {
                            // nim: nim,
                            tahun: tahun,
                            nama_prodinya: nama_prodinya,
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
                            data: 'periode_akademik',
                            defaultContent: '-'
                        },
                        {
                            data: 'status_ijazah',
                            render: function(data, type, row) {
                                if (data === 'revisi') {
                                     let infoRevisi = '<a href="javascript:void(0)" class="btn btn-xs btn-danger bt-info-revisi" ' +
                                                        'data-nim="'+row.nim_mhs+'" ' +
                                                        'data-catatan="'+(row.catatan_ijazah ?? '')+'">' +
                                                        '<i class="ti-info-alt"></i> Revisi</a> <button type="button" class="btn btn-primary btn-xs float-left" onclick="cetakijazah(this);" ' +'data-nim="' + row.nim_mhs + '">' +'<i class="ti-printer"></i> Preview</button>';

                                    if (row.respon_admin_ijazah) {
                                        // Sudah direspon admin → Info Revisi + Centang
                                        let ceklist = '<span class="badge badge-success ml-1"><i class="ti-check"></i> Sudah Direspon</span>';
                                        return ceklist;
                                    } else {
                                        // Belum direspon admin → hanya Info Revisi
                                        return infoRevisi;
                                    }
                                }
                                if (data === 'acc') {
                                    return '<span class="badge badge-success"> <i class="ti-check"></i></span> ' +'<button type="button" class="btn btn-primary btn-xs float-left" onclick="cetakijazah(this);" ' +'data-nim="' + row.nim_mhs + '">' +'<i class="ti-printer"></i> Cetak</button>';
                                }
                                if (data === 'revisi' && row.respon_admin_ijazah) {
                                    return '<a href="javascript:void(0)" class="btn btn-xs btn-warning bt-info-revisi" data-nim="'+row.nim_mhs+'" data-catatan="'+(row.catatan_ijazah ?? '')+'">' +
                                                '<i class="ti-info-alt"></i> Sudah Perbaikan</a>';
                                }
                                return '<a href="javascript:void(0)" class="btn btn-xs btn-danger bt-info-revisi" ' +
                                                        'data-nim="'+row.nim_mhs+'" ' +
                                                        'data-catatan="'+(row.catatan_ijazah ?? '')+'">' +
                                                        '<i class="ti-info-alt"></i> Revisi</a> <button type="button" class="btn btn-primary btn-xs float-left" onclick="cetakijazah(this);" ' +'data-nim="' + row.nim_mhs + '">' +'<i class="ti-printer"></i> Preview</button>';
                            }
                        },

                        {
                            data: 'nim',
                            defaultContent: '-'
                        },
                        {
                            data: 'nama_mahasiswa',
                            defaultContent: '-'
                        },
                        {
                            data: 'no_sk_yudisium',
                            render: function(data, type, row) {
                                if (data) {
                                    return data; // Jika sudah ada data, tampilkan data tersebut
                                }
                                if (!row.no_sk_yudisium && !row.tgl_sk_yudisium) {
                                    return '<a href="javascript:void(0)" class="btn btn-xs btn-warning" id="bt_sk_yudisium" data-toggle="tooltip" data-original-title="Edit">' +
                                        '<i class="ti-marker-alt"></i> Input SK Yudisium</a>';
                                }
                                return '-';
                            }
                        },
                        {
                            data: 'tgl_sk_yudisium',
                            render: function(data) {
                                return formatTanggal(data);
                            }
                        },
                        {
                            data: 'nomor_ijazah',
                            render: function(data, type, row) {
                                if (data) {
                                    return data; // Jika sudah ada data, tampilkan data tersebut
                                } else if (!row.nomor_ijazah) {
                                    return '<a href="javascript:void(0)" class="btn btn-xs btn-warning" id="bt_sk_ijazah" data-toggle="tooltip" data-original-title="Edit">' +
                                        '<i class="ti-marker-alt"></i> Input SK Ijazah</a>';
                                }
                                return '-';
                            }
                        },
                        {
                            data: 'tgl_ijazah',
                            render: function(data) {
                                return formatTanggal(data);
                            }
                        },
                        {
                            data: 'no_transkrip',
                            render: function(data, type, row) {
                                if (data) {
                                    return data; // Jika sudah ada data, tampilkan data tersebut
                                } else if (!row.no_transkrip) {
                                    return '<a href="javascript:void(0)" class="btn btn-xs btn-warning" id="bt_sk_transkrip" data-toggle="tooltip" data-original-title="Edit">' +
                                        '<i class="ti-marker-alt"></i> Input SK Transkrip</a>';
                                }
                                return '-';
                            }
                        },
                        {
                            data: 'tgl_tanskrip',
                            render: function(data) {
                                return formatTanggal(data);
                            }
                        },
                        {
                            data: 'no_ijazah_nasional',
                            render: function(data, type, row) {
                                if (data) {
                                    return data; // Jika sudah ada data, tampilkan data tersebut
                                } else if (!row.no_ijazah_nasional) {
                                    return '<a href="javascript:void(0)" class="btn btn-xs btn-warning" id="bt_ijazah_nasional" data-toggle="tooltip" data-original-title="Edit">' +
                                        '<i class="ti-marker-alt"></i> Input PISN</a>';
                                }
                                return '-';
                            }
                        },
                        {
                            data: 'tgl_pengambilan_ijazah',
                            render: function(data, type, row) {
                                if (data) {
                                    return formatTanggal(
                                    data); // Jika sudah ada data, tampilkan data tersebut
                                } else if (row.no_ijazah_nasional) {
                                    return '<a href="javascript:void(0)" class="btn btn-xs btn-warning" id="bt_pengambilan_ijazah" data-toggle="tooltip" data-original-title="Edit">' +
                                        '<i class="ti-marker-alt"></i> Input Pengambilan Ijazah</a>';
                                }
                                return '-';
                            }
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                if (!full) return '-';
                                return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit">' +
                                    '<i class="ti-marker-alt"></i></a> | ' +
                                    '<a href="javascript:void(0)" class="text-danger del" data-id="' +
                                    (
                                        full.id || '') +
                                    '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                            }
                        }
                    ],
                    order: []
                });

                $(document).on('click', '.bt-info-revisi', function() {
                    var catatan = $(this).data('catatan');
                    var nim = $(this).data('nim');
                    $('#nim_mhs_ijazah').val(nim);
                    $('#modalRevisi #catatan_ijazah_view').text('Revisi : '+catatan || '(Tidak ada catatan)');
                    $('#modalRevisi').modal('show');
                });

                // show data edit
                table.on('click', '#bt_edit', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_edit').modal('show');
                    $('#eid6').val(data['id']);
                    $('#editnim6').html(data['nim']);
                    $('#enim6').val(data['nim']);
                    $('#no_sk_yudisium6').val(data['no_sk_yudisium']);
                    $('#tgl_sk_yudisium6').val(data['tgl_sk_yudisium']);
                    $('#no_sk_ijazah6').val(data['no_ijazah']);
                    $('#tgl_sk_ijazah6').val(data['tgl_ijazah']);
                    $('#no_sk_transkrip6').val(data['no_transkrip']);
                    $('#tgl_sk_transkrip6').val(data['tgl_tanskrip']);
                    $('#no_ijazah_nasional6').val(data['no_ijazah_nasional']);
                    $('#tgl_pengambilan_ijazah6').val(data['tgl_pengambilan_ijazah']);
                    $('#enama_mahasiswa6').html(data['nama_mahasiswa']);
                    // $("#ekode_prodi").empty().append('<option value="' + data['kode_program_studi'] + '">' +
                    //     data[
                    //         'nama_program_studi'] + '</option>').val(data['kode_program_studi']).trigger(
                    //     'change');
                    // $('#edate').val(data['date']);
                    // $('#etrash').val(data['trash']);
                    $("#" + data.trash).prop("checked", true)
                });

                // show data edit
                table.on('click', '#bt_sk_yudisium', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_yudisium').modal('show');
                    $('#eid4').val(data['id']);
                    $('#editnim4').html(data['nim']);
                    $('#enim4').val(data['nim']);
                    $('#no_sk_yudisium4').val(data['no_yudisium']);
                    $('#tgl_sk_yudisium4').val(data['tgl_yudisium']);
                    $('#enama_mahasiswa4').html(data['nama_mahasiswa']);
                    // $("#ekode_prodi").empty().append('<option value="' + data['kode_program_studi'] + '">' +
                    //     data[
                    //         'nama_program_studi'] + '</option>').val(data['kode_program_studi']).trigger(
                    //     'change');
                    // $('#edate').val(data['date']);
                    // $('#etrash').val(data['trash']);
                    $("#" + data.trash).prop("checked", true)
                });

                // show data edit
                table.on('click', '#bt_sk_ijazah', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_ijazah').modal('show');
                    $('#eid').val(data['id']);
                    $('#editnim').html(data['nim']);
                    $('#no_sk_ijazah').val(data['no_ijazah']);
                    $('#tgl_sk_ijazah').val(data['tgl_ijazah']);
                    $('#enama_mahasiswa').html(data['nama_mahasiswa']);
                    // $("#ekode_prodi").empty().append('<option value="' + data['kode_program_studi'] + '">' +
                    //     data[
                    //         'nama_program_studi'] + '</option>').val(data['kode_program_studi']).trigger(
                    //     'change');
                    // $('#edate').val(data['date']);
                    // $('#etrash').val(data['trash']);
                    $("#" + data.trash).prop("checked", true)
                });
                // show data edit
                table.on('click', '#bt_sk_transkrip', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_transkrip').modal('show');
                    $('#eid5').val(data['id']);
                    $('#editnim5').html(data['nim']);
                    $('#enim5').val(data['nim']);
                    $('#no_sk_transkrip5').val(data['no_transkrip']);
                    $('#tgl_sk_transkrip5').val(data['tgl_transkrip']);
                    $('#enama_mahasiswa5').html(data['nama_mahasiswa']);
                    // $("#ekode_prodi").empty().append('<option value="' + data['kode_program_studi'] + '">' +
                    //     data[
                    //         'nama_program_studi'] + '</option>').val(data['kode_program_studi']).trigger(
                    //     'change');
                    // $('#edate').val(data['date']);
                    // $('#etrash').val(data['trash']);
                    $("#" + data.trash).prop("checked", true)
                });

                // show data edit PISN
                table.on('click', '#bt_ijazah_nasional', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_ijazah_nasional').modal('show');
                    $('#eid2').val(data['id']);
                    $('#editnim2').html(data['nim']);
                    $('#enama_mahasiswa2').html(data['nama_mahasiswa']);
                    $('#eid_yudisium').val(data['id_yudisium']);
                    // $("#ekode_prodi").empty().append('<option value="' + data['kode_program_studi'] + '">' +
                    //     data[
                    //         'nama_program_studi'] + '</option>').val(data['kode_program_studi']).trigger(
                    //     'change');
                    // $('#edate').val(data['date']);
                    // $('#etrash').val(data['trash']);
                    $("#" + data.trash).prop("checked", true)
                });
                // show data edit PISN
                table.on('click', '#bt_pengambilan_ijazah', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_pengambilan_ijazah').modal('show');
                    $('#eid3').val(data['id']);
                    $('#editnim3').html(data['nim']);
                    $('#enama_mahasiswa3').html(data['nama_mahasiswa']);
                    $('#eid_yudisium').val(data['id_yudisium']);
                    // $("#ekode_prodi").empty().append('<option value="' + data['kode_program_studi'] + '">' +
                    //     data[
                    //         'nama_program_studi'] + '</option>').val(data['kode_program_studi']).trigger(
                    //     'change');
                    // $('#edate').val(data['date']);
                    // $('#etrash').val(data['trash']);
                    $("#" + data.trash).prop("checked", true)
                });

                // edit
                $('#form_edit').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    // Tambahkan session_nama
                    form_data += '&session_nama=' + "{{ session('nama') }}";
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-penomorandokumen",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: form_data,
                        dataType: "json",
                        beforeSend: function() {
                            $("#btsubmiteditmhs").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                                $("#btsubmiteditmhs").prop('disabled', false);
                            } else if (data.success) {
                                $('#modal_edit').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_edit')[0].reset();
                                $("#btsubmiteditmhs").prop('disabled', false);
                            }
                        }
                    })
                });
                $('#form_respon_ijazah').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    // Tambahkan session_nama jika dibutuhkan
                    form_data += '&session_nama=' + "{{ session('nama') }}";

                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/update-respon-ijazah",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: form_data,
                        dataType: "json",
                        beforeSend: function() {
                            $("#btsubmitResponIjazah").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                                $("#btsubmitResponIjazah").prop('disabled', false);
                            } else if (data.success) {
                                $('#modalRevisi').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_respon_ijazah')[0].reset();
                                $("#btsubmitResponIjazah").prop('disabled', false);
                            }
                        }
                    });
                });

                // edit
                $('#form_yudisium').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    // Tambahkan session_nama
                    form_data += '&session_nama=' + "{{ session('nama') }}";
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-skyudisium",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: form_data,
                        dataType: "json",
                        beforeSend: function() {
                            $("#btsubmityudisiummhs").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                                $("#btsubmityudisiummhs").prop('disabled', false);
                            } else if (data.success) {
                                $('#modal_yudisium').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_yudisium')[0].reset();
                                $("#btsubmityudisiummhs").prop('disabled', false);
                            }
                        }
                    })
                });
                // edit
                $('#form_ijazah').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    // Tambahkan session_nama
                    form_data += '&session_nama=' + "{{ session('nama') }}";
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-skijazahmhs",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: form_data,
                        dataType: "json",
                        beforeSend: function() {
                            $("#btsubmitijazahmhs").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                                $("#btsubmitijazahmhs").prop('disabled', false);
                            } else if (data.success) {
                                $('#modal_ijazah').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_ijazah')[0].reset();
                                $("#btsubmitijazahmhs").prop('disabled', false);
                            }
                        }
                    })
                });
                // edit
                $('#form_transkrip').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    // Tambahkan session_nama
                    form_data += '&session_nama=' + "{{ session('nama') }}";
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-sktranskrip",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: form_data,
                        dataType: "json",
                        beforeSend: function() {
                            $("#btsubmittranskripmhs").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                                $("#btsubmittranskripmhs").prop('disabled', false);
                            } else if (data.success) {
                                $('#modal_transkrip').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_transkrip')[0].reset();
                                $("#btsubmittranskripmhs").prop('disabled', false);
                            }
                        }
                    })
                });
                // edit ijazah nasional
                $('#form_ijazah_nasional').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    // Tambahkan session_nama
                    form_data += '&session_nama=' + "{{ session('nama') }}";
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-ijazahnasionalmhs",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: form_data,
                        dataType: "json",
                        beforeSend: function() {
                            $("#btsubmitijazahnasionalmhs").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                                $("#btsubmitijazahnasionalmhs").prop('disabled', false);
                            } else if (data.success) {
                                $('#modal_ijazah_nasional').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_ijazah_nasional')[0].reset();
                                $("#btsubmitijazahnasionalmhs").prop('disabled', false);
                            }
                        }
                    })
                });

                // edit
                $('#form_pengambilan_ijazah').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    // Tambahkan session_nama
                    form_data += '&session_nama=' + "{{ session('nama') }}";
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/edit-pengambilanijazahmhs",
                        method: "POST",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: form_data,
                        dataType: "json",
                        beforeSend: function() {
                            $("#btsubmitpengambilanijazahmhs").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                                $("#btsubmitpengambilanijazahmhs").prop('disabled', false);
                            } else if (data.success) {
                                $('#modal_pengambilan_ijazah').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_pengambilan_ijazah')[0].reset();
                                $("#btsubmitpengambilanijazahmhs").prop('disabled', false);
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
                                url: "{{ config('setting.second_url') }}akademik/hapus-skijazahmhs",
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
                                        showToastr('success', 'Success!', data
                                        .berhasil);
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
                                url: "{{ config('setting.second_url') }}akademik/ubahstatus-kurikulum",
                                type: 'GET',
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id_fak: id,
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
            }


        });
                function cetakijazah(btn) {
                    var nim = $(btn).data("nim");
                    if (!nim) {
                        alert("NIM tidak ditemukan.");
                        return;
                    }
                    var link = "/akademik/ijazah/cetakijazah/" + nim;
                    window.open(link, '_blank').focus();
                }
    </script>
@stop
