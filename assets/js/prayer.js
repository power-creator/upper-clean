// script.js

document.addEventListener("DOMContentLoaded", function () {

    /*** Smooth scroll for nav links ***/
    document.querySelectorAll('nav a[href^="#"]').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    /*** Dynamic year in footer ***/
    const yearEl = document.getElementById('year');
    if (yearEl) {
        yearEl.textContent = new Date().getFullYear();
    }

    /*** Scroll-to-top button ***/
    const scrollBtn = document.createElement('button');
    scrollBtn.textContent = '↑ Top';
    Object.assign(scrollBtn.style, {
        position: 'fixed',
        bottom: '20px',
        right: '20px',
        padding: '10px',
        border: 'none',
        borderRadius: '5px',
        background: '#333',
        color: '#fff',
        cursor: 'pointer',
        display: 'none',
        zIndex: 1000
    });
    document.body.appendChild(scrollBtn);

    window.addEventListener('scroll', () => {
        scrollBtn.style.display = window.scrollY > 200 ? 'block' : 'none';
    });

    scrollBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    /*** Prayer form submission ***/
    const form = document.getElementById("prayerForm");
    const messageDiv = document.getElementById("prayerMessage");

    if (form && messageDiv) {
        form.addEventListener("submit", function (event) {
            event.preventDefault();

            const formData = new FormData(form);

            fetch("process_prayer.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                messageDiv.innerHTML = data;
                messageDiv.style.color = "green";
                form.reset();
            })
            .catch(error => {
                messageDiv.innerHTML = "Something went wrong. Please try again.";
                messageDiv.style.color = "red";
                console.error("Error:", error);
            });
        });
    }

});
