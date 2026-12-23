{{-- Page d'accueil : présentation du site et dernières recettes publiées. --}}
<x-layout>
    <x-slot:title>Accueil - RecipeShare</x-slot>

    <section class="text-center py-12">
        <h1 class="text-4xl font-bold mb-4">Bienvenue sur RecipeShare</h1>
        <p class="text-lg text-gray-600">Partagez vos recettes et découvrez celles des autres membres.</p>
        <a href="/recipes" class="inline-block mt-6 bg-orange-600 text-white rounded px-5 py-3 font-semibold hover:bg-orange-700">Découvrir les recettes</a>
    </section>

    <h2 class="text-2xl font-bold mb-6">Les dernières recettes</h2>

    @if ($recipes->count() == 0)
        <p class="text-gray-600">Aucune recette publiée pour le moment.</p>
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
                        <h3 class="text-lg font-bold">{{ $recipe->title }}</h3>
                        <p class="text-sm text-gray-500">{{ $recipe->category->name }}</p>
                        <div class="flex justify-between items-center mt-2 text-sm text-gray-500">
                            <span class="flex items-center gap-2">@if ($recipe->user->photo)<img src="/photos/{{ $recipe->user->photo }}" alt="" class="w-6 h-6 rounded-full object-cover">@else<span class="w-6 h-6 rounded-full bg-orange-200 text-orange-700 text-xs font-bold flex items-center justify-center">{{ mb_substr($recipe->user->name, 0, 1) }}</span>@endif {{ $recipe->user->name }}</span>
                            <span>❤️ {{ $recipe->likes->count() }} · 💬 {{ $recipe->comments->count() }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</x-layout>
