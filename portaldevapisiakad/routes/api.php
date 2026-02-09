<?php

use App\Http\Controllers\Akademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Cors;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post("/auth-login", "Auth@auth")->name('auth_login');
Route::get("/bearerToken", "Auth@bearerToken")->name('bearerToken');
Route::post("/logout", "Auth@logout")->name('logout');
Route::get("/check-session", "Mahasiswa@check_session")->name('check_session');
Route::get("/auth-suggest-user", "Auth@suggestUser")->name('auth_suggest_user');

Route::get('/akademik/template-input-nilai-uts', 'Akademik@templatenilai_uts_export')->name('templatenilai_uts_export');
Route::get('/akademik/template-input-nilai-uas', 'Akademik@templatenilai_uas_export')->name('templatenilai_uas_export');
Route::get('/akademik/template-input-nilai-tugas', 'Akademik@templatenilai_tugas_export')->name('templatenilai_tugas_export');
Route::post('/akademik/import-nilai-uts', 'Akademik@import_nilai_uts')->name('import_nilai_uts');
Route::post('/akademik/import-nilai-uas', 'Akademik@import_nilai_uas')->name('import_nilai_uas');
Route::post('/akademik/import-nilai-tugas', 'Akademik@import_nilai_tugas')->name('import_nilai_tugas');

