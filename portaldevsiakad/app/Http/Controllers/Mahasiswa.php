<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http; // ✅ Tambahkan ini
use Barryvdh\DomPDF\Facade\Pdf;


class Mahasiswa extends Controller
{
    //
    public function check_session(Request $request)
    {
        if (Session::has('username')) {
            $check_session = Session::get('username');
        } else {
            $check_session = 'Tidak ada data dalam session.';
        }

        return $check_session;
    }

    public function khs(Request $request)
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

        $session_nim = (Session::has('username')) ? Session::get('username') : '';
        $session_kode_prodi = (Session::has('session_kode_program_studi')) ? Session::get('session_kode_program_studi') : '';
       

        $title = "Kartu Hasil Studi";
        $parent_breadcrumb = "KHS";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/khs/khs', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_prodi'));
    }
    public function khsfull(Request $request)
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

        $session_nim = (Session::has('username')) ? Session::get('username') : '';
        $session_kode_prodi = (Session::has('session_kode_program_studi')) ? Session::get('session_kode_program_studi') : '';
        
        $title = "Kartu Hasil Studi";
        $parent_breadcrumb = "KHS";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/khs/khsfull', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_prodi'));
    }

    public function jadwalkuliah(Request $request)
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

        $title = "Jadwal Kuliah";
        $parent_breadcrumb = "Jadwal kuliah";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/jadwalkuliah/jadwalkuliah', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }

    public function jadwalujian(Request $request)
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

        $title = "Jadwal Ujian";
        $parent_breadcrumb = "Jadwal Ujian";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/jadwalujian/jadwalujian', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik'));
    }


    public function presensikuliah(Request $request)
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
        $session_nim = (Session::has('username')) ? Session::get('username') : '';

        $title = "Presensi Kuliah";
        $parent_breadcrumb = "Presensi Kuliah";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/presensikuliah/presensikuliah', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim'));
    }

    public function krs(Request $request)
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

        $session_nim = (Session::has('username')) ? Session::get('username') : '';
        $session_kode_prodi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';


        // $kode_prodi = $check_herregistrasi[0]->id_heregistrasi;

        $title = "KRS";
        $parent_breadcrumb = "Ambil KRS";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/krs/ambilkrs', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_prodi'));
    }

    public function revisikrs(Request $request)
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

        $session_nim = (Session::has('username')) ? Session::get('username') : '';
        $session_kode_prodi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $title = "Revisi KRS";
        $parent_breadcrumb = "Revisi KRS";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/krs/revisikrs', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_prodi'));
    }
    public function prakrs(Request $request)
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

        $session_nim = (Session::has('username')) ? Session::get('username') : '';
        $session_kode_prodi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $title = "PRA KRS";
        $parent_breadcrumb = "PRA KRS";
        return view('Mahasiswa/krs/prakrs', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_prodi'));
    }

    public function transkripnilai(Request $request)
    {

        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        $session_nim = (Session::has('username')) ? Session::get('username') : '';
        $session_kode_prodi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $title = "Transkip Nilai Mahasiswa";
        $parent_breadcrumb = "Transkip Nilai";
        return view('Mahasiswa/transkripnilai/transkripnilai', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_prodi'));
    }

    public function konversi_rpl(Request $request)
    {

        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        $session_nim = (Session::has('username')) ? Session::get('username') : '';
        $session_kode_prodi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $title = "Konversi RPL";
        $parent_breadcrumb = "Akademik";
        return view('Mahasiswa/rpl/konversirpl', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_prodi'));
    }


    public function kartuujian(Request $request)
    {

        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        $session_nim = (Session::has('username')) ? Session::get('username') : '';
        $session_kode_prodi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $title = "Kartu Ujian Mahasiswa";
        $parent_breadcrumb = "Cetak Kartu";
        return view('Mahasiswa/kartuujian/kartuujian', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_prodi'));
    }
    public function statuspembayaran(Request $request)
    {

        $session_tahun = (Session::has('session_tahun')) ? Session::get('session_tahun') : '';
        $session_semester = (Session::has('session_semester')) ? Session::get('session_semester') : '';
        $session_nama_tahunakademik = (Session::has('session_nama_tahunakademik')) ? Session::get('session_nama_tahunakademik') : '';
        $session_nim = (Session::has('username')) ? Session::get('username') : '';
        $session_kode_prodi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';

        $title = "Status Pembayaran Mahasiswa";
        $parent_breadcrumb = "Status Pembayaran";
        return view('Mahasiswa/keuangan/statuspembayaran', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_prodi'));
    }

    public function cetaktranskipnilai_mhs($a)
    {
        $nim = $a;

        $title = "Cetak Transkip Nilai";
        return view('Akademik/cetak/cetaktranskipnilai_mhs', compact('title', 'nim'));
    }

    public function ganti_password()
    {
        $session_tahun = (Session::has('session_tahun')) ? $session_tahun = Session::get('session_tahun') :  '';

        $session_semester = (Session::has('session_semester')) ?  Session::get('session_semester') : '';
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';
        $session_nim = (Session::has('username')) ? Session::get('username') : '';

        $title = "Akun Mahasiswa";
        $parent_breadcrumb = "Pengaturan";
        $child_breadcrumb = "Ganti Password";
        return view('Mahasiswa/pengaturan/gantipassword', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_nim'));
    }

    public function profil()
    {
        $session_tahun = (Session::has('session_tahun')) ? $session_tahun = Session::get('session_tahun') :  '';

        $session_semester = (Session::has('session_semester')) ?  Session::get('session_semester') : '';
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';
        $session_nim = (Session::has('username')) ? Session::get('username') : '';

        $title = "Profil Mahasiswa";
        $parent_breadcrumb = "Profil";
        $child_breadcrumb = "Mahasiswa";
        return view('Mahasiswa/profil/profil', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_nim'));
    }

    public function editprofil()
    {
        $session_tahun = (Session::has('session_tahun')) ? $session_tahun = Session::get('session_tahun') :  '';

        $session_semester = (Session::has('session_semester')) ?  Session::get('session_semester') : '';
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';
        $session_nim = (Session::has('username')) ? Session::get('username') : '';

        $title = "Edit Profil Mahasiswa";
        $parent_breadcrumb = "Profil";
        $child_breadcrumb = "Edit Profil";
        return view('Mahasiswa/profil/editprofil', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_nim'));
    }
    public function pengajuankerjapraktek(Request $request)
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

        $title = "Pengajuan Kerja Praktek";
        $parent_breadcrumb = "Pengajuan Kerja Praktek";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/kerjapraktekskripsi/pengajuankerjapraktek', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_program_studi'));
    }
    public function pengajuanskripsi(Request $request)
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

        $title = "Pengajuan Skripsi";
        $parent_breadcrumb = "Pengajuan Skripsi";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/kerjapraktekskripsi/pengajuanskripsi', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_program_studi'));
    }
    public function aktivitasmahasiswa(Request $request)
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

        $title = "Aktivitas Mahasiswa";
        $parent_breadcrumb = "Aktivitas Mahasiswa";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/pengajuan/pengajuanaktivitasmahasiswa', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_program_studi'));
    }
    public function cutimahasiswa(Request $request)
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

        $title = "Pengajuan Cuti Mahasiswa";
        $parent_breadcrumb = "Pengajuan Cuti Mahasiswa";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/pengajuan/pengajuancutimahasiswa', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_program_studi'));
    }
    private function deskripsiValidasi($status)
    {
        $map = [
            "Proses Pengajuan" => "Bagian Kepala Program Studi, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Diterima Kaprodi" => "Bagian Biro Keuangan, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Ditolak Kaprodi" => "Bagian Kepala Program Studi tetapi Pengajuan Anda Ditolak, silahkan kunjungi Bagian Kepala Program Studi Anda.",
            "Diterima Keuangan" => "Bagian Biro Keuangan, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Ditolak Keuangan" => "Bagian Biro Keuangan tetapi Pengajuan Anda Ditolak, silahkan kunjungi Bagian Biro Keuangan Kampus.",
            "Diterima Akademik" => "Bagian Akademik, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Ditolak Akademik" => "Bagian Akademik tetapi Pengajuan Anda Ditolak, silahkan kunjungi Bagian Akademik Kampus.",
            "Diterima Perpustakaan" => "Bagian Perpustakaan, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Ditolak Perpustakaan" => "Bagian Perpustakaan tetapi Pengajuan Anda Ditolak, silahkan kunjungi Bagian Perpustakaan / Bagian Akademik Kampus.",
            "Diterima Wakil Rektor I" => "Bagian Wakil Rektor I, Silahkan Tunggu pembaharuan berkas pengajuan anda dengan adanya TTD Wakil Rektor I.",
            "Ditolak Wakil Rektor I" => "Bagian Wakil Rektor I tetapi Pengajuan Anda Ditolak, silahkan kunjungi Bagian Bagian Akademik Kampus.",
        ];

        return $map[$status] ?? "-";
    }

    public function mbkmmahasiswa(Request $request)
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

        $title = "MBKM Mahasiswa";
        $parent_breadcrumb = "MBKM Mahasiswa";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/pengajuan/pengajuanmbkmmahasiswa', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_program_studi'));
    }
    public function kuesionerdosen(Request $request)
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

        $session_nim = (Session::has('username')) ? Session::get('username') : '';
        $session_kode_prodi = (Session::has('session_kode_program_studi')) ? Session::get('session_kode_program_studi') : '';

        $title = "Kuesioner Dosen";
        $parent_breadcrumb = "Kuesioner";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/kuesioner/kuesionerdosen', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_prodi'));
    }
    public function kuesionerpenilaianuniv(Request $request)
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

        $title = "Penilaian Kuesioner Univ";
        $parent_breadcrumb = "Penilaian Kuesioner Univ";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/kuesioner/kuesionerpenilaianuniv', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_program_studi'));
    }
    public function kuesionerpenilaiandosen(Request $request)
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

        $title = "Penilaian Kuesioner Dosen";
        $parent_breadcrumb = "Penilaian Kuesioner Dosen";
        // $child_breadcrumb = "Matakuliah Prasyarat";
        return view('Mahasiswa/kuesioner/kuesionerpenilaiandosen', compact('title', 'parent_breadcrumb', 'session_tahun', 'session_semester', 'session_nama_tahunakademik', 'session_nim', 'session_kode_program_studi'));
    }
    public function draftijazahtranskrip()
    {
        $session_tahun = (Session::has('session_tahun')) ? $session_tahun = Session::get('session_tahun') :  '';

        $session_semester = (Session::has('session_semester')) ?  Session::get('session_semester') : '';
        $session_kode_program_studi = (Session::has('kode_program_studi')) ? Session::get('kode_program_studi') : '';
        $session_nim = (Session::has('username')) ? Session::get('username') : '';

        $title = "Draft Calon Wisudawan";
        $parent_breadcrumb = "Pemberkasan";
        $child_breadcrumb = "-";
        return view('Mahasiswa/berkaskelulusan/draftijazahtranskrip', compact('title', 'parent_breadcrumb', 'child_breadcrumb', 'session_tahun', 'session_semester', 'session_kode_program_studi', 'session_nim'));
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
        
    public function uploadmbkmmahasiswaLocal(Request $request)
    {
        $request->validate([
            'berkas_kegiatan' => 'required|mimes:pdf,doc,docx|max:5120',
        ]);

        $file = $request->file('berkas_kegiatan');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('berkas_kegiatan'), $filename);

        return response()->json([
            'status' => 'success',
            'filename' => $filename,
            'url' => url('berkas_kegiatan/' . $filename)
        ]);
    } 
    public function uploadcutimahasiswaLocal(Request $request)
    {
        $request->validate([
            'berkas_kegiatan1' => 'required|mimes:pdf,doc,docx|max:5120',
        ]);

        $file = $request->file('berkas_kegiatan1');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('pengajuan_cuti/berkas_kegiatan1'), $filename);

        return response()->json([
            'status' => 'success',
            'filename' => $filename,
            'url' => url('pengajuan_cuti/berkas_kegiatan1/' . $filename)
        ]);
    }
    public function uploadformcutimahasiswaLocal(Request $request)
    {
        $request->validate([
            'berkas_kegiatan2' => 'required|mimes:pdf,doc,docx|max:5120',
        ]);

        $file = $request->file('berkas_kegiatan2');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('pengajuan_cuti/berkas_kegiatan2'), $filename);

        return response()->json([
            'status' => 'success',
            'filename' => $filename,
            'url' => url('pengajuan_cuti/berkas_kegiatan2/' . $filename)
        ]);
    }
    public function uploadbuktibayarmahasiswaLocal(Request $request)
    {
        $request->validate([
            'berkas_kegiatan3' => 'required|mimes:pdf,doc,docx|max:5120',
        ]);

        $file = $request->file('berkas_kegiatan3');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('pengajuan_cuti/berkas_kegiatan3'), $filename);

        return response()->json([
            'status' => 'success',
            'filename' => $filename,
            'url' => url('pengajuan_cuti/berkas_kegiatan3/' . $filename)
        ]);
    }
    public function uploadaktivitasmahasiswaLocal(Request $request)
    {
        $request->validate([
            'berkas_kegiatan' => 'required|mimes:pdf,doc,docx|max:5120',
        ]);

        $file = $request->file('berkas_kegiatan');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('berkas_kegiatan'), $filename);

        return response()->json([
            'status' => 'success',
            'filename' => $filename,
            'url' => url('berkas_kegiatan/' . $filename)
        ]);
    }
    public function uploadkerjapraktekLocal(Request $request)
    {
        $request->validate([
            'berkas_kp' => 'required|mimes:pdf,doc,docx|max:5120',
        ]);

        $file = $request->file('berkas_kp');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('berkas_kp'), $filename);

        return response()->json([
            'status' => 'success',
            'filename' => $filename,
            'url' => url('berkas_kp/' . $filename)
        ]);
    }
    public function uploadskripsiLocal(Request $request)
    {
        $request->validate([
            'berkas_skripsi' => 'required|mimes:pdf,doc,docx|max:5120',
        ]);

        $file = $request->file('berkas_skripsi');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('berkas_skripsi'), $filename);

        return response()->json([
            'status' => 'success',
            'filename' => $filename,
            'url' => url('berkas_skripsi/' . $filename)
        ]);
    }

    public function cetaktranskipnilai($a)
    {
        $nim = $a;

        $title = "Cetak Transkip1 Nilai";
        return view('Mahasiswa/cetak/cetaktranskipnilai', compact('title', 'nim'));
    }

    public function cetakijazah($a)
    {
        $nim = $a;

        $title = "Cetak Ijazah";
        return view('Mahasiswa/cetak/ijazah_pdf', compact('title', 'nim'));
    }
    public function upload_local_foto_profil_mhs(Request $request)
    {
        $request->validate([
            'file_upload' => 'required|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        $file = $request->file('file_upload');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('foto_mahasiswa'), $filename);

        return response()->json([
            'status' => 'success',
            'filename' => $filename,
            'url' => url('foto_mahasiswa/' . $filename)
        ]);
    }
}
