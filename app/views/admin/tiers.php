<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';   // CHANGED
$base = '../'; $pageTitle = 'Tier Management'; $active = 'tiers';
require_role('admin', $base);

const MAX_TIERS = 4;
$errors = []; $notice = '';
$editId  = (int)($_GET['edit'] ?? 0);
$editing = $TIERS[$editId] ?? null;
$full    = count($TIERS) >= MAX_TIERS && !$editing;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'save';
    if ($action === 'delete') {
      
        $notice = 'Tier deleted. (Not stored yet: the database is not connected.)';
    } else {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') $errors['name'] = 'Enter the tier name, for example Tier 4.';
        elseif (mb_strlen($name) > 40) $errors['name'] = 'Use 40 characters or fewer.';
        if (!$errors) {
            $notice = 'Tier saved. (Not stored yet: the database is not connected.)';
            $editing = null; $full = false;
            $_POST = [];
        }
    }
}
admin_header($pageTitle, $active, $base);
?>
<?php if ($notice): ?><div class="alert alert-ok" role="status"><?= icon('check') ?><div><?= e($notice) ?></div></div><?php endif; ?>

<div class="page-head">
  <p><?= count($TIERS) ?> of <?= MAX_TIERS ?> tiers created.</p>
</div>

<div class="split">
  <div class="table-wrap">
    <table>
      <thead><tr><th>Tier</th><th>Description</th><th>Modules</th><th><span class="sr-only">Actions</span></th></tr></thead>
      <tbody>
      <?php foreach ($TIERS as $t):
          $count = count(array_filter($MODULES, fn($m) => $m['tier_id'] === $t['id'])); ?>
        <tr>
          <td><strong><?= e($t['name']) ?></strong></td>
          <td><?= e($t['description']) ?></td>
          <td><span class="badge gold"><?= $count ?></span></td>
          <td class="actions">
            <a class="icon-btn" href="?edit=<?= $t['id'] ?>" aria-label="Edit <?= e($t['name']) ?>"><?= icon('edit') ?></a>
            <button class="icon-btn danger" type="button" data-delete-id="<?= $t['id'] ?>" data-delete-name="<?= e($t['name']) ?>" aria-label="Delete <?= e($t['name']) ?>"><?= icon('trash') ?></button>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$TIERS): ?><tr><td colspan="4"><div class="empty"><b>No tiers yet</b>Use the form to add the first tier.</div></td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <section class="card">
    <h2><?= $editing ? 'Edit ' . e($editing['name']) : 'Add a tier' ?></h2>
    <?php if ($full): ?>
      <div class="alert alert-info"><?= icon('alert') ?><div>All <?= MAX_TIERS ?> tiers exist. Edit or delete one to make changes.</div></div>
    <?php else: ?>
    <form method="post" novalidate>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= $editing['id'] ?? '' ?>">
      <div class="<?= row_class($errors, 'name') ?>">
        <label for="name">Tier name</label>
        <input id="name" name="name" value="<?= old('name', $editing['name'] ?? '') ?>" placeholder="Tier 4" required>
        <?= field_error($errors, 'name') ?>
      </div>
      <div class="form-row">
        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Who is this tier for?"><?= old('description', $editing['description'] ?? '') ?></textarea>
      </div>
      <div class="form-actions">
        <button class="btn btn-navy" type="submit">Save tier</button>
        <?php if ($editing): ?><a class="btn btn-ghost" href="/my-app/public/tier">Cancel</a><?php endif; ?><!-- CHANGED -->
      </div>
    </form>
    <?php endif; ?>
  </section>
</div>

<dialog id="confirm-delete">
  <form method="post">
    <h2>Delete this tier?</h2>
    <p><strong data-name></strong> and its link to modules will be removed.</p>
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" value="">
    <div class="form-actions">
      <button class="btn btn-ghost" type="button" data-close>Cancel</button>
      <button class="btn btn-danger" type="submit">Delete tier</button>
    </div>
  </form>
</dialog>
<?php admin_footer($base); ?>