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
        /*
        |--------------------------------------------------------------------------
        | Roles
        |--------------------------------------------------------------------------
        */

        $roles = collect([
            ['name' => 'Super Admin', 'slug' => 'super_admin'],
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

        /*
        |--------------------------------------------------------------------------
        | School
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | Settings
        |--------------------------------------------------------------------------
        */

        Setting::updateOrCreate(
            ['school_id' => $school->id, 'key' => 'report_footer'],
            ['value' => 'This is a computer generated report.']
        );

        /*
        |--------------------------------------------------------------------------
        | Main Branch
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | Demo Login Users
        |--------------------------------------------------------------------------
        */

        $users = [
            [
                'name' => 'Super Admin',
                'username' => 'superadmin',
                'email' => 'superadmin@example.com',
                'role' => 'super_admin',
                'password' => 'password',
            ],
            [
                'name' => 'School Admin',
                'username' => 'admin',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'password' => 'password',
            ],
            [
                'name' => 'Teacher',
                'username' => 'teacher',
                'email' => 'teacher@example.com',
                'role' => 'teacher',
                'password' => 'password',
            ],
            [
                'name' => 'Student',
                'username' => 'student',
                'email' => 'student@example.com',
                'role' => 'student',
                'password' => 'password',
            ],
            [
                'name' => 'Parent',
                'username' => 'parent',
                'email' => 'parent@example.com',
                'role' => 'parent',
                'password' => 'password',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'username' => $user['username'],
                    'school_id' => $school->id,
                    'school_branch_id' => $mainBranch->id,
                    'role_id' => $roles[$user['role']]->id,
                    'password' => Hash::make($user['password']),
                    'status' => 'active',
                ]
            );
        }
    }
}
