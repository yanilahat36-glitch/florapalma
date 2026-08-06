<?php

/**
 * Vercel PHP Runtime Entry Point untuk CodeIgniter 4
 *
 * Fix utama:
 * 1. chdir ke public/ agar FCPATH (define(__DIR__)) benar
 * 2. Set $_SERVER vars yang dibutuhkan CI4
 * 3. Pre-create /tmp dirs untuk writable (sudah di Paths.php)
 */

// ── 1. Fix working directory ─────────────────────────────────────────────────
// Vercel menjalankan dari /var/task/api/ — CI4 butuh working dir di public/
$publicDir = dirname(__DIR__) . '/public';
chdir($publicDir);

// ── 2. Fix $_SERVER superglobals ─────────────────────────────────────────────
// Vercel kadang tidak set SCRIPT_FILENAME dengan benar
if (!isset($_SERVER['SCRIPT_FILENAME']) || empty($_SERVER['SCRIPT_FILENAME'])) {
    $_SERVER['SCRIPT_FILENAME'] = $publicDir . '/index.php';
}
if (!isset($_SERVER['SCRIPT_NAME']) || empty($_SERVER['SCRIPT_NAME'])) {
    $_SERVER['SCRIPT_NAME'] = '/index.php';
}

// ── 3. Fix REQUEST_URI ───────────────────────────────────────────────────────
// Pastikan REQUEST_URI tersedia dan dimulai dengan /
if (!isset($_SERVER['REQUEST_URI']) || empty($_SERVER['REQUEST_URI'])) {
    $_SERVER['REQUEST_URI'] = '/';
}

// ── 4. Fix HTTPS detection ───────────────────────────────────────────────────
// Vercel selalu HTTPS — set agar CI4 tidak redirect loop
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

// ── 5. Pre-create /tmp dirs ──────────────────────────────────────────────────
// Backup jika Paths.php belum sempat berjalan
$tmpBase = '/tmp/ci4writable';
if (!is_dir($tmpBase)) {
    foreach (['', '/cache', '/debugbar', '/logs', '/session', '/tmp', '/uploads'] as $sub) {
        @mkdir($tmpBase . $sub, 0777, true);
    }
}

// ── 6. Load CI4 ─────────────────────────────────────────────────────────────
require $publicDir . '/index.php';
