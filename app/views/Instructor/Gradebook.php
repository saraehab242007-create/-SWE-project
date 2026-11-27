<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$pageTitle = 'Gradebook'; $active = 'gradebook';
instructor_header($pageTitle, $active);
?>
<?php if ($notice): ?><div class="alert alert-ok" role="status"><?= icon('check') ?><div><?= e($notice) ?></div></div><?php endif; ?>
<?php if ($errors): ?><div class="alert alert-err" role="alert"><?= icon('alert') ?><div>Some grades are invalid. Use whole numbers from 0 to 100.</div></div><?php endif; ?>

<form class="toolbar" method="get">
  <label class="sr-only" for="course">Course</label>
  <select id="course" name="course" onchange="this.form.submit()">
    <?php foreach ($courses as $c): ?>
      <option value="<?= (int) $c['id'] ?>" <?= $courseId === $c['id'] ? 'selected' : '' ?>>
        <?= e($c['name'] . ' · ' . $c['code']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <noscript><button class="btn btn-ghost btn-sm">Load</button></noscript>
  <span style="color:var(--muted)">
    <strong><?= e($course['name']) ?> · <?= e($course['code']) ?></strong>
    · Tier <?= e($course['tier']) ?> · <?= e($course['term']) ?> · <?= (int) $course['trainees'] ?> trainees
  </span>
</form>

<form method="post">
  <input type="hidden" name="course_id" value="<?= (int) $courseId ?>">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Trainee</th><th>Submitted</th><th>Answer file</th><th>Grade /100</th><th>Status</th></tr>
      </thead>
      <tbody>
      <?php foreach ($submissions as $n => $s):
          $missing = $s['file'] === '';
          if ($missing)                 { $status = 'Missing'; }
          elseif ($s['grade'] === null) { $status = 'Pending'; }
          else                          { $status = 'Graded'; }
      ?>
        <tr>
          <td><?= $n + 1 ?></td>
          <td><?= e($s['name']) ?></td>
          <td><?= $missing ? 'Not submitted' : e($s['submitted']) ?></td>
          <td><?= $missing ? 'No file' : '<a href="#">' . e($s['file']) . '</a>' ?></td>
          <td>
            <input type="number" name="grade[<?= (int) $s['id'] ?>]" min="0" max="100"
                   value="<?= e($s['grade'] ?? '') ?>" <?= $missing ? 'disabled' : '' ?>
                   aria-label="Grade for <?= e($s['name']) ?>" style="width:5.5rem">
            <?= field_error($errors, (string) $s['id']) ?>
          </td>
          <td><span class="badge <?= $status === 'Graded' ? 'gold' : '' ?>"><?= e($status) ?></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="form-actions">
    <button class="btn btn-navy" type="submit">Save grades</button>
  </div>
</form>
<?php instructor_footer(); ?>
