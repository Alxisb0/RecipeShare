{{-- Détail d'une recette : photo, ingrédients, étapes, allergènes, likes, favoris et commentaires. --}}
<x-layout>
    <x-slot:title>{{ $recipe->title }} - RecipeShare</x-slot>

    <article class="bg-white rounded-lg shadow overflow-hidden">
        @if ($recipe->image)
            <img src="/photos/{{ $recipe->image }}" alt="{{ $recipe->title }}" class="w-full h-72 object-cover">
        @else
            <div class="w-full h-48 bg-orange-100 flex items-center justify-center text-7xl">🍽️</div>
        @endif

        <div class="p-8">
            <p class="text-sm font-semibold text-orange-600 uppercase">{{ $recipe->category->name }}</p>
            <h1 class="text-3xl font-bold mt-1">{{ $recipe->title }}</h1>
            <a href="/users/{{ $recipe->user->id }}" class="inline-flex items-center gap-2 mt-2 text-gray-600 hover:text-orange-600">@if ($recipe->user->photo)<img src="/photos/{{ $recipe->user->photo }}" alt="" class="w-8 h-8 rounded-full object-cover">@else<span class="w-8 h-8 rounded-full bg-orange-200 text-orange-700 text-sm font-bold flex items-center justify-center">{{ mb_substr($recipe->user->name, 0, 1) }}</span>@endif <span>par <span class="underline">{{ $recipe->user->name }}</span></span></a>

            <div class="flex flex-wrap items-center gap-3 mt-5">
                @if (Auth::check())
                    <form method="POST" action="/recipes/{{ $recipe->id }}/likes">
                        @csrf
                        @if ($hasLiked)
                            @method('DELETE')
                            <button type="submit" class="rounded px-4 py-2 bg-red-100 text-red-700 hover:bg-red-200">❤️ Je n'aime plus ({{ $recipe->likes->count() }})</button>
                        @else
                            <button type="submit" class="rounded px-4 py-2 border hover:bg-gray-50">🤍 J'aime ({{ $recipe->likes->count() }})</button>
                        @endif
                    </form>

                    <form method="POST" action="/recipes/{{ $recipe->id }}/favorites">
                        @csrf
                        @if ($hasFavorite)
                            @method('DELETE')
                            <button type="submit" class="rounded px-4 py-2 bg-yellow-100 text-yellow-800 hover:bg-yellow-200">⭐ Retirer des favoris</button>
                        @else
                            <button type="submit" class="rounded px-4 py-2 border hover:bg-gray-50">☆ Ajouter aux favoris</button>
                        @endif
                    </form>
                @else
                    <span class="text-gray-500">❤️ {{ $recipe->likes->count() }} · <a href="/login" class="underline">Connectez-vous</a> pour liker ou enregistrer cette recette.</span>
                @endif

                @can('update-recipe', $recipe)
                    <a href="/recipes/{{ $recipe->id }}/edit" class="rounded px-4 py-2 bg-orange-600 text-white hover:bg-orange-700">Modifier</a>
                @endcan

                @can('delete-recipe', $recipe)
                    <form method="POST" action="/recipes/{{ $recipe->id }}" onsubmit="return confirm('Supprimer définitivement cette recette ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded px-4 py-2 text-red-600 hover:underline">Supprimer</button>
                    </form>
                @endcan
            </div>

            <p class="mt-6 text-lg text-gray-700">{{ $recipe->description }}</p>

            <div class="grid md:grid-cols-3 gap-8 mt-8">
                <section>
                    <h2 class="text-xl font-bold mb-3">Ingrédients</h2>
                    <ul class="space-y-1">
                        @foreach ($recipe->recipeIngredients as $line)
                            <li>• <span class="font-medium">{{ $line->ingredient->name }}</span> <span class="text-gray-500">{{ $line->quantity }}</span></li>
                        @endforeach
                    </ul>

                    <h2 class="text-xl font-bold mt-6 mb-3">Allergènes</h2>
                    @if ($recipe->allergens->count() == 0)
                        <p class="text-gray-500">Aucun allergène indiqué.</p>
                    @else
                        <div class="flex flex-wrap gap-2">
                            @foreach ($recipe->allergens as $allergen)
                                <span class="text-sm bg-red-50 text-red-700 rounded px-2 py-1">{{ $allergen->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </section>

                <section class="md:col-span-2">
                    <h2 class="text-xl font-bold mb-3">Préparation</h2>
                    <p class="whitespace-pre-line text-gray-700">{{ $recipe->steps }}</p>
                </section>
            </div>
        </div>
    </article>

    <section class="bg-white rounded-lg shadow p-8 mt-8">
        <h2 class="text-xl font-bold mb-4">Commentaires ({{ $recipe->comments->count() }})</h2>

        @foreach ($recipe->comments as $comment)
            <div class="border-b py-3 flex justify-between gap-4">
                <div class="flex gap-3">
                    <a href="/users/{{ $comment->user->id }}" class="shrink-0">@if ($comment->user->photo)<img src="/photos/{{ $comment->user->photo }}" alt="" class="w-9 h-9 rounded-full object-cover">@else<span class="w-9 h-9 rounded-full bg-orange-200 text-orange-700 text-sm font-bold flex items-center justify-center">{{ mb_substr($comment->user->name, 0, 1) }}</span>@endif</a>
                    <p class="break-words min-w-0"><a href="/users/{{ $comment->user->id }}" class="font-semibold hover:text-orange-600">{{ $comment->user->name }}</a><br>{{ $comment->content }}</p>
                </div>
                @can('delete-comment', $comment)
                    <form method="POST" action="/comments/{{ $comment->id }}" onsubmit="return confirm('Supprimer ce commentaire ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:underline">Supprimer</button>
                    </form>
                @endcan
            </div>
        @endforeach

        @if (Auth::check())
            <form method="POST" action="/recipes/{{ $recipe->id }}/comments" class="mt-6">
                @csrf
                <label for="content" class="block font-medium mb-1">Ajouter un commentaire <span class="text-sm text-gray-500 font-normal">(1000 caractères maximum)</span></label>
                <textarea id="content" name="content" rows="3" maxlength="1000" class="w-full border rounded px-3 py-2">{{ old('content') }}</textarea>
                @error('content')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
                <button type="submit" class="mt-2 bg-orange-600 text-white rounded px-4 py-2 hover:bg-orange-700">Publier</button>
            </form>
        @else
            <p class="mt-6 text-gray-500"><a href="/login" class="underline">Connectez-vous</a> pour laisser un commentaire.</p>
        @endif
    </section>
</x-layout>
