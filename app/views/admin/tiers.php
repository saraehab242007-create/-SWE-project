<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
/**
 * @var array       $tiers
 * @var array|null  $editing
 * @var array       $errors
 * @var string      $notice
 * @var string      $error
 * @var int         $max
 * @var bool        $full
 */
$base = '../'; $pageTitle = 'Tier Management'; $active = 'tiers';
admin_header($pageTitle, $active, $base);
?>
<?php if ($notice): ?><div class="alert alert-ok" role="status"><?= icon('check') ?><div><?= e($notice) ?></div></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-err" role="alert"><?= icon('alert') ?><div><?= e($error) ?></div></div><?php endif; ?>

<div class="page-head">
  <p><?= count($tiers) ?> of <?= $max ?> tiers created.</p>
</div>

<div class="split">
  <div class="table-wrap">
    <table>
      <thead><tr><th>Tier</th><th>Description</th><th>Modules</th><th><span class="sr-only">Actions</span></th></tr></thead>
      <tbody>
      <?php foreach ($tiers as $t): ?>
        <tr>
          <td><strong><?= e($t['name']) ?></strong></td>
          <td><?= e($t['description'] ?? '') ?></td>
          <td><span class="badge gold"><?= (int) $t['module_count'] ?></span></td>
          <td class="actions">
            <a class="icon-btn" href="<?= BASE_URL ?>/tier?edit=<?= (int) $t['id'] ?>" aria-label="Edit <?= e($t['name']) ?>"><?= icon('edit') ?></a>
            <button class="icon-btn danger" type="button" data-delete-id="<?= (int) $t['id'] ?>" data-delete-name="<?= e($t['name']) ?>" aria-label="Delete <?= e($t['name']) ?>"><?= icon('trash') ?></button>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$tiers): ?><tr><td colspan="4"><div class="empty"><b>No tiers yet</b>Use the form to add the first tier.</div></td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <section class="card">
    <h2><?= $editing ? 'Edit ' . e($editing['name']) : 'Add a tier' ?></h2>
    <?php if ($full): ?>
      <div class="alert alert-info"><?= icon('alert') ?><div>All <?= $max ?> tiers exist. Edit or delete one to make changes.</div></div>
    <?php else: ?>
    <form method="post" action="<?= BASE_URL ?>/tier/<?= $editing ? 'update' : 'store' ?>" novalidate>
      <input type="hidden" name="id" value="<?= $editing['id'] ?? '' ?>">
      <div class="<?= row_class($errors, 'name') ?>">
        <label for="name">Tier name</label>
        <input id="name" name="name" value="<?= old('name', $editing['name'] ?? '') ?>" placeholder="Tier 4" required>
        <?= field_error($errors, 'name') ?>
      </div>
      <div class="<?= row_class($errors, 'description') ?>">
        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Who is this tier for?"><?= old('description', $editing['description'] ?? '') ?></textarea>
        <?= field_error($errors, 'description') ?>
      </div>
      <div class="form-actions">
        <button class="btn btn-navy" type="submit">Save tier</button>
        <?php if ($editing): ?><a class="btn btn-ghost" href="<?= BASE_URL ?>/tier">Cancel</a><?php endif; ?>
      </div>
    </form>
    <?php endif; ?>
  </section>
</div>

<dialog id="confirm-delete">
  <form method="post" action="<?= BASE_URL ?>/tier/delete">
    <h2>Delete this tier?</h2>
    <p><strong data-name></strong> and its link to modules will be removed.</p>
    <input type="hidden" name="id" value="">
    <div class="form-actions">
      <button class="btn btn-ghost" type="button" data-close>Cancel</button>
      <button class="btn btn-danger" type="submit">Delete tier</button>
    </div>
  </form>
</dialog>
<?php admin_footer($base); ?>