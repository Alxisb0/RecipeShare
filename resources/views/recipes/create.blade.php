<h1>Ajouter une recette</h1>

<form action="/recipes" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Nom de la recette :</label>
    <input type="text" name="title" value="{{ old('title') }}">

    <br><br>

    <label>Description :</label>
    <textarea name="description">{{ old('description') }}</textarea>

    <br><br>

    <label>Étapes de préparation :</label>
    <textarea name="steps">{{ old('steps') }}</textarea>

    <br><br>

    <label>Catégorie :</label>
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <br><br>

    <h3>Ingrédients</h3>

    <datalist id="liste-ingredients">
        @foreach($ingredients as $ingredient)
            <option value="{{ $ingredient->name }}">
        @endforeach
    </datalist>

    @for($i = 0; $i < 6; $i++)
        <label>Ingrédient :</label>
        <input type="text" name="ingredients[]" list="liste-ingredients">

        <label>Quantité :</label>
        <input type="text" name="quantities[]">

        <br><br>
    @endfor

    <h3>Allergènes</h3>

    @foreach($allergens as $allergen)
        <input type="checkbox" name="allergens[]" value="{{ $allergen->id }}">
        {{ $allergen->name }}

        <br>
    @endforeach

    <br>

    <h3>Photo de la recette</h3>
    <input type="file" name="image" accept="image/*">

    <br><br>

    <button type="submit">Enregistrer la recette</button>
</form>

<a href="/recipes">Retour aux recettes</a>
