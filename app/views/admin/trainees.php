<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$base = '../';
$pageTitle = 'Registered Trainees';
$active = 'trainees';
admin_header($pageTitle, $active, $base);
?>

<div class="page-head">
  <p>View and manage registered trainees in the Academy.</p>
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
          <th>Assigned Tier</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td colspan="4">
            <div class="empty">
              <b>No trainees loaded yet</b>
              Registered trainees from the database will appear here.
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</section>

<?php admin_footer($base); ?>