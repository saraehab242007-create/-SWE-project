<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Weekly Timetable</title>
 <link rel="stylesheet" href="styling.css" />
</head>
<body>

  <div class="banner">
    <h1>Welcome to Professional Training Academy</h1>
  </div>

  <nav>
    <a href="dashboard.php"  target="_self">Dashboard</a>
    <a href="courses.php"  target="_self">Available Courses</a>
    <a href="timetable.php"  target="_self" class="active">Weekly Timetable</a>
  </nav>

  <section id="timetable">
    <h2>Weekly Timetable</h2>
    <table class="timetable">
      <thead>
        <tr>
          <th>Time</th><th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <th>9:00</th>
          <td></td>
          <td></td>
          <td></td>
          <td rowspan="3" style="background:#fdf8ee; font-weight:600; text-align:center;">Frontend Basics<br><small>(9:00–11:00)</small></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <th>10:00</th>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <th>11:00</th>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <th>12:00</th>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <th>1:00</th>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <th>2:00</th>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <th>3:00</th>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
      </tbody>
    </table>
  </section>

</body>
</html>