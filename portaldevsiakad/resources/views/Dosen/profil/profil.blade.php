@extends('layout')

@section('content')
    <div class="container-full">
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="page-title">Profil Dosen</h3>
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
            <div class="widget-user-header bg-black" style="background-color: rgb(255, 144, 103)">
                <h3 class="widget-user-username" id="nama_lengkap_profil"></h3>
                <h6 class="widget-user-desc" id="nama_prodi_profil"></h6>
            </div>
            <div class="widget-user-image">
                <img class="rounded-circle" src="{{ url('images/nouser.gif') }}" alt="User Avatar">
            </div>
            <div class="box-footer">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="description-block">
                        <h5 class="description-header">NIDN dosen</h5>
                        <span class="description-text" id="nidn"></span>
                        </div>
                        <!-- /.description-block -->
                    </div>
                    <!-- /.col -->
                    <div class="col-sm-6 br-1 bl-1">
                        <div class="description-block">
                        <h5 class="description-header">Jabatan</h5>
                        <span class="description-text">{{ $session_tipe }}</span>
                        </div>
                        <!-- /.description-block -->
                    </div>
                    <!-- /.col -->
                    <div class="col-sm-6 br-1 bl-1">
                        <div class="description-block">
                        <h5 class="description-header">Program Studi</h5>
                        <span class="description-text" id="prodi_side"></span>
                        </div>
                        <!-- /.description-block -->
                    </div>
                    <!-- /.col -->
                    <div class="col-sm-6">
                        <div class="description-block">
                        <h5 class="description-header">Fakultas</h5>
                        <span class="description-text" id="fakultas_side"></span>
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
				  <h4 class="box-title">Profil Dosen</h4>
				  <h6 class="box-subtitle">Menginformasikan data dosen secara lengkap sesuai data yang terdata oleh pihak akademik</h6>
				</div>
				<!-- /.box-header -->
				<div class="box-body">
					<!-- Nav tabs -->
					<ul class="nav nav-tabs customtab" role="tablist">
						<li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#profilpersonal" role="tab"><span class="hidden-sm-up"><i class="ion-home"></i></span> <span class="hidden-xs-down">Data Diri</span></a> </li>
					</ul>
					<!-- Tab panes -->
					<div class="tab-content">
						<div class="tab-pane active" id="profilpersonal" role="tabpanel">
							<div class="p-15">                                    
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-1 control-label">Nama Lengkap</label>
                                                <div class="col-sm-10">
                                                <input class="form-control" type="hidden" name="kode_dosen" id="kode_dosen" value="{{ $session_kode_dosen }}">
                                                <p>: <span class="text-gray pl-10" id="nama_lengkap">-</span></p>
                                                </div>
                                            </div>                                
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-1 control-label">NIK KTP</label>
                                                <div class="col-sm-10">
                                                <p>: <span class="text-gray pl-10" id="nik_ktp">-</span></p>
                                                </div>
                                            </div>                       
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-1 control-label">Email</label>
                                                <div class="col-sm-10">
                                                <p>: <span class="text-gray pl-10" id="email_side">-</span></p>
                                                </div>
                                            </div>                      
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-1 control-label">Email Kampus</label>
                                                <div class="col-sm-10">
                                                <p>: <span class="text-gray pl-10" id="emailup_side">-</span></p>
                                                </div>
                                            </div>                   
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-1 control-label">No Telepon</label>
                                                <div class="col-sm-10">
                                                <p>: <span class="text-gray pl-10" id="phone_side">-</span></p>
                                                </div>
                                            </div>               
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-1 control-label">Telepon Rumah</label>
                                                <div class="col-sm-10">
                                                <p>: <span class="text-gray pl-10" id="phonerumah_side">-</span></p>
                                                </div>
                                            </div>          
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-1 control-label">Tempat/tgl lahir</label>
                                                <div class="col-sm-10">
                                                <p>: <span class="text-gray pl-10" id="tempat_lahir">-</span> / <span class="text-gray pl-10" id="tgl_lahir">-</span></p>
                                                </div>
                                            </div>     
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-1 control-label">Alamat (KTP)</label>
                                                <div class="col-sm-10">
                                                <p>: <span class="text-gray pl-10" id="alamat_lengkap">-</span></p>
                                                </div>
                                            </div> 
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-1 control-label">Jenis Kelamin</label>
                                                <div class="col-sm-10">
                                                <p>: <span class="text-gray pl-10" id="jenis_kelamin">-</span></p>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-1 control-label">Agama</label>
                                                <div class="col-sm-10">
                                                <p>: <span class="text-gray pl-10" id="agama">-</span></p>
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
        var kode_dosen = $('#kode_dosen').val();

        $.ajax({
            type: 'POST',
            dataType: "json",
            url: "{{ config('setting.second_url') }}dekanat/profil-personal",
                    headers: {
                        "Authorization": 'Bearer ' + token,
                        "username": userlogin
                    },
            data: {
                kode_dosen: kode_dosen
            },
            success: function(result) {
                console.log(result);
                const dash = '-';
                const valOrDash = (value) => {
                    if (value === undefined || value === null) return dash;
                    const text = String(value).trim();
                    return text === '' ? dash : text;
                };

                    $('#nama_program_pendidikan_side').html(valOrDash(result.nama_program_pendidikan));
                    $('#tahun_angkatan_side').html(valOrDash(result.tahun_angkatan));
                    $('#email_side').html(valOrDash(result.email));
                    $('#emailup_side').html(valOrDash(result.email_up));
                    $('#nidn').html(valOrDash(result.nidn));
                    $('#alamat_lengkap').html(valOrDash(result.alamat_lengkap));
                    $('#phone_side').html(valOrDash(result.hp));
                    $('#phonerumah_side').html(valOrDash(result.telp_rumah));
                    $('#prodi_side').html(valOrDash(result.nama_program_studi));
                    $('#nama_prodi_profil').html(valOrDash(result.nama_program_studi));
                    $('#fakultas_side').html(valOrDash(result.nama_fakultas));
                    $('#tahun_kurikulum_side').html(valOrDash(result.tahun_kurikulum));
                    $('#nama_lengkap').html(valOrDash(result.dosen));
                    $('#nama_lengkap_profil').html(valOrDash(result.dosen));
                    $('#ttl').html(valOrDash(result.ttl));
                    $('#nik_ktp').html(valOrDash(result.nik));
                    $('#tempat_lahir').html(valOrDash(result.tempat_lahir));
                    $('#tgl_lahir').html(valOrDash(result.tanggal_lahir));
                    $('#alamat_asal').text(valOrDash(result.alamat_asal));
                    $('#rt').html(valOrDash(result.rt));
                    $('#rw').html(valOrDash(result.rw));
                    $('#kode_pos').html(valOrDash(result.kode_pos));
                    // $('#jk').html(result.jk);
                    const jenisKelamin = result.nama_jenis_kelamin || result.jenis_kelamin;
                    $('#jenis_kelamin').html(valOrDash(jenisKelamin));
                    const agamaValue = result.nama_agama || result.id_agama || result.kode_agama;
                    $('#agama').html(valOrDash(agamaValue));
                    $('#editagama').html(valOrDash(result.kode_agama));
                    $('#status_mhs').val(valOrDash(result.status_mhs));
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
