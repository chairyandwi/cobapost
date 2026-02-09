@extends('layout')

@section('content')
    <div class="box cekpembayaran">
        <div class="box-header with-border">
            <h3 class="box-title">Kartu Hasil Studi Mahasiswa</h3>
            {{-- <h6 class="box-subtitle">Melihat Data KHS</h6> --}}
        </div>
        <div class="box-header no-border">
            <div class="row no-print">
                <div class="col-sm-3">
                    <div class="form-group mb-2">
                        <select class="form-control" style="width: 100%;" name="filtertahun" id="filtertahun"></select>
                    </div>
                    <button type="button" id="filter" class="btn btn-sm btn-primary mb-2">Tampil</button>
                </div>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <input class="form-control" type="hidden" name="kode_prodi" id="kode_prodi" value="{{ $session_kode_prodi }}">
            <input class="form-control" type="hidden" name="nim" id="nim" value="{{ $session_nim }}">
            <input class="form-control" type="hidden" name="tahun" id="tahun" value="{{ $session_tahun }}">
            <input class="form-control" type="hidden" name="semester" id="semester" value="{{ $session_semester }}">
            <center>
                <h3 id="judulsemester"></h3>
            </center>
            <div id="khs_semester_container" class="table-responsive">
                <table id="tbkhs" class="table table-hover table-sm text-nowrap" width="100%">
                    <thead class="bg-primary">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Kode</th>
                            <th>Matakuliah</th>
                            <th>SKS</th>
                            <th>Nilai UTS</th>
                            <th>Nilai Akhir</th>
                            <th>Total</th>
                            <th>Kum</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th> <span></span></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div id="khs_all_container" class="table-responsive" style="display: none;"></div>


            <div class="col-12 no-print mb-0 row">
                <div class="col-3">

                </div>
                <div class="col-4">
                    <h5 class="float-right">IP Semester Mahasiswa : <b><span class="text-danger" id="ipk"></span></b>
                    </h5>
                </div>
                <div class="col-4">
                    <h5>Total SKS : <b><span id="totsksnya"></span> SKS</b></h5>
                </div>
            </div>
            <div class="row no-print">
                <div class="col-12">
                    <a href="javascript:void(0)" class="btn btn-sm btn-success" id="cetak_khs"
                        onclick="cetak_khs({{ $session_nim }},{{ $session_tahun }},{{ $session_semester }})"><i
                            class="fa fa-print"></i> Print
                    </a>
                    <a href="javascript:void(0)" class="btn btn-sm btn-info" id="cetak_khs_excel"
                        onclick="cetak_khs_excel({{ $session_nim }},{{ $session_tahun }},{{ $session_semester }})"><i
                            class="fa fa-file-excel-o"></i> Excel
                    </a>
                    {{-- <a href="javascript:void(0)" class="btn btn-sm btn-success" id="cetak_khs" data-nim="{{$session_nim}}" data-smt="{{$session_semester}}" data-th="{{$session_tahun}}"><i class="fa fa-print"></i> Print
                          </a> --}}
                </div>
            </div>

        </div>
        <!-- /.box-body -->
    </div>
    <iframe id="printff" name="printff" style="display: none;"></iframe>
    </section>
    <!-- /.content -->
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        function cetak_khs(nim, tahun, semester, id = '') {
            var link = ""
            var id = $('#filtertahun').val();
            if (!id || id === 'all') {
                $("#printff")
                    .attr("src", "{{ url('akademik/cetak/cetakkhs-all') }}/" + nim)
                    .appendTo("body");
                return;
            }
            var myarr = id.split(",");
            var idher = myarr[0];
            var tahunher = myarr[1];
            var semesterher = myarr[2];
            console.log(id);
            $("#printff")

                .attr("src", "{{ url('akademik/cetak/cetakkhs') }}/" + nim + "/" + tahunher + "/" + semesterher + "/" +
                    idher + "")
                .appendTo("body");
            // console.log(nim);
            // console.log(tahun);
            // console.log(semester);
        }

        function cetak_khs_excel(nim, tahun, semester, id = '') {
            var id = $('#filtertahun').val();
            if (!id) {
                return;
            }
            if (id === 'all') {
                window.location.href = "{{ url('akademik/cetak/cetakkhs-all-excel') }}/" + nim;
                return;
            }
            var myarr = id.split(",");
            var idher = myarr[0];
            var tahunher = myarr[1];
            var semesterher = myarr[2];
            window.location.href = "{{ url('akademik/cetak/cetakkhs-excel') }}/" + nim + "/" + tahunher + "/" + semesterher + "/" + idher;
        }


        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";

            var kode_prodi = $('#kode_prodi').val();
            var nim = $('#nim').val();
            var tahun = $('#tahun').val();
            var semester = $('#semester').val();
            // var token = $('#token').val();

            
            table_khs(0);

            function render_khs_all() {
                if ($.fn.DataTable.isDataTable('#tbkhs')) {
                    $('#tbkhs').DataTable().destroy();
                }
                $('#khs_semester_container').hide();
                $('#khs_all_container').show().html('<p>Memuat data...</p>');

                $.ajax({
                    type: "GET",
                    url: "{{ config('setting.second_url') }}mahasiswa/data-khs-all",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        nim: nim
                    },
                    success: function(rows) {
                        if (!rows || rows.length === 0) {
                            $('#khs_all_container').html('<p>Data KHS belum tersedia.</p>');
                            $('#ipk').html('0.00');
                            $('#totsksnya').html('0');
                            return;
                        }

                        var groups = {};
                        var totalSks = 0;
                        var totalMutu = 0;

                        rows.forEach(function(r) {
                            var key = r.tahun_ajaran || 'Tanpa Tahun Ajaran';
                            if (!groups[key]) {
                                groups[key] = [];
                            }
                            groups[key].push(r);

                            var sks = Number(r.sks) || 0;
                            var kum = Number(r.kum_sksmutu) || 0;
                            totalSks += sks;
                            totalMutu += kum;
                        });

                        var html = '';
                        Object.keys(groups).forEach(function(key) {
                            var items = groups[key];
                            var semesterSks = 0;
                            var semesterMutu = 0;
                            html += '<h4 class="mt-3 mb-2">' + key + '</h4>';
                            html += '<table class="table table-bordered table-hover table-sm text-nowrap mb-4" width="100%">';
                            html += '<thead class="bg-primary"><tr>' +
                                '<th style="width: 5%;">No</th>' +
                                '<th>Kode</th>' +
                                '<th>Matakuliah</th>' +
                                '<th>SKS</th>' +
                                '<th>Nilai UTS</th>' +
                                '<th>Nilai Akhir</th>' +
                                '<th>Total</th>' +
                                '</tr></thead><tbody>';

                            items.forEach(function(r, idx) {
                                var sks = Number(r.sks) || 0;
                                var kum = Number(r.kum_sksmutu) || 0;
                                semesterSks += sks;
                                semesterMutu += kum;
                                html += '<tr>' +
                                    '<td>' + (idx + 1) + '</td>' +
                                    '<td>' + (r.kode_matakuliah || '') + '</td>' +
                                    '<td>' + (r.nama_matakuliah || '') + '</td>' +
                                    '<td class="text-center">' + (sks || 0) + '</td>' +
                                    '<td class="text-center">' + (r.nilai_uts || '') + '</td>' +
                                    '<td class="text-center">' + (r.nilai_huruf_akhir || '') + '</td>' +
                                    '<td class="text-center">' + (r.total_nilai || 0) + '</td>' +
                                    '</tr>';
                            });

                            html += '</tbody></table>';
                            var ipSemester = isNaN(semesterMutu / semesterSks) ? 0 : semesterMutu / semesterSks;
                            html += '<div class="row mb-4">' +
                                '<div class="col-sm-6"><strong>Total SKS Semester:</strong> ' + semesterSks + '</div>' +
                                '<div class="col-sm-6 text-right"><strong>IP Semester:</strong> ' + ipSemester.toFixed(2) + '</div>' +
                                '</div>';
                        });

                        $('#khs_all_container').html(html);

                        var ipk = isNaN(totalMutu / totalSks) ? 0 : totalMutu / totalSks;
                        $('#ipk').html(ipk.toFixed(2));
                        $('#totsksnya').html(totalSks);
                    }
                });
            }

