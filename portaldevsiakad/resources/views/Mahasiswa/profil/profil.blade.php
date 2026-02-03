@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Profil Mahasiswa</h3>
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
    <div class="row">
        <div class="col-12">
            <div class="box box-widget widget-user">
            <!-- Add the bg color to the header using any of the bg-* classes -->
            <div class="widget-user-header bg-black d-flex justify-content-between align-items-center" style="background-color: rgb(255, 144, 103)">
                <!-- Kiri: Nama dan Prodi -->
                <div>
                    <h3 class="widget-user-username" id="nama_lengkap_profil"></h3>
                    <h6 class="widget-user-desc" id="nama_prodi_profil"></h6>
                </div>

                <!-- Kanan: Dosen Wali -->
                <div class="text-right">
                    <h4 class="widget-user-desc mb-0" id="dosenwali"></h4>
                    <span class="description-text">Dosen Wali</span>
                </div>
            </div>

            <div class="widget-user-image">
                <img id="foto_mahasiswa" class="rounded-circle" src="{{ url('images/nouser.gif') }}" alt="User Avatar">
            </div>
            <div class="box-footer">
                <div class="row">
                <div class="col-sm-2">
                    <div class="description-block">
                    <h5 class="description-header">NIM</h5>
                    <span class="description-text" id="nim_side"></span>
                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-2 br-1 bl-1">
                    <div class="description-block">
                    <h5 class="description-header">Program</h5>
                    <span class="description-text" id="nama_program_pendidikan_side"></span>
                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-2">
                    <div class="description-block">
                    <h5 class="description-header">Angkatan</h5>
                    <span class="description-text" id="tahun_angkatan_side"></span>
                    </div>
                    <!-- /.description-block -->
                </div>
                <div class="col-sm-2">
                    <div class="description-block">
                    <h5 class="description-header">Program Studi</h5>
                    <span class="description-text" id="prodi_side"></span>
                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-2 br-1 bl-1">
                    <div class="description-block">
                    <h5 class="description-header">Fakultas</h5>
                    <span class="description-text" id="fakultas_side"></span>
                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-2">
                    <div class="description-block">
                    <h5 class="description-header">Tahun Kurikulum</h5>
                    <span class="description-text" id="tahun_kurikulum_side"></span>
                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
            </div>
        </div>
        </div>


        <div class="col-12">
			  <div class="box box-default">
				<div class="box-header with-border">
				  <h4 class="box-title">Profil Mahasiswa</h4>
				  <h6 class="box-subtitle">Menginformasikan data mahasiswa secara lengkap sesuai data yang terdata oleh pihak akademik</h6>
				</div>
				<!-- /.box-header -->
				<div class="box-body">
					<!-- Nav tabs -->
					<ul class="nav nav-tabs customtab" role="tablist">
						<li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#profilpersonal" role="tab"><span class="hidden-sm-up"><i class="ion-home"></i></span> <span class="hidden-xs-down">Personal</span></a> </li>
						<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#profilpendidikan" role="tab"><span class="hidden-sm-up"><i class="ion-person"></i></span> <span class="hidden-xs-down">Pendidikan Terakhir</span></a> </li>
						<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#profilayah" role="tab"><span class="hidden-sm-up"><i class="ion-email"></i></span> <span class="hidden-xs-down">Ayah</span></a> </li>
						<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#profilibu" role="tab"><span class="hidden-sm-up"><i class="ion-email"></i></span> <span class="hidden-xs-down">Ibu</span></a> </li>
					</ul>
					<!-- Tab panes -->
					<div class="tab-content">
						<div class="tab-pane active" id="profilpersonal" role="tabpanel">
							<div class="p-15">    
                                            <div class="form-group row">                                                                            
                                                <label for="inputName" class="col-sm-2 control-label">Nama Lengkap</label>
                        
                                                <div class="col-sm-9">
                                                <input class="form-control" type="hidden" name="nim" id="nim" value="{{ $session_nim }}">
                                                <input type="hidden" class="form-control" id="no_pendaftaran" name="no_pendaftaran">
                                                <p>: <span class="text-gray pl-10" id="nama_lengkap">-</span></p>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-2 control-label">NIK KTP</label>
                                                <div class="col-sm-9">
                                                <p>: <span class="text-gray pl-10" id="nik_ktp">-</span></p>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-2 control-label">Email</label>
                                                <div class="col-sm-9">
                                                <p>: <span class="text-gray pl-10" id="email_side">-</span></p>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-2 control-label">No Telepon</label>
                                                <div class="col-sm-9">
                                                <p>: <span class="text-gray pl-10" id="phone_side">-</span></p>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="inputEmail" class="col-sm-2 control-label">Tempat/tgl lahir</label>

                                                <div class="col-sm-9">
                                                <p>: <span class="text-gray pl-10" id="tempat_lahir">-</span>/<span class="text-gray pl-10" id="tgl_lahir">-</span></p>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                    <label for="inputExperience" class="col-sm-2 control-label">Alamat</label>  
                                                    <div class="col-sm-9">
                                                    <p>: RT:<span class="text-gray pl-10" id="rt">-</span>, RW:<span class="text-gray pl-10" id="rw">-</span>, Kode Pos:<span class="text-gray pl-10" id="kode_pos">-</span></p>
                                                    </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-sm-2 control-label">Jenis Kelamin</label>

                                                <div class="col-sm-9">
                                                <p>: <span class="text-gray pl-10" id="jk">-</span></p>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-sm-2 control-label">Agama</label>

                                                <div class="col-sm-9">
                                                <p>: <span class="text-gray pl-10" id="agama">-</span></p>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-sm-2 control-label">Kewarganegaraan</label>

                                                <div class="col-sm-9">
                                                <p>: <span class="text-gray pl-10" id="kwg">-</span></p>
                                                </div>
                                            </div>
							</div>
						</div>
						<div class="tab-pane" id="profilpendidikan" role="tabpanel">
							<div class="p-15">
                            <div class="form-group row">
                                    <label for="inputName" class="col-sm-2 control-label">Pendidikan Terakhir</label>
            
                                    <div class="col-sm-9">
                                    <p>: <span class="text-gray pl-10" id="pendidikan_terakhir">-</span></p>
                                    </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="inputName" class="col-sm-2 control-label">Jurusan</label>
                
                                    <div class="col-sm-9">
                                    <p>: <span class="text-gray pl-10" id="jurusan_slta">-</span></p>
                                    </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputName" class="col-sm-2 control-label">Alamat</label>
                
                                    <div class="col-sm-9">
                                    <p>: <span class="text-gray pl-10" id="alamat_slta">-</span></p>
                                    </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="inputName" class="col-sm-2 control-label">Nomor Ijazah</label>
                
                                    <div class="col-sm-9">
                                    <p>: <span class="text-gray pl-10" id="no_ijazah_slta">-</span></p>
                                    </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputName" class="col-sm-2 control-label">Tahun Ijazah</label>
                
                                    <div class="col-sm-9">
                                    <p>: <span class="text-gray pl-10" id="tahun_ijazah_slta">-</span></p>
                                    </div>
								</div>
							</div>
						</div>
						<div class="tab-pane" id="profilayah" role="tabpanel">
							<div class="p-15">			
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 control-label">Nama Ayah</label>

                                <div class="col-sm-9">
                                <p>: <span class="text-gray pl-10" id="nama_ayah">-</span></p>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 control-label">Agama</label>

                                <div class="col-sm-9">
                                <p>: <span class="text-gray pl-10" id="agama_ayah">-</span></p>
                                </div>
                                </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 control-label">Pendidikan</label>

                            <div class="col-sm-9">
                            <p>: <span class="text-gray pl-10" id="pendidikan_ayah">-</span></p>
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 control-label">Pekerjaan</label>

                                <div class="col-sm-9">
                                <p>: <span class="text-gray pl-10" id="pekerjaan_ayah">-</span></p>
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 control-label">Penghasilan</label>

                                <div class="col-sm-9">
                                <p>: <span class="text-gray pl-10" id="penghasilan_ayah">-</span></p>
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 control-label">Phone</label>

                                <div class="col-sm-9">
                                <p>: <span class="text-gray pl-10" id="phone_ayah">-</span></p>
                            </div>
                            </div>
                            <div class="form-group row">
                            <label for="inputEmail" class="col-sm-2 control-label">Alamat Lengkap</label>
    
                            <div class="col-sm-9">
                            <p>: <span class="text-gray pl-10" id="alamat_ayah">-</span></p>
                            </div>
                            </div>
							</div>
						</div>
						<div class="tab-pane" id="profilibu" role="tabpanel">
							<div class="p-15">			
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 control-label">Nama Ibu</label>

                                <div class="col-sm-9">
                                <p>: <span class="text-gray pl-10" id="nama_ibu">-</span></p>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 control-label">Agama</label>

                                <div class="col-sm-9">
                                <p>: <span class="text-gray pl-10" id="agama_ibu">-</span></p>
                                </div>
                                </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 control-label">Pendidikan</label>

                            <div class="col-sm-9">
                            <p>: <span class="text-gray pl-10" id="pendidikan_ibu">-</span></p>
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 control-label">Pekerjaan</label>

                                <div class="col-sm-9">
                                <p>: <span class="text-gray pl-10" id="pekerjaan_ibu">-</span></p>
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 control-label">Penghasilan</label>

                                <div class="col-sm-9">
                                <p>: <span class="text-gray pl-10" id="penghasilan_ibu">-</span></p>
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-2 control-label">Phone</label>

                                <div class="col-sm-9">
                                <p>: <span class="text-gray pl-10" id="phone_ibu">-</span></p>
                            </div>
                            </div>
                            <div class="form-group row">
                            <label for="inputEmail" class="col-sm-2 control-label">Alamat Lengkap</label>
    
                            <div class="col-sm-9">
                            <p>: <span class="text-gray pl-10" id="alamat_ibu">-</span></p>
                            </div>
                            </div>
							</div>
						</div>
					</div>
				</div>
				<!-- /.box-body -->
			  </div>
			  <!-- /.box -->
			</div>
			<!-- /.col -->

