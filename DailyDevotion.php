<?php
// Get today's date in a readable format
$today = date('l, F j, Y'); // Example: "Monday, August 12, 2025"
?>

<section id="devotion" class="section section-bg-light">
  <div class="container">
    <!-- Section Header -->
    <div class="section-header">
      <span class="section-icon">📖</span> <!-- Use an icon or image -->
      <h2>Daily Devotion</h2>
      <p>Start your day with God's word and let His truth guide your steps</p>
    </div>

    <!-- Devotion Card -->
    <div class="devotion-card">
      <div class="card">
        <div class="card-header text-center">
          <div class="flex items-center justify-center gap-4 text-muted mb-4">
            <span class="icon">📅</span> <!-- Calendar icon -->
            <span><?php echo $today; ?></span>
          </div>
          <h3 class="card-title text-2xl">
            "Trust in the Lord with All Your Heart"
          </h3>
        </div>

        <div class="card-content">
          <!-- Verse -->
          <div class="text-center mb-6">
            <blockquote class="devotion-verse mb-4">
              "Trust in the Lord with all your heart and lean not on your own understanding; 
              in all your ways submit to him, and he will make your paths straight."
            </blockquote>
            <cite class="devotion-reference">Proverbs 3:5-6 (NIV)</cite>
          </div>

          <!-- Reflection -->
          <div class="devotion-reflection mb-6">
            <h4 class="text-xl font-semibold text-spiritual mb-4">Today's Reflection</h4>
            <p class="text-foreground leading-relaxed mb-4">
              In a world filled with uncertainty and challenges, God calls us to place our complete trust in Him. 
              This doesn't mean we stop thinking or planning, but rather that we submit our understanding to His wisdom. 
              When we truly trust God with all our heart, we acknowledge that His ways are higher than our ways.
            </p>
            <p class="text-foreground leading-relaxed mb-4">
              Today, consider the areas of your life where you might be leaning on your own understanding. 
              Are there decisions, relationships, or circumstances where you need to surrender control to God? 
              Remember that when we submit our ways to Him, He promises to direct our paths.
            </p>

            <!-- Prayer -->
            <div class="devotion-prayer">
              <h5 class="font-semibold text-spiritual mb-2">Prayer for Today:</h5>
              <p class="text-foreground italic">
                "Heavenly Father, help me to trust in You with all my heart. When I face uncertainty, 
                remind me that Your wisdom surpasses my understanding. Guide my steps today and make 
                my paths straight according to Your perfect will. In Jesus' name, Amen."
              </p>
            </div>
          </div>

          <!-- Buttons -->
          <div class="flex flex-col gap-4 justify-center" style="display: flex; flex-direction: row; gap: 1rem;">
            <button class="btn btn-spiritual">
              📤 Share This Devotion
            </button>
            <button class="btn btn-outline">
              📖 Read Full Chapter
            </button>
          </div>
        </div>
      </div>

      <!-- Subscribe -->
      <div class="mt-8 text-center">
        <p class="text-muted mb-4">Want to receive daily devotions?</p>
        <button class="btn btn-divine btn-lg">
          Subscribe to Daily Devotions
        </button>
      </div>
    </div>
  </div>
</section>

<?php
require 'includes/footer.php';
