<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Available Courses</title>
  <link rel="stylesheet" href="styling.css" />
</head>
<body>

  <div class="banner">
    <h1>Welcome to Professional Training Academy</h1>
    
  </div>

  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="courses.php" class="active">Available Courses</a>
    <a href="timetable.php">Weekly Timetable</a>
  </nav>

  <section id="courses">
    <h2>Available Courses</h2>
    <div class="grid">
      <div class="card">
        <span class="tag">Tier 1</span>
        <h3>Frontend Basics</h3>
        <p>Wed 09:00–11:00 (2 hrs)</p>
        <span class="btn btn-disabled">Enrolled</span>
      </div>

      <div class="card">
        <span class="tag">Tier 1</span>
        <h3>Discrete</h3>
        <p>Fri 1:00–3:00</p>
        <a href="timetable.php" class="btn">Enroll</a>
      </div>

      <div class="card">
        <span class="tag">Tier 2</span>
        <h3>UI/UX Systems</h3>
        <p>Mon 10:00–12:00</p>
        <a href="timetable.php" class="btn">Enroll</a>
      </div>
      
      <div class="card">
        <span class="tag">Tier 2</span>
        <h3>Database Basics</h3>
        <p>Tue 9:00–11:00</p>
        <a href="timetable.php" class="btn">Enroll</a>
      </div>
      
      <div class="card" style="opacity:0.65;">
        <span class="tag">Tier 3</span>
        <h3>Data Structure</h3>
        <p>Fri 8:00–10:00</p>
        <span class="btn btn-disabled">Locked (Requires Tier 3)</span>
      </div>

      <div class="card" style="opacity:0.65;">
        <span class="tag">Tier 3</span>
        <h3>Quality Assuring</h3>
        <p>Fri 10:00–1:00</p>
        <span class="btn btn-disabled">Locked (Requires Tier 3)</span>
      </div>
    </div>
  </section>

  <div id="conflict" class="modal">
    <div class="modal-box">
      <h3 style="color:#dc2626; margin-bottom:0.5rem;">Schedule Conflict!</h3>
      <a href="#" class="btn">Close</a>
    </div>
  </div>

</body>
</html>