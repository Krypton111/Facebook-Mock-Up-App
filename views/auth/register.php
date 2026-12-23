<?php ob_start(); ?><span class="eyebrow">Join the community</span><h1 class="auth-title">Create your account</h1><p class="auth-subtitle">Your people and your moments are waiting.</p>
<?php if($errors): ?><div class="alert" role="alert"><?php foreach($errors as $item): ?><p><?= e($item) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="post" action="register.php" class="auth-form"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
<label>Display name<input name="display_name" maxlength="80" autocomplete="name" value="<?= e($old['display_name']) ?>" required></label>
<label>Username<input name="username" maxlength="30" autocomplete="username" value="<?= e($old['username']) ?>" pattern="[A-Za-z0-9._]{3,30}" required></label>
<label>Email address<input type="email" name="email" autocomplete="email" value="<?= e($old['email']) ?>" required></label>
<label>Password<input type="password" name="password" minlength="8" autocomplete="new-password" required></label>
<label>Confirm password<input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required></label>
<button class="auth-button" type="submit">Create account</button></form><p class="auth-switch">Already have an account? <a href="login.php">Sign in</a></p>
<?php $content=ob_get_clean();require __DIR__.'/layout.php'; ?>
