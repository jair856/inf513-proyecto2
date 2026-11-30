<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1E40AF">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="AUPFICH">
    <title>AUPFICH - Sistema Gremial Docente</title>

    <link rel="icon" type="image/png" href="/images/logo-emblema.png">
    <link rel="apple-touch-icon" href="/images/logo-aup.png">
    <link rel="manifest" href="/manifest.webmanifest">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        window.APP_CONFIG = {
            baseUrl: "{{ url('/') }}",
            basePath: "{{ request()->getBasePath() }}" || "/"
        };
    </script>

    @vite(['resources/js/app.ts'])
</head>
<body>
    <div id="app"></div>
</body>
</html>
