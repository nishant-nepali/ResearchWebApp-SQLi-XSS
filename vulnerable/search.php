<?php
// INTENTIONALLY VULNERABLE — LOCAL SECURITY LAB ONLY.
require_once '../config/db.php';

$q = $_GET['q'] ?? '';
$rows = [];
$error = '';

if ($q !== '') {
    // DO NOT use this pattern in production.
    $sql = "SELECT id, name, email FROM users WHERE name LIKE '%$q%' OR email LIKE '%$q%' LIMIT 20";
    try {
        $rows = $pdo->query($sql)->fetchAll();
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Vulnerable Search</title>
<link rel="stylesheet" href="../assets/css/style.css"></head><body>
<main class="container"><div class="form-card">
<h1>Baseline Search (Vulnerable)</h1>
<p class="warning">For localhost research only.</p>
<form method="get"><label>Search<input name="q" value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>"></label>
<button class="button">Search</button></form>
<?php if ($error): ?><div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php foreach ($rows as $r): ?><p><strong><?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?></strong> — <?= htmlspecialchars($r['email'], ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
<a href="../index.php">Back</a>
</div></main></body></html>
