@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Admin Management</span>
        <h1 class="page-title mb-1">{{ $title }}</h1>
        <p class="text-muted mb-0">{{ $subtitle ?? '' }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @foreach($extraActions ?? [] as $action)
            <a href="{{ $action['url'] ?? '#' }}" class="btn rgs-btn {{ $action['class'] ?? 'rgs-btn-soft' }}"><i class="bi {{ $action['icon'] ?? 'bi-arrow-right' }} me-1"></i>{{ $action['label'] ?? 'Open' }}</a>
        @endforeach
        @isset($exportRoute)
            <a href="{{ $exportRoute }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-download me-1"></i>Export</a>
        @endisset
        @isset($createRoute)
            <a href="{{ $createRoute }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-plus-lg me-1"></i>{{ $createLabel ?? 'Add New' }}</a>
        @endisset
    </div>
</div>

<div class="ss-table-card rgs-table-card">
    @if(!empty($filters))
        <form class="ss-filter-bar rgs-filter-bar">
            @foreach($filters as $name => $filter)
                <div class="{{ ($filter['type'] ?? '') === 'search' ? 'ss-filter-wide' : '' }}">
                    @if(($filter['type'] ?? '') === 'select')
                        <label class="visually-hidden" for="filter_{{ $name }}">{{ $filter['label'] ?? ucfirst($name) }}</label>
                        <select id="filter_{{ $name }}" name="{{ $name }}" class="form-select">
                            <option value="">{{ $filter['label'] ?? ucfirst($name) }}</option>
                            @foreach(($filter['options'] ?? []) as $value => $label)
                                <option value="{{ $value }}" @selected((string)request($name) === (string)$value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    @else
                        <label class="visually-hidden" for="filter_{{ $name }}">{{ $filter['label'] ?? ucfirst($name) }}</label>
                        <div class="ss-input-icon">
                            <i class="bi bi-search"></i>
                            <input id="filter_{{ $name }}" type="search" name="{{ $name }}" value="{{ request($name) }}" class="form-control" placeholder="{{ $filter['label'] ?? ucfirst($name) }}">
                        </div>
                    @endif
                </div>
            @endforeach
            <button class="btn rgs-btn rgs-btn-primary"><i class="bi bi-funnel me-1"></i>Filter</button>
            <a href="{{ url()->current() }}" class="btn rgs-btn rgs-btn-soft">Reset</a>
        </form>
    @endif

    @if($items->count())
        <div class="table-responsive">
            <table class="table ss-table rgs-table align-middle">
                <thead>
                    <tr>
                        @foreach($columns as $column)
                            <th>{{ $column['label'] }}</th>
                        @endforeach
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            @foreach($columns as $column)
                                @php
                                    $value = data_get($item, $column['key'] ?? '');
                                    $nameLike = $loop->first && in_array($column['key'] ?? '', ['full_name', 'name', 'title', 'student.full_name']);
                                    $avatar = data_get($item, 'photo_url');
                                @endphp
                                <td data-label="{{ $column['label'] ?? '' }}">
                                    @if(($column['type'] ?? '') === 'badge')
                                        <x-status-badge :value="$value" />
                                    @elseif(($column['type'] ?? '') === 'date')
                                        {{ $value ? \Illuminate\Support\Carbon::parse($value)->format('M d, Y') : 'N/A' }}
                                    @elseif(($column['type'] ?? '') === 'currency')
                                        {{ number_format((float) $value) }}
                                    @elseif($nameLike)
                                        <div class="d-flex align-items-center gap-3">
                                            @if($avatar)
                                                <img src="{{ $avatar }}" class="ss-avatar rgs-avatar" alt="{{ $value ?? 'Profile photo' }}">
                                            @else
                                                <span class="ss-avatar rgs-avatar">{{ strtoupper(substr((string) ($value ?? 'R'), 0, 1)) }}</span>
                                            @endif
                                            <div>
                                                <strong>{{ $value ?? 'N/A' }}</strong>
                                                @if(data_get($item, 'email'))
                                                    <small class="d-block text-muted">{{ data_get($item, 'email') }}</small>
                                                @elseif(data_get($item, 'phone'))
                                                    <small class="d-block text-muted">{{ data_get($item, 'phone') }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        {{ $value ?? 'N/A' }}
                                    @endif
                                </td>
                            @endforeach
                            <td class="text-end" data-label="Actions">
                                <div class="ss-action-group rgs-actions">
                                    @if(\Illuminate\Support\Facades\Route::has($routePrefix.'.show'))
                                        <a class="btn ss-icon-btn" href="{{ route($routePrefix.'.show', $item) }}" title="View" aria-label="View"><i class="bi bi-eye"></i></a>
                                    @endif
                                    @if(\Illuminate\Support\Facades\Route::has($routePrefix.'.edit'))
                                        <a class="btn ss-icon-btn" href="{{ route($routePrefix.'.edit', $item) }}" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                                    @endif
                                    @if(\Illuminate\Support\Facades\Route::has($routePrefix.'.destroy'))
                                        <form method="POST" action="{{ route($routePrefix.'.destroy', $item) }}" data-confirm-delete="true" data-loading-message="Deleting record...">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn ss-icon-btn text-danger" type="submit" title="Delete" aria-label="Delete"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="ss-pagination rgs-pagination">
            {{ $items->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="rgs-empty"><x-empty-state /></div>
    @endif
</div>
@endsection
