<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\School;
use App\Models\SchoolBranch;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = collect([
            ['name' => 'Admin', 'slug' => 'admin'],
            ['name' => 'Fee Manager', 'slug' => 'fee_manager'],
            ['name' => 'Teacher', 'slug' => 'teacher'],
            ['name' => 'Student', 'slug' => 'student'],
            ['name' => 'Parent', 'slug' => 'parent'],
        ])->mapWithKeys(fn (array $role) => [
            $role['slug'] => Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            ),
        ]);

        $school = School::updateOrCreate(
            ['slug' => 'rakhshinda-public-secondary-school'],
            [
                'name' => 'Rakhshinda Public Secondary School',
                'email' => 'info@rakhshindapublicschool.test',
                'phone' => '+92 300 111 2222',
                'address' => 'Rakhshinda Public Secondary School, Karachi, Pakistan',
                'academic_year' => '2026-2027',
                'currency' => 'PKR',
                'status' => 'active',
            ]
        );

        Setting::updateOrCreate(
            ['school_id' => $school->id, 'key' => 'report_footer'],
            ['value' => 'This is a computer generated report.']
        );

        $mainBranch = SchoolBranch::updateOrCreate(
            ['school_id' => $school->id, 'code' => 'MAIN'],
            [
                'name' => 'Main Campus',
                'campus_number' => '1',
                'phone' => $school->phone,
                'email' => $school->email,
                'address' => $school->address,
                'principal_name' => 'Campus Principal',
                'status' => 'active',
                'sort_order' => 1,
            ]
        );

        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            [
                'name' => env('ADMIN_NAME', 'Admin'),
                'username' => env('ADMIN_USERNAME', 'admin'),
                'school_id' => $school->id,
                'school_branch_id' => $mainBranch->id,
                'role_id' => $roles['admin']->id,
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
                'status' => 'active',
            ]
        );
    }
}
