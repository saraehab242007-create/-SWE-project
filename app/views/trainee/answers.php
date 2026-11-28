<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$base = '../'; $pageTitle = 'My Answers'; $active = 'answers';
trainee_header($pageTitle, $active, $base);

$rows   = $rows ?? [];
$notice = $notice ?? '';
$error  = $error ?? '';
?>
<?php if ($notice): ?><div class="alert alert-ok" role="status"><?= icon('check') ?><div><?= e($notice) ?></div></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-err" role="alert"><?= icon('alert') ?><div><?= e($error) ?></div></div><?php endif; ?>

<div class="page-head">
  <p>Each course has one question from your instructor. Upload your answer as a PDF, DOC, DOCX or TXT file (max 2 MB).</p>
</div>

<?php foreach ($rows as $r):
    $hasQuestion = $r['question_text'] !== null;
    $submitted   = $r['submission_id'] !== null;
    $graded      = $r['grade'] !== null;
?>
  <section class="card">
    <h2><?= e($r['module_code'] . ' - ' . $r['module_name']) ?> <span class="badge gold"><?= e($r['tier_name']) ?></span></h2>

    <?php if (!$hasQuestion): ?>
      <div class="empty"><b>No question yet</b>Your instructor has not added a question for this course.</div>
    <?php else: ?>
      <p><strong>Question:</strong><br><?= nl2br(e($r['question_text'])) ?></p>

      <?php if ($submitted): ?>
        <p>
          Your answer: <strong><?= e(answer_name($r['file_path'])) ?></strong>
          (<?= e($r['upload_date']) ?>)
          <span class="badge <?= $graded ? 'gold' : '' ?>"><?= $graded ? 'Graded' : 'Awaiting grade' ?></span>
        </p>
      <?php endif; ?>

      <?php if ($graded): ?>
        <p><strong>Grade:</strong> <?= (int) $r['grade'] ?> / 100</p>
      <?php else: ?>
        <form method="post" action="<?= BASE_URL ?>/trainee/upload" enctype="multipart/form-data">
          <input type="hidden" name="enrollment_id" value="<?= (int) $r['enrollments_id'] ?>">
          <div class="form-row">
            <label for="file-<?= (int) $r['enrollments_id'] ?>"><?= $submitted ? 'Replace your answer file' : 'Answer file' ?></label>
            <input type="file" id="file-<?= (int) $r['enrollments_id'] ?>" name="answer_file" accept=".pdf,.doc,.docx,.txt" required>
          </div>
          <div class="form-actions">
            <button class="btn btn-navy" type="submit"><?= icon('plus') ?> <?= $submitted ? 'Replace answer' : 'Upload answer' ?></button>
          </div>
        </form>
      <?php endif; ?>
    <?php endif; ?>
  </section>
<?php endforeach; ?>

<?php if (!$rows): ?>
  <div class="empty"><b>No registered courses yet</b>Enroll in a course to see its question here.</div>
<?php endif; ?>
<?php trainee_footer($base); ?>