<?php

if (session_status() === PHP_SESSION_NONE) { session_start(); }

const ROLE_NAMES = [1 => 'admin', 2 => 'instructor', 3 => 'trainee'];

function current_user(): ?array
{
    if (empty($_SESSION['user_id']) || empty($_SESSION['role_id'])) {
        return null;
    }

    return [
        'id'   => (int) $_SESSION['user_id'],
        'role' => ROLE_NAMES[$_SESSION['role_id']] ?? '',
        'name' => $_SESSION['user_name'] ?? 'User',
    ];
}

function dashboard_for(string $role): string
{
    return [
        'admin'      => '/my-app/public/admin',
        'instructor' => '/my-app/public/instructor',
        'trainee'    => '/my-app/public/trainee',
    ][$role] ?? '/my-app/public/login';
}

function require_role(string $role, string $base = '../'): void
{
    $u = current_user();

    if (!$u) {
        header('Location: /my-app/public/login');
        exit;
    }

    if ($u['role'] !== $role) {
        header('Location: ' . dashboard_for($u['role']));
        exit;
    }
}

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function old(string $key, string $default = ''): string
{
    $v = $_POST[$key] ?? $_SESSION['signup_data'][$key] ?? $default;

    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function check_signup_errors(): void
{
    if (!empty($_SESSION['signup_errors'])) {

        foreach ($_SESSION['signup_errors'] as $error) {
            echo '<div class="alert alert-err">';
            echo htmlspecialchars($error);
            echo '</div>';
        }

        unset($_SESSION['signup_errors']);
    }
}

function clear_signup_data(): void
{
    unset($_SESSION['signup_data']);
}

function field_error(array $errors, string $key): string {
    return isset($errors[$key]) ? '<div class="error">' . e($errors[$key]) . '</div>' : '';
}

function row_class(array $errors, string $key): string {
    return isset($errors[$key]) ? 'form-row invalid' : 'form-row';
}

// "08:00:00" + "10:00:00" -> "08:00 - 10:00" (end defaults to start + 2 hours)
function time_range(?string $start, ?string $end = null): string {
    if (!$start) {
        return '';
    }

    $from = substr($start, 0, 5);
    $to   = $end ? substr($end, 0, 5) : date('H:i', strtotime($start . ' +2 hours'));

    return $from . ' - ' . $to;
}

// "a1b2c3d4e5f60718_report.pdf" -> "report.pdf"
function answer_name(?string $path): string {
    $name = basename((string) $path);
    $pos  = strpos($name, '_');

    return $pos === false ? $name : substr($name, $pos + 1);
}

function icon(string $name, string $extra = ''): string {
    static $paths = [
        'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'lock'      => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
        'eye'       => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'certificate'=> '<rect x="3" y="4" width="18" height="12" rx="1.5"/><circle cx="12" cy="10" r="2.5"/><path d="M9.5 16.5 8.5 21l3.5-2 3.5 2-1-4.5"/>',
        'users'     => '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.5"/><path d="M17 14c2.5 0 4 2 4 5"/>',
        'chart'     => '<path d="M5 20v-6M11 20V9M17 20V4M3 20h18"/>',
        'chevron'   => '<path d="m6 9 6 6 6-6"/>',
        'dashboard' => '<rect x="3" y="3" width="8" height="9" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="14" width="8" height="7" rx="1.5"/>',
        'layers'    => '<path d="m12 3 9 5-9 5-9-5z"/><path d="m3 13 9 5 9-5"/>',
        'book'      => '<path d="M5 4h14v16H7a2 2 0 0 1-2-2z"/><path d="M5 18a2 2 0 0 1 2-2h12"/>',
        'person'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
        'plus'      => '<path d="M12 5v14M5 12h14"/>',
        'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
        'edit'      => '<path d="M4 20h4L19 9l-4-4L4 16z"/><path d="m13.5 6.5 4 4"/>',
        'trash'     => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6"/>',
        'logout'    => '<path d="M10 4H5v16h5M15 8l4 4-4 4M19 12H9"/>',
        'menu'      => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'check'     => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
        'alert'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 16.5v.5"/>',
        'phone'     => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
        'pin'       => '<path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'key'       => '<circle cx="8" cy="15" r="4"/><path d="m11 12 9-9M16 7l3 3"/>',
        'x'         => '<path d="M6 6l12 12M18 6 6 18"/>',
    ];
    return '<svg class="icon ' . e($extra) . '" viewBox="0 0 24 24" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

$TIERS       = [];
$MODULES     = [];
$INSTRUCTORS = [];

$TERMS       = ['Semester 1', 'Semester 2'];
$DEPARTMENTS = ['Information Technology', 'Business Administration', 'Engineering'];

$TRAINEE_COUNT = 0;


/* ------------------------------------------------------------------
   Admin layout
------------------------------------------------------------------ */

function admin_header(string $pageTitle, string $active, string $base = '../'): void {
    require_role('admin', $base);
    $user = current_user();
    $root = '/my-app/public';
    $nav = [
        'dashboard'   => ['Dashboard',   $root . '/admin',             'dashboard'],
        'tiers'       => ['Tiers',       $root . '/tier',              'layers'],
        'modules'     => ['Modules',     $root . '/module',            'book'],
        'instructors' => ['Instructors', $root . '/admin-instructor',  'person'],
        'trainees'    => ['Trainees',    $root . '/admin-trainee',     'users'],
        'offerings'   => ['Schedule',    $root . '/course-offering',   'layers'],
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | Professional Training Academy</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $root ?>/css/style.css">
</head>
<body>
<div class="app">
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <a class="brand-lockup" href="<?= $root ?>/admin">
        <img src="<?= $root ?>/assets/logo-mark-light.png" alt="Professional Training Academy">
        <span>Professional<br>Training Academy</span>
      </a>
    </div>
    <nav class="side-nav" aria-label="Admin">
      <div class="group">Academy structure</div>
      <?php foreach ($nav as $key => [$label, $href, $ic]): ?>
        <a href="<?= $href ?>" class="<?= $active === $key ? 'active' : '' ?>"><?= icon($ic) ?> <?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="side-user">
      <strong><?= e($user['name']) ?></strong>
      <span>Administrator</span><br>
      <a href="<?= $root ?>/logout"><?= icon('logout') ?> Log out</a>
    </div>
  </aside>
  <div class="main">
    <header class="topbar">
      <button class="menu-btn" id="menu-btn" aria-label="Open menu" aria-controls="sidebar"><?= icon('menu') ?></button>
      <h1><?= e($pageTitle) ?></h1>
    </header>
    <main class="content">
<?php
}

function admin_footer(string $base = '../'): void {
?>
</main>
  </div>
</div>
<script src="/my-app/public/js/app.js"></script>
</body>
</html>
<?php
}


/* ------------------------------------------------------------------
   Instructor layout
------------------------------------------------------------------ */

function instructor_header(string $pageTitle, string $active): void {
    require_role('instructor');
    $user = current_user();
    $root = '/my-app/public';
    $nav = [
        'dashboard' => ['Dashboard',  $root . '/instructor',           'dashboard'],
        'courses'   => ['My Courses', $root . '/instructor/courses',   'book'],
        'question'  => ['Question',   $root . '/instructor/question',  'edit'],
        'gradebook' => ['Gradebook',  $root . '/instructor/gradebook', 'check'],
        'profile'   => ['Profile',    $root . '/instructor/profile',   'person'],
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | Professional Training Academy</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $root ?>/css/style.css">
</head>
<body>
<div class="app">
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <a class="brand-lockup" href="<?= $root ?>/instructor">
        <img src="<?= $root ?>/assets/logo-mark-light.png" alt="Professional Training Academy">
        <span>Professional<br>Training Academy</span>
      </a>
    </div>
    <nav class="side-nav" aria-label="Instructor">
      <div class="group">Teaching</div>
      <?php foreach ($nav as $key => [$label, $href, $ic]): ?>
        <a href="<?= $href ?>" class="<?= $active === $key ? 'active' : '' ?>"><?= icon($ic) ?> <?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="side-user">
      <strong><?= e($user['name']) ?></strong>
      <span>Instructor</span><br>
      <a href="<?= $root ?>/logout"><?= icon('logout') ?> Log out</a>
    </div>
  </aside>
  <div class="main">
    <header class="topbar">
      <button class="menu-btn" id="menu-btn" aria-label="Open menu" aria-controls="sidebar"><?= icon('menu') ?></button>
      <h1><?= e($pageTitle) ?></h1>
    </header>
    <main class="content">
<?php
}

function instructor_footer(): void {
?>
</main>
  </div>
</div>
<script src="/my-app/public/js/app.js"></script>
</body>
</html>
<?php
}


/* ------------------------------------------------------------------
   Trainee layout (same look as the admin layout)
------------------------------------------------------------------ */

function trainee_header(string $pageTitle, string $active, string $base = '../'): void {
    require_role('trainee', $base);
    $user = current_user();
    $root = '/my-app/public';
    $nav = [
        'dashboard'  => ['Dashboard',         $root . '/trainee',            'dashboard'],
        'courses'    => ['Available Courses', $root . '/trainee/courses',    'book'],
        'timetable'  => ['My Timetable',      $root . '/trainee/timetable',  'layers'],
        'answers'    => ['My Answers',        $root . '/trainee/answers',    'edit'],
        'transcript' => ['Transcript',        $root . '/trainee/transcript', 'certificate'],
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | Professional Training Academy</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $root ?>/css/style.css">
</head>
<body>
<div class="app">
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <a class="brand-lockup" href="<?= $root ?>/trainee">
        <img src="<?= $root ?>/assets/logo-mark-light.png" alt="Professional Training Academy">
        <span>Professional<br>Training Academy</span>
      </a>
    </div>
    <nav class="side-nav" aria-label="Trainee">
      <div class="group">Trainee portal</div>
      <?php foreach ($nav as $key => [$label, $href, $ic]): ?>
        <a href="<?= $href ?>" class="<?= $active === $key ? 'active' : '' ?>"><?= icon($ic) ?> <?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="side-user">
      <strong><?= e($user['name']) ?></strong>
      <span>Trainee</span><br>
      <a href="<?= $root ?>/logout"><?= icon('logout') ?> Log out</a>
    </div>
  </aside>
  <div class="main">
    <header class="topbar">
      <button class="menu-btn" id="menu-btn" aria-label="Open menu" aria-controls="sidebar"><?= icon('menu') ?></button>
      <h1><?= e($pageTitle) ?></h1>
    </header>
    <main class="content">
<?php
}

function trainee_footer(string $base = '../'): void {
?>
</main>
  </div>
</div>
<script src="/my-app/public/js/app.js"></script>
</body>
</html>
<?php
}


/* ------------------------------------------------------------------
   Shared delete-confirmation dialog (app.js wires it up)
------------------------------------------------------------------ */

function delete_dialog(string $action): void {
?>
<dialog id="confirm-delete" class="dialog">
  <form method="post" action="<?= e($action) ?>">
    <h2>Delete <span data-name>this record</span>?</h2>
    <p>This cannot be undone.</p>
    <input type="hidden" name="id" value="">
    <div class="quick">
      <button type="button" class="btn btn-ghost btn-sm" data-close>Cancel</button>
      <button type="submit" class="btn btn-navy btn-sm"><?= icon('trash') ?> Delete</button>
    </div>
  </form>
</dialog>
<?php
}