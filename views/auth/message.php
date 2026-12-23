<?php ob_start(); ?>
<span class="eyebrow">Instabam account</span>
<h1 class="auth-title"><?= e($title) ?></h1>
<p class="auth-subtitle"><?= e($message) ?></p>
<?php if($title==='Check your inbox'): ?>
<a class="auth-button auth-link-button" href="verify.php">Enter verification code</a>
<p class="auth-switch">Didn’t receive a code? <a href="resend-verification.php">Send another code</a></p>
<?php else: ?><a class="auth-button auth-link-button" href="login.php">Go to sign in</a><?php endif; ?>
<?php $content=ob_get_clean();require __DIR__.'/layout.php'; ?>
