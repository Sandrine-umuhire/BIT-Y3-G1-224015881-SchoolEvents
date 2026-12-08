<section class="card narrow">
  <h1>My profile</h1>
  <p class="muted">Role: <span class="badge"><?= e($me['role']) ?></span> &middot; Member since <?= e(date('d M Y', strtotime($me['created_at']))) ?></p>
  <form method="post" action="<?= e(url('auth/profile')) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <label>Username
      <input type="text" name="username" value="<?= e($_POST['username'] ?? $me['username']) ?>" required pattern="[A-Za-z0-9_]{3,50}">
      <?php if (isset($errors['username'])): ?><small class="error"><?= e($errors['username']) ?></small><?php endif; ?>
    </label>
    <label>Email
      <input type="email" name="email" value="<?= e($_POST['email'] ?? $me['email']) ?>" required>
      <?php if (isset($errors['email'])): ?><small class="error"><?= e($errors['email']) ?></small><?php endif; ?>
    </label>
    <label>New password (leave blank to keep current)
      <input type="password" name="password" minlength="8">
      <?php if (isset($errors['password'])): ?><small class="error"><?= e($errors['password']) ?></small><?php endif; ?>
    </label>
    <button class="btn" type="submit">Save changes</button>
  </form>

  <hr>
  <h2>Delete account</h2>
  <p class="muted">This permanently deletes your account and cannot be undone.</p>
  <form method="post" action="<?= e(url('auth/delete')) ?>" class="inline" data-confirm="Delete your account permanently?">
    <?= csrf_field() ?>
    <button class="btn btn-small btn-danger" type="submit">Delete my account</button>
  </form>
</section>
