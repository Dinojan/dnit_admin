<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'DNI DBR' }}</title>

    <!-- Tailwind CSS -->
    <link href="/css/output.css" rel="stylesheet">

    <!-- Dark Mode Script -->
    <script>
        // Check for dark mode preference on page load
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>