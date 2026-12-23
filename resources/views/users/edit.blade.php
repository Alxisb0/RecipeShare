{{-- Formulaire de modification du profil (nom, bio, photo). --}}
<x-layout>
    <x-slot:title>Modifier mon profil - RecipeShare</x-slot>

    <div class="max-w-lg mx-auto bg-white rounded-lg shadow p-8">
        <h1 class="text-2xl font-bold mb-6">Modifier mon profil</h1>

        <form method="POST" action="/users/{{ $user->id }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="block font-medium mb-1">Nom</label>
                <input type="text" id="name" name="name" maxlength="255" value="{{ old('name', $user->name) }}" class="w-full border rounded px-3 py-2">
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="bio" class="block font-medium mb-1">Bio</label>
                <textarea id="bio" name="bio" rows="4" maxlength="1000" class="w-full border rounded px-3 py-2">{{ old('bio', $user->bio) }}</textarea>
                @error('bio')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="photo" class="block font-medium mb-1">Photo de profil</label>
                <input type="file" id="photo" name="photo" accept="image/*" class="w-full">
                @error('photo')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <a href="/users/{{ $user->id }}" class="flex-1 text-center border rounded py-2 hover:bg-gray-50">Annuler</a>
                <button type="submit" class="flex-1 bg-orange-600 text-white rounded py-2 font-semibold hover:bg-orange-700">Enregistrer</button>
            </div>
        </form>
    </div>
</x-layout>
