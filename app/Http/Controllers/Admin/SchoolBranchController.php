<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolBranch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchoolBranchController extends Controller
{
    public function index(Request $request): View
    {
        $branches = SchoolBranch::withCount(['students', 'teachers', 'parents', 'fees', 'feeManagers'])
            ->when($this->schoolId(), fn ($query, $schoolId) => $query->where('school_id', $schoolId))
            ->when($request->q, fn ($query, $term) => $query->where(function ($search) use ($term) {
                $search->where('name', 'like', "%{$term}%")
                    ->orWhere('code', 'like', "%{$term}%")
                    ->orWhere('campus_number', 'like', "%{$term}%");
            }))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.branches.index', compact('branches'));
    }

    public function create(): View
    {
        return view('admin.branches.create', ['branch' => new SchoolBranch()]);
    }

    public function store(Request $request): RedirectResponse
    {
        SchoolBranch::create($this->validated($request) + ['school_id' => $this->schoolId()]);

        return redirect()->route('admin.branches.index')->with('success', 'Branch/campus created.');
    }

    public function show(SchoolBranch $branch): View
    {
        $this->authorizeBranch($branch);
        $branch->loadCount(['students', 'teachers', 'parents', 'fees', 'feeManagers'])
            ->load(['feeManagers' => fn ($query) => $query->orderBy('name')]);

        return view('admin.branches.show', compact('branch'));
    }

    public function edit(SchoolBranch $branch): View
    {
        $this->authorizeBranch($branch);

        return view('admin.branches.edit', compact('branch'));
    }

    public function update(Request $request, SchoolBranch $branch): RedirectResponse
    {
        $this->authorizeBranch($branch);
        $branch->update($this->validated($request, $branch));

        return redirect()->route('admin.branches.show', $branch)->with('success', 'Branch/campus updated.');
    }

    public function destroy(SchoolBranch $branch): RedirectResponse
    {
        $this->authorizeBranch($branch);

        if (
            $branch->students()->exists()
            || $branch->teachers()->exists()
            || $branch->parents()->exists()
            || $branch->fees()->exists()
            || $branch->assignedUsers()->exists()
        ) {
            return back()->with('error', 'This branch has related records and cannot be deleted.');
        }

        $branch->delete();

        return redirect()->route('admin.branches.index')->with('success', 'Branch/campus deleted.');
    }

    private function validated(Request $request, ?SchoolBranch $branch = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'code' => ['required', 'string', 'max:50', Rule::unique('school_branches', 'code')->ignore($branch?->id)],
            'campus_number' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'address' => ['nullable', 'string'],
            'principal_name' => ['nullable', 'string', 'max:160'],
            'map_url' => ['nullable', 'url', 'max:1000'],
            'status' => ['required', 'in:active,inactive'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function authorizeBranch(SchoolBranch $branch): void
    {
        abort_if($this->schoolId() && $branch->school_id !== $this->schoolId(), 403);
    }
}
