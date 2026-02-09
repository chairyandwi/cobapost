<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PraKrsRekapExport;
use App\Exports\KhsSemesterSheet;
use App\Exports\KhsAllExport;
use Barryvdh\DomPDF\Facade\Pdf;
use ZipArchive;

class Akademik extends Controller
{

    public function index()
    {

        // Session::forget('session_tahun');
        // Session::forget('session_semester');
        // Session::forget('session_nama_tahunakademik');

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

        $title = "Akademik SIAKAD UP45";
        // return view('beranda', compact('title'));
        return view('beranda', compact('title', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nama'));
    }

    public function make_session(Request $request)
    {
        Session::put('session_tahun', $request->tahun);
        Session::put('session_semester', $request->semester);
        Session::put('session_nama_tahunakademik', $request->tahun_ajaran);

        return true;
    }

    public function getsession_ta()
    {
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        $ket = 'Tahun Akademik Aktif saat ini ' . $session_nama_tahunakademik;
        return response()->json(array('ket' => $ket), 200);

        // return response()->json(['ket' => $ket]);
    }

    public function berita_acara($a)
    {
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_dosen = isset($a) ? $a : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Berita Acara";
        $parent_breadcrumb = "Berita Acara";
        $child_breadcrumb = "";
        return view('Akademik/beritaacara/beritaacara', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_kode_dosen'));
    }

    public function rekap_berita_acara()
    {
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Berita Acara";
        $parent_breadcrumb = "Rekap Berita Acara";
        $child_breadcrumb = "";
        return view('Akademik/beritaacara/rekap_beritaacara', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }

    public function daftardosen()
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

        $title = "Daftar Dosen";
        $parent_breadcrumb = "Berita Acara Ujian Dosen Pengampu";
        $child_breadcrumb = "";

        return view('Akademik/beritaacara/daftardosen', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }

    public function berita_acara_ujian($a)
    {
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_kode_dosen = isset($a) ? $a : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Berita Acara";
        $parent_breadcrumb = "Berita Acara Ujian";
        $child_breadcrumb = "";
        return view('Akademik/beritaacaraujian/beritaacaraujian', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_kode_dosen'));
    }

    public function daftardosen_ba_ujian()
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

        $title = "Daftar Dosen";
        $parent_breadcrumb = "Berita Acara Dosen Pengampu";
        $child_breadcrumb = "";

        return view('Akademik/beritaacaraujian/daftardosen', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }

    public function tahunajaran()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Tahun Akademik";
        return view('Akademik/master/tahunakademik', compact('title', 'session_nama'));
    }
    public function nilaimahasiswa()
    {
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Data Transkip Nilai";
        return view('Akademik/mahasiswa/nilaimahasiswa', compact('title', 'session_nama_tahunakademik'));
    }

    public function kegiatanakademik()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/kegiatanakademik', compact('title', 'session_nama'));
    }

    public function aturankuesioner()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/aturankuesioner', compact('title', 'session_nama'));
    }
    public function aturaninputnilai()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/aturaninputnilai', compact('title', 'session_nama'));
    }

    public function fakultas()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/fakultas', compact('title', 'session_nama'));
    }
    public function programstudi()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/programstudi', compact('title', 'session_nama'));
    }
    public function kurikulum()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/kurikulum', compact('title', 'session_nama'));
    }

    public function kalenderakademik()
    {

        if (Session::has('nama')) {
            $session_nama = Session::get('nama');
        } else {
            $session_nama = '';
        }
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

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/kalenderakademik', compact('title', 'session_nama', 'session_tahun', 'session_semester'));
    }
    public function matakuliah()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/matakuliah', compact('title', 'session_nama'));
    }
    public function dosen()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/dosen', compact('title'));
    }
    public function passworddosen()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/password_dosen', compact('title', 'session_nama'));
    }
    public function beban_sks_dosen()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/bebandosen', compact('title', 'session_nama'));
    }
    public function periode_yudisium()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/periode_yudisium', compact('title', 'session_nama'));
    }
    public function mahasiswa()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/mahasiswa/daftarmahasiswa', compact('title'));
    }
    public function aktivitas_akademik()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/mahasiswa/aktivitasakademik', compact('title'));
    }
    public function validasi_mahasiswa()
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

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/mahasiswa/validasimahasiswa', compact('title', 'session_semester', 'session_tahun'));
    }
    public function passwordmahasiswa()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/mahasiswa/passwordmahasiswa', compact('title'));
    }
    public function registrasi()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/registrasi', compact('title'));
    }
    public function registrasipmb()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/registrasipmb', compact('title'));
    }
    public function herregistrasi()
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

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/herregistrasi', compact('title', 'session_nama_tahunakademik', 'session_tahun', 'session_semester'));
    }
    public function user()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/pengaturan/user', compact('title', 'session_nama'));
    }

    public function makul_prasyarat()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Mata Kuliah Prasyarat";
        $parent_breadcrumb = "Data Matakuliah";
        $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Akademik/matakuliah/makulprasyarat', compact('title', 'session_nama', 'parent_breadcrumb', 'child_breadcrumb'));
    }

    public function makul_konversi()
    {

        $title = "Mata Kuliah Konversi";
        $parent_breadcrumb = "Data Matakuliah";
        $child_breadcrumb = "Matakuliah Konversi";
        return view('Akademik/matakuliah/makulkonversi', compact('title', 'parent_breadcrumb', 'child_breadcrumb'));
    }

    public function konversi_krs_transkrip()
    {
        $title = "Konversi KRS & Transkrip";
        $parent_breadcrumb = "Data Matakuliah";
        $child_breadcrumb = "Konversi KRS & Transkrip";
        return view('Akademik/matakuliah/konversi_krs_transkrip', compact('title', 'parent_breadcrumb', 'child_breadcrumb'));
    }
    public function makul_penawaran()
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


        $title = "Mata Kuliah Penawaran";
        $parent_breadcrumb = "Data Matakuliah";
        $child_breadcrumb = "Mata Kuliah Penawaran";
        return view('Akademik/matakuliah/makulpenawaran', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan', 'session_nama_tahunakademik'));
    }

    public function inputnilaikhs()
    {
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "Nilai Hasil Studi";
        $parent_breadcrumb = "Data Matakuliah";
        $child_breadcrumb = "Input Nilai KHS";
        return view('Akademik/matakuliah/inputnilaikhs', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_nama_tahunakademik'));
    }

    public function importdatapmb()
    {

        $title = "Import Data PMB";
        $parent_breadcrumb = "Data Calon Mahasiswa";
        $child_breadcrumb = "Import Data PMB";
        return view('Akademik/calonmhsbaru/importdatapmb', compact('title', 'parent_breadcrumb', 'child_breadcrumb'));
    }

    public function tambahcalonmhs()
    {

        $title = "Import Data PMB";
        $parent_breadcrumb = "Data Calon Mahasiswa";
        $child_breadcrumb = "Import Data PMB";
        return view('Akademik/calonmhsbaru/tambahcalonmhs', compact('title', 'parent_breadcrumb', 'child_breadcrumb'));
    }

    public function lap_ipkmahasiswa()
    {

        $title = "Laporan IPK Mahasiswa";
        $parent_breadcrumb = "Laporan";
        $child_breadcrumb = "IPK Mahasiswa";



        return view('Akademik/laporan/ipkmahasiswa', compact('title', 'parent_breadcrumb', 'child_breadcrumb'));
    }
    public function lap_nilai_matkul()
    {
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $title = "Laporan Nilai Per Mata Kuliah";
        $parent_breadcrumb = "Laporan";
        $child_breadcrumb = "Nilai Per Mata Kuliah";

        return view('Akademik/laporan/nilai_matkul', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester'));
    }

    public function lap_detailipkmhs($id)
    {
        // $tahun = $b;
        // $semester = $c;
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $kode_prodi = $id;
        $title = "Detail IPK Mahasiswa";
        $parent_breadcrumb = "Laporan";
        $child_breadcrumb = "IPK Mahasiswa";



        return view('Akademik/laporan/detail_ipkmhs', compact('kode_prodi', 'title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester'));
    }

    public function lap_herregistrasi()
    {

        $title = "Laporan Her Registrasi Mahasiswa";
        $parent_breadcrumb = "Laporan";
        $child_breadcrumb = "Her Registrasi";
        return view('Akademik/laporan/herregistrasi', compact('title', 'parent_breadcrumb', 'child_breadcrumb'));
    }

    public function lap_terancam_do()
    {
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $title = "Laporan Terancam DO";
        $parent_breadcrumb = "Laporan";
        $child_breadcrumb = "Terancam DO";
        return view('Akademik/laporan/terancam_do', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester'));
    }

    public function perkuliahan_prakrs()
    {
        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';

        $title = "PRA KRS";
        $parent_breadcrumb = "Perkuliahan";
        $child_breadcrumb = "PRA KRS";

        return view('Akademik/perkuliahan/prakrs_rekap', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }

    public function export_prakrs_excel(Request $request)
    {
        $request->validate([
            'tahun' => 'required',
            'semester' => 'required',
            'kode_prodi' => 'required',
        ]);

        $token = Session::get('token');
        $userlogin = Session::get('username');
        if (!$token || !$userlogin) {
            abort(401, 'Token login tidak ditemukan. Silakan login ulang.');
        }

        $headers = [
            'Authorization' => 'Bearer ' . $token,
            'username' => $userlogin
        ];

        $rekapResponse = Http::withHeaders($headers)->get(config('setting.second_url') . 'akademik/pra-krs/rekap', [
            'tahun' => $request->tahun,
            'semester' => $request->semester,
            'kode_prodi' => $request->kode_prodi,
        ]);

        if (!$rekapResponse->ok()) {
            abort(502, 'Gagal mengambil data rekap PRA KRS.');
        }

        $rekap = $rekapResponse->json();
        if (!is_array($rekap)) {
            abort(500, 'Format data rekap tidak valid.');
        }

        $prodiResponse = Http::withHeaders($headers)->get(config('setting.second_url') . 'akademik/tampilprogramstudi');
        $fakultasResponse = Http::withHeaders($headers)->get(config('setting.second_url') . 'akademik/tampilfakultas');
        $tahunResponse = Http::withHeaders($headers)->get(config('setting.second_url') . 'akademik/tampil-tahunajaran');

        $prodiList = $prodiResponse->ok() && is_array($prodiResponse->json()) ? $prodiResponse->json() : [];
        $fakultasList = $fakultasResponse->ok() && is_array($fakultasResponse->json()) ? $fakultasResponse->json() : [];
        $tahunList = $tahunResponse->ok() && is_array($tahunResponse->json()) ? $tahunResponse->json() : [];

        $prodiMap = [];
        $prodiFakultasMap = [];
        foreach ($prodiList as $item) {
            $prodiMap[$item['kode_program_studi']] = $item['nama_program_studi'] ?? $item['kode_program_studi'];
            $prodiFakultasMap[$item['kode_program_studi']] = $item['kode_fakultas'] ?? '';
        }

        $fakultasMap = [];
        foreach ($fakultasList as $item) {
            $fakultasMap[$item['kode_fakultas']] = $item['nama_fakultas'] ?? '';
        }

        $tahunAkademik = $request->tahun;
        foreach ($tahunList as $row) {
            if (($row['tahun'] ?? null) == $request->tahun) {
                $tahunAkademik = $row['tahun_akademik'] ?? $tahunAkademik;
                break;
            }
        }

        $semesterText = ($request->semester == '1') ? 'Semester Ganjil' : 'Semester Genap';
        $semesterLabel = $semesterText . ' ' . $tahunAkademik;

        $kodeProdi = $request->kode_prodi;
        $prodiLabel = $prodiMap[$kodeProdi] ?? $kodeProdi;
        $kodeFakultas = $prodiFakultasMap[$kodeProdi] ?? '';
        $namaFakultas = $fakultasMap[$kodeFakultas] ?? '';

        $rows = [];
        $no = 1;
        foreach ($rekap as $item) {
            $prodiNama = $prodiMap[$item['kode_program_studi'] ?? ''] ?? ($item['kode_program_studi'] ?? '');
            $rows[] = [
                $no++,
                $item['kode_matakuliah'] ?? '',
                $item['nama_matakuliah'] ?? '',
                $item['nama_kelas'] ?? '-',
                $prodiNama,
                $item['smt_matakuliah'] ?? '',
                $item['sks_matakuliah'] ?? '',
                $item['jumlah_minat'] ?? 0,
            ];
        }

        $meta = [
            'nama_fakultas' => $namaFakultas,
            'semester_label' => $semesterLabel,
            'prodi_label' => $prodiLabel,
        ];

        $filename = 'rekap_pra_krs_' . $request->tahun . '_' . $request->semester . '.xlsx';
        return Excel::download(new PraKrsRekapExport($rows, $meta), $filename);
    }

    public function daftarhadirkuliah()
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
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';


        $title = "Daftar Hadir Kuliah";
        $parent_breadcrumb = "Perkuliahan";
        $child_breadcrumb = "Daftar Hadir Kuliah";
        return view('Akademik/printout/daftarhadirkuliah', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_kode_fakultas', 'session_nama_tahunakademik'));
    }

    public function daftarhadirujian()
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
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';


        $title = "Daftar Hadir Kuliah";
        $parent_breadcrumb = "Perkuliahan";
        $child_breadcrumb = "Daftar Hadir Kuliah";

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/printout/daftarhadirujian', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_nama_tahunakademik', 'session_semester', 'session_kode_fakultas', 'session_nama_tahunakademik'));
    }

    public function kartuujian()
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


        $title = "Daftar Hadir Kuliah";
        $parent_breadcrumb = "Perkuliahan";
        $child_breadcrumb = "Daftar Hadir Kuliah";

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/printout/kartuujian', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_kode_fakultas'));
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
        // $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';


        $title = "Kartu Hasil Studi";
        $parent_breadcrumb = "Kartu Hasil Studi";
        $child_breadcrumb = "KHS Mahasiswa";

        return view('Akademik/printout/kartuhasilstudi', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }
    public function dosenwali()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/dosenwali', compact('title'));
    }
    public function kewarganegaraan()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/laporan/kewarganegaraan', compact('title'));
    }
    public function dispensasi()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/laporan/dispensasi', compact('title'));
    }

    public function forminputcamaba($id)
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
        // if (Session::has('session_kode_fakultas')) {
        //     $session_kode_fakultas = Session::get('session_kode_fakultas');
        // } else {
        //     $session_kode_fakultas = '';
        // }
        $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $kode_prodi = $id;
        $title = "Form Input Calon Mahasiswa";
        $parent_breadcrumb = "Data Camaba";
        $child_breadcrumb = "Calon Mahasiswa";



        return view('Akademik/calonmhsbaru/inputcamaba', compact('kode_prodi', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_kode_fakultas', 'title', 'parent_breadcrumb', 'child_breadcrumb'));
    }

    public function transkipnilai()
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


        $title = "Daftar Hadir Kuliah";
        $parent_breadcrumb = "Perkuliahan";
        $child_breadcrumb = "Daftar Hadir Kuliah";

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/printout/transkipnilai', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }

    public function transkipict()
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


        $title = "Daftar Hadir Kuliah";
        $parent_breadcrumb = "Perkuliahan";
        $child_breadcrumb = "Daftar Hadir Kuliah";

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/printout/transkipict', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }
    public function transkipictdetail($nim)
    {
        $title = "Detail Transkip ICT";
        $parent_breadcrumb = "Ijazah/Transkrip";
        $child_breadcrumb = "Detail Transkip ICT";
        return view('Akademik/printout/transkipict_detail', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'nim'));
    }

    public function transkipakademik()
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


        $title = "Daftar Hadir Kuliah";
        $parent_breadcrumb = "Perkuliahan";
        $child_breadcrumb = "Daftar Hadir Kuliah";

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/printout/transkipakademik', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }


    public function cetaktahunajaran()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/cetak/cetaktahunajaran', compact('title'));
    }

    public function uploadttdkaprodiLocal(Request $request)
    {
        $request->validate([
            'ttd_kaprodi' => 'required|mimes:png,jpg,jpeg|max:5120',
        ]);

        $file = $request->file('ttd_kaprodi');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('ttd_prodi/ttd_kaprodi'), $filename);

        return response()->json([
            'status' => 'success',
            'filename' => $filename,
            'url' => url('ttd_prodi/ttd_kaprodi/' . $filename)
        ]);
    }

    public function cetaktranskipakademik($a)
    {
        $nim = $a;

        $title = "Cetak Transkip Akademik";
        return view('Akademik/cetak/cetaktranskipakademik', compact('title', 'nim'));
    }
    public function cetaktranskipict($a)
    {
        $nim = $a;

        $title = "Cetak Transkip ICT";
        return view('Akademik/cetak/cetaktranskipict', compact('title', 'nim'));
    }
    public function cetaktranskipakademikinggris($a)
    {
        $nim = $a;

        $title = "Cetak KRS";
        return view('Akademik/cetak/cetaktranskipakademikinggris', compact('title', 'nim'));
    }
    public function cetakdaftarhadirkuliah($id_tawar)
    {
        $id_tawar = $id_tawar;

        $title = "Cetak Daftar Hadir Kuliah";
        return view('Akademik/cetak/cetakdaftarhadirkuliah', compact('title', 'id_tawar'));
    }
    public function cetakdaftarhadirujian($id_tawar)
    {
        $id_tawar = $id_tawar;

        $title = "Cetak KRS";
        return view('Akademik/cetak/cetakdaftarhadirujian', compact('title', 'id_tawar'));
    }
    public function cetakkartuujian($nim, $tahun, $semester)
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
        $nim = $nim;

        $title = "Cetak KRS";
        return view('Akademik/cetak/cetakkartuujian', compact('title', 'nim', 'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }
    public function cetakkartuujianakhir($nim, $tahun, $semester)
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
        $nim = $nim;

        $title = "Cetak KRS";
        return view('Akademik/cetak/cetakkartuujianakhir', compact('title', 'nim', 'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }
    public function cetakkartuhasilstudi($nim, $tahun, $semester)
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
        $nim = $nim;

        $title = "Cetak Kartu Hasil Studi";
        return view('Akademik/cetak/cetakkartuhasilstudi', compact('title', 'nim', 'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }
    public function cetaktranskipnilai($a)
    {
        $nim = $a;

        $title = "Cetak Transkip Nilai";
        return view('Akademik/cetak/cetaktranskipnilai', compact('title', 'nim'));
    }
    public function cetak_laporan_nilai_matkul($id_kelas)
    {
        $title = "Cetak Laporan Nilai Per Mata Kuliah";
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        [$info, $data, $error] = $this->fetchLaporanNilaiMatkul($id_kelas);
        $pdf_url = url('akademik/cetak/laporan-nilai-matkul/' . $id_kelas . '/pdf');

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

    public function cetak_laporan_terancam_do_pdf(Request $request)
    {
        $tahun = $request->query('tahun');
        $semester = $request->query('semester');
        $title = "Laporan Terancam DO";
        [$data, $error] = $this->fetchLaporanTerancamDo($tahun, $semester);
        $tanggal_cetak = date('Y-m-d');
        $periode_label = ($tahun && $semester) ? $tahun . ' / ' . $semester : '-';

        $pdf = Pdf::loadView('Akademik/cetak/cetaklaporanterancamdo', compact('title', 'data', 'tanggal_cetak', 'periode_label', 'error'))
            ->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan_Terancam_DO.pdf');
    }


    private function fetchLaporanTerancamDo($tahun, $semester)
    {
        $token = Session::get('token');
        $username = Session::get('username');
        $data = [];
        $error = null;

        if (!$token || !$username) {
            return [$data, 'Token login tidak ditemukan. Silakan login ulang.'];
        }

        $headers = [
            "Authorization" => "Bearer " . $token,
            "username" => $username
        ];

        $resp = Http::withHeaders($headers)->get(config('setting.second_url') . "akademik/laporan-terancam-do", [
            'tahun' => $tahun,
            'semester' => $semester
        ]);

        if ($resp->ok()) {
            $payload = $resp->json();
            if (is_array($payload)) {
                $data = $payload;
            }
        } else {
            $error = 'Gagal mengambil data laporan.';
        }

        return [$data, $error];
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
    public function daftarmaba()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/calonmhsbaru/daftarmaba', compact('title'));
    }
    public function mahasiswalulusan()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/calonmhsbaru/mahasiswalulusan', compact('title'));
    }
    public function gantipassword()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/pengaturan/gantipassword', compact('title'));
    }
    public function cetakkrs($a, $b, $c)
    {
        // function tgl_indo($tanggal)
        // {
        //     $bulan = array(
        //         1 =>   'Januari',
        //         'Februari',
        //         'Maret',
        //         'April',
        //         'Mei',
        //         'Juni',
        //         'Juli',
        //         'Agustus',
        //         'September',
        //         'Oktober',
        //         'November',
        //         'Desember'
        //     );
        //     $pecahkan = explode('-', $tanggal);

        //     return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
        // }
        $nim = $a;
        $tahun = $b;
        $semester = $c;

        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        $tgl = date('d F Y');

        $title = "Cetak KRS";
        return view('Akademik/cetak/cetakkrs', compact('title', 'nim', 'semester', 'tahun', 'session_nama_tahunakademik', 'tgl'));
    }

    public function cetak_revisikrs($a, $b, $c)
    {

        $nim = $a;
        $tahun = $b;
        $semester = $c;

        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        $tgl = date('d F Y');

        $title = "Cetak KRS";
        return view('Akademik/cetak/cetak_revisikrs', compact('title', 'nim', 'semester', 'tahun', 'session_nama_tahunakademik', 'tgl'));
    }

    public function cetakkhs($a, $b, $c, $d)
    {
        $nim = $a;
        $tahun = $b;
        $semester = $c;
        $id_her = $d;

        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        $tgl = date('d F Y');

        $title = "Cetak KHS";
        return view('Akademik/cetak/cetakkhs_mhs', compact('title', 'nim', 'semester', 'tahun', 'session_nama_tahunakademik', 'tgl', 'id_her'));
    }

    public function cetakkhs_all($a)
    {
        $nim = $a;
        $tgl = date('d F Y');
        $title = "Cetak KHS Semua Semester";
        return view('Akademik/cetak/cetakkhs_mhs_all', compact('title', 'nim', 'tgl'));
    }

    public function cetakkhs_excel($a, $b, $c, $d = null)
    {
        $nim = $a;
        $tahun = $b;
        $semester = $c;
        $id_her = $d;

        $headers = [
            "Authorization" => "Bearer " . Session::get('token'),
            "username" => Session::get('username')
        ];

        $mhsResp = Http::withHeaders($headers)->post(config('setting.second_url') . "akademik/get-mhs", [
            'nim' => $nim
        ]);
        $mhs = $mhsResp->ok() ? $mhsResp->json() : [];

        $khsResp = Http::withHeaders($headers)->post(config('setting.second_url') . "akademik/cetak-khs", [
            'nim' => $nim,
            'tahun' => $tahun,
            'semester' => $semester,
            'id_her' => $id_her
        ]);
        $rows = $khsResp->ok() && is_array($khsResp->json()) ? $khsResp->json() : [];

        $summary = $this->buildKhsSummary($rows);
        $semesterLabel = $this->semesterLabel($tahun, $semester);
        $meta = [
            'semester_label' => $semesterLabel,
            'tanggal' => $this->formatTanggalIndo(date('Y-m-d'))
        ];

        $data = [
            'mhs' => $mhs,
            'rows' => $rows,
            'summary' => $summary,
            'meta' => $meta
        ];

        $filename = 'khs_' . $nim . '_' . $tahun . '_' . $semester . '.xlsx';
        return Excel::download(new KhsSemesterSheet($data, $semesterLabel), $filename);
    }

    public function cetakkhs_all_excel($a)
    {
        $nim = $a;
        $headers = [
            "Authorization" => "Bearer " . Session::get('token'),
            "username" => Session::get('username')
        ];

        $mhsResp = Http::withHeaders($headers)->post(config('setting.second_url') . "akademik/get-mhs", [
            'nim' => $nim
        ]);
        $mhs = $mhsResp->ok() ? $mhsResp->json() : [];

        $listResp = Http::withHeaders($headers)->get(config('setting.second_url') . "mahasiswa/select-khs", [
            'nim' => $nim
        ]);
        $list = $listResp->ok() && is_array($listResp->json()) ? $listResp->json() : [];

        usort($list, function ($a, $b) {
            if (($a['tahun'] ?? 0) == ($b['tahun'] ?? 0)) {
                return (int) ($a['semester'] ?? 0) <=> (int) ($b['semester'] ?? 0);
            }
            return (int) ($a['tahun'] ?? 0) <=> (int) ($b['tahun'] ?? 0);
        });

        $sections = [];
        foreach ($list as $item) {
            $tahun = $item['tahun'] ?? '';
            $semester = $item['semester'] ?? '';
            $idHer = $item['id_heregistrasi'] ?? null;

            $khsResp = Http::withHeaders($headers)->post(config('setting.second_url') . "akademik/cetak-khs", [
                'nim' => $nim,
                'tahun' => $tahun,
                'semester' => $semester,
                'id_her' => $idHer
            ]);
            $rows = $khsResp->ok() && is_array($khsResp->json()) ? $khsResp->json() : [];

            $summary = $this->buildKhsSummary($rows);
            $semesterLabel = $this->semesterLabel($tahun, $semester);
            $meta = [
                'semester_label' => $semesterLabel,
                'tanggal' => $this->formatTanggalIndo(date('Y-m-d'))
            ];

            $sections[] = [
                'mhs' => $mhs,
                'rows' => $rows,
                'summary' => $summary,
                'meta' => $meta
            ];
        }

        $filename = 'khs_all_' . $nim . '.xlsx';
        return Excel::download(new KhsAllExport($sections), $filename);
    }

    private function buildKhsSummary(array $rows): array
    {
        $totalSks = 0;
        $totalBobot = 0;
        $totalNilai = 0;
        foreach ($rows as $row) {
            $sks = (float) ($row['sks'] ?? 0);
            $nilaiAngka = (float) ($row['nilai_akhir_angka'] ?? 0);
            $totalSks += $sks;
            $totalBobot += $nilaiAngka * $sks;
            $totalNilai += (float) ($row['total_nilai'] ?? 0);
        }
        $ip = $totalSks > 0 ? ($totalNilai / $totalSks) : 0;
        return [
            'total_sks' => $totalSks,
            'total_bobot' => $totalBobot,
            'ip' => $ip,
            'batas_sks' => $this->batasSksDariIps($ip),
        ];
    }

    private function batasSksDariIps(float $ips): int
    {
        if ($ips >= 3.00) {
            return 24;
        }
        if ($ips >= 2.50) {
            return 21;
        }
        if ($ips >= 2.00) {
            return 18;
        }
        if ($ips >= 1.50) {
            return 15;
        }
        return 12;
    }

    private function semesterLabel($tahun, $semester): string
    {
        $smt = ((string) $semester === '1') ? 'Ganjil' : 'Genap';
        $tahun = (int) $tahun;
        $tahunAk = $tahun > 0 ? ($tahun . '/' . ($tahun + 1)) : '';
        return trim('Semester ' . $smt . ' ' . $tahunAk);
    }

    private function formatTanggalIndo(string $tanggal): string
    {
        $bulan = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $parts = explode('-', $tanggal);
        if (count($parts) !== 3) {
            return $tanggal;
        }
        return $parts[2] . ' ' . ($bulan[$parts[1]] ?? $parts[1]) . ' ' . $parts[0];
    }
    public function editmaba($id_camaba)
    {
        $id_camaba = $id_camaba;

        $title = "Akademik SIAKAD UP45";
        $parent_breadcrumb = "Mahasiswa Baru";
        $child_breadcrumb = "Form Ubah Data Calon Mahasiswa Baru";
        return view('Akademik/calonmhsbaru/editmaba', compact('title', 'id_camaba', 'parent_breadcrumb', 'child_breadcrumb'));
    }

    public function inputnilaimahasiswa($id, $kode_program_studi)
    {
        $nim = $id;
        $kode_program_studi = $kode_program_studi;
        $title = "Form Input Calon Mahasiswa";
        $parent_breadcrumb = "Data Camaba";
        $child_breadcrumb = "Calon Mahasiswa";



        return view('Akademik/mahasiswa/inputnilaimahasiswa', compact('nim', 'kode_program_studi', 'title', 'parent_breadcrumb', 'child_breadcrumb'));
    }
    public function jamakcetakdaftarhadirkuliah($id_tawar)
    {
        $id_tawar = $id_tawar;

        $title = "Cetak Daftar Hadir Kuliah";
        return view('Akademik/cetak/jamakcetakdaftarhadirkuliah', compact('title', 'id_tawar'));
    }
    public function jamakcetakdaftarhadirujian($id_tawar)
    {
        $id_tawar = $id_tawar;

        $title = "Cetak Daftar Hadir Ujian";
        return view('Akademik/cetak/jamakcetakdaftarhadirujian', compact('title', 'id_tawar'));
    }
    public function jamakcetakkartuujian($nim, $tahun, $semester)
    {
        $nim = $nim;
        $tahun = $tahun;
        $semester = $semester;

        $title = "KARTU UJIAN";
        return view('Akademik/cetak/jamakcetakkartuujian', compact('title', 'nim', 'tahun', 'semester'));
    }
    public function jamakcetakkrsmahasiswa($nim, $tahun, $semester)
    {
        $nim = $nim;
        $tahun = $tahun;
        $semester = $semester;

        $title = "KARTU RENCANA STUDI";
        return view('Akademik/cetak/jamakcetakkrsmahasiswa', compact('title', 'nim', 'tahun', 'semester'));
    }

    public function krsmahasiswa()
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


        $title = "KARTU HASIL STUDI";
        $parent_breadcrumb = "Perkuliahan";
        $child_breadcrumb = "KARTU HASIL STUDI";

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/printout/krsmahasiswa', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_kode_fakultas'));
    }
    public function cetakkrsmahasiswa($nim, $tahun, $semester)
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
        $nim = $nim;
        $tahun = $tahun;
        $semester = $semester;

        $title = "Cetak KRS";
        return view('Akademik/cetak/cetakkrsmahasiswa', compact('title', 'nim', 'tahun', 'semester',  'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }
    public function jamakcetakkartuhasilstudi($nim, $tahun, $semester)
    {
        $nim = $nim;
        $tahun = $tahun;
        $semester = $semester;

        $title = "KARTU RENCANA STUDI";
        return view('Akademik/cetak/jamakcetakkartuhasilstudi', compact('title', 'nim', 'tahun', 'semester'));
    }

    public function cetakberitaacara($a)
    {
        $id_kelas = $a;

        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        $tgl = date('d F Y');

        $title = "Cetak Berita Acara";
        return view('Akademik/cetak/cetakberitaacara', compact('title', 'id_kelas', 'session_nama_tahunakademik', 'tgl'));
    }

    public function cetakberitaacaraujian($id)
    {
        $id_ba_ujian = $id;
        // $id_kelas = $b;
        // $jenis_ujian = 'UTS/UAS';

        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        $tgl = date('d F Y');

        $title = "Cetak Berita Acara Ujian";
        return view('Akademik/cetak/cetakberitaacaraujian', compact('title', 'id_ba_ujian', 'session_nama_tahunakademik', 'tgl'));
    }

    public function cetakpresensi($a)
    {
        $id_kelas = $a;

        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        $tgl = date('d F Y');

        $title = "Cetak Presensi";
        return view('Akademik/cetak/cetakpresensi', compact('title', 'id_kelas', 'session_nama_tahunakademik', 'tgl'));
    }
    public function data_dosenwali()
    {

        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        // $session_kode_fakultas = (Session::has('kode_fakultas')) ? Session::get('kode_fakultas') : '';
        $session_jabatan = (Session::has('jabatan')) ? Session::get('jabatan') : '';

        $title = "Daftar Dosen Wali";
        return view('Akademik/master/dosenwali', compact('title', 'session_tahun', 'session_semester', 'session_jabatan'));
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
        // $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        // $session_tipe = (Session::has('tipe')) ? Session::get('tipe') : '';
        // $session_kode_dosen = (Session::has('id_dosen')) ? Session::get('id_dosen') : '';

        $title = "Input Nilai Mata Kuliah";
        $parent_breadcrumb = "Mata Kuliah Diampu";
        $child_breadcrumb = "";
        return view('Akademik/matakuliah/inputnilaikhs/inputnilaikhs', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester'));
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
        return view('Akademik/matakuliah/inputnilaikhs/form_inputnilaiuts', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'id_kelas'));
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
        return view('Akademik/matakuliah/inputnilaikhs/form_inputnilaiuas', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'id_kelas'));
    }
    public function kerja_praktek()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/kerjapraktekskripsi/pengajuankerjapraktek', compact('title'));
    }
    public function skripsi()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/kerjapraktekskripsi/pengajuanskripsi', compact('title'));
    }
    public function aktivitas_mahasiswa()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/aktivitasmahasiswa', compact('title'));
    }
    public function mbkm_mahasiswa()
    {

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/mbkm', compact('title'));
    }
    public function daftaryudisium(Request $request)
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
        if (Session::has('session_kode_program_studi')) {
            $session_kode_program_studi = Session::get('session_kode_program_studi');
        } else {
            $session_kode_program_studi = '';
        }
        $session_nim = (Session::has('username')) ? Session::get('username') : '';

        $title = "Daftar Yudisium";
        $parent_breadcrumb = "Daftar Yudisium";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Akademik/datayudisium/daftaryudisium', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_program_studi'));
    }
    public function penomorandokumen(Request $request)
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
        if (Session::has('session_kode_program_studi')) {
            $session_kode_program_studi = Session::get('session_kode_program_studi');
        } else {
            $session_kode_program_studi = '';
        }
        $session_nim = (Session::has('username')) ? Session::get('username') : '';

        $title = "Daftar Yudisium";
        $parent_breadcrumb = "Daftar Yudisium";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Akademik/datayudisium/penomorandokumen', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_program_studi'));
    }
    public function penomoranijazah(Request $request)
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
        if (Session::has('session_kode_program_studi')) {
            $session_kode_program_studi = Session::get('session_kode_program_studi');
        } else {
            $session_kode_program_studi = '';
        }
        $session_nim = (Session::has('username')) ? Session::get('username') : '';

        $title = "Data Penomoran Ijazah";
        $parent_breadcrumb = "Data Penomoran Ijazah";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Akademik/ijazah/penomoranijazah', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_program_studi'));
    }
    public function penomoranyudisium(Request $request)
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
        if (Session::has('session_kode_program_studi')) {
            $session_kode_program_studi = Session::get('session_kode_program_studi');
        } else {
            $session_kode_program_studi = '';
        }
        $session_nim = (Session::has('username')) ? Session::get('username') : '';

        $title = "Data Penomoran Yudisium";
        $parent_breadcrumb = "Data Penomoran Yudisium";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Akademik/ijazah/penomoranyudisium', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_program_studi'));
    }
    public function penomorantranskrip(Request $request)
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
        if (Session::has('session_kode_program_studi')) {
            $session_kode_program_studi = Session::get('session_kode_program_studi');
        } else {
            $session_kode_program_studi = '';
        }
        $session_nim = (Session::has('username')) ? Session::get('username') : '';

        $title = "Data Penomoran Transkrip";
        $parent_breadcrumb = "Data Penomoran Transkrip";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Akademik/ijazah/penomorantranskrip', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_program_studi'));
    }

    public function pertanyaandosen()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/pertanyaandosen', compact('title', 'session_nama'));
    }
    public function pertanyaanuniv()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/master/pertanyaanuniv', compact('title', 'session_nama'));
    }

    public function datakuesionerdosen()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/datakuesioner/datakuesionerdosen', compact('title', 'session_nama'));
    }
    public function datakuesioneruniv()
    {
        $session_nama = (Session::has('nama')) ? Session::get('nama') : '';

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/datakuesioner/datakuesioneruniv', compact('title', 'session_nama'));
    }

    public function listkuesionerdosen(Request $request)
    {
        $id_tawar = $request->id_tawar;
        $title = "List Kuesioner Dosen";
        $parent_breadcrumb = "Kuesioner";
        $child_breadcrumb = "List Kuesioner Dosen";
        return view('Akademik/datakuesioner/listkuesionerdosen', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'id_tawar'));
    }

    public function listkuesioneruniv(Request $request)
    {
        $nim = $request->nim;
        $title = "List Kuesioner Universitas";
        $parent_breadcrumb = "Kuesioner";
        $child_breadcrumb = "List Kuesioner Universitas";
        return view('Akademik/datakuesioner/listkuesioneruniv', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'nim'));
    }
    public function validasi_herregistrasi()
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

        $title = "Akademik SIAKAD UP45";
        return view('Akademik/validasiherregistrasi', compact('title', 'session_nama_tahunakademik', 'session_tahun', 'session_semester'));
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
        return view('Akademik/pengajuanujian/pengajuanujian', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_tipe', 'session_kode_dosen', 'session_nama_tahunakademik'));
    }
    public function download_soalujian($filename)
    {
        $filePath = 'storage/soal_ujian/' . $filename;

        if (!Storage::exists($filePath)) {
            abort(404, 'File tidak ditemukan.');
        }

        $tipe = Session::get('tipe');
        if (!in_array($tipe, ['Pegawai', 'Dosen'], true)) {
            abort(403, 'Anda tidak punya akses.');
        }

        // Rename nama file jika ingin friendly (opsional)
        $customName = 'Soal_Ujian_' . Str::slug(pathinfo($filename, PATHINFO_FILENAME)) . '.' . pathinfo($filename, PATHINFO_EXTENSION);

        // Logging (opsional)
        Log::info('File soal diunduh oleh ' . Session::get('username') . ': ' . $filename);

        // Kembalikan respons download
        return Storage::download($filePath, $customName);
    }
    public function download_berkas_mbkm($filename)
    {
        $filePath = 'storage/berkas_kegiatan/' . $filename;

        if (!Storage::exists($filePath)) {
            abort(404, 'File tidak ditemukan.');
        }

        $tipe = Session::get('tipe');
        if (!in_array($tipe, ['Pegawai', 'Dosen'], true)) {
            abort(403, 'Anda tidak punya akses.');
        }

        // Rename nama file jika ingin friendly (opsional)
        $customName = 'Berkas_MBKM_' . Str::slug(pathinfo($filename, PATHINFO_FILENAME)) . '.' . pathinfo($filename, PATHINFO_EXTENSION);

        // Logging (opsional)
        Log::info('File soal diunduh oleh ' . Session::get('username') . ': ' . $filename);

        // Kembalikan respons download
        return Storage::download($filePath, $customName);
    }
    public function nilai_matkul_mahasiswa()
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


        $title = "Nilai Mahasiswa";
        $parent_breadcrumb = "Data Nilai";
        $child_breadcrumb = "Nilai Mahasiswa";
        return view('Akademik/nilai_matkul_mahasiswa', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan', 'session_nama_tahunakademik'));
    }


    public function datamenurpl()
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

        $title = "Jalur RPL";
        $parent_breadcrumb = "Data RPL";
        $child_breadcrumb = "List CAMABA (Jalur RPL)";
        return view('Akademik/datamenurpl/datamenurpl', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan', 'session_nama_tahunakademik'));
    }
    public function datamenurplmhs()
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

        $title = "Jalur RPL";
        $parent_breadcrumb = "Data RPL";
        $child_breadcrumb = "List Mahasiswa (Jalur RPL)";
        return view('Akademik/datamenurplmhs/datamenurplmhs', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_fakultas', 'session_jabatan', 'session_nama_tahunakademik'));
    }
    public function cetakIjazahPDF(Request $request)
        {
        $nim = $request->query('nim');

        // Panggil API dari apisiakadup45
        $response = Http::withHeaders([
            "Authorization" => "Bearer " . session('token'),
            "username" => session('userlogin')
        ])->get(config('setting.second_url') . "ijazah", [
            'nim' => $nim
        ]);

        if ($response->failed() || !$response->json('success')) {
            return abort(404, 'Data tidak ditemukan');
        }

        $data = $response->json('data');

        $pdf = PDF::loadView('Mahasiswa/berkaskelulusan/ijazah_pdf', compact('data'))
            ->setPaper('A4', 'landscape')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true,
                'defaultPaperSize' => 'a4',
                'margin_top' => 0,
                'margin_bottom' => 0,
                'margin_left' => 0,
                'margin_right' => 0
            ]);

        return $pdf->stream('Ijazah_' . $nim . '.pdf');
        }

    public function cetakijazah($a)
    {
        $nim = $a;

        $title = "Cetak Ijazah";
        return view('Akademik/ijazah/ijazah_pdf', compact('title', 'nim'));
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

        $title = "Pengajuan Cuti";
        $parent_breadcrumb = "Pengajuan Cuti Mahasiswa";
        $child_breadcrumb = "Validasi Cuti";

        return view('Akademik/pengajuancutimahasiswa', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_kode_fakultas', 'session_kode_program_studi', 'session_jabatan', 'session_nama'));
    }
}
