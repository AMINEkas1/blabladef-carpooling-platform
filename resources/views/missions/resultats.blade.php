<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">
            Résultats de l'import des missions
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto">

            <!-- Boutons -->
            <div class="flex justify-between items-center mb-6">

                <a href="{{ route('missions.import') }}"
                   style="padding: 10px 20px; background: #333; color: white; text-decoration: none; border-radius: 5px;">
                    Retour à l'import
                </a>

                <a href="{{ route('regroupements.index', ['rayon' => 15, 'marge_heure' => 2]) }}"
                   style="padding: 10px 20px; background: #000091; color: white; text-decoration: none; border-radius: 5px;">
                    Voir les regroupements
                </a>

            </div>

            <!-- Résumé -->
            <div class="bg-green-100 border border-green-400 text-green-800 p-4 rounded mb-6">
                ✅ {{ $total }} missions importées
            </div>

            <!-- Liste -->
            @foreach($resultats as $res)
                <div class="mission-card bg-gray-100 p-5 rounded mb-4 shadow-sm flex justify-between items-start border-l-4 {{ $res['commune_trouvee'] ? 'border-green-500' : 'border-red-500' }}"
                     data-id="{{ $res['numero'] }}">

                    <div>
                        <p class="flex items-center gap-2">
                            <strong>Mission n°{{ $res['numero'] }}</strong>
                            @if(!$res['commune_trouvee'])
                                <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded"></span>
                            @else
                                <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded"></span>
                            @endif
                        </p>

                        <p class="text-gray-700">Destination : {{ $res['destination'] ?: 'Non spécifiée' }}</p>

                        <p class="text-sm text-gray-600 mt-2">
                            Aller :
                            {{ $res['date_aller'] 
                                ? \Carbon\Carbon::parse($res['date_aller'])->format('d/m/Y H:i') 
                                : 'Non définie' }}
                            | Retour :
                            {{ $res['date_retour'] 
                                ? \Carbon\Carbon::parse($res['date_retour'])->format('d/m/Y H:i') 
                                : 'Non définie' }}
                        </p>
                    </div>

                    <div>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" class="checkbox-vu w-5 h-5">
                            <span class="text-sm text-gray-600">Vu</span>
                        </label>
                    </div>

                </div>
            @endforeach

        </div>
    </div>

    <script>
        const checkboxes = document.querySelectorAll('.checkbox-vu');

        checkboxes.forEach(cb => {
            const card = cb.closest('.mission-card');
            const id = card.dataset.id;

            if (localStorage.getItem('mission_' + id) === 'true') {
                cb.checked = true;
                card.style.opacity = "0.5";
            }

            cb.addEventListener('change', () => {
                localStorage.setItem('mission_' + id, cb.checked);
                card.style.opacity = cb.checked ? "0.5" : "1";
            });
        });
    </script>
</x-app-layout>