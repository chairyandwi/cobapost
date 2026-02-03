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

    private function getSmtta()
    {
        return DB::connection('mysql')->select("SELECT * FROM
        (
        SELECT akd_mreg.*, IF(semester='1', CONCAT_WS(' ', 'Semester Ganjil', tahun_akademik), CONCAT_WS(' ', 'Semester Genap',  tahun_akademik)) AS tahun_ajaran
        FROM akd_mreg ORDER BY tahun DESC
        ) ta where trash='1'");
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

        $peg = DB::connection('mysql')->table('user as a')
            ->join('group_user', 'a.kode_group', '=', 'group_user.id_group')
            ->where('a.username', $username)
            ->select('a.*', 'group_user.nm_module');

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
        $smtta = $this->getSmtta();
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

    public function impersonate(Request $request)
    {
        $adminUsername = $request->header('username', '');
        if ($adminUsername === '') {
            return response()->json(['error' => 'Unauthorized.']);
        }

        $admin = DB::connection('mysql')->table('user')->where('username', $adminUsername)->first();
        if (!$admin) {
            return response()->json(['error' => 'Unauthorized.']);
        }

        $adminGroup = (int) ($admin->kode_group ?? 0);
        if ($adminGroup !== 1) {
            return response()->json(['error' => 'Akses ditolak.']);
        }
        if (isset($admin->aktif) && (string) $admin->aktif !== '1') {
            return response()->json(['error' => 'Akun admin tidak aktif.']);
        }

        $targetUsername = trim((string) $request->input('username', ''));
        $targetType = trim((string) $request->input('type', ''));

        if ($targetUsername === '' || $targetType === '') {
            return response()->json(['error' => 'Username dan tipe user wajib diisi.']);
        }

        $smtta = $this->getSmtta();

        if ($targetType === 'Pegawai') {
            $peg = DB::connection('mysql')->table('user as a')
                ->join('group_user', 'a.kode_group', '=', 'group_user.id_group')
                ->where('a.username', $targetUsername);

            if ($peg->count() !== 1) {
                return response()->json(['error' => 'User pegawai tidak ditemukan.']);
            }

            $data = $peg->first();
            if (isset($data->aktif) && (string) $data->aktif !== '1') {
                return response()->json(['error' => 'User pegawai tidak aktif.']);
            }

            return response()->json([
                'success' => 'Pegawai',
                'data' => $data,
                'smtta' => $smtta,
                'token' => $this->jwt($targetUsername),
            ]);
        }

        if ($targetType === 'Mahasiswa') {
            $mhs = DB::connection('mysql')->table('akd_mahasiswa as a')
                ->leftJoin('simpeg_pegawai', 'a.id_dosen_wali', '=', 'simpeg_pegawai.id')
                ->where('a.nim', $targetUsername);

            if ($mhs->count() !== 1) {
                return response()->json(['error' => 'Mahasiswa tidak ditemukan.']);
            }

            $data = $mhs->first();
            if ($data->lulus == '2' || $data->lulus == '3') {
                return response()->json(['error' => 'Mahasiswa sudah mengundurkan diri.']);
            } elseif ($data->lulus == '4') {
                return response()->json(['error' => 'Mahasiswa memiliki masalah keuangan.']);
            }

            return response()->json([
                'success' => 'Mahasiswa',
                'data' => $data,
                'smtta' => $smtta,
                'token' => $this->jwt($targetUsername),
            ]);
        }

        if ($targetType === 'Dosen') {
            $dos = DB::connection('mysql')->table('user_dosen')
                ->join('simpeg_pegawai', 'user_dosen.id_pegawai', '=', 'simpeg_pegawai.id')
                ->leftjoin('akd_program_studi', 'simpeg_pegawai.kode_prodi', '=', 'akd_program_studi.kode_program_studi')
                ->where('user_dosen.email_login', $targetUsername)
                ->selectRaw('user_dosen.id_pegawai,user_dosen.email_login,user_dosen.password,user_dosen.dosen_wali,simpeg_pegawai.nidn,simpeg_pegawai.nama,simpeg_pegawai.gelar_depan,simpeg_pegawai.gelar_belakang,simpeg_pegawai.kode_prodi,simpeg_pegawai.nik,simpeg_pegawai.email,simpeg_pegawai.email_up,simpeg_pegawai.hp,simpeg_pegawai.telp_rumah,simpeg_pegawai.alamat,CONCAT_WS(" ", gelar_depan, simpeg_pegawai.nama, gelar_belakang) AS nama_dosen, akd_program_studi.pimpinan_prodi');

            if ($dos->count() !== 1) {
                return response()->json(['error' => 'Dosen tidak ditemukan.']);
            }

            $data = $dos->first();
            $isDataComplete = $this->checkDosenDataCompleteness($data);
            $data->data_complete = $isDataComplete;

            return response()->json([
                'success' => 'Dosen',
                'data' => $data,
                'smtta' => $smtta,
                'token' => $this->jwt($targetUsername),
                'data_complete' => $isDataComplete,
            ]);
        }

        return response()->json(['error' => 'Tipe user tidak valid.']);
    }

    public function suggestUser(Request $request)
    {
        $header = $request->header('Authorization', '');
        if (!\Illuminate\Support\Str::startsWith($header, 'Bearer ')) {
            return response()->json([], 200);
        }

        $token = \Illuminate\Support\Str::substr($header, 7);
        try {
            $decoded = JWT::decode($token, new Key(config('jwt.key'), 'HS256'));
            $adminUsername = $decoded->sub ?? '';
        } catch (\Exception $e) {
            return response()->json([], 200);
        }

        if ($adminUsername === '') {
            return response()->json([], 200);
        }

        $admin = DB::connection('mysql')->table('user')->where('username', $adminUsername)->first();
        $adminGroup = (int) ($admin->kode_group ?? 0);
        if (!$admin || $adminGroup !== 1) {
            return response()->json([], 200);
        }

        $type = trim((string) $request->input('type', ''));
        $q = trim((string) $request->input('q', ''));
        if (strlen($q) < 2) {
            return response()->json([], 200);
        }

        if ($type === 'Mahasiswa') {
            $rows = DB::connection('mysql')->table('akd_mahasiswa')
                ->selectRaw("nim as id, CONCAT_WS(' - ', nim, nama_mahasiswa) as text")
                ->where(function ($query) use ($q) {
                    $query->where('nim', 'like', '%' . $q . '%')
                        ->orWhere('nama_mahasiswa', 'like', '%' . $q . '%')
                        ->orWhere('no_pendaftaran', 'like', '%' . $q . '%');
                })
                ->orderBy('tahun_angkatan', 'desc')
                ->orderBy('nim', 'desc')
                ->limit(20)
                ->get();

            return response()->json($rows);
        }

        if ($type === 'Dosen') {
            $rows = DB::connection('mysql')->table('user_dosen')
                ->join('simpeg_pegawai', 'user_dosen.id_pegawai', '=', 'simpeg_pegawai.id')
                ->selectRaw("user_dosen.email_login as id, CONCAT_WS(' - ', user_dosen.email_login, CONCAT_WS(' ', simpeg_pegawai.gelar_depan, simpeg_pegawai.nama, simpeg_pegawai.gelar_belakang)) as text")
                ->where(function ($query) use ($q) {
                    $query->where('user_dosen.email_login', 'like', '%' . $q . '%')
                        ->orWhere('simpeg_pegawai.nama', 'like', '%' . $q . '%')
                        ->orWhere('simpeg_pegawai.email', 'like', '%' . $q . '%')
                        ->orWhere('simpeg_pegawai.email_up', 'like', '%' . $q . '%');
                })
                ->orderBy('simpeg_pegawai.nama')
                ->limit(20)
                ->get();

            return response()->json($rows);
        }

        if ($type === 'Pegawai') {
            $rows = DB::connection('mysql')->table('user')
                ->selectRaw("username as id, CONCAT_WS(' - ', username, nama, jabatan) as text")
                ->where(function ($query) use ($q) {
                    $query->where('username', 'like', '%' . $q . '%')
                        ->orWhere('nama', 'like', '%' . $q . '%');
                })
                ->orderBy('username')
                ->limit(20)
                ->get();

            return response()->json($rows);
        }

        return response()->json([], 200);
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
