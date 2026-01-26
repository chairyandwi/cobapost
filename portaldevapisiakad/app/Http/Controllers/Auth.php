<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTFactory;


class Auth extends Controller
{
    // public function test(Request $request)
    // {
    // }

    protected function jwt($user)
    {
        $payload = [
            'iss' => "up45-jwt", // Issuer of the token
            'sub' => $user, // Subject of the token
            'iat' => time(), // Time when JWT was issued. 
            'exp' => time() + 24 * 60 * 60 // Expiration time
        ];

        // As you can see we are passing `JWT_SECRET` as the second parameter that will 
        // be used to decode the token in the future.
        return JWT::encode($payload, config('jwt.key'), 'HS256');
    }

    public function bearerToken(Request $request)
    {
        $header = $request->header('Authorization', '');
        $username = $request->header('username', '');
        if (Str::startsWith($header, 'Bearer ')) {
            $hasil = Str::substr($header, 7);
            $decoded = JWT::decode($hasil, new Key(config('jwt.key'), 'HS256'));
            return $decoded->sub;
        }
    }

    public function auth(Request $request)
    {
        $username = $request->username;
        $password = $request->password;
        $passenc = "";

        $peg = DB::connection('mysql')->table('user as a')->join('group_user', 'a.kode_group', '=', 'group_user.id_group')->where('a.username', $username);

        $set = DB::connection('mysql')->table('set_pass')->first();
        $mhs = DB::connection('mysql')->table('akd_mahasiswa as a')
            ->leftJoin('simpeg_pegawai', 'a.id_dosen_wali', '=', 'simpeg_pegawai.id')
            ->where('a.nim', $username);

        $dos = DB::connection('mysql')->table('user_dosen')
            ->join('simpeg_pegawai', 'user_dosen.id_pegawai', '=', 'simpeg_pegawai.id')
            ->leftjoin('akd_program_studi', 'simpeg_pegawai.kode_prodi', '=', 'akd_program_studi.kode_program_studi')
            ->where('user_dosen.email_login', $username)
            ->selectRaw('user_dosen.id_pegawai,user_dosen.email_login,user_dosen.password,user_dosen.dosen_wali,simpeg_pegawai.nidn,simpeg_pegawai.nama,simpeg_pegawai.gelar_depan,simpeg_pegawai.gelar_belakang,simpeg_pegawai.kode_prodi,simpeg_pegawai.nik,simpeg_pegawai.email,simpeg_pegawai.email_up,simpeg_pegawai.hp,simpeg_pegawai.telp_rumah,simpeg_pegawai.alamat,CONCAT_WS(" ", gelar_depan, simpeg_pegawai.nama, gelar_belakang) AS nama_dosen, akd_program_studi.pimpinan_prodi');

        //cek struk by username
        $smtta = DB::connection('mysql')->select("SELECT * FROM
        (
        SELECT akd_mreg.*, IF(semester='1', CONCAT_WS(' ', 'Semester Ganjil', tahun_akademik), CONCAT_WS(' ', 'Semester Genap',  tahun_akademik)) AS tahun_ajaran
        FROM akd_mreg ORDER BY tahun DESC
        ) ta where trash='1'");
        // $smt = $smtta->semester;
        // $ta = $smtta->tahun;
        // tahun ajaran aktif


        if ($peg->count() == 1) {
            $passenc = $peg->first()->pass;
            // $defaultPassword = env('DEFAULT_ADMIN_PASSWORD');

            if (md5($password) == $passenc || md5($password) == $set->dasar_admin) {
                //sukses login
                $id_pegawai = $peg->first()->username;
                $nama = $peg->first()->nama;
                $jabatan = $peg->first()->jabatan;
                $nm_module = $peg->first()->nm_module;
                $kode_fakultas = $peg->first()->kode_fakultas;
                $data = $peg->first();
                $input = $request->only('username', 'password');
                $jwt_token = null;


                return response()->json(['success' => 'Pegawai', 'data' => $data, 'smtta' => $smtta, 'token' => $this->jwt($username)]);
            } else {
                return response()->json(['error' => 'Password anda salah !']);
            }
        } else if ($mhs->count() == 1) {
            $passenc = $mhs->first()->password_mhs;
            if ($mhs->first()->lulus == '2' || $mhs->first()->lulus == '3') {
                return response()->json(['error' => 'Anda Sudah Mengundurkan Diri !']);
            } elseif ($mhs->first()->lulus == '4') {
                return response()->json(['error' => 'Anda memiliki masalah keuangan, silakan menghubungi bagian keuangan. Terima Kasih']);
            } elseif (md5($password) == $passenc || md5($password) == $set->dasar_mhs) {
                //sukses mahasiswa
                $nim = $mhs->first()->nim;
                $nama_mahasiswa = $mhs->first()->nama_mahasiswa;
                $kode_program_studi = $mhs->first()->kode_program_studi;
                $data = $mhs->first();

                return response()->json(['success' => 'Mahasiswa', 'data' => $data, 'smtta' => $smtta, 'token' => $this->jwt($username)]);
            } else {
                return response()->json(['error' => 'Password anda salah !']);
            }
        } else if ($dos->count() == 1) {
            $passenc = $dos->first()->password;
            // $defaultPassword = env('DEFAULT_ADMIN_PASSWORD');
            if (md5($password) == $passenc || md5($password) == $set->dasar_admin) {
                // Cek kelengkapan data
                $dataDosen = $dos->first();
                $isDataComplete = $this->checkDosenDataCompleteness($dataDosen);

                // Tambahkan status kelengkapan data ke response
                $dataDosen->data_complete = $isDataComplete;

                return response()->json([
                    'success' => 'Dosen',
                    'data' => $dataDosen,
                    'smtta' => $smtta,
                    'token' => $this->jwt($username),
                    'data_complete' => $isDataComplete
                ]);
            } else {
                return response()->json(['error' => 'Password anda salah !']);
            }
        } else {
            return response()->json(['error' => 'Username tidak terdaftar !']);
        }
    }
    private function checkDosenDataCompleteness($data)
    {
        $requiredFields = [
            'email_up'
        ];
        // $requiredFields = [
        //     'nik', 'nama', 'email', 'email_up', 'hp', 
        //     'telp_rumah', 'alamat'
        // ];

        foreach ($requiredFields as $field) {
            if (empty($data->$field)) {
                return false;
            }
        }

        return true;
    }
    public function logout()
    {
        Session::flush();
        // return true;
        return response()->json(['Sudah Keluar' => 'Silahkan Login Lagi']);
    }
}
