<h1>Modifier une recette</h1>

<form action="/recipes/{{ $recipe->id }}" method="POST">
    @csrf
    @method('PATCH')

    <label for="title">Nom de la recette :</label>
    <input type="text" name="title" id="title" value="{{ $recipe->title }}">

    <br><br>

    <label for="description">Description :</label>
    <textarea name="description" id="description">{{ $recipe->description }}</textarea>

    <br><br>

    <label for="steps">Étapes de préparation :</label>
    <textarea name="steps" id="steps">{{ $recipe->steps }}</textarea>

    <br><br>

    <label for="category_id">Catégorie :</label>
    <select name="category_id" id="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ $recipe->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <br><br>

    <button type="submit">Enregistrer les modifications</button>
</form>

<a href="/recipes">Retour aux recettes</a>
