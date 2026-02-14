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
        <div class="col-12 col-lg-5 col-xl-4">
            <div class="box box-widget widget-user">
            <!-- Add the bg color to the header using any of the bg-* classes -->
            <div class="widget-user-header bg-black" style="background-color: rgb(255, 144, 103)">
                <h3 class="widget-user-username" id="nama_lengkap_profil"></h3>
                <h6 class="widget-user-desc" id="nama_prodi_profil"></h6>
            </div>
            <div class="widget-user-image">
                <img id="foto_dosen2" class="rounded-circle" src="{{ url('images/nouser.gif') }}" alt="User Avatar">
            </div>
            <div class="box-footer">
                <div class="row">
                <div class="col-sm-4">
                    <div class="description-block">
                    <h5 class="description-header">ID dosen</h5>
                    <span class="description-text" id="kode_dosen_side"></span>
                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-4 br-1 bl-1">
                    <div class="description-block">
                    <h5 class="description-header">Jabatan</h5>
                    <span class="description-text">{{ $session_tipe }}</span>
                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-4">
                    <div class="description-block">
                    <h5 class="description-header">NIDN</h5>
                    <span class="description-text" id="nidn_side"></span>
                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
            </div>
            <div class="box">
            <div class="box-body box-profile">            
                <div class="row">
                <div class="col-12">
                    <div>
                        <p>Program Studi :<span class="text-gray pl-10" id="prodi_side">-</span></p>
                        <p>Fakultas :<span class="text-gray pl-10" id="fakultas_side">-</span></p>
                    </div>
                </div>
                </div>
            </div>
            <!-- /.box-body -->
            </div>
        </div>

        <div class="col-12 col-lg-7 col-xl-8">
            
            <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                <li><a href="#userprofil" class="active" data-toggle="tab">Personal</a></li>
                <li><a href="#uploadavatar" data-toggle="tab">Upload Foto</a></li>
            </ul>

            <div class="tab-content">
                <div class="active tab-pane" id="userprofil">
                    <div class="box p-15">		
                        <form class="form-horizontal form-element col-12" id="edit1" method="POST" enctype="multipart/form-data">
                            
                                <p><i>(*) Wajib Diisi</i></p>
                            <div class="form-group row">
                            <label for="inputName" class="col-sm-3 control-label">Nama Lengkap*</label>
    
                            <div class="col-sm-9">
                                <input class="form-control" type="hidden" name="tahun" id="tahun"
                                    value="{{ $session_tahun }}">
                                <input class="form-control" type="hidden" name="semester" id="semester"
                                    value="{{ $session_semester }}">
                                <input class="form-control" type="hidden" name="kode_prodi" id="kode_prodi"
                                    value="{{ $session_kode_program_studi }}">
                                <input class="form-control" type="hidden" name="tipe" id="tipe"
                                    value="{{ $session_tipe }}">
                                <input class="form-control" type="hidden" name="kode_dosen" id="kode_dosen"
                                    value="{{ $session_kode_dosen }}">
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap">
                            </div>
                            </div>
                            <div class="form-group row">
                            <label for="inputName" class="col-sm-3 control-label">NIK KTP*</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="nik_ktp" name="nik_ktp">
                            </div>
                            </div>
                            <div class="form-group row">
                            <label for="inputName" class="col-sm-3 control-label">Email*</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="email_side" name="email_side">
                            </div>
                            </div>
                            <div class="form-group row">
                            <label for="inputName" class="col-sm-3 control-label">Email (Kampus)*</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="emailup_side" name="emailup_side">
                            </div>
                            </div>
                            <div class="form-group row">
                            <label for="inputName" class="col-sm-3 control-label">No Telepon*</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="phone_side" name="phone_side">
                            </div>
                            </div>
                            <div class="form-group row">
                            <label for="inputName" class="col-sm-3 control-label">Telepon Rumah</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="phonerumah_side" name="phonerumah_side">
                            </div>
                            </div>
                            <div class="form-group row">
                            <label for="inputEmail" class="col-sm-3 control-label">Tempat/tgl lahir*</label>
    
                            <div class="col-sm-4">
                                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir">
                            </div>
                            <div class="col-sm-5">
                                <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir">
                            </div>
                            </div>
                            <div class="form-group row">
                                <label for="inputExperience" class="col-sm-3 control-label">Alamat (KTP)*</label>
                                <label for="inputExperience" class="control-label">Provinsi :</label>   
                                <div class="col-sm-4">
                                                <select class="form-control" id="kode_provinsi" name="kode_provinsi"
                                                    style="width: 100%;" onchange="tampilkabupaten(this.value)">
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
                            <label for="inputEmail" class="col-sm-3 control-label">Alamat*</label>
    
                            <div class="col-sm-9">
                            <textarea class="form-control" id="alamat_asal" name="alamat_asal"></textarea>
                            </div>
                            </div>
                            <div class="form-group row">
                            <label class="col-sm-3 control-label">Jenis Kelamin*</label>
    
                            <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="jenis_kelamin"
                                                    data-placeholder="Pilih Jenis Kelamin" name="jenis_kelamin" required>
                                                    <option value="">Pilih Jenis Kelamin</option>
                                                    <option value=""></option>
                                                </select>
                            </div>
                            </div>

                            <div class="form-group row">
                            <label class="col-sm-3 control-label">Agama*</label>
    
                            <div class="col-sm-9">
                                                <select class="form-control" style="width: 100%;" id="editagama"
                                                    data-placeholder="Pilih Agama" name="editagama" required>
                                                    <option value="">Pilih Agama</option>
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
                
                <div class="tab-pane" id="uploadavatar">
                    <form id="form_upload_foto" method="POST" enctype="multipart/form-data">
                        @csrf			
                        <div class="form-group row">
                            <img id="foto_dosen" src="{{ url('images/nouser.gif') }}" alt="Foto Profil" style="max-width:150px; border-radius:10px;">
                            <label class="col-form-label col-lg-3">Foto Profil</label>
                            <div class="col-lg-9">
                                <input type="hidden" name="kode_dosen2" id="kode_dosen2" class="form-control" value="{{ $session_kode_dosen }}">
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
                <!-- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
            </div>
            <!-- /.nav-tabs-custom -->
        </div>
        <!-- /.col -->		

        </div>
        <!-- /.row -->
