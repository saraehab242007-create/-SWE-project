<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';   // CHANGED
$base = '../'; $pageTitle = 'Instructors'; $active = 'instructors';
require_role('admin', $base);

$notice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {

    $notice = 'Instructor deleted. (Not stored yet: the database is not connected.)';
}
if (($_GET['saved'] ?? '') === '1') {
    $notice = 'Instructor saved. (Not stored yet: the database is not connected.)';
}


$q    = trim($_GET['q'] ?? '');
$dept = $_GET['department'] ?? '';
$rows = array_filter($INSTRUCTORS, function ($i) use ($q, $dept) {
    if ($dept !== '' && $i['department'] !== $dept) return false;
    if ($q !== '' && stripos($i['first_name'] . ' ' . $i['last_name'] . ' ' . $i['username'], $q) === false) return false;
    return true;
});
admin_header($pageTitle, $active, $base);
?>
<?php if ($notice): ?><div class="alert alert-ok" role="status"><?= icon('check') ?><div><?= e($notice) ?></div></div><?php endif; ?>

<div class="page-head">
  <p><?= count($rows) ?> of <?= count($INSTRUCTORS) ?> instructors shown.</p>
  <a class="btn btn-navy" href="/my-app/public/admin-instructor/create"><?= icon('plus') ?> Add instructor</a><!-- CHANGED -->
</div>

<form class="toolbar" method="get">
  <div class="grow">
    <?= icon('search') ?>
    <label class="sr-only" for="q">Search by name or username</label>
    <input id="q" type="search" name="q" value="<?= e($q) ?>" placeholder="Search by name or username">
  </div>
  <label class="sr-only" for="department">Department</label>
  <select id="department" name="department">
    <option value="">All departments</option>
    <?php foreach ($DEPARTMENTS as $d): ?>
      <option <?= $dept === $d ? 'selected' : '' ?>><?= e($d) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn btn-navy btn-sm" type="submit">Search</button>
  <?php if ($q !== '' || $dept !== ''): ?><a class="btn btn-ghost btn-sm" href="/my-app/public/admin-instructor">Clear</a><?php endif; ?><!-- CHANGED -->
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>Name</th><th>Title</th><th>Department</th><th>Gender</th><th>Username</th><th><span class="sr-only">Actions</span></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $i): $full = $i['first_name'] . ' ' . $i['last_name']; ?>
      <tr>
        <td><strong><?= e($full) ?></strong></td>
        <td><?= e($i['title']) ?></td>
        <td><span class="badge"><?= e($i['department']) ?></span></td>
        <td><?= e($i['gender']) ?></td>
        <td><?= e($i['username']) ?></td>
        <td class="actions">
          <a class="icon-btn" href="/my-app/public/admin-instructor/edit/<?= $i['id'] ?>" aria-label="Edit <?= e($full) ?>"><?= icon('edit') ?></a><!-- CHANGED -->
          <button class="icon-btn danger" type="button" data-delete-id="<?= $i['id'] ?>" data-delete-name="<?= e($full) ?>" aria-label="Delete <?= e($full) ?>"><?= icon('trash') ?></button>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?>
      <tr><td colspan="6"><div class="empty"><b>No instructors found</b>Try a different name or department, or clear the filters.</div></td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<dialog id="confirm-delete">
  <form method="post">
    <h2>Delete this instructor?</h2>
    <p><strong data-name></strong> and their login account will be removed.</p>
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" value="">
    <div class="form-actions">
      <button class="btn btn-ghost" type="button" data-close>Cancel</button>
      <button class="btn btn-danger" type="submit">Delete instructor</button>
    </div>
  </form>
</dialog>
<?php admin_footer($base); ?>