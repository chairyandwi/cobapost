<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB; //untuk raw DB
use Illuminate\Support\Facades\Session; //untuk raw DB
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BniEnc
{

    const TIME_DIFF_LIMIT = 480;

    public static function encrypt(array $json_data, $cid, $secret)
    {
        return self::doubleEncrypt(strrev(time()) . '.' . json_encode($json_data), $cid, $secret);
    }

    public static function decrypt($hased_string, $cid, $secret)
    {
        $parsed_string = self::doubleDecrypt($hased_string, $cid, $secret);
        list($timestamp, $data) = array_pad(explode('.', $parsed_string, 2), 2, null);
        if (self::tsDiff(strrev($timestamp)) === true) {
            return json_decode($data, true);
        }
        return null;
    }

    private static function tsDiff($ts)
    {
        return abs($ts - time()) <= self::TIME_DIFF_LIMIT;
    }

    private static function doubleEncrypt($string, $cid, $secret)
    {
        $result = '';
        $result = self::enc($string, $cid);
        $result = self::enc($result, $secret);
        return strtr(rtrim(base64_encode($result), '='), '+/', '-_');
    }

    private static function enc($string, $key)
    {
        $result = '';
        $strls = strlen($string);
        $strlk = strlen($key);
        for ($i = 0; $i < $strls; $i++) {
            $char = substr($string, $i, 1);
            $keychar = substr($key, ($i % $strlk) - 1, 1);
            $char = chr((ord($char) + ord($keychar)) % 128);
            $result .= $char;
        }
        return $result;
    }

    private static function doubleDecrypt($string, $cid, $secret)
    {
        $result = base64_decode(strtr(str_pad($string, ceil(strlen($string) / 4) * 4, '=', STR_PAD_RIGHT), '-_', '+/'));
        $result = self::dec($result, $cid);
        $result = self::dec($result, $secret);
        return $result;
    }

    private static function dec($string, $key)
    {
        $result = '';
        $strls = strlen($string);
        $strlk = strlen($key);
        for ($i = 0; $i < $strls; $i++) {
            $char = substr($string, $i, 1);
            $keychar = substr($key, ($i % $strlk) - 1, 1);
            $char = chr(((ord($char) - ord($keychar)) + 256) % 128);
            $result .= $char;
        }
        return $result;
    }
}

class Mmahasiswa extends Model
{
    use HasFactory;

    public function get_content($url, $post = '')
    {
        // $usecookie = __DIR__ . "/cookie.txt";
        $header[] = 'Content-Type: application/json';
        $header[] = "Accept-Encoding: gzip, deflate";
        $header[] = "Cache-Control: max-age=0";
        $header[] = "Connection: keep-alive";
        $header[] = "Accept-Language: en-US,en;q=0.8,id;q=0.6";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_VERBOSE, false);
        // curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_ENCODING, true);
        curl_setopt($ch, CURLOPT_AUTOREFERER, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 5);

        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");

