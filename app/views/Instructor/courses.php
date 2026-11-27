<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$pageTitle = 'Assigned Courses'; $active = 'courses';
instructor_header($pageTitle, $active);
?>
<div class="table-wrap">
  <table>
    <thead>
      <tr><th>Course</th><th>Code</th><th>Tier</th><th>Schedule</th><th>Room</th><th>Trainees</th><th>Actions</th></tr>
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
    <?php if (!$courses): ?>
      <tr><td colspan="7"><div class="empty"><b>No courses assigned</b>The admin will assign courses to you.</div></td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="page-head">
  <p>Courses are assigned by the admin. Each session lasts 2 hours.</p>
</div>
<?php instructor_footer(); ?>