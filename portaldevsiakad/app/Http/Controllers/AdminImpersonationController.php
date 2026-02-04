<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AdminImpersonationController extends Controller
{
    private function canImpersonate(): bool
    {
        $tipe = strtolower(trim((string) Session::get('tipe')));
        if ($tipe !== 'pegawai') {
            return false;
        }

        $kodeGroup = (int) Session::get('kode_group');

        return $kodeGroup === 1;
    }

    private function storeImpersonatorContext(): void
    {
        $keys = [
            'session_tahun',
            'session_semester',
            'session_nama_tahunakademik',
            'tipe',
            'username',
            'nama',
            'jabatan',
            'nm_module',
            'kode_group',
            'kode_fakultas',
            'kode_program_studi',
            'dosenwali',
            'nowali',
            'gender',
            'pimpinan_prodi',
            'dosen_wali',
            'id_dosen',
            'dosen_wali_status',
            'role',
            'data_complete',
            'token',
        ];

        $snapshot = [];
        foreach ($keys as $key) {
            $snapshot[$key] = Session::get($key);
        }

        Session::put('impersonator', $snapshot);
        Session::put('impersonating', true);
        Session::put('impersonator_username', Session::get('username'));
        Session::put('impersonator_nama', Session::get('nama'));
        Session::put('impersonator_jabatan', Session::get('jabatan'));
    }

    private function clearImpersonationContext(): void
    {
        Session::forget([
            'impersonator',
            'impersonating',
            'impersonator_username',
            'impersonator_nama',
            'impersonator_jabatan',
        ]);
    }

    private function restoreImpersonatorContext(): void
    {
        $impersonator = Session::get('impersonator');
        if (!$impersonator || !is_array($impersonator)) {
            return;
        }

        foreach ($impersonator as $key => $value) {
            if ($value === null) {
                Session::forget($key);
            } else {
                Session::put($key, $value);
            }
        }

        $this->clearImpersonationContext();
    }

    public function impersonate(Request $request)
    {
        if (!$this->canImpersonate()) {
            return response()->json(['error' => 'Tidak memiliki akses untuk login sebagai user lain.'], 403);
        }

        if (Session::get('impersonating') === true) {
            return response()->json(['error' => 'Impersonasi sedang aktif. Silakan kembali ke akun admin terlebih dahulu.'], 400);
        }

        $targetUsername = trim((string) $request->input('username', ''));
        $targetType = trim((string) $request->input('type', ''));

        if ($targetUsername === '' || $targetType === '') {
            return response()->json(['error' => 'Username dan tipe user wajib diisi.'], 422);
        }

        $token = Session::get('token');
        $userlogin = Session::get('username');

        if (!$token || !$userlogin) {
            return response()->json(['error' => 'Token login tidak ditemukan. Silakan login ulang.'], 401);
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'username' => $userlogin,
        ])->post(config('setting.second_url') . 'auth-impersonate', [
            'username' => $targetUsername,
            'type' => $targetType,
        ]);

        if (!$response->ok()) {
            return response()->json(['error' => 'Gagal menghubungi layanan autentikasi.'], 502);
        }

        $payload = $response->json();
        if (isset($payload['error'])) {
            return response()->json(['error' => $payload['error']], 400);
        }

        if (!isset($payload['success'], $payload['data'], $payload['smtta'], $payload['token'])) {
            return response()->json(['error' => 'Data autentikasi tidak lengkap.'], 500);
        }

        $this->storeImpersonatorContext();

        $smtta = $payload['smtta'][0] ?? [];
        $tahun = $smtta['tahun'] ?? '';
        $semester = $smtta['semester'] ?? '';
        $tahunAjaran = $smtta['tahun_ajaran'] ?? '';

        Session::forget([
            'jabatan',
            'nm_module',
            'kode_group',
            'kode_fakultas',
            'kode_program_studi',
            'dosenwali',
            'nowali',
            'gender',
            'pimpinan_prodi',
            'dosen_wali',
            'id_dosen',
            'dosen_wali_status',
            'role',
            'data_complete',
        ]);

        Session::put('session_tahun', $tahun);
        Session::put('session_semester', $semester);
        Session::put('session_nama_tahunakademik', $tahunAjaran);
        Session::put('token', $payload['token']);

        $tipe = $payload['success'];
        if ($tipe === 'Pegawai') {
            Session::put('tipe', 'Pegawai');
            Session::put('username', $payload['data']['username'] ?? $targetUsername);
            Session::put('nama', $payload['data']['nama'] ?? '');
            Session::put('jabatan', $payload['data']['jabatan'] ?? '');
            Session::put('nm_module', $payload['data']['nm_module'] ?? '');
            Session::put('kode_group', $payload['data']['kode_group'] ?? null);
            Session::put('kode_fakultas', $payload['data']['kode_fakultas'] ?? '');
        } elseif ($tipe === 'Mahasiswa') {
            Session::put('tipe', 'Mahasiswa');
            Session::put('username', $payload['data']['nim'] ?? $targetUsername);
            Session::put('nama', $payload['data']['nama_mahasiswa'] ?? '');
            Session::put('gender', $payload['data']['jenis_kelamin'] ?? '');
            Session::put('dosenwali', trim(($payload['data']['gelar_depan'] ?? '') . ' ' . ($payload['data']['nama'] ?? '') . ' ' . ($payload['data']['gelar_belakang'] ?? '')));
            Session::put('nowali', $payload['data']['hp'] ?? '');
            Session::put('kode_program_studi', $payload['data']['kode_program_studi'] ?? '');
        } elseif ($tipe === 'Dosen') {
            Session::put('tipe', 'Dosen');
            Session::put('username', $payload['data']['email_login'] ?? $targetUsername);
            Session::put('nama', $payload['data']['nama_dosen'] ?? '');
            Session::put('pimpinan_prodi', $payload['data']['pimpinan_prodi'] ?? '');
            Session::put('kode_program_studi', $payload['data']['kode_prodi'] ?? '');
            Session::put('dosen_wali', $payload['data']['dosen_wali'] ?? '');
            Session::put('id_dosen', $payload['data']['id_pegawai'] ?? '');
            Session::put('data_complete', $payload['data_complete'] ?? null);
            Session::put('role', 'dosen');
            Session::put('dosen_wali_status', '1');
        } else {
            $this->restoreImpersonatorContext();
            return response()->json(['error' => 'Tipe user tidak dikenali.'], 400);
        }

        return response()->json(['success' => 'Impersonasi berhasil.']);
    }

    public function stop()
    {
        $impersonator = Session::get('impersonator');
        if (!$impersonator || !is_array($impersonator)) {
            return response()->json(['error' => 'Tidak ada sesi impersonasi yang aktif.'], 400);
        }

        $this->restoreImpersonatorContext();

        return response()->json(['success' => 'Berhasil kembali ke akun admin.']);
    }

    public function suggest(Request $request)
    {
        if (!$this->canImpersonate()) {
            return response()->json([], 200);
        }

        $token = Session::get('token');
        $userlogin = Session::get('username');
        if (!$token || !$userlogin) {
            return response()->json([], 200);
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'username' => $userlogin,
        ])->get(config('setting.second_url') . 'auth-suggest-user', [
            'q' => $request->get('q'),
            'type' => $request->get('type'),
        ]);

        if (!$response->ok()) {
            return response()->json([], 200);
        }

        return response()->json($response->json());
    }
}
