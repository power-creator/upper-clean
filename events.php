<?php
// events.php
require 'database/db.php';
require 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date, event_time");
$events = $stmt->fetchAll();
?>
<div class="card">
  <h2>All Events <a class="btn" href="add_event.php" style="float:right">Add Event</a></h2>
  <?php if(!$events): ?>
    <p>No events yet.</p>
  <?php else: ?>
    <table style="width:100%;border-collapse:collapse">
      <thead>
        <tr style="text-align:left;border-bottom:1px solid #eee">
          <th>Title</th><th>Date</th><th>Time</th><th>Location</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($events as $e): ?>
          <tr>
            <td><?= htmlspecialchars($e['title']) ?></td>
            <td><?= htmlspecialchars($e['event_date']) ?></td>
            <td><?= $e['event_time'] ? htmlspecialchars(substr($e['event_time'],0,5)) : '-' ?></td>
            <td><?= htmlspecialchars($e['location']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>
