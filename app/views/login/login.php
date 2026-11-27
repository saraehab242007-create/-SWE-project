<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | Professional Training Academy</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/my-app/public/css/style.css">
</head>
<body>
<div class="login-page">
  <div class="login-visual" role="img" aria-label="Academy building"></div>

  <section class="login-panel">
    <div class="login-card">
      <img class="logo" src="/my-app/public/assets/logo-full.png" alt="Professional Training Academy">
      <h1>Welcome Back</h1>
      <p class="sub">Log in to access your account</p>

      <?php if ($error): ?>
        <div class="alert alert-err" role="alert"><?= icon('alert') ?><div><?= e($error) ?></div></div>
      <?php endif; ?>

      <form method="post" action="/my-app/public/login/authenticate">
        <div class="field">
          <?= icon('mail') ?>
          <input type="email" name="email" placeholder="Email Address" aria-label="Email address" autocomplete="username" required>
        </div>
        <div class="field">
          <?= icon('lock') ?>
          <input type="password" id="password" name="password" placeholder="Password" aria-label="Password" autocomplete="current-password" required>
          <button type="button" class="pw-toggle" data-toggle-password="password" aria-label="Show password"><?= icon('eye') ?></button>
        </div>
        <div class="row-between">
          <label><input type="checkbox" name="remember" checked> Remember me</label>
          <span></span>
          <a href="#">Forgot password?</a>
        </div>
        <button class="btn btn-navy btn-block" type="submit">Login <?= icon('arrow') ?></button>
        <div class="divider">or</div>
        <a class="btn btn-navy btn-block" href="/my-app/public/signup">Register <?= icon('arrow') ?></a>
      </form>

      <div class="divider">or</div>
      <a class="home-link" href="/my-app/public/home">Return to Home</a>
      <details class="demo-box">
        <summary>Demo accounts (front-end only)</summary>
        <p style="margin:.5rem 0 0">
          Admin: <code>admin@academy.com</code> / <code>admin123</code><br>
          Instructor: <code>instructor@academy.com</code> / <code>teacher123</code><br>
          Trainee: <code>trainee@academy.com</code> / <code>student123</code>
        </p>
      </details>
      
    </div>
    <svg class="login-curve" viewBox="0 0 260 150" preserveAspectRatio="none" aria-hidden="true">
      <path d="M0 150 C90 140 200 100 260 20 L260 150 Z" fill="#0f2349"/>
      <path d="M0 150 C90 140 200 100 260 20" fill="none" stroke="#c49a52" stroke-width="5"/>
    </svg>
    </div>
  </section>
</div>
<script src="/my-app/public/js/app.js"></script>
</body>
</html>