<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notice extends Model
{
    protected $fillable = ['school_id', 'school_branch_id', 'class_id', 'title', 'body', 'audience', 'priority', 'notice_date', 'published_at', 'status', 'created_by'];
    protected $casts = ['notice_date' => 'date', 'published_at' => 'datetime'];

    public function school(): BelongsTo { return $this->belongsTo(School::class); }
    public function branch(): BelongsTo { return $this->belongsTo(SchoolBranch::class, 'school_branch_id'); }
    public function class(): BelongsTo { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