</section>
<!-- /.content -->
    </div>
@endsection
@section('script-master')
    <script type="text/javascript">
        $(document).ready(function() {
            
        // cek apakah ada tab aktif yang disimpan
        let activeTab = localStorage.getItem("activeTab");
        if (activeTab) {
            $('.nav-tabs a[href="' + activeTab + '"]').tab('show');
            // hapus setelah dipakai
            localStorage.removeItem("activeTab");
        }
        
    $('#kode_provinsi').on('change', function() {
        var kode_provinsi = $(this).val();
        console.log("kd_provinsi terpilih:", kode_provinsi);
        tampilkabupaten(kode_provinsi); // Panggil fungsi tampilkabupaten
    });
    
    $('#kode_provinsi_ayah').on('change', function() {
        var kode_provinsi_ayah = $(this).val();
        console.log("kd_provinsi terpilih:", kode_provinsi_ayah);
        tampilkabupaten_ayah(kode_provinsi_ayah); // Panggil fungsi tampilkabupaten
    });
    $('#kode_provinsi_ibu').on('change', function() {
        var kode_provinsi_ibu = $(this).val();
        console.log("kd_provinsi terpilih:", kode_provinsi_ibu);
        tampilkabupaten_ibu(kode_provinsi_ibu); // Panggil fungsi tampilkabupaten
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
                     // Panggil tampilkabupaten jika ada provinsi yang sudah dipilih
                var selectedProvinsi = $('#kode_provinsi').val();
                if (selectedProvinsi) {
                    tampilkabupaten(selectedProvinsi);
                }
                }
            })
        }
        provinsi();

        function tampilkabupaten(kd_provinsi) {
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
                    var jml = result.length;
                    var s = '<option value="">-Pilih-</option>';
                    for (i = 0; i < jml; i++) {
                        s = s + '<option value="' + result[i].kode_kabupaten + '"> ' + result[i]
                            .nama_kabupaten + '</option>';
                    }
                    // console.log(result);
                    $('#kode_kabupaten').html(s);
                },
        error: function(xhr, status, error) {
            console.log("Error: ", error); // Debugging
        }
            });
        }
});

        function cetak() {
            $("#printff")
                // /.hide()/
                .attr("src", "{{ url('akademik/cetak/cetaktahunajaran') }}")
                .appendTo("body");
            // var newWin = window.frames["printff"];
            // newWin.document.write('<body onload="window.print()">' + isicetakan + '</body>');
            // newWin.document.close();
            // return false;
        }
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
                const pickFirst = (...values) => values.find((value) => value !== undefined && value !== null && String(value).trim() !== '');
                    $('#kode_dosen_side').html(result.id_pegdosen);
                    $('#tahun_angkatan_side').html(result.tahun_angkatan);
                    $('#email_side').val(result.email);
                    $('#emailup_side').val(result.email_up);
                    $('#phone_side').val(result.hp);
                    $('#phonerumah_side').val(result.telp_rumah);
                    $('#prodi_side').html(result.nama_program_studi);
                    $('#nama_prodi_profil').html(result.nama_program_studi);
                    $('#fakultas_side').html(result.nama_fakultas);
                    $('#tahun_kurikulum_side').html(result.tahun_kurikulum);
                    $('#nama_lengkap').val(result.dosen);
                    $('#no_pendaftaran').val(result.no_pendaftaran);
                    $('#no_pendaftaran2').val(result.no_pendaftaran);
                    $('#no_pendaftaran3').val(result.no_pendaftaran);
                    $('#no_pendaftaran4').val(result.no_pendaftaran);
                    $('#nama_lengkap_profil').html(result.dosen);
                    $('#ttl').val(result.ttl);
                    $('#nik_ktp').val(result.nik);
                    $('#nidn_side').html(result.nidn);
                    $('#tempat_lahir').val(result.tempat_lahir);
                    $('#tgl_lahir').val(result.tanggal_lahir);
                    $('#alamat_lengkap').text(result.alamat_lengkap);
                    $('#alamat_asal').text(result.alamat);
                    $('#rt').val(result.rt);
                    $('#rw').val(result.rw);
                    $('#kode_pos').val(result.kode_pos);
                    // $('#jk').val(result.jk);
                    const jenisKelamin = pickFirst(result.nama_jenis_kelamin, result.jenis_kelamin);
                    $('#jenis_kelamin').data('value', jenisKelamin);
                    const agamaKode = pickFirst(result.kode_agama);
                    const agamaNama = pickFirst(result.nama_agama, result.id_agama);
                    $('#editagama').data('kode', agamaKode);
                    $('#editagama').data('nama', agamaNama);
                    $('#status_mhs').val(result.status_mhs);
                    $('#kode_provinsi').val(result.kode_provinsi);
                    $('#kode_kabupaten').val(result.kode_kabupaten);
                    $('#kode_kabupaten1').val(result.kode_kabupaten);
                    $('#kwg').val(result.nama_kewarganegaraan);
                    $('#kode_kewarganegaraan11').val(result.kode_kewarganegaraan);
                    // jika result.foto ada
                    if (result.foto) {
                        $('#foto_dosen').attr('src', "{{ url('foto_dosen') }}/" + result.foto);
                    } else {
                        // fallback gambar default
                        $('#foto_dosen').attr('src', "{{ url('images/nouser.gif') }}");
                    }if (result.foto) {
                        $('#foto_dosen2').attr('src', "{{ url('foto_dosen') }}/" + result.foto);
                    } else {
                        // fallback gambar default
                        $('#foto_dosen2').attr('src', "{{ url('images/nouser.gif') }}");
                    }


            }
        });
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
                    const kodeAgama = $('#editagama').data('kode');
                    const namaAgama = $('#editagama').data('nama');
                    if (kodeAgama) {
                        $('#editagama').val(kodeAgama);
                    } else if (namaAgama) {
                        $("#editagama option").filter(function() {
                            return $(this).text().trim() === namaAgama;
                        }).prop('selected', true);
                    }
                }
            })
        }
        editagama();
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
                }
            })
        }
        editkewarganegaraan();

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
                                s = s + '<option value="' + result[i].nama_jenis_kelamin + '"> ' + result[i].nama_jenis_kelamin + '</option>';
                            }
                            $('#jenis_kelamin').html(s);
                            const jk = $('#jenis_kelamin').data('value');
                            if (jk) {
                                $('#jenis_kelamin').val(jk);
                            }
                        }
                    });
                }
                editkelamin();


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
                $("#foto_dosen").attr("src", e.target.result);
                $("#foto_dosen2").attr("src", e.target.result);
            };
            reader.readAsDataURL(this.files[0]);
        });

        $('#form_upload_foto').on('submit', function(e) {
            e.preventDefault();
            let fileData = new FormData(this);

            // Step 1: Upload file ke server lokal
            $.ajax({
                url: "{{ url('/dosen/upload-foto-profil') }}",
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
                            url: "{{ config('setting.second_url') }}dekanat/upload-foto",
                            method: "POST",
                            headers: {
                                "Authorization": 'Bearer ' + token,
                                "username": userlogin
                            },
                            data: {
                                id: $('#kode_dosen2').val(),
                                nama_file: res.filename, // nama file yg disimpan di lokal
                                lokasi_file: res.url      // URL file publik
                            },
                            dataType: "json",
                            success: function(result) {
                                console.log("Respon API upload-foto:", result);

                                showToastr('success', 'Upload Berhasil!', 'Foto berhasil Terupload.');
                                $('#btsubmit').prop('disabled', false);

                                // Update foto pakai hasil dari upload lokal (res.url)
                                let newUrl = res.url + '?v=' + new Date().getTime();
                                $('#foto_dosen').attr('src', newUrl);
                                $('#foto_dosen2').attr('src', newUrl);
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


            
                // edit
                $('#edit1').on('submit', function(event) {
                    event.preventDefault();
                    var form_data = $(this).serialize();
                    $.ajax({
                        url: "{{ config('setting.second_url') }}dekanat/edit-Personal",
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
                                showToastr('error', 'Error!', data.message ?? data.messages.join("<br>"));
                            } else if (data.success) {
                                showToastr('success', 'Success!', data.message);
                                // reload halaman untuk ambil data terbaru
                                setTimeout(function(){
                                    location.reload();
                                }, 1000);
                            }
                            $("#btsubmitpersonal").prop('disabled', false);
                        },
                        error: function(xhr) {
                            showToastr('error', 'Error!', xhr.responseText);
                            $("#btsubmitpersonal").prop('disabled', false);
                        }
                    })
                });


                // edit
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
                                reload();
                                // $("#btsubmitpendidikanterakhir").prop('disabled', false);
                            } else if (data.success) {
                                // $('#modal_edit2').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                reload();
                                $('#editpendidikan')[0].reset();
                                // $("#btsubmitpendidikanterakhir").prop('disabled', false);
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
                                reload();
                                // $("#btsubmitayah").prop('disabled', false);
                            } else if (data.success) {
                                // $('#modal_edit2').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                reload();
                                $('#editayah')[0].reset();
                                // $("#btsubmitayah").prop('disabled', false);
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
                                reload();
                                // $("#btsubmitibu").prop('disabled', false);
                            } else if (data.success) {
                                // $('#modal_edit2').modal('hide');
                                showToastr('success', 'Success!', data.success);
                                reload();
                                $('#editibu')[0].reset();
                                // $("#btsubmitibu").prop('disabled', false);
                            }
                        }
                    })
                });

        });
    </script>
@stop
