<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Importer les Missions
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div style="color: green; margin-bottom: 20px;">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div style="color: red; margin-bottom: 20px;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('missions.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <label>Fichier (CSV ou Excel) :</label><br><br>

                    <input type="file" name="file" required accept=".csv,.xlsx,.xls"><br><br>

                    <button type="submit"
                        style="padding: 10px 20px; background: #000091; color: white;">
                        Analyser et Importer
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>