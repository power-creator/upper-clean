<?php
// add_event.php
require 'database/db.php';
require 'includes/header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $date = $_POST['event_date'] ?? '';
    $time = $_POST['event_time'] ?? null;
    $location = trim($_POST['location'] ?? '');

    if ($title === '' || $date === '') {
        $errors[] = "Title and date are required.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, event_time, location) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $date, $time ?: null, $location]);
        header("Location: events.php");
        exit;
    }
}
?>

<div class="card">
  <h2>Add Event</h2>

  <?php if($errors): ?>
    <div style="color:#a00;margin-bottom:12px">
      <?php foreach($errors as $err) echo "<div>".htmlspecialchars($err)."</div>"; ?>
    </div>
  <?php endif; ?>

  <form method="post">
    <div style="margin-bottom:8px">
      <label>Title</label><br>
      <input name="title" required style="width:100%;padding:8px" />
    </div>
    <div style="margin-bottom:8px">
      <label>Date</label><br>
      <input type="date" name="event_date" required />
    </div>
    <div style="margin-bottom:8px">
      <label>Time</label><br>
      <input type="time" name="event_time" />
    </div>
    <div style="margin-bottom:8px">
      <label>Location</label><br>
      <input name="location" style="width:100%;padding:8px" />
    </div>
    <div style="margin-bottom:8px">
      <label>Description</label><br>
      <textarea name="description" style="width:100%;padding:8px" rows="4"></textarea>
    </div>
    <button class="btn" type="submit">Save Event</button>
  </form>
</div>

<?php require 'includes/footer.php'; ?>
