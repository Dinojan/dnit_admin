// Preloader functionality
window.addEventListener("load", function () {
  const preloader = document.getElementById("preloader");
  setTimeout(function () {
    preloader.classList.add("hidden");
  }, 1000); // 1 second delay
});

// Fallback: hide preloader after 3 seconds max
setTimeout(function () {
  const preloader = document.getElementById("preloader");
  if (preloader && !preloader.classList.contains("hidden")) {
    preloader.classList.add("hidden");
  }
}, 3000);
tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        primary: "#3B82F6",
        secondary: "#1E40AF",
      },
    },
  },
};
