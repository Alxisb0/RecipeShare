<h1>{{ $recipe->title }}</h1>

<h3>Description</h3>
<p>{{ $recipe->description }}</p>

<h3>Préparation</h3>
<p>{{ $recipe->steps }}</p>

<h3>Catégorie</h3>
<p>{{ $recipe->category->name }}</p>

<a href="/recipes/{{ $recipe->id }}/edit">Modifier cette recette</a>

<br><br>

<a href="/recipes">Retour à la liste</a>
