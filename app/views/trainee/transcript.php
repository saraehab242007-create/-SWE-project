<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
/**
 * @var array $trainee  Logged-in trainee (includes trainees_name, tier_name)
 * @var array $rows     Registered courses with grades
 */
$base = '../'; $pageTitle = 'Transcript'; $active = 'transcript';
trainee_header($pageTitle, $active, $base);

$rows = $rows ?? [];

$grades = [];
foreach ($rows as $r) {
    if ($r['grade'] !== null) {
        $grades[] = (int) $r['grade'];
    }
}
$average = $grades ? round(array_sum($grades) / count($grades), 1) : null;
?>
<div class="page-head">
  <p>
     <?= count($rows) ?> registered course(s)
    <?php if ($average !== null): ?> · Average grade: <strong><?= e($average) ?> / 100</strong><?php endif; ?>
  </p>
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr><th>Code</th><th>Course</th><th>Tier</th><th>Term</th><th>Schedule</th><th>Status</th><th>Grade</th></tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><strong><?= e($r['module_code']) ?></strong></td>
        <td><?= e($r['module_name']) ?></td>
        <td><span class="badge gold"><?= e($r['tier_name']) ?></span></td>
        <td><?= e($r['term']) ?></td>
        <td><?= e($r['day_of_week'] . ' ' . time_range($r['start_time'], $r['end_time'])) ?></td>
        <td><span class="badge"><?= e($r['enrollments_status']) ?></span></td>
        <td>
          <?php if ($r['grade'] !== null): ?>
            <strong><?= (int) $r['grade'] ?></strong> / 100
          <?php elseif ($r['submission_id'] !== null): ?>
            Awaiting grade
          <?php else: ?>
            Not graded
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?>
      <tr><td colspan="7"><div class="empty"><b>No courses yet</b>Your registered courses and grades will appear here.</div></td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<?php trainee_footer($base); ?>