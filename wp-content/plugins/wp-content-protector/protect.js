// -----------------------------
// WP Content Protector JS
// -----------------------------

// 1. Disable right-click
document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
    alert("Right-click is disabled on this site.");
});

// 2. Disable key combos (F12, Ctrl+Shift+I/J, Ctrl+U)
document.addEventListener('keydown', function(e) {
    if (
        e.key === 'F12' ||
        (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J')) ||
        (e.ctrlKey && e.key === 'U')
    ) {
        e.preventDefault();
        alert("This action is disabled.");
    }
});

// 3. Prevent text selection
document.addEventListener('selectstart', function(e) {
    e.preventDefault();
});

// Optional CSS to block selection
document.body.style.userSelect = "none";
document.body.style.webkitUserSelect = "none";
document.body.style.msUserSelect = "none";
document.body.style.mozUserSelect = "none";

// 4. DevTools detection
let devtoolsOpen = false;
const threshold = 160;

function detectDevTools() {
    const widthThreshold = window.outerWidth - window.innerWidth > threshold;
    const heightThreshold = window.outerHeight - window.innerHeight > threshold;
    if (widthThreshold || heightThreshold) {
        if (!devtoolsOpen) {
            devtoolsOpen = true;
            alert("DevTools detected! Refreshing page.");
            location.reload();
        }
    } else {
        devtoolsOpen = false;
    }
}

setInterval(detectDevTools, 500);