<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$pageTitle = 'Instructor Dashboard'; $active = 'dashboard';
$fullName = 'Dr. ' . $instructor['first_name'] . ' ' . $instructor['last_name'];
instructor_header($pageTitle, $active);
?>
<div class="page-head">
  <p>Welcome back, <?= e($fullName) ?>. <?= (int) $pending ?> submissions are waiting to be graded.</p>
</div>

<div class="stat-grid">
  <div class="stat"><?= icon('book') ?><div><b><?= count($courses) ?></b><span>Assigned courses</span></div></div>
  <div class="stat"><?= icon('users') ?><div><b><?= (int) $traineeCount ?></b><span>Trainees</span></div></div>
  <div class="stat"><?= icon('edit') ?><div><b><?= (int) $withQuestion ?> / <?= count($courses) ?></b><span>Questions added</span></div></div>
  <div class="stat"><?= icon('check') ?><div><b><?= (int) $pending ?></b><span>Pending grading</span></div></div>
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
          <td><strong><?= e($c['name']) ?></strong></td>
          <td><?= e($c['code']) ?></td>
          <td><span class="badge gold"><?= e($c['tier']) ?></span></td>
          <td><?= e($c['schedule']) ?></td>
          <td><?= e($c['room']) ?></td>
          <td><?= e($c['trainees']) ?></td>
          <td class="actions">
            <a class="btn btn-navy btn-sm" href="/my-app/public/instructor/question?course=<?= (int) $c['id'] ?>">Question</a>
            <a class="btn btn-ghost btn-sm" href="/my-app/public/instructor/gradebook?course=<?= (int) $c['id'] ?>">Gradebook</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php instructor_footer(); ?>