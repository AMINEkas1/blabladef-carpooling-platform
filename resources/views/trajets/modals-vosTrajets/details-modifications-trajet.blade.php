<!-- Modal Détails & Modifications -->
<dialog class="fr-modal" id="infos{{ $trajet->id }}" aria-labelledby="infosLabel{{ $trajet->id }}" data-trajet-id="{{ $trajet->id }}">
    <div class="fr-container fr-container--fluid fr-container-md">
        <div class="fr-grid-row fr-grid-row--center">
            <div class="fr-col-12 fr-col-lg-10">
                <div class="fr-modal__body">
                    <div class="fr-modal__header">
                        <button class="fr-btn--close fr-btn" aria-controls="infos{{ $trajet->id }}" title="Fermer">
                            Fermer
                        </button>
                    </div>
                    <div class="fr-modal__content">
                        <h1 class="fr-modal__title" id="infosLabel{{ $trajet->id }}">Détails du covoiturage</h1>

                        <form id="trajetForm{{ $trajet->id }}" method="POST"
                            action="{{ route('trajets.update', ['trajet' => $trajet->id]) }}">
                            @csrf
                            @method('PUT')

                            <div class="fr-alert fr-alert--warning fr-mb-3w" role="alert">
                                <p>
                                    Attention, les points de départ et d'arrivée ne sont pas modifiables, il faudra supprimer et
                                    créer un nouveau covoiturage.
                                </p>
                            </div>

                            <div class="fr-grid-row fr-grid-row--gutters">
                                <div class="fr-col-12 fr-col-md-6">
                            @if($trajet->trajet_regulier && $trajet->joursFormatted)
                                <div class="fr-input-group">
                                    <label class="fr-label">Jours de départ :</label>
                                    <input class="fr-input" value="Les {{ $trajet->joursFormatted }}" disabled>
                                </div>
                            @else
                                <div class="fr-input-group">
                                    <label class="fr-label" for="date_depart_{{ $trajet->id }}">Date de départ :</label>
                                    <input type="date" class="fr-input" id="date_depart_{{ $trajet->id }}"
                                        name="date_depart" value="{{ $trajet->date_depart }}"
                                        data-trajet-id="{{ $trajet->id }}" data-field="date_depart">
                                    <x-input-error class="fr-mt-1w" :messages="$errors->get('date_depart')" />
                                </div>
                            @endif
                            <div class="fr-input-group">
                                <label class="fr-label" for="depart_{{ $trajet->id }}">Lieu de départ :</label>
                                <input type="text" class="fr-input" id="depart_{{ $trajet->id }}" name="depart"
                                    value="{{ $trajet->depart }}" disabled>
                            </div>
                            <div class="fr-input-group">
                                <label class="fr-label" for="qte_bagages_{{ $trajet->id }}">Quantité de bagages (en L) :</label>
                                <input type="number" class="fr-input" id="qte_bagages_{{ $trajet->id }}"
                                    name="qte_bagages" value="{{ $trajet->qte_bagages }}"
                                    data-trajet-id="{{ $trajet->id }}" data-field="qte_bagages">
                                <x-input-error class="fr-mt-1w" :messages="$errors->get('qte_bagages')" />
                            </div>
                        </div>
                        <div class="fr-col-12 fr-col-md-6">
                            <div class="fr-input-group">
                                <label class="fr-label" for="heure_depart_{{ $trajet->id }}">Heure de départ :</label>
                                <input type="time" class="fr-input" id="heure_depart_{{ $trajet->id }}"
                                    name="heure_depart" value="{{ $trajet->heure_depart_formatted }}"
                                    data-trajet-id="{{ $trajet->id }}" data-field="heure_depart">
                                <x-input-error class="fr-mt-1w" :messages="$errors->get('heure_depart')" />
                            </div>
                            <div class="fr-input-group">
                                <label class="fr-label" for="arrivee_{{ $trajet->id }}">Lieu d'arrivée :</label>
                                <input type="text" class="fr-input" id="arrivee_{{ $trajet->id }}" name="arrivee"
                                    value="{{ $trajet->arrivee }}" disabled>
                            </div>
                            <div class="fr-input-group">
                                <label class="fr-label" for="nbr_places_{{ $trajet->id }}">Nombre de places :</label>
                                <input type="number" class="fr-input" id="nbr_places_{{ $trajet->id }}"
                                    name="nbr_places" value="{{ $trajet->nbr_places }}"
                                    data-trajet-id="{{ $trajet->id }}" data-field="nbr_places">
                                <x-input-error class="fr-mt-1w" :messages="$errors->get('nbr_places')" />
                            </div>
                        </div>
                        <div class="fr-col-12">
                            <div class="fr-input-group">
                                <label class="fr-label" for="description_{{ $trajet->id }}">Description :</label>
                                <textarea class="fr-input" id="description_{{ $trajet->id }}" name="description"
                                    rows="3" data-trajet-id="{{ $trajet->id }}"
                                    data-field="description">{{ $trajet->description }}</textarea>
                                <x-input-error class="fr-mt-1w" :messages="$errors->get('description')" />
                            </div>
                        </div>
                    </div>

                            <div class="fr-btns-group fr-btns-group--inline fr-btns-group--right fr-mt-3w">
                                <button type="submit" class="fr-btn" id="btnSave{{ $trajet->id }}">Enregistrer les modifications</button>
                                <button type="button" class="fr-btn fr-btn--secondary" id="btnClose{{ $trajet->id }}"
                                    aria-controls="infos{{ $trajet->id }}">Fermer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-trajet-id][data-field]').forEach(function (element) {
            var trajetId = element.getAttribute('data-trajet-id');
            var field = element.getAttribute('data-field');
            
            // Sauvegarder les valeurs initiales
            element.setAttribute('data-initial-value', element.value);

            // Charger les données sauvegardées lors de l'ouverture de la modal
            element.value = localStorage.getItem('trajet_' + trajetId + '_' + field) || element.value;

            // Sauvegarder les données lorsque l'utilisateur les modifie
            element.addEventListener('input', function () {
                localStorage.setItem('trajet_' + trajetId + '_' + field, element.value);
            });
        });

        // Clear form data from localStorage when modal is closed without saving
        document.querySelectorAll('.fr-modal').forEach(function (modal) {
            modal.addEventListener('close', function (event) {
                var trajetId = modal.getAttribute('data-trajet-id');
                restoreInitialValues(trajetId);
                clearFormData(trajetId);
            });
        });
    });

    function restoreInitialValues(trajetId) {
        document.querySelectorAll('[data-trajet-id="' + trajetId + '"]').forEach(function (element) {
            var initialValue = element.getAttribute('data-initial-value');
            element.value = initialValue;
        });
    }

    function clearFormData(trajetId) {
        document.querySelectorAll('[data-trajet-id="' + trajetId + '"]').forEach(function (element) {
            var field = element.getAttribute('data-field');
            localStorage.removeItem('trajet_' + trajetId + '_' + field);
        });
    }
</script>
