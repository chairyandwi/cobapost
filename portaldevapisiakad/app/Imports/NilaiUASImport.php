<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Illuminate\Support\Facades\DB;

class NilaiUASImport implements ToCollection, WithStartRow
{

    // private $table;
    // public function __construct($table)
    // {
    //     $this->table = $table;
    // }
    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {
        $nilaimutu = [];
        foreach ($collection as $row) {

            // $nilai_akhir_huruf = $row[3];
            $nilaiUasRaw = $row[3] ?? null;
            $idDetailKrs = $row[4] ?? null;
            $nim = $row[0] ?? null;
            $idMatakuliah = $row[5] ?? null;
            $tahunKurikulum = $row[6] ?? null;

            if ($nilaiUasRaw === null || $nilaiUasRaw === '' || empty($idDetailKrs)) {
                continue;
            }
            if (!is_numeric($nilaiUasRaw)) {
                continue;
            }
            $nilaiUas = (float) $nilaiUasRaw;

                $detail = DB::table('akd_detail_krs')
                    ->select('id_detail_krs', 'id_kelas', 'nilai_tugas', 'nilai_uts')
                    ->where('id_detail_krs', $idDetailKrs)
                    ->first();

                if (!$detail) {
                    continue;
                }

                $komposisi = DB::table('akd_komposisi_nilai')->where('id_kelas', $detail->id_kelas)->first();
                $bobotKehadiran = (float) ($komposisi->bobot_kehadiran ?? 10);
                $bobotTugas = (float) ($komposisi->bobot_tugas ?? 20);
                $bobotUts = (float) ($komposisi->bobot_uts ?? 30);
                $bobotUas = (float) ($komposisi->bobot_uas ?? 40);

                $nilaiTugas = is_numeric($detail->nilai_tugas ?? null) ? (float) $detail->nilai_tugas : 0;
                $nilaiUts = is_numeric($detail->nilai_uts ?? null) ? (float) $detail->nilai_uts : 0;
                $nilaiKehadiran = $this->getPersentaseKehadiran($detail->id_kelas, $nim);

                $nilaiAkhir = ($nilaiKehadiran * $bobotKehadiran / 100)
                    + ($nilaiTugas * $bobotTugas / 100)
                    + ($nilaiUts * $bobotUts / 100)
                    + ($nilaiUas * $bobotUas / 100);

                $predikat = $this->resolvePredikatNilai($nilaiAkhir);
                $nilaiHuruf = $predikat['huruf'] ?? null;
                $nilaimutu = $predikat['mutu'] ?? 0;

                DB::table('akd_detail_krs')
                    ->where('id_detail_krs', $idDetailKrs)
                    ->update([
                        'nilai_uas'  =>  $nilaiUas,
                        'nilai_akhir_huruf'  =>  $nilaiHuruf,
                        'nilai_akhir_angka'  =>  $nilaimutu,
                        'dtime_update'  =>  date('Y-m-d H:i:s')
                ]);


                // //transkrip
                if (empty($nim) || empty($idMatakuliah) || empty($tahunKurikulum)) {
                    continue;
                }
                $cek_nilai = collect(DB::select("SELECT id_transkrip, id_matakuliah, tahun_kurikulum from akd_transkrip where nim=? and id_matakuliah=? and tahun_kurikulum=?", [$nim, $idMatakuliah, $tahunKurikulum]))->count();
    
                if ($cek_nilai > 0) {
                    DB::table('akd_transkrip')
                        ->where('nim', $nim)
                        ->where('id_matakuliah', $idMatakuliah)
                        ->where('tahun_kurikulum', $tahunKurikulum)
                        ->update([
                            'nilai'  =>  $nilaiHuruf
                        ]);
                } else {
                    DB::table('akd_transkrip')->insert([
                        'nim'  =>  $nim,
                        'id_matakuliah'  =>  $idMatakuliah,
                        'tahun_kurikulum'  =>  $tahunKurikulum,
                        'nilai'  =>  $nilaiHuruf
                    ]);
                }
        }
        // var_dump($nilaimutu);
    }

    public function startRow(): int
    {
        return 8;
    }

    private function getPersentaseKehadiran($idKelas, $nim)
    {
        if (!$idKelas || !$nim) {
            return 0;
        }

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

            if ($row) {
                return [
                    'huruf' => $row->nilai_huruf_akhir,
                    'mutu' => (float) $row->mutu
                ];
            }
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
                ->orderBy('mutu', 'desc')
                ->first();
        }

        if (!$row) {
            return ['huruf' => null, 'mutu' => 0];
        }

        return [
            'huruf' => $row->nilai_huruf_akhir,
            'mutu' => (float) $row->mutu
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
}
