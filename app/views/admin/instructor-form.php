<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
/**
 * @var array|null $instructor  Instructor row when editing, null when adding
 * @var array      $old         Values typed after a failed save
 * @var array      $errors      Validation messages by field
 */
$base = '../'; $active = 'instructors';

$instructor = $instructor ?? null;
$old        = $old ?? [];
$errors     = $errors ?? [];
$isEdit     = $instructor !== null;
$v          = $instructor ?? $old;          // values to show in the fields
$pageTitle  = $isEdit ? 'Edit instructor' : 'Add instructor';
admin_header($pageTitle, $active, $base);
?>
<div class="page-head">
  <p><?= $isEdit ? 'Update this instructor\'s details.' : 'Create an instructor account.' ?></p>
</div>

<section class="card">
  <form method="post" action="<?= BASE_URL ?>/admin-instructor/<?= $isEdit ? 'update' : 'store' ?>">
    <?php if ($isEdit): ?>
      <input type="hidden" name="id" value="<?= (int) $instructor['id'] ?>">
    <?php endif; ?>

    <div class="<?= row_class($errors, 'first_name') ?>">
      <label for="first_name">First name</label>
      <input type="text" id="first_name" name="first_name" value="<?= e($v['first_name'] ?? '') ?>" required>
      <?= field_error($errors, 'first_name') ?>
    </div>

    <div class="<?= row_class($errors, 'last_name') ?>">
      <label for="last_name">Last name</label>
      <input type="text" id="last_name" name="last_name" value="<?= e($v['last_name'] ?? '') ?>" required>
      <?= field_error($errors, 'last_name') ?>
    </div>

    <div class="<?= row_class($errors, 'title') ?>">
      <label for="title">Title</label>
      <input type="text" id="title" name="title" value="<?= e($v['title'] ?? '') ?>" placeholder="e.g. Dr., Eng., Lecturer" required>
      <?= field_error($errors, 'title') ?>
    </div>

    <div class="<?= row_class($errors, 'gender') ?>">
      <label for="gender">Gender</label>
      <select id="gender" name="gender" required>
        <option value="">Choose gender</option>
        <?php foreach (['Male', 'Female'] as $g): ?>
          <option value="<?= $g ?>" <?= ($v['gender'] ?? '') === $g ? 'selected' : '' ?>><?= $g ?></option>
        <?php endforeach; ?>
      </select>
      <?= field_error($errors, 'gender') ?>
    </div>

    <div class="<?= row_class($errors, 'national_id') ?>">
      <label for="national_id">National ID</label>
      <input type="text" id="national_id" name="national_id" value="<?= e($v['national_id'] ?? '') ?>" inputmode="numeric" maxlength="14" pattern="\d{14}" placeholder="14 digits" required>
      <?= field_error($errors, 'national_id') ?>
    </div>

    <div class="<?= row_class($errors, 'date_of_birth') ?>">
      <label for="date_of_birth">Date of birth</label>
      <input type="date" id="date_of_birth" name="date_of_birth" value="<?= e($v['date_of_birth'] ?? '') ?>" max="<?= date('Y-m-d') ?>" required>
      <?= field_error($errors, 'date_of_birth') ?>
    </div>

    <div class="<?= row_class($errors, 'department') ?>">
      <label for="department">Department</label>
      <select id="department" name="department" required>
        <option value="">Choose department</option>
        <?php foreach ($DEPARTMENTS as $d): ?>
          <option value="<?= e($d) ?>" <?= ($v['department'] ?? '') === $d ? 'selected' : '' ?>><?= e($d) ?></option>
        <?php endforeach; ?>
      </select>
      <?= field_error($errors, 'department') ?>
    </div>

    <div class="<?= row_class($errors, 'username') ?>">
      <label for="username">Username (email)</label>
      <input type="email" id="username" name="username" value="<?= e($v['username'] ?? '') ?>" <?= $isEdit ? 'readonly' : 'required' ?>>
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
      <a class="btn btn-ghost btn-sm" href="<?= BASE_URL ?>/admin-instructor">Cancel</a>
    </div>
  </form>
</section>
<?php admin_footer($base); ?>