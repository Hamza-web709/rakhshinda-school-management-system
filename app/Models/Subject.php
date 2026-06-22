<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = ['school_id', 'name', 'code', 'type', 'status'];

    public function school(): BelongsTo { return $this->belongsTo(School::class); }
    public function classes(): BelongsToMany { return $this->belongsToMany(SchoolClass::class, 'class_subjects', 'subject_id', 'class_id')->withTimestamps(); }
    public function teachers(): BelongsToMany { return $this->belongsToMany(Teacher::class, 'teacher_subjects')->withPivot(['class_id', 'section_id'])->withTimestamps(); }
    public function marks(): HasMany { return $this->hasMany(Mark::class); }
}