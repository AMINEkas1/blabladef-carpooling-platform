<section>
    <header>
        <h2 class="fr-h4">
            {{ __('Update Password') }}
        </h2>
        <p class="fr-text--sm fr-mt-1w">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="fr-mt-4w">
        @csrf
        @method('put')

        <div class="fr-input-group">
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="fr-mt-1w" />
        </div>

        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="fr-mt-1w" />
        </div>

        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="fr-mt-1w" />
        </div>

        <div class="fr-btns-group fr-mt-4w">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="fr-text--sm"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
