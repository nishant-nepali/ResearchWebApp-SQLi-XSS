<?php
// INTENTIONALLY VULNERABLE — LOCAL SECURITY LAB ONLY.
// Demonstrates SQL query construction from user-controlled input.
require_once '../config/db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // DO NOT use this pattern in production.
    $sql = "SELECT id, name, email FROM users WHERE email = '$email' AND password_hash = '$password' LIMIT 1";
    try {
        $user = $pdo->query($sql)->fetch();
        $message = $user ? 'Baseline login accepted a matching record.' : 'Baseline login rejected the credentials.';
    } catch (PDOException $e) {
        $message = 'Database error: ' . $e->getMessage();
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Vulnerable Login</title>
<link rel="stylesheet" href="../assets/css/style.css"></head><body>
<main class="container"><div class="form-card">
<h1>Baseline Login (Vulnerable)</h1>
<p class="warning">For localhost research only. This page intentionally builds SQL from input.</p>
<form method="post">
<label>Email<input name="email"></label>
<label>Password<input name="password" type="password"></label>
<button class="button" type="submit">Test baseline</button>
</form>
<p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<a href="../index.php">Back to secure application</a>
</div></main></body></html>
