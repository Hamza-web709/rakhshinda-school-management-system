<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fee extends Model
{
    protected $fillable = ['school_id', 'school_branch_id', 'student_id', 'category', 'title', 'month', 'amount', 'due_date', 'status', 'notes'];
    protected $casts = ['due_date' => 'date', 'amount' => 'decimal:2'];

    public function school(): BelongsTo { return $this->belongsTo(School::class); }
    public function branch(): BelongsTo { return $this->belongsTo(SchoolBranch::class, 'school_branch_id'); }
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
    public function payments(): HasMany { return $this->hasMany(FeePayment::class); }

    public function paidAmount(): float
    {
        if ($this->relationLoaded('payments')) {
            return (float) $this->payments->sum('amount_paid');
        }

        return (float) $this->payments()->sum('amount_paid');
    }

    public function balance(): float
    {
        return max(0, (float) $this->amount - $this->paidAmount());
    }
}
