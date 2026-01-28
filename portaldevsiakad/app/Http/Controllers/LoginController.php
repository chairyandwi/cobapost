<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    //
    private function isValidToken($token, $username): bool
    {
        if (!$token || !$username) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'username' => $username,
            ])->get(config('setting.second_url') . 'bearerToken');
        } catch (\Exception $e) {
            return false;
        }

        if (!$response->ok()) {
            return false;
        }

        return trim((string) $response->body()) === (string) $username;
    }
    public function index()
    {

        $title = "Akademik SIAKAD UP45";
        return view('auth/login', compact('title'));
    }

    public function make_session_pegawai(Request $request)
    {
        if (!$this->isValidToken($request->token, $request->username)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        Session::put('session_tahun', $request->tahun);
        Session::put('session_semester', $request->semester);
        Session::put('session_nama_tahunakademik', $request->tahun_ajaran);
        Session::put('tipe', 'Pegawai');
        Session::put('username', $request->username);
        Session::put('nama', $request->nama);
        Session::put('jabatan', $request->jabatan);
        Session::put('nm_module', $request->nm_module);
        Session::put('kode_group', $request->kode_group);
        Session::put('kode_fakultas', $request->kode_fakultas);
        Session::put('token', $request->token);

        return response()->json(['success' => true]);
    }


    public function make_session_mahasiswa(Request $request)
    {
        if (!$this->isValidToken($request->token, $request->username)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }


        Session::put('session_tahun', $request->tahun);
        Session::put('session_semester', $request->semester);
        Session::put('session_nama_tahunakademik', $request->tahun_ajaran);
        Session::put('kode_program_studi', $request->kode_program_studi);
        Session::put('tipe', 'Mahasiswa');
        Session::put('username', $request->username);
        Session::put('dosenwali', $request->dosenwali);
        Session::put('nowali', $request->nowali);
        Session::put('gender', $request->gender);
        Session::put('nama', $request->nama);
        Session::put('token', $request->token);

        return response()->json(['success' => true]);
    }

    public function make_session_dosen(Request $request)
    {
        if (!$this->isValidToken($request->token, $request->username)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        Session::put('session_tahun', $request->tahun);
        Session::put('session_semester', $request->semester);
        Session::put('session_nama_tahunakademik', $request->tahun_ajaran);
        Session::put('tipe', 'Dosen');
        Session::put('username', $request->username);
        Session::put('nama', $request->nama);
        Session::put('pimpinan_prodi', $request->pimpinan_prodi);
        Session::put('kode_program_studi', $request->kode_program_studi);
        Session::put('dosen_wali', $request->dosen_wali);
        Session::put('id_dosen', $request->id_dosen);
        Session::put('token', $request->token);
        Session::put('data_complete', $request->data_complete === 'true' || $request->data_complete === true);
        Session::put('role', 'dosen'); // Add this line// Ambil status dosen wali dari tabel user_dosen
        // $dosen = DB::table('user_dosen')->where('email_login', $request->username)->first();
        // $isDosenWali = ($dosen && $dosen->dosen_wali == 1) ? true : false;

        // Simpan di session
        Session::put('dosen_wali_status', "1");

        return response()->json(['success' => true]);
    }

    public function logout()
    {
        Session::flush();
        return true;
    }
}
