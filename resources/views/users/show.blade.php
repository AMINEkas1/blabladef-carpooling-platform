<x-app-layout>
    <x-slot name="header">
        <h1 class="fr-h2">Profil utilisateur</h1>
    </x-slot>

    <div class="fr-container fr-my-6w">
        <div class="fr-grid-row fr-grid-row--center">
            <div class="fr-col-12 fr-col-md-10 fr-col-lg-8">
                <div class="fr-card fr-card--shadow fr-p-4w">
                    <div class="fr-card__body">
                        <div class="fr-card__content">
                            <h2 class="fr-h4 fr-mb-2w">{{ $user->firstname }} {{ $user->name }}</h2>

                            <p><strong>Nom complet :</strong> {{ $user->firstname }} {{ $user->name }}</p>
                            <p><strong>Email :</strong> {{ $user->email }}</p>
                            <p><strong>Unité :</strong> {{ $user->unite ?? 'Non renseignée' }}</p>
                            <p><strong>Numéro de poste :</strong> {{ $user->numero_de_poste ?? 'Non renseigné' }}</p>
                            <p><strong>Numéro de téléphone :</strong> {{ $user->numero_de_telephone ?? 'Non renseigné' }}</p>

                            <div class="fr-btns-group fr-btns-group--right fr-mt-3w">
                                <a class="fr-btn fr-btn--secondary" href="{{ route('dashboard') }}">Retour à l'accueil</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
