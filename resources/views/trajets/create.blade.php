<!-- Page Publication d'un covoiturage -->
 
<x-app-layout>
    <x-slot name="header">
        <h1 class="fr-h2">
            {{ __('Publication d\'un covoiturage') }}
        </h1>
    </x-slot>

    <div class="fr-container fr-my-6w">
        <div class="fr-grid-row">
            <div class="fr-col-12">
                <div class="fr-card fr-card--shadow fr-p-4w">
                    <div class="fr-card__body">
                        <div class="fr-card__content">

                            @if ($errors->any())
                                <div class="fr-alert fr-alert--error fr-mb-4w">
                                    <h3 class="fr-alert__title">Des erreurs sont présentes dans le formulaire</h3>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('trajets.store') }}" method="POST">
                                @csrf

                                <div class="fr-grid-row fr-grid-row--gutters fr-grid-row--middle">
                                    <div class="fr-col-12 fr-col-md-5">
                                        <div class="fr-input-group">
                                            <x-input-label for="id_commune" :value="__('Point de départ')" />
                                            <x-text-input id="id_commune" type="text"
                                                name="id_commune_text" list="communes" required />
                                            <x-text-input id="id_commune_hidden" type="hidden" name="id_commune" />
                                            <datalist id="communes">
                                                @foreach($communes as $commune)
                                                    <option value="{{ $commune->nom_de_la_commune }}, {{$commune->code_postal}}"
                                                        data-id="{{ $commune->code_commune_insee }}"></option>
                                                @endforeach
                                            </datalist>
                                            <x-input-error :messages="$errors->get('id_commune')" class="fr-mt-1w" />
                                        </div>
                                    </div>

                                    <div class="fr-col-12 fr-col-md-2 fr-text--center">
                                        <button type="button" id="swap-locations" 
                                                class="fr-btn fr-btn--secondary fr-btn--icon-left fr-icon-arrow-left-right-line">
                                            Inverser
                                        </button>
                                    </div>

                                    <div class="fr-col-12 fr-col-md-5">
                                        <div class="fr-input-group">
                                            <x-input-label for="id_base_militaire" :value="__('Point d\'arrivée')" />
                                            <x-text-input id="id_base_militaire" type="text"
                                                name="id_base_militaire_text" list="basesMilitaires" required />
                                            <x-text-input id="id_base_militaire_hidden" type="hidden" name="id_base_militaire" />
                                            <datalist id="basesMilitaires">
                                                @foreach($basesMilitaires as $baseMilitaire)
                                                    <option value="{{ $baseMilitaire->nom_de_la_base }}"
                                                        data-id="{{ $baseMilitaire->id_base_militaire }}"></option>
                                                @endforeach
                                            </datalist>
                                            <x-input-error :messages="$errors->get('id_base_militaire')" class="fr-mt-1w" />
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" for="domicile_base" id="domicile_base" name="domicile_base" value="true">

                                <div class="fr-fieldset__element fr-mt-2w">
                                    <div class="fr-checkbox-group">
                                        <input type="checkbox" id="trajet_regulier" name="trajet_regulier">
                                        <label class="fr-label" for="trajet_regulier">
                                            {{ __('Trajet régulier') }}
                                        </label>
                                    </div>
                                </div>

                                <div id="jours-semaine" class="fr-fieldset__element" style="display: none;">
                                    <fieldset class="fr-fieldset">
                                        <legend class="fr-fieldset__legend fr-text--regular">
                                            {{ __('Jours de la semaine') }}
                                        </legend>
                                        <div class="fr-fieldset__content">
                                            <div class="fr-checkbox-group">
                                                <input type="checkbox" name="jours[]" value="lundi" id="jour-lundi">
                                                <label class="fr-label" for="jour-lundi">Lundi</label>
                                            </div>
                                            <div class="fr-checkbox-group">
                                                <input type="checkbox" name="jours[]" value="mardi" id="jour-mardi">
                                                <label class="fr-label" for="jour-mardi">Mardi</label>
                                            </div>
                                            <div class="fr-checkbox-group">
                                                <input type="checkbox" name="jours[]" value="mercredi" id="jour-mercredi">
                                                <label class="fr-label" for="jour-mercredi">Mercredi</label>
                                            </div>
                                            <div class="fr-checkbox-group">
                                                <input type="checkbox" name="jours[]" value="jeudi" id="jour-jeudi">
                                                <label class="fr-label" for="jour-jeudi">Jeudi</label>
                                            </div>
                                            <div class="fr-checkbox-group">
                                                <input type="checkbox" name="jours[]" value="vendredi" id="jour-vendredi">
                                                <label class="fr-label" for="jour-vendredi">Vendredi</label>
                                            </div>
                                            <div class="fr-checkbox-group">
                                                <input type="checkbox" name="jours[]" value="samedi" id="jour-samedi">
                                                <label class="fr-label" for="jour-samedi">Samedi</label>
                                            </div>
                                            <div class="fr-checkbox-group">
                                                <input type="checkbox" name="jours[]" value="dimanche" id="jour-dimanche">
                                                <label class="fr-label" for="jour-dimanche">Dimanche</label>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>

                                <div class="fr-grid-row fr-grid-row--gutters">
                                    <div class="fr-col-12 fr-col-md-6">
                                        <div class="fr-input-group">
                                            <x-input-label for="date_depart" :value="__('Date de départ')" />
                                            <x-text-input type="date" id="date_depart"
                                                name="date_depart" value="{{ now()->format('Y-m-d') }}" required />
                                        </div>
                                    </div>
                                    <div class="fr-col-12 fr-col-md-6">
                                        <div class="fr-input-group">
                                            <x-input-label for="heure_depart" :value="__('Heure de départ')" />
                                            <x-text-input id="heure_depart" type="time"
                                                name="heure_depart" value="{{ now()->setTimezone('Europe/Paris')->format('H:i') }}"
                                                required />
                                            <x-input-error :messages="$errors->get('heure_depart')" class="fr-mt-1w" />
                                        </div>
                                    </div>
                                </div>

                                <div class="fr-grid-row fr-grid-row--gutters">
                                    <div class="fr-col-12 fr-col-md-6">
                                        <div class="fr-input-group">
                                            <x-input-label for="qte_bagages" :value="__('Quantité de bagages (en L)')" />
                                            <x-text-input id="qte_bagages" type="number"
                                                name="qte_bagages" min="0" value="{{ old('qte_bagages') }}" required />
                                            <x-input-error :messages="$errors->get('qte_bagages')" class="fr-mt-1w" />
                                        </div>
                                    </div>

                                    <div class="fr-col-12 fr-col-md-6">
                                        <div class="fr-input-group">
                                            <x-input-label for="nbr_places" :value="__('Nombre de places passagers')" />
                                            <x-text-input id="nbr_places" type="number"
                                                name="nbr_places" min="1" value="{{ old('nbr_places') }}" required />
                                            <x-input-error :messages="$errors->get('nbr_places')" class="fr-mt-1w" />
                                        </div>
                                    </div>
                                </div>

                                <div class="fr-input-group">
                                    <x-input-label for="description" :value="__('Description')" />
                                    <textarea class="fr-input" id="description" name="description" rows="5">{{ old('description') }}</textarea>
                                    <x-input-error :messages="$errors->get('description')" class="fr-mt-1w" />
                                </div>

                                <div class="fr-grid-row fr-grid-row--right fr-mt-4w">
                                    <x-primary-button>
                                        {{ __('Publier') }}
                                    </x-primary-button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Gestion de la sélection des communes et des bases militaires
        document.addEventListener('DOMContentLoaded', function () {
            const communeInput = document.getElementById('id_commune');
            const communeHiddenInput = document.getElementById('id_commune_hidden');
            const communeDatalist = document.getElementById('communes');

            // Lorsque l'utilisateur saisit une commune, on met à jour la valeur du champ caché
            communeInput.addEventListener('input', function () {
                const selectedOption = Array.from(communeDatalist.options).find(option => option.value === this.value);
                communeHiddenInput.value = selectedOption ? selectedOption.dataset.id : '';
            });

            // Gestion de la sélection des bases militaires
            const baseMilitaireInput = document.getElementById('id_base_militaire');
            const baseMilitaireHiddenInput = document.getElementById('id_base_militaire_hidden');
            const baseMilitaireDatalist = document.getElementById('basesMilitaires');

            // Lorsque l'utilisateur saisit une base militaire, on met à jour la valeur du champ caché
            baseMilitaireInput.addEventListener('input', function () {
                const selectedOption = Array.from(baseMilitaireDatalist.options).find(option => option.value === this.value);
                baseMilitaireHiddenInput.value = selectedOption ? selectedOption.dataset.id : '';
            });

            const domicileBaseInput = document.getElementById('domicile_base'); // Ajout
            let clickCount = 0; // Compteur de clics

            // Gestion de l'inversion des points de départ et d'arrivée
            const swapButton = document.getElementById('swap-locations');
            // Lorsque l'utilisateur clique sur le bouton d'inversion
            swapButton.addEventListener('click', function () {
                clickCount++; // Incrémente le compteur de clics à chaque clic

                const idCommune = communeInput.value;
                const idBaseMilitaire = baseMilitaireInput.value;

                communeInput.value = idBaseMilitaire;
                baseMilitaireInput.value = idCommune;

                //domicileBaseInput.value = (clickCount % 2 !== 0).toString();

                // Inversion du champ domicile_base
                const isDomicileBase = document.getElementById('domicile_base');
                isDomicileBase.value = isDomicileBase.value === 'true' ? 'false' : 'true';
            });

            // Afficher/masquer les jours de la semaine en fonction de la case "Trajet régulier"
            const trajetRegulierCheckbox = document.getElementById('trajet_regulier');
            const joursSemaineDiv = document.getElementById('jours-semaine');
            const dateDepartInput = document.getElementById('date_depart');

            trajetRegulierCheckbox.addEventListener('change', function () {
                const isChecked = this.checked;
                joursSemaineDiv.style.display = isChecked ? 'block' : 'none';
                dateDepartInput.disabled = isChecked;
            });
        });
    </script>
</x-app-layout>