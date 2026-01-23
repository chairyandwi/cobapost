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
                    <h3 class="page-title">Mata Kuliah Konversi</h3>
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
                    {{-- <h3 class="box-title">Tahun Ajaran</h3> --}}
                    <h6 class="box-subtitle">Melihat Mata Kuliah Konversi</h6>
                </div>

                <!-- /.box-header -->
                <div class="box-body">
                    <div class="box">
                        <div class="box-body ribbon-box bg-primary-light">
                            <div class="ribbon ribbon-info">informasi</div>
                            <p class="mb-0">Tambahkan mata kuliah yang menjadi konversi mata kuliah lain.</p>
                        </div> <!-- end box-body-->

                    </div>

                    <div class="box-header no-border">
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select class="form-control" name="programstudi" id="programstudi">
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-9">
                                <div class="text-right">
                                    <div class="btn-group dropup mb-5">
                                        <button type="button"
                                            class="waves-effect waves-light btn btn-sm btn-dark dropdown-toggle"
                                            data-toggle="dropdown">
                                            <i class="ti-plus"></i> Tambah
                                        </button>
                                        <div class="dropdown-menu dropdownprodi dropdown-menu-right">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="tbmakulkonversi" class="table table-hover table-sm text-nowrap" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Matakuliah</th>
                                    <th>Matakuliah Lama</th>
                                    <th>Kode Matakuliah</th>
                                    <th>Matakuliah Baru</th>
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
                            <h4 class="modal-title">Input Mata Kuliah Konversi</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_add" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label id="nama_prodi"></label>
                                    <input class="form-control" type="hidden" name="kode_prodi" id="kode_prodi">

                                </div>
                                <div class="pull-right">
                                    <button type="button" class="btn btn-sm btn-primary" id="addrow"><i
                                            class="ti-plus"></i></button>
                                </div>
                                <div class="form-group table-responsive">
                                    <table id="blanktable" class="table table-hover table-sm text-nowrap" width="100%">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Mata Kuliah Lama</th>
                                                <th>Mata Kuliah Baru</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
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

            {{-- modal edit --}}

            <div class="modal fade" id="modal_edit">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Edit Mata Kuliah Konversi</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="form_edit" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Mata Kuliah</label>
                                    <select class="form-control eselectmakul1" style="width: 100%;" name="emakul"
                                        id="emakul"></select>
                                    <input class="form-control" type="hidden" name="id_konversi" id="id_konversi">
                                    <input class="form-control" type="hidden" name="ekode_prodi" id="ekode_prodi">
                                </div>
                                <div class="form-group">
                                    <label>Mata Kuliah Konversi</label>
                                    <select class="form-control selectmakulkonversi" style="width: 100%;"
                                        name="emakul_konversi" id="emakul_konversi"></select>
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
        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";

            var kd_prodi = $('#kode_prodi').val();
            let table = null;

            // Bind SEKALI di sini, bukan di dalam tbnilai()
            $('#form_add').off('submit').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize() + '&session_nama=' + "{{ session('nama') }}";
                $("#btsubmit").prop('disabled', true);
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/simpan-makulkonversi",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: form_data,
                    dataType: "json"
                }).done(function(data) {
                    if (data.error) showToastr('error', 'Error!', data.error);
                    if (data.success) {
                        $('#modal_add').modal('hide');
                        showToastr('success', 'Success!', data.success);
                        $('#form_add')[0].reset();
                    }
                    if (table) table.ajax.reload();
                }).always(function() {
                    $("#btsubmit").prop('disabled', false);
                });
            });

            $('#form_edit').off('submit').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize() + '&session_nama=' + "{{ session('nama') }}";
                $("#btsubmit").prop('disabled', true);
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/edit-makulkonversi",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: form_data,
                    dataType: "json"
                }).done(function(data) {
                    if (data.error) showToastr('error', 'Error!', data.error);
                    if (data.success) {
                        $('#modal_edit').modal('hide');
                        showToastr('success', 'Success!', data.success);
                        $('#form_edit')[0].reset();
                    }
                    if (table) table.ajax.reload();
                }).always(function() {
                    $("#btsubmit").prop('disabled', false);
                });
            });

            // Delegasi klik: pakai document dan ambil data baris dari tabel aktif
            $(document).off('click', '#bt_edit').on('click', '#bt_edit', function(event) {
                event.preventDefault();
                const dt = $('#tbmakulkonversi').DataTable();
                const data = dt.row($(this).closest('tr')).data();
                $('#modal_edit').modal('show');
                $('#id_konversi').val(data['id_konversi']);
                $(".modal-body #ekode_prodi").val(data['kode_program_studi']);
                $("#emakul").empty().append('<option value="' + data['id_matakuliah_lama'] + '">' + data[
                    'nama_matakuliah_child'] + '</option>').val(data['id_matakuliah_lama']).trigger(
                    'change');
                $("#emakul_konversi").empty().append('<option value="' + data['id_matakuliah_baru'] + '">' +
                        data['nama_matakuliah_parent'] + '</option>').val(data['id_matakuliah_baru'])
                    .trigger('change');
            });

            $(document).off('click', '.del[data-id]').on('click', '.del[data-id]', function(e) {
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
                    if (!isConfirm) return swal("Cancelled", "Data kamu aman! :)", "error");
                    $.ajax({
                        url: "{{ config('setting.second_url') }}akademik/hapus-makulkonversi",
                        type: 'GET',
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            id
                        },
                        dataType: 'json'
                    }).done(function(data) {
                        if (data.gagal) showToastr('error', 'Error!', data.gagal);
                        if (data.berhasil) {
                            showToastr('success', 'Success!', data.berhasil);
                            $('#tbmakulkonversi').DataTable().ajax.reload();
                        }
                    });
                });
            });



            // //save
            // $('#form_add').on('submit', function(event) {
            //     event.preventDefault();
            //     var form_data = $(this).serialize();
            //     // Tambahkan session_nama
            //     form_data += '&session_nama=' + "{{ session('nama') }}";
            //     $.ajax({
            //         url: "{{ config('setting.second_url') }}akademik/simpan-makulkonversi",
            //         method: "POST",
            //         headers: {
            //             "Authorization": 'Bearer ' + token,
            //             "username": userlogin
            //         },
            //         data: form_data,
            //         dataType: "json",
            //         beforeSend: function() {
            //             $("#btsubmit").prop('disabled', true);
            //         },
            //         success: function(data) {
            //             if (data.error) {
            //                 showToastr('error', 'Error!', data.error);
            //                 table.ajax.reload();
            //                 $("#btsubmit").prop('disabled', false);
            //             } else if (data.success) {
            //                 $('#modal_add').modal('hide');
            //                 showToastr('success', 'Success!', data.success);
            //                 table.ajax.reload();
            //                 $('#form_add')[0].reset();
            //                 $("#btsubmit").prop('disabled', false);
            //             }
            //         }
            //     })
            // });


            // // show data edit
            // table.on('click', '#bt_edit', function(event) {
            //     event.preventDefault();
            //     $tr = $(this).closest('tr');
            //     var data = table.row($tr).data();
            //     $('#modal_edit').modal('show');
            //     $('#id_konversi').val(data['id_konversi']);
            //     $(".modal-body #ekode_prodi").val(data['kode_program_studi']);
            //     $("#emakul").empty().append('<option value="' + data['id_matakuliah_lama'] + '">' +
            //             data[
            //                 'nama_matakuliah_child'] + '</option>').val(data['id_matakuliah_lama'])
            //         .trigger(
            //             'change');
            //     $("#emakul_konversi").empty().append('<option value="' + data['id_matakuliah_baru'] +
            //         '">' + data['nama_matakuliah_parent'] + '</option>').val(data[
            //         'id_matakuliah_baru']).trigger('change');
            // });

            // // edit
            // $('#form_edit').on('submit', function(event) {
            //     event.preventDefault();
            //     var form_data = $(this).serialize();
            //     // Tambahkan session_nama
            //     form_data += '&session_nama=' + "{{ session('nama') }}";
            //     $.ajax({
            //         url: "{{ config('setting.second_url') }}akademik/edit-makulkonversi",
            //         method: "POST",
            //         headers: {
            //             "Authorization": 'Bearer ' + token,
            //             "username": userlogin
            //         },
            //         data: form_data,
            //         dataType: "json",
            //         beforeSend: function() {
            //             $("#btsubmit").prop('disabled', true);
            //         },
            //         success: function(data) {
            //             if (data.error) {
            //                 showToastr('error', 'Error!', data.error);
            //                 table.ajax.reload();
            //                 $("#btsubmit").prop('disabled', false);
            //             } else if (data.success) {
            //                 $('#modal_edit').modal('hide');
            //                 showToastr('success', 'Success!', data.success);
            //                 table.ajax.reload();
            //                 $('#form_edit')[0].reset();
            //                 $("#btsubmit").prop('disabled', false);
            //             }
            //         }
            //     })
            // });

            // // hapus
            // table.on('click', '.del[data-id]', function(e) {
            //     e.preventDefault();
            //     var id = $(this).data('id');
            //     swal({
            //         title: "Apa anda yakin?",
            //         text: "Kamu tidak akan bisa mengembalikan data!",
            //         type: "warning",
            //         showCancelButton: true,
            //         confirmButtonColor: "#DD6B55",
            //         confirmButtonText: "Ya, hapus !",
            //         cancelButtonText: "Tidak, batal !",
            //         closeOnCancel: false
            //     }, function(isConfirm) {
            //         if (isConfirm) {
            //             $.ajax({
            //                 url: "{{ config('setting.second_url') }}akademik/hapus-makulkonversi",
            //                 type: 'GET',
            //                 headers: {
            //                     "Authorization": 'Bearer ' + token,
            //                     "username": userlogin
            //                 },
            //                 data: {
            //                     id: id
            //                 },
            //                 dataType: 'json',
            //                 success: function(data) {
            //                     if (data.gagal) {
            //                         showToastr('error', 'Error!', data.gagal);
            //                     } else if (data.berhasil) {
            //                         showToastr('success', 'Success!', data
            //                             .berhasil);
            //                         table.ajax.reload();
            //                     }
            //                 }
            //             })
            //         } else {
            //             swal("Cancelled", "Data kamu aman! :)", "error");
            //         }
            //     });
            // });

            programstudi();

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
                        var s = '<option value="">Program Studi</option>';
                        for (i = 0; i < jml; i++) {
                            s = s + '<option value="' + result[i].nama_program_studi +
                                '"> ' + result[i]
                                .nama_program_studi + '</option>';
                        }
                        // console.log(result);
                        $('#programstudi').html(s);
                        var nama_program_studi = $('#programstudi').val();
                        tbnilai(nama_program_studi);
                    }
                })
            }

            $('#programstudi').on('change', function(event) {
                event.preventDefault();
                var nama_program_studi = $('#programstudi').val();
                tbnilai(nama_program_studi);

            });

            function dropdown_prodi() {
                $.ajax({
                    type: "POST",
                    url: "{{ config('setting.second_url') }}akademik/dropdown-prodi",
                    dataType: "json",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    success: function(data) {
                        // $('.test').fadeOut();
                        let target = $(".dropdownprodi")
                        $.each(data, function(index, value) {
                            var el = data[index];
                            var flag = 0;
                            target.append(
                                '<a href="#" class="dropdown-item" id="btmodal_add" data-id=' +
                                el.kode_program_studi + ' data-prodi=' + el
                                .nama_program_studi +
                                ' data-toggle="modal" data-target="#modal_add">' + el
                                .nama_program_studi + '</a>')
                        });
                    },
                    error: function(error) {
                        alert(error);
                    }
                });
            }
            dropdown_prodi();


            $(document).on("click", "#btmodal_add", function(event) {
                event.preventDefault();
                var kode_prodi = $(this).data('id');
                var nama_prodi = $(this).data('prodi');
                $(".modal-body #kode_prodi").val(kode_prodi);
                $(".modal-body #nama_prodi").text('Program Studi: ' + nama_prodi);
                // $('#addBookDialog').modal('show');
            });


            function tbnilai(nama_program_studi) {
                table = $("#tbmakulkonversi").DataTable({
                    destroy: true,
                    dom: 'l<br>Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel'
                    ],
                    // responsive: true,
                    // autoWidth: false,
                    // lengthMenu: [
                    //     [10, 25, 50, -1],
                    //     [10, 25, 50, "All"]
                    // ],
                    processing: true,
                    lengthChange: true,
                    // searching: false,
                    // serverSide: true,
                    // stateSave: true,
                    // scrollX: true,
                    // orderable: false,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}akademik/makulkonversi",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nama_program_studi: nama_program_studi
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
                            data: 'kode_matakuliah_child'
                        },
                        {
                            data: 'nama_matakuliah_child'
                        },
                        {
                            data: 'kode_matakuliah_parent'
                        },
                        {
                            data: 'nama_matakuliah_parent',
                        },
                        {
                            data: null,
                            render: function(data, type, full, meta) {
                                return '<a href="javascript:void(0)" class="text-info mr-10" id="bt_edit" data-toggle="tooltip" data-original-title="Edit"><i class="ti-marker-alt"></i></a> | <a href="javascript:void(0)" class="text-danger del" data-id="' +
                                    full.id_konversi +
                                    '" data-original-title="Delete" data-toggle="tooltip"><i class="ti-trash"></i></a>';
                            }
                        },

                    ],
                    order: []
                });

            }

            var tdetail = $('#blanktable').DataTable({
                bInfo: false,
                bPaginate: false,
                bLengthChange: false,
                bFilter: false,
                //   select: true,      
                order: false,
                columns: [{
                        name: "no",
                        width: '1px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "makul_parent",
                        width: '100px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "makul_child",
                        width: '100px',
                        "sClass": "text-center",
                        orderable: false
                    },
                    {
                        name: "aksi",
                        width: '1px',
                        "sClass": "text-center",
                        orderable: false,
                        render: (data, type, row) => {
                            return '<a href="#" id="delrow"><i class="ti-trash"></i></a>';
                        }
                    }
                ],
                drawCallback: function() {
                    $('.selectmakul1, .selectmakul2').select2({
                        allowClear: true,
                        placeholder: '-Select Makul-',
                        ajax: {
                            dataType: 'json',
                            url: "{{ config('setting.second_url') }}akademik/select-makul",
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            delay: 100,
                            data: function(params) {
                                var kd_prodi = $('#kode_prodi').val();
                                return {
                                    kode_prodi: kd_prodi,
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
                    }).on('selectmakul:select', function(evt) {
                        $(".selectmakul option:selected").val();
                    });



                    $('.selectmakulkonversi').select2({
                        allowClear: true,
                        placeholder: '-Select Matakuliah Konversi-',
                        ajax: {
                            dataType: 'json',
                            url: "{{ config('setting.second_url') }}akademik/select-makulkonversi",
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            delay: 100,
                            data: function(params) {
                                var kd_prodi = $('#kode_prodi').val();
                                return {
                                    kode_prodi: kd_prodi,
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
                    }).on('selectmakulkonversi:select', function(evt) {
                        $(".selectmakulkonversi option:selected").val();
                    });
                }
            });

            $('#addrow').on('click', function(event) {
                event.preventDefault();

                tdetail.row.add([
                    '',
                    '<select class="form-control selectmakul1" style="width: 100%;" name="makul[]" id="makul"></select>',
                    '<select class="form-control selectmakulkonversi" style="width: 100%;" name="makul_konversi[]" id="makul_konversi"></select>'
                ]);
                // auto inc datatable
                tdetail.on('order.dt search.dt', function() {
                    tdetail.column(0, {
                        search: 'applied',
                        order: 'applied'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }).draw();
            });

            tdetail.on('click', '#delrow', function(event) {
                event.preventDefault();
                tdetail.row($(this).parents('tr'))
                    .remove()
                    .draw();
            });


            $('#modal_add').on('hidden.bs.modal', function(event) {
                event.preventDefault();
                tdetail.clear().draw();
                $(".selectmakul1,.selectmakul2").val([]).trigger("change");
            });


            $('.eselectmakul1, .eselectmakul2').select2({
                allowClear: true,
                placeholder: '-Select Makul-',
                ajax: {
                    dataType: 'json',
                    url: "{{ config('setting.second_url') }}akademik/select-makul",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    delay: 100,
                    data: function(params) {
                        var kd_prodi = $('#ekode_prodi').val();
                        return {
                            kode_prodi: kd_prodi,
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
            }).on('eselectmakul:select', function(evt) {
                $(".eselectmakul option:selected").val();
            });

            //select Dosen
            $('.selectmakulkonversi').select2({
                allowClear: true,
                placeholder: '-Select Makul Konversi-',
                ajax: {
                    dataType: 'json',
                    url: "{{ config('setting.second_url') }}akademik/select-makul",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    delay: 100,
                    data: function(params) {
                        var kd_prodi = $('#ekode_prodi').val();
                        return {
                            kode_prodi: kd_prodi,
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
            }).on('selectmakulkonversi:select', function(evt) {
                $(".selectmakulkonversi option:selected").val();
            });




        });
    </script>
@stop
