<?php
require_once '../includes/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, password_hash FROM admin_users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['admin_id']   = $user['id'];
        $_SESSION['admin_user'] = $username;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Login — Rhodium CMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Inter', sans-serif; background: #f1f5f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
    .box { background: #fff; border-radius: 14px; box-shadow: 0 4px 24px rgba(0,0,0,0.1); padding: 2.5rem 2rem; width: 100%; max-width: 380px; }
    .box-logo { text-align: center; margin-bottom: 1.75rem; }
    .box-logo img { height: 56px; border-radius: 10px; }
    .box-logo h1 { font-size: 1.1rem; font-weight: 800; margin-top: 0.75rem; color: #1a1a2e; }
    .box-logo p { font-size: 0.8rem; color: #6b7280; margin-top: 0.2rem; }
    .fg { margin-bottom: 1rem; }
    .fg label { display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 0.35rem; }
    .fc { width: 100%; padding: 0.55rem 0.8rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.9rem; font-family: inherit; outline: none; transition: border-color 0.18s, box-shadow 0.18s; }
    .fc:focus { border-color: #2E7D32; box-shadow: 0 0 0 3px rgba(46,125,50,0.12); }
    .btn { width: 100%; padding: 0.65rem; background: #2E7D32; color: #fff; border: none; border-radius: 8px; font-size: 0.9rem; font-weight: 700; font-family: inherit; cursor: pointer; margin-top: 0.5rem; transition: background 0.18s; }
    .btn:hover { background: #1B5E20; }
    .err { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; border-radius: 8px; padding: 0.75rem 1rem; font-size: 0.85rem; font-weight: 500; margin-bottom: 1rem; }
  </style>
</head>
<body>
  <div class="box">
    <div class="box-logo">
      <img src="../public/img/Rhodium_Hospital.png" alt="Rhodium" onerror="this.style.display='none'">
      <h1>Rhodium CMS</h1>
      <p>Sign in to manage your website</p>
    </div>
    <?php if ($error): ?>
      <div class="err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" autocomplete="on">
      <div class="fg">
        <label for="username">Username</label>
        <input class="fc" type="text" id="username" name="username" required autocomplete="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      </div>
      <div class="fg">
        <label for="password">Password</label>
        <input class="fc" type="password" id="password" name="password" required autocomplete="current-password">
      </div>
      <button class="btn" type="submit">Sign In</button>
    </form>
  </div>
</body>
</html>
