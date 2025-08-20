document.getElementById("aboutForm").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent default form submit (no page reload)

    let formData = new FormData(this); // Collect form data

    fetch("process_about.php", {       // Send data to PHP processor
        method: "POST",
        body: formData
    })
    .then(response => response.text()) // Read response as plain text
    .then(data => {
        document.getElementById("aboutMessage").innerHTML = data; // Show feedback message
    })
    .catch(error => {
        document.getElementById("aboutMessage").innerHTML = "❌ An error occurred.";
        console.error(error);
    });
});
