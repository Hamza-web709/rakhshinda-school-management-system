<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Student extends Model
{
    protected $fillable = [
        'school_id', 'school_branch_id', 'user_id', 'class_id', 'section_id', 'admission_number', 'full_name',
        'father_name', 'mother_name', 'gender', 'date_of_birth', 'phone', 'email', 'address',
        'roll_number', 'admission_date', 'photo', 'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'admission_date' => 'date',
    ];

    public function school(): BelongsTo { return $this->belongsTo(School::class); }
    public function branch(): BelongsTo { return $this->belongsTo(SchoolBranch::class, 'school_branch_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function class(): BelongsTo { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function section(): BelongsTo { return $this->belongsTo(Section::class); }
    public function parents(): BelongsToMany { return $this->belongsToMany(SchoolParent::class, 'student_parent', 'student_id', 'parent_id')->withTimestamps(); }
    public function attendances(): HasMany { return $this->hasMany(Attendance::class); }
    public function marks(): HasMany { return $this->hasMany(Mark::class); }
    public function fees(): HasMany { return $this->hasMany(Fee::class); }
    public function leaves(): HasMany { return $this->hasMany(LeaveRequest::class); }

    public function getPhotoUrlAttribute(): string
    {
        if (! $this->photo) {
            return 'https://ui-avatars.com/api/?name=' . urlencode($this->full_name) . '&background=243b6b&color=fff';
        }

        if (Str::startsWith($this->photo, ['http://', 'https://', '/'])) {
            return $this->photo;
        }

        return Storage::disk('public')->url($this->photo);
    }

    public function attendancePercentage(?string $month = null): float
    {
        $query = $this->attendances();
        if ($month) {
            $query->where('attendance_date', 'like', $month . '%');
        }
        $total = (clone $query)->count();
        if ($total === 0) {
            return 0;
        }
        $positive = (clone $query)->whereIn('status', ['present', 'late'])->count();
        return round(($positive / $total) * 100, 1);
    }
}
