<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>Sanggar Seni Samudra</title>

    <!-- Fonts (ArtMajesty Serif/Sans-Serif Concept) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,600,700|inter:400,500,600&display=swap"
        rel="stylesheet" />

    <!-- Scripts -->
    <script type="text/javascript">
        window.Ziggy = {
            ...@json(new \Tighten\Ziggy\Ziggy),
            url: window.location.origin,
            port: window.location.port || null,
        };
    </script>
    @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
    @inertiaHead
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-900 selection:bg-rose-500 selection:text-white">
    @inertia
</body>

</html>
