<!-- Modal Details -->

<div class="fr-modal" id="infos{{ $trajet->id }}" aria-labelledby="infosLabel{{ $trajet->id }}">
    <div class="fr-container fr-container--fluid fr-container-md">
        <div class="fr-grid-row fr-grid-row--center">
            <div class="fr-col-12 fr-col-md-10 fr-col-lg-8">
                <div class="fr-modal__body">
                    <div class="fr-modal__header">
                        <button class="fr-btn--close fr-btn" aria-controls="infos{{ $trajet->id }}" title="Fermer">
                            Fermer
                        </button>
                    </div>

                    <div class="fr-modal__content">
                        <h1 class="fr-modal__title" id="infosLabel{{ $trajet->id }}">
                            Détails du covoiturage
                        </h1>

                        <form id="trajetForm{{ $trajet->id }}">
                            @csrf
                            @method('PUT')

                            <div class="fr-grid-row fr-grid-row--gutters">
                                <div class="fr-col-12 fr-col-md-6">
                                    <div class="fr-input-group">
                                        <label class="fr-label" for="date_depart{{ $trajet->id }}">Date
                                            de départ :</label>

                                        @if ($trajet->trajet_regulier && $trajet->jours)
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
                                            <input class="fr-input" value="Les {{$joursFormatted}}" readonly>
                                        @else 
                                        <input type="text" class="fr-input" id="date_depart{{ $trajet->id }}"
                                            name="date_depart" value="{{ $trajet->date_depart_formatted }}" readonly>
                                        @endif
                                    </div>

                                    <div class="fr-input-group">
                                        <label class="fr-label" for="depart{{ $trajet->id }}">Lieu de
                                            départ :</label>
                                        <input type="text" class="fr-input" id="depart{{ $trajet->id }}" name="depart"
                                            value="{{ $trajet->depart }}" readonly>
                                    </div>

                                    <div class="fr-input-group">
                                        <label class="fr-label" for="qte_bagages{{ $trajet->id }}">Quantité
                                            de bagages (en L) :</label>
                                        <input type="text" class="fr-input" id="qte_bagages{{ $trajet->id }}"
                                            name="qte_bagages" value="{{ $trajet->qte_bagages }}" readonly>
                                    </div>
                                </div>

                                <div class="fr-col-12 fr-col-md-6">
                                    <div class="fr-input-group">
                                        <label class="fr-label" for="heure_depart{{ $trajet->id }}">Heure
                                            de départ :</label>
                                        <input type="text" class="fr-input" id="heure_depart{{ $trajet->id }}"
                                            name="heure_depart" value="{{ $trajet->heure_depart_formatted }}" readonly>
                                    </div>

                                    <div class="fr-input-group">
                                        <label class="fr-label" for="arrivee{{ $trajet->id }}">Lieu
                                            d'arrivée :</label>
                                        <input type="text" class="fr-input" id="arrivee{{ $trajet->id }}" name="arrivee"
                                            value="{{ $trajet->arrivee }}" readonly>
                                    </div>

                                    <div class="fr-input-group">
                                        <label class="fr-label" for="nbr_places{{ $trajet->id }}">Nombre
                                            de places :</label>
                                        <input type="text" class="fr-input" id="nbr_places{{ $trajet->id }}"
                                            name="nbr_places" value="{{ $trajet->nbr_places }}" readonly>
                                    </div>
                                </div>

                                <div class="fr-col-12">
                                    <div class="fr-input-group">
                                        <label class="fr-label" for="description{{ $trajet->id }}">Description
                                            :</label>
                                        <textarea class="fr-input" id="description{{ $trajet->id }}" name="description"
                                            rows="3" readonly>{{ $trajet->description }}</textarea>
                                    </div>
                                </div>

                                <!-- <div class="fr-col-12 fr-col-md-6">
                                                                                <div class="fr-input-group">
                                                                                    <label for="statut{{ $trajet->statut }}">Statut
                                                                                        :</label>
                                                                                    <input type="text" class="fr-input"
                                                                                        id="statut{{ $trajet->statut }}" name="statut"
                                                                                        value="{{ $trajet->statut }}" readonly>
                                                                                </div>
                                                                            </div> -->
                            </div>

                            <div class="fr-btns-group fr-btns-group--right fr-mt-3w">
                                <button type="button" class="fr-btn fr-btn--secondary" aria-controls="infos{{ $trajet->id }}">
                                    Fermer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>