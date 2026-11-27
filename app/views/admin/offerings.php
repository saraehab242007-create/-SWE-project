<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$base = '../';
$pageTitle = 'Master Course Schedule';
$active = 'offerings';

$offerings = $offerings ?? [];
$notice    = $notice ?? '';

admin_header($pageTitle, $active, $base);
?>

<?php if ($notice): ?>
  <div class="alert alert-ok" role="status"><?= icon('check') ?><div><?= e($notice) ?></div></div>
<?php endif; ?>

<div class="page-head">
  <p><?= count($offerings) ?> scheduled course offering(s).</p>
  <a class="btn btn-navy" href="<?= BASE_URL ?>/course-offering/create"><?= icon('plus') ?> Schedule Offering</a>
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Module</th>
        <th>Tier</th>
        <th>Instructor</th>
        <th>Room</th>
        <th>Day</th>
        <th>Time (2 Hours)</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($offerings as $row): ?>
      <tr>
        <td><strong><?= e($row['module_code']) ?></strong> - <?= e($row['module_name']) ?></td>
        <td><span class="badge gold"><?= e($row['tier_name']) ?></span></td>
        <td><?= e(trim($row['title'] . ' ' . $row['first_name'] . ' ' . $row['last_name'])) ?></td>
        <td><span class="badge"><?= e($row['room_name']) ?></span></td>
        <td><?= e($row['day_of_week']) ?></td>
        <td><?= e(substr($row['start_time'], 0, 5) . ' - ' . substr($row['end_time'], 0, 5)) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$offerings): ?>
      <tr>
        <td colspan="6">
          <div class="empty">
            <b>No scheduled courses yet</b>
            Click "Schedule Offering" to assign a module to a room and instructor.
          </div>
        </td>
      </tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<?php admin_footer($base); ?>