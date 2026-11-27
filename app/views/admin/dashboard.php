<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$base = '../'; $pageTitle = 'Admin Dashboard'; $active = 'dashboard';
$user = current_user();
$tierCount       = $tierCount ?? 0;
$moduleCount     = $moduleCount ?? 0;
$instructorCount = $instructorCount ?? 0;
$traineeCount    = $traineeCount ?? 0;
$recent          = $recent ?? [];
admin_header($pageTitle, $active, $base);
?>
<div class="page-head">
  <p>Welcome back, <?= e($user['name']) ?>. Here is an overview of the Academy.</p>
</div>

<div class="stat-grid">
    <div class="stat"><?= icon('layers') ?><div><b><?= $tierCount ?></b><span>Tiers</span></div></div>
  <div class="stat"><?= icon('book') ?><div><b><?= $moduleCount ?></b><span>Modules</span></div></div>
  <div class="stat"><?= icon('person') ?><div><b><?= $instructorCount ?></b><span>Instructors</span></div></div>
  <div class="stat"><?= icon('users') ?><div><b><?= $traineeCount ?></b><span>Registered trainees</span></div></div>
</div>

<div class="two-col">
  <section class="card">
    <h2>Quick actions</h2>
    <div class="quick">
      <a class="btn btn-navy btn-sm" href="/my-app/public/module"><?= icon('plus') ?> New module</a>
      <a class="btn btn-navy btn-sm" href="/my-app/public/admin-instructor/create"><?= icon('plus') ?> Add instructor</a>
      <a class="btn btn-ghost btn-sm" href="/my-app/public/tier">Manage tiers</a>
      <a class="btn btn-ghost btn-sm" href="/my-app/public/admin-instructor">Find an instructor</a>
      <a class="btn btn-navy btn-sm" href="<?= BASE_URL ?>/course-offering/create"><?= icon('plus') ?> Assign &amp; schedule</a>
     <a class="btn btn-ghost btn-sm" href="<?= BASE_URL ?>/admin-trainee">Registered trainees</a>
    </div>
  </section>

  <section class="card">
    <h2>Recently added instructors</h2>
    <p style="margin:0 0 .6rem;color:var(--muted);font-size:.92rem">To edit or delete, open <a href="/my-app/public/admin-instructor">Instructors</a>.</p>
    <div class="table-wrap" style="border:0">
      <table style="min-width:0">
        <tbody>
        <?php foreach ($recent as $i): ?>
          <tr>
            <td><?= e($i['first_name'] . ' ' . $i['last_name']) ?></td>
            <td><span class="badge"><?= e($i['department']) ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$recent): ?><tr><td><div class="empty"><b>No instructors yet</b>Added instructors will appear here.</div></td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
<?php admin_footer($base); ?>