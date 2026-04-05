<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">
            Résultats de l'import des missions
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto">

            <!-- Résumé -->
            <div class="bg-green-100 border border-green-400 text-green-800 p-4 rounded mb-6">
                ✅ {{ $total }} missions importées
            </div>

            <!-- Liste -->
            @foreach($resultats as $res)
                <div class="bg-gray-100 p-5 rounded mb-4 shadow-sm">

                    <p><strong>Mission n°{{ $res['numero'] }}</strong></p>

                    <p>📍 Destination : {{ $res['destination'] }}</p>

                    <p>🕒 Date aller :
                        {{ $res['date_aller'] ? \Carbon\Carbon::parse($res['date_aller'])->format('d/m/Y H:i') : 'Non définie' }}
                    </p>

                    <p>
                        Statut :
                        <span class="px-2 py-1 rounded text-white bg-green-600">
                            {{ $res['statut'] }}
                        </span>
                    </p>

                    <div class="mt-2">
                        <a href="#" class="text-blue-600 underline">
                            Voir détails
                        </a>
                    </div>

                </div>
            @endforeach

            <!-- Bouton retour -->
            <div class="mt-6 text-right">
                <a href="{{ route('missions.import') }}"
                   class="bg-gray-800 text-white px-4 py-2 rounded">
                    Retour à l'import
                </a>
            </div>

        </div>
    </div>
</x-app-layout>