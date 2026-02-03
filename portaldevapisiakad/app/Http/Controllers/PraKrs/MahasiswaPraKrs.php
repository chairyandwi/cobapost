<?php

namespace App\Http\Controllers\PraKrs;

use App\Http\Controllers\Controller;
use App\Models\PraKrs\MPraKrs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MahasiswaPraKrs extends Controller
{
    public function __construct()
    {
        $this->prakrs = new MPraKrs();
    }

    public function penawaran(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'nim' => 'required',
            'tahun' => 'required',
            'semester' => 'required',
            'kode_prodi' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        }

        return $this->prakrs->listPenawaranMahasiswa($request);
    }

    public function list(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'nim' => 'required',
            'tahun' => 'required',
            'semester' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        }

        return $this->prakrs->listBookingMahasiswa($request);
    }

    public function simpan(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'nim' => 'required',
            'tahun' => 'required',
            'semester' => 'required',
            'kode_prodi' => 'required',
            'id_tawar' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        }

        return $this->prakrs->simpanBookingMahasiswa($request);
    }

    public function hapus(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'nim' => 'required',
            'tahun' => 'required',
            'semester' => 'required',
            'id_tawar' => 'required'
        ]);

        if ($validation->fails()) {
            return response()->json(['error' => $validation->errors()->all()]);
        }

        return $this->prakrs->hapusBookingMahasiswa($request);
    }
}
