@props(['icon' => 'bi bi-graph-up', 'label', 'value', 'hint' => null, 'accent' => ''])
<div class="ss-stat-card h-100" data-aos="fade-up">
    <div class="d-flex align-items-start justify-content-between gap-3">
        <div>
            <p>{{ $label }}</p>
            <strong>{{ $value }}</strong>
            @if($hint)<small>{{ $hint }}</small>@endif
        </div>
        <div class="ss-stat-icon" style="{{ $accent }}"><i class="{{ $icon }}"></i></div>
    </div>
</div>
