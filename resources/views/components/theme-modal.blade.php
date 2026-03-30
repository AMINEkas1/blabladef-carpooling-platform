<!-- Modale des paramètres d'affichage DSFR -->
<dialog id="fr-theme-modal" class="fr-modal" aria-labelledby="fr-theme-modal-title">
    <div class="fr-container fr-container--fluid fr-container-md">
        <div class="fr-grid-row fr-grid-row--center">
            <div class="fr-col-12 fr-col-md-6 fr-col-lg-4">
                <div class="fr-modal__body">
                    <div class="fr-modal__header">
                        <button aria-controls="fr-theme-modal" title="Fermer" type="button" class="fr-btn--close fr-btn">Fermer</button>
                    </div>
                    <div class="fr-modal__content">
                        <h1 id="fr-theme-modal-title" class="fr-modal__title">
                            Paramètres d'affichage
                        </h1>
                        <div id="fr-display" class="fr-display">
                            <fieldset class="fr-fieldset" id="display-fieldset">
                                <legend class="fr-fieldset__legend--regular fr-fieldset__legend" id="display-fieldset-legend">
                                    Choisissez un thème pour personnaliser l'apparence du site.
                                </legend>
                                <div class="fr-fieldset__element">
                                    <div class="fr-radio-group fr-radio-rich">
                                        <input value="light" type="radio" id="fr-radios-theme-light" name="fr-radios-theme">
                                        <label class="fr-label" for="fr-radios-theme-light">
                                            Thème clair
                                        </label>
                                        <div class="fr-radio-rich__pictogram">
                                            <svg aria-hidden="true" class="fr-artwork" viewBox="0 0 80 80" width="80px" height="80px">
                                                <use class="fr-artwork-decorative" href="{{ asset('dsfr/artwork/pictograms/environment/sun.svg') }}#artwork-decorative"></use>
                                                <use class="fr-artwork-minor" href="{{ asset('dsfr/artwork/pictograms/environment/sun.svg') }}#artwork-minor"></use>
                                                <use class="fr-artwork-major" href="{{ asset('dsfr/artwork/pictograms/environment/sun.svg') }}#artwork-major"></use>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <div class="fr-fieldset__element">
                                    <div class="fr-radio-group fr-radio-rich">
                                        <input value="dark" type="radio" id="fr-radios-theme-dark" name="fr-radios-theme">
                                        <label class="fr-label" for="fr-radios-theme-dark">
                                            Thème sombre
                                        </label>
                                        <div class="fr-radio-rich__pictogram">
                                            <svg aria-hidden="true" class="fr-artwork" viewBox="0 0 80 80" width="80px" height="80px">
                                                <use class="fr-artwork-decorative" href="{{ asset('dsfr/artwork/pictograms/environment/moon.svg') }}#artwork-decorative"></use>
                                                <use class="fr-artwork-minor" href="{{ asset('dsfr/artwork/pictograms/environment/moon.svg') }}#artwork-minor"></use>
                                                <use class="fr-artwork-major" href="{{ asset('dsfr/artwork/pictograms/environment/moon.svg') }}#artwork-major"></use>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <div class="fr-fieldset__element">
                                    <div class="fr-radio-group fr-radio-rich">
                                        <input value="system" type="radio" id="fr-radios-theme-system" name="fr-radios-theme">
                                        <label class="fr-label" for="fr-radios-theme-system">
                                            Système
                                            <span class="fr-hint-text">Utilise les paramètres système</span>
                                        </label>
                                        <div class="fr-radio-rich__pictogram">
                                            <svg aria-hidden="true" class="fr-artwork" viewBox="0 0 80 80" width="80px" height="80px">
                                                <use class="fr-artwork-decorative" href="{{ asset('dsfr/artwork/pictograms/system/system.svg') }}#artwork-decorative"></use>
                                                <use class="fr-artwork-minor" href="{{ asset('dsfr/artwork/pictograms/system/system.svg') }}#artwork-minor"></use>
                                                <use class="fr-artwork-major" href="{{ asset('dsfr/artwork/pictograms/system/system.svg') }}#artwork-major"></use>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</dialog>

<!-- SVG Icons for theme options -->
<svg aria-hidden="true" style="display: none;">
    <symbol id="artwork-light-theme" viewBox="0 0 80 80">
        <circle cx="40" cy="40" r="25" fill="#000091"/>
        <g fill="#e3e3fd">
            <circle cx="40" cy="15" r="3"/>
            <circle cx="40" cy="65" r="3"/>
            <circle cx="15" cy="40" r="3"/>
            <circle cx="65" cy="40" r="3"/>
            <circle cx="23.5" cy="23.5" r="3"/>
            <circle cx="56.5" cy="56.5" r="3"/>
            <circle cx="23.5" cy="56.5" r="3"/>
            <circle cx="56.5" cy="23.5" r="3"/>
        </g>
    </symbol>
    <symbol id="artwork-dark-theme" viewBox="0 0 80 80">
        <path d="M50 15c-2.8 0-5.4.5-7.9 1.4C52.9 19.8 60 30.1 60 42c0 11.9-7.1 22.2-17.9 25.6 2.5.9 5.1 1.4 7.9 1.4 13.8 0 25-11.2 25-25S63.8 15 50 15z" fill="#000091"/>
    </symbol>
    <symbol id="artwork-system-theme" viewBox="0 0 80 80">
        <rect x="20" y="15" width="40" height="35" rx="2" fill="none" stroke="#000091" stroke-width="2"/>
        <rect x="20" y="50" width="40" height="2" fill="#000091"/>
        <circle cx="40" cy="57" r="2" fill="#000091"/>
        <path d="M36 60h8v5h-8z" fill="#000091"/>
        <rect x="30" y="65" width="20" height="2" fill="#000091"/>
    </symbol>
</svg>
