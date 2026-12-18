<?php
$page_title = 'ResearchWebApp';
require_once 'includes/header.php';
?>
<section class="hero">
    <span class="badge">Security Research Prototype</span>
    <h1>Web Application Security Lab</h1>
    <p>Test SQL Injection and Cross-Site Scripting defenses in a controlled local environment.</p>
    <div class="actions">
        <a class="button" href="login.php">Open Login</a>
        <a class="button secondary" href="search.php">Test Search</a>
    </div>
</section>

<div class="grid">
    <article class="card">
        <h2>Login</h2>
        <p>Tests authentication and database interaction using prepared statements.</p>
    </article>
    <article class="card">
        <h2>Search</h2>
        <p>Provides a database input path for comparing vulnerable and hardened SQL handling.</p>
    </article>
    <article class="card">
        <h2>Comments</h2>
        <p>Useful for evaluating stored/reflected output handling and XSS defenses.</p>
    </article>
</div>

<div class="notice">
    <strong>Research note:</strong> The intentionally vulnerable routes are inside
    <code>/vulnerable/</code> and are intended for localhost testing only.
</div>
<?php require_once 'includes/footer.php'; ?>
