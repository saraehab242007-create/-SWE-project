<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$pageTitle = 'Instructor Dashboard'; $active = 'dashboard';
$fullName = trim($instructor['title'] . ' ' . $instructor['first_name'] . ' ' . $instructor['last_name']);
instructor_header($pageTitle, $active);
?>
<div class="page-head">
  <p>Welcome back, <?= e($fullName) ?>. <?= max(0, (int) $pending) ?> submission(s) waiting to be graded.</p>
</div>

<div class="stat-grid">
  <div class="stat"><?= icon('book') ?><div><b><?= count($courses) ?></b><span>Assigned courses</span></div></div>
  <div class="stat"><?= icon('users') ?><div><b><?= (int) $traineeCount ?></b><span>Trainees</span></div></div>
  <div class="stat"><?= icon('edit') ?><div><b><?= (int) $withQuestion ?> / <?= count($courses) ?></b><span>Questions added</span></div></div>
  <div class="stat"><?= icon('check') ?><div><b><?= max(0, (int) $pending) ?></b><span>Pending grading</span></div></div>
</div>

<section class="card">
  <h2>My courses</h2>
  <div class="table-wrap" style="border:0">
    <table>
      <thead>
        <tr><th>Course</th><th>Code</th><th>Tier</th><th>Schedule</th><th>Room</th><th>Trainees</th><th><span class="sr-only">Actions</span></th></tr>
      </thead>
      <tbody>
      <?php foreach ($courses as $c): ?>
        <tr>
          <td><strong><?= e($c['module_name']) ?></strong></td>
          <td><?= e($c['module_code']) ?></td>
          <td><span class="badge gold"><?= e($c['tier_name']) ?></span></td>
          <td><?= e($c['day_of_week'] . ' ' . time_range($c['start_time'], $c['end_time'])) ?></td>
          <td><?= e($c['room_name'] ?? '') ?></td>
          <td><?= (int) $c['trainee_count'] ?></td>
          <td class="actions">
            <a class="btn btn-navy btn-sm" href="<?= BASE_URL ?>/instructor/question?course=<?= (int) $c['offering_id'] ?>">Question</a>
            <a class="btn btn-ghost btn-sm" href="<?= BASE_URL ?>/instructor/gradebook?course=<?= (int) $c['offering_id'] ?>">Gradebook</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$courses): ?>
        <tr><td colspan="7"><div class="empty"><b>No courses assigned</b>The admin will assign courses to you.</div></td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php instructor_footer(); ?>