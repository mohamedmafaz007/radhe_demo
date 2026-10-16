<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-LK611B7F72"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-LK611B7F72');
    </script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Radhe Crackers - Bringing Joy, Spark by Spark' }}</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
    <style>
        :root {
            --primary-color: #b37a2c;
            --secondary-color: #1e093b;
            --accent-color: #ffca49;
            --text-dark: #222222;
            --text-light: #666666;
        }
        /* ... (copy styles from main layout) ... */
    </style>
</head>
<body class="bg-gray-50 min-h-screen font-sans">
    {{ $slot }}
    @livewireScripts
</body>
</html> 