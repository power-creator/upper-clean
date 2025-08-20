<?php
// index.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'database/db.php';
require 'includes/header.php';
?>

<!-- Intro Card -->
<div class="card">
  <h2>Welcome to Upper Room</h2>
  <p>Community for worship, prayer, teaching and fellowship.</p>
</div>

<?php
// show next 3 upcoming events
$stmt = $pdo->prepare("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date, event_time LIMIT 3");
$stmt->execute();
$events = $stmt->fetchAll();
?>

<?php if ($events): ?>
  <div class="card">
    <h3>Upcoming Events</h3>
    <ul>
      <?php foreach ($events as $e): ?>
        <li>
          <strong><?= htmlspecialchars($e['title']) ?></strong>
          — <?= htmlspecialchars($e['event_date']) ?>
          <?= $e['event_time'] ? htmlspecialchars(substr($e['event_time'], 0, 5)) : '' ?>
          <div class="muted"><?= htmlspecialchars($e['location']) ?></div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<!-- Your custom new sections -->
<section class="first-class">
  <div class="preaching">
    <p></p>
  </div>
  <li class="list">
  </li>
</section>

<!-- Section 1: About / Welcome -->
<section class="pattern-section pattern-light">
  <div class="container">
    <h2>Welcome to Our Community</h2>
    <p>
      We are a vibrant and loving community dedicated to growth, faith, and service.
      Join us as we connect, share, and walk this journey together.
    </p>
    <img src="images/community.jpg" alt="Community gathering" class="section-img">
  </div>
</section>

<!-- Section 2: Inspirational Message -->
<section class="pattern-section pattern-gradient">
  <div class="container">
    <h2>Be Encouraged</h2>
    <p>
      “For I know the plans I have for you, declares the Lord, plans to prosper you
      and not to harm you, plans to give you hope and a future.” — Jeremiah 29:11
    </p>
    <!-- <img src="images/sunrise.jpg" alt="Sunrise inspiration" class="section-img"> -->
  </div>
</section>

<!-- Section 3: Events -->
<section class="pattern-section pattern-image">
  <div class="container">
    <h2>Stay Connected</h2>
    <p>
      Stay connected with our gatherings, workshops, and outreach activities.
      There’s always something happening for you to be part of!
    </p>
    <!-- <img src="images/event.jpg" alt="Church event" class="section-img"> -->
  </div>
</section>

<!-- Footer -->
<footer id="contact" class="footer">
  <div class="container py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
      
      <!-- Logo and About -->
      <div>
        <div class="logo mb-6 flex items-center gap-2">
          <!-- <img src="images/church-icon.png" alt="Church Icon" class="w-8 h-8 text-divine" /> -->
          <div>
            <h3 class="text-xl font-bold">UPPER ROOM</h3>
          </div>
        </div>
        <p class="opacity-90 mb-4 leading-relaxed">
          A vibrant online community where believers gather to worship, learn, 
          and grow together in faith, hope, and love.
        </p>
      </div>
      
      <!-- Quick Links -->
      <div>
        <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
        <div class="grid gap-2">
          <a href="#home">Home</a>
          <a href="#devotion">Daily Devotion</a>
          <a href="#programs">Programs</a>
          <a href="#departments">Ministries</a>
          <a href="#prayer">Prayer Wall</a>
        </div>
      </div>
      
      <!-- Service Times -->
      <div>
        <h4 class="text-lg font-semibold mb-4">Service Times</h4>
        <div class="grid gap-4 text-sm">
          <div>
            <p class="font-medium">Sunday Worship</p>
            <p class="opacity-80">10:00 AM - 12:00 PM</p>
          </div>
          <div>
            <p class="font-medium">Wednesday Bible Study</p>
            <p class="opacity-80">7:00 PM - 8:30 PM</p>
          </div>
          <div>
            <p class="font-medium">Friday Prayer Meeting</p>
            <p class="opacity-80">6:00 PM - 7:00 PM</p>
          </div>
        </div>
      </div>
      
      <!-- Contact Info -->
      <div>
        <h4 class="text-lg font-semibold mb-4">Contact Us</h4>
        <div class="grid gap-4 text-sm">
          <div class="flex items-center gap-2">
            <img src="images/mail.svg" alt="Email" class="w-4 h-4 text-divine" />
            <span>info@upperroomchurch.com</span>
          </div>
          <div class="flex items-center gap-2">
            <img src="images/phone.svg" alt="Phone" class="w-4 h-4 text-divine" />
            <span>+1 (555) 123-4567</span>
          </div>
          <div class="flex items-start gap-2">
            <img src="images/map-pin.svg" alt="Location" class="w-4 h-4 text-divine mt-1" />
            <span>Online Community<br />Worldwide Fellowship</span>
          </div>
        </div>
        
        <div class="mt-6">
          <button class="btn btn-divine btn-sm w-full">
            Join Our Community
          </button>
        </div>
      </div>
    </div>
    
    <!-- Footer Bottom -->
    <div class="footer-border mt-6 pt-4 border-t border-gray-300">
      <div class="flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2 text-sm opacity-80">
          <span>© <?= date("Y"); ?> Upper Room Church. All rights reserved.</span>
        </div>
        <div class="flex items-center gap-2 text-sm opacity-80">
          <span>Made with</span>
          <span class="text-divine">❤</span>
          <span>for God's Kingdom</span>
        </div>
      </div>
    </div>
  </div>
</footer>

<?php
require 'includes/footer.php';
