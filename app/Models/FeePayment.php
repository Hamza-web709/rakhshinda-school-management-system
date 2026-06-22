<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeePayment extends Model
{
    protected $fillable = ['school_id', 'school_branch_id', 'fee_id', 'student_id', 'amount_paid', 'payment_date', 'payment_method', 'receipt_number', 'notes', 'received_by'];
    protected $casts = ['payment_date' => 'date', 'amount_paid' => 'decimal:2'];

    public function school(): BelongsTo { return $this->belongsTo(School::class); }
    public function branch(): BelongsTo { return $this->belongsTo(SchoolBranch::class, 'school_branch_id'); }
    public function fee(): BelongsTo { return $this->belongsTo(Fee::class); }
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
    public function receiver(): BelongsTo { return $this->belongsTo(User::class, 'received_by'); }
}
