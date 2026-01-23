<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;

class NilaiTugasImport implements ToCollection, WithStartRow
{
    public function collection(Collection $collection)
    {
        foreach ($collection as $row) {
            $nilaiTugas = $row[3] ?? null;
            $idDetailKrs = $row[4] ?? null;

            if ($nilaiTugas === null || $nilaiTugas === '' || empty($idDetailKrs)) {
                continue;
            }

            DB::table('akd_detail_krs')
                ->where('id_detail_krs', $idDetailKrs)
                ->update([
                    'nilai_tugas'  =>  $nilaiTugas,
                    'dtime_update'  =>  date('Y-m-d H:i:s')
                ]);
        }
    }

    public function startRow(): int
    {
        return 7;
    }
}