function table_khs(id = 0) {
                var table = $("#tbkhs").DataTable({
                    destroy: true,
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'csv'
                    ],
                    // responsive: true,
                    // autoWidth: false,
                    pageLength: 10,
                    processing: true,
                    lengthChange: true,
                    info: false,
                    paging: false,
                    ajax: {
                        type: "GET",
                        url: "{{ config('setting.second_url') }}mahasiswa/data-khs",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        data: {
                            nim: nim,
                            tahun: tahun,
                            kode_prodi: kode_prodi,
                            semester: semester,
                            id_her: id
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
                            data: 'kode_matakuliah'
                        },
                        {
                            data: 'nama_matakuliah'
                        },
                        {
                            data: 'sks',
                            className: "text-center",
                        },
                        {
                            data: 'nilai_uts',
                            className: "text-center",
                        },
                        {
                            data: 'nilai_huruf_akhir',
                            className: "text-center",
                        },
                        {
                            data: 'total_nilai',
                            className: "text-center",
                        },
                        {
                            data: 'kum_sksmutu',
                            visible: false
                        }

                    ],
                    order: [],
                    "footerCallback": function(row, data, start, end, display) {
                        var api = this.api(),
                            data;
                        // Remove the formatting to get integer data for summation
                        var intVal = function(i) {
                            return typeof i === 'string' ?
                                i.replace(/[\$,]/g, '') * 1 :
                                typeof i === 'number' ?
                                i : 0;
                        };
                        // Total SKS
                        jumlahsks = api
                            .column(3)
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);
                        // console.log(jumlahsks);
                        jmlsksmutu = api
                            .column(6)
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                        // console.log(jmlsksmutu);
                        // console.log(id);
                        // $(api.column(4).footer()).html(jumlahsks + ' sks');
                        var tot = isNaN(jmlsksmutu / jumlahsks) ? 0 : jmlsksmutu / jumlahsks;
                        $('#ipk').html((tot).toFixed(2));
                        $('#totsksnya').html((jumlahsks));
                    }
                });


                table.on('click', '#bt_edit', function() {
                    $tr = $(this).closest('tr');
                    var data = table.row($tr).data();
                    $('#modal_edit').modal('show');
                    $('#id_mreg').val(data['id_mreg']);
                    $('#etahun').val(data['tahun']);
                    $('#esemester').val(data['semester']);
                    $('#etahunakademik').val(data['tahun_akademik']);
                    $("#" + data.trash).prop("checked", true)
                });


            }


            $('#filter').click(function() {
                var th = $('#filtertahun').val();
                if (th === 'all') {
                    $('#judulsemester').html('Semua Semester');
                    render_khs_all();
                    return;
                }
                if (!th) {
                    return;
                }
                var myarr = th.split(",");
                var myvar = myarr[0];
                var tahun = myarr[1];
                var smt = myarr[2];
                var smstr = "";
                var thn = parseInt(tahun) + 1;
                var tahunak = tahun + "/" + thn;
                if (smt == "1") {
                    smstr = "Ganjil";
                } else {
                    smstr = "Genap";
                }
                $('#judulsemester').html("Semester " + smstr + " " + tahunak);
                console.log(myvar);
                $('#khs_all_container').hide();
                $('#khs_semester_container').show();
                table_khs(myvar);
            });
            //save
            $('#form_add').on('submit', function(event) {
                event.preventDefault();
                var form_data = $(this).serialize();
                $.ajax({
                    url: "{{ config('setting.second_url') }}akademik/simpan-tahunajaran",
                    method: "POST",
                    data: form_data,
                    dataType: "json",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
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

            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}mahasiswa/select-khs",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih Tahun Akademik-</option><option value="all">Semua Semester</option>';
                    var selectedValue = '';
                    for (i = 0; i < jml; i++) {
                        var val = result[i].id_heregistrasi + ',' + result[i].tahun + ',' + result[i].semester;
                        s = s + '<option value="' + val + '"> ' + result[i].tahun_ajaran + '</option>';
                        if (String(result[i].tahun) === String(tahun) && String(result[i].semester) === String(semester)) {
                            selectedValue = val;
                        }
                    }
                    $('#filtertahun').html(s);
            
                    // Default ke tahun akademik/semester berjalan
                    if (selectedValue) {
                        $('#filtertahun').val(selectedValue);
                        $('#filter').trigger('click');
                    }
                }
            })

            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}mahasiswa/dispensasikhs",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim
                },
                success: function(result) {
                    var hh = `
                    <div class="box box-solid bg-primary sembunyi">
                <div class="box-header">
                    <h4 class="box-title"><i class="fa fa-exclamation-triangle"></i> Belum Heregistrasi</h4>
                </div>
                <div class="box-body text-danger">
                    Anda tidak bisa melihat KHS. Silahkan lakukan pelunasan Tagihan Pembayaran yang ada pada menu Status Pembayaran. Terima Kasih.
                </div>
            </div>`;
                    if (result == 0) {
                        $('.cekpembayaran').html(hh);
                    }
                }
            })

        });
    </script>
@stop