</section>
<!-- /.content -->
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {

});

        $(document).ready(function() {
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";
        var nim = $('#nim').val();

        $.ajax({
            type: 'POST',
            dataType: "json",
            url: "{{ config('setting.second_url') }}mahasiswa/profil-personal",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
            data: {
                nim: nim
            },
            success: function(result) {
                console.log(result);
                    $('#nim_side').html(result.nim);
                    $('#nama_program_pendidikan_side').html(result.nama_program_pendidikan);
                    $('#tahun_angkatan_side').html(result.tahun_angkatan);
                    $('#email_side').html(result.email_mhs || result.email || '');
                    $('#phone_side').html(result.telp || result.no_telp || result.no_telepon || '');
                    $('#prodi_side').html(result.nama_program_studi);
                    $('#nama_prodi_profil').html(result.nama_program_studi);
                    $('#fakultas_side').html(result.nama_fakultas);
                    $('#tahun_kurikulum_side').html(result.tahun_kurikulum);
                    $('#nama_lengkap').html(result.nama_mahasiswa);
                    $('#no_pendaftaran').html(result.no_pendaftaran);
                    $('#no_pendaftaran2').val(result.no_pendaftaran);
                    $('#no_pendaftaran3').val(result.no_pendaftaran);
                    $('#no_pendaftaran4').val(result.no_pendaftaran);
                    $('#nama_lengkap_profil').html(result.nama_mahasiswa);
                    $('#dosenwali').html(result.dosenwali);
                    var tempatLahir = result.tempat_lahir_mhs || result.tempat_lahir || '';
                    var tanggalLahir = result.tanggal_lahir_mhs || result.tanggal_lahir || '';
                    $('#ttl').html(result.ttl || (tempatLahir && tanggalLahir ? (tempatLahir + ' / ' + tanggalLahir) : ''));
                    $('#nik_ktp').html(result.nik_mhs || result.nik || '');
                    $('#tempat_lahir').html(tempatLahir);
                    $('#tgl_lahir').html(tanggalLahir);
                    $('#alamat_lengkap').html(result.alamat_lengkap);
                    $('#alamat_asal').text(result.alamat_asal);
                    $('#rt').html(result.rt);
                    $('#rw').html(result.rw);
                    $('#kode_pos').html(result.kode_pos);
                    $('#jk').html(result.kd_jk);
                    $('#jenis_kelamin').html(result.jk);
                    $('#agama').html(result.nama_agama);
                    $('#editagama').html(result.kode_agama);
                    $('#status_mhs').val(result.status_mhs);
                    $('#kode_provinsi').html(result.kode_provinsi);
                    $('#kode_kabupaten').html(result.kode_kabupaten);
                    $('#kode_kabupaten1').val(result.kode_kabupaten);
                    $('#kwg').html(result.nama_kewarganegaraan);
                    $('#kode_kewarganegaraan11').val(result.kode_kewarganegaraan);

                    $('#pendidikan_terakhir').html(result.pendidikan_nama);
                    $('#jurusan_slta').html(result.jurusan_slta);
                    $('#alamat_slta').html(result.alamat_slta);
                    $('#no_ijazah_slta').html(result.no_ijazah_slta);
                    $('#tahun_ijazah_slta').html(result.tahun_ijazah_slta);

                    if (result.foto_mhs) {
                        $('#foto_mahasiswa').attr('src', "{{ url('foto_mahasiswa') }}/" + result.foto_mhs);
                    } else {
                        $('#foto_mahasiswa').attr('src', "{{ url('images/nouser.gif') }}");
                    }

                    profil_ayah(result.no_pendaftaran);
                    profil_ibu(result.no_pendaftaran);
            }
        });
function profil_ayah(id){
    $.ajax({
            type: 'POST',
            dataType: "json",
            url: "{{ config('setting.second_url') }}mahasiswa/profil-ayah",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
            data: {
                no_pendaftaran: id
            },
            success: function(result) {
                console.log(result);
                    $('#nama_ayah').html(result.nama);
                    $('#agama_ayah').html(result.nama_agama);
                    $('#pendidikan_ayah').html(result.pendidikan_nama);
                    $('#pekerjaan_ayah').html(result.pekerjaan_nama);
                    $('#penghasilan_ayah').html(result.penghasilan_nama);
                    $('#phone_ayah').html(result.telepon_ayah);
                    $('#alamat_ayah').html(result.alamat_ayah);
                    $('#rt_ayah').html(result.rt);
                    $('#rw_ayah').html(result.rw);
                    $('#alamat_asal_ayah').html(result.alamat);
                    $('#kode_pos_ayah').html(result.kode_pos);
                    $('#kode_provinsi_ayah').html(result.kode_propinsi);
                    $('#kode_provinsi_ibu').html(result.kode_propinsi);
            }
        });
}

    function profil_ibu(id){
        $.ajax({
            type: 'POST',
            dataType: "json",
            url: "{{ config('setting.second_url') }}mahasiswa/profil-ibu",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
            data: {
                no_pendaftaran: id
            },
            success: function(result) {
                console.log(result);
                    $('#nama_ibu').html(result.nama);
                    $('#agama_ibu').html(result.nama_agama);
                    $('#pendidikan_ibu').html(result.pendidikan_nama);
                    $('#pekerjaan_ibu').html(result.pekerjaan_nama);
                    $('#penghasilan_ibu').html(result.penghasilan_nama);
                    $('#phone_ibu').html(result.telepon);
                    $('#alamat_ibu').html(result.alamat_ibu);
                    $('#rt_ibu').html(result.rt);
                    $('#rw_ibu').html(result.rw);
                    $('#alamat_asal_ibu').html(result.alamat);
                    $('#kode_pos_ibu').html(result.kode_pos);
            }
        });
    }

        function startSpinner() {
            $("#btsubmit").prop("disabled", true);
            $("#btsubmit").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...'
            );
        }

        function stopSpinner() {
            $("#btsubmit").prop("disabled", false);
            $("#btsubmit").html('<i class="fa fa-upload"></i> Upload');
        }

        $("#form_upload_foto").on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ config('setting.second_url') }}mahasiswa/upload-foto",
                    method: "POST",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
                    data: new FormData(this),
                    processData: false,
                    contentType: false,
                    cache: false,
                    beforeSend: function() {
                        // $("#btimport").prop('disabled', true);
                        startSpinner();
                    },
                    success: function(data) {
                        if (data.error) {
                            showToastr('error', 'Error!', data.error);
                            // $("#btimport").prop('disabled', false);
                            stopSpinner();
                        } else if (data.success) {
                            showToastr('success', 'Success!', data.success);
                            stopSpinner();
                        }
                    },
                    error: function(xhr, status, error) {
                        stopSpinner();
                        showToastr('error', 'Error!', xhr.responseText);
                    }
                })
            })
            
                // edit
                $('#edit1').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    $.ajax({
                        url: "{{ config('setting.second_url') }}mahasiswa/edit-Personal",
                        method: "POST",
                        data: form_data,
                        dataType: "json",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        beforeSend: function() {
                            $("#btsubmitpersonal").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                reload();
                                // $("#btsubmitpersonal").prop('disabled', false);
                            } else if (data.success) {
                                // $('#modal_edit2').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                reload();
                                $('#edit1')[0].reset();
                                // $("#btsubmitpersonal").prop('disabled', false);
                            }
                        }
                    })
                });


        });
    </script>
@stop
