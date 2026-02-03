// Mobile menu toggle
document
  .getElementById("mobile-menu-button")
  .addEventListener("click", function () {
    const menu = document.getElementById("mobile-menu");
    menu.classList.toggle("hidden");
  });

// Scholarship tabs functionality
const tabButtons = document.querySelectorAll("[data-tab]");
const tabContents = document.querySelectorAll(".tab-content");

tabButtons.forEach((button) => {
  button.addEventListener("click", () => {
    const tabId = button.getAttribute("data-tab");

    // Update active tab button
    tabButtons.forEach((btn) => {
      btn.classList.remove("active-tab");
      btn.classList.add("bg-gray-300", "text-gray-700");
      btn.classList.remove("bg-red-800", "text-white");
    });

    button.classList.add("active-tab");
    button.classList.remove("bg-gray-300", "text-gray-700");
    button.classList.add("bg-red-800", "text-white");

    // Show active tab content
    tabContents.forEach((content) => {
      content.classList.add("hidden");
    });

    document.getElementById(`${tabId}-tab`).classList.remove("hidden");
  });
});

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault();

    const targetId = this.getAttribute("href");
    if (targetId === "#") return;

    const targetElement = document.querySelector(targetId);
    if (targetElement) {
      window.scrollTo({
        top: targetElement.offsetTop - 80,
        behavior: "smooth",
      });

      // Close mobile menu if open
      document.getElementById("mobile-menu").classList.add("hidden");
    }
  });
});
