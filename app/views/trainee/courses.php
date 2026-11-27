<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$base = '/my-app/public/';
$pageTitle = 'Available Courses';
$active = 'courses';
trainee_header($pageTitle, $active, $base);

if (!isset($traineeTierId)) {
    $traineeTierId = 0;
}
?>

<div class="banner">
  <h1>Welcome to Professional Training Academy</h1>
</div>

<section id="courses">
  <h2>Available Courses</h2>

  <div class="grid">
    <?php
    $hasCourses = false;

    if (isset($result)) {
        while ($course = $result->fetch()) {
            $hasCourses = true;
    ?>
            <div class="card">
              <span class="tag"><?php echo htmlspecialchars($course['tier_name']); ?></span>
              <h3><?php echo htmlspecialchars($course['module_name']); ?></h3>
              <p><?php echo htmlspecialchars($course['day_of_week'] . ' ' . $course['start_time'] . ' - ' . $course['end_time']); ?></p>

              <?php if ($course['is_enrolled'] == 1): ?>
                <span class="btn btn-disabled">Enrolled</span>
              <?php elseif ($course['tier_id'] > $traineeTierId): ?>
                <span class="btn btn-disabled">Locked (Higher Tier)</span>
              <?php else: ?>
                <form method="POST" action="/my-app/public/trainee/enroll">
                  <input type="hidden" name="offering_id" value="<?php echo $course['offering_id']; ?>">
                  <button type="submit" class="btn">Enroll</button>
                </form>
              <?php endif; ?>
            </div>
    <?php
        }
    }

    if ($hasCourses == false) {
        echo '<div class="card"><p>No courses available right now.</p></div>';
    }
    ?>
  </div>
</section>

<?php if (isset($errorMessage) && $errorMessage != ''): ?>
  <div id="conflict" class="modal" style="display: flex;">
    <div class="modal-box">
      <h3>Schedule Conflict!</h3>
      <p><?php echo htmlspecialchars($errorMessage); ?></p>
      <a href="/my-app/public/trainee/courses" class="btn">Close</a>
    </div>
  </div>
<?php endif; ?>

<?php trainee_footer($base); ?>