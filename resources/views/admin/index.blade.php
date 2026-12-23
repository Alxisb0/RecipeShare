{{-- Espace d'administration : gestion des catégories et recherche dans les recettes, commentaires et membres. --}}
<x-layout>
    <x-slot:title>Administration - RecipeShare</x-slot>

    <h1 class="text-3xl font-bold mb-2">Administration</h1>
    <p class="text-gray-600 mb-8">Les recettes et les commentaires peuvent aussi être supprimés directement depuis la page d'une recette (bouton « Supprimer »).</p>

    <section class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Catégories</h2>

        <form method="POST" action="/categories" class="flex gap-3 mb-2">
            @csrf
            <input type="text" name="name" maxlength="255" placeholder="Nouvelle catégorie" class="flex-1 border rounded px-3 py-2">
            <button type="submit" class="bg-orange-600 text-white rounded px-4 py-2 hover:bg-orange-700">Ajouter</button>
        </form>
        @error('name')
            <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
        @enderror

        <ul class="divide-y mt-4">
            @foreach ($categories as $category)
                <li class="flex justify-between items-center py-2">
                    <span>{{ $category->name }} <span class="text-gray-400 text-sm">({{ $category->recipes->count() }} recettes)</span></span>
                    <form method="POST" action="/categories/{{ $category->id }}" onsubmit="return confirm('Supprimer cette catégorie et toutes ses recettes ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 text-sm hover:underline">Supprimer</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Recettes</h2>
        <form method="GET" action="/admin" class="flex gap-3 mb-4">
            <input type="text" name="recipe_search" value="{{ request('recipe_search') }}" placeholder="Rechercher une recette par son nom" class="flex-1 border rounded px-3 py-2">
            <button type="submit" class="border rounded px-4 py-2 hover:bg-gray-50">Rechercher</button>
        </form>
        <p class="text-sm text-gray-500 mb-2">20 résultats maximum, les plus récents en premier.</p>
        <ul class="divide-y">
            @foreach ($recipes as $recipe)
                <li class="flex justify-between items-center py-2">
                    <span><a href="/recipes/{{ $recipe->id }}" class="hover:text-orange-600">{{ $recipe->title }}</a> <span class="text-gray-400 text-sm">par {{ $recipe->user->name }}</span></span>
                    <form method="POST" action="/recipes/{{ $recipe->id }}" onsubmit="return confirm('Supprimer définitivement cette recette ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 text-sm hover:underline">Supprimer</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Commentaires</h2>
        <form method="GET" action="/admin" class="flex gap-3 mb-4">
            <input type="text" name="comment_search" value="{{ request('comment_search') }}" placeholder="Rechercher un mot dans les commentaires" class="flex-1 border rounded px-3 py-2">
            <button type="submit" class="border rounded px-4 py-2 hover:bg-gray-50">Rechercher</button>
        </form>
        <p class="text-sm text-gray-500 mb-2">20 résultats maximum, les plus récents en premier.</p>
        <ul class="divide-y">
            @foreach ($comments as $comment)
                <li class="flex justify-between items-center gap-4 py-2">
                    <span><span class="font-medium">{{ $comment->user->name }}</span> sur <a href="/recipes/{{ $comment->recipe->id }}" class="underline hover:text-orange-600">{{ $comment->recipe->title }}</a> : {{ $comment->content }}</span>
                    <form method="POST" action="/comments/{{ $comment->id }}" onsubmit="return confirm('Supprimer ce commentaire ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 text-sm hover:underline">Supprimer</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Membres</h2>
        <form method="GET" action="/admin" class="flex gap-3 mb-4">
            <input type="text" name="user_search" value="{{ request('user_search') }}" placeholder="Rechercher un membre par son nom" class="flex-1 border rounded px-3 py-2">
            <button type="submit" class="border rounded px-4 py-2 hover:bg-gray-50">Rechercher</button>
        </form>
        <p class="text-sm text-gray-500 mb-2">20 résultats maximum, par ordre alphabétique.</p>
        <ul class="divide-y">
            @foreach ($users as $user)
                <li class="flex justify-between items-center py-2">
                    <span class="flex items-center gap-2">
                        @if ($user->photo)
                            <img src="/photos/{{ $user->photo }}" alt="" class="w-8 h-8 rounded-full object-cover">
                        @else
                            <span class="w-8 h-8 rounded-full bg-orange-200 text-orange-700 text-sm font-bold flex items-center justify-center">{{ mb_substr($user->name, 0, 1) }}</span>
                        @endif
                        <a href="/users/{{ $user->id }}" class="hover:text-orange-600">{{ $user->name }}</a>
                        <span class="text-gray-400 text-sm">{{ $user->email }}</span>
                        @if ($user->is_admin)
                            <span class="text-xs bg-orange-100 text-orange-700 rounded px-2 py-1">admin</span>
                        @endif
                    </span>
                    @if ($user->id != Auth::id())
                        <form method="POST" action="/users/{{ $user->id }}" onsubmit="return confirm('Supprimer ce compte ? Ses recettes et commentaires seront aussi supprimés.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 text-sm hover:underline">Supprimer</button>
                        </form>
                    @endif
                </li>
            @endforeach
        </ul>
    </section>
</x-layout>
