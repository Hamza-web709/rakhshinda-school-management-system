<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolBranch extends Model
{
    protected $fillable = [
        'school_id',
        'name',
        'code',
        'campus_number',
        'phone',
        'email',
        'address',
        'principal_name',
        'map_url',
        'status',
        'sort_order',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'school_branch_id');
    }

    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class, 'school_branch_id');
    }

    public function parents(): HasMany
    {
        return $this->hasMany(SchoolParent::class, 'school_branch_id');
    }

    public function fees(): HasMany
    {
        return $this->hasMany(Fee::class, 'school_branch_id');
    }

    public function feePayments(): HasMany
    {
        return $this->hasMany(FeePayment::class, 'school_branch_id');
    }

    public function assignedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'school_branch_user')->withTimestamps();
    }

    public function feeManagers(): BelongsToMany
    {
        return $this->assignedUsers()->whereHas('role', fn ($query) => $query->where('slug', 'fee_manager'));
    }
}
