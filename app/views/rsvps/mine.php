<?php $labels = ['going' => 'Going', 'maybe' => 'Maybe', 'not_going' => 'Not going']; ?>
<h1>My schedule</h1>
<?php if (!$rsvps): ?>
  <p class="muted">You have not responded to any event yet. <a href="<?= e(url('events/index')) ?>">Browse events</a>.</p>
<?php else: ?>
<div class="table-wrap"><table>
  <thead><tr><th>Event</th><th>School</th><th>When</th><th>Venue</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rsvps as $r): ?>
    <tr>
      <td><a href="<?= e(url('events/show', ['id' => $r['event_id']])) ?>"><?= e($r['title']) ?></a></td>
      <td><?= e($r['school_name']) ?></td>
      <td><?= e(format_date($r['event_date'])) ?></td>
      <td><?= e($r['venue']) ?></td>
      <td>
        <form method="post" action="<?= e(url('rsvps/save')) ?>" class="inline">
          <?= csrf_field() ?>
          <input type="hidden" name="event_id" value="<?= (int)$r['event_id'] ?>">
          <input type="hidden" name="back" value="mine">
          <select name="status" onchange="this.form.submit()" aria-label="Change status">
            <?php foreach ($labels as $val => $label): ?>
              <option value="<?= e($val) ?>" <?= $r['status'] === $val ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
      </td>
      <td>
        <form method="post" action="<?= e(url('rsvps/delete')) ?>" class="inline" data-confirm="Remove this RSVP?">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['rsvp_id'] ?>">
          <button class="btn btn-small btn-danger" type="submit">Cancel</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
