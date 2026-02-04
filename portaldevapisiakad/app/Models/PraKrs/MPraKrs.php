<?php

namespace App\Models\PraKrs;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MPraKrs extends Model
{
    use HasFactory;

    public function listPenawaranMahasiswa(Request $request)
    {
        $minatSub = DB::table('akd_pra_krs')
            ->select('id_tawar', 'tahun', 'semester', DB::raw('COUNT(*) AS jumlah_minat'))
            ->groupBy('id_tawar', 'tahun', 'semester');

        $query = DB::table('akd_penawaran_matakuliah as pm')
            ->join('akd_matakuliah as mk', 'pm.id_matakuliah', '=', 'mk.id_matakuliah')
            ->leftJoinSub($minatSub, 'pk_count', function ($join) {
                $join->on('pm.id_tawar', '=', 'pk_count.id_tawar')
                    ->on('pm.tahun', '=', 'pk_count.tahun')
                    ->on('pm.semester', '=', 'pk_count.semester');
            })
            ->leftJoin('akd_pra_krs as pk', function ($join) use ($request) {
                $join->on('pm.id_tawar', '=', 'pk.id_tawar')
                    ->where('pk.nim', '=', $request->nim)
                    ->where('pk.tahun', '=', $request->tahun)
                    ->where('pk.semester', '=', $request->semester);
            })
            ->where('pm.tahun', $request->tahun)
            ->where('pm.semester', $request->semester)
            ->where('pm.kode_program_studi', $request->kode_prodi)
            ->select(
                'pm.id_tawar',
                'pm.tahun',
                'pm.semester',
                'pm.smt_matakuliah',
                'pm.sks_matakuliah',
                'pm.kode_program_studi',
                'mk.kode_matakuliah',
                'mk.nama_matakuliah',
                DB::raw('COALESCE(pk_count.jumlah_minat, 0) AS jumlah_minat'),
                DB::raw('CASE WHEN pk.id_pra_krs IS NULL THEN 0 ELSE 1 END AS cek_pilih')
            )
            ->orderBy('pm.smt_matakuliah', 'asc')
            ->orderBy('mk.nama_matakuliah', 'asc');

        if (!empty($request->smt_matakuliah)) {
            $query->where('pm.smt_matakuliah', $request->smt_matakuliah);
        }

        return $query->get();
    }

    public function listBookingMahasiswa(Request $request)
    {
        return DB::table('akd_pra_krs as pk')
            ->join('akd_penawaran_matakuliah as pm', 'pk.id_tawar', '=', 'pm.id_tawar')
            ->join('akd_matakuliah as mk', 'pm.id_matakuliah', '=', 'mk.id_matakuliah')
            ->where('pk.nim', $request->nim)
            ->where('pk.tahun', $request->tahun)
            ->where('pk.semester', $request->semester)
            ->select(
                'pk.id_pra_krs',
                'pk.created_at',
                'pm.id_tawar',
                'pm.kode_program_studi',
                'pm.smt_matakuliah',
                'pm.sks_matakuliah',
                'mk.kode_matakuliah',
                'mk.nama_matakuliah'
            )
            ->orderBy('pm.smt_matakuliah', 'asc')
            ->orderBy('mk.nama_matakuliah', 'asc')
            ->get();
    }

    public function simpanBookingMahasiswa(Request $request)
    {
        $idTawarList = $request->id_tawar;
        if (!is_array($idTawarList)) {
            $idTawarList = [$idTawarList];
        }

        $now = now();
        $inserted = 0;
        $updated = 0;

        foreach ($idTawarList as $idTawar) {
            $existing = DB::table('akd_pra_krs')
                ->where('nim', $request->nim)
                ->where('id_tawar', $idTawar)
                ->where('tahun', $request->tahun)
                ->where('semester', $request->semester)
                ->first();

            if ($existing) {
                DB::table('akd_pra_krs')
                    ->where('id_pra_krs', $existing->id_pra_krs)
                    ->update(['updated_at' => $now]);
                $updated++;
            } else {
                DB::table('akd_pra_krs')->insert([
                    'nim' => $request->nim,
                    'id_tawar' => $idTawar,
                    'tahun' => $request->tahun,
                    'semester' => $request->semester,
                    'kode_program_studi' => $request->kode_prodi,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $inserted++;
            }
        }

        return response()->json([
            'success' => true,
            'inserted' => $inserted,
            'updated' => $updated
        ]);
    }

    public function hapusBookingMahasiswa(Request $request)
    {
        $deleted = DB::table('akd_pra_krs')
            ->where('nim', $request->nim)
            ->where('id_tawar', $request->id_tawar)
            ->where('tahun', $request->tahun)
            ->where('semester', $request->semester)
            ->delete();

        return response()->json([
            'success' => true,
            'deleted' => $deleted
        ]);
    }

    public function rekapMinat(Request $request)
    {
        $query = DB::table('akd_penawaran_matakuliah as pm')
            ->join('akd_matakuliah as mk', 'pm.id_matakuliah', '=', 'mk.id_matakuliah')
            ->leftJoin('akd_pra_krs as pk', function ($join) use ($request) {
                $join->on('pm.id_tawar', '=', 'pk.id_tawar')
                    ->where('pk.tahun', '=', $request->tahun)
                    ->where('pk.semester', '=', $request->semester);
            })
            ->where('pm.tahun', $request->tahun)
            ->where('pm.semester', $request->semester)
            ->select(
                'pm.id_tawar',
                'pm.tahun',
                'pm.semester',
                'pm.kode_program_studi',
                'pm.smt_matakuliah',
                'pm.sks_matakuliah',
                'mk.kode_matakuliah',
                'mk.nama_matakuliah',
                DB::raw('COUNT(pk.id_pra_krs) AS jumlah_minat')
            )
            ->groupBy(
                'pm.id_tawar',
                'pm.tahun',
                'pm.semester',
                'pm.kode_program_studi',
                'pm.smt_matakuliah',
                'pm.sks_matakuliah',
                'mk.kode_matakuliah',
                'mk.nama_matakuliah'
            )
            ->orderBy('jumlah_minat', 'desc')
            ->orderBy('mk.nama_matakuliah', 'asc');

        if (!empty($request->kode_prodi)) {
            $query->where('pm.kode_program_studi', $request->kode_prodi);
        }

        return $query->get();
    }

    public function detailMinat(Request $request)
    {
        $query = DB::table('akd_pra_krs as pk')
            ->join('akd_mahasiswa as m', 'pk.nim', '=', 'm.nim')
            ->leftJoin('akd_program_studi as ps', 'm.kode_program_studi', '=', 'ps.kode_program_studi')
            ->where('pk.id_tawar', $request->id_tawar)
            ->where('pk.tahun', $request->tahun)
            ->where('pk.semester', $request->semester)
            ->select(
                'pk.id_pra_krs',
                'pk.nim',
                'm.nama_mahasiswa',
                'm.kode_program_studi',
                'ps.nama_program_studi',
                'pk.created_at'
            )
            ->orderBy('pk.created_at', 'desc');

        if (!empty($request->kode_prodi)) {
            $query->where('m.kode_program_studi', $request->kode_prodi);
        }

        return $query->get();
    }
}
