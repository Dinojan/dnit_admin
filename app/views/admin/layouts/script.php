<!-- Alpine.js -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- Your Custom JavaScript -->
<script src="/js/app.js"></script>

<!-- Dark Mode Toggle Script -->
<script>
    // Dark Mode Toggle Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const darkModeToggle = document.getElementById('darkModeToggle');
        const sunIcon = document.getElementById('sunIcon');
        const moonIcon = document.getElementById('moonIcon');
        const html = document.documentElement;

        // Function to update icons based on current mode
        function updateIcons() {
            if (html.classList.contains('dark')) {
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            } else {
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            }
        }

        // Initialize icons on page load
        updateIcons();

        // Toggle dark mode
        darkModeToggle.addEventListener('click', function() {
            html.classList.toggle('dark');
            
            // Save preference to localStorage
            if (html.classList.contains('dark')) {
                localStorage.theme = 'dark';
            } else {
                localStorage.theme = 'light';
            }
            
            updateIcons();
        });

        // Optional: Listen for system preference changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', event => {
            if (!('theme' in localStorage)) {
                if (event.matches) {
                    html.classList.add('dark');
                } else {
                    html.classList.remove('dark');
                }
                updateIcons();
            }
        });
    });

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
</script>

<script>
    // Alpine.js Dark Mode Store
    document.addEventListener('alpine:init', () => {
        Alpine.store('darkMode', {
            on: localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
            
            toggle() {
                this.on = !this.on;
                if (this.on) {
                    document.documentElement.classList.add('dark');
                    localStorage.theme = 'dark';
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.theme = 'light';
                }
            },
            
            init() {
                // Set initial state
                if (this.on) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
        });
    });
</script>

@stack('js')