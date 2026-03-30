<!-- Modal Reservation -->

<dialog class="fr-modal" id="reservationModal{{ $trajet->id }}" role="dialog" aria-labelledby="reservationModalLabel{{ $trajet->id }}">
    <div class="fr-container fr-container--fluid fr-container-md">
        <div class="fr-grid-row fr-grid-row--center">
            <div class="fr-col-12 fr-col-md-10 fr-col-lg-8">
                <div class="fr-modal__body">
                    <div class="fr-modal__header">
                        <button class="fr-btn--close fr-btn" aria-controls="reservationModal{{ $trajet->id }}" title="Fermer">
                            Fermer
                        </button>
                    </div>

                    <div class="fr-modal__content">
                        <h1 class="fr-modal__title" id="reservationModalLabel{{ $trajet->id }}">
                            Réserver ce trajet
                        </h1>

                        <form action="{{ route('reservations.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="trajet_id" value="{{ $trajet->id }}">

                            <div class="fr-input-group">
                                <label class="fr-label" for="nbr_places_demande{{ $trajet->id }}">Pour
                                    combien de passagers souhaitez-vous réserver ?</label>
                                <input type="number" class="fr-input" id="nbr_places_demande{{ $trajet->id }}"
                                    name="nbr_places_demande" min="1" max="{{$trajet->places_restantes}}" required>
                                <!-- Afficher le nbr de places encore dispo -->
                                <p class="fr-hint-text">
                                    Nombre de places restantes : {{ $trajet->places_restantes }}
                                </p>
                            </div>

                            <div class="fr-input-group">
                                <label class="fr-label" for="qte_bagages_demandee{{ $trajet->id }}">Quelle
                                    quantité de bagages (en L) souhaitez-vous emporter
                                    ?</label>
                                <input type="number" class="fr-input" id="qte_bagages_demandee{{ $trajet->id }}"
                                    name="qte_bagages_demandee" min="0" max="{{$trajet->bagages_restantes}}" required>
                                <!-- Afficher la quantité de bagages restante -->
                                <p class="fr-hint-text">
                                    Quantité de bagages restantes :
                                    {{ $trajet->bagages_restantes }} L
                                </p>
                            </div>

                            <div class="fr-input-group">
                                <label class="fr-label" for="commentaire{{ $trajet->id }}">Ajouter un
                                    commentaire :
                                </label>
                                <textarea class="fr-input" id="commentaire{{ $trajet->id }}" name="commentaire"
                                    rows="1"></textarea>
                            </div>

                            <div class="fr-btns-group fr-btns-group--right fr-mt-3w">
                                <button type="button" class="fr-btn fr-btn--secondary" aria-controls="reservationModal{{ $trajet->id }}">Annuler</button>
                                <button type="submit" class="fr-btn">Réserver</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</dialog>