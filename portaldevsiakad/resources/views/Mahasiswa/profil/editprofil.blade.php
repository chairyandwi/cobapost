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
<section class="content">
    <div class="row">
        <div class="col-12 col-lg-5 col-xl-4">
            <div class="box box-widget widget-user">
            <div class="widget-user-header bg-black" style="background-color: rgb(255, 144, 103)">
                <h3 class="widget-user-username" id="nama_lengkap_profil"></h3>
                <h6 class="widget-user-desc" id="nama_prodi_profil"></h6>
            </div>
            <div class="widget-user-image">
                <img id="foto_mahasiswa2" class="rounded-circle" src="{{ url('images/nouser.gif') }}" alt="User Avatar">
            </div>
            <div class="box-footer">
                <div class="row">
                <div class="col-sm-4">
                    <div class="description-block">
                    <h5 class="description-header">NIM</h5>
                    <span class="description-text" id="nim_side"></span>
                    </div>
                </div>
                <div class="col-sm-4 br-1 bl-1">
                    <div class="description-block">
                    <h5 class="description-header">Program</h5>
                    <span class="description-text" id="nama_program_pendidikan_side"></span>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="description-block">
                    <h5 class="description-header">Angkatan</h5>
                    <span class="description-text" id="tahun_angkatan_side"></span>
                    </div>
                </div>
                </div>
            </div>
            </div>
            <div class="box">
            <div class="box-body box-profile">            
                <div class="row">
                <div class="col-12">
                    <div>
                        <p>Program Studi :<span class="text-gray pl-10" id="prodi_side">-</span></p>
                        <p>Fakultas :<span class="text-gray pl-10" id="fakultas_side">-</span></p>
                        <p>Tahun Kurikulum :<span class="text-gray pl-10" id="tahun_kurikulum_side">-</span></p>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>

        <div class="col-12 col-lg-7 col-xl-8">
            
            <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active"><a data-toggle="tab" href="#tab1">Data Pribadi</a></li>
                <li><a data-toggle="tab" href="#tab2">Pendidikan</a></li>
                <li><a data-toggle="tab" href="#tab3">Ayah</a></li>
                <li><a data-toggle="tab" href="#tab4">Ibu</a></li>
                <li><a data-toggle="tab" href="#tab5">Upload Foto</a></li>
            </ul>


            <div class="tab-content">
                <div class="active tab-pane" id="tab1">
                    <div class="box p-15">		
                        <form class="form-horizontal form-element col-12" id="edit1" method="POST" enctype="multipart/form-data">
                            <div class="form-group row">
                            <label for="inputName" class="col-sm-3 control-label">Nama Lengkap</label>
    
                            <div class="col-sm-9">
                                <input class="form-control" type="hidden" name="nim" id="nim" value="{{ $session_nim }}">
                                <input type="hidden" class="form-control" id="no_pendaftaran" name="no_pendaftaran">
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap">
                            </div>
                            </div>
                            <div class="form-group row">
                            <label for="inputName" class="col-sm-3 control-label">NIK KTP</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="nik_ktp" name="nik_ktp">
                            </div>
                            </div>
                            <div class="form-group row">
                            <label for="inputName" class="col-sm-3 control-label">Email</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="email_side" name="email_side">
                            </div>
                            </div>
                            <div class="form-group row">
                            <label for="inputName" class="col-sm-3 control-label">No Telepon</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="phone_side" name="phone_side">
                            </div>
                            </div>
                            <div class="form-group row">
                            <label for="inputEmail" class="col-sm-3 control-label">Tempat/tgl lahir</label>
    
                            <div class="col-sm-4">
                                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir">
                            </div>
                            <div class="col-sm-5">
                                <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir">
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputExperience" class="col-sm-3 control-label">Alamat (KTP)</label>
                                <label for="inputExperience" class="control-label">Provinsi :</label>   
                                <div class="col-sm-4">
                                                <select class="form-control" id="kode_provinsi" name="kode_provinsi"
                                                    style="width: 100%;">
                                                    <option value="">Pilih Provinsi</option>
                                                </select>
                                </div>    
                                <!-- <input type="hidden" id="kd_provinsi" name="kd_provinsi"> -->
                                <!-- <input type="text" id="kode_kabupaten1" name="kode_kabupaten1"> -->
                                <label for="inputExperience" class="control-label">Kabupaten :</label>  
                                <div class="col-sm-3">
                                                <select class="form-control" id="kode_kabupaten" name="kode_kabupaten"
                                                    style="width: 100%;">
                                                    <option value="">Pilih Provinsi dulu</option>
                                                </select>
                                </div>                            
                                </div>
                            <div class="form-group row">
                                <label for="inputExperience" class="col-sm-3 control-label"></label>
                                <label for="inputExperience" class="control-label">RT :</label>        
                                <div class="col-sm-2">
                                    <input type="text" class="form-control" id="rt" name="rt">
                                </div>
                                <label for="inputExperience" class="control-label">RW :</label>  
                                <div class="col-sm-2">
                                    <input type="text" class="form-control" id="rw" name="rw">
                                </div>
                                <label for="inputExperience" class="control-label">Kode Pos :</label>  
                                <div class="col-sm-2">
                                    <input type="text" class="form-control" id="kode_pos" name="kode_pos">
                                </div>                                
                            </div>
                            <div class="form-group row">
                            <label for="inputEmail" class="col-sm-3 control-label">Alamat</label>
    
                            <div class="col-sm-9">
                            <textarea class="form-control" id="alamat_asal" name="alamat_asal"></textarea>
                            </div>
                            </div>
                            <div class="form-group row">
                            <label class="col-sm-3 control-label">Jenis Kelamin</label>
    
                            <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="jenis_kelamin"
                                                    data-placeholder="Pilih Jenis Kelamin" name="jenis_kelamin" required>
                                                    <option value="">Pilih Jenis Kelamin</option>
                                                    <option value=""></option>
                                                </select>
                            </div>
                            </div>

                            <div class="form-group row">
                            <label class="col-sm-3 control-label">Agama</label>
    
                            <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="editagama"
                                                    data-placeholder="Pilih Agama" name="editagama" required>
                                                    <option value="">Pilih Agama</option>
                                                    <option value=""></option>
                                                </select>
                            </div>
                            </div>
                            <div class="form-group row">
                            <label class="col-sm-3 control-label">Kewarganegaraan</label>
    
                            <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="kode_kewarganegaraan11"
                                                    data-placeholder="Pilih Kewarganegaraan" name="kode_kewarganegaraan11" required>
                                                    <option value="">Pilih Kewarganegaraan</option>
                                                    <option value=""></option>
                                                </select>
                            </div>
                            </div>
                        <div class="form-group row">
                            <label class="col-form-label col-lg-3"></label>
                            <div class="col-lg-9">
                                <button type="submit" class="btn btn-sm btn-rounded btn-primary" id="btsubmitpersonal"><i class="fa fa-save"></i> Simpan
                                </button>
                            </div>
                        </div>

                        </form>
                    </div>	
                </div>    
                <!-- /.tab-pane -->
                <div class="tab-pane" id="tab2">
                    <div class="box p-15">		
                        <form class="form-horizontal form-element col-12" id="editpendidikan" method="POST" enctype="multipart/form-data">
                            <div class="form-group row">
                            <label for="inputName" class="col-sm-3 control-label">Pendidikan Terakhir</label>
    
                            <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="pendidikan_terakhir"
                                                    data-placeholder="Pilih Pendidikan Terakhir" name="pendidikan_terakhir" required>
                                                    <option value="">Pilih Pendidikan Terakhir</option>
                                                    <option value=""></option>
                                                </select>
                                <input type="hidden" class="form-control" id="no_pendaftaran2" name="no_pendaftaran2">
                            </div>
                            </div>

                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Jurusan</label>
        
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="jurusan_slta" name="jurusan_slta">
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Alamat</label>
        
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="alamat_slta" name="alamat_slta">
                            </div>
                            </div>

                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Nomor Ijazah</label>
        
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="no_ijazah_slta" name="no_ijazah_slta">
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Tahun Ijazah</label>
        
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="tahun_ijazah_slta" name="tahun_ijazah_slta">
                            </div>
                            </div>
                        <div class="form-group row">
                            <label class="col-form-label col-lg-3"></label>
                            <div class="col-lg-9">
                                <button type="submit" class="btn btn-sm btn-rounded btn-primary" id="btsubmitpendidikanterakhir"><i class="fa fa-save"></i> Simpan
                                </button>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>    
                <!-- /.tab-pane -->
                <div class="tab-pane" id="tab3">
                    <div class="box p-15">		
                        <form class="form-horizontal form-element col-12" id="editayah" method="POST" enctype="multipart/form-data">			
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Nama Ayah</label>

                                <div class="col-sm-9">
                                <input type="hidden" class="form-control" id="no_pendaftaran3" name="no_pendaftaran3">
                                    <input type="text" class="form-control" id="nama_ayah" name="nama_ayah">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Agama</label>

                                <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="agama_ayah"
                                                    data-placeholder="Pilih Agama" name="agama_ayah" required>
                                                    <option value="">Pilih Agama</option>
                                                    <option value=""></option>
                                                </select>
                                </div>
                                </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Pendidikan</label>

                            <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="pendidikan_ayah"
                                                    data-placeholder="Pilih Pendidikan" name="pendidikan_ayah" required>
                                                    <option value="">Pilih Pendidikan</option>
                                                    <option value=""></option>
                                                </select>
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Pekerjaan</label>

                                <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="pekerjaan_ayah"
                                                    data-placeholder="Pilih Pekerjaan" name="pekerjaan_ayah" required>
                                                    <option value="">Pilih Pekerjaan</option>
                                                    <option value=""></option>
                                                </select>
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Penghasilan</label>

                                <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="penghasilan_ayah"
                                                    data-placeholder="Pilih Penghasilan" name="penghasilan_ayah" required>
                                                    <option value="">Pilih Penghasilan</option>
                                                    <option value=""></option>
                                                </select>
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Phone</label>

                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="phone_ayah" name="phone_ayah">
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputExperience" class="col-sm-3 control-label">Alamat (KTP)</label>
                                <label for="inputExperience" class="control-label">Provinsi :</label>        
                                <div class="col-sm-4">
                                                <select class="form-control" id="kode_provinsi_ayah" name="kode_provinsi_ayah"
                                                    style="width: 100%;">
                                                    <option value="">Pilih Provinsi</option>
                                                </select>
                                </div>
                                <label for="inputExperience" class="control-label">Kabupaten :</label>  
                                <div class="col-sm-3">
                                                <select class="form-control" id="kode_kabupaten_ayah" name="kode_kabupaten_ayah"
                                                    style="width: 100%;">
                                                    <option value="">Pilih Provinsi dulu</option>
                                                </select>
                                </div>                               
                            </div>
                            <div class="form-group row">
                                <label for="inputExperience" class="col-sm-3 control-label"></label>
                                <label for="inputExperience" class="control-label">RT :</label>        
                                <div class="col-sm-2">
                                    <input type="text" class="form-control" id="rt_ayah" name="rt_ayah">
                                </div>
                                <label for="inputExperience" class="control-label">RW :</label>  
                                <div class="col-sm-2">
                                    <input type="text" class="form-control" id="rw_ayah" name="rw_ayah">
                                </div>
                                <label for="inputExperience" class="control-label">Kode Pos :</label>  
                                <div class="col-sm-2">
                                    <input type="text" class="form-control" id="kode_pos_ayah" name="kode_pos_ayah">
                                </div>                                
                            </div>
                            <div class="form-group row">
                            <label for="inputEmail" class="col-sm-3 control-label">Alamat</label>
    
                            <div class="col-sm-9">
                            <textarea class="form-control" id="alamat_asal_ayah" name="alamat_asal_ayah"></textarea>
                            </div>
                            </div>
                        <div class="form-group row">
                            <label class="col-form-label col-lg-3"></label>
                            <div class="col-lg-9">
                                <button type="submit" class="btn btn-sm btn-rounded btn-primary" id="btsubmitayah"><i class="fa fa-save"></i> Simpan
                                </button>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
                <!-- /.tab-pane -->
                <div class="tab-pane" id="tab4">		

                    <div class="box p-15">		
                        <form class="form-horizontal form-element col-12" id="editibu" method="POST" enctype="multipart/form-data">			
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Nama Ibu</label>

                                <div class="col-sm-9">
                                <input type="hidden" class="form-control" id="no_pendaftaran4" name="no_pendaftaran4">
                                    <input type="text" class="form-control" id="nama_ibu" name="nama_ibu">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Agama</label>

                                <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="agama_ibu"
                                                    data-placeholder="Pilih Agama" name="agama_ibu" required>
                                                    <option value="">Pilih Agama</option>
                                                    <option value=""></option>
                                                </select>
                                </div>
                                </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Pendidikan</label>

                            <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="pendidikan_ibu"
                                                    data-placeholder="Pilih Pendidikan" name="pendidikan_ibu" required>
                                                    <option value="">Pilih Pendidikan</option>
                                                    <option value=""></option>
                                                </select>
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Pekerjaan</label>

                                <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="pekerjaan_ibu"
                                                    data-placeholder="Pilih Pekerjaan" name="pekerjaan_ibu" required>
                                                    <option value="">Pilih Pekerjaan</option>
                                                    <option value=""></option>
                                                </select>
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Penghasilan</label>

                                <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="penghasilan_ibu"
                                                    data-placeholder="Pilih Penghasilan" name="penghasilan_ibu" required>
                                                    <option value="">Pilih Penghasilan</option>
                                                    <option value=""></option>
                                                </select>
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputName" class="col-sm-3 control-label">Phone</label>

                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="phone_ibu" name="phone_ibu">
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputExperience" class="col-sm-3 control-label">Alamat (KTP)</label>
                                <label for="inputExperience" class="control-label">Provinsi :</label>        
                                <div class="col-sm-4">
                                                <select class="form-control" id="kode_provinsi_ibu" name="kode_provinsi_ibu"
                                                    style="width: 100%;">
                                                    <option value="">Pilih Provinsi</option>
                                                </select>
                                </div>
                                <label for="inputExperience" class="control-label">Kabupaten :</label>  
                                <div class="col-sm-3">
                                                <select class="form-control" id="kode_kabupaten_ibu" name="kode_kabupaten_ibu"
                                                    style="width: 100%;">
                                                    <option value="">Pilih Provinsi dulu</option>
                                                </select>
                                </div>                               
                            </div>
                            <div class="form-group row">
                                <label for="inputExperience" class="col-sm-3 control-label"></label>
                                <label for="inputExperience" class="control-label">RT :</label>        
                                <div class="col-sm-1">
                                    <input type="text" class="form-control" id="rt_ibu" name="rt_ibu">
                                </div>
                                <label for="inputExperience" class="control-label">RW :</label>  
                                <div class="col-sm-1">
                                    <input type="text" class="form-control" id="rw_ibu" name="rw_ibu">
                                </div>
                                <label for="inputExperience" class="control-label">Kode Pos :</label>  
                                <div class="col-sm-1">
                                    <input type="text" class="form-control" id="kode_pos_ibu" name="kode_pos_ibu">
                                </div>                                
                            </div>
                            <div class="form-group row">
                            <label for="inputEmail" class="col-sm-3 control-label">Alamat</label>
    
                            <div class="col-sm-9">
                            <textarea class="form-control" id="alamat_asal_ibu" name="alamat_asal_ibu"></textarea>
                            </div>
                            </div>
                        <div class="form-group row">
                            <label class="col-form-label col-lg-3"></label>
                            <div class="col-lg-9">
                                <button type="submit" class="btn btn-sm btn-rounded btn-primary" id="btsubmitibu"><i class="fa fa-save"></i> Simpan
                                </button>
                            </div>
                        </div>
                        </form>
                    </div>	  
                </div>
                <!-- /.tab-pane -->
                <div class="tab-pane" id="tab5">
                    <form id="form_upload_foto" method="POST" enctype="multipart/form-data">
                        @csrf			
                        <div class="form-group row">
                            <img id="foto_mahasiswa" src="{{ url('images/nouser.gif') }}" alt="Foto Profil" style="max-width:150px; border-radius:10px;">
                            <label class="col-form-label col-lg-3">Foto Profil</label>
                            <div class="col-lg-9">
                                <input type="hidden" name="nim_mhs" id="nim_mhs" class="form-control" value="{{ $session_nim }}">
                                <!-- <input type="file" name="file_upload" class="form-control"> -->
                                    <input type="file" name="file_upload" class="form-control"
                                        accept=".jpg,.png,.svg,.jpeg" required>
                                <span class="text-danger" style="font-size: 0.75em">* Silahkan upload foto formal dari Universitas Proklamasi dan maksimal ukuran file 200 KB.</span>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-form-label col-lg-3"></label>
                            <div class="col-lg-9">
                                <button type="submit" class="btn btn-sm btn-rounded btn-primary" id="btsubmit"><i class="fa fa-upload"></i> Upload
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            </div>
        </div>
        </div>
