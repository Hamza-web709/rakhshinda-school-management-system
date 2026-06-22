<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $table = 'classes';
    protected $fillable = ['school_id', 'name', 'code', 'sort_order', 'status'];

    public function school(): BelongsTo { return $this->belongsTo(School::class); }
    public function sections(): HasMany { return $this->hasMany(Section::class, 'class_id'); }
    public function students(): HasMany { return $this->hasMany(Student::class, 'class_id'); }
    public function subjects(): BelongsToMany { return $this->belongsToMany(Subject::class, 'class_subjects', 'class_id', 'subject_id')->withTimestamps(); }
}