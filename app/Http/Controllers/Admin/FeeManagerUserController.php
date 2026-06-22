<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FeeManagerUserController extends Controller
{
    public function index(Request $request): View
    {
        $feeManagerRoleId = Role::where('slug', 'fee_manager')->value('id');

        $feeManagers = User::with(['assignedBranches', 'branch', 'role'])
            ->where('role_id', $feeManagerRoleId)
            ->when($this->schoolId(), fn ($query, $schoolId) => $query->where('school_id', $schoolId))
            ->when($request->q, fn ($query, $term) => $query->where(function ($search) use ($term) {
                $search->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('username', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%");
            }))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.fee-managers.index', compact('feeManagers'));
    }

    public function create(): View
    {
        return view('admin.fee-managers.create', [
            'feeManager' => new User(),
            'branches' => $this->branchSelectOptions(),
            'selectedBranches' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $branchIds = $data['branch_ids'];
        unset($data['branch_ids'], $data['password_confirmation']);

        $data['school_id'] = $this->schoolId();
        $data['school_branch_id'] = $branchIds[0] ?? null;
        $data['role_id'] = Role::where('slug', 'fee_manager')->value('id');
        $data['password'] = Hash::make($data['password']);

        $feeManager = User::create($data);

        $feeManager->assignedBranches()->sync($branchIds);

        return redirect()->route('admin.fee-managers.index')->with('success', 'Fee manager created.');
    }

    public function edit(User $user): View
    {
        $this->authorizeFeeManager($user);

        return view('admin.fee-managers.edit', [
            'feeManager' => $user,
            'branches' => $this->branchSelectOptions(),
            'selectedBranches' => $user->assignedBranches()->pluck('school_branches.id')->all(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorizeFeeManager($user);
        $data = $this->validated($request, $user);
        $branchIds = $data['branch_ids'];
        unset($data['branch_ids'], $data['password_confirmation']);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['school_branch_id'] = $branchIds[0] ?? null;
        $user->update($data);
        $user->assignedBranches()->sync($branchIds);

        return redirect()->route('admin.fee-managers.index')->with('success', 'Fee manager updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorizeFeeManager($user);
        $user->assignedBranches()->detach();
        $user->delete();

        return redirect()->route('admin.fee-managers.index')->with('success', 'Fee manager deleted.');
    }

    public function resetPassword(User $user): RedirectResponse
    {
        $this->authorizeFeeManager($user);
        $user->update(['password' => Hash::make('password')]);

        return back()->with('success', 'Fee manager password reset to password.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $passwordRules = $user
            ? ['nullable', 'string', 'min:8', 'confirmed']
            : ['required', 'string', 'min:8', 'confirmed'];

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'username' => ['nullable', 'string', 'max:160', Rule::unique('users', 'username')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'password' => $passwordRules,
            'status' => ['required', 'in:active,inactive'],
            'branch_ids' => ['required', 'array', 'min:1'],
            'branch_ids.*' => [
                Rule::exists('school_branches', 'id')
                    ->where('status', 'active')
                    ->where(fn ($query) => $this->schoolId() ? $query->where('school_id', $this->schoolId()) : $query),
            ],
        ]);
    }

    private function authorizeFeeManager(User $user): void
    {
        $user->loadMissing('role');

        abort_unless($user->role?->slug === 'fee_manager', 404);
        abort_if($this->schoolId() && $user->school_id !== $this->schoolId(), 403);
    }
}
