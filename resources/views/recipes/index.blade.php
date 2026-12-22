
<h1>Liste des recettes</h1>

<a href="/recipes/create">Ajouter une recette</a>

@foreach($recipes as $recipe)

    <h2>{{ $recipe->title }}</h2>

    <p>{{ $recipe->description }}</p>

    <a href="/recipes/{{ $recipe->id }}">Voir la recette</a>

    <a href="/recipes/{{ $recipe->id }}/edit">Modifier</a>

    <form action="/recipes/{{ $recipe->id }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Supprimer</button>
    </form>

@endforeach
