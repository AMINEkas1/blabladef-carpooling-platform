<section>
    <header>
        <h2 class="fr-h4">
            {{ __('Profile Information') }}
        </h2>
        <p class="fr-text--sm fr-mt-1w">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="fr-mt-4w">
        @csrf
        @method('patch')
        
        <div class="fr-input-group">
            <x-input-label for="firstname" :value="__('Prénom')" />
            <x-text-input id="firstname" name="firstname" type="text" :value="old('firstname', $user->firstname)" required autofocus autocomplete="firstname" />
            <x-input-error class="fr-mt-1w" :messages="$errors->get('firstname')" />
        </div>

        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="name" :value="__('Nom')" />
            <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="fr-mt-1w" :messages="$errors->get('name')" />
        </div>

        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="fr-mt-1w" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="fr-alert fr-alert--info fr-mt-2w">
                    <p class="fr-text--sm">
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="fr-link">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="fr-text--sm fr-mt-1w">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="fr-grid-row fr-grid-row--left fr-mt-4w">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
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
