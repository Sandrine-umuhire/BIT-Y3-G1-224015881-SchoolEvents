<section class="home-hero">
  <div>
    <span class="chip">One platform for every school</span>
    <h1>Discover, manage, and participate in school events</h1>
    <p>
      <?= e(APP_NAME) ?> gives each school a simple way to register, publish events,
      update event details, and keep track of attendees. Students can browse upcoming
      activities and RSVP from one place.
    </p>
    <div class="actions">
      <a class="btn" href="<?= e(url('events/index')) ?>">Explore events</a>
      <?php if (!current_user()): ?>
        <a class="btn btn-outline" href="<?= e(url('auth/register')) ?>">Register</a>
      <?php elseif (current_user()['role'] === 'school'): ?>
        <a class="btn btn-outline" href="<?= e(url('events/create')) ?>">Create an event</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="hero-stats">
    <div class="stat"><strong><?= count($schools) ?></strong><span>Schools</span></div>
    <div class="stat"><strong><?= count($events) ?></strong><span>Events</span></div>
  </div>
</section>

<section class="home-section">
  <h2>How it works</h2>
  <div class="home-grid">
    <article class="card">
      <span class="chip">1</span>
      <h3>Register your school</h3>
      <p>Create a school account and add your school's name, location, and contact email.</p>
    </article>
    <article class="card">
      <span class="chip">2</span>
      <h3>Manage events</h3>
      <p>Publish event details, change schedules, and manage the events owned by your school.</p>
    </article>
    <article class="card">
      <span class="chip">3</span>
      <h3>Engage students</h3>
      <p>Students can discover activities, RSVP, update their response, and view their schedule.</p>
    </article>
  </div>
</section>

<section class="home-section">
  <div class="page-head">
    <h2>Featured events</h2>
    <a href="<?= e(url('events/index')) ?>">View all events</a>
  </div>
  <?php if ($events): ?>
    <div class="grid">
      <?php foreach (array_slice($events, 0, 3) as $event): ?>
        <article class="card event-card">
          <span class="chip"><?= e($event['school_name']) ?></span>
          <h3><a href="<?= e(url('events/show', ['id' => $event['event_id']])) ?>"><?= e($event['title']) ?></a></h3>
          <p class="meta">&#128197; <?= e(format_date($event['event_date'])) ?><br>&#128205; <?= e($event['venue']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="muted">No upcoming events are available yet.</p>
  <?php endif; ?>
</section>