</section>
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {
});

        function cetak() {
            $("#printff")
                // /.hide()/
                .attr("src", "{{ url('akademik/cetak/cetaktahunajaran') }}")
                .appendTo("body");
        }
        $(document).ready(function() {
        var token = "{{ Session::get('token') }}";
        var userlogin = "{{ Session::get('username') }}";
        var nim = $('#nim').val();

        
    // status perubahan form
    let formChanged = {
        edit1: false,
        editpendidikan: false,
        editayah: false,
        editibu: false,
        form_upload_foto: false
    };

    // deteksi perubahan input dalam form
    $("form input, form select, form textarea").on("change keyup", function () {
        let formID = $(this).closest("form").attr("id");
        formChanged[formID] = true;
    });

    // cegah pindah tab kalau belum simpan
    $('a[data-toggle="tab"]').on('show.bs.tab', function (e) {

        let activeForm = $(".tab-pane.active").find("form").attr("id");

        if (activeForm && formChanged[activeForm] === true) {
            e.preventDefault();
            alert("Silakan klik SIMPAN dulu sebelum pindah tab.");
            return false;
        }
    });

    // RESET setelah form berhasil disimpan
    function resetFormStatus(formID) {
        formChanged[formID] = false;
    }
    function safeReload() {
        if (typeof reload === 'function') {
            reload();
        }
    }
    
    $('#kode_provinsi').on('change', function() {
        var kode_provinsi = $(this).val();
        console.log("kd_provinsi terpilih:", kode_provinsi);
        tampilkabupaten(kode_provinsi); // Panggil fungsi _ayah
    });
    
    $('#kode_provinsi_ayah').on('change', function() {
        var kode_provinsi_ayah = $(this).val();
        console.log("kd_provinsi terpilih:", kode_provinsi_ayah);
        tampilkabupaten_ayah(kode_provinsi_ayah); // Panggil fungsi _ayah
    });
    $('#kode_provinsi_ibu').on('change', function() {
        var kode_provinsi_ibu = $(this).val();
        console.log("kd_provinsi terpilih:", kode_provinsi_ibu);
        tampilkabupaten_ibu(kode_provinsi_ibu); // Panggil fungsi _ayah
    });

    function provinsi() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}mahasiswa/tampilprovinsi",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_provinsi + '"> ' + result[i]
                            .nama_provinsi + '</option>';
                    }
                    // console.log(result);
                    $('#kode_provinsi').html(s);
                     // Panggil _ayah jika ada provinsi yang sudah dipilih
                var selectedProvinsi = $('#kode_provinsi').val();
                if (selectedProvinsi) {
                    _ayah(selectedProvinsi);
                }
                }
            })
        }
        provinsi();
        function provinsi_ayah() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/tampilprovinsi",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_provinsi + '"> ' + result[i]
                            .nama_provinsi + '</option>';
                    }
                    // console.log(result);
                    $('#kode_provinsi_ayah').html(s);
                     // Panggil _ayah jika ada provinsi yang sudah dipilih
                var selectedProvinsi = $('#kode_provinsi_ayah').val();
                if (selectedProvinsi) {
                    tampilkabupaten_ayah(selectedProvinsi);
                }
                }
            })
        }
        provinsi_ayah();
        function provinsi_ibu() {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/tampilprovinsi",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_provinsi + '"> ' + result[i]
                            .nama_provinsi + '</option>';
                    }
                    // console.log(result);
                    $('#kode_provinsi_ibu').html(s);
                     // Panggil _ayah jika ada provinsi yang sudah dipilih
                var selectedProvinsi = $('#kode_provinsi_ibu').val();
                if (selectedProvinsi) {
                    tampilkabupaten_ibu(selectedProvinsi);
                }
                }
            })
        }
        provinsi_ibu();

        function tampilkabupaten(kd_provinsi, selectedKabupaten = null) {
            console.log("Provinsi dipilih: ", kd_provinsi);
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            if (!kd_provinsi) {
        $('#kode_kabupaten').html('<option value="">Pilih Provinsi dulu</option>');
        return;
    }

            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}mahasiswa/tampilkabupaten",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    kd_provinsi: kd_provinsi
                },
                success: function(result) {
                    let s = '<option value="">-Pilih-</option>';
                    for (let i = 0; i < result.length; i++) {
                        s += '<option value="'+result[i].kode_kabupaten+'">'+result[i].nama_kabupaten+'</option>';
                    }
                    $('#kode_kabupaten').html(s);

                    if (selectedKabupaten) {
                        $('#kode_kabupaten').val(selectedKabupaten).val(result.kode_kabupaten);
                    }
                }
            });
        }
        function tampilkabupaten_ayah(kd_provinsi, selectedKabupaten = null) {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/tampilkabupaten",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    kd_provinsi: kd_provinsi
                },
                success: function(result) {
                    let s = '<option value="">-Pilih-</option>';
                    for (let i = 0; i < result.length; i++) {
                        s += '<option value="'+result[i].kode_kabupaten+'">'+result[i].nama_kabupaten+'</option>';
                    }
                    $('#kode_kabupaten_ayah').html(s);

                    if (selectedKabupaten) {
                        $('#kode_kabupaten_ayah').val(selectedKabupaten).val(result.kode_kabupaten_ayah);
                    }
                }
            })
        }
        function tampilkabupaten_ibu(kd_provinsi, selectedKabupaten = null) {
            var token = "{{ Session::get('token') }}";
            var userlogin = "{{ Session::get('username') }}";
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/tampilkabupaten",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                data: {
                    kd_provinsi: kd_provinsi
                },
                success: function(result) {
                    let s = '<option value="">-Pilih-</option>';
                    for (let i = 0; i < result.length; i++) {
                        s += '<option value="'+result[i].kode_kabupaten+'">'+result[i].nama_kabupaten+'</option>';
                    }
                    $('#kode_kabupaten_ibu').html(s);

                    if (selectedKabupaten) {
                        $('#kode_kabupaten_ibu').val(selectedKabupaten).val(result.kode_kabupaten_ibu);
                    }
                }
            })
        }
        
        function editagama() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/edittampilagama",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_agama + '"> ' + result[i]
                            .nama_agama + '</option>';
                    }
                    // console.log(result);
                    $('#editagama').html(s);
                }
            })
        }
        editagama();
        function agama_ayah() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/edittampilagama",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_agama + '"> ' + result[i]
                            .nama_agama + '</option>';
                    }
                    // console.log(result);
                    $('#agama_ayah').html(s);
                }
            })
        }
        agama_ayah();
        function agama_ibu() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/edittampilagama",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_agama + '"> ' + result[i]
                            .nama_agama + '</option>';
                    }
                    // console.log(result);
                    $('#agama_ibu').html(s);
                }
            })
        }
        agama_ibu();

        function editkewarganegaraan() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/edittampilkewarganegaraan",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_kewarganegaraan + '"> ' + result[i]
                            .nama_kewarganegaraan + '</option>';
                    }
                    // console.log(result);
                    $('#kode_kewarganegaraan11').html(s);
                    if (result.kode_kewarganegaraan) {
                        $('#kode_kewarganegaraan11').val(result.kode_kewarganegaraan).val(result.kode_kewarganegaraan11);
                    }
                }
            })
        }
        editkewarganegaraan();
        function editpendidikanterakhir() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}mahasiswa/edittampilpendidikanterakhir",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].pendidikan_singkatan + '"> ' + result[i]
                            .pendidikan_nama + '</option>';
                    }
                    // console.log(result);
                    $('#pendidikan_terakhir').html(s);
                    if (result.pendidikan_singkatan) {
                        $('#pendidikan_terakhir').val(result.pendidikan_singkatan).val(result.pendidikan_terakhir);
                    }
                }
            })
        }
        editpendidikanterakhir();
        function editjenjangpendidikanayah() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/edittampiljenjangpendidikan",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].pendidikan_id + '"> ' + result[i]
                            .pendidikan_nama + '</option>';
                    }
                    // console.log(result);
                    $('#pendidikan_ayah').html(s);
                }
            })
        }
        editjenjangpendidikanayah();
        function editjenjangpendidikanibu() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/edittampiljenjangpendidikan",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].pendidikan_id + '"> ' + result[i]
                            .pendidikan_nama + '</option>';
                    }
                    $('#pendidikan_ibu').html(s);
                }
            })
        }
        editjenjangpendidikanibu();

        function editjenispekerjaanayah() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/edittampiljenispekerjaan",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].pekerjaan_id + '"> ' + result[i]
                            .pekerjaan_singkatan + '</option>';
                    }
                    // console.log(result);
                    $('#pekerjaan_ayah').html(s);
                }
            })
        }
        editjenispekerjaanayah();

        function editjenispekerjaanibu() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/edittampiljenispekerjaan",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].pekerjaan_id + '"> ' + result[i]
                            .pekerjaan_singkatan + '</option>';
                    }
                    // console.log(result);
                    $('#pekerjaan_ibu').html(s);
                }
            })
        }
        editjenispekerjaanibu();
        
        function editkodepenghasilanayah() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/edittampilpenghasilan",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].penghasilan_id + '"> ' + result[i]
                            .penghasilan_nama + '</option>';
                    }
                    $('#penghasilan_ayah').html(s);
                }
            })
        }
        editkodepenghasilanayah();
        
        function editkodepenghasilanibu() {
            $.ajax({
                type: 'GET',
                url: "{{ config('setting.second_url') }}akademik/edittampilpenghasilan",
                headers: {
                    "Authorization": 'Bearer ' + token,
                    "username": userlogin
                },
                success: function(result) {
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].penghasilan_id + '"> ' + result[i]
                            .penghasilan_nama + '</option>';
                    }
                    // console.log(result);
                    $('#penghasilan_ibu').html(s);
                }
            })
        }
        editkodepenghasilanibu();

        function editkelamin() {
                    $.ajax({
                        type: 'GET',
                        url: "{{ config('setting.second_url') }}akademik/edittampiljeniskelamin",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        success: function(result) {
                            var jml = result.length;
                            var s = '<option value="">-Pilih-</option>';
                            for (i = 0; i < jml; i++) {
                                s = s + '<option value="' + result[i].kode_jenis_kelamin + '"> ' + result[i].nama_jenis_kelamin + '</option>';
                            }
                            $('#jenis_kelamin').html(s);
                            if (result.kode_jenis_kelamin) {
                                $('#jenis_kelamin').val(result.kode_jenis_kelamin).val(result.jenis_kelamin);
                            }
                        }
                    });
                }
                editkelamin();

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
            beforeSend: function() {
                // tampilkan notifikasi loading
                showToastr('info', 'Sedang memuat...', 'Mohon tunggu, data sedang diambil.');
            },
            success: function(result) {
                console.log(result);
                allowDetectChanges = false; // MATIKAN monitoring

                $('#nim_side').html(result.nim);
                $('#nama_program_pendidikan_side').html(result.nama_program_pendidikan);
                $('#tahun_angkatan_side').html(result.tahun_angkatan);
                $('#email_side').val(result.email_mhs || result.email || '');
                $('#phone_side').val(result.telp || result.no_telp || result.no_telepon || '');
                $('#prodi_side').html(result.nama_program_studi);
                $('#nama_prodi_profil').html(result.nama_program_studi);
                $('#fakultas_side').html(result.nama_fakultas);
                $('#tahun_kurikulum_side').html(result.tahun_kurikulum);
                $('#nama_lengkap').val(result.nama_mahasiswa);
                $('#no_pendaftaran').val(result.no_pendaftaran);
                $('#no_pendaftaran2').val(result.no_pendaftaran);
                $('#no_pendaftaran3').val(result.no_pendaftaran);
                $('#no_pendaftaran4').val(result.no_pendaftaran);
                $('#nama_lengkap_profil').html(result.nama_mahasiswa);
                var tempatLahir = result.tempat_lahir_mhs || result.tempat_lahir || '';
                var tanggalLahir = result.tanggal_lahir_mhs || result.tanggal_lahir || '';
                $('#ttl').val(result.ttl || (tempatLahir && tanggalLahir ? (tempatLahir + ' / ' + tanggalLahir) : ''));
                $('#nik_ktp').val(result.nik_mhs || result.nik || '');
                $('#tempat_lahir').val(tempatLahir);
                $('#tgl_lahir').val(tanggalLahir);
                $('#alamat_lengkap').text(result.alamat_lengkap);
                $('#alamat_asal').text(result.alamat_asal);
                $('#rt').val(result.rt);
                $('#rw').val(result.rw);
                $('#kode_pos').val(result.kode_pos);
                $('#jenis_kelamin').val(result.kd_jk || result.kode_jenis_kelamin || '');
                $('#agama').val(result.nama_agama || '');
                $('#editagama').val(result.kd_agama_mhs || result.kode_agama || '');
                $('#status_mhs').val(result.status_mhs);
                $('#kode_provinsi').val(result.kode_provinsi);
                tampilkabupaten(result.kode_provinsi, result.kode_kabupaten);

                $('#kode_kabupaten').val(result.kode_kabupaten);
                $('#kode_kabupaten1').val(result.kode_kabupaten);
                $('#kwg').val(result.nama_kewarganegaraan);
                $('#kode_kewarganegaraan11').val(result.kode_kewarganegaraan);

                $('#pendidikan_terakhir').val(result.pendidikan_terakhir);
                $('#jurusan_slta').val(result.jurusan_slta);
                $('#alamat_slta').val(result.alamat_slta);
                $('#no_ijazah_slta').val(result.no_ijazah_slta);
                $('#tahun_ijazah_slta').val(result.tahun_ijazah_slta);

                if (result.foto_mhs) {
                    $('#foto_mahasiswa').attr('src', "{{ url('foto_mahasiswa') }}/" + result.foto_mhs);
                    $('#foto_mahasiswa2').attr('src', "{{ url('foto_mahasiswa') }}/" + result.foto_mhs);
                } else {
                    $('#foto_mahasiswa').attr('src', "{{ url('images/nouser.gif') }}");
                    $('#foto_mahasiswa2').attr('src', "{{ url('images/nouser.gif') }}");
                }

                // panggil data tambahan
                profil_ayah(result.no_pendaftaran);
                profil_ibu(result.no_pendaftaran);

                // setelah semua field diisi:
                formChanged['edit1'] = false;
                allowDetectChanges = true; // AKTIFKAN kembali

                showToastr('success', 'Selesai!', 'Data berhasil dimuat.');
            },
            error: function() {
                showToastr('error', 'Gagal!', 'Tidak dapat memuat data profil.');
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
                allowDetectChanges = false;
                    $('#nama_ayah').val(result.nama);
                    $('#agama_ayah').val(result.kode_agama);
                    $('#pendidikan_ayah').val(result.kode_jenjang_pendidikan);
                    $('#pekerjaan_ayah').val(result.kode_jenis_pekerjaan);
                    $('#penghasilan_ayah').val(result.kode_penghasilan);
                    $('#phone_ayah').val(result.telepon_ayah);
                    $('#alamat_ayah').val(result.alamat_ayah);
                    $('#rt_ayah').val(result.rt);
                    $('#rw_ayah').val(result.rw);
                    $('#alamat_asal_ayah').val(result.alamat);
                    $('#kode_pos_ayah').val(result.kode_pos);
                    $('#kode_provinsi_ayah').val(result.kode_propinsi);
                    $('#kode_provinsi_ayah').val(result.kode_propinsi);
                    tampilkabupaten_ayah(result.kode_propinsi, result.kode_kabupaten);
                    formChanged['editayah'] = false;
                    allowDetectChanges = true;
                    // $('#kode_provinsi_ibu').val(result.kode_propinsi);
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
                    allowDetectChanges = false;
                    $('#nama_ibu').val(result.nama);
                    $('#agama_ibu').val(result.kode_agama);
                    $('#pendidikan_ibu').val(result.kode_jenjang_pendidikan);
                    $('#pekerjaan_ibu').val(result.kode_jenis_pekerjaan);
                    $('#penghasilan_ibu').val(result.kode_penghasilan);
                    $('#phone_ibu').val(result.telepon);
                    $('#alamat_ibu').val(result.alamat_ibu);
                    $('#rt_ibu').val(result.rt);
                    $('#rw_ibu').val(result.rw);
                    $('#alamat_asal_ibu').val(result.alamat);
                    $('#kode_pos_ibu').val(result.kode_pos);
                    // $('#kode_provinsi_ibu').val(result.kode_propinsi);
                    $('#kode_provinsi_ibu').val(result.kode_propinsi);
                    tampilkabupaten_ibu(result.kode_propinsi, result.kode_kabupaten);
                    formChanged['editibu'] = false;
                    allowDetectChanges = true;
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
// Preview foto langsung ketika pilih file
        $("input[name='file_upload']").on("change", function(e) {
            let reader = new FileReader();
            reader.onload = function(e) {
                $("#foto_mahasiswa").attr("src", e.target.result);
                $("#foto_mahasiswa2").attr("src", e.target.result);
            };
            reader.readAsDataURL(this.files[0]);
        });

        $('#form_upload_foto').on('submit', function(e) {
            e.preventDefault();
            let fileData = new FormData(this);

            // Step 1: Upload file ke server lokal
            $.ajax({
                url: "{{ url('/mahasiswa/upload-foto-profil-mhs') }}",
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: fileData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#btsubmit').prop('disabled', true);
                },
                success: function(res) {
                    console.log("Respon upload lokal:", res);

                    if (res.status === 'success') {
                        // Step 2: Kirim metadata ke API eksternal
                        $.ajax({
                            url: "{{ config('setting.second_url') }}mahasiswa/upload-foto-profil",
                            method: "POST",
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                id: $('#nim_mhs').val(),
                                nama_file: res.filename, // nama file yg disimpan di lokal
                                lokasi_file: res.url      // URL file publik
                            },
                            dataType: "json",
                            success: function(result) {
                                console.log("Respon API upload-foto:", result);

                                showToastr('success', 'Upload Berhasil!', 'Foto berhasil Terupload.');
                                $('#btsubmit').prop('disabled', false);
                                formChanged['form_upload_foto'] = false;

                                // Update foto pakai hasil dari upload lokal (res.url)
                                let newUrl = res.url + '?v=' + new Date().getTime();
                                $('#foto_mahasiswa').attr('src', newUrl);
                                $('#foto_mahasiswa2').attr('src', newUrl);
                            },
                            error: function(err) {
                                showToastr('error', 'Gagal Simpan Metadata!', 'Gagal mengirim data ke API.');
                                $('#btsubmit').prop('disabled', false);
                            }
                        });
                    }
                },
                error: function() {
                    showToastr('error', 'Gagal Upload!', 'Gagal mengunggah file ke server lokal.');
                    $('#btsubmit').prop('disabled', false);
                }
            });
        });
        
            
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
                                safeReload();
                            } else if (data.success) {
                                showToastr('success', 'Success!', data.success);
                                safeReload();
                                resetFormStatus('edit1');
                                // refresh data utama agar form tetap terisi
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
                                        $('#nama_lengkap').val(result.nama_mahasiswa);
                                        $('#no_pendaftaran').val(result.no_pendaftaran);
                                        $('#no_pendaftaran2').val(result.no_pendaftaran);
                                        $('#no_pendaftaran3').val(result.no_pendaftaran);
                                        $('#no_pendaftaran4').val(result.no_pendaftaran);
                                        $('#nama_lengkap_profil').html(result.nama_mahasiswa);
                                        var tempatLahir = result.tempat_lahir_mhs || result.tempat_lahir || '';
                                        var tanggalLahir = result.tanggal_lahir_mhs || result.tanggal_lahir || '';
                                        $('#ttl').val(result.ttl || (tempatLahir && tanggalLahir ? (tempatLahir + ' / ' + tanggalLahir) : ''));
                                        $('#nik_ktp').val(result.nik_mhs || result.nik || '');
                                        $('#tempat_lahir').val(tempatLahir);
                                        $('#tgl_lahir').val(tanggalLahir);
                                        $('#email_side').val(result.email_mhs || result.email || '');
                                        $('#phone_side').val(result.telp || result.no_telp || result.no_telepon || '');
                                        $('#alamat_lengkap').text(result.alamat_lengkap);
                                        $('#alamat_asal').text(result.alamat_asal);
                                        $('#rt').val(result.rt);
                                        $('#rw').val(result.rw);
                                        $('#kode_pos').val(result.kode_pos);
                                        $('#jenis_kelamin').val(result.kd_jk || result.kode_jenis_kelamin || '');
                                        $('#agama').val(result.nama_agama || '');
                                        $('#editagama').val(result.kd_agama_mhs || result.kode_agama || '');
                                        $('#status_mhs').val(result.status_mhs);
                                        $('#kode_provinsi').val(result.kode_provinsi);
                                        tampilkabupaten(result.kode_provinsi, result.kode_kabupaten);
                                        $('#kode_kabupaten').val(result.kode_kabupaten);
                                        $('#kode_kabupaten1').val(result.kode_kabupaten);
                                        $('#kwg').val(result.nama_kewarganegaraan);
                                        $('#kode_kewarganegaraan11').val(result.kode_kewarganegaraan);
                                    }
                                });
                            }
                        }
                    })
                });

                $('#editpendidikan').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    $.ajax({
                        url: "{{ config('setting.second_url') }}mahasiswa/edit-Pendidikanterakhir",
                        method: "POST",
                        data: form_data,
                        dataType: "json",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        beforeSend: function() {
                            $("#btsubmitpendidikanterakhir").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                safeReload();
                            } else if (data.success) {
                                showToastr('success', 'Success!', data.success);
                                safeReload();
                                resetFormStatus('editpendidikan');
                                // refresh pendidikan terakhir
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
                                        $('#pendidikan_terakhir').val(result.pendidikan_terakhir || result.pendidikan_nama || '');
                                        $('#jurusan_slta').val(result.jurusan_slta);
                                        $('#alamat_slta').val(result.alamat_slta);
                                        $('#no_ijazah_slta').val(result.no_ijazah_slta);
                                        $('#tahun_ijazah_slta').val(result.tahun_ijazah_slta);
                                    }
                                });
                            }
                        }
                    })
                });
                // edit
                $('#editayah').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    $.ajax({
                        url: "{{ config('setting.second_url') }}mahasiswa/edit-ProfilAyah",
                        method: "POST",
                        data: form_data,
                        dataType: "json",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        beforeSend: function() {
                            $("#btsubmitayah").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                safeReload();
                            } else if (data.success) {
                                showToastr('success', 'Success!', data.success);
                                safeReload();
                                profil_ayah($('#no_pendaftaran3').val());
                                resetFormStatus('editayah');
                            }
                        }
                    })
                });
                // edit
                $('#editibu').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    $.ajax({
                        url: "{{ config('setting.second_url') }}mahasiswa/edit-ProfilIbu",
                        method: "POST",
                        data: form_data,
                        dataType: "json",
                        headers: {
                            "Authorization": 'Bearer ' + token,
                            "username": userlogin
                        },
                        beforeSend: function() {
                            $("#btsubmitibu").prop('disabled', true);
                        },
                        success: function(data) {
                            if (data.error) {
                                showToastr('error', 'Error!', data.error);
                                safeReload();
                            } else if (data.success) {
                                showToastr('success', 'Success!', data.success);
                                safeReload();
                                profil_ibu($('#no_pendaftaran4').val());
                                resetFormStatus('editibu');
                            }
                        }
                    })
                });
       

        });
    </script>
@stop
