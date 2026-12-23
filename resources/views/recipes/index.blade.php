{{-- Liste des recettes (12 par page) avec recherche par nom et filtres (catégorie, ingrédient, sans allergène). --}}
<x-layout>
    <x-slot:title>Recettes - RecipeShare</x-slot>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Les recettes</h1>
        @if (Auth::check())
            <a href="/recipes/create" class="bg-orange-600 text-white rounded px-4 py-2 font-semibold hover:bg-orange-700">Publier une recette</a>
        @endif
    </div>

    <form method="GET" action="/recipes" class="bg-white rounded-lg shadow p-4 mb-8 grid sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div class="lg:col-span-2">
            <label for="search" class="block text-sm font-medium mb-1">Nom de la recette</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="ex : crêpes" class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label for="category_id" class="block text-sm font-medium mb-1">Catégorie</label>
            <select id="category_id" name="category_id" class="w-full border rounded px-3 py-2">
                <option value="">Toutes</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @if (request('category_id') == $category->id) selected @endif>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="ingredient" class="block text-sm font-medium mb-1">Avec l'ingrédient</label>
            <input type="text" id="ingredient" name="ingredient" value="{{ request('ingredient') }}" list="liste-ingredients" placeholder="ex : farine" class="w-full border rounded px-3 py-2">
            <datalist id="liste-ingredients">
                @foreach ($ingredients as $ingredient)
                    <option value="{{ $ingredient->name }}">
                @endforeach
            </datalist>
        </div>

        <div>
            <label for="allergen_id" class="block text-sm font-medium mb-1">Sans l'allergène</label>
            <select id="allergen_id" name="allergen_id" class="w-full border rounded px-3 py-2">
                <option value="">Aucun filtre</option>
                @foreach ($allergens as $allergen)
                    <option value="{{ $allergen->id }}" @if (request('allergen_id') == $allergen->id) selected @endif>{{ $allergen->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2 lg:col-span-5 flex gap-3">
            <button type="submit" class="bg-orange-600 text-white rounded px-4 py-2 hover:bg-orange-700">Rechercher</button>
            <a href="/recipes" class="border rounded px-4 py-2 hover:bg-gray-50">Réinitialiser</a>
        </div>
    </form>

    @if ($recipes->count() == 0)
        <p class="text-gray-600">Aucune recette ne correspond à votre recherche.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($recipes as $recipe)
                <a href="/recipes/{{ $recipe->id }}" class="bg-white rounded-lg shadow hover:shadow-lg overflow-hidden">
                    @if ($recipe->image)
                        <img src="/photos/{{ $recipe->image }}" alt="{{ $recipe->title }}" class="w-full h-44 object-cover">
                    @else
                        <div class="w-full h-44 bg-orange-100 flex items-center justify-center text-5xl">🍽️</div>
                    @endif
                    <div class="p-4">
                        <h2 class="text-lg font-bold">{{ $recipe->title }}</h2>
                        <p class="text-sm text-gray-500">{{ $recipe->category->name }}</p>
                        <div class="flex justify-between items-center mt-2 text-sm text-gray-500">
                            <span class="flex items-center gap-2">@if ($recipe->user->photo)<img src="/photos/{{ $recipe->user->photo }}" alt="" class="w-6 h-6 rounded-full object-cover">@else<span class="w-6 h-6 rounded-full bg-orange-200 text-orange-700 text-xs font-bold flex items-center justify-center">{{ mb_substr($recipe->user->name, 0, 1) }}</span>@endif {{ $recipe->user->name }}</span>
                            <span>❤️ {{ $recipe->likes->count() }} · 💬 {{ $recipe->comments->count() }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        @if ($recipes->lastPage() > 1)
            <div class="flex justify-center items-center gap-4 mt-8">
                @if ($recipes->previousPageUrl())
                    <a href="{{ $recipes->previousPageUrl() }}" class="border rounded px-4 py-2 bg-white hover:bg-gray-50">← Précédent</a>
                @endif

                <span class="text-gray-600">Page {{ $recipes->currentPage() }} sur {{ $recipes->lastPage() }}</span>

                @if ($recipes->nextPageUrl())
                    <a href="{{ $recipes->nextPageUrl() }}" class="border rounded px-4 py-2 bg-white hover:bg-gray-50">Suivant →</a>
                @endif
            </div>
        @endif
    @endif
</x-layout>