        if ($post) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
        }

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        $rs = curl_exec($ch);

        if (empty($rs)) {
            var_dump($rs, curl_error($ch));
            curl_close($ch);
            return false;
        }
        curl_close($ch);
        return $rs;
    }

    public function cek_bisa_krs(Request $request)
    {
        $smtr = $request->semester;
        $tahun = $request->tahun;
        $nim = $request->nim;

        $cek_kalender = collect(DB::select("SELECT * FROM akd_kalender_akademik WHERE kode_kegiatan_akademik='2' AND semester='$smtr' AND tahun='$tahun' ORDER BY tahun DESC"))->first();
        $cekbeasiswa = collect(DB::select("SELECT * FROM akd_mahasiswa WHERE beasiswa='1' AND nim='$nim'"))->count();

        $cek_her = collect(DB::select("SELECT akd_heregistrasi.id_heregistrasi 
        FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
        WHERE akd_heregistrasi.nim ='" . $nim . "' 
        AND akd_heregistrasi.tahun = '" . $tahun . "' 
        AND akd_heregistrasi.semester='" . $smtr . "'"))->first();

        return response()->json([
            'kalendar' => $cek_kalender,
            'her' => $cek_her,
            'beasiswa' => $cekbeasiswa
        ]);
    }
    public function cek_bisa_cetak_kartuujian(Request $request)
    {
        $smtr = $request->semester;
        $tahun = $request->tahun;
        $nim = $request->nim;

        $cek_kalender_uts = collect(DB::select("SELECT * FROM akd_kalender_akademik WHERE kode_kegiatan_akademik='5' AND semester='$smtr' AND tahun='$tahun' ORDER BY tahun DESC"))->first();

        $cek_kalender_uas = collect(DB::select("SELECT * FROM akd_kalender_akademik WHERE kode_kegiatan_akademik='8' AND semester='$smtr' AND tahun='$tahun' ORDER BY tahun DESC"))->first();

        // $cek_her = collect(DB::select("SELECT akd_heregistrasi.id_heregistrasi 
        // FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
        // WHERE akd_heregistrasi.nim ='" . $nim . "' 
        // AND akd_heregistrasi.tahun = '" . $tahun . "' 
        // AND akd_heregistrasi.semester='" . $smtr . "'"))->first();

        $cek_her = collect(DB::select("SELECT akd_heregistrasi.id_heregistrasi,akd_heregistrasi.krs 
        FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
        WHERE akd_heregistrasi.nim ='" . $nim . "' 
        AND akd_heregistrasi.tahun = '" . $tahun . "' 
        AND akd_heregistrasi.semester='" . $smtr . "'"))->first();

        // $statusuts = DB::select("SELECT nim FROM (SELECT nim,(SELECT SUM(bayar) AS jum FROM keu_bayar aaa WHERE aaa.id_tagihan=keu_tagihan.id_tagihan) AS bayar FROM keu_tagihan 
        // WHERE nim='" . $request->nim . "' AND tahun='" . $request->tahun . "' AND semester='" . $request->semester . "' AND nama_biaya LIKE '%SPP Variabel%') AS tbl1 WHERE bayar IS NOT NULL");

        $statusuts = DB::select("SELECT * FROM keu_tagihan a join payment_rules b on a.nama_biaya=b.komponen and a.cicilan=b.cicilan where a.tahun='" . $request->tahun . "' and a.semester='" . $request->semester . "' and (a.status='1' OR a.tanggal_dispen>=CURDATE()) and b.is_active='1' AND b.aturannya='UTS' and a.nim='" . $request->nim . "'");

        $cekstatusuts = collect($statusuts)->count();

        // cek jika tidak ada tagihan uts atau terdeteksi beasiswa
        $statustidakadatagihan = DB::select("SELECT * FROM keu_tagihan a join payment_rules b on a.nama_biaya=b.komponen and a.cicilan=b.cicilan where a.tahun='" . $request->tahun . "' and a.semester='" . $request->semester . "' and a.status='0' and b.is_active='1' AND b.aturannya='UTS' and a.nim='" . $request->nim . "'");

        if (collect($statustidakadatagihan)->count() == 0) {
            $cekstatusuts = 1;
        }


        $statusuas = DB::select("SELECT nim FROM keu_tagihan WHERE nim='" . $request->nim . "' AND tahun='" . $tahun . "' AND semester='" . $smtr . "' AND ( nama_biaya LIKE 'SPP Variabel%' OR nama_biaya LIKE '%SPP Tetap Kelas Pegawai%' OR nama_biaya LIKE '%PEMBIAYAAN SPP BPE%' ) AND status='1'");
        $cekstatusuas = collect($statusuas)->count();


        $querydispen = DB::select("SELECT nim FROM akd_dispensasi WHERE nim='" . $request->nim . "' AND tahun='" . $tahun . "' AND semester='" . $smtr . "' AND jenis='UAS'");
        $cekdispen = collect($querydispen)->count();

        $cekbeasiswa = collect(DB::select("SELECT * FROM akd_mahasiswa WHERE beasiswa='1' AND nim='$nim'"))->count();

        return response()->json([
            'kalendar_uts_tanggal_mulai' => date('Y-m-d', strtotime("-15 day", strtotime($cek_kalender_uts->tanggal_mulai))),
            'kalendar_uts_tanggal_akhir' => date('Y-m-d', strtotime("+1 day", strtotime($cek_kalender_uts->tanggal_akhir))),
            'kalendar_uas_tanggal_mulai' => date('Y-m-d', strtotime("-22 day", strtotime($cek_kalender_uas->tanggal_mulai))),
            'kalendar_uas_tanggal_akhir' => date('Y-m-d', strtotime("+1 day", strtotime($cek_kalender_uas->tanggal_akhir))),
            'her' => $cek_her,
            'cekstatusuas' => $cekstatusuas,
            'cekstatusuts' => $cekstatusuts,
            'cekdispen' => $cekdispen,
            'cekbeasiswa' => $cekbeasiswa
        ]);
    }
    public function cek_bisa_revisikrs(Request $request)
    {
        $smtr = $request->semester;
        $tahun = $request->tahun;

        $cek_kalender = collect(DB::select("SELECT * FROM akd_kalender_akademik WHERE kode_kegiatan_akademik='3' AND semester='$smtr' AND tahun='$tahun' ORDER BY tahun DESC"))->first();

        return  $cek_kalender;
    }

    public function filter_khs(Request $request)
    {

        $filterkhs = DB::select("SELECT * FROM 
        (
                SELECT akd_heregistrasi.id_heregistrasi,tahun, semester, IF(semester='1', CONCAT_WS(' ', tahun, 'Ganjil'), CONCAT_WS(' ', tahun, 'Genap')) AS tahun_ajaran 
                FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
                WHERE akd_heregistrasi.nim='" . Session::get('username') . "'
        ) ta WHERE tahun_ajaran LIKE '%{$request->search}%'");

        if (!empty($filterkhs[0]->id_heregistrasi)) {
            foreach ($filterkhs as $namafilterkhs) {
                $filterkhsArray[] = array(
                    "id" => $namafilterkhs->id_heregistrasi,
                    "text" => $namafilterkhs->tahun_ajaran
                );
            }
        } else {
            $filterkhsArray[] = array(
                "id" => '',
                "text" => '',
            );
        }
        return response()->json(['data' => $filterkhsArray]);
        // return $filterkhs;
    }

    public function select_khs(Request $request)
    {

        $select_khs = DB::select("SELECT akd_heregistrasi.id_heregistrasi,tahun, semester, IF(semester='1', CONCAT_WS(' ', tahun, 'Ganjil'), CONCAT_WS(' ', tahun, 'Genap')) AS tahun_ajaran 
                FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
                WHERE akd_heregistrasi.nim='" . $request->nim . "'");

        return $select_khs;
    }


    public function datakhs_all(Request $request)
    {
        $nim = $request->nim;
        if (!$nim) {
            return [];
        }

        $get_data = DB::connection('mysql')->select("SELECT akd_krs.id_krs, akd_heregistrasi.tahun, akd_heregistrasi.semester,
        IF(akd_heregistrasi.semester='1', CONCAT_WS(' ', akd_heregistrasi.tahun, 'Ganjil'), CONCAT_WS(' ', akd_heregistrasi.tahun, 'Genap')) AS tahun_ajaran,
        kode_matakuliah, nama_matakuliah, akd_matakuliah.sks_matakuliah AS sks, akd_penawaran_matakuliah.smt_matakuliah AS semester_matakuliah, nama_kelas,
        kode_ruang, jumlah_peserta, nilai_uts, nilai_huruf_akhir,
        (akd_predikat_nilai_huruf.mutu * akd_matakuliah.sks_matakuliah) AS total_nilai, (akd_matakuliah.sks_matakuliah*mutu) AS kum_sksmutu
        FROM akd_heregistrasi
        JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi
        JOIN akd_detail_krs ON akd_detail_krs.id_krs = akd_krs.id_krs
        LEFT JOIN akd_predikat_nilai_huruf ON akd_predikat_nilai_huruf.nilai_huruf_akhir = akd_detail_krs.nilai_akhir_huruf
        LEFT JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas
        LEFT JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar
        LEFT JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_penawaran_matakuliah.id_matakuliah
        WHERE akd_heregistrasi.nim = ?
        ORDER BY akd_heregistrasi.tahun ASC, akd_heregistrasi.semester ASC, akd_matakuliah.smt_matakuliah ASC", [$nim]);

        return $get_data;
    }

    public function datakhs(Request $request)
    {
        // $data_khs = DB::select("SELECT * FROM akd_heregistrasi 
        // JOIN akd_krs ON akd_heregistrasi.id_heregistrasi=akd_krs.id_heregistrasi
        // JOIN akd_detail_krs ON akd_detail_krs.id_krs=akd_krs.id_krs
        // JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas=akd_kelas_kuliah.id_kelas
        // WHERE akd_heregistrasi.nim='20310410030' 
        // AND akd_heregistrasi.semester='1' 
        // AND akd_heregistrasi.tahun='2020'");
        $check_herregistrasi = collect(DB::select("SELECT akd_heregistrasi.id_heregistrasi 
        FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
        WHERE akd_heregistrasi.nim ='" . $request->nim . "' 
        AND akd_heregistrasi.tahun = '" . $request->tahun . "' 
        AND akd_heregistrasi.semester='" . $request->semester . "'"))->first();

        $id_her = isset($request->id_her) ? $request->id_her : $check_herregistrasi->id_heregistrasi;

        // $data_khs = DB::connection('mysql')->table('akd_krs')
        //     ->join('akd_detail_krs', 'akd_detail_krs.id_krs', '=', 'akd_krs.id_krs')
        //     ->join('akd_predikat_nilai_huruf', 'akd_predikat_nilai_huruf.nilai_huruf_akhir', '=', 'akd_detail_krs.nilai_akhir_huruf')
        //     ->join('akd_kelas_kuliah', 'akd_detail_krs.id_kelas', '=', 'akd_kelas_kuliah.id_kelas')
        //     ->join('akd_penawaran_matakuliah', 'akd_kelas_kuliah.id_tawar', '=', 'akd_penawaran_matakuliah.id_tawar')
        //     ->join('akd_matakuliah', 'akd_matakuliah.id_matakuliah', '=', 'akd_penawaran_matakuliah.id_matakuliah')
        //     ->selectRaw('akd_krs.id_krs, kode_matakuliah, nama_matakuliah, akd_penawaran_matakuliah.sks_matakuliah AS sks, akd_penawaran_matakuliah.smt_matakuliah AS semester, nama_kelas, 
        //     kode_ruang, jumlah_peserta, nilai_uts, nilai_huruf_akhir,
        //     (akd_predikat_nilai_huruf.mutu * akd_matakuliah.sks_matakuliah) AS total_nilai, (akd_matakuliah.sks_matakuliah*mutu) AS kum_sksmutu')
        //     ->where('akd_krs.id_heregistrasi',  $id_her);


        // $data = [];
        $get_data = DB::connection('mysql')->select('SELECT akd_krs.id_krs, kode_matakuliah, nama_matakuliah, akd_matakuliah.sks_matakuliah AS sks, akd_penawaran_matakuliah.smt_matakuliah AS semester, nama_kelas, 
        kode_ruang, jumlah_peserta, nilai_uts, nilai_huruf_akhir,
        (akd_predikat_nilai_huruf.mutu * akd_matakuliah.sks_matakuliah) AS total_nilai, (akd_matakuliah.sks_matakuliah*mutu) AS kum_sksmutu
        FROM akd_krs
        JOIN akd_detail_krs ON akd_detail_krs.id_krs = akd_krs.id_krs
        LEFT JOIN akd_predikat_nilai_huruf ON akd_predikat_nilai_huruf.nilai_huruf_akhir = akd_detail_krs.nilai_akhir_huruf
        LEFT JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas
        LEFT JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar
        LEFT JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_penawaran_matakuliah.id_matakuliah
        WHERE akd_krs.id_heregistrasi = "' . $id_her . '"');
        // foreach ($get_data as $row) {
        //     $id_heregistrasi = $row->id_heregistrasi;
        //     $id_tawar = $row->id_tawar;
        //     $tahun = $row->tahun;
        //     $semester = $row->semester;
        //     $id_kelas = $row->id_kelas;
        //     $nilai_akhir = $row->nilai_akhir_huruf;
        //     if ($semester == "1") {
        //         $semester_huruf = "Gasal";
        //     } else {
        //         $semester_huruf = "Genap";
        //     }

        //     //$data_predikat_nilai = "select * from akd_predikat_nilai_huruf where nilai_huruf_akhir='$nilai_akhir'";

        //     $data_predikat_nilai = DB::connection('mysql')->table('akd_predikat_nilai_huruf')
        //         ->where('nilai_huruf_akhir', $nilai_akhir);
        //     $hasil_data_predikat_nilai = $data_predikat_nilai->get();
        //     $cek_data_predikat_nilai = $data_predikat_nilai->count();
        //     if ($cek_data_predikat_nilai > 0) {
        //         $row = $hasil_data_predikat_nilai->fetch_object();
        //         $nilai_angka = $row->mutu;
        //     } else {
        //         $nilai_angka = 0;
        //     }
        // }

        return $get_data;
    }

    public function ambilkrs(Request $request)
    {
        // Cek semester aktif dari session
        $tahun_aktif = $request->tahun;
        $semester_aktif = $request->semester;

        // Ambil data mahasiswa
        $mhscek = collect(DB::select("
            SELECT nim, tahun_angkatan, semester AS semester_mhs, tahun_kurikulum 
            FROM akd_mahasiswa WHERE nim = ?
        ", [$request->nim]))->first();

        if (!$mhscek) {
            return response()->json(['error' => 'Data mahasiswa tidak ditemukan']);
        }

        // Hitung semester berjalan mahasiswa
        $selisih_tahun = (int)$tahun_aktif - (int)$mhscek->tahun_angkatan;
        $semester_sekarang = ($selisih_tahun * 2) + (int)$semester_aktif;

        // Data batas sks
        $batassks = collect(DB::select("
            SELECT * 
            FROM akd_heregistrasi 
            JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
            WHERE akd_heregistrasi.nim = ? 
            AND akd_heregistrasi.tahun = ? 
            AND akd_heregistrasi.semester = ?
        ", [$request->nim, $tahun_aktif, $semester_aktif]))->first();

        // Filter semester (default semua)
        $filter_semester = $request->filter_semester ?? 'all';

        $sql = "
            SELECT id_kelas, nim, akd_penawaran_matakuliah.id_tawar, akd_matakuliah.id_matakuliah, hari,
            CONCAT_WS(' s/d ', jam_mulai, jam_selesai) AS jam, kode_matakuliah, nama_matakuliah,
            akd_penawaran_matakuliah.sks_matakuliah AS sks, akd_penawaran_matakuliah.smt_matakuliah,
            nama_kelas, CONCAT_WS('',gelar_depan,' ',simpeg_pegawai.nama,' ',gelar_belakang) AS dosen,
            kode_ruang, jumlah_peserta, akd_kelas_kuliah.kapasitas_ruang,
            (akd_kelas_kuliah.kapasitas_ruang-jumlah_peserta) AS sisakuota, 
            akd_penawaran_matakuliah.tahun, akd_penawaran_matakuliah.kode_program_studi, nilai,
            (SELECT krs FROM akd_heregistrasi WHERE tahun=? AND semester=? AND nim=?) AS statuskrs,
            (SELECT COUNT(id_detail_krs) FROM akd_detail_krs WHERE id_krs=? AND id_kelas=akd_kelas_kuliah.id_kelas) AS cek_pilih
            FROM akd_penawaran_matakuliah
            JOIN akd_kelas_kuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar
            JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_penawaran_matakuliah.id_matakuliah
            LEFT JOIN (
                SELECT t.id_matakuliah, t.nim, t.nilai
                FROM akd_transkrip t
                WHERE t.nim = ?
                UNION ALL
                SELECT k.id_matakuliah_baru AS id_matakuliah, t.nim, t.nilai
                FROM akd_transkrip t
                JOIN akd_konversi_matakuliah k ON k.id_matakuliah_lama = t.id_matakuliah
                WHERE t.nim = ?
            ) cek_nilai ON akd_matakuliah.id_matakuliah = cek_nilai.id_matakuliah
            JOIN simpeg_pegawai ON simpeg_pegawai.id = akd_penawaran_matakuliah.kode_dosen
            WHERE akd_penawaran_matakuliah.tahun=? 
            AND akd_penawaran_matakuliah.semester=? 
            AND (
                akd_matakuliah.tahun_kurikulum=? 
                OR akd_penawaran_matakuliah.id_matakuliah IN (
                    SELECT k.id_matakuliah_baru
                    FROM akd_konversi_matakuliah k
                    JOIN akd_matakuliah mk_lama ON mk_lama.id_matakuliah = k.id_matakuliah_lama
                    WHERE mk_lama.tahun_kurikulum = ?
                )
            )
            AND akd_penawaran_matakuliah.kode_program_studi=?
        ";

        $bindings = [
            $tahun_aktif,
            $semester_aktif,
            $request->nim,
            $batassks->id_krs ?? 0,
            $request->nim,
            $request->nim,
            $tahun_aktif,
            $semester_aktif,
            $mhscek->tahun_kurikulum,
            $mhscek->tahun_kurikulum,
            $request->kode_prodi
        ];

        if ($filter_semester != 'all') {
            $sql .= " AND akd_penawaran_matakuliah.smt_matakuliah = ? ";
            $bindings[] = $filter_semester;
        }

        $sql .= " ORDER BY akd_penawaran_matakuliah.smt_matakuliah, akd_matakuliah.id_matakuliah ASC ";

        $makul = DB::select($sql, $bindings);

        return response()->json([
            'makul' => $makul,
            'batasambilsks' => $batassks,
            'semester_sekarang' => $semester_sekarang
        ]);
    }


    public function simpan_krs(Request $request)
    {

        $check_herregistrasi = DB::select("SELECT * 
        FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
        WHERE akd_heregistrasi.nim ='" . $request->nim . "' 
        AND akd_heregistrasi.tahun = '" . $request->tahun . "' 
        AND akd_heregistrasi.semester='" . $request->semester . "'");

        $id_her = $check_herregistrasi[0]->id_heregistrasi;
        $id_krs = $check_herregistrasi[0]->id_krs;
        $id_class = $request->id_kelas;
        $id_tawar = $request->id_tawar;
        $tahun = $request->tahun;
        $year = date('Y');
        // dd($id_class);

        $rIDmatkul =  collect(DB::select("select id_matakuliah from akd_penawaran_matakuliah where id_tawar='" . $request->id_tawar . "'"))->first();
        $equivRows = DB::table('akd_konversi_matakuliah')
            ->where('id_matakuliah_lama', $rIDmatkul->id_matakuliah)
            ->orWhere('id_matakuliah_baru', $rIDmatkul->id_matakuliah)
            ->get();
        $equivIds = [$rIDmatkul->id_matakuliah];
        foreach ($equivRows as $row) {
            if (!empty($row->id_matakuliah_lama)) {
                $equivIds[] = $row->id_matakuliah_lama;
            }
            if (!empty($row->id_matakuliah_baru)) {
                $equivIds[] = $row->id_matakuliah_baru;
            }
        }
        $equivIds = array_unique($equivIds);

        $q = "select * from akd_mahasiswa,akd_program_studi where akd_mahasiswa.nim='" . $request->nim . "' and akd_mahasiswa.kode_program_studi=akd_program_studi.kode_program_studi";
        $x = DB::select($q);
        $l = collect($x)->first();
        $prodi = $l->nama_program_studi;
        $kode_prodi = $l->kode_program_studi;
        $angkatan = $l->tahun_angkatan;
        if ($angkatan == $year) {
            $total_sks = 0;
            $jml_ipk_makul_f = 0;
        } else {
            // region select data transkrip
            $q_1 = "select min(akd_transkrip.nilai),akd_transkrip.*,akd_matakuliah.*,akd_predikat_nilai_huruf.* from akd_transkrip,akd_matakuliah,akd_predikat_nilai_huruf where akd_transkrip.nim='" . $request->nim . "' and akd_transkrip.nilai=akd_predikat_nilai_huruf.nilai_huruf_akhir
                and akd_transkrip.id_matakuliah=akd_matakuliah.id_matakuliah group by akd_transkrip.id_matakuliah";
            $x_1 = DB::select($q_1);
            // $num_1 = collect($x_1)->first();
            $sub_nilai_total = 0;
            $total_sks = 0;

            foreach ($x_1 as $d_1) {
                $nilai1 = $d_1->nilai;
                $nama_matakuliah = $d_1->nama_matakuliah;
                $sks = $d_1->sks_matakuliah;
                $smt = $d_1->smt_matakuliah;
                $mutu = $d_1->mutu;
                $nilai_total = $sks * $mutu;
                $sub_nilai_total += $nilai_total;
                $total_sks += $sks;
                $jml_ipk_makul = $sub_nilai_total / $total_sks;
                $jml_ipk_makul_f = number_format($jml_ipk_makul, 2);
            }
            //        endregion select data transkrip

            //    region cek khs
            if ($request->semester == "2") {
                $under_smtr = "1";
            } else {
                $under_smtr = "2";
            }
            //    region cek krs sblumnya
            $cek_khs = "select id_heregistrasi from akd_heregistrasi where semester='" . $under_smtr . "' and tahun='" . $tahun . "' and nim='" . $request->nim . "'";
            $ada_khs = DB::select($cek_khs);
            $num_khs = collect($ada_khs)->count();
            //    endregion cek krs sblumnya
            if ($num_khs < 1) {
                $sub_nilai_mat = "0";
                $ips_f = "0";
            } else {
                $q_ka = "select * from akd_heregistrasi,akd_krs where akd_heregistrasi.semester='" . $under_smtr . "' and akd_heregistrasi.tahun='" . $tahun . "' and akd_heregistrasi.nim='$request->nim' and akd_heregistrasi.id_heregistrasi=akd_krs.id_heregistrasi";
                $x_ka = DB::select($q_ka);
                $d_ka = collect($x_ka)->first();
                $idKrs = $d_ka->id_krs;

                $q_va = "select * from akd_detail_krs,akd_kelas_kuliah,akd_penawaran_matakuliah where akd_detail_krs.id_krs='$idKrs' and akd_detail_krs.id_kelas=akd_kelas_kuliah.id_kelas and akd_kelas_kuliah.id_tawar=akd_penawaran_matakuliah.id_tawar
                and akd_detail_krs.nilai_akhir_huruf IS NOT NULL ";
                $x_va =  DB::select($q_va);
                $sub_sks_mat = 0;
                $sub_nilai_mat = 0;

                foreach ($x_va as $d_va) {
                    $idk = $d_va->id_kelas;
                    $nilai_hruf = $d_va->nilai_akhir_huruf;
                    $sks_mat = $d_va->sks_matakuliah;
                    $sm_mat = $d_va->smt_matakuliah;
                    $sub_sks_mat += $sks_mat;

                    $q_se = "select * from akd_predikat_nilai_huruf where nilai_huruf_akhir='" . $nilai_hruf . "'";
                    $x_se =  DB::select($q_se);
                    $d_se = collect($x_se)->first();
                    $mtu = $d_se->mutu;
                    $nilai_mat = $sks_mat * $mtu;
                    $sub_nilai_mat += $nilai_mat;
                    $ips = $sub_nilai_mat / $sub_sks_mat;
                    $ips_f = number_format($ips, 2);
                }
            }
            //    endregion cek khs
        }

        //        region select menampilkan data matakuliah
        $q_2 = "select * from akd_kelas_kuliah,akd_penawaran_matakuliah,akd_matakuliah WHERE akd_kelas_kuliah.id_kelas='" . $id_class . "' and akd_kelas_kuliah.id_tawar='" . $id_tawar . "' AND akd_kelas_kuliah.id_tawar=akd_penawaran_matakuliah.id_tawar
                AND akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah";
        $x_2 = DB::select($q_2);
        $d_2 = collect($x_2)->first();
        $kapasitas_psrta = $d_2->kapasitas_ruang;
        $jml_psrta = $d_2->jumlah_peserta;
        $kode_bayar = $d_2->kode_bayar;
        $sks_ambil = $d_2->sks_matakuliah;
        $sks_bayar = $d_2->sks_matakuliah;
        $hari = $d_2->hari;
        $mulai = $d_2->jam_mulai;
        $tambahan = 1;
        $serta = $jml_psrta + $tambahan;

        //        endregion select menampilkan data matakuliah

        //        region cek jadwal tabrakan tidak
        $q_rush = "select * from akd_detail_krs,akd_kelas_kuliah WHERE akd_detail_krs.id_krs='" . $id_krs . "' AND akd_detail_krs.id_kelas=akd_kelas_kuliah.id_kelas AND akd_kelas_kuliah.hari='" . $hari . "' AND akd_kelas_kuliah.jam_mulai='" . $mulai . "'";
        $x_rush = DB::select($q_rush);
        $num_cek = collect($x_rush)->count();
        $d_rush = collect($x_rush)->first();

        if ($num_cek > 0) {
            $msg = "Jadwal matakuliah yang dipilih tabrakan dengan matakuliah yang lain";
            return response()->json(['error' => $msg]);
        } else {

            //        region select data dan update data krs
            $cekdata = "select * from akd_krs where id_krs='$id_krs' AND id_heregistrasi='$id_her'";
            $ada =  DB::select($cekdata);
            $l = collect($ada)->first();
            $batas = $l->batas_sks;
            $waktu = $l->waktu_krs;
            $ambil_sks = $l->sks_ambil;
            $bayar_sks = $l->sks_bayar;

            //hitung sks ambil
            $getSKS =  DB::select("select id_kelas from akd_detail_krs where id_krs='" . $id_krs . "'");
            //$summary_SKS = 0;

            foreach ($getSKS as $rSKS) {
                // var_dump($rSKS->id_kelas);
                $openKelas =  DB::select("select id_tawar from akd_kelas_kuliah where id_kelas='" . $rSKS->id_kelas . "'");
                $rKelas = collect($openKelas)->first();
                $openPenawaran =  DB::select("select id_matakuliah,sks_matakuliah from akd_penawaran_matakuliah where id_tawar='" . $rKelas->id_tawar . "'");
                $rPenawaran = collect($openPenawaran)->first();
                if (in_array($rPenawaran->id_matakuliah, $equivIds, true)) {
                    return response()->json(['error' => 'Mohon maaf!! matakuliah ini telah diambil di kelas lain. Terima kasih']);
                }
                //$summary_SKS = $summary_SKS + $rPenawaran['sks_matakuliah'];
            }

            $getSKS = DB::select("SELECT
                                    akd_penawaran_matakuliah.sks_matakuliah,
                                    akd_detail_krs.id_krs,
                                    akd_detail_krs.id_kelas,
                                    akd_matakuliah.nama_matakuliah,
                                    akd_matakuliah.sks_matakuliah
                                    FROM
                                    akd_detail_krs
                                    INNER JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas
                                    INNER JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar
                                    INNER JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah = akd_matakuliah.id_matakuliah
                                    WHERE
                                    akd_detail_krs.id_krs = '" . $id_krs . "'");
            $summary_SKS = 0;
            foreach ($getSKS as $rSKS) {
                $summary_SKS = $summary_SKS + ((int)$rSKS->sks_matakuliah);
            }



            $pengambilan_sks = $summary_SKS + $sks_ambil; //hitung SKS yang akan diambil ini
            $pembayaran_sks = $bayar_sks + $sks_bayar;
            if ($jml_psrta >= $kapasitas_psrta) {

                return response()->json(['error' => 'Maaf!!Jumlah peserta melebihi batas kapasitas ruangan,lakukan pengambilan matakuliah yang sama yang belum melebihi batas kuota ruangan']);
            } else {
                if ($waktu == "") {
                    if ($kode_bayar == "1") {  //bayar untuk SKS
                        //echo "****************************************************************kene 1 $sub_nilai_mat $ips_f $sks_ambil";
                        $query = "update akd_krs set sks_ambil='" . $pengambilan_sks . "',sks_bayar='" . $sks_bayar . "',waktu_krs='" . date('Y-m-d H:i:s') . "' where id_krs='" . $id_krs . "' AND id_heregistrasi='$id_her'";
                        $x_k =  DB::select($query);

                        //      region update jumlah peserta kuliah
                        $q_6 = "update akd_kelas_kuliah set jumlah_peserta='" . $serta . "' where id_kelas='" . $id_class . "' AND id_tawar='" . $id_tawar . "'";
                        $x_6 =  DB::select($q_6);
                        //      endregion update jumlah peserta kuliah
                    } else { //tidak bayar SKS
                        //echo "****************************************************************kene 2";
                        $query = "update akd_krs set sks_ambil='" . $pengambilan_sks . "',waktu_krs= '" . date('Y-m-d H:i:s') . "' where id_krs='$id_krs' AND id_heregistrasi='" . $id_her . "'";
                        $x_k = DB::statement($query);

                        //      region update jumlah peserta kuliah
                        $q_6 = "update akd_kelas_kuliah set jumlah_peserta='" . $serta . "' where id_kelas='" . $id_class . "' AND id_tawar='" . $id_tawar . "'";
                        $x_6 = DB::statement($q_6);
                        //      endregion update jumlah peserta kuliah
                    }
                } else {
                    if ($pengambilan_sks <= $batas) {
                        if ($kode_bayar == "1") {
                            //echo "****************************************************************kene 3";
                            $q_a = "update akd_krs set sks_ambil='$pengambilan_sks',sks_bayar='$pembayaran_sks' where id_krs='$id_krs' AND id_heregistrasi='$id_her'";
                            $x_a = DB::statement($q_a);

                            //      region update jumlah peserta kuliah
                            $q_6 = "update akd_kelas_kuliah set jumlah_peserta='$serta' where id_kelas='$id_class' AND id_tawar='$id_tawar'";
                            $x_6 = DB::statement($q_6);
                            //      endregion update jumlah peserta kuliah

                        } else {
                            //echo "****************************************************************kene 4";
                            $q_b = "update akd_krs set sks_ambil='$pengambilan_sks' where id_krs='$id_krs' AND id_heregistrasi='$id_her'";
                            $x_b = DB::statement($q_b);

                            //      region update jumlah peserta kuliah
                            $q_6 = "update akd_kelas_kuliah set jumlah_peserta='$serta' where id_kelas='$id_class' AND id_tawar='$id_tawar'";
                            $x_6 = DB::statement($q_6);
                            //      endregion update jumlah peserta kuliah
                        }
                    } else {
                        return response()->json(['error' => 'Anda melebihi batas pengambilan sks yang telah ditentukan, silahkan untuk dicek sekali lagi dan lakukan Revisi jika memungkinkan']);
                    }
                }
            }

            //cecking prasyarat
            $prasyarat = collect(DB::select('SELECT id_prasyarat, akd_prasyarat_matakuliah.id_matakuliah AS id_makul_reguler, a.nama_matakuliah AS makul_reguler, 
            akd_prasyarat_matakuliah.id_matakuliah_prasyarat AS id_makul_syarat, b.nama_matakuliah AS makul_syarat FROM akd_prasyarat_matakuliah 
            JOIN akd_matakuliah a ON akd_prasyarat_matakuliah.id_matakuliah = a.id_matakuliah
            JOIN akd_matakuliah b ON akd_prasyarat_matakuliah.id_matakuliah_prasyarat = b.id_matakuliah WHERE akd_prasyarat_matakuliah.id_matakuliah="' . $request->id_matakuliah . '"'));
            // $prasyarat = collect(DB::select('SELECT * FROM akd_prasyarat_matakuliah WHERE id_matakuliah="'.$request->id_matakuliah.'"'));
            $check_prasyarat = $prasyarat->count();
            $dataprasyarat = $prasyarat->first();
            if ($check_prasyarat > 1) {
                $prasyarat = collect(DB::select('SELECT * FROM akd_transkrip WHERE id_matakuliah="' . $dataprasyarat->id_matakuliah_prasyarat . '" AND nim="' . $request->nim . '" '))->count();

                if ($prasyarat > 1) {
                    if ($dataprasyarat->id_matakuliah_prasyarat != "") {
                        return response()->json(['error' => 'Anda belum mengambil matakuliah prasyarat ' . $dataprasyarat->makul_syarat . ', silahkan cek kembali !']);
                    }
                }
            }

            //        region insert record detail krs
            $acc = "0";
            $simpan_krs = DB::table('akd_detail_krs')->insert([
                'id_krs'  =>  $id_krs,
                'id_kelas'  =>  $request->id_kelas,
                'dtime_krs'  =>  date('Y-m-d H:i:s')
            ]);
            return response()->json(['success' => 'Data berhasil ditambahkan !']);
            //        endregion insert record detail krs
            //        endregion select data dan update data krs
        }
    }


    // public function cek_prasyarat(Request $request)
    // {

    //     $prasyarat = collect(DB::select('SELECT * FROM akd_prasyarat_matakuliah WHERE id_matakuliah="'.$request->id_matakuliah.'"'));
    //     $check_prasyarat = $prasyarat->count();
    //     $dataprasyarat = $prasyarat->first();
    //     if ($check_prasyarat > 1) {
    //         $prasyarat = collect(DB::select('SELECT * FROM akd_transkrip WHERE id_matakuliah="'.$dataprasyarat->id_matakuliah_prasyarat.'" AND nim="'.$request->nim.'" '))->count();

    //         if ($prasyarat < 1) {
    //             if($dataprasyarat->id_matakuliah_prasyarat == ""){
    //                 return response()->json(['success' => 1]);
    //             }else{
    //                 return response()->json(['error' => 'Anda belum mengambil matakuliah prasyarat, silahkan cek kembali !']);
    //             }

    //         } else {
    //             return response()->json(['success' => 1]);
    //         }

    //     }

    // }

    public function revisikrs(Request $request)
    {

        $check_herregistrasi = DB::select("SELECT * 
        FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
        WHERE akd_heregistrasi.nim ='" . $request->nim . "' 
        AND akd_heregistrasi.tahun = '" . $request->tahun . "' 
        AND akd_heregistrasi.semester='" . $request->semester . "'");

        $id_her = $check_herregistrasi[0]->id_heregistrasi;

        $revisikrs = DB::select("SELECT hari, CONCAT_WS(' s/d ', TIME_FORMAT(jam_mulai, '%H:%i'), TIME_FORMAT(jam_selesai, '%H:%i')) AS jam, kode_matakuliah, nama_matakuliah, akd_penawaran_matakuliah.sks_matakuliah AS sks, akd_krs.id_krs, akd_kelas_kuliah.id_kelas,
        akd_penawaran_matakuliah.smt_matakuliah AS semester, nama_kelas, 
        CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS dosen, kode_ruang,akd_heregistrasi.krs, jumlah_peserta FROM akd_heregistrasi
        JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi
        JOIN akd_detail_krs ON akd_krs.id_krs = akd_detail_krs.id_krs
        JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas
        JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar
        JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_penawaran_matakuliah.id_matakuliah
        LEFT JOIN simpeg_pegawai ON simpeg_pegawai.id = akd_penawaran_matakuliah.kode_dosen
        WHERE akd_krs.id_heregistrasi='" . $id_her . "'   
        ORDER BY akd_kelas_kuliah.hari DESC");

        return $revisikrs;
    }


    public function hapus_revisikrs(Request $request)
    {

        $query = collect(DB::select("SELECT * from akd_krs,akd_kelas_kuliah,akd_penawaran_matakuliah,akd_matakuliah where akd_krs.id_krs='$request->id_krs' and akd_kelas_kuliah.id_kelas='$request->id_kelas' and akd_kelas_kuliah.id_tawar=akd_penawaran_matakuliah.id_tawar
        and akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah"))->first();

        $peserta = $query->jumlah_peserta;
        $id_tawar = $query->id_tawar;
        $sks = $query->sks_matakuliah;
        $kode_bayar = $query->kode_bayar;
        $sks_ambil = $query->sks_ambil;
        $sks_bayar = $query->sks_bayar;
        $jml_sks_ambil = $sks_ambil - $sks;
        $jml_sks_bayar = $sks_bayar - $sks;
        $jumlah_akhir = $peserta - 1;

        DB::table('akd_detail_krs')
            ->where('id_krs', $request->id_krs)
            ->where('id_kelas', $request->id_kelas)
            ->delete();

        DB::table('akd_kelas_kuliah')
            ->where('id_kelas', $request->id_kelas)
            ->where('id_tawar', $id_tawar)
            ->update([
                'jumlah_peserta' => $jumlah_akhir
            ]);

        if ($kode_bayar == "1") {
            DB::table('akd_krs')
                ->where('id_krs', $request->id_krs)
                ->update([
                    'sks_ambil' => $jml_sks_ambil,
                    'sks_bayar' => $jml_sks_bayar
                ]);
        } else {
            DB::table('akd_krs')
                ->where('id_krs', $request->id_krs)
                ->update([
                    'sks_ambil' => $jml_sks_ambil
                ]);
        }
    }

    public function presensimakul(Request $request)
    {

        $check_herregistrasi = collect(DB::select("SELECT * 
        FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
        WHERE akd_heregistrasi.nim ='" . $request->nim . "' 
        AND akd_heregistrasi.tahun = '" . $request->tahun . "' 
        AND akd_heregistrasi.semester='" . $request->semester . "'"))->first();

        $id_her = isset($check_herregistrasi->id_heregistrasi) ? $check_herregistrasi->id_heregistrasi : 0;
        $nim = isset($check_herregistrasi->nim) ? $check_herregistrasi->nim : 0;

        // untuk mengaktifkan cegatan pembayaran UTS
        $querybyr1 = DB::select("SELECT nim FROM (SELECT nim,(SELECT SUM(bayar) AS jum FROM keu_bayar aaa WHERE aaa.id_tagihan=keu_tagihan.id_tagihan) AS bayar FROM keu_tagihan 
        WHERE nim='" . $request->nim . "' AND tahun='" . $request->tahun . "' AND semester='" . $request->semester . "' AND UPPER(nama_biaya) LIKE '%SPP VARIABEL%') AS tbl1 WHERE bayar IS NOT NULL");
        $querybyr2 = DB::select("SELECT nim FROM akd_dispensasi WHERE nim='" . $request->nim . "' AND tahun='" . $request->tahun . "' AND semester='" . $request->semester . "' AND jenis='UTS'");
        $querybyr3 = DB::select("SELECT nim FROM akd_mahasiswa WHERE nim='" . $request->nim . "' AND beasiswa='1'");
        $cekbyr1 = collect($querybyr1)->count();
        $cekbyr2 = collect($querybyr2)->count();
        $cekbyr3 = collect($querybyr3)->count();
        $cekbbyran = 1;
        if ($cekbyr1 == 0 && $cekbyr2 == 0 && $cekbyr3 == 0) {
            $cekbbyran = 1;
        }





        $statusuas = DB::select("SELECT nim FROM keu_tagihan WHERE nim='" . $request->nim . "' AND tahun='2023' AND semester='1' AND ( nama_biaya LIKE 'SPP VARIABEL%' OR nama_biaya LIKE '%SPP Tetap Kelas Pegawai%' OR nama_biaya LIKE '%PEMBIAYAAN SPP BPE%' ) AND status='1'");
        $cekstatusuas1 = collect($statusuas)->count();
        $querybyruas2 = DB::select("SELECT nim FROM akd_dispensasi WHERE nim='" . $request->nim . "' AND tahun='" . $request->tahun . "' AND semester='" . $request->semester . "' AND jenis='UAS'");
        $cekbyrnuas = 1;
        if ($cekstatusuas1 == 0 && $querybyruas2 == 0 && $cekbyr3 == 0) {
            $cekbyrnuas = 1;
        }
        // else {
        //     $cekbbyran = 1;
        // }

        //end cegatan pembayaran UTS


        // $presensimakul = DB::select("SELECT kode_matakuliah, nama_matakuliah, akd_kelas_kuliah.id_kelas as id_kelas,
        // CONCAT_WS(' s/d ', TIME_FORMAT(IFNULL(akd_berita_acara.jam_mulai,akd_kelas_kuliah.jam_mulai), '%H:%i'), 
        // TIME_FORMAT(IFNULL(akd_berita_acara.jam_selesai,akd_kelas_kuliah.jam_selesai), '%H:%i')) AS jam,
        // akd_penawaran_matakuliah.sks_matakuliah AS sks, akd_berita_acara.jam_mulai, akd_berita_acara.jam_selesai, akd_berita_acara.jam_selesai, akd_berita_acara.tgl as tgl, 
        // CASE DAYOFWEEK(akd_berita_acara.tgl)
        //     WHEN 1 THEN 'Minggu'
        //     WHEN 2 THEN 'Senin'
        //     WHEN 3 THEN 'Selasa'
        //     WHEN 4 THEN 'Rabu'
        //     WHEN 5 THEN 'Kamis'
        //     WHEN 6 THEN 'Jumat'
        //     WHEN 7 THEN 'Sabtu'
        // END AS hari, akd_kelas_kuliah.hari AS hari_semula, IF((NOW()>= CONCAT_WS(' ',akd_berita_acara.tgl,akd_berita_acara.jam_mulai)) AND (NOW()<= CONCAT_WS(' ',akd_berita_acara.tgl,akd_berita_acara.jam_selesai)), 1,0) AS button_in, akd_berita_acara.pertemuan_ke,
        // IF(akd_penawaran_matakuliah.smt_matakuliah = '1', 'Ganjil', 'Genap' ) AS semester, nama_kelas, 
        // CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS dosen, kode_ruang FROM akd_krs 
        // JOIN akd_detail_krs ON akd_krs.id_krs = akd_detail_krs.id_krs
        // JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas
        // JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar
        // JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_penawaran_matakuliah.id_matakuliah
        // LEFT JOIN akd_berita_acara ON akd_berita_acara.id_kelas = akd_kelas_kuliah.id_kelas
        // LEFT JOIN simpeg_pegawai ON simpeg_pegawai.id = akd_penawaran_matakuliah.kode_dosen
        // WHERE akd_krs.id_heregistrasi='" . $id_her . "'   
        // ORDER BY akd_kelas_kuliah.hari DESC");

        $presensimakul = DB::select("SELECT *,IF(((NOW()-INTERVAL 1 HOUR)>= CONCAT_WS(' ',tglbrt,jam_mulaibrt)) 
        AND ((NOW()-INTERVAL 1 HOUR)<= CONCAT_WS(' ',tglbrt,jam_selesaibrt)), 1,0) AS button_in,
        CONCAT_WS(' s/d ', TIME_FORMAT(jam_mulaibrt, '%H:%i'), TIME_FORMAT(jam_selesaibrt, '%H:%i')) AS jam, CONCAT_WS(' s/d ', TIME_FORMAT(tbl1.jam_mulai, '%H:%i'), TIME_FORMAT(tbl1.jam_selesai, '%H:%i')) AS jam_semula,
        CASE DAYOFWEEK(tglbrt)
            WHEN 1 THEN 'Minggu'
            WHEN 2 THEN 'Senin'
            WHEN 3 THEN 'Selasa'
            WHEN 4 THEN 'Rabu'
            WHEN 5 THEN 'Kamis'
            WHEN 6 THEN 'Jumat'
            WHEN 7 THEN 'Sabtu'
        END AS hari,(SELECT id FROM akd_presensi_mhs WHERE id_kelas=tbl1.id_kelas AND pertemuan=tbl1.pertemuan_ke AND hadir LIKE '%$nim%') AS kehadiran FROM (SELECT akd_kelas_kuliah.id_kelas,kode_matakuliah, nama_matakuliah,akd_kelas_kuliah.jam_mulai,akd_kelas_kuliah.jam_selesai, 
        akd_penawaran_matakuliah.sks_matakuliah AS sks,
         akd_kelas_kuliah.hari AS hari_semula,  
        IF(akd_penawaran_matakuliah.smt_matakuliah = '1', 'Ganjil', 'Genap' ) AS semester, nama_kelas,
        (SELECT pertemuan_ke FROM akd_berita_acara a WHERE a.id_kelas=akd_detail_krs.id_kelas AND CONCAT_WS(' ',tgl,jam_selesai)>=(NOW()-INTERVAL 1 HOUR) ORDER BY tgl,jam_mulai LIMIT 1) AS pertemuan_ke,
        (SELECT tgl FROM akd_berita_acara a WHERE a.id_kelas=akd_detail_krs.id_kelas AND CONCAT_WS(' ',tgl,jam_selesai)>=(NOW()-INTERVAL 1 HOUR) ORDER BY tgl,jam_mulai LIMIT 1) AS tglbrt,
        (SELECT jam_mulai FROM akd_berita_acara a WHERE a.id_kelas=akd_detail_krs.id_kelas AND CONCAT_WS(' ',tgl,jam_selesai)>=(NOW()-INTERVAL 1 HOUR) ORDER BY tgl,jam_mulai LIMIT 1) AS jam_mulaibrt,
        (SELECT jam_selesai FROM akd_berita_acara a WHERE a.id_kelas=akd_detail_krs.id_kelas AND CONCAT_WS(' ',tgl,jam_selesai)>=(NOW()-INTERVAL 1 HOUR) ORDER BY tgl,jam_mulai LIMIT 1) AS jam_selesaibrt,
        CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS dosen, kode_ruang,(NOW()-INTERVAL 1 HOUR) as cektglwaktu,'" . $cekbbyran . "' as cekuts,'" . $cekbyrnuas . "' as cekuas FROM akd_detail_krs 
        JOIN akd_krs ON akd_krs.id_krs = akd_detail_krs.id_krs
        JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas
        JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar
        JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_penawaran_matakuliah.id_matakuliah
        LEFT JOIN simpeg_pegawai ON simpeg_pegawai.id = akd_penawaran_matakuliah.kode_dosen
        WHERE akd_krs.id_heregistrasi='" . $id_her . "'   
        ORDER BY akd_kelas_kuliah.hari DESC) AS tbl1");
        return $presensimakul;
    }

    public function dispensasikhs(Request $request)
    {
        $cek = 0;
        $cekmhs = DB::table("akd_mahasiswa")->where("nim", $request->nim)->first();
        // $getmhs = collect($cekmhs)->first();


        $querybyrsisatag = DB::select("SELECT nim FROM keu_tagihan WHERE nim='" . $request->nim . "' AND tahun='2022' AND semester='1' AND nama_biaya LIKE '%SISA TAGIHAN%' AND status='0'");
        $cekssatagihanlama = collect($querybyrsisatag)->count();
        $query = DB::select("SELECT nim FROM akd_dispensasi WHERE nim='" . $request->nim . "' AND tahun='2023' AND semester='1' AND jenis='KRS'");
        $cekdispen = collect($query)->count();
        if ($cekssatagihanlama > 0 && $cekdispen == 0) {
            $cek = 0;
        } else {
            $query = DB::select("SELECT nim FROM akd_dispensasi WHERE nim='" . $request->nim . "' AND tahun='2023' AND semester='1' AND jenis='KRS'");
            $cekdispen = collect($query)->count();
            if ($cekdispen > 1) {
                $cek = 1;
            } else {
                if ($cekmhs->kode_program_pendidikan == "1") {
                    $querybyr = DB::select("SELECT nim FROM keu_tagihan WHERE nim='" . $request->nim . "' AND tahun='2023' AND semester='1' AND (nama_biaya LIKE '%SPP Tetap%' OR nama_biaya LIKE '%SPP BPE%') AND status='1'");
                    $cekbyr = collect($querybyr)->count();
                    if ($cekbyr > 0) {
                        $cek = 1;
                    } else {
                        //cek pembayaran SPP Tetap lolos atau tidak (lolos 1 atau tidak lolos 0)
                        $cek = 1;
                    }
                } else {
                    $querybyr1 = DB::select("SELECT nim FROM keu_tagihan WHERE nim='" . $request->nim . "' AND tahun='2023' AND semester='1' AND (nama_biaya LIKE '%SPP Tetap%' OR nama_biaya LIKE '%SPP BPE%') AND status='1'");
                    $cekbyr1 = collect($querybyr1)->count();
                    if ($cekbyr1 > 0) {
                        $cek = 1;
                    } else {
                        $querybyr1 = DB::select("SELECT biaya,(SELECT SUM(bayar) AS jum FROM keu_bayar aaa WHERE aaa.id_tagihan=keu_tagihan.id_tagihan) AS bayar FROM keu_tagihan WHERE nim='" . $request->nim . "' AND tahun='2023' AND semester='1' AND (nama_biaya LIKE '%SPP Tetap%' OR nama_biaya LIKE '%SPP BPE%')");
                        $cekbyr12 = collect($querybyr1)->first();
                        if ((intval($cekbyr12->biaya) / 6) <= intval($cekbyr12->bayar == null ? 0 : $cekbyr12->bayar)) {
                            $cek = 1;
                        } else {
                            //cek pembayaran SPP Tetap lolos atau tidak (lolos 1 atau tidak lolos 0)
                            $cek = 1;
                        }
                    }
                }
            }
        }




        return $cek;
    }

    public function simpan_presensi_mhs(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');

        $nimarray = $request->nim;
        $tglJamnow = date('Y-m-d');
        $pertemuan = $request->pertemuan;
        $id_kelas = $request->id_kelas;

        $query = DB::select("SELECT id, id_kelas, tgl, pertemuan, hadir, sakit, ijin, alpha, created_at FROM akd_presensi_mhs WHERE id_kelas='" . $id_kelas . "' AND pertemuan ='" . $pertemuan . "'");
        $query1 = DB::select("SELECT id, id_kelas, tgl, pertemuan, hadir, sakit, ijin, alpha, created_at FROM akd_presensi_mhs WHERE id_kelas='" . $id_kelas . "' AND pertemuan ='" . $pertemuan . "' AND hadir LIKE '%$nimarray%'");
        $cek = collect($query)->count();
        $cekdouble = collect($query1)->count();
        if ($cekdouble == 0) {
            if ($cek > 0) {
                $ceknim = collect($query)->first();
                $nimhadir = $ceknim->hadir . '#' . $nimarray;
                DB::table('akd_presensi_mhs')
                    ->where('id_kelas', $id_kelas)
                    ->where('pertemuan', $pertemuan)
                    ->update([
                        'hadir' => $nimhadir
                    ]);
            } else {
                DB::table('akd_presensi_mhs')->insert([
                    'id_kelas'  =>  $id_kelas,
                    'tgl'  =>  $tglJamnow,
                    'pertemuan' => $pertemuan,
                    'hadir' => $nimarray
                ]);
            }
            return response()->json(['success' => 'Anda berhasil presensi !']);
        } else {
            return response()->json(['error' => 'Anda sudah presensi hari ini !']);
        }
    }

    public function tampiljadwalmakul(Request $request)
    {

        $check_herregistrasi = DB::select("SELECT * 
        FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
        WHERE akd_heregistrasi.nim ='" . $request->nim . "' 
        AND akd_heregistrasi.tahun = '" . $request->tahun . "' 
        AND akd_heregistrasi.semester='" . $request->semester . "'");

        $jml = count($check_herregistrasi);
        if ($jml > 0) {
            $id_her = $check_herregistrasi[0]->id_heregistrasi;
        } else {
            $id_her = 0;
        }

        $tampiljadwalmakul = DB::select("SELECT hari, CONCAT_WS(' s/d ', jam_mulai, jam_selesai) AS jam, kode_matakuliah, nama_matakuliah, akd_penawaran_matakuliah.sks_matakuliah AS sks, 
        IF(akd_penawaran_matakuliah.semester = '1', 'Ganjil', 'Genap' ) AS semester, nama_kelas, 
        CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS dosen, kode_ruang FROM akd_krs 
        JOIN akd_detail_krs ON akd_krs.id_krs = akd_detail_krs.id_krs
        JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas
        JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar
        JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_penawaran_matakuliah.id_matakuliah
        JOIN simpeg_pegawai ON simpeg_pegawai.id = akd_penawaran_matakuliah.kode_dosen
        WHERE akd_krs.id_heregistrasi='" . $id_her . "'   
        ORDER BY akd_kelas_kuliah.hari DESC");

        return $tampiljadwalmakul;
    }

    public function tampiljadwalujian(Request $request)
    {

        $check_herregistrasi = DB::select("SELECT * 
        FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
        WHERE akd_heregistrasi.nim ='" . $request->nim . "' 
        AND akd_heregistrasi.tahun = '" . $request->tahun . "' 
        AND akd_heregistrasi.semester='" . $request->semester . "'");

        $jml = count($check_herregistrasi);
        if ($jml > 0) {
            $id_her = $check_herregistrasi[0]->id_heregistrasi;
        } else {
            $id_her = 0;
        }

        $tampiljadwalujian = DB::select("SELECT akd_pengajuan_ujian.hari AS hari_ujian, tgl_ujian,akd_pengajuan_ujian.ujian AS kat_ujian, CONCAT_WS(' s/d ', akd_pengajuan_ujian.jam_mulai, akd_pengajuan_ujian.jam_selesai) AS jam, kode_matakuliah, nama_matakuliah, akd_penawaran_matakuliah.sks_matakuliah AS sks, 
        IF(akd_penawaran_matakuliah.semester = '1', 'Ganjil', 'Genap' ) AS semester, nama_kelas, 
        CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS dosen, akd_pengajuan_ujian.kode_ruang AS kd_ruang FROM akd_krs 
        JOIN akd_detail_krs ON akd_krs.id_krs = akd_detail_krs.id_krs
        JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas
        JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar
        JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_penawaran_matakuliah.id_matakuliah
        JOIN simpeg_pegawai ON simpeg_pegawai.id = akd_penawaran_matakuliah.kode_dosen
        LEFT JOIN akd_pengajuan_ujian ON akd_pengajuan_ujian.id_tawar = akd_penawaran_matakuliah.id_tawar
        WHERE akd_krs.id_heregistrasi='" . $id_her . "'   
        ORDER BY akd_kelas_kuliah.hari DESC");

        return $tampiljadwalujian;
    }

    public function cetakijazah(Request $request)
    {

        $data = DB::table('akd_mahasiswa')
            ->leftJoin('adm_camaba', 'akd_mahasiswa.no_pendaftaran', '=', 'adm_camaba.no_pendaftaran')
            ->leftJoin('akd_program_studi', 'akd_mahasiswa.kode_program_studi', '=', 'akd_program_studi.kode_program_studi')
            ->leftJoin('akd_fakultas', 'akd_program_studi.kode_fakultas', '=', 'akd_fakultas.kode_fakultas')
            ->leftJoin('akd_penomoran_dokumen', 'akd_mahasiswa.nim', '=', 'akd_penomoran_dokumen.nim')
            ->leftJoin('akd_periode_yudisium', 'akd_penomoran_dokumen.id_yudisium', '=', 'akd_periode_yudisium.id_yudisium')
            ->select(
                'akd_mahasiswa.*',
                'akd_mahasiswa.nim AS nim_mhs',
                'adm_camaba.nik',
                'akd_fakultas.nama_fakultas',
                'akd_fakultas.nama_fakultas_en',
                'akd_program_studi.nama_program_studi',
                'akd_program_studi.gelar',
                'akd_program_studi.no_akreditasi',
                'akd_penomoran_dokumen.*',
                'akd_periode_yudisium.*',
                DB::raw("DATE_FORMAT(akd_mahasiswa.tanggal_lahir, '%d %M %Y') as tanggal_lahir_eng"),
                DB::raw("DATE_FORMAT(akd_penomoran_dokumen.tgl_sk_yudisium, '%d %M %Y') as tanggal_lulus_eng"),
                DB::raw("DATE_FORMAT(akd_penomoran_dokumen.tgl_ijazah, '%d %M %Y') as tanggal_ijazah_eng"),
                DB::raw("'Bachelor of Economics' as gelar_en")
            )
            ->where('akd_mahasiswa.nim', $request->nim)
            ->first();

        return $data;
    }

    public function tampilstatuspembayaran(Request $request)
    {
        $nim = $request->nim;
        $sttpem = DB::select("SELECT a.id_tagihan,a.no_va,
            CONCAT(e.nama_komponen,
                CASE WHEN a.keterangan IS NULL OR TRIM(a.keterangan) = '' THEN '' ELSE CONCAT(' (', a.keterangan, ')') END
            ) AS nama_biaya,
            a.tahun,a.semester,a.biaya,d.biaya AS biayava,d.created_at AS tglbuat,a.tanggal_dispen,
            (SELECT IF(SUM(bayar) IS NULL,0,SUM(bayar)) AS bayar FROM keu_bayar kb WHERE a.id_tagihan=kb.id_tagihan) AS jumbayar,
            a.status,a.cicilan
            FROM keu_tagihan a
            JOIN akd_mahasiswa b ON a.nim=b.nim
            JOIN akd_program_studi c ON c.kode_program_studi=b.kode_program_studi
            LEFT JOIN keu_tagihan_bni d ON a.kode_biling=d.kode_biling
            JOIN keu_komponen e ON a.nama_biaya=e.kode_komponen
            WHERE a.nim='$nim' ORDER BY a.tahun ASC, a.semester ASC, a.cicilan ASC
        
        ");

        return $sttpem;
    }
    public function tampilstatuspembayaranriwayat(Request $request)
    {
        $nim = $request->nim;
        $sttpem = DB::select("SELECT *,DATE_FORMAT(a.created_at,'%d-%m-%Y') AS tglbayarnya,e.nama_komponen FROM keu_bayar a JOIN keu_tagihan b ON a.id_tagihan=b.id_tagihan LEFT JOIN keu_komponen e ON b.nama_biaya=e.kode_komponen WHERE nim='$nim' ORDER BY a.created_at DESC");

        return $sttpem;
    }
    public function tampilstatusva(Request $request)
    {
        $nim = $request->nim;
        $sttpemva = DB::select("SELECT * FROM keu_va WHERE nim='$nim'");

        return $sttpemva;
    }


    public function transkripnilai(Request $request)
    {
        $transkripnilai = DB::select("SELECT akd_transkrip.*,akd_matakuliah.*,akd_predikat_nilai_huruf.*, (akd_matakuliah.sks_matakuliah*MAX(mutu)) AS kum_sksmutu,MIN(akd_transkrip.nilai) as nilai,MAX(akd_predikat_nilai_huruf.mutu) AS mutu 
        FROM akd_transkrip
        JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_transkrip.id_matakuliah 
        JOIN akd_predikat_nilai_huruf ON akd_transkrip.nilai = akd_predikat_nilai_huruf.nilai_huruf_akhir 
        WHERE akd_transkrip.nim ='" . $request->nim . "' 
        GROUP BY akd_transkrip.id_matakuliah ORDER BY akd_matakuliah.smt_matakuliah");

        return $transkripnilai;
    }
    public function listrplmahasiswa(Request $request)
    {
        $listrplmahasiswa = DB::select("SELECT akd_rpl_mahasiswa.*,akd_matakuliah.*,akd_predikat_nilai_huruf.*, (akd_matakuliah.sks_matakuliah*MAX(mutu)) AS kum_sksmutu,MIN(akd_rpl_mahasiswa.nilai) as nilai,MAX(akd_predikat_nilai_huruf.mutu) AS mutu 
        FROM akd_rpl_mahasiswa
        JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_rpl_mahasiswa.id_matakuliah 
        JOIN akd_predikat_nilai_huruf ON akd_rpl_mahasiswa.nilai = akd_predikat_nilai_huruf.nilai_huruf_akhir 
        WHERE akd_rpl_mahasiswa.no_pendaftaran ='" . $request->no_pendaftaran . "' 
        GROUP BY akd_rpl_mahasiswa.id_matakuliah ORDER BY akd_matakuliah.smt_matakuliah");

        return $listrplmahasiswa;
    }

    public function edit_password_mhs(Request $request)
    {
        $edit_password_mhs = DB::table('akd_mahasiswa')
            ->where('nim', $request->nim)
            ->update([
                'password_mhs'  =>  md5($request->epasswordbaru)
            ]);
        return $edit_password_mhs;
    }

    public function profil_personal(Request $request)
    {
        $profil_personal = collect(DB::select("SELECT *, CONCAT_WS(', ',akd_mahasiswa.tempat_lahir,akd_mahasiswa.tanggal_lahir) AS ttl, CONCAT_WS(' ', simpeg_pegawai.gelar_depan, simpeg_pegawai.nama, simpeg_pegawai.gelar_belakang) AS dosenwali, CONCAT(akd_mahasiswa.alamat_asal, ', ','RT/RW : ',rt,'/',rw,', ','Kode Pos : ', kode_pos) AS alamat_lengkap, akd_mahasiswa.jenis_kelamin AS kd_jk, adm_camaba.nik AS nik_mhs, adm_camaba.tempat_lahir AS tempat_lahir_mhs, adm_camaba.tanggal_lahir AS tanggal_lahir_mhs, akd_mahasiswa.foto AS foto_mhs, adm_camaba.email AS email_mhs, akd_mahasiswa.kode_agama AS kd_agama_mhs
        FROM akd_mahasiswa
                LEFT JOIN adm_camaba ON akd_mahasiswa.no_pendaftaran=adm_camaba.no_pendaftaran
                LEFT JOIN mst_kewarganegaraan ON adm_camaba.kode_kewarganegaraan = mst_kewarganegaraan.kode_kewarganegaraan
                LEFT JOIN mst_jenis_kelamin ON akd_mahasiswa.jenis_kelamin=mst_jenis_kelamin.kode_jenis_kelamin
                LEFT JOIN mst_agama ON akd_mahasiswa.kode_agama=mst_agama.kode_agama
                LEFT JOIN mst_pendidikan ON adm_camaba.pendidikan_terakhir=mst_pendidikan.pendidikan_singkatan
                LEFT JOIN akd_fakultas ON akd_mahasiswa.kode_fakultas=akd_fakultas.kode_fakultas
                LEFT JOIN akd_program_pendidikan ON akd_mahasiswa.kode_program_pendidikan=akd_program_pendidikan.kode_program_pendidikan 
                LEFT JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi=akd_program_studi.kode_program_studi
                LEFT JOIN simpeg_pegawai ON akd_mahasiswa.id_dosen_wali=simpeg_pegawai.id
                WHERE akd_mahasiswa.nim='" . $request->nim . "'"))->first();

        return $profil_personal;
    }

    public function profil_ayah(Request $request)
    {
        $profil_ayah = collect(DB::select("SELECT *, CONCAT(adm_ortu_ayah.alamat, ', ','RT/RW : ',rt,'/',rw,', ','Kode Pos : ', kode_pos) AS alamat_ayah FROM adm_ortu_ayah
        LEFT JOIN mst_pekerjaan ON adm_ortu_ayah.kode_jenis_pekerjaan=mst_pekerjaan.pekerjaan_id
        LEFT JOIN mst_pendidikan ON adm_ortu_ayah.kode_jenjang_pendidikan=mst_pendidikan.pendidikan_id 
        LEFT JOIN mst_penghasilan ON adm_ortu_ayah.kode_penghasilan=mst_penghasilan.penghasilan_id 
        LEFT JOIN mst_agama ON adm_ortu_ayah.kode_agama=mst_agama.kode_agama
        WHERE adm_ortu_ayah.no_pendaftaran='" . $request->no_pendaftaran . "'"))->first();

        return $profil_ayah;
    }
    public function profil_ibu(Request $request)
    {
        $profil_ibu = collect(DB::select("SELECT *, CONCAT(adm_ortu_ibu.alamat, ', ','RT/RW : ',rt,'/',rw,', ','Kode Pos : ', kode_pos) AS alamat_ibu FROM adm_ortu_ibu
        LEFT JOIN mst_pekerjaan ON adm_ortu_ibu.kode_jenis_pekerjaan=mst_pekerjaan.pekerjaan_id
        LEFT JOIN mst_pendidikan ON adm_ortu_ibu.kode_jenjang_pendidikan=mst_pendidikan.pendidikan_id 
        LEFT JOIN mst_penghasilan ON adm_ortu_ibu.kode_penghasilan=mst_penghasilan.penghasilan_id 
        LEFT JOIN mst_agama ON adm_ortu_ibu.kode_agama=mst_agama.kode_agama
        WHERE adm_ortu_ibu.no_pendaftaran='" . $request->no_pendaftaran . "'"))->first();

        return $profil_ibu;
    }

    public function upload_foto(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'nim_mhs' => 'required',
            'file_upload' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        } else {

            // $cekfoto = collect(DB::connection('mysql')->select('SELECT foto FROM akd_mahasiswa WHERE nim = "'.$request->nim.'"'))->first();

            // $path = config('setting.second_url').'/images/foto_mahasiswa/'.$cekfoto->foto;

            // if (File::exists($path)) {
            //     File::delete($path);
            // }

            if ($request->hasfile('file_upload')) {
                $file   =   $request->file('file_upload');
                $name = $request->nim . '.' . $file->getClientOriginalExtension();
                $file->move(config('multiurl.second_url') . '/images/foto_mahasiswa/', $name);
                // DB::connection('mysql')->table('akd_mahasiswa')
                // ->where('nim',$request->nim_mhs)
                // ->update([
                //     'foto'  =>  $name
                // ]);

                return response()->json([
                    'success' => 'Bukti bayar berhasil diupload !'
                ]);
            }
        }
    }
    public function tampilprovinsi()
    {
        $tampilprovinsi = DB::select("select * from adm_provinsi order by nama_provinsi asc");

        return $tampilprovinsi;
    }
    public function tampilkabupaten(Request $request)
    {
        $kd_provinsi = $request->kd_provinsi;
        $tampilkabupaten = DB::select("select * from adm_kabupaten WHERE kd_provinsi='$kd_provinsi'");

        return $tampilkabupaten;
    }
    public function edit_personal(Request $request)
    {
        $editpersonal = DB::table('akd_mahasiswa')
            ->where('no_pendaftaran', $request->no_pendaftaran)
            ->update([
                'kode_jalur_pmb'  =>  $request->editjalurpmb,
                // 'kode_program_studi'  =>  $request->nama_program_studi,
                // 'kode_fakultas'  =>  $request->nama_fakultas11,
                'tempat_lahir'  =>  $request->tempat_lahir,
                'tanggal_lahir'  =>  $request->tgl_lahir,
                'nama_mahasiswa'  =>  $request->nama_lengkap,
                'alamat_asal'  =>  $request->alamat_asal,
                'kode_agama'  =>  $request->editagama,
                // 'status_nikah'  =>  $request->status_nikah11,
                'jenis_kelamin'  =>  $request->jenis_kelamin
            ]);
        DB::table('adm_camaba')
            ->where('no_pendaftaran', $request->no_pendaftaran)
            ->update([
                'nik'  =>  $request->nik_ktp,
                // 'kode_program_studi'  =>  $request->nama_program_studi,
                'nama_camaba'  =>  strtoupper($request->nama_lengkap),
                'tempat_lahir'  =>  $request->tempat_lahir,
                'tanggal_lahir'  =>  $request->tgl_lahir,
                'jenis_kelamin'  =>  $request->jenis_kelamin,
                'kode_agama'  =>  $request->editagama,
                'kode_kewarganegaraan'  =>  $request->kode_kewarganegaraan11,
                'alamat_asal'  =>  $request->alamat_asal,
                'rt'  =>  $request->rt,
                'rw'  =>  $request->rw,
                'kode_provinsi'  =>  $request->kode_provinsi,
                'kode_kabupaten'  =>  $request->kode_kabupaten,
                'kode_pos'  =>  $request->kode_pos,
                'telp'  =>  $request->phone_side,
                'email'  =>  $request->email_side
            ]);


        return $editpersonal;
    }
    public function edit_pendidikanterakhir(Request $request)
    {
        $editpendidikanterakhir = DB::table('adm_camaba')
            ->where('no_pendaftaran', $request->no_pendaftaran2)
            ->update([
                'pendidikan_terakhir'  =>  $request->pendidikan_terakhir,
                'jurusan_slta'  =>  $request->jurusan_slta,
                'alamat_slta'  =>  $request->alamat_slta,
                'no_ijazah_slta'  =>  $request->no_ijazah_slta,
                'tahun_ijazah_slta'  =>  $request->tahun_ijazah_slta
            ]);


        return $editpendidikanterakhir;
    }
    public function edit_profilayah(Request $request)
    {
        $editprofilayah = DB::table('adm_ortu_ayah')
            ->where('no_pendaftaran', $request->no_pendaftaran3)
            ->update([
                'nama'  =>  $request->nama_ayah,
                'kode_agama'  =>  $request->agama_ayah,
                'kode_jenjang_pendidikan'  =>  $request->pendidikan_ayah,
                'kode_jenis_pekerjaan'  =>  $request->pekerjaan_ayah,
                'telepon_ayah'  =>  $request->phone_ayah,
                'kode_propinsi'  =>  $request->kode_provinsi_ayah,
                'kode_kabupaten'  =>  $request->kode_kabupaten_ayah,
                'rt'  =>  $request->rt_ayah,
                'rw'  =>  $request->rw_ayah,
                'kode_pos'  =>  $request->kode_pos_ayah,
                'alamat'  =>  $request->alamat_asal_ayah,
                'kode_penghasilan'  =>  $request->penghasilan_ayah
            ]);


        return $editprofilayah;
    }
    public function edit_profilibu(Request $request)
    {
        $editprofilibu = DB::table('adm_ortu_ibu')
            ->where('no_pendaftaran', $request->no_pendaftaran4)
            ->update([
                'nama'  =>  $request->nama_ibu,
                'kode_agama'  =>  $request->agama_ibu,
                'kode_jenjang_pendidikan'  =>  $request->pendidikan_ibu,
                'kode_jenis_pekerjaan'  =>  $request->pekerjaan_ibu,
                'telepon'  =>  $request->phone_ibu,
                'kode_propinsi'  =>  $request->kode_provinsi_ibu,
                'kode_kabupaten'  =>  $request->kode_kabupaten_ibu,
                'rt'  =>  $request->rt_ibu,
                'rw'  =>  $request->rw_ibu,
                'kode_pos'  =>  $request->kode_pos_ibu,
                'alamat'  =>  $request->alamat_asal_ibu,
                'kode_penghasilan'  =>  $request->penghasilan_ibu
            ]);


        return $editprofilibu;
    }
    public function edittampilpendidikanterakhir()
    {
        $edittampilpendidikanterakhir = DB::select("SELECT * FROM mst_pendidikan");
        return $edittampilpendidikanterakhir;
    }
    public function tampilkerjapraktek(Request $request)
    {
        $nim = $request->nim;
        $tampilkerjapraktek = DB::select("SELECT a.*,d.*, CONCAT_WS(' ', b.gelar_depan, b.nama, b.gelar_belakang) AS pembimbing1, CONCAT_WS(' ', c.gelar_depan, c.nama, c.gelar_belakang) AS pembimbing2,a.id AS id_kp, a.pembimbing1 AS id_pembimbing1, a.pembimbing2 AS id_pembimbing2 FROM akd_kerja_praktek a JOIN simpeg_pegawai b ON a.pembimbing1=b.id JOIN simpeg_pegawai c ON a.pembimbing2=c.id JOIN akd_mahasiswa d ON d.nim=a.nim WHERE a.nim='$nim'");

        return $tampilkerjapraktek;
    }

    public function select_pembimbing()
    {

        // Ambil data berdasarkan kode_program_studi
        $select_pembimbing = DB::table('simpeg_pegawai')
            // ->whereNotNull('simpeg_pegawai.id') // Hanya ambil data yang tidak NULL
            ->select('id', DB::raw("CONCAT(nidn, ' ', gelar_depan,' ', nama,'',gelar_belakang) as text"))
            ->distinct()
            ->get();
        return response()->json(['data' => $select_pembimbing]);
    }
    public function tampilskripsi(Request $request)
    {
        $nim = $request->nim;
        $tampilskripsi = DB::select("SELECT a.*, d.*, CONCAT_WS(' ', b.gelar_depan, b.nama, b.gelar_belakang) AS pembimbing1, CONCAT_WS(' ', c.gelar_depan, c.nama, c.gelar_belakang) AS pembimbing2, a.id AS id_skripsi, a.pembimbing1 AS id_pembimbing1, a.pembimbing2 AS id_pembimbing2 FROM akd_skripsi a JOIN simpeg_pegawai b ON a.pembimbing1=b.id JOIN simpeg_pegawai c ON a.pembimbing2=c.id JOIN akd_mahasiswa d ON d.nim=a.nim WHERE a.nim='$nim'");

        return $tampilskripsi;
    }
    public function hapus_berkas_aktivitas_mahasiswa(Request $request)
    {
        $hapus_berkas_aktivitas_mahasiswa = DB::table('akd_aktivitas_mahasiswa')
            ->where('id', $request->id)
            ->update([
                'berkas_kegiatan' => ''
            ]);

        return $hapus_berkas_aktivitas_mahasiswa;
    }
    public function hapus_berkas_mbkm_mahasiswa(Request $request)
    {
        $hapus_berkas_mbkm_mahasiswa = DB::table('akd_mbkm_mahasiswa')
            ->where('id', $request->id)
            ->update([
                'berkas_kegiatan' => ''
            ]);

        return $hapus_berkas_mbkm_mahasiswa;
    }
    public function hapus_berkas_cuti_mahasiswa(Request $request)
    {
        DB::table('akd_cuti_mahasiswa')
            ->where('id', $request->id)
            ->update([
                'berkas_kegiatan1' => ''
            ]);
        DB::table('akd_detail_cuti_mahasiswa')
            ->where('id_cuti', $request->id)
            ->update([
                'berkas_kegiatan1' => ''
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Surat Permohonan Cuti berhasil dihapus.'
        ]);
    }
    public function hapus_berkas_form_cuti_mahasiswa(Request $request)
    {
        DB::table('akd_cuti_mahasiswa')
            ->where('id', $request->id)
            ->update([
                'berkas_kegiatan2' => ''
            ]);
        DB::table('akd_detail_cuti_mahasiswa')
            ->where('id_cuti', $request->id)
            ->update([
                'berkas_kegiatan2' => ''
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Form Cuti berhasil dihapus.'
        ]);
    }
    public function hapus_berkas_kerja_praktek(Request $request)
    {
        $hapus_berkas_kerja_praktek = DB::table('akd_kerja_praktek')
            ->where('id', $request->id_kp)
            ->update([
                'berkas_kp' => ''
            ]);

        return $hapus_berkas_kerja_praktek;
    }
    public function hapus_berkas_skripsi(Request $request)
    {
        $hapus_berkas_skripsi = DB::table('akd_skripsi')
            ->where('id', $request->id_skripsi)
            ->update([
                'berkas_skripsi' => ''
            ]);

        return $hapus_berkas_skripsi;
    }

    public function hapus_kerjapraktek(Request $request)
    {
        $hapuskerjapraktek = DB::table('akd_kerja_praktek')->where('id', $request->id)->delete();
        return $hapuskerjapraktek;
    }

    public function hapus_skripsi(Request $request)
    {
        $hapusskripsi = DB::table('akd_skripsi')->where('id', $request->id)->delete();
        return $hapusskripsi;
    }
    public function tampilaktivitasmahasiswa(Request $request)
    {
        $nim = $request->nim;
        $tampilaktivitasmahasiswa = DB::select("SELECT a.*,c.nama_mahasiswa, CONCAT_WS(' ', b.gelar_depan, b.nama, b.gelar_belakang) AS pembimbing FROM akd_aktivitas_mahasiswa a LEFT JOIN simpeg_pegawai b ON a.id_pembimbing=b.id LEFT JOIN akd_mahasiswa c ON c.nim=a.nim WHERE a.nim='$nim'");

        return $tampilaktivitasmahasiswa;
    }
    public function hapus_aktivitasmahasiswa(Request $request)
    {
        $hapusaktivitasmahasiswa = DB::table('akd_aktivitas_mahasiswa')->where('id', $request->id)->delete();
        return $hapusaktivitasmahasiswa;
    }
    public function tampilcutimahasiswa(Request $request)
    {
        $nim = $request->nim;
        $tampilcutimahasiswa = DB::select("SELECT a.*,c.nama_mahasiswa, CONCAT_WS(' ', b.gelar_depan, b.nama, b.gelar_belakang) AS dosen_wali FROM akd_cuti_mahasiswa a LEFT JOIN akd_mahasiswa c ON c.nim=a.nim LEFT JOIN simpeg_pegawai b ON c.id_dosen_wali=b.id WHERE a.nim='$nim'");

        return $tampilcutimahasiswa;
    }
    public function tampildetailcutimahasiswa($request)
    {
        $nim = $request->nim;
        $tahun_akademik = $request->tahun_akademik;
        $semester = $request->semester;

        return DB::table('akd_detail_cuti_mahasiswa as a')
            ->leftJoin('akd_mahasiswa as b', 'b.nim', 'a.nim')
            ->where('a.nim', $nim)
            ->where('a.tahun_akademik', $tahun_akademik)
            ->where('a.semester', $semester)
            ->orderBy('a.tgl_validasi', 'asc')
            ->select('a.*', 'b.nama_mahasiswa')
            ->get();
    }
    public function tampildatacutimahasiswa($request)
    {
        $nim = $request->nim;

        return DB::table('akd_mahasiswa as a')
            ->leftJoin('adm_camaba as b', 'b.no_pendaftaran', 'a.no_pendaftaran')
            ->leftJoin('akd_fakultas as c', 'c.kode_fakultas', 'a.kode_fakultas')
            ->leftJoin('akd_program_studi as d', 'd.kode_program_studi', 'a.kode_program_studi')
            ->where('a.nim', $nim)
            ->select('a.nim', 'a.nama_mahasiswa', 'a.tempat_lahir', 'a.tanggal_lahir', 'a.alamat_asal', 'b.telp', 'c.nama_fakultas', 'd.nama_program_studi')
            ->first();
    }

    public function hapus_cutimahasiswa(Request $request)
    {
        DB::table('akd_detail_cuti_mahasiswa')->where('id_cuti', $request->id)->delete();
        DB::table('akd_cuti_mahasiswa')->where('id', $request->id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus.']);
    }

    public function edit_kerjapraktek_mhs(Request $request)
    {
        $edit_kerjapraktek_mhs = DB::table('akd_kerja_praktek')
            ->where('id', $request->eid)
            ->update([
                'nim'        => $request->enim,
                'judul'        => $request->ejudul_kp,
                'pembimbing1'  => $request->epembimbing1,
                'pembimbing2'  => $request->epembimbing2
            ]);
        return $edit_kerjapraktek_mhs;
    }
    public function edit_skripsi_mhs(Request $request)
    {
        $edit_skripsi_mhs = DB::table('akd_skripsi')
            ->where('id', $request->eid)
            ->update([
                'nim'        => $request->enim,
                'judul'        => $request->ejudul_skripsi,
                'pembimbing1'  => $request->epembimbing1,
                'pembimbing2'  => $request->epembimbing2
            ]);
        return $edit_skripsi_mhs;
    }

    public function edit_aktivitasmahasiswa(Request $request)
    {
        $edit_aktivitasmahasiswa = DB::table('akd_aktivitas_mahasiswa')
            ->where('id', $request->eid)
            ->update([
                'nim'        => $request->enim,
                'keterangan_kegiatan'        => $request->eketerangan_kegiatan,
                'id_pembimbing'  => $request->epembimbing2
            ]);
        return $edit_aktivitasmahasiswa;
    }
    public function simpan_aktivitasmahasiswa(Request $request)
    {
        // Ambil ID Mahasiswa dari sesi / request
        $nim = $request->nim; // Sesuaikan jika berbeda
        $semester = $request->semester; // Pastikan field semester dikirim
        // Cek apakah mahasiswa sudah mengajukan KP di semester yang sama
        $simpan_aktivitasmahasiswa = DB::table('akd_aktivitas_mahasiswa')->insert([
            'nim'        => $request->nim,
            'keterangan_kegiatan'        => $request->keterangan_kegiatan,
            'tahun_akademik'  => $request->tahun,
            'semester'  => $request->semester,
            'id_pembimbing'  => $request->kode_dosen2,
            'tgl_input'   => $request->date,
            'status_validasi_pembimbing'  => "Proses Pengajuan",
        ]);

        return $simpan_aktivitasmahasiswa;
    }
    public function tampilmbkmmahasiswa(Request $request)
    {
        $nim = $request->nim;
        $tampilmbkmmahasiswa = DB::select("SELECT a.*,c.nama_mahasiswa, CONCAT_WS(' ', b.gelar_depan, b.nama, b.gelar_belakang) AS pembimbing FROM akd_mbkm_mahasiswa a LEFT JOIN simpeg_pegawai b ON a.id_pembimbing=b.id LEFT JOIN akd_mahasiswa c ON c.nim=a.nim WHERE a.nim='$nim'");

        return $tampilmbkmmahasiswa;
    }
    public function hapus_mbkmmahasiswa(Request $request)
    {
        $hapusmbkmmahasiswa = DB::table('akd_mbkm_mahasiswa')->where('id', $request->id)->delete();
        return $hapusmbkmmahasiswa;
    }

    public function edit_mbkmmahasiswa(Request $request)
    {
        $edit_mbkmmahasiswa = DB::table('akd_mbkm_mahasiswa')
            ->where('id', $request->eid)
            ->update([
                'nim'        => $request->enim,
                'keterangan_kegiatan'        => $request->eketerangan_kegiatan,
                'id_pembimbing'  => $request->epembimbing2
            ]);
        return $edit_mbkmmahasiswa;
    }
    public function simpan_mbkmmahasiswa(Request $request)
    {
        // Ambil ID Mahasiswa dari sesi / request
        $nim = $request->nim; // Sesuaikan jika berbeda
        $semester = $request->semester; // Pastikan field semester dikirim
        // Cek apakah mahasiswa sudah mengajukan KP di semester yang sama
        $simpan_mbkmmahasiswa = DB::table('akd_mbkm_mahasiswa')->insert([
            'nim'        => $request->nim,
            'keterangan_kegiatan'        => $request->keterangan_kegiatan,
            'tahun_akademik'  => $request->tahun,
            'semester'  => $request->semester,
            'id_pembimbing'  => $request->kode_dosen2,
            'tgl_input'   => $request->date,
            'status_validasi_doswal'  => "Proses Pengajuan",
        ]);

        return $simpan_mbkmmahasiswa;
    }
    public function simpan_cutimahasiswa(Request $request)
    {
        $nim = $request->nim;
        $semester = $request->semester;

        // Insert ke tabel utama cuti dan dapatkan ID-nya
        $id_cuti = DB::table('akd_cuti_mahasiswa')->insertGetId([
            'nim'             => $nim,
            'alasan_cuti'     => $request->alasan_cuti,
            'tahun_akademik'  => $request->tahun,
            'semester'        => $semester,
            'tgl_input'       => $request->date,
            'pertanyaan1'     => $request->pertanyaan1 ?? 'Tidak diisi',
            'pertanyaan2'     => $request->pertanyaan2 ?? 'Tidak diisi',
            'pertanyaan3'     => $request->pertanyaan3 ?? 'Tidak diisi',
            'status_validasi' => "Proses Pengajuan",
        ]);

        // Insert ke tabel detail cuti menggunakan id_cuti
        DB::table('akd_detail_cuti_mahasiswa')->insert([
            'nim'             => $nim,
            'id_cuti'         => $id_cuti,
            'alasan_cuti'     => $request->alasan_cuti,
            'tahun_akademik'  => $request->tahun,
            'semester'        => $semester,
            'tgl_validasi'       => $request->date,
            'status_validasi' => "Proses Pengajuan",
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pengajuan cuti berhasil disimpan.',
            'id_cuti' => $id_cuti
        ]);
    }
    public function edit_cutimahasiswa(Request $request)
    {
        $ubahdata = DB::table('akd_cuti_mahasiswa')
            ->where('id', $request->eid)
            ->update([
                'alasan_cuti'        => $request->ealasan_cuti
            ]);
        DB::table('akd_detail_cuti_mahasiswa')
            ->where('id_cuti', $request->eid)
            ->update([
                'alasan_cuti'        => $request->ealasan_cuti
            ]);
        return response()->json([
            'status' => 'success',
            'message' => 'Pengajuan cuti berhasil diubah.',
            'id_cuti' => $ubahdata
        ]);
    }

    public function select_khs2(Request $request)
    {

        $select_khs2 = DB::select("SELECT akd_heregistrasi.id_heregistrasi,tahun, semester, IF(semester='1', CONCAT_WS(' ', tahun, 'Ganjil'), CONCAT_WS(' ', tahun, 'Genap')) AS tahun_ajaran 
                FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
                WHERE akd_heregistrasi.nim='" . $request->nim . "'");

        return $select_khs2;
    }
    public function datakuesionerdosen(Request $request)
    {
        $nim = $request->nim;
        if (!$nim) {
            return [];
        }

        $get_data = DB::select("SELECT akd_krs.id_krs, akd_heregistrasi.nim, akd_krs.id_heregistrasi, kode_matakuliah, nama_matakuliah, akd_kuesioner_dosen.nilai AS nilai_kuesioner, akd_matakuliah.sks_matakuliah AS sks, akd_penawaran_matakuliah.smt_matakuliah AS semester, nama_kelas, 
        kode_ruang, jumlah_peserta, CONCAT_WS('', sp1.gelar_depan, sp1.nama, sp1.gelar_belakang) AS dosen1, CONCAT_WS('', sp2.gelar_depan, sp2.nama, sp2.gelar_belakang) AS dosen2
        FROM akd_heregistrasi 
        LEFT JOIN akd_krs ON akd_heregistrasi.id_heregistrasi=akd_krs.id_heregistrasi
        JOIN akd_detail_krs ON akd_detail_krs.id_krs = akd_krs.id_krs
        LEFT JOIN akd_predikat_nilai_huruf ON akd_predikat_nilai_huruf.nilai_huruf_akhir = akd_detail_krs.nilai_akhir_huruf
        LEFT JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas
        LEFT JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar
        LEFT JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_penawaran_matakuliah.id_matakuliah
        LEFT JOIN simpeg_pegawai sp1 ON sp1.id = akd_penawaran_matakuliah.kode_dosen
        LEFT JOIN simpeg_pegawai sp2 ON sp2.id = akd_penawaran_matakuliah.kode_dosen2
        LEFT JOIN akd_kuesioner_dosen ON akd_kuesioner_dosen.id_penawaran_matkul = akd_penawaran_matakuliah.id_tawar
        WHERE akd_heregistrasi.nim = ?", [$nim]);
        return $get_data;
    }

    public function filter_khs2(Request $request)
    {

        $filterkhs = DB::select("SELECT * FROM 
        (
                SELECT akd_heregistrasi.id_heregistrasi,tahun, semester, IF(semester='1', CONCAT_WS(' ', tahun, 'Ganjil'), CONCAT_WS(' ', tahun, 'Genap')) AS tahun_ajaran 
                FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
                WHERE akd_heregistrasi.nim='" . Session::get('username') . "'
        ) ta WHERE tahun_ajaran LIKE '%{$request->search}%'");

        if (!empty($filterkhs[0]->id_heregistrasi)) {
            foreach ($filterkhs as $namafilterkhs) {
                $filterkhsArray[] = array(
                    "id" => $namafilterkhs->id_heregistrasi,
                    "text" => $namafilterkhs->tahun_ajaran
                );
            }
        } else {
            $filterkhsArray[] = array(
                "id" => '',
                "text" => '',
            );
        }
        return response()->json(['data' => $filterkhsArray]);
        // return $filterkhs;
    }
    // Penilaian Kuesioner Univ
    public function hasilkuesioneruniv(Request $request)
    {
        $nim = $request->nim;
        $ta = $request->tahun_akademik;
        // $thn = $request->tahunangkatan;
        // $where = $thn ? "WHERE b.tahun_angkatan = '$thn'" : "";
        $hasilkuesioneruniv = DB::select("SELECT *, hr.semester AS smt, hr.nim AS nim_mhs FROM akd_heregistrasi hr LEFT JOIN akd_kuesioner_univ a ON hr.id_heregistrasi=a.id_herregistrasi LEFT JOIN akd_mahasiswa b ON b.nim=a.nim LEFT JOIN akd_program_studi c ON c.kode_program_studi=b.kode_program_studi WHERE hr.nim='$nim' AND hr.id_heregistrasi='$ta' GROUP BY a.id_herregistrasi ORDER BY a.tgl_penilaian ASC");
        return $hasilkuesioneruniv;
    }
    public function tampiltahunakademik(Request $request)
    {
        $nim = $request->nim;
        $tampiltahunakademik = DB::select("SELECT * FROM akd_heregistrasi WHERE nim='$nim' ORDER BY tahun DESC");
        return $tampiltahunakademik;
    }
    public function listpertanyaankuesioneruniv()
    {
        $listpertanyaankuesioneruniv = DB::select("SELECT * FROM akd_pertanyaan_univ ORDER BY id_pertanyaan ASC");
        return $listpertanyaankuesioneruniv;
    }
    public function simpankuesioneruniv(Request $request)
    {
        $nim = $request->nim;
        $id_registrasi = $request->id_registrasi;
        $jawabanList = $request->jawaban;
        $tgl_penilaian = now()->toDateString(); // atau pakai $request kalau kamu kirim tanggal juga

        foreach ($jawabanList as $jawaban) {
            DB::table('akd_kuesioner_univ')->updateOrInsert(
                [
                    'id_herregistrasi' => $id_registrasi,
                    'nim' => $nim,
                    'id_pertanyaan' => $jawaban['id_pertanyaan']
                ],
                [
                    'nilai' => $jawaban['skala'],
                    'tgl_penilaian' => $tgl_penilaian,
                    'updated_at' => now(),
                ]
            );
        }

        return response()->json(['status' => 'success'], 200);
    }
    //Penilaian Kuesioner Dosen
    public function tampilpenawaranmatkul(Request $request)
    {
        $nim = $request->nim;
        $tampilpenawaranmatkul = DB::select("SELECT *, akd_penawaran_matakuliah.id_tawar AS id_penawaran_matkul FROM akd_heregistrasi 
        LEFT JOIN akd_krs ON akd_heregistrasi.id_heregistrasi=akd_krs.id_heregistrasi
        JOIN akd_detail_krs ON akd_detail_krs.id_krs = akd_krs.id_krs
        LEFT JOIN akd_predikat_nilai_huruf ON akd_predikat_nilai_huruf.nilai_huruf_akhir = akd_detail_krs.nilai_akhir_huruf
        LEFT JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas
        LEFT JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar WHERE akd_heregistrasi.nim='$nim' ORDER BY akd_heregistrasi.tahun DESC");
        return $tampilpenawaranmatkul;
    }
    public function hasilkuesionerdosen(Request $request)
    {
        $nim = $request->nim;
        $ta = $request->tahun_akademik;
        $get_data = DB::select("SELECT 
            akd_penawaran_matakuliah.id_tawar AS id_penawaran,
            akd_kuesioner_dosen.id_penawaran_matkul AS id_penawaran_matkul,
            akd_matakuliah.kode_matakuliah,
            akd_matakuliah.nama_matakuliah,
            akd_matakuliah.sks_matakuliah AS sks,
            akd_penawaran_matakuliah.smt_matakuliah AS semester,
            akd_kelas_kuliah.nama_kelas,
            akd_kelas_kuliah.kode_ruang,
            akd_kelas_kuliah.jumlah_peserta,
            CONCAT_WS(' ', sp1.gelar_depan, sp1.nama, sp1.gelar_belakang) AS dosen1,
            CONCAT_WS(' ', sp2.gelar_depan, sp2.nama, sp2.gelar_belakang) AS dosen2,
            MIN(akd_kuesioner_dosen.nilai) AS nilai_kuesioner, -- ambil satu nilai kuesioner saja jika ada
            akd_heregistrasi.id_heregistrasi,
            akd_heregistrasi.nim AS nim_mhs
        FROM akd_heregistrasi
        JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi
        JOIN akd_detail_krs ON akd_krs.id_krs = akd_detail_krs.id_krs
        LEFT JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas
        LEFT JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar
        LEFT JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah = akd_matakuliah.id_matakuliah
        LEFT JOIN simpeg_pegawai sp1 ON sp1.id = akd_penawaran_matakuliah.kode_dosen
        LEFT JOIN simpeg_pegawai sp2 ON sp2.id = akd_penawaran_matakuliah.kode_dosen2
        LEFT JOIN akd_kuesioner_dosen ON 
            akd_kuesioner_dosen.id_penawaran_matkul = akd_penawaran_matakuliah.id_tawar
            AND akd_kuesioner_dosen.nim = akd_heregistrasi.nim
        WHERE akd_heregistrasi.nim = ?
        AND akd_heregistrasi.id_heregistrasi = ?
        GROUP BY 
            akd_penawaran_matakuliah.id_tawar,
            akd_matakuliah.kode_matakuliah,
            akd_matakuliah.nama_matakuliah,
            akd_matakuliah.sks_matakuliah,
            akd_penawaran_matakuliah.smt_matakuliah,
            akd_kelas_kuliah.nama_kelas,
            akd_kelas_kuliah.kode_ruang,
            akd_kelas_kuliah.jumlah_peserta,
            dosen1, dosen2,
            akd_heregistrasi.id_heregistrasi,
            akd_heregistrasi.nim
        ORDER BY akd_penawaran_matakuliah.smt_matakuliah ASC", [$nim, $ta]);

        return $get_data;
    }
    public function listpertanyaankuesionerdosen()
    {
        $listpertanyaankuesionerdosen = DB::select("SELECT * FROM akd_pertanyaan_dosen ORDER BY id_pertanyaan ASC");
        return $listpertanyaankuesionerdosen;
    }
    public function simpankuesionerdosen(Request $request)
    {
        $nim = $request->nim;
        $id_tawar = $request->id_tawar;
        $jawabanList = $request->jawaban;
        $tgl_penilaian = now()->toDateString(); // atau pakai $request kalau kamu kirim tanggal juga

        foreach ($jawabanList as $jawaban) {
            DB::table('akd_kuesioner_dosen')->updateOrInsert(
                [
                    'id_penawaran_matkul' => $id_tawar,
                    'nim' => $nim,
                    'id_pertanyaan' => $jawaban['id_pertanyaan']
                ],
                [
                    'nilai' => $jawaban['skala'],
                    'tgl_penilaian' => $tgl_penilaian,
                    'updated_at' => now(),
                ]
            );
        }

        return response()->json(['status' => 'success'], 200);
    }
    // VA BNI
    public function buatvapertagihanmahasiswa(Request $request)
    {
        $id = $request->id;
        if (is_string($id)) {
            $id = explode(',', $id);
        }

        $client_id = '34657';
        $secret_key = 'f3da86173994806b69fc2406c1df26d8';
        $url = 'https://api.bni-ecollection.com/';
        $kettype = "createBilling";

        $idList = implode("','", $id);
        $cektag = DB::select("SELECT a.*,c.nama_mahasiswa,d.email,d.telp FROM keu_tagihan a JOIN akd_mahasiswa c ON a.nim=c.nim JOIN adm_camaba d ON c.no_pendaftaran=d.no_pendaftaran WHERE a.id_tagihan IN('$idList')");

        // Gabungkan nominal semua tagihan
        $totalTagihan = 0;
        $nim = '';
        $nama_mahasiswa = '';
        $nama_biaya = [];
        foreach ($cektag as $row) {
            $taghn = DB::select("SELECT a.id_tagihan,a.biaya,(SELECT IF(SUM(bayar) IS NULL,0,SUM(bayar)) AS bayar FROM keu_bayar kb WHERE a.id_tagihan=kb.id_tagihan) AS jumbayar FROM keu_tagihan a WHERE a.id_tagihan='{$row->id_tagihan}' AND a.status='0'");
            foreach ($taghn as $tgg) {
                $tagbayar = intval($tgg->biaya) - intval($tgg->jumbayar);
                $totalTagihan += $tagbayar;
            }
            $nim = $row->nim;
            $nama_mahasiswa = $row->nama_mahasiswa;
            $nama_biaya[] = $row->nama_biaya;
        }
        $totalTagihan += 2000; // Tambah biaya admin

        // Buat VA dan kode biling unik
        $random8 = str_pad(random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
        $vabni = "98834657" . $random8;
        $idtrxnya = $nim . "UP" . date("YmdHis");

        // Update semua tagihan dengan VA dan kode biling yang sama
        DB::table('keu_tagihan')->whereIn('id_tagihan', $id)->update([
            'kode_biling' => $idtrxnya,
            'no_va' => $vabni
        ]);

        // Data untuk API BNI
        $data_asli = [
            "client_id" => $client_id,
            "trx_amount" => $totalTagihan,
            "billing_type" => "c",
            "customer_name" => addslashes($nama_mahasiswa),
            "customer_email" => "",
            "customer_phone" => "",
            "virtual_account" => $vabni,
            "trx_id" => $idtrxnya,
            "datetime_expired" => date("Y-m-d H:i:s", strtotime("+3 days")),
            "type" => $kettype
        ];

        $hashed_string = BniEnc::encrypt(
            $data_asli,
            $client_id,
            $secret_key
        );

        $data = [
            'client_id' => $client_id,
            'data' => $hashed_string,
        ];
        $response = $this->get_content($url, json_encode($data));
        $response_json = json_decode($response, true);

        if ($response_json['status'] !== '000') {
            $dtinsert = array(
                "kode_biling" => $idtrxnya,
                "nim" => $nim,
                "nama_biaya" => implode('-', $nama_biaya),
                "biaya" => $totalTagihan,
                "keterangan" => $response,
            );
            DB::table('keu_bni_log')->insert($dtinsert);

            return response()->json(['status' => 'Gagal']);
        } else {

            // Log
            $dtinsert = [
                "kode_biling" => $idtrxnya,
                "nim" => $nim,
                "nama_biaya" => implode('-', $nama_biaya),
                "biaya" => $totalTagihan,
                "keterangan" => "Berhasil Buat",
            ];
            DB::table('keu_bni_log')->insert($dtinsert);
            DB::table('keu_tagihan_bni')->insert($dtinsert);

            return response()->json([
                'nim' => $nim,
                'amount' => $totalTagihan,
                'status' => 'Berhasil',
                'id_tagihan' => $id,
                'no_va' => $vabni,
                'kode_biling' => $idtrxnya
            ]);
        }
    }
    public function presensi_permakul(Request $request)
    {
        $presensi_permakul = DB::select("SELECT c.nim, nama_mahasiswa, g.kode_matakuliah, g.nama_matakuliah, g.sks_matakuliah, g.smt_matakuliah,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '1' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '1' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '1' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '1' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS i,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '2' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '2' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '2' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '2' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS ii,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '3' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '3' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '3' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '3' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS iii,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '4' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '4' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '4' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '4' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS iv,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '5' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '5' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '5' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '5' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS v,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '6' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '6' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '6' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '6' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS vi,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '7' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '7' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '7' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '7' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS vii,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '8' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '8' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '8' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '8' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS viii,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '9' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '9' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '9' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '9' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS ix,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '10' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '10' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '10' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '10' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS 'x',
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '11' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '11' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '11' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '11' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS xi,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '12' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '12' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '12' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '12' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS xii,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '13' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '13' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '13' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '13' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS xiii,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '14' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '14' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '14' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '14' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS xiv,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '15' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '15' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '15' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '15' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS xv,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '16' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Hadir'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '16' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Sakit'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '16' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Ijin'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '16' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'Alpha'
            ELSE ' '
        END AS xvi
        FROM akd_detail_krs a
        JOIN akd_krs b ON a.id_krs=b.id_krs
        JOIN akd_heregistrasi c ON b.id_heregistrasi = c.id_heregistrasi
        JOIN akd_kelas_kuliah d ON a.id_kelas = d.id_kelas
        JOIN akd_mahasiswa e ON c.nim = e.nim
        JOIN akd_penawaran_matakuliah f ON d.id_tawar = f.id_tawar
        JOIN akd_matakuliah g ON g.id_matakuliah = f.id_matakuliah
        WHERE a.id_kelas='$request->id_kelas' AND e.nim='$request->nim'");
        return $presensi_permakul;
    }
}
