<h1>{{ $recipe->title }}</h1>

@if($recipe->image)
    <img src="{{ asset('storage/' . $recipe->image) }}" width="300">
@endif

<h3>Description</h3>
<p>{{ $recipe->description }}</p>

<h3>Préparation</h3>
<p>{{ $recipe->steps }}</p>

<h3>Catégorie</h3>
<p>{{ $recipe->category->name }}</p>

<h3>Ingrédients</h3>

<ul>
    @foreach($recipe->recipeIngredients as $recipeIngredient)
        <li>
            {{ $recipeIngredient->ingredient->name }}
            -
            {{ $recipeIngredient->quantity }}
        </li>
    @endforeach
</ul>

<h3>Allergènes</h3>

<ul>
    @foreach($recipe->allergens as $allergen)
        <li>{{ $allergen->name }}</li>
    @endforeach
</ul>

<a href="/recipes/{{ $recipe->id }}/edit">Modifier cette recette</a>

<br><br>

<h3>Commentaires</h3>

@foreach($recipe->comments as $comment)
    <p>
        {{ $comment->user->name }} :
        {{ $comment->content }}
    </p>
@endforeach

<h3>Ajouter un commentaire</h3>

<form action="/recipes/{{ $recipe->id }}/comments" method="POST">
    @csrf

    <textarea name="content"></textarea>

    <br><br>

    <button type="submit">Publier le commentaire</button>
</form>

<br>

<a href="/recipes">Retour à la liste</a>
