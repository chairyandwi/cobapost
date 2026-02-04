<?php

namespace App\Http\Controllers\PraKrs;

use App\Http\Controllers\Controller;
use App\Models\PraKrs\MPraKrs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AkademikPraKrs extends Controller
{
    public function __construct()
    {
        $this->prakrs = new MPraKrs();
    }

    public function rekap(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'tahun' => 'required',
            'semester' => 'required',
            'kode_prodi' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        }

        return $this->prakrs->rekapMinat($request);
    }

    public function detail(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'tahun' => 'required',
            'semester' => 'required',
            'id_tawar' => 'required',
            'kode_prodi' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        }

        return $this->prakrs->detailMinat($request);
    }
}
