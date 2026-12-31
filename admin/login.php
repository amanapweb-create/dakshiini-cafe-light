<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';

if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$maxAttempts = 5;
$lockSeconds = 900; // 15 minutes

if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['lock_until'] = 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (time() < $_SESSION['lock_until']) {
        $mins = ceil(($_SESSION['lock_until'] - time()) / 60);
        $error = "Too many failed attempts. Try again in {$mins} minute(s).";
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_user'] = $admin['username'];
            $_SESSION['login_attempts'] = 0;
            $_SESSION['lock_until'] = 0;
            header('Location: index.php');
            exit;
        } else {
            $_SESSION['login_attempts']++;
            if ($_SESSION['login_attempts'] >= $maxAttempts) {
                $_SESSION['lock_until'] = time() + $lockSeconds;
                $error = 'Account locked for 15 minutes due to too many failed attempts.';
            } else {
                $left = $maxAttempts - $_SESSION['login_attempts'];
                $error = "Invalid username or password. ({$left} attempts left)";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Admin Login | The Dakshiini Cafe</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;min-height:100vh;display:grid;place-items:center;background:#F7EFDF;font-family:system-ui,-apple-system,sans-serif;color:#2A1D14;padding:20px}
  .card{width:100%;max-width:380px;background:#FFFBF3;border:1px solid #E4D3B8;border-radius:16px;padding:30px;box-shadow:0 16px 36px -20px #3b1e0a44}
  h1{margin:0 0 6px;font-size:1.5rem}
  p{margin:0 0 20px;color:#6B5A4C;font-size:.92rem}
  label{display:block;font-weight:600;font-size:.88rem;margin-bottom:6px}
  input{width:100%;padding:11px 12px;border:1px solid #E4D3B8;border-radius:10px;font-size:.98rem;margin-bottom:16px;background:#fff}
  input:focus{outline:2px solid #A6552A;border-color:transparent}
  button{width:100%;padding:12px;border:0;border-radius:999px;background:#A6552A;color:#fff;font-weight:700;font-size:1rem;cursor:pointer}
  button:hover{background:#7F3F16}
  .err{background:#FDECEC;color:#8E1C1C;border:1px solid #F5C2C2;padding:10px 12px;border-radius:8px;font-size:.88rem;margin-bottom:16px}
</style>
</head>
<body>
  <div class="card">
    <h1>The Dakshiini Cafe</h1>
    <p>Admin Dashboard Login</p>
    <?php if ($error): ?>
      <div class="err"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" autocomplete="off">
      <?= csrf_field() ?>
      <label for="username">Username</label>
      <input id="username" name="username" type="text" required>
      <label for="password">Password</label>
      <input id="password" name="password" type="password" required>
      <button type="submit">Sign In</button>
    </form>
  </div>
</body>
</html>
