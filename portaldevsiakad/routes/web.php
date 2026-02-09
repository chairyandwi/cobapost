<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get("/", "LoginController@index")->name('login');
Route::post("/logout", "LoginController@logout")->name('logout');
Route::post("/makesession-pegawai", "LoginController@make_session_pegawai")->name('makesession_pegawai');
Route::post("/makesession-mahasiswa", "LoginController@make_session_mahasiswa")->name('make_session_mahasiswa');
Route::post("/makesession-dosen", "LoginController@make_session_dosen")->name('make_session_dosen');
Route::get("/get-session-ta", "Akademik@getsession_ta")->name('getsession_ta');

Route::middleware(['ceklogin'])->group(function () {

    // Route::get('/', function () {
    //     return view('beranda');
    // });
    Route::get("/check-session", "Mahasiswa@check_session")->name('check_session');
    Route::get("/home", "Akademik@index")->name('home');
    Route::get("/akademik/make-session", "Akademik@make_session")->name('make_session');
    Route::post("/admin/impersonate", "AdminImpersonationController@impersonate")->name('admin.impersonate')->middleware(['cekpegawai']);
    Route::post("/admin/impersonate/stop", "AdminImpersonationController@stop")->name('admin.impersonate.stop');
    Route::get("/admin/impersonate/suggest", "AdminImpersonationController@suggest")->name('admin.impersonate.suggest')->middleware(['cekpegawai']);

    // Route::group(['middleware' => ['cekmahasiswa', 'cekdosen', 'cekpegawai']], function () {
    // });

    Route::get("/akademik/cetak/cetakkrs/{a}/{b}/{c}", "Akademik@cetakkrs")->name('cetakkrs');
    Route::get("/akademik/cetak/cetakkhs/{a}/{b}/{c}/{d?}", "Akademik@cetakkhs")->name('mhs_cetakkhs');
    Route::get("/akademik/cetak/cetakkhs-all/{a}", "Akademik@cetakkhs_all")->name('mhs_cetakkhs_all');
    Route::get("/akademik/cetak/cetakkhs-excel/{a}/{b}/{c}/{d?}", "Akademik@cetakkhs_excel")->name('mhs_cetakkhs_excel');
    Route::get("/akademik/cetak/cetakkhs-all-excel/{a}", "Akademik@cetakkhs_all_excel")->name('mhs_cetakkhs_all_excel');
    Route::get("/akademik/cetak/cetakberitaacara/{a}", "Akademik@cetakberitaacara")->name('cetakberitaacara');
    Route::get("/akademik/cetak/cetakberitaacaraujian/{id}", "Akademik@cetakberitaacaraujian")->name('cetakberitaacaraujian');
    Route::get("/akademik/cetak/cetakpresensi/{a}", "Akademik@cetakpresensi")->name('cetakpresensi');
    Route::get("/akademik/cetak/cetakkartuujian/{nim}/{tahun}/{semester}", "Akademik@cetakkartuujian")->name('cetakkartuujian');
    Route::get("/akademik/cetak/cetakkartuujianakhir/{nim}/{tahun}/{semester}", "Akademik@cetakkartuujianakhir")->name('cetakkartuujianakhir');
    Route::get("/akademik/cetak/cetak-revisi-krs/{a}/{b}/{c}", "Akademik@cetak_revisikrs")->name('cetak_revisikrs');
    Route::get("/mahasiswa/cetak/cetaktranskipnilai-mhs/{a}", "Mahasiswa@cetaktranskipnilai_mhs")->name('cetaktranskipnilai_mhs');
    Route::get("/mahasiswa/cetak/cetaktranskipnilai/{a}", "Mahasiswa@cetaktranskipnilai")->name('cetaktranskipnilaimhs');
    Route::get("/mahasiswa/cetak/cetakijazah/{a}", "Mahasiswa@cetakijazah")->name('cetakijazahmhs');
    Route::get("/mahasiswa/deskripsiValidasi/{status}", "Mahasiswa@deskripsiValidasi")->name('deskripsiValidasi');
    Route::get("/mahasiswa/pengajuankerjapraktek", "Mahasiswa@pengajuankerjapraktek")->name('mhspengajuankerjapraktek');
    Route::get("/mahasiswa/pengajuanskripsi", "Mahasiswa@pengajuanskripsi")->name('mhspengajuanskripsi');
    Route::get("/mahasiswa/aktivitas-mahasiswa", "Mahasiswa@aktivitasmahasiswa")->name('mhsaktivitasmahasiswa');
    Route::get("/mahasiswa/mbkm-mahasiswa", "Mahasiswa@mbkmmahasiswa")->name('mhsmbkmmahasiswa');
    Route::get("/mahasiswa/cuti-mahasiswa", "Mahasiswa@cutimahasiswa")->name('mhscutimahasiswa');
    Route::get("/mahasiswa/kuesioner-universitas", "Mahasiswa@kuesionerpenilaianuniv")->name('mhskuesionerpenilaianuniv');
    Route::get("/mahasiswa/kuesioner-dosen", "Mahasiswa@kuesionerpenilaiandosen")->name('mhskuesionerpenilaiandosen');

    Route::get("/akademik/input-nilai-khs", "Akademik@input_nilai_khs")->name('input_nilai_khs_akademik');
    Route::get("/akademik/form-input-nilai-uts", "Akademik@form_input_nilai_uts")->name('form_input_nilai_uts_akademik');
    Route::get("/akademik/form-input-nilai-uas", "Akademik@form_input_nilai_uas")->name('form_input_nilai_uas_akademik');
    Route::get("/akademik/list-kuesioner-dosen", "Akademik@listkuesionerdosen")->name('listkuesionerdosenakademik');
    Route::get("/akademik/list-kuesioner-univ", "Akademik@listkuesioneruniv")->name('listkuesionerunivakademik');

    Route::get("/dosen/input-nilai-khs", "Dosen@input_nilai_khs")->name('input_nilai_khs_dosen');
    Route::get("/dosen/form-input-nilai-uts", "Dosen@form_input_nilai_uts")->name('form_input_nilai_uts_dosen');
    Route::get("/dosen/form-input-nilai-tugas", "Dosen@form_input_nilai_tugas")->name('form_input_nilai_tugas_dosen');
    Route::get("/dosen/form-input-nilai-uas", "Dosen@form_input_nilai_uas")->name('form_input_nilai_uas_dosen');
    Route::get("/dosen/komposisi-nilai", "Dosen@form_komposisi_nilai")->name('form_komposisi_nilai_dosen');
    Route::get("/dosen/laporan/nilai-matkul", "Dosen@laporan_nilai_matkul")->name('dsnlap_nilai_matkul');
    Route::get("/dosen/cetak/laporan-nilai-matkul/{id_kelas}", "Dosen@cetak_laporan_nilai_matkul")->name('dsn_cetak_lap_nilai_matkul');
    Route::get("/dosen/cetak/laporan-nilai-matkul/{id_kelas}/pdf", "Dosen@cetak_laporan_nilai_matkul_pdf")->name('dsn_cetak_lap_nilai_matkul_pdf');
    Route::post("/dosen/cetak/laporan-nilai-matkul/batch", "Dosen@cetak_laporan_nilai_matkul_batch")->name('dsn_cetak_lap_nilai_matkul_batch');
    Route::middleware(['cekmahasiswa'])->group(function () {
        Route::get("/mahasiswa/jadwal-kuliah", "Mahasiswa@jadwalkuliah")->name('jadwalkuliah');
        Route::get("/mahasiswa/jadwal-ujian", "Mahasiswa@jadwalujian")->name('jadwalujian');
        Route::get("/mahasiswa/presensi-kuliah", "Mahasiswa@presensikuliah")->name('presensikuliah');
        Route::get("/mahasiswa/revisi-krs", "Mahasiswa@revisikrs")->name('mhsrevisikrs');
        Route::get("/mahasiswa/krs", "Mahasiswa@krs")->name('mhskrs');
        Route::get("/mahasiswa/pra-krs", "Mahasiswa@prakrs")->name('mhsprakrs');
        Route::get("/mahasiswa/khs", "Mahasiswa@khs")->name('mhskhs');
        Route::get("/mahasiswa/khsfull", "Mahasiswa@khsfull")->name('mhskhsfull');
        Route::get("/mahasiswa/transkrip-nilai", "Mahasiswa@transkripnilai")->name('mhstranskripnilai');
        Route::get("/mahasiswa/konversi-rpl", "Mahasiswa@konversi_rpl")->name('mhskonversirpl');
        Route::get("/mahasiswa/kartu-ujian", "Mahasiswa@kartuujian")->name('mhskartuujian');
        Route::get("/mahasiswa/statuspembayaran", "Mahasiswa@statuspembayaran")->name('statuspembayaran');
        Route::get("/mahasiswa/ganti-password", "Mahasiswa@ganti_password")->name('mhsgantipassword');
        Route::get("/mahasiswa/profil", "Mahasiswa@profil")->name('mhsprofil');
        Route::get("/mahasiswa/editprofil", "Mahasiswa@editprofil")->name('mhseditprofil');
        Route::get("/mahasiswa/kuesionerdosen", "Mahasiswa@kuesionerdosen")->name('mhskuesionerdosen');
        Route::get("/mahasiswa/draft-ijazah-transkrip", "Mahasiswa@draftijazahtranskrip")->name('mhsdraftijazahtranskrip');
        Route::get("/mahasiswa/ijazah-pdf", "Mahasiswa@cetakIjazahPdf")->name('mhscetakijazahpdf');
        Route::post("/mahasiswa/upload-local-mbkm-mahasiswa", "Mahasiswa@uploadmbkmmahasiswaLocal")->name('uploadmbkmmahasiswaLocal');
        Route::post("/mahasiswa/upload-local-cuti-mahasiswa", "Mahasiswa@uploadcutimahasiswaLocal")->name('uploadcutimahasiswaLocal');
        Route::post("/mahasiswa/upload-local-form-cuti-mahasiswa", "Mahasiswa@uploadformcutimahasiswaLocal")->name('uploadformcutimahasiswaLocal');
        Route::post("/mahasiswa/upload-local-bukti-bayar-mahasiswa", "Mahasiswa@uploadbuktibayarmahasiswaLocal")->name('uploadbuktibayarmahasiswaLocal');
        Route::post("/mahasiswa/upload-local-aktivitas-mahasiswa", "Mahasiswa@uploadaktivitasmahasiswaLocal")->name('uploadaktivitasmahasiswaLocal');
        Route::post("/mahasiswa/upload-local-kerja-praktek", "Mahasiswa@uploadkerjapraktekLocal")->name('uploadkerjapraktekLocal');
        Route::post("/mahasiswa/upload-local-skripsi", "Mahasiswa@uploadskripsiLocal")->name('uploadskripsiLocal');
        Route::post("/mahasiswa/upload-foto-profil-mhs", "Mahasiswa@upload_local_foto_profil_mhs")->name('mhsupload_local_foto_profil');
    });
    // Route::get("/dosen/input-nilai-khs", "Dosen@input_nilai_khs")->name('input_nilai_khs_dosen');
    // Route::get("/dosen/form-input-nilai-khs", "Dosen@form_input_nilai_khs")->name('form_input_nilai_khs_dosen');

    Route::middleware(['cekdosen'])->group(function () {
        Route::get("/dosen/acc-krs", "Dosen@acckrs")->name('dosenacckrs');
        Route::get("/dosen/daftarmhs-pa", "Dosen@daftarmhs_pa")->name('dosendaftarmhs_pa');
        Route::get("/dosen/makul-diampu", "Dosen@makul_diampu_dosen")->name('makul_diampu_dosen');
        Route::get("/dosen/pengajuan-ujian", "Dosen@pengajuan_ujian_dosen")->name('pengajuan_ujian_dosen');
        Route::get("/dosen/berita-acara", "Dosen@berita_acara")->name('berita_acara_dosen');
        Route::get("/dosen/berita-acara-ujian", "Dosen@berita_acara_ujian")->name('berita_acara_ujian_dosen');
        Route::get("/dosen/riwayat-mengajar", "Dosen@riwayat_mengajar")->name('dsnriwayat_mengajar');
        Route::get("/dosen/presensi-mhs", "Dosen@presensi_mhs")->name('dsnpresensi_mhs');
        Route::get("/dosen/ganti-password", "Dosen@ganti_password")->name('dsngantipassword');
        Route::get("/dosen/kerja-praktek", "Dosen@kerja_praktek_mhs")->name('dsnkerja_praktek_mhs');
        Route::get("/dosen/skripsi", "Dosen@skripsi_mhs")->name('dsnskripsi_mhs');
        Route::get("/dosen/aktivitas-mahasiswa", "Dosen@aktivitasmahasiswa")->name('dsnaktivitasmahasiswa');
        Route::get("/dosen/mbkm-mahasiswa", "Dosen@mbkmmahasiswa")->name('dsnmbkmmahasiswa');
        Route::get("/dosen/pengajuan-cuti-mahasiswa", "Dosen@pengajuancutimahasiswa")->name('dsnpengajuancutimahasiswa');
        Route::get("/dosen/hasilkuesioner-dosen", "Dosen@datakuesionerdosen")->name('dsnkuesionerdosen');
        Route::get("/dosen/profil", "Dosen@profil")->name('dsnprofil');
        Route::get("/dosen/editprofil", "Dosen@editprofil")->name('dsneditprofil');
        Route::post("/dosen/upload-local-soal", "Dosen@uploadsoalLocal")->name('uploadsoalLocal');
        Route::post("/dosen/upload-local-rekap", "Dosen@uploadrekapLocal")->name('uploadrekapLocal');
        Route::post("/dosen/upload-foto-profil", "Dosen@upload_local_foto_profil")->name('upload_local_foto_profil');
    });

    Route::middleware(['cekpegawai'])->group(function () {
        Route::get("/dekanat/acc-krs", "Dekanat@acckrs")->name('dknacckrs');
        Route::get("/dekanat/makulpenawaran", "Dekanat@makul_penawaran_dekan")->name('dknmakulpenawaran');
        Route::get("/dekanat/transkrip-nilai", "Dekanat@transkrip_nilai")->name('dkntranskrip_nilai');
        Route::get("/dekanat/daftarhadir-kuliah", "Dekanat@daftarhadirkuliah")->name('dkndaftarhadirkuliah');
        Route::get("/dekanat/daftarhadir-ujian", "Dekanat@daftarhadirujian")->name('dkndaftarhadirujian');
        Route::get("/dekanat/transkrip-akademik", "Dekanat@transkripakademik")->name('dkntranskripakademik');
        Route::get("/dekanat/daftar-mhs", "Dekanat@daftar_mhs")->name('dkndaftar_mhs');
        Route::get("/dekanat/setting-dosenwali", "Dekanat@data_dosenwali")->name('dkndosenwali');
        Route::get("/dekanat/input-khs", "Dekanat@input_nilai_khs")->name('dkninput_nilai_khs');
        Route::get("/dekanat/dekanregistrasi", "Dekanat@registrasi")->name('dekregistrasi');

        Route::get("/dekanat/form-input-nilai-uts", "Dekanat@form_input_nilai_uts")->name('dknform_input_nilai_uts_akademik');
        Route::get("/dekanat/form-input-nilai-uas", "Dekanat@form_input_nilai_uas")->name('dknform_input_nilai_uas_akademik');

        Route::get("/dekanat/ganti-password", "Dekanat@gantipassword")->name('dkngantipassword');
        Route::get("/dekanat/laporan/ipk-mhs", "Dekanat@lap_ipkmahasiswa")->name('dknlap_ipkmahasiswa');
        Route::get("/dekanat/laporan/nilai-matkul", "Dekanat@lap_nilai_matkul")->name('dknlap_nilai_matkul');
        Route::get("/dekanat/laporan/detail-ipk-mhs/{id}", "Dekanat@lap_detailipkmhs")->name('dknlap_detail_ipkmhs');
        Route::get("/dekanat/penilaian-kerja-praktek", "Dekanat@kerja_praktek")->name('dknkerja_praktek');
        Route::get("/dekanat/penilaian-skripsi", "Dekanat@skripsi")->name('dknskripsi');
        Route::get("/dekanat/validasi-aktivitas-mahasiswa", "Dekanat@aktivitas_mahasiswa")->name('dknaktivitas_mahasiswa');
        Route::get("/dekanat/validasi-mbkm-mahasiswa", "Dekanat@mbkm_mahasiswa")->name('dknmbkm_mahasiswa');
        Route::get("/dekanat/hasilstudi", "Dekanat@hasilstudi")->name('dknhasilstudi');
        Route::get("/dekanat/pengajuancutimahasiswa", "Dekanat@pengajuancutimahasiswa")->name('dknpengajuancutimahasiswa');
        Route::get("/dekanat/cetak/cetakkartuhasilstudi/{nim}/{tahun}/{semester}/{kode_fakultas}", "Dekanat@cetakkartuhasilstudi")->name('dkncetakkartuhasilstudi');
        Route::get("/dekanat/cetak/jamakcetakkartuhasilstudi/{nim}/{tahun}/{semester}/{kode_fakultas}", "Dekanat@jamakcetakkartuhasilstudi")->name('dknjamakcetakkartuhasilstudi');
        Route::get("/dekanat/cetak/cetakdaftarhadirkuliah/{id_tawar}", "Dekanat@cetakdaftarhadirkuliah")->name('dkncetakdaftarhadirkuliah');
        Route::get("/dekanat/cetak/jamakcetakdaftarhadirkuliah/{id_tawar}", "Dekanat@jamakcetakdaftarhadirkuliah")->name('dknjamakcetakdaftarhadirkuliah');
        Route::get("/dekanat/cetak/laporan-nilai-matkul/{id_kelas}", "Dekanat@cetak_laporan_nilai_matkul")->name('dkn_cetak_lap_nilai_matkul');
        Route::get("/dekanat/cetak/laporan-nilai-matkul/{id_kelas}/pdf", "Dekanat@cetak_laporan_nilai_matkul_pdf")->name('dkn_cetak_lap_nilai_matkul_pdf');
        Route::post("/dekanat/cetak/laporan-nilai-matkul/batch", "Dekanat@cetak_laporan_nilai_matkul_batch")->name('dkn_cetak_lap_nilai_matkul_batch');


        Route::get("/akademik/tahunajaran", "Akademik@tahunajaran")->name('aktahunajaran');
        Route::get("/akademik/makulprasyarat", "Akademik@makul_prasyarat")->name('akmakulprasyarat');
        Route::get("/akademik/makulpenawaran", "Akademik@makul_penawaran")->name('akmakulpenawaran');
        Route::get("/akademik/input-khs", "Akademik@inputnilaikhs")->name('akinputnilaikhs');
        Route::get("/akademik/importdatapmb", "Akademik@importdatapmb")->name('akimportdatapmb');
        Route::get("/akademik/tambah-calon-mhs", "Akademik@tambahcalonmhs")->name('aktambahcalonmhs');
        Route::get("/akademik/laporan/ipk-mhs", "Akademik@lap_ipkmahasiswa")->name('lap_ipkmahasiswa');
        Route::get("/akademik/laporan/nilai-matkul", "Akademik@lap_nilai_matkul")->name('lap_nilai_matkul');
        Route::get("/akademik/laporan/detail-ipk-mhs/{id}", "Akademik@lap_detailipkmhs")->name('lap_detail_ipkmhs');
        Route::get("/akademik/laporan/herregistrasi", "Akademik@lap_herregistrasi")->name('lap_herregistrasi');
        Route::get("/akademik/laporan/terancam-do", "Akademik@lap_terancam_do")->name('lap_terancam_do');
        Route::get("/akademik/perkuliahan/pra-krs", "Akademik@perkuliahan_prakrs")->name('akprakrs_perkuliahan');
        Route::get("/akademik/perkuliahan/pra-krs/export-excel", "Akademik@export_prakrs_excel")->name('akprakrs_export_excel');
        Route::get("/akademik/cetak/cetaktahunajaran", "Akademik@cetaktahunajaran")->name('cetaktahunajaran');
        Route::get("/akademik/pengajuancutimahasiswa", "Akademik@pengajuancutimahasiswa")->name('admpengajuancutimahasiswa');

        Route::get("/akademik/daftardosen", "Akademik@daftardosen")->name('akdaftardosen');
        Route::get("/akademik/pengajuan-ujian-dosen", "Akademik@pengajuan_ujian_dosen")->name('akpengajuan_ujian_dosen');
        Route::get("/akademik/berita-acara/{a}", "Akademik@berita_acara")->name('akdberita_acara_dosen');
        Route::get("/akademik/daftardosen-ba-ujian", "Akademik@daftardosen_ba_ujian")->name('akdaftardosen_ba_ujian');
        Route::get("/akademik/berita-acara-ujian/{a}", "Akademik@berita_acara_ujian")->name('akdberita_acara_ujian_dosen');
        Route::get("/akademik/rekap-berita-acara", "Akademik@rekap_berita_acara")->name('rekap_ba_dosen');
        Route::get("/akademik/kegiatanakademik", "Akademik@kegiatanakademik")->name('akkegiatanakademik');
        Route::get("/akademik/aturankuesioner", "Akademik@aturankuesioner")->name('akaturankuesioner');
        Route::get("/akademik/aturaninputnilai", "Akademik@aturaninputnilai")->name('akaturaninputnilai');
        Route::get("/akademik/fakultas", "Akademik@fakultas")->name('akfakultas');
        Route::get("/akademik/programstudi", "Akademik@programstudi")->name('akprogramstudi');
        Route::get("/akademik/kurikulum", "Akademik@kurikulum")->name('akkurikulum');
        Route::get("/akademik/kalenderakademik", "Akademik@kalenderakademik")->name('akkalenderakademik');
        Route::get("/akademik/matakuliah", "Akademik@matakuliah")->name('akmatakuliah');
        Route::get("/akademik/dosen", "Akademik@dosen")->name('akdosen');
        Route::get("/akademik/passworddosen", "Akademik@passworddosen")->name('akpassworddosen');
        Route::get("/akademik/mahasiswa", "Akademik@mahasiswa")->name('akmahasiswa');
        Route::get("/akademik/validasi-mahasiswa", "Akademik@validasi_mahasiswa")->name('akvalidasi_mahasiswa');
        Route::get("/akademik/passwordmahasiswa", "Akademik@passwordmahasiswa")->name('akpasswordmahasiswa');
        Route::get("/akademik/nilaimahasiswa", "Akademik@nilaimahasiswa")->name('aknilaimahasiswa');
        Route::get("/akademik/registrasi", "Akademik@registrasi")->name('akregistrasi');
        Route::get("/akademik/registrasipmb", "Akademik@registrasipmb")->name('akregistrasipmb');
        Route::get("/akademik/herregistrasi", "Akademik@herregistrasi")->name('akherregistrasi');
        Route::get("/akademik/validasi-herregistrasi", "Akademik@validasi_herregistrasi")->name('akvalidasi_herregistrasi');
        Route::get("/akademik/user", "Akademik@user")->name('akuser');
        Route::get("/akademik/daftarhadirkuliah", "Akademik@daftarhadirkuliah")->name('akdaftarhadirkuliah');
        Route::get("/akademik/daftarhadirujian", "Akademik@daftarhadirujian")->name('akdaftarhadirujian');
        Route::get("/akademik/kartuujian", "Akademik@kartuujian")->name('akkartuujian');
        Route::get("/akademik/hasilstudi", "Akademik@hasilstudi")->name('akhasilstudi');
        Route::get("/akademik/dosenwali", "Akademik@dosenwali")->name('akdosenwali');
        Route::get("/akademik/laporan/kewarganegaraan", "Akademik@kewarganegaraan")->name('kewarganegaraan');
        Route::get("/akademik/laporan/dispensasi", "Akademik@dispensasi")->name('dispensasi');
        Route::get("/akademik/calonmhsbaru/form-input-camaba/{id}", "Akademik@forminputcamaba")->name('forminputcamaba');
        Route::get("/akademik/transkipnilai", "Akademik@transkipnilai")->name('aktranskipnilai');
        Route::get("/akademik/transkipict", "Akademik@transkipict")->name('aktranskipict');
        Route::get("/akademik/transkipict-detail/{nim}", "Akademik@transkipictdetail")->name('aktranskipictdetail');
        Route::get("/akademik/transkipakademik", "Akademik@transkipakademik")->name('aktranskipakademik');
        Route::get("/akademik/datamenurpl", "Akademik@datamenurpl")->name('datamenurpl');
        Route::get("/akademik/datamenurplmhs", "Akademik@datamenurplmhs")->name('datamenurplmhs');

        Route::get("/akademik/cetak/cetaktranskipakademikinggris/{a}/{b}/{c}", "Akademik@cetaktranskipakademikinggris")->name('cetaktranskipakademikinggris');
        Route::get("/akademik/cetak/cetakdaftarhadirkuliah/{id_tawar}", "Akademik@cetakdaftarhadirkuliah")->name('cetakdaftarhadirkuliah');
        Route::get("/akademik/cetak/cetakdaftarhadirujian/{id_tawar}", "akademik@cetakdaftarhadirujian")->name('cetakdaftarhadirujian');

        Route::get("/akademik/cetak/cetakkartuhasilstudi/{nim}/{tahun}/{semester}", "Akademik@cetakkartuhasilstudi")->name('cetakkartuhasilstudi');
        Route::get("/akademik/calonmhsbaru/daftarmaba", "Akademik@daftarmaba")->name('daftarmaba');
        Route::get("/akademik/mahasiswalulusan", "Akademik@mahasiswalulusan")->name('mahasiswalulusan');
        Route::get("/akademik/aktivitas-akademik", "Akademik@aktivitas_akademik")->name('aktivitas_akademik');
        Route::get("/akademik/gantipassword", "Akademik@gantipassword")->name('gantipassword');
        // Route::get("/akademik/cetak/cetakkartuhasilstudi/{a}/{b}/{c}", "akademik@cetakkhs")->name('cetakkhs');
        Route::get("/akademik/cetak/cetaktranskipnilai/{a}", "Akademik@cetaktranskipnilai")->name('cetaktranskipnilai');
        Route::get("/akademik/cetak/cetaktranskipict/{a}", "Akademik@cetaktranskipict")->name('cetaktranskipict');
        Route::get("/akademik/calonmhsbaru/edit-mahasiswabaru/{id_camaba}", "Akademik@editmaba")->name('editmaba');
        Route::get("/akademik/mahasiswa/form-input-nilai/{id}/{kode_program_studi}", "Akademik@inputnilaimahasiswa")->name('inputnilaimahasiswa');
        Route::get("/akademik/krsmahasiswa", "Akademik@krsmahasiswa")->name('akkrsmahasiswa');
        Route::get("/akademik/cetak/cetakkrsmahasiswa/{nim}/{tahun}/{semester}", "Akademik@cetakkrsmahasiswa")->name('cetakkrsmahasiswa');
        Route::get("/akademik/setting-dosenwali", "Akademik@data_dosenwali")->name('akddosenwali');
        Route::get("/akademik/makulkonversi", "Akademik@makul_konversi")->name('akmakulkonversi');
        Route::get("/akademik/konversi-krs-transkrip", "Akademik@konversi_krs_transkrip")->name('akkonversi_krs_transkrip');
        Route::get("/akademik/kerja_praktek", "Akademik@kerja_praktek")->name('kerja_praktek');
        Route::get("/akademik/skripsi", "Akademik@skripsi")->name('skripsi');
        Route::get("/akademik/aktivitas_mahasiswa", "Akademik@aktivitas_mahasiswa")->name('aktivitas_mahasiswa');
        Route::get("/akademik/mbkm_mahasiswa", "Akademik@mbkm_mahasiswa")->name('mbkm_mahasiswa');
        Route::get("/akademik/beban-sks-dosen", "Akademik@beban_sks_dosen")->name('akbebansksdosen');
        Route::get("/akademik/periode-yudisium", "Akademik@periode_yudisium")->name('akperiodeyudisium');
        Route::get("/akademik/daftar-yudisium", "Akademik@daftaryudisium")->name('akdaftaryudisium');
        Route::get("/akademik/penomoran-dokumen", "Akademik@penomorandokumen")->name('akpenomorandokumen');
        Route::get("/akademik/penomoran-ijazah", "Akademik@penomoranijazah")->name('akpenomoranijazah');
        Route::get("/akademik/penomoran-yudisium", "Akademik@penomoranyudisium")->name('akpenomoranyudisium');
        Route::get("/akademik/penomoran-transkrip", "Akademik@penomorantranskrip")->name('akpenomorantranskrip');
        Route::get("/akademik/pertanyaan-dosen", "Akademik@pertanyaandosen")->name('akpertanyaandosen');
        Route::get("/akademik/pertanyaan-univ", "Akademik@pertanyaanuniv")->name('akpertanyaanuniv');
        Route::get("/akademik/datakuesioner-dosen", "Akademik@datakuesionerdosen")->name('akdatakuesionerdosen');
        Route::get("/akademik/datakuesioner-univ", "Akademik@datakuesioneruniv")->name('akdatakuesioneruniv');
        Route::get("/akademik/nilai-matakuliah-mhs", "Akademik@nilai_matkul_mahasiswa")->name('aknilai_matkul_mahasiswa');
        Route::get("/akademik/ijazah-pdf", "Akademik@cetakIjazahPdf")->name('admcetakijazahpdf');
        Route::post("/akademik/upload-local-ttd-kaprodi", "Akademik@uploadttdkaprodiLocal")->name('uploadttdkaprodiLocal');
        
    });
    Route::get("/akademik/cetak/cetaktranskipakademik/{a}", "Akademik@cetaktranskipakademik")->name('cetaktranskipakademik');
    Route::get("/akademik/cetak/laporan-nilai-matkul/{id_kelas}", "Akademik@cetak_laporan_nilai_matkul")->name('cetak_lap_nilai_matkul');
    Route::get("/akademik/cetak/laporan-nilai-matkul/{id_kelas}/pdf", "Akademik@cetak_laporan_nilai_matkul_pdf")->name('cetak_lap_nilai_matkul_pdf');
    Route::post("/akademik/cetak/laporan-nilai-matkul/batch", "Akademik@cetak_laporan_nilai_matkul_batch")->name('cetak_lap_nilai_matkul_batch');
    Route::get("/akademik/cetak/laporan-terancam-do/pdf", "Akademik@cetak_laporan_terancam_do_pdf")->name('cetak_lap_terancam_do_pdf');
    Route::get("/akademik/cetak/jamakcetakdaftarhadirkuliah/{id_tawar}", "Akademik@jamakcetakdaftarhadirkuliah")->name('jamakcetakdaftarhadirkuliah');
    Route::get("/akademik/cetak/jamakcetakdaftarhadirujian/{id_tawar}", "Akademik@jamakcetakdaftarhadirujian")->name('jamakcetakdaftarhadirujian');
    Route::get("/akademik/cetak/jamakcetakkartuujian/{nim}/{tahun}/{semester}", "Akademik@jamakcetakkartuujian")->name('jamakcetakkartuujian');
    Route::get("/akademik/cetak/jamakcetakkrsmahasiswa/{nim}/{tahun}/{semester}", "Akademik@jamakcetakkrsmahasiswa")->name('jamakcetakkrsmahasiswa');
    Route::get("/akademik/cetak/jamakcetakkartuhasilstudi/{nim}/{tahun}/{semester}", "Akademik@jamakcetakkartuhasilstudi")->name('jamakcetakkartuhasilstudi');
    Route::get("/akademik/download/soal-ujian/{filename}", "Akademik@download_soalujian")->name('soalujian.download');
    Route::get("/akademik/download/berkas-mbkm/{filename}", "Akademik@download_berkas_mbkm")->name('berkasmbkm.download');
    Route::get("/akademik/ijazah/cetakijazah/{a}", "Akademik@cetakijazah")->name('admcetakijazahmhs');
});
