@extends('layouts.app')
@section('title', $title)
@section('content')
@php
    $isStudentForm = str_contains(strtolower($title), 'student');
    $printedIntro = false;
    $usesClassSectionFilter = collect($fields ?? [])->pluck('name')->map(fn($name) => str_replace('[]', '', $name))->intersect(['class_id', 'section_id'])->count() === 2;
    $usesSearchableSelects = collect($fields ?? [])->contains(fn($field) => !empty($field['searchable']) && ($field['type'] ?? 'text') === 'select');
@endphp
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Record Form</span>
        <h1 class="page-title mb-1">{{ $title }}</h1>
        <p class="text-muted mb-0">{{ $subtitle ?? '' }}</p>
    </div>
    <a href="{{ $backRoute }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="ss-form-card rgs-form-card">
    <form method="POST" action="{{ $action }}" enctype="{{ !empty($enctype) ? 'multipart/form-data' : 'application/x-www-form-urlencoded' }}" class="row g-3" @if($usesClassSectionFilter) data-class-section-filter @endif>
        @csrf
        @if(strtoupper($method) !== 'POST')
            @method($method)
        @endif

        @foreach($fields as $field)
            @php
                $rawName = $field['name'];
                $name = str_replace('[]', '', $rawName);
                $type = $field['type'] ?? 'text';
                $span = $field['span'] ?? 6;
                $value = old($name, data_get($model, $name, $field['default'] ?? ''));
                if ($value instanceof \Carbon\CarbonInterface) { $value = $type === 'datetime-local' ? $value->format('Y-m-d\TH:i') : $value->format('Y-m-d'); }
                $selected = collect(old($name, $field['selected'] ?? (is_array($value) ? $value : [])))->map(fn($v) => (string) $v);
                $sectionTitle = null;
                if ($isStudentForm && $name === 'admission_number') { $sectionTitle = 'Personal Information'; }
                if ($isStudentForm && $name === 'class_id') { $sectionTitle = 'Academic Information'; }
                if ($isStudentForm && $name === 'parent_ids') { $sectionTitle = 'Parent/Guardian Information'; }
                if ($isStudentForm && $name === 'address') { $sectionTitle = 'Address/Contact Information'; }
                if ($isStudentForm && $name === 'photo') { $sectionTitle = 'Photo Upload'; }
                if (!$isStudentForm && !$printedIntro) { $sectionTitle = 'Record Information'; $printedIntro = true; }
            @endphp
            @if($sectionTitle)
                <div class="col-12">
                    <div class="ss-form-section-title">
                        <span></span>
                        <h2>{{ $sectionTitle }}</h2>
                    </div>
                </div>
            @endif
            <div class="col-md-{{ $span }}">
                <label id="field_{{ $name }}_label" class="form-label {{ !empty($field['required']) ? 'required' : '' }}" for="field_{{ $name }}">{{ $field['label'] ?? ucfirst(str_replace('_', ' ', $name)) }}</label>
                @if($type === 'textarea')
                    <textarea id="field_{{ $name }}" name="{{ $rawName }}" rows="4" class="form-control" placeholder="{{ $field['placeholder'] ?? '' }}" @required(!empty($field['required']))>{{ $value }}</textarea>
                @elseif($type === 'checkbox-group')
                    @php
                        $selectedValues = old($name, $field['value'] ?? $field['selected'] ?? []);
                        if ($selectedValues instanceof \Illuminate\Support\Collection) { $selectedValues = $selectedValues->all(); }
                        if (!is_array($selectedValues)) { $selectedValues = blank($selectedValues) ? [] : [$selectedValues]; }
                        $selectedValues = collect($selectedValues)->map(fn($item) => (string) $item);
                    @endphp
                    <div class="section-select-grid" role="group" aria-labelledby="field_{{ $name }}_label">
                        @foreach($field['options'] ?? [] as $optionValue => $optionLabel)
                            @php
                                $optionId = $loop->first ? 'field_'.$name : 'field_'.$name.'_'.\Illuminate\Support\Str::slug((string) $optionValue);
                            @endphp
                            <label class="section-option-card" for="{{ $optionId }}">
                                <input
                                    id="{{ $optionId }}"
                                    type="checkbox"
                                    name="{{ $name }}[]"
                                    value="{{ $optionValue }}"
                                    @checked($selectedValues->contains((string) $optionValue))
                                >
                                <span class="section-option-content">
                                    <span class="section-option-check" aria-hidden="true"><i class="bi bi-check2"></i></span>
                                    <span>
                                        <span class="section-option-title">{{ $optionLabel }}</span>
                                        <span class="section-option-subtitle">Allowed section</span>
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @elseif(in_array($type, ['multiselect', 'multi-select'], true))
                    @php
                        $selectedValues = old($name, $field['value'] ?? $field['selected'] ?? []);
                        if ($selectedValues instanceof \Illuminate\Support\Collection) { $selectedValues = $selectedValues->all(); }
                        if (!is_array($selectedValues)) { $selectedValues = blank($selectedValues) ? [] : [$selectedValues]; }
                        $selectedValues = collect($selectedValues)->map(fn($item) => (string) $item);
                    @endphp
                    <select id="field_{{ $name }}" name="{{ $name }}[]" class="form-select @error($name) is-invalid @enderror" multiple size="{{ min(max(count($field['options'] ?? []), 2), 6) }}" @required(!empty($field['required']))>
                        @foreach($field['options'] ?? [] as $optionValue => $optionLabel)
                            <option value="{{ $optionValue }}" @selected($selectedValues->contains((string)$optionValue))>{{ $optionLabel }}</option>
                        @endforeach
                    </select>
                @elseif($type === 'select')
                    @php
                        $isSearchableSelect = !empty($field['searchable']);
                        $dependsOnSelector = !empty($field['dependsOn']) ? '#field_'.$field['dependsOn'] : null;
                    @endphp
                    <select
                        id="field_{{ $name }}"
                        name="{{ $rawName }}"
                        class="form-select @error($name) is-invalid @enderror {{ $isSearchableSelect ? 'd-none' : '' }}"
                        @if($name === 'class_id') data-class-select @endif
                        @if($name === 'section_id') data-section-select @endif
                        @if($isSearchableSelect)
                            data-ss-searchable-source
                            data-search-placeholder="{{ $field['searchPlaceholder'] ?? 'Search options' }}"
                            data-empty-text="{{ $field['emptyText'] ?? 'No matching records found.' }}"
                            @if($dependsOnSelector) data-depends-on="{{ $dependsOnSelector }}" @endif
                            tabindex="-1"
                            aria-hidden="true"
                        @endif
                        @if(!empty($field['multiple'])) multiple size="5" @endif
                        @required(!empty($field['required']) && ! $isSearchableSelect)
                    >
                        @if(empty($field['multiple']))
                            <option value="">Select {{ strtolower($field['label']) }}</option>
                        @endif
                        @foreach($field['options'] ?? [] as $optionValue => $optionLabel)
                            @php($optionData = $field['optionData'][$optionValue] ?? [])
                            <option
                                value="{{ $optionValue }}"
                                @foreach($optionData as $dataKey => $dataValue)
                                    data-{{ $dataKey }}="{{ $dataValue }}"
                                @endforeach
                                @selected(!empty($field['multiple']) ? $selected->contains((string)$optionValue) : (string)$value === (string)$optionValue)
                            >{{ $optionLabel }}</option>
                        @endforeach
                    </select>
                    @if($isSearchableSelect)
                        <div class="ss-searchable-select @error($name) is-invalid @enderror" data-ss-searchable-ui data-source-select="#field_{{ $name }}">
                            <button type="button" class="form-select ss-searchable-select-toggle" aria-haspopup="listbox" aria-expanded="false">
                                <span data-ss-searchable-label>Select {{ strtolower($field['label']) }}</span>
                            </button>
                            <div class="ss-searchable-select-menu" data-ss-searchable-menu hidden>
                                <div class="ss-searchable-select-search">
                                    <i class="bi bi-search"></i>
                                    <input type="search" class="form-control" placeholder="{{ $field['searchPlaceholder'] ?? 'Search options' }}" data-ss-searchable-input autocomplete="off">
                                </div>
                                <div class="ss-searchable-select-options" data-ss-searchable-options role="listbox" aria-labelledby="field_{{ $name }}_label"></div>
                                <div class="ss-searchable-select-empty text-muted" data-ss-searchable-empty hidden>{{ $field['emptyText'] ?? 'No matching records found.' }}</div>
                            </div>
                        </div>
                    @endif
                @elseif($type === 'file')
                    <div class="ss-upload-box">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <input id="field_{{ $name }}" type="file" name="{{ $name }}" class="form-control @error($name) is-invalid @enderror" accept="{{ $field['accept'] ?? 'image/*' }}">
                        <span>{{ $field['help'] ?? 'Upload JPG, PNG, WebP, PDF, or supported file.' }}</span>
                    </div>
                @else
                    <input id="field_{{ $name }}" type="{{ $type }}" name="{{ $rawName }}" value="{{ $value }}" class="form-control @error($name) is-invalid @enderror" placeholder="{{ $field['placeholder'] ?? '' }}" @required(!empty($field['required']))>
                @endif
                @if(!empty($field['help']))
                    <small class="text-muted d-block mt-1">{{ $field['help'] }}</small>
                @endif
                @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                @if($errors->has($name.'.*'))
                    <div class="invalid-feedback d-block">{{ $errors->first($name.'.*') }}</div>
                @endif
            </div>
        @endforeach
        <div class="col-12">
            <div class="ss-form-actions">
                <a href="{{ $backRoute }}" class="btn rgs-btn rgs-btn-soft">Cancel</a>
                <button class="btn rgs-btn rgs-btn-primary" type="submit"><i class="bi bi-check2 me-1"></i>Save</button>
            </div>
        </div>
    </form>
