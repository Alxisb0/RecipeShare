<h1>Ajouter une recette</h1>

<form action="/recipes" method="POST">
    @csrf

    <label for="title">Nom de la recette :</label>
    <input type="text" name="title" id="title">

    <br><br>

    <label for="description">Description :</label>
    <textarea name="description" id="description"></textarea>

    <br><br>

    <label for="steps">Étapes de préparation :</label>
    <textarea name="steps" id="steps"></textarea>

    <br><br>

    <label for="category_id">Catégorie :</label>
    <select name="category_id" id="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <br><br>

    <button type="submit">Enregistrer la recette</button>
</form>

<a href="/recipes">Retour aux recettes</a>
