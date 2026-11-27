<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$pageTitle = 'My Profile'; $active = 'profile';
$fullName = 'Dr. ' . $instructor['first_name'] . ' ' . $instructor['last_name'];
$initials = strtoupper(substr($instructor['first_name'], 0, 1) . substr($instructor['last_name'], 0, 1));
instructor_header($pageTitle, $active);
?>
<?php if ($notice): ?><div class="alert alert-ok" role="status"><?= icon('check') ?><div><?= e($notice) ?></div></div><?php endif; ?>

<div class="split">
  <section class="card" style="text-align:center">
    <h2><?= e($initials) ?></h2>
    <p><strong><?= e($fullName) ?></strong></p>
    <p style="color:var(--muted)">Instructor · <?= e($instructor['department']) ?></p>
    <p><span class="badge gold"><?= $instructor['active'] ? 'Active' : 'Inactive' ?></span></p>
    <p style="color:var(--muted)"><?= (int) $courseCount ?> courses · <?= (int) $traineeCount ?> trainees</p>
  </section>

  <div>
    <section class="card">
      <h2>Personal information <small style="color:var(--muted);font-weight:400">(managed by Admin)</small></h2>
      <div class="table-wrap" style="border:0">
        <table style="min-width:0">
          <tbody>
            <tr><th>First name</th><td><?= e($instructor['first_name']) ?></td><th>Last name</th><td><?= e($instructor['last_name']) ?></td></tr>
            <tr><th>Title / Degree</th><td><?= e($instructor['title']) ?></td><th>Gender</th><td><?= e($instructor['gender']) ?></td></tr>
            <tr><th>National ID</th><td><?= e($instructor['national_id']) ?></td><th>Date of birth</th><td><?= e($instructor['dob']) ?></td></tr>
            <tr><th>Department</th><td><?= e($instructor['department']) ?></td><th>Username</th><td><?= e($instructor['username']) ?></td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <section class="card">
      <h2>Change password</h2>
      <form method="post" novalidate>
        <div class="<?= row_class($errors, 'current_password') ?>">
          <label for="current_password">Current password</label>
          <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
          <?= field_error($errors, 'current_password') ?>
        </div>
        <div class="<?= row_class($errors, 'new_password') ?>">
          <label for="new_password">New password</label>
          <input type="password" id="new_password" name="new_password" minlength="8" autocomplete="new-password" required>
          <?= field_error($errors, 'new_password') ?>
        </div>
        <div class="<?= row_class($errors, 'confirm_password') ?>">
          <label for="confirm_password">Confirm password</label>
          <input type="password" id="confirm_password" name="confirm_password" minlength="8" autocomplete="new-password" required>
          <?= field_error($errors, 'confirm_password') ?>
        </div>
        <div class="form-actions">
          <button class="btn btn-navy" type="submit">Update password</button>
        </div>
      </form>
    </section>
  </div>
</div>
<?php instructor_footer(); ?>