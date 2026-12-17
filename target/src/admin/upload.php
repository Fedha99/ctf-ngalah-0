<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_admin();
header('Content-Type: text/html; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('POST_REQUIRED');
}

$artifact = $_FILES['artifact'] ?? null;
if (!is_array($artifact) || ($artifact['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || ($artifact['size'] ?? 0) > 65536) {
    http_response_code(400);
    exit('UPLOAD_FAILED');
}

$name = basename((string) ($artifact['name'] ?? 'artifact.bin'));
$name = preg_replace('/[^A-Za-z0-9._-]/', '_', $name) ?: 'artifact.bin';
$storedName = 'lab_' . bin2hex(random_bytes(4)) . '_' . $name;
$destination = __DIR__ . '/../uploads/' . $storedName;
if (!move_uploaded_file((string) $artifact['tmp_name'], $destination)) {
    http_response_code(500);
    exit('UPLOAD_FAILED');
}
@chmod($destination, 0644);
?>
<!doctype html><html lang="en"><meta charset="utf-8"><title>Artifact accepted</title>
<link rel="stylesheet" href="/css/style.css"><body class="console-page"><main class="console-wrap"><section class="panel result-panel">
<p class="eyebrow">ARTIFACT INTAKE</p><h1>UPLOAD_OK</h1><p>Artifact stored in the target container.</p>
<p><a class="button primary" href="/uploads/<?= h($storedName) ?>">Open uploaded artifact</a></p>
<p><a href="/">Return to operations console</a></p></section></main></body></html>
