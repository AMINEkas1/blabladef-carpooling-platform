<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Suggestions de Covoiturage - BA 705') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 shadow-sm sm:rounded-lg">

                <div class="mb-10 p-6 bg-blue-50 border-l-4 border-blue-600 rounded">
                    <h3 class="text-lg font-bold mb-4 text-blue-900">⚙️ Paramètres de suggestion</h3>
                    <form id="algo-form" action="{{ route('regroupements.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block font-medium text-sm text-gray-700">
                                Rayon de recherche (Destinations) : <span id="radius-val" class="font-bold text-blue-600">{{ request('rayon', 15) }}</span> km
                            </label>
                            <input type="range" name="rayon" min="0" max="100" value="{{ request('rayon', 15) }}" step="5"
                                   class="w-full h-2 bg-blue-200 rounded-lg appearance-none cursor-pointer mt-2"
                                   oninput="document.getElementById('radius-val').innerText = this.value">
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700">
                                Marge horaire (Tolérance) : <span id="time-val" class="font-bold text-blue-600">{{ request('marge_heure', 2) }}</span> h
                            </label>
                            <input type="range" name="marge_heure" min="0" max="24" value="{{ request('marge_heure', 2) }}" step="0.5"
                                   class="w-full h-2 bg-blue-200 rounded-lg appearance-none cursor-pointer mt-2"
                                   oninput="document.getElementById('time-val').innerText = this.value">
                        </div>
                    </form>
                </div>

                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <button onclick="switchTab('aller')" id="tab-aller" class="border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                             Trajets ALLER (Départ Base)
                        </button>
                        <button onclick="switchTab('retour')" id="tab-retour" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                             Trajets RETOUR (Vers Base)
                        </button>
                    </nav>
                </div>

                <div class="mt-8">
                    <div id="content-aller">
                        @if(request()->has('rayon'))
                            <p class="text-sm text-gray-500 mb-6"> Analyse effectuée sur {{ $totalAller ?? 0 }} missions Aller.</p>

                            <h4 class="text-xl font-bold mb-4 text-green-700"> {{ count($opportunitesAller ?? []) }} opportunités de covoiturage trouvées</h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                                @foreach($opportunitesAller ?? [] as $index => $grappe)
                                    <div class="border border-green-200 bg-white rounded-lg shadow-sm overflow-hidden">
                                        <div class="bg-green-50 p-4 border-b border-green-100 flex justify-between items-center">
                                            <h5 class="font-bold text-lg text-green-900">Opportunité n°{{ $loop->iteration }}</h5>
                                            <span class="bg-green-200 text-green-800 text-xs font-bold px-3 py-1 rounded-full">
                                                {{ count($grappe) }} personnes
                                            </span>
                                        </div>

                                        <div class="p-4">
                                            <p class="text-sm font-bold text-gray-500 mb-3 uppercase tracking-wider">Missions pouvant voyager ensemble :</p>
                                            <div class="space-y-3">
                                                @foreach($grappe as $mission)
                                                    <div class="border border-gray-200 bg-gray-50 p-3 rounded flex justify-between items-center">
                                                        <div>
                                                            <strong>Miss. {{ $mission->numero_mission }}</strong><br>
                                                            <span class="text-sm text-gray-600">📍 {{ $mission->destination_brute }}</span><br>
                                                            <span class="text-sm text-green-700 font-semibold">🕒 {{ \Carbon\Carbon::parse($mission->date_aller)->format('d/m/Y H:i') }}</span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="mt-4 text-center">
                                                <button class="w-full bg-green-600 text-white font-bold py-2 px-4 rounded hover:bg-green-700 transition">
                                                    Proposer un Trajet
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <h4 class="text-lg font-bold mb-4 text-gray-600">🧍 {{ count($isolesAller ?? []) }} missions isolées</h4>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                @foreach($isolesAller ?? [] as $grappe)
                                    @php $mission = $grappe[0]; @endphp
                                    <div class="border border-gray-200 bg-gray-50 p-3 rounded text-sm">
                                        <strong>Miss. {{ $mission->numero_mission }}</strong><br>
                                        <span class="text-gray-500 text-xs truncate block">{{ $mission->destination_brute }}</span>
                                        <span class="text-gray-700">{{ \Carbon\Carbon::parse($mission->date_aller)->format('d/m/Y') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 italic">Cliquez sur "Lancer l'analyse"...</p>
                        @endif
                    </div>

                    <div id="content-retour" class="hidden">
                        @if(request()->has('rayon'))
                            <p class="text-sm text-gray-500 mb-6"> Analyse effectuée sur {{ $totalRetour ?? 0 }} missions Retour.</p>

                            <h4 class="text-xl font-bold mb-4 text-orange-700"> {{ count($opportunitesRetour ?? []) }} opportunités de covoiturage trouvées</h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                                @foreach($opportunitesRetour ?? [] as $index => $grappe)
                                    <div class="border border-orange-200 bg-white rounded-lg shadow-sm overflow-hidden">
                                        <div class="bg-orange-50 p-4 border-b border-orange-100 flex justify-between items-center">
                                            <h5 class="font-bold text-lg text-green-900">Opportunité n°{{ $loop->iteration }}</h5>
                                            <span class="bg-yellow-200 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full">
                                                {{ count($grappe) }} personnes
                                            </span>
                                        </div>

                                        <div class="p-4">
                                            <p class="text-sm font-bold text-gray-500 mb-3 uppercase tracking-wider">Missions pouvant voyager ensemble :</p>
                                            <div class="space-y-3">
                                                @foreach($grappe as $mission)
                                                    <div class="border border-gray-200 bg-gray-50 p-3 rounded flex justify-between items-center">
                                                        <div>
                                                            <strong>Miss. {{ $mission->numero_mission }}</strong><br>
                                                            <span class="text-sm text-gray-600">📍 {{ $mission->destination_brute }}</span><br>
                                                            <span class="text-sm text-orange-700 font-semibold">🕒 {{ \Carbon\Carbon::parse($mission->date_retour)->format('d/m/Y H:i') }}</span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="mt-4 text-center">
                                                <button class="w-full bg-orange-600 text-white font-bold py-2 px-4 rounded hover:bg-orange-700 transition">
                                                    Proposer un Trajet
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <h4 class="text-lg font-bold mb-4 text-gray-600">🧍 {{ count($isolesRetour ?? []) }} missions isolées</h4>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                @foreach($isolesRetour ?? [] as $grappe)
                                    @php $mission = $grappe[0]; @endphp
                                    <div class="border border-gray-200 bg-gray-50 p-3 rounded text-sm">
                                        <strong>Miss. {{ $mission->numero_mission }}</strong><br>
                                        <span class="text-gray-500 text-xs truncate block">{{ $mission->destination_brute }}</span>
                                        <span class="text-gray-700">{{ \Carbon\Carbon::parse($mission->date_retour)->format('d/m/Y') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-10 border-t pt-6">
                    <button type="submit" form="algo-form" class="bg-blue-800 text-white px-6 py-3 rounded shadow hover:bg-blue-900 transition font-bold w-full md:w-auto">
                        Trouver des opportunités de covoiturage
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(type) {
            const aller = document.getElementById('content-aller');
            const retour = document.getElementById('content-retour');
            const tAller = document.getElementById('tab-aller');
            const tRetour = document.getElementById('tab-retour');

            if(type === 'aller') {
                aller.classList.remove('hidden');
                retour.classList.add('hidden');
                tAller.className = "border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm";
                tRetour.className = "border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm";
            } else {
                retour.classList.remove('hidden');
                aller.classList.add('hidden');
                tRetour.className = "border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm";
                tAller.className = "border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm";
            }
        }
    </script>
</x-app-layout>
