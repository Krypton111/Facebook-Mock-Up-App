<?php ob_start(); ?>
<span class="eyebrow">One last little step</span>
<h1 class="auth-title">Verify your email</h1>
<p class="auth-subtitle">Enter the six-digit code we sent to your inbox. It expires in 10 minutes.</p>
<?php if($errors): ?><div class="alert" role="alert"><?php foreach($errors as $item): ?><p><?= e($item) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="post" action="verify.php" class="auth-form otp-form">
<input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
<label>Email address<input type="email" name="email" autocomplete="email" value="<?= e($email) ?>" required></label>
<label>Six-digit verification code<input class="otp-input" type="text" name="otp" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" minlength="6" autocomplete="one-time-code" placeholder="000000" required></label>
<button class="auth-button" type="submit">Verify email</button>
</form>
<p class="auth-switch">Already verified? <a href="login.php">Sign in</a></p>
<?php $content=ob_get_clean();require __DIR__.'/layout.php'; ?>
