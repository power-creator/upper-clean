<?php
require 'includes/header.php';
?>

<!-- Static About info (for all visitors) -->
<div class="card">
  <h2>About Upper Room</h2>
  <p>Upper Room is a Christian community dedicated to worship, prayer, teaching, and fellowship. 
     We gather to grow spiritually and support one another in faith.</p>

  <h3>Our Mission</h3>
  <p>To create a space where believers can encounter God, grow in His Word, and impact the world.</p>

  <h3>Our Vision</h3>
  <p>To see lives transformed through the power of the Gospel, and to foster unity in the body of Christ.</p>
</div>

<!-- Editable About form (for admins) -->
<div class="card" style="margin-top: 40px;">
  <h2>Edit About Page</h2>
  <form id="aboutForm">
    <label for="title">Title:</label><br>
    <input type="text" id="title" name="title" value="About Upper Room" required><br><br>

    <label for="description">Description:</label><br>
    <textarea id="description" name="description" rows="4" required>Upper Room is a Christian group dedicated to worship, prayer, teaching, and fellowship.</textarea><br><br>

    <label for="mission">Mission:</label><br>
    <textarea id="mission" name="mission" rows="3" required>To create an environment where believers can grow spiritually, connect deeply, and serve faithfully.</textarea><br><br>

    <label for="vision">Vision:</label><br>
    <textarea id="vision" name="vision" rows="3" required>To see transformed lives through the power of God’s Word, worship, and community.</textarea><br><br>

    <label for="contactEmail">Contact Email:</label><br>
    <input type="email" id="contactEmail" name="contactEmail" value="contact@upperroom.org" required><br><br>

    <button type="submit">Save Changes</button>
  </form>

  <div id="aboutMessage" style="margin-top:15px;"></div>
</div>

<script>
document.getElementById("aboutForm").addEventListener("submit", function(event) {
    event.preventDefault();

    let formData = new FormData(this);

    fetch("process_about.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById("aboutMessage").innerHTML = data;
    })
    .catch(error => {
        document.getElementById("aboutMessage").innerHTML = "❌ An error occurred.";
        console.error(error);
    });
});
</script>

<?php
require 'includes/footer.php';
?>
