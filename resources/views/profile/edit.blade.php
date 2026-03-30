<x-app-layout>
    <x-slot name="header">
        <h1 class="fr-h2">
            {{ __('Profile') }}
        </h1>
    </x-slot>

    <div class="fr-container fr-my-6w">
        <div class="fr-grid-row fr-grid-row--gutters fr-grid-row--center">
            <div class="fr-col-12 fr-col-md-10 fr-col-lg-8">
                
                <div class="dsfr-form-panel fr-p-4w fr-mb-4w">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="dsfr-form-panel fr-p-4w fr-mb-4w">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="dsfr-form-panel fr-p-4w fr-mb-4w">
                    @include('profile.partials.delete-user-form')
                </div>

                <div class="dsfr-form-panel fr-p-4w">
                    <section>
                        <header>
                            <h2 class="fr-h4">
                                {{ __('Données utilisateurs') }}
                            </h2>
                            <p class="fr-text--sm fr-mt-1w">
                                Conformément au RGPD, vous avez le droit d'accéder, de rectifier, de supprimer vos données personnelles, et de vous opposer à leur traitement. Pour exercer ces droits, veuillez nous contacter à l'adresse mail suivante : ... .
                            </p>
                        </header>
                    </section>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>