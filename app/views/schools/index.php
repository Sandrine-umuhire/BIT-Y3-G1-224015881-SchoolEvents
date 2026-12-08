<div class="page-head">
  <h1>Schools</h1>
  <?php if (current_user() && current_user()['role'] === 'admin'): ?><a class="btn" href="<?= e(url('schools/create')) ?>">+ New school</a><?php endif; ?>
</div>
<div class="table-wrap"><table>
  <thead><tr><th>Name</th><th>Location</th><th>Contact</th><th>Events</th><?php if (can_manage()): ?><th>Actions</th><?php endif; ?></tr></thead>
  <tbody>
  <?php foreach ($schools as $s): ?>
    <tr>
      <td><a href="<?= e(url('events/index', ['school' => $s['school_id']])) ?>"><?= e($s['name']) ?></a></td>
      <td><?= e($s['location']) ?></td>
      <td><?= e($s['contact_email']) ?></td>
      <td><?= (int)$s['event_count'] ?></td>
      <?php if (can_manage() && (current_user()['role'] === 'admin' || (int)(current_school_id() ?? 0) === (int)$s['school_id'])): ?>
      <td class="actions">
        <a class="btn btn-small btn-outline" href="<?= e(url('schools/edit', ['id' => $s['school_id']])) ?>">Edit</a>
        <?php if (current_user()['role'] === 'admin'): ?>
        <form method="post" action="<?= e(url('schools/delete')) ?>" class="inline" data-confirm="Delete this school and all its events?">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['school_id'] ?>">
          <button class="btn btn-small btn-danger" type="submit">Delete</button>
        </form>
        <?php endif; ?>
      </td>
      <?php endif; ?>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
