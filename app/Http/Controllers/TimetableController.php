<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TimetableController extends Controller
{
    public function index(Request $request): View
    {
        $periods = Timetable::with(['class', 'section', 'subject', 'teacher'])
            ->where('school_id', $this->schoolId())
            ->when($request->class_id, fn ($q, $id) => $q->where('class_id', $id))
            ->when($request->section_id, fn ($q, $id) => $q->where('section_id', $id))
            ->when($request->day, fn ($q, $day) => $q->where('day_of_week', $day))
            ->orderBy('start_time')
            ->get()
            ->sortBy(fn (Timetable $period) => array_search($period->day_of_week, array_keys($this->days()), true) . $period->start_time);

        return view('admin.timetable.index', [
            'periods' => $periods,
            'periodsByDay' => $periods->groupBy('day_of_week'),
            'days' => $this->days(),
            'classes' => SchoolClass::where('school_id', $this->schoolId())->orderBy('sort_order')->get(),
            'sections' => Section::where('school_id', $this->schoolId())->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.timetable.form', $this->payload(new Timetable(), route('admin.timetable.store'), 'POST', 'Add Timetable Period'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Timetable::create($data + ['school_id' => $this->schoolId()]);

        return redirect()->route('admin.timetable.index', $request->only(['class_id', 'section_id', 'day']))
            ->with('success', 'Timetable period created.');
    }

    public function edit(Timetable $timetable): View
    {
        abort_if($timetable->school_id !== $this->schoolId(), 403);

        return view('admin.timetable.form', $this->payload($timetable, route('admin.timetable.update', $timetable), 'PUT', 'Edit Timetable Period'));
    }

    public function update(Request $request, Timetable $timetable): RedirectResponse
    {
        abort_if($timetable->school_id !== $this->schoolId(), 403);

        $timetable->update($this->validated($request, $timetable));

        return redirect()->route('admin.timetable.index', $request->only(['class_id', 'section_id', 'day']))
            ->with('success', 'Timetable period updated.');
    }

    public function destroy(Timetable $timetable): RedirectResponse
    {
        abort_if($timetable->school_id !== $this->schoolId(), 403);

        $timetable->delete();

        return redirect()->route('admin.timetable.index')->with('success', 'Timetable period deleted.');
    }

    private function validated(Request $request, ?Timetable $timetable = null): array
    {
        $data = $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')->where('school_id', $this->schoolId())],
            'section_id' => ['nullable', Rule::exists('sections', 'id')->where('school_id', $this->schoolId())],
            'subject_id' => ['required', Rule::exists('subjects', 'id')->where('school_id', $this->schoolId())],
            'teacher_id' => ['nullable', Rule::exists('teachers', 'id')->where('school_id', $this->schoolId())],
            'day_of_week' => ['required', Rule::in(array_keys($this->days()))],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        if (! empty($data['section_id'])) {
            $sectionBelongsToClass = Section::where('school_id', $this->schoolId())
                ->where('class_id', $data['class_id'])
                ->where('id', $data['section_id'])
                ->exists();

            if (! $sectionBelongsToClass) {
                back()->withErrors(['section_id' => 'Selected section does not belong to the selected class.'])->throwResponse();
            }
        }

        $duplicate = Timetable::where('school_id', $this->schoolId())
            ->where('class_id', $data['class_id'])
            ->where('section_id', $data['section_id'] ?? null)
            ->where('day_of_week', $data['day_of_week'])
            ->where('start_time', $data['start_time'])
            ->where('end_time', $data['end_time'])
            ->when($timetable, fn ($q) => $q->whereKeyNot($timetable->id))
            ->exists();

        if ($duplicate) {
            back()->withErrors(['start_time' => 'A period already exists for this class, section, day, and time.'])->throwResponse();
        }

        return $data;
    }

    private function payload(Timetable $timetable, string $action, string $method, string $title): array
    {
        return [
            'title' => $title,
            'action' => $action,
            'method' => $method,
            'timetable' => $timetable,
            'days' => $this->days(),
            'classes' => SchoolClass::where('school_id', $this->schoolId())->orderBy('sort_order')->get(),
            'sections' => Section::where('school_id', $this->schoolId())->orderBy('name')->get(),
            'subjects' => Subject::where('school_id', $this->schoolId())->orderBy('name')->get(),
            'teachers' => Teacher::where('school_id', $this->schoolId())->orderBy('full_name')->get(),
        ];
    }

    private function days(): array
    {
        return [
            'monday' => 'Monday',
            'tuesday' => 'Tuesday',
            'wednesday' => 'Wednesday',
            'thursday' => 'Thursday',
            'friday' => 'Friday',
            'saturday' => 'Saturday',
            'sunday' => 'Sunday',
        ];
    }
}
