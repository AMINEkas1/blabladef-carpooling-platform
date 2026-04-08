<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Optimisation des Équipages Complets
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm mb-6">
                <form method="GET" action="{{ route('regroupements.index') }}" class="flex flex-wrap items-end gap-6">
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-medium text-gray-700">Rayon de proximité : <span class="text-blue-600 font-bold">{{ $rayon }} km</span></label>
                        <input type="range" name="rayon" min="1" max="100" value="{{ $rayon }}" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                    </div>

                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-medium text-gray-700">Marge horaire : <span class="text-blue-600 font-bold">{{ $margeHeure }} h</span></label>
                        <input type="range" name="marge_heure" min="1" max="168" value="{{ $margeHeure }}" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                        Calculer les équipages
                    </button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                    🚗 Propositions de Covoiturages Complets
                </h3>

                @if(count($propositions) > 0)
                    <div class="space-y-6">
                        @foreach($propositions as $index => $groupe)
                            <div class="border-2 border-blue-100 rounded-xl p-4 bg-blue-50">
                                <div class="flex justify-between items-center mb-3">
                                    <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-bold">
                                        Équipage potentiel #{{ $index + 1 }}
                                    </span>
                                    <span class="text-blue-800 font-semibold">{{ count($groupe) }} missions groupées</span>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($groupe as $m)
                                        <div class="bg-white p-3 rounded shadow-sm border border-gray-200">
                                            <p class="font-bold text-gray-800">Mission n°{{ $m->numero_mission }}</p>
                                            <p class="text-sm text-gray-600">{{ $m->destination_brute }}</p>
                                            <div class="mt-2 text-xs text-gray-500">
                                                <p>📅 Aller : {{ \Carbon\Carbon::parse($m->date_aller)->format('d/m H:i') }}</p>
                                                <p>📅 Retour : {{ \Carbon\Carbon::parse($m->date_retour)->format('d/m H:i') }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 border-2 border-dashed border-gray-300 rounded-xl">
                        <p class="text-gray-500 italic">Aucune mission ne peut être groupée sur l'aller-retour avec les réglages actuels.</p>
                        <p class="text-sm text-gray-400 mt-2">Essayez d'augmenter le rayon ou la marge horaire.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>