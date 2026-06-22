<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Section;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassController extends Controller
{
    public function index(Request $request): View
    {
        $classes = SchoolClass::withCount(['sections', 'students'])
            ->where('school_id', $this->schoolId())
            ->when($request->q, fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))
            ->orderBy('sort_order')
            ->paginate(10)
            ->withQueryString();

        return view('admin.resources.index', [
            'title' => 'Classes',
            'subtitle' => 'Create school grades/classes and organize sections.',
            'items' => $classes,
            'routePrefix' => 'admin.classes',
            'createLabel' => 'Add Class',
            'createRoute' => route('admin.classes.create'),
            'columns' => [
                ['key' => 'name', 'label' => 'Class'],
                ['key' => 'code', 'label' => 'Code'],
                ['key' => 'sections_count', 'label' => 'Sections'],
                ['key' => 'students_count', 'label' => 'Students'],
                ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ],
            'filters' => ['q' => ['type' => 'search', 'label' => 'Search classes']],
        ]);
    }

    public function create(): View { return view('admin.resources.form', $this->payload(new SchoolClass(), route('admin.classes.store'), 'POST', 'Add Class')); }
    public function show(SchoolClass $class): View { abort_if($class->school_id !== $this->schoolId(), 403); return view('admin.classes.show', compact('class')); }
    public function edit(SchoolClass $class): View { abort_if($class->school_id !== $this->schoolId(), 403); return view('admin.resources.form', $this->payload($class, route('admin.classes.update', $class), 'PUT', 'Edit Class')); }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $sectionsInput = $data['sections'] ?? [];
        unset($data['sections']);

        $class = SchoolClass::create($data + ['school_id' => $this->schoolId()]);
        $this->syncSections($class, $sectionsInput);

        return redirect()->route('admin.classes.index')->with('success', 'Class created.');
    }

    public function update(Request $request, SchoolClass $class): RedirectResponse
    {
        abort_if($class->school_id !== $this->schoolId(), 403);

        $data = $this->validated($request, $class);
        $sectionsInput = $data['sections'] ?? [];
        unset($data['sections']);

        $class->update($data);
        $this->syncSections($class, $sectionsInput);

        return redirect()->route('admin.classes.index')->with('success', 'Class updated.');
    }

    public function destroy(SchoolClass $class): RedirectResponse
    {
        abort_if($class->school_id !== $this->schoolId(), 403);

        if ($class->students()->exists()) {
            return back()->with('error', 'This class cannot be deleted while students are assigned to it.');
        }

        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Class deleted.');
    }

    private function validated(Request $request, ?SchoolClass $class = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('classes')->where('school_id', $this->schoolId())->ignore($class?->id)],
            'code' => ['nullable', 'string', 'max:30'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'sections' => ['nullable', 'array'],
            'sections.*' => ['in:A,B'],
        ]);
    }

    private function payload(SchoolClass $class, string $action, string $method, string $title): array
    {
        $selectedSections = $class->exists
            ? $class->sections()
                ->whereIn('name', $this->allowedSectionNames())
                ->pluck('name')
                ->map(fn ($name) => strtoupper(trim($name)))
                ->unique()
                ->values()
                ->all()
            : [];

        return [
            'title' => $title,
            'subtitle' => 'Class names, sections, display order, and active status.',
            'action' => $action,
            'method' => $method,
            'model' => $class,
            'backRoute' => route('admin.classes.index'),
            'fields' => [
                ['name' => 'name', 'label' => 'Class Name', 'required' => true],
                [
                    'name' => 'sections',
                    'label' => 'Sections',
                    'type' => 'checkbox-group',
                    'span' => 12,
                    'options' => [
                        'A' => 'Section A',
                        'B' => 'Section B',
                    ],
                    'value' => $selectedSections,
                    'help' => 'Select one or more sections. Only Section A and Section B are allowed.',
                ],
                ['name' => 'code', 'label' => 'Code'],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
            ],
        ];
    }

    private function syncSections(SchoolClass $class, array $sectionsInput): void
    {
        $sectionNames = collect($sectionsInput)
            ->map(fn ($section) => strtoupper(trim((string) $section)))
            ->filter(fn ($section) => in_array($section, $this->allowedSectionNames(), true))
            ->unique()
            ->values();

        foreach ($sectionNames as $sectionName) {
            Section::firstOrCreate(
                [
                    'school_id' => $class->school_id,
                    'class_id' => $class->id,
                    'name' => $sectionName,
                ],
                [
                    'status' => 'active',
                ]
            );
        }
    }

    private function allowedSectionNames(): array
    {
        return ['A', 'B'];
    }
}
