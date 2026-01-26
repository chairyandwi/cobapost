@extends('layout')

@section('css')
    <style>
        .dataTables_wrapper {
            font-family: tahoma;
            font-size: 0.75em;
            position: relative;
            clear: both;
            *zoom: 1;
            zoom: 1;
        }

        .sembunyi {
            display: none;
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
                                <li class="breadcrumb-item active" aria-current="page"></li>
                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>
        <!-- Main content -->
        <section class="content">
            <div class="box box-solid bg-primary sembunyi" id="belum_bayar">
                <div class="box-header">
                    <h4 class="box-title"><i class="fa fa-exclamation-triangle"></i> Belum Melakukan Pembayaran SPP</h4>
                </div>
                <div class="box-body text-danger">
                    Anda tidak dapat melakukan pengambilan KRS. Silahkan lakukan pembayaran SPP Tetap
                    terlebih dahulu.
                </div>
            </div>
            <div class="box box-solid bg-primary sembunyi" id="blm_her">
                <div class="box-header">
                    <h4 class="box-title"><i class="fa fa-exclamation-triangle"></i> Belum Heregistrasi</h4>
                </div>
                <div class="box-body text-danger">
                    Anda tidak dapat melakukan pengambilan KRS. Silahkan lakukan Heregistrasi
                    terlebih dahulu.
                </div>
            </div>

            <div class="box box-solid bg-primary sembunyi" id="not_yet">
                <div class="box-header">
                    <h4 class="box-title"><i class="fa fa-exclamation-triangle"></i> Jadwal Belum ditentukan</h4>
                </div>
                <div class="box-body text-danger">
                    Pengambilan KRS {{ $session_nama_tahunakademik }} belum bisa dimulai sampai batas yang sudah
                    ditentukan
                    oleh fakultas.
                </div>
            </div>

            <div class="box box-solid bg-danger sembunyi" id="lewat">
                <div class="box-header">
                    <h4 class="box-title"><i class="fa fa-exclamation-triangle"></i> Batas KRS telah berakhir</h4>
                </div>
                <div class="box-body text-danger">
                    Pengambilan KRS {{ $session_nama_tahunakademik }} sudah tidak bisa dilakukan karena sudah melebihi
                    batas
                    akhir tanggal pengisian KRS.
                </div>
            </div>

            <div class="box sembunyi" id="bisa_krs">
                <div class="box-header with-border">
                    <h3 class="box-title"> Kartu Rencana Studi Semester {{ $session_nama_tahunakademik }}</h3>
                    {{-- <h6 class="box-subtitle">Melihat Data KHS</h6> --}}
                    <input class="form-control" type="hidden" name="kode_prodi" id="kode_prodi"
                        value="{{ $session_kode_prodi }}">
                    <input class="form-control" type="hidden" name="nim" id="nim" value="{{ $session_nim }}">
                    <input class="form-control" type="hidden" name="tahun" id="tahun" value="{{ $session_tahun }}">
                    <input class="form-control" type="hidden" name="semester" id="semester"
                        value="{{ $session_semester }}">
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="col-sm-6 no-print mb-0">
                        <h6 class="box-subtitle mb-3">Batas Pengambilan : <span class="text-danger font-weight-bold"
                                id="batassks"></span> </h6>
                    </div>
                    <div class="col-sm-6 no-print mb-0">
                        <h6 class="box-subtitle mb-3">Mengambil : <span class="text-danger font-weight-bold"
                                id="ambilsks"></span> </h6>
                    </div>
                    <div class="col-sm-3">
                        <select id="filter_semester" class="form-control">
                            <option value="all">Semua Semester</option>
                            <!-- opsi lain akan dibuat oleh JS -->
                        </select>
                    </div>

                    <div class="table-responsive">
                        <table id="tbambilkrs" class="table table-sm table-bordered table-striped" width="100%">
                            <thead class="bg-primary">
                                <tr>
                                    <th>Aksi</th>
                                    <th>Ket</th>
                                    {{-- <th>No</th> --}}
                                    <th>Kode</th>
                                    <th>Matakuliah</th>
                                    <th>SMT</th>
                                    <th>SKS</th>
                                    <th>Kelas</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                    <th>Ruang</th>
                                    <th>Dosen</th>
                                    <th>Terisi</th>
                                    <th>Sisa</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="d-flex flex-column">
                                <div class="p-2">Keterangan</div>
                                <div class="p-2"><a href="javascript:void(0)" class="badge badge-pill badge-danger"> E
                                    </a> Sudah
                                    Pernah Ambil, Nilai: E</div>
                                <div class="p-2"><a href="javascript:void(0)" class="badge badge-pill badge-warning"> D
                                    </a> Sudah
                                    Pernah Ambil, Nilai: D</div>
                                <div class="p-2"><a href="javascript:void(0)" class="badge badge-pill badge-info"> C </a>
                                    Sudah
                                    Pernah Ambil, Nilai: C</div>
                                <div class="p-2"><a href="javascript:void(0)" class="badge badge-pill badge-primary"> B
                                    </a> Sudah
                                    Pernah Ambil, Nilai: B</div>
                                <div class="p-2"><a href="javascript:void(0)" class="badge badge-pill badge-success"> A
                                    </a> Sudah
                                    Pernah Ambil, Nilai: A</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex flex-column">
                                <div class="p-2"><button class="btn btn-xs btn-primary"
                                        title="Ambil Mata Kuliah">Ambil</button> Bisa Ambil Matakuliah</div>
                                <div class="p-2"><button class="btn btn-xs btn-default" data-toggle="tooltip" disabled
                                        title="Tidak Bisa Ambil Mata Kuliah">Ambil</button> Tidak Bisa Ambil
                                    Matakuliah</div>
                                <div class="p-2"><button class="badge badge-pill badge-success" data-toggle="tooltip"
                                        disabled title="Sudah ACC">Sudah ACC</button> KRS anda sudah di ACC Dosen Wali
                                </div>
                            </div>
                        </div>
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
            var fullDate = new Date()
            var twoDigitMonth = ((fullDate.getMonth().length + 1) === 1) ? (fullDate.getMonth() + 1) : '0' + (
                fullDate.getMonth() + 1);
            var datenow = fullDate.getFullYear() + "-" + twoDigitMonth + "-" + fullDate.getDate();
            var kode_prodi = $('#kode_prodi').val();
            var nim = $('#nim').val();
            var tahun = $('#tahun').val();
            var semester = $('#semester').val();
            var table;
            console.log(datenow);

            // function cek_kalender_krs(id) {
            $.ajax({
                url: "{{ config('setting.second_url') }}mahasiswa/kalender-krs",
                method: "GET",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim,
                    tahun: tahun,
                    semester: semester
                },
                dataType: 'json',
                success: function(result) {
                    var tglmulai = result.kalendar.tanggal_mulai + " 00:00:00";
                    var tglakhir = result.kalendar.tanggal_akhir + " 23:59:59";
                    console.log(result.beasiswa);
                    if (result.her == null) {
                        $("#blm_her").removeClass("sembunyi");
                    } else {
                        // console.log(result);
                        if (result.her.id_heregistrasi == null) {
                            $("#blm_her").removeClass("sembunyi");
                        } else {
                            if (Date.parse(tglmulai) >= Date.now() && nim != '00000000000000000000') {
                                $("#not_yet").removeClass("sembunyi");
                            } else {
                                if (Date.parse(tglakhir) <= Date.now() && nim !=
                                    '00000000000000000000') {
                                    $("#lewat").removeClass("sembunyi");
                                } else {
                                    table = $("#tbambilkrs").DataTable({
                                        destroy: true,
                                        pageLength: 100,
                                        processing: true,
                                        lengthChange: false,
                                        ajax: {
                                            type: "GET",
                                            url: "{{ config('setting.second_url') }}mahasiswa/ambil-krs",
                                            headers: {
                                                "Authorization": 'Bearer ' + token,
                                                "username": userlogin
                                            },
                                            data: function(d) {
                                                // DataTables akan mengirim parameter tambahan ini ke server
                                                d.nim = nim;
                                                d.tahun = tahun;
                                                d.kode_prodi = kode_prodi;
                                                d.semester = semester;
                                                d.filter_semester = $('#filter_semester')
                                                    .val() || 'all';
                                            },
                                            dataSrc: function(json) {
                                                // json berisi { makul: [...], batasambilsks: {...}, semester_sekarang: X }
                                                return json
                                                    .makul; // DataTables akan gunakan array makul
                                            }
                                        },
                                        columns: [{
                                                data: 'nilai',
                                                render: function(data, type, row, meta) {
                                                    if (row.statuskrs == "1") {
                                                        return '<button class="badge badge-pill badge-success" disabled>Sudah ACC</button>';
                                                    } else {

                                                        if (row.sisakuota < 1) {
                                                            disabledsisa = 'disabled';
                                                        } else {
                                                            disabledsisa = '';
                                                        }

                                                        if (row.cek_pilih > 0) {
                                                            disablepilih = 'disabled';
                                                            warnabutton = 'btn-default';
                                                            fungsi = '';
                                                        } else {
                                                            // if (row.nilai == null) {
                                                            disablepilih = '';
                                                            fungsi = 'ambil';
                                                            warnabutton = 'btn-primary';
                                                            // } else {
                                                            //     disablepilih = 'disabled';
                                                            //     fungsi = '';
                                                            //     warnabutton = 'btn-default';
                                                            // }
                                                        }

                                                        return '<button class="btn btn-xs ' +
                                                            warnabutton + ' ' +
                                                            fungsi +
                                                            '"  ' + disabledsisa + ' ' +
                                                            disablepilih +
                                                            '>Ambil</button>';
                                                    }

                                                    // return row.nilai == null ?
                                                    //     '<button class="btn btn-xs btn-primary" id="ambil" >Ambil</button>':
                                                    //     '<button class="btn btn-xs btn-default" ' + disabledsisa + ' ' +
                                                    //     disablepilih + '>Ambil</button>';
                                                }
                                            },
                                            {
                                                data: null,
                                                render: function(data, type, full, meta) {
                                                    if (full.nilai == "F") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-danger" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: F"> F </a>';
                                                        disable = "";
                                                    } else if (full.nilai == "E") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-danger" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: E"> E </a>';
                                                        disable = "";
                                                    } else if (full.nilai == "D") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-warning" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: D"> D </a>';
                                                        disable = "";
                                                    } else if (full.nilai == "D+") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-warning" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: D+"> D+ </a>';
                                                        disable = "";
                                                    } else if (full.nilai == "C-") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-info" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: C-"> C- </a>';
                                                        disable = "";
                                                    } else if (full.nilai == "C") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-info" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: C"> C </a>';
                                                        disable = "";
                                                    } else if (full.nilai == "C+") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-info" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: C+"> C+ </a>';
                                                        disable = "";
                                                    } else if (full.nilai == "B/C") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-primary" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: B/C"> B/C </a>';
                                                        disable = "";
                                                    } else if (full.nilai == "B-") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-primary" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: B-"> B- </a>';
                                                        disable = "";
                                                    } else if (full.nilai == "B+") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-primary" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: B+"> B+ </a>';
                                                        disable = "";
                                                    } else if (full.nilai == "B") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-primary" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: B"> B </a>';
                                                        disable = "";
                                                    } else if (full.nilai == "A/B") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-success" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: A/B"> A/B </a>';
                                                        disable = "";
                                                    } else if (full.nilai == "A-") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-success" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: A-"> A- </a>';
                                                        disable = "";
                                                    } else if (full.nilai == "A") {
                                                        check_icon =
                                                            '<a href="javascript:void(0)" class="badge badge-pill badge-success" data-toggle="tooltip"  data-original-title="Edit" title="Sudah Pernah Ambil, Nilai: A"> A </a>';
                                                        disable = "";
                                                    } else {
                                                        check_icon = '';
                                                    }
                                                    return check_icon;
                                                }
                                            },
                                            // {
                                            //     data: null,
                                            //     render: function(data, type, row, meta) {
                                            //         return meta.row + meta.settings._iDisplayStart + 1;
                                            //     }
                                            // },
                                            {
                                                data: 'kode_matakuliah'
                                            },
                                            {
                                                data: 'nama_matakuliah'
                                            },
                                            {
                                                data: 'smt_matakuliah'
                                            },
                                            {
                                                data: 'sks'
                                            },
                                            {
                                                data: 'nama_kelas'
                                            },
                                            {
                                                data: 'hari'
                                            },
                                            {
                                                data: 'jam'
                                            },
                                            {
                                                data: 'kode_ruang'
                                            },
                                            {
                                                data: 'dosen'
                                            },
                                            {
                                                data: 'jumlah_peserta'
                                            },
                                            {
                                                data: 'sisakuota'
                                            },
                                        ],
                                        order: [],
                                        "fnRowCallback": function(nRow, aData, iDisplayIndex,
                                            iDisplayIndexFull) {
                                            if (aData.cek_pilih > 0) {
                                                $('td', nRow).css('font-weight', 'bold');
                                            }
                                        }
                                    });
                                    table.on('click', '.ambil', function() {
                                        var data = table.row($(this).parents('tr')).data();
                                        var button = $(this); // tombol yg diklik
                                        var id_kelas = data['id_kelas'];
                                        var id_tawar = data['id_tawar'];
                                        // var nim = data['nim'];

                                        $.ajax({
                                            url: "{{ config('setting.second_url') }}mahasiswa/simpan-krs",
                                            method: "POST",
                                            headers: {
                                                "Authorization": 'Bearer ' + token,
                                                "username": userlogin
                                            },
                                            data: {
                                                id_kelas: id_kelas,
                                                id_tawar: id_tawar,
                                                nim: nim,
                                                tahun: tahun,
                                                kode_prodi: kode_prodi,
                                                semester: semester
                                            },
                                            dataType: "json",
                                            beforeSend: function() {
                                                button.prop('disabled', true);
                                            },
                                            success: function(res) {
                                                if (res.error) {
                                                    showToastr('error', 'Error!',
                                                        res.error);
                                                    button.prop('disabled', false)
                                                        .text(
                                                            'Ambil'
                                                        ); // kembalikan tombol jika gagal
                                                } else if (res.success) {
                                                    showToastr('success',
                                                        'Success!', res.success);
                                                    table.ajax.reload(null,
                                                        false
                                                    ); // reload data tanpa reset paging
                                                }
                                            },
                                            error: function() {
                                                showToastr('error', 'Error!',
                                                    'Terjadi kesalahan server');
                                                button.prop('disabled', false).text(
                                                    'Ambil'
                                                ); // kembalikan tombol jika error
                                            }
                                        })

                                    });
                                    $("#bisa_krs").removeClass("sembunyi");
                                    // isi dropdown sekali saja dari semester 1 sampai semester sekarang
                                    function initSemesterOptions(semNow) {
                                        var $f = $('#filter_semester');
                                        $f.empty().append(
                                            '<option value="all">Semua Semester</option>');
                                        for (var i = 1; i <= semNow; i++) {
                                            $f.append('<option value="' + i + '">Semester ' + i +
                                                '</option>');
                                        }
                                        $f.val(semNow); // default pilih semester sekarang
                                    }

                                    // panggil sekali setelah ajax pertama
                                    table.on('xhr.dt', function(e, settings, json, xhr) {
                                        if (json && json.semester_sekarang) {
                                            if ($('#filter_semester option').length <= 1) {
                                                initSemesterOptions(json.semester_sekarang);
                                            }
                                        }
                                    });
                                    $('#filter_semester').on('change', function() {
                                        var $tb = $('#tbambilkrs');
                                        var $wrapper = $tb.closest('.dataTables_wrapper');

                                        var $loading = $(
                                            '<div id="loadingOverlay" style="position:absolute;top:0;left:0;width:100%;height:100%;' +
                                            'background:rgba(255,255,255,0.7);display:flex;align-items:center;justify-content:center;' +
                                            'z-index:9999;font-weight:bold;">Loading...</div>'
                                        );
                                        $wrapper.css('position', 'relative').append($loading);

                                        table.ajax.reload(function() {
                                            $('#loadingOverlay').remove();
                                        });
                                    });

                                }
                            }
                        }
                    }
                    // console.log(Date.now());
                    // console.log(Date.parse(tglakhir));
                }
            });
            // };





            bataskuota();

            function bataskuota() {
                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/ambil-krs",
                    method: "GET",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: {
                        nim: nim,
                        tahun: tahun,
                        kode_prodi: kode_prodi,
                        semester: semester
                    },
                    dataSrc: "batasambilsks",
                    success: function(data, status, xhr) {
                        console.log(data.batasambilsks.batas_sks);
                        $("#batassks").html(data.batasambilsks.batas_sks);
                        $("#ambilsks").html(data.batasambilsks.sks_ambil);
                    }
                });
            };


        });
    </script>
@stop
