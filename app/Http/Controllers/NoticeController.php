<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NoticeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Notice::with('class')->where('school_id', $this->schoolId());
        $role = auth()->user()->role?->slug;

        if ($role === 'teacher') {
            $teacher = $this->currentTeacherProfile();
            $classIds = $this->teacherAssignedClassIds($teacher);

            $query->where(function ($notice) use ($classIds) {
                $notice->where(function ($published) use ($classIds) {
                    $published->where('status', 'published')
                        ->where(function ($relevant) use ($classIds) {
                            $relevant->whereIn('audience', ['all', 'teacher'])
                                ->orWhereIn('class_id', $classIds);
                        });
                })->orWhere('created_by', auth()->id());
            });
        } elseif ($role !== 'admin') {
            $audience = str_replace('school_', '', $role);
            $query->whereIn('audience', ['all', $audience])->where('status', 'published');
        }

        $notices = $query->when($request->audience, fn ($q, $audience) => $q->where('audience', $audience))
            ->when($request->priority, fn ($q, $priority) => $q->where('priority', $priority))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest('notice_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.notices.index', compact('notices'));
    }

    public function create(): View
    {
        return view('admin.resources.form', $this->payload(new Notice(), route($this->noticeRoutePrefix() . '.notices.store'), 'POST', 'Add Notice'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        if (($data['status'] ?? null) === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        Notice::create($data + [
            'school_id' => $this->schoolId(),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route($this->noticeRoutePrefix() . '.notices.index')->with('success', 'Notice published.');
    }

    public function show(Notice $notice): View
    {
        abort_if($notice->school_id !== $this->schoolId(), 403);

        if (auth()->user()->hasRole('teacher')) {
            $teacher = $this->currentTeacherProfile();
            $classIds = $this->teacherAssignedClassIds($teacher);
            $canView = $notice->created_by === auth()->id()
                || ($notice->status === 'published' && (in_array($notice->audience, ['all', 'teacher'], true) || $classIds->contains((int) $notice->class_id)));

            abort_unless($canView, 403);
        }

        return view('admin.notices.show', compact('notice'));
    }

    public function edit(Notice $notice): View
    {
        abort_if($notice->school_id !== $this->schoolId(), 403);
        return view('admin.resources.form', $this->payload($notice, route('admin.notices.update', $notice), 'PUT', 'Edit Notice'));
    }

    public function update(Request $request, Notice $notice): RedirectResponse
    {
        abort_if($notice->school_id !== $this->schoolId(), 403);
        $data = $this->validated($request);
        if (($data['status'] ?? null) === 'published' && empty($data['published_at'])) {
            $data['published_at'] = $notice->published_at ?? now();
        }

        $notice->update($data);
        return redirect()->route('admin.notices.index')->with('success', 'Notice updated.');
    }

    public function destroy(Notice $notice): RedirectResponse
    {
        abort_if($notice->school_id !== $this->schoolId(), 403);
        $notice->delete();
        return redirect()->route('admin.notices.index')->with('success', 'Notice deleted.');
    }

    private function validated(Request $request): array
    {
        $isTeacher = auth()->user()?->hasRole('teacher');
        $allowedAudiences = $isTeacher ? ['all', 'teacher', 'student', 'parent'] : ['all', 'admin', 'teacher', 'student', 'parent'];
        $allowedStatuses = $isTeacher ? ['draft', 'published'] : ['draft', 'published', 'archived'];

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string'],
            'audience' => ['required', Rule::in($allowedAudiences)],
            'class_id' => ['nullable', Rule::exists('classes', 'id')->where('school_id', $this->schoolId())],
            'priority' => ['required', 'in:normal,important,urgent'],
            'notice_date' => ['required', 'date'],
            'status' => ['required', Rule::in($allowedStatuses)],
            'published_at' => ['nullable', 'date'],
        ]);

        if ($isTeacher && ! empty($data['class_id'])) {
            $teacher = $this->currentTeacherProfile();
            abort_unless($this->teacherCanAccessClass($teacher, $data['class_id']), 403);
        }

        return $data;
    }

    private function payload(Notice $notice, string $action, string $method, string $title): array
    {
        $teacher = $this->currentTeacherProfile();
        $classOptions = $teacher
            ? SchoolClass::where('school_id', $this->schoolId())->whereIn('id', $this->teacherAssignedClassIds($teacher))->pluck('name', 'id')
            : SchoolClass::where('school_id', $this->schoolId())->pluck('name', 'id');
        $audienceOptions = $teacher
            ? ['all' => 'All Users', 'teacher' => 'Teachers', 'student' => 'Students', 'parent' => 'Parents']
            : ['all' => 'All Users', 'admin' => 'Admins', 'teacher' => 'Teachers', 'student' => 'Students', 'parent' => 'Parents'];
        $statusOptions = $teacher
            ? ['published' => 'Published', 'draft' => 'Draft']
            : ['published' => 'Published', 'draft' => 'Draft', 'archived' => 'Archived'];

        return [
            'title' => $title,
            'subtitle' => 'Publish role-specific or class-specific announcements.',
            'action' => $action,
            'method' => $method,
            'model' => $notice,
            'backRoute' => route($this->noticeRoutePrefix() . '.notices.index'),
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'required' => true],
                ['name' => 'notice_date', 'label' => 'Notice Date', 'type' => 'date', 'required' => true],
                ['name' => 'audience', 'label' => 'Audience', 'type' => 'select', 'options' => $audienceOptions],
                ['name' => 'class_id', 'label' => 'Class Optional', 'type' => 'select', 'options' => $classOptions],
                ['name' => 'priority', 'label' => 'Priority', 'type' => 'select', 'options' => ['normal' => 'Normal', 'important' => 'Important', 'urgent' => 'Urgent']],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => $statusOptions],
                ['name' => 'published_at', 'label' => 'Published At', 'type' => 'datetime-local'],
                ['name' => 'body', 'label' => 'Notice Body', 'type' => 'textarea', 'span' => 12],
            ],
        ];
    }

    private function noticeRoutePrefix(): string
    {
        return auth()->user()?->hasRole('teacher') ? 'teacher' : 'admin';
    }
}
