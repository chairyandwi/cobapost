<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Barryvdh\DomPDF\Facade\Pdf;
use ZipArchive;

class Dekanat extends Controller
{
    //

    public function acckrs()
    {

        if (Session::has('session_tahun')) {
            $session_tahun = Session::get('session_tahun');
        } else {
            $session_tahun = '';
        }
        if (Session::has('session_semester')) {
            $session_semester = Session::get('session_semester');
        } else {
            $session_semester = '';
        }
        if (Session::has('session_nama_tahunakademik')) {
            $session_nama_tahunakademik = Session::get('session_nama_tahunakademik');
        } else {
            $session_nama_tahunakademik = '';
        }
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';


        $title = "ACC KRS";
        $parent_breadcrumb = "KRS";
        $child_breadcrumb = "ACC KRS";

        return view('Dekanat/krs/acckrs', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_kode_fakultas'));
    }

    public function makul_penawaran_dekan()
    {
        if (Session::has('session_tahun')) {
            $session_tahun = Session::get('session_tahun');
        } else {
            $session_tahun = '';
        }
        if (Session::has('session_semester')) {
            $session_semester = Session::get('session_semester');
        } else {
            $session_semester = '';
        }
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';

        $title = "Mata Kuliah Penawaran";
        $parent_breadcrumb = "Data Matakuliah";
        $child_breadcrumb = "Mata Kuliah Penawaran";
        return view('Dekanat/matakuliah/makulpenawaran', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan', 'session_nama_tahunakademik', 'session_tipe'));
    }

    public function transkrip_nilai()
    {

        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $title = "Transkip Nilai Mahasiswa";
        return view('Dekanat/transkripnilai/transkipnilai', compact('title', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan'));
    }

    public function daftarhadirkuliah()
    {

        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Daftar Hadir Kuliah";
        return view('Dekanat/daftarhadirkuliah/daftarhadirkuliah', compact('title', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan', 'session_nama_tahunakademik'));
    }
    public function cetakdaftarhadirkuliah($id_tawar)
    {
        $id_tawar = $id_tawar;

        $title = "Cetak Daftar Hadir Kuliah";
        return view('Dekanat/cetak/cetakdaftarhadirkuliah', compact('title', 'id_tawar'));
    }
    public function jamakcetakdaftarhadirkuliah($id_tawar)
    {
        $id_tawar = $id_tawar;

        $title = "Cetak Daftar Hadir Kuliah";
        return view('Dekanat/cetak/jamakcetakdaftarhadirkuliah', compact('title', 'id_tawar'));
    }

    public function daftarhadirujian()
    {

        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Daftar Hadir Ujian";
        return view('Dekanat/daftarhadirujian/daftarhadirujian', compact('title', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan', 'session_nama_tahunakademik'));
    }

    public function transkripakademik()
    {

        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $title = "Daftar Hadir Ujian";
        return view('Dekanat/transkripakademik/transkripakademik', compact('title', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan'));
    }


    public function lap_ipkmahasiswa()
    {

        $title = "Laporan IPK Mahasiswa";
        $parent_breadcrumb = "Laporan";
        $child_breadcrumb = "IPK Mahasiswa";
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';


        return view('Dekanat/laporan/ipkmahasiswa', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_kode_fakultas'));
    }
    public function lap_nilai_matkul()
    {
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';
        $title = "Laporan Nilai Per Mata Kuliah";
        $parent_breadcrumb = "Laporan";
        $child_breadcrumb = "Nilai Per Mata Kuliah";

        return view('Dekanat/laporan/nilai_matkul', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan'));
    }

    public function registrasi()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Dekanat/registrasi', compact('title'));
    }

    public function lap_detailipkmhs($id)
    {
        // $tahun = $b;
        // $semester = $c;
        $kode_prodi = $id;
        $title = "Detail IPK Mahasiswa";
        $parent_breadcrumb = "Laporan";
        $child_breadcrumb = "IPK Mahasiswa";



        return view('Dekanat/laporan/detail_ipkmhs', compact('kode_prodi', 'title', 'parent_breadcrumb', 'child_breadcrumb'));
    }



    public function data_dosenwali()
    {

        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $title = "Daftar Dosen Wali";
        return view('Dekanat/dosenwali/dosenwali', compact('title', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan'));
    }

    public function daftar_mhs()
    {

        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $title = "Data Mahasiswa";
        $parent_breadcrumb = "Mahasiswa Fakultas";
        $child_breadcrumb = "";
        return view('Dekanat/daftarmhs_pa/daftarmhs_pa', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan'));
    }

    public function gantipassword()
    {

        $title = "Ganti Password";
        return view('Dekanat/pengaturan/gantipassword', compact('title'));
    }


    public function input_nilai_khs()
    {
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';


        $title = "Input Nilai Mata Kuliah Fakultas";
        $parent_breadcrumb = "";
        $child_breadcrumb = "";
        return view('Dekanat/inputnilaikhs/inputnilaikhs', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan'));
    }

    public function form_input_nilai_uts(Request $request)
    {
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $id_kelas = $request->id_kelas;
        $title = "Form Input Nilai Mahasiswa";
        $parent_breadcrumb = "Mata Kuliah Diampu";
        $child_breadcrumb = "Form Input Nilai UTS";
        return view('Dekanat/inputnilaikhs/form_inputnilaiuts', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan', 'id_kelas'));
    }
    public function form_input_nilai_uas(Request $request)
    {

        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $id_kelas = $request->id_kelas;
        $title = "Form Input Nilai Mahasiswa";
        $parent_breadcrumb = "Mata Kuliah Fakultas";
        $child_breadcrumb = "Form Input Nilai UAS";
        return view('Dekanat/inputnilaikhs/form_inputnilaiuas', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan', 'id_kelas'));
    }
    public function kerja_praktek()
    {
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $title = "Dekanat SIAKAD UP45";
        return view('Dekanat/kerjapraktekskripsi/pengajuankerjapraktek', compact('title', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan'));
    }
    public function skripsi()
    {
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $title = "Dekanat SIAKAD UP45";
        return view('Dekanat/kerjapraktekskripsi/pengajuanskripsi', compact('title', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan'));
    }
    public function aktivitas_mahasiswa()
    {
        if (Session::has('session_tahun')) {
            $session_tahun = Session::get('session_tahun');
        } else {
            $session_tahun = '';
        }
        if (Session::has('session_semester')) {
            $session_semester = Session::get('session_semester');
        } else {
            $session_semester = '';
        }
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Validasi Aktivitas Mahasiswa";
        $parent_breadcrumb = "Validasi Aktivitas Mahasiswa";
        $child_breadcrumb = "";
        return view('Dekanat/aktivitasmahasiswa', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan', 'session_tipe', 'session_nama_tahunakademik'));
    }
    public function mbkm_mahasiswa()
    {
        if (Session::has('session_tahun')) {
            $session_tahun = Session::get('session_tahun');
        } else {
            $session_tahun = '';
        }
        if (Session::has('session_semester')) {
            $session_semester = Session::get('session_semester');
        } else {
            $session_semester = '';
        }
        if (Session::has('nama')) {
            $session_nama = Session::get('nama');
        } else {
            $session_nama = '';
        }
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Validasi MBKM Mahasiswa";
        $parent_breadcrumb = "Validasi MBKM Mahasiswa";
        $child_breadcrumb = "";
        return view('Dekanat/mbkmmahasiswa', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan', 'session_tipe', 'session_nama_tahunakademik', 'session_nama'));
    }
    public function hasilstudi()
    {

        if (Session::has('session_tahun')) {
            $session_tahun = Session::get('session_tahun');
        } else {
            $session_tahun = '';
        }
        if (Session::has('session_semester')) {
            $session_semester = Session::get('session_semester');
        } else {
            $session_semester = '';
        }
        if (Session::has('session_nama_tahunakademik')) {
            $session_nama_tahunakademik = Session::get('session_nama_tahunakademik');
        } else {
            $session_nama_tahunakademik = '';
        }
        if (Session::has('nama')) {
            $session_nama = Session::get('nama');
        } else {
            $session_nama = '';
        }
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        // $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';


        $title = "Kartu Hasil Studi";
        $parent_breadcrumb = "Kartu Hasil Studi";
        $child_breadcrumb = "KHS Mahasiswa";

        return view('Dekanat/khs/kartuhasilstudi', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_kode_fakultas', 'session_jabatan', 'session_nama', 'session_tipe'));
    }
    public function cetakkartuhasilstudi($nim, $tahun, $semester, $kode_fakultas)
    {

        if (Session::has('session_tahun')) {
            $session_tahun = Session::get('session_tahun');
        } else {
            $session_tahun = '';
        }
        if (Session::has('session_semester')) {
            $session_semester = Session::get('session_semester');
        } else {
            $session_semester = '';
        }
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        if (Session::has('nama')) {
            $session_nama = Session::get('nama');
        } else {
            $session_nama = '';
        }
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $nim = $nim;

        $title = "Cetak Kartu Hasil Studi";
        return view('Dekanat/khs/cetakkartuhasilstudi', compact('title', 'nim', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_kode_fakultas', 'session_jabatan', 'session_nama'));
    }
    public function jamakcetakkartuhasilstudi($nim, $tahun, $semester, $kode_fakultas)
    {
        $nim = $nim;
        $tahun = $tahun;
        $semester = $semester;
        $kode_fakultas = $kode_fakultas;

        $title = "KARTU RENCANA STUDI";
        return view('Dekanat/khs/jamakcetakkartuhasilstudi', compact('title', 'nim', 'tahun', 'semester', 'kode_fakultas'));
    }
    public function cetak_laporan_nilai_matkul($id_kelas)
    {
        $title = "Cetak Laporan Nilai Per Mata Kuliah";
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        [$info, $data, $error] = $this->fetchLaporanNilaiMatkul($id_kelas);
        $pdf_url = url('dekanat/cetak/laporan-nilai-matkul/' . $id_kelas . '/pdf');

        return view('Akademik/cetak/previewlaporannilaimatkul', compact('title', 'id_kelas', 'info', 'data', 'pdf_url', 'session_nama_tahunakademik', 'error'));
    }

    public function cetak_laporan_nilai_matkul_pdf($id_kelas)
    {
        $title = "Cetak Laporan Nilai Per Mata Kuliah";
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        [$info, $data, $error] = $this->fetchLaporanNilaiMatkul($id_kelas);
        $tanggal_cetak = date('Y-m-d');

        $pdf = Pdf::loadView('Akademik/cetak/cetaklaporannilaimatkul', compact('title', 'id_kelas', 'info', 'data', 'session_nama_tahunakademik', 'tanggal_cetak', 'error'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('Laporan_Nilai_Matkul_' . $id_kelas . '.pdf');
    }

    public function cetak_laporan_nilai_matkul_batch(Request $request)
    {
        $ids = $this->parseBatchIds($request->input('ids'));
        if (empty($ids)) {
            return back()->with('error', 'Pilih minimal satu kelas untuk batch.');
        }

        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        $title = "Cetak Laporan Nilai Per Mata Kuliah";
        $tanggal_cetak = date('Y-m-d');

        $tmpDir = storage_path('app/tmp');
        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0775, true);
        }

        $zipName = 'laporan_nilai_matkul_batch_' . date('Ymd_His') . '.zip';
        $zipPath = $tmpDir . DIRECTORY_SEPARATOR . $zipName;
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return back()->with('error', 'Gagal membuat file zip.');
        }

        $tempFiles = [];
        foreach ($ids as $id_kelas) {
            [$info, $data, $error] = $this->fetchLaporanNilaiMatkul($id_kelas);
            if ($error) {
                continue;
            }

            $infoRow = $info ?? [];
            $kode = $this->safeFilename(data_get($infoRow, 'kode_matakuliah', ''));
            $nama = $this->safeFilename(data_get($infoRow, 'nama_matakuliah', ''));
            $kelas = $this->safeFilename(data_get($infoRow, 'nama_kelas', ''));
            $fileName = trim("{$kode}_{$nama}_{$kelas}");
            $fileName = $fileName ? $fileName : "kelas_{$id_kelas}";
            $fileName .= '.pdf';

            $pdf = Pdf::loadView('Akademik/cetak/cetaklaporannilaimatkul', compact('title', 'id_kelas', 'info', 'data', 'session_nama_tahunakademik', 'tanggal_cetak', 'error'))
                ->setPaper('A4', 'portrait');

            $pdfPath = $tmpDir . DIRECTORY_SEPARATOR . $fileName;
            $pdf->save($pdfPath);
            $tempFiles[] = $pdfPath;
            $zip->addFile($pdfPath, $fileName);
        }

        $zip->close();

        foreach ($tempFiles as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    private function fetchLaporanNilaiMatkul($id_kelas)
    {
        $token = Session::get('token');
        $username = Session::get('username');
        $info = null;
        $data = [];
        $error = null;

        if (!$token || !$username) {
            return [$info, $data, 'Token login tidak ditemukan. Silakan login ulang.'];
        }

        $headers = [
            "Authorization" => "Bearer " . $token,
            "username" => $username
        ];

        $infoResp = Http::withHeaders($headers)->get(config('setting.second_url') . "akademik/info-kelas-nilai", [
            'id_kelas' => $id_kelas
        ]);
        if ($infoResp->ok()) {
            $infoList = $infoResp->json();
            if (is_array($infoList) && count($infoList)) {
                $info = $infoList[0];
            }
        } else {
            $error = 'Gagal mengambil info kelas.';
        }

        $dataResp = Http::withHeaders($headers)->get(config('setting.second_url') . "akademik/data-mhs-inputnilai", [
            'id_kelas' => $id_kelas
        ]);
        if ($dataResp->ok()) {
            $dataList = $dataResp->json();
            if (is_array($dataList)) {
                $data = $dataList;
            }
        } else {
            $error = $error ?: 'Gagal mengambil data mahasiswa.';
        }

        return [$info, $data, $error];
    }

    private function parseBatchIds($raw)
    {
        if (is_array($raw)) {
            return array_values(array_filter($raw));
        }
        $raw = trim((string) $raw);
        if ($raw === '') {
            return [];
        }
        return array_values(array_filter(array_map('trim', explode(',', $raw))));
    }

    private function safeFilename($value)
    {
        $value = preg_replace('/[^A-Za-z0-9_-]+/', '_', (string) $value);
        return trim($value, '_');
    }
    public function pengajuancutimahasiswa()
    {

        if (Session::has('session_tahun')) {
            $session_tahun = Session::get('session_tahun');
        } else {
            $session_tahun = '';
        }
        if (Session::has('session_semester')) {
            $session_semester = Session::get('session_semester');
        } else {
            $session_semester = '';
        }
        if (Session::has('session_nama_tahunakademik')) {
            $session_nama_tahunakademik = Session::get('session_nama_tahunakademik');
        } else {
            $session_nama_tahunakademik = '';
        }
        if (Session::has('nama')) {
            $session_nama = Session::get('nama');
        } else {
            $session_nama = '';
        }
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        // $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';


        $title = "Pengajuan Cuti";
        $parent_breadcrumb = "Pengajuan Cuti Mahasiswa";
        $child_breadcrumb = "Validasi Cuti";

        return view('Dekanat/pengajuancutimahasiswa', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_kode_fakultas', 'session_kode_program_studi', 'session_jabatan', 'session_nama', 'session_tipe'));
    }
}
