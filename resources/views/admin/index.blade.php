{{-- Espace d'administration : gestion des catégories, recettes, commentaires et membres. --}}
<x-layout>
    <x-slot:title>Administration - RecipeShare</x-slot>

    <h1 class="text-3xl font-bold mb-8">Administration</h1>

    <section class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Catégories ({{ $categories->count() }})</h2>

        <form method="POST" action="/categories" class="flex gap-3 mb-2">
            @csrf
            <input type="text" name="name" placeholder="Nouvelle catégorie" class="flex-1 border rounded px-3 py-2">
            <button type="submit" class="bg-orange-600 text-white rounded px-4 py-2 hover:bg-orange-700">Ajouter</button>
        </form>
        @error('name')
            <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
        @enderror
        <p class="text-sm text-gray-500 mb-4">Attention : supprimer une catégorie supprime aussi toutes ses recettes.</p>

        <ul class="divide-y">
            @foreach ($categories as $category)
                <li class="flex justify-between items-center py-2">
                    <span>{{ $category->name }} <span class="text-gray-400 text-sm">({{ $category->recipes->count() }} recettes)</span></span>
                    <form method="POST" action="/categories/{{ $category->id }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 text-sm hover:underline">Supprimer</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Recettes ({{ $recipes->count() }})</h2>
        <ul class="divide-y">
            @foreach ($recipes as $recipe)
                <li class="flex justify-between items-center py-2">
                    <span><a href="/recipes/{{ $recipe->id }}" class="hover:text-orange-600">{{ $recipe->title }}</a> <span class="text-gray-400 text-sm">par {{ $recipe->user->name }}</span></span>
                    <form method="POST" action="/recipes/{{ $recipe->id }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 text-sm hover:underline">Supprimer</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Commentaires ({{ $comments->count() }})</h2>
        <ul class="divide-y">
            @foreach ($comments as $comment)
                <li class="flex justify-between items-center gap-4 py-2">
                    <span><span class="font-medium">{{ $comment->user->name }}</span> sur « {{ $comment->recipe->title }} » : {{ $comment->content }}</span>
                    <form method="POST" action="/comments/{{ $comment->id }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 text-sm hover:underline">Supprimer</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Membres ({{ $users->count() }})</h2>
        <ul class="divide-y">
            @foreach ($users as $user)
                <li class="flex justify-between items-center py-2">
                    <span>
                        <a href="/users/{{ $user->id }}" class="hover:text-orange-600">{{ $user->name }}</a>
                        <span class="text-gray-400 text-sm">{{ $user->email }}</span>
                        @if ($user->is_admin)
                            <span class="ml-2 text-xs bg-orange-100 text-orange-700 rounded px-2 py-1">admin</span>
                        @endif
                    </span>
                    @if ($user->id !== Auth::id())
                        <form method="POST" action="/users/{{ $user->id }}">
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
