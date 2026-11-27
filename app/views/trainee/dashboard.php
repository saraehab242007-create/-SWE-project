<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$base = '/my-app/public/';
$pageTitle = 'Trainee Dashboard';
$active = 'dashboard';
trainee_header($pageTitle, $active, $base);

if (!isset($trainee)) {
    $trainee = ['tier_name' => 'Unassigned'];
}
if (!isset($qualifiedCount)) {
    $qualifiedCount = 0;
}
if (!isset($enrolledCount)) {
    $enrolledCount = 0;
}
if (!isset($nextClass)) {
    $nextClass = 'No classes yet';
}
?>

<div class="banner">
  <h1>Welcome to Professional Training Academy</h1>
</div>

<section id="dashboard">
  <h2>
    Trainee Dashboard
    <span class="tag">Assigned Level: <?php echo htmlspecialchars($trainee['tier_name']); ?></span>
  </h2>

  <div class="grid">
    <div class="card">
      <strong>Qualified Courses:</strong> <?php echo $qualifiedCount; ?> Open
    </div>
    <div class="card">
      <strong>Enrolled:</strong> <?php echo $enrolledCount; ?> Course(s)
    </div>
    <div class="card">
      <strong>Next Class:</strong> <?php echo htmlspecialchars($nextClass); ?>
    </div>
  </div>
</section>

<?php trainee_footer($base); ?>