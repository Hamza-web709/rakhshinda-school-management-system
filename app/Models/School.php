<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    protected $fillable = ['name', 'slug', 'email', 'phone', 'address', 'logo', 'academic_year', 'currency', 'status'];

    public function users(): HasMany { return $this->hasMany(User::class); }
    public function branches(): HasMany { return $this->hasMany(SchoolBranch::class); }
    public function students(): HasMany { return $this->hasMany(Student::class); }
    public function teachers(): HasMany { return $this->hasMany(Teacher::class); }
    public function parents(): HasMany { return $this->hasMany(SchoolParent::class); }
    public function classes(): HasMany { return $this->hasMany(SchoolClass::class); }
    public function subjects(): HasMany { return $this->hasMany(Subject::class); }
}
