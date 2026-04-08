<!-- Alertes -->
@if (Session::has('success') || Session::has('error') || Session::has('info') || Session::has('warning'))
    @php
        $alertTypes = ['success', 'error', 'info', 'warning'];
    @endphp
    <div class="fr-container fr-my-2w">
        @foreach ($alertTypes as $type)
            @if (Session::has($type))
                <div class="fr-alert fr-alert--{{ $type }}" role="alert">
                    <p>{{ Session::get($type) }}</p>
                </div>
            @endif
        @endforeach
    </div>
@endif
