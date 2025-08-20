<?php
// Departments data (static)
$departments = [
  [
    "title" => "Praise & Worship Team",
    "description" => "Lead the congregation in spirit-filled worship through music and song.",
    "icon" => "🎶",
    "leader" => "Pastor Sarah Johnson",
    "requirements" => "Musical talent, heart for worship",
  ],
  [
    "title" => "Ushering Ministry",
    "description" => "Welcome visitors and assist with service coordination and hospitality.",
    "icon" => "🙌",
    "leader" => "Deacon Michael Brown",
    "requirements" => "Friendly demeanor, punctuality",
  ],
  [
    "title" => "Prayer Ministry",
    "description" => "Intercede for the church, community, and personal prayer requests.",
    "icon" => "❤️",
    "leader" => "Elder Grace Williams",
    "requirements" => "Committed prayer life, confidentiality",
  ],
  [
    "title" => "Outreach Ministry",
    "description" => "Share the gospel and serve the community through various outreach programs.",
    "icon" => "🤲",
    "leader" => "Minister David Wilson",
    "requirements" => "Heart for evangelism, compassion",
  ],
  [
    "title" => "Children's Ministry",
    "description" => "Nurture and teach children in the ways of the Lord through age-appropriate programs.",
    "icon" => "👶",
    "leader" => "Teacher Mary Davis",
    "requirements" => "Love for children, patience",
  ],
  [
    "title" => "Youth Ministry",
    "description" => "Guide teenagers in their spiritual journey and personal development.",
    "icon" => "👨‍👩‍👧‍👦",
    "leader" => "Pastor James Miller",
    "requirements" => "Youth experience, mentoring heart",
  ],
  [
    "title" => "Teaching Ministry",
    "description" => "Facilitate Bible study groups and educational programs for all ages.",
    "icon" => "📖",
    "leader" => "Dr. Rachel Thompson",
    "requirements" => "Biblical knowledge, teaching ability",
  ],
  [
    "title" => "Media Ministry",
    "description" => "Handle audio, video, and technical aspects of services and events.",
    "icon" => "🎤",
    "leader" => "Tech Team Leader",
    "requirements" => "Technical skills, reliability",
  ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Church Ministries & Departments</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f9f9f9;
      margin: 0;
      padding: 0;
    }

    .container {
      width: 90%;
      max-width: 1100px;
      margin: 40px auto;
      text-align: center;
    }

    h2 {
      font-size: 2rem;
      margin-bottom: 20px;
      color: #2c3e50;
      text-transform: uppercase;
      letter-spacing: 2px;
    }

    .departments {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .department-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 20px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .department-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.2);
    }

    .department-card h3 {
      margin: 10px 0;
      font-size: 1.3rem;
      color: #16a085;
    }

    .department-card p {
      font-size: 0.95rem;
      color: #555;
      line-height: 1.6;
    }

    .icon {
      font-size: 40px;
      margin-bottom: 10px;
      color: #2980b9;
    }

    .btn {
      margin-top: 15px;
      padding: 8px 12px;
      border: 1px solid #16a085;
      background: transparent;
      color: #16a085;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.2s;
    }

    .btn:hover {
      background: #16a085;
      color: white;
    }

    /* Modal Styling */
    .modal {
      display: none; 
      position: fixed; 
      z-index: 1000;
      left: 0; 
      top: 0;
      width: 100%; 
      height: 100%;
      background: rgba(0,0,0,0.6);
      overflow: auto;
    }

    .modal-content {
      background: #fff;
      margin: 8% auto;
      padding: 20px;
      border-radius: 10px;
      width: 400px;
      text-align: left;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
      from {transform: translateY(-30px); opacity: 0;}
      to {transform: translateY(0); opacity: 1;}
    }

    .modal h2 {
      margin-bottom: 20px;
      text-align: center;
      color: #333;
    }

    .modal label {
      display: block;
      margin: 10px 0 5px;
      font-weight: bold;
    }

    .modal input, .modal select, .modal textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .close {
      float: right;
      font-size: 24px;
      font-weight: bold;
      cursor: pointer;
      color: #999;
    }

    .close:hover {
      color: #333;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Our Ministries & Departments</h2>

    <div class="departments">
      <?php foreach ($departments as $dept): ?>
        <div class="department-card">
          <div class="icon"><?= $dept["icon"] ?></div>
          <h3><?= $dept["title"] ?></h3>
          <p><?= $dept["description"] ?></p>
          <div class="department-info">
            <div><strong>Leader:</strong> <?= $dept["leader"] ?></div>
            <div><strong>Requirements:</strong> <?= $dept["requirements"] ?></div>
          </div>
          <button class="btn join-btn" data-ministry="<?= $dept["title"] ?>">Join Ministry</button>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Popup Modal -->
  <div id="joinModal" class="modal">
    <div class="modal-content">
      <span class="close" id="closeBtn">&times;</span>
      <h2>Ministry Signup Form</h2>
      <form method="POST" action="join_ministry.php">
        <label for="name">Full Name</label>
        <input type="text" name="full_name" id="name" placeholder="Enter your name" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" placeholder="Enter your email" required>

        <label for="phone">Phone</label>
        <input type="text" name="phone" id="phone" placeholder="Enter your phone number">

        <label for="ministry">Select Ministry</label>
        <select name="ministry_id" id="ministry" required>
          <option value="">--Choose a Ministry--</option>
          <?php foreach ($departments as $index => $dept): ?>
            <option value="<?= $index+1 ?>"><?= $dept["title"] ?></option>
          <?php endforeach; ?>
        </select>

        <label for="message">Why do you want to join?</label>
        <textarea id="message" rows="4" placeholder="Your reason..."></textarea>

        <button type="submit" class="btn">Submit</button>
      </form>
    </div>
  </div>

  <script>
    const modal = document.getElementById("joinModal");
    const closeBtn = document.getElementById("closeBtn");
    const ministrySelect = document.getElementById("ministry");

    // Open modal when any "Join Ministry" button is clicked
    document.querySelectorAll(".join-btn").forEach(btn => {
      btn.addEventListener("click", () => {
        modal.style.display = "block";
        ministrySelect.value = btn.getAttribute("data-ministry");
      });
    });

    // Close modal
    closeBtn.onclick = () => modal.style.display = "none";
    window.onclick = (event) => {
      if (event.target == modal) {
        modal.style.display = "none";
      }
    };
  </script>
</body>
</html>
