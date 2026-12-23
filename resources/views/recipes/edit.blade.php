<h1>Modifier une recette</h1>

<form action="/recipes/{{ $recipe->id }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <label>Nom de la recette :</label>
    <input type="text" name="title" value="{{ $recipe->title }}">

    <br><br>

    <label>Description :</label>
    <textarea name="description">{{ $recipe->description }}</textarea>

    <br><br>

    <label>Étapes de préparation :</label>
    <textarea name="steps">{{ $recipe->steps }}</textarea>

    <br><br>

    <label>Catégorie :</label>
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ $recipe->category_id == $category->id ? 'selected' : '' }}>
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

    @foreach($recipe->recipeIngredients as $recipeIngredient)
        <label>Ingrédient :</label>
        <input type="text" name="ingredients[]"
            value="{{ $recipeIngredient->ingredient->name }}"
            list="liste-ingredients">

        <label>Quantité :</label>
        <input type="text" name="quantities[]"
            value="{{ $recipeIngredient->quantity }}">

        <br><br>
    @endforeach

    @for($i = $recipe->recipeIngredients->count(); $i < 6; $i++)
        <label>Ingrédient :</label>
        <input type="text" name="ingredients[]" list="liste-ingredients">

        <label>Quantité :</label>
        <input type="text" name="quantities[]">

        <br><br>
    @endfor

    <h3>Allergènes</h3>

    @foreach($allergens as $allergen)
        <input type="checkbox" name="allergens[]"
            value="{{ $allergen->id }}"
            {{ $recipe->allergens->contains($allergen->id) ? 'checked' : '' }}>

        {{ $allergen->name }}

        <br>
    @endforeach

    <br>

    <h3>Photo de la recette</h3>

    @if($recipe->image)
        <img src="{{ asset('storage/' . $recipe->image) }}" width="200">

        <br><br>
    @endif

    <input type="file" name="image" accept="image/*">

    <br><br>

    <button type="submit">Enregistrer les modifications</button>
</form>

<a href="/recipes">Retour aux recettes</a>
