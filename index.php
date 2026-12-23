<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$appName = $config['app']['name'] ?? 'Instabam';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#faf9fc">
  <meta name="description" content="Instabam — a place for the moments, people, and stories worth sharing.">
  <title><?= e($appName) ?> — Your world, in the moment</title>
  <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
  <div class="page">
    <header class="topbar">
      <a class="brand" href="./" aria-label="Instabam home">
        <span class="brand-mark" aria-hidden="true">i.</span>
        <span><?= e($appName) ?></span>
      </a>
      <span class="top-note">A little more connection. A lot more you.</span>
    </header>

    <main class="hero">
      <section>
        <span class="eyebrow"><span aria-hidden="true">✦</span> A new social space</span>
        <h1>Your world.<br><span class="gradient-text">Your people.</span><br>Your moments.</h1>
        <p class="hero-copy">A space to share the little things, keep up with your people, and discover moments beyond your own feed. Welcome to Instabam.</p>
        <div class="features" aria-label="Planned features">
          <span class="feature">✧ Share moments</span>
          <span class="feature">♡ Find your people</span>
          <span class="feature">↗ Stay connected</span>
        </div>
      </section>

      <section class="preview-wrap" aria-label="Instabam feed preview">
        <div class="preview-glow"></div>
        <article class="preview">
          <header class="preview-head">
            <div class="preview-user">
              <span class="avatar">M</span>
              <span>mika.journals</span>
            </div>
            <span aria-hidden="true">•••</span>
          </header>
          <div class="post-art">
            <div class="art-card">
              <strong>little things</strong>
              <span>make a life feel big</span>
            </div>
          </div>
          <div class="preview-actions" aria-hidden="true"><span>♡</span><span>◯</span><span>↗</span><span style="margin-left:auto">♧</span></div>
          <p class="preview-caption"><strong>mika.journals</strong> collecting small reasons to smile. ✨</p>
        </article>
      </section>
    </main>

    <footer class="footer">© <?= date('Y') ?> Instabam · Made for moments worth keeping.</footer>
  </div>
</body>
</html>
