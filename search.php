<?php
declare(strict_types=1);
require_once 'config/db.php';

$q = trim((string)($_GET['q'] ?? ''));
$results = [];

if ($q !== '') {
    $stmt = $pdo->prepare(
        "SELECT id, name, email FROM users
         WHERE name LIKE ? OR email LIKE ?
         ORDER BY name LIMIT 20"
    );
    $term = '%' . $q . '%';
    $stmt->execute([$term, $term]);
    $results = $stmt->fetchAll();
}

$page_title = 'Search';
require_once 'includes/header.php';
?>
<div class="form-card">
    <h1>Search Users</h1>
    <form method="get">
        <label>Search term
            <input name="q" value="<?= e($q) ?>" placeholder="e.g. student">
        </label>
        <button class="button" type="submit">Search</button>
    </form>
</div>

<?php if ($q !== ''): ?>
<section class="card">
    <h2>Results for: <?= e($q) ?></h2>
    <?php if (!$results): ?>
        <p>No matching users.</p>
    <?php else: ?>
        <ul class="results">
        <?php foreach ($results as $row): ?>
            <li><strong><?= e($row['name']) ?></strong> — <?= e($row['email']) ?></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
