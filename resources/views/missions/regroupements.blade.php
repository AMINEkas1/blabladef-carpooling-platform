<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Optimisation des Équipages Complets
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow-md mb-8 border border-gray-100">
                <form method="GET" action="{{ route('regroupements.index') }}" class="flex flex-col md:flex-row items-center gap-8">

                    <div class="flex-1 w-full">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Rayon de proximité max : <span id="rayon_val" class="text-blue-600 font-bold text-lg">{{ $rayon }} km</span>
                        </label>
                        <input type="range" name="rayon" min="1" max="100" value="{{ $rayon }}"
                               oninput="document.getElementById('rayon_val').innerText = this.value + ' km'"
                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        <div class="flex justify-between text-xs text-gray-400 mt-1 px-1">
                            <span>1 km</span>
                            <span>100 km</span>
                        </div>
                    </div>

                    <div class="flex-1 w-full">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Marge horaire max : <span id="marge_val" class="text-blue-600 font-bold text-lg">{{ $margeHeure }} h</span>
                        </label>
                        <input type="range" name="marge_heure" min="1" max="48" value="{{ $margeHeure }}"
                               oninput="document.getElementById('marge_val').innerText = this.value + ' h'"
                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        <div class="flex justify-between text-xs text-gray-400 mt-1 px-1">
                            <span>1 h</span>
                            <span>48 h</span>
                        </div>
                    </div>

                    <div class="w-full md:w-auto flex justify-end mt-4 md:mt-0">
                        <button type="submit" class="w-full md:w-auto bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition font-semibold shadow focus:ring-4 focus:ring-blue-300">
                            Calculer les équipages
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-6 flex items-center gap-2 border-b pb-3">
                    🚗 Propositions de Covoiturages Complets
                </h3>

                @if(count($propositions) > 0)
                    <div class="space-y-6">
                        @foreach($propositions as $index => $groupe)
                            <div class="border border-blue-200 rounded-xl p-5 bg-blue-50/50 hover:bg-blue-50 transition">
                                <div class="flex justify-between items-center mb-4 border-b border-blue-100 pb-3">
                                    <span class="bg-blue-600 text-white px-4 py-1.5 rounded-full text-sm font-bold shadow-sm">
                                        Équipage potentiel #{{ $index + 1 }}
                                    </span>
                                    <span class="text-blue-800 font-semibold flex items-center gap-1">
                                        📋 {{ count($groupe) }} missions groupées
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($groupe as $m)
                                        <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition">
                                            <p class="font-bold text-gray-800 text-lg">Mission n°{{ $m->numero_mission }}</p>
                                            <p class="text-sm text-gray-600 mt-1 truncate" title="{{ $m->destination_brute }}">{{ $m->destination_brute }}</p>
                                            <div class="mt-4 pt-3 border-t border-gray-100 text-sm text-gray-700 grid grid-cols-2 gap-2">
                                                <div class="bg-gray-50 p-2 rounded">
                                                    <span class="block text-xs text-gray-500 uppercase font-bold">Départ</span>
                                                    {{ \Carbon\Carbon::parse($m->date_aller)->format('d/m à H:i') }}
                                                </div>
                                                <div class="bg-gray-50 p-2 rounded">
                                                    <span class="block text-xs text-gray-500 uppercase font-bold">Retour</span>
                                                    {{ \Carbon\Carbon::parse($m->date_retour)->format('d/m à H:i') }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-16 border-2 border-dashed border-gray-200 rounded-xl bg-gray-50">
                        <div class="text-4xl mb-3">📭</div>
                        <p class="text-gray-600 font-medium text-lg">Aucun équipage ne peut être formé avec ces critères.</p>
                        <p class="text-sm text-gray-500 mt-2">Essayez d'augmenter légèrement la marge horaire ou le rayon.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
