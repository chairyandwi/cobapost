<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; //untuk raw DB
use Illuminate\Support\Facades\Session; //untuk raw DB
use Illuminate\Support\Facades\Validator;
use App\Models\Mmahasiswa;

class Mahasiswa extends Controller
{
    //
    public function __construct()
    {
        $this->mahasiswa = new Mmahasiswa();
        // $session_mahasiswa = DB::table('session_mahasiswa')->select('username')->first();
    }

    public function cek_bisa_krs(Request $request)
    {
        $cek_bisa_krs = $this->mahasiswa->cek_bisa_krs($request);
        return $cek_bisa_krs;
    }
    public function cek_bisa_cetak_kartuujian(Request $request)
    {
        $cek_bisa_cetak_kartuujian = $this->mahasiswa->cek_bisa_cetak_kartuujian($request);
        return $cek_bisa_cetak_kartuujian;
    }

    public function cek_bisa_revisikrs(Request $request)
    {
        $cek_bisa_revisikrs = $this->mahasiswa->cek_bisa_revisikrs($request);
        return $cek_bisa_revisikrs;
    }

    public function filter_khs(Request $request)
    {
        $filter_khs = $this->mahasiswa->filter_khs($request);
        return $filter_khs;
    }

    public function select_khs(Request $request)
    {
        $select_khs = $this->mahasiswa->select_khs($request);
        return $select_khs;
    }

    public function check_session(Request $request)
    {

        // Session::put('username');
        // if (Session::has('username')) {
        //     $check_session = Session::get('username');
        // } else {
        //     $check_session = 'Tidak ada data dalam session.';
        // }

        $data_khs = DB::connection('mysql')->table('akd_heregistrasi')
            ->join('akd_krs', 'akd_heregistrasi.id_heregistrasi', '=', 'akd_krs.id_heregistrasi')
            ->join('akd_detail_krs', ' akd_detail_krs.id_krs', '=', 'akd_krs.id_krs')
            ->join('akd_kelas_kuliah', 'akd_detail_krs.id_kelas', '=', 'akd_kelas_kuliah.id_kelas')
            ->where('akd_heregistrasi.nim', '20310410030')
            ->where('akd_heregistrasi.semester', '1')
            ->where('akd_heregistrasi.tahun', '2020');


        $data = [];
        $get_data = $data_khs->get();

        foreach ($get_data as $row) {
            $id_heregistrasi = $row->id_heregistrasi;
            $id_tawar = $row->id_tawar;
            $tahun = $row->tahun;
            $semester = $row->semester;
            $id_kelas = $row->id_kelas;
            $nilai_akhir = $row->nilai_akhir_huruf;
            if ($semester == "1") {
                $semester_huruf = "Gasal";
            } else {
                $semester_huruf = "Genap";
            }

            //$data_predikat_nilai = "select * from akd_predikat_nilai_huruf where nilai_huruf_akhir='$nilai_akhir'";

            $data_predikat_nilai = DB::connection('mysql')->table('akd_predikat_nilai_huruf')
                ->where('nilai_huruf_akhir', $nilai_akhir);
            $hasil_data_predikat_nilai = $data_predikat_nilai->get();
            $cek_data_predikat_nilai = $data_predikat_nilai->count();
            if ($cek_data_predikat_nilai > 0) {
                $row = $hasil_data_predikat_nilai->fetch_object();
                $nilai_angka = $row->mutu;
            } else {
                $nilai_angka = 0;
            }
        }

        dd($nilai_angka);
        // $data = Session::get('username');
        // return $data;
    }

    public function datakhs(Request $request)
    {
        $datakhs = $this->mahasiswa->datakhs($request);
        return $datakhs;
    }

    public function datakhs_all(Request $request)
    {
        $datakhs_all = $this->mahasiswa->datakhs_all($request);
        return $datakhs_all;
    }


    public function ambilkrs(Request $request)
    {
        $ambilkrs = $this->mahasiswa->ambilkrs($request);
        return $ambilkrs;
    }

    public function simpan_krs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'nim' => 'required',
            'id_kelas'  =>  'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_krs = $this->mahasiswa->simpan_krs($request);

