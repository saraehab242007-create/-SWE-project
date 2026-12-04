<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
/**
 * @var array  $trainee  Logged-in trainee (includes tier_name, tier_id)
 * @var array  $courses  Scheduled courses with is_enrolled flag
 * @var string $notice   Success message
 * @var string $error    Error message
 */
$base = '../'; $pageTitle = 'Available Courses'; $active = 'courses';
trainee_header($pageTitle, $active, $base);

$courses = $courses ?? [];
$notice  = $notice ?? '';
$error   = $error ?? '';
?>
<?php if ($notice): ?><div class="alert alert-ok" role="status"><?= icon('check') ?><div><?= e($notice) ?></div></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-err" role="alert"><?= icon('alert') ?><div><?= e($error) ?></div></div><?php endif; ?>

<div class="page-head">
  <p>Your level is <strong><?= e($trainee['tier_name']) ?></strong>. Courses from higher tiers are locked.</p>
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr><th>Code</th><th>Course</th><th>Tier</th><th>Term</th><th>Instructor</th><th>Room</th><th>Schedule</th><th><span class="sr-only">Action</span></th></tr>
    </thead>
    <tbody>
    <?php foreach ($courses as $c): ?>
      <tr>
        <td><strong><?= e($c['module_code']) ?></strong></td>
        <td><?= e($c['module_name']) ?></td>
        <td><span class="badge gold"><?= e($c['tier_name']) ?></span></td>
        <td><?= e($c['term']) ?></td>
        <td><?= e(trim(($c['title'] ?? '') . ' ' . ($c['first_name'] ?? '') . ' ' . ($c['last_name'] ?? ''))) ?></td>
        <td><?= e($c['room_name'] ?? '') ?></td>
        <td><?= e($c['day_of_week'] . ' ' . time_range($c['start_time'], $c['end_time'])) ?></td>
        <td class="actions">
          <?php if ((int) $c['is_enrolled'] > 0): ?>
            <span class="badge">Enrolled</span>
          <?php elseif ((int) $c['tier_id'] > (int) $trainee['tier_id']): ?>
            <span class="badge">Locked</span>
          <?php else: ?>
            <form method="post" action="<?= BASE_URL ?>/trainee/enroll" style="margin:0">
              <input type="hidden" name="offering_id" value="<?= (int) $c['offering_id'] ?>">
              <button class="btn btn-navy btn-sm" type="submit">Enroll</button>
            </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$courses): ?>
      <tr><td colspan="8"><div class="empty"><b>No courses available yet</b>The admin has not scheduled any courses.</div></td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<?php trainee_footer($base); ?>