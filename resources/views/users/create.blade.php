{{-- Formulaire d'inscription d'un nouveau membre. --}}
<x-layout>
    <x-slot:title>Inscription - RecipeShare</x-slot>

    <div class="max-w-md mx-auto bg-white rounded-lg shadow p-8">
        <h1 class="text-2xl font-bold mb-6">Créer un compte</h1>

        <form method="POST" action="/users" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block font-medium mb-1">Nom</label>
                <input type="text" id="name" name="name" maxlength="255" value="{{ old('name') }}" class="w-full border rounded px-3 py-2">
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block font-medium mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2">
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block font-medium mb-1">Mot de passe</label>
                <input type="password" id="password" name="password" class="w-full border rounded px-3 py-2">
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block font-medium mb-1">Confirmer le mot de passe</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full border rounded px-3 py-2">
            </div>

            <button type="submit" class="w-full bg-orange-600 text-white rounded py-2 font-semibold hover:bg-orange-700">S'inscrire</button>
        </form>

        <p class="mt-4 text-sm text-center">Déjà un compte ? <a href="/login" class="text-orange-600 underline">Se connecter</a></p>
    </div>
</x-layout>
