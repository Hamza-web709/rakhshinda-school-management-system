<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Teacher extends Model
{
    protected $fillable = [
        'school_id', 'school_branch_id', 'user_id', 'full_name', 'email', 'phone', 'gender', 'qualification',
        'specialization', 'address', 'joining_date', 'salary', 'photo', 'status',
    ];

    protected $casts = ['joining_date' => 'date'];

    public function school(): BelongsTo { return $this->belongsTo(School::class); }
    public function branch(): BelongsTo { return $this->belongsTo(SchoolBranch::class, 'school_branch_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function subjects(): BelongsToMany { return $this->belongsToMany(Subject::class, 'teacher_subjects')->withPivot(['class_id', 'section_id'])->withTimestamps()->distinct(); }
    public function classes(): BelongsToMany { return $this->belongsToMany(SchoolClass::class, 'teacher_subjects', 'teacher_id', 'class_id')->withTimestamps()->distinct(); }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo ? Storage::url($this->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($this->full_name) . '&background=2f855a&color=fff';
    }
}
