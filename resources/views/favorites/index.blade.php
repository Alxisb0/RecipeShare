{{-- Page « Mes favoris » : recettes enregistrées par le membre connecté. --}}
<x-layout>
    <x-slot:title>Mes favoris - RecipeShare</x-slot>

    <h1 class="text-3xl font-bold mb-6">Mes favoris</h1>

    @if ($favorites->count() == 0)
        <p class="text-gray-600">Vous n'avez pas encore de recette en favori.</p>
    @else
        <ul class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($favorites as $favorite)
                <li class="bg-white rounded-lg shadow p-4 flex justify-between items-start">
                    <div>
                        <a href="/recipes/{{ $favorite->recipe->id }}" class="font-semibold hover:text-orange-600">{{ $favorite->recipe->title }}</a>
                        <p class="flex items-center gap-2 text-sm text-gray-500 mt-1">@if ($favorite->recipe->user->photo)<img src="/photos/{{ $favorite->recipe->user->photo }}" alt="" class="w-6 h-6 rounded-full object-cover">@else<span class="w-6 h-6 rounded-full bg-orange-200 text-orange-700 text-xs font-bold flex items-center justify-center">{{ mb_substr($favorite->recipe->user->name, 0, 1) }}</span>@endif {{ $favorite->recipe->user->name }}</p>
                    </div>
                    <form method="POST" action="/recipes/{{ $favorite->recipe->id }}/favorites">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:underline">Retirer</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</x-layout>
