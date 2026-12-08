<section class="card narrow">
  <h1>Edit user</h1>
  <form method="post" action="<?= e(url('users/edit', ['id' => $user['user_id']])) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <label>Username
      <input type="text" name="username" value="<?= e($user['username'] ?? '') ?>" required pattern="[A-Za-z0-9_]{3,50}">
      <?php if (isset($errors['username'])): ?><small class="error"><?= e($errors['username']) ?></small><?php endif; ?>
    </label>
    <label>Email
      <input type="email" name="email" value="<?= e($user['email'] ?? '') ?>" required>
      <?php if (isset($errors['email'])): ?><small class="error"><?= e($errors['email']) ?></small><?php endif; ?>
    </label>
    <label>Role
      <select name="role">
        <?php foreach (['admin', 'school', 'student'] as $r): ?>
          <option value="<?= e($r) ?>" <?= ($user['role'] ?? '') === $r ? 'selected' : '' ?>><?= e($r) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['role'])): ?><small class="error"><?= e($errors['role']) ?></small><?php endif; ?>
    </label>
    <label>School (required for school accounts)
      <select name="school_id">
        <option value="0">-- no school --</option>
        <?php foreach ($schools as $school): ?>
          <option value="<?= (int)$school['school_id'] ?>" <?= (int)($user['school_id'] ?? 0) === (int)$school['school_id'] ? 'selected' : '' ?>><?= e($school['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['school_id'])): ?><small class="error"><?= e($errors['school_id']) ?></small><?php endif; ?>
    </label>
    <div class="actions">
      <button class="btn" type="submit">Save</button>
      <a class="btn btn-outline" href="<?= e(url('users/index')) ?>">Cancel</a>
    </div>
  </form>

</section>
