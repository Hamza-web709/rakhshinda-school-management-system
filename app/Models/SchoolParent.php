<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SchoolParent extends Model
{
    protected $table = 'parents';
    protected $fillable = ['school_id', 'school_branch_id', 'user_id', 'full_name', 'email', 'phone', 'cnic', 'address', 'relationship', 'status'];

    public function school(): BelongsTo { return $this->belongsTo(School::class); }
    public function branch(): BelongsTo { return $this->belongsTo(SchoolBranch::class, 'school_branch_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function students(): BelongsToMany { return $this->belongsToMany(Student::class, 'student_parent', 'parent_id', 'student_id')->withTimestamps(); }
}
