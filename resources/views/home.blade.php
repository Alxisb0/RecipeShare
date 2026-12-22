<x-layout>
    <x-slot:title>Accueil - RecipeShare</x-slot>

    <section class="text-center py-16">
        <h1 class="text-4xl font-bold mb-4">
            Bienvenue sur RecipeShare
        </h1>

        <p class="text-lg text-gray-600">
            Partagez vos recettes et découvrez celles des autres membres.
        </p>

        <a href="/recipes"
           class="inline-block bg-blue-600 text-white px-5 py-3 rounded mt-6">
            Découvrir les recettes
        </a>
    </section>

    <section class="mt-8">
        <h2 class="text-2xl font-bold mb-6">
            Les dernières recettes
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            @forelse($recipes as $recipe)

                <div class="border rounded p-4">

                    @if($recipe->image)
                        <img src="{{ asset('storage/' . $recipe->image) }}"
                             alt="{{ $recipe->title }}"
                             class="w-full h-48 object-cover mb-3">
                    @endif

                    <h3 class="text-xl font-bold">
                        {{ $recipe->title }}
                    </h3>

                    <p>{{ $recipe->description }}</p>

                    <p class="text-gray-600">
                        Catégorie : {{ $recipe->category->name }}
                    </p>

                    <a href="/recipes/{{ $recipe->id }}"
                       class="text-blue-600 underline">
                        Voir la recette
                    </a>

                </div>

            @empty

                <p>Aucune recette publiée pour le moment.</p>

            @endforelse

        </div>
    </section>
</x-layout>
