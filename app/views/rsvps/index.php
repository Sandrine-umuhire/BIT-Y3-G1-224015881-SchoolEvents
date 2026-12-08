<?php $labels = ['going' => 'Going', 'maybe' => 'Maybe', 'not_going' => 'Not going']; ?>
<div class="page-head">
  <h1>Student RSVPs</h1>
  <a class="btn btn-outline" href="<?= e(url('events/index')) ?>">Browse events</a>
</div>
<?php if (!$rsvps): ?>
  <p class="muted">There are no student RSVPs for your events yet.</p>
<?php else: ?>
<div class="table-wrap"><table>
  <thead><tr><th>Event</th><th>School</th><th>When</th><th>Student</th><th>Email</th><th>Status</th><th>Responded</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rsvps as $r): ?>
    <tr>
      <td><a href="<?= e(url('events/show', ['id' => $r['event_id']])) ?>"><?= e($r['event_title']) ?></a></td>
      <td><?= e($r['school_name']) ?></td>
      <td><?= e(format_date($r['event_date'])) ?></td>
      <td><?= e($r['username']) ?></td>
      <td><?= e($r['email']) ?></td>
      <td><span class="badge status-<?= e($r['status']) ?>"><?= e($labels[$r['status']]) ?></span></td>
      <td><?= e(date('d M Y H:i', strtotime($r['responded_at']))) ?></td>
      <td>
        <form method="post" action="<?= e(url('rsvps/delete')) ?>" class="inline" data-confirm="Remove this student's RSVP?">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['rsvp_id'] ?>">
          <button class="btn btn-small btn-danger" type="submit">Remove</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
