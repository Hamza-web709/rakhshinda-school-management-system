@props(['value'])
@php
    $label = str_replace('_', ' ', (string) $value);
    $class = 'badge-' . strtolower(str_replace([' ', '_'], '-', (string) $value));
@endphp
<span {{ $attributes->merge(['class' => "badge {$class} text-capitalize px-3 py-2"]) }}>{{ $label ?: 'N/A' }}</span>