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
                <a href="/" class="text-2xl font-bold text-orange-600">RecipeShare</a>
                {{-- Liens des recettes --}}
                <a href="/recipes" class="hover:text-orange-600">Recettes</a>
                @if (Auth::check())
                    <a href="/recipes/create" class="hover:text-orange-600">Publier une recette</a>
                @endif
            </div>

            <div class="flex items-center gap-4">
                {{-- Liens de connexion / inscription / profil --}}
                @if (Auth::check())
                    @can('admin')
                        <a href="/admin" class="font-semibold text-orange-700 hover:underline">Administration</a>
                    @endcan
                    <a href="/favorites" class="hover:text-orange-600">Mes favoris</a>
                    <a href="/users/{{ Auth::id() }}" class="flex items-center gap-2 hover:text-orange-600">@if (Auth::user()->photo)<img src="/photos/{{ Auth::user()->photo }}" alt="" class="w-8 h-8 rounded-full object-cover">@else<span class="w-8 h-8 rounded-full bg-orange-200 text-orange-700 text-sm font-bold flex items-center justify-center">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>@endif Mon profil</a>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="text-orange-600 hover:underline">Déconnexion</button>
                    </form>
                @else
                    <a href="/login" class="hover:text-orange-600">Connexion</a>
                    <a href="/users/create" class="bg-orange-600 text-white rounded px-4 py-2 hover:bg-orange-700">Inscription</a>
                @endif
            </div>
        </nav>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>
</body>
</html>
