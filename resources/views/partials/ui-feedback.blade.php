@php
    $flashMessages = [];
    $flashConfig = [
        'success' => ['type' => 'success', 'title' => 'Success', 'icon' => 'bi-check-circle-fill'],
        'error' => ['type' => 'error', 'title' => 'Error', 'icon' => 'bi-x-circle-fill'],
        'warning' => ['type' => 'warning', 'title' => 'Warning', 'icon' => 'bi-exclamation-triangle-fill'],
        'info' => ['type' => 'info', 'title' => 'Info', 'icon' => 'bi-info-circle-fill'],
        'status' => ['type' => 'success', 'title' => 'Success', 'icon' => 'bi-check-circle-fill'],
        'message' => ['type' => 'info', 'title' => 'Info', 'icon' => 'bi-info-circle-fill'],
    ];

    foreach ($flashConfig as $key => $config) {
        if (session()->has($key)) {
            $flashMessages[] = $config + ['message' => session($key)];
        }
    }

    if ($errors->any()) {
        $flashMessages[] = [
            'type' => 'error',
            'title' => 'Validation Error',
            'icon' => 'bi-x-circle-fill',
            'message' => 'Please fix the highlighted fields and try again.',
        ];
    }
@endphp

<div class="ss-loading-overlay" data-loading-overlay aria-hidden="true">
    <div class="ss-loading-card" role="status" aria-live="polite">
        <div class="ss-loading-spinner" aria-hidden="true">
            <span></span>
        </div>
        <div>
            <strong data-loading-message>Processing your request...</strong>
            <small>Please wait, this may take a few seconds.</small>
        </div>
    </div>
</div>

<div class="ss-toast-container" data-toast-container aria-live="polite" aria-atomic="true">
    @foreach($flashMessages as $toast)
        <div class="ss-toast ss-toast-{{ $toast['type'] }}" data-ss-toast role="alert">
            <div class="ss-toast-icon"><i class="bi {{ $toast['icon'] }}"></i></div>
            <div class="ss-toast-body">
                <strong>{{ $toast['title'] }}</strong>
                <span>{{ $toast['message'] }}</span>
            </div>
            <button class="ss-toast-close" type="button" data-ss-toast-close aria-label="Close notification">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endforeach
</div>
