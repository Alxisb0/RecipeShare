{{-- Formulaire de connexion. --}}
<x-layout>
    <x-slot:title>Connexion - RecipeShare</x-slot>

    <div class="max-w-md mx-auto bg-white rounded-lg shadow p-8">
        <h1 class="text-2xl font-bold mb-6">Se connecter</h1>

        <form method="POST" action="/login" class="space-y-4">
            @csrf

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

            <button type="submit" class="w-full bg-orange-600 text-white rounded py-2 font-semibold hover:bg-orange-700">Se connecter</button>
        </form>

        <p class="mt-4 text-sm text-center">Pas encore de compte ? <a href="/users/create" class="text-orange-600 underline">S'inscrire</a></p>
    </div>
</x-layout>
