{{-- Layout commun à toutes les pages : en-tête, barre de navigation et contenu de la page dans $slot. --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-orange-50 text-gray-800 min-h-screen">
    <header class="bg-white shadow">
        <nav class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-orange-600">RecipeShare</a>
                {{-- Liens des recettes --}}
            </div>

            <div class="flex items-center gap-4">
                {{-- Liens de connexion / inscription / profil --}}
            </div>
        </nav>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>
</body>
</html>
