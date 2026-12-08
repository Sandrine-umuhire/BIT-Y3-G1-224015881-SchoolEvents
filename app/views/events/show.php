<?php $labels = ['going' => 'Going', 'maybe' => 'Maybe', 'not_going' => 'Not going']; ?>
<article class="card">
  <span class="chip"><?= e($event['school_name']) ?></span>
  <h1><?= e($event['title']) ?></h1>
  <p class="meta">&#128197; <?= e(format_date($event['event_date'])) ?> &nbsp; &#128205; <?= e($event['venue']) ?></p>
  <p><?= nl2br(e($event['description'])) ?></p>

  <h2>RSVP</h2>
  <?php if (can_rsvp()): ?>
    <div class="rsvp-box" data-event="<?= (int)$event['event_id'] ?>">
      <?php foreach ($labels as $val => $label): ?>
        <form method="post" action="<?= e(url('rsvps/save')) ?>" class="inline">
          <?= csrf_field() ?>
          <input type="hidden" name="event_id" value="<?= (int)$event['event_id'] ?>">
          <input type="hidden" name="status" value="<?= e($val) ?>">
          <button type="submit" class="btn rsvp-btn <?= ($myRsvp['status'] ?? '') === $val ? 'active' : 'btn-outline' ?>"
                  data-status="<?= e($val) ?>"><?= e($label) ?></button>
        </form>
      <?php endforeach; ?>
    </div>
    <p id="rsvpMsg" class="muted" role="status"></p>
  <?php elseif (current_user()): ?>
    <p class="muted">Only student accounts can RSVP. Log in with a student account to respond.</p>
  <?php else: ?>
    <p><a href="<?= e(url('auth/login')) ?>">Log in</a> to RSVP.</p>
  <?php endif; ?>

  <p class="muted" id="rsvpCounts">
    <strong id="cGoing"><?= (int)$counts['going'] ?></strong> going &middot;
    <strong id="cMaybe"><?= (int)$counts['maybe'] ?></strong> maybe &middot;
    <strong id="cNot"><?= (int)$counts['not_going'] ?></strong> not going
  </p>

  <?php if (can_manage_event($event)): ?>
    <div class="actions">
      <a class="btn btn-outline" href="<?= e(url('events/edit', ['id' => $event['event_id']])) ?>">Edit</a>
      <form method="post" action="<?= e(url('events/delete')) ?>" class="inline" data-confirm="Delete this event and all its RSVPs?">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$event['event_id'] ?>">
        <button class="btn btn-danger" type="submit">Delete</button>
      </form>
    </div>

    <h2>Attendees</h2>
    <?php if ($attendees): ?>
      <div class="table-wrap"><table>
        <thead><tr><th>Student</th><th>Email</th><th>Status</th><th>Responded</th></tr></thead>
        <tbody>
        <?php foreach ($attendees as $a): ?>
          <tr>
            <td><?= e($a['username']) ?></td>
            <td><?= e($a['email']) ?></td>
            <td><span class="badge status-<?= e($a['status']) ?>"><?= e($labels[$a['status']]) ?></span></td>
            <td><?= e(date('d M Y H:i', strtotime($a['responded_at']))) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php else: ?><p class="muted">No RSVPs yet.</p><?php endif; ?>
  <?php endif; ?>
</article>
