<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
/**
 * @var array      $modules     Modules to list
 * @var array      $tiers       Tiers for the dropdowns
 * @var array      $terms       Allowed terms
 * @var array|null $editing     Module being edited, or null
 * @var array      $errors      Validation messages by field
 * @var string     $notice      Success message
 * @var string     $error       Error message
 * @var int        $filterTier  Selected tier filter
 */
$base = '../'; $pageTitle = 'Module Management'; $active = 'modules';
admin_header($pageTitle, $active, $base);
?>
<?php if ($notice): ?><div class="alert alert-ok" role="status"><?= icon('check') ?><div><?= e($notice) ?></div></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-err" role="alert"><?= icon('alert') ?><div><?= e($error) ?></div></div><?php endif; ?>

<div class="split">
  <div>
    <form class="toolbar" method="get" action="<?= BASE_URL ?>/module">
      <label class="sr-only" for="tier-filter">Filter by tier</label>
      <select id="tier-filter" name="tier" onchange="this.form.submit()">
        <option value="0">All tiers</option>
        <?php foreach ($tiers as $t): ?>
          <option value="<?= (int) $t['id'] ?>" <?= $filterTier === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <noscript><button class="btn btn-ghost btn-sm">Filter</button></noscript>
    </form>

    <div class="table-wrap">
      <table>
        <thead><tr><th>Code</th><th>Module</th><th>Tier</th><th>Term</th><th><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
        <?php foreach ($modules as $m): ?>
          <tr>
            <td><strong><?= e($m['code']) ?></strong></td>
            <td><?= e($m['name']) ?></td>
            <td><span class="badge gold"><?= e($m['tier_name'] ?? '—') ?></span></td>
            <td><?= e($m['term']) ?></td>
            <td class="actions">
              <a class="icon-btn" href="<?= BASE_URL ?>/module?edit=<?= (int) $m['id'] ?>" aria-label="Edit <?= e($m['name']) ?>"><?= icon('edit') ?></a>
              <button class="icon-btn danger" type="button" data-delete-id="<?= (int) $m['id'] ?>" data-delete-name="<?= e($m['name']) ?>" aria-label="Delete <?= e($m['name']) ?>"><?= icon('trash') ?></button>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$modules): ?>
          <tr><td colspan="5"><div class="empty"><b>No modules in this tier yet</b>Use the form to create the first one.</div></td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <section class="card">
    <h2><?= $editing ? 'Edit module' : 'Create a module' ?></h2>
    <form method="post" action="<?= BASE_URL ?>/module/<?= $editing ? 'update' : 'store' ?>" novalidate>
      <input type="hidden" name="id" value="<?= $editing['id'] ?? '' ?>">
      <div class="<?= row_class($errors, 'name') ?>">
        <label for="name">Module name</label>
        <input id="name" name="name" value="<?= old('name', $editing['name'] ?? '') ?>" required>
        <?= field_error($errors, 'name') ?>
      </div>
      <div class="<?= row_class($errors, 'code') ?>">
        <label for="code">Module code</label>
        <input id="code" name="code" value="<?= old('code', $editing['code'] ?? '') ?>" placeholder="IT101" required>
        <?= field_error($errors, 'code') ?>
      </div>
      <div class="<?= row_class($errors, 'description') ?>">
        <label for="description">Description</label>
        <textarea id="description" name="description"><?= old('description', $editing['description'] ?? '') ?></textarea>
        <?= field_error($errors, 'description') ?>
      </div>
      <div class="<?= row_class($errors, 'tier_id') ?>">
        <label for="tier_id">Tier</label>
        <?php $selTier = (int) ($_POST['tier_id'] ?? ($editing['tier_id'] ?? 0)); ?>
        <select id="tier_id" name="tier_id" required>
          <option value="">Select a tier</option>
          <?php foreach ($tiers as $t): ?>
            <option value="<?= (int) $t['id'] ?>" <?= $selTier === (int) $t['id'] ? 'selected' : '' ?>><?= e($t['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <?= field_error($errors, 'tier_id') ?>
      </div>
      <div class="<?= row_class($errors, 'term') ?>">
        <label for="term">Term / semester</label>
        <?php $selTerm = $_POST['term'] ?? ($editing['term'] ?? ''); ?>
        <select id="term" name="term" required>
          <option value="">Select a term</option>
          <?php foreach ($terms as $t): ?>
            <option <?= $selTerm === $t ? 'selected' : '' ?>><?= e($t) ?></option>
          <?php endforeach; ?>
        </select>
        <?= field_error($errors, 'term') ?>
      </div>
      <div class="form-actions">
        <button class="btn btn-navy" type="submit">Save module</button>
        <?php if ($editing): ?><a class="btn btn-ghost" href="<?= BASE_URL ?>/module">Cancel</a><?php endif; ?>
      </div>
    </form>
  </section>
</div>

<dialog id="confirm-delete">
  <form method="post" action="<?= BASE_URL ?>/module/delete">
    <h2>Delete this module?</h2>
    <p><strong data-name></strong> will be removed from the Academy.</p>
    <input type="hidden" name="id" value="">
    <div class="form-actions">
      <button class="btn btn-ghost" type="button" data-close>Cancel</button>
      <button class="btn btn-danger" type="submit">Delete module</button>
    </div>
  </form>
</dialog>
<?php admin_footer($base); ?>