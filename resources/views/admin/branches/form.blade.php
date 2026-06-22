<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Campus Management</span>
        <h1 class="page-title mb-1">{{ $title }}</h1>
        <p class="text-muted mb-0">{{ $subtitle }}</p>
    </div>
    <a href="{{ route('admin.branches.index') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="ss-form-card rgs-form-card">
    <form method="POST" action="{{ $action }}" class="row g-3">
        @csrf
        @if($method !== 'POST')
            @method($method)
        @endif

        <div class="col-md-6">
            <label class="form-label required" for="name">Branch Name</label>
            <input id="name" name="name" value="{{ old('name', $branch->name) }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-3">
            <label class="form-label required" for="code">Code</label>
            <input id="code" name="code" value="{{ old('code', $branch->code) }}" class="form-control @error('code') is-invalid @enderror" required>
            @error('code')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-3">
            <label class="form-label" for="campus_number">Campus Number</label>
            <input id="campus_number" name="campus_number" value="{{ old('campus_number', $branch->campus_number) }}" class="form-control @error('campus_number') is-invalid @enderror">
            @error('campus_number')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label" for="phone">Phone</label>
            <input id="phone" name="phone" value="{{ old('phone', $branch->phone) }}" class="form-control @error('phone') is-invalid @enderror">
            @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $branch->email) }}" class="form-control @error('email') is-invalid @enderror">
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label" for="principal_name">Principal Name</label>
            <input id="principal_name" name="principal_name" value="{{ old('principal_name', $branch->principal_name) }}" class="form-control @error('principal_name') is-invalid @enderror">
            @error('principal_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-8">
            <label class="form-label" for="map_url">Map URL</label>
            <input id="map_url" type="url" name="map_url" value="{{ old('map_url', $branch->map_url) }}" class="form-control @error('map_url') is-invalid @enderror">
            @error('map_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-2">
            <label class="form-label" for="sort_order">Sort Order</label>
            <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $branch->sort_order) }}" class="form-control @error('sort_order') is-invalid @enderror">
            @error('sort_order')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-2">
            <label class="form-label required" for="status">Status</label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="active" @selected(old('status', $branch->status ?: 'active') === 'active')>Active</option>
                <option value="inactive" @selected(old('status', $branch->status) === 'inactive')>Inactive</option>
            </select>
            @error('status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
            <label class="form-label" for="address">Address</label>
            <textarea id="address" name="address" rows="4" class="form-control @error('address') is-invalid @enderror">{{ old('address', $branch->address) }}</textarea>
            @error('address')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
            <div class="ss-form-actions">
                <a href="{{ route('admin.branches.index') }}" class="btn rgs-btn rgs-btn-soft">Cancel</a>
                <button class="btn rgs-btn rgs-btn-primary" type="submit"><i class="bi bi-check2 me-1"></i>Save Branch</button>
            </div>
        </div>
    </form>
</div>
