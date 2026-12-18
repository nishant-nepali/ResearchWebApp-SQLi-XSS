<?php
// INTENTIONALLY VULNERABLE — LOCAL SECURITY LAB ONLY.
// Demonstrates stored XSS caused by rendering database content without encoding.
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = $_POST['comment'] ?? '';
    // Lab simplification: fixed user ID 1.
    $stmt = $pdo->prepare('INSERT INTO comments (user_id, body) VALUES (1, ?)');
    $stmt->execute([$body]);
    header('Location: comments.php');
    exit;
}

$comments = $pdo->query(
    'SELECT comments.body, comments.created_at, users.name
     FROM comments JOIN users ON users.id = comments.user_id
     ORDER BY comments.id DESC LIMIT 50'
)->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Vulnerable Comments</title>
<link rel="stylesheet" href="../assets/css/style.css"></head><body>
<main class="container"><div class="form-card">
<h1>Baseline Comments (Vulnerable)</h1>
<p class="warning">For localhost research only. Comment output below is intentionally not HTML-encoded.</p>
<form method="post"><label>Comment<textarea name="comment"></textarea></label>
<button class="button">Post baseline comment</button></form>
</div>
<?php foreach ($comments as $c): ?>
<article class="card comment">
<strong><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></strong>
<small><?= htmlspecialchars($c['created_at'], ENT_QUOTES, 'UTF-8') ?></small>
<p><?= $c['body'] ?></p>
</article>
<?php endforeach; ?>
<a href="../index.php">Back</a></main></body></html>
