<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class GasBridgeController extends Controller
{
    protected GoogleSheetService $sheetService;
    protected const PASSWORD_SALT = 'MATA_SALT_2026_#@TelkomAkurasi!';

    public function __construct(GoogleSheetService $sheetService)
    {
        $this->sheetService = $sheetService;
    }

    /**
     * Dispatcher RPC serbaguna untuk bridge google.script.run dengan Otorisasi Sisi-Server (Server-Side Guard)
     * dan Proteksi Anti-CSRF ketat.
     */
    public function handleRpc(Request $request): JsonResponse
    {
        // 1. Validasi Keamanan Origin / Referer (Anti-CSRF)
        if ($csrfDenied = $this->validateCsrfOrigin($request)) {
            return $csrfDenied;
        }

        $action = $request->input('action') ?? $request->query('action', '');
        $params = $request->all();

        // Decode JSON arguments jika dikirim sebagai array args
        if (isset($params['args']) && is_string($params['args'])) {
            $decodedArgs = json_decode($params['args'], true);
            if (is_array($decodedArgs)) {
                $params['args_array'] = $decodedArgs;
            }
        }

        try {
            switch ($action) {
                // ==================== AUTENTIKASI & SESI ====================
                case 'validateLogin':
                case 'loginUser':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    $u = $params['username'] ?? ($params['args_array'][0] ?? '');
                    $p = $params['password'] ?? ($params['args_array'][1] ?? '');
                    return response()->json($this->validateLogin($request, $u, $p));

                case 'logout':
                case 'logoutUser':
                    session()->forget('mata_user');
                    session()->flush();
                    return response()->json(['success' => true]);

                case 'checkSession':
                case 'getSessionUser':
                    $sUser = session('mata_user');
                    return response()->json([
                        'success' => !empty($sUser),
                        'user' => $sUser,
                    ]);

                // ==================== MANAJEMEN AKUN (SUPERADMIN ONLY & POST ONLY) ====================
                case 'getUsers':
                case 'getAllUsers':
                    if ($denied = $this->requireAuth()) return $denied;
                    return response()->json($this->getUsers());

                case 'addUser':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    if ($denied = $this->requireSuperadmin()) return $denied;
                    $uName = $params['username'] ?? ($params['args_array'][1] ?? '');
                    $uPass = $params['password'] ?? ($params['args_array'][2] ?? '');
                    $uRole = $params['role'] ?? ($params['args_array'][3] ?? 'user');
                    $uNama = $params['nama'] ?? ($params['args_array'][4] ?? '');
                    $uCanTg = filter_var($params['canSendTelegram'] ?? ($params['args_array'][5] ?? false), FILTER_VALIDATE_BOOLEAN);
                    return response()->json($this->addUser($uName, $uPass, $uRole, $uNama, $uCanTg));

                case 'updateUser':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    if ($denied = $this->requireSuperadmin()) return $denied;
                    $uName = $params['username'] ?? ($params['args_array'][1] ?? '');
                    $uPass = $params['password'] ?? ($params['args_array'][2] ?? '');
                    $uRole = $params['role'] ?? ($params['args_array'][3] ?? 'user');
                    $uNama = $params['nama'] ?? ($params['args_array'][4] ?? '');
                    $uCanTg = null;
                    if (array_key_exists('canSendTelegram', $params) && $params['canSendTelegram'] !== null && $params['canSendTelegram'] !== '') {
                        $uCanTg = filter_var($params['canSendTelegram'], FILTER_VALIDATE_BOOLEAN);
                    } elseif (isset($params['args_array']) && array_key_exists(5, $params['args_array']) && $params['args_array'][5] !== null && $params['args_array'][5] !== '') {
                        $uCanTg = filter_var($params['args_array'][5], FILTER_VALIDATE_BOOLEAN);
                    }
                    return response()->json($this->updateUser($uName, $uPass, $uRole, $uNama, $uCanTg));

                case 'setUserTelegramAccess':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    if ($denied = $this->requireSuperadmin()) return $denied;
                    $uName = $params['username'] ?? ($params['args_array'][1] ?? '');
                    $allowed = filter_var($params['canSendTelegram'] ?? ($params['allowed'] ?? ($params['args_array'][2] ?? false)), FILTER_VALIDATE_BOOLEAN);
                    return response()->json($this->setUserTelegramAccess((string) $uName, $allowed));

                case 'deleteUser':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    if ($denied = $this->requireSuperadmin()) return $denied;
                    $uName = $params['username'] ?? ($params['args_array'][1] ?? '');
                    return response()->json($this->deleteUser($uName));

                // ==================== PERMOHONAN AKSES (POST ONLY) ====================
                case 'requestAccess':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    $csdm = $params['namaLengkap'] ?? $params['csdm'] ?? ($params['args_array'][0] ?? '');
                    $nama = $params['username'] ?? $params['nama'] ?? ($params['args_array'][1] ?? '');
                    $pass = $params['password'] ?? ($params['args_array'][2] ?? '');
                    return response()->json($this->requestAccess($csdm, $nama, $pass));

                case 'getPendingRequests':
                    if ($denied = $this->requireSuperadmin()) return $denied;
                    return response()->json($this->getPendingRequests());

                case 'approveUser':
                case 'approveRequest':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    if ($denied = $this->requireSuperadmin()) return $denied;
                    $id = $params['username'] ?? $params['id'] ?? ($params['args_array'][1] ?? ($params['args_array'][0] ?? ''));
                    return response()->json($this->approveRequest((string) $id));

                case 'approveAllPendingUsers':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    if ($denied = $this->requireSuperadmin()) return $denied;
                    return response()->json($this->approveAllPendingUsers());

                case 'rejectUser':
                case 'rejectRequest':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    if ($denied = $this->requireSuperadmin()) return $denied;
                    $id = $params['username'] ?? $params['id'] ?? ($params['args_array'][1] ?? ($params['args_array'][0] ?? ''));
                    return response()->json($this->rejectRequest((string) $id));

                // ==================== LOG AKTIVITAS & AUDIT ====================
                case 'logActivity':
                    $sUser = session('mata_user');
                    $uName = !empty($params['username']) ? $params['username'] : ($sUser['username'] ?? ($params['args_array'][0] ?? 'guest'));
                    $uRole = !empty($params['role']) ? $params['role'] : ($sUser['role'] ?? ($params['args_array'][1] ?? 'user'));
                    $act = $params['activity'] ?? ($params['args_array'][2] ?? '');
                    return response()->json($this->logActivity($uName, $uRole, $act));

                case 'getActivityLogs':
                case 'exportActivityLogs':
                    if ($denied = $this->requireSuperadmin()) return $denied;
                    return response()->json($this->getActivityLogs());

                // ==================== PENGATURAN SISTEM ====================
                case 'getColumnVisibilitySettings':
                    return response()->json($this->getColumnVisibilitySettings());

                case 'setColumnVisibilitySettings':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    if ($denied = $this->requireSuperadmin()) return $denied;
                    $hDetil = filter_var($params['hideDetil'] ?? ($params['args_array'][1] ?? false), FILTER_VALIDATE_BOOLEAN);
                    $hNotes = filter_var($params['hideNotes'] ?? ($params['args_array'][2] ?? false), FILTER_VALIDATE_BOOLEAN);
                    return response()->json($this->setColumnVisibilitySettings($hDetil, $hNotes));

                // ==================== NOTIFIKASI TELEGRAM ====================
                case 'sendTelegramReport':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    if ($denied = $this->requireTelegramSender()) return $denied;
                    $unit = (string) ($params['unit'] ?? ($params['args_array'][0] ?? 'ALL'));
                    $product = (string) ($params['product'] ?? ($params['args_array'][1] ?? 'BOTH'));
                    $forceRefresh = array_key_exists('forceRefresh', $params)
                        ? filter_var($params['forceRefresh'], FILTER_VALIDATE_BOOLEAN)
                        : true;
                    return response()->json($this->sendTelegramMtdReport($unit, $product, $forceRefresh));

                case 'previewTelegramReport':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    if ($denied = $this->requireTelegramSender()) return $denied;
                    $unit = (string) ($params['unit'] ?? ($params['args_array'][0] ?? 'ALL'));
                    $product = (string) ($params['product'] ?? ($params['args_array'][1] ?? 'BOTH'));
                    $forceRefresh = array_key_exists('forceRefresh', $params)
                        ? filter_var($params['forceRefresh'], FILTER_VALIDATE_BOOLEAN)
                        : true;
                    return response()->json($this->previewTelegramMtdReport($unit, $product, $forceRefresh));

                case 'setupTelegramWebhook':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    if ($denied = $this->requireSuperadmin()) return $denied;
                    return response()->json($this->setupTelegramWebhook($params['webhookUrl'] ?? null));

                case 'testTelegram':
                    if ($methodDenied = $this->requirePostMethod($request)) return $methodDenied;
                    if ($denied = $this->requireSuperadmin()) return $denied;
                    return response()->json($this->testTelegram());

                case 'getDashboardData':
                    if ($denied = $this->requireAuth()) return $denied;
                    return response()->json($this->sheetService->getDashboardData());

                default:
                    return response()->json([
                        'success' => true,
                        'message' => 'Action received: ' . $action,
                    ]);
            }
        } catch (\Throwable $e) {
            Log::error('GasBridgeController error on action ' . $action . ': ' . $e->getMessage());
            $errorMsg = config('app.debug') ? $e->getMessage() : 'Terjadi kesalahan sistem internal. Silakan hubungi administrator.';
            return response()->json([
                'success' => false,
                'error' => $errorMsg,
            ], 500);
        }
    }

    /**
     * Validasi Keamanan Asal Permintaan (CSRF Origin & Referer Verification)
     */
    protected function validateCsrfOrigin(Request $request): ?JsonResponse
    {
        if ($request->isMethod('POST')) {
            $origin = $request->header('Origin');
            $referer = $request->header('Referer');
            $host = $request->getHost();

            if ($origin && !str_contains(strtolower($origin), strtolower($host))) {
                return response()->json([
                    'success' => false,
                    'error' => 'Permintaan ditolak: Pelanggaran keamanan lintas-domain (CSRF Origin Mismatch).',
                ], 403);
            }

            if ($referer && !str_contains(strtolower($referer), strtolower($host))) {
                return response()->json([
                    'success' => false,
                    'error' => 'Permintaan ditolak: Pelanggaran keamanan referer (CSRF Referer Mismatch).',
                ], 403);
            }
        }
        return null;
    }

    /**
     * Wajibkan metode POST untuk seluruh operasi pengubahan data (Anti-CSRF GET Exploits)
     */
    protected function requirePostMethod(Request $request): ?JsonResponse
    {
        if (!$request->isMethod('POST')) {
            return response()->json([
                'success' => false,
                'error' => 'Metode HTTP ' . $request->method() . ' tidak diizinkan untuk operasi perubahan data ini. Wajib menggunakan POST.',
            ], 405);
        }
        return null;
    }

    /**
     * Otorisasi ketat: hanya Superadmin yang boleh lanjut
     */
    protected function requireSuperadmin(): ?JsonResponse
    {
        $sessionUser = session('mata_user');
        if (!$sessionUser || ($sessionUser['role'] ?? '') !== 'superadmin') {
            return response()->json([
                'success' => false,
                'error' => 'Akses ditolak: Operasi ini membutuhkan hak akses Superadmin yang sah.',
            ], 403);
        }
        return null;
    }

    /**
     * Otorisasi pengiriman laporan Telegram: Superadmin atau user yang diberi izin oleh Superadmin
     */
    protected function requireTelegramSender(): ?JsonResponse
    {
        $sessionUser = session('mata_user');
        if (!$sessionUser) {
            return response()->json([
                'success' => false,
                'error' => 'Akses ditolak: Silakan login terlebih dahulu untuk melanjutkan.',
            ], 401);
        }

        if (($sessionUser['role'] ?? '') === 'superadmin') {
            return null;
        }

        $username = strtolower(trim((string) ($sessionUser['username'] ?? '')));
        $allowed = !empty($sessionUser['canSendTelegram']);
        $foundFresh = false;
        try {
            $users = $this->loadUsers(forceGoogleSync: true);
            foreach ($users as $u) {
                if (strtolower(trim((string) ($u['username'] ?? ''))) === $username) {
                    $allowed = (($u['role'] ?? 'user') === 'superadmin') || !empty($u['canSendTelegram']);
                    $foundFresh = true;
                    break;
                }
            }
        } catch (\Throwable $e) {
            Log::info('requireTelegramSender fresh check fallback: ' . $e->getMessage());
        }

        if ($foundFresh && (bool) ($sessionUser['canSendTelegram'] ?? false) !== $allowed) {
            $sessionUser['canSendTelegram'] = $allowed;
            session(['mata_user' => $sessionUser]);
            session()->save();
        }

        if (!$allowed) {
            return response()->json([
                'success' => false,
                'error' => 'Akses ditolak: Anda belum memiliki izin untuk mengirim laporan Telegram.',
            ], 403);
        }

        return null;
    }

    /**
     * Otorisasi dasar: Pengguna wajib login terlebih dahulu
     */
    protected function requireAuth(): ?JsonResponse
    {
        $sessionUser = session('mata_user');
        if (!$sessionUser) {
            return response()->json([
                'success' => false,
                'error' => 'Akses ditolak: Silakan login terlebih dahulu untuk melanjutkan.',
            ], 401);
        }
        return null;
    }

    /**
     * Hash password satu arah (SHA-256 + Salt MATA)
     */
    protected function hashPassword(string $password): string
    {
        if ($password === '') {
            return '';
        }
        return hash('sha256', $password . self::PASSWORD_SALT);
    }

    /**
     * Path file penyimpanan data akun lokal
     */
    protected function getUsersFilePath(): string
    {
        $dir = storage_path('app');
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        return $dir . '/mata_users.json';
    }

    /**
     * Simpan file JSON ke disk dengan Enkripsi AES-256 (Data Encryption at Rest)
     */
    protected function saveEncryptedJson(string $filePath, array $data): void
    {
        try {
            $dir = dirname($filePath);
            if (!is_dir($dir)) {
                @mkdir($dir, 0777, true);
            }
            $json = json_encode($data, JSON_PRETTY_PRINT);
            $encrypted = Crypt::encryptString($json);
            File::put($filePath, $encrypted);
        } catch (\Throwable $e) {
            Log::warning("Gagal menyimpan encrypted file {$filePath}: " . $e->getMessage());
        }
    }

    /**
     * Baca file JSON terenkripsi dari disk dengan toleransi format legacy
     */
    protected function loadEncryptedJson(string $filePath): array
    {
        if (!File::exists($filePath)) {
            return [];
        }

        try {
            $content = File::get($filePath);
            try {
                $decrypted = Crypt::decryptString($content);
                return json_decode($decrypted, true) ?: [];
            } catch (\Throwable $eDec) {
                // Fallback otomatis jika data sebelumnya masih format JSON plain -> enkripsikan sekarang
                $plain = json_decode($content, true);
                if (is_array($plain)) {
                    $this->saveEncryptedJson($filePath, $plain);
                    return $plain;
                }
            }
        } catch (\Throwable $e) {
            Log::warning("Gagal membaca file {$filePath}: " . $e->getMessage());
        }

        return [];
    }

    protected function getUsersOverridesFilePath(): string
    {
        $dir = storage_path('app');
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        return $dir . '/mata_users_overrides.json';
    }

    protected function loadUserOverrides(): array
    {
        $data = $this->loadEncryptedJson($this->getUsersOverridesFilePath());
        return [
            'deleted' => is_array($data['deleted'] ?? null) ? $data['deleted'] : [],
            'updated' => is_array($data['updated'] ?? null) ? $data['updated'] : [],
        ];
    }

    protected function saveUserOverrides(array $overrides): void
    {
        $this->saveEncryptedJson($this->getUsersOverridesFilePath(), [
            'deleted' => $overrides['deleted'] ?? [],
            'updated' => $overrides['updated'] ?? [],
        ]);
    }

    /**
     * Kirim aksi user/access management ke Google Apps Script WebApp
     * Mengembalikan array JSON jika GAS mendukung endpoint, atau null jika fallback HTML/network error
     */
    protected function callGoogleAppsScript(string $action, array $query = []): ?array
    {
        $webAppUrl = config('services.google_sheets.webapp_url');
        if (empty($webAppUrl)) {
            return null;
        }
        try {
            $res = Http::timeout(12)
                ->withOptions(['allow_redirects' => true])
                ->get($webAppUrl, array_merge(['action' => $action], $query));
            if ($res->successful()) {
                $json = $res->json();
                if (is_array($json) && array_key_exists('success', $json)) {
                    return $json;
                }
            }
        } catch (\Throwable $e) {
            Log::info("GAS action {$action} failed: " . $e->getMessage());
        }
        return null;
    }

    /**
     * Ambil akun-akun terdaftar dari Google Apps Script / Spreadsheet tanpa mengekspos kredensial
     */
    protected function fetchUsersFromGoogle(): array
    {
        $webAppUrl = config('services.google_sheets.webapp_url');
        $googleUsers = [];

        if (!empty($webAppUrl)) {
            try {
                $res = Http::timeout(10)
                    ->withOptions(['allow_redirects' => true])
                    ->get($webAppUrl, ['action' => 'getUsers']);

                if ($res->successful()) {
                    $json = $res->json();
                    $raw = $json['users'] ?? (is_array($json) && isset($json[0]['username']) ? $json : []);
                    foreach ($raw as $u) {
                        if (!empty($u['username'])) {
                            $role = strtolower($u['role'] ?? 'user') === 'superadmin' ? 'superadmin' : 'user';
                            $googleUsers[] = [
                                'username' => trim($u['username']),
                                'role' => $role,
                                'status' => strtolower($u['status'] ?? 'aktif') === 'pending' ? 'pending' : 'aktif',
                                'nama' => $u['nama'] ?? $u['username'],
                                'isHashed' => (bool) ($u['isHashed'] ?? true),
                                'canSendTelegram' => $role === 'superadmin' || filter_var($u['canSendTelegram'] ?? false, FILTER_VALIDATE_BOOLEAN),
                            ];
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::info('Fetch users from Google Apps Script: ' . $e->getMessage());
            }
        }

        return $googleUsers;
    }

    /**
     * Ambil daftar user dari penyimpanan lokal + sinkronisasi Google Sheet + hormati override/tombstone lokal
     */
    protected function loadUsers(bool $forceGoogleSync = false): array
    {
        $file = $this->getUsersFilePath();
        $cachedUsers = $this->loadEncryptedJson($file);
        $overrides = $this->loadUserOverrides();
        $deletedMap = $overrides['deleted'];
        $updatedMap = $overrides['updated'];

        if ($forceGoogleSync || empty($cachedUsers)) {
            $googleUsers = $this->fetchUsersFromGoogle();
            if (!empty($googleUsers)) {
                $userMap = [];
                foreach ($cachedUsers as $u) {
                    $key = strtolower(trim((string) ($u['username'] ?? '')));
                    if ($key !== '' && !isset($deletedMap[$key])) {
                        $userMap[$key] = $u;
                    }
                }
                foreach ($googleUsers as $gu) {
                    $key = strtolower($gu['username']);
                    if (isset($deletedMap[$key])) {
                        continue;
                    }
                    $existing = $userMap[$key] ?? [];
                    $userMap[$key] = array_merge($existing, [
                        'username' => $gu['username'],
                        'role' => $gu['role'],
                        'status' => $gu['status'],
                        'nama' => $gu['nama'],
                        'isHashed' => $gu['isHashed'],
                        'canSendTelegram' => $gu['role'] === 'superadmin' || !empty($gu['canSendTelegram']),
                        'password' => $existing['password'] ?? '',
                    ]);
                }
                foreach ($updatedMap as $uKey => $uOv) {
                    if (!isset($deletedMap[$uKey]) && is_array($uOv) && !empty($uOv['username'])) {
                        $existing = $userMap[$uKey] ?? [];
                        $userMap[$uKey] = array_merge($existing, $uOv);
                    }
                }
                $merged = array_values($userMap);
                $this->saveUsers($merged);
                return $merged;
            }
        }

        if (!empty($cachedUsers)) {
            $result = [];
            foreach ($cachedUsers as $u) {
                $key = strtolower(trim((string) ($u['username'] ?? '')));
                if ($key === '' || isset($deletedMap[$key])) {
                    continue;
                }
                if (isset($updatedMap[$key]) && is_array($updatedMap[$key])) {
                    $u = array_merge($u, $updatedMap[$key]);
                }
                $result[] = $u;
            }
            return $result;
        }

        // Akun bawaan sistem MATA (Hanya menyimpan Hash, TANPA plaintext)
        $defaultUsers = [
            [
                'username' => 'superadmin',
                'password' => $this->hashPassword('password123'),
                'role' => 'superadmin',
                'status' => 'aktif',
                'nama' => 'Superadmin',
                'canSendTelegram' => true,
            ],
            [
                'username' => 'badtiket',
                'password' => $this->hashPassword('badtiket@2026'),
                'role' => 'user',
                'status' => 'aktif',
                'nama' => 'Viewer',
                'canSendTelegram' => false,
            ],
        ];

        $this->saveUsers($defaultUsers);
        return $defaultUsers;
    }

    /**
     * Simpan daftar user ke file terenkripsi secara aman tanpa plaintext
     */
    protected function saveUsers(array $users): void
    {
        $cleanUsers = array_map(function ($u) {
            unset($u['plain']); // Pastikan atribut plaintext dihapus total
            return $u;
        }, $users);

        $file = $this->getUsersFilePath();
        $this->saveEncryptedJson($file, $cleanUsers);
    }

    /**
     * Validasi kredensial login dengan Anti-Brute-Force Rate Limiting dan Server-Side Session
     */
    protected function validateLogin(Request $request, string $username, string $password): array
    {
        $u = strtolower(trim($username));
        $p = trim($password);

        if ($u === '' || $p === '') {
            return ['success' => false, 'error' => 'Username dan Password wajib diisi.'];
        }

        // Toleransi typo umum: "superaadmin" -> "superadmin"
        if ($u === 'superaadmin') {
            $u = 'superadmin';
        }

        // 1. Anti-Brute-Force Rate Limiting (Maksimal 5 percobaan gagal per 5 menit per IP/Username)
        $throttleKey = 'mata_login:' . $request->ip() . ':' . $u;
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return [
                'success' => false,
                'rate_limited' => true,
                'error' => "Terlalu banyak percobaan login gagal. Mohon tunggu {$seconds} detik sebelum mencoba kembali.",
            ];
        }

        $overrides = $this->loadUserOverrides();
        if (isset($overrides['deleted'][$u])) {
            RateLimiter::hit($throttleKey, 300);
            return ['success' => false];
        }
        if (isset($overrides['updated'][$u]) && is_array($overrides['updated'][$u])) {
            $ov = $overrides['updated'][$u];
            if (($ov['status'] ?? 'aktif') === 'pending') {
                return ['success' => false, 'pending' => true];
            }
            $ovHash = $ov['password'] ?? '';
            if ($ovHash !== '' && hash_equals($ovHash, $this->hashPassword($p))) {
                RateLimiter::clear($throttleKey);
                $ovRole = strtolower($ov['role'] ?? 'user') === 'superadmin' ? 'superadmin' : 'user';
                $sessionData = [
                    'username' => $ov['username'],
                    'role' => $ovRole,
                    'nama' => $ov['nama'] ?? $ov['username'],
                    'canSendTelegram' => $ovRole === 'superadmin' || !empty($ov['canSendTelegram']),
                    'login_at' => now()->toIso8601String(),
                ];
                session(['mata_user' => $sessionData]);
                session()->save();
                return [
                    'success' => true,
                    'username' => $sessionData['username'],
                    'role' => $sessionData['role'],
                    'nama' => $sessionData['nama'],
                    'canSendTelegram' => $sessionData['canSendTelegram'],
                ];
            }
        }

        $webAppUrl = config('services.google_sheets.webapp_url');
        $found = null;

        // 2. Prioritas verifikasi langsung ke Google Apps Script Web App
        if (!empty($webAppUrl)) {
            try {
                $res = Http::timeout(10)
                    ->withOptions(['allow_redirects' => true])
                    ->get($webAppUrl, [
                        'action' => 'validateLogin',
                        'username' => $u,
                        'password' => $p,
                    ]);

                if ($res->successful()) {
                    $remoteJson = $res->json();
                    if ($remoteJson && ($remoteJson['success'] ?? false)) {
                        RateLimiter::clear($throttleKey);

                        $remoteRole = strtolower($remoteJson['role'] ?? 'user') === 'superadmin' ? 'superadmin' : 'user';
                        $remoteCanTg = $remoteRole === 'superadmin';
                        if (!$remoteCanTg) {
                            if (array_key_exists('canSendTelegram', $remoteJson)) {
                                $remoteCanTg = filter_var($remoteJson['canSendTelegram'], FILTER_VALIDATE_BOOLEAN);
                            }
                            if (isset($overrides['updated'][$u]) && is_array($overrides['updated'][$u]) && array_key_exists('canSendTelegram', $overrides['updated'][$u])) {
                                $remoteCanTg = !empty($overrides['updated'][$u]['canSendTelegram']);
                            }
                        }

                        $sessionData = [
                            'username' => $remoteJson['username'] ?? $u,
                            'role' => $remoteRole,
                            'nama' => $remoteJson['nama'] ?? ($remoteJson['username'] ?? $u),
                            'canSendTelegram' => $remoteCanTg,
                            'login_at' => now()->toIso8601String(),
                        ];
                        session(['mata_user' => $sessionData]);
                        session()->save();

                        return [
                            'success' => true,
                            'username' => $sessionData['username'],
                            'role' => $sessionData['role'],
                            'nama' => $sessionData['nama'],
                            'canSendTelegram' => $sessionData['canSendTelegram'],
                        ];
                    } elseif ($remoteJson && ($remoteJson['pending'] ?? false)) {
                        return ['success' => false, 'pending' => true];
                    }
                }
            } catch (\Throwable $e) {
                Log::info('Remote validateLogin failed, testing local store: ' . $e->getMessage());
            }
        }

        // 3. Fallback: Verifikasi terhadap Local Store
        $users = $this->loadUsers();
        foreach ($users as $usr) {
            if (strtolower(trim($usr['username'])) === $u) {
                $found = $usr;
                break;
            }
        }

        if (!$found) {
            RateLimiter::hit($throttleKey, 300);
            return ['success' => false];
        }

        if (($found['status'] ?? 'aktif') === 'pending') {
            return ['success' => false, 'pending' => true];
        }

        $hashedInput = $this->hashPassword($p);
        $storedHash = $found['password'] ?? '';

        $isValid = ($storedHash !== '' && hash_equals($storedHash, $hashedInput));

        if (!$isValid) {
            RateLimiter::hit($throttleKey, 300);
            return ['success' => false];
        }

        RateLimiter::clear($throttleKey);

        $foundRole = strtolower($found['role'] ?? 'user') === 'superadmin' ? 'superadmin' : 'user';
        $sessionData = [
            'username' => $found['username'],
            'role' => $foundRole,
            'nama' => $found['nama'] ?? $found['username'],
            'canSendTelegram' => $foundRole === 'superadmin' || !empty($found['canSendTelegram']),
            'login_at' => now()->toIso8601String(),
        ];
        session(['mata_user' => $sessionData]);
        session()->save();

        return [
            'success' => true,
            'username' => $sessionData['username'],
            'role' => $sessionData['role'],
            'nama' => $sessionData['nama'],
            'canSendTelegram' => $sessionData['canSendTelegram'],
        ];
    }

    /**
     * Ambil semua user aktif untuk panel Superadmin (Hanya mengembalikan data aman tanpa password)
     */
    protected function getUsers(): array
    {
        $users = $this->loadUsers(forceGoogleSync: true);
        $activeUsers = array_values(array_filter($users, fn ($u) => ($u['status'] ?? 'aktif') !== 'pending'));
        $safeUsers = array_map(function ($u) {
            $role = $u['role'] ?? 'user';
            return [
                'username' => $u['username'],
                'role' => $role,
                'status' => $u['status'] ?? 'aktif',
                'nama' => $u['nama'] ?? $u['username'],
                'isHashed' => (bool) ($u['isHashed'] ?? true),
                'canSendTelegram' => $role === 'superadmin' || !empty($u['canSendTelegram']),
            ];
        }, $activeUsers);

        return ['success' => true, 'users' => $safeUsers];
    }

    /**
     * Tambah akun baru oleh Superadmin
     */
    protected function addUser(string $username, string $password, string $role, string $nama, bool $canSendTelegram = false): array
    {
        $uName = trim($username);
        $uPass = trim($password);
        $uRole = strtolower(trim($role)) === 'superadmin' ? 'superadmin' : 'user';
        $uNama = trim($nama) ?: $uName;
        $finalCanTg = ($uRole === 'superadmin') || $canSendTelegram;

        if ($uName === '' || $uPass === '') {
            return ['success' => false, 'error' => 'Username dan password wajib diisi.'];
        }

        $users = $this->loadUsers(forceGoogleSync: true);
        foreach ($users as $u) {
            if (strtolower($u['username']) === strtolower($uName)) {
                return ['success' => false, 'error' => 'Username sudah digunakan.'];
            }
        }

        $requester = session('mata_user')['username'] ?? 'superadmin';
        $gasRes = $this->callGoogleAppsScript('addUser', [
            'requester' => $requester,
            'username' => $uName,
            'password' => $uPass,
            'role' => $uRole,
            'nama' => $uNama,
            'canSendTelegram' => $finalCanTg ? 'true' : 'false',
        ]);
        if ($gasRes !== null && !($gasRes['success'] ?? false)) {
            return ['success' => false, 'error' => $gasRes['error'] ?? 'Gagal menambah akun di Google Sheet.'];
        }

        $newUser = [
            'username' => $uName,
            'password' => $this->hashPassword($uPass),
            'role' => $uRole,
            'status' => 'aktif',
            'nama' => $uNama,
            'isHashed' => true,
            'canSendTelegram' => $finalCanTg,
        ];
        $users[] = $newUser;
        $this->saveUsers($users);

        $overrides = $this->loadUserOverrides();
        $key = strtolower($uName);
        unset($overrides['deleted'][$key]);
        if ($gasRes !== null && ($gasRes['success'] ?? false) && !empty($gasRes['canSendTelegramSynced'])) {
            unset($overrides['updated'][$key]);
        } else {
            $overrides['updated'][$key] = $newUser;
        }
        $this->saveUserOverrides($overrides);

        return ['success' => true, 'canSendTelegram' => $finalCanTg, 'synced_to_sheet' => ($gasRes !== null && !empty($gasRes['canSendTelegramSynced']))];
    }

    /**
     * Update akun oleh Superadmin
     */
    protected function updateUser(string $username, string $password, string $role, string $nama, ?bool $canSendTelegram = null): array
    {
        $uName = trim($username);
        $uPass = trim($password);
        $uRole = strtolower(trim($role)) === 'superadmin' ? 'superadmin' : 'user';
        $uNama = trim($nama);

        $users = $this->loadUsers(forceGoogleSync: true);
        $targetKey = strtolower($uName);

        // Cegah menurunkan role superadmin terakhir
        $targetUser = null;
        foreach ($users as $u) {
            if (strtolower($u['username']) === $targetKey) {
                $targetUser = $u;
                break;
            }
        }
        if (!$targetUser) {
            return ['success' => false, 'error' => 'User tidak ditemukan.'];
        }
        if (($targetUser['role'] ?? 'user') === 'superadmin' && $uRole !== 'superadmin') {
            $superCount = count(array_filter($users, fn ($u) => ($u['role'] ?? 'user') === 'superadmin' && ($u['status'] ?? 'aktif') !== 'pending'));
            if ($superCount <= 1) {
                return ['success' => false, 'error' => 'Tidak bisa mengubah role Superadmin terakhir yang tersisa.'];
            }
        }

        $finalCanTg = ($uRole === 'superadmin')
            ? true
            : ($canSendTelegram !== null ? $canSendTelegram : !empty($targetUser['canSendTelegram']));

        $requester = session('mata_user')['username'] ?? 'superadmin';
        $gasQuery = [
            'requester' => $requester,
            'username' => $targetUser['username'],
            'password' => $uPass,
            'role' => $uRole,
            'nama' => $uNama,
        ];
        if ($uRole === 'superadmin' || $canSendTelegram !== null) {
            $gasQuery['canSendTelegram'] = $finalCanTg ? 'true' : 'false';
        }
        $gasRes = $this->callGoogleAppsScript('updateUser', $gasQuery);
        if ($gasRes !== null && !($gasRes['success'] ?? false)) {
            return ['success' => false, 'error' => $gasRes['error'] ?? 'Gagal memperbarui akun di Google Sheet.'];
        }

        $updatedRecord = null;
        foreach ($users as &$u) {
            if (strtolower($u['username']) === $targetKey) {
                if ($uPass !== '') {
                    $u['password'] = $this->hashPassword($uPass);
                    $u['isHashed'] = true;
                }
                $u['role'] = $uRole;
                if ($uNama !== '') {
                    $u['nama'] = $uNama;
                }
                $u['canSendTelegram'] = $finalCanTg;
                $updatedRecord = $u;
                break;
            }
        }
        unset($u);

        $this->saveUsers($users);

        $overrides = $this->loadUserOverrides();
        if ($gasRes !== null && ($gasRes['success'] ?? false) && !empty($gasRes['canSendTelegramSynced'])) {
            unset($overrides['updated'][$targetKey]);
        } elseif ($updatedRecord) {
            $overrides['updated'][$targetKey] = $updatedRecord;
        }
        $this->saveUserOverrides($overrides);

        return ['success' => true, 'canSendTelegram' => $finalCanTg, 'synced_to_sheet' => ($gasRes !== null && !empty($gasRes['canSendTelegramSynced']))];
    }

    /**
     * Atur izin kirim laporan Telegram untuk satu akun oleh Superadmin
     */
    protected function setUserTelegramAccess(string $username, bool $allowed): array
    {
        $targetKey = strtolower(trim($username));
        if ($targetKey === '') {
            return ['success' => false, 'error' => 'Username tidak valid.'];
        }

        $users = $this->loadUsers(forceGoogleSync: true);
        $targetUser = null;
        foreach ($users as $u) {
            if (strtolower($u['username']) === $targetKey) {
                $targetUser = $u;
                break;
            }
        }
        if (!$targetUser) {
            return ['success' => false, 'error' => 'Akun tidak ditemukan.'];
        }

        $finalAllowed = (($targetUser['role'] ?? 'user') === 'superadmin') || $allowed;
        $requester = session('mata_user')['username'] ?? 'superadmin';
        $gasRes = $this->callGoogleAppsScript('setUserTelegramAccess', [
            'requester' => $requester,
            'username' => $targetUser['username'],
            'canSendTelegram' => $finalAllowed ? 'true' : 'false',
        ]);
        if ($gasRes !== null && !($gasRes['success'] ?? false)) {
            return ['success' => false, 'error' => $gasRes['error'] ?? 'Gagal memperbarui akses Telegram di Google Sheet.'];
        }

        $updatedRecord = null;
        foreach ($users as &$u) {
            if (strtolower($u['username']) === $targetKey) {
                $u['canSendTelegram'] = $finalAllowed;
                $updatedRecord = $u;
                break;
            }
        }
        unset($u);
        $this->saveUsers($users);

        $overrides = $this->loadUserOverrides();
        if ($gasRes !== null && ($gasRes['success'] ?? false) && !empty($gasRes['canSendTelegramSynced'])) {
            unset($overrides['updated'][$targetKey]);
        } elseif ($updatedRecord) {
            $overrides['updated'][$targetKey] = $updatedRecord;
        }
        $this->saveUserOverrides($overrides);

        return [
            'success' => true,
            'username' => $targetUser['username'],
            'canSendTelegram' => $finalAllowed,
            'synced_to_sheet' => ($gasRes !== null && !empty($gasRes['canSendTelegramSynced'])),
        ];
    }

    /**
     * Hapus akun
     */
    protected function deleteUser(string $username): array
    {
        $target = trim($username);
        $targetKey = strtolower($target);
        if ($targetKey === '' || $targetKey === 'superadmin') {
            return ['success' => false, 'error' => 'Akun superadmin utama tidak dapat dihapus.'];
        }

        $sessionUser = session('mata_user')['username'] ?? 'superadmin';
        if ($targetKey === strtolower(trim((string) $sessionUser))) {
            return ['success' => false, 'error' => 'Tidak bisa menghapus akun yang sedang Anda gunakan sendiri.'];
        }

        $users = $this->loadUsers(forceGoogleSync: true);
        $targetUser = null;
        foreach ($users as $u) {
            if (strtolower($u['username']) === $targetKey) {
                $targetUser = $u;
                break;
            }
        }
        if (!$targetUser) {
            return ['success' => false, 'error' => 'Akun tidak ditemukan.'];
        }
        if (($targetUser['role'] ?? 'user') === 'superadmin') {
            $superCount = count(array_filter($users, fn ($u) => ($u['role'] ?? 'user') === 'superadmin' && ($u['status'] ?? 'aktif') !== 'pending'));
            if ($superCount <= 1) {
                return ['success' => false, 'error' => 'Tidak bisa menghapus Superadmin terakhir yang tersisa.'];
            }
        }

        $gasRes = $this->callGoogleAppsScript('deleteUser', [
            'requester' => $sessionUser,
            'username' => $targetUser['username'],
        ]);
        if ($gasRes !== null && !($gasRes['success'] ?? false)) {
            return ['success' => false, 'error' => $gasRes['error'] ?? 'Gagal menghapus akun di Google Sheet.'];
        }

        $filtered = array_filter($users, fn ($u) => strtolower($u['username']) !== $targetKey);
        $this->saveUsers(array_values($filtered));

        $overrides = $this->loadUserOverrides();
        unset($overrides['updated'][$targetKey]);
        if ($gasRes !== null && ($gasRes['success'] ?? false)) {
            unset($overrides['deleted'][$targetKey]);
        } else {
            $overrides['deleted'][$targetKey] = time();
        }
        $this->saveUserOverrides($overrides);

        return ['success' => true, 'synced_to_sheet' => ($gasRes !== null)];
    }

    /**
     * Request Akses baru dari halaman Login (Tersimpan sebagai pending)
     */
    protected function requestAccess(string $csdm, string $nama, string $password): array
    {
        $uName = trim($csdm);
        $uNama = trim($nama) ?: $uName;
        $uPass = trim($password);

        if ($uName === '' || $uPass === '') {
            return ['success' => false, 'error' => 'CSDM dan Password wajib diisi.'];
        }

        $users = $this->loadUsers(forceGoogleSync: true);
        foreach ($users as $u) {
            if (strtolower($u['username']) === strtolower($uName)) {
                return ['success' => false, 'error' => 'CSDM/Username sudah terdaftar atau menunggu persetujuan.'];
            }
        }

        $gasRes = $this->callGoogleAppsScript('requestAccess', [
            'csdm' => $uName,
            'nama' => $uNama,
            'password' => $uPass,
        ]);
        if ($gasRes !== null && !($gasRes['success'] ?? false)) {
            return ['success' => false, 'error' => $gasRes['error'] ?? 'Gagal mengirim permohonan akses.'];
        }

        $pendingUser = [
            'username' => $uName,
            'password' => $this->hashPassword($uPass),
            'role' => 'user',
            'status' => 'pending',
            'nama' => $uNama,
            'isHashed' => true,
        ];
        $users[] = $pendingUser;
        $this->saveUsers($users);

        $overrides = $this->loadUserOverrides();
        $key = strtolower($uName);
        unset($overrides['deleted'][$key]);
        if ($gasRes !== null && ($gasRes['success'] ?? false)) {
            unset($overrides['updated'][$key]);
        } else {
            $overrides['updated'][$key] = $pendingUser;
        }
        $this->saveUserOverrides($overrides);

        return ['success' => true, 'synced_to_sheet' => ($gasRes !== null)];
    }

    /**
     * Ambil permohonan akses yang masih pending (sinkron dari Google Sheet)
     */
    protected function getPendingRequests(): array
    {
        $users = $this->loadUsers(forceGoogleSync: true);
        $pending = array_filter($users, fn ($u) => ($u['status'] ?? '') === 'pending');

        $requests = array_map(function ($u) {
            return [
                'id' => $u['username'],
                'csdm' => $u['username'],
                'username' => $u['username'],
                'nama' => $u['nama'] ?? $u['username'],
                'role' => $u['role'] ?? 'user',
                'status' => 'pending',
            ];
        }, array_values($pending));

        return ['success' => true, 'requests' => $requests];
    }

    /**
     * Setujui permohonan akses (Approve)
     */
    protected function approveRequest(string $id): array
    {
        $targetKey = strtolower(trim($id));
        if ($targetKey === '') {
            return ['success' => false, 'error' => 'Username permintaan tidak valid.'];
        }

        $users = $this->loadUsers(forceGoogleSync: true);
        $targetUser = null;
        foreach ($users as $u) {
            if (strtolower($u['username']) === $targetKey) {
                $targetUser = $u;
                break;
            }
        }
        if (!$targetUser) {
            return ['success' => false, 'error' => 'Permintaan tidak ditemukan.'];
        }

        $requester = session('mata_user')['username'] ?? 'superadmin';
        $gasRes = $this->callGoogleAppsScript('approveUser', [
            'requester' => $requester,
            'username' => $targetUser['username'],
        ]);
        if ($gasRes !== null && !($gasRes['success'] ?? false)) {
            return ['success' => false, 'error' => $gasRes['error'] ?? 'Gagal menyetujui permintaan di Google Sheet.'];
        }

        $updatedRecord = null;
        foreach ($users as &$u) {
            if (strtolower($u['username']) === $targetKey) {
                $u['status'] = 'aktif';
                $updatedRecord = $u;
                break;
            }
        }
        unset($u);
        $this->saveUsers($users);

        $overrides = $this->loadUserOverrides();
        if ($gasRes !== null && ($gasRes['success'] ?? false)) {
            unset($overrides['updated'][$targetKey]);
        } elseif ($updatedRecord) {
            $overrides['updated'][$targetKey] = $updatedRecord;
        }
        $this->saveUserOverrides($overrides);

        return ['success' => true, 'synced_to_sheet' => ($gasRes !== null)];
    }

    /**
     * Setujui semua permohonan akses yang pending sekaligus
     */
    protected function approveAllPendingUsers(): array
    {
        $users = $this->loadUsers(forceGoogleSync: true);
        $pendingCount = count(array_filter($users, fn ($u) => ($u['status'] ?? '') === 'pending'));
        if ($pendingCount === 0) {
            return ['success' => false, 'error' => 'Tidak ada permintaan yang menunggu persetujuan.'];
        }

        $requester = session('mata_user')['username'] ?? 'superadmin';
        $gasRes = $this->callGoogleAppsScript('approveAllPendingUsers', [
            'requester' => $requester,
        ]);
        if ($gasRes !== null && !($gasRes['success'] ?? false)) {
            return ['success' => false, 'error' => $gasRes['error'] ?? 'Gagal menyetujui semua permintaan.'];
        }

        $overrides = $this->loadUserOverrides();
        foreach ($users as &$u) {
            if (($u['status'] ?? '') === 'pending') {
                $u['status'] = 'aktif';
                $key = strtolower($u['username']);
                if ($gasRes !== null && ($gasRes['success'] ?? false)) {
                    unset($overrides['updated'][$key]);
                } else {
                    $overrides['updated'][$key] = $u;
                }
            }
        }
        unset($u);
        $this->saveUsers($users);
        $this->saveUserOverrides($overrides);

        return ['success' => true, 'count' => $pendingCount, 'synced_to_sheet' => ($gasRes !== null)];
    }

    /**
     * Tolak permohonan akses (Decline)
     */
    protected function rejectRequest(string $id): array
    {
        $targetKey = strtolower(trim($id));
        if ($targetKey === '') {
            return ['success' => false, 'error' => 'Username permintaan tidak valid.'];
        }

        $users = $this->loadUsers(forceGoogleSync: true);
        $targetUser = null;
        foreach ($users as $u) {
            if (strtolower($u['username']) === $targetKey) {
                $targetUser = $u;
                break;
            }
        }
        if (!$targetUser) {
            return ['success' => false, 'error' => 'Permintaan tidak ditemukan.'];
        }

        $requester = session('mata_user')['username'] ?? 'superadmin';
        $gasRes = $this->callGoogleAppsScript('rejectUser', [
            'requester' => $requester,
            'username' => $targetUser['username'],
        ]);
        if ($gasRes !== null && !($gasRes['success'] ?? false)) {
            return ['success' => false, 'error' => $gasRes['error'] ?? 'Gagal menolak permintaan di Google Sheet.'];
        }

        $filtered = array_filter($users, fn ($u) => strtolower($u['username']) !== $targetKey);
        $this->saveUsers(array_values($filtered));

        $overrides = $this->loadUserOverrides();
        unset($overrides['updated'][$targetKey]);
        if ($gasRes !== null && ($gasRes['success'] ?? false)) {
            unset($overrides['deleted'][$targetKey]);
        } else {
            $overrides['deleted'][$targetKey] = time();
        }
        $this->saveUserOverrides($overrides);

        return ['success' => true, 'synced_to_sheet' => ($gasRes !== null)];
    }

    /**
     * Log aktivitas pengguna (Terenkripsi AES-256)
     */
    protected function logActivity(string $username, string $role, string $activity): array
    {
        $uName = trim($username);
        // Akun superadmin sengaja tidak dicatat ke log aktivitas
        if (strtolower($uName) === 'superadmin') {
            return ['success' => true, 'ignored' => true];
        }

        // 1. Simpan ke storage terenkripsi lokal
        $file = storage_path('app/mata_activity.json');
        $logs = $this->loadEncryptedJson($file);

        $logs[] = [
            'timestamp' => now()->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') . ' WIB',
            'username' => $uName,
            'role' => $role,
            'activity' => $activity,
        ];

        if (count($logs) > 300) {
            $logs = array_slice($logs, -300);
        }

        $this->saveEncryptedJson($file, $logs);

        // 2. Forward ke Google Apps Script (agar tercatat permanen di sheet ActivityLog Google Spreadsheet)
        $webAppUrl = config('services.google_sheets.webapp_url');
        if (!empty($webAppUrl)) {
            try {
                Http::timeout(5)->withOptions(['allow_redirects' => true])->get($webAppUrl, [
                    'action' => 'logActivity',
                    'username' => $uName,
                    'role' => $role,
                    'activity' => $activity,
                ]);
            } catch (\Throwable $e) {
                Log::warning('Gagal forward logActivity ke GAS: ' . $e->getMessage());
            }
        }

        return ['success' => true];
    }

    /**
     * Ambil riwayat log aktivitas (Mendekripsi data aman)
     */
    protected function getActivityLogs(): array
    {
        // 1. Coba ambil riwayat dari Google Apps Script (sheet ActivityLog di Google Spreadsheet)
        $webAppUrl = config('services.google_sheets.webapp_url');
        if (!empty($webAppUrl)) {
            try {
                $res = Http::timeout(10)->withOptions(['allow_redirects' => true])->get($webAppUrl, [
                    'action' => 'getActivityLogs',
                    'requester' => 'superadmin',
                ]);
                if ($res->successful()) {
                    $json = $res->json();
                    if (!empty($json) && isset($json['success']) && $json['success'] && isset($json['logs']) && is_array($json['logs'])) {
                        $cleanLogs = array_filter($json['logs'], function ($l) {
                            return strtolower(trim($l['username'] ?? '')) !== 'superadmin';
                        });
                        return ['success' => true, 'logs' => array_values($cleanLogs)];
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Gagal fetch activity logs dari GAS: ' . $e->getMessage());
            }
        }

        // 2. Fallback: baca dari storage lokal
        $file = storage_path('app/mata_activity.json');
        $logs = $this->loadEncryptedJson($file);
        $cleanLogs = array_filter($logs, function ($l) {
            return strtolower(trim($l['username'] ?? '')) !== 'superadmin';
        });

        return ['success' => true, 'logs' => array_values(array_reverse($cleanLogs))];
    }

    /**
     * Ambil pengaturan visibilitas kolom (Mendekripsi data aman)
     */
    protected function getColumnVisibilitySettings(): array
    {
        $file = storage_path('app/mata_settings.json');
        $settings = ['hideDetilForUser' => false, 'hideNotesForUser' => false];
        $saved = $this->loadEncryptedJson($file);
        if (is_array($saved)) {
            $settings = array_merge($settings, $saved);
        }

        return array_merge(['success' => true], $settings);
    }

    /**
     * Simpan pengaturan visibilitas kolom (Terenkripsi AES-256)
     */
    protected function setColumnVisibilitySettings(bool $hideDetil, bool $hideNotes): array
    {
        $file = storage_path('app/mata_settings.json');
        $settings = [
            'hideDetilForUser' => $hideDetil,
            'hideNotesForUser' => $hideNotes,
        ];
        $this->saveEncryptedJson($file, $settings);

        return ['success' => true];
    }

    /**
     * Kirim pesan ke Telegram Bot dengan dukungan Inline Keyboard (reply_markup)
     */
    protected function sendTelegramRaw(string $text, ?array $replyMarkup = null, ?string $targetChatId = null): array
    {
        $botToken = config('services.telegram.bot_token', env('TELEGRAM_BOT_TOKEN'));
        $chatId = $targetChatId ?: config('services.telegram.chat_id', env('TELEGRAM_CHAT_ID'));

        if (empty($botToken) || empty($chatId)) {
            return ['success' => false, 'error' => 'Bot Token atau Chat ID Telegram belum dikonfigurasi.'];
        }

        $payload = [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true,
        ];
        if ($replyMarkup !== null) {
            $payload['reply_markup'] = $replyMarkup;
        }

        try {
            $url = "https://api.telegram.org/bot{$botToken}/sendMessage";
            $res = Http::timeout(15)->post($url, $payload);

            $data = $res->json();
            if ($res->successful() && ($data['ok'] ?? false)) {
                return ['success' => true, 'result' => $data, 'message_id' => $data['result']['message_id'] ?? null];
            }

            return ['success' => false, 'error' => $data['description'] ?? $res->body()];
        } catch (\Throwable $e) {
            Log::error('Telegram send error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Edit pesan Telegram existing in-place (ketika tombol filter Unit atau Refresh ditekan)
     */
    protected function editTelegramMessage(string $chatId, int $messageId, string $text, ?array $replyMarkup = null): array
    {
        $botToken = config('services.telegram.bot_token', env('TELEGRAM_BOT_TOKEN'));
        if (empty($botToken) || empty($chatId) || $messageId <= 0) {
            return ['success' => false, 'error' => 'Parameter edit pesan Telegram tidak lengkap.'];
        }

        $payload = [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'text' => $text,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true,
        ];
        if ($replyMarkup !== null) {
            $payload['reply_markup'] = $replyMarkup;
        }

        try {
            $url = "https://api.telegram.org/bot{$botToken}/editMessageText";
            $res = Http::timeout(15)->post($url, $payload);
            $data = $res->json();
            if ($res->successful() && ($data['ok'] ?? false)) {
                return ['success' => true];
            }
            $desc = (string) ($data['description'] ?? 'Telegram editMessageText error');
            if (stripos($desc, 'message is not modified') !== false) {
                return ['success' => true, 'unchanged' => true];
            }
            return ['success' => false, 'error' => $desc];
        } catch (\Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Hentikan indikator loading tombol inline di Telegram
     */
    protected function answerTelegramCallback(string $callbackId, string $text = '', bool $showAlert = false): void
    {
        $botToken = config('services.telegram.bot_token', env('TELEGRAM_BOT_TOKEN'));
        if (empty($botToken) || empty($callbackId)) {
            return;
        }
        try {
            $payload = ['callback_query_id' => $callbackId];
            if ($text !== '') {
                $payload['text'] = mb_substr($text, 0, 180, 'UTF-8');
                $payload['show_alert'] = $showAlert;
            }
            Http::timeout(8)->post("https://api.telegram.org/bot{$botToken}/answerCallbackQuery", $payload);
        } catch (\Throwable $e) {
            Log::warning('answerTelegramCallback failed: ' . $e->getMessage());
        }
    }

    /**
     * Test koneksi Telegram
     */
    protected function testTelegram(): array
    {
        $msg = "🚀 <b>Uji Coba Koneksi Telegram Sukses!</b>\n\nSistem Dashboard MATA berhasil terhubung dengan akun Telegram Anda melalui @agentmata_bot.";
        return $this->sendTelegramRaw($msg);
    }

    /**
     * File path cache /tmp untuk 5 variasi unit Telegram (sangat ringan ~5 KB, bypass CACHE_STORE=array Vercel)
     */
    protected function telegramViewsCachePath(): string
    {
        return sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'mata_tg_views_v6.json';
    }

    /**
     * Ambil seluruh 10 variasi unit dari /tmp cache jika masih segar (atau snapshot terakhir saat $allowExpired=true)
     */
    protected function readCachedTelegramViews(bool $allowExpired = false): ?array
    {
        $path = $this->telegramViewsCachePath();
        if (!is_file($path)) {
            return null;
        }
        $raw = @file_get_contents($path);
        if ($raw === false) {
            return null;
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || empty($decoded['views']) || !is_array($decoded['views'])) {
            return null;
        }
        if (!$allowExpired && ($decoded['expires_at'] ?? 0) <= time()) {
            return null;
        }
        return $decoded['views'];
    }

    /**
     * Simpan bundle 5 variasi unit Telegram ke /tmp cache (default 15 menit)
     */
    protected function writeCachedTelegramViews(array $views, int $ttl = 900): void
    {
        @file_put_contents(
            $this->telegramViewsCachePath(),
            json_encode(['expires_at' => time() + $ttl, 'views' => $views], JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );
    }

    /**
     * Bangun sekaligus 10 variasi Telegram (5 Fixed + 5 Mobile) dari dataset dalam sekali pass
     */
    protected function computeAllTelegramUnitViews(array $data): array
    {
        $fixed = $data['fixed']['rawRecords'] ?? [];
        $mobile = $data['mobile']['rawRecords'] ?? [];

        $canonicalUnits = ['CC SEMARANG', 'CC BANDUNG', 'ECARE SEMARANG', 'ECARE BANDUNG'];
        $canonicalFixedCats = [
            ['key' => 'KIP TIDAK SESUAI', 'label' => 'KIP tidak sesuai'],
            ['key' => 'MANDATORY TICKET', 'label' => 'Mandatory ticket'],
            ['key' => 'CASE TIDAK PERLU DIESKALASI', 'label' => 'Case tidak perlu dieskalasi'],
            ['key' => 'SALAH TUJUAN', 'label' => 'Salah tujuan'],
            ['key' => 'DOUBLE TICKET', 'label' => 'Double ticket'],
            ['key' => 'PENGGUNAAN NOMER DUMMY', 'label' => 'Penggunaan nomer dummy'],
        ];

        $now = now()->timezone('Asia/Jakarta');
        $todayDay = (int) $now->format('j');
        $todayMonthNum = (int) $now->format('n');
        $todayYearInt = (int) $now->format('Y');
        $todayYear = $now->format('Y');

        $monthNames = [1 => 'JANUARI', 2 => 'FEBRUARI', 3 => 'MARET', 4 => 'APRIL', 5 => 'MEI', 6 => 'JUNI', 7 => 'JULI', 8 => 'AGUSTUS', 9 => 'SEPTEMBER', 10 => 'OKTOBER', 11 => 'NOVEMBER', 12 => 'DESEMBER'];
        $shortMonths = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
        $todayShortName = $shortMonths[$todayMonthNum] ?? 'Des';

        $normMonth = function ($raw) {
            $s = preg_replace('/[^A-Z0-9]/', '', strtoupper(trim((string) $raw)));
            if ($s === '') return '';
            if (str_starts_with($s, 'JAN') || $s === '1' || $s === '01') return 'JANUARI';
            if (str_starts_with($s, 'FEB') || str_starts_with($s, 'PEB') || $s === '2' || $s === '02') return 'FEBRUARI';
            if (str_starts_with($s, 'MAR') || $s === '3' || $s === '03') return 'MARET';
            if (str_starts_with($s, 'APR') || $s === '4' || $s === '04') return 'APRIL';
            if ($s === 'MEI' || $s === 'MAY' || $s === '5' || $s === '05') return 'MEI';
            if (str_starts_with($s, 'JUN') || $s === '6' || $s === '06') return 'JUNI';
            if (str_starts_with($s, 'JUL') || $s === '7' || $s === '07') return 'JULI';
            if (str_starts_with($s, 'AGU') || str_starts_with($s, 'AUG') || $s === '8' || $s === '08') return 'AGUSTUS';
            if (str_starts_with($s, 'SEP') || $s === '9' || $s === '09') return 'SEPTEMBER';
            if (str_starts_with($s, 'OKT') || str_starts_with($s, 'OCT') || $s === '10') return 'OKTOBER';
            if (str_starts_with($s, 'NOV') || $s === '11') return 'NOVEMBER';
            if (str_starts_with($s, 'DES') || str_starts_with($s, 'DEC') || $s === '12') return 'DESEMBER';
            return strtoupper(trim((string) $raw));
        };
        $normYear = function ($raw) use ($todayYearInt): int {
            $s = trim((string) $raw);
            if ($s === '') return $todayYearInt;
            $y = (int) preg_replace('/[^0-9]/', '', $s);
            return $y >= 2000 ? $y : 0;
        };

        $formatMonthShort = function (string $m) use ($monthNames, $shortMonths): string {
            $idx = array_search(strtoupper(trim($m)), $monthNames, true);
            return $idx !== false ? $shortMonths[$idx] : mb_substr($m, 0, 3, 'UTF-8');
        };
        $padRight = function (string $str, int $len): string {
            $w = mb_strlen($str, 'UTF-8');
            if ($w >= $len) {
                return mb_substr($str, 0, $len, 'UTF-8');
            }
            return $str . str_repeat(' ', $len - $w);
        };
        $padLeft = function ($val, int $len): string {
            $s = (string) $val;
            $w = mb_strlen($s, 'UTF-8');
            return $w >= $len ? $s : str_repeat(' ', $len - $w) . $s;
        };
        $escTg = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $views = [];
        $unitTargets = array_merge(['ALL'], $canonicalUnits);
        $productPools = ['FIXED' => $fixed, 'MOBILE' => $mobile];

        foreach ($productPools as $activeProduct => $targetMtdPool) {
            // Kumpulkan periode (tahun, bulan) valid yang memiliki tanggal numerik 1..31
            // agar baris lama tanpa tanggal (mis. 2026-JANUARI..APRIL) tidak mengacaukan periode aktif
            $periodMap = [];
            foreach ($targetMtdPool as $r) {
                $d = (int) ($r[0] ?? 0);
                if ($d < 1 || $d > 31) continue;
                $m = $normMonth($r[1] ?? '');
                $mNum = array_search($m, $monthNames, true);
                if ($mNum === false) continue;
                $y = $normYear($r[2] ?? '');
                if ($y < 2000) continue;
                $pKey = sprintf('%04d-%02d', $y, $mNum);
                if (!isset($periodMap[$pKey])) {
                    $periodMap[$pKey] = ['year' => $y, 'monthNum' => $mNum, 'monthName' => $m, 'sortKey' => $y * 12 + ($mNum - 1)];
                }
            }
            $periods = array_values($periodMap);
            usort($periods, fn($a, $b) => $a['sortKey'] <=> $b['sortKey']);

            $todayPKey = sprintf('%04d-%02d', $todayYearInt, $todayMonthNum);
            if (isset($periodMap[$todayPKey])) {
                $currYear = $todayYearInt;
                $currMonthNum = $todayMonthNum;
                $currMonth = $monthNames[$todayMonthNum];
            } elseif (!empty($periods)) {
                $latest = $periods[count($periods) - 1];
                $currYear = $latest['year'];
                $currMonthNum = $latest['monthNum'];
                $currMonth = $latest['monthName'];
            } else {
                $currYear = $todayYearInt;
                $currMonthNum = $todayMonthNum;
                $currMonth = $monthNames[$todayMonthNum];
            }
            $prevYear = $currMonthNum > 1 ? $currYear : ($currYear - 1);
            $prevMonthNum = $currMonthNum > 1 ? ($currMonthNum - 1) : 12;
            $prevMonth = $monthNames[$prevMonthNum];

            $maxDay = 0;
            foreach ($targetMtdPool as $r) {
                $d = (int) ($r[0] ?? 0);
                if ($d < 1 || $d > 31) continue;
                if ($normMonth($r[1] ?? '') === $currMonth && $normYear($r[2] ?? '') === $currYear) {
                    if ($d > $maxDay) $maxDay = $d;
                }
            }
            if ($maxDay === 0) $maxDay = $todayDay;

            $cShort = $formatMonthShort($currMonth);
            $pShort = $formatMonthShort($prevMonth);
            $dataYearSuffix = $currYear !== $todayYearInt ? " {$currYear}" : '';
            $normCatKey = function (?string $raw) use ($activeProduct): string {
                $u = strtoupper(trim((string) preg_replace('/\s+/', ' ', (string) ($raw ?? ''))));
                if ($u === '') return 'LAINNYA';
                if ($activeProduct === 'FIXED' && $u === 'NOMER DUMMY') return 'PENGGUNAAN NOMER DUMMY';
                return $u;
            };

            $currCanonical = [];
            $prevCanonical = [];
            foreach ($targetMtdPool as $r) {
                $d = (int) ($r[0] ?? 0);
                if ($d < 1 || $d > $maxDay) continue;
                $u = strtoupper(trim((string) ($r[9] ?? '')));
                if (!in_array($u, $canonicalUnits, true)) continue;
                $m = $normMonth($r[1] ?? '');
                $y = $normYear($r[2] ?? '');
                if ($m === $currMonth && $y === $currYear) $currCanonical[] = $r;
                elseif ($m === $prevMonth && $y === $prevYear) $prevCanonical[] = $r;
            }

            foreach ($unitTargets as $activeUnit) {
            $filterFn = fn($r) => $activeUnit === 'ALL' || strtoupper(trim((string) ($r[9] ?? ''))) === $activeUnit;
            $currMtd = array_values(array_filter($currCanonical, $filterFn));
            $prevMtd = array_values(array_filter($prevCanonical, $filterFn));

            $isNotSgh = fn($r) => !str_contains(strtoupper((string) ($r[14] ?? '')), 'SANGGAHAN DITERIMA');
            $currMtdClean = array_values(array_filter($currMtd, $isNotSgh));
            $prevMtdClean = array_values(array_filter($prevMtd, $isNotSgh));
            $currNet = count($currMtdClean);
            $prevNet = count($prevMtdClean);
            $currCount = $currNet;
            $prevCount = $prevNet;

            $diff = $currCount - $prevCount;
            $pct = $prevCount > 0 ? (int) round(($diff / $prevCount) * 100) : ($currCount > 0 ? 100 : 0);
            $trendIcon = $diff < 0 ? '🟢' : ($diff > 0 ? '🔴' : '🟠');
            $sign = $diff > 0 ? '+' : '';

                // Hitung kategori: Fixed pakai 6 kategori baku Dashboard; Mobile dinamis dari data Mobile
                $catCurrNet = [];
                $catPrevNet = [];
                $labelMap = [];
                if ($activeProduct === 'FIXED') {
                    foreach ($canonicalFixedCats as $idx => $item) {
                        $catCurrNet[$item['key']] = 0;
                        $catPrevNet[$item['key']] = 0;
                        $labelMap[$item['key']] = ['label' => $item['label'], 'order' => $idx];
                    }
                }
                $dynOrder = 10;
                foreach ($currMtdClean as $r) {
                    $rawCat = trim((string) preg_replace('/\s+/', ' ', (string) ($r[11] ?? 'Lainnya'))) ?: 'Lainnya';
                    $k = $normCatKey($rawCat);
                    $catCurrNet[$k] = ($catCurrNet[$k] ?? 0) + 1;
                    if (!isset($labelMap[$k])) {
                        $labelMap[$k] = ['label' => $rawCat, 'order' => $dynOrder++];
                    }
                }
                foreach ($prevMtdClean as $r) {
                    $rawCat = trim((string) preg_replace('/\s+/', ' ', (string) ($r[11] ?? 'Lainnya'))) ?: 'Lainnya';
                    $k = $normCatKey($rawCat);
                    $catPrevNet[$k] = ($catPrevNet[$k] ?? 0) + 1;
                    if (!isset($labelMap[$k])) {
                        $labelMap[$k] = ['label' => $rawCat, 'order' => $dynOrder++];
                    }
                }

                $sortedCatKeys = array_keys($labelMap);
                usort($sortedCatKeys, function ($a, $b) use ($catCurrNet, $catPrevNet, $labelMap) {
                    $cDiff = ($catCurrNet[$b] ?? 0) <=> ($catCurrNet[$a] ?? 0);
                    if ($cDiff !== 0) return $cDiff;
                    $pDiff = ($catPrevNet[$b] ?? 0) <=> ($catPrevNet[$a] ?? 0);
                    if ($pDiff !== 0) return $pDiff;
                    return $labelMap[$a]['order'] <=> $labelMap[$b]['order'];
                });
                $maxCatCurrNet = max(1, ...(count($sortedCatKeys) > 0 ? array_map(fn($k) => $catCurrNet[$k] ?? 0, $sortedCatKeys) : [0]));

            // Unit breakdown (4 unit resmi, konsisten dengan total bersih)
            $unitCurr = array_fill_keys($canonicalUnits, 0);
            $unitPrev = array_fill_keys($canonicalUnits, 0);
            if ($activeUnit === 'ALL') {
                foreach ($currMtdClean as $r) {
                    $u = strtoupper(trim((string) ($r[9] ?? '')));
                    if (isset($unitCurr[$u])) $unitCurr[$u]++;
                }
                foreach ($prevMtdClean as $r) {
                    $u = strtoupper(trim((string) ($r[9] ?? '')));
                    if (isset($unitPrev[$u])) $unitPrev[$u]++;
                }
            }

                $headerUnitLabel = $activeUnit === 'ALL' ? 'ALL UNIT' : $activeUnit;
                $prodBadge = $activeProduct === 'MOBILE' ? '📱 [MOBILE]' : '🌐 [FIXED]';
                $lines = [];
                $lines[] = "{$prodBadge} Laporan Bad tiket \u{2013} {$headerUnitLabel}";
            $lines[] = "{$todayDay} {$todayShortName} {$todayYear} | Data terakhir: {$maxDay} {$cShort}{$dataYearSuffix}";
            $lines[] = str_repeat("\u{2500}", 33);

            $pctStr = ($prevCount === 0 && $currCount > 0) ? 'baru' : "{$sign}{$pct}% ({$sign}{$diff})";
            $lines[] = $padRight("{$pShort} (1\u{2013}{$maxDay})", 11) . " {$prevCount} tiket";
            $lines[] = $padRight("{$cShort} (1\u{2013}{$maxDay})", 11) . " {$currCount} tiket";
            $lines[] = $padRight('Tren', 11) . " {$trendIcon} {$pctStr}";
            $lines[] = '';

            $lines[] = "KATEGORI ({$pShort} \u{2192} {$cShort})";
            if (count($sortedCatKeys) === 0) {
                $lines[] = 'Belum ada temuan pada periode ini.';
            }
            foreach ($sortedCatKeys as $catKey) {
                $cVal = $catCurrNet[$catKey] ?? 0;
                $pVal = $catPrevNet[$catKey] ?? 0;
                $dVal = $cVal - $pVal;
                $dot = $dVal < 0 ? '🟢' : ($dVal > 0 ? '🔴' : '🟠');
                $deltaTxt = '0%';
                $diffNote = '';
                if ($pVal === 0 && $cVal > 0) {
                    $deltaTxt = 'baru';
                    $diffNote = " (+{$cVal})";
                } elseif ($pVal > 0) {
                    $p = (int) round(($dVal / $pVal) * 100);
                    $deltaTxt = ($p > 0 ? '+' : '') . $p . '%';
                    $diffNote = $dVal !== 0 ? ' (' . ($dVal > 0 ? '+' : '') . "{$dVal})" : '';
                }
                $bar = '';
                if ($cVal > 0) {
                    $len = (int) round(($cVal / $maxCatCurrNet) * 5);
                    $bar = $len > 0 ? str_repeat('█', $len) : '▏';
                }
                $lines[] = $dot . ' ' . $labelMap[$catKey]['label'];
                $lines[] = '   ' . $padLeft($pVal, 3) . " \u{2192} " . $padLeft($cVal, 3) . '  ' . $padRight($bar, 5) . '  ' . $padLeft($deltaTxt, 5) . $diffNote;
            }

            if (count($sortedCatKeys) > 0) {
                $topKey = $sortedCatKeys[0];
                $topCVal = $catCurrNet[$topKey] ?? 0;
                $topPVal = $catPrevNet[$topKey] ?? 0;
                $topShare = $currNet > 0 ? (int) round(($topCVal / $currNet) * 100) : 0;
                $topDiff = $topCVal - $topPVal;
                $topSign = $topDiff >= 0 ? '+' : '';
                $lines[] = '';
                $lines[] = "{$labelMap[$topKey]['label']} = {$topShare}% dari total ({$topSign}{$topDiff} vs {$pShort})";
            }

            if ($activeUnit === 'ALL') {
                $lines[] = '';
                $lines[] = "PER UNIT ({$pShort} \u{2192} {$cShort})";
                foreach ($canonicalUnits as $u) {
                    $cVal = $unitCurr[$u] ?? 0;
                    $pVal = $unitPrev[$u] ?? 0;
                    $dVal = $cVal - $pVal;
                    $dot = $dVal < 0 ? '🟢' : ($dVal > 0 ? '🔴' : '🟠');
                    $deltaTxt = '0%';
                    if ($pVal === 0 && $cVal > 0) {
                        $deltaTxt = 'baru';
                    } elseif ($pVal > 0) {
                        $p = (int) round(($dVal / $pVal) * 100);
                        $deltaTxt = ($p > 0 ? '+' : '') . $p . '%';
                    }
                    $lines[] = $dot . ' ' . $padRight($u, 15) . ' ' . $padLeft($pVal, 3) . " \u{2192} " . $padLeft($cVal, 3) . '  ' . $padLeft($deltaTxt, 5);
                }
            }

            $msg = '<pre><code class="language-text">' . $escTg(implode("\n", $lines)) . "</code></pre>\n🔗 <a href=\"https://dashboard-mata.vercel.app\">Buka Dashboard MATA</a>";

                $views["{$activeProduct}:{$activeUnit}"] = [
                    'text' => $msg,
                    'reply_markup' => null,
                ];
            }
        }

        return $views;
    }

    /**
     * Ambil payload Telegram untuk 1 produk + unit secara instan (baca /tmp cache 10 variasi)
     */
    protected function buildTelegramReportPayload(string $unitFilter = 'ALL', bool $forceRefresh = false, string $productFilter = 'FIXED'): array
    {
        $canonicalUnits = ['CC SEMARANG', 'CC BANDUNG', 'ECARE SEMARANG', 'ECARE BANDUNG'];
        $activeProduct = strtoupper(trim($productFilter ?: 'FIXED')) === 'MOBILE' ? 'MOBILE' : 'FIXED';
        $normUnitFilter = strtoupper(trim($unitFilter ?: 'ALL'));
        $activeUnit = in_array($normUnitFilter, $canonicalUnits, true) ? $normUnitFilter : 'ALL';
        $viewKey = "{$activeProduct}:{$activeUnit}";

        if (!$forceRefresh) {
            $cachedViews = $this->readCachedTelegramViews();
            if ($cachedViews !== null && isset($cachedViews[$viewKey])) {
                return [
                    'success' => true,
                    'text' => $cachedViews[$viewKey]['text'],
                    'reply_markup' => $cachedViews[$viewKey]['reply_markup'],
                ];
            }
        }

        // Prioritaskan endpoint ringan Apps Script (?action=getTelegramViews, ~7 KB) agar seluruh 10 variasi
        // (ALL UNIT & tiap unit) selalu memakai satu snapshot cutoff live yang identik & cepat
        $webAppUrl = (string) config('services.google_sheets.webapp_url');
        if ($webAppUrl !== '') {
            try {
                $query = ['action' => 'getTelegramViews'];
                if ($forceRefresh) {
                    $query['refresh'] = '1';
                }
                $liteRes = Http::connectTimeout(4)
                    ->timeout($forceRefresh ? 12 : 6)
                    ->withOptions(['allow_redirects' => true])
                    ->get($webAppUrl, $query);
                if ($liteRes->successful()) {
                    $liteJson = $liteRes->json();
                    $liteViews = $liteJson['views'] ?? null;
                    if (
                        is_array($liteViews)
                        && isset($liteViews['FIXED:ALL']['text'], $liteViews['MOBILE:ALL']['text'], $liteViews[$viewKey]['text'])
                    ) {
                        $this->writeCachedTelegramViews($liteViews, 300);
                        return [
                            'success' => true,
                            'text' => $liteViews[$viewKey]['text'],
                            'reply_markup' => $liteViews[$viewKey]['reply_markup'] ?? null,
                        ];
                    }
                }
            } catch (\Throwable $e) {
                Log::info('Lightweight getTelegramViews fallback to getDashboardData: ' . $e->getMessage());
            }
        }

        $data = $this->sheetService->getDashboardData($forceRefresh);
        $isMock = ($data['source_type'] ?? '') === 'mock_offline_dataset';
        $hasData = !empty($data['fixed']['rawRecords']) || !empty($data['mobile']['rawRecords']);
        if ($isMock || !$hasData) {
            $staleViews = $this->readCachedTelegramViews(allowExpired: true);
            if ($staleViews !== null && isset($staleViews[$viewKey]['text'])) {
                return [
                    'success' => true,
                    'text' => $staleViews[$viewKey]['text'],
                    'reply_markup' => $staleViews[$viewKey]['reply_markup'] ?? null,
                ];
            }
            return [
                'success' => false,
                'error' => 'Gagal mengambil data live dari Google Spreadsheet. Silakan coba lagi.',
            ];
        }

        $views = $this->computeAllTelegramUnitViews($data);
        $this->writeCachedTelegramViews($views, 300);

        return [
            'success' => true,
            'text' => $views[$viewKey]['text'],
            'reply_markup' => $views[$viewKey]['reply_markup'],
        ];
    }

    /**
     * Bangun dan kirim laporan Period Comparison MTD ke Telegram (FIXED, MOBILE, atau BOTH)
     */
    protected function sendTelegramMtdReport(string $unitFilter = 'ALL', string $productFilter = 'BOTH', bool $forceRefresh = true): array
    {
        $canonicalUnits = ['CC SEMARANG', 'CC BANDUNG', 'ECARE SEMARANG', 'ECARE BANDUNG'];
        $normUnit = strtoupper(trim($unitFilter ?: 'ALL'));
        $activeUnit = in_array($normUnit, $canonicalUnits, true) ? $normUnit : 'ALL';

        $normProd = strtoupper(trim($productFilter ?: 'BOTH'));
        if ($normProd === 'BOTH' || $normProd === 'ALL') {
            $targets = ['FIXED', 'MOBILE'];
        } elseif ($normProd === 'MOBILE') {
            $targets = ['MOBILE'];
        } else {
            $targets = ['FIXED'];
        }

        $sent = [];
        $errors = [];
        $allOk = true;

        foreach ($targets as $idx => $prod) {
            if ($idx > 0) {
                usleep(300000);
            }
            $built = $this->buildTelegramReportPayload($activeUnit, $idx === 0 ? $forceRefresh : false, $prod);
            if (empty($built['success']) || empty($built['text'])) {
                $err = $built['error'] ?? 'Gagal membangun payload laporan.';
                $allOk = false;
                $errors[] = "{$prod}: {$err}";
                $sent[] = [
                    'product' => $prod,
                    'unit' => $activeUnit,
                    'success' => false,
                    'message_id' => null,
                    'error' => $err,
                ];
                continue;
            }
            $res = $this->sendTelegramRaw($built['text'], null);
            $ok = !empty($res['success']);
            if (!$ok) {
                $allOk = false;
                $errors[] = "{$prod}: " . ($res['error'] ?? 'Gagal mengirim');
            }
            $sent[] = [
                'product' => $prod,
                'unit' => $activeUnit,
                'success' => $ok,
                'message_id' => $res['message_id'] ?? null,
                'error' => $ok ? null : ($res['error'] ?? 'Gagal mengirim'),
            ];
        }

        return [
            'success' => $allOk,
            'sent' => $sent,
            'message_id' => $sent[0]['message_id'] ?? null,
            'error' => $allOk ? null : implode(' | ', $errors),
        ];
    }

    /**
     * Ekstrak teks polos siap copy-paste dari format HTML Telegram
     */
    protected function extractTelegramPlainText(string $htmlText): string
    {
        if (preg_match('/<pre><code class="language-text">([\s\S]*?)<\/code><\/pre>/i', $htmlText, $m)) {
            $inner = $m[1];
        } else {
            $inner = strip_tags($htmlText);
        }
        $decoded = html_entity_decode($inner, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return $decoded . "\n\n🔗 https://dashboard-mata.vercel.app";
    }

    /**
     * Preview format laporan Telegram (FIXED, MOBILE, atau BOTH) tanpa mengirim ke Telegram (khusus Superadmin)
     */
    protected function previewTelegramMtdReport(string $unitFilter = 'ALL', string $productFilter = 'BOTH', bool $forceRefresh = true): array
    {
        $canonicalUnits = ['CC SEMARANG', 'CC BANDUNG', 'ECARE SEMARANG', 'ECARE BANDUNG'];
        $normUnit = strtoupper(trim($unitFilter ?: 'ALL'));
        $activeUnit = in_array($normUnit, $canonicalUnits, true) ? $normUnit : 'ALL';

        $normProd = strtoupper(trim($productFilter ?: 'BOTH'));
        if ($normProd === 'BOTH' || $normProd === 'ALL') {
            $targets = ['FIXED', 'MOBILE'];
        } elseif ($normProd === 'MOBILE') {
            $targets = ['MOBILE'];
        } else {
            $targets = ['FIXED'];
        }

        $previews = [];
        foreach ($targets as $idx => $prod) {
            $built = $this->buildTelegramReportPayload($activeUnit, $idx === 0 ? $forceRefresh : false, $prod);
            if (empty($built['success']) || empty($built['text'])) {
                return [
                    'success' => false,
                    'error' => $built['error'] ?? 'Gagal memuat preview laporan Telegram.',
                ];
            }
            $previews[] = [
                'product' => $prod,
                'unit' => $activeUnit,
                'html' => $built['text'],
                'plain_text' => $this->extractTelegramPlainText($built['text']),
            ];
        }

        return [
            'success' => true,
            'previews' => $previews,
        ];
    }

    /**
     * Webhook Telegram untuk menangani klik tombol Produk/Unit, prewarm dari Apps Script, & command /laporan / /laporanmobile
     */
    public function handleTelegramWebhook(Request $request): JsonResponse
    {
        $update = $request->all();

        // Pre-warm cache dari Google Apps Script agar perpindahan tombol setelah laporan terjadwal instan
        if (!empty($update['prewarm']) && is_array($update['prewarm'])) {
            $botToken = (string) config('services.telegram.bot_token', env('TELEGRAM_BOT_TOKEN'));
            $sig = (string) ($update['prewarm']['sig'] ?? '');
            $expected = $botToken !== '' ? hash_hmac('sha256', 'mata_tg_prewarm', $botToken) : '';
            $views = $update['prewarm']['views'] ?? null;
            if ($expected !== '' && hash_equals($expected, $sig) && is_array($views) && isset($views['FIXED:ALL']) && isset($views['MOBILE:ALL'])) {
                $this->writeCachedTelegramViews($views, 900);
                return response()->json(['ok' => true, 'prewarmed' => true]);
            }
            return response()->json(['ok' => false], 403);
        }

        if (!empty($update['callback_query'])) {
            $cb = $update['callback_query'];
            $cbId = (string) ($cb['id'] ?? '');
            $data = (string) ($cb['data'] ?? '');
            $msg = $cb['message'] ?? [];
            $chatId = (string) ($msg['chat']['id'] ?? '');
            $messageId = (int) ($msg['message_id'] ?? 0);

            if (str_starts_with($data, 'mata_unit:')) {
                $rest = trim(substr($data, strlen('mata_unit:')));
                if (str_starts_with($rest, 'FIXED:') || str_starts_with($rest, 'MOBILE:')) {
                    [$product, $unit] = explode(':', $rest, 2);
                } else {
                    $product = 'FIXED';
                    $unit = $rest;
                }
                $built = $this->buildTelegramReportPayload($unit, false, $product);
                $label = (strtoupper($unit) === 'ALL' ? 'All Unit' : $unit);
                $toastProd = strtoupper($product) === 'MOBILE' ? 'Mobile' : 'Fixed';
                $botToken = config('services.telegram.bot_token', env('TELEGRAM_BOT_TOKEN'));

                if (!empty($botToken) && $chatId !== '' && $messageId > 0) {
                    Http::pool(fn($pool) => [
                        $pool->as('edit')->connectTimeout(5)->timeout(10)->post("https://api.telegram.org/bot{$botToken}/editMessageText", [
                            'chat_id' => $chatId,
                            'message_id' => $messageId,
                            'text' => $built['text'],
                            'parse_mode' => 'HTML',
                            'disable_web_page_preview' => true,
                            'reply_markup' => $built['reply_markup'],
                        ]),
                        $pool->as('answer')->connectTimeout(5)->timeout(6)->post("https://api.telegram.org/bot{$botToken}/answerCallbackQuery", [
                            'callback_query_id' => $cbId,
                            'text' => "[{$toastProd}] {$label}",
                        ]),
                    ]);
                } else {
                    $this->answerTelegramCallback($cbId, 'Gagal memperbarui laporan.');
                }
            } elseif (str_starts_with($data, 'mata_chart:') || str_starts_with($data, 'mata_refresh:')) {
                $this->answerTelegramCallback($cbId, 'Tombol ini sudah dihapus. Ketik /laporan untuk tampilan baru.');
            } else {
                $this->answerTelegramCallback($cbId);
            }

            return response()->json(['ok' => true]);
        }

        if (!empty($update['message']['text'])) {
            $txt = trim((string) $update['message']['text']);
            $chatId = (string) ($update['message']['chat']['id'] ?? '');
            if ($chatId !== '' && $txt !== '' && $txt[0] === '/') {
                $resolved = $this->resolveTelegramUnitCommand($txt);
                if ($resolved === '__TYPO__') {
                    $escCmd = htmlspecialchars(explode(' ', $txt)[0], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                    $helpMsg = "❓ Perintah <code>{$escCmd}</code> tidak dikenali.\n\n"
                        . "<b>🌐 FIXED:</b>\n"
                        . "• /laporan — ALL UNIT\n"
                        . "• /laporanccsemarang — CC SEMARANG\n"
                        . "• /laporanccbandung — CC BANDUNG\n"
                        . "• /laporanecaresemarang — ECARE SEMARANG\n"
                        . "• /laporanecarebandung — ECARE BANDUNG\n\n"
                        . "<b>📱 MOBILE:</b>\n"
                        . "• /laporanmobile — ALL UNIT\n"
                        . "• /laporanmobileccsemarang — CC SEMARANG\n"
                        . "• /laporanmobileccbandung — CC BANDUNG\n"
                        . "• /laporanmobileecaresemarang — ECARE SEMARANG\n"
                        . "• /laporanmobileecarebandung — ECARE BANDUNG";
                    $this->sendTelegramRaw($helpMsg, null, $chatId);
                } elseif (is_array($resolved)) {
                    $built = $this->buildTelegramReportPayload($resolved['unit'], false, $resolved['product']);
                    $this->sendTelegramRaw($built['text'], null, $chatId);
                }
            }
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Petakan command Telegram (/laporan, /laporanccsemarang, /laporanmobile, /laporanmobileccsemarang, dst.)
     * @return array{product:string,unit:string}|string|null
     */
    protected function resolveTelegramUnitCommand(string $text): array|string|null
    {
        $trimmed = trim($text);
        if ($trimmed === '' || $trimmed[0] !== '/') {
            return null;
        }
        $parts = preg_split('/\s+/', $trimmed, 2);
        $baseCmd = strtolower(explode('@', $parts[0])[0]);
        $compact = preg_replace('/[^a-z]/', '', $baseCmd);

        $parseUnitTail = function (string $arg): ?string {
            $u = strtoupper(preg_replace('/[^a-zA-Z]/', '', $arg));
            if ($u === '' || $u === 'ALL' || $u === 'ALLUNIT') return 'ALL';
            if ($u === 'CCSEMARANG' || $u === 'SEMARANG') return 'CC SEMARANG';
            if ($u === 'CCBANDUNG' || $u === 'BANDUNG') return 'CC BANDUNG';
            if ($u === 'ECARESEMARANG') return 'ECARE SEMARANG';
            if ($u === 'ECAREBANDUNG') return 'ECARE BANDUNG';
            return null;
        };

        $mapped = match ($compact) {
            'laporan', 'report', 'start', 'laporanfixed' => (function () use ($parts, $parseUnitTail) {
                if (empty($parts[1])) {
                    return ['product' => 'FIXED', 'unit' => 'ALL'];
                }
                $argClean = trim($parts[1]);
                if (preg_match('/^(mobile|fixed)\b\s*(.*)$/i', $argClean, $m)) {
                    $prod = strtoupper($m[1]);
                    $u = $parseUnitTail($m[2]);
                    return $u !== null ? ['product' => $prod, 'unit' => $u] : '__TYPO__';
                }
                $u = $parseUnitTail($argClean);
                return $u !== null ? ['product' => 'FIXED', 'unit' => $u] : '__TYPO__';
            })(),
            'laporanall', 'laporanallunit', 'laporanfixedall', 'laporanfixedallunit' => ['product' => 'FIXED', 'unit' => 'ALL'],
            'laporanccsemarang', 'laporanfixedccsemarang' => ['product' => 'FIXED', 'unit' => 'CC SEMARANG'],
            'laporanccbandung', 'laporanfixedccbandung' => ['product' => 'FIXED', 'unit' => 'CC BANDUNG'],
            'laporanecaresemarang', 'laporanfixedecaresemarang' => ['product' => 'FIXED', 'unit' => 'ECARE SEMARANG'],
            'laporanecarebandung', 'laporanfixedecarebandung' => ['product' => 'FIXED', 'unit' => 'ECARE BANDUNG'],
            'laporanmobile', 'laporanmobileall', 'laporanmobileallunit' => (function () use ($parts, $parseUnitTail) {
                $u = !empty($parts[1]) ? $parseUnitTail($parts[1]) : 'ALL';
                return $u !== null ? ['product' => 'MOBILE', 'unit' => $u] : '__TYPO__';
            })(),
            'laporanmobileccsemarang' => ['product' => 'MOBILE', 'unit' => 'CC SEMARANG'],
            'laporanmobileccbandung' => ['product' => 'MOBILE', 'unit' => 'CC BANDUNG'],
            'laporanmobileecaresemarang' => ['product' => 'MOBILE', 'unit' => 'ECARE SEMARANG'],
            'laporanmobileecarebandung' => ['product' => 'MOBILE', 'unit' => 'ECARE BANDUNG'],
            default => null,
        };

        if ($mapped !== null) {
            return $mapped;
        }
        if (str_starts_with($compact, 'lapor')) {
            return '__TYPO__';
        }
        return null;
    }

    /**
     * Daftarkan URL Webhook Telegram agar tombol Inline Keyboard berfungsi live
     */
    protected function setupTelegramWebhook(?string $customUrl = null): array
    {
        $botToken = config('services.telegram.bot_token', env('TELEGRAM_BOT_TOKEN'));
        if (empty($botToken)) {
            return ['success' => false, 'error' => 'TELEGRAM_BOT_TOKEN belum dikonfigurasi.'];
        }
        $webhookUrl = trim((string) ($customUrl ?: 'https://dashboard-mata.vercel.app/mata-api/telegram-webhook'));
        try {
            $res = Http::timeout(15)->post("https://api.telegram.org/bot{$botToken}/setWebhook", [
                'url' => $webhookUrl,
                'allowed_updates' => ['message', 'callback_query'],
            ]);
            $data = $res->json();
            if ($res->successful() && ($data['ok'] ?? false)) {
                return ['success' => true, 'webhook_url' => $webhookUrl, 'description' => $data['description'] ?? 'Webhook aktif'];
            }
            return ['success' => false, 'error' => $data['description'] ?? 'setWebhook gagal'];
        } catch (\Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