</div>
@endsection

@if($usesSearchableSelects)
    @push('styles')
        <style>
            .ss-searchable-select {
                position: relative;
            }

            .ss-searchable-select-toggle {
                display: flex;
                align-items: center;
                min-height: 46px;
                overflow: hidden;
                text-align: left;
                white-space: nowrap;
                text-overflow: ellipsis;
            }

            .ss-searchable-select-toggle:after {
                content: "";
                width: .65rem;
                height: .65rem;
                margin-left: auto;
                border-right: 2px solid #64748B;
                border-bottom: 2px solid #64748B;
                transform: rotate(45deg) translateY(-2px);
            }

            .ss-searchable-select-menu {
                position: absolute;
                z-index: 1040;
                left: 0;
                right: 0;
                top: calc(100% + 6px);
                padding: .75rem;
                border: 1px solid #D7E0EA;
                border-radius: var(--ss-radius);
                background: #fff;
                box-shadow: 0 18px 45px rgba(15, 23, 42, .16);
            }

            .ss-searchable-select-search {
                position: relative;
                margin-bottom: .65rem;
            }

            .ss-searchable-select-search i {
                position: absolute;
                left: .85rem;
                top: 50%;
                transform: translateY(-50%);
                color: #64748B;
                pointer-events: none;
            }

            .ss-searchable-select-search input {
                padding-left: 2.35rem;
            }

            .ss-searchable-select-options {
                display: grid;
                gap: .35rem;
                max-height: 260px;
                overflow-y: auto;
            }

            .ss-searchable-select-option {
                display: block;
                width: 100%;
                padding: .65rem .75rem;
                border: 1px solid transparent;
                border-radius: var(--ss-radius);
                background: #fff;
                color: var(--ss-navy);
                text-align: left;
                font-weight: 700;
            }

            .ss-searchable-select-option:hover,
            .ss-searchable-select-option.is-active {
                border-color: #D8E4FF;
                background: #F5F8FF;
                color: var(--ss-blue);
            }

            .ss-searchable-select-empty {
                padding: .75rem;
                text-align: center;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const normalize = (value) => String(value || '').toLowerCase().replace(/\s+/g, ' ').trim();

                document.querySelectorAll('[data-ss-searchable-source]').forEach((select) => {
                    if (select.dataset.searchableReady === 'true') {
                        return;
                    }

                    select.dataset.searchableReady = 'true';

                    const wrapper = document.querySelector(`[data-ss-searchable-ui][data-source-select="#${select.id}"]`);

                    if (!wrapper) {
                        return;
                    }

                    const toggle = wrapper.querySelector('.ss-searchable-select-toggle');
                    const label = wrapper.querySelector('[data-ss-searchable-label]');
                    const menu = wrapper.querySelector('[data-ss-searchable-menu]');
                    const input = wrapper.querySelector('[data-ss-searchable-input]');
                    const optionsList = wrapper.querySelector('[data-ss-searchable-options]');
                    const empty = wrapper.querySelector('[data-ss-searchable-empty]');
                    const branchSelect = select.dataset.dependsOn ? document.querySelector(select.dataset.dependsOn) : null;
                    const placeholder = select.options[0]?.textContent?.trim() || 'Select option';
                    const sourceOptions = Array.from(select.options).filter((option) => option.value);

                    const branchMatches = (option) => {
                        const branchValue = branchSelect?.value || '';

                        return !branchValue || String(option.dataset.branchId || '') === branchValue;
                    };

                    const updateLabel = () => {
                        const selectedOption = select.selectedOptions[0];
                        label.textContent = selectedOption?.value ? selectedOption.textContent.trim() : placeholder;
                    };

                    const closeMenu = () => {
                        menu.hidden = true;
                        toggle.setAttribute('aria-expanded', 'false');
                    };

                    const openMenu = () => {
                        menu.hidden = false;
                        toggle.setAttribute('aria-expanded', 'true');
                        input.focus();
                        input.select();
                    };

                    const setSelectedValue = (value) => {
                        select.value = value;
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                        updateLabel();
                        closeMenu();
                    };

                    const enforceBranchSelection = () => {
                        const selectedOption = select.selectedOptions[0];

                        if (selectedOption?.value && !branchMatches(selectedOption)) {
                            select.value = '';
                            select.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    };

                    const renderOptions = () => {
                        enforceBranchSelection();
                        updateLabel();

                        const query = normalize(input.value);
                        optionsList.innerHTML = '';

                        let visibleCount = 0;

                        sourceOptions.forEach((option) => {
                            const canUseBranch = branchMatches(option);
                            option.hidden = !canUseBranch;
                            option.disabled = !canUseBranch;

                            if (!canUseBranch) {
                                return;
                            }

                            const haystack = normalize(option.dataset.search || option.textContent);

                            if (query && !haystack.includes(query)) {
                                return;
                            }

                            visibleCount++;

                            const button = document.createElement('button');
                            button.type = 'button';
                            button.className = 'ss-searchable-select-option' + (select.value === option.value ? ' is-active' : '');
                            button.textContent = option.textContent.trim();
                            button.setAttribute('role', 'option');
                            button.setAttribute('aria-selected', select.value === option.value ? 'true' : 'false');
                            button.addEventListener('click', () => setSelectedValue(option.value));
                            optionsList.appendChild(button);
                        });

                        empty.hidden = visibleCount > 0;
                    };

                    toggle.addEventListener('click', () => {
                        menu.hidden ? openMenu() : closeMenu();
                    });

                    input.addEventListener('input', renderOptions);

                    input.addEventListener('keydown', (event) => {
                        if (event.key === 'Escape') {
                            closeMenu();
                            toggle.focus();
                            return;
                        }

                        if (event.key === 'Enter') {
                            const firstOption = optionsList.querySelector('.ss-searchable-select-option');

                            if (firstOption) {
                                event.preventDefault();
                                firstOption.click();
                            }
                        }
                    });

                    branchSelect?.addEventListener('change', () => {
                        input.value = '';
                        renderOptions();
                    });

                    select.addEventListener('change', renderOptions);

                    document.addEventListener('click', (event) => {
                        if (!wrapper.contains(event.target)) {
                            closeMenu();
                        }
                    });

                    renderOptions();
                });
            });
        </script>
    @endpush
@endif
