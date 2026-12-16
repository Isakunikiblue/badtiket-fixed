<?php

// Suppress PHP info leak
if (function_exists('header_remove')) {
    @header_remove('X-Powered-By');
    @header_remove('Server');
}
@ini_set('expose_php', 'off');

// Fast-path Telegram Webhook Unit Switch (~2ms PHP tanpa boot Laravel bila /tmp cache hangat)
$reqUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($reqUri === '/mata-api/telegram-webhook' || $reqUri === '/api/telegram-webhook')) {
    $rawBody = @file_get_contents('php://input');
    $upd = is_string($rawBody) && $rawBody !== '' ? @json_decode($rawBody, true) : null;
    if (is_array($upd)) {
        $cachePath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'mata_tg_views_v5.json';
        $botToken = (string) ($_ENV['TELEGRAM_BOT_TOKEN'] ?? getenv('TELEGRAM_BOT_TOKEN') ?: '');

        // 1. Fast-path klik tombol Produk/Unit Inline Keyboard
        if (!empty($upd['callback_query'])) {
            $cb = $upd['callback_query'];
            $cbData = (string) ($cb['data'] ?? '');
            $cbId = (string) ($cb['id'] ?? '');
            $chatId = (string) ($cb['message']['chat']['id'] ?? '');
            $msgId = (int) ($cb['message']['message_id'] ?? 0);
            if (str_starts_with($cbData, 'mata_unit:') && $chatId !== '' && $msgId > 0 && $botToken !== '' && function_exists('curl_multi_init') && is_file($cachePath)) {
                $rest = trim(substr($cbData, 10));
                if (str_starts_with($rest, 'FIXED:') || str_starts_with($rest, 'MOBILE:')) {
                    [$prodRaw, $unitRaw] = explode(':', $rest, 2);
                } else {
                    $prodRaw = 'FIXED';
                    $unitRaw = $rest;
                }
                $prodKey = strtoupper($prodRaw) === 'MOBILE' ? 'MOBILE' : 'FIXED';
                $unitNorm = strtoupper(trim($unitRaw));
                $validUnits = ['ALL', 'CC SEMARANG', 'CC BANDUNG', 'ECARE SEMARANG', 'ECARE BANDUNG'];
                $unitKey = in_array($unitNorm, $validUnits, true) ? $unitNorm : 'ALL';
                $viewKey = "{$prodKey}:{$unitKey}";
                $cached = @json_decode((string) @file_get_contents($cachePath), true);
                if (is_array($cached) && ($cached['expires_at'] ?? 0) > time() && !empty($cached['views'][$viewKey])) {
                    $view = $cached['views'][$viewKey];
                    $label = $unitKey === 'ALL' ? 'All Unit' : $unitKey;
                    $toastProd = $prodKey === 'MOBILE' ? 'Mobile' : 'Fixed';
                    $mh = curl_multi_init();
                    $makeCh = function (string $method, array $payload) use ($botToken) {
                        $ch = curl_init("https://api.telegram.org/bot{$botToken}/{$method}");
                        curl_setopt_array($ch, [
                            CURLOPT_POST => true,
                            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_CONNECTTIMEOUT => 5,
                            CURLOPT_TIMEOUT => 8,
                        ]);
                        return $ch;
                    };
                    $chEdit = $makeCh('editMessageText', [
                        'chat_id' => $chatId,
                        'message_id' => $msgId,
                        'text' => $view['text'],
                        'parse_mode' => 'HTML',
                        'disable_web_page_preview' => true,
                        'reply_markup' => $view['reply_markup'],
                    ]);
                    $chAns = $makeCh('answerCallbackQuery', [
                        'callback_query_id' => $cbId,
                        'text' => "[{$toastProd}] {$label}",
                    ]);
                    curl_multi_add_handle($mh, $chEdit);
                    curl_multi_add_handle($mh, $chAns);
                    do {
                        $status = curl_multi_exec($mh, $active);
                        if ($active) curl_multi_select($mh, 0.2);
                    } while ($active && $status === CURLM_OK);
                    curl_multi_remove_handle($mh, $chEdit);
                    curl_multi_remove_handle($mh, $chAns);
                    curl_close($chEdit);
                    curl_close($chAns);
                    curl_multi_close($mh);
                    header('Content-Type: application/json');
                    echo '{"ok":true}';
                    exit;
                }
            }
        }

        // 2. Fast-path command /laporan* & /laporanmobile* bila /tmp cache hangat
        if (!empty($upd['message']['text']) && $botToken !== '' && function_exists('curl_init') && is_file($cachePath)) {
            $txt = trim((string) $upd['message']['text']);
            $msgChatId = (string) ($upd['message']['chat']['id'] ?? '');
            if ($msgChatId !== '' && $txt !== '' && $txt[0] === '/') {
                $parts = preg_split('/\s+/', $txt, 2);
                $baseCmd = strtolower(explode('@', $parts[0])[0]);
                $compact = preg_replace('/[^a-z]/', '', $baseCmd);
                $parseTail = function (string $arg): ?string {
                    $u = strtoupper(preg_replace('/[^a-zA-Z]/', '', $arg));
                    if ($u === '' || $u === 'ALL' || $u === 'ALLUNIT') return 'ALL';
                    if ($u === 'CCSEMARANG' || $u === 'SEMARANG') return 'CC SEMARANG';
                    if ($u === 'CCBANDUNG' || $u === 'BANDUNG') return 'CC BANDUNG';
                    if ($u === 'ECARESEMARANG') return 'ECARE SEMARANG';
                    if ($u === 'ECAREBANDUNG') return 'ECARE BANDUNG';
                    return null;
                };
                $resolved = match ($compact) {
                    'laporan', 'report', 'start', 'laporanfixed' => (function () use ($parts, $parseTail) {
                        if (empty($parts[1])) return ['FIXED', 'ALL'];
                        $arg = trim($parts[1]);
                        if (preg_match('/^(mobile|fixed)\b\s*(.*)$/i', $arg, $m)) {
                            $u = $parseTail($m[2]);
                            return $u !== null ? [strtoupper($m[1]), $u] : null;
                        }
                        $u = $parseTail($arg);
                        return $u !== null ? ['FIXED', $u] : null;
                    })(),
                    'laporanall', 'laporanallunit', 'laporanfixedall', 'laporanfixedallunit' => ['FIXED', 'ALL'],
                    'laporanccsemarang', 'laporanfixedccsemarang' => ['FIXED', 'CC SEMARANG'],
                    'laporanccbandung', 'laporanfixedccbandung' => ['FIXED', 'CC BANDUNG'],
                    'laporanecaresemarang', 'laporanfixedecaresemarang' => ['FIXED', 'ECARE SEMARANG'],
                    'laporanecarebandung', 'laporanfixedecarebandung' => ['FIXED', 'ECARE BANDUNG'],
                    'laporanmobile', 'laporanmobileall', 'laporanmobileallunit' => (function () use ($parts, $parseTail) {
                        $u = !empty($parts[1]) ? $parseTail($parts[1]) : 'ALL';
                        return $u !== null ? ['MOBILE', $u] : null;
                    })(),
                    'laporanmobileccsemarang' => ['MOBILE', 'CC SEMARANG'],
                    'laporanmobileccbandung' => ['MOBILE', 'CC BANDUNG'],
                    'laporanmobileecaresemarang' => ['MOBILE', 'ECARE SEMARANG'],
                    'laporanmobileecarebandung' => ['MOBILE', 'ECARE BANDUNG'],
                    default => null,
                };
                if (is_array($resolved)) {
                    $viewKey = "{$resolved[0]}:{$resolved[1]}";
                    $cached = @json_decode((string) @file_get_contents($cachePath), true);
                    if (is_array($cached) && ($cached['expires_at'] ?? 0) > time() && !empty($cached['views'][$viewKey])) {
                        $view = $cached['views'][$viewKey];
                        $payload = [
                            'chat_id' => $msgChatId,
                            'text' => $view['text'],
                            'parse_mode' => 'HTML',
                            'disable_web_page_preview' => true,
                        ];
                        if ($resolved[1] === 'ALL' && !empty($view['reply_markup'])) {
                            $payload['reply_markup'] = $view['reply_markup'];
                        }
                        $ch = curl_init("https://api.telegram.org/bot{$botToken}/sendMessage");
                        curl_setopt_array($ch, [
                            CURLOPT_POST => true,
                            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_CONNECTTIMEOUT => 5,
                            CURLOPT_TIMEOUT => 8,
                        ]);
                        curl_exec($ch);
                        curl_close($ch);
                        header('Content-Type: application/json');
                        echo '{"ok":true}';
                        exit;
                    }
                }
            }
        }
    }
}

// Pastikan direktori writable /tmp tersedia untuk lingkungan Vercel Serverless
if (isset($_SERVER['VERCEL']) || isset($_ENV['VERCEL'])) {
    $dirs = [
        '/tmp/storage/framework/views',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/logs',
        '/tmp/storage/app',
        '/tmp/bootstrap/cache',
    ];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }
}

// Forward Vercel serverless requests to Laravel's public index.php
require __DIR__ . '/../public/index.php';
