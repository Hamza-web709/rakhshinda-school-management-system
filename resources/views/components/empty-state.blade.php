@props(['title' => 'No records found', 'message' => 'Try changing filters or add a new record.'])
<div class="ss-empty-state">
    <i class="bi bi-inbox"></i>
    <h2>{{ $title }}</h2>
    <p>{{ $message }}</p>
</div>
