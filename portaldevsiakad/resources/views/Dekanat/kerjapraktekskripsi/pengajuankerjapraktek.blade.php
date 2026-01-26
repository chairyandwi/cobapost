@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Kerja Praktek (KP)</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Kerja Praktek/SKRIPSI</li>
                                <li class="breadcrumb-item active" aria-current="page">Kerja Praktek</li>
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
                    <h6 class="box-subtitle">Melihat Data Pengajuan Kerja Praktek</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Pengajuan Kerja Praktek menjadi acuan penambahan data mata kuliah.</p>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <input class="form-control" type="hidden" name="tahun" id="tahun"
                            value="{{ $session_tahun }}">
                        <input class="form-control" type="hidden" name="semester" id="semester"
                            value="{{ $session_semester }}">
                        <input class="form-control" type="hidden" name="kode_fakultas" id="kode_fakultas"
                            value="{{ $session_kode_fakultas }}">
                        <input class="form-control" type="hidden" name="jabatan" id="jabatan"
                            value="{{ $session_jabatan }}">
                        <table id="tblpengajuankerjapraktek" class="table table-hover table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Nilai</th>
                                    <th>NIM</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Judul Kerja Praktek</th>
                                    <th>Pembimbing 1</th>
                                    <th>Pembimbing 2</th>
                                    <th>TA</th>
                                    <th>Semester</th>
                                    <th>Status</th>
                                    <th>Status Pengajuan</th>
                                    <th>Penguji</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /.box-body -->
            </div>
            {{-- modal PISN --}}
            <div class="modal fade" id="modal_penguji">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Form Pengujian Kerja Praktek<br>(<span id="editnim2"></span> | <span
                                    id="enama_mahasiswa2"></span>)</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_penguji" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="eid2" id="eid2"
                                        placeholder="ID Kurikulum">
                                </div>
                                <div class="form-group">
                                    <label>Penguji 1</label>
                                    <select class="form-control selectdosen" id="penguji1" name="penguji1"
                                        style="width: 100%;">
                                        <option>Pilih</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Penguji 2</label>
                                    <select class="form-control selectdosen2" id="penguji2" name="penguji2"
                                        style="width: 100%;">
                                        <option>Pilih</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer float-right">
                                <button type="button" class="btn btn-rounded btn-warning btn-outline mr-1"
                                    data-dismiss="modal"><i class="fa fa-times"></i> Close
                                </button>
                                <button type="submit" class="btn btn-rounded btn-primary btn-outline"
                                    id="btsubmitpenguji"><i class="ti-save-alt"></i> Save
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

        function programstudi() {
            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                url: "{{ config('setting.second_url') }}akademik/tampilprogramstudi",
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih Program Studi-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_program_studi + '"> ' + result[i]
                            .nama_program_studi + '</option>';
                    }
                    // console.log(result);
                    $('#kode_prodi').html(s);
                }
            })
        }
        programstudi();



        function ekode_prodi() {
            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                url: "{{ config('setting.second_url') }}akademik/edittampilprogramstudi",
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_program_studi + '"> ' + result[i]
                            .nama_program_studi + '</option>';
                    }
                    // console.log(result);
                    $('#ekode_prodi').html(s);
                }
            })
        }
        ekode_prodi();

        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            var kode_fakultas = $('#kode_fakultas').val();
            var tahun = $('#tahun').val();
            var semester = $('#semester').val();
            var jabatan = $('#jabatan').val();

            $('#penguji1').select2(); // Aktifkan Select2
            $('#penguji2').select2(); // Aktifkan Select2
            let listPredikat = [];
            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                url: "{{ config('setting.second_url') }}akademik/select_penguji",
                // data: {
                //     kode_program_studi: kode_program_studi
                // },
                success: function(result) {
                    $('#penguji1').empty().append(
                        '<option value="">-- Pilih Dosen Pembimbing --</option>');
                    if (result && Array.isArray(result.data)) {
                        $.each(result.data, function(key, pegawai) {
                            $('#penguji1').append('<option value="' + pegawai.id + '">' +
                                pegawai.text + '</option>');
                        });
                    }
                },
                error: function() {
                    alert("Terjadi kesalahan saat mengambil data dosen.");
                }
            });

            $.ajax({
                type: 'GET',
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                url: "{{ config('setting.second_url') }}akademik/select_penguji",
                // data: {
                //     kode_program_studi: kode_program_studi
                // },
                success: function(result) {
                    $('#penguji2').empty().append(
                        '<option value="">-- Pilih Dosen Pembimbing --</option>');
                    $.each(result.data, function(key, pegawai) {
                        $('#penguji2').append('<option value="' + pegawai.id + '">' +
                            pegawai.text + '</option>');
                    });
                },
                error: function() {
                    alert("Terjadi kesalahan saat mengambil data dosen.");
                }
            });

            var table = $("#tblpengajuankerjapraktek").DataTable({
                destroy: true,
                dom: 'l<br>Bfrtip',
                buttons: ['copy', 'csv', 'excel'],
                processing: true,
                lengthChange: true,
                ajax: {
                    type: "GET",
                    url: "{{ config('setting.second_url') }}dekanat/tampil_kerjapraktek",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        kode_fakultas: kode_fakultas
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
                    // Kolom nilai
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            if (row.nilai_kp) {
                                return `<b>${row.nilai_kp}</b> | 
                                        <a href="#" class="text-danger btn-cancel-nilai" data-id="${row.id}">
                                        <i class="fa fa-times"></i> Batal</a>`;
                            } else {
                                let options = '<option value="">Pilih Nilai</option>';
                                listPredikat.forEach(function(item) {
                                    options +=
                                        `<option value="${item.nilai_huruf_akhir}">${item.nilai_huruf_akhir} - ${item.predikat}</option>`;
                                });
                                return `
                                    <select class="form-control form-control-sm select-nilai" id="nilai-${row.id}" data-id="${row.id}" style="width: 130px; display: inline-block;">${options}</select>
                                    <button class="btn btn-sm btn-success mt-1 btn-simpan-nilai" data-id="${row.id}" style="margin-left: 5px;">
                                        <i class="glyphicon glyphicon-floppy-saved"></i>
                                    </button>`;
                            }
                        }
                    },
                    {
                        data: 'nim'
                    },
                    {
                        data: 'nama_mahasiswa'
                    },
                    {
                        data: 'judul'
                    },
                    {
                        data: 'namapembimbing1'
                    },
                    {
                        data: 'namapembimbing2'
                    },
                    {
                        data: 'tahun_akademik'
                    },
                    {
                        data: 'semester'
                    },
                    {
                        data: 'status_kp',
                        render: function(data) {
                            return data == 1 ? '<span class="badge badge-info">Baru</span>' :
                                data == 2 ?
                                '<span class="badge badge-warning">Perpanjangan</span>' :
                                '<span class="badge badge-secondary">Tidak Diketahui</span>';
                        }
                    },
                    {
                        data: 'status_validasi_pembimbing',
                        className: 'text-center',
                        render: function(data) {
                            if (data == 'Proses Pengajuan') {
                                return '<button class="btn btn-xs btn-danger cancelacc">Belum Acc</button>';
                            } else if (data == 'Acc Pembimbing 1') {
                                return '<button class="btn btn-xs btn-warning warning">Acc Pembimbing 1</button><p class="text-success">Menunggu Pembimbing 2</p>';
                            } else if (data == 'Acc Pembimbing 2') {
                                return '<button class="btn btn-xs btn-warning warning">Acc Pembimbing 2</button><p class="text-success">Menunggu Pembimbing 1</p>';
                            } else if (data == 'Acc Semua') {
                                return '<button class="btn btn-xs btn-success acc">Acc</button>';
                            } else {
                                return '<button class="btn btn-xs btn-muted">Status Tidak Diketahui</button>';
                            }
                        }
                    },
                    {
                        data: null,
                        title: "Penguji",
                        render: function(data) {
                            var penguji1 = data.namapenguji1 ? data.namapenguji1 : '-';
                            var penguji2 = data.namapenguji2 ? data.namapenguji2 : '-';

                            if (!data.penguji1 && !data.penguji2) {
                                return '<a href="javascript:void(0)" class="btn btn-xs btn-warning" id="bt_penguji" data-toggle="tooltip" data-original-title="Edit">' +
                                    '<i class="ti-marker-alt"></i> Pilih Penguji</a>';
                            } else {
                                return `
                                    <table class="table table-bordered">
                                        <tr>
                                            <td><strong>Penguji 1</strong></td>
                                        </tr>
                                        <tr>
                                            <td>${penguji1}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Penguji 2</strong></td>
                                        </tr>
                                        <tr>
                                            <td>${penguji2}</td>
                                        </tr>
                                    </table>
                                `;
                            }
                        }
                    }

                ],
                order: []
            });

            function loadPredikatNilaiHuruf() {
                $.ajax({
                    url: "{{ config('setting.second_url') }}dekanat/predikat-nilai-huruf",
                    method: "GET",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(response) {
                        listPredikat = response.data;
                        $('#tblpengajuankerjapraktek').DataTable().ajax
                    .reload(); // Reload table setelah data didapat
                    }
                });
            }

            loadPredikatNilaiHuruf();

            $('#modal_add').on('hidden.bs.modal', function(e) {
                $(".tampilprogramstudi1").val([]).trigger("change");
            });

            // show data edit PISN
            table.on('click', '#bt_penguji', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                $('#modal_penguji').modal('show');
                $('#eid2').val(data['id']);
                $('#editnim2').html(data['nim']);
                $('#enama_mahasiswa2').html(data['nama_mahasiswa']);
                // $("#ekode_prodi").empty().append('<option value="' + data['kode_program_studi'] + '">' +
                //     data[
                //         'nama_program_studi'] + '</option>').val(data['kode_program_studi']).trigger(
                //     'change');
                // $('#edate').val(data['date']);
                // $('#etrash').val(data['trash']);
                $("#" + data.trash).prop("checked", true)
            });
            $('#tblpengajuankerjapraktek tbody').on('click', '.btn-simpan-nilai', function() {
                const id = $(this).data('id');
                const nilai = $(`#nilai-${id}`).val();

                if (!nilai) {
                    alert("Nilai tidak boleh kosong.");
                    return;
                }

                $.ajax({
                    url: "{{ config('setting.second_url') }}dekanat/update-nilai-kp",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id: id,
                        nilai_kp: nilai
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            showToastr('success', 'Berhasil', 'Nilai ujian KP disimpan.');
                            $('#tblpengajuankerjapraktek').DataTable().ajax.reload(null, false);
                        } else {
                            showToastr('error', 'Gagal', response.message);
                        }
                    },
                    error: function() {
                        showToastr('error', 'Error', 'Terjadi kesalahan saat menyimpan nilai.');
                    }
                });
            });
            $('#tblpengajuankerjapraktek tbody').on('click', '.btn-cancel-nilai', function() {
                const id = $(this).data('id');

                if (!confirm("Yakin ingin membatalkan nilai ujian ini?")) return;

                $.ajax({
                    url: "{{ config('setting.second_url') }}dekanat/reset-nilai-kp",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        id: id
                    },
                    success: function(response) {
                        showToastr('success', 'Berhasil!', 'Nilai KP telah dibatalkan.');
                        $('#tblpengajuankerjapraktek').DataTable().ajax.reload(null, false);
                    },
                    error: function() {
                        showToastr('error', 'Gagal!',
                            'Terjadi kesalahan saat membatalkan Nilai KP.');
                    }
                });
            });
            // edit ijazah nasional
            $('#form_penguji').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                // Tambahkan session_nama
                form_data += '&session_nama=' + "{{ session('nama') }}";
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/edit-pengujikerjapraktek",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: form_data,
                    dataType: "json",
                    beforeSend: function() {
                        $("#btsubmitpenguji").prop('disabled', true);
                    },
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                            table.ajax.reload();
                            $("#btsubmitpenguji").prop('disabled', false);
                        } else if (data.success) {
                            $('#modal_penguji').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_penguji')[0].reset();
                            $("#btsubmitpenguji").prop('disabled', false);
                        }
                    }
                })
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

            //save
            $('#form_add').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                // Tambahkan session_nama
                form_data += '&session_nama=' + "{{ session('nama') }}";
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/simpan-kurikulum",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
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
                            $('#modal_add').modal('hide');
                            showToastr('success', 'Success!', data.success);
                            table.ajax.reload();
                            $('#form_add')[0].reset();
                            $("#btsubmit").prop('disabled', false);
                        }
                    }
                })
            });


            // show data edit
            table.on('click', '#bt_edit', function() {
                $tr = $(this).closest('tr');
                var data = table.row($tr).data();
                $('#modal_edit').modal('show');
                $('#id_kurikulum').val(data['id_kurikulum']);
                $('#etahun_kurikulum').val(data['tahun_kurikulum']);
                $('#ekode_prodi').val(data['kode_program_studi']);
                // $("#ekode_prodi").empty().append('<option value="' + data['kode_program_studi'] + '">' +
                //     data[
                //         'nama_program_studi'] + '</option>').val(data['kode_program_studi']).trigger(
                //     'change');
                $('#edate').val(data['date']);
                $('#etrash').val(data['trash']);
                $("#" + data.trash).prop("checked", true)
            });

            // edit
            $('#form_edit').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                // Tambahkan session_nama
                form_data += '&session_nama=' + "{{ session('nama') }}";
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/edit-kurikulum",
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
                            $('#form_add')[0].reset();
                            $("#btsubmit").prop('disabled', false);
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
                            url: "{{ config('setting.second_url') }}akademik/hapus-kurikulum",
                            type: 'GET',
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                id_kurikulum: id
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


        });
    </script>
@stop
