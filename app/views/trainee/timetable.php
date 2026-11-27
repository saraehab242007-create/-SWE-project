<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$base = '/my-app/public/';
$pageTitle = 'Weekly Timetable';
$active = 'timetable';
trainee_header($pageTitle, $active, $base);

function showSlot($enrolledResult, $day, $time) {
    if (!isset($enrolledResult)) {
        return;
    }

    $enrolledResult->execute();
    while ($row = $enrolledResult->fetch()) {
        if ($row['day_of_week'] == $day && $row['start_time'] == $time) {
            echo '<strong>' . htmlspecialchars($row['module_name']) . '</strong><br>';
            echo '(' . htmlspecialchars($row['start_time'] . ' - ' . $row['end_time']) . ')';
        }
    }
}
?>

<div class="banner">
  <h1>Welcome to Professional Training Academy</h1>
</div>

<section id="timetable">
  <h2>Weekly Timetable</h2>

  <table class="timetable">
    <thead>
      <tr>
        <th>Time</th>
        <th>Sun</th>
        <th>Mon</th>
        <th>Tue</th>
        <th>Wed</th>
        <th>Thu</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <th>09:00</th>
        <td><?php showSlot($enrolledResult ?? null, 'Sun', '09:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Mon', '09:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Tue', '09:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Wed', '09:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Thu', '09:00'); ?></td>
      </tr>
      <tr>
        <th>10:00</th>
        <td><?php showSlot($enrolledResult ?? null, 'Sun', '10:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Mon', '10:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Tue', '10:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Wed', '10:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Thu', '10:00'); ?></td>
      </tr>
      <tr>
        <th>11:00</th>
        <td><?php showSlot($enrolledResult ?? null, 'Sun', '11:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Mon', '11:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Tue', '11:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Wed', '11:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Thu', '11:00'); ?></td>
      </tr>
      <tr>
        <th>12:00</th>
        <td><?php showSlot($enrolledResult ?? null, 'Sun', '12:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Mon', '12:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Tue', '12:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Wed', '12:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Thu', '12:00'); ?></td>
      </tr>
      <tr>
        <th>13:00</th>
        <td><?php showSlot($enrolledResult ?? null, 'Sun', '13:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Mon', '13:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Tue', '13:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Wed', '13:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Thu', '13:00'); ?></td>
      </tr>
      <tr>
        <th>14:00</th>
        <td><?php showSlot($enrolledResult ?? null, 'Sun', '14:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Mon', '14:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Tue', '14:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Wed', '14:00'); ?></td>
        <td><?php showSlot($enrolledResult ?? null, 'Thu', '14:00'); ?></td>
      </tr>
    </tbody>
  </table>
</section>

<?php trainee_footer($base); ?>