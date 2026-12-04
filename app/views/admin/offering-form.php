<?php
require_once dirname(__DIR__, 3) . '/core/helpers.php';
$base = '../';
$isEdit = !empty($offering);
$pageTitle = $isEdit ? 'Edit Course Offering' : 'Schedule Course Offering';
$active = 'offerings';

$modules     = $modules ?? [];
$instructors = $instructors ?? [];
$rooms       = $rooms ?? [];
$days        = $days ?? [];
$slots       = $slots ?? [];
$old         = $old ?? [];
$errors      = $errors ?? [];

admin_header($pageTitle, $active, $base);
?>

<div class="page-head">
  <p>Assign a module to an instructor, room, day, and fixed 2-hour time slot.</p>
  <a class="btn btn-ghost btn-sm" href="<?= BASE_URL ?>/course-offering">View Master Schedule</a>
</div>

<section class="card">
  <form method="post" action="<?= BASE_URL ?>/course-offering/<?= $isEdit ? 'update' : 'store' ?>">
    <?php if ($isEdit): ?>
      <input type="hidden" name="offering_id" value="<?= (int) $offering['offering_id'] ?>">
    <?php endif; ?>

    <div class="<?= row_class($errors, 'module_id') ?>">
      <label for="module_id">Module</label>
      <select id="module_id" name="module_id" required>
        <option value="">Choose module</option>
        <?php foreach ($modules as $m): ?>
          <option value="<?= (int) $m['module_id'] ?>" <?= ((int) ($old['module_id'] ?? 0)) === (int) $m['module_id'] ? 'selected' : '' ?>>
            <?= e($m['module_code'] . ' - ' . $m['module_name'] . ' (' . $m['tier_name'] . ' | ' . $m['term'] . ')') ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?= field_error($errors, 'module_id') ?>
    </div>

    <div class="<?= row_class($errors, 'instructor_id') ?>">
      <label for="instructor_id">Instructor</label>
      <select id="instructor_id" name="instructor_id" required>
        <option value="">Choose instructor</option>
        <?php foreach ($instructors as $inst): ?>
          <?php $name = trim($inst['title'] . ' ' . $inst['first_name'] . ' ' . $inst['last_name']); ?>
          <option value="<?= (int) $inst['instructor_id'] ?>" <?= ((int) ($old['instructor_id'] ?? 0)) === (int) $inst['instructor_id'] ? 'selected' : '' ?>>
            <?= e($name . ' (' . $inst['department'] . ')') ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?= field_error($errors, 'instructor_id') ?>
    </div>

    <div class="<?= row_class($errors, 'room_id') ?>">
      <label for="room_id">Room</label>
      <select id="room_id" name="room_id" required>
        <option value="">Choose room</option>
        <?php foreach ($rooms as $room): ?>
          <option value="<?= (int) $room['room_id'] ?>" <?= ((int) ($old['room_id'] ?? 0)) === (int) $room['room_id'] ? 'selected' : '' ?>>
            <?= e($room['room_name'] . ' (Capacity: ' . $room['capacity'] . ')') ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?= field_error($errors, 'room_id') ?>
    </div>

    <div class="<?= row_class($errors, 'day_of_week') ?>">
      <label for="day_of_week">Day</label>
      <select id="day_of_week" name="day_of_week" required>
        <option value="">Choose day</option>
        <?php foreach ($days as $day): ?>
          <option value="<?= e($day) ?>" <?= ($old['day_of_week'] ?? '') === $day ? 'selected' : '' ?>>
            <?= e($day) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?= field_error($errors, 'day_of_week') ?>
    </div>

    <div class="<?= row_class($errors, 'start_time') ?>">
      <label for="start_time">2-Hour Time Slot</label>
      <select id="start_time" name="start_time" required>
        <option value="">Choose time slot</option>
        <?php foreach ($slots as $start => $label): ?>
          <option value="<?= e($start) ?>" <?= ($old['start_time'] ?? '') === $start ? 'selected' : '' ?>>
            <?= e($label) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?= field_error($errors, 'start_time') ?>
    </div>

    <div class="quick">
      <button type="submit" class="btn btn-navy btn-sm"><?= icon('check') ?> <?= $isEdit ? 'Update Offering' : 'Save Offering' ?></button>
      <a class="btn btn-ghost btn-sm" href="<?= BASE_URL ?>/course-offering">Cancel</a>
    </div>
  </form>
</section>

<?php admin_footer($base); ?>