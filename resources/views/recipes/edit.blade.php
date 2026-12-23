{{-- Formulaire de modification d'une recette (pré-rempli avec les valeurs actuelles). --}}
<x-layout>
    <x-slot:title>Modifier la recette - RecipeShare</x-slot>

    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-8">
        <h1 class="text-2xl font-bold mb-6">Modifier « {{ $recipe->title }} »</h1>

        <form method="POST" action="/recipes/{{ $recipe->id }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PATCH')

            <div>
                <label for="title" class="block font-medium mb-1">Nom de la recette</label>
                <input type="text" id="title" name="title" maxlength="255" value="{{ old('title', $recipe->title) }}" class="w-full border rounded px-3 py-2">
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category_id" class="block font-medium mb-1">Catégorie</label>
                <select id="category_id" name="category_id" class="w-full border rounded px-3 py-2">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @if (old('category_id', $recipe->category_id) == $category->id) selected @endif>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block font-medium mb-1">Description</label>
                <textarea id="description" name="description" maxlength="2000" rows="3" class="w-full border rounded px-3 py-2">{{ old('description', $recipe->description) }}</textarea>
                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <h2 class="font-medium mb-1">Ingrédients</h2>
                <p class="text-sm text-gray-500 mb-2">Commencez à taper : les ingrédients existants sont proposés. Un nouvel ingrédient est ajouté automatiquement.</p>

                <datalist id="liste-ingredients">
                    @foreach ($ingredients as $ingredient)
                        <option value="{{ $ingredient->name }}">
                    @endforeach
                </datalist>

                <div class="space-y-2">
                    @foreach ($recipe->recipeIngredients as $line)
                        <div class="flex gap-2">
                            <input type="text" name="ingredients[]" maxlength="100" list="liste-ingredients" value="{{ $line->ingredient->name }}" class="flex-1 border rounded px-3 py-2">
                            <input type="text" name="quantities[]" maxlength="50" value="{{ $line->quantity }}" class="w-48 border rounded px-3 py-2">
                        </div>
                    @endforeach
                    @for ($i = 0; $i < 4; $i++)
                        <div class="flex gap-2">
                            <input type="text" name="ingredients[]" maxlength="100" list="liste-ingredients" placeholder="Ingrédient" class="flex-1 border rounded px-3 py-2">
                            <input type="text" name="quantities[]" maxlength="50" placeholder="Quantité (ex : 200 g)" class="w-48 border rounded px-3 py-2">
                        </div>
                    @endfor
                </div>
            </div>

            <div>
                <label for="steps" class="block font-medium mb-1">Étapes de préparation</label>
                <textarea id="steps" name="steps" maxlength="10000" rows="6" class="w-full border rounded px-3 py-2">{{ old('steps', $recipe->steps) }}</textarea>
                @error('ingredients.*')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
                @error('steps')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <h2 class="font-medium mb-2">Allergènes présents</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    @foreach ($allergens as $allergen)
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="allergens[]" value="{{ $allergen->id }}" @if (in_array($allergen->id, $selectedAllergens)) checked @endif>
                            {{ $allergen->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="image" class="block font-medium mb-1">Photo de la recette</label>
                @if ($recipe->image)
                    <img src="/photos/{{ $recipe->image }}" alt="Photo actuelle" class="w-40 h-28 object-cover rounded mb-2">
                    <p class="text-sm text-gray-500 mb-2">Choisissez une nouvelle image pour remplacer la photo actuelle.</p>
                @endif
                <input type="file" id="image" name="image" accept="image/*">
                @error('image')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <a href="/recipes/{{ $recipe->id }}" class="flex-1 text-center border rounded py-2 hover:bg-gray-50">Annuler</a>
                <button type="submit" class="flex-1 bg-orange-600 text-white rounded py-2 font-semibold hover:bg-orange-700">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</x-layout>
