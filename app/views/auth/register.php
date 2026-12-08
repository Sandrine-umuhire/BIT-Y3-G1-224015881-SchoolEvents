<section class="card narrow">
  <h1>Create an account</h1>
  <form method="post" action="<?= e(url('auth/register')) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <label>Account type
      <select name="account_type" id="accountType" required>
        <option value="student" <?= old('account_type', 'student') === 'student' ? 'selected' : '' ?>>Student</option>
        <option value="school" <?= old('account_type') === 'school' ? 'selected' : '' ?>>School</option>
      </select>
      <?php if (isset($errors['account_type'])): ?><small class="error"><?= e($errors['account_type']) ?></small><?php endif; ?>
    </label>
    <div id="schoolFields" style="<?= old('account_type') === 'school' ? '' : 'display:none' ?>">
      <label>School name
        <input type="text" name="school_name" value="<?= old('school_name') ?>" maxlength="120">
        <?php if (isset($errors['school_name'])): ?><small class="error"><?= e($errors['school_name']) ?></small><?php endif; ?>
      </label>
      <label>School location
        <input type="text" name="school_location" value="<?= old('school_location') ?>" maxlength="120">
        <?php if (isset($errors['school_location'])): ?><small class="error"><?= e($errors['school_location']) ?></small><?php endif; ?>
      </label>
      <label>School email
        <input type="email" name="school_email" value="<?= old('school_email') ?>" maxlength="100">
        <?php if (isset($errors['school_email'])): ?><small class="error"><?= e($errors['school_email']) ?></small><?php endif; ?>
      </label>
    </div>
    <label>Username
      <input type="text" name="username" value="<?= old('username') ?>" required minlength="3" maxlength="50" pattern="[A-Za-z0-9_]{3,50}">
      <?php if (isset($errors['username'])): ?><small class="error"><?= e($errors['username']) ?></small><?php endif; ?>
    </label>
    <label>Email
      <input type="email" name="email" value="<?= old('email') ?>" required maxlength="100">
      <?php if (isset($errors['email'])): ?><small class="error"><?= e($errors['email']) ?></small><?php endif; ?>
    </label>
    <label>Password
      <input type="password" name="password" required minlength="8">
      <small class="muted">At least 8 characters with a letter and a number.</small>
      <?php if (isset($errors['password'])): ?><small class="error"><?= e($errors['password']) ?></small><?php endif; ?>
    </label>
    <label>Confirm password
      <input type="password" name="confirm" required data-match="password">
      <?php if (isset($errors['confirm'])): ?><small class="error"><?= e($errors['confirm']) ?></small><?php endif; ?>
    </label>
    <button class="btn" type="submit">Register</button>
  </form>
  <p class="muted">Already registered? <a href="<?= e(url('auth/login')) ?>">Login</a>.</p>
</section>
