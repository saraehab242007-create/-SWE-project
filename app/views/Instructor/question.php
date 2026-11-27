<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$pageTitle = 'Question Management'; $active = 'question';
instructor_header($pageTitle, $active);
$hasQuestion = $course['question'] !== '';
?>
<?php if ($notice): ?><div class="alert alert-ok" role="status"><?= icon('check') ?><div><?= e($notice) ?></div></div><?php endif; ?>

<div class="split">
  <section class="card">
    <form method="get" class="toolbar">
      <div class="form-row" style="margin:0;flex:1">
        <label for="course">Course</label>
        <select id="course" name="course" onchange="this.form.submit()">
          <?php foreach ($courses as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= $courseId === $c['id'] ? 'selected' : '' ?>>
              <?= e($c['name'] . ' · ' . $c['code'] . ' · Tier ' . $c['tier']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <noscript><button class="btn btn-ghost btn-sm">Load</button></noscript>
    </form>

    <form method="post" novalidate>
      <input type="hidden" name="course_id" value="<?= (int) $courseId ?>">
      <div class="<?= row_class($errors, 'question') ?>">
        <label for="question">Course question</label>
        <textarea id="question" name="question" rows="6" required><?= e($_POST['question'] ?? $course['question']) ?></textarea>
        <?= field_error($errors, 'question') ?>
      </div>
      <p style="color:var(--muted);font-size:.92rem">Only one question is allowed per course. Saving again replaces it.</p>
      <div class="form-actions">
        <button class="btn btn-navy" type="submit">Save question</button>
        <a class="btn btn-ghost" href="/my-app/public/instructor/courses">Cancel</a>
      </div>
    </form>
  </section>

  <section class="card">
    <h2>Course status</h2>
    <p><span class="badge <?= $hasQuestion ? 'gold' : '' ?>"><?= $hasQuestion ? 'Question added' : 'No question yet' ?></span></p>
    <div class="stat-grid" style="grid-template-columns:1fr">
      <div class="stat"><div><b><?= (int) $course['trainees'] ?></b><span>Trainees enrolled</span></div></div>
      <div class="stat"><div><b><?= (int) $course['submitted'] ?></b><span>Answers submitted</span></div></div>
      <div class="stat"><div><b><?= (int) $course['graded'] ?></b><span>Graded</span></div></div>
    </div>
  </section>
</div>
<?php instructor_footer(); ?>