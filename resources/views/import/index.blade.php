<x-app-layout>
    <x-slot name="header">
        <h1 class="fr-h2">
            {{ __('Importer un fichier Excel') }}
        </h1>
    </x-slot>

    <div class="fr-container fr-my-6w">
        <div class="fr-grid-row fr-grid-row--center">
            <div class="fr-col-12 fr-col-md-10 fr-col-lg-8">
            @if (session('success'))
                <div class="fr-alert fr-alert--success fr-mb-3w" role="status">
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            @if ($errors->any())
                <div class="fr-alert fr-alert--error fr-mb-3w" role="alert">
                    <p>Le fichier n'a pas pu être importé :</p>
                    <ul class="fr-mt-1w">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

                <div class="fr-card fr-card--shadow fr-p-4w">
                    <form action="{{ route('missions.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div id="drop-zone" class="fr-upload-group" role="group" aria-labelledby="file-input-label">
                            <label class="fr-label" id="file-input-label" for="file-input">
                                Sélectionnez un fichier
                                <span class="fr-hint-text">XLSX, XLS ou CSV, taille maximale 10 Mo. Glissez-déposez possible dans cette zone.</span>
                            </label>

                            <input class="fr-upload" type="file" name="file" id="file-input" accept=".xlsx, .xls, .csv">

                            <div id="file-info" class="fr-alert fr-alert--info fr-mt-2w" role="status" hidden>
                                <p>
                                    Fichier sélectionné :
                                    <strong id="file-name"></strong>
                                </p>
                            </div>
                        </div>

                        <div class="fr-btns-group fr-btns-group--right fr-mt-3w">
                            <button type="submit" class="fr-btn">
                                Analyser et Importer
                            </button>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file-input');
        const fileInfo = document.getElementById('file-info');
        const fileName = document.getElementById('file-name');

        // Changement de style au survol (dragover)
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('fr-highlight');
        });

        // Retour au style normal si on quitte la zone (dragleave) ou si on lâche (drop)
        ['dragleave', 'drop'].forEach(evt => {
            dropZone.addEventListener(evt, () => {
                dropZone.classList.remove('fr-highlight');
            });
        });

        // Afficher le nom du fichier quand il est sélectionné
        fileInput.addEventListener('change', (e) => {
            if (fileInput.files.length > 0) {
                const name = fileInput.files[0].name;
                fileName.textContent = name;
                fileInfo.hidden = false;
            } else {
                fileInfo.hidden = true;
            }
        });
    </script>
</x-app-layout>