            return $simpan_krs;
        }
    }

    public function revisikrs(Request $request)
    {
        $revisikrs = $this->mahasiswa->revisikrs($request);
        return $revisikrs;
    }
    public function tampilstatuspembayaran(Request $request)
    {
        $tampilstatuspembayaran = $this->mahasiswa->tampilstatuspembayaran($request);
        return $tampilstatuspembayaran;
    }
    public function tampilstatuspembayaranriwayat(Request $request)
    {
        $tampilstatuspembayaranriwayat = $this->mahasiswa->tampilstatuspembayaranriwayat($request);
        return $tampilstatuspembayaranriwayat;
    }
    public function tampilstatusva(Request $request)
    {
        $tampilstatusva = $this->mahasiswa->tampilstatusva($request);
        return $tampilstatusva;
    }

    public function hapus_revisikrs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_krs' => 'required',
            'id_kelas' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->mahasiswa->hapus_revisikrs($request);

            return response()->json(['success' => 'Data berhasil dihapus !']);
        }
    }

    public function tampiljadwalmakul(Request $request)
    {
        $tampiljadwalmakul = $this->mahasiswa->tampiljadwalmakul($request);
        return $tampiljadwalmakul;
    }
    public function tampiljadwalujian(Request $request)
    {
        $tampiljadwalujian = $this->mahasiswa->tampiljadwalujian($request);
        return $tampiljadwalujian;
    }
    public function dispensasikhs(Request $request)
    {
        $dispensasikhs = $this->mahasiswa->dispensasikhs($request);
        return $dispensasikhs;
    }
    public function presensimakul(Request $request)
    {
        $presensimakul = $this->mahasiswa->presensimakul($request);
        return $presensimakul;
    }
    public function presensi_permakul(Request $request)
    {
        $presensi_permakul = $this->mahasiswa->presensi_permakul($request);
        return $presensi_permakul;
    }

    public function simpan_presensi_mhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'nim' => 'required',
            'pertemuan' => 'required',
            'id_kelas'  =>  'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $simpan_presensi_mhs = $this->mahasiswa->simpan_presensi_mhs($request);

            return $simpan_presensi_mhs;
        }
    }

    public function transkripnilai(Request $request)
    {
        $transkripnilai = $this->mahasiswa->transkripnilai($request);
        return $transkripnilai;
    }
    public function list_rpl_mahasiswa(Request $request)
    {
        $listrplmahasiswa = $this->mahasiswa->listrplmahasiswa($request);
        return $listrplmahasiswa;
    }

    public function edit_password_mhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'nim' => 'required',
            'epasswordbaru' => 'required',
            're_epasswordbaru'  => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->mahasiswa->edit_password_mhs($request);

            return response()->json(['success' => 'Password berhasil diubah !']);
        }
    }

    public function profil_personal(Request $request)
    {
        $profil_personal = $this->mahasiswa->profil_personal($request);
        return $profil_personal;
    }

    public function profil_ayah(Request $request)
    {
        $profil_ayah = $this->mahasiswa->profil_ayah($request);
        return $profil_ayah;
    }

    public function profil_ibu(Request $request)
    {
        $profil_ibu = $this->mahasiswa->profil_ibu($request);
        return $profil_ibu;
    }
    public function upload_foto(Request $request)
    {
        $upload_foto = $this->mahasiswa->upload_foto($request);
        return $upload_foto;
    }
    public function tampilprovinsi()
    {
        $tampilprovinsi = $this->mahasiswa->tampilprovinsi();
        return $tampilprovinsi;
    }
    public function tampilkabupaten(Request $request)
    {
        $tampilkabupaten = $this->mahasiswa->tampilkabupaten($request);
        return $tampilkabupaten;
    }
    public function edit_personal(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'nim' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_personal = $this->mahasiswa->edit_personal($request);

            return response()->json(['success' => 'Data Personal berhasil diubah !']);
        }
    }
    public function edit_pendidikanterakhir(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'no_pendaftaran2' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_pendidikanterakhir = $this->mahasiswa->edit_pendidikanterakhir($request);

            return response()->json(['success' => 'Data Pendidikan Terakhir berhasil diubah !']);
        }
    }
    public function edit_profilayah(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'no_pendaftaran3' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_profilayah = $this->mahasiswa->edit_profilayah($request);

            return response()->json(['success' => 'Data Profil Ayah berhasil diubah !']);
        }
    }
    public function edit_profilibu(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'no_pendaftaran4' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $edit_profilibu = $this->mahasiswa->edit_profilibu($request);

            return response()->json(['success' => 'Data Profil Ibu berhasil diubah !']);
        }
    }
    public function edittampilpendidikanterakhir()
    {
        $edittampilpendidikanterakhir = $this->mahasiswa->edittampilpendidikanterakhir();
        return $edittampilpendidikanterakhir;
    }
    public function tampilkerjapraktek(Request $request)
    {
        $tampilkerjapraktek = $this->mahasiswa->tampilkerjapraktek($request);
        return $tampilkerjapraktek;
    }
    public function select_pembimbing()
    {
        $select2_pembimbing = $this->mahasiswa->select_pembimbing();
        return $select2_pembimbing;
    }

    public function simpan_kerjapraktek(Request $request)
    {
        // Validasi data input
        $validation = Validator::make($request->all(), [
            'judul_kp' => 'required|string',
            'nim' => 'required',
            'semester' => 'required',
            'tahun' => 'required',
            'kode_dosen' => 'required',
            'date' => 'required|date'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->first()], 400);
        }

        $nim = $request->nim;
        $semester = $request->semester;

        // Cek apakah mahasiswa sudah mengajukan KP di semester ini
        $cek_pengajuan = DB::table('akd_kerja_praktek')
            ->where('nim', $nim)
            ->where('semester', $semester)
            ->exists();

        if ($cek_pengajuan) {
            return response()->json(['error' => 'Anda sudah mengajukan Kerja Praktek pada semester ini!'], 400);
        }

        // Cek apakah mahasiswa sudah pernah mengajukan KP (di semester lain)
        $pernah_mengajukan = DB::table('akd_kerja_praktek')
            ->where('nim', $nim)
            ->exists();

        // Jika belum pernah -> status = '1' (Baru), kalau sudah pernah -> status = '2' (Perpanjangan)
        $status = $pernah_mengajukan ? '2' : '1';

        // Simpan data ke tabel
        $simpan = DB::table('akd_kerja_praktek')->insert([
            'nim'                           => $request->nim,
            'judul'                         => $request->judul_kp,
            'pembimbing1'                   => $request->kode_dosen,
            'pembimbing2'                   => $request->kode_dosen2,
            'tahun_akademik'                => $request->tahun,
            'semester'                      => $request->semester,
            'status_kp'                     => $status,
            'status_validasi_pembimbing'    => "Proses Pengajuan",
            'tgl_input'                     => $request->date,
        ]);

        if ($simpan) {
            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        } else {
            return response()->json(['error' => 'Gagal menyimpan data.'], 500);
        }
    }

    public function tampilskripsi(Request $request)
    {
        $tampilskripsi = $this->mahasiswa->tampilskripsi($request);
        return $tampilskripsi;
    }

    public function simpan_skripsi(Request $request)
    {
        // Validasi data input
        $validation = Validator::make($request->all(), [
            'judul_skripsi'  => 'required|string',
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->first()], 400);
        }

        $nim = $request->nim;
        $semester = $request->semester;

        // Cek pengajuan sebelumnya
        $cek_pengajuan = DB::table('akd_skripsi')
            ->where('nim', $nim)
            ->where('semester', $semester)
            ->exists();

        if ($cek_pengajuan) {
            return response()->json(['error' => 'Anda sudah mengajukan Skripsi pada semester ini!'], 400);
        }

        $pernah_mengajukan = DB::table('akd_skripsi')
            ->where('nim', $nim)
            ->exists();

        $status = $pernah_mengajukan ? '2' : '1';

        // Insert data
        DB::table('akd_skripsi')->insert([
            'nim'        => $nim,
            'judul'      => $request->judul_skripsi,
            'pembimbing1'=> $request->kode_dosen,
            'pembimbing2'=> $request->kode_dosen2,
            'tahun_akademik'=> $request->tahun,
            'semester'   => $semester,
            'status_skripsi'=> $status,
            'status_validasi_pembimbing'=> "Proses Pengajuan",
            'tgl_input'  => now(), // pakai helper bawaan Laravel
        ]);

        return response()->json(['success' => 'Data berhasil ditambahkan !']);
    }
 function hapus_kerja_praktek(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->mahasiswa->hapus_kerjapraktek($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function hapus_skripsi(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->mahasiswa->hapus_skripsi($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function tampilaktivitasmahasiswa(Request $request)
    {
        $tampilaktivitasmahasiswa = $this->mahasiswa->tampilaktivitasmahasiswa($request);
        return $tampilaktivitasmahasiswa;
    }
    public function hapus_aktivitasmahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->mahasiswa->hapus_aktivitasmahasiswa($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function tampilcutimahasiswa(Request $request)
    {
        $tampilcutimahasiswa = $this->mahasiswa->tampilcutimahasiswa($request);
        return $tampilcutimahasiswa;
    }
    public function tampildetailcutimahasiswa(Request $request)
    {
        $rows = $this->mahasiswa->tampildetailcutimahasiswa($request);

        $map = [
            "Proses Pengajuan" => "Diproses Bagian Dekanat, Silahkan Upload Berkas Surat Permohonan Cuti.",
            "Proses Pengajuan Berkas" => "Bagian Dekanat, Berkas Diproses, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Proses Pengajuan Berkas 1" => "Bagian Dekanat, Berkas Surat Permohonan Diproses, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Proses Pengajuan Berkas 2" => "Bagian Dekanat, Berkas Form Cuti Diproses, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Proses Pengajuan Berkas 3" => "Bagian Dekanat, Berkas Bukti Bayar Diproses, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Diterima Dekanat" => "Diproses Bagian Biro Keuangan, Silahkan Tunggu Pengajuan Anda sampai dengan ke Tahap Wakil Rektor I.",
            "Ditolak Dekanat" => "Diproses Bagian Dekanat tetapi Pengajuan Anda Ditolak, silahkan kunjungi Bagian Dekanat Anda.",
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
    public function tampildatacutimahasiswa(Request $request)
    {
        $data = $this->mahasiswa->tampildatacutimahasiswa($request);

        if ($data) {
            return response()->json([
                'status' => 'success',
                'data' => $data
            ]);
        } else {
            return response()->json([
                'status' => 'failed',
                'data' => null
            ]);
        }
    }



    public function hapus_cutimahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->mahasiswa->hapus_cutimahasiswa($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }

    public function edit_kerjapraktek_mhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'enim' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->mahasiswa->edit_kerjapraktek_mhs($request);

            return response()->json(['success' => 'Pengajuan Kerja Praktek berhasil diubah !']);
        }
    }

    public function edit_skripsi_mhs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'enim' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->mahasiswa->edit_skripsi_mhs($request);

            return response()->json(['success' => 'Pengajuan Skripsi berhasil diubah !']);
        }
    }
    public function edit_aktivitasmahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'enim' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->mahasiswa->edit_aktivitasmahasiswa($request);

            return response()->json(['success' => 'Pengajuan Aktivitas Kegiatan berhasil diubah !']);
        }
    }
    public function simpan_aktivitasmahasiswa(Request $request)
    {

        // Validasi data input
        $validation = Validator::make($request->all(), [
            'keterangan_kegiatan'  => 'required|string',
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->first()], 400);
        } else {
            $simpan_aktivitasmahasiswa = $this->mahasiswa->simpan_aktivitasmahasiswa($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }
    public function tampilmbkmmahasiswa(Request $request)
    {
        $tampilmbkmmahasiswa = $this->mahasiswa->tampilmbkmmahasiswa($request);
        return $tampilmbkmmahasiswa;
    }
    public function hapus_mbkmmahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['gagal' => $validation->errors()->all()]);
        } else {
            $Qhapus = $this->mahasiswa->hapus_mbkmmahasiswa($request);

            if ($Qhapus) {
                return response()->json(['berhasil' => 'Data berhasil dihapus !']);
            } else {
                return response()->json(['gagal' => 'data gagal dihapus !']);
            }
        }
    }
    public function edit_mbkmmahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'enim' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->mahasiswa->edit_mbkmmahasiswa($request);

            return response()->json(['success' => 'Pengajuan mbkm Kegiatan berhasil diubah !']);
        }
    }
    public function simpan_mbkmmahasiswa(Request $request)
    {

        // Validasi data input
        $validation = Validator::make($request->all(), [
            'keterangan_kegiatan'  => 'required|string',
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->first()], 400);
        } else {
            $simpan_mbkmmahasiswa = $this->mahasiswa->simpan_mbkmmahasiswa($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }
    public function simpan_cutimahasiswa(Request $request)
    {

        // Validasi data input
        $validation = Validator::make($request->all(), [
            'alasan_cuti'  => 'required|string',
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->first()], 400);
        } else {
            $simpan_cutimahasiswa = $this->mahasiswa->simpan_cutimahasiswa($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }
    public function edit_cutimahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'eid' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->mahasiswa->edit_cutimahasiswa($request);

            return response()->json(['success' => 'Pengajuan cuti Kegiatan berhasil diubah !']);
        }
    }

    public function select_khs2(Request $request)
    {
        $select_khs2 = $this->mahasiswa->select_khs2($request);
        return $select_khs2;
    }
    public function datakuesionerdosen(Request $request)
    {
        $datakuesionerdosen = $this->mahasiswa->datakuesionerdosen($request);
        return $datakuesionerdosen;
    }

    public function filter_khs2(Request $request)
    {
        $filter_khs2 = $this->mahasiswa->filter_khs2($request);
        return $filter_khs2;
    }
    public function hasilkuesioneruniv(Request $request)
    {
        $hasilkuesioneruniv = $this->mahasiswa->hasilkuesioneruniv($request);
        return $hasilkuesioneruniv;
    }
    public function tampiltahunakademik(Request $request)
    {
        $tahunakademik = $this->mahasiswa->tampiltahunakademik($request);
        return $tahunakademik;
    }
    public function listpertanyaankuesioneruniv()
    {
        $pertanyaankuesioner = $this->mahasiswa->listpertanyaankuesioneruniv();
        return $pertanyaankuesioner;
    }
    public function simpankuesioneruniv(Request $request)
    {

        // Validasi data input
        $validation = Validator::make($request->all(), [
            'nim'  => 'required|string',
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->first()], 400);
        } else {
            $simpankuesioneruniv = $this->mahasiswa->simpankuesioneruniv($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }
    public function hasilkuesionerdosen(Request $request)
    {
        $hasilkuesionerdosen = $this->mahasiswa->hasilkuesionerdosen($request);
        return $hasilkuesionerdosen;
    }
    public function listpertanyaankuesionerdosen()
    {
        $pertanyaankuesioner = $this->mahasiswa->listpertanyaankuesionerdosen();
        return $pertanyaankuesioner;
    }
    public function simpankuesionerdosen(Request $request)
    {

        // Validasi data input
        $validation = Validator::make($request->all(), [
            'nim'  => 'required|string',
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->first()], 400);
        } else {
            $simpankuesionerdosen = $this->mahasiswa->simpankuesionerdosen($request);

            return response()->json(['success' => 'Data berhasil ditambahkan !']);
        }
    }
    public function tampilpenawaranmatkul(Request $request)
    {
        $penawaranmatkul = $this->mahasiswa->tampilpenawaranmatkul($request);
        return $penawaranmatkul;
    }
    public function totaltagihan(Request $request)
    {
        $nim = $request->nim;
        $totaltagihan = DB::select("SELECT a.nim, SUM(a.biaya - IFNULL(kb.bayar, 0)) AS total_tagihan FROM keu_tagihan a LEFT JOIN keu_bayar kb ON a.id_tagihan = kb.id_tagihan WHERE a.nim = ? GROUP BY a.nim", [$nim]);

        // Pastikan hasilnya tidak kosong
        if (!empty($totaltagihan)) {
            return response()->json([
                'total_tagihan' => (int) $totaltagihan[0]->total_tagihan
            ]);
        } else {
            return response()->json([
                'total_tagihan' => !empty($totaltagihan) ? (int) $totaltagihan[0]->total_tagihan : 0
            ]);
        }
    }

    // Controller
    public function detailIjazah(Request $request)
    {
        $nim = $request->nim;
        $data = DB::table('akd_mahasiswa')
            ->leftJoin('adm_camaba', 'akd_mahasiswa.no_pendaftaran', '=', 'adm_camaba.no_pendaftaran')
            ->leftJoin('akd_program_studi', 'akd_mahasiswa.kode_program_studi', '=', 'akd_program_studi.kode_program_studi')
            ->leftJoin('akd_penomoran_dokumen', 'akd_mahasiswa.nim', '=', 'akd_penomoran_dokumen.nim')
            ->select(
                'akd_mahasiswa.*',
                'adm_camaba.nik',
                'akd_program_studi.nama_program_studi',
                'akd_penomoran_dokumen.*',
                DB::raw("DATE_FORMAT(akd_mahasiswa.tanggal_lahir, '%d %M %Y') as tanggal_lahir_eng"),
                DB::raw("DATE_FORMAT(akd_penomoran_dokumen.tgl_sk_yudisium, '%d %M %Y') as tanggal_lulus_eng"),
                DB::raw("DATE_FORMAT(akd_penomoran_dokumen.tgl_ijazah, '%d %M %Y') as tanggal_ijazah_eng"),
                DB::raw("'Bachelor of Economics' as gelar_en")
            )
            ->where('akd_mahasiswa.nim', $nim)
            ->first();

        return response()->json(['data' => $data]);
    }
    public function cetakIjazahPdf($nim)
    {
        $data = DB::table('akd_mahasiswa')
            ->leftJoin('adm_camaba', 'akd_mahasiswa.no_pendaftaran', '=', 'adm_camaba.no_pendaftaran')
            ->leftJoin('akd_program_studi', 'akd_mahasiswa.kode_program_studi', '=', 'akd_program_studi.kode_program_studi')
            ->leftJoin('akd_penomoran_dokumen', 'akd_mahasiswa.nim', '=', 'akd_penomoran_dokumen.nim')
            ->select(
                'akd_mahasiswa.*',
                'adm_camaba.nik',
                'akd_program_studi.nama_program_studi',
                'akd_penomoran_dokumen.*',
                DB::raw("DATE_FORMAT(akd_mahasiswa.tanggal_lahir, '%d %M %Y') as tanggal_lahir_eng"),
                DB::raw("DATE_FORMAT(akd_penomoran_dokumen.tgl_sk_yudisium, '%d %M %Y') as tanggal_lulus_eng"),
                DB::raw("DATE_FORMAT(akd_penomoran_dokumen.tgl_ijazah, '%d %M %Y') as tanggal_ijazah_eng"),
                DB::raw("'Bachelor of Economics' as gelar_en")
            )
            ->where('akd_mahasiswa.nim', $nim)
            ->first();
        $pdf = PDF::loadView('mahasiswa.ijazah_pdf', compact('data'))->setPaper('A4', 'portrait');
        return $pdf->stream("Ijazah-{$nim}.pdf");
    }
    public function cetakijazah(Request $request)
    {
        $datacetakijazah = $this->mahasiswa->cetakijazah($request);
        return $datacetakijazah;
    }
    public function getKhs(Request $request)
    {
        $nim = $request->nim;
        $tahun = $request->tahun;
        $semester = $request->semester;

        // ✅ Tentukan semester sebelumnya
        if ($semester == 2) {
            $tahun_prev = $tahun;
            $semester_prev = 1;
        } else {
            $tahun_prev = $tahun - 1;
            $semester_prev = 2;
        }

        // Total matkul semester sebelumnya
        $total_matkul = DB::table('akd_heregistrasi as hr')
            ->join('akd_krs as krs', 'hr.id_heregistrasi', '=', 'krs.id_heregistrasi')
            ->join('akd_detail_krs as dk', 'krs.id_krs', '=', 'dk.id_krs')
            ->join('akd_kelas_kuliah as kk', 'dk.id_kelas', '=', 'kk.id_kelas')
            ->join('akd_penawaran_matakuliah as pm', 'kk.id_tawar', '=', 'pm.id_tawar')
            ->where('hr.nim', $nim)
            ->where('pm.tahun', $tahun_prev)
            ->where('pm.semester', $semester_prev)
            ->distinct()
            ->count('pm.id_tawar');

        // Kuesioner dosen semester sebelumnya
        $jml_kuesioner_dosen = DB::table('akd_kuesioner_dosen as kd')
            ->join('akd_penawaran_matakuliah as pm', 'kd.id_penawaran_matkul', '=', 'pm.id_tawar')
            ->where('kd.nim', $nim)
            ->where('pm.tahun', $tahun_prev)
            ->where('pm.semester', $semester_prev)
            ->distinct()
            ->count('kd.id_penawaran_matkul');

        // Pertanyaan universitas aktif
        $total_pertanyaan_univ = DB::table('akd_pertanyaan_univ')
            ->where('aktif', 0)
            ->count();

        // Pertanyaan dosen aktif
        $total_pertanyaan_dosen = DB::table('akd_pertanyaan_dosen')
            ->where('aktif', 0)
            ->count();

        // ID herregistrasi semester sebelumnya
        $id_herregistrasi = DB::table('akd_heregistrasi')
            ->where('nim', $nim)
            ->where('tahun', $tahun_prev)
            ->where('semester', $semester_prev)
            ->value('id_heregistrasi');

        // Kuesioner universitas semester sebelumnya
        $jml_kuesioner_univ = DB::table('akd_kuesioner_univ')
            ->where('nim', $nim)
            ->where('id_herregistrasi', $id_herregistrasi)
            ->count();

        // Cek apakah ada pertanyaan aktif
        $adaPertanyaanAktif = ($total_pertanyaan_dosen > 0 || $total_pertanyaan_univ > 0);

        // Kalau ada pertanyaan aktif → tetap wajib isi
        if ($adaPertanyaanAktif) {
            $kuesioner_dosen_lengkap = ($jml_kuesioner_dosen >= $total_matkul && $total_matkul > 0);
            $kuesioner_univ_lengkap = ($jml_kuesioner_univ >= $total_pertanyaan_univ && $total_pertanyaan_univ > 0);
            $kuesioner_lengkap = ($kuesioner_dosen_lengkap && $kuesioner_univ_lengkap);
        } else {
            // Kalau tidak ada pertanyaan aktif → langsung dianggap lengkap
            $kuesioner_dosen_lengkap = true;
            $kuesioner_univ_lengkap = true;
            $kuesioner_lengkap = true;
        }

        return response()->json([
            'success' => true,
            'data' => [
                'tahun_prev' => $tahun_prev,
                'semester_prev' => $semester_prev,
                'total_matkul' => $total_matkul,
                'jml_kuesioner_dosen' => $jml_kuesioner_dosen,
                'total_pertanyaan_univ' => $total_pertanyaan_univ,
                'jml_kuesioner_univ' => $jml_kuesioner_univ,
                'total_pertanyaan_dosen' => $total_pertanyaan_dosen,
                'kuesioner_dosen_lengkap' => $kuesioner_dosen_lengkap,
                'kuesioner_univ_lengkap' => $kuesioner_univ_lengkap,
                'kuesioner_lengkap' => $kuesioner_lengkap,
                'adaPertanyaanAktif' => $adaPertanyaanAktif
            ]
        ]);
    }


    public function getKhsFull(Request $request)
    {
        $nim = $request->nim;
        $tahun = $request->tahun;
        $semester = $request->semester;
        $jml_kuesioner_dosen = DB::table('akd_kuesioner_dosen as kd')
            ->join('akd_penawaran_matakuliah as pm', 'kd.id_penawaran_matkul', '=', 'pm.id_tawar')
            ->where('kd.nim', $nim)
            ->where('pm.tahun', $tahun)
            ->where('pm.semester', $semester)
            ->count();

        // CEK APAKAH SUDAH MENGISI KUESIONER UNIVERSITAS
        $jml_kuesioner_univ = DB::table('akd_kuesioner_univ as ku')
            ->join('akd_heregistrasi as h', 'ku.id_herregistrasi', '=', 'h.id_heregistrasi')
            ->where('ku.nim', $nim)
            ->where('h.tahun', $tahun)
            ->where('h.semester', $semester)
            ->count();

        // FLAG STATUS KUESIONER
        $kuesioner_lengkap = ($jml_kuesioner_dosen > 0 && $jml_kuesioner_univ > 0);

        return response()->json([
            'success' => true,
            'data' => [
                'jml_kuesioner_dosen' => $jml_kuesioner_dosen,
                'jml_kuesioner_univ' => $jml_kuesioner_univ,
                'kuesioner_lengkap' => $kuesioner_lengkap
            ]
        ]);
    }
    public function catatanIjazah(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim_ijazah' => 'required',
            'catatan_ijazah' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()]);
        }

        DB::table('akd_draft_transkrip_ijazah')->updateOrInsert(
            ['nim' => $request->nim_ijazah],
            [
                'catatan_ijazah' => $request->catatan_ijazah,
                'status_ijazah' => 'revisi',
                'updated_at' => now(),
                'created_at' => now()
            ]
        );

        return response()->json(['success' => 'Catatan berhasil disimpan.']);
    }
    public function catatanTranskrip(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim_transkrip' => 'required',
            'catatan_transkrip' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()]);
        }

        DB::table('akd_draft_transkrip_ijazah')->updateOrInsert(
            ['nim' => $request->nim_transkrip],
            [
                'catatan_transkrip' => $request->catatan_transkrip,
                'status_transkrip' => 'revisi',
                'updated_at' => now(),
                'created_at' => now()
            ]
        );

        return response()->json(['success' => 'Catatan berhasil disimpan.']);
    }

    public function approvalIjazah(Request $request)
    {
        $nim = $request->nim_ijazah;
        $action = $request->action;

        if (!$nim || !in_array($action, ['approve', 'batal'])) {
            return response()->json(['error' => 'Data tidak valid.']);
        }

        $exists = DB::table('akd_draft_transkrip_ijazah')->where('nim', $nim)->exists();

        if ($action === 'approve') {
            if ($exists) {
                DB::table('akd_draft_transkrip_ijazah')->where('nim', $nim)->update([
                    'status_ijazah' => 'acc',
                    'catatan_ijazah' => '',
                    'updated_at' => now()
                ]);
            } else {
                DB::table('akd_draft_transkrip_ijazah')->insert([
                    'nim' => $nim,
                    'status_ijazah' => 'acc',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
            return response()->json(['status' => 'approved', 'message' => 'Ijazah telah di-approve.']);
        } else {
            DB::table('akd_draft_transkrip_ijazah')->where('nim', $nim)->update([
                'status_ijazah' => 'revisi',
                'updated_at' => now()
            ]);
            return response()->json(['status' => 'revisi', 'message' => 'Approval dibatalkan, kembali ke status revisi.']);
        }
    }
    public function approvalTranskrip(Request $request)
    {
        $nim = $request->nim_transkrip;
        $action = $request->action;

        if (!$nim || !in_array($action, ['approve', 'batal'])) {
            return response()->json(['error' => 'Data tidak valid.']);
        }

        $exists = DB::table('akd_draft_transkrip_ijazah')->where('nim', $nim)->exists();

        if ($action === 'approve') {
            if ($exists) {
                DB::table('akd_draft_transkrip_ijazah')->where('nim', $nim)->update([
                    'status_transkrip' => 'acc',
                    'catatan_transkrip' => '',
                    'updated_at' => now()
                ]);
            } else {
                DB::table('akd_draft_transkrip_ijazah')->insert([
                    'nim' => $nim,
                    'status_transkrip' => 'acc',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
            return response()->json(['status' => 'approved', 'message' => 'Ijazah telah di-approve.']);
        } else {
            DB::table('akd_draft_transkrip_ijazah')->where('nim', $nim)->update([
                'status_transkrip' => 'revisi',
                'updated_at' => now()
            ]);
            return response()->json(['status' => 'revisi', 'message' => 'Approval dibatalkan, kembali ke status revisi.']);
        }
    }
    public function draftStatus(Request $request)
    {
        // Ambil NIM mahasiswa dari session atau token
        $nim = session('nim');

        // Query ke tabel
        $data = DB::table('akd_draft_transkrip_ijazah')
            ->select(
                'status_ijazah',
                'catatan_ijazah',
                'status_transkrip',
                'catatan_transkrip'
            )
            ->where('nim', $nim)
            ->first();

        // Kalau data nggak ada
        if (!$data) {
            return response()->json([
                'error' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status_ijazah' => $data->status_ijazah,
            'catatan_ijazah' => $data->catatan_ijazah,
            'status_transkrip' => $data->status_transkrip,
            'catatan_transkrip' => $data->catatan_transkrip
        ]);
    }
    public function upload_berkas_aktivitas_mahasiswa(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'nama_file' => 'required|string',
            'lokasi_file' => 'required|url',
            'uploaded_by' => 'required|string'
        ]);

        try {
            DB::table('akd_aktivitas_mahasiswa')
                ->where('id', $request->id)
                ->update([
                    'berkas_kegiatan' => $request->nama_file,
                    'updated_at' => now(),
                    'status_validasi_pembimbing'  => "Proses Pengajuan",
                    'name_updated' => $request->uploaded_by
                ]);

            return response()->json(['success' => 'Berkas Pengajuan Aktivitas Mahasiswa berhasil disimpan!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menyimpan metadata soal.']);
        }
    }
    public function upload_berkas_mbkm_mahasiswa(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'nama_file' => 'required|string',
            'lokasi_file' => 'required|url',
            'uploaded_by' => 'required|string'
        ]);

        try {
            DB::table('akd_mbkm_mahasiswa')
                ->where('id', $request->id)
                ->update([
                    'berkas_kegiatan' => $request->nama_file,
                    'at_updated' => now(),
                    'status_validasi_doswal'  => "Proses Pengajuan",
                    'name_updated' => $request->uploaded_by
                ]);

            return response()->json(['success' => 'Berkas Pengajuan MBKM Mahasiswa berhasil disimpan!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menyimpan metadata soal.']);
        }
    }
    public function upload_berkas_cuti_mahasiswa(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'nama_file' => 'required|string',
            'lokasi_file' => 'required|url',
            'uploaded_by' => 'required|string'
        ]);

        try {
            // 1. Ambil data cuti mahasiswa berdasarkan id
            $cuti = DB::table('akd_cuti_mahasiswa')
                ->where('id', $request->id)
                ->first();

            if (!$cuti) {
                return response()->json(['error' => 'Data cuti tidak ditemukan.']);
            }

            // 2. Update file ke tabel cuti mahasiswa
            DB::table('akd_cuti_mahasiswa')
                ->where('id', $request->id)
                ->update([
                    'berkas_kegiatan1' => $request->nama_file,
                    'at_updated' => now(),
                    'name_updated' => $request->uploaded_by
                ]);

            // 3. Insert ke tabel detail
            DB::table('akd_detail_cuti_mahasiswa')->insert([
                'nim'               => $cuti->nim,
                'id_cuti'           => $request->id,
                'alasan_cuti'       => $cuti->alasan_cuti,
                'tahun_akademik'    => $cuti->tahun_akademik,
                'semester'          => $cuti->semester,
                'tgl_validasi'      => now(),
                'at_updated'        => now(),
                'berkas_kegiatan1'  => $request->nama_file,
                'status_validasi'   => "Proses Pengajuan Berkas 1",
                'name_updated'      => $request->uploaded_by
            ]);

            return response()->json(['success' => 'Berkas Pengajuan Cuti Mahasiswa berhasil disimpan!']);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal menyimpan metadata soal.',
                'message' => $e->getMessage() // <-- untuk debugging
            ]);
        }
    }

    public function upload_berkas_form_cuti_mahasiswa(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'nama_file' => 'required|string',
            'lokasi_file' => 'required|url',
            'uploaded_by' => 'required|string'
        ]);

        try {
            // 1. Ambil data cuti mahasiswa berdasarkan id
            $cuti = DB::table('akd_cuti_mahasiswa')
                ->where('id', $request->id)
                ->first();

            if (!$cuti) {
                return response()->json(['error' => 'Data cuti tidak ditemukan.']);
            }

            // 2. Update file ke tabel cuti mahasiswa
            DB::table('akd_cuti_mahasiswa')
                ->where('id', $request->id)
                ->update([
                    'berkas_kegiatan2' => $request->nama_file,
                    'at_updated' => now(),
                    'name_updated' => $request->uploaded_by
                ]);

            // 3. Insert ke tabel detail
            DB::table('akd_detail_cuti_mahasiswa')->insert([
                'nim'               => $cuti->nim,
                'id_cuti'           => $request->id,
                'alasan_cuti'       => $cuti->alasan_cuti,
                'tahun_akademik'    => $cuti->tahun_akademik,
                'semester'          => $cuti->semester,
                'tgl_validasi'      => now(),
                'at_updated'        => now(),
                'berkas_kegiatan2'  => $request->nama_file,
                'status_validasi'   => "Proses Pengajuan Berkas 2",
                'name_updated'      => $request->uploaded_by
            ]);

            return response()->json(['success' => 'Berkas Pengajuan Cuti Mahasiswa berhasil disimpan!']);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal menyimpan metadata soal.',
                'message' => $e->getMessage() // <-- untuk debugging
            ]);
        }
    }
    public function upload_berkas_bukti_bayar_mahasiswa(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'nama_file' => 'required|string',
            'lokasi_file' => 'required|url',
            'uploaded_by' => 'required|string'
        ]);

        try {
            // 1. Ambil data cuti mahasiswa berdasarkan id
            $cuti = DB::table('akd_cuti_mahasiswa')
                ->where('id', $request->id)
                ->first();

            if (!$cuti) {
                return response()->json(['error' => 'Data cuti tidak ditemukan.']);
            }

            // 2. Update file ke tabel cuti mahasiswa
            DB::table('akd_cuti_mahasiswa')
                ->where('id', $request->id)
                ->update([
                    'berkas_kegiatan3' => $request->nama_file,
                    'at_updated' => now(),
                    'name_updated' => $request->uploaded_by
                ]);

            // 3. Insert ke tabel detail
            DB::table('akd_detail_cuti_mahasiswa')->insert([
                'nim'               => $cuti->nim,
                'id_cuti'           => $request->id,
                'alasan_cuti'       => $cuti->alasan_cuti,
                'tahun_akademik'    => $cuti->tahun_akademik,
                'semester'          => $cuti->semester,
                'tgl_validasi'      => now(),
                'at_updated'        => now(),
                'berkas_kegiatan3'  => $request->nama_file,
                'status_validasi'   => "Proses Pengajuan Berkas 3",
                'name_updated'      => $request->uploaded_by
            ]);

            return response()->json(['success' => 'Berkas Pengajuan Cuti Mahasiswa berhasil disimpan!']);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal menyimpan metadata soal.',
                'message' => $e->getMessage() // <-- untuk debugging
            ]);
        }
    }
    public function upload_berkas_kerja_praktek(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'nama_file' => 'required|string',
            'lokasi_file' => 'required|url',
            'uploaded_by' => 'required|string'
        ]);

        try {
            DB::table('akd_kerja_praktek')
                ->where('id', $request->id)
                ->update([
                    'berkas_kp' => $request->nama_file,
                    'updated_at' => now(),
                    'name_updated' => $request->uploaded_by
                ]);

            return response()->json(['success' => 'Berkas KP berhasil disimpan!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menyimpan metadata soal.']);
        }
    }
    public function hapus_berkas_kerja_praktek(Request $request)
    {
        $hapus_berkas_kerja_praktek = $this->mahasiswa->hapus_berkas_kerja_praktek($request);

        return response()->json(['success' => true]);
    }
    public function hapus_berkas_skripsi(Request $request)
    {
        $hapus_berkas_skripsi = $this->mahasiswa->hapus_berkas_skripsi($request);

        return response()->json(['success' => true]);
    }
    public function hapus_berkas_aktivitas_mahasiswa(Request $request)
    {
        $hapus_berkas_aktivitas_mahasiswa = $this->mahasiswa->hapus_berkas_aktivitas_mahasiswa($request);

        return response()->json(['success' => true]);
    }
    public function hapus_berkas_mbkm_mahasiswa(Request $request)
    {
        $hapus_berkas_mbkm_mahasiswa = $this->mahasiswa->hapus_berkas_mbkm_mahasiswa($request);

        return response()->json(['success' => true]);
    }
    public function hapus_berkas_cuti_mahasiswa(Request $request)
    {
        $hapus_berkas_cuti_mahasiswa = $this->mahasiswa->hapus_berkas_cuti_mahasiswa($request);

        return response()->json(['success' => true]);
    }
    public function hapus_berkas_form_cuti_mahasiswa(Request $request)
    {
        $hapus_berkas_form_cuti_mahasiswa = $this->mahasiswa->hapus_berkas_form_cuti_mahasiswa($request);

        return response()->json(['success' => true]);
    }
    public function upload_berkas_skripsi(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'nama_file' => 'required|string',
            'lokasi_file' => 'required|url',
            'uploaded_by' => 'required|string'
        ]);

        try {
            DB::table('akd_skripsi')
                ->where('id', $request->id)
                ->update([
                    'berkas_skripsi' => $request->nama_file,
                    'updated_at' => now(),
                    'name_updated' => $request->uploaded_by
                ]);

            return response()->json(['success' => 'Berkas Skripsi berhasil disimpan!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menyimpan metadata soal.']);
        }
    }
    public function getRiwayatKurikulum(Request $request)
    {
        $nim = $request->nim;
        $kode_program_studi = $request->kode_program_studi;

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

            $dataSemester[] = [
                'semester' => $semester,
                'kiri' => $kiri
            ];
        }

        return response()->json([
            'mahasiswa' => $mahasiswa,
            'semesters' => $dataSemester
        ]);
    }
    public function ipkMahasiswa(Request $request)
    {
        $nim = $request->nim;

        // Ambil nilai terbaik tiap matakuliah
        $lap_ipk = DB::select("
            SELECT 
                mk.id_matakuliah,
                mk.sks_matakuliah,
                COALESCE(mk.bobot_nilai, 2) AS bobot_min, -- default 2
                MIN(t.nilai) AS nilai
            FROM akd_transkrip t
            JOIN akd_matakuliah mk ON t.id_matakuliah = mk.id_matakuliah
            WHERE t.nim = ?
            GROUP BY mk.id_matakuliah, mk.sks_matakuliah, mk.bobot_nilai
            ORDER BY mk.id_matakuliah ASC
        ", [$nim]);

        $sksjum = 0;
        $total  = 0;

        foreach ($lap_ipk as $row) {
            // konversi huruf → mutu
            $nilaangka = DB::table('akd_predikat_nilai_huruf')
                ->where('nilai_huruf_akhir', '=', $row->nilai)
                ->first();

            if ($nilaangka) {
                $mutu = $nilaangka->mutu;
                $bobot_min = $row->bobot_min ?? 2; // default 2

                // hanya hitung SKS kalau mutu >= bobot minimal
                if ($mutu >= $bobot_min) {
                    $sksjum += $row->sks_matakuliah;
                    $total  += ($mutu * $row->sks_matakuliah);
                }
            }
        }

        $ipk = round(($sksjum == 0 ? 0 : $total / $sksjum), 2);

        // Data mahasiswa
        $mhs = DB::table('akd_mahasiswa')->where('nim', $nim)->first();

        return response()->json([
            'nim'        => $nim,
            'nama'       => $mhs ? $mhs->nama_mahasiswa : '-',
            'total_sks'  => $sksjum,
            'total_bobot' => $total,
            'ipk'        => $ipk
        ]);
    }
    public function infoAkademik(Request $request)
    {
        $nim = $request->nim;

        $data = DB::select("
            SELECT m.nama_matakuliah, d.nilai_akhir_huruf, d.nilai_akhir_angka
            FROM akd_detail_krs d
            LEFT JOIN akd_krs k ON d.id_krs = k.id_krs
            LEFT JOIN akd_heregistrasi h ON k.id_heregistrasi = h.id_heregistrasi
            LEFT JOIN akd_kelas_kuliah kk ON d.id_kelas = kk.id_kelas
            LEFT JOIN akd_penawaran_matakuliah pmk ON kk.id_tawar = pmk.id_tawar
            LEFT JOIN akd_matakuliah m ON pmk.id_matakuliah = m.id_matakuliah
            WHERE h.nim = ?
            AND (
                    LOWER(m.nama_matakuliah) LIKE '%ta%' 
                OR LOWER(m.nama_matakuliah) LIKE '%tugas akhir%'
                OR LOWER(m.nama_matakuliah) LIKE '%kerja praktek%' 
                OR LOWER(m.nama_matakuliah) LIKE '%kkn%'
                OR LOWER(m.nama_matakuliah) LIKE '%skripsi%'
                OR LOWER(m.nama_matakuliah) LIKE '%magang%'
            )
        ", [$nim]);

        $result = [
            'skripsi'  => '-',
            'kerja praktek'  => '-',
            'kkn'  => '-',
            'magang'  => '-',
            'ta'  => '-',
        ];

        foreach ($data as $row) {
            $nama = strtolower($row->nama_matakuliah);
            if (strpos($nama, 'skripsi') !== false || strpos($nama, 'SKRIPSI') !== false) {
                $result['skripsi'] = $row->nilai_akhir_huruf ?: $row->nilai_akhir_angka ?: '-';
            } elseif (strpos($nama, 'kp') !== false || strpos($nama, 'KERJA PRAKTEK') !== false) {
                $result['kp'] = $row->nilai_akhir_huruf ?: $row->nilai_akhir_angka ?: '-';
            } elseif (strpos($nama, 'kkn') !== false || strpos($nama, 'Kuliah Kerja Nyata') !== false) {
                $result['kkn'] = $row->nilai_akhir_huruf ?: $row->nilai_akhir_angka ?: '-';
            } elseif (strpos($nama, 'magang') !== false || strpos($nama, 'MAGANG') !== false) {
                $result['magang'] = $row->nilai_akhir_huruf ?: $row->nilai_akhir_angka ?: '-';
            }
        }

        // kalau semuanya '-' berarti tidak ada data sama sekali
        if ($result['ta'] == '-' && $result['kerja praktek'] == '-') {
            return response()->json(['show' => false]);
        }

        return response()->json([
            'show' => true,
            'ta'   => $result['ta'],
            'kerja praktek'   => $result['kerja praktek'],
        ]);
    }
    public function buatvapertagihanmahasiswa(Request $request)
    {
        $buatvapertagihanmahasiswa = $this->mahasiswa->buatvapertagihanmahasiswa($request);
        return $buatvapertagihanmahasiswa;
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
    public function upload_foto_profil_mhs(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'nama_file' => 'required|string',
            'lokasi_file' => 'required|url'
        ]);

        try {
            DB::table('akd_mahasiswa')
                ->where('nim', $request->id)
                ->update([
                    'foto' => $request->nama_file
                ]);

            return response()->json(['success' => 'Upload Foto berhasil disimpan!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menyimpan metadata soal.']);
        }
    }

}
