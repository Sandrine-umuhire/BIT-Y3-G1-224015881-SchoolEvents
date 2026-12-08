<div class="page-head">
  <h1>Upcoming events</h1>
  <?php if (can_manage()): ?>
    <a class="btn" href="<?= e(url('events/create')) ?>">+ New event</a>
  <?php endif; ?>
</div>

<form class="filters" method="get" action="index.php" id="searchForm">
  <input type="hidden" name="r" value="events/index">
  <input type="search" name="q" id="searchBox" placeholder="Search events (live)..." value="<?= e($q) ?>">
  <select name="school" id="schoolFilter">
    <option value="0">All schools</option>
    <?php foreach ($schools as $s): ?>
      <option value="<?= (int)$s['school_id'] ?>" <?= $school === (int)$s['school_id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <noscript><button class="btn" type="submit">Search</button></noscript>
</form>

<div class="grid" id="eventGrid">
  <?php foreach ($events as $ev): ?>
    <article class="card event-card">
      <span class="chip"><?= e($ev['school_name']) ?></span>
      <h3><a href="<?= e(url('events/show', ['id' => $ev['event_id']])) ?>"><?= e($ev['title']) ?></a></h3>
      <p class="meta">&#128197; <?= e(format_date($ev['event_date'])) ?><br>&#128205; <?= e($ev['venue']) ?></p>
      <p><?= e(mb_strimwidth($ev['description'], 0, 120, '...')) ?></p>
      <p class="muted"><?= (int)$ev['going_count'] ?> going</p>
    </article>
  <?php endforeach; ?>
</div>
<p id="emptyMsg" class="muted" <?= $events ? 'hidden' : '' ?>>No events found.</p>