Route::get('/akademik/template-presensi', 'Akademik@templatepresensiexport')->name('templatepresensiexport');
Route::get("/akademik/download-bantuan", "Akademik@download_bantuan")->name('dsndownload_bantuan');
Route::get("/mahasiswa/download-bantuan-mhs", "Akademik@download_bantuan_mhs")->name('mhsdownload_bantuan');
// Route::get("/akademik/gentempnilai", "Akademik@gentempnilai")->name('gentempnilai');
// Route::get("/akademik/gentempkelas", "Akademik@gentempkelas")->name('gentempkelas');
Route::get("/akademik/gentempkelaskkn", "Akademik@gentempkelaskkn")->name('gentempkelaskkn');
Route::middleware(['jwtverifie'])->group(function () {
    Route::get("/akademik/soal-ujian/{filename}", "Akademik@downloadSoalUjian")->name('admdownloadsoalujian');
    Route::get("/akademik/berkas-mbkm/{filename}", "Akademik@downloadberkasmbkm")->name('admdownloadberkasmbkm');
    Route::post("/auth-impersonate", "Auth@impersonate")->name('auth_impersonate');

    Route::get("/mahasiswa/filter-khs", "Mahasiswa@filter_khs")->name('filter_khs');
    Route::get("/mahasiswa/filter-khs2", "Mahasiswa@filter_khs2")->name('filter_khs2');
    Route::get("/mahasiswa/select-khs", "Mahasiswa@select_khs")->name('select_khs');
    Route::get("/mahasiswa/select-khs2", "Mahasiswa@select_khs2")->name('select_khs2');
    Route::get("/mahasiswa/tampil-jadwal-makul", "Mahasiswa@tampiljadwalmakul")->name('mhstampiljadwalmakul');
    Route::get("/mahasiswa/tampil-jadwal-ujian", "Mahasiswa@tampiljadwalujian")->name('mhstampiljadwalujian');
    Route::get("/mahasiswa/dispensasikhs", "Mahasiswa@dispensasikhs")->name('mhsdispensasikhs');
    Route::get("/mahasiswa/tampil-presensi-makul", "Mahasiswa@presensimakul")->name('mhstampilpresensimakul');
    Route::get("/mahasiswa/presensi-permakul", "Mahasiswa@presensi_permakul")->name('mhspersensi_permakul');
    Route::post("/mahasiswa/simpan-presensi", "Mahasiswa@simpan_presensi_mhs")->name('save_presensi_mhs');
    Route::get("/mahasiswa/revisi-krs", "Mahasiswa@revisikrs")->name('mhsrevisikrs');
    Route::get("/mahasiswa/-hapus-revisi-krs", "Mahasiswa@hapus_revisikrs")->name('mhshapus_revisikrs');
    Route::get("/mahasiswa/ambil-krs", "Mahasiswa@ambilkrs")->name('mhsambilkrs');
    Route::post("/mahasiswa/simpan-krs", "Mahasiswa@simpan_krs")->name('simpan_krs');
    Route::get("/mahasiswa/pra-krs/penawaran", "PraKrs\\MahasiswaPraKrs@penawaran")->name('mhsprakrs_penawaran');
    Route::get("/mahasiswa/pra-krs/list", "PraKrs\\MahasiswaPraKrs@list")->name('mhsprakrs_list');
    Route::post("/mahasiswa/pra-krs/simpan", "PraKrs\\MahasiswaPraKrs@simpan")->name('mhsprakrs_simpan');
    Route::get("/mahasiswa/pra-krs/hapus", "PraKrs\\MahasiswaPraKrs@hapus")->name('mhsprakrs_hapus');
    Route::get("/mahasiswa/data-khs", "Mahasiswa@datakhs")->name('mhsdatakhs');
    Route::get("/mahasiswa/data-khs-all", "Mahasiswa@datakhs_all")->name('mhsdatakhs_all');
    Route::get("/mahasiswa/transkrip-nilai", "Mahasiswa@transkripnilai")->name('mhstranskripnilai');
    Route::get("/mahasiswa/list-RPL", "Mahasiswa@list_rpl_mahasiswa")->name('mhslist_rpl_mahasiswa');
    Route::get("/mahasiswa/kalender-krs", "Mahasiswa@cek_bisa_krs")->name('mhscek_bisa_krs');
    Route::get("/mahasiswa/kalender-cetak-kartu", "Mahasiswa@cek_bisa_cetak_kartuujian")->name('mhscek_bisa_cetak_kartuujian');
    Route::get("/mahasiswa/kalender-revisikrs", "Mahasiswa@cek_bisa_revisikrs")->name('mhscek_bisa_revisikrs');
    Route::post("/mahasiswa/edit-password", "Mahasiswa@edit_password_mhs")->name('mhsedit_password');

    Route::post("/mahasiswa/profil-personal", "Mahasiswa@profil_personal")->name('mhsprofil_personal');
    Route::post("/mahasiswa/profil-ayah", "Mahasiswa@profil_ayah")->name('mhsprofil_ayah');
    Route::post("/mahasiswa/profil-ibu", "Mahasiswa@profil_ibu")->name('mhsprofil_ibu');
    Route::post("/mahasiswa/upload-foto", "Mahasiswa@upload_foto")->name('mhsupload_foto');
    Route::post("/mahasiswa/upload-foto-profil", "Mahasiswa@upload_foto_profil_mhs")->name('mhsupload_foto_profil_mhs');
    Route::post("/mahasiswa/simpan_kerjapraktek", "Mahasiswa@simpan_kerjapraktek")->name('simpan_kerjapraktek');
    Route::post("/mahasiswa/simpan_skripsi", "Mahasiswa@simpan_skripsi")->name('simpan_skripsi');
    Route::get("/mahasiswa/hapus-kerjapraktek", "Mahasiswa@hapus_kerja_praktek")->name('hapus_kerja_praktek');
    Route::get("/mahasiswa/hapus-skripsi", "Mahasiswa@hapus_skripsi")->name('hapus_skripsi');
    Route::post("/mahasiswa/edit-kerjapraktek", "Mahasiswa@edit_kerjapraktek_mhs")->name('edit_kerjapraktek_mhs');
    Route::post("/mahasiswa/edit-skripsi", "Mahasiswa@edit_skripsi_mhs")->name('edit_skripsi_mhs');
    Route::get("/mahasiswa/hapus-aktivitasmahasiswa", "Mahasiswa@hapus_aktivitasmahasiswa")->name('hapus_aktivitasmahasiswa');
    Route::get("/mahasiswa/hapus-cutimahasiswa", "Mahasiswa@hapus_cutimahasiswa")->name('hapus_cutimahasiswa');
    Route::post("/mahasiswa/simpan_aktivitasmahasiswa", "Mahasiswa@simpan_aktivitasmahasiswa")->name('simpan_aktivitasmahasiswa');
    Route::post("/mahasiswa/edit-aktivitas-mahasiswa", "Mahasiswa@edit_aktivitasmahasiswa")->name('edit_aktivitasmahasiswa');
    Route::get("/mahasiswa/hapus-mbkmmahasiswa", "Mahasiswa@hapus_mbkmmahasiswa")->name('hapus_mbkmmahasiswa');
    Route::post("/mahasiswa/simpan_mbkmmahasiswa", "Mahasiswa@simpan_mbkmmahasiswa")->name('simpan_mbkmmahasiswa');
    Route::post("/mahasiswa/simpan_cutimahasiswa", "Mahasiswa@simpan_cutimahasiswa")->name('simpan_cutimahasiswa');
    Route::post("/mahasiswa/edit-cuti-mahasiswa", "Mahasiswa@edit_cutimahasiswa")->name('edit_cutimahasiswa');
    Route::post("/mahasiswa/edit-mbkm-mahasiswa", "Mahasiswa@edit_mbkmmahasiswa")->name('edit_mbkmmahasiswa');
    Route::post("/mahasiswa/hapus-berkas-mbkm-mahasiswa", "Mahasiswa@hapus_berkas_mbkm_mahasiswa")->name('hapus_berkas_mbkm_mahasiswa');
    Route::post("/mahasiswa/hapus-berkas-cuti-mahasiswa", "Mahasiswa@hapus_berkas_cuti_mahasiswa")->name('hapus_berkas_cuti_mahasiswa');
    Route::post("/mahasiswa/hapus-berkas-form-cuti-mahasiswa", "Mahasiswa@hapus_berkas_form_cuti_mahasiswa")->name('hapus_berkas_form_cuti_mahasiswa');

    Route::get("/mahasiswa/tampilstatusva", "Mahasiswa@tampilstatusva")->name('tampilstatusva');
    Route::get("/mahasiswa/tampilstatuspembayaran", "Mahasiswa@tampilstatuspembayaran")->name('tampilstatuspembayaran');
    Route::get("/mahasiswa/tampilstatuspembayaranriwayat", "Mahasiswa@tampilstatuspembayaranriwayat")->name('tampilstatuspembayaranriwayat');
    Route::get("/mahasiswa/totaltagihan", "Mahasiswa@totaltagihan")->name('totaltagihan');
    Route::get("/mahasiswa/ipkMahasiswa", "Mahasiswa@ipkMahasiswa")->name('ipkMahasiswa');
    Route::get("/mahasiswa/infoAkademik", "Mahasiswa@infoAkademik")->name('infoAkademik');
    // Route
    Route::get('/mahasiswa/detail-ijazah', 'Mahasiswa@detailIjazah')->name('detailIjazah');
    Route::get('/mahasiswa/ijazah/pdf', 'Mahasiswa@downloadIjazah')->name('ijazah.pdf');

    Route::post('/mahasiswa/draftijazah-catatan', 'Mahasiswa@catatanIjazah');
    Route::post('/mahasiswa/draftijazah-approval', 'Mahasiswa@approvalIjazah');
    Route::post('/mahasiswa/drafttranskrip-catatan', 'Mahasiswa@catatanTranskrip');
    Route::post('/mahasiswa/drafttranskrip-approval', 'Mahasiswa@approvalTranskrip');
    Route::get('/mahasiswa/draftstatus', 'Mahasiswa@draftStatus');
    Route::get("/mahasiswa/riwayat-kurikulum", "Mahasiswa@getRiwayatKurikulum");
    Route::get("/mahasiswa/buatvapertagihanmahasiswa", "Mahasiswa@buatvapertagihanmahasiswa");



    Route::get("/mahasiswa/tampilprovinsi", "Mahasiswa@tampilprovinsi")->name('mhstampilprovinsi');
    Route::get("/mahasiswa/tampilkabupaten", "Mahasiswa@tampilkabupaten")->name('mhstampilkabupaten');
    Route::post("/mahasiswa/edit-Personal", "Mahasiswa@edit_personal")->name('edit_personal');
    Route::post("/mahasiswa/edit-Pendidikanterakhir", "Mahasiswa@edit_pendidikanterakhir")->name('edit_pendidikanterakhir');
    Route::post("/mahasiswa/edit-ProfilAyah", "Mahasiswa@edit_profilayah")->name('edit_profilayah');
    Route::post("/mahasiswa/edit-ProfilIbu", "Mahasiswa@edit_profilibu")->name('edit_profilibu');
    Route::get("/mahasiswa/edittampilpendidikanterakhir", "Mahasiswa@edittampilpendidikanterakhir")->name('edittampilpendidikanterakhir');
    Route::get("/mahasiswa/tampilkerjapraktek", "Mahasiswa@tampilkerjapraktek")->name('tampilkerjapraktek');
    Route::get("/mahasiswa/select_pembimbing", "Mahasiswa@select_pembimbing")->name('select_pembimbing');
    Route::get("/mahasiswa/tampilskripsi", "Mahasiswa@tampilskripsi")->name('tampilskripsi');
    Route::get("/mahasiswa/tampilaktivitasmahasiswa", "Mahasiswa@tampilaktivitasmahasiswa")->name('tampilaktivitasmahasiswa');
    Route::get("/mahasiswa/tampilcutimahasiswa", "Mahasiswa@tampilcutimahasiswa")->name('tampilcutimahasiswa');
    Route::get("/mahasiswa/tampildetailcutimahasiswa", "Mahasiswa@tampildetailcutimahasiswa")->name('tampildetailcutimahasiswa');
    Route::get("/mahasiswa/tampildatacutimahasiswa", "Mahasiswa@tampildatacutimahasiswa")->name('tampildatacutimahasiswa');
    Route::get("/mahasiswa/tampilmbkmmahasiswa", "Mahasiswa@tampilmbkmmahasiswa")->name('tampilmbkmmahasiswa');
    Route::get("/mahasiswa/datakuesionerdosen", "Mahasiswa@datakuesionerdosen")->name('datakuesionerdosen');
    Route::get("/mahasiswa/hasilkuesioneruniv", "Mahasiswa@hasilkuesioneruniv")->name('hasilkuesioneruniv');
    Route::get("/mahasiswa/tampil-tahunakademik", "Mahasiswa@tampiltahunakademik")->name('tampil_tahun_akademik');
    Route::get("/mahasiswa/list-pertanyaankuesioneruniv", "Mahasiswa@listpertanyaankuesioneruniv")->name('listpertanyaankuesioneruniv');
    Route::post("/mahasiswa/simpan-kuesioneruniv", "Mahasiswa@simpankuesioneruniv")->name('simpankuesioneruniv');
    Route::get("/mahasiswa/list-pertanyaankuesionerdosen", "Mahasiswa@listpertanyaankuesionerdosen")->name('listpertanyaankuesionerdosen');
    Route::post("/mahasiswa/simpan-kuesionerdosen", "Mahasiswa@simpankuesionerdosen")->name('simpankuesionerdosen');
    Route::get("/mahasiswa/hasilkuesionerdosen", "Mahasiswa@hasilkuesionerdosen")->name('hasilkuesionerdosen');
    Route::get("/mahasiswa/tampil-penawaranmatkul", "Mahasiswa@tampilpenawaranmatkul")->name('tampilpenawaranmatkul');
    Route::post("/mahasiswa/upload-berkas-kerja-praktek", "Mahasiswa@upload_berkas_kerja_praktek")->name('upload_berkas_kerja_praktek');
    Route::post("/mahasiswa/upload-berkas-skripsi", "Mahasiswa@upload_berkas_skripsi")->name('upload_berkas_skripsi');
    Route::post("/mahasiswa/upload-berkas-aktivitas-mahasiswa", "Mahasiswa@upload_berkas_aktivitas_mahasiswa")->name('upload_berkas_aktivitas_mahasiswa');
    Route::post("/mahasiswa/upload-berkas-mbkm-mahasiswa", "Mahasiswa@upload_berkas_mbkm_mahasiswa")->name('upload_berkas_mbkm_mahasiswa');
    Route::post("/mahasiswa/upload-berkas-cuti-mahasiswa", "Mahasiswa@upload_berkas_cuti_mahasiswa")->name('upload_berkas_cuti_mahasiswa');
    Route::post("/mahasiswa/upload-berkas-form-cuti-mahasiswa", "Mahasiswa@upload_berkas_form_cuti_mahasiswa")->name('upload_berkas_form_cuti_mahasiswa');
    Route::post("/mahasiswa/upload-berkas-bukti-bayar-mahasiswa", "Mahasiswa@upload_berkas_bukti_bayar_mahasiswa")->name('upload_berkas_bukti_bayar_mahasiswa');
    Route::post("/mahasiswa/hapus-berkas-kerja-praktek", "Mahasiswa@hapus_berkas_kerja_praktek")->name('hapus_berkas_kerja_praktek');
    Route::post("/mahasiswa/hapus-berkas-aktivitas-mahasiswa", "Mahasiswa@hapus_berkas_aktivitas_mahasiswa")->name('hapus_berkas_aktivitas_mahasiswa');
    Route::post("/mahasiswa/hapus-berkas-skripsi", "Mahasiswa@hapus_berkas_skripsi")->name('hapus_berkas_skripsi');
    Route::post("/mahasiswa/cetak-ijazah", "Mahasiswa@cetakijazah")->name('cetakijazah');
    Route::get("/mahasiswa/khs-mhs", "Mahasiswa@getKhs")->name('getKhs');
    Route::get("/mahasiswa/khsfull-mhs", "Mahasiswa@getKhsFull")->name('getKhsFull');


    Route::get("/dekanat/data-acckrs", "Dekanat@data_acckrs")->name('dkndatacckrs');
    Route::post("/dekanat/edit_password_dekanadmin", "Dekanat@edit_password_dekanadmin")->name('edit_password_dekanadmin');
    // Route::get("/dekanat/data-makulpenawaran", "Dekanat@data_makulpenawaran")->name('dkndata_makulpenawaran');
    Route::get("/dekanat/data-transkripnilai", "Dekanat@data_transkripnilai")->name('dkndata_transkripnilai');
    Route::get("/dekanat/ubahstatus-acckrs", "Dekanat@ubahstatus_acckrs")->name('dknubahstatus_acckrs');
    Route::get("/dekanat/setting-dosenwali", "Dekanat@dosenwali")->name('dkndosenwali');
    Route::get("/dekanat/daftar-mahasiswa", "Dekanat@daftar_mahasiswa")->name('dkndaftar_mahasiswa');
    Route::get("/dekanat/daftarmhs-pa", "Dekanat@daftarmhs_pa")->name('dkndaftarmhs_pa');
    Route::get("/dekanat/list-mhs-already", "Dekanat@list_mhs_already")->name('dknlist_mhs_already');
    Route::post("/dekanat/add-mhs-dosenwali", "Dekanat@save_mhs_dosenwali")->name('dknsave_mhs_dosenwali');
    Route::get("/dekanat/nonaktif-mhs-dosenwali", "Dekanat@nonaktif_mhs_dosenwali")->name('dknnonaktif_mhs_dosenwali');
    Route::get("/dekanat/hapus-mhs-dosenwali", "Dekanat@hapus_mhs_dosen_wali")->name('dknhapus_mhs_dosen_wali');
    Route::get("/dekanat/makulpenawaran-ba-ujian", "Dekanat@data_makul_ba_ujian")->name('dkndata_makul_ba_ujian');
    Route::post("/dekanat/simpan-nilai-uts", "Dekanat@simpan_nilai_uts")->name('dknsimpan_nilai_uts');
    Route::post("/dekanat/simpan-nilai-uas", "Dekanat@simpan_nilai_uas")->name('dknsimpan_nilai_uas');
    Route::get("/dekanat/ubahstatus-kerjapraktek", "Dekanat@ubahstatus_kerjapraktek")->name('dknubahstatus_kerjapraktek');
    Route::get("/dekanat/ubahstatus-skripsi", "Dekanat@ubahstatus_skripsi")->name('dknubahstatus_skripsi');
    Route::get("/dekanat/ubahstatus-aktivitasmahasiswa", "Dekanat@ubahstatus_aktivitasmahasiswa")->name('dknubahstatus_aktivitasmahasiswa');
    Route::get("/dekanat/ubahstatus-mbkmmahasiswa", "Dekanat@ubahstatus_mbkmmahasiswa")->name('dknubahstatus_mbkmmahasiswa');
    Route::get("/dekanat/ubahstatus-pengajuancutimahasiswa", "Dekanat@ubahstatus_pengajuancutimahasiswa")->name('dknubahstatus_pengajuancutimahasiswa');
    Route::get("/dekanat/datakuesionerdosen", "Dekanat@datakuesionerdosen")->name('dsndatakuesionerdosen');
    Route::post("/dekanat/profil-personal", "Dekanat@profil_personal")->name('dsnprofil_personal');
    Route::post("/dekanat/edit-Personal", "Dekanat@edit_personal")->name('dsnedit_personal');
    Route::get("/dekanat/tampil_kerjapraktek", "Dekanat@tampil_kerjapraktek")->name('dkntampil_kerjapraktek');
    Route::get("/dekanat/tampil_skripsi", "Dekanat@tampil_skripsi")->name('dkntampil_skripsi');
    Route::get("/dekanat/tampil_pengajuancutimahasiswa", "Dekanat@dekanat_tampil_pengajuancutimahasiswa")->name('dkndekanat_tampil_pengajuancutimahasiswa');
    Route::post("/dekanat/update-nilai-kp", "Dekanat@updatenilaikp")->name('dknupdatenilaikp');
    Route::post("/dekanat/update-nilai-skripsi", "Dekanat@updatenilaiskripsi")->name('dknupdatenilaiskripsi');
    Route::get("/dekanat/predikat-nilai-huruf", "Dekanat@getPredikatNilaiHuruf")->name('dkngetPredikatNilaiHuruf');
    Route::post("/dekanat/reset-nilai-kp", "Dekanat@resetnilaikp")->name('dknresetnilaikp');
    Route::post("/dekanat/reset-nilai-skripsi", "Dekanat@resetnilaiskripsi")->name('dknresetnilaiskripsi');
    Route::get("/dekanat/dekanat_tampil_aktivitasmahasiswa", "Dekanat@dekanat_tampil_aktivitasmahasiswa")->name('dekanat_tampil_aktivitasmahasiswa');
    Route::get("/dekanat/dekanat_tampil_mbkmmahasiswa", "Dekanat@dekanat_tampil_mbkmmahasiswa")->name('dekanat_tampil_mbkmmahasiswa');
    Route::get("/dekanat/tampilstatusdetailcutimahasiswa", "Dekanat@tampilstatusdetailcutimahasiswa")->name('dekanattampistatusldetailcutimahasiswa');
    Route::get("/dekanat/hasilstudi", "Dekanat@hasilstudi")->name('dknhasilstudi');
    Route::post("/dekanat/upload-foto", "Dekanat@upload_foto")->name('dsnupload_foto');
    Route::get("/dekanat/daftarhadirkuliah", "Dekanat@daftarhadirkuliah")->name('dknaftarhadirkuliah');
    Route::get("/dekanat/tampilprogramstudi", "Dekanat@tampilprogramstudi")->name('dkntampilprogramstudi');
    Route::post("/dekanat/cetakdaftarhadirkuliah", "Dekanat@cetakdaftarhadirkuliah")->name('dkncetakdaftarhadirkuliah');
    Route::post("/dekanat/get-daftarhadirkuliah", "Dekanat@getdaftarhadirkuliah_cetak")->name('dkngetdaftarhadirkuliah_cetak');
    Route::get("/dekanat/select-rps-matakuliah", "Dekanat@select_rps_matakuliah")->name('dknselect_rps_matakuliah');


    // Route::get("/akademik/download-bantuan", "Akademik@download_bantuan")->name('dsndownload_bantuan');
    Route::get("/akademik/cekkalenderbatasinputnilai", "Akademik@cekkalenderbatasinputnilai")->name('cekkalenderbatasinputnilai');
    Route::get("/akademik/modal-sks-ambil", "Akademik@modal_sks_ambil")->name('dsnmodal_sks_ambil');

    Route::get("/akademik/cek-transkrip-krs", "Akademik@cek_transkrip_krs")->name('dsncek_transkrip_krs');
    Route::get("/akademik/pra-krs/rekap", "PraKrs\\AkademikPraKrs@rekap")->name('akprakrs_rekap');
    Route::get("/akademik/pra-krs/detail", "PraKrs\\AkademikPraKrs@detail")->name('akprakrs_detail');
    Route::post("/akademik/cetak-khs", "Akademik@cetakkhs")->name('cetakkhs');
    Route::post("/akademik/cetak-krs", "Akademik@cetakkrs")->name('cetakkrs');
    Route::post("/akademik/get-mhs", "Akademik@getmhs_cetak")->name('getmhs_cetak');
    Route::post("/akademik/get-kelas-mk", "Akademik@getkelasmk_cetak")->name('getkelasmk_cetak');
    Route::post("/akademik/get-kelas-baujian", "Akademik@getkelasdanbaujian_cetak")->name('getkelasdanbaujian_cetak');
    Route::get("/akademik/riwayat-mengajar", "Akademik@riwayat_mengajar")->name('dsnriwayat_mengajar');
    Route::get("/akademik/tampilstatusdetailcutimahasiswa", "Akademik@tampilstatusdetailcutimahasiswa")->name('dsntampistatusldetailcutimahasiswa');
    Route::get("/akademik/tampil-status-detail-cuti-mahasiswa", "Akademik@tampilstatusdetailcutimahasiswa")->name('admtampistatusldetailcutimahasiswa');
    Route::get("/akademik/ubahstatus-pengajuancutimahasiswa", "Akademik@ubahstatus_pengajuancutimahasiswa")->name('akdubahstatus_pengajuancutimahasiswa');
    Route::get("/akademik/ubahstatus-pengajuancutimahasiswa-warek", "Akademik@ubahstatus_pengajuancutimahasiswa_warek")->name('akdubahstatus_pengajuancutimahasiswa_warek');
    Route::get("/akademik/ubahstatus-pengajuancutimahasiswa-perpus", "Akademik@ubahstatus_pengajuancutimahasiswa_perpus")->name('akdubahstatus_pengajuancutimahasiswa_perpus');

    Route::get("/akademik/presensi-mhs", "Akademik@presensi_mhs")->name('dsnpresensi_mhs');
    Route::get("/akademik/daftarmhs-pa", "Akademik@daftarmhs_pa")->name('dsndaftarmhs_pa');
    Route::get("/akademik/presensi-permakul", "Akademik@presensi_permakul")->name('dsnpersensi_permakul');
    Route::post("/akademik/simpan-presensi", "Akademik@simpan_presensi_mhs")->name('simpan_presensi_mhs');
    Route::post("/akademik/update-peserta-krs", "Akademik@update_peserta_krs")->name('update_peserta_krs');
    Route::post("/akademik/edit-presensi", "Akademik@edit_presensi_mhs")->name('edit_presensi_mhs');
    Route::get("/akademik/hapus-presensi", "Akademik@hapus_presensi")->name('dsnhapus_presensi');
    Route::post("/akademik/data-hitungpresensi", "Akademik@data_hitung_presensi")->name('data_hitung_presensi');
    Route::post("/akademik/autopertemuan-ba", "Akademik@auto_pertemuan")->name('auto_pertemuan');
    Route::post("/akademik/autopertemuan-presensi-mhs", "Akademik@auto_pertemuan_presensi")->name('auto_pertemuan_presensi');
    Route::post("/akademik/simpan-ba", "Akademik@simpan_ba")->name('dsnsimpan_ba');
    Route::get("/akademik/makulpenawaran-ba", "Akademik@data_makul_ba")->name('data_makul_ba');
    Route::get("/akademik/makulpenawaran-ba-ujian-akd", "Akademik@data_makul_ba_ujian_akd")->name('data_makul_ba_ujian_akd');
    Route::get("/akademik/rekap-ba", "Akademik@rekap_ba")->name('rekap_ba');
    Route::post("/akademik/ubah-ba", "Akademik@ubah_ba")->name('dsnubah_ba');
    Route::get("/akademik/hapus-ba", "Akademik@hapus_ba")->name('dsnhapus_ba');
    Route::get("/akademik/hapus-peserta", "Akademik@hapus_peserta")->name('admhapus_peserta');
    Route::get("/akademik/list-ba", "Akademik@list_ba")->name('dsnlist_ba');
    Route::post("/akademik/lihat-absen-ujian", "Akademik@data_lihat_absen_ujian")->name('data_lihat_absen_ujian');
    Route::post("/akademik/bantuan-nim-ba-ujian", "Akademik@list_mhs_help_ba_ujian")->name('list_mhs_help_ba_ujian');

    Route::post("/akademik/lihat-mhs-presensi", "Akademik@data_lihat_mhs_presensi")->name('data_lihat_mhs_presensi');
    Route::post("/akademik/edit-password-dosen", "Akademik@edit_password_dosen")->name('dsnedit_password');
    Route::post("/akademik/edit-passworddosen", "Akademik@edit_passworddosen")->name('dsnedit_passworddosen');
    Route::post("/akademik/set-host-penawaran", "Akademik@set_host_penawaran")->name('ak_set_host_penawaran');


    Route::get("/akademik/select-nim", "Akademik@select_nim_tidak_hadir")->name('dsnselect_nim');
    Route::post("/akademik/simpan-ba-ujian", "Akademik@simpan_ba_ujian")->name('dsnsimpan_ba_ujian');
    Route::get("/akademik/list-ba-ujian", "Akademik@list_ba_ujian")->name('dsnlist_ba_ujian');
    Route::post("/akademik/ubah-ba-ujian", "Akademik@ubah_ba_ujian")->name('dsnubah_ba_ujian');
    Route::get("/akademik/hapus-ba-ujian", "Akademik@hapus_ba_ujian")->name('dsnhapus_ba_ujian');
    Route::get("/akademik/makulpenawaran-ba-ujian", "Akademik@data_makul_ba_ujian")->name('dsndata_makul_ba_ujian');
    Route::post("/akademik/edit_password_dekanadmin", "Dekanat@edit_password_dekanadmin")->name('edit_password_dekanadmindekan');
    // Route::middleware(['Cors'])->group(function () {
    //     Route::post('/akademik/import-presensi', 'Akademik@import_presensi')->name('dsnimport_presensi');
    // });


    // Route::group(['middleware' => ['cors']], function () {
    //     Route::post('/akademik/import-presensi', 'Akademik@import_presensi')->name('dsnimport_presensi');
    // });


    Route::get("/akademik/data-mhs-inputnilai", "Akademik@list_mhs_inputnilai")->name('dsnlist_mhs_inputnilai');
    Route::get("/akademik/select-predikat-nilai", "Akademik@select_predikat_nilai_huruf")->name('dsnselect_predikat_nilai_huruf');
    Route::post("/akademik/simpan-nilai-tugas", "Akademik@simpan_nilai_tugas")->name('dsnsimpan_nilai_tugas');
    Route::post("/akademik/simpan-nilai-uts", "Akademik@simpan_nilai_uts")->name('dsnsimpan_nilai_uts');
    Route::post("/akademik/simpan-nilai-uas", "Akademik@simpan_nilai_uas")->name('dsnsimpan_nilai_uas');
    Route::get("/akademik/komposisi-nilai", "Akademik@komposisi_nilai")->name('dsnkomposisi_nilai');
    Route::post("/akademik/simpan-komposisi-nilai", "Akademik@simpan_komposisi_nilai")->name('dsnsimpan_komposisi_nilai');

    // Route::get('/akademik/template-input-nilai-uts', 'Akademik@templatenilai_uts_export')->name('templatenilai_uts_export');
    // Route::post('/akademik/import-nilai', 'Akademik@import_nilai_khs')->name('dsnimport_nilai_khs');
    Route::post('/akademik/import-presensi', 'Akademik@import_presensi')->name('dsnimport_presensi');

    Route::get('/akademik/export-ba', 'Akademik@export_berita_acara')->name('akexport_berita_acara');

    Route::get("/akademik/aktivitas_akademik", "Akademik@aktivitas_akademik")->name('aktivitas_akademik');
    Route::get("/akademik/listkuesionerdosen", "Akademik@listkuesionerdosen")->name('listkuesionerdosen');
    Route::get("/akademik/list-kuesioner-univ2", "Akademik@list_kuesioner_univ2")->name('list_kuesioner_univ2');

    Route::get("/akademik/home-kalenderakademik", "Akademik@home_kalenderakademik")->name('home_kalenderakademik');
    Route::get("/akademik/home-kalenderakademikbase", "Akademik@home_kalenderakademikbase")->name('home_kalenderakademikbase');
    Route::get("/akademik/change-session-tahunakademik", "Akademik@change_session_tahunakademik")->name('change_session_tahunakademik');
    Route::get("/akademik/select-tahunakademik", "Akademik@select_tahunakademik")->name('select_tahunakademik');
    Route::get("/akademik/tahunajaran", "Akademik@tahunajaran")->name('aktahunajaran');
    Route::post("/akademik/simpan-tahunajaran", "Akademik@simpan_tahunajaran")->name('simpan_tahunajaran');
    Route::post("/akademik/edit-tahunajaran", "Akademik@edit_tahunajaran")->name('edit_tahunajaran');
    Route::get("/akademik/hapus-tahunajaran", "Akademik@hapus_tahunajaran")->name('hapus_tahunajaran');
    Route::get("/akademik/ubahstatus-tahunajaran", "Akademik@ubahstatus_tahunajaran")->name('ubahstatus_tahunajaran');
    //makul prasyarat
    Route::get("/akademik/makulprasyarat", "Akademik@data_makulprasyarat")->name('data_makulprasyarat');
    Route::post("/akademik/dropdown-prodi", "Akademik@dropdown_prodi")->name('dropdown_prodi');
    Route::post("/akademik/dropdown-prodifakultas", "Akademik@dropdown_prodifakultas")->name('dropdown_prodifakultas');
    Route::get("/akademik/select-makul", "Akademik@select_makul")->name('select_makul');
    Route::post("/akademik/simpan-makulprasyarat", "Akademik@simpan_makulprasyarat")->name('simpan_makulprasyarat');
    Route::post("/akademik/edit-makulprasyarat", "Akademik@edit_makulprasyarat")->name('edit_makulprasyarat');
    Route::get("/akademik/hapus-makulprasyarat", "Akademik@hapus_makulprasyarat")->name('hapus_makulprasyarat');
    Route::get("/akademik/makulkonversi", "Akademik@data_makulkonversi")->name('data_makulkonversi');
    Route::post("/akademik/simpan-makulkonversi", "Akademik@simpan_makulkonversi")->name('simpan_makulkonversi');
    Route::post("/akademik/edit-makulkonversi", "Akademik@edit_makulkonversi")->name('edit_makulkonversi');
    Route::get("/akademik/hapus-makulkonversi", "Akademik@hapus_makulkonversi")->name('hapus_makulkonversi');
    Route::get("/akademik/select-makulkonversi", "Akademik@select_makulkonversi")->name('select_makulkonversi');
    //makul penawaran
    Route::get("/akademik/makulpenawaran", "Akademik@data_makulpenawaran")->name('data_makulpenawaran');
    Route::get("/akademik/makulpenawaranpresensi", "Akademik@data_makulpenawaranpresensi")->name('data_makulpenawaranpresensi');
    Route::get("/akademik/pengajuanujian", "Akademik@data_pengajuanujian")->name('data_pengajuanujian');
    Route::get("/akademik/tampilpengawasujian", "Akademik@tampilpengawasujian")->name('akdtampilpengawasujian');
    Route::post("/akademik/edit-pengajuan_uts", "Akademik@edit_pengajuan_uts")->name('edit_pengajuan_uts');
    Route::get("/akademik/hapus-pengajuan_uts", "Akademik@hapus_pengajuan_uts")->name('hapus_pengajuan_uts');

    Route::post("/akademik/edit-pengajuan_uas", "Akademik@edit_pengajuan_uas")->name('edit_pengajuan_uas');
    Route::get("/akademik/hapus-pengajuan_uas", "Akademik@hapus_pengajuan_uas")->name('hapus_pengajuan_uas');
    Route::post("/akademik/upload-soal-ujian", "Akademik@upload_soal_ujian")->name('upload_soal_ujian');
    Route::post("/akademik/upload-rekap-excel", "Akademik@upload_rekap_excel")->name('upload_rekap_excel');


    Route::post("/akademik/simpan-makulpenawaran", "Akademik@simpan_makulpenawaran")->name('simpan_makulpenawaran');
    Route::post("/akademik/edit-makulpenawaran", "Akademik@edit_makulpenawaran")->name('edit_makulpenawaran');
    Route::post("/akademik/edit-makulpenawaran-dkn", "Akademik@edit_makulpenawaran_dkn")->name('edit_makulpenawaran_dkn');
    Route::get("/akademik/hapus-makulpenawaran", "Akademik@hapus_makulpenawaran")->name('hapus_makulpenawaran');
    Route::get("/akademik/hapus-rpl-camaba", "Akademik@hapus_rpl_camaba")->name('hapus_rpl_camaba');
    Route::get("/akademik/hapus-rpl-mhs", "Akademik@hapus_rpl_mhs")->name('hapus_rpl_mhs');
    //input khs
    Route::get("/akademik/input-khs", "Akademik@data_inputnilaikhs")->name('akinputnilaikhs');
    Route::get("/akademik/kegiatanakademik", "Akademik@kegiatanakademik")->name('akkegiatanakademik');
    Route::post("/akademik/simpan-kegiatanakademik", "Akademik@simpan_kegiatanakademik")->name('simpan_kegiatanakademik');
    Route::post("/akademik/simpan-aturankuesioner", "Akademik@simpan_aturankuesioner")->name('simpan_aturankuesioner');
    Route::post("/akademik/edit-aturankuesioner", "Akademik@edit_aturankuesioner")->name('edit_aturankuesioner');
    Route::get("/akademik/hapus-aturankuesioner", "Akademik@hapus_aturankuesioner")->name('hapus_aturankuesioner');
    Route::post("/akademik/simpan-aturaninputnilai", "Akademik@simpan_aturaninputnilai")->name('simpan_aturaninputnilai');
    Route::post("/akademik/edit-aturaninputnilai", "Akademik@edit_aturaninputnilai")->name('edit_aturaninputnilai');
    Route::get("/akademik/hapus-aturaninputnilai", "Akademik@hapus_aturaninputnilai")->name('hapus_aturaninputnilai');
    Route::post("/akademik/edit-kegiatanakademik", "Akademik@edit_kegiatanakademik")->name('edit_kegiatanakademik');
    Route::get("/akademik/hapus-kegiatanakademik", "Akademik@hapus_kegiatanakademik")->name('hapus_kegiatanakademik');
    Route::get("/akademik/ubahstatus-kegiatanakademik", "Akademik@ubahstatus_kegiatanakademik")->name('ubahstatus_kegiatanakademik');
    Route::get("/akademik/fakultas", "Akademik@fakultas")->name('akfakultas');
    Route::get("/akademik/tampilpimpinan", "Akademik@tampilpimpinan")->name('aktampilpimpinan');
    Route::get("/akademik/edittampilpimpinan", "Akademik@edittampilpimpinan")->name('akedittampilpimpinan');
    Route::get("/akademik/edit-select-rps-matakuliah", "Akademik@edit_select_rps_matakuliah")->name('akedit_select_rps_matakuliah');
    Route::get("/akademik/tampiljenjang", "Akademik@tampiljenjang")->name('aktampiljenjang');
Route::get("/akademik/tampiltahunangkatan", "Akademik@tampil_tahunajaran")->name('aktampiltahunangkatan');
Route::get("/akademik/tampiltahunangkatanmaba", "Akademik@tampil_tahunajaranmaba")->name('aktampiltahunangkatanmaba');
Route::get("/akademik/tampiltahunangkatan-all", "Akademik@tampil_tahunajaran_all")->name('aktampiltahunangkatan_all');
    Route::post("/akademik/simpan-fakultas", "Akademik@simpan_fakultas")->name('simpan_fakultas');
    Route::post("/akademik/edit-fakultas", "Akademik@edit_fakultas")->name('edit_fakultas');
    Route::get("/akademik/hapus-fakultas", "Akademik@hapus_fakultas")->name('hapus_fakultas');
    Route::get("/akademik/ubahstatus-fakultas", "Akademik@ubahstatus_fakultas")->name('ubahstatus_fakultas');
    Route::get("/akademik/programstudi", "Akademik@programstudi")->name('akprogramstudi');
    Route::get("/akademik/tampilfakultas", "Akademik@tampilfakultas")->name('aktampilfakultas');
    Route::get("/akademik/tampilgroupuser", "Akademik@tampilgroupuser")->name('aktampilgroupuser');
    Route::post("/akademik/simpan-programstudi", "Akademik@simpan_programstudi")->name('simpan_programstudi');
    Route::post("/akademik/edit-programstudi", "Akademik@edit_programstudi")->name('edit_programstudi');
    Route::get("/akademik/hapus-programstudi", "Akademik@hapus_programstudi")->name('hapus_programstudi');
    Route::get("/akademik/ubahstatus-programstudi", "Akademik@ubahstatus_programstudi")->name('ubahstatus_programstudi');
    Route::get("/akademik/kurikulum", "Akademik@kurikulum")->name('akkurikulum');
    Route::get("/akademik/select-kurikulum", "Akademik@select_kurikulum")->name('select_kurikulum');
    Route::get("/akademik/select-sifatmatakuliah", "Akademik@select_sifatmatakuliah")->name('select_sifatmatakuliah');
    Route::get("/akademik/select-nilaimatakuliah", "Akademik@select_nilaimatakuliah")->name('select_nilaimatakuliah');
    Route::get("/akademik/tampilprogramstudi", "Akademik@tampilprogramstudi")->name('aktampilprogramstudi');
    Route::get("/akademik/programstudi-fak", "Akademik@tampilprodi_perfak")->name('dkntampilprodi_perfak');
    Route::post("/akademik/simpan-kurikulum", "Akademik@simpan_kurikulum")->name('simpan_kurikulum');
    Route::post("/akademik/edit-kurikulum", "Akademik@edit_kurikulum")->name('edit_kurikulum');
    Route::get("/akademik/hapus-kurikulum", "Akademik@hapus_kurikulum")->name('hapus_kurikulum');
    Route::get("/akademik/ubahstatus-kurikulum", "Akademik@ubahstatus_kurikulum")->name('ubahstatus_kurikulum');
    Route::get("/akademik/kalenderakademik", "Akademik@kalenderakademik")->name('akkalenderakademik');
    Route::get("/akademik/tampilkegiatan", "Akademik@tampilkegiatan")->name('aktampilkegiatan');
    Route::post("/akademik/simpan-kalenderakademik", "Akademik@simpan_kalenderakademik")->name('simpan_kalenderakademik');
    Route::post("/akademik/edit-kalenderakademik", "Akademik@edit_kalenderakademik")->name('edit_kalenderakademik');
    Route::get("/akademik/hapus-kalenderakademik", "Akademik@hapus_kalenderakademik")->name('hapus_kalenderakademik');
    Route::get("/akademik/ubahstatus-kalenderakademik", "Akademik@ubahstatus_kalenderakademik")->name('ubahstatus_kalenderakademik');
    // matakuliah
    Route::get("/akademik/matakuliah", "Akademik@matakuliah")->name('akmatakuliah');
    Route::post("/akademik/simpan-matakuliah", "Akademik@simpan_matakuliah")->name('simpan_matakuliah');
    Route::post("/akademik/edit-matakuliah", "Akademik@edit_matakuliah")->name('edit_matakuliah');
    Route::get("/akademik/hapus-matakuliah", "Akademik@hapus_matakuliah")->name('hapus_matakuliah');
    Route::get("/akademik/ubahstatus-matakuliah", "Akademik@ubahstatus_matakuliah")->name('ubahstatus_matakuliah');
    // Dosen
    Route::get("/akademik/dosen", "Akademik@dosen")->name('akdosen');
    Route::get("/akademik/list-password-dosen", "Akademik@listpassworddosen")->name('aklistpassworddosen');
    Route::get("/akademik/ceknimterakhir", "Akademik@ceknimterakhir")->name('ceknimterakhir');
    Route::get("/akademik/select-dosen", "Akademik@select_dosen")->name('akselect_dosen');
    Route::get("/akademik/bebansks-dosen", "Akademik@beban_sks_dosen")->name('akbeban_sks_dosen');
    Route::get("/akademik/select-bebansksdosen", "Akademik@select_list_dosen")->name('select_list_dosen');
    Route::get("/akademik/tampil-tahunajaran", "Akademik@tampiltahunajaran")->name('tampiltahunajaran');
    Route::get("/akademik/tampil-program_pendidikan", "Akademik@tampilprogram_pendidikan")->name('tampilprogram_pendidikan');
    Route::get("/akademik/tampil-kewarganegaraan", "Akademik@tampilkewarganegaraan")->name('tampilkewarganegaraan');
    Route::get("/akademik/tampil-pekerjaan", "Akademik@tampilpekerjaan")->name('tampilpekerjaan');
    Route::get("/akademik/tampil-pendidikan", "Akademik@tampilpendidikan")->name('tampilpendidikan');
    Route::get("/akademik/tampil-penghasilan", "Akademik@tampilpenghasilan")->name('tampilpenghasilan');
    Route::get("/akademik/tampil-agama_maba", "Akademik@tampilagama_maba")->name('tampilagama_maba');
    Route::get("/akademik/tampil-jenis_kelamin", "Akademik@tampiljenis_kelamin")->name('tampiljenis_kelamin');
    Route::get("/akademik/tampil-status-keu-registrasi", "Akademik@tampil_status_keu_registrasi")->name('tampil_status_keu_registrasi');
    Route::post("/akademik/simpan-bebansksdosen", "Akademik@simpan_bebansksdosen")->name('simpan_bebansksdosen');
    Route::get("/akademik/hapus-bebansksdosen", "Akademik@hapus_bebansksdosen")->name('hapus_bebansksdosen');
    Route::post("/akademik/edit-bebansksdosen", "Akademik@edit_bebansksdosen")->name('edit_bebansksdosen');
    Route::get("/akademik/tampilmreg", "Akademik@tampilmreg")->name('aktampilmreg');
    Route::get("/akademik/periode-yudisium", "Akademik@periode_yudisium")->name('akperiode_yudisium');
    Route::post("/akademik/simpan-periodeyudisium", "Akademik@simpan_periodeyudisium")->name('simpan_periodeyudisium');
    Route::get("/akademik/hapus-periodeyudisium", "Akademik@hapus_periodeyudisium")->name('hapus_periodeyudisium');
    Route::post("/akademik/edit-periodeyudisium", "Akademik@edit_periodeyudisium")->name('edit_periodeyudisium');
    // mahasiswa
    Route::get("/akademik/mahasiswa", "Akademik@mahasiswa")->name('akmahasiswa');
    Route::get("/akademik/validasi-mahasiswa", "Akademik@validasi_mahasiswa")->name('akvalidasi_mahasiswa');
    // Password Mahasiswa
    Route::get("/akademik/passwordmahasiswa", "Akademik@passwordmahasiswa")->name('akpasswordmahasiswa');
    Route::post("/akademik/edit-passwordmahasiswamhs", "Akademik@edit_passwordmahasiswamhs")->name('edit_passwordmahasiswamhs');
    Route::post("/akademik/edit-passwordmahasiswaortu", "Akademik@edit_passwordmahasiswaortu")->name('edit_passwordmahasiswaortu');
    // Registrasi
    Route::get("/akademik/registrasi", "Akademik@registrasi")->name('akregistrasi');
    Route::post("/akademik/edit-registrasi", "Akademik@edit_registrasi")->name('edit_registrasi');
    Route::post("/akademik/update-hari-ujian", "Akademik@updatehariujian")->name('updatehariujian');
    Route::post("/akademik/update-waktu-ujian", "Akademik@updatewaktuujian")->name('updatewaktuujian');
    Route::post("/akademik/update-ruang-ujian", "Akademik@updateruangujian")->name('updateruangujian');
    Route::post("/akademik/update-pengawas-ujian", "Akademik@updatepengawasujian")->name('updatepengawasujian');
    Route::post("/akademik/reset-tanggal-ujian", "Akademik@resettanggalujian")->name('resettanggalujian');
    Route::post("/akademik/reset-jam-ujian", "Akademik@resetjamujian")->name('resetjamujian');
    Route::post("/akademik/reset-ruang-ujian", "Akademik@resetruangujian")->name('resetruangujian');
    Route::post("/akademik/reset-pengawas-ujian", "Akademik@resetpengawasujian")->name('resetpengawasujian');
    Route::post("/akademik/reset-non-aktif", "Akademik@resetnonaktif")->name('resetnonaktif');
    Route::post("/akademik/reset-non-aktif-batal", "Akademik@resetnonaktifbatal")->name('resetnonaktifbatal');
    Route::get("/akademik/riwayat-kurikulum", "Akademik@getRiwayatKurikulum");
    Route::get("/akademik/cetak-ijazah", "Akademik@getIjazahByNim");

    // Her Registrasi
    Route::get("/akademik/herregistrasi", "Akademik@herregistrasi")->name('akherregistrasi');
    Route::get("/akademik/validasiherregistrasi", "Akademik@validasiherregistrasi")->name('akvalidasiherregistrasi');
    Route::post("/akademik/edit-herregistrasi", "Akademik@edit_herregistrasi")->name('edit_herregistrasi');
    Route::get("/akademik/tampil-aktivitas-mhs", "Akademik@tampilaktivitasmhs")->name('aktampilaktivitasmhs');
    Route::get("/akademik/list-RPL-mhs", "Akademik@list_rpl_mahasiswa")->name('admlist_rpl_mahasiswa');
    Route::get("/akademik/list-RPS-matakuliah", "Akademik@list_rps_matakuliah")->name('admlist_rps_matakuliah');
    Route::get("/akademik/list-peserta-kuliah", "Akademik@list_peserta_kuliah")->name('admlist_peserta_kuliah');
    Route::get("/akademik/select-mhs-peserta", "Akademik@select_mhs_peserta")->name('admselect_mhs_peserta');
    // User
    Route::get("/akademik/user", "Akademik@user")->name('akuser');
    Route::post("/akademik/simpan-user", "Akademik@simpan_user")->name('simpan_user');
    Route::post("/akademik/edit-user", "Akademik@edit_user")->name('edit_user');
    Route::get("/akademik/hapus-user", "Akademik@hapus_user")->name('hapus_user');
    Route::get("/akademik/ubahstatus-user", "Akademik@ubahstatus_user")->name('ubahstatus_user');
    // Daftar Hadir Kuliah
    Route::get("/akademik/daftarhadirkuliah", "Akademik@daftarhadirkuliah")->name('akdaftarhadirkuliah');
    // Daftar Hadir Ujian
    Route::get("/akademik/daftarhadirujian", "Akademik@daftarhadirujian")->name('akdaftarhadirujian');
    // Kartu Ujian
    Route::get("/akademik/kartuujian", "Akademik@kartuujian")->name('akkartuujian');
    Route::post("/akademik/dropdown-angkatan", "Akademik@dropdown_angkatan")->name('dropdown_angkatan');
    // Kartu Hasil Studi
    Route::get("/akademik/hasilstudi", "Akademik@hasilstudi")->name('akhasilstudi');
    // Dosen Wali
    Route::get("/akademik/dosenwali", "Akademik@dosenwali")->name('akdosenwali');

    Route::get("/akademik/nilaimahasiswa", "Akademik@nilaimahasiswa")->name('nilaimahasiswa');
    // Route::post("/akademik/dropdown-prodi", "Akademik@dropdown_prodi")->name('dropdown_prodi');
    // Route::post("/akademik/dropdown-prodifakultas", "Akademik@dropdown_prodifakultas")->name('dropdown_prodifakultas');
    // Route::get("/akademik/select-makul", "Akademik@select_makul")->name('select_makul');
    Route::post("/akademik/simpan-nilaimahasiswa", "Akademik@simpan_nilaimahasiswa")->name('simpan_nilaimahasiswa');
    Route::post("/akademik/edit-nilaimahasiswa", "Akademik@edit_nilaimahasiswa")->name('edit_nilaimahasiswa');
    Route::get("/akademik/hapus-nilaimahasiswa", "Akademik@hapus_nilaimahasiswa")->name('hapus_nilaimahasiswa');
    // Laporan Her Registrasi
    Route::get("/akademik/tampiltahunakademik", "Akademik@tampiltahunakademik")->name('tampiltahunakademik');
    Route::get("/akademik/lapherregistrasi", "Akademik@lapherregistrasi")->name('aklapherregistrasi');
    Route::get("/akademik/batassksher", "Akademik@batassksher")->name('batassksher');
    Route::post("/akademik/dropdown-akademik", "Akademik@dropdown_akademik")->name('dropdown_akademik');
    // Kewarganegaraan
    Route::get("/akademik/kewarganegaraan", "Akademik@kewarganegaraan")->name('akkewarganegaraan');
    // Dispensasi
    Route::get("/akademik/dispensasi", "Akademik@dispensasi")->name('akdispensasi');
    Route::get("/akademik/lap_ipk_Mahasiswa_detail", "Akademik@lap_ipk_Mahasiswa_detail")->name('aklap_ipk_Mahasiswa_detail');
    Route::get("/akademik/laporan-terancam-do", "Akademik@laporan_terancam_do")->name('aklap_terancam_do');
    Route::get("/akademik/forminputcamaba", "Akademik@forminputcamaba")->name('akforminputcamaba');
    // Route::get("/akademik/tampildispensasi", "Akademik@tampildispensasi")->name('aktampildispensasi');
    // Transkip Nilai
    Route::get("/akademik/transkipnilai", "Akademik@transkipnilai")->name('aktranskipnilai');
    // Transkip ICT
    Route::get("/akademik/transkipict", "Akademik@transkipict")->name('aktranskipict');
Route::get("/akademik/transkipict-detail", "Akademik@transkipict_detail")->name('aktranskipict_detail');
Route::get("/akademik/transkipict-preview", "Akademik@transkipict_preview")->name('aktranskipict_preview');
Route::get("/akademik/khs-all", "Akademik@khs_all")->name('akkhs_all');
    // Transkip Akademik
    Route::get("/akademik/transkipakademik", "Akademik@transkipakademik")->name('aktranskipakademik');

    // Daftar Maba
    Route::get("/akademik/daftarmaba", "Akademik@daftarmaba")->name('akdaftarmaba');
    // Mahasiswa Lulusan
    Route::get("/akademik/mahasiswalulusan", "Akademik@mahasiswalulusan")->name('akmahasiswalulusan');
    Route::get("/akademik/mahasiswalulusan1", "Akademik@mahasiswalulusan1")->name('akmahasiswalulusan1');
    Route::get("/akademik/mahasiswalulusan2", "Akademik@mahasiswalulusan2")->name('akmahasiswalulusan2');
    Route::get("/akademik/status_lulus_mahasiswa", "Akademik@status_lulus_mahasiswa")->name('status_lulus_mahasiswa');
    Route::get("/akademik/status_mengundurkan_diri_mahasiswa", "Akademik@status_mengundurkan_diri_mahasiswa")->name('status_mengundurkan_diri_mahasiswa');
    Route::get("/akademik/status_dikeluarkan_mahasiswa", "Akademik@status_dikeluarkan_mahasiswa")->name('status_dikeluarkan_mahasiswa');
    Route::get("/akademik/status_batal_mahasiswa", "Akademik@status_batal_mahasiswa")->name('status_batal_mahasiswa');

    Route::get("/akademik/tampilkegiatanakademik", "Akademik@tampilkegiatanakademik")->name('aktampilkegiatanakademik');
    // Route::post("/akademik/hasilstudi", "Akademik@cetakkhs")->name('cetakkhs');
    Route::post("/akademik/cetaktranskipnilai", "Akademik@cetaktranskipnilai")->name('cetaktranskipnilai');
    Route::post("/akademik/cetaktranskipakademik", "Akademik@cetaktranskipakademik")->name('cetaktranskipakademik');
    Route::post("/akademik/cetaktranskipakademikinggris", "Akademik@cetaktranskipakademikinggris")->name('cetaktranskipakademikinggris');
    Route::post("/akademik/cetakdaftarhadirkuliah", "Akademik@cetakdaftarhadirkuliah")->name('cetakdaftarhadirkuliah');
    Route::post("/akademik/cetakdaftarhadirujian", "Akademik@cetakdaftarhadirujian")->name('cetakdaftarhadirujian');
    Route::post("/akademik/cetakkartuujian", "Akademik@cetakkartuujian")->name('cetakkartuujian');
    Route::post("/akademik/cetakkartuhasilstudi", "Akademik@cetakkartuhasilstudi")->name('cetakkartuhasilstudi');
    Route::get("/akademik/tampilsemester", "Akademik@tampilsemester")->name('aktampilsemester');
    Route::get("/akademik/edittampilfakultas", "Akademik@edittampilfakultas")->name('edittampilfakultas');
    Route::get("/akademik/edittampilprogramstudi", "Akademik@edittampilprogramstudi")->name('edittampilprogramstudi');
    Route::get("/akademik/tampil-mhs", "Akademik@tampilmhs")->name('aktampilmhs');
    Route::get("/akademik/tampilperprodi", "Akademik@tampilperprodi")->name('aktampilperprodi');
    Route::get("/akademik/tampiljalurpmb", "Akademik@tampiljalurpmb")->name('aktampiljalurpmb');
    Route::get("/akademik/tampilprovinsi", "Akademik@tampilprovinsi")->name('aktampilprovinsi');
    Route::get("/akademik/editmaba", "Akademik@editmaba")->name('akeditmaba');
    Route::get("/akademik/ubahstatus-camaba", "Akademik@ubahstatus_camaba")->name('ubahstatus_camaba');
    Route::get("/akademik/tampil_tahunakademik2", "Akademik@tampil_tahunakademik2")->name('aktampil_tahunakademik2');
    Route::post("/akademik/detail-camaba", "Akademik@detail_camaba")->name('detail_camaba');
    // Route::get("/akademik/select-nilai", "Akademik@select_nilai")->name('select_nilai');
    Route::get("/akademik/select-nilai", "Akademik@select_nilai")->name('akselect_nilai');
    Route::get("/akademik/select-nilai-rpl", "Akademik@select_nilai_rpl")->name('akselect_nilai_rpl');
    Route::post("/akademik/simpan-nilai_akhir", "Akademik@simpan_nilai_akhir")->name('simpan_nilai_akhir');
    Route::post("/akademik/simpan-nilai_akhir1", "Akademik@simpan_nilai_akhir1")->name('simpan_nilai_akhir1');
    Route::get("/akademik/tampilkabupaten", "Akademik@tampilkabupaten")->name('aktampilkabupaten');
    Route::post("/akademik/simpan-camaba", "Akademik@simpan_camaba")->name('simpan_camaba');
    Route::post("/akademik/cetak-daftarhadirkuliah1", "Akademik@cetakdaftarhadirkuliah1")->name('cetakdaftarhadirkuliah1');
    Route::post("/akademik/get-daftarhadirkuliah", "Akademik@getdaftarhadirkuliah_cetak")->name('getdaftarhadirkuliah_cetak');
    Route::post("/akademik/cetak-daftarhadirujian1", "Akademik@cetakdaftarhadirujian1")->name('cetakdaftarhadirujian1');
    Route::post("/akademik/get-daftarhadirujian", "Akademik@getdaftarhadirujian_cetak")->name('getdaftarhadirujian_cetak');
    Route::post("/akademik/cetak-kartuujian1", "Akademik@cetakkartuujian1")->name('cetakkartuujian1');
    Route::post("/akademik/get-kartuujian", "Akademik@getkartuujian_cetak")->name('getkartuujian_cetak');
    Route::get("/akademik/select-semester", "Akademik@select_semester")->name('select_semester');
    Route::get("/akademik/select-makulprasyarat", "Akademik@select_makulprasyarat")->name('select_makulprasyarat');
    Route::post("/akademik/edit-transkipnilai", "Akademik@edit_transkipnilai")->name('edit_transkipnilai');
    Route::get("/akademik/ubahstatus-registrasi", "Akademik@ubahstatus_registrasi")->name('ubahstatus_registrasi');
    Route::get("/akademik/edittampilkurikulum", "Akademik@edittampilkurikulum")->name('akedittampilkurikulum');
    Route::get("/akademik/edittampiljenisher", "Akademik@edittampiljenisher")->name('akedittampiljenisher');
    Route::post("/akademik/simpan-herregistrasi", "Akademik@simpan_herregistrasi")->name('simpan_herregistrasi');
    Route::get("/akademik/hapus-herregistrasi", "Akademik@hapus_herregistrasi")->name('hapus_herregistrasi');
    Route::post("/akademik/cetak-daftarhadirujianjamak", "Akademik@cetakdaftarhadirujianjamak")->name('cetakdaftarhadirujianjamak');
    // KRS Mahasiswa
    Route::get("/akademik/krsmahasiswa", "Akademik@krsmahasiswa")->name('akkrsmahasiswa');
    Route::post("/akademik/cetakkrsmahasiswa", "Akademik@cetakkrsmahasiswa")->name('cetakkrsmahasiswa');
    Route::post("/akademik/cetak-krsmahasiswa1", "Akademik@cetakkrsmahasiswa1")->name('cetakkrsmahasiswa1');
    Route::post("/akademik/get-krsmahasiswa", "Akademik@getkrsmahasiswa_cetak")->name('getkrsmahasiswa_cetak');
    Route::post("/akademik/cetak-kartuhasilstudi1", "Akademik@cetakkartuhasilstudi1")->name('cetakkartuhasilstudi1');
    Route::post("/akademik/get-kartuhasilstudi", "Akademik@getkartuhasilstudi_cetak")->name('getkartuhasilstudi_cetak');
    Route::get("/akademik/list-sksambil", "Akademik@list_sksambil_already")->name('list_sksambil_already');
    Route::get("/akademik/list-sksbayar", "Akademik@list_sksbayar_already")->name('list_sksbayar_already');
    // Cetak Transkip Nilai
    Route::post("/akademik/cetak-transkipnilai1", "Akademik@cetaktranskipnilai1")->name('cetaktranskipnilai1');
    Route::post("/akademik/cetaktranskipnilaikurikulum", "Akademik@cetaktranskipnilaikurikulum")->name('cetaktranskipnilaikurikulum');
    Route::post("/akademik/cetaktranskipictkurikulum", "Akademik@cetaktranskipictkurikulum")->name('cetaktranskipictkurikulum');
    Route::post("/akademik/get-transkipnilai", "Akademik@gettranskipnilai_cetak")->name('gettranskipnilai_cetak');
    Route::get("/akademik/tampilno_transkip", "Akademik@tampilno_transkip")->name('aktampilno_transkip');
    // Route::get("/akademik/select-tahun", "Akademik@select_tahun")->name('select_tahun');
    Route::post("/akademik/add-mhs-dosenwali", "Akademik@save_mhs_dosenwali")->name('akdsave_mhs_dosenwali');
    Route::get("/akademik/setting-dosenwali", "Akademik@dosenwali")->name('akddosenwali');
    Route::get("/akademik/daftar-mahasiswa", "Akademik@daftar_mahasiswa")->name('akddaftar_mahasiswa');
    Route::get("/akademik/list-mhs-already", "Akademik@list_mhs_already")->name('akdlist_mhs_already');
    Route::get("/akademik/hapus-mhs-dosenwali", "Akademik@hapus_mhs_dosen_wali")->name('akdhapus_mhs_dosen_wali');
    Route::get("/akademik/nonaktif-mhs-dosenwali", "Akademik@nonaktif_mhs_dosenwali")->name('akdnonaktif_mhs_dosenwali');
    Route::post("/akademik/edit-transkipakademik", "Akademik@edittranskipakademik")->name('edittranskipakademik');
    Route::get("/akademik/cek-nimakademik", "Akademik@ceknimakademik")->name('ceknimakademik');
    Route::post("/akademik/edit-mahasiswa", "Akademik@edit_mahasiswa")->name('edit_mahasiswa');
    Route::post("/akademik/edit-camaba", "Akademik@edit_camaba")->name('edit_camaba');
    Route::get("/akademik/edittampilagama", "Akademik@edittampilagama")->name('edittampilagama');
    Route::get("/akademik/edittampilkelas", "Akademik@edittampilkelas")->name('edittampilkelas');
    Route::get("/akademik/edittampilstatusnikah", "Akademik@edittampilstatusnikah")->name('edittampilstatusnikah');
    Route::get("/akademik/edittampiljalurpmb", "Akademik@edittampiljalurpmb")->name('edittampiljalurpmb');
    Route::get("/akademik/edittampilkewarganegaraan", "Akademik@edittampilkewarganegaraan")->name('edittampilkewarganegaraan');
    Route::get("/akademik/edittampiljenjangpendidikan", "Akademik@edittampiljenjangpendidikan")->name('edittampiljenjangpendidikan');
    Route::get("/akademik/edittampiljenispekerjaan", "Akademik@edittampiljenispekerjaan")->name('edittampiljenispekerjaan');
    Route::get("/akademik/edittampilpenghasilan", "Akademik@edittampilpenghasilan")->name('edittampilpenghasilan');
    Route::get("/akademik/modal-sks-diambil", "Akademik@modal_sks_ambil2")->name('dsnmodal_sks_ambil2');
    Route::get("/akademik/modal-ips-diambil", "Akademik@modal_ips_ambil")->name('dsnmodal_ips_ambil');
    Route::get("/akademik/edittampiljeniskelamin", "Akademik@edittampiljeniskelamin")->name('edittampiljeniskelamin');

    Route::get("/akademik/edittampilkegiatanakademik", "Akademik@edittampilkegiatanakademik")->name('akedittampilkegiatanakademik');
    Route::get("/akademik/tampil_kerjapraktek", "Akademik@tampil_kerjapraktek")->name('tampil_kerjapraktek');
    Route::get("/akademik/dosen_tampil_kerjapraktek", "Akademik@dosen_tampil_kerjapraktek")->name('dosen_tampil_kerjapraktek');
    Route::get("/akademik/tampil_skripsi", "Akademik@tampil_skripsi")->name('tampil_skripsi');
    Route::get("/akademik/tampil_aktivitasmahasiswa", "Akademik@tampil_aktivitasmahasiswa")->name('tampil_aktivitasmahasiswa');
    Route::get("/akademik/tampil_aturankuesioner", "Akademik@tampil_aturankuesioner")->name('tampil_aturankuesioner');
    Route::get("/akademik/tampil_aturaninputnilai", "Akademik@tampil_aturaninputnilai")->name('tampil_aturaninputnilai');
    Route::get("/akademik/tampil_mbkmmahasiswa", "Akademik@tampil_mbkmmahasiswa")->name('tampil_mbkmmahasiswa');
    Route::get("/akademik/dosen_tampil_skripsi", "Akademik@dosen_tampil_skripsi")->name('dosen_tampil_skripsi');
    Route::get("/akademik/dosen_tampil_aktivitasmahasiswa", "Akademik@dosen_tampil_aktivitasmahasiswa")->name('dosen_tampil_aktivitasmahasiswa');
    Route::get("/akademik/dosen_tampil_mbkmmahasiswa", "Akademik@dosen_tampil_mbkmmahasiswa")->name('dosen_tampil_mbkmmahasiswa');
    Route::get("/akademik/dosen_tampil_pengajuancutimahasiswa", "Akademik@dosen_tampil_pengajuancutimahasiswa")->name('dosen_tampil_pengajuancutimahasiswa');
    Route::get("/akademik/akademik_tampil_pengajuancutimahasiswa", "Akademik@akademik_tampil_pengajuancutimahasiswa")->name('akd_tampil_pengajuancutimahasiswa');
    Route::get("/akademik/tampil_daftaryudisium", "Akademik@tampil_daftaryudisium")->name('tampil_daftaryudisium');
    Route::get("/akademik/tampil-periodeyudisium", "Akademik@tampilperiodeyudisium")->name('tampilperiodeyudisium');
    Route::get("/akademik/select_mahasiswa_yudisium", "Akademik@select_mahasiswa_yudisium")->name('select_mahasiswa_yudisium');
    Route::post("/akademik/simpan-yudisiummhs", "Akademik@simpan_yudisiummhs")->name('simpan_yudisiummhs');
    Route::post("/akademik/edit-yudisiummhs", "Akademik@edit_yudisiummhs")->name('edit_yudisiummhs');
    Route::get("/akademik/hapus-yudisiummhs", "Akademik@hapus_yudisiummhs")->name('hapus_yudisiummhs');
    Route::get("/akademik/tampil_nomordokumen", "Akademik@tampil_nomordokumen")->name('tampil_nomordokumen');
    Route::post("/akademik/edit-skyudisiummhs", "Akademik@edit_skyudisiummhs")->name('edit_skyudisiummhs');
    Route::post("/akademik/edit-skijazahmhs", "Akademik@edit_skijazahmhs")->name('edit_skijazahmhs');
    Route::post("/akademik/edit-ijazahnasionalmhs", "Akademik@edit_ijazahnasionalmhs")->name('edit_ijazahnasionalmhs');
    Route::post("/akademik/edit-pengambilanijazahmhs", "Akademik@edit_pengambilanijazahmhs")->name('edit_pengambilanijazahmhs');
    Route::get("/akademik/hapus-skijazahmhs", "Akademik@hapus_skijazahmhs")->name('hapus_skijazahmhs');
    Route::post("/akademik/edit-sktranskripmhs", "Akademik@edit_sktranskripmhs")->name('edit_sktranskripmhs');
    Route::get("/akademik/hapus-sktranskripmhs", "Akademik@hapus_sktranskripmhs")->name('hapus_sktranskripmhs');
    Route::get("/akademik/select_penguji", "Akademik@select_penguji")->name('select_penguji');
    Route::post("/akademik/edit-pengujikerjapraktek", "Akademik@edit_pengujikerjapraktek")->name('edit_pengujikerjapraktek');
    Route::post("/akademik/edit-pengujiskripsi", "Akademik@edit_pengujiskripsi")->name('edit_pengujiskripsi');
    Route::post("/akademik/edit-skyudisium", "Akademik@edit_skyudisium")->name('edit_skyudisium');
    Route::post("/akademik/edit-sktranskrip", "Akademik@edit_sktranskrip")->name('edit_sktranskrip');
    Route::post("/akademik/edit-penomorandokumen", "Akademik@edit_penomoran_dokumen")->name('edit_penomoran_dokumen');
    Route::get("/akademik/tampil_pertanyaandosen", "Akademik@tampilpertanyaandosen")->name('tampilpertanyaandosen');
    Route::post("/akademik/simpan-pertanyaandosen", "Akademik@simpan_pertanyaandosen")->name('simpan_pertanyaandosen');
    Route::post("/akademik/edit-pertanyaandosen", "Akademik@edit_pertanyaandosen")->name('edit_pertanyaandosen');
    Route::get("/akademik/hapus-pertanyaandosen", "Akademik@hapus_pertanyaandosen")->name('hapus_pertanyaandosen');
    Route::get("/akademik/tampil_pertanyaanuniv", "Akademik@tampilpertanyaanuniv")->name('tampilpertanyaanuniv');
    Route::post("/akademik/simpan-pertanyaanuniv", "Akademik@simpan_pertanyaanuniv")->name('simpan_pertanyaanuniv');
    Route::post("/akademik/edit-pertanyaanuniv", "Akademik@edit_pertanyaanuniv")->name('edit_pertanyaanuniv');
    Route::get("/akademik/hapus-pertanyaanuniv", "Akademik@hapus_pertanyaanuniv")->name('hapus_pertanyaanuniv');
    Route::get("/akademik/datakuesionerdosen", "Akademik@datakuesionerdosen")->name('akdatakuesionerdosen');
    Route::get("/akademik/tampiltahunpenawaran", "Akademik@tampiltahunpenawaran")->name('aktampiltahunpenawaran');
    Route::get("/akademik/datakuesioneruniv", "Akademik@datakuesioneruniv")->name('akdatakuesioneruniv');
    Route::get("/akademik/tampiltahunmhs", "Akademik@tampiltahunmhs")->name('aktampiltahunmhs');
    Route::get("/akademik/list-kuesioner-univ", "Akademik@list_kuesioner_univ")->name('dsnlist_kuesioner_univ');
    //Data Nilai Matakuliah Mahasiswa
    Route::get("/akademik/nilai-matakuliah-mahasiswa", "Akademik@data_nilai_matkul_mahasiswa")->name('data_nilai_matkul_mahasiswa');
    Route::get("/akademik/list-nilai", "Akademik@list_nilai")->name('dsnlist_nilai');
    Route::get("/akademik/info-kelas-nilai", "Akademik@info_kelas_nilai")->name('info_kelas_nilai');
    Route::post("/akademik/generate-nilai-e", "Akademik@generate_nilai_e")->name('admgenerate_nilai_e');
    Route::post("/akademik/generate-nilai-e-prodi", "Akademik@generateNilaiEPerProdi");
    Route::post("/akademik/generate-non-aktif-kuesioner", "Akademik@generateNonaktifkuesioner");
    Route::post("/akademik/generate-aktif-kuesioner", "Akademik@generateaktifkuesioner");
    Route::post("/akademik/generate-non-aktif", "Akademik@generatenonaktif");
    Route::post("/akademik/generate-aktif-kuesioner-univ", "Akademik@generateaktifkuesioneruniv");
    Route::post("/akademik/generate-non-aktif-kuesioner-univ", "Akademik@generateNonaktifkuesioneruniv");

    //menu rpl
    Route::get("/akademik/select_all_camaba", "Akademik@select_all_camaba")->name("select_all_camaba");
    Route::get("/akademik/select_all_mhs", "Akademik@select_all_mhs")->name("select_all_mhs");
    Route::post("/akademik/update-respon-ijazah", "Akademik@updateResponIjazah");
    Route::post("/akademik/insert_rpl_camaba", "Akademik@insert_rpl_camaba")->name('insert_rpl_camaba');
    Route::post("/akademik/insert_rpl_mahasiswa", "Akademik@insert_rpl_mahasiswa")->name('insert_rpl_mahasiswa');
    Route::post("/akademik/insert_rps_matakuliah", "Akademik@insert_rps_matakuliah")->name('insert_rps_matakuliah');
    Route::post("/akademik/edit-rpl-camaba", "Akademik@edit_konversi_rpl")->name('edit_konversi_rpl');
    Route::post("/akademik/edit-rpl-mahasiswa", "Akademik@edit_konversi_rpl_mhs")->name('edit_konversi_rpl_mhs');
    Route::post("/akademik/edit-rps-matkul", "Akademik@edit_rps_matkul")->name('edit_rps_matkul');
    Route::post("/akademik/upload-ttd-kaprodi-akademik", "Akademik@upload_ttd_kaprodi_akademik")->name('upload_ttd_kaprodi_akademik');
});
