<x-layout>
    <x-slot:title>Recettes - RecipeShare</x-slot>

    <h1 class="text-3xl font-bold mb-6">Liste des recettes</h1>

    <a href="/recipes/create"
       class="bg-blue-600 text-white px-4 py-2 rounded">
        Ajouter une recette
    </a>

    <h2 class="text-xl font-bold mt-8 mb-4">Rechercher une recette</h2>

    <form action="/recipes" method="GET" class="mb-8">

        <label for="search">Nom de la recette :</label>
        <input type="text" name="search" id="search"
               value="{{ request('search') }}"
               placeholder="Exemple : gâteau au chocolat">

        <br><br>

        <label for="category_id">Catégorie :</label>
        <select name="category_id" id="category_id">
            <option value="">Toutes les catégories</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label for="ingredient_id">Ingrédient :</label>
        <select name="ingredient_id" id="ingredient_id">
            <option value="">Tous les ingrédients</option>

            @foreach($ingredients as $ingredient)
                <option value="{{ $ingredient->id }}"
                    {{ request('ingredient_id') == $ingredient->id ? 'selected' : '' }}>
                    {{ $ingredient->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label for="allergen_id">Allergène :</label>
        <select name="allergen_id" id="allergen_id">
            <option value="">Tous les allergènes</option>

            @foreach($allergens as $allergen)
                <option value="{{ $allergen->id }}"
                    {{ request('allergen_id') == $allergen->id ? 'selected' : '' }}>
                    {{ $allergen->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded">
            Rechercher
        </button>

        <a href="/recipes" class="ml-2 underline">
            Réinitialiser les filtres
        </a>
    </form>

    <h2 class="text-xl font-bold mb-4">Résultats</h2>

    @forelse($recipes as $recipe)

        <div class="border rounded p-4 mb-4">

            <h3 class="text-xl font-bold">{{ $recipe->title }}</h3>

            <p>{{ $recipe->description }}</p>

            <p>Catégorie : {{ $recipe->category->name }}</p>

            <a href="/recipes/{{ $recipe->id }}"
               class="text-blue-600 underline">
                Voir la recette
            </a>

            <a href="/recipes/{{ $recipe->id }}/edit"
               class="text-blue-600 underline ml-3">
                Modifier
            </a>

            <form action="/recipes/{{ $recipe->id }}" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit" class="text-red-600">
                    Supprimer
                </button>
            </form>

        </div>

    @empty

        <p>Aucune recette ne correspond à votre recherche.</p>

    @endforelse

</x-layout>
