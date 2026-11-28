<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$pageTitle = 'Gradebook'; $active = 'gradebook';
instructor_header($pageTitle, $active);

$notice = $notice ?? '';
$error  = $error ?? '';
?>
<?php if ($notice): ?><div class="alert alert-ok" role="status"><?= icon('check') ?><div><?= e($notice) ?></div></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-err" role="alert"><?= icon('alert') ?><div><?= e($error) ?></div></div><?php endif; ?>

<?php if (!$course): ?>
  <div class="empty"><b>No courses assigned</b>The gradebook appears once the admin assigns you a course.</div>
<?php else: ?>
<form class="toolbar" method="get" action="<?= BASE_URL ?>/instructor/gradebook">
  <label class="sr-only" for="course">Course</label>
  <select id="course" name="course" onchange="this.form.submit()">
    <?php foreach ($courses as $c): ?>
      <option value="<?= (int) $c['offering_id'] ?>" <?= (int) $course['offering_id'] === (int) $c['offering_id'] ? 'selected' : '' ?>>
        <?= e($c['module_name'] . ' · ' . $c['module_code'] . ' · ' . $c['day_of_week']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <noscript><button class="btn btn-ghost btn-sm">Load</button></noscript>
  <span style="color:var(--muted)">
    <strong><?= e($course['module_name']) ?> · <?= e($course['module_code']) ?></strong>
    · <?= e($course['tier_name']) ?> · <?= e($course['term']) ?> · <?= (int) $course['trainee_count'] ?> trainees
  </span>
</form>

<?php if ($course['assignment_id'] === null): ?>
  <div class="alert alert-info"><?= icon('alert') ?><div>No question has been added for this course yet, so trainees cannot upload answers. <a href="<?= BASE_URL ?>/instructor/question?course=<?= (int) $course['offering_id'] ?>">Add the question</a>.</div></div>
<?php endif; ?>

<form method="post" action="<?= BASE_URL ?>/instructor/gradebook">
  <input type="hidden" name="course_id" value="<?= (int) $course['offering_id'] ?>">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Trainee</th><th>Submitted</th><th>Answer file</th><th>Grade /100</th><th>Status</th></tr>
      </thead>
      <tbody>
      <?php foreach ($submissions as $n => $s):
          $submitted = $s['submission_id'] !== null;
          $graded    = $s['grade'] !== null;
          $status    = !$submitted ? 'Missing' : ($graded ? 'Graded' : 'Pending');
      ?>
        <tr>
          <td><?= $n + 1 ?></td>
          <td><?= e($s['trainees_name']) ?></td>
          <td><?= $submitted ? e(date('d M Y', strtotime($s['upload_date']))) : 'Not submitted' ?></td>
          <td>
            <?php if ($submitted): ?>
              <a href="<?= BASE_URL ?>/instructor/download/<?= (int) $s['submission_id'] ?>"><?= e(answer_name($s['file_path'])) ?></a>
            <?php else: ?>
              No file
            <?php endif; ?>
          </td>
          <td>
            <?php if ($submitted): ?>
              <input type="number" name="grade[<?= (int) $s['submission_id'] ?>]" min="0" max="100"
                     value="<?= $graded ? (int) $s['grade'] : '' ?>"
                     aria-label="Grade for <?= e($s['trainees_name']) ?>" style="width:5.5rem">
            <?php else: ?>
              <input type="number" disabled style="width:5.5rem" aria-label="No answer to grade">
            <?php endif; ?>
          </td>
          <td><span class="badge <?= $status === 'Graded' ? 'gold' : '' ?>"><?= e($status) ?></span></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$submissions): ?>
        <tr><td colspan="6"><div class="empty"><b>No trainees enrolled</b>Trainees appear here once they enroll in this course.</div></td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if ($submissions): ?>
    <div class="form-actions">
      <button class="btn btn-navy" type="submit">Save grades</button>
    </div>
  <?php endif; ?>
</form>
<?php endif; ?>
<?php instructor_footer(); ?>