<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$pageTitle = 'Assigned Courses'; $active = 'courses';
instructor_header($pageTitle, $active);
?>
<div class="table-wrap">
  <table>
    <thead>
      <tr><th>Course</th><th>Code</th><th>Tier</th><th>Term</th><th>Schedule</th><th>Room</th><th>Trainees</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($courses as $c): ?>
      <tr>
        <td><strong><?= e($c['module_name']) ?></strong></td>
        <td><?= e($c['module_code']) ?></td>
        <td><span class="badge gold"><?= e($c['tier_name']) ?></span></td>
        <td><?= e($c['term']) ?></td>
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
      <tr><td colspan="8"><div class="empty"><b>No courses assigned</b>The admin will assign courses to you.</div></td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="page-head">
  <p>Courses are assigned by the admin. Each session lasts 2 hours.</p>
</div>
<?php instructor_footer(); ?>