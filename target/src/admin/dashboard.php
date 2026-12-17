<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$events = [
    ['time' => '09:14:02', 'kind' => 'NOTICE', 'text' => 'Anonymous FTP review requested'],
    ['time' => '09:16:31', 'kind' => 'AUTH', 'text' => 'Admin session established'],
    ['time' => '09:19:08', 'kind' => 'UPLOAD', 'text' => 'Training artifact channel ready'],
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#11151a">
  <title>Operations Dashboard | Prince Pentest Lab</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body class="console-page">
  <header class="topbar">
    <a class="brand" href="/" aria-label="Prince Lab home"><span class="brand-mark">P</span><span>PRINCE / SECURITY OPERATIONS</span></a>
    <div class="top-status"><span class="status-dot">TARGET ONLINE</span><span>SESSION: <?= h((string) ($_SESSION['username'] ?? 'operator')) ?></span><a href="/?logout=1">LOG OUT</a></div>
  </header>
  <main class="console-wrap">
    <div class="page-heading"><div><p class="eyebrow">CAMPAIGN 001 / INTERNAL REVIEW</p><h1>Admin dashboard</h1><p class="muted">Industrial control network · training target · <span class="marker">AUTH_OK</span></p></div><span class="pill">ACCESS GRANTED</span></div>
    <section class="metrics" aria-label="Target status">
      <article class="metric"><span>WEB NODE</span><strong><?= h(gethostname() ?: 'target') ?></strong><small>Apache / PHP <?= h(PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION) ?></small></article>
      <article class="metric"><span>WORKER IDENTITY</span><strong>www-data</strong><small>Restricted service account</small></article>
      <article class="metric"><span>REVIEW QUEUE</span><strong>03</strong><small>Items awaiting audit</small></article>
    </section>
    <div class="dashboard-grid">
      <section class="panel notices"><div class="panel-head"><div><p class="eyebrow">01 / BULLETINS</p><h2>Administrative notices</h2></div><span class="status-dot">LIVE</span></div>
        <article class="notice"><span class="notice-code">SEC-014</span><div><h3>Credential audit outstanding</h3><p>Review the administrative passphrase and report weak authentication controls.</p></div></article>
        <article class="notice"><span class="notice-code">OPS-008</span><div><h3>Artifact intake enabled</h3><p>Upload Center is available for authenticated operators during this exercise.</p></div></article>
      </section>
      <section class="panel history"><div class="panel-head"><div><p class="eyebrow">02 / EVENT LOG</p><h2>Activity history</h2></div><span class="muted">LOCAL</span></div>
        <ol class="event-list"><?php foreach ($events as $event): ?><li><time><?= h($event['time']) ?></time><span class="event-kind"><?= h($event['kind']) ?></span><span><?= h($event['text']) ?></span></li><?php endforeach; ?></ol>
        <p class="small muted">Training log view; events are illustrative and reset with the target.</p>
      </section>
      <section class="panel upload-panel" id="upload-center"><div class="panel-head"><div><p class="eyebrow">03 / ARTIFACT INTAKE</p><h2>Upload Center</h2></div><span class="pill warn">LAB ONLY</span></div>
        <p>Submit a small training artifact to the target for the authorized exercise. Files are stored under <code>/uploads/</code>.</p>
        <form class="upload-form" action="/admin/upload.php" method="post" enctype="multipart/form-data">
          <label for="artifact">Select artifact</label><input id="artifact" name="artifact" type="file" required>
          <button class="button primary" type="submit">Submit artifact</button>
        </form>
        <p class="small muted">Upload endpoint intentionally lacks file-type validation for this isolated campaign.</p>
      </section>
    </div>
    <footer class="console-footer">ISOLATED DOCKER TARGET <span>·</span> <?= h(date('Y-m-d H:i:s')) ?> <a href="/secret_dir/ops-readme.txt">Operations memo</a></footer>
  </main>
  <script src="/script/script.js" defer></script>
</body>
</html>
