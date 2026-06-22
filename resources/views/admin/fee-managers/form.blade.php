<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Finance Access</span>
        <h1 class="page-title mb-1">{{ $title }}</h1>
        <p class="text-muted mb-0">{{ $subtitle }}</p>
    </div>
    <a href="{{ route('admin.fee-managers.index') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="ss-form-card rgs-form-card">
    <form method="POST" action="{{ $action }}" class="row g-3">
        @csrf
        @if($method !== 'POST')
            @method($method)
        @endif

        <div class="col-md-6">
            <label class="form-label required" for="name">Name</label>
            <input id="name" name="name" value="{{ old('name', $feeManager->name) }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label class="form-label required" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $feeManager->email) }}" class="form-control @error('email') is-invalid @enderror" required>
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label" for="username">Username</label>
            <input id="username" name="username" value="{{ old('username', $feeManager->username) }}" class="form-control @error('username') is-invalid @enderror">
            @error('username')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label" for="phone">Phone</label>
            <input id="phone" name="phone" value="{{ old('phone', $feeManager->phone) }}" class="form-control @error('phone') is-invalid @enderror">
            @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="status">Status</label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="active" @selected(old('status', $feeManager->status ?: 'active') === 'active')>Active</option>
                <option value="inactive" @selected(old('status', $feeManager->status) === 'inactive')>Inactive</option>
            </select>
            @error('status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label class="form-label {{ $feeManager->exists ? '' : 'required' }}" for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" @required(! $feeManager->exists)>
            @if($feeManager->exists)<small class="text-muted">Leave blank to keep current password.</small>@endif
            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label class="form-label {{ $feeManager->exists ? '' : 'required' }}" for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" @required(! $feeManager->exists)>
        </div>

        <div class="col-12">
            <label class="form-label required" for="branch_ids">Assigned Branches / Campuses</label>
            @php
                $selected = collect(old('branch_ids', $selectedBranches ?? []))->map(fn($id) => (string) $id);
            @endphp
            <select id="branch_ids" name="branch_ids[]" class="form-select @error('branch_ids') is-invalid @enderror" multiple size="{{ min(max(count($branches), 3), 8) }}" required>
                @foreach($branches as $id => $name)
                    <option value="{{ $id }}" @selected($selected->contains((string) $id))>{{ $name }}</option>
                @endforeach
            </select>
            <small class="text-muted">Hold Ctrl on Windows to select multiple branches.</small>
            @error('branch_ids')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            @error('branch_ids.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
            <div class="ss-form-actions">
                <a href="{{ route('admin.fee-managers.index') }}" class="btn rgs-btn rgs-btn-soft">Cancel</a>
                <button class="btn rgs-btn rgs-btn-primary" type="submit"><i class="bi bi-check2 me-1"></i>Save Fee Manager</button>
            </div>
        </div>
    </form>
</div>
