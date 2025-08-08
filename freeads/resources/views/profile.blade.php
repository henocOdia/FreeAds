<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <x-navbar />
    @auth
        <h1>Profil de {{Auth::user()->name}}</h1>
    @endauth
</body>
</html>