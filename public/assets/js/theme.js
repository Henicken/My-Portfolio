const themeToggle = document.getElementById("theme-toggle");
const savedTheme = localStorage.getItem("enoch-theme");
const root = document.documentElement;

function updateTheme(theme) {
    const isDarkTheme = theme === "dark";
    const actionLabel = isDarkTheme ? "Switch to light mode" : "Switch to dark mode";

    root.setAttribute("data-theme", theme);
    themeToggle.setAttribute("aria-label", actionLabel);
    themeToggle.title = actionLabel;
}

updateTheme(savedTheme === "dark" ? "dark" : "light");

themeToggle.addEventListener("click", function () {
    const currentTheme = root.getAttribute("data-theme");
    const nextTheme = currentTheme === "dark" ? "light" : "dark";

    localStorage.setItem("enoch-theme", nextTheme);
    updateTheme(nextTheme);
});


/* document.addEventListener("DOMContentLoaded", () => {
  const emailBtn = document.getElementById("footer-email-btn");
  const tooltip = document.getElementById("copy-tooltip");

  if (emailBtn && tooltip) {
    emailBtn.addEventListener("click", (e) => {
      const email = emailBtn.getAttribute("data-email");
      
      // Copy email to clipboard if supported
      if (navigator.clipboard && email) {
        e.preventDefault(); // Prevents opening default mail app; remove this line if you want both
        navigator.clipboard.writeText(email).then(() => {
          tooltip.classList.add("show");
          setTimeout(() => {
            tooltip.classList.remove("show");
          }, 2000);
        });
      }
    });
  }
}); */