<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <title>FreeAds</title>
</head>

<body class="bg-gray-100 h-screen flex justify-center items-center">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md text-center">
        <h1 class="text-4xl text-blue-500 font-semibold mb-6">Bienvenue sur FreeAds</h1>
        <div class="space-y-4">
            <a href="/register" class=" text-lg text-white bg-blue-500 hover:bg-blue-600 rounded-lg py-3 px-6 transition duration-300">Créer un compte</a>
            <a href="/login" class=" text-lg text-white bg-blue-500 hover:bg-blue-600 rounded-lg py-3 px-6 transition duration-300">Se connecter</a>
        </div>
    </div>
</body>
</html>