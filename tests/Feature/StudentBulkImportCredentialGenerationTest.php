<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\SchoolParent;
use App\Models\Section;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentBulkImportCredentialGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_import_template_excludes_generated_credential_columns(): void
    {
        $admin = $this->schoolAdmin();

        $content = $this->actingAs($admin)
            ->get(route('admin.students.import.template'))
            ->assertOk()
            ->streamedContent();

        $headers = str_getcsv(strtok($content, "\n"));

        $this->assertContains('admission_number', $headers);
        $this->assertContains('student_name', $headers);
        $this->assertContains('parent_name', $headers);
        $this->assertNotContains('student_username', $headers);
        $this->assertNotContains('username', $headers);
        $this->assertNotContains('student_email', $headers);
        $this->assertNotContains('email', $headers);
        $this->assertNotContains('student_password', $headers);
        $this->assertNotContains('password', $headers);
        $this->assertNotContains('parent_username', $headers);
        $this->assertNotContains('parent_email', $headers);
        $this->assertNotContains('parent_password', $headers);
        $this->assertNotContains('user_id', $headers);
    }

    public function test_student_import_generates_student_and_parent_credentials(): void
    {
        $admin = $this->schoolAdmin();
        $schoolClass = SchoolClass::create([
            'school_id' => $admin->school_id,
            'name' => 'Class 5',
            'code' => 'C5',
            'sort_order' => 5,
            'status' => 'active',
        ]);
        Section::create([
            'school_id' => $admin->school_id,
            'class_id' => $schoolClass->id,
            'name' => 'A',
            'capacity' => 40,
            'status' => 'active',
        ]);

        $csv = implode("\n", [
            implode(',', [
                'admission_number',
                'student_name',
                'father_name',
                'mother_name',
                'gender',
                'date_of_birth',
                'class',
                'section',
                'roll_number',
                'admission_date',
                'student_phone',
                'address',
                'profile_photo',
                'parent_name',
                'parent_phone',
                'parent_cnic',
                'relationship',
                'status',
            ]),
            implode(',', [
                '00876',
                'Muhammad Usman Ali',
                'Muhammad Ali',
                'Ayesha Ali',
                'Male',
                '19-04-2007',
                'Class 5',
                'A',
                '12',
                '2026-06-06',
                '03001234567',
                'Karachi',
                '',
                'Muhammad Ali',
                '03009876543',
                '42101-1234567-1',
                'Father',
                'Active',
            ]),
        ]);

        $path = tempnam(sys_get_temp_dir(), 'student-import-');
        file_put_contents($path, $csv);
        $file = new UploadedFile($path, 'students.csv', 'text/csv', null, true);

        $this->actingAs($admin)
            ->post(route('admin.students.import.preview'), ['csv_file' => $file])
            ->assertOk()
            ->assertSee('usman@00876')
            ->assertSee('parent_usman@00876')
            ->assertSee('usman.00876@student.rgs.local')
            ->assertSee('parent.usman.00876@parent.rgs.local');

        $batch = session('student_import');

        $this->assertNotEmpty($batch['token'] ?? null);

        $this->actingAs($admin)
            ->post(route('admin.students.import.confirm'), ['import_token' => $batch['token']])
            ->assertOk();

        $studentUser = User::where('username', 'usman@00876')->first();
        $parentUser = User::where('username', 'parent_usman@00876')->first();

        $this->assertNotNull($studentUser);
        $this->assertSame('usman.00876@student.rgs.local', $studentUser->email);
        $this->assertTrue(Hash::check('00876@1904', $studentUser->password));

        $this->assertNotNull($parentUser);
        $this->assertSame('parent.usman.00876@parent.rgs.local', $parentUser->email);
        $this->assertTrue(Hash::check('00876@1904', $parentUser->password));

        $student = Student::where('admission_number', '00876')->first();
        $parent = SchoolParent::where('user_id', $parentUser->id)->first();

        $this->assertNotNull($student);
        $this->assertSame($studentUser->id, $student->user_id);
        $this->assertSame('Muhammad Ali', $student->father_name);
        $this->assertSame('Ayesha Ali', $student->mother_name);
        $this->assertSame('2026-06-06', $student->admission_date?->toDateString());
        $this->assertNotNull($parent);
        $this->assertSame('42101-1234567-1', $parent->cnic);
        $this->assertTrue($student->parents()->where('parents.id', $parent->id)->exists());

        auth()->logout();
        $this->post(route('login.store'), [
            'login' => 'usman@00876',
            'password' => '00876@1904',
        ])->assertRedirect(route('student.dashboard'));

        auth()->logout();
        $this->post(route('login.store'), [
            'login' => 'parent_usman@00876',
            'password' => '00876@1904',
        ])->assertRedirect(route('parent.dashboard'));
    }

    private function schoolAdmin(): User
    {
        $school = School::create([
            'name' => 'Rakhshinda Group of Schools',
            'slug' => 'rgs',
            'email' => 'school@example.com',
            'status' => 'active',
        ]);

        $adminRole = Role::create(['name' => 'School Admin', 'slug' => 'school_admin']);
        Role::create(['name' => 'Student', 'slug' => 'student']);
        Role::create(['name' => 'Parent', 'slug' => 'parent']);

        return User::create([
            'school_id' => $school->id,
            'role_id' => $adminRole->id,
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'status' => 'active',
        ]);
    }
}
