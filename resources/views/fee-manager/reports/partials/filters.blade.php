<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3">
        <div class="col-md-5">
            <label class="form-label" for="school_branch_id">Branch</label>
            <select id="school_branch_id" name="school_branch_id" class="form-select">
                <option value="">All assigned branches</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(request('school_branch_id') == $branch->id)>{{ $branch->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label" for="month">Month</label>
            <input id="month" type="month" name="month" value="{{ request('month') }}" class="form-control">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
    </form>
</div>
