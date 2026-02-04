<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB; //untuk raw DB
use Illuminate\Support\Facades\Session; //untuk raw DB
use Illuminate\Support\Facades\Validator;
use App\Models\Makademik;
use App\Exports\TemplateUTSExport;
use App\Exports\TemplateUASExport;
use App\Exports\TemplateTugasExport;
use App\Exports\ExportBeritaAcara;
use App\Exports\DHMDExport;
use App\Exports\TemplatePresensiExport;
use App\Imports\NilaiUTSImport;
use App\Imports\NilaiUASImport;
use App\Imports\NilaiTugasImport;
use App\Imports\PresensiImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;

class Akademik extends Controller
{


    public function __construct()
    {
        $this->akademik = new Makademik();
    }
    public function presensi_permakul(Request $request)
    {
        $presensi_permakul = $this->akademik->presensi_permakul($request);
        return $presensi_permakul;
    }
    public function daftarmhs_pa(Request $request)
    {
        $daftarmhs_pa = $this->akademik->daftarmhs_pa($request);
        return $daftarmhs_pa;
    }
    public function cek_transkrip_krs(Request $request)
    {
        $cek_transkrip_krs = $this->akademik->cek_transkrip_krs($request);
        return $cek_transkrip_krs;
    }
    public function auto_pertemuan(Request $request)
    {
        $auto_pertemuan = $this->akademik->auto_pertemuan($request);
        return $auto_pertemuan;
    }
    public function auto_pertemuan_presensi(Request $request)
    {
        $auto_pertemuan_presensi = $this->akademik->auto_pertemuan_presensi($request);
        return $auto_pertemuan_presensi;
    }
    public function edit_passworddosen(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_pegdosen' => 'required',
            'epasswordbaru' => 'required',
            'eulangipassword'  => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->akademik->edit_passworddosen($request);

            return response()->json(['success' => 'Password berhasil diubah !']);
        }
    }
    public function edit_password_dosen(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_peg' => 'required',
            'epasswordbaru' => 'required',
            're_epasswordbaru'  => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->akademik->edit_password_dosen($request);

            return response()->json(['success' => 'Password berhasil diubah !']);
        }
    }
    public function edit_password_dekanadmin(Request $request)
    {
        $this->akademik->edit_password_dekanadmin($request);
        return response()->json(['success' => 'Password berhasil diubah !']);
    }

    public function data_makul_ba(Request $request)
    {
        $data_makul_ba = $this->akademik->data_makul_ba($request);
        return $data_makul_ba;
    }

    public function data_makul_ba_ujian(Request $request)
    {
        $data_makul_ba_ujian = $this->akademik->data_makul_ba_ujian($request);
        return $data_makul_ba_ujian;
    }
    public function data_makul_ba_ujian_akd(Request $request)
    {
        $data_makul_ba_ujian_akd = $this->akademik->data_makul_ba_ujian_akd($request);
        return $data_makul_ba_ujian_akd;
    }

    public function rekap_ba(Request $request)
    {
        $rekap_ba = $this->akademik->rekap_ba($request);
        return $rekap_ba;
    }

    public function simpan_ba(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'id_kelas' => 'required',
            'tgl' => 'required',
            'pertemuan'  => 'required',
            'materi_makul'  => 'required',
            // 'peserta_hadir' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            return $this->akademik->simpan_ba($request);
        }
    }

    public function hapus_ba(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_ba($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function hapus_peserta(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_detail_krs' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_peserta($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function list_ba(Request $request)
    {
        $list_ba = $this->akademik->list_ba($request);
        return $list_ba;
    }
    public function ubah_ba(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid' => 'required',
            'etgl' => 'required',
            'epertemuan'  => 'required',
            'emateri_makul'  => 'required',
            'epeserta_hadir'  => 'required',
            'ejam_mulai'  => 'required',
            'ejam_selesai'  => 'required',
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->akademik->ubah_ba($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function simpan_ba_ujian(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'id_kelas'  =>  'required',
            'tgl_ujian'  =>  'required',
            'jenis_ujian'  =>  'required',
            'jam_mulai'  =>  'required',
            'jam_selesai'  =>  'required',
            'jml_mhs'  =>  'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            return $this->akademik->simpan_ba_ujian($request);
        }
    }
    public function edit_camaba(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_camaba' => 'required',
            'no_pendaftaran11' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_camaba = $this->akademik->edit_camaba($request);

            return response()->json(['success' => 'Data Mahasiswa Baru berhasil diubah !']);
        }
    }
    public function ubah_ba_ujian(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid' => 'required',
            'tgl_ujian'  =>  'required',
            'jenis_ujian'  =>  'required',
            'jam_mulai'  =>  'required',
            'jam_selesai'  =>  'required',
            'jml_mhs'  =>  'required',
            'nim_tidak_hadir' =>  'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->akademik->ubah_ba_ujian($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function hapus_ba_ujian(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_ba_ujian($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function list_ba_ujian(Request $request)
    {
        $list_ba_ujian = $this->akademik->list_ba_ujian($request);
        return $list_ba_ujian;
    }

    public function data_lihat_absen_ujian(Request $request)
    {
        $data_lihat_absen_ujian = $this->akademik->data_lihat_absen_ujian($request);
        return $data_lihat_absen_ujian;
    }
    public function list_mhs_help_ba_ujian(Request $request)
    {
        $list_mhs_help_ba_ujian = $this->akademik->list_mhs_help_ba_ujian($request);
        return $list_mhs_help_ba_ujian;
    }

    public function select_nim_tidak_hadir(Request $request)
    {
        $select_nim_tidak_hadir = $this->akademik->select_nim_tidak_hadir($request);
        return $select_nim_tidak_hadir;
    }
    public function modal_sks_ambil(Request $request)
    {
        $modal_sks_ambil = $this->akademik->modal_sks_ambil($request);
        return $modal_sks_ambil;
    }


    public function cetakkrs(Request $request)
    {
        $cetakkrs = $this->akademik->cetakkrs($request);
        return $cetakkrs;
    }

    public function cetakkhs(Request $request)
    {
        $cetakkhs = $this->akademik->cetakkhs($request);
        return $cetakkhs;
    }

    public function getmhs_cetak(Request $request)
    {
        $getmhs_cetak = $this->akademik->getmhs_cetak($request);
        return $getmhs_cetak;
    }

    public function getkelasmk_cetak(Request $request)
    {
        $getkelasmk_cetak = $this->akademik->getkelasmk_cetak($request);
        return $getkelasmk_cetak;
    }
    public function getkelasdanbaujian_cetak(Request $request)
    {
        $getkelasdanbaujian_cetak = $this->akademik->getkelasdanbaujian_cetak($request);
        return $getkelasdanbaujian_cetak;
    }

    public function riwayat_mengajar(Request $request)
    {

        $riwayat_mengajar = $this->akademik->riwayat_mengajar($request);
        return $riwayat_mengajar;
    }

    public function presensi_mhs(Request $request)
    {

        $list_mhs_presensi = $this->akademik->list_mhs_presensi($request);
        return $list_mhs_presensi;
    }

    public function list_mhs_inputnilai(Request $request)
    {

        $list_mhs_inputnilai = $this->akademik->list_mhs_inputnilai($request);
        return $list_mhs_inputnilai;
    }


    public function select_predikat_nilai_huruf(Request $request)
    {
        $select_predikat_nilai_huruf = $this->akademik->select_predikat_nilai_huruf($request);
        return $select_predikat_nilai_huruf;
    }

    public function simpan_nilai_uts(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_detail_krs' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {

            DB::beginTransaction();

            try {

                $this->akademik->simpan_nilai_uts($request);

                DB::commit();
                return response()->json(['success' => 'Data berhasil disubmit !']);
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json(['error' => $e->getMessage()]);
            }
        }
    }

    public function simpan_nilai_tugas(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'id_detail_krs' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            DB::beginTransaction();
            try {
                $this->akademik->simpan_nilai_tugas($request);
                DB::commit();
                return response()->json(['success' => 'Data berhasil disubmit !']);
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json(['error' => $e->getMessage()]);
            }
        }
    }
    public function simpan_nilai_uas(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_detail_krs' => 'required',
            // nilai_akhir_huruf optional (fallback), numeric UAS will compute automatically
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {

            // DB::beginTransaction();
            try {
                $result = $this->akademik->simpan_nilai_uas($request);
                if ($result instanceof \Illuminate\Http\JsonResponse) {
                    return $result;
                }
                // DB::commit();
            } catch (\Exception $e) {
                // DB::rollback();
                return response()->json(['error' => $e->getMessage()]);
            }
            return response()->json(['success' => 'Data nilai berhasil disimpan !']);
        }
    }

    public function komposisi_nilai(Request $request)
    {
        return $this->akademik->komposisi_nilai($request);
    }

    public function simpan_komposisi_nilai(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'id_kelas' => 'required',
            'bobot_kehadiran' => 'required|numeric',
            'bobot_tugas' => 'required|numeric',
            'bobot_uts' => 'required|numeric',
            'bobot_uas' => 'required|numeric'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        }

        $total = (float) $request->bobot_kehadiran + (float) $request->bobot_tugas + (float) $request->bobot_uts + (float) $request->bobot_uas;
        if (round($total, 2) !== 100.0) {
            return response()->json(['error' => 'Total komposisi harus 100%.']);
        }

        $request->merge(['name_created' => session('nama')]);
        $this->akademik->simpan_komposisi_nilai($request);
        return response()->json(['success' => 'Komposisi nilai berhasil disimpan.']);
    }


    public function export_berita_acara(Request $request)
    {
        $id = $request->id_kelas;
        $mk = $request->mk;
        $dosen = $request->dosen;
        return (new DHMDExport($id))->download('Berita_Acara_' . $dosen . '_' . $mk . '.xlsx');
    }
    public function templatenilai_uts_export(Request $request)
    {
        $id = $request->id_kelas;
        return (new TemplateUTSExport($id))->download('Template_Input_Nilai_UTS.xlsx');
    }
    public function templatenilai_uas_export(Request $request)
    {
        $id = $request->id_kelas;
        return (new TemplateUASExport($id))->download('Template_Input_Nilai_UAS.xlsx');
    }

    public function templatenilai_tugas_export(Request $request)
    {
        $id = $request->id_kelas;
        return (new TemplateTugasExport($id))->download('Template_Input_Nilai_Tugas.xlsx');
    }

    public function templatepresensiexport(Request $request)
    {
        $id = $request->id_kelas;
        return (new TemplatePresensiExport($id))->download('Template_Import_Presensi.xlsx');
    }
    public function download_bantuan(Request $request)
    {
        $file = "public/panduan/Release_Panduan_Module_Dosen_v1.pdf";
        $name = "Release_Panduan_Module_Dosen_v1.pdf";
        return Storage::download($file, $name);

        $file_path = storage_path('public/panduan/Release_Panduan_Module_Dosen_v1.pdf');
        $headers = array('Content-Type' => 'application/pdf');
        return Response::download($file_path, 'file.pdf', $headers);
    }

    public function download_bantuan_mhs(Request $request)
    {
        $file = "public/panduan/Release_Panduan_Module_Mahasiswa_v1.pdf";
        $name = "Release_Panduan_Module_Mahasiswa_v1.pdf";
        return Storage::download($file, $name);

        $file_path = storage_path('public/panduan/Release_Panduan_Module_Mahasiswa_v1.pdf');
        $headers = array('Content-Type' => 'application/pdf');
        return Response::download($file_path, 'file.pdf', $headers);
    }

    public function import_nilai_uts(Request $request)
    {

        $this->validate($request, [
            'fileimport' => 'required|mimes:xls,xlsx'
        ]);


        if ($request->hasFile('fileimport')) {
            $file = $request->file('fileimport');
            Excel::import(new NilaiUTSImport(), $file);
            return response()->json(['success' => 'Data berhasil di simpan !']);
        }
        return response()->json(['error' => 'Please choose file before']);
        // return redirect()->back()->with(['errors' => 'Please choose file before']);
    }

    public function import_nilai_uas(Request $request)
    {

        $this->validate($request, [
            'fileimport' => 'required|mimes:xls,xlsx'
        ]);


        if ($request->hasFile('fileimport')) {
            $file = $request->file('fileimport');
            Excel::import(new NilaiUASImport(), $file);
            return response()->json(['success' => 'Data berhasil di simpan !']);
        }
        return response()->json(['error' => 'Please choose file before']);
    }

    public function import_nilai_tugas(Request $request)
    {

        $this->validate($request, [
            'fileimport' => 'required|mimes:xls,xlsx'
        ]);


        if ($request->hasFile('fileimport')) {
            $file = $request->file('fileimport');
            Excel::import(new NilaiTugasImport(), $file);
            return response()->json(['success' => 'Data berhasil di simpan !']);
        }
        return response()->json(['error' => 'Please choose file before']);
    }

    public function import_presensi(Request $request)
    {

        $this->validate($request, [
            'fileimport_presensi' => 'required|mimes:xls,xlsx',
            'kelas_id' => 'required',
            'tgl' => 'required'
        ]);
        $kelas_id = $request->kelas_id;
        $tgl = $request->tgl;
        $pertemuan = $request->pertemuan_presensi;
        // var_dump($pertemuan);
        if ($request->hasFile('fileimport_presensi')) {
            $file = $request->file('fileimport_presensi');
            Excel::import(new PresensiImport($kelas_id, $tgl, $pertemuan), $file);
            return response()->json(['success' => 'Data berhasil di import !']);
        }
        return response()->json(['error' => 'Please choose file before']);
        // return redirect()->back()->with(['errors' => 'Please choose file before']);
    }

    public function simpan_presensi_mhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_kls_presensi' => 'required',
            'nim' => 'required',
            'status' => 'required',
            'berita_acara' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            return $this->akademik->simpan_presensi_mhs($request);
        }
    }
    public function edit_presensi_mhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_presensi' => 'required',
            'nim' => 'required',
            'status' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            return $this->akademik->edit_presensi_mhs($request);
        }
    }

    public function hapus_presensi(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_presensi($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function data_hitung_presensi(Request $request)
    {
        $data_hitung_presensi = $this->akademik->data_hitung_presensi($request);
        return $data_hitung_presensi;
    }

    public function data_lihat_mhs_presensi(Request $request)
    {

        $data_lihat_mhs_presensi = $this->akademik->data_lihat_mhs_presensi($request);
        return $data_lihat_mhs_presensi;
    }
    public function select_mhs_peserta(Request $request)
    {

        $select_mhs_peserta = $this->akademik->select_mhs_peserta($request);
        return $select_mhs_peserta;
    }

    public function home_kalenderakademik(Request $request)
    {
        $home_kalenderakademik = $this->akademik->home_kalenderakademik($request);
        return $home_kalenderakademik;
    }
    public function home_kalenderakademikbase(Request $request)
    {
        $home_kalenderakademik = $this->akademik->home_kalenderakademikbase($request);
        return $home_kalenderakademik;
    }

    public function change_session_tahunakademik(Request $request)
    {

        $home_kalenderakademik = DB::select("SELECT * FROM
        (
        SELECT akd_mreg.*, IF(semester='1', CONCAT_WS(' ', tahun_akademik, 'Ganjil'), CONCAT_WS(' ', tahun_akademik, 'Genap')) AS tahun_ajaran
        FROM akd_mreg ORDER BY tahun DESC
        ) ta where id_mreg = '" . $request->tahunakademik . "'");

        // $tahun = $home_kalenderakademik[0]->tahun;
        // $semester = $home_kalenderakademik[0]->semester;
        // $nama_tahunakademik = $home_kalenderakademik[0]->tahun_ajaran;

        // $change_session_tahunakademik = DB::select("SELECT nama_kegiatan,tahun, semester, DATE_FORMAT(tanggal_mulai,'%d-%m-%Y') AS tanggal_mulai, DATE_FORMAT(tanggal_akhir,'%d-%m-%Y') AS tanggal_akhir, background from akd_kalender_akademik where tahun='$tahun' and semester = '$semester'");

        // if (Session::has('session_tahun') or Session::has('session_semester') or Session::has('session_nama_tahunakademik')) {
        //     Session::forget('session_tahun');
        //     Session::forget('session_semester');
        //     Session::forget('session_nama_tahunakademik');
        // };
        // //buat session
        // Session::put('session_tahun', $change_session_tahunakademik[0]->tahun);
        // Session::put('session_semester', $change_session_tahunakademik[0]->semester);
        // Session::put('session_nama_tahunakademik', $nama_tahunakademik);
        // //ambil session
        // Session::get('session_tahun');
        // Session::get('session_semester');
        // Session::get('session_nama_tahunakademik');

        return response()->json(['success' => 'Session berhasil diubah !', 'smtta' => $home_kalenderakademik]);
    }

    public function tahunajaran()
    {
        $datatahunajaran = $this->akademik->tahunajaran();
        return $datatahunajaran;
    }

    public function simpan_tahunajaran(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'tahun' => 'required',
            'semester' => 'required',
            'tahun_akademik' => 'required',
            'trash' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpantahunajaran = $this->akademik->simpan_tahunajaran($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    public function edit_tahunajaran(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_mreg' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edittahunajaran = $this->akademik->edit_tahunajaran($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function hapus_tahunajaran(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_mreg' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_tahunajaran($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function ubahstatus_tahunajaran(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_mreg' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edittahunajaran = $this->akademik->ubahstatus_tahunajaran($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    // Input Nilai Mahasiswa

    public function nilaimahasiswa(Request $request)
    {
        $datanilaimahasiswa = $this->akademik->nilaimahasiswa($request);
        return $datanilaimahasiswa;
    }

    public function tampil_tahunajaran()
    {
        $tahunajaran = $this->akademik->tampiltahunangkatan();
        return $tahunajaran;
    }
    public function tampil_tahunajaran_all()
    {
        $tahunajaran = $this->akademik->tampiltahunangkatan_all();
        return $tahunajaran;
    }
    public function tampil_tahunajaranmaba()
    {
        $tahunajaran = $this->akademik->tampiltahunangkatanmaba();
        return $tahunajaran;
    }

    public function tampiltahunakademik()
    {
        $tahunakademik = $this->akademik->tampiltahunakademik();
        return $tahunakademik;
    }
    public function simpan_nilaimahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'makul' => 'required',
            'makul_prasyarat' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpannilaimahasiswa = $this->akademik->simpan_nilaimahasiswa($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    // Fakultas Di Mata Kuliah
    public function dropdown_prodifakultas()
    {
        $dropdown_prodifakultas = $this->akademik->dropdown_prodifakultas();
        return $dropdown_prodifakultas;
    }
    // makul prasyarat
    public function dropdown_prodi()
    {
        $dropdown_prodi = $this->akademik->dropdown_prodi();
        return $dropdown_prodi;
    }

    public function data_makulprasyarat()
    {
        $makulprasyarat = $this->akademik->data_makulprasyarat();
        return $makulprasyarat;
    }

    public function simpan_makulprasyarat(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'makul' => 'required',
            'makul_prasyarat' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_makulprasyarat = $this->akademik->simpan_makulprasyarat($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    public function edit_makulprasyarat(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_prasyarat' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edittahunajaran = $this->akademik->edit_makulprasyarat($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function hapus_makulprasyarat(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_makulprasyarat($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function data_makulkonversi(Request $request)
    {
        $makulkonversi = $this->akademik->data_makulkonversi($request);
        return $makulkonversi;
    }

    public function simpan_makulkonversi(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'makul' => 'required',
            'makul_konversi' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_makulkonversi = $this->akademik->simpan_makulkonversi($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    public function edit_makulkonversi(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_konversi' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edittahunajaran = $this->akademik->edit_makulkonversi($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function hapus_makulkonversi(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_makulkonversi($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function select_makul(Request $request)
    {
        $select2_makul = $this->akademik->select_makul($request);
        return $select2_makul;
    }

    public function select_tahunakademik(Request $request)
    {
        $select2_tahunakademik = $this->akademik->select_tahunakademik($request);
        return $select2_tahunakademik;
    }

    public function data_makulpenawaran(Request $request)
    {
        $makulpenawaran = $this->akademik->data_makulpenawaran($request);
        return $makulpenawaran;
    }
    public function data_makulpenawaranpresensi(Request $request)
    {
        $makulpenawaran = $this->akademik->data_makulpenawaranpresensi($request);
        return $makulpenawaran;
    }

    public function update_peserta_krs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_tawar_mhs' => 'required',
            'tahun_mhs' => 'required',
            'semester_mhs' => 'required',
            'kode_prodi2' => 'required',
            'eselectmhs' => 'required',
            'id_kelas_mhs'  =>  'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $update_peserta_krs = $this->akademik->update_peserta_krs($request);

            return $update_peserta_krs;
        }
    }
    public function simpan_makulpenawaran(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'makul' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        }

        // Panggil model untuk simpan data
        $result = $this->akademik->simpan_makulpenawaran($request);

        if ($result['status'] === 'error') {
            return response()->json(['error' => $result['message']]);
        }

        return response()->json(['success' => $result['message']]);
    }


    public function edit_konversi_rpl(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'field_mata_kuliah' => 'required',
            'enilai' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editkonversi_rpl = $this->akademik->edit_konversi_rpl($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function list_rpl_mahasiswa(Request $request)
    {
        $listrplmahasiswa = $this->akademik->listrplmahasiswa($request);
        return $listrplmahasiswa;
    }
    public function list_rps_matakuliah(Request $request)
    {
        $listrpsmatakuliah = $this->akademik->listrpsmatakuliah($request);
        return $listrpsmatakuliah;
    }
    public function list_peserta_kuliah(Request $request)
    {
        $listpesertakuliah = $this->akademik->listpesertakuliah($request);
        return $listpesertakuliah;
    }
    public function set_host_penawaran(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'id_tawar' => 'required',
            'kode_prodi_host' => 'required',
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        }

        $update = $this->akademik->set_host_penawaran($request);
        if ($update) {
            return response()->json(['success' => 'Host perkuliahan berhasil disimpan.']);
        }

        return response()->json(['error' => 'Gagal menyimpan host perkuliahan.']);
    }
    public function edit_konversi_rpl_mhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'field_mata_kuliah' => 'required',
            'enilai' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editkonversi_rpl = $this->akademik->edit_konversi_rpl_mhs($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function edit_rps_matkul(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'epertemuan' => 'required',
            'edeskripsi' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editkonversi_rps = $this->akademik->edit_rps_matkul($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function edit_makulpenawaran(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_tawar' => 'required',
            'id_kelas' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editmakulpenawaran = $this->akademik->edit_makulpenawaran($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function edit_makulpenawaran_dkn(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_tawar' => 'required',
            'id_kelas' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->akademik->edit_makulpenawaran_dkn($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function hapus_makulpenawaran(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_makulpenawaran($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function hapus_rpl_camaba(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_rpl_camaba($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function hapus_rpl_mhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_rpl_mhs($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }


    public function data_inputnilaikhs(Request $request)
    {
        $inputnilaikhs = $this->akademik->data_inputnilaikhs($request);
        return $inputnilaikhs;
    }

    public function tampil_aturankuesioner()
    {
        $aturankuesioner = $this->akademik->aturankuesioner();
        return $aturankuesioner;
    }
    public function tampil_aturaninputnilai()
    {
        $aturaninputnilai = $this->akademik->aturaninputnilai();
        return $aturaninputnilai;
    }
    // Kegiatan Akademik
    public function kegiatanakademik()
    {
        $kegiatanakademik = DB::select("SELECT * FROM akd_kegiatan where trash='0' order by kode_kegiatan asc");
        return $kegiatanakademik;
    }


    public function simpan_kegiatanakademik(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'jenis_kuesioner' => 'required',
            'status' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpankegiatanakademik = $this->akademik->simpan_kegiatanakademik($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }
    public function simpan_aturankuesioner(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'jenis_kuesioner' => 'required',
            'status' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpanaturankuesioner = $this->akademik->simpan_aturankuesioner($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }
    public function edit_aturankuesioner(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editaturankuesioner = $this->akademik->edit_aturankuesioner($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function hapus_aturankuesioner(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_aturankuesioner($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function simpan_aturaninputnilai(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'aturan' => 'required',
            'status' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpanaturaninputnilai = $this->akademik->simpan_aturaninputnilai($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }
    public function edit_aturaninputnilai(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editaturaninputnilai = $this->akademik->edit_aturaninputnilai($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function hapus_aturaninputnilai(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_aturaninputnilai($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function edit_kegiatanakademik(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'kode_kegiatan' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editkegiatanakademik = $this->akademik->edit_kegiatanakademik($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function hapus_kegiatanakademik(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'kode_kegiatan' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_kegiatanakademik($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function ubahstatus_kegiatanakademik(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'kode_kegiatan' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editkegiatanakademik = $this->akademik->ubahstatus_kegiatanakademik($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    // Fakultas
    public function fakultas()
    {
        $fakultas = DB::select("SELECT * FROM akd_fakultas a JOIN simpeg_pegawai b ON a.pimpinan=b.id where trash='0' order by id_fak asc");
        return $fakultas;
    }
    public function tampilpimpinan()
    {
        $tampilpimpinan = DB::select("SELECT * FROM simpeg_pegawai WHERE kode_jenis='1' order by nama asc");
        return $tampilpimpinan;
    }
    public function edittampilpimpinan()
    {
        $edittampilpimpinan = $this->akademik->edittampilpimpinan();
        return $edittampilpimpinan;
        // $edittampilpimpinan = DB::select("SELECT * FROM simpeg_pegawai WHERE kode_jenis='1' order by nama asc");
        // return $edittampilpimpinan;
    }
    public function edit_select_rps_matakuliah(Request $request)
    {
        $edit_select_rps_matakuliah = $this->akademik->edit_select_rps_matakuliah($request);
        return $edit_select_rps_matakuliah;
    }
    public function tampiljenjang()
    {
        $tampiljenjang = DB::select("SELECT * FROM akd_jenjang_pendidikan order by kode_jenjang_pendidikan asc");
        return $tampiljenjang;
    }
    public function simpan_fakultas(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'kode_fakultas' => 'required',
            'nama_fakultas' => 'required',
            'pimpinan' => 'required',
            'kode_jenjang_pendidikan' => 'required',
            'plt' => 'required',
            'trash' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_fakultas = $this->akademik->simpan_fakultas($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    public function edit_fakultas(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_fak' => 'required',
            'ekode_fakultas' => 'required',
            'enama_fakultas' => 'required',
            'editpimpinan' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editfakultas = $this->akademik->edit_fakultas($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function hapus_fakultas(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_fak' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_fakultas($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function ubahstatus_fakultas(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_fak' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $ubahstatusfakultas = $this->akademik->ubahstatus_fakultas($request);

            if ($ubahstatusfakultas) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    // Program Studi
    public function programstudi()
    {
        $programstudi = $this->akademik->programstudi();
        return $programstudi;
    }
    public function tampilfakultas()
    {
        $tampilfakultas = DB::select("SELECT * FROM akd_fakultas order by kode_fakultas asc");
        return $tampilfakultas;
    }
    public function tampilgroupuser()
    {
        $tampilgroupuser = DB::select("SELECT * FROM group_user order by nm_module asc");
        return $tampilgroupuser;
    }

    public function simpan_programstudi(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'kode_program_studi' => 'required',
            'kode_prodi_forlab' => 'required',
            'kode_fakultas' => 'required',
            'pimpinan_prodi' => 'required',
            'nama_program_studi' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_programstudi = $this->akademik->simpan_programstudi($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    public function edit_programstudi(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'ekode_program_studi' => 'required',
            'ekode_prodi_forlab' => 'required',
            'ekode_fakultas' => 'required',
            'epimpinan_prodi' => 'required',
            'enama_program_studi' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_programstudi = $this->akademik->edit_programstudi($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function hapus_programstudi(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'id_program_studi' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_programstudi($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function ubahstatus_programstudi(Request $request)
    {
        $ubahstatusprogramstudi = DB::table('akd_program_studi')
            ->where('id_program_studi', $request->id_program_studi)
            ->update([
                'trash'  =>  $request->send_value
            ]);
        return $ubahstatusprogramstudi;
    }
    // Kurikulum
    public function kurikulum()
    {
        $kurikulum = DB::select("SELECT * FROM akd_kurikulum a JOIN akd_program_studi b ON a.kode_prodi=b.kode_program_studi ORDER BY a.id_kurikulum ASC");
        return $kurikulum;
    }
    // public function tampilprogramstudi()
    // {
    //     $tampilprogramstudi = DB::select("SELECT * FROM akd_program_studi order by kode_program_studi asc");
    //     return $tampilprogramstudi;
    // }
    public function tampilprogramstudi()
    {
        $tampilprogramstudi = $this->akademik->tampilprogramstudi();
        return $tampilprogramstudi;
    }
    public function tampilprodi_perfak(Request $request)
    {
        $tampilprodi_perfak = $this->akademik->tampilprodi_perfak($request);
        return $tampilprodi_perfak;
    }
    public function select_kurikulum(Request $request)
    {
        $select2_kurikulum = $this->akademik->select_kurikulum($request);
        return $select2_kurikulum;
    }
    public function select_sifatmatakuliah()
    {
        $select2_sifatmatakuliah = $this->akademik->select_sifatmatakuliah();
        return $select2_sifatmatakuliah;
    }
    public function select_nilaimatakuliah()
    {
        $select2_nilaimatakuliah = $this->akademik->select_nilaimatakuliah();
        return $select2_nilaimatakuliah;
    }
    public function insert_rpl_camaba(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'no_pendaftaran' => 'required',
            'emakul' => 'required',
            'nilai' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpankurikulum = $this->akademik->insert_rpl($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }
    public function insert_rpl_mahasiswa(Request $request)
    {
        // ✅ Validasi form awal
        $validation = Validator::make($request->all(), [
            'nim' => 'required',
            'emakul' => 'required',
            'nilai' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        }

        // ✅ Ambil no_pendaftaran berdasarkan nim
        $mahasiswa = DB::table('akd_mahasiswa')
            ->select('no_pendaftaran')
            ->where('nim', $request->nim)
            ->first();

        if (!$mahasiswa) {
            return response()->json(['error' => 'Data mahasiswa tidak ditemukan']);
        }

        $noPendaftaran = $mahasiswa->no_pendaftaran;

        // ===============================
        // 1. CEK DATA DI akd_rpl_mahasiswa
        // ===============================
        $cekRPLKonv = false;
        if ($request->kode_matakuliah !== '-') {   // ⛔ pengecualian jika "-"
            $cekRPLKonv = DB::table('akd_rpl_mahasiswa')
                ->where('no_pendaftaran', $noPendaftaran)
                ->where('id_matakuliah_konv', $request->kode_matakuliah)
                ->exists();
        }

        $cekRPLDiakui = DB::table('akd_rpl_mahasiswa')
            ->where('no_pendaftaran', $noPendaftaran)
            ->where('id_matakuliah', $request->emakul)
            ->exists();

        if ($cekRPLKonv && $cekRPLDiakui) {
            return response()->json(['error' => 'Kode Matakuliah Asal & Diakui sudah ada']);
        } elseif ($cekRPLKonv) {
            return response()->json(['error' => 'Kode Matakuliah Asal sudah ada']);
        } elseif ($cekRPLDiakui) {
            return response()->json(['error' => 'Kode Matakuliah Diakui sudah ada']);
        }

        // ===========================
        // 2. CEK DATA DI akd_transkrip
        // ===========================
        $cekTranskrip = DB::table('akd_transkrip')
            ->where('nim', $request->nim)
            ->where('id_matakuliah', $request->emakul)
            ->exists();

        if ($cekTranskrip) {
            return response()->json(['error' => 'Kode Matakuliah Di Transkrip sudah ada']);
        }

        // ===========================
        // 3. Jika semua lolos cek — INSERT di Model
        // ===========================
        $simpan = $this->akademik->insert_rpl_mahasiswa($request);

        // ✅ Kembalikan notifikasi sukses dari Controller
        return response()->json(['success' => 'Data berhasil ditambahkan!']);
    }
    public function insert_rps_matakuliah(Request $request)
    {
        // ✅ Validasi form awal
        $validation = Validator::make($request->all(), [
            'id_matakuliah' => 'required',
            'pertemuan' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        }
        // ===========================
        // 3. Jika semua lolos cek — INSERT di Model
        // ===========================
        $simpan = $this->akademik->insert_rps_matakuliah($request);

        // ✅ Kembalikan notifikasi sukses dari Controller
        return response()->json(['success' => 'Data berhasil ditambahkan!']);
    }

    public function simpan_kurikulum(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'tahun_kurikulum' => 'required',
            'kode_prodi' => 'required',
            'date' => 'required',
            'trash' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpankurikulum = $this->akademik->simpan_kurikulum($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    public function edit_kurikulum(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_kurikulum' => 'required',
            'etahun_kurikulum' => 'required',
            'ekode_prodi' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_kurikulum = $this->akademik->edit_kurikulum($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function hapus_kurikulum(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_kurikulum' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_kurikulum($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function ubahstatus_kurikulum(Request $request)
    {
        $ubahstatuskurikulum = DB::table('akd_kurikulum')
            ->where('id_kurikulum', $request->id_kurikulum)
            ->update([
                'trash'  =>  $request->send_value
            ]);
        return $ubahstatuskurikulum;
    }
    // Kalender Akademik
    public function kalenderakademik()
    {
        $kalenderakademik = $this->akademik->kalenderakademik();
        return $kalenderakademik;
        // $kurikulum = DB::select("SELECT * FROM akd_kalender_akademik a JOIN akd_kegiatan b ON a.kode_kegiatan_akademik=b.kode_kegiatan ORDER BY tahun desc,semester desc");
        // return $kurikulum;
    }
    public function tampilkegiatan()
    {
        $tampilkegiatan = DB::select("SELECT * FROM akd_kegiatan order by kode_kegiatan asc");
        return $tampilkegiatan;
    }

    public function simpan_kalenderakademik(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'kode_kegiatan_akademik' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_kalenderakademik = $this->akademik->simpan_kalenderakademik($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    public function edit_kalenderakademik(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_kalender' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_kalenderakademik = $this->akademik->edit_kalenderakademik($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function hapus_kalenderakademik(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_kalenderakademik($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function ubahstatus_kalenderakademik(Request $request)
    {
        $ubahstatuskalenderakademik = DB::table('akd_kalender_akademik')
            ->where('id', $request->id_kalender)
            ->update([
                'trash'  =>  $request->send_value
            ]);
        return $ubahstatuskalenderakademik;
    }
    // Mata Kuliah
    public function matakuliah(Request $request)
    {
        $datamatakuliah = $this->akademik->matakuliah($request);
        return $datamatakuliah;
    }

    public function simpan_matakuliah(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'tahun_kurikulum' => 'required',
            'nama_matakuliah' => 'required',
            'nama_matakuliah_inggris' => 'required',
            'sks_matakuliah' => 'required',
            'smt_matakuliah' => 'required',
            'kode_sifat_matakuliah' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpanmatakuliah = $this->akademik->simpan_matakuliah($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    public function edit_matakuliah(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'ekurikulum' => 'required',
            'ekode_matakuliah' => 'required',
            'enama_matakuliah' => 'required',
            'enama_matakuliah_inggris' => 'required',
            'esks_matakuliah' => 'required',
            'esifatmatakuliah' => 'required',
            'esemester' => 'required',
            'ekode_fakultas' => 'required',
            'ekurikulum' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_matakuliah = $this->akademik->edit_matakuliah($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function hapus_matakuliah(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_matakuliah' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_matakuliah($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    // Dosen
    public function dosen()
    {
        $data_dosen = $this->akademik->dosen();
        return $data_dosen;
    }
    // Dosen
    public function beban_sks_dosen(Request $request)
    {
        $data_dosen = $this->akademik->beban_sks_dosen($request);
        return $data_dosen;
    }
    public function select_dosen(Request $request)
    {
        $select2_dosen = $this->akademik->select_dosen($request);
        return $select2_dosen;
    }

    // Mahasiswa
    public function mahasiswa(Request $request)
    {
        $datamahasiswa = $this->akademik->mahasiswa($request);
        return $datamahasiswa;
    }
    public function edit_mahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_mhs11' => 'required',
            'no_pendaftaran11' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_mahasiswa = $this->akademik->edit_mahasiswa($request);

            return response()->json(['success' => 'Data Mahasiswa berhasil diubah !']);
        }
    }
    // Password Mahasiswa
    public function passwordmahasiswa(Request $request)
    {
        $datapasswordmahasiswa = $this->akademik->passwordmahasiswa($request);
        return $datapasswordmahasiswa;
    }

    public function edit_passwordmahasiswamhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_mhs' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_passwordmahasiswamhs = $this->akademik->edit_passwordmahasiswamhs($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function edit_passwordmahasiswaortu(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_mhs1' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_passwordmahasiswaortu = $this->akademik->edit_passwordmahasiswaortu($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    // Registrasi
    public function registrasi(Request $request)
    {
        $dataregistrasi = $this->akademik->registrasi($request);
        return $dataregistrasi;
    }

    public function edit_registrasi(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eno_pendaftaran' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_registrasi = $this->akademik->edit_registrasi($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    // Her Registrasi
    public function herregistrasi(Request $request)
    {
        $dataherregistrasi = $this->akademik->herregistrasi($request);
        return $dataherregistrasi;
    }
    // Her Registrasi
    public function validasiherregistrasi(Request $request)
    {
        $datavalidasiherregistrasi = $this->akademik->validasiherregistrasi($request);
        return $datavalidasiherregistrasi;
    }

    public function edit_herregistrasi(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid_heregistrasi' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_herregistrasi = $this->akademik->edit_herregistrasi($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function simpan_herregistrasi(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'nim' => 'required',
            'batas_sks' => 'required',
            'nama_jenis_her' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_herregistrasi = $this->akademik->simpan_herregistrasi($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }
    // User
    public function user()
    {
        $user = DB::select("SELECT a.id_user,a.kode_fakultas AS kd_fakultas, a.aktif, b.id_group,a.nm_module AS nama_m,a.username,a.nama,a.kode_group,b.nm_module AS jabatan,c.* FROM USER a LEFT JOIN group_user b ON a.kode_group=b.id_group LEFT JOIN akd_fakultas c ON a.kode_fakultas=c.kode_fakultas ORDER BY a.id_user ASC");
        return $user;
    }

    public function simpan_user(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'username' => 'required',
            'nama' => 'required',
            'nama_fakultas' => 'required',
            'password' => 'required',
            'kode_group' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_user = $this->akademik->simpan_user($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }


    public function edit_user(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_user' => 'required',
            'enm_module' => 'required',
            'eusername'  => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->akademik->edit_user($request);

            return response()->json(['success' => 'Data User berhasil diubah !']);
        }
    }

    public function hapus_user(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_user' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_user($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function edittampiljeniskelamin()
    {
        $edittampiljeniskelamin = $this->akademik->edittampiljeniskelamin();
        return $edittampiljeniskelamin;
    }
    public function ubahstatus_user(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'id_user' => 'required',
            'send_value' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        }

        $ubahstatususer = DB::table('user')
            ->where('id_user', $request->id_user)
            ->update([
                'aktif'  =>  $request->send_value,
                'last_update' => now(),
                'updated_at' => now()
            ]);

        if ($ubahstatususer) {
            return response()->json(['success' => 'Status user berhasil diubah.']);
        }

        return response()->json(['error' => 'Status user gagal diubah.']);
    }
    // Daftar Hadir Kuliah
    public function daftarhadirkuliah(Request $request)
    {

        $daftarhadirkuliah = $this->akademik->daftarhadirkuliah($request);
        return $daftarhadirkuliah;
    }
    // Daftar Hadir Kuliah
    public function listpassworddosen(Request $request)
    {

        $listpassworddosen = $this->akademik->listpassworddosen($request);
        return $listpassworddosen;
    }
    // Daftar Hadir Ujian
    public function daftarhadirujian(Request $request)
    {
        $datadaftarhadirujian = $this->akademik->daftarhadirujian($request);
        return $datadaftarhadirujian;
    }
    // Kartu Ujian
    public function kartuujian(Request $request)
    {
        $datakartuujian = $this->akademik->kartuujian($request);
        return $datakartuujian;
    }
    public function dropdown_angkatan()
    {
        $dropdown_angkatan = $this->akademik->dropdown_angkatan();
        return $dropdown_angkatan;
    }
    // Daftar Hadir Ujian
    public function hasilstudi(Request $request)
    {
        $datahasilstudi = $this->akademik->hasilstudi($request);
        return $datahasilstudi;
    }
    // Dosen Wali
    public function dosenwali()
    {
        $data_dosenwali = $this->akademik->dosenwali();
        return $data_dosenwali;
    }
    // Laporan Her Registrasi

    public function lapherregistrasi(Request $request)
    {
        $datalapherregistrasi = $this->akademik->lapherregistrasi($request);
        return $datalapherregistrasi;
    }
    public function batassksher(Request $request)
    {
        $databatassksher = $this->akademik->batassksher($request);
        return $databatassksher;
    }
    public function cetaktranskipnilaikurikulum(Request $request)
    {
        $datacetaktranskipnilaikurikulum = $this->akademik->cetaktranskipnilaikurikulum($request);
        return $datacetaktranskipnilaikurikulum;
    }
    public function cetaktranskipictkurikulum(Request $request)
    {
        $datacetaktranskipictkurikulum = $this->akademik->cetaktranskipictkurikulum($request);
        return $datacetaktranskipictkurikulum;
    }
    public function cekkalenderbatasinputnilai(Request $request)
    {
        $datacekkalenderbatasinputnilai = $this->akademik->cekkalenderbatasinputnilai($request);
        return $datacekkalenderbatasinputnilai;
    }
    public function dropdown_akademik()
    {
        $dropdown_akademik = $this->akademik->dropdown_akademik();
        return $dropdown_akademik;
    }
    public function kewarganegaraan()
    {
        $kewarganegaraan = $this->akademik->kewarganegaraan();
        return $kewarganegaraan;
    }
    public function dispensasi(Request $request)
    {
        $datadispensasi = $this->akademik->dispensasi($request);
        return $datadispensasi;
    }
    public function lap_ipk_Mahasiswa_detail(Request $request)
    {
        $datalap_ipk_Mahasiswa_detail = $this->akademik->lap_ipk_Mahasiswa_detail($request);
        return $datalap_ipk_Mahasiswa_detail;
    }

    public function laporan_terancam_do(Request $request)
    {
        $data = $this->akademik->laporan_terancam_do($request);
        return $data;
    }
    public function forminputcamaba(Request $request)
    {
        $dataforminputcamaba = $this->akademik->forminputcamaba($request);
        return $dataforminputcamaba;
    }
    // Transkip Nilai
    public function transkipnilai(Request $request)
    {
        $datatranskipnilai = $this->akademik->transkipnilai($request);
        return $datatranskipnilai;
    }
    // Transkip ICT
    public function transkipict(Request $request)
    {
        $datatranskipict = $this->akademik->transkipict($request);
        return $datatranskipict;
    }
    public function transkipict_detail(Request $request)
    {
        $datadetail = $this->akademik->transkipict_detail($request);
        return $datadetail;
    }
    public function transkipict_preview(Request $request)
    {
        $datapreview = $this->akademik->transkipict_preview($request);
        return $datapreview;
    }
    public function khs_all(Request $request)
    {
        $data = $this->akademik->khs_all($request);
        return $data;
    }
    // Transkip Akademik
    public function transkipakademik(Request $request)
    {
        $datatranskipakademik = $this->akademik->transkipakademik($request);
        return $datatranskipakademik;
    }
    // Maba
    public function daftarmaba(Request $request)
    {
        $datadaftarmaba = $this->akademik->daftarmaba($request);
        return $datadaftarmaba;
    }
    // Maba
    public function mahasiswalulusan1()
    {
        $datamahasiswalulusan1 = $this->akademik->mahasiswalulusan1();
        return $datamahasiswalulusan1;
    }
    public function mahasiswalulusan2()
    {
        $datamahasiswalulusan2 = $this->akademik->mahasiswalulusan2();
        return $datamahasiswalulusan2;
    }

    public function status_lulus_mahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_mhs' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $status_lulus_mahasiswa = $this->akademik->status_lulus_mahasiswa($request);

            if ($status_lulus_mahasiswa) {
                return response()->json(['berhasil' => 'Data berhasil diubah !']);
            } else {
                return response()->json(['gagal' => 'data gagal diubah !']);
            }
        }
    }

    public function status_mengundurkan_diri_mahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_mhs' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $status_mengundurkan_diri_mahasiswa = $this->akademik->status_mengundurkan_diri_mahasiswa($request);

            if ($status_mengundurkan_diri_mahasiswa) {
                return response()->json(['berhasil' => 'Data berhasil diubah !']);
            } else {
                return response()->json(['gagal' => 'data gagal diubah !']);
            }
        }
    }

    public function status_dikeluarkan_mahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_mhs' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $status_dikeluarkan_mahasiswa = $this->akademik->status_dikeluarkan_mahasiswa($request);

            if ($status_dikeluarkan_mahasiswa) {
                return response()->json(['berhasil' => 'Data berhasil diubah !']);
            } else {
                return response()->json(['gagal' => 'data gagal diubah !']);
            }
        }
    }

    public function status_batal_mahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_mhs' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $status_batal_mahasiswa = $this->akademik->status_batal_mahasiswa($request);

            if ($status_batal_mahasiswa) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function tampil_tahunakademik2()
    {
        $tahunakademik = $this->akademik->tampiltahunakademik();
        return $tahunakademik;
    }

    public function tampilkegiatanakademik()
    {
        $kegiatanakademik = $this->akademik->tampilkegiatanakademik();
        return $kegiatanakademik;
    }
    public function cetakkartuhasilstudi(Request $request)
    {
        $cetakkartuhasilstudi = $this->akademik->cetakkartuhasilstudi($request);
        return $cetakkartuhasilstudi;
    }
    public function cetaktranskipnilai(Request $request)
    {
        $cetaktranskipnilai = $this->akademik->cetaktranskipnilai($request);
        return $cetaktranskipnilai;
    }
    public function cetaktranskipakademik(Request $request)
    {
        $cetaktranskipakademik = $this->akademik->cetaktranskipakademik($request);
        return $cetaktranskipakademik;
    }
    public function cetaktranskipakademikinggris(Request $request)
    {
        $cetaktranskipakademikinggris = $this->akademik->cetaktranskipakademikinggris($request);
        return $cetaktranskipakademikinggris;
    }
    public function cetakdaftarhadirkuliah(Request $request)
    {
        $cetakdaftarhadirkuliah = $this->akademik->cetakdaftarhadirkuliah($request);
        return $cetakdaftarhadirkuliah;
    }
    public function cetakdaftarhadirujian(Request $request)
    {
        $cetakdaftarhadirujian = $this->akademik->cetakdaftarhadirujian($request);
        return $cetakdaftarhadirujian;
    }
    public function cetakkartuujian(Request $request)
    {
        $cetakkartuujian = $this->akademik->cetakkartuujian($request);
        return $cetakkartuujian;
    }

    public function tampilsemester()
    {
        $semester = $this->akademik->tampilsemester();
        return $semester;
    }

    public function edit_transkipnilai(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'enim' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edittranskipnilai = $this->akademik->edit_transkipnilai($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function edittampilfakultas()
    {
        $edittampilfakultas = $this->akademik->edittampilfakultas();
        return $edittampilfakultas;
        // $edittampilpimpinan = DB::select("SELECT * FROM simpeg_pegawai WHERE kode_jenis='1' order by nama asc");
        // return $edittampilpimpinan;
    }
    public function edittampilprogramstudi()
    {
        $edittampilprogramstudi = $this->akademik->edittampilprogramstudi();
        return $edittampilprogramstudi;
    }

    public function tampilmhs()
    {
        $tampilmhs = $this->akademik->tampilmhs();
        return $tampilmhs;
    }

    public function tampilperprodi(Request $request)
    {
        $tampilperprodi = $this->akademik->tampilperprodi($request);
        return $tampilperprodi;
    }

    public function tampiljalurpmb()
    {
        $tampiljalurpmb = $this->akademik->tampiljalurpmb();
        return $tampiljalurpmb;
    }

    public function tampilprovinsi()
    {
        $tampilprovinsi = $this->akademik->tampilprovinsi();
        return $tampilprovinsi;
    }

    public function editmaba()
    {
        $dataeditmaba = $this->akademik->editmaba();
        return $dataeditmaba;
    }

    public function ubahstatus_camaba(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_camaba' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $ubahstatuscamaba = $this->akademik->ubahstatus_camaba($request);

            if ($ubahstatuscamaba) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function detail_camaba(Request $request)
    {
        $detail_camaba = $this->akademik->detail_camaba($request);
        return $detail_camaba;
    }

    // public function select_nilai()
    // {
    //     $select_nilai = $this->akademik->select_nilai();
    //     return $select_nilai;
    // }
    public function select_nilai_rpl(Request $request)
    {
        $select2_nilai = $this->akademik->select_nilai_rpl($request);
        return $select2_nilai;
    }

    public function simpan_nilai_akhir(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'nim' => 'required',
            'makul' => 'required',
            'nilai_huruf_akhir' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_nilai_akhir = $this->akademik->simpan_nilai_akhir($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    public function simpan_nilai_akhir1(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'nim' => 'required',
            'makul' => 'required',
            'nilai_huruf_akhir' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_nilai_akhir1 = $this->akademik->simpan_nilai_akhir1($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    public function tampilkabupaten(Request $request)
    {
        $tampilkabupaten = $this->akademik->tampilkabupaten($request);
        return $tampilkabupaten;
    }

    public function simpan_camaba(Request $request)
    {
        $validation = Validator::make($request->all(), [
            // 'id_kelas' => 'required',
            // 'tgl' => 'required',
            // 'pertemuan'  => 'required',
            // 'materi_makul'  => 'required',
            // 'peserta_hadir' => 'required',
            // 'jam_mulai' => 'required',
            // 'jam_selesai' => 'required'
            'nik' => 'min:16|max:16',
            'no_telepon' => 'min:8|max:13',
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->akademik->simpan_camaba($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    public function getdaftarhadirkuliah_cetak(Request $request)
    {
        $getdaftarhadirkuliah_cetak = $this->akademik->getdaftarhadirkuliah_cetak($request);
        return $getdaftarhadirkuliah_cetak;
    }
    public function cetakdaftarhadirkuliah1(Request $request)
    {
        $cetakdaftarhadirkuliah1 = $this->akademik->cetakdaftarhadirkuliah1($request);
        return $cetakdaftarhadirkuliah1;
    }
    public function getdaftarhadirujian_cetak(Request $request)
    {
        $getdaftarhadirujian_cetak = $this->akademik->getdaftarhadirujian_cetak($request);
        return $getdaftarhadirujian_cetak;
    }
    public function cetakdaftarhadirujian1(Request $request)
    {
        $cetakdaftarhadirujian1 = $this->akademik->cetakdaftarhadirujian1($request);
        return $cetakdaftarhadirujian1;
    }
    public function getkartuujian_cetak(Request $request)
    {
        $getkartuujian_cetak = $this->akademik->getkartuujian_cetak($request);
        return $getkartuujian_cetak;
    }
    public function cetakkartuujian1(Request $request)
    {
        $cetakkartuujian1 = $this->akademik->cetakkartuujian1($request);
        return $cetakkartuujian1;
    }
    public function select_makulprasyarat(Request $request)
    {
        $select_makulprasyarat = $this->akademik->select_makulprasyarat($request);
        return $select_makulprasyarat;
    }
    public function select_makulkonversi(Request $request)
    {
        $select_makulkonversi = $this->akademik->select_makulkonversi($request);
        return $select_makulkonversi;
    }
    public function ceknimterakhir(Request $request)
    {
        $ceknimterakhir = $this->akademik->ceknimterakhir($request);
        return $ceknimterakhir;
    }

    public function ubahstatus_registrasi(Request $request)
    {

        // $validation = Validator::make($request->all(), [
        //     'no_pendaftaran' => 'required'
        // ]);

        // if ($validation->fails()) {
        //     return response()->json(['error' => $validation->errors()->all()]);
        // } else {
        $ubahstatusregistrasi = $this->akademik->ubahstatus_registrasi($request);

        if ($ubahstatusregistrasi) {
            return response()->json(['berhasil' => 'Data berhasil dihapus !']);
        } else {
            return response()->json(['gagal' => 'data gagal dihapus !']);
        }
        // }
    }
    public function edittampilkurikulum()
    {
        $edittampilkurikulum = $this->akademik->edittampilkurikulum();
        return $edittampilkurikulum;
    }
    public function edittampiljenisher()
    {
        $edittampiljenisher = $this->akademik->edittampiljenisher();
        return $edittampiljenisher;
    }

    public function hapus_herregistrasi(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_heregistrasi' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_herregistrasi($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function cetakdaftarhadirujianjamak(Request $request)
    {
        $cetakdaftarhadirujianjamak = $this->akademik->cetakdaftarhadirujianjamak($request);
        return $cetakdaftarhadirujianjamak;
    }
    // KRS Mahasiswa
    public function krsmahasiswa(Request $request)
    {
        $datakrsmahasiswa = $this->akademik->krsmahasiswa($request);
        return $datakrsmahasiswa;
    }
    public function cetakkrsmahasiswa(Request $request)
    {
        $cetakkrsmahasiswa = $this->akademik->cetakkrsmahasiswa($request);
        return $cetakkrsmahasiswa;
    }
    public function cetakkrsmahasiswa1(Request $request)
    {
        $cetakkrsmahasiswa1 = $this->akademik->cetakkrsmahasiswa1($request);
        return $cetakkrsmahasiswa1;
    }
    public function getkrsmahasiswa_cetak(Request $request)
    {
        $getkrsmahasiswa_cetak = $this->akademik->getkrsmahasiswa_cetak($request);
        return $getkrsmahasiswa_cetak;
    }
    public function cetakkartuhasilstudi1(Request $request)
    {
        $cetakkartuhasilstudi1 = $this->akademik->cetakkartuhasilstudi1($request);
        return $cetakkartuhasilstudi1;
    }
    public function getkartuhasilstudi_cetak(Request $request)
    {
        $getkartuhasilstudi_cetak = $this->akademik->getkartuhasilstudi_cetak($request);
        return $getkartuhasilstudi_cetak;
    }
    public function list_sksambil_already(Request $request)
    {
        $list_sksambil_already = $this->akademik->list_sksambil_already($request);
        return $list_sksambil_already;
    }
    public function list_sksbayar_already(Request $request)
    {
        $list_sksbayar_already = $this->akademik->list_sksbayar_already($request);
        return $list_sksbayar_already;
    }
    public function cetaktranskipnilai1(Request $request)
    {
        $cetaktranskipnilai1 = $this->akademik->cetaktranskipnilai1($request);
        return $cetaktranskipnilai1;
    }
    public function gettranskipnilai_cetak(Request $request)
    {
        $gettranskipnilai_cetak = $this->akademik->gettranskipnilai_cetak($request);
        return $gettranskipnilai_cetak;
    }
    public function tampilno_transkip()
    {
        $tampilno_transkip = $this->akademik->tampilno_transkip();
        return $tampilno_transkip;
    }

    public function save_mhs_dosenwali(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'nim' => 'required',
            'id_pegawai' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->akademik->save_mhs_dosenwali($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function daftar_mahasiswa(Request $request)
    {
        $daftar_mahasiswa = $this->akademik->daftar_mahasiswa($request);
        return $daftar_mahasiswa;
    }
    public function list_mhs_already(Request $request)
    {
        $list_mhs_already = $this->akademik->list_mhs_already($request);
        return $list_mhs_already;
    }

    public function hapus_mhs_dosen_wali(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'nim' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->akademik->hapus_mhs_dosen_wali($request);

            return response()->json(['success' => 'Data berhasil dihapus !']);
        }
    }

    public function nonaktif_mhs_dosenwali(Request $request)
    {

        $validation = Validator::make($request->all(), [
            // 'send_value' => 'required',
            'id_pegawai' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->akademik->nonaktif_mhs_dosenwali($request);

            return response()->json(['success' => 'Data berhasil dinonaktifkan !']);
        }
    }
    public function ceknimakademik(Request $request)
    {
        $ceknimakademik = $this->akademik->ceknimakademik($request);
        return $ceknimakademik;
    }

    public function edittranskipakademik(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'enim' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edittranskipakademik = $this->akademik->edittranskipakademik($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function edittampilagama()
    {
        $edittampilagama = $this->akademik->edittampilagama();
        return $edittampilagama;
    }
    public function edittampilkelas()
    {
        $edittampilkelas = $this->akademik->edittampilkelas();
        return $edittampilkelas;
    }
    public function edittampilstatusnikah()
    {
        $edittampilstatusnikah = $this->akademik->edittampilstatusnikah();
        return $edittampilstatusnikah;
    }
    public function edittampiljalurpmb()
    {
        $edittampiljalurpmb = $this->akademik->edittampiljalurpmb();
        return $edittampiljalurpmb;
    }
    public function edittampilkewarganegaraan()
    {
        $edittampilkewarganegaraan = $this->akademik->edittampilkewarganegaraan();
        return $edittampilkewarganegaraan;
    }
    public function edittampiljenjangpendidikan()
    {
        $edittampiljenjangpendidikan = $this->akademik->edittampiljenjangpendidikan();
        return $edittampiljenjangpendidikan;
    }
    public function edittampiljenispekerjaan()
    {
        $edittampiljenispekerjaan = $this->akademik->edittampiljenispekerjaan();
        return $edittampiljenispekerjaan;
    }
    public function edittampilpenghasilan()
    {
        $edittampilpenghasilan = $this->akademik->edittampilpenghasilan();
        return $edittampilpenghasilan;
    }
    public function modal_sks_ambil2(Request $request)
    {
        $modal_sks_ambil2 = $this->akademik->modal_sks_ambil2($request);
        return $modal_sks_ambil2;
    }
    public function modal_ips_ambil(Request $request)
    {
        $modal_ips_ambil = $this->akademik->modal_ips_ambil($request);
        return $modal_ips_ambil;
    }
    public function edittampilkegiatanakademik()
    {
        $edittampilkegiatanakademik = $this->akademik->edittampilkegiatanakademik();
        return $edittampilkegiatanakademik;
    }
    public function tampil_kerjapraktek()
    {
        $tampilkerjapraktek = $this->akademik->tampil_kerjapraktek();
        return $tampilkerjapraktek;
    }
    public function tampil_skripsi()
    {
        $tampilskripsi = $this->akademik->tampil_skripsi();
        return $tampilskripsi;
    }
    public function dosen_tampil_kerjapraktek(Request $request)
    {
        $tampilkerjapraktek = $this->akademik->dosen_tampil_kerjapraktek($request);
        return $tampilkerjapraktek;
    }
    public function dosen_tampil_skripsi(Request $request)
    {
        $tampilskripsi = $this->akademik->dosen_tampil_skripsi($request);
        return $tampilskripsi;
    }
    public function select_list_dosen(Request $request)
    {
        $select2_bebansksdosen = $this->akademik->select_list_dosen($request);
        return $select2_bebansksdosen;
    }
    public function tampiltahunajaran()
    {
        $tampiltahunajaran = $this->akademik->tampiltahunajaran();
        return $tampiltahunajaran;
    }
    public function tampilagama_maba()
    {
        $tampilagama_maba = $this->akademik->tampilagama_maba();
        return $tampilagama_maba;
    }
    public function tampilkewarganegaraan()
    {
        $tampilkewarganegaraan = $this->akademik->tampilkewarganegaraan();
        return $tampilkewarganegaraan;
    }
    public function tampiljenis_kelamin()
    {
        $tampiljenis_kelamin = $this->akademik->tampiljenis_kelamin();
        return $tampiljenis_kelamin;
    }
    public function tampilpekerjaan()
    {
        $tampilpekerjaan = $this->akademik->tampilpekerjaan();
        return $tampilpekerjaan;
    }
    public function tampilpenghasilan()
    {
        $tampilpenghasilan = $this->akademik->tampilpenghasilan();
        return $tampilpenghasilan;
    }
    public function tampilpendidikan()
    {
        $tampilpendidikan = $this->akademik->tampilpendidikan();
        return $tampilpendidikan;
    }
    public function tampilprogram_pendidikan()
    {
        $tampilprogram_pendidikan = $this->akademik->tampilprogram_pendidikan();
        return $tampilprogram_pendidikan;
    }
    public function tampil_status_keu_registrasi()
    {
        $tampilstatuskeuregistrasi = $this->akademik->tampilstatuskeuregistrasi();
        return $tampilstatuskeuregistrasi;
    }
    public function simpan_bebansksdosen(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_pegawai' => 'required',
            'jumlah_sks' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_bebansksdosen = $this->akademik->simpan_bebansksdosen($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }
    public function hapus_bebansksdosen(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_bebansksdosen($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function edit_bebansksdosen(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid_pegawai' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editbebansksdosen = $this->akademik->edit_bebansksdosen($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function tampilmreg()
    {
        $tampilmreg = $this->akademik->tampilmreg();
        return $tampilmreg;
    }
    public function periode_yudisium(Request $request)
    {
        $data_yudisium = $this->akademik->periode_yudisium($request);
        return $data_yudisium;
    }
    public function simpan_periodeyudisium(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'tgl_yudisium' => 'required',
            'awal_pendaftaran' => 'required',
            'akhir_pendaftaran' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_periodeyudisium = $this->akademik->simpan_periodeyudisium($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }
    public function hapus_periodeyudisium(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_periodeyudisium($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function edit_periodeyudisium(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid_yudisium' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editperiodeyudisium = $this->akademik->edit_periodeyudisium($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function tampil_aktivitasmahasiswa()
    {
        $tampilaktivitasmahasiswa = $this->akademik->tampil_aktivitasmahasiswa();
        return $tampilaktivitasmahasiswa;
    }
    public function tampil_mbkmmahasiswa()
    {
        $tampilmbkmmahasiswa = $this->akademik->tampil_mbkmmahasiswa();
        return $tampilmbkmmahasiswa;
    }
    public function dosen_tampil_aktivitasmahasiswa(Request $request)
    {
        $tampilaktivitasmahasiswa = $this->akademik->dosen_tampil_aktivitasmahasiswa($request);
        return $tampilaktivitasmahasiswa;
    }
    public function dosen_tampil_mbkmmahasiswa(Request $request)
    {
        $tampilmbkmmahasiswa = $this->akademik->dosen_tampil_mbkmmahasiswa($request);
        return $tampilmbkmmahasiswa;
    }
    public function dosen_tampil_pengajuancutimahasiswa(Request $request)
    {
        $tampilcutimahasiswa = $this->akademik->dosen_tampil_pengajuancutimahasiswa($request);
        return $tampilcutimahasiswa;
    }
    public function tampilstatusdetailcutimahasiswa(Request $request)
    {
        $rows = $this->akademik->tampilstatusdetailcutimahasiswa($request);

        $map = [
            "Proses Pengajuan" => "Diproses Bagian Kepala Program Studi, Silahkan Upload Berkas Surat Permohonan Cuti & Form Cuti Kuliah.",
            "Proses Pengajuan Berkas" => "Bagian Kepala Program Studi, Berkas Diproses, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Proses Pengajuan Berkas 1" => "Bagian Kepala Program Studi, Berkas Surat Permohonan Diproses, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Proses Pengajuan Berkas 2" => "Bagian Kepala Program Studi, Berkas Form Cuti Diproses, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Proses Pengajuan Berkas 3" => "Bagian Kepala Program Studi, Berkas Bukti Bayar Diproses, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Diterima Kaprodi" => "Diproses Bagian Biro Keuangan, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Ditolak Kaprodi" => "Diproses Bagian Kepala Program Studi tetapi Pengajuan Anda Ditolak, silahkan kunjungi Bagian Kepala Program Studi Anda.",
            "Diterima Keuangan" => "Diproses Bagian Biro Keuangan, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Ditolak Keuangan" => "Diproses Bagian Biro Keuangan tetapi Pengajuan Anda Ditolak, silahkan kunjungi Bagian Biro Keuangan Kampus.",
            "Diterima Akademik" => "Diproses Bagian Akademik, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Ditolak Akademik" => "Diproses Bagian Akademik tetapi Pengajuan Anda Ditolak, silahkan kunjungi Bagian Akademik Kampus.",
            "Diterima Perpustakaan" => "Diproses Bagian Perpustakaan, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Ditolak Perpustakaan" => "Diproses Bagian Perpustakaan tetapi Pengajuan Anda Ditolak, silahkan kunjungi Bagian Perpustakaan / Bagian Akademik Kampus.",
            "Diterima Wakil Rektor I" => "Diproses Bagian Wakil Rektor I, Silahkan Tunggu pembaharuan berkas pengajuan anda dengan adanya TTD Wakil Rektor I.",
            "Ditolak Wakil Rektor I" => "Diproses Bagian Wakil Rektor I tetapi Pengajuan Anda Ditolak, silahkan kunjungi Bagian Bagian Akademik Kampus.",
        ];

        $data = collect($rows)->map(function ($item) use ($map) {
            $item->keterangan_desc = $map[$item->status_validasi] ?? "-";
            $item->tgl_validasi = $item->tgl_validasi ?? "-"; // untuk menghindari NULL

            return $item;
        });

        return response()->json($data);
    }
    public function upload_ttd_kaprodi_akademik(Request $request)
    {
        $request->validate([
            'id_program_studi' => 'required|integer',
            'nama_file' => 'required|string',
            'lokasi_file' => 'required|url',
            'uploaded_by' => 'required|string'
        ]);

        try {
            // 1. Ambil data cuti mahasiswa berdasarkan id
            $cuti = DB::table('akd_program_studi')
                ->where('id_program_studi', $request->id_program_studi)
                ->first();

            if (!$cuti) {
                return response()->json(['error' => 'Data kaprodi tidak ditemukan.']);
            }

            // 2. Update file ke tabel cuti mahasiswa
            DB::table('akd_program_studi')
                ->where('id_program_studi', $request->id_program_studi)
                ->update([
                    'ttd_kaprodi' => $request->nama_file,
                    'up_created' => now(),
                    'name_updated' => $request->uploaded_by
                ]);

            return response()->json(['success' => 'TTD Kaprodi berhasil disimpan!']);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal menyimpan metadata soal.',
                'message' => $e->getMessage() // <-- untuk debugging
            ]);
        }
    }
    public function tampil_daftaryudisium(Request $request)
    {
        $tampildaftaryudisium = $this->akademik->tampil_daftaryudisium($request);
        return $tampildaftaryudisium;
    }
    public function tampilperiodeyudisium()
    {
        $tampilperiodeyudisium = $this->akademik->tampilperiodeyudisium();
        return $tampilperiodeyudisium;
    }
    public function select_mahasiswa_yudisium()
    {
        $select2_mahasiswa_yudisium = $this->akademik->select_mahasiswa_yudisium();
        return $select2_mahasiswa_yudisium;
    }

    public function simpan_yudisiummhs(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'nim' => 'required',
            'id_yudisium' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()], 400);
        }

        try {
            DB::beginTransaction();

            // Insert/Update ke akd_yudisium
            DB::table('akd_yudisium')->updateOrInsert(
                ['nim' => $request->nim, 'id_yudisium' => $request->id_yudisium],
                [
                    'nim' => $request->nim,
                    'id_yudisium' => $request->id_yudisium,
                    'name_created' => $request->session_nama,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );

            // Insert/Update ke akd_penomoran_dokumen
            DB::table('akd_penomoran_dokumen')->updateOrInsert(
                ['nim' => $request->nim, 'id_yudisium' => $request->id_yudisium],
                [
                    'nim' => $request->nim,
                    'id_yudisium' => $request->id_yudisium,
                    'name_created' => $request->session_nama,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );

            DB::commit();

            return response()->json(['success' => 'Data berhasil ditambahkan!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function hapus_yudisiummhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_yudisiummhs($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function edit_yudisiummhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edityudisiummhs = $this->akademik->edit_yudisiummhs($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function tampil_nomordokumen(Request $request)
    {
        $tampilnomordokumen = $this->akademik->tampil_nomordokumen($request);
        return $tampilnomordokumen;
    }
    public function edit_skyudisiummhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'no_sk_yudisium' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edityudisiummhs = $this->akademik->edit_skyudisiummhs($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function edit_skijazahmhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editijazahmhs = $this->akademik->edit_skijazahmhs($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function edit_ijazahnasionalmhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid2' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editijazahmhs = $this->akademik->edit_ijazahnasionalmhs($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function edit_pengambilanijazahmhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid3' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editijazahmhs = $this->akademik->edit_pengambilanijazahmhs($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function hapus_skijazahmhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_skijazahmhs($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function edit_sktranskripmhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editijazahmhs = $this->akademik->edit_sktranskripmhs($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function hapus_sktranskripmhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_sktranskripmhs($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function select_penguji()
    {
        $select2_penguji = $this->akademik->select_penguji();
        return $select2_penguji;
    }
    public function edit_pengujikerjapraktek(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid2' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_pengujikerjapraktek = $this->akademik->edit_pengujikerjapraktek($request);

            return response()->json(['success' => 'Data Penguji berhasil dibuat !']);
        }
    }
    public function edit_pengujiskripsi(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid2' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_pengujiskripsi = $this->akademik->edit_pengujiskripsi($request);

            return response()->json(['success' => 'Data Penguji berhasil dibuat !']);
        }
    }
    public function edit_skyudisium(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'enim4' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edityudisiummhs = $this->akademik->edit_skyudisium($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function edit_sktranskrip(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'enim5' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edityudisiummhs = $this->akademik->edit_sktranskrip($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function edit_penomoran_dokumen(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'enim6' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edityudisiummhs = $this->akademik->edit_penomoran_($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function tampilpertanyaandosen()
    {
        $pertanyaandosen = $this->akademik->tampilpertanyaandosen();
        return $pertanyaandosen;
    }
    public function simpan_pertanyaandosen(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'pertanyaan_dosen' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_pertanyaandosen = $this->akademik->simpan_pertanyaandosen($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    public function edit_pertanyaandosen(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_pertanyaan' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editpertanyaandosen = $this->akademik->edit_pertanyaandosen($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function hapus_pertanyaandosen(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_pertanyaan' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_pertanyaandosen($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function tampilpertanyaanuniv()
    {
        $pertanyaanuniv = $this->akademik->tampilpertanyaanuniv();
        return $pertanyaanuniv;
    }
    public function simpan_pertanyaanuniv(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'pertanyaan_univ' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_pertanyaanuniv = $this->akademik->simpan_pertanyaanuniv($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }

    public function edit_pertanyaanuniv(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_pertanyaan' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $editpertanyaanuniv = $this->akademik->edit_pertanyaanuniv($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function hapus_pertanyaanuniv(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_pertanyaan' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_pertanyaanuniv($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function datakuesionerdosen(Request $request)
    {
        $datakuesionerdosen = $this->akademik->datakuesionerdosen($request);
        return $datakuesionerdosen;
    }

    public function tampiltahunpenawaran()
    {
        $tahunpenawaran = $this->akademik->tampiltahunpenawaran();
        return $tahunpenawaran;
    }
    public function listkuesionerdosen(Request $request)
    {
        \Log::info('ID Tawar Diterima:', ['id_tawar' => $request->id_tawar]);

        $listkuesionerdosen = DB::select(" SELECT
            akd_heregistrasi.nim AS nim_mhs,
            akd_mahasiswa.nama_mahasiswa AS nama_mhs,
            akd_mahasiswa.semester AS smt_mhs,
            ROUND(COALESCE(AVG(akd_kuesioner_dosen.nilai), 0) * 20, 2) AS nilai_kuesioner,
            MAX(akd_kuesioner_dosen.id_kuesioner) AS id_kuesioner
        FROM akd_detail_krs
        JOIN akd_krs ON akd_krs.id_krs = akd_detail_krs.id_krs
        JOIN akd_heregistrasi ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi
        JOIN akd_mahasiswa ON akd_mahasiswa.nim = akd_heregistrasi.nim
        JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas
        JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar
        LEFT JOIN akd_kuesioner_dosen
            ON akd_kuesioner_dosen.nim = akd_heregistrasi.nim
            AND akd_kuesioner_dosen.id_penawaran_matkul = akd_penawaran_matakuliah.id_tawar
        WHERE akd_penawaran_matakuliah.id_tawar = ? GROUP BY akd_heregistrasi.nim, akd_mahasiswa.nama_mahasiswa, akd_mahasiswa.semester
        ORDER BY akd_heregistrasi.nim ASC", [$request->id_tawar]);

        if (empty($listkuesionerdosen)) {
            return response()->json([
                'data' => [],
                'message' => 'Data tidak ditemukan'
            ], 200);
        }

        return response()->json([
            'data' => $listkuesionerdosen
        ], 200);
    }

    public function datakuesioneruniv(Request $request)
    {
        $datakuesioneruniv = $this->akademik->datakuesioneruniv($request);
        return $datakuesioneruniv;
    }
    public function tampiltahunmhs()
    {
        $tahunmhs = $this->akademik->tampiltahunmhs();
        return $tahunmhs;
    }

    public function list_kuesioner_univ(Request $request)
    {
        $list_kuesioner_univ = $this->akademik->list_kuesioner_univ($request);
        return $list_kuesioner_univ;
    }
    public function list_kuesioner_univ2(Request $request)
    {
        $list_kuesioner_univ2 = $this->akademik->list_kuesioner_univ2($request);
        return $list_kuesioner_univ2;
    }
    public function aktivitas_akademik(Request $request)
    {
        $aktivitas_akademik = $this->akademik->aktivitas_akademik($request);
        return $aktivitas_akademik;
    }

    public function data_pengajuanujian(Request $request)
    {
        $data_pengajuanujian = $this->akademik->data_pengajuanujian($request);
        return $data_pengajuanujian;
    }
    public function tampilpengawasujian()
    {
        $tampilpengawasujian = $this->akademik->tampilpengawasujian();
        return $tampilpengawasujian;
    }

    public function edit_pengajuan_uts(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'eid4' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_pengajuan_uts = $this->akademik->edit_pengajuan_uts($request);

            return response()->json(['success' => 'Pengajuan berhasil ditambahkan !']);
        }
    }
    public function hapus_pengajuan_uts(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_ujian' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_pengajuan_uts($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function edit_pengajuan_uas(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'id_tawar_uas' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_pengajuan_uas = $this->akademik->edit_pengajuan_uas($request);

            return response()->json(['success' => 'Pengajuan berhasil ditambahkan !']);
        }
    }
    public function hapus_pengajuan_uas(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_ujian' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->akademik->hapus_pengajuan_uas($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function upload_soal_ujian(Request $request)
    {
        $request->validate([
            'id_tawar' => 'required|integer',
            'tipe_ujian' => 'required|in:UTS,UAS',
            'nama_file' => 'required|string',
            'lokasi_file' => 'required|url',
            'uploaded_by' => 'required|string'
        ]);

        try {
            DB::table('akd_pengajuan_ujian')
                ->where('id_tawar', $request->id_tawar)
                ->where('ujian', $request->tipe_ujian)
                ->update([
                    'soal_ujian' => $request->nama_file,
                    'updated_at' => now(),
                    'named_updated' => $request->uploaded_by
                ]);

            return response()->json(['success' => 'Soal ujian berhasil disimpan!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menyimpan metadata soal.']);
        }
    }
    public function upload_rekap_excel(Request $request)
    {
        $request->validate([
            'id_tawar' => 'required|integer',
            'nama_file' => 'required|string',
            'lokasi_file' => 'required|url',
            'uploaded_by' => 'required|string'
        ]);

        try {
            DB::table('akd_penawaran_matakuliah')
                ->where('id_tawar', $request->id_tawar)
                ->update([
                    'nilai_excel' => $request->nama_file,
                    'updated_at' => now(),
                    'name_updated' => $request->uploaded_by
                ]);

            return response()->json(['success' => 'Rekap Excel berhasil disimpan!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menyimpan metadata soal.']);
        }
    }

    public function tampilaktivitasmhs(Request $request)
    {
        $datatampilaktivitasmhs = $this->akademik->tampilaktivitasmhs($request);
        return $datatampilaktivitasmhs;
    }
    public function validasi_mahasiswa(Request $request)
    {
        $datavalidasi_mahasiswa = $this->akademik->validasi_mahasiswa($request);
        return $datavalidasi_mahasiswa;
    }
    public function updatehariujian(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'tgl_ujian' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $updatehariujian = $this->akademik->updatehariujian($request);

            return response()->json(['success' => true]);
        }
    }
    public function updatewaktuujian(Request $request)
    {
        $updatewaktuujian = $this->akademik->updatewaktuujian($request);

        return response()->json(['success' => true]);
    }
    public function resettanggalujian(Request $request)
    {
        $resettanggalujian = $this->akademik->resettanggalujian($request);

        return response()->json(['success' => true]);
    }
    public function resetjamujian(Request $request)
    {
        $resetjamujian = $this->akademik->resetjamujian($request);

        return response()->json(['success' => true]);
    }
    public function resetruangujian(Request $request)
    {
        $resetruangujian = $this->akademik->resetruangujian($request);

        return response()->json(['success' => true]);
    }
    public function resetpengawasujian(Request $request)
    {
        $resetpengawasujian = $this->akademik->resetpengawasujian($request);

        return response()->json(['success' => true]);
    }
    public function resetnonaktif(Request $request)
    {
        $resetnonaktif = $this->akademik->resetnonaktif($request);

        return response()->json(['success' => true]);
    }
    public function resetnonaktifbatal(Request $request)
    {
        $resetnonaktifbatal = $this->akademik->resetnonaktifbatal($request);

        return response()->json(['success' => true]);
    }
    public function updateruangujian(Request $request)
    {
        $data = DB::table('akd_pengajuan_ujian')->where('id_ujian', $request->id_ujian)->first();

        if (!$data || !$data->hari || !$data->tgl_ujian || !$data->jam_mulai || !$data->jam_selesai) {
            return response()->json([
                'status' => 'error',
                'message' => 'Lengkapi hari, tanggal, dan jam terlebih dahulu.'
            ]);
        }

        // Validasi bentrok ruang
        $conflict = DB::table('akd_pengajuan_ujian')
            ->where('id_ujian', '<>', $request->id_ujian)
            ->where('tgl_ujian', $data->tgl_ujian)
            ->where('kode_ruang', $request->kode_ruang_ujian)
            ->where(function ($q) use ($data) {
                $q->whereBetween('jam_mulai', [$data->jam_mulai, $data->jam_selesai])
                    ->orWhereBetween('jam_selesai', [$data->jam_mulai, $data->jam_selesai])
                    ->orWhere(function ($q2) use ($data) {
                        $q2->where('jam_mulai', '<', $data->jam_mulai)
                            ->where('jam_selesai', '>', $data->jam_selesai);
                    });
            })
            ->exists();

        if ($conflict) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ruangan bentrok dengan jadwal lain. Silakan pilih ruang yang berbeda.'
            ]);
        }

        DB::table('akd_pengajuan_ujian')
            ->where('id_ujian', $request->id_ujian)
            ->update(['kode_ruang' => $request->kode_ruang_ujian]);

        return response()->json([
            'status' => 'success'
        ]);
    }
    public function updatepengawasujian(Request $request)
    {
        $data = DB::table('akd_pengajuan_ujian')->where('id_ujian', $request->id_ujian)->first();

        if (!$data || !$data->hari || !$data->tgl_ujian || !$data->jam_mulai || !$data->jam_selesai || !$data->kode_ruang) {
            return response()->json([
                'status' => 'error',
                'message' => 'Lengkapi hari, tanggal, jam, ruang ujian terlebih dahulu.'
            ]);
        }

        // Validasi bentrok pengawas
        $conflict = DB::table('akd_pengajuan_ujian')
            ->where('id_ujian', '<>', $request->id_ujian)
            ->where('tgl_ujian', $data->tgl_ujian)
            ->where('id_pengawas', $request->id_pengawas)
            ->where(function ($q) use ($data) {
                $q->whereBetween('jam_mulai', [$data->jam_mulai, $data->jam_selesai])
                    ->orWhereBetween('jam_selesai', [$data->jam_mulai, $data->jam_selesai])
                    ->orWhere(function ($q2) use ($data) {
                        $q2->where('jam_mulai', '<', $data->jam_mulai)
                            ->where('jam_selesai', '>', $data->jam_selesai);
                    });
            })
            ->exists();

        if ($conflict) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengawas sudah ada dengan jadwal lain. Silakan pilih pengawas yang berbeda.'
            ]);
        }

        DB::table('akd_pengajuan_ujian')
            ->where('id_ujian', $request->id_ujian)
            ->update(['id_pengawas' => $request->id_pengawas]);

        return response()->json([
            'status' => 'success'
        ]);
    }

    public function downloadSoalUjian($filename)
    {
        $path = 'public/soal_ujian/' . $filename;

        if (!Storage::exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::download($path, $filename);
    }
    public function downloadberkasmbkm($filename)
    {
        $path = 'public/berkas_kegiatan/' . $filename;

        if (!Storage::exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::download($path, $filename);
    }
    public function data_nilai_matkul_mahasiswa(Request $request)
    {
        $nilai_matkul_mahasiswa = $this->akademik->data_nilai_matkul_mahasiswa($request);
        return $nilai_matkul_mahasiswa;
    }
    public function list_nilai(Request $request)
    {
        $list_nilai = $this->akademik->list_nilai($request);
        return $list_nilai;
    }
    public function info_kelas_nilai(Request $request)
    {
        $info_kelas = $this->akademik->info_kelas_nilai($request);
        return $info_kelas;
    }
    // public function generate_nilai_e()
    // {
    //     $id_kelasmhs = $this->input->post('id_kelasmhs');  // dikirimkan via ajax POST
    //     if (!$id_kelasmhs) {
    //         echo json_encode(['status' => false, 'message' => 'ID Kelas tidak ditemukan']);
    //         return;
    //     }

    //     $updated = $this->akademik->update_nilai_e_by_kelas($id_kelasmhs);

    //     if ($updated) {
    //         echo json_encode(['status' => true, 'message' => 'Nilai E berhasil digenerate untuk mahasiswa yang belum memiliki nilai.']);
    //     } else {
    //         echo json_encode(['status' => false, 'message' => 'Tidak ada mahasiswa yang perlu diupdate.']);
    //     }
    // }
    public function generate_nilai_e(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'id_kelasmhs' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $updated = $this->akademik->update_nilai_e_by_kelas($request);

            return response()->json(['success' => 'Generate Nilai E Berhasil !']);
        }
    }
    public function generateNilaiEPerProdi(Request $request)
    {
        $nama_prodi = $request->nama_program_studi;

        if (!$nama_prodi) {
            return response()->json(['error' => 'Program Studi tidak valid.']);
        }

        $update = DB::table('akd_detail_krs as krs')
            ->join('akd_kelas_kuliah as kelas', 'krs.id_kelas', '=', 'kelas.id_kelas')
            ->join('akd_penawaran_matakuliah as tawar', 'kelas.id_tawar', '=', 'tawar.id_tawar')
            ->join('akd_program_studi as prodi', 'tawar.kode_program_studi', '=', 'prodi.kode_program_studi')
            ->where('prodi.nama_program_studi', $nama_prodi)
            ->where(function ($query) {
                $query->whereNull('krs.nilai_akhir_huruf')
                    ->orWhere('krs.nilai_akhir_huruf', '')
                    ->orWhereNull('krs.nilai_akhir_angka');
            })
            ->update([
                'krs.nilai_akhir_huruf' => 'E',
                'krs.nilai_akhir_angka' => 0
            ]);

        if ($update) {
            return response()->json(['success' => 'Generate Nilai E berhasil untuk Program Studi ' . $nama_prodi]);
        } else {
            return response()->json(['error' => 'Tidak ada data yang perlu diperbarui untuk Program Studi ' . $nama_prodi]);
        }
    }
    public function generateNonaktifkuesioner(Request $request)
    {
        $update = DB::table('akd_pertanyaan_dosen')
            ->update([
                'akd_pertanyaan_dosen.aktif' => 0
            ]);

        if ($update) {
            return response()->json(['success' => 'Generate Non Aktifkan Kuesioner berhasil']);
        } else {
            return response()->json(['error' => 'Tidak ada data yang perlu diperbarui']);
        }
    }
    public function generateaktifkuesioner(Request $request)
    {
        $update = DB::table('akd_pertanyaan_dosen')
            ->update([
                'akd_pertanyaan_dosen.aktif' => 1
            ]);

        if ($update) {
            return response()->json(['success' => 'Generate Non Aktifkan Kuesioner berhasil']);
        } else {
            return response()->json(['error' => 'Tidak ada data yang perlu diperbarui']);
        }
    }
    public function generateNonaktifkuesioneruniv(Request $request)
    {
        $update = DB::table('akd_pertanyaan_univ')
            ->update([
                'akd_pertanyaan_univ.aktif' => 0
            ]);

        if ($update) {
            return response()->json(['success' => 'Generate Non Aktifkan Kuesioner berhasil']);
        } else {
            return response()->json(['error' => 'Tidak ada data yang perlu diperbarui']);
        }
    }
    public function generateaktifkuesioneruniv(Request $request)
    {
        $update = DB::table('akd_pertanyaan_univ')
            ->update([
                'akd_pertanyaan_univ.aktif' => 1
            ]);

        if ($update) {
            return response()->json(['success' => 'Generate Non Aktifkan Kuesioner berhasil']);
        } else {
            return response()->json(['error' => 'Tidak ada data yang perlu diperbarui']);
        }
    }

    public function generatenonaktif(Request $request)
    {
        $kode_jenis_her = '2';

        $update = DB::table('akd_mahasiswa as mhs')
            ->join('akd_heregistrasi as her', 'mhs.nim', '=', 'her.nim')
            ->where('her.kode_jenis_her', $kode_jenis_her)
            ->update([
                'mhs.status_mhs' => '1'
            ]);

        if ($update) {
            return response()->json(['success' => 'Generate Non Aktif Berhasil ']);
        } else {
            return response()->json(['error' => 'Tidak ada data yang perlu diperbarui ']);
        }
    }


    public function select_all_camaba(Request $request)
    {
        $selectallcamaba = $this->akademik->selectallcamaba($request);
        return $selectallcamaba;
    }
    public function select_all_mhs(Request $request)
    {
        $selectallmhs = $this->akademik->selectallmhs($request);
        return $selectallmhs;
    }
    public function getRiwayatKurikulum(Request $request)
    {
        $nim = $request->nim;
        $kode_program_studi = $request->kode_program_studi;

        // Ambil data mahasiswa 
        $mahasiswa = DB::table('akd_mahasiswa as m')
            ->leftJoin('akd_program_studi as ps', 'm.kode_program_studi', '=', 'ps.kode_program_studi')
            ->leftJoin('simpeg_pegawai as d', 'm.id_dosen_wali', '=', 'd.id')
            ->where('m.nim', $nim)
            ->select(
                'm.nama_mahasiswa',
                'm.tahun_kurikulum',
                DB::raw("CONCAT_WS(' ', d.gelar_depan, d.nama, d.gelar_belakang) as dosen_wali")
            )

            ->first();

        if (!$mahasiswa) {
            return response()->json(['message' => 'Mahasiswa tidak ditemukan'], 404);
        }

        // Ambil semua semester yang pernah diambil mahasiswa
        $semesterList = DB::table('akd_penawaran_matakuliah as pm')
            ->leftJoin('akd_kelas_kuliah as kk', 'pm.id_tawar', '=', 'kk.id_tawar')
            ->leftJoin('akd_detail_krs as dk', 'kk.id_kelas', '=', 'dk.id_kelas')
            ->leftJoin('akd_krs as krs', 'dk.id_krs', '=', 'krs.id_krs')
            ->leftJoin('akd_heregistrasi as hr', 'krs.id_heregistrasi', '=', 'hr.id_heregistrasi')
            ->where('hr.nim', $nim)
            ->orderBy('pm.smt_matakuliah', 'asc')
            ->pluck('pm.smt_matakuliah')
            ->unique()
            ->values();

        $dataSemester = [];

        foreach ($semesterList as $semester) {
            // Tabel KIRI: Matakuliah yang ditempuh semester ini
            $kiri = DB::table('akd_detail_krs as dk')
                ->join('akd_krs as krs', 'dk.id_krs', '=', 'krs.id_krs')
                ->join('akd_heregistrasi as hr', 'krs.id_heregistrasi', '=', 'hr.id_heregistrasi')
                ->join('akd_kelas_kuliah as kk', 'dk.id_kelas', '=', 'kk.id_kelas')
                ->join('akd_penawaran_matakuliah as pm', 'kk.id_tawar', '=', 'pm.id_tawar')
                ->join('akd_matakuliah as mk', 'pm.id_matakuliah', '=', 'mk.id_matakuliah')
                ->where('hr.nim', $nim)
                ->where('pm.smt_matakuliah', $semester)
                ->select(
                    'pm.tahun_kurikulum',
                    'mk.kode_matakuliah as kode',
                    'mk.nama_matakuliah as nama_mk',
                    'mk.sks_matakuliah',
                    'mk.smt_matakuliah',
                    'dk.nilai_akhir_huruf as nilai',
                    DB::raw("CASE WHEN hr.krs = 1 THEN 'KRS' ELSE 'Belum KRS' END as status_krs")
                )
                ->get();
            $kanan = DB::table('akd_penawaran_matakuliah as pm')
                ->join('akd_matakuliah as mk', 'pm.id_matakuliah', '=', 'mk.id_matakuliah')
                // Join ke kelas hanya satu kelas per id_tawar (subquery)
                ->join(DB::raw("(SELECT kk1.*
                            FROM akd_kelas_kuliah kk1
                            LEFT JOIN akd_kelas_kuliah kk2
                            ON kk1.id_tawar = kk2.id_tawar AND kk1.id_kelas < kk2.id_kelas
                            WHERE kk2.id_kelas IS NULL
            ) as kk"), 'pm.id_tawar', '=', 'kk.id_tawar')

                ->where('pm.kode_program_studi', $kode_program_studi)
                ->where('pm.smt_matakuliah', $semester)
                ->where('pm.tahun_kurikulum', $mahasiswa->tahun_kurikulum)
                ->select(
                    'pm.id_tawar',
                    'pm.tahun',
                    'pm.semester',
                    'pm.id_matakuliah',
                    'pm.kode_program_studi',
                    'pm.tahun_kurikulum',
                    'mk.kode_matakuliah as kode',
                    'mk.nama_matakuliah as nama_mk',
                    'pm.smt_matakuliah',
                    'pm.sks_matakuliah',

                    'kk.id_kelas',
                    'kk.nama_kelas',
                    'kk.hari',
                    'kk.jam_ke',
                    'kk.jam_mulai',
                    'kk.jam_selesai',

                    // Ambil nilai
                    DB::raw("(
                    SELECT dk.nilai_akhir_huruf
                    FROM akd_detail_krs dk
                    JOIN akd_krs krs ON dk.id_krs = krs.id_krs
                    JOIN akd_heregistrasi hr ON krs.id_heregistrasi = hr.id_heregistrasi
                    WHERE dk.id_kelas = kk.id_kelas AND hr.nim = '$nim'
                    LIMIT 1
                ) as nilai"),

                    DB::raw("CASE 
                            WHEN (
                                SELECT dk.nilai_akhir_huruf
                                FROM akd_detail_krs dk
                                JOIN akd_krs krs ON dk.id_krs = krs.id_krs
                                JOIN akd_heregistrasi hr ON krs.id_heregistrasi = hr.id_heregistrasi
                                WHERE dk.id_kelas = kk.id_kelas AND hr.nim = '$nim'
                                LIMIT 1
                            ) != 'E' AND (
                                SELECT dk.nilai_akhir_huruf
                                FROM akd_detail_krs dk
                                JOIN akd_krs krs ON dk.id_krs = krs.id_krs
                                JOIN akd_heregistrasi hr ON krs.id_heregistrasi = hr.id_heregistrasi
                                WHERE dk.id_kelas = kk.id_kelas AND hr.nim = '$nim'
                                LIMIT 1
                            ) IS NOT NULL
                        THEN 1 ELSE 0 END as lulus"),

                    DB::raw("CASE WHEN mk.kode_sifat_matakuliah = 1 THEN 'Wajib' ELSE 'Pilihan' END as sifat_matkul")
                )
                ->groupBy('pm.id_matakuliah') // Penting untuk batasi 1 baris per matkul
                ->get();



            // $kanan = DB::table('akd_penawaran_matakuliah as pm')
            //     ->join('akd_matakuliah as mk', 'pm.id_matakuliah', '=', 'mk.id_matakuliah')
            //     ->where('pm.kode_program_studi', $kode_program_studi)
            //     ->where('pm.smt_matakuliah', $semester)
            //     ->select(
            //         'pm.tahun_kurikulum as kurikulum',
            //         'mk.nama_matakuliah as nama_mk',
            //         'pm.smt_matakuliah',
            //         'pm.sks_matakuliah'
            //     )
            //     ->get();

            $dataSemester[] = [
                'semester' => $semester,
                'kiri' => $kiri,
                'kanan' => $kanan
            ];
        }

        return response()->json([
            'nama_mahasiswa' => $mahasiswa->nama_mahasiswa,
            'dosen_wali' => $mahasiswa->dosen_wali,
            'semesters' => $dataSemester,
            'debug_semester_list' => $semesterList
        ]);
    }
    public function updateResponIjazah(Request $request)
    {
        $nim = $request->nim_mhs_ijazah;
        $respon = $request->respon_admin_ijazah;

        DB::table('akd_draft_transkrip_ijazah')
            ->where('nim', $nim)
            ->update([
                'respon_admin_ijazah' => $respon,
                'updated_at' => now()
            ]);

        return response()->json(['success' => true, 'message' => 'Respon berhasil diperbarui.']);
    }
    public function getIjazahByNim(Request $request)
    {
        $nim = $request->query('nim');

        $data = DB::table('akd_mahasiswa')
            ->leftJoin('adm_camaba', 'akd_mahasiswa.no_pendaftaran', '=', 'adm_camaba.no_pendaftaran')
            ->leftJoin('akd_program_studi', 'akd_mahasiswa.kode_program_studi', '=', 'akd_program_studi.kode_program_studi')
            ->leftJoin('akd_fakultas', 'akd_program_studi.kode_fakultas', '=', 'akd_fakultas.kode_fakultas')
            ->leftJoin('akd_penomoran_dokumen', 'akd_mahasiswa.nim', '=', 'akd_penomoran_dokumen.nim')
            ->leftJoin('akd_periode_yudisium', 'akd_penomoran_dokumen.id_yudisium', '=', 'akd_periode_yudisium.id_mreg')
            ->select(
                'akd_mahasiswa.*',
                'adm_camaba.nik',
                'adm_camaba.tahun',
                'akd_fakultas.nama_fakultas',
                'akd_fakultas.nama_fakultas_en',
                'akd_program_studi.nama_program_studi',
                'akd_program_studi.nama_program_studi_en',
                'akd_program_studi.gelar',
                'akd_program_studi.gelar_en',
                'akd_program_studi.keterangan',
                'akd_program_studi.no_akreditasi',
                'akd_penomoran_dokumen.*',
                'akd_periode_yudisium.*',
                DB::raw("DATE_FORMAT(akd_mahasiswa.tanggal_lahir, '%d %M %Y') as tanggal_lahir_eng"),
                DB::raw("DATE_FORMAT(akd_penomoran_dokumen.tgl_sk_yudisium, '%d %M %Y') as tanggal_lulus_eng"),
                DB::raw("DATE_FORMAT(akd_penomoran_dokumen.tgl_ijazah, '%d %M %Y') as tanggal_ijazah_eng"),
                DB::raw("DATE_FORMAT(akd_periode_yudisium.tgl_wisuda, '%d %M %Y') as tgl_wisuda_eng")
            )
            ->where('akd_mahasiswa.nim', $nim)
            ->first();

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    public function gentempnilai()
    {
        $data = DB::table('2024genap')->get();

        foreach ($data as $row) {
            $cekmhs = DB::table('akd_mahasiswa')->where('nim', $row->nim)->first();

            $cekmatkul = null;
            if ($cekmhs) {
                $cekmatkul = DB::table('akd_matakuliah')
                    ->where('kode_matakuliah', $row->kode_mata_kuliah)
                    ->where('tahun_kurikulum', $cekmhs->tahun_kurikulum)
                    ->where('kode_program_studi', $cekmhs->kode_program_studi)
                    ->first();
            }

            if ($cekmatkul) {
                DB::table('2024genap')
                    ->where('id_matkul', $row->id_matkul)
                    ->where('id_kelas_kuliah', $row->id_kelas_kuliah)
                    ->where('id_mahasiswa', $row->id_mahasiswa)
                    ->update([
                        'id_matakuliah' => $cekmatkul->id_matakuliah
                    ]);
            } else {
                // apabila tidak ditemukan berdasarkan tahun_kurikulum mahasiswa,
                // cari berdasarkan kode_matakuliah dengan tahun_kurikulum terbaru
                $fallback = DB::table('akd_matakuliah')
                    ->where('kode_matakuliah', $row->kode_mata_kuliah)
                    ->where('kode_program_studi', $cekmhs->kode_program_studi)
                    ->orderBy('id_matakuliah', 'desc')
                    ->first();

                if ($fallback) {
                    DB::table('2024genap')
                        ->where('id_matkul', $row->id_matkul)
                        ->where('id_kelas_kuliah', $row->id_kelas_kuliah)
                        ->where('id_mahasiswa', $row->id_mahasiswa)
                        ->update([
                            'id_matakuliah' => $fallback->id_matakuliah
                        ]);
                }
                // jika fallback juga tidak ada, biarkan data seperti semula
            }
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    public function gentempkelas()
    {
        $data = DB::table('2023genap')->where('id_matakuliah', '!=', null)->groupBy('id_kelas_kuliah')->get();

        foreach ($data as $row) {
            $mtakul = DB::table('akd_matakuliah')->where('id_matakuliah', $row->id_matakuliah)->first();
            // buat penawaran baru berdasarkan data yang tersedia di $row
            $tawarId = DB::table('akd_penawaran_matakuliah')->insertGetId([
                'id_matakuliah'     => $row->id_matakuliah ?? null,
                'kode_program_studi' => $mtakul->kode_program_studi ?? null,
                'tahun_kurikulum'   => $mtakul->tahun_kurikulum ?? null,
                'sks_matakuliah'    => $mtakul->sks_matakuliah ?? null,
                'smt_matakuliah'    => $mtakul->smt_matakuliah ?? null,
                'tahun'             => '2023',
                'semester'          => '2'
            ]);

            $newKelasId = DB::table('akd_kelas_kuliah')->insertGetId([
                'id_tawar'    => $tawarId,
                'nama_kelas'  => $row->nama_kelas_kuliah,
                'hari'        => null,
                'jam_ke'      => null,
                'jam_mulai'   => null,
                'jam_selesai' => null
            ]);

            DB::table('2023genap')
                ->where('id_kelas_kuliah', $row->id_kelas_kuliah)
                ->update([
                    'id_kelas' => $newKelasId
                ]);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    public function gentempkelaskkn()
    {
        // $data = DB::table('temp_aktivitasnilai')->where('id_matakuliah', '!=', null)->groupBy('id_kelas_kuliah')->get();
        $data = DB::select("SELECT * FROM temp_aktivitasnilai where id_matakuliah is not null group by id_semester,substring(nim,3,3),id_matakuliah");

        foreach ($data as $row) {
            $mtakul = DB::table('akd_matakuliah')->where('id_matakuliah', $row->id_matakuliah)->first();
            // buat penawaran baru berdasarkan data yang tersedia di $row
            $tawarId = DB::table('akd_penawaran_matakuliah')->insertGetId([
                'id_matakuliah'     => $row->id_matakuliah ?? null,
                'kode_program_studi' => $mtakul->kode_program_studi ?? null,
                'tahun_kurikulum'   => $mtakul->tahun_kurikulum ?? null,
                'sks_matakuliah'    => $mtakul->sks_matakuliah ?? null,
                'smt_matakuliah'    => $mtakul->smt_matakuliah ?? null,
                'tahun'             => $row->id_semester ?? substr($row->id_semester, 0, 4),
                'semester'          => $row->id_semester ?? substr($row->id_semester, 4, 1)
            ]);

            $newKelasId = DB::table('akd_kelas_kuliah')->insertGetId([
                'id_tawar'    => $tawarId,
                'nama_kelas'  => "A",
                'hari'        => null,
                'jam_ke'      => null,
                'jam_mulai'   => null,
                'jam_selesai' => null
            ]);

            DB::table('temp_aktivitasnilai')
                ->where('id_semester', $row->id_semester)
                ->where(DB::raw('substring(nim, 3, 3)'), '=', substr($row->nim, 2, 3))
                ->where('id_matakuliah', $row->id_matakuliah)
                ->update([
                    'id_kelas' => $newKelasId
                ]);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    public function ubahstatus_pengajuancutimahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_cuti' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $ubahstatus_pengajuancutimahasiswa = $this->akademik->ubahstatus_pengajuancutimahasiswa($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function ubahstatus_pengajuancutimahasiswa_warek(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_cuti' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $ubahstatus_pengajuancutimahasiswa_warek = $this->akademik->ubahstatus_pengajuancutimahasiswa_warek($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function ubahstatus_pengajuancutimahasiswa_perpus(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_cuti' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $ubahstatus_pengajuancutimahasiswa_perpus = $this->akademik->ubahstatus_pengajuancutimahasiswa_perpus($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function akademik_tampil_pengajuancutimahasiswa(Request $request)
    {
        $tampilcutimahasiswa = $this->akademik->akademik_tampil_pengajuancutimahasiswa($request);
        return $tampilcutimahasiswa;
    }
}
