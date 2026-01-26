<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; //untuk raw DB
use Illuminate\Support\Facades\Session; //untuk raw DB
use Illuminate\Support\Facades\Validator;
use App\Models\Mdekanat;

class Dekanat extends Controller
{
    //
    public function __construct()
    {
        $this->dekanat = new Mdekanat();
        // $session_mahasiswa = DB::table('session_mahasiswa')->select('username')->first();
    }

    public function data_acckrs(Request $request)
    {
        $data_acckrs = $this->dekanat->data_acckrs($request);
        return $data_acckrs;
    }

    public function ubahstatus_acckrs(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_her' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $ubahstatus_acckrs = $this->dekanat->ubahstatus_acckrs($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function edit_password_dekanadmin(Request $request)
    {
        $this->dekanat->edit_password_dekanadmin($request);
        return response()->json(['success' => 'Password berhasil diubah !']);
    }
    public function data_makulpenawaran(Request $request)
    {
        $data_makulpenawaran = $this->dekanat->data_makulpenawaran($request);
        return $data_makulpenawaran;
    }

    public function data_makul_ba_ujian(Request $request)
    {
        $data_makul_ba_ujian = $this->dekanat->data_makul_ba_ujian($request);
        return $data_makul_ba_ujian;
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

    public function simpan_nilai_uas(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_detail_krs' => 'required',
            'nilai_akhir_huruf' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {

            // DB::beginTransaction();
            try {
                $this->akademik->simpan_nilai_uas($request);
                // DB::commit();
            } catch (\Exception $e) {
                // DB::rollback();
                return response()->json(['error' => $e->getMessage()]);
            }
            return response()->json(['success' => 'Data nilai berhasil disimpan !']);
        }
    }

    public function data_transkripnilai(Request $request)
    {
        $data_transkripnilai = $this->dekanat->data_transkripnilai($request);
        return $data_transkripnilai;
    }
    public function dosenwali(Request $request)
    {
        $data_dosenwali = $this->dekanat->dosenwali($request);
        return $data_dosenwali;
    }
    public function daftarmhs_pa(Request $request)
    {
        $daftarmhs_pa = $this->dekanat->daftarmhs_pa($request);
        return $daftarmhs_pa;
    }
    public function daftar_mahasiswa(Request $request)
    {
        $daftar_mahasiswa = $this->dekanat->daftar_mahasiswa($request);
        return $daftar_mahasiswa;
    }
    public function list_mhs_already(Request $request)
    {
        $list_mhs_already = $this->dekanat->list_mhs_already($request);
        return $list_mhs_already;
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
            $this->dekanat->save_mhs_dosenwali($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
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
            $this->dekanat->nonaktif_mhs_dosenwali($request);

            return response()->json(['success' => 'Data berhasil dinonaktifkan !']);
        }
    }

    public function hapus_mhs_dosen_wali(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'nim' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $this->dekanat->hapus_mhs_dosen_wali($request);

            return response()->json(['success' => 'Data berhasil dihapus !']);
        }
    }

    public function ubahstatus_kerjapraktek(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $ubahstatus_kerjapraktek = $this->dekanat->ubahstatus_kerjapraktek($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }

    public function ubahstatus_skripsi(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $ubahstatus_skripsi = $this->dekanat->ubahstatus_skripsi($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function ubahstatus_aktivitasmahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_aktivitas' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $ubahstatus_aktivitasmahasiswa = $this->dekanat->ubahstatus_aktivitasmahasiswa($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function ubahstatus_mbkmmahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $ubahstatus_mbkmmahasiswa = $this->dekanat->ubahstatus_mbkmmahasiswa($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function ubahstatus_pengajuancutimahasiswa(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'id_cuti' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {
            $ubahstatus_pengajuancutimahasiswa = $this->dekanat->ubahstatus_pengajuancutimahasiswa($request);

            return response()->json(['success' => 'Data berhasil diubah !']);
        }
    }
    public function dekanat_tampil_pengajuancutimahasiswa(Request $request)
    {
        $tampilcutimahasiswa = $this->dekanat->dekanat_tampil_pengajuancutimahasiswa($request);
        return $tampilcutimahasiswa;
    }
    public function tampilstatusdetailcutimahasiswa(Request $request)
    {
        $rows = $this->dekanat->tampilstatusdetailcutimahasiswa($request);

        $map = [
            "Proses Pengajuan" => "Diproses Bagian Dekanat, Silahkan Upload Berkas Surat Permohonan Cuti & Form Cuti Kuliah.",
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
    public function datakuesionerdosen(Request $request)
    {
        $datakuesionerdosen = $this->dekanat->datakuesionerdosen($request);
        return $datakuesionerdosen;
    }
    public function profil_personal(Request $request)
    {
        $profil_personal = $this->dekanat->profil_personal($request);
        return $profil_personal;
    }
    public function edit_personal(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'kode_dosen' => 'required',
            'nik_ktp' => 'required',
            'nama_lengkap' => 'required',
            'email_side' => 'required|email',
            'emailup_side' => 'required|email',
            'phone_side' => 'required',
            'phonerumah_side' => 'required',
            'alamat_asal' => 'required',
        ]);

        if ($validation->fails()) {
            return response()->json([
                'error' => true,
                'messages' => $validation->errors()->all()
            ]);
        }

        $updateData = [
            'nama' => $request->nama_lengkap,
            'nik' => $request->nik_ktp,
            'email' => $request->email_side,
            'email_up' => $request->emailup_side,
            'telp_rumah' => $request->phonerumah_side,
            'hp' => $request->phone_side,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tgl_lahir,
            'id_provinsi' => $request->kode_provinsi,
            'id_kabupaten' => $request->kode_kabupaten,
            'alamat' => $request->alamat_asal,
            'jenis_kelamin' => $request->jenis_kelamin,
            'id_agama' => $request->editagama
        ];

        $result = DB::table('simpeg_pegawai')
            ->where('id', $request->kode_dosen)
            ->update($updateData);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil diperbarui'
            ]);
        } else {
            return response()->json([
                'error' => true,
                'message' => 'Tidak ada perubahan data atau gagal update'
            ]);
        }
    }

    public function tampil_kerjapraktek(Request $request)
    {
        $tampilkerjapraktek = $this->dekanat->tampil_kerjapraktek($request);
        return $tampilkerjapraktek;
    }
    public function tampil_skripsi(Request $request)
    {
        $tampilskripsi = $this->dekanat->tampil_skripsi($request);
        return $tampilskripsi;
    }
   public function updatenilaikp(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'nilai_kp' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validation->errors()->first()
            ]);
        }

        $updatenilaikp = $this->dekanat->updatenilaikp($request);

        if ($updatenilaikp) {
            return response()->json([
                'status' => 'success',
                'message' => 'Nilai berhasil disimpan.'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Update database gagal.'
            ]);
        }
    }

    public function getPredikatNilaiHuruf()
    {
        $data = DB::table('akd_predikat_nilai_huruf')
            ->select('nilai_huruf_akhir', 'mutu', 'predikat')
            ->orderBy('nilai_huruf_akhir', 'desc')
            ->get();

        return response()->json(['data' => $data]);
    }
    public function resetnilaikp(Request $request)
    {
            $resetnilaikp = $this->dekanat->resetnilaikp($request);

            return response()->json(['success' => true]);
    } 
    public function resetnilaiskripsi(Request $request)
    {
            $resetnilaiskripsi = $this->dekanat->resetnilaiskripsi($request);

            return response()->json(['success' => true]);
    } 
    public function updatenilaiskripsi(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'nilai_skripsi' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validation->errors()->first()
            ]);
        }

        $updatenilaiskripsi = $this->dekanat->updatenilaiskripsi($request);

        if ($updatenilaiskripsi) {
            return response()->json([
                'status' => 'success',
                'message' => 'Nilai berhasil disimpan.'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Update database gagal.'
            ]);
        }
    }
    public function dekanat_tampil_aktivitasmahasiswa(Request $request)
    {
        $tampilaktivitasmahasiswa = $this->dekanat->dekanat_tampil_aktivitasmahasiswa($request);
        return $tampilaktivitasmahasiswa;
    }
    public function dekanat_tampil_mbkmmahasiswa(Request $request)
    {
        $tampilmbkmmahasiswa = $this->dekanat->dekanat_tampil_mbkmmahasiswa($request);
        return $tampilmbkmmahasiswa;
    }
    // Daftar Hadir Ujian
    public function hasilstudi(Request $request)
    {
        $datahasilstudi = $this->dekanat->hasilstudi($request);
        return $datahasilstudi;
    }
    
    public function upload_foto(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'nama_file' => 'required|string',
            'lokasi_file' => 'required|url'
        ]);

        try {
            DB::table('simpeg_pegawai')
                ->where('id', $request->id)
                ->update([
                    'foto' => $request->nama_file
                ]);

            return response()->json(['success' => 'Upload Foto berhasil disimpan!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menyimpan metadata soal.']);
        }
    }
    // Daftar Hadir Kuliah
    public function daftarhadirkuliah(Request $request)
    {

        $daftarhadirkuliah = $this->dekanat->daftarhadirkuliah($request);
        return $daftarhadirkuliah;
    }
    public function tampilprogramstudi(Request $request)
    {
        $tampilprogramstudi = $this->dekanat->tampilprogramstudi($request);
        return $tampilprogramstudi;
    }
    public function cetakdaftarhadirkuliah(Request $request)
    {
        $cetakdaftarhadirkuliah = $this->dekanat->cetakdaftarhadirkuliah($request);
        return $cetakdaftarhadirkuliah;
    }
    public function getdaftarhadirkuliah_cetak(Request $request)
    {
        $getdaftarhadirkuliah_cetak = $this->dekanat->getdaftarhadirkuliah_cetak($request);
        return $getdaftarhadirkuliah_cetak;
    }
    public function select_rps_matakuliah(Request $request)
    {
        $select_rps_matakuliah = $this->dekanat->select_rps_matakuliah($request);
        return $select_rps_matakuliah;
    }

}
