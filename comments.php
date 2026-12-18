<?php
declare(strict_types=1);
require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'includes/csrf.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid request token.';
    } else {
        $comment = trim((string)($_POST['comment'] ?? ''));
        if ($comment === '' || mb_strlen($comment) > 1000) {
            $error = 'Comment must contain 1–1000 characters.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO comments (user_id, body) VALUES (?, ?)');
            $stmt->execute([$_SESSION['user_id'], $comment]);
            header('Location: comments.php');
            exit;
        }
    }
}

$stmt = $pdo->query(
    'SELECT comments.body, comments.created_at, users.name
     FROM comments JOIN users ON users.id = comments.user_id
     ORDER BY comments.id DESC LIMIT 50'
);
$comments = $stmt->fetchAll();

$page_title = 'Comments';
require_once 'includes/header.php';
?>
<div class="form-card">
    <h1>Comments</h1>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Your comment
            <textarea name="comment" maxlength="1000" required></textarea>
        </label>
        <button class="button" type="submit">Post comment</button>
    </form>
</div>

<section class="comments">
<?php foreach ($comments as $comment): ?>
    <article class="comment card">
        <strong><?= e($comment['name']) ?></strong>
        <small><?= e($comment['created_at']) ?></small>
        <p><?= nl2br(e($comment['body'])) ?></p>
    </article>
<?php endforeach; ?>
</section>
<?php require_once 'includes/footer.php'; ?>
