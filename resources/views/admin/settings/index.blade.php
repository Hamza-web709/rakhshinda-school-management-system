@extends('layouts.app')

@section('title', 'Settings')

@section('content')
@php
    $logoUrl = $school->logo ? \Illuminate\Support\Facades\Storage::disk('public')->url($school->logo) : asset('assets/images/rps-logo.png');
@endphp

<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">School Profile</span>
        <h1 class="page-title mb-1">School Settings</h1>
        <p class="text-muted mb-0">Maintain school identity, report branding, academic year, and preferences.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="ss-form-card rgs-form-card h-100">
                <div class="ss-form-section-title"><span></span><h2>School Profile</h2></div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required" for="name">School Name</label>
                        <input id="name" name="name" value="{{ old('name', $school->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $school->email) }}" class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Phone</label>
                        <input id="phone" name="phone" value="{{ old('phone', $school->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                        @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label required" for="academic_year">Academic Year</label>
                        <input id="academic_year" name="academic_year" value="{{ old('academic_year', $school->academic_year) }}" class="form-control @error('academic_year') is-invalid @enderror" required>
                        @error('academic_year')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label required" for="currency">Currency</label>
                        <input id="currency" name="currency" value="{{ old('currency', $school->currency) }}" class="form-control @error('currency') is-invalid @enderror" required>
                        @error('currency')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="address">Address</label>
                        <textarea id="address" name="address" rows="4" class="form-control @error('address') is-invalid @enderror">{{ old('address', $school->address) }}</textarea>
                        @error('address')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="logo">School Logo</label>
                        <input id="logo" type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                        @error('logo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="report_footer">Report Footer</label>
                        <input id="report_footer" name="report_footer" value="{{ old('report_footer', $settings['report_footer'] ?? '') }}" class="form-control @error('report_footer') is-invalid @enderror">
                        @error('report_footer')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="ss-form-section-title mt-4"><span></span><h2>Theme Colors</h2></div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="primary_maroon">Primary Maroon</label>
                        <input id="primary_maroon" type="color" name="primary_maroon" value="{{ old('primary_maroon', $settings['primary_maroon'] ?? '#7A1E2C') }}" class="form-control form-control-color">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="deep_maroon">Deep Maroon</label>
                        <input id="deep_maroon" type="color" name="deep_maroon" value="{{ old('deep_maroon', $settings['deep_maroon'] ?? '#4A0F19') }}" class="form-control form-control-color">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="gold">Gold</label>
                        <input id="gold" type="color" name="gold" value="{{ old('gold', $settings['gold'] ?? '#D97706') }}" class="form-control form-control-color">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="rgs-panel mb-4">
                <div class="text-center">
                    <img src="{{ $logoUrl }}" class="ss-settings-logo mb-3" alt="{{ $school->name }} logo">
                    <h2>{{ $school->name }}</h2>
                    <p class="text-muted mb-0">{{ $school->address ?? 'Address not configured' }}</p>
                </div>
            </div>

            <div class="rgs-panel">
                <div class="rgs-panel-head">
                    <div>
                        <h2>Report Branding</h2>
                        <p>PDF headers use the school name, logo, contact details, and footer saved here.</p>
                    </div>
                </div>
                <div class="rgs-info-list">
                    <div><span>Academic Year</span><strong>{{ $school->academic_year }}</strong></div>
                    <div><span>Currency</span><strong>{{ $school->currency }}</strong></div>
                    <div><span>Email</span><strong>{{ $school->email ?? 'N/A' }}</strong></div>
                    <div><span>Phone</span><strong>{{ $school->phone ?? 'N/A' }}</strong></div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="ss-form-actions">
                <button class="btn rgs-btn rgs-btn-primary" type="submit"><i class="bi bi-check2 me-1"></i>Save Settings</button>
            </div>
        </div>
    </div>
</form>
@endsection
