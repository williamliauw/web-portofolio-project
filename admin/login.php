<?php
// Login admin.
require_once __DIR__ . '/../includes/helpers.php';
session_boot();

if (!empty($_SESSION['user_id'])) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $stmt = db()->prepare('SELECT id, username, password_hash FROM users WHERE username = ?');
    $stmt->execute([trim((string) ($_POST['username'] ?? ''))]);
    $user = $stmt->fetch();

    if ($user && password_verify((string) ($_POST['password'] ?? ''), $user['password_hash'])) {
        session_regenerate_id(true);          // cegah session fixation
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];   // ditampilkan di top bar
        redirect('index.php');
    }
    $error = 'Username atau password salah.';  // pesan sama untuk dua kemungkinan
}

admin_head('Masuk');
?>
<p class="muted auth-sub">Masuk untuk mengelola konten portofolio.</p>
<?php if ($error): ?><p class="alert alert--error" role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="form form--stack">
  <?= csrf_field() ?>
  <label class="field">
    <span class="visually-hidden">Username</span>
    <input name="username" placeholder="Username" required autofocus autocomplete="username">
  </label>
  <label class="field">
    <span class="visually-hidden">Password</span>
    <input type="password" name="password" placeholder="Password" required autocomplete="current-password">
  </label>
  <button class="btn btn--primary btn--block">Login</button>
</form>
<p class="auth-foot"><a href="../index.php">Kembali ke situs</a></p>
<?php admin_foot();
