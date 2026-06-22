<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    protected $table = 'leaves';
    protected $fillable = ['school_id', 'school_branch_id', 'student_id', 'user_id', 'from_date', 'to_date', 'reason', 'status', 'remarks', 'reviewed_by'];
    protected $casts = ['from_date' => 'date', 'to_date' => 'date'];

    public function school(): BelongsTo { return $this->belongsTo(School::class); }
    public function branch(): BelongsTo { return $this->belongsTo(SchoolBranch::class, 'school_branch_id'); }
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
}
