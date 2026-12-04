<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$base = '../';
$pageTitle = 'Master Course Schedule';
$active = 'offerings';

$offerings = $offerings ?? [];
$notice = $notice ?? '';

admin_header($pageTitle, $active, $base);
?>

<div id="delete-toast" style="display: none; padding: 10px 14px; margin-bottom: 12px; background: #198754; color: #fff; border-radius: 6px;"></div>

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
        <th><span class="sr-only">Actions</span></th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($offerings as $row): ?>
      <?php $instructorName = trim($row['title'] . ' ' . $row['first_name'] . ' ' . $row['last_name']); ?>
      <?php $timeRange = substr($row['start_time'], 0, 5) . ' - ' . substr($row['end_time'], 0, 5); ?>
      <tr>
        <td><strong><?= e($row['module_code']) ?></strong> - <?= e($row['module_name']) ?></td>
        <td><span class="badge gold"><?= e($row['tier_name']) ?></span></td>
        <td><?= e($instructorName) ?></td>
        <td><span class="badge"><?= e($row['room_name']) ?></span></td>
        <td><?= e($row['day_of_week']) ?></td>
        <td><?= e($timeRange) ?></td>
        <td class="actions">
          <a class="icon-btn" href="<?= BASE_URL ?>/course-offering/edit?id=<?= (int) $row['offering_id'] ?>" aria-label="Edit"><?= icon('edit') ?></a>
          <button
            class="icon-btn danger"
            type="button"
            data-delete-id="<?= (int) $row['offering_id'] ?>"
            data-delete-name="<?= e($row['module_code'] . ' (' . $row['day_of_week'] . ')') ?>"
            aria-label="Delete"
          ><?= icon('trash') ?></button>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$offerings): ?>
      <tr>
        <td colspan="7">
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

<dialog id="confirm-delete">
  <form method="post" action="<?= BASE_URL ?>/course-offering/delete">
    <p>Delete <strong data-name></strong>?</p>
    <input type="hidden" name="id" value="">
    <button type="button" class="btn btn-ghost btn-sm" data-close>Cancel</button>
    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
  </form>
</dialog>

<?php admin_footer($base); ?>