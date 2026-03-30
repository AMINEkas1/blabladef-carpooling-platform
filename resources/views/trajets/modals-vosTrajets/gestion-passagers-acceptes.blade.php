<!-- Modal Gestion passagers acceptés -->

<dialog class="fr-modal" id="acceptedPassengersModal{{ $trajet->id }}" role="dialog" aria-labelledby="acceptedPassengersModalLabel{{ $trajet->id }}">    <div class="fr-container fr-container--fluid fr-container-md">
        <div class="fr-grid-row fr-grid-row--center">
            <div class="fr-col-12 fr-col-lg-10">
                <div class="fr-modal__body">
                    <div class="fr-modal__header">
                        <button class="fr-btn--close fr-btn" aria-controls="acceptedPassengersModal{{ $trajet->id }}" title="Fermer">
                            Fermer
                        </button>
                    </div>

                    <div class="fr-modal__content">
                        <h1 class="fr-modal__title" id="acceptedPassengersModalLabel{{ $trajet->id }}">
                            Passagers acceptés
                        </h1>

                        <div class="fr-table fr-table--bordered fr-table--layout-fixed">
                            <table>
                                <thead>
                                    <tr>
                                        <th scope="col">Nom</th>
                                        <th scope="col">Passagers</th>
                                        <th scope="col">Bagages (en L)</th>
                                        <th scope="col">Commentaire</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($trajet->reservations as $reservation)
                                        @if($reservation->statut === 'Accepté')
                                            <tr>
                                                <td>{{ $reservation->user->name }}
                                                    {{ $reservation->user->firstname }}
                                                </td>
                                                <td>{{ $reservation->nbr_places_demande }}</td>
                                                <td>{{ $reservation->qte_bagages_demandee }}</td>
                                                <td>{{ $reservation->commentaire }}</td>
                                                <td>
                                                    <!-- Retirer un passager accepté -->
                                                    <form
                                                        action="{{ route('reservations.remove', ['id_passager' => $reservation->id_passager, 'id_trajet' => $reservation->id_trajet]) }}"
                                                        method="POST">
                                                        @csrf
                                                        <button type="submit" class="fr-btn fr-btn--secondary fr-btn--icon-left fr-icon-user-unfollow-line"
                                                            title="Retirer le passager">
                                                            Retirer
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="fr-btns-group fr-btns-group--right fr-mt-2w">
                            <button type="button" class="fr-btn fr-btn--secondary" aria-controls="acceptedPassengersModal{{ $trajet->id }}">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</dialog>