<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="fr-mb-2w" :status="session('status')" />

    <h1 class="fr-h3 fr-text--center">
        {{ __('Connexion') }}
    </h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="fr-input-group">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required
                autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="fr-mt-1w" />
        </div>

        <!-- Password -->
        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required
                autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="fr-mt-1w" />
        </div>

        <!-- Remember Me -->
        <div class="fr-fieldset__element fr-mt-2w">
            <div class="fr-checkbox-group">
                <input type="checkbox" id="remember_me" name="remember">
                <label class="fr-label" for="remember_me">{{ __('Remember me') }}</label>
            </div>
        </div>

        @if (Route::has('password.request'))
            <div class="fr-mt-2w">
                <a class="fr-link" href="{{ route('password.request') }}">
                    {{ __('Mot de passe oublié?') }}
                </a>
            </div>
        @endif

        <div class="fr-grid-row fr-grid-row--gutters fr-grid-row--middle fr-mt-4w">
            <div class="fr-col-12 fr-col-md-6">
                <a class="fr-link" href="{{ route('register') }}">
                    {{ __('Créer un compte') }}
                </a>
            </div>
            <div class="fr-col-12 fr-col-md-6 fr-text--right">
                <x-primary-button>
                    {{ __('Se connecter') }}
                </x-primary-button>
            </div>
        </div>
    </form>
</x-guest-layout>