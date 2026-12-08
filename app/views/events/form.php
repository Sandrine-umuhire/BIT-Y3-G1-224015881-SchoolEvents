<section class="card narrow">
  <h1><?= $mode === 'create' ? 'New event' : 'Edit event' ?></h1>
  <form method="post" action="<?= e(url('events/' . $mode, $mode === 'edit' ? ['id' => $event['event_id']] : [])) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <label>School
      <select name="school_id" required>
        <option value="">-- choose --</option>
        <?php foreach ($schools as $s): ?>
          <option value="<?= (int)$s['school_id'] ?>" <?= (int)$event['school_id'] === (int)$s['school_id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['school_id'])): ?><small class="error"><?= e($errors['school_id']) ?></small><?php endif; ?>
    </label>
    <label>Title
      <input type="text" name="title" value="<?= e($event['title']) ?>" required minlength="3" maxlength="150">
      <?php if (isset($errors['title'])): ?><small class="error"><?= e($errors['title']) ?></small><?php endif; ?>
    </label>
    <label>Date &amp; time
      <input type="datetime-local" name="event_date" value="<?= e($event['event_date']) ?>" required>
      <?php if (isset($errors['event_date'])): ?><small class="error"><?= e($errors['event_date']) ?></small><?php endif; ?>
    </label>
    <label>Venue
      <input type="text" name="venue" value="<?= e($event['venue']) ?>" required maxlength="120">
      <?php if (isset($errors['venue'])): ?><small class="error"><?= e($errors['venue']) ?></small><?php endif; ?>
    </label>
    <label>Description
      <textarea name="description" rows="5" required minlength="10"><?= e($event['description']) ?></textarea>
      <?php if (isset($errors['description'])): ?><small class="error"><?= e($errors['description']) ?></small><?php endif; ?>
    </label>
    <div class="actions">
      <button class="btn" type="submit">Save</button>
      <a class="btn btn-outline" href="<?= e(url('events/index')) ?>">Cancel</a>
    </div>
  </form>
</section>
