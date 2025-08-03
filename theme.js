window.onload = function () {
  const savedTheme = localStorage.getItem("theme");
  const isDark = savedTheme === "dark";

  document.body.classList.toggle("dark-mode", isDark);
};

document.getElementById("theme-toggle").addEventListener("click", function () {
  const isDark = document.body.classList.toggle("dark-mode");
  localStorage.setItem("theme", isDark ? "dark" : "light");
});


// Open the sidebar
document.getElementById("openSidebarBtn").onclick = function () {
  document.getElementById("sidebar").style.width = "250px";
};

// Close the sidebar
function closeSidebar() {
  document.getElementById("sidebar").style.width = "0";
}


if ('serviceWorker' in navigator) {
  navigator.serviceWorker.register('/service-worker.js').then(function(registration) {
    console.log('Service Worker registered with scope:', registration.scope);
  }).catch(function(error) {
    console.log('Service Worker registration failed:', error);
  });
}

