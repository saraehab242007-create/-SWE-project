<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Professional Training Academy</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand-lockup" href="index.php">
    <img src="/my-app/public/assets/logo-mark-light.png" alt="Professional Training Academy" style="height:56px;width:auto">
    <span>Professional<br>Training Academy</span>
  </a>
  <button class="nav-toggle" id="nav-toggle" aria-label="Menu" aria-controls="site-nav"><?= icon('menu') ?></button>
  <nav class="site-nav" id="site-nav" aria-label="Main">
    <a href="index.php" class="active">Home</a>
    <a href="#about">About</a>
    <a href="#courses">Courses</a>
    <a href="#contact">Contact</a>
    <a href="<?= BASE_URL ?>/login" class="btn btn-gold">Get Started <?= icon('arrow') ?></a>
  </nav>
</header>

<section class="hero" id="home">
  <div class="hero-inner">
    <h1>Professional<br>Training Academy</h1>
    <hr class="gold-rule">
    <p>Enhance Your Skills. Build Your Future.<br>With Our Professional Training Programs.</p>
    <a href="<?= BASE_URL ?>/login" class="btn btn-gold">Get Started <?= icon('arrow') ?></a>
  </div>
  <div class="hero-points">
    <div><?= icon('certificate') ?> Certified Programs</div>
    <div><?= icon('users') ?> Expert Instructors</div>
    <div><?= icon('chart') ?> Better Career Opportunities</div>
  </div>
  <a href="#about" class="scroll-down" aria-label="Scroll down"><?= icon('chevron') ?></a>
</section>

<section class="section section-white" id="about">
  <div class="section-inner">
    <h2>Training that fits around your career</h2>
    <p class="lead">The Academy gives trainees one place to enrol in modules, follow a weekly timetable, submit assignments and track their grades, with instructors and administrators managing every step.</p>
  </div>
</section>

<section class="section" id="courses">
  <div class="section-inner">
    <h2>Four tiers, one clear path</h2>
    <p class="lead">Each tier groups the modules for a stage of your training. Pick the tier that matches your level and enrol in the courses offered for it.</p>
    <div class="tier-grid">
      <?php foreach ($TIERS as $t): ?>
        <article class="tier-card"><h3><?= e($t['name']) ?></h3><p><?= e($t['description']) ?></p></article>
      <?php endforeach; ?>
      <?php if (!$TIERS): ?><p class="lead">Tiers will appear here once the admin adds them.</p><?php endif; ?>
    </div>
  </div>
</section>

<section class="section section-white" id="contact">
  <div class="section-inner">
    <h2>Contact us</h2>
    <div class="contact-grid">
      <div><?= icon('pin') ?><span>Academy Campus<br>Cairo, Egypt</span></div>
      <div><?= icon('phone') ?><span>+20 100 000 0000</span></div>
      <div><?= icon('mail') ?><span>TrainingACC@academy.example</span></div>
    </div>
  </div>
</section>

<footer class="site-footer">
  <img src="/my-app/public/assets/logo-mark-light.png" alt="Professional Training Academy">
  <div>&copy; <?= date('Y') ?> Professional Training Academy</div>
</footer>
<script src="../../../public/js/app.js"></script>
</body>
</html>