<header role="banner" class="fr-header">
    <div class="fr-header__body">
        <div class="fr-container">
            <div class="fr-header__body-row">
                <div class="fr-header__brand fr-enlarge-link">
                    <div class="fr-header__brand-top">
                        <div class="fr-header__logo">
                            <a href="{{ route('dashboard') }}" title="Accueil - Blabladef">
                                <x-application-logo class="block h-9 w-auto" />
                            </a>
                        </div>
                        <div class="fr-header__navbar">
                            <button class="fr-btn--menu fr-btn" 
                                    data-fr-opened="false" 
                                    aria-controls="modal-menu" 
                                    aria-haspopup="menu" 
                                    id="fr-btn-menu-mobile"
                                    title="Menu"
                                    @click="open = ! open">
                                Menu
                            </button>
                        </div>
                    </div>
                    <div class="fr-header__service">
                        <a href="{{ route('dashboard') }}" title="Accueil - Blabladef">
                            <p class="fr-header__service-title">Blabladef</p>
                        </a>
                        <p class="fr-header__service-tagline">Covoiturage de la Défense</p>
                    </div>
                </div>
                <div class="fr-header__tools">
                    <div class="fr-header__tools-links">
                        <ul class="fr-btns-group">
                            <li>
                                <button class="fr-btn fr-icon-theme-fill" 
                                        aria-controls="fr-theme-modal" 
                                        data-fr-opened="false"
                                        title="Paramètres d'affichage">
                                    Paramètres d'affichage
                                </button>
                            </li>
                            <li>
                                <x-dropdown width="48">
                                    <x-slot name="trigger">
                                        <button class="fr-btn fr-btn--tertiary-no-outline">
                                            <span>{{ Auth::user()->firstname }} {{ Auth::user()->name }}</span>
                                            <i class="bi bi-chevron-down"></i>
                                        </button>
                                    </x-slot>

                                    <x-slot name="content">
                                        <x-dropdown-link :href="route('profile.edit')">
                                            {{ __('Profil') }}
                                        </x-dropdown-link>

                                        <!-- Authentication -->
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <x-dropdown-link :href="route('logout')"
                                                    onclick="event.preventDefault();
                                                                this.closest('form').submit();">
                                                {{ __('Déconnexion') }}
                                            </x-dropdown-link>
                                        </form>
                                    </x-slot>
                                </x-dropdown>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="fr-header__menu fr-modal" id="modal-menu" aria-labelledby="fr-btn-menu-mobile">
        <div class="fr-container">
            <button class="fr-btn--close fr-btn" aria-controls="modal-menu" title="Fermer">
                Fermer
            </button>
            <div class="fr-header__menu-links"></div>
            <nav class="fr-nav" id="navigation" role="navigation" aria-label="Menu principal">
                <ul class="fr-nav__list">
                    <li class="fr-nav__item">
                        <a class="fr-nav__link" href="{{ route('dashboard') }}" target="_self" 
                           {{ request()->routeIs('dashboard') || request()->routeIs('dashboard.search') ? 'aria-current=page' : '' }}>
                            {{ __('Recherche') }}
                        </a>
                        <li class="fr-nav__item">
                             <a class="fr-nav__link" href="{{ route('missions.import') }}" target="_self"
                            {{ request()->routeIs('import.*') ? 'aria-current=page' : '' }}>
                             {{ __('Importer') }}
                         </a>
                        </li>
                    </li>
                    <li class="fr-nav__item">
                        <a class="fr-nav__link" href="{{ route('trajets.create') }}" target="_self"
                           {{ request()->routeIs('trajets.create') ? 'aria-current=page' : '' }}>
                            {{ __('Publication') }}
                        </a>
                    </li>
                    <li class="fr-nav__item">
                        <a class="fr-nav__link" href="{{ route('trajets.vosTrajets') }}" target="_self"
                           {{ request()->routeIs('trajets.vosTrajets') ? 'aria-current=page' : '' }}>
                            {{ __('Vos trajets') }}
                        </a>
                    </li>
                    <li class="fr-nav__item">
                        <a class="fr-nav__link" href="{{ route('import.show') }}" target="_self"
                           {{ request()->routeIs('import.show') || request()->routeIs('import.store') ? 'aria-current=page' : '' }}>
                            {{ __('Import') }}
                        </a>
                    </li>
                    <li class="fr-nav__item">
                        <a class="fr-nav__link" href="{{ route('messages.index') }}" target="_self"
                           {{ request()->routeIs('messages.index') ? 'aria-current=page' : '' }}>
                            {{ __('Messagerie') }}
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</header>
