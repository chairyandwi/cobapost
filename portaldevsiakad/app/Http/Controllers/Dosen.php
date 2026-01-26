<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Barryvdh\DomPDF\Facade\Pdf;
use ZipArchive;

class Dosen extends Controller
{
    //
    public function daftarmhs_pa(Request $request)
    {

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';

        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        $session_nim = (Session::has('username')) ? Session::get('username') : '';
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $title = "Mahasiswa Pembimbing Akademik";
        $parent_breadcrumb = "Daftar Mahasiswa";
        $child_breadcrumb = "";

        return view('Dosen/daftarmhs_pa/daftarmhs_pa', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen'));
    }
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

        $session_id_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_dosen_wali = (Session::has('dosen_wali')) ? Session::get('dosen_wali') : '';


        $title = "ACC KRS";
        $parent_breadcrumb = "KRS";
        $child_breadcrumb = "ACC KRS";

        return view('Dosen/krs/acckrs', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_id_dosen', 'session_dosen_wali'));
    }

    public function uploadsoalLocal(Request $request)
    {
        $request->validate([
            'soal_ujian' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        $file = $request->file('soal_ujian');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('soal_ujian'), $filename);

        return response()->json([
            'status' => 'success',
            'filename' => $filename,
            'url' => url('soal_ujian/' . $filename)
        ]);
    }

    public function uploadrekapLocal(Request $request)
    {
        $request->validate([
            'nilai_excel' => 'required|mimes:xlsx|max:2048',
        ]);

        $file = $request->file('nilai_excel');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('nilai_excel'), $filename);

        return response()->json([
            'status' => 'success',
            'filename' => $filename,
            'url' => url('nilai_excel/' . $filename)
        ]);
    }


    public function upload_local_foto_profil(Request $request)
    {
        $request->validate([
            'file_upload' => 'required|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        $file = $request->file('file_upload');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('foto_dosen'), $filename);

        return response()->json([
            'status' => 'success',
            'filename' => $filename,
            'url' => url('foto_dosen/' . $filename)
        ]);
    }

    public function makul_diampu_dosen()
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Mata Kuliah Diampu";
        $parent_breadcrumb = "Mata Kuliah Diampu";
        $child_breadcrumb = "";
        return view('Dosen/makuldiampu/makuldiampu', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'session_nama_tahunakademik'));
    }

    public function input_nilai_khs()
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';

        $title = "Input Nilai Mata Kuliah";
        $parent_breadcrumb = "Mata Kuliah Diampu";
        $child_breadcrumb = "";
        return view('Dosen/inputnilaikhs/inputnilaikhs', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen'));
    }

    public function laporan_nilai_matkul()
    {
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';
        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';

        $title = "Laporan Nilai Per Mata Kuliah";
        $parent_breadcrumb = "Laporan";
        $child_breadcrumb = "Nilai Per Mata Kuliah";
        return view('Dosen/laporan/nilai_matkul', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen'));
    }

    public function cetak_laporan_nilai_matkul($id_kelas)
    {
        $title = "Cetak Laporan Nilai Per Mata Kuliah";
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        [$info, $data, $error] = $this->fetchLaporanNilaiMatkul($id_kelas);
        $pdf_url = url('dosen/cetak/laporan-nilai-matkul/' . $id_kelas . '/pdf');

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

    public function form_input_nilai_uts(Request $request)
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $id_kelas = $request->id_kelas;
        $title = "Form Input Nilai Mahasiswa";
        $parent_breadcrumb = "Mata Kuliah Diampu";
        $child_breadcrumb = "Form Input Nilai UTS";
        return view('Dosen/inputnilaikhs/form_inputnilaiuts', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'id_kelas'));
    }

    public function form_input_nilai_tugas(Request $request)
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $id_kelas = $request->id_kelas;
        $title = "Form Input Nilai Mahasiswa";
        $parent_breadcrumb = "Mata Kuliah Diampu";
        $child_breadcrumb = "Form Input Nilai Tugas";
        return view('Dosen/inputnilaikhs/form_inputnilaitugas', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'id_kelas'));
    }

    public function form_komposisi_nilai(Request $request)
    {
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';
        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $id_kelas = $request->id_kelas;

        $title = "Komposisi Nilai";
        $parent_breadcrumb = "Mata Kuliah Diampu";
        $child_breadcrumb = "Komposisi Nilai";

        return view('Dosen/inputnilaikhs/komposisinilai', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'id_kelas'));
    }
    public function form_input_nilai_uas(Request $request)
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $id_kelas = $request->id_kelas;
        $title = "Form Input Nilai Mahasiswa";
        $parent_breadcrumb = "Mata Kuliah Diampu";
        $child_breadcrumb = "Form Input Nilai UAS";
        return view('Dosen/inputnilaikhs/form_inputnilaiuas', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'id_kelas'));
    }


    public function berita_acara()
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Berita Acara";
        $parent_breadcrumb = "Berita Acara";
        $child_breadcrumb = "";
        return view('Dosen/beritaacara/beritaacara', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'session_nama_tahunakademik'));
    }

    public function berita_acara_ujian()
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Berita Acara Ujian";
        $parent_breadcrumb = "Berita Acara Ujian";
        $child_breadcrumb = "";
        return view('Dosen/beritaacaraujian/beritaacaraujian', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'session_nama_tahunakademik'));
    }

    public function presensi_mhs()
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Presensi Mahasiswa";
        $parent_breadcrumb = "Data Presensi";
        $child_breadcrumb = "";
        return view('Dosen/presensi_mhs/presensi_mhs', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'session_nama_tahunakademik'));
    }

    public function riwayat_mengajar()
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';

        $title = "Riwayat Mengajar";
        $parent_breadcrumb = "Data Riwayat Mengajar";
        $child_breadcrumb = "";
        return view('Dosen/riwayatmengajar/riwayatmengajar', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen'));
    }

    public function ganti_password()
    {
        $session_tahun = (Session::has('session_tahun')) ? $session_tahun = Session::get('session_tahun') :  '';

        $session_semester = (Session::has('session_semester')) ?  Session::get('session_semester') : '';
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';

        $title = "Akun Dosen";
        $parent_breadcrumb = "Pengaturan";
        $child_breadcrumb = "Ganti Password";
        return view('Dosen/pengaturan/gantipassword', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen'));
    }

    public function kerja_praktek_mhs()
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Mata Kuliah Diampu";
        $parent_breadcrumb = "Mata Kuliah Diampu";
        $child_breadcrumb = "";
        return view('Dosen/kerjapraktekskripsi/kerjapraktek', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'session_nama_tahunakademik'));
    }

    public function skripsi_mhs()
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Mata Kuliah Diampu";
        $parent_breadcrumb = "Mata Kuliah Diampu";
        $child_breadcrumb = "";
        return view('Dosen/kerjapraktekskripsi/skripsi', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'session_nama_tahunakademik'));
    }

    public function aktivitasmahasiswa()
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Aktivitas Mahasiswa";
        $parent_breadcrumb = "Aktivitas Mahasiswa";
        $child_breadcrumb = "";
        return view('Dosen/aktivitasmahasiswa', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'session_nama_tahunakademik'));
    }

    public function mbkmmahasiswa()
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "MBKM Mahasiswa";
        $parent_breadcrumb = "MBKM Mahasiswa";
        $child_breadcrumb = "";
        return view('Dosen/mbkmmahasiswa', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'session_nama_tahunakademik'));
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_pimpinan_prodi = (Session::has('id_dosen')) ? Session::get('pimpinan_prodi') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Pengajuan Cuti Mahasiswa";
        $parent_breadcrumb = "Pengajuan Cuti Mahasiswa";
        $child_breadcrumb = "";
        return view('Dosen/pengajuancutimahasiswa', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'session_pimpinan_prodi', 'session_nama_tahunakademik'));
    }

    public function datakuesionerdosen()
    {
        $session_id_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Aktivitas Mahasiswa";
        return view('Dosen/datakuesioner/datakuesionerdosen', compact('title', 'session_id_dosen', 'session_nama'));
    }

    public function pengajuan_ujian_dosen()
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Pengajuan Ujian";
        $parent_breadcrumb = "Pengajuan Ujian";
        $child_breadcrumb = "";
        return view('Dosen/pengajuanujian/pengajuanujian', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'session_nama_tahunakademik'));
    }

    public function profil()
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';


        $title = "Profil Dosen";
        $parent_breadcrumb = "Dosen";
        $child_breadcrumb = "View Profil";
        return view('Dosen/profil/profil', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'session_nama_tahunakademik'));
    }

    public function editprofil()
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
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Edit Profil Dosen";
        $parent_breadcrumb = "Profil";
        $child_breadcrumb = "-";
        return view('Dosen/profil/editprofil', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'session_nama_tahunakademik'));
    }
}
