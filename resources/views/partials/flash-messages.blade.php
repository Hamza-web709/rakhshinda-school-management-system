@if(session('success'))
    <div class="alert ss-alert ss-alert-success" role="alert"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert ss-alert ss-alert-danger" role="alert"><i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="alert ss-alert ss-alert-danger" role="alert"><i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}</div>
@endif
