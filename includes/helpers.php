<?php
// Fungsi bersama untuk halaman publik dan admin.
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

const UPLOAD_DIR = __DIR__ . '/../assets/uploads/';

// Cari assets/images/<nama>.(jpg|png|webp), kembalikan path-nya atau null.
function find_image(string $base): ?string
{
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        if (is_file(__DIR__ . '/../' . $base . '.' . $ext)) {
            return $base . '.' . $ext;
        }
    }
    return null;
}

function is_image_file(?string $name): bool
{
    return (bool) preg_match('/\.(jpe?g|png|webp)$/i', (string) $name);
}

// Panjang teks dalam karakter. Memakai mbstring bila aktif, kalau tidak hitung byte.
function text_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
}

// Escape untuk output HTML.
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Sesi dengan cookie httponly, secure bila lewat HTTPS.
function session_boot(): void
{
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']),
        ]);
        session_start();
    }
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

// Halaman admin: arahkan ke login bila belum masuk.
function require_login(): void
{
    session_boot();
    if (empty($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

// Token CSRF disimpan di sesi dan dicek di setiap POST.
function csrf_field(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// Simpan unggahan ke assets/uploads dengan nama acak. Null bila tidak ada file.
function save_upload(array $file, string $kind): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gagal, coba lagi.');
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran file maksimal 2 MB.');
    }
    $allowed = $kind === 'image'
        ? ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp']
        : ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Tipe file tidak diizinkan.');
    }
    $name = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $name)) {
        throw new RuntimeException('File tidak bisa disimpan. Periksa folder assets/uploads.');
    }
    return $name;
}

// Hanya hapus file yang namanya cocok pola hasil save_upload().
function delete_upload(?string $name): void
{
    if ($name && preg_match('/^[a-f0-9]{24}\.(jpg|png|webp|pdf)$/', $name)) {
        @unlink(UPLOAD_DIR . $name);
    }
}

// $active: 'dashboard' atau nama tabel, untuk menandai menu.
function admin_head(string $title, string $active = ''): void
{
    $loggedIn = !empty($_SESSION['user_id']);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>' . e($title) . ' | Admin</title>'
        . '<link rel="stylesheet" href="../assets/css/admin.css"></head>';

    // Belum login: layout kartu login
    if (!$loggedIn) {
        echo '<body class="auth"><main class="auth-card"><p class="auth-logo">Portofolio<span> Admin</span></p><h1>' . e($title) . '</h1>';
        return;
    }

    // Sudah login: sidebar dan top bar
    $cur = fn(string $k) => $active === $k ? ' aria-current="page"' : '';
    $name = $_SESSION['username'] ?? 'admin';
    $photo = find_image('assets/images/profil');
    $avatar = $photo
        ? '<img class="who-avatar" src="../' . e($photo) . '" alt="">'
        : '<span class="who-avatar" aria-hidden="true">' . e(strtoupper(substr($name, 0, 1))) . '</span>';
    echo '<body class="app"><aside class="sidebar"><p class="brand">Portofolio<span> Admin</span></p>'
        . '<nav aria-label="Menu admin"><a href="index.php"' . $cur('dashboard') . '>Dashboard</a>';
    foreach ((require __DIR__ . '/entities.php') as $key => $cfg) {
        echo '<a href="manage.php?e=' . e($key) . '"' . $cur($key) . '>' . e($cfg['label']) . '</a>';
    }
    echo '</nav></aside><div class="main"><header class="topbar"><h1>' . e($title) . '</h1>'
        . '<div class="topbar-actions"><span class="who">' . $avatar . e($name) . '</span>'
        . '<a class="btn btn--ghost btn--sm" href="../index.php" target="_blank" rel="noopener">Lihat situs</a>'
        . '<form method="post" action="logout.php">' . csrf_field() . '<button class="btn btn--ghost btn--sm">Keluar</button></form>'
        . '</div></header><main class="content">';
}

function admin_foot(): void
{
    if (empty($_SESSION['user_id'])) {
        echo '</main></body></html>';
        return;
    }
    // Dialog hapus dipakai semua halaman daftar
    echo '</main></div>'
        . '<dialog id="confirm-dialog" class="dialog" aria-labelledby="confirm-title"><div class="dialog-inner">'
        . '<h2 id="confirm-title">Hapus data ini?</h2><p id="confirm-text" class="muted"></p>'
        . '<div class="form-actions"><button type="button" class="btn btn--danger" data-confirm-yes>Ya, hapus</button>'
        . '<button type="button" class="btn btn--ghost" data-confirm-no>Batal</button></div></div></dialog>'
        . '<script src="../assets/js/admin.js" defer></script></body></html>';
}
