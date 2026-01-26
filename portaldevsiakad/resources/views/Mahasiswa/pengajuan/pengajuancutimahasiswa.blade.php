@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Pengajuan Cuti Mahasiswa</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Pengajuan</li>
                                <li class="breadcrumb-item active" aria-current="page">Cuti Mahasiswa</li>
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
                    <h6 class="box-subtitle">Melihat Data Pengajuan Cuti Mahasiswa</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Pengajuan Cuti Mahasiswa menjadi acuan penambahan data mata kuliah.</p>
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
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <table id="tblpengajuancutimahasiswa" class="table table-hover table-striped">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Alasan Cuti</th>
                                    <th>TA</th>
                                    <th>Semester</th>
                                    <th>Dosen Wali</th>
                                    <th>Surat Permohonan</th>
                                    <th>Bukti Bayar</th>
                                    <th>Form Cuti</th>
                                    <th>Status Pengajuan</th>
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
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Input Cuti Mahasiswa</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <i class="fa fa-info"></i> <label>Keterangan Pengajuan</label>
                                                <p>Sebelum melakukan <b>Pengajuan Cuti</b> silahkan Download berkas ini:
                                                <a href="{{ url('pengajuan_cuti/format_Surat_Permohonan_Cuti_Kuliah.docx') }}" target="_blank" class="btn btn-sm btn-primary" download title="Cek File Kegiatan"><i class="fa fa-download"></i> Download</a> <b>Surat Permohonan Cuti Kuliah</b><br><br>
                                                *Setelah Download silahkan berikan alasan anda ingin mengajukan cuti kuliah disini, setelah melakukan pengajuan silahkan berkas yang sudah didownload diisi sesuai data pribadi anda kemudian silahkan upload berkas tersebut pada menu Cuti Kuliah.</p>
                                                <input class="form-control" type="hidden" name="tahun" id="tahun"
                                                    value="{{ $session_tahun }}">
                                                <input class="form-control" type="hidden" name="kode_program_studi"
                                                    id="kode_program_studi" value="{{ $session_kode_program_studi }}">
                                                <input class="form-control" type="hidden" name="semester" id="semester"
                                                    value="{{ $session_semester }}">
                                                <input class="form-control" type="hidden" name="tahun_ajaran" id="tahun_ajaran"
                                                    value="{{ $session_nama_tahunakademik }}">
                                            </div>
                                        </div>

                                        <div class="box-body">
                                            <h4><span class="glyphicon glyphicon-user"></span> Data Pribadi</h4>
                                            <div class="callout" role="alert">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                        <label>NIM Mahasiswa</label>
                                                        <input type="text" class="form-control" placeholder="First Name" name="nim" id="nim" value="{{ $session_nim }}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                        <label>Nama Mahasiswa</label>
                                                        <input type="text" class="form-control" placeholder="First Name" id="nama_mhs" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                        <label>Fakultas</label>
                                                        <input type="text" class="form-control" placeholder="First Name" id="fakultas" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                        <label>Program Studi</label>
                                                        <input type="text" class="form-control" placeholder="First Name" id="prodi" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                        <label>Tempat / Tanggal Lahir</label>
                                                        <input type="text" class="form-control" placeholder="First Name" id="ttl" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                        <label>No HP</label>
                                                        <input type="text" class="form-control" placeholder="First Name" id="nohp" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                        <label>Alamat Asal</label>
                                                        <input type="text" class="form-control" placeholder="First Name" id="alamat" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="box-body">
                                            <h4><i class="fa fa-book"></i> Pengajuan Cuti</h4>
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                    <label>Alasan Cuti</label>
                                                    <textarea class="form-control" name="alasan_cuti" id="alasan_cuti"></textarea>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <input class="form-control" type="hidden" name="date" value="<?php echo DATE(NOW()); ?>"
                                                        placeholder="Kurikulum">
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>1. Saya telah berkonsultasi dengan Dosen Pembimbing Akademik / Ketua Prodi</label>
                                                        <div class="ichack-input">
                                                            <label><input type="radio" name="pertanyaan1" class="minimal" value="Ya" checked> Ya</label>
                                                            <label><input type="radio" name="pertanyaan1" class="minimal" value="Tidak"> Tidak</label>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>2. Saya mempunyai tanggungan keuangan / pembayaran di Biro Keuangan</label>
                                                        <div class="ichack-input">
                                                            <label><input type="radio" name="pertanyaan2" class="minimal" value="Ya" checked> Ya</label>
                                                            <label><input type="radio" name="pertanyaan2" class="minimal" value="Tidak"> Tidak</label>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>3. Saya mempunyai tanggungan / pinjaman buku di UPT Perpustakaan</label>
                                                        <div class="ichack-input">
                                                            <label><input type="radio" name="pertanyaan3" class="minimal" value="Ya" checked> Ya</label>
                                                            <label><input type="radio" name="pertanyaan3" class="minimal" value="Tidak"> Tidak</label>
                                                        </div>
                                                    </div>

                                                </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="modal-footer float-right">
                                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                                </button>
                                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                                    id="btsubmitcutimahasiswa"><i class="ti-save-alt"></i> Save
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- checkbox -->
                                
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
                            <h4 class="modal-title">Edit Cuti Mahasiswa</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="eid" id="eid"
                                        placeholder="ID Kurikulum">
                                    <input class="form-control" type="hidden" name="enim" id="enim"
                                        placeholder="ID Kurikulum">
                                    <input class="form-control" type="hidden" name="eberkas_kegiatan" id="eberkas_kegiatan"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="form-group">
                                    <label>Cuti Mahasiswa</label>
                                    <textarea class="form-control" name="ealasan_cuti" id="ealasan_cuti"></textarea>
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
            <div class="modal fade" id="modal_upload_berkascuti" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <form id="form_upload_cutimahasiswa" method="POST">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Upload Berkas <b id="jenis_ujian_label"></b></h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <strong>Cuti Mahasiswa:</strong>
                                    <span id="info_kegiatan_cuti">-</span>
                                </div>
                                <input type="hidden" name="id" id="id_upload">

                                <div class="form-group">
                                    <label>Upload Surat Permohonan (PDF/DOC/DOCX - max 2MB)</label>
                                    <input type="file" name="berkas_kegiatan1" class="form-control" accept=".pdf,.doc,.docx"
                                        required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="btnSubmitPengajuancuti">Upload</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Modal Upload Soal -->
            <div class="modal fade" id="modal_upload_berkasformcuti" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <form id="form_upload_formcutimahasiswa" method="POST">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Upload Berkas <b id="jenis_ujian_label"></b></h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <strong>Cuti Mahasiswa:</strong>
                                    <span id="info_kegiatan_form_cuti">-</span>
                                </div>
                                <input type="hidden" name="id" id="id_upload">

                                <div class="form-group">
                                    <label>Upload Form Cuti (PDF/DOC/DOCX - max 2MB)</label>
                                    <input type="file" name="berkas_kegiatan2" class="form-control" accept=".pdf,.doc,.docx"
                                        required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="btnSubmitPengajuanformcuti">Upload</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Modal Upload Soal -->
            <div class="modal fade" id="modal_upload_berkasbuktibayar" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <form id="form_upload_buktibayarmahasiswa" method="POST">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Upload Berkas <b id="jenis_ujian_label"></b></h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <strong>Cuti Mahasiswa:</strong>
                                    <span id="info_kegiatan_bukti_bayar">-</span>
                                </div>
                                <input type="hidden" name="id" id="id_upload">

                                <div class="form-group">
                                    <label>Upload Bukti Bayar (PDF/DOC/DOCX - max 2MB)</label>
                                    <input type="file" name="berkas_kegiatan3" class="form-control" accept=".pdf,.doc,.docx"
                                        required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="btnSubmitPengajuanbuktibayar">Upload</button>
                            </div>
                        </div>
                    </form>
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
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";

        function openUploadModal(id, nim, semester, tahun_akademik, nama_mahasiswa, alasan_cuti) {
            $('#modal_upload_berkascuti').modal('show');
            $('#id_upload').val(id);
            $('#surat_nim').val(nim);
            $('#surat_semester').val(semester);
            $('#surat_tahun_akademik').val(tahun_akademik);
            $('#surat_alasan_cuti').val(alasan_cuti);

            // Format tampilan info matakuliah
            let info =
                ` ${nim} |  ${nama_mahasiswa} <br>Cuti Mahasiswa : ("<b>${alasan_cuti}</b>")`;
            $('#info_kegiatan_cuti').html(info);
        }
        function openUploadModal2(id, nim, semester, tahun_akademik, nama_mahasiswa, alasan_cuti) {
            $('#modal_upload_berkasformcuti').modal('show');
            $('#id_upload').val(id);
            $('#form_nim').val(nim);
            $('#form_semester').val(semester);
            $('#form_tahun_akademik').val(tahun_akademik);
            $('#form_alasan_cuti').val(alasan_cuti);

            // Format tampilan info matakuliah
            let info =
                ` ${nim} |  ${nama_mahasiswa} <br>Cuti Mahasiswa : ("<b>${alasan_cuti}</b>")`;
            $('#info_kegiatan_form_cuti').html(info);
        }
        function openUploadModal3(id, nim, semester, tahun_akademik, nama_mahasiswa, alasan_cuti) {
            $('#modal_upload_berkasbuktibayar').modal('show');
            $('#id_upload').val(id);
            $('#form_nim').val(nim);
            $('#form_semester').val(semester);
            $('#form_tahun_akademik').val(tahun_akademik);
            $('#form_alasan_cuti').val(alasan_cuti);

            // Format tampilan info matakuliah
            let info =
                ` ${nim} |  ${nama_mahasiswa} <br>Cuti Mahasiswa : ("<b>${alasan_cuti}</b>")`;
            $('#info_kegiatan_bukti_bayar').html(info);
        }
        function openUploadModal1(id, nim, nama_mahasiswa, alasan_cuti, tahun_akademik, semester, tgl_validasi, status_validasi) {

        $("#modal_statuspengajuan").modal("show");
        $("#id_status").val(id);

        let info = `${nim} | ${nama_mahasiswa} <br>Cuti Mahasiswa : ("<b>${alasan_cuti}</b>")`;
        $("#info_status").html(info);

                $.ajax({
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    url: "{{ config('setting.second_url') }}mahasiswa/tampildetailcutimahasiswa",
                    data: {
                        nim: nim, tahun_akademik: tahun_akademik, semester: semester,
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

        // function openUploadModal1(id, nim, nama_mahasiswa, alasan_cuti, status_validasi) {
        //     $('#modal_statuspengajuan').modal('show');
        //     $('#id_status').val(id);

        //     // Format tampilan info matakuliah
        //     let info =
        //         ` ${nim} |  ${nama_mahasiswa} <br>Cuti Mahasiswa : ("<b>${alasan_cuti}</b>")`;
        //     $('#info_status').html(info);
        // }
        $(document).ready(function() {

            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            var kode_program_studi = $("#kode_program_studi").val(); // Ambil kode_program_studi dari input hidden
            var nim = $("#nim").val(); // Ambil kode_program_studi dari input hidden

            $('#kode_dosen2').select2(); // Aktifkan Select2

                $.ajax({
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    url: "{{ config('setting.second_url') }}mahasiswa/select_pembimbing",
                    success: function(result) {
                        $('#kode_dosen2').empty().append(
                            '<option value="">-- Pilih Dosen Pembimbing --</option>');
                        $.each(result.data, function(key, pegawai) {
                            $('#kode_dosen2').append('<option value="' + pegawai.id + '">' +
                                pegawai.text + '</option>');
                        });
                    },
                    error: function() {
                        alert("Terjadi kesalahan saat mengambil data dosen.");
                    }
                });

            var table = $("#tblpengajuancutimahasiswa").DataTable({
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
                    url: "{{ config('setting.second_url') }}mahasiswa/tampilcutimahasiswa",
                    data: {
                        nim: nim,
                        // tahun: tahun,
                        // kode_prodi: kode_program_studi,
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
                        data: 'alasan_cuti',
                        defaultContent: '-'
                    },
                    {
                        data: 'tahun_akademik',
                        defaultContent: '-'
                    },
                    {
                        data: 'semester',
                        defaultContent: '-'
                    },
                    {
                        data: 'dosen_wali',
                        defaultContent: '-'
                    },
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            let filecuti = row.berkas_kegiatan1;

                            if (!filecuti) {
                                return `<button class="btn btn-sm btn-info" onclick="openUploadModal(${row.id}, '${row.nim}', '${row.semester}', '${row.tahun_akademik}', '${row.nama_mahasiswa}', '${row.alasan_cuti}')"><i class="glyphicon glyphicon-open"></i> Upload Surat Permohonan</button>`;
                            }

                            // Case 3: Offline + soal belum upload
                            else {
                                const fileURL = `{{ url('pengajuan_cuti/berkas_kegiatan1') }}/${filecuti}`;
                                return `<a href="${fileURL}" target="_blank" class="btn btn-sm btn-primary" download title="Cek File Kegiatan"><i class="glyphicon glyphicon-save"></i> Cek File</a> <a href="javascript:void(0)" class="btn btn-xs btn-danger delberkaspermohonan" data-id="${row.id}">
                                        <i class="glyphicon glyphicon-remove"></i></a>`;
                            }

                            // Default fallback
                            return `<span class="text-muted">-</span>`;
                        }
                    },
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            // Jika status belum diterima, tampilkan "Belum ada"
                            if (row.status_validasi !== 'Diterima Dekanat') {
                                return `<span class="text-muted">Belum ada</span>`;
                            }

                            let fileformcuti = row.berkas_kegiatan3;

                            if (!fileformcuti) {
                                return `<button class="btn btn-sm btn-info" onclick="openUploadModal3(${row.id}, '${row.nim}', '${row.semester}', '${row.tahun_akademik}', '${row.nama_mahasiswa}', '${row.alasan_cuti}')">
                                            <i class="glyphicon glyphicon-open"></i> Upload Berkas
                                        </button>`;
                            } else {
                                const fileURL = `{{ url('pengajuan_cuti/berkas_kegiatan3') }}/${fileformcuti}`;
                                return `
                                    <a href="${fileURL}" target="_blank" class="btn btn-sm btn-primary" download title="Cek File Kegiatan">
                                        <i class="glyphicon glyphicon-save"></i> Cek File
                                    </a>`;
                            }
                        }
                    },
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            // Jika status belum diterima, tampilkan "Belum ada"
                            if (row.status_validasi !== 'Diterima Wakil Rektor 1') {
                                return `<span class="text-muted">Belum ada</span>`;
                            }

                            let fileformcuti = row.berkas_kegiatan2;

                            if (!fileformcuti) {
                                return `<button class="btn btn-sm btn-info" onclick="openUploadModal2(${row.id}, '${row.nim}', '${row.semester}', '${row.tahun_akademik}', '${row.nama_mahasiswa}', '${row.alasan_cuti}')">
                                            <i class="glyphicon glyphicon-open"></i> Upload Berkas
                                        </button>`;
                            } else {
                                const fileURL = `{{ url('pengajuan_cuti/berkas_kegiatan2') }}/${fileformcuti}`;
                                return `
                                    <a href="${fileURL}" target="_blank" class="btn btn-sm btn-primary" download title="Cek File Kegiatan">
                                        <i class="glyphicon glyphicon-save"></i> Cek File
                                    </a>`;
                            }
                        }
                    },
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                                return `<button class="btn btn-sm btn-info" onclick="openUploadModal1(${row.id}, '${row.nim}', '${row.nama_mahasiswa}', '${row.alasan_cuti}', '${row.tahun_akademik}', '${row.semester}', '${row.tgl_validasi}', '${row.status_validasi}')"><i class="glyphicon glyphicon-tasks"></i> Cek Status Pengajuan</button>`;
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            if (!full) return '-';
                            return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit">' +
                                '<i class="ti-marker-alt"></i></a> | ' +
                                '<a href="javascript:void(0)" class="text-danger del" data-id="' + (
                                    full.id || '') +
                                '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                        }
                    }
                ],
                order: []
            });



            $('#form_upload_cutimahasiswa').on('submit', function(e) {
                e.preventDefault();
                let fileData = new FormData(this);

                // Step 1: Upload file ke server lokal
                $.ajax({
                    url: "{{ url('/mahasiswa/upload-local-cuti-mahasiswa') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: fileData,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#btsubmitcutimahasiswa').prop('disabled', true);
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            // Step 2: Kirim data ke API
                            const payload = {
                                id: $('#id_upload').val(),
                                nama_file: res.filename,
                                lokasi_file: res.url,
                                uploaded_by: "{{ session('nama') }}"
                            };

                            $.ajax({
                                url: "{{ config('setting.second_url') }}mahasiswa/upload-berkas-cuti-mahasiswa",
                                method: "POST",
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id: $('#id_upload').val(),
                                    nama_file: res
                                        .filename, // dari hasil upload lokal sebelumnya
                                    lokasi_file: res.url, // URL file di public/uploads
                                    uploaded_by: "{{ session('nama') }}"
                                },
                                dataType: "json",
                                success: function(result) {
                                    $('#modal_upload_berkascuti').modal('hide');
                                    showToastr('success', 'Upload Berhasil!',
                                        'Berkas Cuti Mahasiswa berhasil disimpan.'
                                        );
                                    $('#form_upload_cutimahasiswa')[0].reset();
                                    $('#tblpengajuancutimahasiswa').DataTable().ajax
                                        .reload();
                                    $('#btnSubmitPengajuancuti').prop('disabled', false);
                                },
                                error: function(err) {
                                    showToastr('error', 'Gagal Simpan Metadata!',
                                        'Gagal mengirim data ke API.');
                                    $('#btnSubmitPengajuancuti').prop('disabled', false);
                                }
                            });
                        }
                    },
                    error: function() {
                        showToastr('error', 'Gagal Upload!',
                            'Gagal mengunggah file ke server lokal.');
                        $('#btnSubmitPengajuancuti').prop('disabled', false);
                    }
                });
            });
            $('#form_upload_formcutimahasiswa').on('submit', function(e) {
                e.preventDefault();
                let fileData = new FormData(this);

                // Step 1: Upload file ke server lokal
                $.ajax({
                    url: "{{ url('/mahasiswa/upload-local-form-cuti-mahasiswa') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: fileData,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#btsubmitcutimahasiswa').prop('disabled', true);
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            // Step 2: Kirim data ke API
                            const payload = {
                                id: $('#id_upload').val(),
                                nama_file: res.filename,
                                lokasi_file: res.url,
                                uploaded_by: "{{ session('nama') }}"
                            };

                            $.ajax({
                                url: "{{ config('setting.second_url') }}mahasiswa/upload-berkas-form-cuti-mahasiswa",
                                method: "POST",
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id: $('#id_upload').val(),
                                    nama_file: res
                                        .filename, // dari hasil upload lokal sebelumnya
                                    lokasi_file: res.url, // URL file di public/uploads
                                    uploaded_by: "{{ session('nama') }}"
                                },
                                dataType: "json",
                                success: function(result) {
                                    $('#modal_upload_berkasformcuti').modal('hide');
                                    showToastr('success', 'Upload Berhasil!',
                                        'Berkas Cuti Mahasiswa berhasil disimpan.'
                                        );
                                    $('#form_upload_formcutimahasiswa')[0].reset();
                                    $('#tblpengajuancutimahasiswa').DataTable().ajax
                                        .reload();
                                    $('#btnSubmitPengajuanformcuti').prop('disabled', false);
                                },
                                error: function(err) {
                                    showToastr('error', 'Gagal Simpan Metadata!',
                                        'Gagal mengirim data ke API.');
                                    $('#btnSubmitPengajuanformcuti').prop('disabled', false);
                                }
                            });
                        }
                    },
                    error: function() {
                        showToastr('error', 'Gagal Upload!',
                            'Gagal mengunggah file ke server lokal.');
                        $('#btnSubmitPengajuanformcuti').prop('disabled', false);
                    }
                });
            });

            $('#form_upload_buktibayarmahasiswa').on('submit', function(e) {
                e.preventDefault();
                let fileData = new FormData(this);

                // Step 1: Upload file ke server lokal
                $.ajax({
                    url: "{{ url('/mahasiswa/upload-local-bukti-bayar-mahasiswa') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: fileData,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#btsubmitcutimahasiswa').prop('disabled', true);
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            // Step 2: Kirim data ke API
                            const payload = {
                                id: $('#id_upload').val(),
                                nama_file: res.filename,
                                lokasi_file: res.url,
                                uploaded_by: "{{ session('nama') }}"
                            };

                            $.ajax({
                                url: "{{ config('setting.second_url') }}mahasiswa/upload-berkas-bukti-bayar-mahasiswa",
                                method: "POST",
                                headers: {
                                    "Authorization": 'Bearer ' + token,
                                    "username": userlogin
                                },
                                data: {
                                    id: $('#id_upload').val(),
                                    nama_file: res
                                        .filename, // dari hasil upload lokal sebelumnya
                                    lokasi_file: res.url, // URL file di public/uploads
                                    uploaded_by: "{{ session('nama') }}"
                                },
                                dataType: "json",
                                success: function(result) {
                                    $('#modal_upload_berkasbuktibayar').modal('hide');
                                    showToastr('success', 'Upload Berhasil!',
                                        'Berkas Bukti Bayar Mahasiswa berhasil disimpan.'
                                        );
                                    $('#form_upload_buktibayarmahasiswa')[0].reset();
                                    $('#tblpengajuancutimahasiswa').DataTable().ajax
                                        .reload();
                                    $('#btnSubmitPengajuanbuktibayar').prop('disabled', false);
                                },
                                error: function(err) {
                                    showToastr('error', 'Gagal Simpan Metadata!',
                                        'Gagal mengirim data ke API.');
                                    $('#btnSubmitPengajuanbuktibayar').prop('disabled', false);
                                }
                            });
                        }
                    },
                    error: function() {
                        showToastr('error', 'Gagal Upload!',
                            'Gagal mengunggah file ke server lokal.');
                        $('#btnSubmitPengajuanbuktibayar').prop('disabled', false);
                    }
                });
            });
            $('#modal_add').on('show.bs.modal', function(e) {
                let nim = $("#nim").val(); // ambil nim dari session hidden input

                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/tampildatacutimahasiswa",
                    method: "GET",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: { nim: nim },
                    success: function(res) {
                        console.log("Response dari server:", res); // debug
                        if (res.data && Object.keys(res.data).length > 0) {
                            $("#nama_mhs").val(res.data.nama_mahasiswa);
                            $("#ttl").val(res.data.tempat_lahir + ", " + res.data.tanggal_lahir);
                            $("#fakultas").val(res.data.nama_fakultas);
                            $("#prodi").val(res.data.nama_program_studi);
                            $("#alamat").val(res.data.alamat_asal);
                            $("#nohp").val(res.data.telp);
                        }else {
                            showToastr('error','Data tidak ditemukan!');
                        }
                    }
                });
            });

            //save
            $('#form_add').on('submit', function(event) {
                event.preventDefault();
                console.log("Cuti Mahasiswa:", $('#alasan_cuti').val()); // Debug
                var formData = new FormData($('#form_add')[0]);

                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/simpan_cutimahasiswa",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: formData,
                    // dataType: "json",
                    processData: false, // Tambahkan di sini
                    contentType: false, // Tambahkan di sini
                    beforeSend: function() {
                        $("#btsubmitcutimahasiswa").prop('disabled', true);
                    },
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                            table.ajax.reload();
                            $("#btsubmitcutimahasiswa").prop('disabled', false);
                        } else if (data.success) {
                            $('#modal_add').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_add')[0].reset();
                            $("#btsubmitcutimahasiswa").prop('disabled', false);
                        }
                    }
                });
            });
            $('#modal_add').on('hidden.bs.modal', function(e) {
                $(".select_pembimbing").val([]).trigger("change");
            });


            $('.eselectprodi1').select2({
                allowClear: true,
                placeholder: '-Select Program Studi-',
                ajax: {
                    dataType: 'json',
                    url: "{{ config('setting.second_url') }}akademik/tampilprogramstudi",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    delay: 100,
                    data: function(params) {
                        return {
                            search: params.term
                        }
                    },
                    processResults: function(data) {
                        var data_array = [];
                        data.data.forEach(function(value, key) {
                            data_array.push({
                                id: value.id,
                                text: value.text
                            })
                        });

                        return {
                            results: data_array
                        }
                    }
                }
            }).on('eselectprodi1:select', function(evt) {
                $(".eselectprodi1 option:selected").val();
            });


            // show data edit
            table.on('click', '#bt_edit', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                $('#modal_edit').modal('show');
                $('#ealasan_cuti').val(data['alasan_cuti']);
                // $('#epembimbing2').val(data['id_pembimbing']);
                $('#enim').val(data['nim']);
                $('#eid').val(data['id']);
                $('#eberkas_kegiatan').val(data['berkas_kegiatan']);
                $("#" + data.trash).prop("checked", true)
            });

            // edit
            $('#form_edit').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/edit-cuti-mahasiswa",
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

            $('#tblpengajuancutimahasiswa tbody').on('click', '.delberkaspermohonan', function() {
                const id = $(this).data('id');

                if (!confirm("Yakin ingin menghapus BERKAS ini?")) return;

                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/hapus-berkas-cuti-mahasiswa",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id: id
                    },
                    success: function(response) {
                        showToastr('success', 'Berhasil!',
                            'Berkas Surat Permohonan Cuti Mahasiswa telah dibatalkan.');
                        $('#tblpengajuancutimahasiswa').DataTable().ajax.reload(null, false);
                    },
                    error: function() {
                        showToastr('error', 'Gagal!',
                            'Terjadi kesalahan saat membatalkan.');
                    }
                });
            });
            $('#tblpengajuancutimahasiswa tbody').on('click', '.delberkasform', function() {
                const id = $(this).data('id');

                if (!confirm("Yakin ingin menghapus BERKAS ini?")) return;

                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/hapus-berkas-form-cuti-mahasiswa",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id: id
                    },
                    success: function(response) {
                        showToastr('success', 'Berhasil!',
                            'Berkas Form Cuti Mahasiswa telah dibatalkan.');
                        $('#tblpengajuancutimahasiswa').DataTable().ajax.reload(null, false);
                    },
                    error: function() {
                        showToastr('error', 'Gagal!',
                            'Terjadi kesalahan saat membatalkan.');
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
                            url: "{{ config('setting.second_url') }}mahasiswa/hapus-cutimahasiswa",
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
