<x-guest-layout>
    <h1 class="fr-h3 fr-text--center">
        {{ __('Register') }}
    </h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        
        <!-- First Name -->
        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="firstname" :value="__('Prénom')" />
            <x-text-input id="firstname" type="text" name="firstname"
                :value="old('firstname')" required autofocus autocomplete="firstname" />
            <x-input-error :messages="$errors->get('firstname')" class="fr-mt-1w" />
        </div>

        <!-- Name -->
        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="name" :value="__('Nom')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')"
                required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="fr-mt-1w" />
        </div>

        <!-- Email Address -->
        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')"
                required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="fr-mt-1w" />
        </div>

        <!-- NID -->
        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="nid" :value="__('NID')" />
            <x-text-input id="nid" type="text" name="nid" :value="old('nid')" required
                autocomplete="nid" />
            <x-input-error :messages="$errors->get('nid')" class="fr-mt-1w" />
        </div>

        <!-- Unite -->
        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="unite" :value="__('Unité')" />
            <x-text-input id="unite" type="text" name="unite" :value="old('unite')" />
            <x-input-error :messages="$errors->get('unite')" class="fr-mt-1w" />
        </div>

        <!-- Numero de Poste -->
        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="numero_de_poste">Numéro de poste<small> ex : 862 000 00 00</small></x-input-label>
            <x-text-input id="numero_de_poste" type="text" name="numero_de_poste"
                :value="old('numero_de_poste', '862')" />
            <x-input-error :messages="$errors->get('numero_de_poste')" class="fr-mt-1w" />
        </div>

        <!-- Numero de Telephone -->
        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="numero_de_telephone" :value="__('Numéro de téléphone')" />
            <x-text-input id="numero_de_telephone" type="text"
                name="numero_de_telephone" :value="old('numero_de_telephone')" />
            <x-input-error :messages="$errors->get('numero_de_telephone')" class="fr-mt-1w" />
        </div>

        <!-- Commune -->
        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="nom_code_commune" :value="__('Commune de préférence')" />
            <x-text-input id="nom_code_commune" type="text" name="nom_code_commune"
                list="communes" :value="old('nom_code_commune')" required />
            <datalist id="communes">
                @foreach($communes as $commune)
                    <option value="{{ $commune->nom_de_la_commune }} ({{ $commune->code_postal }})"
                        data-id="{{ $commune->code_commune_insee }}"></option>
                @endforeach
            </datalist>
            <x-input-error :messages="$errors->get('nom_code_commune')" class="fr-mt-1w" />
        </div>

        <!-- Base Militaire -->
        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="nom_de_la_base" :value="__('Base militaire de préférence')" />
            <x-text-input id="nom_de_la_base" type="text" name="nom_de_la_base"
                list="basesMilitaires" :value="old('nom_de_la_base')" required />
            <datalist id="basesMilitaires">
                @foreach($basesMilitaires as $baseMilitaire)
                    <option value="{{ $baseMilitaire->nom_de_la_base }}" data-id="{{ $baseMilitaire->id_base_militaire }}">
                    </option>
                @endforeach
            </datalist>
            <x-input-error :messages="$errors->get('nom_de_la_base')" class="fr-mt-1w" />
        </div>

        <!-- Password -->
        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="password" :value="__('Mot de passe')" />
            <x-text-input id="password" type="password" name="password" required
                autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="fr-mt-1w" />
        </div>

        <!-- Confirm Password -->
        <div class="fr-input-group fr-mt-2w">
            <x-input-label for="password_confirmation" :value="__('Confirmation du mot de passe')" />
            <x-text-input id="password_confirmation" type="password"
                name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="fr-mt-1w" />
        </div>

        <div class="fr-grid-row fr-grid-row--gutters fr-grid-row--middle fr-mt-4w">
            <div class="fr-col-12 fr-col-md-6">
                <a class="fr-link" href="{{ route('login') }}">
                    {{ __('Se connecter') }}
                </a>
            </div>
            <div class="fr-col-12 fr-col-md-6 fr-text--right">
                <x-primary-button>
                    {{ __('Créer un compte') }}
                </x-primary-button>
            </div>
        </div>
    </form>
</x-guest-layout>