<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- Message d'erreur unique en français (identifiants faux ou trop de tentatives) --}}
    @if ($errors->has('email') || $errors->has('password'))
        <div class="adm-guest-error" role="alert">
            Identifiants incorrects, ou trop de tentatives. Vérifiez votre adresse e-mail et votre mot de passe, puis réessayez.
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Adresse e-mail" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 shadow-sm" name="remember">
                <span class="ms-2 text-sm text-gray-600">Se souvenir de moi</span>
            </label>
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">Se connecter</x-primary-button>
        </div>
    </form>
</x-guest-layout>
