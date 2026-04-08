<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rechercher un trajet par rayon') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('recherche.index') }}" method="GET" style="margin-bottom: 30px; padding: 20px; border: 1px solid #ccc; border-radius: 8px;">

                    <label for="commune_id">Lieu de départ :</label>
                    <select name="commune_id" id="commune_id" required style="width: 300px;">
                        <option value="">Sélectionnez une ville...</option>
                        @foreach($communes as $commune)
                            <option value="{{ $commune->id }}" {{ request('commune_id') == $commune->id ? 'selected' : '' }}>
                                {{ $commune->nom_de_la_commune }} ({{ $commune->code_postal }})
                            </option>
                        @endforeach
                    </select>

                    <label for="rayon" style="margin-left: 20px;">Rayon :</label>
                    <select name="rayon" id="rayon" required>
                        <option value="5" {{ request('rayon') == 5 ? 'selected' : '' }}>5 km</option>
                        <option value="10" {{ request('rayon') == 10 ? 'selected' : '' }}>10 km</option>
                        <option value="20" {{ request('rayon') == 20 ? 'selected' : '' }}>20 km</option>
                        <option value="50" {{ request('rayon') == 50 ? 'selected' : '' }}>50 km</option>
                    </select>

                    <button type="submit" style="margin-left: 20px; padding: 5px 15px; background-color: #3b82f6; color: white; border-radius: 5px;">Chercher</button>
                </form>

                <h3 style="font-size: 1.2rem; font-weight: bold; margin-bottom: 15px;">Résultats de la recherche :</h3>

                @if(isset($trajets) && $trajets->count() > 0)
                    <ul>
                        @foreach($trajets as $trajet)
                            <li style="margin-bottom: 15px; padding: 10px; border-bottom: 1px solid #eee;">
                                <strong>Départ :</strong> {{ $trajet->commune->nom_de_la_commune }}
                                <br>
                                <strong>Distance du point de recherche :</strong> <span style="color: #eab308; font-weight: bold;">{{ round($trajet->distance, 1) }} km</span>
                                <br>
                                <strong>Date :</strong> {{ $trajet->date_depart }} à {{ $trajet->heure_depart }}
                            </li>
                        @endforeach
                    </ul>
                @elseif(request()->has('commune_id'))
                    <p style="color: red;">Aucun trajet trouvé dans ce rayon, essayez d'élargir la zone !</p>
                @else
                    <p>Sélectionnez une ville et un rayon pour voir les trajets disponibles.</p>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
