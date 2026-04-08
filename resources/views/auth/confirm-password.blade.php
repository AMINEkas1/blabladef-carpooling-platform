<x-guest-layout>
    <div class="fr-alert fr-alert--info fr-mb-4w">
        <p class="fr-text--sm">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="fr-input-group">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="fr-mt-1w" />
        </div>

        <div class="fr-btns-group fr-btns-group--right fr-mt-4w">
            <x-primary-button>
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
