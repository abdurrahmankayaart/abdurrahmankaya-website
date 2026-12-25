<?php
require_once __DIR__ . '/../config.php';
session_start();

if (is_admin()) {
    redirect('/admin/');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $hash     = admin_password_hash();
    $password = $_POST['password'] ?? '';
    if (!$hash) {
        $error = 'Giriş kapalı: sunucuda güçlü bir admin şifresi tanımlı değil.';
    } elseif (!rate_limit('login', 5, 600)) {
        $error = 'Çok fazla deneme. 10 dakika bekleyin.';
    } elseif (is_string($password) && password_verify($password, $hash)) {
        session_regenerate_id(true);
        $_SESSION['admin']      = true;
        $_SESSION['admin_time'] = time();
        redirect('/admin/');
    } else {
        $error = 'Hatalı şifre. Tekrar deneyin.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Girişi</title>
  <meta name="robots" content="noindex,nofollow">
  <link rel="icon" href="/favicon.svg?v=3" type="image/svg+xml">
  <meta name="theme-color" content="#111a28">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css?v=23">
</head>
<body class="admin-body">
<div class="admin-login">
  <div class="login-box">
    <div style="font-size:2.5rem;margin-bottom:1rem">🔐</div>
    <h1>Admin Paneli</h1>
    <p class="login-sub">Devam etmek için şifrenizi girin.</p>
    <?php if ($error): ?>
      <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST">
      <?= csrf_field() ?>
      <div class="form-group">
        <label for="password">Şifre</label>
        <input type="password" id="password" name="password" class="form-control <?= $error ? 'error' : '' ?>" placeholder="••••••••" autofocus required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:.5rem">Giriş Yap</button>
    </form>
    <p style="margin-top:1.5rem;font-size:.8rem"><a href="/">← Siteye Dön</a></p>
  </div>
</div>
</body>
</html>
