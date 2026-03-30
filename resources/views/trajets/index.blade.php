<!-- Page Résultats de la recherche -->

<x-app-layout>
    <x-slot name="header">
        <h1 class="fr-h2">
            {{ __('Résultats de la recherche de covoiturage') }}
        </h1>
    </x-slot>

    <div class="fr-container fr-my-6w">
        <div class="fr-grid-row">
            <div class="fr-col-12">
                <div class="fr-card fr-card--shadow fr-p-4w">
                    <div class="fr-card__body">
                        <div class="fr-card__content">
                            <h2 class="fr-h3">Résultats de la recherche</h2>

                            <!-- Affichage des toasts d'erreur -->
                            @if ($errors->any())
                                <div class="fr-alert fr-alert--error fr-my-4w">
                                    <h3 class="fr-alert__title">Des erreurs sont présentes</h3>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if($trajets->isEmpty())
                                <p class="fr-text--regular">Aucun trajet trouvé pour les critères de recherche spécifiés.</p>
                            @else
                                <div class="fr-table fr-table--bordered">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Date de départ</th>
                                                <th>Lieu de départ</th>
                                                <th>Lieu d'arrivée</th>
                                                <th class="fr-text--center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($trajets as $trajet)
                                                <tr>
                                                    <td>
                                                        @if($trajet->trajet_regulier && $trajet->jours)
                                                            @php
                                                                $jours = [];
                                                                if ($trajet->jours->lundi) $jours[] = 'lundis';
                                                                if ($trajet->jours->mardi) $jours[] = 'mardis';
                                                                if ($trajet->jours->mercredi) $jours[] = 'mercredis';
                                                                if ($trajet->jours->jeudi) $jours[] = 'jeudis';
                                                                if ($trajet->jours->vendredi) $jours[] = 'vendredis';
                                                                if ($trajet->jours->samedi) $jours[] = 'samedis';
                                                                if ($trajet->jours->dimanche) $jours[] = 'dimanches';
                                                                $joursFormatted = implode(', ', $jours);
                                                            @endphp
                                                            Les {{$joursFormatted}} à {{$trajet->heure_depart_formatted}}
                                                        @else
                                                            {{ $trajet->date_depart_formatted }} à {{ $trajet->heure_depart_formatted }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $trajet->depart }}</td>
                                                    <td>{{ $trajet->arrivee }}</td>
                                                    <td class="fr-text--center">
                                                        <div class="fr-btns-group fr-btns-group--inline-sm">
                                                            @if ($trajet->places_restantes > 0)
                                                                <!-- Button Réserver -->
                                                                <button class="fr-btn" 
                                                                        aria-controls="reservationModal{{ $trajet->id }}" 
                                                                        data-fr-opened="false">
                                                                    Réserver
                                                                </button>
                                                            @else
                                                                <button type="button" 
                                                                        class="fr-btn fr-btn--secondary" 
                                                                        disabled>
                                                                    Complet
                                                                </button>
                                                            @endif

                                                            <!-- Button Détails -->
                                                            <button class="fr-btn fr-btn--secondary fr-btn--icon-left fr-icon-information-line" 
                                                                    aria-controls="infos{{ $trajet->id }}" 
                                                                    data-fr-opened="false"
                                                                    title="Détails">
                                                                Détails
                                                            </button>
                                                        </div>

                                                        <!-- Modal Détails -->
                                                        @include('trajets.modals-index.details')

                                                        <!-- Modal Réservation -->
                                                        @include('trajets.modals-index.reservation')
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
<!--    <style>
        .modal {
            display: none;
        }

        .modal.show {
            display: block;
        }
    </style>

    <script>

        document.addEventListener('DOMContentLoaded', function () {
            const detailButtons = document.querySelectorAll('.details-btn');

            detailButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const modalOverlay = document.querySelector('.modal-overlay');
                    modalOverlay.classList.remove('hidden');
                });
            });

            document.addEventListener('click', function (event) {
                const modalOverlay = document.querySelector('.modal-overlay');
                if (event.target.closest('.modal-close') || !event.target.closest('.modal')) {
                    modalOverlay.classList.add('hidden');
                }
            });

            // Afficher le toast de succès
            var successToast = document.getElementById('successToast');
            if (successToast) {
                var toast = new bootstrap.Toast(successToast);
                toast.show();
            }

            // Afficher le toast d'erreur
            var errorToast = document.getElementById('errorToast');
            if (errorToast) {
                var toast = new bootstrap.Toast(errorToast);
                toast.show();
            }

            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })

        });
    </script> -->
</x-app-layout>