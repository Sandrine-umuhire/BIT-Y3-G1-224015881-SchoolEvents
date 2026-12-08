<section class="card narrow">
  <h1><?= $mode === 'create' ? 'New school' : 'Edit school' ?></h1>
  <form method="post" action="<?= e(url('schools/' . $mode, $mode === 'edit' ? ['id' => $school['school_id']] : [])) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <label>Name
      <input type="text" name="name" value="<?= e($school['name']) ?>" required minlength="3" maxlength="120">
      <?php if (isset($errors['name'])): ?><small class="error"><?= e($errors['name']) ?></small><?php endif; ?>
    </label>
    <label>Location
      <input type="text" name="location" value="<?= e($school['location']) ?>" required maxlength="120">
      <?php if (isset($errors['location'])): ?><small class="error"><?= e($errors['location']) ?></small><?php endif; ?>
    </label>
    <label>Contact email
      <input type="email" name="contact_email" value="<?= e($school['contact_email']) ?>" required>
      <?php if (isset($errors['contact_email'])): ?><small class="error"><?= e($errors['contact_email']) ?></small><?php endif; ?>
    </label>
    <div class="actions">
      <button class="btn" type="submit">Save</button>
      <a class="btn btn-outline" href="<?= e(url('schools/index')) ?>">Cancel</a>
    </div>
  </form>
</section>
