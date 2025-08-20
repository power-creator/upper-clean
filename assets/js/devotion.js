// Function to create and manage scroll-to-top button
function initScrollToTopButton() {
    const scrollBtn = document.createElement('button');
    scrollBtn.textContent = '↑ Top';
    scrollBtn.id = 'scrollToTopBtn'; // Add ID for potential styling
    
    Object.assign(scrollBtn.style, {
        position: 'fixed',
        bottom: '20px',
        right: '20px',
        padding: '10px 15px',
        border: 'none',
        borderRadius: '50px', // More rounded pill shape
        background: '#4a6fa5', // Spiritual blue color
        color: '#fff',
        cursor: 'pointer',
        display: 'none',
        zIndex: 1000,
        fontSize: '14px',
        fontWeight: 'bold',
        boxShadow: '0 2px 10px rgba(0,0,0,0.2)',
        transition: 'all 0.3s ease'
    });

    document.body.appendChild(scrollBtn);

    window.addEventListener('scroll', () => {
        scrollBtn.style.display = window.scrollY > 200 ? 'block' : 'none';
    });

    scrollBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Add hover effects
    scrollBtn.addEventListener('mouseenter', () => {
        scrollBtn.style.background = '#3a5a80';
        scrollBtn.style.transform = 'translateY(-2px)';
    });
    
    scrollBtn.addEventListener('mouseleave', () => {
        scrollBtn.style.background = '#4a6fa5';
        scrollBtn.style.transform = 'translateY(0)';
    });
}

// Handle Daily Devotion Submission
document.getElementById("Dailydevotion")?.addEventListener("submit", function(event) {
    event.preventDefault();

    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.textContent;

    // Show loading state
    submitBtn.disabled = true;
    submitBtn.textContent = 'Submitting...';

    fetch("process_Dailydevotion.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("devotionMessage").innerHTML = data;
        loadDailyDevotions();
        this.reset();
    })
    .catch(err => {
        console.error(err);
        document.getElementById("devotionMessage").innerHTML = 
            '<div class="error">Error submitting devotion. Please try again.</div>';
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = originalBtnText;
    });
});

// Load daily devotions when page loads
document.addEventListener("DOMContentLoaded", function() {
    initScrollToTopButton(); // Initialize the scroll button
    loadDailyDevotions();
});

function loadDailyDevotions() {
    const devotionList = document.getElementById("devotionList");
    if (!devotionList) return;

    // Show loading state
    devotionList.innerHTML = '<div class="loading">Loading devotions...</div>';

    fetch("get_Dailydevotions.php")
    .then(res => res.json())
    .then(data => {
        let output = "";
        if (data.length > 0) {
            data.forEach(devotion => {
                output += `
                    <div class="devotion-card card mb-6">
                        <div class="card-header text-center">
                            <div class="text-muted mb-2">${new Date(devotion.date).toLocaleDateString('en-US', { 
                                weekday: 'long', 
                                year: 'numeric', 
                                month: 'long', 
                                day: 'numeric' 
                            })}</div>
                            <h3 class="card-title text-2xl mb-2">${devotion.title}</h3>
                        </div>
                        <div class="card-content">
                            <blockquote class="devotion-verse mb-2">${devotion.verse}</blockquote>
                            <cite class="devotion-reference mb-4">${devotion.reference}</cite>
                            <div class="devotion-reflection mb-4">${devotion.reflection}</div>
                            <div class="devotion-prayer">
                                <h5 class="font-semibold text-spiritual mb-2">Prayer for Today:</h5>
                                <p class="text-foreground italic">${devotion.prayer}</p>
                            </div>
                        </div>
                    </div>
                `;
            });
        } else {
            output = '<div class="no-devotions">No devotions available. Check back later!</div>';
        }
        devotionList.innerHTML = output;
    })
    .catch(err => {
        console.error(err);
        devotionList.innerHTML = 
            '<div class="error">Error loading devotions. Please refresh the page.</div>';
    });
}