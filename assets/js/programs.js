// Handle Program Upload
document.getElementById("programForm").addEventListener("submit", function(event) {
    event.preventDefault();

    let formData = new FormData(this);

    fetch("process_program.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("programMessage").innerHTML = data;
        loadPrograms(); // Refresh program list
        this.reset();
    })
    .catch(err => console.error(err));
});

// Load programs when page loads
document.addEventListener("DOMContentLoaded", () => {
    loadPrograms();
    loadEvents();
});

function loadPrograms() {
    fetch("get_programs.php")
    .then(res => res.json())
    .then(data => {
        let output = "";
        if (data.length > 0) {
            data.forEach(program => {
                output += `
                    <div class="card program-card">
                        <div class="card-header">
                            <div class="program-icon program-icon-${program.color}">
                                ${program.icon}
                            </div>
                            <h4 class="card-title text-xl">${program.title}</h4>
                        </div>
                        <div class="card-content">
                            <div class="mb-4">
                                <div class="program-details">⏰ ${program.time}</div>
                                <div class="program-details">📍 ${program.location}</div>
                            </div>
                            <p class="text-foreground mb-4">${program.description}</p>
                            <button class="btn btn-outline w-full">Learn More</button>
                        </div>
                    </div>
                `;
            });
        } else {
            output = "<p>No programs available yet.</p>";
        }
        document.getElementById("programList").innerHTML = output;
    })
    .catch(err => console.error(err));
}

function loadEvents() {
    fetch("get_events.php")
    .then(res => res.json())
    .then(data => {
        let output = "";
        if (data.length > 0) {
            data.forEach(event => {
                output += `
                    <div class="card text-center program-card">
                        <div class="card-header">
                            <h4 class="card-title text-lg">${event.title}</h4>
                            <p class="text-divine font-semibold">${event.date}</p>
                        </div>
                        <div class="card-content">
                            <p class="text-muted mb-4">${event.description}</p>
                            <button class="btn btn-spiritual btn-sm">Register Now</button>
                        </div>
                    </div>
                `;
            });
        } else {
            output = "<p>No upcoming events yet.</p>";
        }
        document.getElementById("eventList").innerHTML = output;
    })
    .catch(err => console.error(err));
}
