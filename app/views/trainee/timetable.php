<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
/**
 * @var array  $classes  Registered courses
 * @var string $notice   Success message
 * @var string $error    Error message
 */
$base = '../'; $pageTitle = 'My Timetable'; $active = 'timetable';
trainee_header($pageTitle, $active, $base);

$classes = $classes ?? [];
$notice  = $notice ?? '';
$error   = $error ?? '';

$days      = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'];
$firstHour = 8;
$lastHour  = 16;

// Place each class on the grid; a 2-hour class spans two rows
$grid    = [];
$outside = [];

foreach ($classes as $c) {
    $start = (int) substr($c['start_time'], 0, 2);
    $span  = $c['end_time'] ? max(1, (int) substr($c['end_time'], 0, 2) - $start) : 2;

    if (!in_array($c['day_of_week'], $days, true) || $start < $firstHour || $start > $lastHour) {
        $outside[] = $c;
        continue;
    }

    $grid[$c['day_of_week']][$start] = ['class' => $c, 'span' => $span];

    for ($k = 1; $k < $span; $k++) {
        if (!isset($grid[$c['day_of_week']][$start + $k])) {
            $grid[$c['day_of_week']][$start + $k] = 'skip';
        }
    }
}
?>
<?php if ($notice): ?><div class="alert alert-ok" role="status"><?= icon('check') ?><div><?= e($notice) ?></div></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-err" role="alert"><?= icon('alert') ?><div><?= e($error) ?></div></div><?php endif; ?>

<div class="page-head">
  <p><?= count($classes) ?> registered course(s) this week.</p>
  <a class="btn btn-navy btn-sm" href="<?= BASE_URL ?>/trainee/courses"><?= icon('plus') ?> Enroll in a course</a>
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Time</th>
        <?php foreach ($days as $d): ?><th><?= e($d) ?></th><?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
    <?php for ($h = $firstHour; $h <= $lastHour; $h++): ?>
      <tr>
        <th><?= sprintf('%02d:00', $h) ?></th>
        <?php foreach ($days as $d):
            $cell = $grid[$d][$h] ?? null;

            if ($cell === 'skip') {
                continue;
            }

            if ($cell): $c = $cell['class']; ?>
              <td rowspan="<?= (int) $cell['span'] ?>" style="vertical-align:top">
                <strong><?= e($c['module_code']) ?></strong><br>
                <?= e($c['module_name']) ?><br>
                <span class="badge gold"><?= e(time_range($c['start_time'], $c['end_time'])) ?></span>
                <?php if (!empty($c['room_name'])): ?><br><small><?= e($c['room_name']) ?></small><?php endif; ?>
              </td>
            <?php else: ?>
              <td></td>
            <?php endif; ?>
        <?php endforeach; ?>
      </tr>
    <?php endfor; ?>
    </tbody>
  </table>
</div>

<?php if ($outside): ?>
  <section class="card">
    <h2>Other sessions</h2>
    <div class="table-wrap" style="border:0">
      <table style="min-width:0">
        <tbody>
        <?php foreach ($outside as $c): ?>
          <tr>
            <td><strong><?= e($c['module_code']) ?></strong> <?= e($c['module_name']) ?></td>
            <td><?= e($c['day_of_week'] . ' ' . time_range($c['start_time'], $c['end_time'])) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
<?php endif; ?>

<?php if (!$classes): ?>
  <div class="empty"><b>No registered courses yet</b>Enroll in a course and it will appear on your timetable.</div>
<?php endif; ?>
<?php trainee_footer($base); ?>
