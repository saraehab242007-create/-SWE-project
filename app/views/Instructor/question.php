<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$pageTitle = 'Question Management'; $active = 'question';
instructor_header($pageTitle, $active);

$notice = $notice ?? '';
$error  = $error ?? '';
?>
<?php if ($notice): ?><div class="alert alert-ok" role="status"><?= icon('check') ?><div><?= e($notice) ?></div></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-err" role="alert"><?= icon('alert') ?><div><?= e($error) ?></div></div><?php endif; ?>

<?php if (!$course): ?>
  <div class="empty"><b>No courses assigned</b>You can add a question once the admin assigns you a course.</div>
<?php else:
    $hasQuestion = $course['assignment_id'] !== null;
?>
<div class="split">
  <section class="card">
    <form method="get" class="toolbar" action="<?= BASE_URL ?>/instructor/question">
      <div class="form-row" style="margin:0;flex:1">
        <label for="course">Course</label>
        <select id="course" name="course" onchange="this.form.submit()">
          <?php foreach ($courses as $c): ?>
            <option value="<?= (int) $c['offering_id'] ?>" <?= (int) $course['offering_id'] === (int) $c['offering_id'] ? 'selected' : '' ?>>
              <?= e($c['module_name'] . ' · ' . $c['module_code'] . ' · ' . $c['tier_name'] . ' · ' . $c['day_of_week']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <noscript><button class="btn btn-ghost btn-sm">Load</button></noscript>
    </form>

    <form method="post" action="<?= BASE_URL ?>/instructor/question" novalidate>
      <input type="hidden" name="course_id" value="<?= (int) $course['offering_id'] ?>">
      <div class="form-row">
        <label for="question">Course question</label>
        <textarea id="question" name="question" rows="6" required><?= e($course['text_question'] ?? '') ?></textarea>
      </div>
      <p style="color:var(--muted);font-size:.92rem">Only one question is allowed per course. Saving again replaces it.</p>
      <div class="form-actions">
        <button class="btn btn-navy" type="submit">Save question</button>
        <a class="btn btn-ghost" href="<?= BASE_URL ?>/instructor/courses">Cancel</a>
      </div>
    </form>
  </section>

  <section class="card">
    <h2>Course status</h2>
    <p><span class="badge <?= $hasQuestion ? 'gold' : '' ?>"><?= $hasQuestion ? 'Question added' : 'No question yet' ?></span></p>
    <div class="stat-grid" style="grid-template-columns:1fr">
      <div class="stat"><div><b><?= (int) $course['trainee_count'] ?></b><span>Trainees enrolled</span></div></div>
      <div class="stat"><div><b><?= (int) $course['submitted_count'] ?></b><span>Answers submitted</span></div></div>
      <div class="stat"><div><b><?= (int) $course['graded_count'] ?></b><span>Graded</span></div></div>
    </div>
  </section>
</div>
<?php endif; ?>
<?php instructor_footer(); ?>