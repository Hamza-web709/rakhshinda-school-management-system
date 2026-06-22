<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdmissionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::with(['class', 'section'])
            ->where('school_id', $this->schoolId())
            ->when($request->date_from, fn ($q, $date) => $q->whereDate('admission_date', '>=', $date))
            ->when($request->date_to, fn ($q, $date) => $q->whereDate('admission_date', '<=', $date))
            ->when($request->class_id, fn ($q, $id) => $q->where('class_id', $id))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status));

        $classWiseAdmissions = SchoolClass::where('school_id', $this->schoolId())
            ->withCount(['students as admissions_count' => function ($q) use ($request) {
                $q->when($request->date_from, fn ($sub, $date) => $sub->whereDate('admission_date', '>=', $date))
                    ->when($request->date_to, fn ($sub, $date) => $sub->whereDate('admission_date', '<=', $date))
                    ->when($request->status, fn ($sub, $status) => $sub->where('status', $status));
            }])
            ->orderBy('sort_order')
            ->get();

        return view('admin.admissions.index', [
            'admissions' => (clone $query)->orderByDesc('admission_date')->latest()->paginate(15)->withQueryString(),
            'classes' => SchoolClass::where('school_id', $this->schoolId())->orderBy('sort_order')->get(),
            'stats' => [
                'total' => (clone $query)->count(),
                'thisMonth' => Student::where('school_id', $this->schoolId())
                    ->whereDate('admission_date', '>=', now()->startOfMonth()->toDateString())
                    ->count(),
                'active' => Student::where('school_id', $this->schoolId())->where('status', 'active')->count(),
                'inactive' => Student::where('school_id', $this->schoolId())->where('status', 'inactive')->count(),
            ],
            'classWiseAdmissions' => $classWiseAdmissions,
        ]);
    }
}
