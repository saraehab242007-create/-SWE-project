<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$base = '../'; $active = 'instructors';
$instructor = $instructor ?? null;
$errors     = $errors ?? [];
$isEdit     = $instructor !== null;
$pageTitle  = $isEdit ? 'Edit instructor' : 'Add instructor';
admin_header($pageTitle, $active, $base);
?>
<div class="page-head">
  <p><?= $isEdit ? 'Update this instructor\'s details.' : 'Create an instructor account.' ?></p>
</div>

<section class="card">
  <form method="post" action="/my-app/public/admin-instructor/<?= $isEdit ? 'update' : 'store' ?>">
    <?php if ($isEdit): ?>
      <input type="hidden" name="id" value="<?= e($instructor['id']) ?>">
    <?php endif; ?>

    <div class="<?= row_class($errors, 'first_name') ?>">
      <label for="first_name">First name</label>
      <input type="text" id="first_name" name="first_name" value="<?= e($instructor['first_name'] ?? '') ?>" required>
      <?= field_error($errors, 'first_name') ?>
    </div>

    <div class="<?= row_class($errors, 'last_name') ?>">
      <label for="last_name">Last name</label>
      <input type="text" id="last_name" name="last_name" value="<?= e($instructor['last_name'] ?? '') ?>" required>
      <?= field_error($errors, 'last_name') ?>
    </div>

    <div class="<?= row_class($errors, 'department') ?>">
      <label for="department">Department</label>
      <select id="department" name="department" required>
        <option value="">Choose department</option>
        <?php foreach ($DEPARTMENTS as $d): ?>
          <option value="<?= e($d) ?>" <?= ($instructor['department'] ?? '') === $d ? 'selected' : '' ?>><?= e($d) ?></option>
        <?php endforeach; ?>
      </select>
      <?= field_error($errors, 'department') ?>
    </div>

    <div class="<?= row_class($errors, 'username') ?>">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" value="<?= e($instructor['username'] ?? '') ?>" <?= $isEdit ? 'readonly' : 'required' ?>>
      <?= field_error($errors, 'username') ?>
    </div>

    <div class="<?= row_class($errors, 'password') ?>">
      <label for="password">Password <?= $isEdit ? '(leave blank to keep the current one)' : '' ?></label>
      <input type="password" id="password" name="password" minlength="8" <?= $isEdit ? '' : 'required' ?>>
      <?= field_error($errors, 'password') ?>
    </div>

    <div class="quick">
      <?php if (!$isEdit): ?>
        <button type="button" class="btn btn-ghost btn-sm" id="generate-credentials"><?= icon('key') ?> Generate credentials</button>
      <?php endif; ?>
      <button type="submit" class="btn btn-navy btn-sm"><?= icon('check') ?> Save</button>
      <a class="btn btn-ghost btn-sm" href="/my-app/public/admin-instructor">Cancel</a>
    </div>
  </form>
</section>
<?php admin_footer($base); ?>