document.addEventListener("DOMContentLoaded", () => {
  document.body.classList.remove("loading");

  // Select all toggle buttons
  const toggles = document.querySelectorAll("[data-toggle='password']");

  toggles.forEach(toggle => {
    const targetId = toggle.getAttribute("data-target");
    const input = document.getElementById(targetId);

    if (!input) return;

    toggle.addEventListener("click", () => {
      const isVisible = input.type === "text";
      input.type = isVisible ? "password" : "text";

      // Change icon
      const icon = toggle.querySelector(".material-icons");
      if (icon) {
        icon.textContent = isVisible ? "visibility_off" : "visibility";
      }
    });
  });
});

// Initialize all Bootstrap tooltips
document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
});