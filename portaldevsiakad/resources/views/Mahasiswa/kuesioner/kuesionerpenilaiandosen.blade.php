@extends('layout')

@section('content')
@section('css')
    <style>
        .survey-modal .modal-header {
            background: #0d6efd;
            color: #fff;
            border-bottom: 0;
            padding: 14px 18px;
        }
        .survey-modal .modal-title {
            font-size: 16px;
            font-weight: 600;
        }
        .survey-modal .close {
            color: #fff;
            opacity: 0.9;
        }
        .survey-modal .modal-body {
            padding: 16px 18px 6px;
        }
        .survey-info {
            background: #f5f7fb;
            border: 1px solid #e6ecf3;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 14px;
        }
        .survey-info .meta {
            font-size: 12px;
            color: #6c757d;
        }
        .survey-table th,
        .survey-table td {
            vertical-align: middle;
        }
        .survey-table thead th {
            background: #f0f4ff;
            color: #1f2937;
            border-top: 1px solid #e6ecf3;
            border-bottom: 1px solid #e6ecf3;
            font-weight: 600;
        }
        .survey-scale {
            display: inline-flex;
            gap: 8px;
        }
        .survey-scale .scale-item {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid #cfd8e3;
            font-size: 12px;
            color: #334155;
            background: #fff;
        }
        .survey-table tbody tr:nth-child(even) {
            background: #fafbff;
        }
        .survey-table .question {
            color: #334155;
            font-size: 13px;
        }
        .survey-hint {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 10px;
        }
        .survey-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 6px;
        }
        .survey-legend .chip {
            background: #eef2ff;
            color: #1f2a44;
            border: 1px solid #dbe4ff;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }
        .survey-modal .modal-footer {
            border-top: 0;
            padding: 10px 18px 18px;
        }
    </style>
@endsection
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Penilaian Kuesioner Dosen</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Mahasiswa</li>
                                <li class="breadcrumb-item active" aria-current="page">Penilaian Kuesioner Dosen</li>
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
                    <h6 class="box-subtitle">Melihat Data Penilaian Kuesioner Dosen</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Penilaian Kuesioner menjadi acuan evaluasi bagi akademik.</p>
                        </div> <!-- end box-body-->
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <select class="form-control" name="tahun_akademik" id="tahun_akademik">
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <table id="tblkuesionerdosen" class="table table-hover table-striped">
                            <thead class="bg-primary">
                                <tr>
                                    <th style="width: 5%;">No</th>
                                    <th>Kode</th>
                                    <th>Matakuliah</th>
                                    <th>SKS</th>
                                    <th>Dosen</th>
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

            {{-- modal add --}}
            <div class="modal fade" id="modal_add">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Input Aktivitas Kegiatan</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Nama Kegiatan</label>
                                    <select class="form-control" name="keterangan_kegiatan" id="keterangan_kegiatan">
                                        <option value="-">Pilih Nama Kegiatan</option>
                                        <option value="Laporan Akhir Studi">Laporan Akhir Studi</option>
                                        <option value="Kuliah Kerja Nyata">Kuliah Kerja Nyata</option>
                                        <option value="Kerja Praktek/PKL">Kerja Praktek/PKL</option>
                                        <option value="Bimbingan Akademis">Bimbingan Akademis</option>
                                        <option value="Aktivitas Kemahasiswaan">Aktivitas Kemahasiswaan</option>
                                        <option value="Program Kreativitas Mahasiswa">Program Kreativitas Mahasiswa</option>
                                        <option value="Kompetisi">Kompetisi</option>
                                    </select>
                                    <div class="form-group">
                                        <label>Pembimbing</label>
                                        <select class="form-control selectdosen" name="kode_dosen" id="kode_dosen"
                                            style="width: 100%;">
                                            <option value="">Pilih</option>
                                        </select>
                                    </div>
                                    <input class="form-control" type="hidden" name="nim" id="nim"
                                        value="{{ $session_nim }}">
                                </div>
                                <div class="form-group">
                                    <label>Upload Berkas Pengajuan</label>
                                    <input type="file" name="berkas_kegiatan" class="form-control">
                                    <span class="text-danger" style="font-size: 0.75em">* Silahkan upload berkas dan
                                        maksimal ukuran file 500 MB.</span>
                                </div>
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="date" value="<?php echo DATE(NOW()); ?>"
                                        placeholder="Kurikulum">
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmitaktivitasmhs"><i class="ti-save-alt"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>

            {{-- modal edit --}}

            <div class="modal fade bs-example-modal-lg survey-modal" id="modal_edit">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="box modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Penilaian Kuesioner Dosen</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit" method="POST">
                            <div class="modal-body">
                                <div class="survey-info">
                                    <div class="meta">Matakuliah</div>
                                    <div class="font-weight-600">
                                        <span id="enama_matkul"></span> (<span id="esks"></span> SKS)
                                    </div>
                                    <div class="meta mt-1">Dosen</div>
                                    <div class="font-weight-600">
                                        <i class="glyphicon glyphicon-user"></i> <span id="edosen1"></span>
                                    </div>
                                </div>
                                <div class="survey-hint">
                                    Pilih nilai 1–5 untuk setiap pertanyaan.
                                    <div class="survey-legend">
                                        <span class="chip">1 — Sangat Kurang</span>
                                        <span class="chip">2 — Kurang</span>
                                        <span class="chip">3 — Cukup</span>
                                        <span class="chip">4 — Baik</span>
                                        <span class="chip">5 — Sangat Baik</span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="eidheregitrasi" id="eidheregitrasi"
                                        placeholder="ID Kurikulum">
                                    <input class="form-control" type="hidden" name="enim" id="enim"
                                        placeholder="ID Kurikulum">
                                    <input class="form-control" type="hidden" name="eidtawar" id="eidtawar"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="table-responsive">
                                    <table id="tbpertanyaankuesioner" class="table table-hover table-sm survey-table"
                                        width="100%">
                                        <thead class="bg-secondary">
                                            <tr>
                                                <th rowspan="2" style="text-align:center">No</th>
                                                <th rowspan="2" style="text-align:center">Pertanyaan</th>
                                                <th colspan="5" style="text-align:center">Jawaban (Nilai)</th>
                                            </tr>
                                            <tr>
                                                <th style="text-align:center">1</th>
                                                <th style="text-align:center">2</th>
                                                <th style="text-align:center">3</th>
                                                <th style="text-align:center">4</th>
                                                <th style="text-align:center">5</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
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
        </section>
        <!-- /.content -->
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";

        $(document).ready(function() {

            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            var kode_program_studi = $("#kode_program_studi").val(); // Ambil kode_program_studi dari input hidden
            var nim = $("#nim").val(); // Ambil kode_program_studi dari input hidden
            penawaranmatkul();

            $('#kode_dosen').select2(); // Aktifkan Select2
            var tdetail = $('#tbpertanyaankuesioner').DataTable({
                bInfo: false,
                bPaginate: false,
                bLengthChange: false,
                bFilter: false,
                destroy: true,
                order: false,
                ajax: {
                    type: "GET",
                    url: "{{ config('setting.second_url') }}mahasiswa/list-pertanyaankuesionerdosen",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    dataSrc: function(json) {
                        return json;
                    }
                },
                columns: [{
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    {
                        data: "pertanyaan_dosen",
                        className: 'question'
                    },
                    ...[1, 2, 3, 4, 5].map(function(val) {
                        return {
                            data: null,
                            render: function(data, type, row, meta) {
                                const idx = meta.row;
                                return `
                                    <div class="text-center">
                                        <input type="checkbox" class="checkbox-skala" data-row="${idx}" name="jawaban_${idx}" value="${val}">
                                    </div>
                                `;
                            }
                        };
                    })
                ]
            });

            tdetail.on('draw', function() {
                // Inisialisasi iCheck
                $('.checkbox-skala').iCheck({
                    checkboxClass: 'icheckbox_minimal-orange'
                });

                // Pastikan hanya satu checkbox yang bisa dicentang per baris
                $('.checkbox-skala').on('ifChecked', function(event) {
                    const rowIndex = $(this).data('row');
                    const name = `jawaban_${rowIndex}`;

                    // Uncheck semua checkbox lain di baris yang sama
                    $(`input[name='${name}']`).not(this).iCheck('uncheck');
                });
            });

            if (kode_program_studi) {
                $.ajax({
                    type: 'GET',
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    url: "{{ config('setting.second_url') }}mahasiswa/select_pembimbing",
                    data: {
                        kode_program_studi: kode_program_studi
                    },
                    success: function(result) {
                        $('#kode_dosen').empty().append(
                            '<option value="">-- Pilih Dosen Pembimbing --</option>');
                        if (result && Array.isArray(result.data)) {
                            $.each(result.data, function(key, pegawai) {
                                $('#kode_dosen').append('<option value="' + pegawai.id + '">' +
                                    pegawai.text + '</option>');
                            });
                        }
                    },
                    error: function() {
                        alert("Terjadi kesalahan saat mengambil data dosen.");
                    }
                });
            }


            function penawaranmatkul() {
                $.ajax({
                    type: 'GET',
                    url: "{{ config('setting.second_url') }}mahasiswa/tampil-tahunakademik",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        nim: nim,
                    },
                    success: function(result) {
                        var jml = result.length;
                        var s = '';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].id_heregistrasi + '"> TA ' + result[i]
                                .tahun + ' | Semester ' + result[i].semester +
                                '</option>';
                        }
                        s = s + '<option value="">Semua Tahun</option>';
                        console.log(result);
                        $('#tahun_akademik').html(s);
                        var thnn = $('#tahun_akademik').val();
                        tbnilai(thnn);
                    }
                })
            }

            $('#tahun_akademik').on('change', function(event) {
                var thnn = $('#tahun_akademik').val();
                tbnilai(thnn);

            });

            function tbnilai(id_heregistrasi) {
                var table = $("#tblkuesionerdosen").DataTable({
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
                        url: "{{ config('setting.second_url') }}mahasiswa/hasilkuesionerdosen",
                        data: {
                            nim: nim,
                            tahun_akademik: id_heregistrasi,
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
                            data: 'id_penawaran_matkul',
                            className: 'text-center',
                            render: function(data) {
                                if (data == null) {
                                    return '<button class="btn btn-xs btn-danger cancelacc">Belum Kuesioner</button>';
                                } else {
                                    return '<button class="btn btn-xs btn-success">Sudah Kuesioner</button>';
                                }
                            }
                        },
                        {
                            data: 'nama_matakuliah',
                            defaultContent: '-'
                        },
                        {
                            data: 'sks',
                            defaultContent: '-'
                        },
                        {
                            data: 'dosen1',
                            defaultContent: '-'
                        },
                        {
                            data: 'id_penawaran_matkul',
                            className: 'text-center',
                            render: function(data, type, full, meta) {
                                if (data == null) {
                                    return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit">' +
                                        '<i class="ti-marker-alt"></i> Beri Penilaian</a>';
                                } else {
                                    return '<button class="btn btn-xs btn-success" id="bt_view"><i class="fa fa-list"></i> Cek</button>';
                                }
                            }
                        }
                    ],
                    order: []
                });



                //save
                $('#form_add').on('submit', function(event) {
                    event.preventDefault();
                    console.log("Ket. Kegiatan:", $('#keterangan_kegiatan').val()); // Debug
                    var formData = new FormData($('#form_add')[0]);

                    $.ajax({
                        url: "{{ config('setting.second_url') }}mahasiswa/simpan_aktivitasmahasiswa",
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
                            $("#btsubmitaktivitasmhs").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                                $("#btsubmitaktivitasmhs").prop('disabled', false);
                            } else if (data.success) {
                                $('#modal_add').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                table.ajax.reload();
                                $('#form_add')[0].reset();
                                $("#btsubmitaktivitasmhs").prop('disabled', false);
                            }
                        }
                    });
                });
                // $('#modal_add').on('hidden.bs.modal', function(e) {
                //     $(".select_pembimbing").val([]).trigger("change");
                // });
                // show data edit
                table.on('click', '#bt_edit', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    tdetail.rows().every(function () {
                        let $row = $(this.node());
                        $('#tbpertanyaankuesioner input[type=radio], #tbpertanyaankuesioner input[type=checkbox]').iCheck('uncheck');
                    });

                    $('#modal_edit').modal('show');
                    $('#enama_matkul').html(data['nama_matakuliah']);
                    $('#esks').html(data['sks']);
                    $('#edosen1').html(data['dosen1']);
                    $('#enim').val(data['nim_mhs']);
                    $('#eidheregitrasi').val(data['id_heregistrasi']);
                    $('#eidtawar').val(data['id_penawaran']);

                    // HAPUS baris ini kalau mau mulai fresh
                    // $("#" + data.trash).prop("checked", true)
                });

                // reset otomatis saat modal ditutup
                $('#modal_edit').on('hidden.bs.modal', function () {
                    $('#form_edit')[0].reset();
                    tdetail.rows().every(function () {
                        let $row = $(this.node());
                        $('#tbpertanyaankuesioner input[type=radio], #tbpertanyaankuesioner input[type=checkbox]').iCheck('uncheck');
                    });
                });


                $('#form_edit').off('submit').on('submit', function(e) {
                    e.preventDefault();

                    const nim = $('#enim').val();
                    // const id_registrasi = $('#eidheregitrasi').val();
                    const id_tawar = $('#eidtawar').val();

                    let jawaban = [];

                    // Ambil semua baris pertanyaan dari DataTable
                    $('#tbpertanyaankuesioner tbody tr').each(function(rowIndex) {
                        const id_pertanyaan = tdetail.row(this).data()
                        .id_pertanyaan; // pastikan field ini sesuai

                        // Cari checkbox yang dicentang untuk baris ini
                        const skala = $(`input[name='jawaban_${rowIndex}']:checked`).val();

                        // Hanya masukkan kalau ada skala yg dipilih
                        if (skala) {
                            jawaban.push({
                                id_pertanyaan: id_pertanyaan,
                                skala: parseInt(skala)
                            });
                        }
                    });

                    // Kirim datanya via AJAX POST
                    $.ajax({
                        type: "POST",
                        url: "{{ config('setting.second_url') }}mahasiswa/simpan-kuesionerdosen",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        contentType: "application/json",
                        data: JSON.stringify({
                            nim: nim,
                            id_tawar: id_tawar,
                            jawaban: jawaban
                        }),
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                table.ajax.reload();
                                $("#btsubmit").prop('disabled', false);
                            } else if (data.success) {
                                $('#modal_edit').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                $('#tbpertanyaankuesioner input[type=radio], #tbpertanyaankuesioner input[type=checkbox]').iCheck('uncheck');
                                table.ajax.reload();
                                $('#form_edit')[0].reset();
                                $("#btsubmit").prop('disabled', false);
                            }
                        },
                        error: function(err) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan saat menyimpan data.'
                            });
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
                                url: "{{ config('setting.second_url') }}mahasiswa/hapus-aktivitasmahasiswa",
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
    </script>
@stop
