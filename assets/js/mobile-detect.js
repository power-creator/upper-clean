// mobile-detect.js
const MOBILE_BREAKPOINT = 768;

function checkIsMobile() {
    return window.innerWidth < MOBILE_BREAKPOINT;
}

function sendToPHP(isMobile) {
    fetch("detect.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "isMobile=" + (isMobile ? "1" : "0")
    })
    .then(res => res.text())
    .then(data => {
        console.log("PHP Response:", data);
        // Optional: Display on page
        // document.body.insertAdjacentHTML("afterbegin", `<div>${data}</div>`);
    })
    .catch(err => console.error(err));
}

// Initial check
let isMobile = checkIsMobile();
sendToPHP(isMobile);

// Update when window is resized
window.addEventListener("resize", () => {
    const newStatus = checkIsMobile();
    if (newStatus !== isMobile) {
        isMobile = newStatus;
        sendToPHP(isMobile);
    }
});
