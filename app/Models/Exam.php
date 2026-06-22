<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    protected $fillable = ['school_id', 'name', 'type', 'exam_date', 'term', 'status'];
    protected $casts = ['exam_date' => 'date'];

    public function school(): BelongsTo { return $this->belongsTo(School::class); }
    public function marks(): HasMany { return $this->hasMany(Mark::class); }
}