<!-- Page Vos trajets -->

<x-app-layout>
    <x-slot name="header">
        <h1 class="fr-h2">
            {{ __('Vos trajets') }}
        </h1>
    </x-slot>

    <div class="fr-container fr-my-6w">
        <div class="fr-grid-row">
            <div class="fr-col-12">
                <div class="fr-card fr-card--shadow fr-p-4w">
                    <div class="fr-card__body">
                        <div class="fr-card__content">

                            {{-- Trajets Conducteur --}}
                            <h2 class="fr-h4">Trajets publiés en tant que conducteur</h2>
                            @if($trajetsConducteur->isEmpty())
                                <p class="fr-text--sm fr-text-mention--grey">Les trajets publiés apparaîtront ici.</p>
                            @else
                                <div class="fr-table fr-table--bordered fr-mb-4w" id="table-conducteur">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th scope="col">Date de départ</th>
                                                <th scope="col">Lieu de départ</th>
                                                <th scope="col">Lieu d'arrivée</th>
                                                <th scope="col" class="fr-text--center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($trajetsConducteur as $trajet)
                                                <tr>
                                                    <td>
                                                        @if($trajet->trajet_regulier && $trajet->joursFormatted)
                                                            Les {{ $trajet->joursFormatted }} à {{ $trajet->heure_depart_formatted }}
                                                        @else
                                                            {{ $trajet->date_depart_formatted }} à {{ $trajet->heure_depart_formatted }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $trajet->depart }}</td>
                                                    <td>{{ $trajet->arrivee }}</td>
                                                    <td class="fr-text--center">
                                                        <div class="fr-btns-group fr-btns-group--inline fr-btns-group--sm">

                                                            {{-- Demandes en attente --}}
                                                            @if($trajet->reservations->where('statut', 'En attente')->isNotEmpty())
                                                                <button class="fr-btn fr-btn--secondary fr-btn--sm fr-icon-user-add-line clignoter"
                                                                        aria-controls="demandesModal{{ $trajet->id }}"
                                                                        data-fr-opened="false"
                                                                        title="Gérer les demandes">
                                                                    Demandes
                                                                </button>
                                                                @include('trajets.modals-vosTrajets.demandes-en-attente')
                                                            @endif

                                                            {{-- Passagers acceptés --}}
                                                            @if($trajet->reservations->where('statut', 'Accepté')->isNotEmpty())
                                                                <button class="fr-btn fr-btn--secondary fr-btn--sm fr-icon-group-line"
                                                                        aria-controls="acceptedPassengersModal{{ $trajet->id }}"
                                                                        data-fr-opened="false"
                                                                        title="Gérer les passagers acceptés">
                                                                    Passagers
                                                                </button>
                                                                @include('trajets.modals-vosTrajets.gestion-passagers-acceptes')
                                                            @endif

                                                            {{-- Détails --}}
                                                            <button class="fr-btn fr-btn--tertiary fr-btn--sm fr-icon-information-line"
                                                                    aria-controls="infos{{ $trajet->id }}"
                                                                    data-fr-opened="false"
                                                                    title="Détails">
                                                                Détails
                                                            </button>
                                                            @include('trajets.modals-vosTrajets.details-modifications-trajet')

                                                            {{-- Supprimer --}}
                                                            <form action="{{ route('trajets.delete', ['id' => $trajet->id]) }}" method="POST" style="display:inline;">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="fr-btn fr-btn--secondary fr-btn--sm fr-icon-delete-line"
                                                                    title="Supprimer le covoiturage">
                                                                    Supprimer
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            <hr class="fr-hr fr-my-4w">

                            {{-- Trajets Passagers --}}
                            <h2 class="fr-h4">Trajets réservés en tant que passager</h2>
                            @if($reservations->isEmpty())
                                <p class="fr-text--sm fr-text-mention--grey">Les trajets réservés apparaîtront ici.</p>
                            @else
                                <div class="fr-table fr-table--bordered" id="table-passager">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th scope="col">Date de départ</th>
                                                <th scope="col">Lieu de départ</th>
                                                <th scope="col">Lieu d'arrivée</th>
                                                <th scope="col" class="fr-text--center">Statut</th>
                                                <th scope="col" class="fr-text--center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($reservations as $reservation)
                                                <tr>
                                                    <td>
                                                        @if($reservation->trajet->trajet_regulier && $reservation->joursFormatted)
                                                            Les {{ $reservation->joursFormatted }} à
                                                            {{ $reservation->heure_depart_formatted ?? 'Non spécifié' }}
                                                        @else
                                                            {{ $reservation->date_depart_formatted ?? 'Non spécifié' }} à
                                                            {{ $reservation->heure_depart_formatted ?? 'Non spécifié' }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $reservation->depart }}</td>
                                                    <td>{{ $reservation->arrivee }}</td>
                                                    <td class="fr-text--center">
                                                        @if ($reservation->statut == 'Accepté')
                                                            <p class="fr-badge fr-badge--success">Accepté</p>
                                                        @elseif ($reservation->statut == 'En attente')
                                                            <p class="fr-badge fr-badge--warning">En attente</p>
                                                        @elseif ($reservation->statut == 'Refusé')
                                                            <p class="fr-badge fr-badge--error">Refusé</p>
                                                        @endif
                                                    </td>
                                                    <td class="fr-text--center">
                                                        <div class="fr-btns-group fr-btns-group--inline fr-btns-group--sm">
                                                            {{-- Détails --}}
                                                            <button class="fr-btn fr-btn--tertiary fr-btn--sm fr-icon-information-line"
                                                                    aria-controls="infos{{ $reservation->id_passager }}-{{ $reservation->id_trajet }}"
                                                                    data-fr-opened="false"
                                                                    title="Détails">
                                                                Détails
                                                            </button>

                                                            {{-- Annuler réservation --}}
                                                            <form action="{{ route('reservations.cancel', ['id_passager' => $reservation->id_passager, 'id_trajet' => $reservation->id_trajet]) }}"
                                                                method="POST" style="display:inline;">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="fr-btn fr-btn--secondary fr-btn--sm fr-icon-delete-line"
                                                                    title="Annuler la réservation">
                                                                    Annuler
                                                                </button>
                                                            </form>

                                                            @include('trajets.modals-vosTrajets.details-reservation')
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes clignoter {
            0% { opacity: 1; }
            50% { opacity: 0; }
            100% { opacity: 1; }
        }
        .clignoter {
            animation: clignoter 1s infinite;
        }
    </style>
</x-app-layout>