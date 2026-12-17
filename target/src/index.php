<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['logout'])) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    header('Location: /');
    exit;
}

$authFailed = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $credentials = require '/var/www/private/admin_credentials.php';
    $username = (string) ($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $valid = is_array($credentials)
        && isset($credentials['username'], $credentials['password_hash'])
        && hash_equals((string) $credentials['username'], $username)
        && password_verify($password, (string) $credentials['password_hash']);

    if ($valid) {
        session_regenerate_id(true);
        $_SESSION['is_admin'] = true;
        $_SESSION['username'] = $username;
        require __DIR__ . '/admin/dashboard.php';
        exit;
    }
    $authFailed = true;
    http_response_code(401);
}

if (is_admin()) {
    require __DIR__ . '/admin/dashboard.php';
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#11151a">
  <title>Prince Pentest Lab | Operations Access</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body class="login-page">
  <main class="login-shell">
    <header class="brand-row"><span class="brand-mark">P</span><span>PRINCE / SECURITY OPERATIONS</span><span class="status-dot">LOCAL LAB</span></header>
    <section class="login-card">
      <p class="eyebrow">CAMPAIGN 001 / ACCESS CONTROL</p>
      <h1>Operations console</h1>
      <p class="muted">Authorized training environment. Sign in with the audit account.</p>
      <?php if ($authFailed): ?><p class="alert" role="status">AUTH_FAILED — credentials were not accepted.</p><?php endif; ?>
      <form method="post" action="/" autocomplete="off">
        <label for="username">Operator ID</label>
        <input id="username" name="username" required autocomplete="username">
        <label for="password">Passphrase</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">
        <button class="button primary" type="submit">Authenticate</button>
      </form>
      <p class="login-foot">HTTP POST · Session protected · <a href="/secret_dir/ops-readme.txt">Public operations memo</a></p>
    </section>
    <footer>TRAINING NODE <span><?= h(gethostname() ?: 'target') ?></span> · APACHE / PHP</footer>
  </main>
  <script src="/script/script.js" defer></script>
</body>
</html>
