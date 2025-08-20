<?php
require 'database/db.php';
require 'includes/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['prayer_request'])) {
    $category = $_POST['category'];
    $request = $_POST['request'];
    $anonymous = isset($_POST['anonymous']) ? 1 : 0;
    $author = $anonymous ? 'Anonymous' : $_POST['author'];

    $stmt = $pdo->prepare("INSERT INTO prayer_requests (author, category, request, is_anonymous, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$author, $category, $request, $anonymous]);
}

// Fetch prayer requests
$stmt = $pdo->query("SELECT * FROM prayer_requests ORDER BY created_at DESC LIMIT 10");
$prayerRequests = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch testimonials
$stmt = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 5");
$testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section id="prayer" class="section">
  <div class="container">
    <div class="section-header">
      <h2>Prayer Wall & Testimonials</h2>
      <p>Share your prayer requests and celebrate God's faithfulness together</p>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
      <!-- Prayer Requests -->
      <div>
        <h3>Prayer Requests</h3>
        <form method="POST" class="card" style="padding: 1rem; margin-bottom: 1rem;">
          <input type="text" name="author" placeholder="Your Name" class="form-input" required>
          <select name="category" class="form-select" required>
            <option>Healing</option>
            <option>Family</option>
            <option>Wisdom</option>
            <option>Financial</option>
            <option>Salvation</option>
            <option>Gratitude</option>
          </select>
          <textarea name="request" placeholder="Your Prayer Request..." class="form-textarea" required></textarea>
          <label>
            <input type="checkbox" name="anonymous"> Submit anonymously
          </label>
          <button type="submit" name="prayer_request" class="btn btn-spiritual">Submit Prayer</button>
        </form>

        <?php foreach ($prayerRequests as $prayer): ?>
          <div class="card" style="padding: 1rem; margin-bottom: 1rem;">
            <strong><?= htmlspecialchars($prayer['author']) ?></strong> 
            <span style="background: #eee; padding: 0.2rem 0.5rem;"><?= htmlspecialchars($prayer['category']) ?></span>
            <p><?= nl2br(htmlspecialchars($prayer['request'])) ?></p>
            <small><?= date("M d, Y H:i", strtotime($prayer['created_at'])) ?></small>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Testimonials -->
      <div>
        <h3>Recent Testimonials</h3>
        <?php foreach ($testimonials as $testimony): ?>
          <div class="card" style="padding: 1rem; margin-bottom: 1rem;">
            <h4><?= htmlspecialchars($testimony['title']) ?></h4>
            <p><em>by <?= htmlspecialchars($testimony['author']) ?></em></p>
            <p><?= nl2br(htmlspecialchars($testimony['content'])) ?></p>
          </div>
        <?php endforeach; ?>
        <button class="btn btn-divine">Share Your Testimony</button>
        <!-- Testimony Form -->
<div class="testimony-form-container">
    <h3 class="form-title">Share Your Testimony</h3>
    <form action="submit_testimony.php" method="POST" class="testimony-form">
        
        <!-- Name -->
        <div class="form-group">
            <label for="name">Your Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" placeholder="Enter your full name" required>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Your Email <span class="required">*</span></label>
            <input type="email" id="email" name="email" placeholder="Enter your email address" required>
        </div>

        <!-- Location -->
        <div class="form-group">
            <label for="location">Location (Optional)</label>
            <input type="text" id="location" name="location" placeholder="City / Town">
        </div>

        <!-- Testimony -->
        <div class="form-group">
            <label for="testimony">Your Testimony <span class="required">*</span></label>
            <textarea id="testimony" name="testimony" rows="6" placeholder="Write your testimony here..." required></textarea>
        </div>

        <!-- Submit -->
        <div class="form-group">
            <button type="submit" class="btn btn-divine">Submit Testimony</button>
        </div>
    </form>
</div>

<style>
.testimony-form-container {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    max-width: 600px;
    margin: 30px auto;
}
.testimony-form .form-group {
    margin-bottom: 15px;
}
.testimony-form label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
}
.testimony-form input,
.testimony-form textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
}
.testimony-form textarea {
    resize: vertical;
}
.btn-divine {
    background: #6b3fa0;
    color: white;
    padding: 12px 18px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
}
.btn-divine:hover {
    background: #5a2f8c;
}
.required {
    color: red;
}
</style>

      </div>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
