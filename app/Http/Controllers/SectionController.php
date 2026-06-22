<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Section;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SectionController extends Controller
{
    public function index(Request $request): View
    {
        $sections = Section::with('class')->withCount('students')
            ->where('school_id', $this->schoolId())
            ->when($request->class_id, fn ($q, $id) => $q->where('class_id', $id))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.resources.index', [
            'title' => 'Sections',
            'subtitle' => 'Organize students into sections within each class.',
            'items' => $sections,
            'routePrefix' => 'admin.sections',
            'createLabel' => 'Add Section',
            'createRoute' => route('admin.sections.create'),
            'columns' => [
                ['key' => 'class.name', 'label' => 'Class'],
                ['key' => 'name', 'label' => 'Section'],
                ['key' => 'capacity', 'label' => 'Capacity'],
                ['key' => 'students_count', 'label' => 'Students'],
                ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ],
            'filters' => ['class_id' => ['type' => 'select', 'label' => 'Class', 'options' => SchoolClass::where('school_id', $this->schoolId())->pluck('name', 'id')]],
        ]);
    }

    public function create(): View { return view('admin.resources.form', $this->payload(new Section(), route('admin.sections.store'), 'POST', 'Add Section')); }
    public function show(Section $section): View { abort_if($section->school_id !== $this->schoolId(), 403); return view('admin.sections.show', compact('section')); }
    public function edit(Section $section): View { abort_if($section->school_id !== $this->schoolId(), 403); return view('admin.resources.form', $this->payload($section, route('admin.sections.update', $section), 'PUT', 'Edit Section')); }

    public function store(Request $request): RedirectResponse
    {
        Section::create($this->validated($request) + ['school_id' => $this->schoolId()]);
        return redirect()->route('admin.sections.index')->with('success', 'Section created.');
    }

    public function update(Request $request, Section $section): RedirectResponse
    {
        abort_if($section->school_id !== $this->schoolId(), 403);
        $section->update($this->validated($request, $section));
        return redirect()->route('admin.sections.index')->with('success', 'Section updated.');
    }

    public function destroy(Section $section): RedirectResponse
    {
        abort_if($section->school_id !== $this->schoolId(), 403);

        if ($section->students()->exists()) {
            return back()->with('error', 'This section cannot be deleted while students are assigned to it.');
        }

        $section->delete();
        return redirect()->route('admin.sections.index')->with('success', 'Section deleted.');
    }

    private function validated(Request $request, ?Section $section = null): array
    {
        return $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')->where('school_id', $this->schoolId())],
            'name' => ['required', 'in:A,B', Rule::unique('sections')->where('class_id', $request->class_id)->ignore($section?->id)],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }

    private function payload(Section $section, string $action, string $method, string $title): array
    {
        return [
            'title' => $title,
            'subtitle' => 'Section capacity and class assignment.',
            'action' => $action,
            'method' => $method,
            'model' => $section,
            'backRoute' => route('admin.sections.index'),
            'fields' => [
                ['name' => 'class_id', 'label' => 'Class', 'type' => 'select', 'required' => true, 'options' => SchoolClass::where('school_id', $this->schoolId())->pluck('name', 'id')],
                ['name' => 'name', 'label' => 'Section Name', 'type' => 'select', 'required' => true, 'options' => ['A' => 'Section A', 'B' => 'Section B']],
                ['name' => 'capacity', 'label' => 'Capacity', 'type' => 'number'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
            ],
        ];
    }
}
