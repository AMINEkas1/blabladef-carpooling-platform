<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Importer les Missions
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">

                @if($errors->any())
                    <div style="color: red; margin-bottom: 20px;">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('missions.store') }}" method="POST"
                      enctype="multipart/form-data" id="import-form">
                    @csrf
                    <input type="file" name="file" id="file-input"
                           style="display:none" accept=".csv,.xlsx,.xls">

                    {{-- Zone de dépôt --}}
                    <div id="drop-zone" onclick="document.getElementById('file-input').click()"
                         style="border: 2px dashed #cbd5e1; border-radius: 12px; padding: 3rem 2rem;
                                text-align: center; cursor: pointer; transition: all 0.2s;
                                background: #fff;">
                        <div style="width: 52px; height: 52px; margin: 0 auto 1rem;
                                    background: #eff6ff; border-radius: 50%;
                                    display: flex; align-items: center; justify-content: center;">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
                                 stroke="#3b82f6" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                        </div>
                        <p style="font-size: 15px; font-weight: 600; color: #1e293b; margin: 0 0 6px;">
                            Déposez votre fichier ici
                        </p>
                        <p style="font-size: 13px; color: #64748b; margin: 0 0 1.25rem;">
                            CSV, XLS ou XLSX — max 10 Mo
                        </p>
                        <span style="font-size: 13px; padding: 8px 20px; border: 1px solid #cbd5e1;
                                     border-radius: 8px; color: #374151; background: #f9fafb;">
                            Parcourir les fichiers
                        </span>
                    </div>

                    {{-- Aperçu du fichier sélectionné --}}
                    <div id="file-preview" style="display:none; margin-top: 1rem;
                         border: 1px solid #e2e8f0; border-radius: 10px; padding: 1rem 1.25rem;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 38px; height: 38px; background: #f0fdf4;
                                        border-radius: 8px; display: flex; align-items: center;
                                        justify-content: center; flex-shrink: 0;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                     stroke="#22c55e" stroke-width="2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <p id="file-name" style="font-size: 14px; font-weight: 500;
                                   color: #1e293b; margin: 0; overflow: hidden;
                                   text-overflow: ellipsis; white-space: nowrap;"></p>
                                <p id="file-size" style="font-size: 12px; color: #64748b; margin: 0;"></p>
                            </div>
                            <button type="button" onclick="clearFile()"
                                    style="background: none; border: none; cursor: pointer;
                                           color: #94a3b8; font-size: 20px; line-height: 1; padding: 4px;">
                                &times;
                            </button>
                        </div>
                    </div>

                    {{-- Bouton submit --}}
                    <button type="submit" id="submit-btn" disabled
                            style="width: 100%; margin-top: 1.25rem; padding: 12px;
                                   font-size: 15px; font-weight: 600; border-radius: 8px;
                                   background: #000091; color: white; border: none;
                                   cursor: not-allowed; opacity: 0.4; transition: opacity 0.2s;">
                        Analyser et Importer
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const zone    = document.getElementById('drop-zone');
        const input   = document.getElementById('file-input');
        const preview = document.getElementById('file-preview');
        const btn     = document.getElementById('submit-btn');

        function showFile(file) {
            document.getElementById('file-name').textContent = file.name;
            document.getElementById('file-size').textContent = (file.size / 1024).toFixed(0) + ' Ko';
            preview.style.display = 'block';
            btn.disabled = false;
            btn.style.opacity = '1';
            btn.style.cursor = 'pointer';
            zone.style.borderColor = '#3b82f6';
            zone.style.background  = '#eff6ff';
        }

        function clearFile() {
            input.value = '';
            preview.style.display = 'none';
            btn.disabled = true;
            btn.style.opacity = '0.4';
            btn.style.cursor  = 'not-allowed';
            zone.style.borderColor = '#cbd5e1';
            zone.style.background  = '#fff';
        }

        input.addEventListener('change', () => {
            if (input.files[0]) showFile(input.files[0]);
        });

        zone.addEventListener('dragover', e => {
            e.preventDefault();
            zone.style.borderColor = '#3b82f6';
            zone.style.background  = '#eff6ff';
        });

        zone.addEventListener('dragleave', () => {
            if (!input.files[0]) {
                zone.style.borderColor = '#cbd5e1';
                zone.style.background  = '#fff';
            }
        });

        zone.addEventListener('drop', e => {
            e.preventDefault();
            const file = e.dataTransfer.files[0];
            if (file) {
                // Transfère le fichier dans l'input natif
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
                showFile(file);
            }
        });
    </script>
</x-app-layout>