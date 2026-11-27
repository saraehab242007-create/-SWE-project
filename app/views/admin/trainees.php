<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$base = '../';
$pageTitle = 'Registered Trainees';
$active = 'trainees';

$trainees = $trainees ?? [];

admin_header($pageTitle, $active, $base);
?>

<div class="page-head">
  <p><?= count($trainees) ?> registered trainee(s).</p>
</div>

<section class="card">
  <h2>Registered Trainees</h2>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Age</th>
          <th>Assigned Tier</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($trainees as $tr): ?>
        <tr>
          <td><?= (int) $tr['trainees_id'] ?></td>
          <td><strong><?= e($tr['trainees_name']) ?></strong></td>
          <td><?= e($tr['trainees_email']) ?></td>
          <td><?= e($tr['trainees_phone']) ?></td>
          <td><?= (int) $tr['trainees_age'] ?></td>
          <td><span class="badge gold"><?= e($tr['tier_name']) ?></span></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$trainees): ?>
        <tr>
          <td colspan="6">
            <div class="empty">
              <b>No trainees found</b>
              Registered trainees from the database will appear here.
            </div>
          </td>
        </tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?php admin_footer($base); ?>