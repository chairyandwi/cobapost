<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB; //untuk raw DB
use Illuminate\Support\Facades\Session; //untuk raw DB
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class Mdekanat extends Model
{
    use HasFactory;

    public function data_acckrs(Request $request)
    {

        if ($request->dosen_wali == 1) {

            $data_acckrs = DB::select("SELECT akd_heregistrasi.id_heregistrasi, akd_krs.id_krs, akd_mahasiswa.nim,akd_mahasiswa.nama_mahasiswa, akd_krs.ip_kumulatif, akd_krs.batas_sks, akd_krs.sks_bayar, akd_krs.sks_ambil, akd_heregistrasi.krs, akd_program_studi.nama_program_studi, akd_heregistrasi.tahun, akd_heregistrasi.semester, IFNULL(telp,'-') AS no_hp
            FROM
            akd_heregistrasi
            INNER JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi
            INNER JOIN akd_mahasiswa ON akd_heregistrasi.nim = akd_mahasiswa.nim
            INNER JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi = akd_program_studi.kode_program_studi
            LEFT JOIN adm_camaba ON adm_camaba.no_pendaftaran = akd_mahasiswa.no_pendaftaran
            WHERE
            akd_heregistrasi.tahun = '" . $request->tahun . "' AND
            akd_heregistrasi.semester = '" . $request->semester . "' AND
            akd_mahasiswa.id_dosen_wali = '" . $request->id_dosen . "' GROUP BY akd_mahasiswa.nim ORDER BY akd_heregistrasi.krs ASC");
        } else {

            $data_acckrs = DB::select("SELECT akd_heregistrasi.id_heregistrasi, akd_krs.id_krs, akd_mahasiswa.nim,akd_mahasiswa.nama_mahasiswa, akd_krs.ip_kumulatif, akd_krs.batas_sks, akd_krs.sks_bayar, akd_krs.sks_ambil, akd_heregistrasi.krs, akd_program_studi.nama_program_studi, akd_heregistrasi.tahun, akd_heregistrasi.semester, IFNULL(telp,'-') AS no_hp
            FROM
            akd_heregistrasi
            INNER JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi
            INNER JOIN akd_mahasiswa ON akd_heregistrasi.nim = akd_mahasiswa.nim
            INNER JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi = akd_program_studi.kode_program_studi
            LEFT JOIN adm_camaba ON adm_camaba.no_pendaftaran = akd_mahasiswa.no_pendaftaran
            WHERE
            akd_heregistrasi.tahun = '" . $request->tahun . "' AND
            akd_heregistrasi.semester = '" . $request->semester . "' AND
            akd_mahasiswa.kode_fakultas = '" . $request->kode_fakultas . "' GROUP BY akd_mahasiswa.nim ORDER BY akd_heregistrasi.krs ASC");
        }
        return $data_acckrs;
    }

    public function data_transkripnilai(Request $request)
    {
        $data_transkripnilai = DB::select("SELECT * FROM akd_mahasiswa 
        JOIN akd_transkrip ON akd_mahasiswa.nim=akd_transkrip.nim
        JOIN akd_program_pendidikan ON akd_mahasiswa.kode_program_pendidikan=akd_program_pendidikan.kode_program_pendidikan
        JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi=akd_program_studi.kode_program_studi 
        WHERE akd_mahasiswa.tahun_angkatan='" . $request->tahun . "' 
        AND akd_mahasiswa.kode_fakultas='" . $request->kode_fakultas . "' 
        GROUP BY akd_transkrip.nim");
        return $data_transkripnilai;
    }

    public function ubahstatus_acckrs(Request $request)
    {


        $ubahstatus_acckrs = DB::table('akd_heregistrasi')
            ->where('id_heregistrasi', $request->id_her)
            ->update([
                'krs'  =>  $request->value
            ]);

        return $ubahstatus_acckrs;
    }

    public function dosenwali(Request $request)
    {
        $dosenwali = DB::select("SELECT id_userpeg, id_pegawai, email_login, nidn, CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS dosen, 
        kode_prodi, nama_program_studi, password, akd_program_studi.kode_fakultas, dosen_wali
        FROM user_dosen 
        INNER JOIN simpeg_pegawai ON user_dosen.id_pegawai = simpeg_pegawai.id
        INNER JOIN akd_program_studi ON akd_program_studi.kode_program_studi = simpeg_pegawai.kode_prodi
        INNER JOIN akd_fakultas ON akd_fakultas.kode_fakultas = akd_program_studi.kode_fakultas
        WHERE akd_program_studi.kode_fakultas = '" . $request->kode_fakultas . "' ORDER BY dosen_wali DESC");
        return $dosenwali;
    }

    public function daftarmhs_pa(Request $request)
    {
        $daftarmhs_pa = DB::select("SELECT akd_mahasiswa.nim, nama_mahasiswa, tahun_angkatan,nama_agama,nama_program_pendidikan, nama_program_studi, telp AS no_hp, CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS dosen_wali, IF(sks_ambil > 0, 'KRS','Tidak KRS') AS status_krs,tbl1.nim AS cekher,akd_mahasiswa.semester,akd_mahasiswa.lulus 
        FROM akd_mahasiswa 
        LEFT JOIN adm_camaba ON adm_camaba.no_pendaftaran = akd_mahasiswa.no_pendaftaran
        LEFT JOIN mst_agama ON akd_mahasiswa.kode_agama = mst_agama.kode_agama
        LEFT JOIN akd_program_pendidikan ON akd_mahasiswa.kode_program_pendidikan = akd_program_pendidikan.kode_program_pendidikan
        LEFT JOIN (SELECT akd_heregistrasi.nim,akd_krs.sks_ambil FROM akd_heregistrasi
        LEFT JOIN akd_krs ON akd_krs.id_heregistrasi = akd_heregistrasi.id_heregistrasi WHERE akd_heregistrasi.tahun = '" . $request->tahun . "' AND akd_heregistrasi.semester='" . $request->semester . "') AS tbl1 ON akd_mahasiswa.nim=tbl1.nim 
        LEFT JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi = akd_program_studi.kode_program_studi
        LEFT JOIN simpeg_pegawai ON simpeg_pegawai.id = akd_mahasiswa.id_dosen_wali
        WHERE akd_mahasiswa.lulus=0 AND akd_program_studi.kode_fakultas = '" . $request->kode_fakultas . "' ORDER BY tahun_angkatan DESC");

        return $daftarmhs_pa;
    }
    public function edit_password_dekanadmin(Request $request)
    {
        $edit_password_dekanadmin = DB::table('user')
            ->where('username', $request->username)
            ->update([
                'pass'  =>  md5($request->password_baru)
            ]);
        return $edit_password_dekanadmin;
    }

    public function data_makul_ba_ujian(Request $request)
    {
        $makulpenawaran = DB::select("SELECT akd_penawaran_matakuliah.*, akd_matakuliah.*, akd_kelas_kuliah.*, akd_program_studi.*,
            CONCAT_WS('-',DATE_FORMAT(jam_mulai,'%H:%i'), DATE_FORMAT(jam_selesai,'%H:%i')) AS waktu, simpeg_pegawai.*, IF(akd_penawaran_matakuliah.semester = '1', CONCAT_WS('','Ganjil ', CONCAT_WS('/',tahun, tahun+1) ) , CONCAT_WS('','Genap ', CONCAT_WS('/',tahun, tahun+1))) AS tahun_akademik,
            CONCAT_WS('', gelar_depan, nama, gelar_belakang) AS fullname,
            (SELECT COUNT(id_ba_ujian) FROM akd_berita_acara_ujian WHERE id_kelas=akd_kelas_kuliah.id_kelas AND jenis_ujian = 'uts') AS bt_uts,
            (SELECT COUNT(id_ba_ujian) FROM akd_berita_acara_ujian WHERE id_kelas=akd_kelas_kuliah.id_kelas AND jenis_ujian = 'uas') AS bt_uas
            FROM akd_kelas_kuliah
            JOIN akd_penawaran_matakuliah ON akd_penawaran_matakuliah.id_tawar=akd_kelas_kuliah.id_tawar
            JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah
            JOIN akd_program_studi ON akd_penawaran_matakuliah.kode_program_studi=akd_program_studi.kode_program_studi 
            JOIN simpeg_pegawai ON akd_penawaran_matakuliah.kode_dosen = simpeg_pegawai.id
            WHERE akd_penawaran_matakuliah.tahun='" . $request->tahun . "' AND akd_penawaran_matakuliah.semester='" . $request->semester . "' AND akd_program_studi.kode_fakultas = '" . $request->kode_fakultas . "'");

        return $makulpenawaran;
    }

    // Mahasiswa
    public function daftar_mahasiswa(Request $request)
    {
        $daftar_mahasiswa = DB::select("SELECT a.nim,a.nama_mahasiswa,b.nama_program_studi, b.kode_program_studi, tahun_angkatan
        FROM akd_mahasiswa a 
        JOIN akd_program_studi b ON a.kode_program_studi=b.kode_program_studi 
        WHERE b.kode_program_studi = '" . $request->kode_prodi . "' AND a.lulus='0' AND a.nim NOT IN 
        (SELECT nim FROM akd_mahasiswa WHERE id_dosen_wali !=0 AND nim IS NOT NULL)
        ORDER BY a.id_mhs DESC");
        return $daftar_mahasiswa;
    }

    public function list_mhs_already(Request $request)
    {
        $list_mhs_already = DB::select("SELECT a.nim,a.nama_mahasiswa,b.nama_program_studi, b.kode_program_studi, tahun_angkatan
        FROM akd_mahasiswa a 
        JOIN akd_program_studi b ON a.kode_program_studi=b.kode_program_studi 
        WHERE b.kode_program_studi = '" . $request->kode_prodi . "' AND id_dosen_wali='" . $request->id . "'
        ORDER BY a.id_mhs DESC");
        return $list_mhs_already;
    }

    public function save_mhs_dosenwali(Request $request)
    {

        // if (count($request->nim) > 0) {
        //     foreach ($request->nim as $item => $v) {
        DB::table('akd_mahasiswa')
            ->where('nim', $request->nim)
            ->update([
                'id_dosen_wali' => $request->id_pegawai
            ]);
        //     }
        // }

        DB::table('user_dosen')
            ->where('id_pegawai', $request->id_pegawai)
            ->update([
                'dosen_wali' => 1
            ]);


        return true;
    }

    public function nonaktif_mhs_dosenwali(Request $request)
    {


        $cek_mhs = DB::select("SELECT nim
        FROM akd_mahasiswa WHERE id_dosen_wali = '" . $request->id_pegawai . "'");

        if (count($cek_mhs) > 0) {
            foreach ($cek_mhs as $item) {
                DB::table('akd_mahasiswa')
                    ->where('nim', $item->nim)
                    ->update([
                        'id_dosen_wali' => 0
                    ]);
            }
        }

        DB::table('user_dosen')
            ->where('id_pegawai', $request->id_pegawai)
            ->update([
                'dosen_wali' => 0
            ]);


        return true;
    }

    public function hapus_mhs_dosen_wali(Request $request)
    {
        $query = DB::table('akd_mahasiswa')
            ->where('nim', $request->nim)
            ->update([
                'id_dosen_wali' => 0
            ]);

        return $query;
    }

    public function simpan_nilai_uts(Request $request)
    {
        if (count($request->id_detail_krs) > 0) {
            // var_dump($request);
            foreach ($request->id_detail_krs as $item => $v) {
                $id_detail_krs = $request->id_detail_krs[$item];

                DB::table('akd_detail_krs')
                    ->where('id_detail_krs', $id_detail_krs)
                    ->update([
                        'nilai_uts'  =>  $request->nilai_uts[$item],
                        'dtime_update'  =>  date('Y-m-d H:i:s')
                    ]);
            }
        }
    }
    public function simpan_nilai_uas(Request $request)
    {
        if (count($request->id_detail_krs) > 0) {
            // $cek = [];
            foreach ($request->id_detail_krs as $item => $v) {
                $id_detail_krs = $request->id_detail_krs[$item];

                if (!empty($request->nilai_akhir_huruf[$item])) {
                    $nilai_akhir_huruf = $request->nilai_akhir_huruf[$item];
                    $nilai = collect(DB::select("SELECT mutu FROM akd_predikat_nilai_huruf WHERE nilai_huruf_akhir = '" . $nilai_akhir_huruf . "'"));
                    $nilaimutu = $nilai->first()->mutu;
                } else {
                    $nilaimutu = '';
                }
                DB::table('akd_detail_krs')
                    ->where('id_detail_krs', $id_detail_krs)
                    ->update([
                        'nilai_akhir_huruf'  =>  $request->nilai_akhir_huruf[$item],
                        'nilai_akhir_angka'  =>  $nilaimutu,
                        'dtime_update'  =>  date('Y-m-d H:i:s')
                    ]);

                $nim = $request->nim[$item];
                $idMatkul = $request->id_matakuliah[$item];
                $tahunKurikulum = $request->tahun_kurikulum[$item];

                $mhs = DB::table('akd_mahasiswa')
                    ->where('nim', $nim)
                    ->select('tahun_kurikulum')
                    ->first();
                if ($mhs) {
                    $konv = DB::table('akd_konversi_matakuliah as k')
                        ->join('akd_matakuliah as mk_lama', 'mk_lama.id_matakuliah', '=', 'k.id_matakuliah_lama')
                        ->where('k.id_matakuliah_baru', $idMatkul)
                        ->where('mk_lama.tahun_kurikulum', $mhs->tahun_kurikulum)
                        ->select('k.id_matakuliah_lama', 'mk_lama.tahun_kurikulum')
                        ->first();
                    if ($konv) {
                        $idMatkul = $konv->id_matakuliah_lama;
                        $tahunKurikulum = $konv->tahun_kurikulum;
                    }
                }

                //transkrip
                $cek_nilai = DB::select("SELECT id_transkrip, id_matakuliah, tahun_kurikulum from akd_transkrip where nim='" . $nim . "' and id_matakuliah='" . $idMatkul . "' and tahun_kurikulum='" . $tahunKurikulum . "'");

                if (count($cek_nilai) > 0) {
                    DB::table('akd_transkrip')
                        ->where('nim', $nim)
                        ->where('id_matakuliah', $idMatkul)
                        ->where('tahun_kurikulum', $tahunKurikulum)
                        ->update([
                            'nilai'  =>  $request->nilai_akhir_huruf[$item]
                        ]);
                } else {
                    DB::table('akd_transkrip')->insert([
                        'nim'  =>  $nim,
                        'id_matakuliah'  =>  $idMatkul,
                        'tahun_kurikulum'  =>  $tahunKurikulum,
                        'nilai'  =>  $request->nilai_akhir_huruf[$item]
                    ]);
                }
            }
        }
    }

    public function ubahstatus_kerjapraktek(Request $request)
    {


        $ubahstatus_kerjapraktek = DB::table('akd_kerja_praktek')
            ->where('id', $request->id)
            ->update([
                'status_validasi_pembimbing'  =>  $request->value
            ]);

        return $ubahstatus_kerjapraktek;
    }
    public function ubahstatus_skripsi(Request $request)
    {


        $ubahstatus_skripsi = DB::table('akd_skripsi')
            ->where('id', $request->id)
            ->update([
                'status_validasi_pembimbing'  =>  $request->value
            ]);

        return $ubahstatus_skripsi;
    }

    public function ubahstatus_aktivitasmahasiswa(Request $request)
    {


        $ubahstatus_aktivitasmahasiswa = DB::table('akd_aktivitas_mahasiswa')
            ->where('id', $request->id_aktivitas)
            ->update([
                'status_validasi_pembimbing'  =>  $request->value
            ]);

        return $ubahstatus_aktivitasmahasiswa;
    }

    public function ubahstatus_mbkmmahasiswa(Request $request)
    {


        $ubahstatus_mbkmmahasiswa = DB::table('akd_mbkm_mahasiswa')
            ->where('id', $request->id)
            ->update([
                'status_validasi_doswal'  =>  $request->value,
                'name_updated_status'  =>  $request->session_nama,
                'updated_status_at'  =>  NOW(),
            ]);

        return $ubahstatus_mbkmmahasiswa;
    }
    public function ubahstatus_pengajuancutimahasiswa(Request $request)
    {
        try {
            // 1. Ambil data cuti berdasarkan ID
            $cuti = DB::table('akd_cuti_mahasiswa')
                ->where('id', $request->id_cuti)
                ->first();

            if (!$cuti) {
                return response()->json(['error' => 'Data cuti tidak ditemukan']);
            }

            // 2. Tentukan nilai status_dekanat berdasarkan status_validasi
            $status_dekanat = null; // default
            if ($request->value === 'Diterima Dekanat') {
                $status_dekanat = 1;
            } elseif ($request->value === 'Ditolak Dekanat') {
                $status_dekanat = 0;
            }

            // 3. Update tabel akd_cuti_mahasiswa
            $updateData = [
                'status_validasi' => $request->value,
                'name_updated'    => $request->uploaded_by ?? 'System',
                'at_updated'      => now(),
            ];

            // Tambahkan kolom status_dekanat hanya jika ada nilainya (tidak null)
            if (!is_null($status_dekanat)) {
                $updateData['status_dekanat'] = $status_dekanat;
            }

            DB::table('akd_cuti_mahasiswa')
                ->where('id', $request->id_cuti)
                ->update($updateData);

            // 4. Insert ke tabel riwayat akd_detail_cuti_mahasiswa
            DB::table('akd_detail_cuti_mahasiswa')->insert([
                'nim'               => $cuti->nim,
                'id_cuti'           => $cuti->id,
                'alasan_cuti'       => $cuti->alasan_cuti,
                'tahun_akademik'    => $cuti->tahun_akademik,
                'semester'          => $cuti->semester,
                'tgl_validasi'      => now(),
                'at_updated'        => now(),
                'berkas_kegiatan1'  => $cuti->berkas_kegiatan1 ?? null,
                'status_validasi'   => $request->value,
                'name_updated'      => $request->uploaded_by ?? 'System'
            ]);

            return response()->json(['success' => 'Status pengajuan berhasil diperbarui!']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }


    public function tampilstatusdetailcutimahasiswa($request)
    {

        return DB::table('akd_detail_cuti_mahasiswa as a')
            ->leftJoin('akd_mahasiswa as b', 'b.nim', 'a.nim')
            ->where('a.id_cuti', $request->id_cuti) // ✅ ini yang benar
            ->orderBy('a.tgl_validasi', 'asc')
            ->select('a.*', 'b.nama_mahasiswa')
            ->get();
    }
    // Penilaian Kuesioner Dosen
    public function datakuesionerdosen(Request $request)
    {
        $thn = $request->tahunajaran;
        $datakuesionerdosen = DB::select("SELECT *, CONCAT_WS('', sp1.gelar_depan, sp1.nama, sp1.gelar_belakang) AS dosen1 FROM akd_kuesioner_dosen a LEFT JOIN akd_penawaran_matakuliah b ON b.id_tawar=a.id_penawaran_matkul LEFT JOIN akd_program_studi d ON d.kode_program_studi=b.kode_program_studi LEFT JOIN akd_matakuliah e ON b.id_matakuliah=e.id_matakuliah LEFT JOIN simpeg_pegawai sp1 ON sp1.id = b.kode_dosen LEFT JOIN akd_kelas_kuliah f ON f.id_tawar=b.id_tawar where b.kode_dosen = '" . $request->id_dosen . "' OR b.kode_dosen2 = '" . $request->id_dosen . "' AND b.tahun LIKE '%$thn%' GROUP BY a.id_penawaran_matkul ORDER BY a.tgl_penilaian ASC");
        return $datakuesionerdosen;
    }

    public function profil_personal(Request $request)
    {
        $kodeDosen = $request->kode_dosen;
        $username = $request->header('username');

        $profil_personal = null;

        if (!empty($kodeDosen)) {
            $profil_personal = $this->profil_personal_by_id($kodeDosen);
        }

        if (empty($profil_personal) && !empty($username)) {
            $profil_personal = $this->profil_personal_by_username($username);
        }

        if (empty($profil_personal) && !empty($username)) {
            $kodeDosenByEmail = DB::connection('mysql')
                ->table('simpeg_pegawai')
                ->where('email', $username)
                ->orWhere('email_up', $username)
                ->value('id');

            if (!empty($kodeDosenByEmail)) {
                $profil_personal = $this->profil_personal_by_id($kodeDosenByEmail);
            }
        }

        return $profil_personal;
    }

    private function profil_personal_by_username($username)
    {
        return DB::connection('mysql')
            ->table('user_dosen')
            ->join('simpeg_pegawai', 'user_dosen.id_pegawai', '=', 'simpeg_pegawai.id')
            ->leftJoin('akd_program_studi', 'akd_program_studi.kode_program_studi', '=', 'simpeg_pegawai.kode_prodi')
            ->leftJoin('akd_fakultas', 'akd_fakultas.kode_fakultas', '=', 'akd_program_studi.kode_fakultas')
            ->leftJoin('simpeg_jenis', 'simpeg_jenis.id', '=', 'simpeg_pegawai.kode_jenis')
            ->leftJoin('mst_jenis_kelamin', 'mst_jenis_kelamin.nama_jenis_kelamin', '=', 'simpeg_pegawai.jenis_kelamin')
            ->leftJoin('mst_agama', 'mst_agama.kode_agama', '=', 'simpeg_pegawai.id_agama')
            ->leftJoin('adm_provinsi', 'adm_provinsi.kode_provinsi', '=', 'simpeg_pegawai.id_provinsi')
            ->leftJoin('adm_kabupaten', 'adm_kabupaten.kode_kabupaten', '=', 'simpeg_pegawai.id_kabupaten')
            ->leftJoin('adm_kecamatan', 'adm_kecamatan.kode_kecamatan', '=', 'simpeg_pegawai.id_kecamatan')
            ->where('user_dosen.email_login', $username)
            ->selectRaw("*, simpeg_pegawai.id AS id_pegdosen, CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama, gelar_belakang) AS dosen,
                kode_prodi, nama_program_studi, akd_program_studi.kode_fakultas,
                CONCAT_WS(' ', simpeg_pegawai.alamat, nama_kecamatan, nama_kabupaten, nama_provinsi) AS alamat_lengkap,
                COALESCE(mst_agama.nama_agama, simpeg_pegawai.id_agama) AS nama_agama,
                mst_agama.kode_agama AS kode_agama")
            ->first();
    }

    private function profil_personal_by_id($kodeDosen)
    {
        return DB::connection('mysql')
            ->table('simpeg_pegawai')
            ->leftJoin('akd_program_studi', 'akd_program_studi.kode_program_studi', '=', 'simpeg_pegawai.kode_prodi')
            ->leftJoin('akd_fakultas', 'akd_fakultas.kode_fakultas', '=', 'akd_program_studi.kode_fakultas')
            ->leftJoin('simpeg_jenis', 'simpeg_jenis.id', '=', 'simpeg_pegawai.kode_jenis')
            ->leftJoin('mst_jenis_kelamin', 'mst_jenis_kelamin.nama_jenis_kelamin', '=', 'simpeg_pegawai.jenis_kelamin')
            ->leftJoin('mst_agama', 'mst_agama.kode_agama', '=', 'simpeg_pegawai.id_agama')
            ->leftJoin('adm_provinsi', 'adm_provinsi.kode_provinsi', '=', 'simpeg_pegawai.id_provinsi')
            ->leftJoin('adm_kabupaten', 'adm_kabupaten.kode_kabupaten', '=', 'simpeg_pegawai.id_kabupaten')
            ->leftJoin('adm_kecamatan', 'adm_kecamatan.kode_kecamatan', '=', 'simpeg_pegawai.id_kecamatan')
            ->where('simpeg_pegawai.id', $kodeDosen)
            ->selectRaw("*, simpeg_pegawai.id AS id_pegdosen, CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama, gelar_belakang) AS dosen,
                kode_prodi, nama_program_studi, akd_program_studi.kode_fakultas,
                CONCAT_WS(' ', simpeg_pegawai.alamat, nama_kecamatan, nama_kabupaten, nama_provinsi) AS alamat_lengkap,
                COALESCE(mst_agama.nama_agama, simpeg_pegawai.id_agama) AS nama_agama,
                mst_agama.kode_agama AS kode_agama")
            ->first();
    }
    public function tampil_kerjapraktek(Request $request)
    {
        $tampilkerjapraktek = DB::select("SELECT a.*, d.nim, d.nama_mahasiswa, CONCAT_WS('', b.gelar_depan, b.nama, b.gelar_belakang) AS namapembimbing1, CONCAT_WS('', c.gelar_depan, c.nama, c.gelar_belakang) AS namapembimbing2, CONCAT_WS('', j.gelar_depan, j.nama, j.gelar_belakang) AS namapenguji1, CONCAT_WS('', e.gelar_depan, e.nama, e.gelar_belakang) AS namapenguji2 FROM akd_kerja_praktek a LEFT JOIN akd_mahasiswa d ON d.nim=a.nim LEFT JOIN simpeg_pegawai b ON a.pembimbing1=b.id LEFT JOIN simpeg_pegawai c ON a.pembimbing2=c.id LEFT JOIN simpeg_pegawai j ON a.penguji1=j.id LEFT JOIN simpeg_pegawai e ON a.penguji2=e.id LEFT JOIN akd_fakultas af ON af.kode_fakultas=d.kode_fakultas WHERE d.kode_fakultas = '" . $request->kode_fakultas . "'");

        return $tampilkerjapraktek;
    }
    public function dekanat_tampil_pengajuancutimahasiswa(Request $request)
    {
        $kode_fakultas = $request->kode_fakultas;
        $tampilmbkmmahasiswa = DB::select("SELECT *,a.id AS id_cuti, CONCAT_WS(' | ', d.nama_program_studi) AS fakultas_prodi, CONCAT_WS(' ', c.gelar_depan, c.nama, c.gelar_belakang) AS nama_pimpinan_prodi FROM akd_cuti_mahasiswa a
        LEFT JOIN akd_mahasiswa b ON a.nim=b.nim LEFT JOIN akd_program_studi d ON b.kode_program_studi=d.kode_program_studi LEFT JOIN akd_fakultas af ON af.kode_fakultas=b.kode_fakultas LEFT JOIN simpeg_pegawai c ON d.pimpinan_prodi=c.id WHERE b.kode_fakultas = '$kode_fakultas'");

        return $tampilmbkmmahasiswa;
    }
    public function tampil_skripsi(Request $request)
    {
        $tampilskripsi = DB::select("SELECT a.*, d.nim, d.nama_mahasiswa, CONCAT_WS('', b.gelar_depan, b.nama, b.gelar_belakang) AS namapembimbing1, CONCAT_WS('', c.gelar_depan, c.nama, c.gelar_belakang) AS namapembimbing2, CONCAT_WS('', j.gelar_depan, j.nama, j.gelar_belakang) AS namapenguji1, CONCAT_WS('', e.gelar_depan, e.nama, e.gelar_belakang) AS namapenguji2, CONCAT_WS('', k.gelar_depan, k.nama, k.gelar_belakang) AS namapenguji3 FROM akd_skripsi a LEFT JOIN akd_mahasiswa d ON d.nim=a.nim LEFT JOIN simpeg_pegawai b ON a.pembimbing1=b.id LEFT JOIN simpeg_pegawai c ON a.pembimbing2=c.id LEFT JOIN simpeg_pegawai j ON a.penguji1=j.id LEFT JOIN simpeg_pegawai e ON a.penguji2=e.id LEFT JOIN simpeg_pegawai k ON a.penguji3=k.id LEFT JOIN akd_fakultas af ON af.kode_fakultas=d.kode_fakultas WHERE d.kode_fakultas = '" . $request->kode_fakultas . "'");

        return $tampilskripsi;
    }
    public function updatenilaikp(Request $request)
    {
        $updatenilaikp = DB::table('akd_kerja_praktek')
            ->where('id', $request->id)
            ->update([
            'nilai_kp' => $request->nilai_kp
        ]);

        return $updatenilaikp;
    }
    public function resetnilaikp(Request $request)
    {
         $resetnilaikp = DB::table('akd_kerja_praktek')
            ->where('id', $request->id)
            ->update([
                'nilai_kp' => null
            ]);

        return $resetnilaikp;
    }
    public function updatenilaiskripsi(Request $request)
    {
        $updatenilaiskripsi = DB::table('akd_skripsi')
            ->where('id', $request->id)
            ->update([
            'nilai_skripsi' => $request->nilai_skripsi
        ]);

        return $updatenilaiskripsi;
    }
    public function resetnilaiskripsi(Request $request)
    {
         $resetnilaiskripsi = DB::table('akd_skripsi')
            ->where('id', $request->id)
            ->update([
                'nilai_skripsi' => null
            ]);

        return $resetnilaiskripsi;
    }
    public function dekanat_tampil_aktivitasmahasiswa(Request $request)
    {
        $tampilaktivitasmahasiswa = DB::select("SELECT *,a.id AS id_aktivitas, CONCAT_WS(' | ', d.nama_fakultas, e.nama_program_studi) AS fakultas_prodi, CONCAT_WS(' ', c.gelar_depan, c.nama, c.gelar_belakang) AS dosen_wali FROM akd_aktivitas_mahasiswa a 
  LEFT JOIN akd_mahasiswa b ON a.nim=b.nim LEFT JOIN simpeg_pegawai c ON b.id_dosen_wali=c.id LEFT JOIN akd_fakultas d ON b.kode_fakultas=d.kode_fakultas LEFT JOIN akd_program_studi e ON b.kode_program_studi=e.kode_program_studi WHERE d.kode_fakultas = '" . $request->kode_fakultas . "' ORDER BY a.tgl_input DESC");

        return $tampilaktivitasmahasiswa;
    }
    public function dekanat_tampil_mbkmmahasiswa(Request $request)
    {
        $tampilmbkmmahasiswa = DB::select("SELECT *,a.id AS id_mbkm, CONCAT_WS(' | ', d.nama_fakultas, e.nama_program_studi) AS fakultas_prodi, CONCAT_WS(' ', c.gelar_depan, c.nama, c.gelar_belakang) AS dosen_wali FROM akd_mbkm_mahasiswa a 
  LEFT JOIN akd_mahasiswa b ON a.nim=b.nim LEFT JOIN simpeg_pegawai c ON b.id_dosen_wali=c.id LEFT JOIN akd_fakultas d ON b.kode_fakultas=d.kode_fakultas LEFT JOIN akd_program_studi e ON b.kode_program_studi=e.kode_program_studi WHERE d.kode_fakultas = '" . $request->kode_fakultas . "'");

        return $tampilmbkmmahasiswa;
    }
    // Kartu Hasil Studi
    public function hasilstudi(Request $request)
    {
        $tahun = $request->tahun;
        $semester = $request->semester;
        $thn = $request->tahun_angkatan;
        $hasilstudi = DB::select("SELECT * FROM akd_mahasiswa a
        LEFT JOIN akd_heregistrasi b ON b.nim=a.nim
        LEFT JOIN akd_program_pendidikan c ON c.kode_program_pendidikan=a.kode_program_pendidikan
        LEFT JOIN akd_program_studi d ON d.kode_program_studi=a.kode_program_studi LEFT JOIN simpeg_pegawai e ON a.id_dosen_wali=e.id LEFT JOIN akd_fakultas f ON a.kode_fakultas=f.kode_fakultas WHERE b.tahun LIKE '%$tahun%' AND b.semester='$semester' AND a.tahun_angkatan LIKE '%$thn%'
         AND b.krs='1' AND a.kode_fakultas = '" . $request->kode_fakultas . "'");
        return $hasilstudi;
    }
    
    public function upload_foto(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'kode_dosen2' => 'required',
            'file_upload' => 'required|image|mimes:jpeg,png,jpg|max:200' // max 200 KB
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        }

        try {
            if ($request->hasFile('file_upload')) {
                $file = $request->file('file_upload');
                $name = $request->kode_dosen2 . '.' . $file->getClientOriginalExtension();

                // Simpan ke folder public/images/foto_dosen
                $file->move(public_path('images/foto_dosen'), $name);

                // Update ke tabel simpeg_pegawai
                DB::table('simpeg_pegawai')
                    ->where('id', $request->kode_dosen2)
                    ->update([
                        'foto' => $name
                    ]);

                return response()->json(['success' => 'Foto berhasil diupload!']);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Upload gagal: ' . $e->getMessage()]);
        }
    }
    // Daftar Hadir Kuliah
    public function daftarhadirkuliah(Request $request)
    {
        $tahun = $request->tahun;
        $semester = $request->semester;
        $programstudi = $request->nama_program_studi;
        $daftarhadirkuliah = DB::select("SELECT * FROM (SELECT a.id_tawar,c.kode_matakuliah,c.nama_matakuliah,c.sks_matakuliah,b.nama_program_studi,d.nama_kelas,CONCAT_WS(' ', e.gelar_depan, e.nama,e.gelar_belakang) AS nama_dosen,CONCAT_WS(' ', h.gelar_depan, h.nama,h.gelar_belakang) AS nama_dosen2,(SELECT COUNT(DISTINCT akd_detail_krs.id_detail_krs)FROM akd_detail_krs
    JOIN akd_krs ON akd_detail_krs.id_krs = akd_krs.id_krs
    JOIN akd_heregistrasi ON akd_krs.id_heregistrasi = akd_heregistrasi.id_heregistrasi
    JOIN akd_mahasiswa ON akd_heregistrasi.nim = akd_mahasiswa.nim
    JOIN akd_kelas_kuliah kk ON akd_detail_krs.id_kelas = kk.id_kelas
    JOIN akd_penawaran_matakuliah pm ON kk.id_tawar = pm.id_tawar
    WHERE akd_detail_krs.id_kelas = d.id_kelas
      AND akd_heregistrasi.tahun = '$tahun'
      AND akd_heregistrasi.semester = '$semester'
      AND (
            pm.id_matakuliah = c.id_matakuliah
            OR pm.id_matakuliah IN (
                SELECT id_matakuliah_lama 
                FROM akd_konversi_matakuliah 
                WHERE id_matakuliah_baru = c.id_matakuliah
            )
          )) AS jmlhpsrta FROM akd_penawaran_matakuliah a JOIN akd_program_studi b ON a.kode_program_studi=b.kode_program_studi
            JOIN akd_matakuliah c ON c.id_matakuliah=a.id_matakuliah
            JOIN akd_kelas_kuliah d ON d.id_tawar=a.id_tawar
            JOIN akd_fakultas f ON f.kode_fakultas=b.kode_fakultas
            LEFT JOIN simpeg_pegawai e ON e.id=a.kode_dosen
            LEFT JOIN simpeg_pegawai h ON h.id=a.kode_dosen2 WHERE a.tahun='" . $tahun . "'
            AND a.semester ='" . $semester . "' AND b.nama_program_studi LIKE '%" . $programstudi . "%' AND f.kode_fakultas = '" . $request->kode_fakultas . "') AS tbl1 WHERE jmlhpsrta > 0 ");

        return $daftarhadirkuliah;
    }
    public function tampilprogramstudi(Request $request)
    {

        $tampilprogramstudi = DB::select("SELECT * FROM akd_program_studi WHERE kode_fakultas = '" . $request->kode_fakultas . "' order by kode_program_studi asc");

        return $tampilprogramstudi;
    }
    public function cetakdaftarhadirkuliah(Request $request)
    {
    $daftarhadir = DB::select("
        SELECT *
        FROM akd_penawaran_matakuliah a
        JOIN akd_kelas_kuliah b ON a.id_tawar=b.id_tawar
        JOIN akd_detail_krs c ON c.id_kelas=b.id_kelas
        JOIN akd_krs d ON d.id_krs=c.id_krs
        JOIN akd_heregistrasi e ON e.id_heregistrasi=d.id_heregistrasi
        JOIN akd_mahasiswa f ON f.nim=e.nim
        WHERE a.id_tawar = '" . $request->id_tawar . "'
        OR a.id_matakuliah IN (
                SELECT k.id_matakuliah_baru
                FROM akd_konversi_matakuliah k
                WHERE k.id_matakuliah_lama = (
                    SELECT id_matakuliah
                    FROM akd_penawaran_matakuliah
                    WHERE id_tawar = '" . $request->id_tawar . "'
                )
        )
        ORDER BY e.nim
    ");

        return $daftarhadir;
    }
    
    public function select_rps_matakuliah(Request $request)
    {

        $select_rps_matakuliah = DB::select("SELECT * FROM akd_rps_matakuliah WHERE id_matakuliah='" . $request->id_matakuliah . "' ORDER BY pertemuan ASC");

        return $select_rps_matakuliah;
    }

    public function getdaftarhadirkuliah_cetak(Request $request)
    {
        $getdaftarhadirkuliah_cetak = DB::select("SELECT *,CONCAT_WS(' ', e.gelar_depan, e.nama,e.gelar_belakang) AS nama_dosen,CONCAT_WS(' ', h.gelar_depan, h.nama,h.gelar_belakang) AS nama_dosen2 FROM akd_kelas_kuliah a JOIN akd_penawaran_matakuliah b ON a.id_tawar=b.id_tawar
        LEFT JOIN simpeg_pegawai e ON e.id=a.kode_dosen
        LEFT JOIN simpeg_pegawai h ON h.id=a.kode_dosen2
        JOIN akd_program_studi d ON b.kode_program_studi=d.kode_program_studi
        JOIN akd_matakuliah f ON b.id_matakuliah=f.id_matakuliah
        JOIN akd_fakultas g ON d.kode_fakultas=g.kode_fakultas
        WHERE a.id_tawar ='" . $request->id_tawar . "'");
        return $getdaftarhadirkuliah_cetak;
        // return response()->json(['urut' => $getmhs_cetak]);
    }

}
