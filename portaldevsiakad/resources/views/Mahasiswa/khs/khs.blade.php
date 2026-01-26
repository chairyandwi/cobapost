@extends('layout')

@section('content')
    <div class="box cek-kuesioner">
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
            <div class="table-responsive">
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
                    {{-- <a href="javascript:void(0)" class="btn btn-sm btn-success" id="cetak_khs" data-nim="{{$session_nim}}" data-smt="{{$session_semester}}" data-th="{{$session_tahun}}"><i class="fa fa-print"></i> Print
                          </a> --}}
                </div>
            </div>

        </div>
        <!-- /.box-body -->
    </div>
@endsection

@section('script-master')
    <script type="text/javascript">
        function cetak_khs(nim, tahun, semester, id = '') {
            var link = ""
            var id = $('#filtertahun').val();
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


        $(document).ready(function() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";

            var kode_prodi = $('#kode_prodi').val();
            var nim = $('#nim').val();
            var tahun = $('#tahun').val();
            var semester = $('#semester').val();
            // var token = $('#token').val();

            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}mahasiswa/khs-mhs",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    nim: nim,
                    tahun: tahun,
                    semester: semester
                },
                success: function(result) {
                    if (result.success) {
                        var data = result.data;

                        // if (!data.kuesioner_lengkap) {
                        //     if (!data.kuesioner_dosen_lengkap && !data.kuesioner_univ_lengkap) {
                        //         $('.cek-kuesioner').html(`
                    //             <div class="alert alert-danger">
                    //                 <strong>MAAF!</strong> KHS Anda tidak bisa diakses. Silakan isi
                    //                 <a href="{{ route('mhskuesionerpenilaiandosen') }}"><b>Kuesioner Dosen</b></a> dan
                    //                 <a href="{{ route('mhskuesionerpenilaianuniv') }}"><b>Kuesioner Universitas</b></a>.
                    //             </div>
                    //         `);
                        //     } else if (!data.kuesioner_dosen_lengkap) {
                        //         $('.cek-kuesioner').html(`
                    //             <div class="alert alert-danger">
                    //                 <strong>MAAF!</strong> KHS Anda tidak bisa diakses. Silakan isi
                    //                 <a href="{{ route('mhskuesionerpenilaiandosen') }}"><b>Kuesioner Dosen</b></a>.
                    //             </div>
                    //         `);
                        //     } else if (!data.kuesioner_univ_lengkap) {
                        //         $('.cek-kuesioner').html(`
                    //             <div class="alert alert-danger">
                    //                 <strong>MAAF!</strong> KHS Anda tidak bisa diakses. Silakan isi
                    //                 <a href="{{ route('mhskuesionerpenilaianuniv') }}"><b>Kuesioner Universitas</b></a>.
                    //             </div>
                    //         `);
                        //     }
                        // } else {
                        // load khsfull
                        window.location.href = "{{ route('mhskhsfull') }}";


                        // }
                    }
                }

            })

        });
    </script>
@stop
