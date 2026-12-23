{{-- Page profil d'un membre : photo, bio et recettes publiées. --}}
<x-layout>
    <x-slot:title>{{ $user->name }} - RecipeShare</x-slot>

    <div class="bg-white rounded-lg shadow p-8 flex flex-col sm:flex-row items-center gap-8">
        @if ($user->photo)
            <img src="/photos/{{ $user->photo }}" alt="Photo de {{ $user->name }}" class="w-32 h-32 rounded-full object-cover">
        @else
            <div class="w-32 h-32 rounded-full bg-orange-200 flex items-center justify-center text-4xl font-bold text-orange-700">
                {{ mb_substr($user->name, 0, 1) }}
            </div>
        @endif

        <div class="flex-1 text-center sm:text-left">
            <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
            @if ($user->bio)
                <p class="mt-3 text-gray-600">{{ $user->bio }}</p>
            @else
                <p class="mt-3 text-gray-400 italic">Pas encore de bio.</p>
            @endif

            @can('update-user', $user)
                <a href="/users/{{ $user->id }}/edit" class="inline-block mt-4 bg-orange-600 text-white rounded px-4 py-2 hover:bg-orange-700">Modifier mon profil</a>
            @endcan
        </div>
    </div>

    <h2 class="text-2xl font-bold mt-10 mb-4">Recettes publiées</h2>

    @if ($user->recipes->count() == 0)
        <p class="text-gray-600">Aucune recette publiée pour le moment.</p>
    @else
        <ul class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($user->recipes as $recipe)
                <li class="bg-white rounded-lg shadow p-4">
                    <a href="/recipes/{{ $recipe->id }}" class="font-semibold hover:text-orange-600">{{ $recipe->title }}</a>
                    <p class="text-sm text-gray-500">{{ $recipe->category->name }}</p>
                </li>
            @endforeach
        </ul>
    @endif
</x-layout>
