<?php
declare(strict_types=1);
require_once 'config/db.php';
require_once 'includes/auth.php';
require_login();

$stmt = $pdo->prepare('SELECT id, name, email, created_at FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: logout.php');
    exit;
}

$page_title = 'Profile';
require_once 'includes/header.php';
?>
<section class="card">
    <span class="badge">Authenticated</span>
    <h1><?= e($user['name']) ?></h1>
    <p><strong>Email:</strong> <?= e($user['email']) ?></p>
    <p><strong>Member since:</strong> <?= e($user['created_at']) ?></p>
</section>
<?php require_once 'includes/footer.php'; ?>
