<?php
$base = '../';
require_once __DIR__ . '/../includes/app.php';
require_role('trainee', $base);
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Trainee Dashboard | Professional Training Academy</title>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<main class="placeholder-page">
  <div>
    <img src="../assets/img/logo-full.png" alt="Professional Training Academy">
    <h1>Trainee Dashboard</h1>
    <p>Signed in as <?= e($user['name']) ?>. This page belongs to another team member.</p>
    <a class="btn btn-navy" href="../logout.php">Log out</a>
  </div>
</main>
</body>
</html>