<!-- Page Messagerie -->

<x-app-layout>
    <x-slot name="header">
        <h1 class="fr-h2">
            {{ __('Messagerie') }}
        </h1>
    </x-slot>

    <div class="fr-container fr-my-6w">
        <div class="fr-grid-row">
            <div class="fr-col-12">
                <div class="fr-card fr-card--shadow fr-p-4w">
                    <div class="fr-card__body">
                        <div class="fr-card__content">
                            @if(count($messages) > 0)
                                @foreach($messages as $index => $message)
                                    <div class="fr-card fr-card--bordered fr-mb-3w">
                                        <div class="fr-card__body">
                                            <div class="fr-card__content">
                                                <div class="fr-grid-row fr-grid-row--gutters fr-grid-row--middle">
                                                    <div class="fr-col">
                                                        <h3 class="fr-text--md fr-mb-1w">{{ $message['subject'] }}</h3>
                                                        <p class="fr-text--sm fr-text-mention--grey">{{ $message['body'] }}</p>
                                                        <p class="fr-text--sm fr-text-mention--grey fr-mt-1w">
                                                            {{ \Carbon\Carbon::parse($message['timestamp'])->diffForHumans() }}
                                                        </p>
                                                    </div>
                                                    <div class="fr-col-auto">
                                                        <form method="POST" action="{{ route('messages.destroy', $index) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="fr-btn fr-btn--secondary fr-btn--sm fr-icon-delete-line">
                                                                Supprimer
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="fr-text--sm fr-text-mention--grey">Aucun message</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
