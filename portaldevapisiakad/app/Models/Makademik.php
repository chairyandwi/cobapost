<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB; //untuk raw DB
use Illuminate\Support\Facades\Session; //untuk raw DB
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;


class Makademik extends Model
{
    public function daftarmhs_pa(Request $request)
    {
        $daftarmhs_pa = DB::select("SELECT akd_mahasiswa.nim, nama_mahasiswa, tahun_angkatan, nama_program_studi, telp AS no_hp, IF(sks_ambil > 0, 'KRS','Tidak KRS') AS status_krs,tbl1.nim AS cekher,akd_mahasiswa.lulus
        FROM akd_mahasiswa
            JOIN adm_camaba ON adm_camaba.no_pendaftaran = akd_mahasiswa.no_pendaftaran
            LEFT JOIN (SELECT akd_heregistrasi.nim,akd_krs.sks_ambil FROM akd_heregistrasi
            LEFT JOIN akd_krs ON akd_krs.id_heregistrasi = akd_heregistrasi.id_heregistrasi WHERE akd_heregistrasi.tahun = '" . $request->tahun . "' AND akd_heregistrasi.semester='" . $request->semester . "') AS tbl1 ON akd_mahasiswa.nim=tbl1.nim
            LEFT JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi = akd_program_studi.kode_program_studi
            WHERE id_dosen_wali = '" . $request->kode_dosen . "'");
        // $daftarmhs_pa = DB::select("SELECT akd_mahasiswa.nim, nama_mahasiswa, tahun_angkatan, nama_program_studi, telp AS no_hp, IF(sks_ambil > 0, 'KRS','Tidak KRS') AS status_krs
        // FROM akd_mahasiswa
        //     JOIN adm_camaba ON adm_camaba.no_pendaftaran = akd_mahasiswa.no_pendaftaran
        //     LEFT JOIN akd_heregistrasi ON akd_heregistrasi.nim = akd_mahasiswa.nim
        //     LEFT JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi = akd_program_studi.kode_program_studi
        //     LEFT JOIN akd_krs ON akd_krs.id_heregistrasi = akd_heregistrasi.id_heregistrasi
        //     WHERE id_dosen_wali = '" . $request->kode_dosen . "' AND akd_heregistrasi.tahun = '" . $request->tahun . "' AND akd_heregistrasi.semester='" . $request->semester . "'");
        return $daftarmhs_pa;
    }
    public function cek_transkrip_krs(Request $request)
    {
        $cek_transkrip_krs = DB::select("SELECT nim,mk.smt_matakuliah,mk.kode_matakuliah,mk.id_matakuliah,mk.nama_matakuliah,mk.sks_matakuliah,akd_mahasiswa.tahun_kurikulum,
        (
        SELECT MIN(akd_transkrip.nilai) AS nilai
                FROM akd_transkrip
                WHERE akd_transkrip.nim ='" . $request->nim . "' AND akd_transkrip.id_matakuliah = mk.id_matakuliah
        ) AS nilai,
        (
        SELECT mutu
                FROM akd_transkrip
                JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_transkrip.id_matakuliah
                JOIN akd_predikat_nilai_huruf ON akd_transkrip.nilai = akd_predikat_nilai_huruf.nilai_huruf_akhir
                WHERE akd_transkrip.nim ='" . $request->nim . "' AND akd_transkrip.id_matakuliah = mk.id_matakuliah
        ) AS mutu_nilai,
        (
        SELECT (akd_matakuliah.sks_matakuliah*mutu) AS kum_sksmutu
                FROM akd_transkrip
                JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_transkrip.id_matakuliah
                JOIN akd_predikat_nilai_huruf ON akd_transkrip.nilai = akd_predikat_nilai_huruf.nilai_huruf_akhir
                WHERE akd_transkrip.nim ='" . $request->nim . "' AND akd_transkrip.id_matakuliah = mk.id_matakuliah
        ) AS kum_sksmutu
        FROM akd_mahasiswa
        JOIN akd_matakuliah mk ON akd_mahasiswa.tahun_kurikulum=mk.tahun_kurikulum
        AND akd_mahasiswa.kode_program_studi = mk.kode_program_studi WHERE nim ='" . $request->nim . "'");

        return $cek_transkrip_krs;
    }

    public function presensi_permakul(Request $request)
    {
        $presensi_permakul = DB::select("SELECT c.nim, nama_mahasiswa,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '1' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '1' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '1' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '1' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS i,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '2' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '2' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '2' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '2' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS ii,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '3' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '3' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '3' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '3' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS iii,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '4' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '4' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '4' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '4' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS iv,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '5' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '5' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '5' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '5' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS v,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '6' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '6' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '6' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '6' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS vi,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '7' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '7' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '7' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '7' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS vii,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '8' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '8' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '8' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '8' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS viii,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '9' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '9' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '9' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '9' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS ix,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '10' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '10' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '10' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '10' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS 'x',
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '11' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '11' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '11' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '11' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS xi,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '12' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '12' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '12' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '12' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS xii,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '13' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '13' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '13' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '13' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS xiii,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '14' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '14' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '14' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '14' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS xiv,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '15' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '15' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '15' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '15' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS xv,
        CASE
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '16' AND hadir LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'H'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '16' AND sakit LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'S'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '16' AND ijin LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'I'
            WHEN (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '16' AND alpha LIKE CONCAT('%',c.nim,'%')) > 0 THEN 'A'
            ELSE 'A'
        END AS xvi,
        (SELECT CASE
            WHEN COUNT(*)=0 THEN 0
            ELSE ROUND(SUM(CASE WHEN hadir LIKE CONCAT('%',c.nim,'%') THEN 1 ELSE 0 END) / COUNT(*) * 100, 2)
        END
        FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas) AS persen
        FROM akd_detail_krs a
        JOIN akd_krs b ON a.id_krs=b.id_krs
        JOIN akd_heregistrasi c ON b.id_heregistrasi = c.id_heregistrasi
        JOIN akd_kelas_kuliah d ON a.id_kelas = d.id_kelas
        JOIN akd_mahasiswa e ON c.nim = e.nim
        WHERE a.id_kelas='$request->id_kelas'");
        return $presensi_permakul;
    }
    public function auto_pertemuan(Request $request)
    {
        $kd = "";
        $query = DB::table('akd_berita_acara')
            ->select(DB::raw('MAX(pertemuan_ke) as id'))
            ->where('id_kelas', '=', $request->id_kelas);
        if ($query->count() > 0) {
            foreach ($query->get() as $key) {
                $kd = ((int)$key->id) + 1;
            }
        } else {
            $kd = "1";
        }
        $urut = $kd;
        // echo json_encode($notasales);
        return response()->json(['urut' => $urut]);
    }

    public function auto_pertemuan_presensi(Request $request)
    {
        $kd = "";
        $query = DB::table('akd_presensi_mhs')
            ->select(DB::raw('MAX(pertemuan) as id'))
            ->where('id_kelas', '=', $request->id_kelas);
        if ($query->count() > 0) {
            foreach ($query->get() as $key) {
                $kd = ((int)$key->id) + 1;
            }
        } else {
            $kd = "1";
        }
        $urut = $kd;
        // echo json_encode($notasales);
        return response()->json(['urut' => $urut]);
    }
    public function simpan_ba(Request $request)
    {
        // Log & sesi
        \Log::info('Session Nama:', [
            'nama' => session('nama'),
            'request_nama' => $request->session_nama
        ]);

        $sessionNama = $request->session_nama ?? session('nama');

        // Validasi input minimal
        if (empty($request->id_kelas) || empty($request->tgl) || empty($request->pertemuan)) {
            return response()->json(['error' => 'id_kelas, tgl dan pertemuan harus diisi.']);
        }

        // Ambil info kelas awal untuk mendapatkan id_matakuliah acuan + nama_kelas
        $kelasAwal = DB::table('akd_kelas_kuliah as kk')
            ->join('akd_penawaran_matakuliah as pm', 'kk.id_tawar', '=', 'pm.id_tawar')
            ->select('kk.id_kelas', 'kk.nama_kelas', 'pm.id_matakuliah', 'pm.tahun', 'pm.semester')
            ->where('kk.id_kelas', $request->id_kelas)
            ->first();

        if (!$kelasAwal) {
            return response()->json(['error' => 'Data kelas tidak ditemukan']);
        }

        // Ambil semua relasi konversi yang terkait (bisa lebih dari 1 record)
        $konversi = DB::table('akd_konversi_matakuliah')
            ->where('id_matakuliah_lama', $kelasAwal->id_matakuliah)
            ->orWhere('id_matakuliah_baru', $kelasAwal->id_matakuliah)
            ->get();

        // Kumpulkan semua id_matakuliah unik (lama & baru) termasuk yang awal
        $idMatakuliahList = [$kelasAwal->id_matakuliah];
        foreach ($konversi as $row) {
            if (!empty($row->id_matakuliah_lama)) {
                $idMatakuliahList[] = $row->id_matakuliah_lama;
            }
            if (!empty($row->id_matakuliah_baru)) {
                $idMatakuliahList[] = $row->id_matakuliah_baru;
            }
        }
        $idMatakuliahList = array_values(array_unique($idMatakuliahList));

        // Cari semua id_kelas yang menawarkan salah satu id_matakuliah di atas
        // Tambahkan filter nama_kelas agar sama dengan nama_kelas kelas awal
        $kelasTarget = DB::table('akd_kelas_kuliah as kk')
            ->join('akd_penawaran_matakuliah as pm', 'kk.id_tawar', '=', 'pm.id_tawar')
            ->whereIn('pm.id_matakuliah', $idMatakuliahList)
            ->where('kk.nama_kelas', $kelasAwal->nama_kelas) // filter nama_kelas sesuai permintaan
            ->where('pm.tahun', $kelasAwal->tahun) // filter tahun sesuai permintaan
            ->where('pm.semester', $kelasAwal->semester) // filter semester sesuai permintaan
            ->pluck('kk.id_kelas')
            ->unique()
            ->toArray();

        // Jika tidak ada kelas target, hentikan
        if (empty($kelasTarget)) {
            return response()->json(['error' => 'Tidak ditemukan kelas terkait dari hasil konversi.']);
        }

        // Cegah duplikasi: ambil id_kelas yang sudah punya BA pada tgl & pertemuan yang sama
        $existingKelas = DB::table('akd_berita_acara')
            ->whereIn('id_kelas', $kelasTarget)
            ->where('tgl', $request->tgl)
            ->where('pertemuan_ke', $request->pertemuan)
            ->pluck('id_kelas')
            ->toArray();

        // Sisakan hanya kelas yang belum tercatat
        $kelasUntukInsert = array_values(array_diff($kelasTarget, $existingKelas));

        if (empty($kelasUntukInsert)) {
            return response()->json([
                'success' => 'Semua data BA untuk kombinasi tgl dan pertemuan tersebut sudah tersimpan.',
                'inserted' => 0,
                'skipped' => count($existingKelas)
            ]);
        }

        // Build data insert per id_kelas target
        $now = now();
        $dataInsert = [];
        foreach ($kelasUntukInsert as $idKelas) {
            $dataInsert[] = [
                'id_kelas'     => $idKelas,
                'tgl'          => $request->tgl,
                'id_rps_matkul' => $request->id_rps,
                'pertemuan_ke' => $request->pertemuan,
                'materi_makul' => $request->materi_makul ?? null,
                'jam_mulai'    => $request->jam_mulai ?? null,
                'jam_selesai'  => $request->jam_selesai ?? null,
                'name_created' => $sessionNama,
                'created_at'   => $now,
                'updated_at'   => $now
            ];
        }

        // Insert dalam transaksi
        DB::beginTransaction();
        try {
            DB::table('akd_berita_acara')->insert($dataInsert);
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('simpan_ba error: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal menyimpan BA.']);
        }

        return response()->json([
            'success'  => "Data BA berhasil ditambahkan untuk " . count($kelasUntukInsert) . " kelas.",
            'inserted' => count($kelasUntukInsert),
            'skipped'  => count($existingKelas)
        ]);
    }

    public function hapus_ba(Request $request)
    {
        $hapus_ba = DB::table('akd_berita_acara')->where('id', $request->id)->delete();
        return $hapus_ba;
    }
    public function hapus_peserta(Request $request)
    {
        $hapus_peserta = DB::table('akd_detail_krs')->where('id_detail_krs', $request->id_detail_krs)->delete();
        return $hapus_peserta;
    }


    public function list_ba(Request $request)
    {
        $list_ba = DB::select("SELECT a.*,rps.*,a.id_rps_matkul AS kode_rps, b.hadir, e.id_matakuliah, DATE_FORMAT(a.tgl,'%d-%m-%Y') AS tgl_indo FROM akd_berita_acara a LEFT JOIN akd_rps_matakuliah rps ON rps.id_rps=a.id_rps_matkul LEFT JOIN akd_presensi_mhs b ON a.id_kelas=b.id_kelas AND a.pertemuan_ke=b.pertemuan JOIN akd_kelas_kuliah d ON d.id_kelas=a.id_kelas JOIN akd_penawaran_matakuliah e ON e.id_tawar=d.id_tawar WHERE a.id_kelas = '$request->id_kelas' ORDER BY a.pertemuan_ke ASC");
        return $list_ba;
    }

    public function ubah_ba(Request $request)
    {
        // Log & sesi
        \Log::info('Session Nama:', [
            'nama' => session('nama'),
            'request_nama' => $request->session_nama
        ]);

        $sessionNama = $request->session_nama ?? session('nama');

        // Ambil record asli untuk tahu id_kelas, tgl & pertemuan_ke
        $record = DB::table('akd_berita_acara')
            ->where('id', $request->eid)
            ->first();

        if (!$record) {
            return response()->json(['error' => 'Data BA tidak ditemukan']);
        }

        // Ambil info kelas awal untuk dapat id_matakuliah + nama_kelas
        $kelasAwal = DB::table('akd_kelas_kuliah as kk')
            ->join('akd_penawaran_matakuliah as pm', 'kk.id_tawar', '=', 'pm.id_tawar')
            ->select('kk.id_kelas', 'kk.nama_kelas', 'pm.id_matakuliah', 'pm.tahun', 'pm.semester')
            ->where('kk.id_kelas', $record->id_kelas)
            ->first();

        if (!$kelasAwal) {
            return response()->json(['error' => 'Data kelas awal tidak ditemukan']);
        }

        // Ambil relasi konversi matakuliah
        $konversi = DB::table('akd_konversi_matakuliah')
            ->where('id_matakuliah_lama', $kelasAwal->id_matakuliah)
            ->orWhere('id_matakuliah_baru', $kelasAwal->id_matakuliah)
            ->get();

        // Susun list id_matakuliah unik
        $idMatakuliahList = [$kelasAwal->id_matakuliah];
        foreach ($konversi as $row) {
            if (!empty($row->id_matakuliah_lama)) {
                $idMatakuliahList[] = $row->id_matakuliah_lama;
            }
            if (!empty($row->id_matakuliah_baru)) {
                $idMatakuliahList[] = $row->id_matakuliah_baru;
            }
        }
        $idMatakuliahList = array_values(array_unique($idMatakuliahList));

        // Tentukan kelas target: sama-sama hasil konversi dan nama_kelas sama
        $kelasTarget = DB::table('akd_kelas_kuliah as kk')
            ->join('akd_penawaran_matakuliah as pm', 'kk.id_tawar', '=', 'pm.id_tawar')
            ->whereIn('pm.id_matakuliah', $idMatakuliahList)
            ->where('kk.nama_kelas', $kelasAwal->nama_kelas)
            ->where('pm.tahun', $kelasAwal->tahun) // filter tahun sesuai permintaan
            ->where('pm.semester', $kelasAwal->semester) // filter semester sesuai permintaan
            ->pluck('kk.id_kelas')
            ->unique()
            ->toArray();

        if (empty($kelasTarget)) {
            return response()->json(['error' => 'Tidak ditemukan kelas terkait dari hasil konversi.']);
        }

        // Kelompok BA yang akan diubah: semua id_kelas target dengan tgl & pertemuan_ke yang sama seperti record awal
        $idsKelompok = DB::table('akd_berita_acara')
            ->whereIn('id_kelas', $kelasTarget)
            ->where('tgl', $record->tgl)
            ->where('pertemuan_ke', $record->pertemuan_ke)
            ->pluck('id')
            ->toArray();

        if (empty($idsKelompok)) {
            return response()->json(['error' => 'Tidak ada kelompok BA yang sesuai untuk diperbarui.']);
        }

        // Validasi konflik: jangan sampai perubahan etgl + epertemuan menabrak BA lain di kelas target
        $etgl         = $request->etgl;
        $epertemuan   = $request->epertemuan;

        $jumlahKonflik = DB::table('akd_berita_acara')
            ->whereIn('id_kelas', $kelasTarget)
            ->where('tgl', $etgl)
            ->where('pertemuan_ke', $epertemuan)
            ->whereNotIn('id', $idsKelompok) // kecualikan kelompok yang sedang diedit
            ->count();

        if ($jumlahKonflik > 0) {
            return response()->json([
                'error' => 'Perubahan dibatalkan karena akan duplikasi BA pada kombinasi tanggal dan pertemuan yang sama.'
            ]);
        }

        // Lakukan update serentak dalam transaksi
        DB::beginTransaction();
        try {
            $ubah_ba = DB::table('akd_berita_acara')
                ->whereIn('id', $idsKelompok)
                ->update([
                    'tgl'           => $etgl,
                    'pertemuan_ke'  => $epertemuan,
                    'id_rps_matkul'  => $request->eid_rps,
                    'materi_makul'  => $request->emateri_makul,
                    'peserta_hadir' => $request->epeserta_hadir,
                    'jam_mulai'     => $request->ejam_mulai,
                    'jam_selesai'   => $request->ejam_selesai,
                    'name_updated'  => $sessionNama,
                    'updated_at'    => now()
                ]);

            DB::commit();

            return response()->json([
                'success' => "Data BA berhasil diperbarui pada $ubah_ba record!"
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('update_ba error: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal memperbarui BA.']);
        }
    }


    public function select_nim_tidak_hadir(Request $request)
    {
        $daftar_mahasiswa = DB::select("SELECT c.nim, nama_mahasiswa
        FROM akd_detail_krs a
        JOIN akd_krs b ON a.id_krs=b.id_krs
        JOIN akd_heregistrasi c ON b.id_heregistrasi = c.id_heregistrasi
        JOIN akd_kelas_kuliah d ON a.id_kelas = d.id_kelas
        JOIN akd_mahasiswa e ON c.nim = e.nim
        WHERE a.id_kelas='" . $request->id_kelas . "' AND nama_mahasiswa like '%{$request->search}%'");


        if (!empty($daftar_mahasiswa[0]->nim)) {
            foreach ($daftar_mahasiswa as $namadaftar_mahasiswa) {
                $daftar_mahasiswaArray[] = array(
                    "id" => $namadaftar_mahasiswa->nim,
                    "text" => $namadaftar_mahasiswa->nim . ' ' . $namadaftar_mahasiswa->nama_mahasiswa
                );
            }
        } else {
            $daftar_mahasiswaArray[] = array(
                "id" => '',
                "text" => '',
            );
        }
        return response()->json(['data' => $daftar_mahasiswaArray]);
    }


    public function simpan_ba_ujian(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        // $tgl = (isset($request->tgl)) ? Carbon::createFromFormat('d-m-Y', $request->tgl)->format('Y-m-d') : '';

        $nimhadir = str_replace('#', ',', $request->nim_tidak_hadir);

        $hitunghadir = ($nimhadir != '') ? collect(DB::select("SELECT c.nim FROM akd_detail_krs a
        JOIN akd_krs b ON a.id_krs=b.id_krs
        JOIN akd_heregistrasi c ON b.id_heregistrasi = c.id_heregistrasi
        JOIN akd_kelas_kuliah d ON a.id_kelas = d.id_kelas
        JOIN akd_mahasiswa e ON c.nim = e.nim
        WHERE a.id_kelas='" . $request->id_kelas . "' AND c.nim NOT IN(" . $nimhadir . ")"))->count() : collect(DB::select("SELECT c.nim FROM akd_detail_krs a
        JOIN akd_krs b ON a.id_krs=b.id_krs
        JOIN akd_heregistrasi c ON b.id_heregistrasi = c.id_heregistrasi
        JOIN akd_kelas_kuliah d ON a.id_kelas = d.id_kelas
        JOIN akd_mahasiswa e ON c.nim = e.nim
        WHERE a.id_kelas='" . $request->id_kelas . "'"))->count();

        // $id_ba = $request->berita_acara;

        // $jml = count($nimarray);
        // $nimalpha = '';
        // for ($i = 0; $i < $jml; $i++) {
        //     $nimalpha = $nimalpha . '#' . $nimarray[$i];
        // }

        $list_ba = collect(DB::select("SELECT * FROM akd_berita_acara_ujian WHERE id_kelas = '$request->id_kelas' AND jenis_ujian = '$request->jenis_ujian'"))->count();
        if ($list_ba > 0) {
            return response()->json(['error' => 'Berita Acara Ujian (' . $request->jenis_ujian . ') telah diisi, anda sudah bisa input nilai mahasiswa !']);
        } else {
            DB::table('akd_berita_acara_ujian')->insert([
                'id_kelas'  =>  $request->id_kelas,
                'tgl_ujian'  =>  $request->tgl_ujian,
                'jenis_ujian'  =>  $request->jenis_ujian,
                'jam_mulai'  =>  $request->jam_mulai,
                'jam_selesai'  =>  $request->jam_selesai,
                'jml_mhs'  =>  $request->jml_mhs,
                'jml_hadir'  =>  $hitunghadir,
                'nim_tidak_hadir'  =>  $request->nim_tidak_hadir,
                'name_updated'  =>  $sessionNama
            ]);
            return response()->json(['success' => 'BA Ujian berhasil ditambahkan !']);
        }
    }

    public function ubah_ba_ujian(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');

        $nimhadir = str_replace('#', ',', $request->nim_tidak_hadir);
        $hitunghadir = collect(DB::select("SELECT c.nim FROM akd_detail_krs a
           JOIN akd_krs b ON a.id_krs=b.id_krs
           JOIN akd_heregistrasi c ON b.id_heregistrasi = c.id_heregistrasi
           JOIN akd_kelas_kuliah d ON a.id_kelas = d.id_kelas
           JOIN akd_mahasiswa e ON c.nim = e.nim
           WHERE a.id_kelas='" . $request->id_kelas . "' AND c.nim NOT IN(" . $nimhadir . ")"))->count();

        $ubah_ba_ujian = DB::table('akd_berita_acara_ujian')
            ->where('id_ba_ujian', $request->eid)
            ->update([
                'tgl_ujian'  =>  $request->tgl_ujian,
                'jenis_ujian'  =>  $request->jenis_ujian,
                'jam_mulai'  =>  $request->jam_mulai,
                'jam_selesai'  =>  $request->jam_selesai,
                'jml_mhs'  =>  $request->jml_mhs,
                'jml_hadir'  =>  $hitunghadir,
                'nim_tidak_hadir'  =>  $request->nim_tidak_hadir,
                'name_updated'  =>  $sessionNama
            ]);
        return $ubah_ba_ujian;
    }

    public function hapus_ba_ujian(Request $request)
    {
        $hapus_ba_ujian = DB::table('akd_berita_acara_ujian')->where('id_ba_ujian', $request->id)->delete();
        return $hapus_ba_ujian;
    }

    public function list_ba_ujian(Request $request)
    {
        $list_ba = DB::select("SELECT *, DATE_FORMAT(akd_berita_acara_ujian.tgl_ujian,'%d-%m-%Y') AS tgl_indo FROM akd_berita_acara_ujian WHERE id_kelas = '$request->id_kelas'");
        return $list_ba;
    }

    public function list_mhs_help_ba_ujian(Request $request)
    {
        $list_mhs_help_ba_ujian = DB::select("SELECT c.nim, nama_mahasiswa
        FROM akd_detail_krs a
        JOIN akd_krs b ON a.id_krs=b.id_krs
        JOIN akd_heregistrasi c ON b.id_heregistrasi = c.id_heregistrasi
        JOIN akd_kelas_kuliah d ON a.id_kelas = d.id_kelas
        JOIN akd_mahasiswa e ON c.nim = e.nim
        WHERE a.id_kelas='" . $request->id_kelas . "'");
        return $list_mhs_help_ba_ujian;
    }

    public function data_lihat_absen_ujian(Request $request)
    {

        $data_lihat_absen_ujian = ($request->nim != '' || $request->nim != null || $request->nim != 0) ? DB::select("SELECT nim, nama_mahasiswa FROM akd_mahasiswa WHERE nim IN (" . $request->nim . ")") : DB::select("SELECT nim, nama_mahasiswa FROM akd_mahasiswa WHERE nim = '" . $request->nim . "'");

        // $data_lihat_mhs_presensi = DB::select("SELECT nim, nama_mahasiswa FROM akd_mahasiswa WHERE nim IN (" . $request->nim . ")");
        return $data_lihat_absen_ujian;
    }


    public function modal_sks_ambil(Request $request)
    {
        $modal_sks_ambil = DB::select("SELECT * FROM akd_detail_krs
        JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas=akd_kelas_kuliah.id_kelas
        JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar=akd_penawaran_matakuliah.id_tawar
        JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah
        WHERE akd_detail_krs.id_krs= '$request->id_krs'");
        return $modal_sks_ambil;
    }


    public function cetakkrs(Request $request)
    {
        $nim = $request->nim;
        $tahun = $request->tahun;
        $semester = $request->semester;
        $cetakkrs = DB::select("SELECT akd_matakuliah.kode_matakuliah,akd_matakuliah.nama_matakuliah,akd_heregistrasi.nim, akd_penawaran_matakuliah.sks_matakuliah, nama_kelas,
        CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS nama_dosen FROM akd_heregistrasi
        JOIN akd_krs ON akd_heregistrasi.id_heregistrasi=akd_krs.id_heregistrasi
        JOIN akd_detail_krs ON akd_krs.id_krs=akd_detail_krs.id_krs
        JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas=akd_kelas_kuliah.id_kelas
        JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar=akd_penawaran_matakuliah.id_tawar
        JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah
        JOIN simpeg_pegawai ON simpeg_pegawai.id=akd_penawaran_matakuliah.kode_dosen
        WHERE akd_heregistrasi.nim='" . $nim . "' AND akd_heregistrasi.tahun='" . $tahun . "' AND akd_heregistrasi.semester='" . $semester . "'");
        return $cetakkrs;
    }


    public function cetakkhs(Request $request)
    {

        // -- WHERE akd_heregistrasi.nim ='" . $request->nim . "'
        // -- AND akd_heregistrasi.tahun = '" . $request->tahun . "'
        // -- AND akd_heregistrasi.semester='" . $request->semester . "'");
        //akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi=akd_krs.id_heregistrasi
        $check_herregistrasi = collect(DB::select("SELECT akd_heregistrasi.id_heregistrasi
        FROM akd_heregistrasi JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi
        WHERE akd_heregistrasi.nim ='" . $request->nim . "'
        AND akd_heregistrasi.tahun = '" . $request->tahun . "'
        AND akd_heregistrasi.semester='" . $request->semester . "'"))->first();

        $id_her = isset($request->id_her) ? $request->id_her : $check_herregistrasi->id_heregistrasi;

        $data_khs = DB::select("SELECT akd_krs.id_krs, kode_matakuliah, nama_matakuliah, akd_penawaran_matakuliah.sks_matakuliah AS sks, akd_penawaran_matakuliah.smt_matakuliah AS semester, nama_kelas,
        kode_ruang, jumlah_peserta, nilai_uts, nilai_huruf_akhir, nilai_akhir_angka, mutu,
        (akd_predikat_nilai_huruf.mutu * akd_matakuliah.sks_matakuliah) AS total_nilai, akd_penawaran_matakuliah.kode_dosen, CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS nama_dosen
        FROM akd_krs
        LEFT JOIN akd_detail_krs ON akd_detail_krs.id_krs=akd_krs.id_krs
        LEFT JOIN akd_predikat_nilai_huruf ON akd_predikat_nilai_huruf.nilai_huruf_akhir = akd_detail_krs.nilai_akhir_huruf
        LEFT JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas=akd_kelas_kuliah.id_kelas
        LEFT JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar=akd_penawaran_matakuliah.id_tawar
        LEFT JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah=akd_penawaran_matakuliah.id_matakuliah
        LEFT JOIN simpeg_pegawai ON simpeg_pegawai.id = akd_penawaran_matakuliah.kode_dosen
        WHERE akd_krs.id_heregistrasi = '" . $id_her . "'");


        return $data_khs;
    }


    public function getmhs_cetak(Request $request)
    {
        $getmhs_cetak = collect(DB::select("SELECT a.nim,a.nama_mahasiswa,b.nama_program_studi, b.kode_program_studi, b.nama_program_studi, nama_fakultas, tahun_angkatan, CONCAT_WS(' ', gelar_depan, ds.nama, gelar_belakang) AS dosen_wali,(SELECT CONCAT(gelar_depan,' ',nama,' ',gelar_belakang) FROM simpeg_pegawai WHERE id=b.pimpinan_prodi) AS namaprodi,a.foto, b.kode_jenjang_pendidikan
        FROM akd_mahasiswa a
        JOIN akd_program_studi b ON a.kode_program_studi=b.kode_program_studi
        JOIN akd_fakultas c ON c.kode_fakultas=b.kode_fakultas
        LEFT JOIN simpeg_pegawai ds ON ds.id=a.id_dosen_wali
        WHERE a.nim = '" . $request->nim . "'
        ORDER BY a.id_mhs DESC"))->first();
        return $getmhs_cetak;
    }

    public function getkelasdanbaujian_cetak(Request $request)
    {
        $getkelasdanbaujian_cetak = collect(DB::select("SELECT akd_berita_acara_ujian.id_kelas, jenis_ujian,jml_hadir, jml_mhs, nim_tidak_hadir, kode_matakuliah, nama_matakuliah, akd_penawaran_matakuliah.sks_matakuliah, nama_kelas,CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS dosen,
        IF(akd_penawaran_matakuliah.semester = '1', CONCAT_WS('','Ganjil TA ', CONCAT_WS('/',tahun, tahun+1) ),CONCAT_WS('','Genap TA ', CONCAT_WS('/',tahun, tahun+1))) AS tahun_akademik,
         CASE DAYOFWEEK(akd_berita_acara_ujian.tgl_ujian)
            WHEN 1 THEN 'Minggu'
            WHEN 2 THEN 'Senin'
            WHEN 3 THEN 'Selasa'
            WHEN 4 THEN 'Rabu'
            WHEN 5 THEN 'Kamis'
            WHEN 6 THEN 'Jumat'
            WHEN 7 THEN 'Sabtu'
        END AS hari,
        (SELECT CONCAT(
            DAY(akd_berita_acara_ujian.tgl_ujian),' ',
            CASE MONTH(akd_berita_acara_ujian.tgl_ujian)
                WHEN 1 THEN 'Januari'
                WHEN 2 THEN 'Februari'
                WHEN 3 THEN 'Maret'
                WHEN 4 THEN 'April'
                WHEN 5 THEN 'Mei'
                WHEN 6 THEN 'Juni'
                WHEN 7 THEN 'Juli'
                WHEN 8 THEN 'Agustus'
                WHEN 9 THEN 'September'
                WHEN 10 THEN 'Oktober'
                WHEN 11 THEN 'November'
                WHEN 12 THEN 'Desember'
            END,' ',
            YEAR(akd_berita_acara_ujian.tgl_ujian)
            )) AS tglindo,
        nama_program_studi, nama_fakultas,
        TIME_FORMAT(akd_berita_acara_ujian.jam_mulai, '%H:%i') AS jam_mulai,
        TIME_FORMAT(akd_berita_acara_ujian.jam_selesai, '%H:%i') AS jam_selesai, kode_ruang
        FROM akd_berita_acara_ujian
        JOIN akd_kelas_kuliah ON akd_berita_acara_ujian.id_kelas = akd_kelas_kuliah.id_kelas
        LEFT JOIN akd_penawaran_matakuliah ON akd_penawaran_matakuliah.id_tawar = akd_kelas_kuliah.id_tawar
        LEFT JOIN akd_program_studi ON akd_program_studi.kode_program_studi=akd_penawaran_matakuliah.kode_program_studi
        LEFT JOIN akd_fakultas ON akd_fakultas.kode_fakultas=akd_program_studi.kode_fakultas
        LEFT JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah=akd_penawaran_matakuliah.id_matakuliah
        LEFT JOIN simpeg_pegawai ON simpeg_pegawai.id = akd_kelas_kuliah.kode_dosen
        WHERE akd_berita_acara_ujian.id_ba_ujian = '" . $request->id . "'"))->first();

        return $getkelasdanbaujian_cetak;
        // return response()->json(['data' => $getkelasdanbaujian_cetak]);
    }


    public function getkelasmk_cetak(Request $request)
    {
        $getkelasmk_cetak = collect(DB::select("SELECT id_kelas, kode_matakuliah, nama_matakuliah, akd_penawaran_matakuliah.sks_matakuliah, nama_kelas,
        CONCAT_WS(' ', simpeg_pegawai.gelar_depan, simpeg_pegawai.nama,simpeg_pegawai.gelar_belakang) AS dosen, hari, nama_fakultas,
        TIME_FORMAT(jam_mulai, '%H:%i') AS jam_mulai, TIME_FORMAT(jam_selesai, '%H:%i') AS jam_selesai, kode_ruang,
        CONCAT_WS(' ', sp.gelar_depan, sp.nama, sp.gelar_belakang) AS nama_kaprodi, ttd_kaprodi
        FROM akd_kelas_kuliah
        LEFT JOIN akd_penawaran_matakuliah ON akd_penawaran_matakuliah.id_tawar = akd_kelas_kuliah.id_tawar
        LEFT JOIN akd_program_studi ON akd_program_studi.kode_program_studi=akd_penawaran_matakuliah.kode_program_studi
        LEFT JOIN akd_fakultas ON akd_fakultas.kode_fakultas=akd_program_studi.kode_fakultas
        LEFT JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah=akd_penawaran_matakuliah.id_matakuliah
        LEFT JOIN simpeg_pegawai ON simpeg_pegawai.id = akd_kelas_kuliah.kode_dosen
        LEFT JOIN simpeg_pegawai sp ON sp.id = akd_program_studi.pimpinan_prodi
        WHERE id_kelas = '" . $request->id_kelas . "'"))->first();
        return $getkelasmk_cetak;
    }

    public function riwayat_mengajar(Request $request)
    {
        $riwayat_mengajar = DB::select("SELECT CONCAT_WS('-', kode_matakuliah, nama_matakuliah) AS makul,
        IF(akd_penawaran_matakuliah.semester = '1', CONCAT_WS('','Ganjil ', CONCAT_WS('/',tahun, tahun+1) ) ,
        CONCAT_WS('','Genap ', CONCAT_WS('/',tahun, tahun+1))) AS tahun_akademik,
        akd_penawaran_matakuliah.tahun_kurikulum, akd_matakuliah.sks_matakuliah, akd_matakuliah.smt_matakuliah, nama_program_studi, nama_kelas
                    FROM akd_penawaran_matakuliah
                    JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah
                    JOIN akd_kelas_kuliah ON akd_penawaran_matakuliah.id_tawar=akd_kelas_kuliah.id_tawar
                    JOIN akd_program_studi ON akd_penawaran_matakuliah.kode_program_studi=akd_program_studi.kode_program_studi
                    JOIN simpeg_pegawai ON akd_penawaran_matakuliah.kode_dosen = simpeg_pegawai.id
                    WHERE akd_penawaran_matakuliah.kode_dosen='" . $request->id_pegawai . "'
        ORDER BY akd_penawaran_matakuliah.tahun DESC");

        return $riwayat_mengajar;
    }

    public function list_mhs_presensi(Request $request)
    {
        $daftar_mahasiswa = DB::select("SELECT c.nim, nama_mahasiswa,
        (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '" . $request->pertemuan . "' AND hadir LIKE CONCAT('%',c.nim,'%')) AS hadir,
        (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '" . $request->pertemuan . "' AND sakit LIKE CONCAT('%',c.nim,'%')) AS sakit,
        (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '" . $request->pertemuan . "' AND ijin LIKE CONCAT('%',c.nim,'%')) AS ijin,
        (SELECT COUNT(id_kelas) FROM akd_presensi_mhs WHERE id_kelas=a.id_kelas AND pertemuan = '" . $request->pertemuan . "' AND alpha LIKE CONCAT('%',c.nim,'%')) AS alpha
        FROM akd_detail_krs a
        JOIN akd_krs b ON a.id_krs=b.id_krs
        JOIN akd_heregistrasi c ON b.id_heregistrasi = c.id_heregistrasi
        JOIN akd_kelas_kuliah d ON a.id_kelas = d.id_kelas
        JOIN akd_mahasiswa e ON c.nim = e.nim
        WHERE a.id_kelas='" . $request->id_kelas . "'");

        return $daftar_mahasiswa;
    }

    public function list_mhs_inputnilai(Request $request)
    {
        $idKelas = $request->id_kelas;
        $isKelas = DB::table('akd_kelas_kuliah')->where('id_kelas', $idKelas)->exists();
        $where = $isKelas ? 'a.id_kelas = ?' : 'd.id_tawar = ?';
        $columns = $this->getAkdDetailKrsColumns();
        $nilaiTugas = $this->pickDetailKrsColumn($columns, ['nilai_tugas', 'nilai_tugas_angka', 'nilai_tgs'], 'nilai_tugas');
        $nilaiUts = $this->pickDetailKrsColumn($columns, ['nilai_uts', 'nilai_uts_angka', 'nilai_uts1'], 'nilai_uts');
        $nilaiUas = $this->pickDetailKrsColumn($columns, ['nilai_uas', 'nilai_uas_angka', 'nilai_uas1'], 'nilai_uas');
        $nilaiKehadiran = "(SELECT CASE WHEN COUNT(*)=0 THEN 0 ELSE ROUND(SUM(p.hadir LIKE CONCAT('%',hr.nim,'%')) / COUNT(*) * 100, 2) END
            FROM akd_presensi_mhs p WHERE p.id_kelas=a.id_kelas) AS nilai_kehadiran";
        $mutu = isset($columns['mutu']) ? 'a.mutu' : "(SELECT mutu FROM akd_predikat_nilai_huruf WHERE nilai_huruf_akhir = a.nilai_akhir_huruf LIMIT 1) AS mutu";

        $daftar_mahasiswa = DB::select("SELECT a.id_detail_krs,
        hr.nim, m.nama_mahasiswa,
        g.nama_matakuliah, $nilaiKehadiran, $nilaiTugas, $nilaiUts, $nilaiUas,
        a.nilai_akhir_angka, a.nilai_akhir_huruf, $mutu, f.sks_matakuliah, f.smt_matakuliah, f.tahun_kurikulum, f.id_matakuliah, d.nama_kelas
        FROM akd_detail_krs a
        JOIN akd_krs k ON a.id_krs = k.id_krs
        JOIN akd_heregistrasi hr ON k.id_heregistrasi = hr.id_heregistrasi
        JOIN akd_mahasiswa m ON m.nim = hr.nim
        JOIN akd_kelas_kuliah d ON a.id_kelas = d.id_kelas
        JOIN akd_penawaran_matakuliah f ON f.id_tawar = d.id_tawar
        JOIN akd_matakuliah g ON g.id_matakuliah = f.id_matakuliah
        WHERE {$where}
        ORDER BY hr.nim", [$idKelas]);

        return $daftar_mahasiswa;
    }

    public function select_predikat_nilai_huruf(Request $request)
    {

        $select_predikat_nilai_huruf = DB::select("SELECT * FROM akd_predikat_nilai_huruf WHERE nilai_huruf_akhir like '%{$request->search}%' ORDER BY nilai_huruf_akhir ASC");

        if (!empty($select_predikat_nilai_huruf[0]->nilai_huruf_akhir)) {
            foreach ($select_predikat_nilai_huruf as $namaselect_predikat_nilai_huruf) {
                $select_predikat_nilai_hurufArray[] = array(
                    "id" => $namaselect_predikat_nilai_huruf->nilai_huruf_akhir,
                    "text" => $namaselect_predikat_nilai_huruf->nilai_huruf_akhir
                );
            }
        } else {
            $select_predikat_nilai_hurufArray[] = array(
                "id" => '',
                "text" => '',
            );
        }
        return response()->json(['data' => $select_predikat_nilai_hurufArray]);
    }

    public function simpan_nilai_uts(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        if (count($request->id_detail_krs) > 0) {
            $columns = $this->getAkdDetailKrsColumns();
            $colUts = $this->pickDetailKrsColumnName($columns, ['nilai_uts', 'nilai_uts_angka', 'nilai_uts1']);
            // var_dump($request);
            foreach ($request->id_detail_krs as $item => $v) {
                $id_detail_krs = $request->id_detail_krs[$item];

                $updates = [
                    'name_created'  =>  $sessionNama,
                    'dtime_update'  =>  date('Y-m-d H:i:s')
                ];
                if ($colUts) {
                    $updates[$colUts] = $request->nilai_uts[$item] ?? null;
                }
                DB::table('akd_detail_krs')->where('id_detail_krs', $id_detail_krs)->update($updates);
            }
        }
    }

    public function simpan_nilai_tugas(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        $sessionNama = $request->session_nama ?? session('nama');
        if (count($request->id_detail_krs) > 0) {
            $columns = $this->getAkdDetailKrsColumns();
            $colTugas = $this->pickDetailKrsColumnName($columns, ['nilai_tugas', 'nilai_tugas_angka', 'nilai_tgs']);
            foreach ($request->id_detail_krs as $item => $v) {
                $id_detail_krs = $request->id_detail_krs[$item];
                $updates = [
                    'name_created'  =>  $sessionNama,
                    'dtime_update'  =>  date('Y-m-d H:i:s')
                ];
                if ($colTugas) {
                    $updates[$colTugas] = $request->nilai_tugas[$item] ?? null;
                }
                DB::table('akd_detail_krs')->where('id_detail_krs', $id_detail_krs)->update($updates);
            }
        }
    }
    public function simpan_nilai_uas(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);
        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');

        if (count($request->id_detail_krs) > 0) {
            $columns = $this->getAkdDetailKrsColumns();
            $colUas = $this->pickDetailKrsColumnName($columns, ['nilai_uas', 'nilai_uas_angka', 'nilai_uas1']);
            $colTugas = $this->pickDetailKrsColumnName($columns, ['nilai_tugas', 'nilai_tugas_angka', 'nilai_tgs']);
            $colUts = $this->pickDetailKrsColumnName($columns, ['nilai_uts', 'nilai_uts_angka', 'nilai_uts1']);

            $komposisi = $this->getKomposisiNilai($request->id_kelas);
            $bobotKehadiran = (float) ($komposisi->bobot_kehadiran ?? 10);
            $bobotTugas = (float) ($komposisi->bobot_tugas ?? 20);
            $bobotUts = (float) ($komposisi->bobot_uts ?? 30);
            $bobotUas = (float) ($komposisi->bobot_uas ?? 40);

            if (round($bobotKehadiran + $bobotTugas + $bobotUts + $bobotUas, 2) !== 100.0) {
                return response()->json(['error' => 'Total komposisi harus 100%.']);
            }
            // $cek = [];
            foreach ($request->id_detail_krs as $item => $v) {
                $id_detail_krs = $request->id_detail_krs[$item];

                $nilaiAkhirHuruf = $request->nilai_akhir_huruf[$item] ?? null;
                $nilaiAkhirAngka = null;

                if ($nilaiAkhirHuruf) {
                    $nilai = collect(DB::select("SELECT mutu FROM akd_predikat_nilai_huruf WHERE nilai_huruf_akhir = '" . $nilaiAkhirHuruf . "'"));
                    $nilaiAkhirAngka = $nilai->first()->mutu ?? null;
                } else {
                    $nilaiUas = isset($request->nilai_uas[$item]) ? (float) $request->nilai_uas[$item] : null;
                    $nilaiTugas = isset($request->nilai_tugas[$item]) ? (float) $request->nilai_tugas[$item] : null;
                    $nilaiUts = isset($request->nilai_uts[$item]) ? (float) $request->nilai_uts[$item] : null;

                    if ($nilaiTugas === null || $nilaiUts === null || $nilaiUas === null) {
                        $detail = DB::table('akd_detail_krs')->where('id_detail_krs', $id_detail_krs)->first();
                        if ($detail) {
                            if ($nilaiTugas === null && $colTugas && isset($detail->{$colTugas})) {
                                $nilaiTugas = (float) $detail->{$colTugas};
                            }
                            if ($nilaiUts === null && $colUts && isset($detail->{$colUts})) {
                                $nilaiUts = (float) $detail->{$colUts};
                            }
                        }
                    }

                $nilaiKehadiran = null;
                $colKehadiran = $this->pickDetailKrsColumnName($columns, ['nilai_kehadiran', 'nilai_presensi', 'nilai_hadir', 'kehadiran']);
                if (isset($request->nilai_kehadiran[$item])) {
                    $nilaiKehadiran = (float) $request->nilai_kehadiran[$item];
                } else {
                    $detail = isset($detail) ? $detail : DB::table('akd_detail_krs')->where('id_detail_krs', $id_detail_krs)->first();
                    if ($detail && $colKehadiran && isset($detail->{$colKehadiran})) {
                        $nilaiKehadiran = (float) $detail->{$colKehadiran};
                    } else {
                        $kelasId = $request->id_kelas ?? ($detail->id_kelas ?? null);
                        $nim = $request->nim[$item] ?? null;
                        if ($kelasId && $nim) {
                            $nilaiKehadiran = $this->getPersentaseKehadiran($kelasId, $nim);
                        }
                    }
                }
                $nilaiAkhir = ($nilaiKehadiran ?? 0) * $bobotKehadiran / 100
                    + ($nilaiTugas ?? 0) * $bobotTugas / 100
                    + ($nilaiUts ?? 0) * $bobotUts / 100
                    + ($nilaiUas ?? 0) * $bobotUas / 100;
                    $predikat = $this->resolvePredikatNilai($nilaiAkhir);
                    if ($predikat === null) {
                        return response()->json(['error' => 'Predikat nilai belum disetting.']);
                    }
                    $nilaiAkhirHuruf = $predikat['huruf'];
                    $nilaiAkhirAngka = $predikat['mutu'];
                }

                $updates = [
                    'nilai_akhir_huruf'  =>  $nilaiAkhirHuruf,
                    'nilai_akhir_angka'  =>  $nilaiAkhirAngka,
                    'name_created'  =>  $sessionNama,
                    'dtime_update'  =>  date('Y-m-d H:i:s')
                ];
                if ($colUas && isset($request->nilai_uas[$item])) {
                    $updates[$colUas] = $request->nilai_uas[$item];
                }
                DB::table('akd_detail_krs')->where('id_detail_krs', $id_detail_krs)->update($updates);

                //transkrip
                $cek_nilai = DB::select("SELECT id_transkrip, id_matakuliah, tahun_kurikulum from akd_transkrip where nim='" . $request->nim[$item] . "' and id_matakuliah='" . $request->id_matakuliah[$item] . "' and tahun_kurikulum='" . $request->tahun_kurikulum[$item] . "'");
                if ($nilaiAkhirHuruf == "" || $nilaiAkhirHuruf == null) {
                    //cek null
                } else {
                    if (count($cek_nilai) > 0) {
                        DB::table('akd_transkrip')
                            ->where('nim', $request->nim[$item])
                            ->where('id_matakuliah', $request->id_matakuliah[$item])
                            ->where('tahun_kurikulum', $request->tahun_kurikulum[$item])
                            ->update([
                                'nilai'  =>  $nilaiAkhirHuruf,
                                'name_updated'  =>  $sessionNama,
                                'updated_at' => now()
                            ]);
                    } else {
                        DB::table('akd_transkrip')->insert([
                            'nim'  =>  $request->nim[$item],
                            'id_matakuliah'  =>  $request->id_matakuliah[$item],
                            'tahun_kurikulum'  =>  $request->tahun_kurikulum[$item],
                            'nilai'  =>  $nilaiAkhirHuruf,
                            'name_created'  =>  $sessionNama
                        ]);
                    }
                }
            }
        }
    }


    public function simpan_presensi_mhs(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');

        $nimarray                     = $request->nim;
        $absenarray                   = $request->status;
        $id_ba = $request->berita_acara;

        $jml = count($absenarray);
        $nimhadir = '';
        $nimsakit = '';
        $nimijin = '';
        $nimalpha = '';
        for ($i = 0; $i < $jml; $i++) {
            if ($absenarray[$i] == 'Hadir') {
                $nimhadir = $nimhadir . '#' . $nimarray[$i];
            } else if ($absenarray[$i] == 'Sakit') {
                $nimsakit = $nimsakit . '#' . $nimarray[$i];
            } else if ($absenarray[$i] == 'Ijin') {
                $nimijin = $nimijin . '#' . $nimarray[$i];
            } else if ($absenarray[$i] == 'Alpha') {
                $nimalpha = $nimalpha . '#' . $nimarray[$i];
            } else {
                $nimalpha = $nimalpha . '#' . $nimarray[$i];
            }
        }

        $ambil_ba = collect(DB::select("SELECT * FROM akd_berita_acara WHERE id = '" . $id_ba . "'"))->first();
        $tglJamnow = $ambil_ba->tgl;
        $pertemuan = $ambil_ba->pertemuan_ke;

        $list_presensi = collect(DB::select("SELECT * FROM akd_presensi_mhs WHERE id_kelas = '$request->id_kls_presensi' AND pertemuan = '" . $pertemuan . "' "))->count();

        if ($list_presensi > 0) {
            return response()->json(['error' => 'Duplikasi data pertemuan pada tanggal yang sama, cek List Presensi !']);
        } else {
            DB::beginTransaction();
            try {

                $id = DB::table('akd_presensi_mhs')->insertGetId([
                    'id_kelas'  =>  $request->id_kls_presensi,
                    'tgl'  =>  $tglJamnow,
                    'pertemuan' => $pertemuan,
                    'hadir' => substr($nimhadir, 1),
                    'sakit' => substr($nimsakit, 1),
                    'ijin'  => substr($nimijin, 1),
                    'alpha' => substr($nimalpha, 1),
                    'name_created' => $sessionNama
                ]);

                $hitunghadir = collect(DB::select("SELECT hadir FROM akd_presensi_mhs WHERE id = '$id' "));

                $hadirArray = explode("#", trim($hitunghadir, '#'));
                $hasil = count($hadirArray);

                DB::table('akd_berita_acara')
                    ->where('id', $id_ba)
                    ->update([
                        'peserta_hadir' => $hasil,
                        'name_updated' => $sessionNama,
                        'updated_at' => now()
                    ]);


                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json(['error' => $e->getMessage()]);
            }
            return response()->json(['success' => 'Data Presensi berhasil ditambahkan !']);
        }
    }
    public function edit_presensi_mhs(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $nimarray                     = $request->nim;
        $absenarray                   = $request->status;

        $jml = count($absenarray);
        $nimhadir = '';
        $nimsakit = '';
        $nimijin = '';
        $nimalpha = '';
        for ($i = 0; $i < $jml; $i++) {
            if ($absenarray[$i] == 'Hadir') {
                $nimhadir = $nimhadir . '#' . $nimarray[$i];
            } else if ($absenarray[$i] == 'Sakit') {
                $nimsakit = $nimsakit . '#' . $nimarray[$i];
            } else if ($absenarray[$i] == 'Ijin') {
                $nimijin = $nimijin . '#' . $nimarray[$i];
            } else if ($absenarray[$i] == 'Alpha') {
                $nimalpha = $nimalpha . '#' . $nimarray[$i];
            } else {
                $nimalpha = $nimalpha . '#' . $nimarray[$i];
            }
        }
        DB::beginTransaction();
        try {
            $edit_presensi_mhs = DB::table('akd_presensi_mhs')
                ->where('id', $request->id_presensi)
                ->update([
                    'hadir' => substr($nimhadir, 1),
                    'sakit' => substr($nimsakit, 1),
                    'ijin'  => substr($nimijin, 1),
                    'alpha' => substr($nimalpha, 1),
                    'name_updated' => $sessionNama,
                    'updated_at' => now()
                ]);

            $hitunghadir = collect(DB::select("SELECT hadir FROM akd_presensi_mhs WHERE id = '" . $request->id_presensi . "'"));
            $hadirArray = explode("#", trim($hitunghadir, '#'));
            $hasil = count($hadirArray); //hasil hadir

            $for_ba = collect(DB::select("SELECT id_kelas, tgl, pertemuan, hadir FROM akd_presensi_mhs WHERE id = '" . $request->id_presensi . "' "))->first(); //kondisi ba

            $queryba = collect(DB::select("SELECT * FROM akd_berita_acara WHERE id_kelas = '" . $for_ba->id_kelas . "' AND tgl = '" . $for_ba->tgl . "' AND pertemuan_ke = '" . $for_ba->pertemuan . "'"))->first(); // pertemuan dan tgl BA dan presensi wajib sama


            DB::table('akd_berita_acara')
                ->where('id', $queryba->id)
                ->update([
                    'peserta_hadir' => $hasil,
                    'name_updated' => $sessionNama,
                    'updated_at' => now()
                ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => $e->getMessage()]);
        }
        return response()->json(['success' => 'Data Presensi berhasil diubah !']);
    }


    public function hapus_presensi(Request $request)
    {
        $hapus_presensi = DB::table('akd_presensi_mhs')->where('id', $request->id)->delete();
        return $hapus_presensi;
    }

    public function data_hitung_presensi(Request $request)
    {

        $absensi = DB::select("SELECT * FROM akd_presensi_mhs WHERE id_kelas = '" . $request->id_kelas . "'");
        return $absensi;
    }
    public function data_lihat_mhs_presensi(Request $request)
    {

        $data_lihat_mhs_presensi = DB::select("SELECT nim, nama_mahasiswa FROM akd_mahasiswa WHERE nim IN (" . $request->nim . ")");
        return $data_lihat_mhs_presensi;
    }
    public function select_mhs_peserta(Request $request)
    {
        $search = $request->search ?? '';
        $kodeProdi = trim((string) ($request->kode_prodi ?? ''));
        $kodeProdiUpper = strtoupper($kodeProdi);
        $isUniversitas = $kodeProdi === '' || in_array($kodeProdiUpper, ['UNIVERSITAS', 'UNIV', 'UNV', '0', '00', 'ALL', '-'], true);
        if (!$isUniversitas && $kodeProdi !== '') {
            $namaProdi = DB::table('akd_program_studi')
                ->where('kode_program_studi', $kodeProdi)
                ->value('nama_program_studi');
            if ($namaProdi && stripos($namaProdi, 'UNIVERSITAS') !== false) {
                $isUniversitas = true;
            }
        }

        $query = DB::table('akd_mahasiswa')
            ->select('nim', 'nama_mahasiswa');

        if (!$isUniversitas) {
            $query->where('kode_program_studi', $kodeProdi);
        }

        $select_mhs_peserta = $query
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nim', 'like', "%$search%")
                        ->orWhere('nama_mahasiswa', 'like', "%$search%");
                });
            })
            ->orderBy('nama_mahasiswa')
            ->limit(50) // 👈 batasi 50 hasil pertama
            ->get();

        $select_makulArray = [];
        foreach ($select_mhs_peserta as $mhs) {
            $select_makulArray[] = [
                "id" => $mhs->nim,
                "text" => $mhs->nim . " - " . $mhs->nama_mahasiswa
            ];
        }

        return response()->json(['results' => $select_makulArray]);
    }


    public function home_kalenderakademik(Request $request)
    {
        $home_kalenderakademik = DB::select("SELECT kode_kegiatan_akademik,akd_kegiatan.nama_kegiatan AS nm_kegiatan,tahun, semester, DATE_FORMAT(tanggal_mulai,'%d-%m-%Y') AS tanggal_mulailook, DATE_FORMAT(tanggal_akhir,'%d-%m-%Y') AS tanggal_akhirlook, background from akd_kalender_akademik JOIN akd_kegiatan ON akd_kalender_akademik.kode_kegiatan_akademik=akd_kegiatan.kode_kegiatan where tahun='$request->tahun' and semester='$request->semester' ORDER BY tanggal_mulai ASC");
        return $home_kalenderakademik;
    }
    public function home_kalenderakademikbase(Request $request)
    {
        $home_kalenderakademik = DB::select("SELECT kode_kegiatan_akademik,nama_kegiatan,tahun, semester,tanggal_mulai,tanggal_akhir, background from akd_kalender_akademik where tahun='$request->tahun' and semester='$request->semester' ORDER BY tanggal_mulai ASC");
        return $home_kalenderakademik;
    }


    public function tahunajaran()
    {
        $tahunajaran = DB::select("SELECT * FROM akd_mreg ORDER BY tahun DESC,semester DESC");
        return $tahunajaran;
    }

    public function simpan_tahunajaran(Request $request)
    {

        // $nameCreated = Session::get('nama', 'Guest');
        $simpantahunajaran = DB::table('akd_mreg')->insert([
            'tahun'  =>  $request->tahun,
            'semester'  =>  $request->semester,
            'tahun_akademik'  =>  $request->tahun_akademik,
            'name_created'  =>  $request->name_created,
            'at_created'  =>  now(),
            'trash'  =>  $request->trash
        ]);
        return $simpantahunajaran;
    }

    public function edit_tahunajaran(Request $request)
    {
        $editstatus = DB::table('akd_mreg')
            ->update([
                'trash'  =>  '0'
            ]);

        $edittahunajaran = DB::table('akd_mreg')
            ->where('id_mreg', $request->id_mreg)
            ->update([
                'tahun'  =>  $request->etahun,
                'semester'  =>  $request->esemester,
                'tahun_akademik'  =>  $request->etahunakademik,
                'name_updated'  =>  $request->ename_created,
                'up_created'  =>  now(),
                'trash'  =>  $request->etrash
            ]);
        return $edittahunajaran;
    }

    public function hapus_tahunajaran(Request $request)
    {
        $hapustahunajaran = DB::table('akd_mreg')->where('id_mreg', $request->id_mreg)->delete();
        return $hapustahunajaran;
    }

    public function ubahstatus_tahunajaran(Request $request)
    {
        $editstatus = DB::table('akd_mreg')
            ->update([
                'trash'  =>  '0'
            ]);

        $ubahstatustahunajaran = DB::table('akd_mreg')
            ->where('id_mreg', $request->id_mreg)
            ->update([
                'trash'  =>  $request->send_value
            ]);
        return $ubahstatustahunajaran;
    }

    // makul prasyarat
    public function dropdown_prodifakultas()
    {
        $dropdown_prodifakultas = DB::select("SELECT * FROM akd_program_studi LEFT JOIN akd_fakultas ON akd_program_studi.kode_fakultas=akd_fakultas.kode_fakultas");
        return $dropdown_prodifakultas;
    }
    public function dropdown_prodi()
    {
        $dropdown_prodi = DB::select("SELECT * FROM akd_program_studi ORDER BY id_program_studi ASC");
        return $dropdown_prodi;
    }
    public function data_makulprasyarat()
    {
        $makulprasyarat = DB::select("SELECT id_prasyarat, akd_prasyarat_matakuliah.id_matakuliah, id_matakuliah_prasyarat, mk1.kode_program_studi, mk1.kode_matakuliah AS kode_matakuliah_child, mk1.nama_matakuliah AS nama_matakuliah_child,
        mk2.kode_matakuliah AS kode_matakuliah_parent, mk2.nama_matakuliah AS nama_matakuliah_parent
        FROM akd_prasyarat_matakuliah
                JOIN akd_matakuliah AS mk1 ON akd_prasyarat_matakuliah.id_matakuliah = mk1.id_matakuliah
                JOIN akd_matakuliah AS mk2 ON akd_prasyarat_matakuliah.id_matakuliah_prasyarat = mk2.id_matakuliah
                ORDER BY id_prasyarat ASC");
        return $makulprasyarat;
    }

    public function simpan_makulprasyarat(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');

        if (count($request->makul) > 0) {
            foreach ($request->makul as $item => $v) {
                $simpan_makulprasyarat = DB::table('akd_prasyarat_matakuliah')->insert([
                    'id_matakuliah'  =>  $request->makul[$item],
                    'id_matakuliah_prasyarat'  =>  $request->makul_prasyarat[$item],
                    'name_created'  =>  $sessionNama,
                    'at_created'  =>  now()
                ]);
            }
        }
        return $simpan_makulprasyarat;
    }


    public function edit_makulprasyarat(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editmakulprasyarat = DB::table('akd_prasyarat_matakuliah')
            ->where('id_prasyarat', $request->id_prasyarat)
            ->update([
                'id_matakuliah'  =>  $request->emakul,
                'id_matakuliah_prasyarat'  =>  $request->emakul_prasyarat,
                'name_updated'  =>  $sessionNama,
                'up_created'  =>  now()
            ]);
        return $editmakulprasyarat;
    }

    public function hapus_makulprasyarat(Request $request)
    {
        $hapusmakulprasyarat = DB::table('akd_prasyarat_matakuliah')->where('id_prasyarat', $request->id)->delete();
        return $hapusmakulprasyarat;
    }
    public function data_makulkonversi(Request $request)
    {
        $makulkonversi = DB::select("SELECT id_konversi, akd_konversi_matakuliah.id_matakuliah_lama, id_matakuliah_baru, mk1.kode_program_studi, mk1.kode_matakuliah AS kode_matakuliah_child, mk1.nama_matakuliah AS nama_matakuliah_child,
        mk2.kode_matakuliah AS kode_matakuliah_parent, mk2.nama_matakuliah AS nama_matakuliah_parent
        FROM akd_konversi_matakuliah
                JOIN akd_matakuliah AS mk1 ON akd_konversi_matakuliah.id_matakuliah_lama = mk1.id_matakuliah
                JOIN akd_matakuliah AS mk2 ON akd_konversi_matakuliah.id_matakuliah_baru = mk2.id_matakuliah
                JOIN akd_program_studi AS aps ON mk1.kode_program_studi = aps.kode_program_studi WHERE aps.nama_program_studi= '" . $request->nama_program_studi . "'
                ORDER BY id_konversi ASC");
        return $makulkonversi;
    }

    public function simpan_makulkonversi(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        if (count($request->makul) > 0) {
            foreach ($request->makul as $item => $v) {
                $simpan_makulkonversi = DB::table('akd_konversi_matakuliah')->insert([
                    'id_matakuliah_lama'  =>  $request->makul[$item],
                    'id_matakuliah_baru'  =>  $request->makul_konversi[$item],
                    'name_created'  =>  $sessionNama,
                    'at_created'  =>  now()
                ]);
            }
        }
        return $simpan_makulkonversi;
    }


    public function edit_makulkonversi(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editmakulkonversi = DB::table('akd_konversi_matakuliah')
            ->where('id_konversi', $request->id_konversi)
            ->update([
                'id_matakuliah_lama'  =>  $request->emakul,
                'id_matakuliah_baru'  =>  $request->emakul_konversi,
                'name_updated'  =>  $sessionNama,
                'up_created'  =>  now()
            ]);
        return $editmakulkonversi;
    }

    public function hapus_makulkonversi(Request $request)
    {
        $hapusmakulkonversi = DB::table('akd_konversi_matakuliah')->where('id_konversi', $request->id)->delete();
        return $hapusmakulkonversi;
    }

    public function select_makul(Request $request)
    {
        $search = $request->search ?? '';

        $select_makul = DB::table('akd_matakuliah')
            ->select('kode_matakuliah', 'nama_matakuliah', 'id_matakuliah', 'sks_matakuliah')
            ->where('kode_program_studi', $request->kode_prodi)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_matakuliah', 'like', "%$search%")
                        ->orWhere('nama_matakuliah', 'like', "%$search%");
                });
            })
            ->orderBy('nama_matakuliah')
            ->limit(50) // 👈 batasi 50 hasil pertama
            ->get();

        $select_makulArray = [];
        foreach ($select_makul as $namaselect_makul) {
            $select_makulArray[] = [
                "id" => $namaselect_makul->id_matakuliah,
                "text" => $namaselect_makul->kode_matakuliah . " - " . $namaselect_makul->nama_matakuliah . " | " . $namaselect_makul->sks_matakuliah . " SKS"
            ];
        }

        return response()->json(['data' => $select_makulArray]);
    }

    public function select_dosen(Request $request)
    {

        $select_dosen = DB::select("SELECT * FROM simpeg_pegawai WHERE nama like '%{$request->search}%'");

        if (!empty($select_dosen[0]->id)) {
            foreach ($select_dosen as $namaselect_dosen) {
                $select_dosenArray[] = array(
                    "id" => $namaselect_dosen->id,
                    "text" => $namaselect_dosen->nidn . " " . $namaselect_dosen->nama
                );
            }
        } else {
            $select_dosenArray[] = array(
                "id" => '',
                "text" => '',
            );
        }
        return response()->json(['data' => $select_dosenArray]);
        // return $select_makul;
    }

    public function select_tahunakademik(Request $request)
    {

        $select_tahunakademik = DB::select("SELECT * FROM
        (
        SELECT akd_mreg.*, IF(semester='1', CONCAT_WS(' ', tahun_akademik, 'Ganjil'), CONCAT_WS(' ', tahun_akademik, 'Genap')) AS tahun_ajaran
        FROM akd_mreg ORDER BY tahun DESC
        ) ta
        WHERE tahun_ajaran like '%{$request->search}%' ORDER BY tahun DESC");

        if (!empty($select_tahunakademik[0]->id_mreg)) {
            foreach ($select_tahunakademik as $namaselect_tahunakademik) {
                $select_tahunakademikArray[] = array(
                    "id" => $namaselect_tahunakademik->id_mreg,
                    "text" => $namaselect_tahunakademik->tahun_ajaran
                );
            }
        } else {
            $select_tahunakademikArray[] = array(
                "id" => '',
                "text" => '',
            );
        }
        return response()->json(['data' => $select_tahunakademikArray]);
        // return $select_tahunakademik;
    }

    public function data_makul_ba(Request $request)
    {
        $makulpenawaran = DB::select("SELECT akd_penawaran_matakuliah.*, akd_matakuliah.*, akd_kelas_kuliah.*, akd_program_studi.*,
            CONCAT_WS('-',DATE_FORMAT(jam_mulai,'%H:%i'), DATE_FORMAT(jam_selesai,'%H:%i')) AS waktu, simpeg_pegawai.*, IF(akd_penawaran_matakuliah.semester = '1', CONCAT_WS('','Ganjil ', CONCAT_WS('/',tahun, tahun+1) ) , CONCAT_WS('','Genap ', CONCAT_WS('/',tahun, tahun+1))) AS tahun_akademik,
            CONCAT_WS('', gelar_depan, nama, gelar_belakang) AS fullname,
            (SELECT COUNT(id) AS total_ba FROM akd_berita_acara WHERE id_kelas = akd_kelas_kuliah.id_kelas) AS total_ba,akd_matakuliah.smt_matakuliah AS smtmatkul
            FROM akd_kelas_kuliah
            JOIN akd_penawaran_matakuliah ON akd_penawaran_matakuliah.id_tawar=akd_kelas_kuliah.id_tawar
            JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah
            JOIN akd_program_studi ON akd_penawaran_matakuliah.kode_program_studi=akd_program_studi.kode_program_studi
            JOIN simpeg_pegawai ON akd_penawaran_matakuliah.kode_dosen = simpeg_pegawai.id
            WHERE akd_penawaran_matakuliah.tahun='" . $request->tahun . "' AND akd_penawaran_matakuliah.semester='" . $request->semester . "' AND (akd_penawaran_matakuliah.kode_dosen = '" . $request->kode_dosen . "' OR akd_penawaran_matakuliah.kode_dosen2 = '" . $request->kode_dosen . "')");

        return $makulpenawaran;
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
            WHERE akd_penawaran_matakuliah.tahun='" . $request->tahun . "' AND akd_penawaran_matakuliah.semester='" . $request->semester . "' AND (akd_penawaran_matakuliah.kode_dosen = '" . $request->kode_dosen . "' OR akd_penawaran_matakuliah.kode_dosen2 = '" . $request->kode_dosen . "')");

        return $makulpenawaran;
    }

    public function data_makul_ba_ujian_akd(Request $request)
    {
        $makulpenawaran = DB::select("SELECT akd_penawaran_matakuliah.*, akd_matakuliah.*, akd_kelas_kuliah.*, akd_program_studi.*,
            CONCAT_WS('-',DATE_FORMAT(jam_mulai,'%H:%i'), DATE_FORMAT(jam_selesai,'%H:%i')) AS waktu, IF(akd_penawaran_matakuliah.semester = '1', CONCAT_WS('','Ganjil ', CONCAT_WS('/',tahun, tahun+1) ) , CONCAT_WS('','Genap ', CONCAT_WS('/',tahun, tahun+1))) AS tahun_akademik, akd_matakuliah.tahun_kurikulum AS thn_kurikulum,
            CONCAT_WS('', dosen1.gelar_depan, dosen1.nama, dosen1.gelar_belakang) AS dosen1,
            CONCAT_WS('', dosen2.gelar_depan, dosen2.nama, dosen2.gelar_belakang) AS dosen2,
            (SELECT COUNT(id_ba_ujian) FROM akd_berita_acara_ujian WHERE id_kelas=akd_kelas_kuliah.id_kelas AND jenis_ujian = 'uts') AS bt_uts,
            (SELECT COUNT(id_ba_ujian) FROM akd_berita_acara_ujian WHERE id_kelas=akd_kelas_kuliah.id_kelas AND jenis_ujian = 'uas') AS bt_uas
            FROM akd_kelas_kuliah
            JOIN akd_penawaran_matakuliah ON akd_penawaran_matakuliah.id_tawar=akd_kelas_kuliah.id_tawar
            JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah
            JOIN akd_program_studi ON akd_penawaran_matakuliah.kode_program_studi=akd_program_studi.kode_program_studi
            LEFT JOIN simpeg_pegawai dosen1 ON akd_penawaran_matakuliah.kode_dosen=dosen1.id
            LEFT JOIN simpeg_pegawai dosen2 ON akd_penawaran_matakuliah.kode_dosen2=dosen2.id
            WHERE akd_penawaran_matakuliah.tahun='" . $request->tahun . "' AND akd_penawaran_matakuliah.semester='" . $request->semester . "'");

        return $makulpenawaran;
    }

    public function rekap_ba(Request $request)
    {
        $rekap_ba = DB::select("SELECT akd_penawaran_matakuliah.*, akd_matakuliah.*, akd_matakuliah.sks_matakuliah AS sks_matkul1, akd_kelas_kuliah.*, akd_kelas_kuliah.kode_ruang AS ruang_kelas, akd_program_studi.*,
        CONCAT_WS('-',DATE_FORMAT(jam_mulai,'%H:%i'), DATE_FORMAT(jam_selesai,'%H:%i')) AS waktu, simpeg_pegawai.*,
        IF(akd_penawaran_matakuliah.semester = '1', CONCAT_WS('','Ganjil ', CONCAT_WS('/',tahun, tahun+1) ) ,
        CONCAT_WS('','Genap ', CONCAT_WS('/',tahun, tahun+1))) AS tahun_akademik,
        CONCAT_WS('', gelar_depan, nama, gelar_belakang) AS fullname,
        (SELECT COUNT(id) AS total_ba FROM akd_berita_acara WHERE id_kelas = akd_kelas_kuliah.id_kelas) AS ba_kehadiran,
        (SELECT COUNT(id_ba_ujian) AS total_uts FROM akd_berita_acara_ujian WHERE jenis_ujian = 'uts' AND id_kelas = akd_kelas_kuliah.id_kelas) AS uts,
        (SELECT COUNT(id_ba_ujian) AS total_uas FROM akd_berita_acara_ujian WHERE jenis_ujian = 'uas' AND id_kelas = akd_kelas_kuliah.id_kelas) AS uas
        FROM akd_kelas_kuliah
            JOIN akd_penawaran_matakuliah ON akd_penawaran_matakuliah.id_tawar=akd_kelas_kuliah.id_tawar
            JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah
            JOIN akd_program_studi ON akd_penawaran_matakuliah.kode_program_studi=akd_program_studi.kode_program_studi
            JOIN simpeg_pegawai ON akd_penawaran_matakuliah.kode_dosen = simpeg_pegawai.id
            WHERE akd_penawaran_matakuliah.tahun='" . $request->tahun . "' AND akd_penawaran_matakuliah.semester='" . $request->semester . "'");

        return $rekap_ba;
    }

    public function data_makulpenawaran(Request $request)
    {

        if ($request->tipe == 'Dekanat') {
            $makulpenawaran = DB::select("SELECT akd_penawaran_matakuliah.*, akd_matakuliah.*, akd_kelas_kuliah.*, akd_program_studi.*,
            IFNULL(peserta.jumlah_peserta_real, 0) AS jumlah_peserta,
            CONCAT_WS('-',DATE_FORMAT(jam_mulai,'%H:%i'), DATE_FORMAT(jam_selesai,'%H:%i')) AS waktu, simpeg_pegawai.*,
            host.nama_program_studi AS nama_prodi_host, host.kode_prodi_forlab AS kode_prodi_host_label,
            CONCAT_WS('', dosen1.gelar_depan, dosen1.nama, dosen1.gelar_belakang) AS dosen1,
            CONCAT_WS('', dosen2.gelar_depan, dosen2.nama, dosen2.gelar_belakang) AS dosen2
            FROM akd_penawaran_matakuliah
            JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah
            JOIN akd_kelas_kuliah ON akd_penawaran_matakuliah.id_tawar=akd_kelas_kuliah.id_tawar
            JOIN akd_program_studi ON akd_penawaran_matakuliah.kode_program_studi=akd_program_studi.kode_program_studi
            LEFT JOIN akd_program_studi host ON host.kode_program_studi = akd_penawaran_matakuliah.kode_prodi_host
            LEFT JOIN (
                SELECT id_kelas, COUNT(*) AS jumlah_peserta_real
                FROM akd_detail_krs
                GROUP BY id_kelas
            ) peserta ON peserta.id_kelas = akd_kelas_kuliah.id_kelas
            LEFT JOIN simpeg_pegawai dosen1 ON akd_penawaran_matakuliah.kode_dosen=dosen1.id
            LEFT JOIN simpeg_pegawai dosen2 ON akd_penawaran_matakuliah.kode_dosen2=dosen2.id
            WHERE akd_penawaran_matakuliah.tahun='" . $request->tahun . "' AND akd_penawaran_matakuliah.semester='" . $request->semester . "' AND akd_program_studi.kode_fakultas = '" . $request->kode_fakultas . "' AND akd_program_studi.nama_program_studi LIKE '%" . $request->nama_program_studi . "%' ORDER BY akd_penawaran_matakuliah.created_at DESC");
        } else if ($request->tipe == 'Dosen') {
            // $makulpenawaran = DB::select("SELECT 
            //         akd_penawaran_matakuliah.*,
            //         akd_matakuliah.*,
            //         akd_kelas_kuliah.*,
            //         akd_program_studi.*,
            //         simpeg_pegawai.*,
            //         CONCAT_WS('-', DATE_FORMAT(jam_mulai,'%H:%i'), DATE_FORMAT(jam_selesai,'%H:%i')) AS waktu,
            //         IF(akd_penawaran_matakuliah.semester = '1',
            //             CONCAT('Ganjil ', tahun, '/', tahun+1),
            //             CONCAT('Genap ', tahun, '/', tahun+1)
            //         ) AS tahun_akademik,
            //         CONCAT_WS('', gelar_depan, nama, gelar_belakang) AS fullname,
            //         (
            //             SELECT SUM(kk2.jumlah_peserta)
            //             FROM akd_kelas_kuliah kk2
            //             JOIN akd_penawaran_matakuliah pm2 
            //                 ON pm2.id_tawar = kk2.id_tawar
            //             LEFT JOIN akd_konversi_matakuliah konv2
            //                 ON pm2.id_matakuliah = konv2.id_matakuliah_lama
            //                 OR pm2.id_matakuliah = konv2.id_matakuliah_baru
            //             WHERE (
            //                 pm2.id_matakuliah = akd_penawaran_matakuliah.id_matakuliah
            //                 OR pm2.id_matakuliah = (
            //                     SELECT k.id_matakuliah_lama 
            //                     FROM akd_konversi_matakuliah k 
            //                     WHERE k.id_matakuliah_baru = akd_penawaran_matakuliah.id_matakuliah
            //                     LIMIT 1
            //                 )
            //                 OR pm2.id_matakuliah = (
            //                     SELECT k.id_matakuliah_baru 
            //                     FROM akd_konversi_matakuliah k 
            //                     WHERE k.id_matakuliah_lama = akd_penawaran_matakuliah.id_matakuliah
            //                     LIMIT 1
            //                 )
            //             )
            //             AND pm2.tahun = akd_penawaran_matakuliah.tahun
            //             AND pm2.semester = akd_penawaran_matakuliah.semester
            //         ) AS jumlah_peserta_total

            //     FROM akd_kelas_kuliah
            //     JOIN akd_penawaran_matakuliah 
            //         ON akd_penawaran_matakuliah.id_tawar = akd_kelas_kuliah.id_tawar
            //     JOIN akd_matakuliah 
            //         ON akd_penawaran_matakuliah.id_matakuliah = akd_matakuliah.id_matakuliah
            //     JOIN akd_program_studi 
            //         ON akd_penawaran_matakuliah.kode_program_studi = akd_program_studi.kode_program_studi
            //     JOIN simpeg_pegawai 
            //         ON akd_penawaran_matakuliah.kode_dosen = simpeg_pegawai.id
            //     WHERE akd_penawaran_matakuliah.tahun = '" . $request->tahun . "' AND akd_penawaran_matakuliah.semester = '" . $request->semester . "'
            //     AND (akd_penawaran_matakuliah.kode_dosen = '" . $request->kode_dosen . "'
            //         OR akd_penawaran_matakuliah.kode_dosen2 = '" . $request->kode_dosen . "')
            //     AND akd_program_studi.nama_program_studi LIKE '%" . $request->nama_program_studi . "%'
            //     AND akd_penawaran_matakuliah.id_matakuliah NOT IN (SELECT id_matakuliah_lama FROM akd_konversi_matakuliah  ORDER BY akd_penawaran_matakuliah.created_at DESC)
            // ");
            $makulpenawaran = DB::select("SELECT akd_penawaran_matakuliah.*, akd_matakuliah.*, akd_kelas_kuliah.*, akd_program_studi.*,
            IFNULL(peserta.jumlah_peserta_real, 0) AS jumlah_peserta,
            CONCAT_WS('-',DATE_FORMAT(jam_mulai,'%H:%i'), DATE_FORMAT(jam_selesai,'%H:%i')) AS waktu, simpeg_pegawai.*, IF(akd_penawaran_matakuliah.semester = '1', CONCAT_WS('','Ganjil ', CONCAT_WS('/',tahun, tahun+1) ) , CONCAT_WS('','Genap ', CONCAT_WS('/',tahun, tahun+1))) AS tahun_akademik,
            host.nama_program_studi AS nama_prodi_host, host.kode_prodi_forlab AS kode_prodi_host_label,
            CONCAT_WS('', gelar_depan, nama, gelar_belakang) AS fullname
            FROM akd_kelas_kuliah
            JOIN akd_penawaran_matakuliah ON akd_penawaran_matakuliah.id_tawar=akd_kelas_kuliah.id_tawar
            JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah
            JOIN akd_program_studi ON akd_penawaran_matakuliah.kode_program_studi=akd_program_studi.kode_program_studi
            LEFT JOIN akd_program_studi host ON host.kode_program_studi = akd_penawaran_matakuliah.kode_prodi_host
            LEFT JOIN (
                SELECT id_kelas, COUNT(*) AS jumlah_peserta_real
                FROM akd_detail_krs
                GROUP BY id_kelas
            ) peserta ON peserta.id_kelas = akd_kelas_kuliah.id_kelas
            JOIN simpeg_pegawai ON akd_penawaran_matakuliah.kode_dosen = simpeg_pegawai.id
            WHERE akd_penawaran_matakuliah.tahun='" . $request->tahun . "' AND akd_penawaran_matakuliah.semester='" . $request->semester . "' AND (akd_penawaran_matakuliah.kode_dosen = '" . $request->kode_dosen . "' OR akd_penawaran_matakuliah.kode_dosen2 = '" . $request->kode_dosen . "') AND akd_program_studi.nama_program_studi LIKE '%" . $request->nama_program_studi . "%' AND akd_kelas_kuliah.jumlah_peserta > 0");
        } else {
            // $makulpenawaran = DB::select("SELECT 
            //     akd_penawaran_matakuliah.*,
            //     akd_matakuliah.*,
            //     akd_kelas_kuliah.*,
            //     akd_program_studi.*,
            //     CONCAT_WS('-', DATE_FORMAT(jam_mulai,'%H:%i'), DATE_FORMAT(jam_selesai,'%H:%i')) AS waktu,

            //     dosen1.id AS id_dosen1,
            //     dosen1.nidn AS nidn_dosen1,
            //     dosen1.nama AS nama_dosen1,
            //     dosen1.gelar_depan AS gelar_depan_dosen1,
            //     dosen1.gelar_belakang AS gelar_belakang_dosen1,

            //     dosen2.id AS id_dosen2,
            //     dosen2.nidn AS nidn_dosen2,
            //     dosen2.nama AS nama_dosen2,
            //     dosen2.gelar_depan AS gelar_depan_dosen2,
            //     dosen2.gelar_belakang AS gelar_belakang_dosen2,

            //     akd_penawaran_matakuliah.kode_program_studi AS kode_prodi,
            //     akd_penawaran_matakuliah.id_tawar AS kd_tawar,
            //     akd_kelas_kuliah.id_kelas AS id_kelas_mhs,

            //     IF(
            //         akd_penawaran_matakuliah.semester = '1',
            //         CONCAT('Ganjil ', tahun, '/', tahun+1),
            //         CONCAT('Genap ', tahun, '/', tahun+1)
            //     ) AS tahun_akademik,

            //     CONCAT_WS('', dosen1.gelar_depan, dosen1.nama, dosen1.gelar_belakang) AS dosen1,
            //     CONCAT_WS('', dosen2.gelar_depan, dosen2.nama, dosen2.gelar_belakang) AS dosen2,

            //     (
            //         SELECT SUM(kk2.jumlah_peserta)
            //         FROM akd_kelas_kuliah kk2
            //         JOIN akd_penawaran_matakuliah pm2 
            //             ON pm2.id_tawar = kk2.id_tawar
            //         LEFT JOIN akd_konversi_matakuliah konv2
            //             ON pm2.id_matakuliah = konv2.id_matakuliah_lama
            //             OR pm2.id_matakuliah = konv2.id_matakuliah_baru
            //         WHERE (
            //             pm2.id_matakuliah = akd_penawaran_matakuliah.id_matakuliah
            //             OR pm2.id_matakuliah = (
            //                 SELECT k.id_matakuliah_lama 
            //                 FROM akd_konversi_matakuliah k 
            //                 WHERE k.id_matakuliah_baru = akd_penawaran_matakuliah.id_matakuliah
            //                 LIMIT 1
            //             )
            //             OR pm2.id_matakuliah = (
            //                 SELECT k.id_matakuliah_baru 
            //                 FROM akd_konversi_matakuliah k 
            //                 WHERE k.id_matakuliah_lama = akd_penawaran_matakuliah.id_matakuliah
            //                 LIMIT 1
            //             )
            //         )
            //         AND pm2.tahun = akd_penawaran_matakuliah.tahun
            //         AND pm2.semester = akd_penawaran_matakuliah.semester
            //     ) AS jumlah_peserta_total

            // FROM akd_penawaran_matakuliah
            // JOIN akd_matakuliah 
            //     ON akd_penawaran_matakuliah.id_matakuliah = akd_matakuliah.id_matakuliah
            // JOIN akd_kelas_kuliah 
            //     ON akd_penawaran_matakuliah.id_tawar = akd_kelas_kuliah.id_tawar
            // JOIN akd_program_studi 
            //     ON akd_penawaran_matakuliah.kode_program_studi = akd_program_studi.kode_program_studi
            // LEFT JOIN simpeg_pegawai dosen1 
            //     ON akd_penawaran_matakuliah.kode_dosen = dosen1.id
            // LEFT JOIN simpeg_pegawai dosen2 
            //     ON akd_penawaran_matakuliah.kode_dosen2 = dosen2.id

            // WHERE akd_penawaran_matakuliah.tahun = '" . $request->tahun . "'
            // AND akd_penawaran_matakuliah.semester = '" . $request->semester . "'
            // AND akd_program_studi.nama_program_studi LIKE '%" . $request->nama_program_studi . "%'

            // ORDER BY akd_penawaran_matakuliah.created_at DESC");

            $makulpenawaran = DB::select("SELECT akd_penawaran_matakuliah.*, akd_matakuliah.*, akd_kelas_kuliah.*, akd_program_studi.*,
            IFNULL(peserta.jumlah_peserta_real, 0) AS jumlah_peserta,
            CONCAT_WS('-',DATE_FORMAT(jam_mulai,'%H:%i'), DATE_FORMAT(jam_selesai,'%H:%i')) AS waktu, dosen1.id AS id_dosen1,dosen1.nidn AS nidn_dosen1,dosen1.nama AS nama_dosen1,dosen1.gelar_depan AS gelar_depan_dosen1,akd_penawaran_matakuliah.kode_program_studi AS kode_prodi,akd_penawaran_matakuliah.id_tawar AS kd_tawar,
            dosen1.gelar_belakang AS gelar_belakang_dosen1,dosen2.id AS id_dosen2,dosen2.nidn AS nidn_dosen2,dosen2.nama AS nama_dosen2,dosen2.gelar_depan AS gelar_depan_dosen2,
            dosen2.gelar_belakang AS gelar_belakang_dosen2,  IF(akd_penawaran_matakuliah.semester = '1', CONCAT_WS('','Ganjil ', CONCAT_WS('/',tahun, tahun+1) ) ,
            CONCAT_WS('','Genap ', CONCAT_WS('/',tahun, tahun+1))) AS tahun_akademik,
            host.nama_program_studi AS nama_prodi_host, host.kode_prodi_forlab AS kode_prodi_host_label,
            CONCAT_WS('', dosen1.gelar_depan, dosen1.nama, dosen1.gelar_belakang) AS dosen1,
            CONCAT_WS('', dosen2.gelar_depan, dosen2.nama, dosen2.gelar_belakang) AS dosen2, akd_kelas_kuliah.id_kelas AS id_kelas_mhs
            FROM akd_penawaran_matakuliah
            JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah
            JOIN akd_kelas_kuliah ON akd_penawaran_matakuliah.id_tawar=akd_kelas_kuliah.id_tawar
            JOIN akd_program_studi ON akd_penawaran_matakuliah.kode_program_studi=akd_program_studi.kode_program_studi
            LEFT JOIN akd_program_studi host ON host.kode_program_studi = akd_penawaran_matakuliah.kode_prodi_host
            LEFT JOIN (
                SELECT id_kelas, COUNT(*) AS jumlah_peserta_real
                FROM akd_detail_krs
                GROUP BY id_kelas
            ) peserta ON peserta.id_kelas = akd_kelas_kuliah.id_kelas
            LEFT JOIN simpeg_pegawai dosen1 ON akd_penawaran_matakuliah.kode_dosen=dosen1.id
            LEFT JOIN simpeg_pegawai dosen2 ON akd_penawaran_matakuliah.kode_dosen2=dosen2.id
            WHERE akd_penawaran_matakuliah.tahun='" . $request->tahun . "' AND akd_penawaran_matakuliah.semester='" . $request->semester . "'  AND akd_program_studi.nama_program_studi LIKE '%" . $request->nama_program_studi . "%' ORDER BY akd_penawaran_matakuliah.created_at DESC");
        }

        return $makulpenawaran;
    }

    public function data_makulpenawaranpresensi(Request $request)
    {
        if ($request->tipe == 'Dosen') {
            $makulpenawaran = DB::select("SELECT akd_penawaran_matakuliah.*, akd_matakuliah.*, akd_kelas_kuliah.*, akd_program_studi.*,
            CONCAT_WS('-',DATE_FORMAT(jam_mulai,'%H:%i'), DATE_FORMAT(jam_selesai,'%H:%i')) AS waktu, simpeg_pegawai.*, IF(akd_penawaran_matakuliah.semester = '1', CONCAT_WS('','Ganjil ', CONCAT_WS('/',tahun, tahun+1) ) , CONCAT_WS('','Genap ', CONCAT_WS('/',tahun, tahun+1))) AS tahun_akademik,
            CONCAT_WS('', gelar_depan, nama, gelar_belakang) AS fullname
            FROM akd_kelas_kuliah
            JOIN akd_penawaran_matakuliah ON akd_penawaran_matakuliah.id_tawar=akd_kelas_kuliah.id_tawar
            JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah
            JOIN akd_program_studi ON akd_penawaran_matakuliah.kode_program_studi=akd_program_studi.kode_program_studi
            JOIN simpeg_pegawai ON akd_penawaran_matakuliah.kode_dosen = simpeg_pegawai.id
            WHERE akd_penawaran_matakuliah.tahun='" . $request->tahun . "' AND akd_penawaran_matakuliah.semester='" . $request->semester . "' AND (akd_penawaran_matakuliah.kode_dosen = '" . $request->kode_dosen . "' OR akd_penawaran_matakuliah.kode_dosen2 = '" . $request->kode_dosen . "') AND akd_program_studi.nama_program_studi LIKE '%" . $request->nama_program_studi . "%' AND akd_kelas_kuliah.jumlah_peserta > 0");
        }
        return $makulpenawaran;
    }
    public function simpan_makulpenawaran(Request $request)
    {
        $sessionNama = $request->session_nama ?? session('nama');

        if (count($request->makul) > 0) {
            foreach ($request->makul as $item => $v) {

                // 🔎 Cek bentrok ruangan
                // $cekBentrok = DB::table('akd_kelas_kuliah')
                //     ->where('hari', $request->hari[$item])
                //     ->where('kode_ruang', $request->ruang[$item])
                //     ->where(function ($query) use ($request, $item) {
                //         $query->whereBetween('jam_mulai', [$request->jam_mulai[$item], $request->jam_selesai[$item]])
                //             ->orWhereBetween('jam_selesai', [$request->jam_mulai[$item], $request->jam_selesai[$item]]);
                //     })
                //     ->exists();

                // if ($cekBentrok) {
                //     return [
                //         'status' => 'error',
                //         'message' => 'Ruangan Digunakan pada hari/jam tersebut!'
                //     ];
                // }

                // ⬇ Insert jika tidak bentrok
                $matkul = DB::table('akd_matakuliah')
                    ->where('id_matakuliah', $request->makul[$item])
                    ->first();

                $idTawar = DB::table('akd_penawaran_matakuliah')->insertGetId([
                    'tahun'              => $request->tahun,
                    'semester'           => $request->semester,
                    'id_matakuliah'      => $request->makul[$item],
                    'tahun_kurikulum'    => $matkul->tahun_kurikulum,
                    'sks_matakuliah'     => $matkul->sks_matakuliah,
                    'smt_matakuliah'     => $matkul->smt_matakuliah,
                    'kode_program_studi' => $request->kode_prodi,
                    'kode_dosen'         => $request->kode_dosen[$item],
                    'kode_dosen2'        => $request->kode_dosen2[$item] ?? null,
                    'name_created'       => $sessionNama
                ]);

                DB::table('akd_kelas_kuliah')->insert([
                    'id_tawar'        => $idTawar,
                    'nama_kelas'      => $request->kelas[$item],
                    'hari'            => $request->hari[$item],
                    'jam_mulai'       => $request->jam_mulai[$item],
                    'jam_selesai'     => $request->jam_selesai[$item],
                    'kode_ruang'      => $request->ruang[$item],
                    'kapasitas_ruang' => $request->kapasitas[$item],
                    'kode_dosen'      => $request->kode_dosen[$item],
                    'kode_dosen2'     => $request->kode_dosen2[$item] ?? null,
                    'name_created'    => $sessionNama
                ]);
            }
        }

        return [
            'status' => 'success',
            'message' => 'Data berhasil ditambahkan!'
        ];
    }

    public function listrplmahasiswa(Request $request)
    {
        $listrplmahasiswa = DB::select("SELECT akd_rpl_mahasiswa.*,akd_matakuliah.*,akd_predikat_nilai_huruf.*, (akd_matakuliah.sks_matakuliah*MAX(mutu)) AS kum_sksmutu,MIN(akd_rpl_mahasiswa.nilai) as nilai1,MAX(akd_predikat_nilai_huruf.mutu) AS mutu
        FROM akd_rpl_mahasiswa
        JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_rpl_mahasiswa.id_matakuliah 
        JOIN akd_predikat_nilai_huruf ON akd_rpl_mahasiswa.nilai = akd_predikat_nilai_huruf.nilai_huruf_akhir 
        WHERE akd_rpl_mahasiswa.no_pendaftaran ='" . $request->no_pendaftaran . "' 
        GROUP BY akd_rpl_mahasiswa.id_matakuliah ORDER BY akd_matakuliah.smt_matakuliah");

        return $listrplmahasiswa;
    }
    public function listrpsmatakuliah(Request $request)
    {
        $listrpsmatakuliah = DB::select("SELECT akd_rps_matakuliah.id_matakuliah,akd_matakuliah.nama_matakuliah,akd_matakuliah.kode_matakuliah,akd_rps_matakuliah.id_rps,akd_rps_matakuliah.pertemuan,akd_rps_matakuliah.deskripsi,akd_matakuliah.sks_matakuliah,akd_program_studi.nama_program_studi
        FROM akd_rps_matakuliah
        JOIN akd_matakuliah ON akd_matakuliah.id_matakuliah = akd_rps_matakuliah.id_matakuliah 
        JOIN akd_program_studi ON akd_matakuliah.kode_program_studi = akd_program_studi.kode_program_studi 
        WHERE akd_rps_matakuliah.id_matakuliah ='" . $request->id_matakuliah . "' ORDER BY akd_rps_matakuliah.pertemuan");

        return $listrpsmatakuliah;
    }
    public function listpesertakuliah(Request $request)
    {
        $where = !empty($request->id_kelas)
            ? "akd_kelas_kuliah.id_kelas = '" . $request->id_kelas . "'"
            : "akd_penawaran_matakuliah.id_tawar = '" . $request->id_tawar . "'";

        $listpesertakuliah = DB::select("SELECT *
        FROM akd_detail_krs
        JOIN akd_krs ON akd_krs.id_krs = akd_detail_krs.id_krs 
        JOIN akd_heregistrasi ON akd_krs.id_heregistrasi = akd_heregistrasi.id_heregistrasi 
        JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas 
        JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar 
        JOIN akd_mahasiswa ON akd_heregistrasi.nim = akd_mahasiswa.nim 
        JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi = akd_program_studi.kode_program_studi 
        WHERE {$where} ORDER BY akd_mahasiswa.nim ASC");

        return $listpesertakuliah;
    }

    public function set_host_penawaran(Request $request)
    {
        $sessionNama = $request->session_nama ?? session('nama');

        $update = DB::table('akd_penawaran_matakuliah')
            ->where('id_tawar', $request->id_tawar)
            ->update([
                'kode_prodi_host' => $request->kode_prodi_host,
                'name_updated' => $sessionNama,
                'updated_at' => now(),
            ]);

        return $update;
    }
    public function edit_konversi_rpl(Request $request)
    {
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);
        // Gunakan nilai dari request jika session kosong 
        $sessionNama = $request->session_nama ?? session('nama');
        DB::table('akd_rpl_mahasiswa')->where('id_rpl', $request->id_rpl)->update(['nilai' => $request->enilai, 'name_updated' => $sessionNama]);
    }
    public function edit_konversi_rpl_mhs(Request $request)
    {
        \Log::info('Session Nama:', [
            'nama' => session('nama'),
            'request_nama' => $request->session_nama
        ]);

        // Gunakan nilai dari request jika session kosong 
        $sessionNama = $request->session_nama ?? session('nama');

        // ==============================
        // 1️⃣ Update nilai di tabel akd_rpl_mahasiswa
        // ==============================
        DB::table('akd_rpl_mahasiswa')
            ->where('id_rpl', $request->eid_rpl)
            ->update([
                'id_matakuliah_konv'   => $request->ekode_mata_kuliah_konv,
                'nama_matakuliah_konv' => $request->enama_mata_kuliah_konv,
                'nilai'                => $request->enilai,
                'sks_konv'           => $request->esks_konv,
                'nilai_konv'           => $request->enilai_konv,
                'name_updated'         => $sessionNama,
                'updated_at'           => now()
            ]);

        // ==============================
        // 2️⃣ Ambil nim berdasarkan no_pendaftaran
        // ==============================
        $nimData = DB::table('akd_mahasiswa')
            ->select('nim')
            ->where('no_pendaftaran', $request->eno_pendaftaran)
            ->first();

        if (!$nimData) {
            return response()->json([
                'error' => 'NIM tidak ditemukan berdasarkan no_pendaftaran'
            ], 404);
        }

        $nim = $nimData->nim;

        // ==============================
        // 3️⃣ Cari transkrip dengan nim + id_matakuliah asli
        // ==============================
        $transkrip = DB::table('akd_transkrip')
            ->select('id_transkrip')
            ->where('nim', $nim)
            ->where('id_matakuliah', $request->ekode_matakuliah) // <- cocokkan dengan form
            ->first();

        if ($transkrip) {
            DB::table('akd_transkrip')
                ->where('id_transkrip', $transkrip->id_transkrip)
                ->update([
                    'nilai'        => $request->enilai,
                    'name_updated' => $sessionNama,
                    'updated_at'   => now()
                ]);

            \Log::info("Update transkrip berhasil untuk NIM {$nim}, ID Transkrip {$transkrip->id_transkrip}");
        } else {
            \Log::warning("Transkrip tidak ditemukan untuk NIM {$nim} dan ID Matakuliah {$request->ekode_matakuliah}");
        }

        return response()->json([
            'success' => 'Data nilai berhasil diupdate pada kedua tabel (RPL mahasiswa & Transkrip)'
        ]);
    }
    public function edit_rps_matkul(Request $request)
    {
        \Log::info('Session Nama:', [
            'nama' => session('nama'),
            'request_nama' => $request->session_nama
        ]);

        // Gunakan nilai dari request jika session kosong 
        $sessionNama = $request->session_nama ?? session('nama');

        // ==============================
        // 1️⃣ Update nilai di tabel akd_rps_matakuliah
        // ==============================
        DB::table('akd_rps_matakuliah')
            ->where('id_rps', $request->eid_rps)
            ->update([
                'pertemuan'   => $request->epertemuan,
                'deskripsi' => $request->edeskripsi,
                'name_updated'         => $sessionNama,
                'updated_at'           => now()
            ]);

        return response()->json([
            'success' => 'Data nilai berhasil diupdate pada kedua tabel (RPL mahasiswa & Transkrip)'
        ]);
    }

    public function edit_makulpenawaran(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        DB::table('akd_penawaran_matakuliah')
            ->where('id_tawar', $request->id_tawar)
            ->update([
                'kode_dosen'  =>  $request->enama_dosen,
                'kode_dosen2'  =>  $request->enama_dosen2,
                'name_updated'  =>  $sessionNama
            ]);

        DB::table('akd_kelas_kuliah')
            ->where('id_tawar', $request->id_tawar)
            ->where('id_kelas', $request->id_kelas)
            ->update([
                'nama_kelas'  =>  $request->enama_kelas,
                'hari'  =>  $request->ehari,
                'jam_mulai'  =>  $request->ejam_mulai,
                'jam_selesai'  =>  $request->ejam_selesai,
                'kode_ruang'  =>  $request->eruang,
                'kapasitas_ruang'  =>  $request->ekapasitas_ruang,
                'kode_dosen'  =>  $request->enama_dosen,
                'kode_dosen2'  =>  $request->enama_dosen2,
                'name_updated'  =>  $sessionNama
            ]);

        // return $editmakulpenawaran;

        // $q_kl = "update akd_kelas_kuliah set nama_kelas='$kelas',hari='$hari',jam_mulai='$jam_mulai',jam_selesai='$jam_selesai',kode_ruang='$ruang',kapasitas_ruang='$kapasitas' where id_kelas='$id_kelas' and id_tawar='$id_tawar'";
        // $x_kl = $conn->query($q_kl);
    }


    public function edit_makulpenawaran_dkn(Request $request)
    {
        DB::table('akd_penawaran_matakuliah')
            ->where('id_tawar', $request->id_tawar)
            ->update([
                'kode_dosen'  =>  $request->enama_dosen,
                'kode_dosen2'  =>  $request->enama_dosen2
            ]);

        $edit_makulpenawaran_dkn = DB::table('akd_kelas_kuliah')
            ->where('id_tawar', $request->id_tawar)
            ->where('id_kelas', $request->id_kelas)
            ->update([
                'nama_kelas'  =>  $request->enama_kelas,
                'hari'  =>  $request->ehari,
                'jam_mulai'  =>  $request->ejam_mulai,
                'jam_selesai'  =>  $request->ejam_selesai,
                'kode_ruang'  =>  $request->eruang,
                'kapasitas_ruang'  =>  $request->ekapasitas_ruang,
                'kode_dosen'  =>  $request->enama_dosen,
                'kode_dosen2'  =>  $request->enama_dosen2
            ]);
        return $edit_makulpenawaran_dkn;
    }


    public function hapus_makulpenawaran(Request $request)
    {
        $hapusmakulprasyarat = DB::table('akd_penawaran_matakuliah')->where('id_tawar', $request->id)->delete();
        $hapus = DB::table('akd_kelas_kuliah')->where('id_tawar', $request->id)->delete();
        return $hapusmakulprasyarat;
    }
    public function hapus_rpl_camaba(Request $request)
    {
        $hapusrplmhs = DB::table('akd_rpl_mahasiswa')->where('id_rpl', $request->id)->delete();
        return $hapusrplmhs;
    }
    public function hapus_rpl_mhs(Request $request)
    {
        try {
            // 1️⃣ Ambil data RPL berdasarkan id_rpl
            $rpl = DB::table('akd_rpl_mahasiswa')
                ->select('no_pendaftaran', 'id_matakuliah')
                ->where('id_rpl', $request->id)
                ->first();

            if (!$rpl) {
                return response()->json(['error' => 'Data RPL mahasiswa tidak ditemukan.'], 404);
            }

            // 2️⃣ Ambil NIM berdasarkan no_pendaftaran
            $mahasiswa = DB::table('akd_mahasiswa')
                ->select('nim')
                ->where('no_pendaftaran', $rpl->no_pendaftaran)
                ->first();

            if (!$mahasiswa) {
                return response()->json(['error' => 'Data mahasiswa tidak ditemukan berdasarkan no_pendaftaran.'], 404);
            }

            $nim = $mahasiswa->nim;

            // 3️⃣ Cek apakah transkrip ada dengan nim + id_matakuliah
            $transkrip = DB::table('akd_transkrip')
                ->select('id_transkrip')
                ->where('nim', $nim)
                ->where('id_matakuliah', $rpl->id_matakuliah)
                ->first();

            // 4️⃣ Jika ada, hapus data di akd_transkrip
            if ($transkrip) {
                DB::table('akd_transkrip')->where('id_transkrip', $transkrip->id_transkrip)->delete();
                \Log::info("Data transkrip dihapus. ID Transkrip: {$transkrip->id_transkrip}");
            } else {
                \Log::warning("Tidak ditemukan transkrip untuk NIM {$nim} dan ID Matakuliah {$rpl->id_matakuliah}");
            }

            // 5️⃣ Hapus data RPL mahasiswa
            DB::table('akd_rpl_mahasiswa')->where('id_rpl', $request->id)->delete();

            return response()->json(['success' => 'Data RPL dan nilai transkrip berhasil dihapus.']);
        } catch (\Exception $e) {
            \Log::error('Gagal menghapus data RPL/transkrip: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }


    public function data_inputnilaikhs(Request $request)
    {
        $tahun = $request->tahun;
        $smt = $request->semester;
        $inputnilaikhs = DB::select("select * from akd_penawaran_matakuliah,akd_matakuliah,akd_kelas_kuliah,akd_program_studi where akd_penawaran_matakuliah.tahun='$tahun' and akd_penawaran_matakuliah.semester='$smt'
        and akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah and akd_penawaran_matakuliah.id_tawar=akd_kelas_kuliah.id_tawar and akd_matakuliah.kode_program_studi=akd_program_studi.kode_program_studi");
        return $inputnilaikhs;
    }

    // Aturan Kuesioner
    public function aturankuesioner()
    {
        $aturankuesioner = DB::select("SELECT * FROM akd_aturan_kuesioner order by id asc");
        return $aturankuesioner;
    }
    public function simpan_aturankuesioner(Request $request)
    {

        $simpanaturankuesioner = DB::table('akd_aturan_kuesioner')->insert([
            'aturan'  =>  $request->aturan,
            'jenis_kuesioner'  =>  $request->jenis_kuesioner,
            'created_named'  =>  $request->name_created,
            'created_at'  =>  now(),
            'status'  =>  $request->status
        ]);
        return $simpanaturankuesioner;
    }
    public function edit_aturankuesioner(Request $request)
    {
        $editaturankuesioner = DB::table('akd_aturan_kuesioner')
            ->where('id', $request->eid)
            ->update([
                'aturan'  =>  $request->eaturan,
                'jenis_kuesioner'  =>  $request->ejenis_kuesioner,
                'updated_named'  =>  $request->ename_created,
                'updated_at'  =>  now(),
                'status'  =>  $request->estatus
            ]);
        return $editaturankuesioner;
    }
    public function hapus_aturankuesioner(Request $request)
    {
        $hapusaturankuesioner = DB::table('akd_aturan_kuesioner')->where('id', $request->id)->delete();
        return $hapusaturankuesioner;
    }
    // Aturan Input Nilai
    public function aturaninputnilai()
    {
        $aturaninputnilai = DB::select("SELECT * FROM akd_aturan_inputnilai order by id asc");
        return $aturaninputnilai;
    }
    public function simpan_aturaninputnilai(Request $request)
    {

        $simpanaturaninputnilai = DB::table('akd_aturan_inputnilai')->insert([
            'aturan'  =>  $request->aturan,
            'tgl_bataswaktu'  =>  $request->tgl_bataswaktu,
            'created_named'  =>  $request->name_created,
            'created_at'  =>  now(),
            'status'  =>  $request->status
        ]);
        return $simpanaturaninputnilai;
    }
    public function edit_aturaninputnilai(Request $request)
    {
        $editaturaninputnilai = DB::table('akd_aturan_inputnilai')
            ->where('id', $request->eid)
            ->update([
                'aturan'  =>  $request->eaturan,
                'tgl_bataswaktu'  =>  $request->etgl_bataswaktu,
                'updated_named'  =>  $request->ename_created,
                'updated_at'  =>  now(),
                'status'  =>  $request->estatus
            ]);
        return $editaturaninputnilai;
    }
    public function hapus_aturaninputnilai(Request $request)
    {
        $hapusaturaninputnilai = DB::table('akd_aturan_inputnilai')->where('id', $request->id)->delete();
        return $hapusaturaninputnilai;
    }
    // Kegiatan Akademik
    public function kegiatanakademik()
    {
        $kegiatanakademik = DB::select("SELECT * FROM akd_kegiatan where trash='0' order by kode_kegiatan asc");
        return $kegiatanakademik;
    }

    public function simpan_kegiatanakademik(Request $request)
    {

        $simpankegiatanakademik = DB::table('akd_kegiatan')->insert([
            'nama_kegiatan'  =>  $request->nama_kegiatan,
            'name_created'  =>  $request->name_created,
            'at_created'  =>  now(),
            'trash'  =>  $request->trash
        ]);
        return $simpankegiatanakademik;
    }

    public function edit_kegiatanakademik(Request $request)
    {
        $editkegiatanakademik = DB::table('akd_kegiatan')
            ->where('kode_kegiatan', $request->kode_kegiatan)
            ->update([
                'nama_kegiatan'  =>  $request->enama_kegiatan,
                'name_updated'  =>  $request->ename_created,
                'up_created'  =>  now(),
                'trash'  =>  $request->etrash
            ]);
        return $editkegiatanakademik;
    }

    public function hapus_kegiatanakademik(Request $request)
    {
        $hapuskegiatanakademik = DB::table('akd_kegiatan')->where('kode_kegiatan', $request->kode_kegiatan)->delete();
        return $hapuskegiatanakademik;
    }

    public function ubahstatus_kegiatanakademik(Request $request)
    {
        $ubahstatuskegiatanakademik = DB::table('akd_kegiatan')
            ->where('kode_kegiatan', $request->kode_kegiatan)
            ->update([
                'trash'  =>  $request->send_value
            ]);
        return $ubahstatuskegiatanakademik;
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
    public function edit_select_rps_matakuliah(Request $request)
    {
        $edit_select_rps_matakuliah = DB::select("SELECT * FROM akd_rps_matakuliah WHERE id_matakuliah='" . $request->eid_matakuliah . "' order by pertemuan asc");
        return $edit_select_rps_matakuliah;
    }
    public function edittampilpimpinan()
    {
        $edittampilpimpinan = DB::select("SELECT * FROM simpeg_pegawai WHERE kode_jenis='1' order by nama asc");
        return $edittampilpimpinan;
    }
    public function tampiljenjang()
    {
        $tampiljenjang = DB::select("SELECT * FROM akd_jenjang_pendidikan order by kode_jenjang_pendidikan asc");
        return $tampiljenjang;
    }

    public function simpan_fakultas(Request $request)
    {

        $simpan_fakultas = DB::table('akd_fakultas')->insert([
            'kode_fakultas'  =>  $request->kode_fakultas,
            'nama_fakultas'  =>  $request->nama_fakultas,
            'pimpinan'  =>  $request->pimpinan,
            'kode_jenjang_pendidikan'  =>  $request->kode_jenjang_pendidikan,
            'plt'  =>  $request->plt,
            'name_created'  =>  $request->name_created,
            'at_created'  =>  now(),
            'trash'  =>  $request->trash
        ]);
        return $simpan_fakultas;
    }

    public function edit_fakultas(Request $request)
    {
        $editfakultas = DB::table('akd_fakultas')
            ->where('id_fak', $request->id_fak)
            ->update([
                'kode_fakultas'  =>  $request->ekode_fakultas,
                'nama_fakultas'  =>  $request->enama_fakultas,
                'pimpinan'  =>  $request->editpimpinan,
                'name_updated'  =>  $request->ename_created,
                'up_created'  =>  now()
            ]);
        return $editfakultas;
    }

    public function hapus_fakultas(Request $request)
    {
        $hapusfakultas = DB::table('akd_fakultas')->where('id_fak', $request->id_fak)->delete();
        return $hapusfakultas;
    }

    public function ubahstatus_fakultas(Request $request)
    {
        $ubahstatusfakultas = DB::table('akd_fakultas')
            ->where('id_fak', $request->id_fak)
            ->update([
                'trash'  =>  '1'
            ]);
        return $ubahstatusfakultas;
    }
    // Program Studi
    public function programstudi()
    {
        $programstudi = DB::select("SELECT *, CONCAT_WS(' ', gelar_depan, b.nama,gelar_belakang) AS nama_lengkap_kaprodi FROM akd_program_studi a LEFT JOIN simpeg_pegawai b ON a.pimpinan_prodi=b.id JOIN akd_fakultas c ON a.kode_fakultas=c.kode_fakultas order by a.id_program_studi asc");
        return $programstudi;
    }
    public function tampilfakultas()
    {
        $tampilfakultas = DB::select("SELECT * FROM akd_fakultas order by kode_fakultas asc");
        return $tampilfakultas;
    }
    public function tampilgroupuser()
    {
        $tampilgroupuser = DB::table('group_user')
            ->whereNotIn('id_group', [2])
            ->orderBy('nm_module', 'asc')
            ->get();

        return $tampilgroupuser;
    }


    public function simpan_programstudi(Request $request)
    {

        $simpanprogramstudi = DB::table('akd_program_studi')->insert([
            'kode_program_studi'  =>  $request->kode_program_studi,
            'kode_prodi_forlab'  =>  $request->kode_prodi_forlab,
            'kode_fakultas'  =>  $request->kode_fakultas,
            'pimpinan_prodi'  =>  $request->pimpinan_prodi,
            'nama_program_studi'  =>  $request->nama_program_studi,
            'gelar'  =>  $request->gelar,
            'gelar_en'  =>  $request->gelar_en,
            'keterangan'  =>  $request->keterangan,
            'no_akreditasi'  =>  $request->no_akreditasi,
            'name_created'  =>  $request->name_created,
            'at_created'  =>  now()
        ]);
        return $simpanprogramstudi;
    }

    public function edit_programstudi(Request $request)
    {
        $editprogramstudi = DB::table('akd_program_studi')
            ->where('id_program_studi', $request->id_program_studi)
            ->update([
                'kode_program_studi'  =>  $request->ekode_program_studi,
                'kode_prodi_forlab'  =>  $request->ekode_prodi_forlab,
                'kode_fakultas'  =>  $request->ekode_fakultas,
                'pimpinan_prodi'  =>  $request->epimpinan_prodi,
                'nama_program_studi'  =>  $request->enama_program_studi,
                'gelar'  =>  $request->egelar,
                'gelar_en'  =>  $request->egelar_en,
                'keterangan'  =>  $request->eketerangan,
                'no_akreditasi'  =>  $request->eno_akreditasi,
                'name_updated'  =>  $request->ename_created,
                'up_created'  =>  now()
            ]);
        return $editprogramstudi;
    }

    public function hapus_programstudi(Request $request)
    {
        $hapusprogramstudi = DB::table('akd_program_studi')->where('id_program_studi', $request->id_program_studi)->delete();
        return $hapusprogramstudi;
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

    public function select_kurikulum(Request $request)
    {

        $select_kurikulum = DB::select("SELECT * FROM akd_kurikulum WHERE kode_prodi = '$request->kode_prodi'");

        if (!empty($select_kurikulum[0]->tahun_kurikulum)) {
            foreach ($select_kurikulum as $namaselect_kurikulum) {
                $select_kurikulumArray[] = array(
                    "id" => $namaselect_kurikulum->tahun_kurikulum,
                    "text" => $namaselect_kurikulum->tahun_kurikulum
                );
            }
        } else {
            $select_kurikulumArray[] = array(
                "id" => '',
                "text" => '',
            );
        }
        return response()->json(['data' => $select_kurikulumArray]);
        // return $select_kurikulum;
    }

    public function select_sifatmatakuliah()
    {

        $select_sifatmatakuliah = DB::select("SELECT * FROM akd_sifat_matakuliah");

        if (!empty($select_sifatmatakuliah[0]->nama_sifat_matakuliah)) {
            foreach ($select_sifatmatakuliah as $namaselect_sifatmatakuliah) {
                $select_sifatmatakuliahArray[] = array(
                    "id" => $namaselect_sifatmatakuliah->kode_sifat_matakuliah,
                    "text" => $namaselect_sifatmatakuliah->nama_sifat_matakuliah
                );
            }
        } else {
            $select_sifatmatakuliahArray[] = array(
                "id" => '',
                "text" => '',
            );
        }
        return response()->json(['data' => $select_sifatmatakuliahArray]);
        // return $select_sifatmatakuliah;
    }
    public function select_nilaimatakuliah()
    {

        $select_nilaimatakuliah = DB::select("SELECT * FROM akd_predikat_nilai_huruf ORDER BY mutu DESC");

        if (!empty($select_nilaimatakuliah[0]->nilai_huruf_akhir)) {
            foreach ($select_nilaimatakuliah as $namaselect_nilaimatakuliah) {
                $select_nilaimatakuliahArray[] = array(
                    "id" => $namaselect_nilaimatakuliah->mutu,
                    "text" => $namaselect_nilaimatakuliah->nilai_huruf_akhir
                );
            }
        } else {
            $select_nilaimatakuliahArray[] = array(
                "id" => '',
                "text" => '',
            );
        }
        return response()->json(['data' => $select_nilaimatakuliahArray]);
        // return $select_nilaimatakuliah;
    }
    public function insert_rpl(Request $request)
    {
        // Debugging 
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);
        // Gunakan nilai dari request jika session kosong 
        $sessionNama = $request->session_nama ?? session('nama');
        $simpanrplmhs = DB::table('akd_rpl_mahasiswa')->insert(['no_pendaftaran' => $request->no_pendaftaran, 'id_matakuliah' => $request->emakul, 'nilai' => $request->nilai, 'name_created' => $sessionNama, 'created_at' => now()]);

        return $simpanrplmhs;
    }
    public function insert_rpl_mahasiswa(Request $request)
    {
        // Debug session
        \Log::info('Session Nama:', [
            'nama' => session('nama'),
            'request_nama' => $request->session_nama
        ]);

        // Ambil name_created dari session / request
        $sessionNama = $request->session_nama ?? session('nama');

        // Ambil tahun_kurikulum dari akd_matakuliah
        $matakuliah = DB::table('akd_matakuliah')
            ->select('tahun_kurikulum')
            ->where('id_matakuliah', $request->emakul)
            ->first();

        // Insert ke akd_transkrip
        DB::table('akd_transkrip')->insert([
            'nim'             => $request->nim,
            'id_matakuliah'   => $request->emakul,
            'tahun_kurikulum' => $matakuliah->tahun_kurikulum,
            'nilai'           => $request->nilai,
            'name_created'    => $sessionNama,
            'created_at'      => now()
        ]);

        // Cari no_pendaftaran
        $camaba = DB::table('akd_mahasiswa as m')
            ->join('adm_camaba as c', 'm.no_pendaftaran', '=', 'c.no_pendaftaran')
            ->select('c.no_pendaftaran')
            ->where('m.nim', $request->nim)
            ->first();

        if ($camaba && $camaba->no_pendaftaran) {
            // Insert ke akd_rpl_mahasiswa
            DB::table('akd_rpl_mahasiswa')->insert([
                'no_pendaftaran'       => $camaba->no_pendaftaran,
                'id_matakuliah'        => $request->emakul,
                'nilai'                => $request->nilai,
                'id_matakuliah_konv'   => $request->kode_matakuliah,
                'nama_matakuliah_konv' => $request->nama_matakuliah_konversi,
                'sks_konv'             => $request->sks_konversi,
                'nilai_konv'           => $request->nilai_konversi,
                'name_created'         => $sessionNama,
                'created_at'           => now()
            ]);
        }
    }
    public function insert_rps_matakuliah(Request $request)
    {
        // Debug session
        \Log::info('Session Nama:', [
            'nama' => session('nama'),
            'request_nama' => $request->session_nama
        ]);

        // Ambil name_created dari session / request
        $sessionNama = $request->session_nama ?? session('nama');

        // Insert ke akd_rps_matakuliah
        DB::table('akd_rps_matakuliah')->insert([
            'id_matakuliah'        => $request->id_matakuliah,
            'pertemuan'                => $request->pertemuan,
            'deskripsi'           => $request->deskripsi,
            'name_created'         => $sessionNama,
            'created_at'           => now()
        ]);
    }
    public function tampilprogramstudi()
    {

        $tampilprogramstudi = DB::select("SELECT * FROM akd_program_studi order by kode_program_studi asc");

        return $tampilprogramstudi;
    }

    public function simpan_kurikulum(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $simpankurikulum = DB::table('akd_kurikulum')->insert([
            'tahun_kurikulum'  =>  $request->tahun_kurikulum,
            'kode_prodi'  =>  $request->kode_prodi,
            'date'  =>  $request->date,
            'name_created'  =>  $sessionNama,
            'at_created'  =>  now(),
            'trash'  =>  $request->trash
        ]);
        return $simpankurikulum;
    }

    public function edit_kurikulum(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editkurikulum = DB::table('akd_kurikulum')
            ->where('id_kurikulum', $request->id_kurikulum)
            ->update([
                'tahun_kurikulum'  =>  $request->etahun_kurikulum,
                'kode_prodi'  =>  $request->ekode_prodi,
                'date'  =>  $request->edate,
                'name_updated'  =>  $sessionNama,
                'up_created'  =>  now(),
                'trash'  =>  $request->etrash
            ]);
        return $editkurikulum;
    }

    public function hapus_kurikulum(Request $request)
    {
        $hapuskurikulum = DB::table('akd_kurikulum')->where('id_kurikulum', $request->id_kurikulum)->delete();
        return $hapuskurikulum;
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
        $kurikulum = DB::select("SELECT * FROM akd_kalender_akademik a JOIN akd_kegiatan b ON a.kode_kegiatan_akademik=b.kode_kegiatan ORDER BY a.id DESC");
        return $kurikulum;
    }
    public function tampilkegiatan()
    {
        $tampilkegiatan = DB::select("SELECT * FROM akd_kegiatan order by kode_kegiatan ASC");
        return $tampilkegiatan;
    }

    public function simpan_kalenderakademik(Request $request)
    {
        $kegiatan = DB::table('akd_kegiatan')->where('kode_kegiatan', '=', $request->kode_kegiatan_akademik)->first();
        $simpankalenderakademik = DB::table('akd_kalender_akademik')->insert([
            'kode_kegiatan_akademik'  =>  $request->kode_kegiatan_akademik,
            'nama_kegiatan'  =>  $kegiatan->nama_kegiatan,
            'tanggal_mulai'  =>  $request->tanggal1,
            'tanggal_akhir'  =>  $request->tanggal2,
            'tahun'  =>  $request->tahun,
            'semester'  =>  $request->semester,
            'background' => $request->background,
            'name_created'  =>  $request->name_created,
            'at_created'  =>  now()
        ]);
        return $simpankalenderakademik;
    }

    public function edit_kalenderakademik(Request $request)
    {
        // Ambil nama_kegiatan dari tabel akd_kegiatan berdasarkan kode_kegiatan
        $kegiatan = DB::table('akd_kegiatan')
            ->where('kode_kegiatan', $request->ekode_kegiatan_akademik)
            ->first();

        $nama_kegiatan = $kegiatan ? $kegiatan->nama_kegiatan : null;

        // Update kalender akademik
        $editkalenderakademik = DB::table('akd_kalender_akademik')
            ->where('id', $request->id_kalender)
            ->update([
                'kode_kegiatan_akademik'  => $request->ekode_kegiatan_akademik,
                'nama_kegiatan'           => $nama_kegiatan,
                'tanggal_mulai'           => $request->etanggal1,
                'tanggal_akhir'           => $request->etanggal2,
                'name_updated'            => $request->ename_created,
                'up_created'              => now()
            ]);

        return $editkalenderakademik;
    }

    public function hapus_kalenderakademik(Request $request)
    {
        $hapuskalenderakademik = DB::table('akd_kalender_akademik')->where('id', $request->id)->delete();
        return $hapuskalenderakademik;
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
        $matakuliah = DB::select("SELECT *,a.kode_program_studi AS kode_prodi FROM akd_matakuliah a JOIN akd_program_studi b ON a.kode_program_studi=b.kode_program_studi LEFT JOIN akd_predikat_nilai_huruf c ON a.bobot_nilai=c.mutu WHERE b.nama_program_studi LIKE '%" . $request->nama_program_studi . "%' ORDER BY a.id_matakuliah DESC");
        return $matakuliah;
    }

    public function simpan_matakuliah(Request $request)
    {
        if (count($request->kode_matakuliah) > 0) {
            foreach ($request->kode_matakuliah as $item => $v) {
                $simpanmatakuliah = DB::table('akd_matakuliah')->insert([
                    'tahun_kurikulum'  =>  $request->tahun_kurikulum[$item] ?? null,
                    'kode_matakuliah'  =>  $request->kode_matakuliah[$item] ?? null,
                    'nama_matakuliah'  =>  $request->nama_matakuliah[$item] ?? null,
                    'nama_matakuliah_inggris'  =>  $request->nama_matakuliah_inggris[$item] ?? null,
                    'min_sks' => !empty($request->min_sks[$item]) ? $request->min_sks[$item] : 0,
                    'sks_matakuliah'  =>  $request->sks_matakuliah[$item] ?? null,
                    'smt_matakuliah'  =>  $request->smt_matakuliah[$item] ?? null,
                    'bobot_nilai'  =>  $request->bobot_nilai[$item] ?? null,
                    'kode_sifat_matakuliah'  =>  $request->kode_sifat_matakuliah[$item] ?? null,
                    'kode_program_studi'  =>  $request->kode_prodi,
                    'kode_fakultas'  =>  $request->kode_fakultas
                ]);
            }
        }
        return $simpanmatakuliah;
    }


    public function edit_matakuliah(Request $request)
    {
        $editmakul = DB::table('akd_matakuliah')
            ->where('id_matakuliah', $request->eid_matakuliah)
            ->update([
                'tahun_kurikulum'  =>  $request->ekurikulum,
                'nama_matakuliah'  =>  $request->enama_matakuliah,
                'nama_matakuliah_inggris'  =>  $request->enama_matakuliah_inggris,
                'min_sks'  =>  $request->emin_sks,
                'sks_matakuliah'  =>  $request->esks_matakuliah,
                'smt_matakuliah'  =>  $request->esemester,
                'bobot_nilai'  =>  $request->ebobot_nilai,
                'kode_sifat_matakuliah'  =>  $request->esifatmatakuliah,
                'kode_matakuliah'  =>  $request->ekode_matakuliah,
                'kode_program_studi'  =>  $request->ekode_program_studi,
                'kode_fakultas'  =>  $request->ekode_fakultas,
                'name_updated'  =>  $request->ename_created
            ]);
        return $editmakul;
    }
    public function hapus_matakuliah(Request $request)
    {
        $hapusmatakuliah = DB::table('akd_matakuliah')->where('id_matakuliah', $request->id_matakuliah)->delete();
        return $hapusmatakuliah;
    }

    //Input Nilai Mahasiswa
    public function nilaimahasiswa(Request $request)
    {
        $thn = $request->tahunangkatan;
        $nilaimahasiswa = DB::select("SELECT * FROM akd_mahasiswa a LEFT JOIN adm_jalur_pmb b ON a.kode_jalur_pmb=b.kode_jalur_pmb LEFT JOIN akd_program_pendidikan c ON a.kode_program_pendidikan=c.kode_program_pendidikan LEFT JOIN akd_program_studi d ON a.kode_program_studi=d.kode_program_studi WHERE a.tahun_angkatan LIKE '%$thn%' ORDER BY a.nim DESC");
        return $nilaimahasiswa;
    }
    public function tampiltahunangkatan()
    {
        $tampiltahunangkatan = DB::select("SELECT tahun_angkatan FROM akd_mahasiswa WHERE lulus='0' group by tahun_angkatan order by tahun_angkatan desc");
        return $tampiltahunangkatan;
    }
    public function tampiltahunangkatan_all()
    {
        $tampiltahunangkatan = DB::select("SELECT tahun_angkatan FROM akd_mahasiswa WHERE tahun_angkatan IS NOT NULL AND tahun_angkatan <> '' AND tahun_angkatan <> '0000' GROUP BY tahun_angkatan ORDER BY tahun_angkatan desc");
        return $tampiltahunangkatan;
    }
    public function tampiltahunangkatanmaba()
    {
        $tampiltahunangkatan = DB::select("SELECT tahun AS tahun_angkatan FROM adm_camaba group by tahun order by tahun desc");
        return $tampiltahunangkatan;
    }
    public function tampiltahunakademik()
    {
        $tampiltahunakademik = DB::select("SELECT tahun,semester FROM akd_heregistrasi GROUP BY tahun,semester");
        return $tampiltahunakademik;
    }
    public function simpan_nilaimahasiswa(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);
        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        if (count($request->makul) > 0) {
            foreach ($request->makul as $item => $v) {
                $getID = DB::table('akd_penawaran_matakuliah')->insertGetId([
                    'tahun'  =>  $request->tahun[$item],
                    'semester'  =>  $request->semester[$item],
                    'id_matakuliah'  =>  $request->id_matakuliah[$item],
                    'tahun_kurikulum'  =>  $request->tahun_kurikulum[$item],
                    'sks_matakuliah'  =>  $request->sks_matakuliah[$item],
                    'smt_matakuliah'  =>  $request->smt_matakuliah[$item],
                    'kode_program_studi'  =>  $request->kode_program_studi[$item],
                    'kode_dosen'  =>  $request->kode_dosen[$item],
                    'name_created'  =>  $sessionNama
                ]);

                $getID = DB::table('akd_kelas_kuliah')->insert([
                    'id_tawar'  =>  $getID,
                    'nama_kelas'  =>  $request->semester[$item],
                    'hari'  =>  $request->id_matakuliah[$item],
                    'jam_mulai'  =>  $request->tahun_kurikulum[$item],
                    'jam_selesai'  =>  $request->sks_matakuliah[$item],
                    'kode_ruang'  =>  $request->smt_matakuliah[$item],
                    'kapasitas_ruang'  =>  $request->kode_program_studi[$item],
                    'kode_dosen'  =>  $request->kode_dosen[$item],
                    'name_created'  =>  $sessionNama
                ]);
            }
        }
    }

    // Dosen
    public function dosen()
    {
        $dosen = DB::select("SELECT *,simpeg_pegawai.id AS id_pegdosen, CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS dosen,
        kode_prodi, nama_program_studi, PASSWORD, akd_program_studi.kode_fakultas, dosen_wali
        FROM user_dosen
        INNER JOIN simpeg_pegawai ON user_dosen.id_pegawai = simpeg_pegawai.id
        INNER JOIN akd_program_studi ON akd_program_studi.kode_program_studi = simpeg_pegawai.kode_prodi
        LEFT JOIN akd_fakultas ON akd_fakultas.kode_fakultas = akd_program_studi.kode_fakultas
        INNER JOIN simpeg_jenis ON simpeg_jenis.id = simpeg_pegawai.kode_jenis
        LEFT JOIN mst_agama ON mst_agama.kode_agama = simpeg_pegawai.id_agama
        WHERE kode_jenis='1' ORDER BY dosen_wali DESC");
        return $dosen;
    }
    // Dosen
    public function listpassworddosen(Request $request)
    {
        $listpassworddosen = DB::select("SELECT *,simpeg_pegawai.id AS id_pegdosen, CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS dosen,
        kode_prodi, nama_program_studi, PASSWORD, akd_program_studi.kode_fakultas, dosen_wali
        FROM user_dosen
        INNER JOIN simpeg_pegawai ON user_dosen.id_pegawai = simpeg_pegawai.id
        INNER JOIN akd_program_studi ON akd_program_studi.kode_program_studi = simpeg_pegawai.kode_prodi
        LEFT JOIN akd_fakultas ON akd_fakultas.kode_fakultas = akd_program_studi.kode_fakultas
        INNER JOIN simpeg_jenis ON simpeg_jenis.id = simpeg_pegawai.kode_jenis
        LEFT JOIN mst_agama ON mst_agama.kode_agama = simpeg_pegawai.id_agama
        WHERE kode_jenis='1' AND akd_program_studi.nama_program_studi LIKE '%" . $request->nama_program_studi . "%' ORDER BY dosen_wali DESC");
        return $listpassworddosen;
    }
    public function edit_passworddosen(Request $request)
    {
        // Logging untuk debugging
        \Log::info('Session Nama:', [
            'nama' => session('nama'),
            'request_nama' => $request->session_nama
        ]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');

        // Pastikan id_pegdosen ada
        if (!$request->id_pegdosen) {
            return response()->json(['success' => false, 'message' => 'ID Pegawai/Dosen tidak ditemukan'], 400);
        }

        try {
            // Ambil data dosen berdasarkan id_pegdosen
            $user = DB::table('user_dosen')
                ->where('id_pegawai', $request->id_pegdosen)
                ->first();

            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Data user_dosen tidak ditemukan'], 404);
            }

            // Update password di tabel user_dosen
            DB::table('user_dosen')
                ->where('id_pegawai', $request->id_pegdosen)
                ->update([
                    'password'   => md5($request->epasswordbaru),
                    'name_updated' => $sessionNama,
                    'updated_at'   => now()
                ]);

            // Opsional: update kolom tracking di tabel simpeg_pegawai
            DB::table('simpeg_pegawai')
                ->where('id', $request->id_pegdosen)
                ->update([
                    'pass_dosen'   => md5($request->epasswordbaru)
                ]);

            return response()->json(['success' => true, 'message' => 'Password berhasil diupdate']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal update password: ' . $e->getMessage()]);
        }
    }


    public function edit_password_dosen(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $edit_password_dosen = DB::table('user_dosen')
            ->where('id_pegawai', $request->id_peg)
            ->update([
                'password'  =>  md5($request->epasswordbaru),
                'name_updated'  =>  $sessionNama
            ]);
        return $edit_password_dosen;
    }

    public function edit_password_dekanadmin(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $edit_password_dekanadmin = DB::table('user')
            ->where('username', $request->username)
            ->update([
                'pass'  =>  md5($request->password_baru),
                'name_updated'  =>  $sessionNama
            ]);
        return $edit_password_dekanadmin;
    }

    // Mahasiswa
    public function mahasiswa(Request $request)
    {
        $thn = $request->tahunangkatan;
        $prd = $request->nama_program_studi;
        $mahasiswa = DB::select("SELECT *,a.no_pendaftaran AS pendaftaran_mhs,a.tempat_lahir AS tempat_lahir_mhs,b.email AS email_mhs,b.nik AS nik_mhs,b.nisn AS nisn_mhs,
        o.nama AS dosen_wali_mhs,a.tanggal_lahir AS tanggal_lahir_mhs,a.alamat_asal AS alamat_asal_mhs,a.jenis_kelamin AS jk_mhs,c.nama_program_studi AS prodi_mhs,
        a.kode_agama AS agama_mhs,b.kode_provinsi AS provinsi_mhs,b.kode_kabupaten AS kabupaten_mhs,b.rt AS rt_mhs,b.rw AS rw_mhs,b.kode_pos AS kode_pos_mhs,
        b.alamat_asal AS alamat_mhs,
        n.id AS status_pernikahan,d.nama_provinsi AS nama_provinsi_mhs,h.nama AS nama_ayah,i.nama AS nama_ibu,h.rt AS rt_ayah,h.rw AS rw_ayah,h.kode_pos AS kode_pos_ayah,
        h.alamat AS alamat_ayah,l.pekerjaan_singkatan AS pekerjaan_ayah
                ,i.rt AS rt_ibu,i.rw AS rw_ibu,h.kode_agama AS agama_ayah,i.kode_agama AS agama_ibu,h.kode_jenjang_pendidikan AS jenjangpendidikan_ayah,
                i.kode_jenjang_pendidikan AS jenjangpendidikan_ibu,
                i.kode_pos AS kode_pos_ibu,i.alamat AS alamat_ibu,m.pekerjaan_singkatan AS pekerjaan_ibu,h.kode_jenis_pekerjaan AS kode_pekerjaan_ayah,i.kode_jenis_pekerjaan AS kode_pekerjaan_ibu,
                h.kode_penghasilan AS kode_penghasilan_ayah,i.kode_penghasilan AS kode_penghasilan_ibu,h.alamat AS alamat_ayah,i.alamat AS alamat_ibu FROM akd_mahasiswa a
                JOIN adm_camaba b ON a.no_pendaftaran=b.no_pendaftaran
                LEFT JOIN akd_program_studi c ON a.kode_program_studi=c.kode_program_studi
                LEFT JOIN adm_provinsi d ON b.kode_provinsi=d.kode_provinsi
                LEFT JOIN akd_fakultas e ON b.kode_fakultas=e.kode_fakultas
                LEFT JOIN mst_agama f ON b.kode_agama=f.kode_agama
                LEFT JOIN mst_jenis_kelamin mjk ON b.jenis_kelamin=mjk.kode_jenis_kelamin
                LEFT JOIN mst_kewarganegaraan g ON b.kode_kewarganegaraan=g.kode_kewarganegaraan
                LEFT JOIN adm_ortu_ayah h ON b.no_pendaftaran=h.no_pendaftaran
                LEFT JOIN adm_ortu_ibu i ON b.no_pendaftaran=i.no_pendaftaran
                LEFT JOIN adm_jalur_pmb j ON b.kode_jalur_pmb=j.kode_jalur_pmb
                LEFT JOIN akd_program_pendidikan k ON a.kode_program_pendidikan=k.kode_program_pendidikan
                LEFT JOIN mst_pekerjaan l ON h.kode_jenis_pekerjaan=l.pekerjaan_id
                LEFT JOIN mst_pekerjaan m ON i.kode_jenis_pekerjaan=m.pekerjaan_id
                LEFT JOIN mst_status_nikah n ON a.status_nikah=n.id
                LEFT JOIN simpeg_pegawai o ON a.id_dosen_wali=o.id
                WHERE a.tahun_angkatan LIKE '%$thn%' AND c.nama_program_studi='$prd' ORDER BY a.nim ASC -- and lulus='0'");
        return $mahasiswa;
    }
    // Mahasiswa
    public function aktivitas_akademik(Request $request)
    {
        $thn = $request->tahunangkatan;
        $prd = $request->nama_program_studi;

        $tahunSekarang = date('Y');
        $semesterSekarang = (date('n') >= 8 || date('n') <= 1) ? 1 : 2;

        $aktivitas_akademik = DB::select("SELECT
                mhs.nim,
                mhs.nama_mahasiswa,
                mhs.tahun_angkatan,
                o.nama AS dosen_wali_mhs,
                ps.nama_program_studi,
                CASE
                    WHEN mhs.lulus = 0 THEN 'Aktif'
                    WHEN mhs.lulus = 1 THEN 'Lulus'
                    WHEN mhs.lulus = 2 THEN 'Mengundurkan Diri'
                    WHEN mhs.lulus = 3 THEN 'Dikeluarkan'
                    ELSE 'Status Tidak Diketahui'
                END AS status_lulus,
                mhs.lulus AS stt_lulus,
                IFNULL(telp, '-') AS no_hp,

                -- Semester aktif sekarang
                ((:tahunNow - mhs.tahun_angkatan) * 2 + :smtNow) AS semester_ke,

                -- Total SKS yang sudah ditempuh
                SUM(krs.sks_ambil) AS total_sks_ditempuh,

                -- IPK (nilai rata-rata berbobot)
                (
                    SELECT
                        ROUND(SUM(pm.sks_matakuliah * dk.nilai_akhir_angka) /
                            NULLIF(SUM(pm.sks_matakuliah), 0), 2)
                    FROM
                        akd_detail_krs dk
                    JOIN akd_krs k ON dk.id_krs = k.id_krs
                    JOIN akd_heregistrasi h ON k.id_heregistrasi = h.id_heregistrasi
                    JOIN akd_kelas_kuliah kk ON dk.id_kelas = kk.id_kelas
                    JOIN akd_penawaran_matakuliah pm ON kk.id_tawar = pm.id_tawar
                    WHERE
                        h.nim = mhs.nim
                        AND dk.nilai_akhir_angka IS NOT NULL
                ) AS ipk

            FROM akd_heregistrasi h
            INNER JOIN akd_krs krs ON h.id_heregistrasi = krs.id_heregistrasi
            INNER JOIN akd_mahasiswa mhs ON h.nim = mhs.nim
            INNER JOIN akd_program_studi ps ON mhs.kode_program_studi = ps.kode_program_studi
            LEFT JOIN adm_camaba ac ON ac.no_pendaftaran = mhs.no_pendaftaran
            LEFT JOIN simpeg_pegawai o ON mhs.id_dosen_wali = o.id

            WHERE mhs.tahun_angkatan LIKE '%$thn%'
            AND ps.nama_program_studi LIKE '%$prd%'

            GROUP BY
                mhs.nim, mhs.nama_mahasiswa, mhs.tahun_angkatan,
                o.nama, ps.nama_program_studi, telp

            ORDER BY mhs.nim ASC
        ", [
            'tahunNow' => $tahunSekarang,
            'smtNow' => $semesterSekarang
        ]);

        return $aktivitas_akademik;
    }

    // Password Mahasiswa
    public function passwordmahasiswa(Request $request)
    {
        $thn = $request->tahunangkatan;
        $prd = $request->nama_program_studi;
        $passwordmahasiswa = DB::select("SELECT * FROM akd_mahasiswa a LEFT JOIN adm_camaba b ON a.no_pendaftaran=b.no_pendaftaran 
        JOIN akd_program_studi e ON a.kode_program_studi=e.kode_program_studi 
        WHERE a.tahun_angkatan LIKE '%$thn%' AND e.nama_program_studi LIKE '%$prd%' ORDER BY a.nim ASC");
        return $passwordmahasiswa;
    }

    public function edit_passwordmahasiswamhs(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editpasswordmahasiswamhs = DB::table('akd_mahasiswa')
            ->where('id_mhs', $request->id_mhs)
            ->update([
                'password_mhs'  =>  md5($request->eulangipassword),
                'name_updated'  =>  $sessionNama
            ]);
        return $editpasswordmahasiswamhs;
    }

    public function edit_passwordmahasiswaortu(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editpasswordmahasiswaortu = DB::table('akd_mahasiswa')
            ->where('id_mhs', $request->id_mhs1)
            ->update([
                'password_ortu'  =>  $request->eulangipasswordbaru1,
                'name_updated'  =>  $sessionNama,
                'updated_at' => now()
            ]);
        return $editpasswordmahasiswaortu;
    }
    public function ceknimterakhir(Request $request)
    {
        $ceknimterakhir = collect(DB::select("SELECT * FROM akd_mahasiswa WHERE kode_program_studi='" . $request->kode_program_studi . "' AND tahun_angkatan='" . $request->tahun_angkatan . "' ORDER BY SUBSTRING(nim,-3) DESC"))->first();
        return $ceknimterakhir;
    }
    // Registrasi
    public function registrasi(Request $request)
    {
        $thn = $request->tahunangkatan;
        $prd = $request->nama_program_studi;
        $keuangan = $request->status_keu;
        $registrasi = DB::select("SELECT e.id_mhs,a.status_keu,a.id_camaba,a.no_pendaftaran,a.tanggal_pendaftaran,e.nim,a.tahun,a.semester,e.tahun_kurikulum,e.tgl_registrasi,e.model_pembayaran,g.nama_program_pendidikan,a.nama_camaba,a.tempat_lahir,a.tanggal_lahir,c.kode_jalur_pmb,c.nama_jalur,b.kode_program_studi,b.nama_program_studi,g.status,e.lulus,e.nim,a.kode_program_pendidikan,e.semester AS smtmhs,e.tahun_angkatan,e.jenis_pembayaran FROM adm_camaba a
        LEFT JOIN akd_program_studi b ON a.kode_program_studi=b.kode_program_studi
        LEFT JOIN adm_jalur_pmb c ON a.kode_jalur_pmb=c.kode_jalur_pmb
        LEFT JOIN akd_program_pendidikan g ON a.kode_program_pendidikan=g.kode_program_pendidikan
        LEFT JOIN akd_mahasiswa e ON a.no_pendaftaran=e.no_pendaftaran WHERE a.tahun LIKE '%$thn%' AND b.nama_program_studi LIKE '%$prd%' AND a.status_keu LIKE '%$keuangan%' ORDER BY e.nim,a.id_camaba DESC
        ");
        return $registrasi;
    }

    public function edit_registrasi(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $no_pendft = $request->eno_pendaftaran;
        $tgl_reg = $request->etanggal_heregistrasi;
        $tgl_reg_f = date('Y-m-d', strtotime($tgl_reg));
        $nim = $request->enim;
        $program = $request->ekode_program_pendidikan;
        // $prodi = $_POST['prodi'];
        $kurikulum = $request->etahun_kurikulum;
        $mo_pemb = $request->emodel_pembayaran;
        // echo "$tgl_reg_f";
        $l_ex = DB::table("adm_camaba")->where('no_pendaftaran', $no_pendft)->first();
        $thn = $l_ex->tahun;
        $keg_pmb = $l_ex->gelombang_kegiatan_pmb;
        $semester = $l_ex->semester;
        $k_pmb = $l_ex->kode_jalur_pmb;
        $k_prodi = $program;
        $k_prostu = $l_ex->kode_program_studi;
        $tm_lhir = addslashes($l_ex->tempat_lahir);
        $tg_lhir = $l_ex->tanggal_lahir;
        $nm_cm = addslashes($l_ex->nama_camaba);
        $al_lkal = addslashes($l_ex->alamat_asal);
        $k_ag = $l_ex->kode_agama;
        // $s_bea = $l_ex->status_beasiswa;
        $j_kel = $l_ex->jenis_kelamin;
        $kode_fak = $l_ex->kode_fakultas;
        $pss_o = "up45";
        $passwd_ortu = md5($pss_o);
        $passwd_mhs = md5($pss_o);

        $num = DB::table("akd_mahasiswa")->where('nim', $nim)->count();
        if ($num > 0) {
            $editregistrasi = DB::table('akd_mahasiswa')
                ->where('no_pendaftaran', $request->eno_pendaftaran)
                ->update([
                    'nim'  =>  $request->enim,
                    'tahun_kurikulum'  =>  $request->etahun_kurikulum,
                    'model_pembayaran'  =>  $request->emodel_pembayaran,
                    'tgl_registrasi'  =>  $request->etanggal_heregistrasi,
                    'name_updated'  =>  $sessionNama,
                    'updated_at' => now()
                ]);
        } else {
            $editregistrasi = DB::statement("INSERT INTO akd_mahasiswa(nim,no_pendaftaran,tgl_registrasi,tahun_angkatan,semester,kode_jalur_pmb,kode_program_pendidikan,kode_program_studi,kode_fakultas,tempat_lahir,tanggal_lahir,nama_mahasiswa,alamat_asal,kode_agama,jenis_kelamin,tahun_kurikulum,password_ortu,password_mhs,model_pembayaran,name_created,trash)
            VALUES ('$nim','$no_pendft','$tgl_reg_f','$thn','$semester','$k_pmb','$k_prodi','$k_prostu','$kode_fak','$tm_lhir','$tg_lhir','$nm_cm','$al_lkal','$k_ag','$j_kel','$kurikulum','$passwd_ortu','$passwd_mhs','$mo_pemb','$sessionNama','1')");
        }

        return $editregistrasi;
    }
    // Her Registrasi
    public function herregistrasi(Request $request)
    {
        $tahun = $request->tahun;
        $smt = $request->semester;
        $thn = $request->tahunangkatan;
        $nama_prodinya = $request->nama_prodinya;
        $herregistrasi = DB::select("SELECT a.*,b.*,l.telp,l.email,c.id_heregistrasi,c.tanggal_heregistrasi,c.status_her,e.status,f.nama_jenis_her,f.kode_jenis_her,c.batas_sks,c.sks_ambil,c.tahunher,c.smther,ajp.nama_jalur AS jalur_pmb,(SELECT count(nim) as nim FROM keu_tagihan WHERE tahun='$tahun' AND semester='$smt' AND nama_biaya LIKE '%SPP%' AND STATUS='1' AND nim=a.nim) AS cekspptetap
        ,(SELECT nim FROM akd_dispensasi WHERE tahun='$tahun' AND semester='$smt' AND jenis='KRS' AND nim=a.nim LIMIT 1) AS cek_dispen FROM akd_mahasiswa a
        LEFT JOIN adm_camaba l ON l.no_pendaftaran=a.no_pendaftaran
        JOIN akd_program_studi b ON a.kode_program_studi=b.kode_program_studi
        JOIN akd_program_pendidikan e ON a.kode_program_pendidikan=e.kode_program_pendidikan
        LEFT JOIN (SELECT akd_heregistrasi.id_heregistrasi,akd_heregistrasi.tanggal_heregistrasi,akd_heregistrasi.status_her,akd_heregistrasi.nim,akd_heregistrasi.kode_jenis_her,g.batas_sks,g.sks_ambil,akd_heregistrasi.tahun as tahunher,akd_heregistrasi.semester as smther FROM akd_heregistrasi
        JOIN akd_krs g ON akd_heregistrasi.id_heregistrasi=g.id_heregistrasi WHERE tahun='$tahun' AND semester='$smt') c ON a.nim=c.nim
        -- LEFT JOIN (SELECT * FROM akd_dispensasi WHERE tahun='$tahun' AND semester='$smt' AND jenis='KRS') d ON a.nim=d.nim
        -- LEFT JOIN (SELECT * FROM keu_tagihan WHERE tahun='$tahun' AND semester='$smt' AND nama_biaya LIKE '%SPP%' AND status='1') mn ON a.nim=mn.nim
        LEFT JOIN akd_jenis_heregistrasi f ON c.kode_jenis_her=f.kode_jenis_her
        LEFT JOIN adm_jalur_pmb ajp ON l.kode_jalur_pmb=ajp.kode_jalur_pmb WHERE a.lulus='0' AND a.tahun_angkatan LIKE '%$thn%' AND b.nama_program_studi LIKE '%$nama_prodinya%' ORDER BY a.tahun_angkatan DESC");
        return $herregistrasi;
    }
    // Validasi Her Registrasi
    public function validasiherregistrasi(Request $request)
    {
        $tahun = $request->tahun;
        $smt = $request->semester;
        $thn = $request->tahunangkatan;
        $nama_prodinya = $request->nama_prodinya;
        $validasiherregistrasi = DB::select("SELECT a.*, b.*, l.telp, l.email,
    c.id_heregistrasi, c.tanggal_heregistrasi, c.status_her,
    e.status, f.nama_jenis_her, f.kode_jenis_her,
    c.batas_sks, c.sks_ambil, c.tahunher, c.smther,

    -- Cek apakah sudah bayar SPP
    (SELECT count(nim) FROM keu_tagihan
     WHERE tahun='$tahun' AND semester='$smt' AND nama_biaya LIKE '%SPP%' AND STATUS='1' AND nim=a.nim) AS cekspptetap,

    -- Cek apakah ada dispensasi
    (SELECT nim FROM akd_dispensasi
     WHERE tahun='$tahun' AND semester='$smt' AND jenis='KRS' AND nim=a.nim LIMIT 1) AS cek_dispen,

    -- Kolom virtual untuk urutan status
    CASE
        WHEN (( (SELECT count(nim) FROM keu_tagihan
                 WHERE tahun='$tahun' AND semester='$smt' AND nama_biaya LIKE '%SPP%' AND STATUS='1' AND nim=a.nim) != 0
                OR a.beasiswa = '1' )
             AND (c.batas_sks IS NULL OR c.batas_sks = ''))
            THEN 0 -- Belum Her Registrasi

        WHEN (( (SELECT count(nim) FROM keu_tagihan
                 WHERE tahun='$tahun' AND semester='$smt' AND nama_biaya LIKE '%SPP%' AND STATUS='1' AND nim=a.nim) = 0
                AND (SELECT nim FROM akd_dispensasi
                     WHERE tahun='$tahun' AND semester='$smt' AND jenis='KRS' AND nim=a.nim LIMIT 1) IS NULL))
            THEN 1 -- Belum Bayar SPP

        ELSE 2 -- Sudah Her Registrasi
    END AS status_urutan

FROM akd_mahasiswa a
LEFT JOIN adm_camaba l ON l.no_pendaftaran = a.no_pendaftaran
JOIN akd_program_studi b ON a.kode_program_studi = b.kode_program_studi
JOIN akd_program_pendidikan e ON a.kode_program_pendidikan = e.kode_program_pendidikan
LEFT JOIN (
    SELECT akd_heregistrasi.id_heregistrasi, akd_heregistrasi.tanggal_heregistrasi, akd_heregistrasi.status_her,
           akd_heregistrasi.nim, akd_heregistrasi.kode_jenis_her,
           g.batas_sks, g.sks_ambil, akd_heregistrasi.tahun AS tahunher, akd_heregistrasi.semester AS smther
    FROM akd_heregistrasi
    JOIN akd_krs g ON akd_heregistrasi.id_heregistrasi = g.id_heregistrasi
    WHERE tahun = '$tahun' AND semester = '$smt'
) c ON a.nim = c.nim
LEFT JOIN akd_jenis_heregistrasi f ON c.kode_jenis_her = f.kode_jenis_her
WHERE a.lulus = '0'
  AND a.tahun_angkatan LIKE '%$thn%'
  AND b.nama_program_studi LIKE '%$nama_prodinya%'

-- Urutkan: Belum Her Registrasi → Belum Bayar SPP → Sudah Her Registrasi
ORDER BY status_urutan ASC, a.tahun_angkatan DESC;
");
        return $validasiherregistrasi;
    }
    public function batassksher(Request $request)
    {
        $tahun = $request->tahun;
        $smt = $request->semester;
        $thn = $request->tahunangkatan;
        $no_induk = $request->nim;
        $batas_sks = 0;
        if ($smt == "1") {
            $tahun_sblm = $tahun - 1;
            $semester_sblm = 2;
        } else {
            $semester_sblm = 1;
            $tahun_sblm = $tahun;
        }

        if ($thn == date('Y')) {
            $batas_sks = 24;
        } else {
            $x_bs = DB::select("select akd_penawaran_matakuliah.sks_matakuliah, akd_detail_krs.nilai_akhir_angka from akd_krs,akd_detail_krs,akd_kelas_kuliah,akd_penawaran_matakuliah,akd_heregistrasi where akd_heregistrasi.nim = '$no_induk' and akd_krs.id_heregistrasi=akd_heregistrasi.id_heregistrasi and akd_krs.id_krs=akd_detail_krs.id_krs and akd_detail_krs.id_kelas=akd_kelas_kuliah.id_kelas and akd_kelas_kuliah.id_tawar=akd_penawaran_matakuliah.id_tawar and akd_heregistrasi.tahun = '$tahun_sblm' and akd_heregistrasi.semester = '$semester_sblm'");
            $nilai_akhir_ips = 0;
            $jml_sks_ips = 0;
            $jml_mutu_ips = 0;
            $ips = 0;
            $ips_f = 0;
            foreach ($x_bs as $d_bs) {
                $sks_ips = $d_bs->sks_matakuliah;
                $jml_sks_ips += $sks_ips;
                $nilai_angka = $d_bs->nilai_akhir_angka;
                $jml_mutu_ips += $nilai_angka;
                $nilai_ips = $sks_ips * $nilai_angka;
                $nilai_akhir_ips += $nilai_ips;
                $ips = $nilai_akhir_ips / $jml_sks_ips;
            }
            if ($ips == 0) {
                $ips_f = 0;
            } else {
                $ips_f = number_format($ips, 2);
            }

            if ($ips_f >= 3.00) {
                $batas_sks = 24;
            } elseif ($ips_f >= 2.50) {
                $batas_sks = 21;
            } elseif ($ips_f >= 2.00) {
                $batas_sks = 18;
            } elseif ($ips_f >= 1.50) {
                $batas_sks = 15;
            } else {
                $batas_sks = 12;
            }
        }
        return $batas_sks;
    }

    public function edit_herregistrasi(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editherregistrasi = DB::table('akd_heregistrasi')
            ->where('id_heregistrasi', $request->eid_heregistrasi)
            ->update([
                'kode_jenis_her'  =>  $request->enama_jenis_her,
                'name_updated'  =>  $sessionNama,
                'updated_at' => now()
            ]);
        $editherregistrasi1 = DB::table('akd_krs')
            ->where('id_heregistrasi', $request->eid_heregistrasi)
            ->update([
                'batas_sks'  =>  $request->ebatas_sks,
                'name_updated'  =>  $sessionNama,
                'updated_at' => now()
            ]);
        return $editherregistrasi1;
    }

    public function simpan_herregistrasi(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');

        $cekher = DB::table('akd_heregistrasi')->where('nim', $request->nim)->where('tahun', $request->tahun1)->where('semester', $request->semester1)->count();
        if ($cekher == 0) {
            $simpanheregistrasi = DB::table('akd_heregistrasi')->insert([
                'id_bayar'  =>  '1',
                'nim'  =>  $request->nim,
                'tahun'  =>  $request->tahun1,
                'semester'  =>  $request->semester1,
                'tanggal_heregistrasi'  =>  $request->tanggal_heregistrasi1,
                'kode_jenis_her'  =>  $request->nama_jenis_her,
                'status_her'  =>  '1',
                'name_created'  =>  $sessionNama,
                'krs'  => '0'
            ]);
            $last2 = DB::table('akd_heregistrasi')->orderBy('id_heregistrasi', 'DESC')->first();
            $simpanheregistrasi1 = DB::table('akd_krs')->insert([
                'id_heregistrasi'  =>  $last2->id_heregistrasi,
                'batas_sks'  =>  $request->batas_sks,
                'name_created'  =>  $sessionNama
            ]);
        } else {
            $simpanheregistrasi = false;
        }
        return $simpanheregistrasi;
    }
    // User

    public function simpan_user(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');

        // Ambil nama jabatan (nm_module) dari group_user
        $group = DB::table('group_user')
            ->where('id_group', $request->kode_group)
            ->select('nm_module')
            ->first();

        // Pastikan data group ditemukan
        $jabatan = $group ? $group->nm_module : null;

        // Insert ke tabel user
        $simpanuser = DB::table('user')->insert([
            'username'      => $request->username,
            'pass'          => md5($request->password),
            'nama'          => $request->nama,
            'nm_module'          => 'akd',
            'kode_fakultas' => $request->nama_fakultas,
            'kode_group'    => $request->kode_group,
            'input_date'    => now(),
            'last_update'   => now(),
            'created_at'    => now(),
            'jabatan'       => $jabatan,
            'aktif'       => 1
        ]);

        return $simpanuser;
    }

    public function edit_user(Request $request)
    {
        // Ambil nama jabatan (nm_module) dari group_user
        $group = DB::table('group_user')
            ->where('id_group', $request->ekode_group)
            ->select('nm_module')
            ->first();

        // Pastikan data group ditemukan
        $jabatan = $group ? $group->nm_module : null;

        $edituser = DB::table('user')
            ->where('id_user', $request->id_user)
            ->update([
                'username'  =>  $request->eusername,
                'nama'  =>  $request->enama,
                'kode_fakultas'  =>  $request->efakultas,
                'jabatan'       => $jabatan,
                'aktif'       => $request->eaktif,
                'last_update'       => now(),
                'updated_at'       => now()
            ]);
        return $edituser;
    }

    public function hapus_user(Request $request)
    {
        $hapususer = DB::table('user')->where('id_user', $request->id_user)->delete();
        return $hapususer;
    }

    public function ubahstatus_user(Request $request)
    {
        $ubahstatususer = DB::table('user')
            ->where('id_user', $request->id_user)
            ->update([
                'aktif'  =>  $request->send_value
            ]);
        return $ubahstatususer;
    }
    // Daftar Hadir Kuliah
    public function daftarhadirkuliah(Request $request)
    {
        $tahun = $request->tahun;
        $semester = $request->semester;
        $programstudi = $request->nama_program_studi;
        // $daftarhadirkuliah = DB::select("SELECT * FROM (
        //         SELECT 
        //             a.id_tawar,
        //             c.kode_matakuliah,
        //             c.nama_matakuliah,
        //             c.sks_matakuliah,
        //             b.nama_program_studi,
        //             d.id_kelas,
        //             d.nama_kelas,
        //             CONCAT_WS(' ', e.gelar_depan, e.nama, e.gelar_belakang) AS nama_dosen,
        //             CONCAT_WS(' ', h.gelar_depan, h.nama, h.gelar_belakang) AS nama_dosen2,

        //             -- jumlah peserta kelas (dengan konversi matakuliah)
        //             (
        //                 SELECT COUNT(dk.id_detail_krs)
        //                 FROM akd_detail_krs dk
        //                 JOIN akd_krs k ON dk.id_krs = k.id_krs
        //                 JOIN akd_heregistrasi hr ON k.id_heregistrasi = hr.id_heregistrasi
        //                 JOIN akd_mahasiswa mhs ON hr.nim = mhs.nim
        //                 JOIN akd_kelas_kuliah kk2 ON dk.id_kelas = kk2.id_kelas
        //                 JOIN akd_penawaran_matakuliah pm2 ON kk2.id_tawar = pm2.id_tawar
        //                 LEFT JOIN akd_konversi_matakuliah konv2 
        //                     ON pm2.id_matakuliah = konv2.id_matakuliah_lama
        //                     OR pm2.id_matakuliah = konv2.id_matakuliah_baru
        //                 WHERE (
        //                     pm2.id_matakuliah = a.id_matakuliah
        //                     OR pm2.id_matakuliah = (
        //                         SELECT k1.id_matakuliah_lama 
        //                         FROM akd_konversi_matakuliah k1 
        //                         WHERE k1.id_matakuliah_baru = a.id_matakuliah
        //                         LIMIT 1
        //                     )
        //                     OR pm2.id_matakuliah = (
        //                         SELECT k2.id_matakuliah_baru 
        //                         FROM akd_konversi_matakuliah k2 
        //                         WHERE k2.id_matakuliah_lama = a.id_matakuliah
        //                         LIMIT 1
        //                     )
        //                 )
        //                 AND hr.tahun = '$tahun'
        //                 AND hr.semester = '$semester'
        //             ) AS jmlhpsrta

        //         FROM akd_penawaran_matakuliah a
        //         JOIN akd_program_studi b ON a.kode_program_studi = b.kode_program_studi
        //         JOIN akd_matakuliah c ON c.id_matakuliah = a.id_matakuliah
        //         JOIN akd_kelas_kuliah d ON d.id_tawar = a.id_tawar
        //         LEFT JOIN simpeg_pegawai e ON e.id = a.kode_dosen
        //         LEFT JOIN simpeg_pegawai h ON h.id = a.kode_dosen2
        //         WHERE a.tahun = '" . $tahun . "' AND a.semester = '" . $semester . "'
        //         AND b.nama_program_studi LIKE '%" . $programstudi . "%'
        //     ) AS tbl1
        //     WHERE jmlhpsrta > 0");

        $daftarhadirkuliah = DB::select("SELECT * FROM (SELECT a.id_tawar,c.kode_matakuliah,c.nama_matakuliah,c.sks_matakuliah,b.nama_program_studi,d.id_kelas,d.nama_kelas,CONCAT_WS(' ', e.gelar_depan, e.nama,e.gelar_belakang) AS nama_dosen,CONCAT_WS(' ', h.gelar_depan, h.nama,h.gelar_belakang) AS nama_dosen2,(SELECT COUNT(id_detail_krs) AS jml FROM akd_detail_krs,akd_krs,akd_heregistrasi,akd_mahasiswa WHERE akd_detail_krs.id_kelas=d.id_kelas AND akd_detail_krs.id_krs=akd_krs.id_krs AND akd_krs.id_heregistrasi=akd_heregistrasi.id_heregistrasi AND akd_heregistrasi.tahun='$tahun' AND akd_heregistrasi.semester='$semester' AND akd_heregistrasi.nim=akd_mahasiswa.nim) AS jmlhpsrta FROM akd_penawaran_matakuliah a JOIN akd_program_studi b ON a.kode_program_studi=b.kode_program_studi
            JOIN akd_matakuliah c ON c.id_matakuliah=a.id_matakuliah
            JOIN akd_kelas_kuliah d ON d.id_tawar=a.id_tawar
            LEFT JOIN simpeg_pegawai e ON e.id=a.kode_dosen
            LEFT JOIN simpeg_pegawai h ON h.id=a.kode_dosen2 WHERE a.tahun='" . $tahun . "'
            AND a.semester ='" . $semester . "' AND b.nama_program_studi LIKE '%" . $programstudi . "%') AS tbl1 WHERE jmlhpsrta > 0 ");

        return $daftarhadirkuliah;
    }
    // Daftar Hadir Ujian
    public function daftarhadirujian(Request $request)
    {
        // $nim = $request->nim;
        $tahun = $request->tahun;
        $nama_program_studi = $request->nama_program_studi;
        $semester = $request->semester;
        if ($request->jabatan == 'Dekanat') {
            $daftarhadirujian = DB::select("SELECT kode_matakuliah, nama_matakuliah, nama_program_studi, nama_kelas, jumlah_peserta,
            CONCAT_WS(' ', simpeg_pegawai.gelar_depan, simpeg_pegawai.nama,simpeg_pegawai.gelar_belakang) AS nama_dosen,
            CONCAT_WS(' ', h.gelar_depan, h.nama,h.gelar_belakang) AS nama_dosen2 FROM akd_detail_krs
            JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas=akd_kelas_kuliah.id_kelas
            JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar=akd_penawaran_matakuliah.id_tawar
            LEFT JOIN simpeg_pegawai ON simpeg_pegawai.id = akd_penawaran_matakuliah.kode_dosen
            LEFT JOIN simpeg_pegawai h ON h.id=akd_penawaran_matakuliah.kode_dosen2
            JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah=akd_matakuliah.id_matakuliah
            JOIN akd_program_studi ON akd_penawaran_matakuliah.kode_program_studi=akd_program_studi.kode_program_studi
            WHERE akd_penawaran_matakuliah.tahun='" . $request->tahun . "' AND akd_penawaran_matakuliah.semester='" . $request->semester . "' AND akd_program_studi.kode_fakultas='" . $request->kode_fakultas . "' GROUP BY akd_detail_krs.id_kelas
            ");
        } else {
            $daftarhadirujian = DB::select("SELECT *,CONCAT_WS(' ', e.gelar_depan, e.nama,e.gelar_belakang) AS nama_dosen,CONCAT_WS(' ', h.gelar_depan, h.nama,h.gelar_belakang) AS nama_dosen2,(SELECT COUNT(nilai_akhir_huruf) AS nilai FROM akd_detail_krs aa WHERE d.id_kelas=aa.id_kelas) AS jumlah_nilai,(SELECT COUNT(nilai_uts) AS nilai FROM akd_detail_krs aa WHERE d.id_kelas=aa.id_kelas) AS jumlah_nilaiuts FROM akd_penawaran_matakuliah a JOIN akd_program_studi b ON a.kode_program_studi=b.kode_program_studi
            JOIN akd_matakuliah c ON c.id_matakuliah=a.id_matakuliah
            JOIN akd_kelas_kuliah d ON d.id_tawar=a.id_tawar
            LEFT JOIN simpeg_pegawai e ON e.id=a.kode_dosen
            LEFT JOIN simpeg_pegawai h ON h.id=a.kode_dosen2
            JOIN akd_kelas_kuliah f ON f.id_tawar=a.id_tawar WHERE a.tahun LIKE '%" . $tahun . "%'
            AND a.semester LIKE '%" . $semester . "%' AND b.nama_program_studi LIKE '%" . $nama_program_studi . "%'");
        }
        return $daftarhadirujian;
    }
    // Kartu Ujian
    public function kartuujian(Request $request)
    {
        $tahun = $request->tahun;
        $semester = $request->semester;
        $thn = $request->tahun_angkatan;
        $kartuujian = DB::select("SELECT * FROM akd_mahasiswa a
        JOIN akd_heregistrasi b ON b.nim=a.nim
        LEFT JOIN akd_program_pendidikan c ON c.kode_program_pendidikan=a.kode_program_pendidikan
        JOIN akd_program_studi d ON d.kode_program_studi=a.kode_program_studi WHERE b.tahun LIKE '%$tahun%' AND b.semester='$semester' AND a.tahun_angkatan LIKE '%$thn%'
         AND b.krs='1'");
        return $kartuujian;
    }
    public function dropdown_angkatan()
    {
        $dropdown_angkatan = DB::select("SELECT tahun_angkatan FROM akd_mahasiswa GROUP BY tahun_angkatan DESC");
        return $dropdown_angkatan;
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
        LEFT JOIN akd_program_studi d ON d.kode_program_studi=a.kode_program_studi WHERE b.tahun LIKE '%$tahun%' AND b.semester='$semester' AND a.tahun_angkatan LIKE '%$thn%'");
        return $hasilstudi;
    }
    // Dosen Wali
    public function dosenwali()
    {
        $dosenwali = DB::select("SELECT id_userpeg, id_pegawai, email_login, nidn, CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS dosen,
        kode_prodi, nama_program_studi, password, akd_program_studi.kode_fakultas, dosen_wali
        FROM user_dosen
        INNER JOIN simpeg_pegawai ON user_dosen.id_pegawai = simpeg_pegawai.id
        INNER JOIN akd_program_studi ON akd_program_studi.kode_program_studi = simpeg_pegawai.kode_prodi
        INNER JOIN akd_fakultas ON akd_fakultas.kode_fakultas = akd_program_studi.kode_fakultas
        WHERE dosen_wali='1' ORDER BY dosen_wali DESC");
        return $dosenwali;
    }


    public function edit_dosenwali(Request $request)
    {
        $editdosenwali = DB::table('akd_mahasiswa')
            ->where('nim', $request->nim)
            ->update([
                'status_wali'  =>  '0'
            ]);
        return $editdosenwali;
    }
    //Laporan Her registrasi

    public function lapherregistrasi(Request $request)
    {
        $pecah = explode("|", $request->tahunakademik);
        $thn = $pecah[0];
        $smt = $pecah[1];
        $lapherregistrasi = DB::select("SELECT * FROM akd_heregistrasi a JOIN akd_mahasiswa b ON a.nim=b.nim JOIN akd_program_studi c ON b.kode_program_studi=c.kode_program_studi where
        a.tahun='" . $thn . "' and
        a.semester='" . $smt . "' and
        a.kode_jenis_her='1'");
        return $lapherregistrasi;
    }
    public function dropdown_akademik()
    {
        $dropdown_akademik = DB::select("SELECT tahun FROM akd_heregistrasi GROUP BY tahun DESC");
        return $dropdown_akademik;
    }
    public function kewarganegaraan()
    {
        $kewarganegaraan = DB::select("SELECT tahun FROM akd_heregistrasi GROUP BY tahun DESC");
        return $kewarganegaraan;
    }
    //Dispensasi
    public function dispensasi(Request $request)
    {
        $pecah = explode("|", $request->tahunakademik);
        $thn = $pecah[0];
        $smt = $pecah[1];
        $dispensasi = DB::select("SELECT * FROM akd_dispensasi a JOIN akd_mahasiswa b ON a.nim=b.nim JOIN akd_program_studi c ON b.kode_program_studi=c.kode_program_studi where
        a.tahun='" . $thn . "' and
        a.semester='" . $smt . "'");
        return $dispensasi;
    }
    public function lap_ipk_Mahasiswa_detail(Request $request)
    {
        $kode_program_studi = $request->kode_program_studi;
        $tahun_aktif = $request->tahun;
        $semester_aktif = $request->semester;

        $start = $request->get('start', 0);
        $length = $request->get('length', 10);
        $search = $request->get('search')['value'] ?? null;

        // Ambil mahasiswa aktif
        $mahasiswaQuery = DB::table('akd_mahasiswa')
            ->where('lulus', 0)
            ->where('kode_program_studi', $kode_program_studi);

        if (!empty($search)) {
            $mahasiswaQuery->where(function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                    ->orWhere('nama_mahasiswa', 'like', "%{$search}%");
            });
        }

        $totalData = $mahasiswaQuery->count();

        $mahasiswa = $mahasiswaQuery->orderBy('nim', 'asc')
            ->offset($start)->limit($length)->get();

        $json = [];

        foreach ($mahasiswa as $m) {
            $nim = $m->nim;

            // 🔹 Ambil tahun & semester terakhir dari heregistrasi (agar relevan)
            $lastHer = DB::table('akd_heregistrasi')
                ->where('nim', $nim)
                ->orderByDesc('tahun')
                ->orderByDesc('semester')
                ->first();

            // Jika gak ada heregistrasi, skip
            if (!$lastHer) {
                $json[] = [
                    'nim' => $nim,
                    'nama' => $m->nama_mahasiswa,
                    'ips' => 0,
                    'sksjumips' => 0,
                    'ipk' => 0,
                    'sksjum' => 0
                ];
                continue;
            }

            // 🔹 IPK - semua nilai selain E/0
            $lap_ipk = DB::select("
            SELECT 
                t.id_matakuliah,
                m.sks_matakuliah,
                MAX(p.mutu) AS mutu_tertinggi
            FROM akd_transkrip t
            JOIN akd_matakuliah m 
                ON t.id_matakuliah = m.id_matakuliah 
                AND t.tahun_kurikulum = m.tahun_kurikulum
            JOIN akd_predikat_nilai_huruf p 
                ON t.nilai = p.nilai_huruf_akhir
            WHERE t.nim = ?
              AND (p.nilai_huruf_akhir <> 'E' AND p.mutu > 0)
            GROUP BY t.id_matakuliah, m.sks_matakuliah
        ", [$nim]);

            $total_ipk = 0;
            $sks_jum_ipk = 0;
            foreach ($lap_ipk as $r) {
                $total_ipk += ($r->mutu_tertinggi * $r->sks_matakuliah);
                $sks_jum_ipk += $r->sks_matakuliah;
            }
            $ipk = round($sks_jum_ipk ? ($total_ipk / $sks_jum_ipk) : 0, 2);

            // 🔹 IPS - hanya nilai yang muncul setelah periode sebelumnya
            // Ambil tahun & semester sebelumnya (jika ada)
            $prevHer = DB::table('akd_heregistrasi')
                ->where('nim', $nim)
                ->where(function ($q) use ($lastHer) {
                    $q->where('tahun', '<', $lastHer->tahun)
                        ->orWhere(function ($q2) use ($lastHer) {
                            $q2->where('tahun', $lastHer->tahun)
                                ->where('semester', '<', $lastHer->semester);
                        });
                })
                ->orderByDesc('tahun')
                ->orderByDesc('semester')
                ->first();

            // Ambil semua nilai transkrip baru (setelah periode sebelumnya)
            // Jika tidak ada data sebelumnya, semua dianggap semester aktif pertama
            $lap_ips = DB::select("
            SELECT 
                t.id_matakuliah,
                m.sks_matakuliah,
                MAX(p.mutu) AS mutu_tertinggi
            FROM akd_transkrip t
            JOIN akd_matakuliah m 
                ON t.id_matakuliah = m.id_matakuliah 
                AND t.tahun_kurikulum = m.tahun_kurikulum
            JOIN akd_predikat_nilai_huruf p 
                ON t.nilai = p.nilai_huruf_akhir
            WHERE t.nim = ?
              AND (p.nilai_huruf_akhir <> 'E' AND p.mutu > 0)
              AND t.created_at BETWEEN ? AND ?
            GROUP BY t.id_matakuliah, m.sks_matakuliah
        ", [
                $nim,
                $prevHer ? $prevHer->tanggal_heregistrasi : '2000-01-01',
                $lastHer->tanggal_heregistrasi
            ]);

            $total_ips = 0;
            $sks_jum_ips = 0;
            foreach ($lap_ips as $r) {
                $total_ips += ($r->mutu_tertinggi * $r->sks_matakuliah);
                $sks_jum_ips += $r->sks_matakuliah;
            }
            $ips = round($sks_jum_ips ? ($total_ips / $sks_jum_ips) : 0, 2);

            // 🔹 Tambahkan hasil
            $json[] = [
                'nim' => $nim,
                'nama' => $m->nama_mahasiswa,
                'ips' => $ips,
                'sksjumips' => $sks_jum_ips,
                'ipk' => $ipk,
                'sksjum' => $sks_jum_ipk
            ];
        }

        return response()->json([
            'draw' => intval($request->get('draw')),
            'recordsTotal' => $totalData,
            'recordsFiltered' => $totalData,
            'data' => $json
        ]);
    }

    public function laporan_terancam_do(Request $request)
    {
        $tahun = $request->tahun;
        $semester = $request->semester;

        if (!$tahun || !$semester) {
            return [];
        }

        // Periode akademik: Ganjil (semester 1) Juli-Des, Genap (semester 2) Jan-Jun
        $periodeStart = ((int) $semester === 1)
            ? $tahun . '-07-01'
            : $tahun . '-01-01';
        $periodeEnd = ((int) $semester === 1)
            ? $tahun . '-12-31'
            : $tahun . '-06-30';

        $sql = "
            SELECT
                m.nim,
                m.nama_mahasiswa,
                ps.nama_program_studi,
                m.tahun_angkatan,
                CONCAT_WS(' ', dp.gelar_depan, dp.nama, dp.gelar_belakang) AS dosen_pembimbing_akademik,
                COALESCE(
                    c.tanggal_diterima,
                    c.tanggal_pendaftaran,
                    m.tgl_registrasi,
                    STR_TO_DATE(CONCAT(
                        CASE
                            WHEN m.tahun_angkatan IS NULL OR m.tahun_angkatan = '' THEN NULL
                            WHEN LENGTH(m.tahun_angkatan) = 2 THEN
                                CASE
                                    WHEN CAST(m.tahun_angkatan AS UNSIGNED) >= 90 THEN CONCAT('19', m.tahun_angkatan)
                                    ELSE CONCAT('20', m.tahun_angkatan)
                                END
                            WHEN LENGTH(m.tahun_angkatan) = 4 THEN m.tahun_angkatan
                            ELSE LEFT(m.tahun_angkatan, 4)
                        END, '-07-01'
                    ), '%Y-%m-%d')
                ) AS tanggal_diterima,
                IFNULL(cuti.cuti_semester, 0) AS total_cuti_semester,
                m.lulus,
                CASE
                    WHEN m.lulus = '0' THEN 'Aktif'
                    WHEN m.lulus = '2' THEN 'Mengundurkan Diri'
                    ELSE 'Tidak Aktif'
                END AS status_mahasiswa,
                DATE_ADD(
                    COALESCE(
                        c.tanggal_diterima,
                        c.tanggal_pendaftaran,
                        m.tgl_registrasi,
                        STR_TO_DATE(CONCAT(
                            CASE
                                WHEN m.tahun_angkatan IS NULL OR m.tahun_angkatan = '' THEN NULL
                                WHEN LENGTH(m.tahun_angkatan) = 2 THEN
                                    CASE
                                        WHEN CAST(m.tahun_angkatan AS UNSIGNED) >= 90 THEN CONCAT('19', m.tahun_angkatan)
                                        ELSE CONCAT('20', m.tahun_angkatan)
                                    END
                                WHEN LENGTH(m.tahun_angkatan) = 4 THEN m.tahun_angkatan
                                ELSE LEFT(m.tahun_angkatan, 4)
                            END, '-07-01'
                        ), '%Y-%m-%d')
                    ),
                    INTERVAL (72 + IFNULL(cuti.cuti_semester, 0) * 6) MONTH
                ) AS batas_awal_terancam,
                DATE_ADD(
                    COALESCE(
                        c.tanggal_diterima,
                        c.tanggal_pendaftaran,
                        m.tgl_registrasi,
                        STR_TO_DATE(CONCAT(
                            CASE
                                WHEN m.tahun_angkatan IS NULL OR m.tahun_angkatan = '' THEN NULL
                                WHEN LENGTH(m.tahun_angkatan) = 2 THEN
                                    CASE
                                        WHEN CAST(m.tahun_angkatan AS UNSIGNED) >= 90 THEN CONCAT('19', m.tahun_angkatan)
                                        ELSE CONCAT('20', m.tahun_angkatan)
                                    END
                                WHEN LENGTH(m.tahun_angkatan) = 4 THEN m.tahun_angkatan
                                ELSE LEFT(m.tahun_angkatan, 4)
                            END, '-07-01'
                        ), '%Y-%m-%d')
                    ),
                    INTERVAL (84 + IFNULL(cuti.cuti_semester, 0) * 6) MONTH
                ) AS batas_akhir_studi
            FROM akd_mahasiswa m
            LEFT JOIN adm_camaba c ON c.no_pendaftaran = m.no_pendaftaran
            LEFT JOIN akd_program_studi ps ON ps.kode_program_studi = m.kode_program_studi
            LEFT JOIN simpeg_pegawai dp ON dp.id = m.id_dosen_wali
            LEFT JOIN (
                SELECT nim, COUNT(DISTINCT CONCAT(tahun_akademik, '-', semester)) AS cuti_semester
                FROM akd_detail_cuti_mahasiswa
                WHERE status_validasi LIKE 'Diterima%'
                GROUP BY nim
            ) cuti ON cuti.nim = m.nim
            WHERE m.lulus = '0'
              AND COALESCE(
                    c.tanggal_diterima,
                    c.tanggal_pendaftaran,
                    m.tgl_registrasi,
                    STR_TO_DATE(CONCAT(
                        CASE
                            WHEN m.tahun_angkatan IS NULL OR m.tahun_angkatan = '' THEN NULL
                            WHEN LENGTH(m.tahun_angkatan) = 2 THEN
                                CASE
                                    WHEN CAST(m.tahun_angkatan AS UNSIGNED) >= 90 THEN CONCAT('19', m.tahun_angkatan)
                                    ELSE CONCAT('20', m.tahun_angkatan)
                                END
                            WHEN LENGTH(m.tahun_angkatan) = 4 THEN m.tahun_angkatan
                            ELSE LEFT(m.tahun_angkatan, 4)
                        END, '-07-01'
                    ), '%Y-%m-%d')
                  ) IS NOT NULL
              AND DATE_ADD(
                    COALESCE(
                        c.tanggal_diterima,
                        c.tanggal_pendaftaran,
                        m.tgl_registrasi,
                        STR_TO_DATE(CONCAT(
                            CASE
                                WHEN m.tahun_angkatan IS NULL OR m.tahun_angkatan = '' THEN NULL
                                WHEN LENGTH(m.tahun_angkatan) = 2 THEN
                                    CASE
                                        WHEN CAST(m.tahun_angkatan AS UNSIGNED) >= 90 THEN CONCAT('19', m.tahun_angkatan)
                                        ELSE CONCAT('20', m.tahun_angkatan)
                                    END
                                WHEN LENGTH(m.tahun_angkatan) = 4 THEN m.tahun_angkatan
                                ELSE LEFT(m.tahun_angkatan, 4)
                            END, '-07-01'
                        ), '%Y-%m-%d')
                    ),
                    INTERVAL (72 + IFNULL(cuti.cuti_semester, 0) * 6) MONTH
                  ) <= ?
              AND DATE_ADD(
                    COALESCE(
                        c.tanggal_diterima,
                        c.tanggal_pendaftaran,
                        m.tgl_registrasi,
                        STR_TO_DATE(CONCAT(
                            CASE
                                WHEN m.tahun_angkatan IS NULL OR m.tahun_angkatan = '' THEN NULL
                                WHEN LENGTH(m.tahun_angkatan) = 2 THEN
                                    CASE
                                        WHEN CAST(m.tahun_angkatan AS UNSIGNED) >= 90 THEN CONCAT('19', m.tahun_angkatan)
                                        ELSE CONCAT('20', m.tahun_angkatan)
                                    END
                                WHEN LENGTH(m.tahun_angkatan) = 4 THEN m.tahun_angkatan
                                ELSE LEFT(m.tahun_angkatan, 4)
                            END, '-07-01'
                        ), '%Y-%m-%d')
                    ),
                    INTERVAL (84 + IFNULL(cuti.cuti_semester, 0) * 6) MONTH
                  ) >= ?
            ORDER BY COALESCE(
                c.tanggal_diterima,
                c.tanggal_pendaftaran,
                m.tgl_registrasi,
                STR_TO_DATE(CONCAT(
                    CASE
                        WHEN m.tahun_angkatan IS NULL OR m.tahun_angkatan = '' THEN NULL
                        WHEN LENGTH(m.tahun_angkatan) = 2 THEN
                            CASE
                                WHEN CAST(m.tahun_angkatan AS UNSIGNED) >= 90 THEN CONCAT('19', m.tahun_angkatan)
                                ELSE CONCAT('20', m.tahun_angkatan)
                            END
                        WHEN LENGTH(m.tahun_angkatan) = 4 THEN m.tahun_angkatan
                        ELSE LEFT(m.tahun_angkatan, 4)
                    END, '-07-01'
                ), '%Y-%m-%d')
            ) ASC
        ";

        return DB::select($sql, [$periodeEnd, $periodeStart]);
    }


    public function lap_ipk_Mahasiswa_detail1(Request $request)
    {
        $kode_program_studi = $request->kode_program_studi;
        $tahun = $request->tahun;
        $semester = $request->semester;

        // $lap_ipk_Mahasiswa_detail = DB::select("SELECT * FROM akd_mahasiswa,akd_heregistrasi,akd_krs WHERE akd_mahasiswa.kode_program_studi='" . $kode_program_studi . "'
        // AND akd_heregistrasi.tahun='2019' AND akd_heregistrasi.semester='2' AND akd_mahasiswa.nim=akd_heregistrasi.nim
        // AND akd_heregistrasi.id_heregistrasi=akd_krs.id_heregistrasi AND akd_krs.waktu_krs IS NOT NULL ORDER BY akd_mahasiswa.nim ASC");
        $lap_ipk_Mahasiswa = DB::table('akd_mahasiswa')->where('lulus', '=', '0')->where('kode_program_studi', '=', $kode_program_studi);



        foreach ($lap_ipk_Mahasiswa->get() as $row) {
            $nimnya = $row->nim;
            $lap_ipk = DB::select("SELECT akd_matakuliah.sks_matakuliah,akd_transkrip.nim,MIN(akd_transkrip.nilai) AS nilai
            FROM akd_transkrip JOIN akd_matakuliah ON akd_transkrip.id_matakuliah=akd_matakuliah.id_matakuliah WHERE akd_transkrip.nim='$nimnya'
            GROUP BY akd_matakuliah.id_matakuliah ORDER BY akd_transkrip.id_matakuliah ASC");

            $sksjum = 0;
            $total = 0;

            foreach ($lap_ipk as $row2) {
                $nilaangka = DB::table('akd_predikat_nilai_huruf')->where('nilai_huruf_akhir', '=', $row2->nilai)->first();
                $sksjum = $sksjum + $row2->sks_matakuliah;
                $total = $total + ($nilaangka->mutu * $row2->sks_matakuliah);
            }
            $ipk = round((intval($total) / intval($sksjum == 0 ? 1 : $sksjum)), 2);
            // $ipk = intval($total);


            //ips hitung
            $sksjumips = 0;
            $totalips = 0;
            $lap_ips = DB::select("SELECT a.nilai_akhir_angka ,g.sks_matakuliah
            FROM akd_detail_krs a JOIN akd_krs b JOIN akd_heregistrasi c JOIN akd_kelas_kuliah d JOIN akd_penawaran_matakuliah e JOIN akd_matakuliah g
            WHERE a.id_krs=b.id_krs AND b.id_heregistrasi=c.id_heregistrasi AND a.id_kelas=d.id_kelas AND d.id_tawar=e.id_tawar AND e.id_matakuliah=g.id_matakuliah AND c.nim='$nimnya' AND c.tahun='" . $tahun . "' AND c.semester='" . $semester . "'");
            foreach ($lap_ips as $row22) {
                $totalips = $totalips + ($row22->nilai_akhir_angka * $row2->sks_matakuliah);
                $sksjumips = $sksjum + $row22->sks_matakuliah;
            }
            $ips = round((intval($totalips) / intval($sksjumips == 0 ? 1 : $sksjumips)), 2);
            $json[] = ["nim" => $row->nim, "nama" => $row->nama_mahasiswa, "sksjum" => $sksjum, "tot" => $total, "ipk" => $ipk, "sksjumips" => $sksjumips, "totips" => $totalips, "ips" => $ips];
        }
        if ($lap_ipk_Mahasiswa->count() > 0) {
            $hasil['data'] = $json;
        } else {
            $hasil['data'] = [];
        }

        return $hasil;
        // $kode_program_studi = $request->kode_program_studi;

        // $lap_ipk_Mahasiswa_detail = DB::select("SELECT * FROM akd_mahasiswa WHERE akd_mahasiswa.kode_program_studi='" . $kode_program_studi . "'
        // AND akd_mahasiswa.lulus='0' ORDER BY akd_mahasiswa.nim DESC");

        // return $lap_ipk_Mahasiswa_detail;
    }
    //Form Input Calon Mahasiswa
    public function forminputcamaba(Request $request)
    {
        $kode_program_studi = $request->kode_program_studi;
        $forminputcamaba = DB::select("SELECT * FROM akd_mahasiswa,akd_heregistrasi,akd_krs where akd_mahasiswa.kode_program_studi='" . $kode_program_studi . "' and akd_heregistrasi.tahun='2022' and akd_heregistrasi.semester='1' and akd_mahasiswa.nim=akd_heregistrasi.nim and akd_heregistrasi.id_heregistrasi=akd_krs.id_heregistrasi and akd_krs.waktu_krs is not null ORDER BY akd_mahasiswa.nim ASC");
        return $forminputcamaba;
    }
    // Transkip Nilai
    public function transkipnilai(Request $request)
    {
        $thn = $request->tahunangkatan;
        $transkipnilai = DB::select("SELECT * FROM (SELECT DISTINCT akd_transkrip.nim AS nim,akd_mahasiswa.nama_mahasiswa AS nama_mahasiswa,akd_program_pendidikan.nama_program_pendidikan,akd_program_studi.nama_program_studi
        FROM akd_mahasiswa JOIN akd_transkrip ON akd_mahasiswa.nim=akd_transkrip.nim LEFT JOIN akd_program_pendidikan ON akd_mahasiswa.kode_program_pendidikan=akd_program_pendidikan.kode_program_pendidikan JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi=akd_program_studi.kode_program_studi WHERE akd_mahasiswa.nim=akd_transkrip.nim AND akd_mahasiswa.tahun_angkatan='" . $thn . "') AS nilaimahasiswa");
        return $transkipnilai;
    }
    // Transkip ICT
    public function transkipict(Request $request)
    {
        $thn = $request->tahunangkatan;
        $filterTahun = '';
        if (!empty($thn)) {
            $filterTahun = " AND m.tahun_angkatan='" . $thn . "'";
        }
        $transkipict = DB::select("SELECT * FROM (SELECT DISTINCT hr.nim AS nim,m.nama_mahasiswa AS nama_mahasiswa,akd_program_pendidikan.nama_program_pendidikan,akd_program_studi.nama_program_studi
        FROM akd_detail_krs a
        JOIN akd_krs k ON a.id_krs = k.id_krs
        JOIN akd_heregistrasi hr ON k.id_heregistrasi = hr.id_heregistrasi
        JOIN akd_mahasiswa m ON m.nim = hr.nim
        LEFT JOIN akd_program_pendidikan ON m.kode_program_pendidikan = akd_program_pendidikan.kode_program_pendidikan
        JOIN akd_program_studi ON m.kode_program_studi = akd_program_studi.kode_program_studi
        WHERE 1=1 $filterTahun) AS nilaimahasiswa");
        return $transkipict;
    }
    public function transkipict_detail(Request $request)
    {
        return $this->cetaktranskipictkurikulum($request);
    }
    public function transkipict_preview(Request $request)
    {
        $nim = $request->nim;
        $columns = $this->getAkdDetailKrsColumns();
        $colHuruf = $this->pickDetailKrsColumnName($columns, ['nilai_akhir_huruf', 'nilai_huruf', 'nilai_huruf_akhir']);
        $colAngka = $this->pickDetailKrsColumnName($columns, ['nilai_akhir_angka', 'nilai_akhir', 'nilai_total', 'nilai_akhir1']);
        if (!$colHuruf && !$colAngka) {
            return [];
        }
        $hurufField = $colHuruf ? "a.$colHuruf" : "NULL";
        $angkaField = $colAngka ? "a.$colAngka" : "NULL";
        $hasHurufCond = $colHuruf ? "COALESCE($hurufField,'') <> ''" : "1=0";
        $hasAngkaCond = $colAngka ? "$angkaField IS NOT NULL" : "1=0";

        $predCols = $this->getPredikatColumns();
        $minCol = $this->pickPredikatColumnName($predCols, ['nilai_awal', 'nilai_min', 'nilai_bawah', 'nilai_angka_awal', 'nilai_angka_min', 'nilai_minimum', 'batas_bawah']);
        $maxCol = $this->pickPredikatColumnName($predCols, ['nilai_akhir', 'nilai_max', 'nilai_atas', 'nilai_angka_akhir', 'nilai_angka_max', 'nilai_maximum', 'batas_atas']);
        $rangeClause = ($minCol && $maxCol)
            ? "$angkaField BETWEEN p2.$minCol AND p2.$maxCol"
            : "1=0";
        $rangeOrder = $minCol ? "ORDER BY p2.$minCol DESC" : "";

        $nilaiHurufExpr = "CASE WHEN $hasHurufCond THEN $hurufField
            ELSE (SELECT p2.nilai_huruf_akhir FROM akd_predikat_nilai_huruf p2 WHERE $rangeClause $rangeOrder LIMIT 1) END";
        $mutuExpr = "CASE WHEN $hasHurufCond THEN COALESCE(p.mutu,0)
            ELSE (SELECT p2.mutu FROM akd_predikat_nilai_huruf p2 WHERE $rangeClause $rangeOrder LIMIT 1) END";

        $baseQuery = "SELECT a.id_detail_krs,f.id_matakuliah,g.kode_matakuliah,g.nama_matakuliah,g.sks_matakuliah,
            $angkaField AS nilai_angka_ict,
            $nilaiHurufExpr AS nilai_huruf_akhir,$mutuExpr AS mutu,f.tahun,f.semester
            FROM akd_detail_krs a
            JOIN akd_krs k ON a.id_krs = k.id_krs
            JOIN akd_heregistrasi hr ON k.id_heregistrasi = hr.id_heregistrasi
            JOIN akd_kelas_kuliah d ON a.id_kelas = d.id_kelas
            JOIN akd_penawaran_matakuliah f ON f.id_tawar = d.id_tawar
            JOIN akd_matakuliah g ON g.id_matakuliah = f.id_matakuliah
            LEFT JOIN akd_predikat_nilai_huruf p ON p.nilai_huruf_akhir = $hurufField
            WHERE hr.nim='" . $nim . "' AND ($hasHurufCond OR $hasAngkaCond)";

        $best = collect(DB::select("SELECT base.id_matakuliah,base.kode_matakuliah,base.nama_matakuliah,base.sks_matakuliah,
            base.nilai_huruf_akhir,base.mutu,base.tahun,base.semester
            FROM (" . $baseQuery . ") base
            WHERE NOT EXISTS (
                SELECT 1 FROM (" . $baseQuery . ") b2
                WHERE b2.id_matakuliah = base.id_matakuliah
                AND (
                    b2.mutu > base.mutu
                    OR (b2.mutu = base.mutu AND (b2.tahun*10 + b2.semester) > (base.tahun*10 + base.semester))
                    OR (b2.mutu = base.mutu AND (b2.tahun*10 + b2.semester) = (base.tahun*10 + base.semester) AND b2.id_detail_krs > base.id_detail_krs)
                )
            )
            ORDER BY base.id_matakuliah ASC"));

        $latest = collect(DB::select("SELECT base.id_matakuliah,base.kode_matakuliah,base.nama_matakuliah,base.sks_matakuliah,
            base.nilai_huruf_akhir,base.mutu,base.tahun,base.semester
            FROM (" . $baseQuery . ") base
            WHERE NOT EXISTS (
                SELECT 1 FROM (" . $baseQuery . ") b2
                WHERE b2.id_matakuliah = base.id_matakuliah
                AND (
                    (b2.tahun*10 + b2.semester) > (base.tahun*10 + base.semester)
                    OR ((b2.tahun*10 + b2.semester) = (base.tahun*10 + base.semester) AND b2.id_detail_krs > base.id_detail_krs)
                )
            )
            ORDER BY base.id_matakuliah ASC"));

        $latestMap = [];
        foreach ($latest as $row) {
            $latestMap[$row->id_matakuliah] = $row;
        }

        $rows = [];
        $changed = 0;
        foreach ($best as $row) {
            $latestRow = $latestMap[$row->id_matakuliah] ?? null;
            $status = 'Sama';
            if ($latestRow) {
                $isDifferent = ($latestRow->nilai_huruf_akhir != $row->nilai_huruf_akhir) ||
                    ((float) $latestRow->mutu != (float) $row->mutu);
                if ($isDifferent) {
                    $status = 'Berubah';
                    $changed++;
                }
            }
            $rows[] = [
                'id_matakuliah' => $row->id_matakuliah,
                'kode_matakuliah' => $row->kode_matakuliah,
                'nama_matakuliah' => $row->nama_matakuliah,
                'sks_matakuliah' => $row->sks_matakuliah,
                'nilai_terbaru' => $latestRow->nilai_huruf_akhir ?? null,
                'nilai_terbaik' => $row->nilai_huruf_akhir ?? null,
                'mutu_terbaru' => $latestRow->mutu ?? null,
                'mutu_terbaik' => $row->mutu ?? null,
                'tahun_terbaru' => $latestRow->tahun ?? null,
                'semester_terbaru' => $latestRow->semester ?? null,
                'tahun_terbaik' => $row->tahun ?? null,
                'semester_terbaik' => $row->semester ?? null,
                'status' => $status
            ];
        }

        return response()->json([
            'total' => count($rows),
            'changed' => $changed,
            'data' => $rows
        ]);
    }

    public function khs_all(Request $request)
    {
        $nim = $request->nim;
        $data = DB::select("SELECT hr.tahun, hr.semester,
            mk.kode_matakuliah, mk.nama_matakuliah, mk.sks_matakuliah AS sks,
            d.nilai_akhir_huruf, p.mutu, kk.nama_kelas
            FROM akd_heregistrasi hr
            JOIN akd_krs k ON hr.id_heregistrasi = k.id_heregistrasi
            LEFT JOIN akd_detail_krs d ON d.id_krs = k.id_krs
            LEFT JOIN akd_kelas_kuliah kk ON d.id_kelas = kk.id_kelas
            LEFT JOIN akd_penawaran_matakuliah pm ON kk.id_tawar = pm.id_tawar
            LEFT JOIN akd_matakuliah mk ON pm.id_matakuliah = mk.id_matakuliah
            LEFT JOIN akd_predikat_nilai_huruf p ON p.nilai_huruf_akhir = d.nilai_akhir_huruf
            WHERE hr.nim = '" . $nim . "'
            ORDER BY hr.tahun ASC, hr.semester ASC, mk.kode_matakuliah ASC");
        return $data;
    }
    // Transkip Akademik
    public function transkipakademik(Request $request)
    {
        $thn = $request->tahunangkatan;
        $transkipakademik = DB::select("select * from (select distinct akd_transkrip.nim as nm,akd_mahasiswa.nama_mahasiswa as namamhs,akd_program_pendidikan.nama_program_pendidikan,akd_program_studi.nama_program_studi from akd_mahasiswa,akd_transkrip,akd_program_pendidikan,akd_program_studi where akd_mahasiswa.nim=akd_transkrip.nim and akd_mahasiswa.tahun_angkatan='$thn'
        and akd_mahasiswa.kode_program_pendidikan=akd_program_pendidikan.kode_program_pendidikan and akd_mahasiswa.kode_program_studi=akd_program_studi.kode_program_studi and akd_mahasiswa.kode_program_studi) as nilaimahasiswa LEFT JOIN akd_kelengkapan_transkrip a ON a.nim=nilaimahasiswa.nm
        ");
        return $transkipakademik;
    }

    public function cetaktranskipakademik(Request $request)
    {

        $transkipakademik = DB::select("SELECT MIN(akd_transkrip.nilai) AS biji,akd_transkrip.*,akd_matakuliah.*,akd_predikat_nilai_huruf.* FROM akd_transkrip,akd_matakuliah,akd_predikat_nilai_huruf WHERE akd_transkrip.nim='" . $request->nim . "' AND akd_transkrip.id_matakuliah=akd_matakuliah.id_matakuliah
            AND akd_transkrip.nilai=akd_predikat_nilai_huruf.nilai_huruf_akhir GROUP BY akd_matakuliah.id_matakuliah ORDER BY akd_transkrip.id_matakuliah ASC");
        return $transkipakademik;
    }

    public function gettranskipakademik_cetak(Request $request)
    {
        $gettranskipakademik_cetak = DB::select("SELECT * FROM akd_mahasiswa,adm_camaba,akd_fakultas,akd_program_studi,akd_kelengkapan_transkrip WHERE akd_mahasiswa.nim='" . $request->nim . "' AND
        akd_mahasiswa.no_pendaftaran=adm_camaba.no_pendaftaran AND akd_mahasiswa.kode_program_studi=akd_program_studi.kode_program_studi
        AND akd_mahasiswa.kode_fakultas=akd_fakultas.kode_fakultas AND akd_kelengkapan_transkrip.nim=akd_mahasiswa.nim");
        return $gettranskipakademik_cetak;
    }
    public function tampilno_transkipakademik()
    {
        $tampilno_transkipakademik = collect(DB::select("SELECT * FROM akd_kelengkapan_transkrip ORDER BY id DESC"))->first();
        return $tampilno_transkipakademik;
    }
    // Daftar Maba
    public function daftarmaba(Request $request)
    {
        $thn = $request->tahunangkatan;
        $prd = $request->nama_program_studi;
        $daftarmaba = DB::select("SELECT *,b.no_pendaftaran AS pendaftaran_mhs,b.tempat_lahir AS tempat_lahir_mhs,b.email AS email_mhs,b.nik AS nik_mhs,b.nisn AS nisn_mhs,
        b.tanggal_lahir AS tanggal_lahir_mhs,b.alamat_asal AS alamat_asal_mhs,b.jenis_kelamin AS jk_mhs,c.nama_program_studi AS prodi_mhs,
        b.kode_agama AS agama_mhs,b.kode_provinsi AS provinsi_mhs,b.kode_kabupaten AS kabupaten_mhs,b.rt AS rt_mhs,b.rw AS rw_mhs,b.kode_pos AS kode_pos_mhs,
        b.alamat_asal AS alamat_mhs,
        d.nama_provinsi AS nama_provinsi_mhs,h.nama AS nama_ayah,i.nama AS nama_ibu,h.rt AS rt_ayah,h.rw AS rw_ayah,h.kode_pos AS kode_pos_ayah,
        h.alamat AS alamat_ayah,l.pekerjaan_singkatan AS pekerjaan_ayah
                ,i.rt AS rt_ibu,i.rw AS rw_ibu,h.kode_agama AS agama_ayah,i.kode_agama AS agama_ibu,h.kode_jenjang_pendidikan AS jenjangpendidikan_ayah,
                i.kode_jenjang_pendidikan AS jenjangpendidikan_ibu,
                i.kode_pos AS kode_pos_ibu,i.alamat AS alamat_ibu,m.pekerjaan_singkatan AS pekerjaan_ibu,h.kode_jenis_pekerjaan AS kode_pekerjaan_ayah,i.kode_jenis_pekerjaan AS kode_pekerjaan_ibu,
                h.kode_penghasilan AS kode_penghasilan_ayah,i.kode_penghasilan AS kode_penghasilan_ibu,h.alamat AS alamat_ayah,i.alamat AS alamat_ibu
                FROM adm_camaba b
                LEFT JOIN akd_program_studi c ON b.kode_program_studi=c.kode_program_studi
                LEFT JOIN adm_provinsi d ON b.kode_provinsi=d.kode_provinsi
                LEFT JOIN akd_fakultas e ON b.kode_fakultas=e.kode_fakultas
                LEFT JOIN mst_agama f ON b.kode_agama=f.kode_agama
                LEFT JOIN mst_kewarganegaraan g ON b.kode_kewarganegaraan=g.kode_kewarganegaraan
                LEFT JOIN adm_ortu_ayah h ON b.no_pendaftaran=h.no_pendaftaran
                LEFT JOIN adm_ortu_ibu i ON b.no_pendaftaran=i.no_pendaftaran
                LEFT JOIN adm_jalur_pmb j ON b.kode_jalur_pmb=j.kode_jalur_pmb
                LEFT JOIN akd_program_pendidikan k ON b.kode_program_pendidikan=k.kode_program_pendidikan
                LEFT JOIN mst_pekerjaan l ON h.kode_jenis_pekerjaan=l.pekerjaan_id
                LEFT JOIN mst_pekerjaan m ON i.kode_jenis_pekerjaan=m.pekerjaan_id WHERE b.tahun LIKE '%$thn%' AND c.nama_program_studi LIKE '%$prd%'
        ");
        return $daftarmaba;
    }
    public function edit_camaba(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);
        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $edit_camaba =
            DB::table('adm_camaba')
            ->where('id_camaba', $request->id_camaba)
            ->update([
                'nik'  =>  $request->nik11,
                'nisn'  =>  $request->nisn_mhs11,
                'no_pendaftaran'  =>  $request->no_pendaftaran11,
                'kode_jalur_pmb'  =>  $request->editjalurpmb,
                // 'kode_program_studi'  =>  $request->nama_program_studi,
                'nama_camaba'  =>  strtoupper($request->nama_mahasiswa11),
                'tempat_lahir'  =>  $request->tempat_lahir11,
                'tanggal_lahir'  =>  $request->tgl_lahir11,
                'jenis_kelamin'  =>  $request->editjkmhs,
                'kode_agama'  =>  $request->editagama,
                'kode_kewarganegaraan'  =>  $request->kode_kewarganegaraan11,
                'alamat_asal'  =>  $request->alamat_asal11,
                'rt'  =>  $request->rt11,
                'rw'  =>  $request->rw11,
                'kode_kabupaten'  =>  $request->kabupaten11,
                'kode_provinsi'  =>  $request->provinsi11,
                'kode_pos'  =>  $request->kode_pos_mhs,
                'telp'  =>  $request->telp11,
                'email'  =>  $request->email111,
                'pendidikan_terakhir'  =>  $request->pendidikan_terakhir11,
                'jurusan_slta'  =>  $request->jurusan_slta11,
                'no_ijazah_slta'  =>  $request->no_ijazah_slta11,
                'tahun_ijazah_slta'  =>  $request->tahun_ijazah_slta11,
                'alamat_slta'  =>  $request->alamat_slta11,
                'name_updated'  =>  $sessionNama
            ]);

        DB::table('adm_ortu_ayah')
            ->where('no_pendaftaran', $request->no_pendaftaran11)
            ->update([
                'nama'  =>  $request->nama_ayah11,
                'alamat'  =>  $request->alamat_ayah11,
                'rt'  =>  $request->rt_ayah11,
                'rw'  =>  $request->rw_ayah11,
                'kode_kabupaten'  =>  $request->kabupatenortu11,
                'kode_propinsi'  =>  $request->provinsiortu11,
                'kode_pos'  =>  $request->kode_pos_ayah11,
                'kode_agama'  =>  $request->kode_agama_ayah11,
                'kode_jenis_pekerjaan'  =>  $request->pekerjaan_ayah11,
                'kode_jenjang_pendidikan'  =>  $request->jenjang_pendidikan_ayah11,
                'kode_penghasilan'  =>  $request->kode_penghasilan_ayah11,
                'telepon_ayah'  =>  $request->telepon_ayah11,
                'name_updated'  =>  $sessionNama
            ]);

        DB::table('adm_ortu_ibu')
            ->where('no_pendaftaran', $request->no_pendaftaran11)
            ->update([
                'nama'  =>  $request->nama_ibu11,
                'alamat'  =>  $request->alamat_ayah11,
                'rt'  =>  $request->rt_ayah11,
                'rw'  =>  $request->rw_ayah11,
                'kode_kabupaten'  =>  $request->kabupatenortu11,
                'kode_propinsi'  =>  $request->provinsiortu11,
                'kode_pos'  =>  $request->kode_pos_ayah11,
                'kode_agama'  =>  $request->kode_agama_ibu11,
                'kode_jenis_pekerjaan'  =>  $request->pekerjaan_ibu11,
                'kode_jenjang_pendidikan'  =>  $request->jenjang_pendidikan_ibu11,
                'kode_penghasilan'  =>  $request->kode_penghasilan_ibu11,
                'telepon'  =>  $request->telepon_ibu11,
                'name_updated'  =>  $sessionNama
            ]);
        return $edit_camaba;
    }
    // Mahasiswa Lulusan 1
    public function mahasiswalulusan1()
    {
        $mahasiswalulusan1 = DB::select("SELECT * FROM akd_mahasiswa JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi=akd_program_studi.kode_program_studi where lulus='0' ORDER BY id_mhs DESC
        ");
        return $mahasiswalulusan1;
    }
    // Mahasiswa Lulusan 2
    public function mahasiswalulusan2()
    {
        $mahasiswalulusan2 = DB::select("SELECT * FROM akd_mahasiswa JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi=akd_program_studi.kode_program_studi where lulus='1' OR lulus='2' OR lulus='3' ORDER BY id_mhs DESC
        ");
        return $mahasiswalulusan2;
    }

    public function status_lulus_mahasiswa(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);
        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $status_lulus_mahasiswa = DB::table('akd_mahasiswa')
            ->where('id_mhs', $request->id_mhs)
            ->update([
                'lulus'  =>  "1",
                'name_updated' => $sessionNama
            ]);
        return $status_lulus_mahasiswa;
    }

    public function status_mengundurkan_diri_mahasiswa(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);
        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $status_mengundurkan_diri_mahasiswa = DB::table('akd_mahasiswa')
            ->where('id_mhs', $request->id_mhs)
            ->update([
                'lulus'  =>  "2",
                'name_updated' => $sessionNama
            ]);
        return $status_mengundurkan_diri_mahasiswa;
    }

    public function status_dikeluarkan_mahasiswa(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);
        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $status_dikeluarkan_mahasiswa = DB::table('akd_mahasiswa')
            ->where('id_mhs', $request->id_mhs)
            ->update([
                'lulus'  =>  "3",
                'name_updated' => $sessionNama
            ]);
        return $status_dikeluarkan_mahasiswa;
    }

    public function status_batal_mahasiswa(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);
        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $status_batal_mahasiswa = DB::table('akd_mahasiswa')
            ->where('id_mhs', $request->id_mhs)
            ->update([
                'lulus'  =>  "0",
                'name_updated' => $sessionNama
            ]);
        return $status_batal_mahasiswa;
    }
    public function tampilkegiatanakademik()
    {
        $tampilkegiatanakademik = DB::select("SELECT * FROM akd_kegiatan ORDER BY kode_kegiatan ASC");
        return $tampilkegiatanakademik;
    }
    public function cetakkartuhasilstudi(Request $request)
    {
        // $cetakkartuhasilstudi = DB::select("SELECT * FROM akd_mahasiswa
        // JOIN akd_heregistrasi ON akd_mahasiswa.nim=akd_heregistrasi.nim
        // JOIN akd_program_pendidikan ON akd_mahasiswa.kode_program_pendidikan=akd_program_pendidikan.kode_program_pendidikan
        // JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi=akd_program_studi.kode_program_studi
        // WHERE akd_mahasiswa.nim='" . $nim . "' AND akd_heregistrasi.tahun='" . $tahun . "' AND akd_heregistrasi.semester='" . $semester . "' AND akd_heregistrasi.krs='1'");
        // return $cetakkartuhasilstudi;
    }
    public function cetaktranskipnilai(Request $request)
    {
        $thn = $request->tahunangkatan;
        $transkipnilai = DB::select("SELECT a.nim,a.nama_mahasiswa,c.nama_program_pendidikan,d.nama_program_studi FROM akd_mahasiswa a
        JOIN akd_program_pendidikan c ON c.kode_program_pendidikan=a.kode_program_pendidikan
        JOIN akd_program_studi d ON d.kode_program_studi=a.kode_program_studi WHERE a.tahun_angkatan='$thn'");

        return $transkipnilai;
    }
    public function tampilsemester()
    {
        $tampilsemester = DB::select("SELECT semester FROM akd_mahasiswa group by semester asc");
        return $tampilsemester;
    }
    public function edittampilfakultas()
    {
        $edittampilfakultas = DB::select("SELECT * FROM akd_fakultas WHERE trash='0' order by nama_fakultas asc");
        return $edittampilfakultas;
    }
    public function edittampilprogramstudi()
    {
        $edittampilprogramstudi = DB::select("SELECT * FROM akd_program_studi order by nama_program_studi asc");
        return $edittampilprogramstudi;
    }
    // public function tampilmhs(Request $request)
    // {
    //     // $thn = $request->tahunangkatan;
    //     $tampilmhs = DB::select("SELECT * FROM akd_detail_krs,akd_krs,akd_heregistrasi,akd_mahasiswa where akd_detail_krs.id_kelas='$id_kelas' and akd_detail_krs.id_krs=akd_krs.id_krs and akd_krs.id_heregistrasi=akd_heregistrasi.id_heregistrasi
    //     and akd_heregistrasi.nim=akd_mahasiswa.nim and akd_heregistrasi.tahun='2020' and akd_heregistrasi.semester='$2' order by akd_mahasiswa.nim asc");

    //     return $tampilmhs;
    // }
    public function tampilprodi_perfak(Request $request)
    {
        $kode_fakultas = $request->kode_fakultas;
        $tampilprodi = DB::select("select * from akd_program_studi where kode_fakultas='$kode_fakultas'");

        return $tampilprodi;
    }
    public function tampilperprodi(Request $request)
    {
        $kode_program_studi = $request->kode_program_studi;
        $tampilprodi = DB::select("select * from akd_program_studi where kode_program_studi='$kode_program_studi'");

        return $tampilprodi;
    }
    public function tampiljalurpmb()
    {
        $tampiljalurpmb = DB::select("select * from adm_jalur_pmb order by kode_jalur_pmb asc");

        return $tampiljalurpmb;
    }
    public function tampilprovinsi()
    {
        $tampilprovinsi = DB::select("select * from adm_provinsi order by nama_provinsi asc");

        return $tampilprovinsi;
    }
    public function cekkalenderbatasinputnilai(Request $request)
    {
        $tahun = $request->tahun;
        $smt = $request->smt;
        $cekk = collect(DB::select("SELECT * FROM akd_kalender_akademik WHERE kode_kegiatan_akademik='22' AND tahun='$tahun' AND semester='$smt'"))->first();
        $cektanggal = strtotime(date('Y-m-d'));
        $cekmulai = strtotime($cekk->tanggal_mulai);
        $cekakhir = strtotime($cekk->tanggal_akhir);
        $cekkalender = ['tanggalsekarang' => $cektanggal, 'tanggalmulai' => $cekmulai, 'tanggalakhir' => $cekakhir];
        return $cekkalender;
    }


    public function ubahstatus_camaba(Request $request)
    {
        // $ubahstatuscamaba = DB::table('adm_camaba')
        //     ->where('id_camaba', $request->id_camaba)
        //     ->update([
        //         'trash'  =>  '1'
        //     ]);

        $ubahstatuscamaba = DB::table('adm_camaba')->where('id_camaba', $request->id_camaba)->delete();
        return $ubahstatuscamaba;
    }
    // Daftar Maba
    public function detail_camaba(Request $request)
    {
        $id_camaba = $request->id_camaba;
        $detail_camaba = DB::select("SELECT * FROM adm_camaba JOIN akd_program_pendidikan ON adm_camaba.kode_program_pendidikan=akd_program_pendidikan.kode_program_pendidikan JOIN akd_program_studi ON adm_camaba.kode_program_studi=akd_program_studi.kode_program_studi JOIN adm_jalur_pmb ON adm_camaba.kode_jalur_pmb=adm_jalur_pmb.kode_jalur_pmb where adm_camaba.id_camaba='$id_camaba'");
        return $detail_camaba;
    }
    // Master Nilai
    public function select_nilai(Request $request)
    {

        $select_nilai = DB::select("SELECT * FROM akd_predikat_nilai_huruf WHERE nilai_huruf_akhir like '%{$request->search}%' ORDER BY mutu DESC");

        if (!empty($select_nilai[0]->nilai_huruf_akhir)) {
            foreach ($select_nilai as $namaselect_nilai) {
                $select_nilaiArray[] = array(
                    "id" => $namaselect_nilai->nilai_huruf_akhir,
                    "text" => $namaselect_nilai->nilai_huruf_akhir
                );
            }
        } else {
            $select_nilaiArray[] = array(
                "id" => '',
                "text" => '',
            );
        }
        return response()->json(['data' => $select_nilaiArray]);
    }
    public function select_nilai_rpl(Request $request)
    {

        $select_nilai = DB::select("SELECT * FROM akd_predikat_nilai_huruf ORDER BY mutu DESC");

        return $select_nilai;
    }

    public function simpan_nilai_akhir1(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);
        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        // var_dump($request);
        if (count($request->makul) > 0) {
            foreach ($request->makul as $item => $v) {
                $matkul = DB::table('akd_matakuliah')->where('id_matakuliah', '=', $request->makul)->first();
                $simpan_nilai_akhir = DB::table('akd_transkrip')->insert([
                    'nim'  =>  $request->nim,
                    'id_matakuliah'  =>  $request->makul[$item],
                    'tahun_kurikulum'  =>  $matkul->tahun_kurikulum,
                    'nilai'  =>  $request->nilai_huruf_akhir[$item],
                    'nilai_uts'  => "",
                    'name_created'  =>  $sessionNama
                ]);
            }
        }
    }
    public function tampilkabupaten(Request $request)
    {
        $kd_provinsi = $request->kd_provinsi;
        $tampilkabupaten = DB::select("select * from adm_kabupaten WHERE kd_provinsi='$kd_provinsi'");

        return $tampilkabupaten;
    }

    public function simpan_camaba(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);
        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $tglJamnow = date('Y-m-d');

        $pendaftaran = DB::table('adm_camaba')
            ->select(DB::raw('MAX(no_pendaftaran) as id'))->where('tahun', '=', $request->tahun)->first();
        $no_pendft = $pendaftaran->id;
        $noAwal = substr($no_pendft, 0, 8);
        $noUrut = substr($no_pendft, 8, 4);
        $noUrut++;
        $no_pendaftaran = $noAwal . sprintf("%04s", $noUrut);

        $fakultas = DB::table('akd_program_studi')->where('kode_program_studi', '=', $request->nama_program_studi)->first();
        $simpancamaba = DB::table('adm_camaba')->insert([
            'no_pendaftaran'  =>  $no_pendaftaran,
            'tahun'  =>  $request->tahun,
            'nik'  =>  $request->nik,
            'semester'  =>  $request->semester,
            'gelombang_kegiatan_pmb'  =>  "1",
            'kode_jalur_pmb'  =>  $request->jalur_pmb,
            'kode_program_pendidikan'  =>  $request->program_pendidikan,
            'kode_program_studi'  =>  $request->nama_program_studi,
            'kode_fakultas'  =>  $fakultas->kode_fakultas,
            'tanggal_pendaftaran'  =>  $tglJamnow,
            'tanggal_diterima'  =>  $tglJamnow,
            'status_diterima'  =>  "1",
            'nama_camaba'  =>  strtoupper($request->nama_lengkap),
            'tempat_lahir'  =>  $request->tempat_lahir,
            'tanggal_lahir'  =>  $request->tgl_lahir,
            'jenis_kelamin'  =>  $request->jenis_kelamin,
            'kode_agama'  =>  $request->agama_maba,
            'kode_kewarganegaraan'  =>  $request->kewarganegaraan,
            'alamat_asal'  =>  $request->alamat_asal,
            'rt'  =>  $request->rt,
            'rw'  =>  $request->rw,
            'kode_kabupaten'  =>  $request->kabupaten,
            'kode_provinsi'  =>  $request->provinsi,
            'kode_pos'  =>  $request->kode_pos,
            'telp'  =>  $request->no_telepon,
            'email'  =>  $request->email,
            'pendidikan_terakhir'  =>  $request->pendidikan_terakhir,
            'alamat_slta'  =>  $request->alamat_sekolah,
            'jurusan_slta'  =>  $request->jurusan,
            'no_ijazah_slta'  =>  $request->no_ijazah,
            'nisn'  =>  $request->nisn,
            'tahun_ijazah_slta'  =>  $request->tahun_ijazah,
            'jenis_bayar'  =>  $request->jenisbayar,
            'name_created'  =>  $sessionNama
        ]);
        $simpanayah = DB::table('adm_ortu_ayah')->insert([
            'no_pendaftaran'  =>  $no_pendaftaran,
            'nama'  =>  $request->nama_ayah,
            'alamat'  =>  $request->alamat_asal,
            'rt'  =>  $request->rt,
            'rw'  =>  $request->rw,
            'kode_kabupaten'  =>  $request->kabupatenortu,
            'kode_propinsi'  =>  $request->provinsiortu,
            'kode_pos'  =>  $request->kode_pos,
            'kode_agama'  =>  $request->agama_ayah,
            'kode_jenis_pekerjaan'  =>  $request->pekerjaan_ayah,
            'kode_jenjang_pendidikan'  =>  $request->pendidikan_ayah,
            'kode_penghasilan'  =>  $request->penghasilan,
            'telepon_ayah'  =>  $request->no_telepon,
            'name_created'  =>  $sessionNama
        ]);
        $simpanibu = DB::table('adm_ortu_ibu')->insert([
            'no_pendaftaran'  =>  $no_pendaftaran,
            'nama'  =>  $request->nama_ibu,
            'alamat'  =>  $request->alamat_asal,
            'rt'  =>  $request->rt,
            'rw'  =>  $request->rw,
            'kode_kabupaten'  =>  $request->kabupatenortu,
            'kode_propinsi'  =>  $request->provinsiortu,
            'kode_pos'  =>  $request->kode_pos,
            'kode_agama'  =>  $request->agama_ibu,
            'kode_jenis_pekerjaan'  =>  $request->pekerjaan_ibu,
            'kode_jenjang_pendidikan'  =>  $request->pendidikan_ibu,
            'kode_penghasilan'  =>  $request->penghasilan,
            'telepon'  =>  $request->no_telepon,
            'name_created'  =>  $sessionNama
        ]);
        return $simpancamaba;
    }

    public function edit_mahasiswa(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);
        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editmahasiswa = DB::table('akd_mahasiswa')
            ->where('id_mhs', $request->id_mhs11)
            ->update([
                'kode_jalur_pmb'  =>  $request->editjalurpmb,
                // 'kode_program_studi'  =>  $request->nama_program_studi,
                'kode_fakultas'  =>  $request->nama_fakultas11,
                'tempat_lahir'  =>  $request->tempat_lahir11,
                'tanggal_lahir'  =>  $request->tgl_lahir11,
                'nama_mahasiswa'  =>  $request->nama_mahasiswa11,
                'alamat_asal'  =>  $request->alamat_asal11,
                'kode_agama'  =>  $request->editagama,
                'status_nikah'  =>  $request->status_nikah11,
                'jenis_kelamin'  =>  $request->kode_jk_kelamin11,
                'name_updated'  =>  $sessionNama
            ]);
        DB::table('adm_camaba')
            ->where('no_pendaftaran', $request->no_pendaftaran11)
            ->update([
                'nik'  =>  $request->nik11,
                'kode_jalur_pmb'  =>  $request->editjalurpmb,
                'tanggal_pendaftaran'  =>  $request->tanggal_pendaftaran11,
                'tanggal_diterima'  =>  $request->tanggal_diterima11,
                'nama_camaba'  =>  strtoupper($request->nama_mahasiswa11),
                'tempat_lahir'  =>  $request->tempat_lahir11,
                'tanggal_lahir'  =>  $request->tgl_lahir11,
                'jenis_kelamin'  =>  $request->kode_jk_kelamin11,
                'kode_agama'  =>  $request->editagama,
                'kode_kewarganegaraan'  =>  $request->kode_kewarganegaraan11,
                'alamat_asal'  =>  $request->alamat_asal11,
                'rt'  =>  $request->rt11,
                'rw'  =>  $request->rw11,
                'kode_provinsi'  =>  $request->provinsi11,
                'kode_kabupaten'  =>  $request->kabupaten11,
                'kode_pos'  =>  $request->kode_pos_mhs,
                'telp'  =>  $request->telp11,
                'email'  =>  $request->email111,
                'pendidikan_terakhir'  =>  $request->pendidikan_terakhir11,
                'jurusan_slta'  =>  $request->jurusan_slta11,
                'no_ijazah_slta'  =>  $request->no_ijazah_slta11,
                'tahun_ijazah_slta'  =>  $request->tahun_ijazah_slta11,
                'alamat_slta'  =>  $request->alamat_slta11,
                'name_updated'  =>  $sessionNama
            ]);

        // Insert or update for adm_ortu_ayah
        DB::table('adm_ortu_ayah')->updateOrInsert(
            ['no_pendaftaran' => $request->no_pendaftaran11],
            [
                'nama'  =>  $request->nama_ayah11,
                'alamat'  =>  $request->alamat_ayah11,
                'rt'  =>  $request->rt_ayah11,
                'rw'  =>  $request->rw_ayah11,
                'kode_kabupaten'  =>  $request->kabupatenortu11,
                'kode_propinsi'  =>  $request->provinsiortu11,
                'kode_pos'  =>  $request->kode_pos_ayah11,
                'kode_agama'  =>  $request->kode_agama_ayah11,
                'kode_jenis_pekerjaan'  =>  $request->pekerjaan_ayah11,
                'kode_jenjang_pendidikan'  =>  $request->jenjang_pendidikan_ayah11,
                'kode_penghasilan'  =>  $request->kode_penghasilan_ayah11,
                'telepon_ayah'  =>  $request->telepon_ayah11,
                'name_updated'  =>  $sessionNama
            ]
        );

        // Insert or update for adm_ortu_ibu
        DB::table('adm_ortu_ibu')->updateOrInsert(
            ['no_pendaftaran' => $request->no_pendaftaran11],
            [
                'nama'  =>  $request->nama_ibu11,
                'alamat'  =>  $request->alamat_ayah11,
                'rt'  =>  $request->rt_ayah11,
                'rw'  =>  $request->rw_ayah11,
                'kode_kabupaten'  =>  $request->kabupatenortu11,
                'kode_propinsi'  =>  $request->provinsiortu11,
                'kode_pos'  =>  $request->kode_pos_ayah11,
                'kode_agama'  =>  $request->kode_agama_ibu11,
                'kode_jenis_pekerjaan'  =>  $request->pekerjaan_ibu11,
                'kode_jenjang_pendidikan'  =>  $request->jenjang_pendidikan_ibu11,
                'kode_penghasilan'  =>  $request->kode_penghasilan_ibu11,
                'telepon'  =>  $request->telepon_ibu11,
                'name_updated'  =>  $sessionNama
            ]
        );

        return $editmahasiswa;
    }
    public function cetakdaftarhadirkuliah(Request $request)
    {

        $daftarhadir = DB::select("SELECT * FROM akd_penawaran_matakuliah a JOIN akd_matakuliah b ON a.id_matakuliah=b.id_matakuliah
        JOIN akd_program_studi e ON e.kode_program_studi=a.kode_program_studi
        JOIN akd_kelas_kuliah d ON a.id_tawar=d.id_tawar
        JOIN simpeg_pegawai c ON c.id=a.kode_dosen WHERE a.id_tawar='" . $request->id_tawar . "'");


        return $daftarhadir;
    }
    public function cetakdaftarhadirkuliah1(Request $request)
    {

        $daftarhadir = DB::select("SELECT * FROM akd_penawaran_matakuliah a JOIN akd_kelas_kuliah b ON a.id_tawar=b.id_tawar
        JOIN akd_detail_krs c ON c.id_kelas=b.id_kelas
        JOIN akd_krs d ON d.id_krs=c.id_krs
        JOIN akd_heregistrasi e ON e.id_heregistrasi=d.id_heregistrasi
        JOIN akd_mahasiswa f ON f.nim=e.nim WHERE a.id_tawar='" . $request->id_tawar . "' ORDER BY e.nim");


        return $daftarhadir;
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
    public function cetakkartuujian(Request $request)
    {

        $daftarhadir = DB::select("SELECT * FROM akd_mahasiswa a JOIN akd_heregistrasi b ON a.nim=b.nim
        JOIN akd_krs c ON c.id_heregistrasi=b.id_heregistrasi
        JOIN akd_detail_krs d ON d.id_krs=c.id_krs
        JOIN akd_kelas_kuliah e ON e.id_kelas=d.id_kelas
        JOIN akd_penawaran_matakuliah f ON f.id_tawar=e.id_tawar
        JOIN akd_matakuliah g ON g.id_matakuliah=f.id_matakuliah WHERE a.nim='" . $request->nim . "'");


        return $daftarhadir;
    }
    public function cetakdaftarhadirujian(Request $request)
    {

        $daftarhadir = DB::select("SELECT * FROM akd_program_studi a JOIN akd_matakuliah b ON a.kode_program_studi=b.kode_program_studi
        JOIN akd_penawaran_matakuliah e ON e.kode_program_studi=a.kode_program_studi
        JOIN akd_kelas_kuliah d ON e.id_tawar=d.id_tawar
        JOIN simpeg_pegawai c ON c.id=e.kode_dosen WHERE e.id_tawar='" . $request->id_tawar . "'");


        return $daftarhadir;
    }
    public function cetakdaftarhadirujian1(Request $request)
    {

        $daftarhadirujian = DB::select("SELECT * FROM akd_penawaran_matakuliah a JOIN akd_kelas_kuliah b ON a.id_tawar=b.id_tawar
        JOIN akd_detail_krs c ON c.id_kelas=b.id_kelas
        JOIN akd_krs d ON d.id_krs=c.id_krs
        JOIN akd_heregistrasi e ON e.id_heregistrasi=d.id_heregistrasi
        JOIN akd_mahasiswa f ON f.nim=e.nim WHERE a.id_tawar='" . $request->id_tawar . "' ORDER BY e.nim");


        return $daftarhadirujian;
    }

    public function getdaftarhadirujian_cetak(Request $request)
    {
        $getdaftarhadirujian_cetak = DB::select("SELECT *,CONCAT_WS(' ', e.gelar_depan, e.nama,e.gelar_belakang) AS nama_dosen,CONCAT_WS(' ', h.gelar_depan, h.nama,h.gelar_belakang) AS nama_dosen2 FROM akd_kelas_kuliah a JOIN akd_penawaran_matakuliah b ON a.id_tawar=b.id_tawar
               JOIN simpeg_pegawai e ON e.id=a.kode_dosen
               LEFT JOIN simpeg_pegawai h ON a.kode_dosen2=h.id
               JOIN akd_program_studi d ON b.kode_program_studi=d.kode_program_studi
               JOIN akd_matakuliah f ON b.id_matakuliah=f.id_matakuliah
               JOIN akd_fakultas g ON d.kode_fakultas=g.kode_fakultas
        WHERE a.id_tawar ='" . $request->id_tawar . "'");
        return $getdaftarhadirujian_cetak;
    }
    public function cetakkartuujian1(Request $request)
    {
        $kartuujian = DB::select("SELECT *,CONCAT_WS(' ', i.gelar_depan, i.nama,i.gelar_belakang) AS nama_dosen,CONCAT_WS(' ', h.gelar_depan, h.nama,h.gelar_belakang) AS nama_dosen2 FROM akd_mahasiswa a JOIN akd_heregistrasi b ON a.nim=b.nim
        JOIN akd_krs c ON c.id_heregistrasi=b.id_heregistrasi
        JOIN akd_detail_krs d ON d.id_krs=c.id_krs
        JOIN akd_kelas_kuliah e ON e.id_kelas=d.id_kelas
        JOIN akd_penawaran_matakuliah f ON f.id_tawar=e.id_tawar
        JOIN akd_matakuliah g ON g.id_matakuliah=f.id_matakuliah
        LEFT JOIN simpeg_pegawai h ON h.id=f.kode_dosen2
        LEFT JOIN simpeg_pegawai i ON i.id=f.kode_dosen WHERE a.nim='" . $request->nim . "' AND b.semester='" . $request->semester . "' AND b.tahun='" . $request->tahun . "'");
        return $kartuujian;
    }
    public function cetakdaftarhadirujianjamak(Request $request)
    {
        $daftarhadir = DB::select("SELECT * FROM akd_penawaran_matakuliah a JOIN akd_kelas_kuliah b ON a.id_tawar=b.id_tawar
        JOIN akd_detail_krs c ON c.id_kelas=b.id_kelas
        JOIN akd_krs d ON d.id_krs=c.id_krs
        JOIN akd_heregistrasi e ON e.id_heregistrasi=d.id_heregistrasi
        JOIN akd_mahasiswa f ON f.nim=e.nim WHERE a.id_tawar='" . $request->id_tawar . "' ORDER BY e.nim");
        return $daftarhadir;
    }
    public function edittampiljeniskelamin()
    {
        $edittampiljeniskelamin = DB::select("SELECT * FROM mst_jenis_kelamin");
        return $edittampiljeniskelamin;
    }

    public function getkartuujian_cetak(Request $request)
    {
        $getkartuujian_cetak = DB::select("SELECT *,CONCAT_WS(' ', gelar_depan, ds.nama, gelar_belakang) AS dosen_wali FROM akd_mahasiswa a JOIN akd_heregistrasi b ON a.nim=b.nim
        JOIN akd_krs c ON c.id_heregistrasi=b.id_heregistrasi
        JOIN akd_detail_krs d ON d.id_krs=c.id_krs
        JOIN akd_kelas_kuliah e ON e.id_kelas=d.id_kelas
        JOIN akd_penawaran_matakuliah f ON f.id_tawar=e.id_tawar
        JOIN akd_program_studi g ON g.kode_program_studi=a.kode_program_studi
        LEFT JOIN simpeg_pegawai ds ON ds.id=a.id_dosen_wali
        JOIN akd_fakultas h ON h.kode_fakultas=g.kode_fakultas WHERE b.tahun = '" . $request->tahun . "' AND b.semester='" . $request->semester . "'
         AND b.krs='1' AND a.nim='" . $request->nim . "' GROUP BY a.nim");
        return $getkartuujian_cetak;
    }

    public function select_makulprasyarat(Request $request)
    {

        $select_makulprasyarat = DB::select("SELECT * FROM akd_matakuliah WHERE kode_program_studi = '$request->kode_prodi' and nama_matakuliah like '%{$request->search}%' and tahun_kurikulum!='2015'");

        if (!empty($select_makulprasyarat[0]->id_matakuliah)) {
            foreach ($select_makulprasyarat as $namaselect_makulprasyarat) {
                $matkul = $namaselect_makulprasyarat->tahun_kurikulum . " " . $namaselect_makulprasyarat->nama_matakuliah;
                $select_makulprasyaratArray[] = array(
                    "id" => $namaselect_makulprasyarat->id_matakuliah,
                    "text" => $matkul
                );
            }
        } else {
            $select_makulprasyaratArray[] = array(
                "id" => '',
                "text" => '',
            );
        }
        return response()->json(['data' => $select_makulprasyaratArray]);
        // return $select_makulprasyarat;
    }

    public function select_makulkonversi(Request $request)
    {

        $select_makulkonversi = DB::select("SELECT * FROM akd_matakuliah WHERE kode_program_studi = '$request->kode_prodi' and nama_matakuliah like '%{$request->search}%' and tahun_kurikulum!='2015'");

        if (!empty($select_makulkonversi[0]->id_matakuliah)) {
            foreach ($select_makulkonversi as $namaselect_makulkonversi) {
                $matkul = $namaselect_makulkonversi->tahun_kurikulum . " " . $namaselect_makulkonversi->nama_matakuliah;
                $select_makulkonversiArray[] = array(
                    "id" => $namaselect_makulkonversi->id_matakuliah,
                    "text" => $matkul
                );
            }
        } else {
            $select_makulkonversiArray[] = array(
                "id" => '',
                "text" => '',
            );
        }
        return response()->json(['data' => $select_makulkonversiArray]);
        // return $select_makulkonversi;
    }

    public function edit_transkipnilai(Request $request)
    {
        // $tgl = (isset($request->tgl)) ? Carbon::createFromFormat('d-m-Y', $request->tgl)->format('Y-m-d') : '';
        $nim =  $request->enim;
        $list_ba = collect(DB::select("SELECT * FROM akd_kelengkapan_transkrip WHERE nim = '$nim'"))->count();

        if ($list_ba > 0) {
            $edittranskipnilai = DB::table('akd_kelengkapan_transkrip')
                ->where('nim', $request->enim)
                ->update([
                    'no_transkrip'  =>  $request->no_transkip,
                    'no_sk'  =>  $request->no_sk_banpt,
                    'status_akreditasi'  =>  $request->status_akreditasi
                ]);
        } else {
            DB::table('akd_kelengkapan_transkrip')->insert([
                'nim'  =>  $request->enim,
                'no_transkrip'  =>  $request->no_transkip,
                'no_sk'  =>  $request->no_sk_banpt,
                'status_akreditasi'  =>  $request->status_akreditasi
            ]);
            // $statuslulus = DB::table('akd_mahasiswa')
            // ->where('nim', $request->enim)
            //     ->update([
            //         'lulus'  =>  '1'
            //     ]);
        }
        return response()->json(['success' => 'Berhasil ditambahkan !']);
    }

    public function ubahstatus_registrasi(Request $request)
    {
        $hapusregistrasi = DB::table('akd_mahasiswa')->where('no_pendaftaran', $request->no_pendaftaran)->delete();
        return $hapusregistrasi;
    }
    public function edittampilkurikulum()
    {
        $edittampilkurikulum = DB::select("SELECT * FROM akd_kurikulum WHERE trash='0' GROUP BY tahun_kurikulum");
        return $edittampilkurikulum;
    }
    public function edittampiljenisher()
    {
        $edittampiljenisher = DB::select("SELECT * FROM akd_jenis_heregistrasi");
        return $edittampiljenisher;
    }

    public function hapus_herregistrasi(Request $request)
    {
        $hapusherregistrasi = DB::table('akd_heregistrasi')->where('id_heregistrasi', $request->id_heregistrasi)->delete();
        $hapusherregistrasi = DB::table('akd_krs')->where('id_heregistrasi', $request->id_heregistrasi)->delete();
        return $hapusherregistrasi;
    }
    // KRS Mahasiswa
    public function krsmahasiswa(Request $request)
    {
        $tahun = $request->tahun;
        $semester = $request->semester;
        $thn = $request->tahun_angkatan;
        $krsmahasiswa = DB::select("SELECT a.*,b.*,c.nama_mahasiswa,d.nama_program_studi FROM akd_heregistrasi a
        JOIN akd_krs b ON b.id_heregistrasi=a.id_heregistrasi
        JOIN akd_mahasiswa c ON c.nim=a.nim
        JOIN akd_program_studi d ON c.kode_program_studi=d.kode_program_studi WHERE a.tahun LIKE '%$tahun%' AND a.semester='$semester' AND c.tahun_angkatan LIKE '%$thn%' ORDER BY c.nim ASC");
        return $krsmahasiswa;
    }
    public function cetakkrsmahasiswa(Request $request)
    {

        $daftarhadir = DB::select("SELECT * FROM akd_mahasiswa a JOIN akd_heregistrasi b ON a.nim=b.nim
        JOIN akd_krs c ON c.id_heregistrasi=b.id_heregistrasi
        JOIN akd_detail_krs d ON d.id_krs=c.id_krs
        JOIN akd_kelas_kuliah e ON e.id_kelas=d.id_kelas
        JOIN akd_penawaran_matakuliah f ON f.id_tawar=e.id_tawar
        JOIN akd_matakuliah g ON g.id_matakuliah=f.id_matakuliah WHERE a.nim='" . $request->nim . "'");


        return $daftarhadir;
    }
    public function cetakkrsmahasiswa1(Request $request)
    {
        $kartuujian = DB::select("SELECT *,CONCAT_WS(' ', g.gelar_depan, g.nama,g.gelar_belakang) AS nama_dosen,CONCAT_WS(' ', h.gelar_depan, h.nama,h.gelar_belakang) AS nama_dosen2 FROM akd_heregistrasi a
        JOIN akd_krs b ON b.id_heregistrasi=a.id_heregistrasi
        JOIN akd_detail_krs c ON c.id_krs=b.id_krs
        JOIN akd_kelas_kuliah d ON d.id_kelas=c.id_kelas
        JOIN akd_penawaran_matakuliah e ON e.id_tawar=d.id_tawar
        JOIN akd_matakuliah f ON f.id_matakuliah=e.id_matakuliah
        LEFT JOIN simpeg_pegawai g ON g.id=e.kode_dosen
        LEFT JOIN simpeg_pegawai h ON h.id=e.kode_dosen2 WHERE a.nim='" . $request->nim . "' AND a.semester='" . $request->semester . "' AND a.tahun='" . $request->tahun . "'");
        return $kartuujian;
    }

    public function getkrsmahasiswa_cetak(Request $request)
    {
        $getkrsmahasiswa_cetak = DB::select("SELECT * FROM akd_mahasiswa a JOIN akd_heregistrasi b ON a.nim=b.nim
        JOIN akd_krs c ON c.id_heregistrasi=b.id_heregistrasi
        JOIN akd_detail_krs d ON d.id_krs=c.id_krs
        JOIN akd_kelas_kuliah e ON e.id_kelas=d.id_kelas
        JOIN akd_penawaran_matakuliah f ON f.id_tawar=e.id_tawar
        JOIN akd_program_studi g ON g.kode_program_studi=a.kode_program_studi
        JOIN akd_fakultas h ON h.kode_fakultas=g.kode_fakultas WHERE b.tahun = '" . $request->tahun . "' AND b.semester='" . $request->semester . "' AND a.nim='" . $request->nim . "' GROUP BY a.nim");
        return $getkrsmahasiswa_cetak;
    }
    public function cetakkartuhasilstudi1(Request $request)
    {
        $kartuhasilstudi = DB::select("SELECT *,CONCAT_WS(' ', i.gelar_depan, i.nama,i.gelar_belakang) AS nama_dosen,CONCAT_WS(' ', h.gelar_depan, h.nama,h.gelar_belakang) AS nama_dosen2 FROM akd_mahasiswa a JOIN akd_heregistrasi b ON a.nim=b.nim
        JOIN akd_krs c ON c.id_heregistrasi=b.id_heregistrasi
        JOIN akd_detail_krs d ON d.id_krs=c.id_krs
        JOIN akd_kelas_kuliah e ON e.id_kelas=d.id_kelas
        JOIN akd_penawaran_matakuliah f ON f.id_tawar=e.id_tawar
        JOIN akd_matakuliah g ON g.id_matakuliah=f.id_matakuliah
        LEFT JOIN simpeg_pegawai h ON h.id=f.kode_dosen2
        LEFT JOIN simpeg_pegawai i ON i.id=f.kode_dosen WHERE a.nim='" . $request->nim . "' AND b.semester='" . $request->semester . "' AND b.tahun='" . $request->tahun . "'");
        return $kartuhasilstudi;
    }

    public function getkartuhasilstudi_cetak(Request $request)
    {
        $getkartuhasilstudi_cetak = DB::select("SELECT *,(SELECT CONCAT_WS(' ', gelar_depan,nama,gelar_belakang) as namanya FROM  simpeg_pegawai WHERE id=g.pimpinan_prodi) as nama_kaprodi,(SELECT CONCAT_WS(' ', gelar_depan,nama,gelar_belakang) as namanya FROM  simpeg_pegawai WHERE id=a.id_dosen_wali) as nama_dpa FROM akd_mahasiswa a JOIN akd_heregistrasi b ON a.nim=b.nim
        JOIN akd_krs c ON c.id_heregistrasi=b.id_heregistrasi
        JOIN akd_detail_krs d ON d.id_krs=c.id_krs
        JOIN akd_kelas_kuliah e ON e.id_kelas=d.id_kelas
        JOIN akd_penawaran_matakuliah f ON f.id_tawar=e.id_tawar
        JOIN akd_program_studi g ON g.kode_program_studi=a.kode_program_studi
        JOIN akd_fakultas h ON h.kode_fakultas=g.kode_fakultas WHERE b.tahun = '" . $request->tahun . "' AND b.semester='" . $request->semester . "'
         AND a.nim='" . $request->nim . "' GROUP BY a.nim");
        return $getkartuhasilstudi_cetak;
    }

    public function list_sksambil_already(Request $request)
    {
        $list_sksambil_already = DB::select("SELECT * FROM akd_detail_krs a
        JOIN akd_kelas_kuliah b ON a.id_kelas=b.id_kelas
        JOIN akd_penawaran_matakuliah c ON b.id_tawar=c.id_tawar
        JOIN akd_matakuliah d ON c.id_matakuliah=d.id_matakuliah
        WHERE a.id_krs = '" . $request->id_krs . "'");
        return $list_sksambil_already;
    }

    public function list_sksbayar_already(Request $request)
    {
        $list_sksbayar_already = DB::select("SELECT * FROM akd_detail_krs a
        JOIN akd_kelas_kuliah b ON a.id_kelas=b.id_kelas
        JOIN akd_penawaran_matakuliah c ON b.id_tawar=c.id_tawar
        JOIN akd_matakuliah d ON c.id_matakuliah=d.id_matakuliah
        WHERE a.id_krs = '" . $request->id_krs . "'");
        return $list_sksbayar_already;
    }
    public function cetaktranskipnilai1(Request $request)
    {

        $transkipnilai1 = DB::select("SELECT 
            MIN(t.nilai) AS biji,
            mk.*,
            MAX(p.mutu) AS mutu
        FROM akd_transkrip t
        LEFT JOIN akd_konversi_matakuliah k ON t.id_matakuliah = k.id_matakuliah_baru
        JOIN akd_matakuliah mk ON mk.id_matakuliah = COALESCE(k.id_matakuliah_lama, t.id_matakuliah)
        JOIN akd_predikat_nilai_huruf p ON t.nilai = p.nilai_huruf_akhir
        WHERE t.nim='" . $request->nim . "'
        GROUP BY mk.id_matakuliah
        ORDER BY mk.smt_matakuliah, mk.id_matakuliah ASC");

        return $transkipnilai1;
    }
    public function cetaktranskipnilaikurikulum(Request $request)
    {
        $cekkur = DB::table('akd_mahasiswa')->where('nim', $request->nim)->first();
        $kur = $cekkur->tahun_kurikulum;
        $prodi = $cekkur->kode_program_studi;


        $transkipnilai1 = DB::select("SELECT a.*,tb.biji as nilai_huruf_akhir,tb.mutu FROM akd_matakuliah a LEFT JOIN (SELECT MIN(akd_transkrip.nilai) AS biji,akd_transkrip.*,MAX(akd_predikat_nilai_huruf.mutu) AS mutu
FROM akd_transkrip,akd_matakuliah,akd_predikat_nilai_huruf WHERE akd_transkrip.nim='" . $request->nim . "' AND akd_transkrip.id_matakuliah=akd_matakuliah.id_matakuliah
            AND akd_transkrip.nilai=akd_predikat_nilai_huruf.nilai_huruf_akhir GROUP BY akd_matakuliah.id_matakuliah ORDER BY akd_transkrip.id_matakuliah ASC
) AS tb ON a.id_matakuliah=tb.id_matakuliah WHERE a.tahun_kurikulum='$kur' AND a.kode_program_studi='$prodi' ORDER BY a.id_matakuliah");


        return $transkipnilai1;
    }
    public function cetaktranskipictkurikulum(Request $request)
    {
        $nim = $request->nim;

        $columns = $this->getAkdDetailKrsColumns();
        $colHuruf = $this->pickDetailKrsColumnName($columns, ['nilai_akhir_huruf', 'nilai_huruf', 'nilai_huruf_akhir']);
        $colAngka = $this->pickDetailKrsColumnName($columns, ['nilai_akhir_angka', 'nilai_akhir', 'nilai_total', 'nilai_akhir1']);
        if (!$colHuruf && !$colAngka) {
            return response()->json([
                'total' => 0,
                'changed' => 0,
                'data' => []
            ]);
        }
        $hurufField = $colHuruf ? "a.$colHuruf" : "NULL";
        $angkaField = $colAngka ? "a.$colAngka" : "NULL";
        $hasHurufCond = $colHuruf ? "COALESCE($hurufField,'') <> ''" : "1=0";
        $hasAngkaCond = $colAngka ? "$angkaField IS NOT NULL" : "1=0";

        $predCols = $this->getPredikatColumns();
        $minCol = $this->pickPredikatColumnName($predCols, ['nilai_awal', 'nilai_min', 'nilai_bawah', 'nilai_angka_awal', 'nilai_angka_min', 'nilai_minimum', 'batas_bawah']);
        $maxCol = $this->pickPredikatColumnName($predCols, ['nilai_akhir', 'nilai_max', 'nilai_atas', 'nilai_angka_akhir', 'nilai_angka_max', 'nilai_maximum', 'batas_atas']);
        $rangeClause = ($minCol && $maxCol)
            ? "$angkaField BETWEEN p2.$minCol AND p2.$maxCol"
            : "1=0";
        $rangeOrder = $minCol ? "ORDER BY p2.$minCol DESC" : "";

        $nilaiHurufExpr = "CASE WHEN $hasHurufCond THEN $hurufField
            ELSE (SELECT p2.nilai_huruf_akhir FROM akd_predikat_nilai_huruf p2 WHERE $rangeClause $rangeOrder LIMIT 1) END";
        $mutuExpr = "CASE WHEN $hasHurufCond THEN COALESCE(p.mutu,0)
            ELSE (SELECT p2.mutu FROM akd_predikat_nilai_huruf p2 WHERE $rangeClause $rangeOrder LIMIT 1) END";

        $baseQuery = "SELECT a.id_detail_krs,f.id_matakuliah,g.kode_matakuliah,g.nama_matakuliah,g.sks_matakuliah,
            $angkaField AS nilai_angka_ict,
            $nilaiHurufExpr AS nilai_huruf_akhir,$mutuExpr AS mutu,f.tahun,f.semester
            FROM akd_detail_krs a
            JOIN akd_krs k ON a.id_krs = k.id_krs
            JOIN akd_heregistrasi hr ON k.id_heregistrasi = hr.id_heregistrasi
            JOIN akd_kelas_kuliah d ON a.id_kelas = d.id_kelas
            JOIN akd_penawaran_matakuliah f ON f.id_tawar = d.id_tawar
            JOIN akd_matakuliah g ON g.id_matakuliah = f.id_matakuliah
            LEFT JOIN akd_predikat_nilai_huruf p ON p.nilai_huruf_akhir = $hurufField
            WHERE hr.nim='" . $nim . "' AND ($hasHurufCond OR $hasAngkaCond)";

        $transkipict = DB::select("SELECT base.id_matakuliah,base.kode_matakuliah,base.nama_matakuliah,base.sks_matakuliah,
            base.nilai_huruf_akhir,base.mutu,base.tahun,base.semester
            FROM (" . $baseQuery . ") base
            WHERE NOT EXISTS (
                SELECT 1 FROM (" . $baseQuery . ") b2
                WHERE b2.id_matakuliah = base.id_matakuliah
                AND (
                    b2.mutu > base.mutu
                    OR (b2.mutu = base.mutu AND (b2.tahun*10 + b2.semester) > (base.tahun*10 + base.semester))
                    OR (b2.mutu = base.mutu AND (b2.tahun*10 + b2.semester) = (base.tahun*10 + base.semester) AND b2.id_detail_krs > base.id_detail_krs)
                )
            )
            ORDER BY base.id_matakuliah ASC");

        return $transkipict;
    }

    public function gettranskipnilai_cetak(Request $request)
    {
        $gettranskipnilai_cetak = DB::select("SELECT akd_mahasiswa.*,adm_camaba.*,akd_program_studi.*,akd_fakultas.*,akd_kelengkapan_transkrip.*,CONCAT(gelar_depan,' ',simpeg_pegawai.nama,', ',gelar_belakang) AS namakaprodi,(SELECT CONCAT(gelar_depan,' ',nama,' ',gelar_belakang) FROM simpeg_pegawai WHERE id=akd_fakultas.pimpinan) AS namadekan,DATE_FORMAT(tanggal_lulus, '%d-%m-%Y') AS tgllulus,DATE_FORMAT(tanggal_yudicium, '%d-%m-%Y') AS tglyud,DATE_FORMAT(tgl_registrasi, '%d-%m-%Y') AS tglmasuk,DATE_FORMAT(akd_mahasiswa.tanggal_lahir, '%d-%m-%Y') AS tgllahir, akd_jenjang_pendidikan.keterangan AS ket_pendidikan FROM akd_mahasiswa LEFT JOIN adm_camaba ON
        akd_mahasiswa.no_pendaftaran=adm_camaba.no_pendaftaran JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi=akd_program_studi.kode_program_studi
        JOIN akd_fakultas ON akd_mahasiswa.kode_fakultas=akd_fakultas.kode_fakultas JOIN akd_jenjang_pendidikan ON akd_jenjang_pendidikan.kode_jenjang_pendidikan=akd_fakultas.kode_jenjang_pendidikan  LEFT JOIN  akd_kelengkapan_transkrip ON akd_kelengkapan_transkrip.nim=akd_mahasiswa.nim LEFT JOIN simpeg_pegawai ON akd_program_studi.pimpinan_prodi=simpeg_pegawai.id WHERE akd_mahasiswa.nim='" . $request->nim . "' ");
        return $gettranskipnilai_cetak;
    }
    public function tampilno_transkip()
    {
        $tampilno_transkip = collect(DB::select("SELECT * FROM akd_kelengkapan_transkrip ORDER BY id DESC"))->first();
        return $tampilno_transkip;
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
        WHERE b.kode_program_studi = '" . $request->kode_prodi . "' AND id_dosen_wali='" . $request->id_pegawai . "'
        ORDER BY a.id_mhs DESC");
        return $list_mhs_already;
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

    public function edittranskipakademik(Request $request)
    {
        // $tgl = (isset($request->tgl)) ? Carbon::createFromFormat('d-m-Y', $request->tgl)->format('Y-m-d') : '';
        $nim =  $request->enim;
        $list_ba = collect(DB::select("SELECT * FROM akd_kelengkapan_transkrip WHERE nim = '$nim'"))->count();

        if ($list_ba > 0) {
            $edittranskipnilai = DB::table('akd_kelengkapan_transkrip')
                ->where('nim', $request->enim)
                ->update([
                    'no_transkrip'  =>  $request->no_transkip,
                    'no_sk'  =>  $request->no_sk_banpt,
                    'status_akreditasi'  =>  $request->status_akreditasi,
                    'tanggal_yudicium'  =>  $request->tgl_yudisium,
                    'tanggal_lulus'  =>  $request->tgl_lulus,
                    'judul_skripsi_indo'  =>  $request->judul_skripsi_indo,
                    'no_ijazah'  =>  $request->no_ijazah,
                    'judul_skripsi_inggris'  =>  $request->judul_skripsi_inggris
                ]);
        } else {
            DB::table('akd_kelengkapan_transkrip')->insert([
                'nim'  =>  $request->enim,
                'no_transkrip'  =>  $request->no_transkip,
                'no_sk'  =>  $request->no_sk_banpt,
                'status_akreditasi'  =>  $request->status_akreditasi,
                'tanggal_yudicium'  =>  $request->tgl_yudisium,
                'tanggal_lulus'  =>  $request->tgl_lulus,
                'judul_skripsi_indo'  =>  $request->judul_skripsi_indo,
                'no_ijazah'  =>  $request->no_ijazah,
                'judul_skripsi_inggris'  =>  $request->judul_skripsi_inggris,
                'keterangan'  =>  'A'
            ]);
            DB::table('akd_mahasiswa')
                ->where('nim', $request->enim)
                ->update([
                    'lulus'  =>  '1'
                ]);
            // $statuslulus = DB::table('akd_mahasiswa')
            // ->where('nim', $request->enim)
            //     ->update([
            //         'lulus'  =>  '1'
            //     ]);
        }
        return response()->json(['success' => 'Berhasil ditambahkan !']);
    }

    public function ceknimakademik(Request $request)
    {
        $nim =  $request->nim;
        $ceknimakademik = DB::table('akd_kelengkapan_transkrip')->where('nim', $nim)->get();
        return $ceknimakademik;
    }
    public function edittampilagama()
    {
        $edittampilagama = DB::select("SELECT * FROM mst_agama");
        return $edittampilagama;
    }
    public function edittampilkelas()
    {
        $edittampilkelas = DB::select("SELECT * FROM akd_program_pendidikan");
        return $edittampilkelas;
    }
    public function edittampilstatusnikah()
    {
        $edittampilstatusnikah = DB::select("SELECT * FROM mst_status_nikah");
        return $edittampilstatusnikah;
    }
    public function edittampiljalurpmb()
    {
        $edittampiljalurpmb = DB::select("SELECT * FROM adm_jalur_pmb");
        return $edittampiljalurpmb;
    }
    public function edittampilkewarganegaraan()
    {
        $edittampilkewarganegaraan = DB::select("SELECT * FROM mst_kewarganegaraan");
        return $edittampilkewarganegaraan;
    }
    public function edittampiljenjangpendidikan()
    {
        $edittampiljenjangpendidikan = DB::select("SELECT * FROM mst_pendidikan");
        return $edittampiljenjangpendidikan;
    }
    public function edittampiljenispekerjaan()
    {
        $edittampiljenispekerjaan = DB::select("SELECT * FROM mst_pekerjaan");
        return $edittampiljenispekerjaan;
    }
    public function edittampilpenghasilan()
    {
        $edittampilpenghasilan = DB::select("SELECT * FROM mst_penghasilan");
        return $edittampilpenghasilan;
    }

    public function modal_sks_ambil2(Request $request)
    {
        $modal_sks_ambil2 = DB::select("SELECT g.smt_matakuliah,c.semester,c.tahun,c.nim,SUM(g.sks_matakuliah) AS sks,ROUND(SUM(a.nilai_akhir_angka * g.sks_matakuliah)/SUM(g.sks_matakuliah),2) AS ips
        FROM akd_detail_krs a JOIN akd_krs b JOIN akd_heregistrasi c JOIN akd_kelas_kuliah d JOIN akd_penawaran_matakuliah e JOIN akd_matakuliah g
        WHERE a.id_krs=b.id_krs AND b.id_heregistrasi=c.id_heregistrasi AND a.id_kelas=d.id_kelas AND d.id_tawar=e.id_tawar AND e.id_matakuliah=g.id_matakuliah AND c.nim='$request->nim' GROUP BY c.tahun,c.semester");
        return $modal_sks_ambil2;
    }

    public function modal_ips_ambil(Request $request)
    {
        $modal_ips_ambil = DB::select("SELECT tabel1.nim,SUM(tabel1.sks_matakuliah) AS sks,ROUND(SUM(tabel1.sks_matakuliah * akd_predikat_nilai_huruf.mutu)/SUM(tabel1.sks_matakuliah),2) AS ipk FROM (SELECT akd_matakuliah.sks_matakuliah,akd_transkrip.nim,MIN(akd_transkrip.nilai) AS nilai
        FROM akd_transkrip JOIN akd_matakuliah ON akd_transkrip.id_matakuliah=akd_matakuliah.id_matakuliah WHERE akd_transkrip.nim='$request->nim'
        GROUP BY akd_matakuliah.id_matakuliah ORDER BY akd_transkrip.id_matakuliah ASC) AS tabel1 JOIN akd_predikat_nilai_huruf ON tabel1.nilai=akd_predikat_nilai_huruf.nilai_huruf_akhir");
        return $modal_ips_ambil;
    }
    public function edittampilkegiatanakademik()
    {
        $edittampilkegiatanakademik = DB::select("SELECT * FROM akd_kalender_akademik WHERE NOT nama_kegiatan='null' GROUP BY nama_kegiatan ORDER BY kode_kegiatan_akademik ASC");
        return $edittampilkegiatanakademik;
    }
    public function tampil_kerjapraktek()
    {
        $tampilkerjapraktek = DB::select("SELECT a.*, d.nim, d.nama_mahasiswa, CONCAT_WS('', b.gelar_depan, b.nama, b.gelar_belakang) AS namapembimbing1, CONCAT_WS('', c.gelar_depan, c.nama, c.gelar_belakang) AS namapembimbing2, CONCAT_WS('', j.gelar_depan, j.nama, j.gelar_belakang) AS namapenguji1, CONCAT_WS('', e.gelar_depan, e.nama, e.gelar_belakang) AS namapenguji2 FROM akd_kerja_praktek a LEFT JOIN akd_mahasiswa d ON d.nim=a.nim LEFT JOIN simpeg_pegawai b ON a.pembimbing1=b.id LEFT JOIN simpeg_pegawai c ON a.pembimbing2=c.id LEFT JOIN simpeg_pegawai j ON a.penguji1=j.id LEFT JOIN simpeg_pegawai e ON a.penguji2=e.id");

        return $tampilkerjapraktek;
    }
    public function tampil_skripsi()
    {
        $tampilskripsi = DB::select("SELECT a.*, d.nim, d.nama_mahasiswa, CONCAT_WS('', b.gelar_depan, b.nama, b.gelar_belakang) AS namapembimbing1, CONCAT_WS('', c.gelar_depan, c.nama, c.gelar_belakang) AS namapembimbing2, CONCAT_WS('', j.gelar_depan, j.nama, j.gelar_belakang) AS namapenguji1, CONCAT_WS('', e.gelar_depan, e.nama, e.gelar_belakang) AS namapenguji2, CONCAT_WS('', k.gelar_depan, k.nama, k.gelar_belakang) AS namapenguji3 FROM akd_skripsi a LEFT JOIN akd_mahasiswa d ON d.nim=a.nim LEFT JOIN simpeg_pegawai b ON a.pembimbing1=b.id LEFT JOIN simpeg_pegawai c ON a.pembimbing2=c.id LEFT JOIN simpeg_pegawai j ON a.penguji1=j.id LEFT JOIN simpeg_pegawai e ON a.penguji2=e.id LEFT JOIN simpeg_pegawai k ON a.penguji3=k.id");

        return $tampilskripsi;
    }
    public function dosen_tampil_kerjapraktek(Request $request)
    {
        $kode_dosen = $request->kode_dosen;
        $tampilkerjapraktek = DB::select("SELECT a.*, d.nama_mahasiswa, e.nama_program_studi, CONCAT_WS('', b.gelar_depan, b.nama, b.gelar_belakang) AS namapembimbing1, CONCAT_WS('', c.gelar_depan, c.nama, c.gelar_belakang) AS namapembimbing2 FROM akd_kerja_praktek a
  LEFT JOIN simpeg_pegawai b ON a.pembimbing1=b.id LEFT JOIN simpeg_pegawai c ON a.pembimbing2=c.id LEFT JOIN akd_mahasiswa d ON a.nim=d.nim LEFT JOIN akd_program_studi e ON d.kode_program_studi=e.kode_program_studi WHERE a.pembimbing1 = '$kode_dosen' OR a.pembimbing2 = '$kode_dosen'");
        return response()->json($tampilkerjapraktek);
    }
    public function dosen_tampil_skripsi(Request $request)
    {
        $kode_dosen = $request->kode_dosen;
        $tampilskripsi = DB::select("SELECT a.*, d.nama_mahasiswa, e.nama_program_studi, CONCAT_WS('', b.gelar_depan, b.nama, b.gelar_belakang) AS namapembimbing1, CONCAT_WS('', c.gelar_depan, c.nama, c.gelar_belakang) AS namapembimbing2 FROM akd_skripsi a
  LEFT JOIN simpeg_pegawai b ON a.pembimbing1=b.id LEFT JOIN simpeg_pegawai c ON a.pembimbing2=c.id LEFT JOIN akd_mahasiswa d ON a.nim=d.nim LEFT JOIN akd_program_studi e ON d.kode_program_studi=e.kode_program_studi WHERE a.pembimbing1 = '$kode_dosen' OR a.pembimbing2 = '$kode_dosen'");

        return $tampilskripsi;
    }
    public function beban_sks_dosen(Request $request)
    {
        $bebansksdosen = DB::select("SELECT akd_beban_sks_dosen.*, CONCAT_WS(' ', gelar_depan, simpeg_pegawai.nama,gelar_belakang) AS nama_dosen,
        kode_prodi, nama_program_studi, akd_program_studi.kode_fakultas, simpeg_pegawai.nidn
        FROM akd_beban_sks_dosen
        LEFT JOIN simpeg_pegawai ON akd_beban_sks_dosen.id_pegawai = simpeg_pegawai.id
        LEFT JOIN akd_program_studi ON akd_program_studi.kode_program_studi = simpeg_pegawai.kode_prodi
        LEFT JOIN akd_fakultas ON akd_fakultas.kode_fakultas = akd_program_studi.kode_fakultas
        LEFT JOIN akd_mreg ON akd_mreg.id_mreg = akd_beban_sks_dosen.id_mreg
        WHERE kode_jenis='1' AND akd_beban_sks_dosen.id_mreg LIKE '%" . $request->id_mreg . "%' ORDER BY nidn DESC");
        return $bebansksdosen;
    }

    public function select_list_dosen(Request $request)
    {

        // Ambil data berdasarkan kode_program_studi
        $select_list_dosen = DB::table('simpeg_pegawai')
            // ->whereNotNull('simpeg_pegawai.id') // Hanya ambil data yang tidak NULL
            ->select('id', DB::raw("CONCAT(nidn, ' ', gelar_depan,' ', nama,'',gelar_belakang) as text"))
            ->distinct()
            ->get();
        return response()->json(['data' => $select_list_dosen]);
    }
    public function tampiltahunajaran()
    {
        $tampiltahunajaran = DB::select("SELECT * FROM akd_mreg order by tahun_akademik ASC");
        return $tampiltahunajaran;
    }
    public function tampilprogram_pendidikan()
    {
        $tampilprogram_pendidikan = DB::select("SELECT * FROM akd_program_pendidikan order by kode_program_pendidikan ASC");
        return $tampilprogram_pendidikan;
    }
    public function tampilagama_maba()
    {
        $tampilagama_maba = DB::select("SELECT * FROM mst_agama order by kode_agama ASC");
        return $tampilagama_maba;
    }
    public function tampilkewarganegaraan()
    {
        $tampilkewarganegaraan = DB::select("SELECT * FROM mst_kewarganegaraan order by kode_kewarganegaraan ASC");
        return $tampilkewarganegaraan;
    }
    public function tampilpekerjaan()
    {
        $tampilpekerjaan = DB::select("SELECT * FROM mst_pekerjaan order by pekerjaan_id ASC");
        return $tampilpekerjaan;
    }
    public function tampilpenghasilan()
    {
        $tampilpenghasilan = DB::select("SELECT * FROM mst_penghasilan order by penghasilan_id ASC");
        return $tampilpenghasilan;
    }
    public function tampilpendidikan()
    {
        $tampilpendidikan = DB::select("SELECT * FROM mst_pendidikan order by pendidikan_id ASC");
        return $tampilpendidikan;
    }
    public function tampiljenis_kelamin()
    {
        $tampiljenis_kelamin = DB::select("SELECT * FROM mst_jenis_kelamin order by id ASC");
        return $tampiljenis_kelamin;
    }
    public function tampilstatuskeuregistrasi()
    {
        $tampilstatuskeuregistrasi = DB::select("SELECT status_keu FROM adm_camaba GROUP BY status_keu");
        return $tampilstatuskeuregistrasi;
    }

    public function simpan_bebansksdosen(Request $request)
    {

        $simpan_bebansksdosen = DB::table('akd_beban_sks_dosen')->insert([
            'id_pegawai'  =>  $request->id_pegawai,
            'jumlah_sks'  =>  $request->jumlah_sks,
            'id_mreg'  =>  $request->id_mregtambah,
            'name_created'  =>  $request->name_created,
            'at_created'  =>  now()
        ]);
        return $simpan_bebansksdosen;
    }

    public function hapus_bebansksdosen(Request $request)
    {
        $hapusbebansksdosen = DB::table('akd_beban_sks_dosen')->where('id_pegawai', $request->id)->delete();
        return $hapusbebansksdosen;
    }

    public function edit_bebansksdosen(Request $request)
    {
        $editbebansksdosen = DB::table('akd_beban_sks_dosen')
            ->where('id_pegawai', $request->eid_pegawai)
            ->update([
                'id_mreg'  =>  $request->eid_mreg,
                'jumlah_sks'  =>  $request->ejumlah_sks,
                'name_updated'  =>  $request->ename_created,
                'up_created'  =>  now()
            ]);
        return $editbebansksdosen;
    }
    public function tampilmreg()
    {

        $tampilmreg = DB::select("SELECT * FROM akd_mreg order by tahun_akademik DESC");

        return $tampilmreg;
    }
    public function periode_yudisium(Request $request)
    {
        $periodeyudisium = DB::select("SELECT *, CONCAT_WS(' | ', tahun, IF(semester =1, 'Ganjil', 'Genap')) AS periode_akademik, CONCAT_WS(' | ', tahun, semester) AS nama_periode
        FROM akd_periode_yudisium
        LEFT JOIN akd_mreg ON akd_mreg.id_mreg = akd_periode_yudisium.id_mreg
        WHERE akd_periode_yudisium.id_mreg LIKE '%" . $request->id_mreg . "%' ORDER BY tahun_akademik DESC");
        return $periodeyudisium;
    }

    public function simpan_periodeyudisium(Request $request)
    {

        $simpan_periodeyudisium = DB::table('akd_periode_yudisium')->insert([
            'tgl_yudisium'  =>  $request->tgl_yudisium,
            'awal_pendaftaran'  =>  $request->awal_pendaftaran,
            'akhir_pendaftaran'  =>  $request->akhir_pendaftaran,
            'id_mreg'  =>  $request->id_mregtambah,
            'name_created'  =>  $request->name_created,
            'at_created'  =>  now()
        ]);
        return $simpan_periodeyudisium;
    }

    public function hapus_periodeyudisium(Request $request)
    {
        $hapusperiodeyudisium = DB::table('akd_periode_yudisium')->where('id_yudisium', $request->id)->delete();
        return $hapusperiodeyudisium;
    }

    public function edit_periodeyudisium(Request $request)
    {
        $editperiodeyudisium = DB::table('akd_periode_yudisium')
            ->where('id_yudisium', $request->eid_yudisium)
            ->update([
                'id_mreg'  =>  $request->eid_mreg,
                'tgl_yudisium'  =>  $request->etgl_yudisium,
                'awal_pendaftaran'  =>  $request->eawal_pendaftaran,
                'akhir_pendaftaran'  =>  $request->eakhir_pendaftaran,
                'name_updated'  =>  $request->ename_created,
                'up_created'  =>  now()
            ]);
        return $editperiodeyudisium;
    }
    public function tampil_aktivitasmahasiswa()
    {
        $tampilaktivitasmahasiswa = DB::select("SELECT *, CONCAT_WS(' | ', d.nama_fakultas, e.nama_program_studi) AS fakultas_prodi, CONCAT_WS(' ', c.gelar_depan, c.nama, c.gelar_belakang) AS pembimbing FROM akd_aktivitas_mahasiswa a
  LEFT JOIN akd_mahasiswa b ON a.nim=b.nim LEFT JOIN simpeg_pegawai c ON a.id_pembimbing=c.id LEFT JOIN akd_fakultas d ON b.kode_fakultas=d.kode_fakultas LEFT JOIN akd_program_studi e ON b.kode_program_studi=e.kode_program_studi");

        return $tampilaktivitasmahasiswa;
    }
    public function tampil_mbkmmahasiswa()
    {
        $tampilmbkmmahasiswa = DB::select("SELECT *, CONCAT_WS(' | ', d.nama_fakultas, e.nama_program_studi) AS fakultas_prodi, CONCAT_WS(' ', c.gelar_depan, c.nama, c.gelar_belakang) AS pembimbing FROM akd_mbkm_mahasiswa a
  LEFT JOIN akd_mahasiswa b ON a.nim=b.nim LEFT JOIN simpeg_pegawai c ON a.id_pembimbing=c.id LEFT JOIN akd_fakultas d ON b.kode_fakultas=d.kode_fakultas LEFT JOIN akd_program_studi e ON b.kode_program_studi=e.kode_program_studi");

        return $tampilmbkmmahasiswa;
    }
    public function dosen_tampil_aktivitasmahasiswa(Request $request)
    {
        $kode_dosen = $request->kode_dosen;
        $tampilaktivitasmahasiswa = DB::select("SELECT *,a.id AS id_aktivitas, CONCAT_WS(' | ', d.nama_fakultas, e.nama_program_studi) AS fakultas_prodi, CONCAT_WS(' ', c.gelar_depan, c.nama, c.gelar_belakang) AS dosen_wali FROM akd_aktivitas_mahasiswa a
  LEFT JOIN akd_mahasiswa b ON a.nim=b.nim LEFT JOIN simpeg_pegawai c ON b.id_dosen_wali=c.id LEFT JOIN akd_fakultas d ON b.kode_fakultas=d.kode_fakultas LEFT JOIN akd_program_studi e ON b.kode_program_studi=e.kode_program_studi WHERE b.id_dosen_wali = '$kode_dosen'");

        return $tampilaktivitasmahasiswa;
    }
    public function dosen_tampil_mbkmmahasiswa(Request $request)
    {
        $kode_dosen = $request->kode_dosen;
        $tampilmbkmmahasiswa = DB::select("SELECT *,a.id AS id_mbkm, CONCAT_WS(' | ', d.nama_fakultas, e.nama_program_studi) AS fakultas_prodi, CONCAT_WS(' ', c.gelar_depan, c.nama, c.gelar_belakang) AS dosen_wali FROM akd_mbkm_mahasiswa a
        LEFT JOIN akd_mahasiswa b ON a.nim=b.nim LEFT JOIN simpeg_pegawai c ON b.id_dosen_wali=c.id LEFT JOIN akd_fakultas d ON b.kode_fakultas=d.kode_fakultas LEFT JOIN akd_program_studi e ON b.kode_program_studi=e.kode_program_studi WHERE b.id_dosen_wali = '$kode_dosen'");

        return $tampilmbkmmahasiswa;
    }
    public function tampil_daftaryudisium(Request $request)
    {
        $thn = $request->tahunangkatan;
        $nama_prodinya = $request->nama_prodinya;
        $tampildaftaryudisium = DB::select("SELECT 
        a.id,
        a.nim,
        b.nama_mahasiswa,
        b.tahun_angkatan,
        c.id_yudisium AS kd_mreg,
        CONCAT_WS(' ', d.tahun, IF(d.semester = 1, 'Ganjil', 'Genap')) AS periode_akademik,
        e.nama_program_studi,
        SUM(krs.sks_ambil) AS total_sks_ditempuh,
        (
            (d.tahun - b.tahun_angkatan) * 2 + d.semester
        ) AS total_semester_ideal,
        (SELECT COUNT(DISTINCT CONCAT(tahun, '-', semester))
        FROM akd_heregistrasi h
        WHERE h.nim = a.nim
        ) AS total_semester_ditempuh,
        -- Hitung IPK
        (
            SELECT
                ROUND(SUM(pm.sks_matakuliah * dk.nilai_akhir_angka) / NULLIF(SUM(pm.sks_matakuliah), 0), 2)
            FROM
                akd_detail_krs dk
            JOIN akd_krs k ON dk.id_krs = k.id_krs
            JOIN akd_heregistrasi h ON k.id_heregistrasi = h.id_heregistrasi
            JOIN akd_kelas_kuliah kk ON dk.id_kelas = kk.id_kelas
            JOIN akd_penawaran_matakuliah pm ON kk.id_tawar = pm.id_tawar
            WHERE
                h.nim = a.nim
                AND dk.nilai_akhir_angka IS NOT NULL
        ) AS ipk

    FROM akd_yudisium a
    LEFT JOIN akd_mahasiswa b ON a.nim = b.nim
    LEFT JOIN akd_periode_yudisium c ON a.id_yudisium = c.id_mreg
    LEFT JOIN akd_mreg d ON c.id_mreg = d.id_mreg
    LEFT JOIN akd_program_studi e ON b.kode_program_studi = e.kode_program_studi
    INNER JOIN akd_heregistrasi h ON h.nim = a.nim
    INNER JOIN akd_krs krs ON h.id_heregistrasi = krs.id_heregistrasi

    WHERE 
        b.tahun_angkatan LIKE '%$thn%' 
        AND e.nama_program_studi LIKE '%$nama_prodinya%'

    GROUP BY 
        a.id, a.nim, b.nama_mahasiswa, b.tahun_angkatan, c.id_yudisium, 
        d.tahun, d.semester, e.nama_program_studi");

        return $tampildaftaryudisium;
    }
    public function tampilperiodeyudisium()
    {

        $tampilperiodeyudisium = DB::select("SELECT *,a.id_mreg AS kd_mreg, CONCAT_WS(' ', tahun, IF(semester =1, 'Ganjil', 'Genap')) AS periode_akademik, CONCAT_WS(' ', tahun, semester) AS nama_periode FROM akd_periode_yudisium a LEFT JOIN akd_mreg b ON a.id_mreg=b.id_mreg ORDER BY tahun_akademik DESC");

        return $tampilperiodeyudisium;
    }
    public function select_mahasiswa_yudisium()
    {
        $select_mahasiswa_yudisium = DB::table('akd_mahasiswa')
            ->where('lulus', 0) // Tidak perlu 'akd_mahasiswa.lulus' karena sudah dalam tabel utama
            ->distinct()
            ->get();

        return response()->json(['data' => $select_mahasiswa_yudisium]);
    }


    public function hapus_yudisiummhs(Request $request)
    {
        $hapusyudisiummhs = DB::table('akd_yudisium')->where('id', $request->id)->delete();
        return $hapusyudisiummhs;
    }

    public function edit_yudisiummhs(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $edityudisiummhs = DB::table('akd_yudisium')
            ->where('id', $request->id)
            ->update([
                'id_yudisium'  =>  $request->eid_yudisium,
                'nim'  =>  $request->enim,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        return $edityudisiummhs;
    }
    public function tampil_nomordokumen(Request $request)
    {
        $thn = $request->tahunangkatan;
        $nama_prodinya = $request->nama_prodinya;
        $tampilnomordokumen = DB::select("SELECT *,a.nim AS nim_mhs, apd.no_ijazah AS nomor_ijazah,
  CONCAT_WS(' ', d.tahun, IF(d.semester =1, 'Ganjil', 'Genap'), CONCAT_WS(' ', d.tahun, d.semester)) AS periode_akademik,
  CONCAT(RIGHT(YEAR(CURDATE()), 2),LPAD(b.kode_program_studi, 3, '0'),
    CASE
      WHEN camaba.kode_jalur_pmb = '1' THEN '410'
      ELSE '420'
    END,
    LPAD(
      ROW_NUMBER() OVER (
        PARTITION BY b.kode_program_studi, camaba.kode_jalur_pmb
        ORDER BY camaba.nik
      ),
      4,
      '0'
    )
  ) AS no_transkrip
FROM akd_yudisium a
LEFT JOIN akd_draft_transkrip_ijazah adti ON a.nim = adti.nim
LEFT JOIN akd_penomoran_dokumen apd ON a.no_sk_yudisium = apd.no_sk_yudisium
LEFT JOIN akd_mahasiswa b ON a.nim = b.nim
LEFT JOIN akd_periode_yudisium c ON a.id_yudisium = c.id_mreg
LEFT JOIN akd_mreg d ON c.id_mreg = d.id_mreg
LEFT JOIN akd_program_studi e ON b.kode_program_studi = e.kode_program_studi
LEFT JOIN adm_camaba camaba ON b.no_pendaftaran = camaba.no_pendaftaran
WHERE
  b.tahun_angkatan LIKE '%$thn%'
  AND e.nama_program_studi LIKE '%$nama_prodinya%'
");

        return $tampilnomordokumen;
    }

    public function edit_skyudisiummhs(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editskyudisium = DB::table('akd_yudisium')
            ->where('id', $request->editid)
            ->update([
                'no_sk_yudisium'  =>  $request->no_sk_yudisium,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        $editskdokumen = DB::table('akd_penomoran_dokumen')
            ->where('nim', $request->enim5)
            ->update([
                'no_sk_yudisium'  =>  $request->no_sk_yudisium,
                'tgl_sk_yudisium'  =>  $request->tgl_sk_yudisium,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        return $editskyudisium;
    }

    public function edit_skijazahmhs(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editskijazah = DB::table('akd_penomoran_dokumen')
            ->where('id', $request->eid)
            ->update([
                'no_ijazah'  =>  $request->no_sk_ijazah,
                'tgl_ijazah'  =>  $request->tgl_sk_ijazah,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        return $editskijazah;
    }

    public function edit_ijazahnasionalmhs(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editijazahnasional = DB::table('akd_penomoran_dokumen')
            ->where('id', $request->eid2)
            ->update([
                'no_ijazah_nasional'  =>  $request->no_ijazah_nasional,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        return $editijazahnasional;
    }

    public function edit_pengambilanijazahmhs(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editpengambilanijazah = DB::table('akd_penomoran_dokumen')
            ->where('id', $request->eid3)
            ->update([
                'tgl_pengambilan_ijazah'  =>  $request->tgl_pengambilan_ijazah,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        return $editpengambilanijazah;
    }
    public function hapus_skijazahmhs(Request $request)
    {
        $hapusskijazahmhs = DB::table('akd_penomoran_dokumen')->where('id', $request->id)->delete();
        return $hapusskijazahmhs;
    }

    public function edit_sktranskripmhs(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editsktranskrip = DB::table('akd_penomoran_dokumen')
            ->where('id', $request->eid)
            ->update([
                'no_transkrip'  =>  $request->no_sk_transkrip,
                'tgl_tanskrip'  =>  $request->tgl_sk_transkrip,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        return $editsktranskrip;
    }
    public function hapus_sktranskripmhs(Request $request)
    {
        $hapussktranskripmhs = DB::table('akd_penomoran_dokumen')->where('id', $request->id)->delete();
        return $hapussktranskripmhs;
    }
    public function select_penguji()
    {
        $select_penguji = DB::table('simpeg_pegawai')
            ->whereNotNull('id') // Hanya ambil data yang memiliki ID
            ->select('id', DB::raw("CONCAT(nidn, ' ', COALESCE(gelar_depan, ''), ' ', nama, ' ', COALESCE(gelar_belakang, '')) as text"))
            ->distinct()
            ->get()
            ->filter(function ($item) {
                return trim($item->text) !== 'null' && trim($item->text) !== '';
            }) // Menghapus "null" dan string kosong
            ->sortBy(function ($item) {
                return $item->text === '------' ? PHP_INT_MAX : $item->text;
            }) // Memindahkan "------" ke bawah
            ->values(); // Reset index array

        return response()->json(['data' => $select_penguji]);
    }


    public function edit_pengujikerjapraktek(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editpenguji = DB::table('akd_kerja_praktek')
            ->where('id', $request->eid2)
            ->update([
                'penguji1'  =>  $request->penguji1,
                'penguji2'  =>  $request->penguji2,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        return $editpenguji;
    }
    public function edit_pengujiskripsi(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editpenguji = DB::table('akd_skripsi')
            ->where('id', $request->eid2)
            ->update([
                'penguji1'  =>  $request->penguji1,
                'penguji2'  =>  $request->penguji2,
                'penguji3'  =>  $request->penguji3,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        return $editpenguji;
    }

    public function edit_skyudisium(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editskyudisium = DB::table('akd_yudisium')
            ->where('nim', $request->enim4)
            ->update([
                'no_sk_yudisium'  =>  $request->no_sk_yudisium4,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        $editskdokumen = DB::table('akd_penomoran_dokumen')
            ->where('nim', $request->enim4)
            ->update([
                'no_sk_yudisium'  =>  $request->no_sk_yudisium4,
                'tgl_sk_yudisium'  =>  $request->tgl_sk_yudisium4,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        return $editskyudisium;
    }
    public function edit_sktranskrip(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editsktranskrip = DB::table('akd_penomoran_dokumen')
            ->where('nim', $request->enim5)
            ->update([
                'no_transkrip'  =>  $request->no_sk_transkrip5,
                'tgl_tanskrip'  =>  $request->tgl_sk_transkrip5,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        return $editsktranskrip;
    }
    public function edit_penomoran_dokumen(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editskyudisium = DB::table('akd_yudisium')
            ->where('nim', $request->enim6)
            ->update([
                'no_sk_yudisium'  =>  $request->no_sk_yudisium6,
                'no_ijazah'  =>  $request->no_sk_ijazah6,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        $editpenomoranijazah = DB::table('akd_penomoran_dokumen')
            ->where('nim', $request->enim5)
            ->update([
                'no_sk_yudisium'  =>  $request->no_sk_yudisium6,
                'tgl_sk_yudisium'  =>  $request->tgl_sk_yudisium6,
                'no_ijazah'  =>  $request->no_sk_ijazah6,
                'tgl_tanskrip'  =>  $request->tgl_sk_ijazah6,
                'no_transkrip'  =>  $request->no_sk_transkrip6,
                'tgl_tanskrip'  =>  $request->tgl_sk_transkrip6,
                'no_ijazah_nasional'  =>  $request->no_ijazah_nasional6,
                'tgl_pengambilan_ijazah'  =>  $request->tgl_pengambilan_ijazah6,
                'name_updated' => $sessionNama,
                'updated_at' => now()
            ]);
        return $editpenomoranijazah;
    }

    // Master Kuesioner Pertanyaan Dosen
    public function tampilpertanyaandosen()
    {
        $pertanyaandosen = DB::select("SELECT * FROM akd_pertanyaan_dosen where id_pertanyaan order by id_pertanyaan asc");
        return $pertanyaandosen;
    }
    public function simpan_pertanyaandosen(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');

        $simpanpertanyaandosen = DB::table('akd_pertanyaan_dosen')->insert([
            'pertanyaan_dosen'  =>  $request->pertanyaan_dosen,
            'created_name'  =>  $sessionNama
        ]);
        return $simpanpertanyaandosen;
    }

    public function edit_pertanyaandosen(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editpertanyaandosen = DB::table('akd_pertanyaan_dosen')
            ->where('id_pertanyaan', $request->id_pertanyaan)
            ->update([
                'pertanyaan_dosen'  =>  $request->epertanyaan_dosen,
                'aktif'           => $request->eaktif,
                'updated_name'  =>  $sessionNama,
                'updated_at' => now()
            ]);
        return $editpertanyaandosen;
    }

    public function hapus_pertanyaandosen(Request $request)
    {
        $hapuspertanyaandosen = DB::table('akd_pertanyaan_dosen')->where('id_pertanyaan', $request->id_pertanyaan)->delete();
        return $hapuspertanyaandosen;
    }

    // Master Kuesioner Pertanyaan Universitas
    public function tampilpertanyaanuniv()
    {
        $pertanyaanuniv = DB::select("SELECT * FROM akd_pertanyaan_univ where id_pertanyaan order by id_pertanyaan asc");
        return $pertanyaanuniv;
    }
    public function simpan_pertanyaanuniv(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');

        $simpanpertanyaanuniv = DB::table('akd_pertanyaan_univ')->insert([
            'pertanyaan_univ'  =>  $request->pertanyaan_univ,
            'created_name'  =>  $sessionNama
        ]);
        return $simpanpertanyaanuniv;
    }

    public function edit_pertanyaanuniv(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');
        $editpertanyaanuniv = DB::table('akd_pertanyaan_univ')
            ->where('id_pertanyaan', $request->id_pertanyaan)
            ->update([
                'pertanyaan_univ'  =>  $request->epertanyaan_univ,
                'aktif'           => $request->eaktif,
                'updated_name'  =>  $sessionNama,
                'updated_at' => now()
            ]);
        return $editpertanyaanuniv;
    }

    public function hapus_pertanyaanuniv(Request $request)
    {
        $hapuspertanyaanuniv = DB::table('akd_pertanyaan_univ')->where('id_pertanyaan', $request->id_pertanyaan)->delete();
        return $hapuspertanyaanuniv;
    }
    // Penilaian Kuesioner Dosen
    public function datakuesionerdosen(Request $request)
    {
        $thn = $request->tahunajaran;
        $datakuesionerdosen = DB::select("SELECT *, CONCAT_WS('', sp1.gelar_depan, sp1.nama, sp1.gelar_belakang) AS dosen1 FROM akd_kuesioner_dosen a LEFT JOIN akd_penawaran_matakuliah b ON b.id_tawar=a.id_penawaran_matkul LEFT JOIN akd_program_studi d ON d.kode_program_studi=b.kode_program_studi LEFT JOIN akd_matakuliah e ON b.id_matakuliah=e.id_matakuliah LEFT JOIN simpeg_pegawai sp1 ON sp1.id = b.kode_dosen LEFT JOIN akd_kelas_kuliah f ON f.id_tawar=b.id_tawar where b.tahun LIKE '%$thn%' GROUP BY a.id_penawaran_matkul ORDER BY a.tgl_penilaian ASC");
        return $datakuesionerdosen;
    }
    public function tampiltahunpenawaran()
    {
        $tampiltahunpenawaran = DB::select("SELECT tahun FROM akd_penawaran_matakuliah group by tahun order by tahun desc");
        return $tampiltahunpenawaran;
    }
    // Penilaian Kuesioner Dosen
    public function listkuesionerdosen(Request $request)
    {
        $datakuesionerdosen = DB::select("SELECT akd_mahasiswa.nama_mahasiswa AS nama_mhs, akd_heregistrasi.nim AS nim_mhs, akd_mahasiswa.semester AS smt_mhs, 
        FROM akd_detail_krs
        LEFT JOIN akd_krs ON akd_krs.id_krs = akd_detail_krs.id_krs
        LEFT JOIN akd_kelas_kuliah ON akd_detail_krs.id_kelas = akd_kelas_kuliah.id_kelas
        LEFT JOIN akd_penawaran_matakuliah ON akd_kelas_kuliah.id_tawar = akd_penawaran_matakuliah.id_tawar
        LEFT JOIN akd_heregistrasi ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi
        LEFT JOIN akd_mahasiswa ON akd_mahasiswa.nim = akd_heregistrasi.nim WHERE akd_kelas_kuliah.id_tawar='" . $request->id_tawar . "'");
    }
    // Penilaian Kuesioner Dosen
    public function datakuesioneruniv(Request $request)
    {
        $thn = $request->tahunangkatan;
        $prd = $request->nama_program_studi;
        $datakuesioneruniv = DB::select("SELECT * FROM akd_kuesioner_univ a LEFT JOIN akd_mahasiswa b ON b.nim=a.nim LEFT JOIN akd_program_studi c ON c.kode_program_studi=b.kode_program_studi WHERE b.tahun_angkatan LIKE '%$thn%' AND c.nama_program_studi LIKE '%$prd%' GROUP BY a.nim ORDER BY a.tgl_penilaian ASC");
        return $datakuesioneruniv;
    }
    public function tampiltahunmhs()
    {
        $tampiltahunmhs = DB::select("SELECT tahun_angkatan FROM akd_mahasiswa group by tahun_angkatan order by tahun_angkatan desc");
        return $tampiltahunmhs;
    }

    public function list_kuesioner_univ(Request $request)
    {
        $list_kuesioner_univ = DB::select("SELECT * FROM akd_kuesioner_univ a LEFT JOIN akd_pertanyaan_univ b ON a.id_pertanyaan=b.id_pertanyaan WHERE a.nim = '$request->nim'");
        return $list_kuesioner_univ;
    }
    public function list_kuesioner_univ2(Request $request)
    {
        $list_kuesioner_univ2 = DB::select("SELECT *, a.nim AS nim_mhs, d.semester AS smt_mhs2 FROM akd_heregistrasi d LEFT JOIN akd_kuesioner_univ a ON d.id_heregistrasi=a.id_herregistrasi LEFT JOIN akd_mahasiswa b ON b.nim=a.nim LEFT JOIN akd_program_studi c ON c.kode_program_studi=b.kode_program_studi WHERE a.nim = '" . $request->nim_mhs . "' GROUP BY a.id_herregistrasi ASC");
        return $list_kuesioner_univ2;
    }
    public function data_pengajuanujian(Request $request)
    {

        if ($request->tipe == 'Dekanat') {
            $pengajuanujian = DB::select("SELECT
                akd_penawaran_matakuliah.*,
                akd_matakuliah.*,
                akd_kelas_kuliah.*,
                akd_program_studi.*,
                CONCAT_WS('-', DATE_FORMAT(jam_mulai,'%H:%i'), DATE_FORMAT(jam_selesai,'%H:%i')) AS waktu,
                dosen1.*,
                CONCAT_WS('', dosen1.gelar_depan, dosen1.nama, dosen1.gelar_belakang) AS dosen1,
                CONCAT_WS('', dosen2.gelar_depan, dosen2.nama, dosen2.gelar_belakang) AS dosen2,

                -- Tambahan kolom UTS dan UAS
                ujian_uts.id_ujian AS id_ujian_uts,
                ujian_uas.id_ujian AS id_ujian_uas,

                -- Kolom untuk tampilan di DataTables
                CASE
                    WHEN ujian_uts.id_ujian IS NOT NULL AND ujian_uas.id_ujian IS NOT NULL THEN 'UTS | UAS'
                    WHEN ujian_uts.id_ujian IS NOT NULL THEN 'UTS'
                    WHEN ujian_uas.id_ujian IS NOT NULL THEN 'UAS'
                    ELSE ''
                END AS ujian,

                akd_penawaran_matakuliah.id_tawar AS id_penawaran

                FROM akd_penawaran_matakuliah
                JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah = akd_matakuliah.id_matakuliah
                JOIN akd_kelas_kuliah ON akd_penawaran_matakuliah.id_tawar = akd_kelas_kuliah.id_tawar
                JOIN akd_program_studi ON akd_penawaran_matakuliah.kode_program_studi = akd_program_studi.kode_program_studi
                LEFT JOIN simpeg_pegawai dosen1 ON akd_penawaran_matakuliah.kode_dosen = dosen1.id
                LEFT JOIN simpeg_pegawai dosen2 ON akd_penawaran_matakuliah.kode_dosen2 = dosen2.id

                -- Join untuk masing-masing jenis ujian
                LEFT JOIN akd_pengajuan_ujian AS ujian_uts
                ON akd_penawaran_matakuliah.id_tawar = ujian_uts.id_tawar AND ujian_uts.ujian = 'UTS'
                LEFT JOIN akd_pengajuan_ujian AS ujian_uas
                ON akd_penawaran_matakuliah.id_tawar = ujian_uas.id_tawar AND ujian_uas.ujian = 'UAS'
            WHERE akd_penawaran_matakuliah.tahun='" . $request->tahun . "' AND akd_penawaran_matakuliah.semester='" . $request->semester . "' AND akd_program_studi.kode_fakultas = '" . $request->kode_fakultas . "' AND akd_program_studi.nama_program_studi LIKE '%" . $request->nama_program_studi . "%'");
        } else if ($request->tipe == 'Dosen') {
            $pengajuanujian = DB::select("SELECT
            akd_penawaran_matakuliah.*,
            akd_matakuliah.*,
            akd_kelas_kuliah.*,
            akd_program_studi.*,
            CONCAT_WS('-', DATE_FORMAT(akd_kelas_kuliah.jam_mulai,'%H:%i'), DATE_FORMAT(akd_kelas_kuliah.jam_selesai,'%H:%i')) AS waktu,
            dosen1.*,
            CONCAT_WS('', dosen1.gelar_depan, dosen1.nama, dosen1.gelar_belakang) AS dosen1,
            CONCAT_WS('', dosen2.gelar_depan, dosen2.nama, dosen2.gelar_belakang) AS dosen2,

            -- Tambahan kolom UTS dan UAS
            ujian_uts.id_ujian AS id_ujian_uts,
            ujian_uas.id_ujian AS id_ujian_uas,
            ujian_uts.keterangan AS keterangan_uts,
            ujian_uas.keterangan AS keterangan_uas,
            -- Kolom untuk file soal
            ujian_uts.soal_ujian AS file_soal_uts,
            ujian_uas.soal_ujian AS file_soal_uas,
            -- Kolom untuk tampilan di DataTables
            CASE
                WHEN ujian_uts.id_ujian IS NOT NULL AND ujian_uas.id_ujian IS NOT NULL THEN 'UTS | UAS'
                WHEN ujian_uts.id_ujian IS NOT NULL THEN 'UTS'
                WHEN ujian_uas.id_ujian IS NOT NULL THEN 'UAS'
                ELSE ''
            END AS ujian,
            CASE
                WHEN ujian_uts.keterangan = 'UTS Offline' THEN 'Offline'
                WHEN ujian_uts.keterangan = 'UTS Online' THEN 'Online'
                ELSE NULL
            END AS uts_status,

            CASE
                WHEN ujian_uas.keterangan = 'UAS Offline' THEN 'Offline'
                WHEN ujian_uas.keterangan = 'UAS Online' THEN 'Online'
                ELSE NULL
            END AS uas_status,
            -- Badge gabungan untuk label
            CASE
                WHEN ujian_uts.keterangan = 'UTS Online' AND ujian_uas.keterangan = 'UAS Online' THEN 'UTS & UAS Online'
                WHEN ujian_uts.keterangan = 'UTS Online' THEN 'UTS Online'
                WHEN ujian_uas.keterangan = 'UAS Online' THEN 'UAS Online'
                ELSE NULL
            END AS badge_ujian,


            akd_penawaran_matakuliah.id_tawar AS id_penawaran

            FROM akd_penawaran_matakuliah
            JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah = akd_matakuliah.id_matakuliah
            JOIN akd_kelas_kuliah ON akd_penawaran_matakuliah.id_tawar = akd_kelas_kuliah.id_tawar
            JOIN akd_program_studi ON akd_penawaran_matakuliah.kode_program_studi = akd_program_studi.kode_program_studi
            LEFT JOIN simpeg_pegawai dosen1 ON akd_penawaran_matakuliah.kode_dosen = dosen1.id
            LEFT JOIN simpeg_pegawai dosen2 ON akd_penawaran_matakuliah.kode_dosen2 = dosen2.id

            -- Join untuk masing-masing jenis ujian
            LEFT JOIN akd_pengajuan_ujian AS ujian_uts
            ON akd_penawaran_matakuliah.id_tawar = ujian_uts.id_tawar AND ujian_uts.ujian = 'UTS'
            LEFT JOIN akd_pengajuan_ujian AS ujian_uas
            ON akd_penawaran_matakuliah.id_tawar = ujian_uas.id_tawar AND ujian_uas.ujian = 'UAS'
            WHERE akd_matakuliah.nama_matakuliah NOT IN ('KERJA PRAKTEK', 'SKRIPSI') AND akd_penawaran_matakuliah.tahun='" . $request->tahun . "' AND akd_penawaran_matakuliah.semester='" . $request->semester . "' AND (akd_penawaran_matakuliah.kode_dosen = '" . $request->kode_dosen . "' OR akd_penawaran_matakuliah.kode_dosen2 = '" . $request->kode_dosen . "') AND akd_program_studi.nama_program_studi LIKE '%" . $request->nama_program_studi . "%' ");
        } else {
            $pengajuanujian = DB::select("SELECT akd_pengajuan_ujian.*, akd_pengajuan_ujian.keterangan AS keterangan_ujian, akd_pengajuan_ujian.ujian AS ket_ujian, akd_pengajuan_ujian.jam_mulai AS jam_mulai_ujian, akd_pengajuan_ujian.jam_selesai AS jam_selesai_ujian, akd_pengajuan_ujian.hari AS hari_ujian, akd_pengajuan_ujian.kode_ruang AS kode_ruang_ujian, akd_pengajuan_ujian.tgl_ujian AS tanggal_ujian, akd_penawaran_matakuliah.*, akd_matakuliah.*,
            akd_kelas_kuliah.*,
            akd_program_studi.*,
            CONCAT_WS('-', DATE_FORMAT(akd_pengajuan_ujian.jam_mulai,'%H:%i'), DATE_FORMAT(akd_pengajuan_ujian.jam_selesai,'%H:%i')) AS waktu,
            dosen1.*,
            CONCAT_WS('', dosen1.gelar_depan, dosen1.nama, dosen1.gelar_belakang) AS dosen1,
            CONCAT_WS('', dosen2.gelar_depan, dosen2.nama, dosen2.gelar_belakang) AS dosen2, pengawas.nama AS pengawas_ujian,

            -- Tambahan kolom UTS dan UAS
            ujian_uts.id_ujian AS id_ujian_uts,
            ujian_uas.id_ujian AS id_ujian_uas,

            -- Kolom untuk tampilan di DataTables
            CASE
                WHEN ujian_uts.id_ujian IS NOT NULL AND ujian_uas.id_ujian IS NOT NULL THEN 'UTS | UAS'
                WHEN ujian_uts.id_ujian IS NOT NULL THEN 'UTS'
                WHEN ujian_uas.id_ujian IS NOT NULL THEN 'UAS'
                ELSE ''
            END AS ujian,

            akd_penawaran_matakuliah.id_tawar AS id_penawaran

            FROM akd_pengajuan_ujian
            JOIN akd_penawaran_matakuliah ON akd_penawaran_matakuliah.id_tawar = akd_pengajuan_ujian.id_tawar
            JOIN akd_matakuliah ON akd_penawaran_matakuliah.id_matakuliah = akd_matakuliah.id_matakuliah
            JOIN akd_kelas_kuliah ON akd_penawaran_matakuliah.id_tawar = akd_kelas_kuliah.id_tawar
            JOIN akd_program_studi ON akd_penawaran_matakuliah.kode_program_studi = akd_program_studi.kode_program_studi
            LEFT JOIN simpeg_pegawai dosen1 ON akd_penawaran_matakuliah.kode_dosen = dosen1.id
            LEFT JOIN simpeg_pegawai dosen2 ON akd_penawaran_matakuliah.kode_dosen2 = dosen2.id
            LEFT JOIN simpeg_pegawai pengawas ON akd_pengajuan_ujian.id_pengawas = pengawas.id

            -- Join untuk masing-masing jenis ujian
            LEFT JOIN akd_pengajuan_ujian AS ujian_uts
            ON akd_penawaran_matakuliah.id_tawar = ujian_uts.id_tawar AND ujian_uts.ujian = 'UTS'
            LEFT JOIN akd_pengajuan_ujian AS ujian_uas
            ON akd_penawaran_matakuliah.id_tawar = ujian_uas.id_tawar AND ujian_uas.ujian = 'UAS'
            WHERE akd_penawaran_matakuliah.tahun='" . $request->tahun . "' AND akd_penawaran_matakuliah.semester='" . $request->semester . "'  AND akd_program_studi.nama_program_studi LIKE '%" . $request->nama_program_studi . "%' ORDER BY akd_pengajuan_ujian.keterangan NOT LIKE '%Offline%', akd_pengajuan_ujian.tgl_ujian IS NOT NULL, akd_pengajuan_ujian.jam_mulai IS NOT NULL, akd_pengajuan_ujian.jam_selesai IS NOT NULL, akd_pengajuan_ujian.hari IS NOT NULL, akd_pengajuan_ujian.kode_ruang IS NOT NULL");
        }



        return $pengajuanujian;
    }
    public function tampilpengawasujian()
    {
        $tampilpengawasujian = DB::select("SELECT id, nama AS text FROM simpeg_pegawai ORDER BY nama ASC");
        return response()->json([
        "data" => $tampilpengawasujian
    ]);
    }
    public function edit_pengajuan_uts(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');


        // $nameCreated = Session::get('nama', 'Guest');
        $simpantahunajaran = DB::table('akd_pengajuan_ujian')->insert([
            'id_tawar'  =>  $request->eid4,
            'keterangan'  =>  $request->keterangan,
            'named_created'  =>  $sessionNama,
            'created_at'  =>  now(),
            'ujian'  =>  'UTS'
        ]);

        return $simpantahunajaran;
    }
    public function hapus_pengajuan_uts(Request $request)
    {
        $hapuspengajuan_uts = DB::table('akd_pengajuan_ujian')->where('id_ujian', $request->id_ujian)->delete();
        return $hapuspengajuan_uts;
    }
    public function edit_pengajuan_uas(Request $request)
    {
        // Debugging
        \Log::info('Session Nama:', ['nama' => session('nama'), 'request_nama' => $request->session_nama]);

        // Gunakan nilai dari request jika session kosong
        $sessionNama = $request->session_nama ?? session('nama');


        // $nameCreated = Session::get('nama', 'Guest');
        $simpantahunajaran = DB::table('akd_pengajuan_ujian')->insert([
            'id_tawar'  =>  $request->id_tawar_uas,
            'keterangan'  =>  $request->keterangan_uas,
            'named_created'  =>  $sessionNama,
            'created_at'  =>  now(),
            'ujian'  =>  'UAS'
        ]);

        return $simpantahunajaran;
    }
    public function hapus_pengajuan_uas(Request $request)
    {
        $hapuspengajuan_uas = DB::table('akd_pengajuan_ujian')->where('id_ujian', $request->id_ujian)->delete();
        return $hapuspengajuan_uas;
    }
    public function uploadSoalUjian(Request $request, $filename)
    {
        return DB::table('akd_pengajuan_ujian')
            ->where('id_tawar', $request->id_tawar)
            ->where('ujian', $request->ujian)
            ->update([
                'soal_ujian' => $filename,
                'updated_at' => now(),
                'named_updated' => $request->session_nama
            ]);
    }

    public function tampilaktivitasmhs(Request $request)
    {

        $tampilaktivitasmhs = DB::select("SELECT
        mhs.nim,
        mhs.nama_mahasiswa,
        mhs.tahun_angkatan,
        hr.tahun,
        hr.semester,
        krs.batas_sks,
        krs.sks_ambil,
        ROUND(SUM(pm.sks_matakuliah * dk.nilai_akhir_angka) / NULLIF(SUM(pm.sks_matakuliah), 0), 2) AS ips,
        CASE
            WHEN krs.id_krs IS NOT NULL THEN 'KRS'
            ELSE 'Belum KRS'
        END AS status_krs
        FROM akd_mahasiswa mhs
        JOIN akd_heregistrasi hr ON mhs.nim = hr.nim
        LEFT JOIN akd_krs krs ON hr.id_heregistrasi = krs.id_heregistrasi
        LEFT JOIN akd_detail_krs dk ON dk.id_krs = krs.id_krs
        LEFT JOIN akd_kelas_kuliah kk ON dk.id_kelas = kk.id_kelas
        LEFT JOIN akd_penawaran_matakuliah pm ON kk.id_tawar = pm.id_tawar
        WHERE mhs.nim = '$request->nim'
        GROUP BY
            mhs.nim, mhs.nama_mahasiswa, mhs.tahun_angkatan,
            hr.tahun, hr.semester, krs.batas_sks, krs.sks_ambil, krs.id_krs
        ORDER BY hr.tahun, hr.semester");
        return $tampilaktivitasmhs;
    }
    // Mahasiswa
    public function validasi_mahasiswa(Request $request)
    {
        $thn = $request->tahunangkatan;
        $prd = $request->nama_program_studi;
        $smt = $request->semester;
        $thn2 = $request->tahun;
        $where = "WHERE hr.kode_jenis_her = 2";

        if (!empty($thn2)) {
            $where .= " AND hr.tahun = '$thn2'";
        }
        if (!empty($thn)) {
            $where .= " AND a.tahun_angkatan = '$thn'";
        }
        if (!empty($smt)) {
            $where .= " AND hr.semester = '$smt'";
        }
        if (!empty($prd)) {
            $where .= " AND c.nama_program_studi = '$prd'";
        }
        $validasi_mahasiswa = DB::select("SELECT
            *,
            a.no_pendaftaran AS pendaftaran_mhs,
            a.tempat_lahir AS tempat_lahir_mhs,
            b.email AS email_mhs,
            b.nik AS nik_mhs,
            b.nisn AS nisn_mhs,
            o.nama AS dosen_wali_mhs,
            a.tanggal_lahir AS tanggal_lahir_mhs,
            a.alamat_asal AS alamat_asal_mhs,
            a.jenis_kelamin AS jk_mhs,
            c.nama_program_studi AS prodi_mhs,
            a.kode_agama AS agama_mhs,
            b.kode_provinsi AS provinsi_mhs,
            b.kode_kabupaten AS kabupaten_mhs,
            b.rt AS rt_mhs,
            b.rw AS rw_mhs,
            b.kode_pos AS kode_pos_mhs,
            b.alamat_asal AS alamat_mhs,
            CASE
                WHEN hr.krs=1 THEN 'Sudah KRS'
                ELSE 'Belum KRS'
            END AS status_krs,
            CASE
                WHEN hr.id_heregistrasi IS NULL THEN 'Belum Herregistrasi'
                ELSE 'Sudah Herregistrasi'
            END AS status_her
        FROM akd_mahasiswa a
        JOIN adm_camaba b ON a.no_pendaftaran = b.no_pendaftaran
        LEFT JOIN akd_program_studi c ON a.kode_program_studi = c.kode_program_studi
        LEFT JOIN akd_fakultas e ON b.kode_fakultas = e.kode_fakultas
        LEFT JOIN adm_jalur_pmb j ON b.kode_jalur_pmb = j.kode_jalur_pmb
        LEFT JOIN simpeg_pegawai o ON a.id_dosen_wali = o.id
        LEFT JOIN akd_heregistrasi hr ON a.nim = hr.nim
        LEFT JOIN akd_krs krs ON hr.id_heregistrasi = krs.id_heregistrasi
        $where ORDER BY a.nim ASC");
        return $validasi_mahasiswa;
    }
    public function updatehariujian(Request $request)
    {
        $updatehariujian = DB::table('akd_pengajuan_ujian')
            ->where('id_ujian', $request->id_ujian)
            ->update([
                'tgl_ujian' => $request->tgl_ujian,
                'hari' => $request->hari
            ]);

        return $updatehariujian;
    }
    public function updatewaktuujian(Request $request)
    {
        $updatewaktuujian = DB::table('akd_pengajuan_ujian')
            ->where('id_ujian', $request->id_ujian)
            ->update([
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai
            ]);

        return $updatewaktuujian;
    }
    public function resettanggalujian(Request $request)
    {
        $resettanggalujian = DB::table('akd_pengajuan_ujian')
            ->where('id_ujian', $request->id_ujian)
            ->update([
                'tgl_ujian' => null,
                'hari' => null
            ]);

        return $resettanggalujian;
    }
    public function resetjamujian(Request $request)
    {
        $resetjamujian = DB::table('akd_pengajuan_ujian')
            ->where('id_ujian', $request->id_ujian)
            ->update([
                'jam_mulai' => null,
                'jam_selesai' => null
            ]);

        return $resetjamujian;
    }
    public function resetruangujian(Request $request)
    {
        $resetruangujian = DB::table('akd_pengajuan_ujian')
            ->where('id_ujian', $request->id_ujian)
            ->update([
                'kode_ruang' => null
            ]);

        return $resetruangujian;
    }
    public function resetpengawasujian(Request $request)
    {
        $resetpengawasujian = DB::table('akd_pengajuan_ujian')
            ->where('id_ujian', $request->id_ujian)
            ->update([
                'id_pengawas' => null
            ]);

        return $resetpengawasujian;
    }
    public function resetnonaktif(Request $request)
    {
        $resetnonaktif = DB::table('akd_mahasiswa')
            ->where('nim', $request->nim)
            ->update([
                'status_mhs' => 1
            ]);

        return $resetnonaktif;
    }
    public function resetnonaktifbatal(Request $request)
    {
        $resetnonaktifbatal = DB::table('akd_mahasiswa')
            ->where('nim', $request->nim)
            ->update([
                'status_mhs' => 0
            ]);

        return $resetnonaktifbatal;
    }

    public function data_nilai_matkul_mahasiswa(Request $request)
    {
        if ($request->tipe == 'Dekanat') {
            $nilai_matkul_mahasiswa = DB::select("SELECT *,h.id_matakuliah AS kode_matakuliah,
            CONCAT_WS('', dosen1.gelar_depan, dosen1.nama, dosen1.gelar_belakang) AS dosen1,
            CONCAT_WS('', dosen2.gelar_depan, dosen2.nama, dosen2.gelar_belakang) AS dosen2 FROM akd_detail_krs a LEFT JOIN akd_krs b ON a.id_krs=b.id_krs LEFT JOIN akd_heregistrasi c ON b.id_heregistrasi=c.id_heregistrasi LEFT JOIN akd_kelas_kuliah f ON f.id_kelas=a.id_kelas LEFT JOIN akd_penawaran_matakuliah g ON g.id_tawar=f.id_tawar LEFT JOIN akd_matakuliah h ON h.id_matakuliah=g.id_matakuliah LEFT JOIN akd_program_studi e ON e.kode_program_studi=h.kode_program_studi
            LEFT JOIN simpeg_pegawai dosen1 ON g.kode_dosen=dosen1.id
            LEFT JOIN simpeg_pegawai dosen2 ON g.kode_dosen2=dosen2.id WHERE e.nama_program_studi LIKE '%" . $request->nama_program_studi . "%'");
        } else if ($request->tipe == 'Dosen') {
            $nilai_matkul_mahasiswa = DB::select("SELECT *,h.id_matakuliah AS kode_matakuliah,
            CONCAT_WS('', dosen1.gelar_depan, dosen1.nama, dosen1.gelar_belakang) AS dosen1,
            CONCAT_WS('', dosen2.gelar_depan, dosen2.nama, dosen2.gelar_belakang) AS dosen2 FROM akd_detail_krs a LEFT JOIN akd_krs b ON a.id_krs=b.id_krs LEFT JOIN akd_heregistrasi c ON b.id_heregistrasi=c.id_heregistrasi LEFT JOIN akd_kelas_kuliah f ON f.id_kelas=a.id_kelas LEFT JOIN akd_penawaran_matakuliah g ON g.id_tawar=f.id_tawar LEFT JOIN akd_matakuliah h ON h.id_matakuliah=g.id_matakuliah LEFT JOIN akd_program_studi e ON e.kode_program_studi=h.kode_program_studi
            LEFT JOIN simpeg_pegawai dosen1 ON g.kode_dosen=dosen1.id
            LEFT JOIN simpeg_pegawai dosen2 ON g.kode_dosen2=dosen2.id WHERE e.nama_program_studi LIKE '%" . $request->nama_program_studi . "%'");
        } else {
            $nilai_matkul_mahasiswa = DB::select("SELECT *,h.id_matakuliah AS kode_matakuliah, h.kode_matakuliah AS kd_matkul,
            CONCAT_WS('', dosen1.gelar_depan, dosen1.nama, dosen1.gelar_belakang) AS dosen1,
            CONCAT_WS('', dosen2.gelar_depan, dosen2.nama, dosen2.gelar_belakang) AS dosen2 FROM akd_penawaran_matakuliah g LEFT JOIN akd_kelas_kuliah f ON g.id_tawar=f.id_tawar LEFT JOIN akd_matakuliah h ON h.id_matakuliah=g.id_matakuliah LEFT JOIN akd_program_studi e ON e.kode_program_studi=h.kode_program_studi
            LEFT JOIN simpeg_pegawai dosen1 ON g.kode_dosen=dosen1.id
            LEFT JOIN simpeg_pegawai dosen2 ON g.kode_dosen2=dosen2.id WHERE e.nama_program_studi LIKE '%" . $request->nama_program_studi . "%'");
        }
        return $nilai_matkul_mahasiswa;
    }
    public function list_nilai_matkul_mahasiswa(Request $request)
    {
        $thn = $request->tahunangkatan;
        $prd = $request->nama_program_studi;
        $nilai_matkul_mahasiswa = DB::select("SELECT *,h.id_matakuliah AS kode_matakuliah FROM akd_detail_krs a LEFT JOIN akd_krs b ON a.id_krs=b.id_krs LEFT JOIN akd_kelas_kuliah f ON f.id_kelas=a.id_kelas LEFT JOIN akd_penawaran_matakuliah g ON g.id_tawar=f.id_tawar LEFT JOIN akd_program_studi e ON e.kode_program_studi=g.kode_program_studi LEFT JOIN akd_matakuliah h ON h.id_matakuliah=g.id_matakuliah WHERE g.tahun LIKE '%$thn%' AND e.nama_program_studi LIKE '%$prd%' ORDER BY nilai_akhir_huruf ASC");
        return $nilai_matkul_mahasiswa;
    }
    public function list_nilai(Request $request)
    {
        $idKelas = $request->id_kelas;
        $columns = $this->getAkdDetailKrsColumns();
        $nilaiTugas = $this->pickDetailKrsColumn($columns, ['nilai_tugas', 'nilai_tugas_angka', 'nilai_tgs'], 'nilai_tugas');
        $nilaiUts = $this->pickDetailKrsColumn($columns, ['nilai_uts', 'nilai_uts_angka', 'nilai_uts1'], 'nilai_uts');
        $nilaiUas = $this->pickDetailKrsColumn($columns, ['nilai_uas', 'nilai_uas_angka', 'nilai_uas1'], 'nilai_uas');
        $mutu = isset($columns['mutu']) ? 'a.mutu' : "(SELECT mutu FROM akd_predikat_nilai_huruf WHERE nilai_huruf_akhir = a.nilai_akhir_huruf LIMIT 1) AS mutu";
        $list_nilai = DB::select("SELECT a.id_detail_krs,
        (SELECT hr.nim FROM akd_krs k JOIN akd_heregistrasi hr ON k.id_heregistrasi=hr.id_heregistrasi WHERE k.id_krs=a.id_krs LIMIT 1) AS nim,
        (SELECT m.nama_mahasiswa FROM akd_krs k JOIN akd_heregistrasi hr ON k.id_heregistrasi=hr.id_heregistrasi JOIN akd_mahasiswa m ON m.nim=hr.nim WHERE k.id_krs=a.id_krs LIMIT 1) AS nama_mahasiswa,
        $nilaiTugas, $nilaiUts, $nilaiUas, a.nilai_akhir_angka, a.nilai_akhir_huruf, $mutu, d.nama_kelas, f.tahun, f.semester, f.smt_matakuliah,
        f.sks_matakuliah AS sks_penawaran, g.kode_matakuliah, g.nama_matakuliah, g.sks_matakuliah,
        ps.nama_program_studi, ps.kode_prodi_forlab, fak.nama_fakultas,
        CONCAT_WS('', dosen1.gelar_depan, dosen1.nama, dosen1.gelar_belakang) AS dosen1,
        CONCAT_WS('', dosen2.gelar_depan, dosen2.nama, dosen2.gelar_belakang) AS dosen2
        FROM akd_detail_krs a
        JOIN akd_kelas_kuliah d ON a.id_kelas = d.id_kelas
        JOIN akd_penawaran_matakuliah f ON f.id_tawar = d.id_tawar
        JOIN akd_matakuliah g ON g.id_matakuliah = f.id_matakuliah
        JOIN akd_program_studi ps ON ps.kode_program_studi = f.kode_program_studi
        JOIN akd_fakultas fak ON fak.kode_fakultas = ps.kode_fakultas
        LEFT JOIN simpeg_pegawai dosen1 ON dosen1.id = f.kode_dosen
        LEFT JOIN simpeg_pegawai dosen2 ON dosen2.id = f.kode_dosen2
        WHERE a.id_kelas = '$idKelas' OR d.id_tawar = '$idKelas'
        ORDER BY nim ASC");
        return $list_nilai;
    }

    private function getAkdDetailKrsColumns()
    {
        $cols = DB::select("SHOW COLUMNS FROM akd_detail_krs");
        $map = [];
        foreach ($cols as $col) {
            $map[$col->Field] = true;
        }
        return $map;
    }

    private function pickDetailKrsColumn(array $columns, array $candidates, string $alias)
    {
        foreach ($candidates as $candidate) {
            if (isset($columns[$candidate])) {
                return "a.$candidate AS $alias";
            }
        }
        return "NULL AS $alias";
    }

    private function pickDetailKrsColumnName(array $columns, array $candidates)
    {
        foreach ($candidates as $candidate) {
            if (isset($columns[$candidate])) {
                return $candidate;
            }
        }
        return null;
    }

    private function getPersentaseKehadiran($idKelas, $nim)
    {
        $row = DB::selectOne(
            "SELECT CASE WHEN COUNT(*)=0 THEN 0
                ELSE ROUND(SUM(CASE WHEN hadir LIKE CONCAT('%', ?, '%') THEN 1 ELSE 0 END) / COUNT(*) * 100, 2)
            END AS persen
            FROM akd_presensi_mhs
            WHERE id_kelas = ?",
            [$nim, $idKelas]
        );

        return $row ? (float) $row->persen : 0;
    }

    private function resolvePredikatNilai($nilaiAkhir)
    {
        $cols = $this->getPredikatColumns();
        $minCol = $this->pickPredikatColumnName($cols, ['nilai_awal', 'nilai_min', 'nilai_bawah', 'nilai_angka_awal', 'nilai_angka_min', 'nilai_minimum', 'batas_bawah']);
        $maxCol = $this->pickPredikatColumnName($cols, ['nilai_akhir', 'nilai_max', 'nilai_atas', 'nilai_angka_akhir', 'nilai_angka_max', 'nilai_maximum', 'batas_atas']);
        if ($minCol && $maxCol) {
            $row = DB::table('akd_predikat_nilai_huruf')
                ->select('nilai_huruf_akhir', 'mutu')
                ->where($minCol, '<=', $nilaiAkhir)
                ->where($maxCol, '>=', $nilaiAkhir)
                ->orderBy($minCol, 'desc')
                ->first();

            if (!$row) {
                return null;
            }

            return [
                'huruf' => $row->nilai_huruf_akhir,
                'mutu' => $row->mutu
            ];
        }

        if (!isset($cols['mutu'])) {
            return null;
        }

        $mutuAngka = round(($nilaiAkhir / 100) * 4, 2);
        $row = DB::table('akd_predikat_nilai_huruf')
            ->select('nilai_huruf_akhir', 'mutu')
            ->where('mutu', '<=', $mutuAngka)
            ->orderBy('mutu', 'desc')
            ->first();
        if (!$row) {
            $row = DB::table('akd_predikat_nilai_huruf')
                ->select('nilai_huruf_akhir', 'mutu')
                ->orderBy('mutu', 'asc')
                ->first();
        }

        if (!$row) {
            return null;
        }

        return [
            'huruf' => $row->nilai_huruf_akhir,
            'mutu' => $row->mutu
        ];
    }

    private function getPredikatColumns()
    {
        $cols = DB::select("SHOW COLUMNS FROM akd_predikat_nilai_huruf");
        $map = [];
        foreach ($cols as $col) {
            $map[$col->Field] = true;
        }
        return $map;
    }

    private function pickPredikatColumnName(array $columns, array $candidates)
    {
        foreach ($candidates as $candidate) {
            if (isset($columns[$candidate])) {
                return $candidate;
            }
        }
        return null;
    }

    private function getKomposisiNilai($idKelas)
    {
        if (!$idKelas) {
            return null;
        }
        return DB::table('akd_komposisi_nilai')->where('id_kelas', $idKelas)->first();
    }

    public function simpan_komposisi_nilai(Request $request)
    {
        $payload = [
            'id_kelas' => $request->id_kelas,
            'bobot_kehadiran' => $request->bobot_kehadiran,
            'bobot_tugas' => $request->bobot_tugas,
            'bobot_uts' => $request->bobot_uts,
            'bobot_uas' => $request->bobot_uas,
            'name_created' => $request->name_created,
            'updated_at' => now()
        ];

        $exists = DB::table('akd_komposisi_nilai')->where('id_kelas', $request->id_kelas)->first();
        if ($exists) {
            return DB::table('akd_komposisi_nilai')->where('id_kelas', $request->id_kelas)->update($payload);
        }

        $payload['created_at'] = now();
        return DB::table('akd_komposisi_nilai')->insert($payload);
    }

    public function komposisi_nilai(Request $request)
    {
        return DB::table('akd_komposisi_nilai')->where('id_kelas', $request->id_kelas)->first();
    }

    public function info_kelas_nilai(Request $request)
    {
        $idKelas = $request->id_kelas;
        $isKelas = DB::table('akd_kelas_kuliah')->where('id_kelas', $idKelas)->exists();
        $where = $isKelas ? 'd.id_kelas = ?' : 'd.id_tawar = ?';
        $info = DB::select("SELECT d.id_kelas, d.nama_kelas, f.tahun, f.semester, f.smt_matakuliah, f.sks_matakuliah AS sks_penawaran,
        g.kode_matakuliah, g.nama_matakuliah, g.sks_matakuliah, ps.nama_program_studi, ps.kode_prodi_forlab, fak.nama_fakultas,
        CONCAT_WS('', dosen1.gelar_depan, dosen1.nama, dosen1.gelar_belakang) AS dosen1,
        CONCAT_WS('', dosen2.gelar_depan, dosen2.nama, dosen2.gelar_belakang) AS dosen2
        FROM akd_kelas_kuliah d
        JOIN akd_penawaran_matakuliah f ON f.id_tawar = d.id_tawar
        JOIN akd_matakuliah g ON g.id_matakuliah = f.id_matakuliah
        JOIN akd_program_studi ps ON ps.kode_program_studi = f.kode_program_studi
        JOIN akd_fakultas fak ON fak.kode_fakultas = ps.kode_fakultas
        LEFT JOIN simpeg_pegawai dosen1 ON dosen1.id = f.kode_dosen
        LEFT JOIN simpeg_pegawai dosen2 ON dosen2.id = f.kode_dosen2
        WHERE {$where} LIMIT 1", [$idKelas]);

        return $info;
    }
    public function update_nilai_e_by_kelas(Request $request)
    {
        $update = DB::table('akd_detail_krs')
            ->where('id_kelas', $request->id_kelasmhs)
            ->where(function ($query) {
                $query->whereNull('nilai_akhir_huruf')
                    ->orWhere('nilai_akhir_huruf', '')
                    ->orWhereNull('nilai_akhir_angka');
            })
            ->update([
                'nilai_akhir_huruf' => 'E',
                'nilai_akhir_angka' => 0
            ]);

        return $update;
    }
    public function selectallcamaba(Request $request)
    {
        $thn = $request->tahunangkatan;
        $prd = $request->nama_program_studi;

        $selectallcamaba = DB::select("SELECT adm_camaba.*,adm_camaba.kode_program_studi AS kode_prodi,akd_program_studi.nama_program_studi, akd_fakultas.nama_fakultas, akd_program_pendidikan.nama_program_pendidikan
        FROM adm_camaba
        INNER JOIN akd_program_studi ON adm_camaba.kode_program_studi = akd_program_studi.kode_program_studi
        INNER JOIN akd_program_pendidikan ON adm_camaba.kode_program_pendidikan = akd_program_pendidikan.kode_program_pendidikan
        INNER JOIN akd_fakultas ON adm_camaba.kode_fakultas = akd_fakultas.kode_fakultas WHERE adm_camaba.tahun LIKE '%$thn%' AND akd_program_studi.nama_program_studi LIKE '%$prd%'");
        return $selectallcamaba;
    }
    public function selectallmhs(Request $request)
    {
        $thn = $request->tahunangkatan;
        $prd = $request->nama_program_studi;

        $selectallmhs = DB::select("SELECT akd_mahasiswa.*,akd_mahasiswa.kode_program_studi AS kode_prodi,akd_program_studi.nama_program_studi, akd_fakultas.nama_fakultas, akd_program_pendidikan.nama_program_pendidikan, adm_camaba.no_pendaftaran
        FROM akd_mahasiswa
        INNER JOIN adm_camaba ON akd_mahasiswa.no_pendaftaran = adm_camaba.no_pendaftaran
        INNER JOIN akd_program_studi ON akd_mahasiswa.kode_program_studi = akd_program_studi.kode_program_studi
        LEFT JOIN akd_program_pendidikan ON akd_mahasiswa.kode_program_pendidikan = akd_program_pendidikan.kode_program_pendidikan
        INNER JOIN akd_fakultas ON akd_mahasiswa.kode_fakultas = akd_fakultas.kode_fakultas WHERE akd_mahasiswa.tahun_angkatan LIKE '%$thn%' AND akd_program_studi.nama_program_studi LIKE '%$prd%'");
        return $selectallmhs;
    }
    public function update_peserta_krs(Request $request)
    {

        $check_herregistrasi = DB::select("SELECT * 
            FROM akd_heregistrasi 
            JOIN akd_krs ON akd_heregistrasi.id_heregistrasi = akd_krs.id_heregistrasi 
            WHERE akd_heregistrasi.nim = ? 
            AND akd_heregistrasi.tahun = ? 
            AND akd_heregistrasi.semester = ?
        ", [$request->eselectmhs, $request->tahun_akademik, $request->semester_akademik]);

        if (empty($check_herregistrasi)) {
            return response()->json(['error' => 'Data herregistrasi/KRS mahasiswa tidak ditemukan untuk tahun & semester ini']);
        }

        $id_her = $check_herregistrasi[0]->id_heregistrasi;
        $id_krs = $check_herregistrasi[0]->id_krs;
        $id_class = $request->id_kelas_mhs;
        $id_tawar = $request->id_tawar_mhs;
        $id_matakuliah = $request->id_matakuliah_mhs;
        $tahun = $request->tahun_akademik;
        $year = date('Y');
        // dd($id_class);

        $rIDmatkul =  collect(DB::select("select id_matakuliah from akd_penawaran_matakuliah where id_tawar='" . $request->id_tawar . "'"))->first();

        $q = "select * from akd_mahasiswa,akd_program_studi where akd_mahasiswa.nim='" . $request->eselectmhs . "' and akd_mahasiswa.kode_program_studi=akd_program_studi.kode_program_studi";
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
            $q_1 = "select min(akd_transkrip.nilai),akd_transkrip.*,akd_matakuliah.*,akd_predikat_nilai_huruf.* from akd_transkrip,akd_matakuliah,akd_predikat_nilai_huruf where akd_transkrip.nim='" . $request->eselectmhs . "' and akd_transkrip.nilai=akd_predikat_nilai_huruf.nilai_huruf_akhir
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
            $cek_khs = "select id_heregistrasi from akd_heregistrasi where semester='" . $under_smtr . "' and tahun='" . $tahun . "' and nim='" . $request->eselectmhs . "'";
            $ada_khs = DB::select($cek_khs);
            $num_khs = collect($ada_khs)->count();
            //    endregion cek krs sblumnya
            if ($num_khs < 1) {
                $sub_nilai_mat = "0";
                $ips_f = "0";
            } else {
                $q_ka = "select * from akd_heregistrasi,akd_krs where akd_heregistrasi.semester='" . $under_smtr . "' and akd_heregistrasi.tahun='" . $tahun . "' and akd_heregistrasi.nim='$request->eselectmhs' and akd_heregistrasi.id_heregistrasi=akd_krs.id_heregistrasi";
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

            // foreach ($getSKS as $rSKS) {
            //     // var_dump($rSKS->id_kelas);
            //     $openKelas =  DB::select("select id_tawar from akd_kelas_kuliah where id_kelas='" . $rSKS->id_kelas . "'");
            //     $rKelas = collect($openKelas)->first();
            //     $openPenawaran =  DB::select("select id_matakuliah,sks_matakuliah from akd_penawaran_matakuliah where id_tawar='" . $rKelas->id_tawar . "'");
            //     $rPenawaran = collect($openPenawaran)->first();
            //     if ($rPenawaran->id_matakuliah == $rIDmatkul->id_matakuliah) {
            //         return response()->json(['error' => 'Mohon maaf!! matakuliah ini telah diambil di kelas lain. Terima kasih']);
            //     }
            //     //$summary_SKS = $summary_SKS + $rPenawaran['sks_matakuliah'];
            // }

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
                        return response()->json(['error' => 'NIM ini melebihi batas pengambilan sks yang telah ditentukan, silahkan untuk dicek sekali lagi dan lakukan Revisi jika memungkinkan']);
                    }
                }
            }

            //cecking prasyarat
            $prasyarat = collect(DB::select('SELECT id_prasyarat, akd_prasyarat_matakuliah.id_matakuliah AS id_makul_reguler, a.nama_matakuliah AS makul_reguler, 
            akd_prasyarat_matakuliah.id_matakuliah_prasyarat AS id_makul_syarat, b.nama_matakuliah AS makul_syarat FROM akd_prasyarat_matakuliah 
            JOIN akd_matakuliah a ON akd_prasyarat_matakuliah.id_matakuliah = a.id_matakuliah
            JOIN akd_matakuliah b ON akd_prasyarat_matakuliah.id_matakuliah_prasyarat = b.id_matakuliah WHERE akd_prasyarat_matakuliah.id_matakuliah="' . $request->id_matakuliah_mhs . '"'));
            // $prasyarat = collect(DB::select('SELECT * FROM akd_prasyarat_matakuliah WHERE id_matakuliah="'.$request->id_matakuliah.'"'));
            $check_prasyarat = $prasyarat->count();
            $dataprasyarat = $prasyarat->first();
            if ($check_prasyarat > 1) {
                $prasyarat = collect(DB::select('SELECT * FROM akd_transkrip WHERE id_matakuliah="' . $dataprasyarat->id_matakuliah_prasyarat . '" AND nim="' . $request->eselectmhs . '" '))->count();

                if ($prasyarat > 1) {
                    if ($dataprasyarat->id_matakuliah_prasyarat != "") {
                        return response()->json(['error' => 'NIM ini belum mengambil matakuliah prasyarat ' . $dataprasyarat->makul_syarat . ', silahkan cek kembali !']);
                    }
                }
            }

            //        region insert record detail krs
            $acc = "0";
            $simpan_krs = DB::table('akd_detail_krs')->insert([
                'id_krs'  =>  $id_krs,
                'id_kelas'  =>  $request->id_kelas_mhs,
                'dtime_krs'  =>  date('Y-m-d H:i:s')
            ]);
            return response()->json(['success' => 'NIM berhasil ditambahkan !']);
            //        endregion insert record detail krs
            //        endregion select data dan update data krs
        }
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
            $status_akademik = null; // default
            if ($request->value === 'Diterima Akademik') {
                $status_akademik = 1;
            } elseif ($request->value === 'Ditolak Akademik') {
                $status_akademik = 0;
            }

            // 3. Update tabel akd_cuti_mahasiswa
            $updateData = [
                'status_validasi' => $request->value,
                'name_updated'    => $request->uploaded_by ?? 'System',
                'at_updated'      => now(),
            ];

            // Tambahkan kolom status_akademik hanya jika ada nilainya (tidak null)
            if (!is_null($status_akademik)) {
                $updateData['status_akademik'] = $status_akademik;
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
    public function ubahstatus_pengajuancutimahasiswa_warek(Request $request)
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
            $status_wakilrektor = null; // default
            if ($request->value === 'Diterima Wakil Rektor I') {
                $status_wakilrektor = 1;
            } elseif ($request->value === 'Ditolak Wakil Rektor I') {
                $status_wakilrektor = 0;
            }

            // 3. Update tabel akd_cuti_mahasiswa
            $updateData = [
                'status_validasi' => $request->value,
                'name_updated'    => $request->uploaded_by ?? 'System',
                'at_updated'      => now(),
            ];

            // Tambahkan kolom status_wakilrektor hanya jika ada nilainya (tidak null)
            if (!is_null($status_wakilrektor)) {
                $updateData['status_wakilrektor'] = $status_wakilrektor;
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
    public function ubahstatus_pengajuancutimahasiswa_perpus(Request $request)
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
            $status_perpustakaan = null; // default
            if ($request->value === 'Diterima Perpustakaan') {
                $status_perpustakaan = 1;
            } elseif ($request->value === 'Ditolak Perpustakaan') {
                $status_perpustakaan = 0;
            }

            // 3. Update tabel akd_cuti_mahasiswa
            $updateData = [
                'status_validasi' => $request->value,
                'name_updated'    => $request->uploaded_by ?? 'System',
                'at_updated'      => now(),
            ];

            // Tambahkan kolom status_perpustakaan hanya jika ada nilainya (tidak null)
            if (!is_null($status_perpustakaan)) {
                $updateData['status_perpustakaan'] = $status_perpustakaan;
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

    public function dosen_tampil_pengajuancutimahasiswa(Request $request)
    {
        $pimpinan_prodi = $request->pimpinan_prodi;
        $tampilmbkmmahasiswa = DB::select("SELECT *,a.id AS id_cuti, CONCAT_WS(' | ', d.nama_program_studi) AS fakultas_prodi, CONCAT_WS(' ', c.gelar_depan, c.nama, c.gelar_belakang) AS nama_pimpinan_prodi FROM akd_cuti_mahasiswa a
        LEFT JOIN akd_mahasiswa b ON a.nim=b.nim LEFT JOIN akd_program_studi d ON b.kode_program_studi=d.kode_program_studi LEFT JOIN simpeg_pegawai c ON d.pimpinan_prodi=c.id WHERE d.pimpinan_prodi = '$pimpinan_prodi'");

        return $tampilmbkmmahasiswa;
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
    public function akademik_tampil_pengajuancutimahasiswa(Request $request)
    {
        $tampilmbkmmahasiswa = DB::select("SELECT *,a.id AS id_cuti, CONCAT_WS(' | ', d.nama_program_studi) AS fakultas_prodi, CONCAT_WS(' ', c.gelar_depan, c.nama, c.gelar_belakang) AS nama_pimpinan_prodi FROM akd_cuti_mahasiswa a
        LEFT JOIN akd_mahasiswa b ON a.nim=b.nim LEFT JOIN akd_program_studi d ON b.kode_program_studi=d.kode_program_studi LEFT JOIN akd_fakultas af ON af.kode_fakultas=b.kode_fakultas LEFT JOIN simpeg_pegawai c ON d.pimpinan_prodi=c.id");

        return $tampilmbkmmahasiswa;
    }
}
