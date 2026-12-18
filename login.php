<?php
declare(strict_types=1);
require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'includes/csrf.php';

if (is_logged_in()) {
    header('Location: profile.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid request token.';
    } else {
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $error = 'Enter a valid email and password.';
        } else {
            $stmt = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$user['id'];
                $_SESSION['user_name'] = $user['name'];
                header('Location: profile.php');
                exit;
            }

            $error = 'Invalid email or password.';
        }
    }
}

$page_title = 'Login';
require_once 'includes/header.php';
?>
<div class="form-card">
    <h1>Login</h1>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Email
            <input type="email" name="email" required autocomplete="username">
        </label>
        <label>Password
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        <button class="button" type="submit">Sign in</button>
    </form>
    <p class="muted">Demo: student@example.com / password123</p>
</div>
<?php require_once 'includes/footer.php'; ?>
