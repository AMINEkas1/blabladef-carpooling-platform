<!-- Modal Demandes en attente -->

<dialog class="fr-modal" id="demandesModal{{ $trajet->id }}" role="dialog" aria-labelledby="demandesModalLabel{{ $trajet->id }}">    <div class="fr-container fr-container--fluid fr-container-lg">
        <div class="fr-grid-row fr-grid-row--center">
            <div class="fr-col-12 fr-col-lg-11">
                <div class="fr-modal__body">
                    <div class="fr-modal__header">
                        <button class="fr-btn--close fr-btn" aria-controls="demandesModal{{ $trajet->id }}" title="Fermer">
                            Fermer
                        </button>
                    </div>

                    <div class="fr-modal__content">
                        <h1 class="fr-modal__title" id="demandesModalLabel{{ $trajet->id }}">
                            Demandes de réservation
                        </h1>

                        <div class="fr-table fr-table--bordered fr-table--layout-fixed">
                            <table>
                                <thead>
                                    <tr>
                                        <th scope="col">Nom</th>
                                        <th scope="col">Passagers</th>
                                        <th scope="col">Bagages (en L)</th>
                                        <th scope="col">Remarque</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($trajet->reservations as $reservation)
                                        @if($reservation->statut === 'En attente')
                                            <tr>
                                                <td>{{ $reservation->user->name }}
                                                    {{ $reservation->user->firstname }}
                                                </td>
                                                <td>{{ $reservation->nbr_places_demande }}</td>
                                                <td>{{ $reservation->qte_bagages_demandee }}</td>
                                                <td>{{ $reservation->commentaire }}</td>
                                                <td>
                                                    <!-- Actions d'acceptation ou de refus -->
                                                    <form method="POST">
                                                        @csrf
                                                        <div class="fr-btns-group fr-btns-group--inline fr-btns-group--sm">
                                                            <button type="submit"
                                                                class="fr-btn fr-btn--icon-left fr-icon-checkbox-circle-line"
                                                                formaction="{{ route('reservations.accept', ['id_passager' => $reservation->id_passager, 'id_trajet' => $reservation->id_trajet]) }}"
                                                                title="Accepter le passager">
                                                                Accepter
                                                            </button>
                                                            <button type="submit"
                                                                class="fr-btn fr-btn--secondary fr-btn--icon-left fr-icon-close-circle-line"
                                                                formaction="{{ route('reservations.refuse', ['id_passager' => $reservation->id_passager, 'id_trajet' => $reservation->id_trajet]) }}"
                                                                title="Refuser le passager">
                                                                Refuser
                                                            </button>
                                                        </div>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="fr-btns-group fr-btns-group--right fr-mt-2w">
                            <button type="button" class="fr-btn fr-btn--secondary" aria-controls="demandesModal{{ $trajet->id }}">
                                Fermer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</dialog>