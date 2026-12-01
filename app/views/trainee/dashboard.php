<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
/**
 * @var array  $trainee    Logged-in trainee (includes trainees_name, tier_name)
 * @var int    $openCount  Courses the trainee can still enroll in
 * @var array  $enrolled   Registered courses
 * @var int    $toSubmit   Answers still to upload
 * @var string $nextClass  Next upcoming class, e.g. "Monday 11:00"
 */
$base = '../'; $pageTitle = 'Trainee Dashboard'; $active = 'dashboard';
trainee_header($pageTitle, $active, $base);
?>
<div class="page-head">
  <p>Welcome back. Next class: <strong><?= e($nextClass) ?></strong>.</p>
</div>

<div class="stat-grid">
  <div class="stat"><?= icon('layers') ?><div><b><?= e($trainee['tier_name']) ?></b><span>Your level</span></div></div>
  <div class="stat"><?= icon('book') ?><div><b><?= (int) $openCount ?></b><span>Open courses</span></div></div>
  <div class="stat"><?= icon('check') ?><div><b><?= count($enrolled) ?></b><span>Enrolled courses</span></div></div>
  <div class="stat"><?= icon('edit') ?><div><b><?= (int) $toSubmit ?></b><span>Answers to submit</span></div></div>
</div>

<div class="two-col">
  <section class="card">
    <h2>Quick actions</h2>
    <div class="quick">
      <a class="btn btn-navy btn-sm" href="<?= BASE_URL ?>/trainee/courses"><?= icon('book') ?> Available courses</a>
      <a class="btn btn-navy btn-sm" href="<?= BASE_URL ?>/trainee/answers"><?= icon('edit') ?> Submit answers</a>
      <a class="btn btn-ghost btn-sm" href="<?= BASE_URL ?>/trainee/timetable">My timetable</a>
      <a class="btn btn-ghost btn-sm" href="<?= BASE_URL ?>/trainee/transcript">Transcript</a>
    </div>
  </section>

  <section class="card">
    <h2>My classes</h2>
    <div class="table-wrap" style="border:0">
      <table style="min-width:0">
        <tbody>
        <?php foreach (array_slice($enrolled, 0, 5) as $c): ?>
          <tr>
            <td><strong><?= e($c['module_code']) ?></strong> <?= e($c['module_name']) ?></td>
            <td><span class="badge"><?= e(substr($c['day_of_week'], 0, 3) . ' ' . time_range($c['start_time'], $c['end_time'])) ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$enrolled): ?>
          <tr><td><div class="empty"><b>No classes yet</b>Enroll in a course to see it here.</div></td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
<?php trainee_footer($base); ?>