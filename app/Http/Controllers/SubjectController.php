<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $subjects = Subject::with('classes')
            ->where('school_id', $this->schoolId())
            ->when($request->q, fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))
            ->paginate(10)
            ->withQueryString();

        return view('admin.resources.index', [
            'title' => 'Subjects',
            'subtitle' => 'Manage academic subjects and attach them to classes.',
            'items' => $subjects,
            'routePrefix' => 'admin.subjects',
            'createLabel' => 'Add Subject',
            'createRoute' => route('admin.subjects.create'),
            'columns' => [
                ['key' => 'name', 'label' => 'Subject'],
                ['key' => 'code', 'label' => 'Code'],
                ['key' => 'type', 'label' => 'Type'],
                ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ],
            'filters' => ['q' => ['type' => 'search', 'label' => 'Search subjects']],
        ]);
    }

    public function create(): View { return view('admin.resources.form', $this->payload(new Subject(), route('admin.subjects.store'), 'POST', 'Add Subject')); }
    public function show(Subject $subject): View { abort_if($subject->school_id !== $this->schoolId(), 403); return view('admin.subjects.show', compact('subject')); }
    public function edit(Subject $subject): View { abort_if($subject->school_id !== $this->schoolId(), 403); return view('admin.resources.form', $this->payload($subject, route('admin.subjects.update', $subject), 'PUT', 'Edit Subject')); }

    public function store(Request $request): RedirectResponse
    {
        $subject = Subject::create($this->validated($request) + ['school_id' => $this->schoolId()]);
        $subject->classes()->sync($request->input('class_ids', []));
        return redirect()->route('admin.subjects.index')->with('success', 'Subject created.');
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        abort_if($subject->school_id !== $this->schoolId(), 403);
        $subject->update($this->validated($request, $subject));
        $subject->classes()->sync($request->input('class_ids', []));
        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        abort_if($subject->school_id !== $this->schoolId(), 403);
        $subject->delete();
        return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted.');
    }

    private function validated(Request $request, ?Subject $subject = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('subjects')->where('school_id', $this->schoolId())->ignore($subject?->id)],
            'code' => ['nullable', 'string', 'max:30'],
            'type' => ['required', 'in:core,elective,practical'],
            'status' => ['required', 'in:active,inactive'],
            'class_ids' => ['nullable', 'array'],
            'class_ids.*' => [Rule::exists('classes', 'id')->where('school_id', $this->schoolId())],
        ]);
    }

    private function payload(Subject $subject, string $action, string $method, string $title): array
    {
        return [
            'title' => $title,
            'subtitle' => 'Subject information and class assignment.',
            'action' => $action,
            'method' => $method,
            'model' => $subject,
            'backRoute' => route('admin.subjects.index'),
            'fields' => [
                ['name' => 'name', 'label' => 'Subject Name', 'required' => true],
                ['name' => 'code', 'label' => 'Code'],
                ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'options' => ['core' => 'Core', 'elective' => 'Elective', 'practical' => 'Practical']],
                ['name' => 'class_ids[]', 'label' => 'Classes', 'type' => 'select', 'multiple' => true, 'options' => SchoolClass::where('school_id', $this->schoolId())->pluck('name', 'id'), 'selected' => $subject->exists ? $subject->classes()->pluck('classes.id')->all() : []],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
            ],
        ];
    }
}
