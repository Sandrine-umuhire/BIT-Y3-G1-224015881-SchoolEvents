<section class="card narrow">
  <h1>Login</h1>
  <?php if (isset($errors['login'])): ?><div class="alert alert-error"><?= e($errors['login']) ?></div><?php endif; ?>
  <form method="post" action="<?= e(url('auth/login')) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <label>Username
      <input type="text" name="username" value="<?= old('username') ?>" required autofocus>
    </label>
    <label>Password
      <input type="password" name="password" required>
    </label>
    <button class="btn" type="submit">Login</button>
  </form>
  <p class="muted">No account? <a href="<?= e(url('auth/register')) ?>">Register here</a>.</p>
</section>
