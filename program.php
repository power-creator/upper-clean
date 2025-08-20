<?php
$programs = [
    [
        "title" => "Sunday Worship Service",
        "time" => "Sundays, 10:00 AM - 12:00 PM",
        "location" => "Main Sanctuary / Online",
        "description" => "Join us for powerful worship, inspiring messages, and community fellowship.",
        "icon" => "🎵",
        "color" => "spiritual"
    ],
    [
        "title" => "Wednesday Bible Study",
        "time" => "Wednesdays, 7:00 PM - 8:30 PM",
        "location" => "Fellowship Hall / Online",
        "description" => "Dive deep into God's word with interactive study and discussion.",
        "icon" => "📅",
        "color" => "divine"
    ],
    [
        "title" => "Friday Prayer Meeting",
        "time" => "Fridays, 6:00 PM - 7:00 PM",
        "location" => "Prayer Room / Online",
        "description" => "Come together in unity for powerful intercession and thanksgiving.",
        "icon" => "👥",
        "color" => "sacred"
    ],
    [
        "title" => "Youth Ministry",
        "time" => "Saturdays, 4:00 PM - 6:00 PM",
        "location" => "Youth Center / Online",
        "description" => "Dynamic programs designed for teens to grow in faith and friendship.",
        "icon" => "🎥",
        "color" => "spiritual"
    ],
    [
        "title" => "Women's Fellowship",
        "time" => "2nd Saturday, 2:00 PM - 4:00 PM",
        "location" => "Community Room / Online",
        "description" => "Sisterhood, support, and spiritual growth for women of all ages.",
        "icon" => "👩",
        "color" => "divine"
    ],
    [
        "title" => "Men's Brotherhood",
        "time" => "1st Saturday, 8:00 AM - 10:00 AM",
        "location" => "Fellowship Hall / Online",
        "description" => "Iron sharpens iron - fellowship and growth for men of faith.",
        "icon" => "👨",
        "color" => "sacred"
    ]
];

$upcomingEvents = [
    [
        "title" => "Revival Conference 2024",
        "date" => "March 15-17, 2024",
        "description" => "Three days of powerful ministry and spiritual renewal"
    ],
    [
        "title" => "Community Outreach Day",
        "date" => "March 25, 2024",
        "description" => "Serving our local community with love and compassion"
    ],
    [
        "title" => "Easter Celebration",
        "date" => "March 31, 2024",
        "description" => "Celebrating the resurrection of our Lord Jesus Christ"
    ]
];
?>

<section id="programs" class="section">
  <div class="container">
    <div class="section-header">
      <h2>Programs & Events</h2>
      <p>Join us for regular programs designed to strengthen your faith and build community</p>
    </div>
    
    <div class="mb-16">
      <h3 class="text-2xl font-semibold text-spiritual mb-8 text-center">Weekly Programs</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($programs as $program): ?>
          <div class="card program-card">
            <div class="card-header">
              <div class="program-icon program-icon-<?php echo $program['color']; ?>">
                <?php echo $program['icon']; ?>
              </div>
              <h4 class="card-title text-xl"><?php echo htmlspecialchars($program['title']); ?></h4>
            </div>
            <div class="card-content">
              <div class="mb-4">
                <div class="program-details">⏰ <?php echo $program['time']; ?></div>
                <div class="program-details">📍 <?php echo $program['location']; ?></div>
              </div>
              <p class="text-foreground mb-4"><?php echo htmlspecialchars($program['description']); ?></p>
              <button class="btn btn-outline w-full">Learn More</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    
    <div>
      <h3 class="text-2xl font-semibold text-spiritual mb-8 text-center">Upcoming Special Events</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($upcomingEvents as $event): ?>
          <div class="card text-center program-card">
            <div class="card-header">
              <h4 class="card-title text-lg"><?php echo htmlspecialchars($event['title']); ?></h4>
              <p class="text-divine font-semibold"><?php echo $event['date']; ?></p>
            </div>
            <div class="card-content">
              <p class="text-muted mb-4"><?php echo htmlspecialchars($event['description']); ?></p>
              <!-- Button -->
<button class="btn btn-spiritual btn-sm" onclick="openRegistryForm()">Register Now</button>

<!-- Popup Form -->
<div id="registryPopup" class="popup">
    <div class="popup-content">
        <span class="close-btn" onclick="closeRegistryForm()">&times;</span>
        <h2>Events Registration</h2>
        <form id="registryForm" method="POST" action="save_registry.php">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" required>

            <label for="phone">Phone Number:</label>
            <input type="text" id="phone" name="phone" required>

            <label for="department">Events:</label>
            <select id="department" name="department" required>
                <option value="">Select Events</option>
                <option value="Choir">Easter Celebration</option>
                <option value="Youth">Revival Conference 2024</option>
                <option value="Children">Community Outreach Day</option>
      
            </select>

            <button type="submit" class="btn btn-primary">Submit Registration</button>
        </form>
    </div>
</div>

<!-- Styles -->
<style>
    .popup {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0; top: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.6);
        justify-content: center;
        align-items: center;
    }
    .popup-content {
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        width: 400px;
        position: relative;
    }
    .popup-content h2 {
        margin-bottom: 15px;
    }
    .popup-content label {
        display: block;
        margin-top: 10px;
        font-weight: bold;
    }
    .popup-content input, 
    .popup-content select {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    .close-btn {
        position: absolute;
        right: 15px;
        top: 10px;
        font-size: 20px;
        cursor: pointer;
        color: #888;
    }
    .close-btn:hover {
        color: #000;
    }
</style>

<!-- JavaScript -->
<script>
    function openRegistryForm() {
        document.getElementById('registryPopup').style.display = 'flex';
    }
    function closeRegistryForm() {
        document.getElementById('registryPopup').style.display = 'none';
    }
</script>

            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    
    <div class="text-center mt-12">
      <button class="btn btn-divine btn-lg">
        📅 View Full Calendar
      </button>
    </div>
  </div>
</section>
