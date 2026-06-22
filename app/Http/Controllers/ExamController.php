<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(Request $request): View
    {
        $exams = Exam::where('school_id', $this->schoolId())
            ->when($request->q, fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))
            ->latest('exam_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.resources.index', [
            'title' => 'Exams',
            'subtitle' => 'Create terms, monthly tests, weekly tests, and custom exams.',
            'items' => $exams,
            'routePrefix' => 'admin.exams',
            'createLabel' => 'Add Exam',
            'createRoute' => route('admin.exams.create'),
            'columns' => [
                ['key' => 'name', 'label' => 'Exam'],
                ['key' => 'type', 'label' => 'Type'],
                ['key' => 'term', 'label' => 'Term'],
                ['key' => 'exam_date', 'label' => 'Date', 'type' => 'date'],
                ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ],
            'filters' => ['q' => ['type' => 'search', 'label' => 'Search exams']],
        ]);
    }

    public function create(): View { return view('admin.resources.form', $this->payload(new Exam(), route('admin.exams.store'), 'POST', 'Add Exam')); }
    public function show(Exam $exam): View { abort_if($exam->school_id !== $this->schoolId(), 403); return view('admin.exams.show', compact('exam')); }
    public function edit(Exam $exam): View { abort_if($exam->school_id !== $this->schoolId(), 403); return view('admin.resources.form', $this->payload($exam, route('admin.exams.update', $exam), 'PUT', 'Edit Exam')); }

    public function store(Request $request): RedirectResponse
    {
        Exam::create($this->validated($request) + ['school_id' => $this->schoolId()]);
        return redirect()->route('admin.exams.index')->with('success', 'Exam created.');
    }

    public function update(Request $request, Exam $exam): RedirectResponse
    {
        abort_if($exam->school_id !== $this->schoolId(), 403);
        $exam->update($this->validated($request));
        return redirect()->route('admin.exams.index')->with('success', 'Exam updated.');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        abort_if($exam->school_id !== $this->schoolId(), 403);
        $exam->delete();
        return redirect()->route('admin.exams.index')->with('success', 'Exam deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:mid_term,final_term,monthly_test,weekly_test,custom'],
            'exam_date' => ['nullable', 'date'],
            'term' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }

    private function payload(Exam $exam, string $action, string $method, string $title): array
    {
        return [
            'title' => $title,
            'subtitle' => 'Exam metadata for marks entry and report cards.',
            'action' => $action,
            'method' => $method,
            'model' => $exam,
            'backRoute' => route('admin.exams.index'),
            'fields' => [
                ['name' => 'name', 'label' => 'Exam Name', 'required' => true],
                ['name' => 'type', 'label' => 'Exam Type', 'type' => 'select', 'options' => ['mid_term' => 'Mid Term', 'final_term' => 'Final Term', 'monthly_test' => 'Monthly Test', 'weekly_test' => 'Weekly Test', 'custom' => 'Custom Exam']],
                ['name' => 'exam_date', 'label' => 'Exam Date', 'type' => 'date'],
                ['name' => 'term', 'label' => 'Term'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
            ],
        ];
    }
}