<?php ob_start(); ?>
<span class="eyebrow">Instabam account</span>
<h1 class="auth-title">Get a new code</h1>
<p class="auth-subtitle">Already registered but your code never arrived? Enter your email and we’ll send a fresh six-digit code.</p>
<?php if($errors): ?><div class="alert" role="alert"><?php foreach($errors as $item): ?><p><?= e($item) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="post" action="resend-verification.php" class="auth-form">
<input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
<label>Email address<input type="email" name="email" autocomplete="email" value="<?= e($email) ?>" required></label>
<button class="auth-button" type="submit">Send a new code</button>
</form>
<p class="auth-switch"><a href="login.php">Back to sign in</a></p>
<?php $content=ob_get_clean();require __DIR__.'/layout.php'; ?>
