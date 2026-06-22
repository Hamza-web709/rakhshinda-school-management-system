<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ClassSectionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_class_form_uses_allowed_section_cards(): void
    {
        $admin = $this->schoolAdmin();

        $this->actingAs($admin)
            ->get(route('admin.classes.create'))
            ->assertOk()
            ->assertSee('section-option-card', false)
            ->assertSee('Section A')
            ->assertSee('Section B')
            ->assertDontSee('Section C');
    }

    public function test_admin_can_create_class_with_allowed_sections(): void
    {
        $admin = $this->schoolAdmin();

        $this->actingAs($admin)->post(route('admin.classes.store'), [
            'name' => 'Class 9',
            'code' => 'C9',
            'sort_order' => 9,
            'status' => 'active',
            'sections' => ['A', 'B'],
        ])->assertRedirect(route('admin.classes.index'));

        $class = SchoolClass::where('school_id', $admin->school_id)
            ->where('name', 'Class 9')
            ->firstOrFail();

        $this->assertEqualsCanonicalizing(['A', 'B'], $class->sections()->pluck('name')->all());
        $this->assertSame(2, $class->sections()->count());
        $this->assertSame(2, SchoolClass::withCount('sections')->findOrFail($class->id)->sections_count);
    }

    public function test_update_adds_missing_sections_without_duplicates(): void
    {
        $admin = $this->schoolAdmin();
        $class = SchoolClass::create([
            'school_id' => $admin->school_id,
            'name' => 'Class 10',
            'code' => 'C10',
            'sort_order' => 10,
            'status' => 'active',
        ]);

        Section::create([
            'school_id' => $admin->school_id,
            'class_id' => $class->id,
            'name' => 'A',
            'status' => 'active',
        ]);

        $this->actingAs($admin)->put(route('admin.classes.update', $class), [
            'name' => 'Class 10',
            'code' => 'C10',
            'sort_order' => 10,
            'status' => 'active',
            'sections' => ['A', 'B', 'A'],
        ])->assertRedirect(route('admin.classes.index'));

        $this->assertEqualsCanonicalizing(['A', 'B'], $class->sections()->pluck('name')->all());
        $this->assertSame(2, $class->sections()->count());
    }

    public function test_section_c_is_rejected_for_classes(): void
    {
        $admin = $this->schoolAdmin();

        $this->actingAs($admin)->post(route('admin.classes.store'), [
            'name' => 'Class 11',
            'code' => 'C11',
            'sort_order' => 11,
            'status' => 'active',
            'sections' => ['C'],
        ])->assertSessionHasErrors('sections.0');

        $this->assertDatabaseMissing('classes', [
            'school_id' => $admin->school_id,
            'name' => 'Class 11',
        ]);
    }

    public function test_bulk_import_accepts_section_labels_and_rejects_section_c(): void
    {
        $admin = $this->schoolAdmin();
        $class = SchoolClass::create([
            'school_id' => $admin->school_id,
            'name' => 'Class 9',
            'code' => 'C9',
            'sort_order' => 9,
            'status' => 'active',
        ]);

        foreach (['A', 'B'] as $sectionName) {
            Section::create([
                'school_id' => $admin->school_id,
                'class_id' => $class->id,
                'name' => $sectionName,
                'status' => 'active',
            ]);
        }

        $csv = implode("\n", [
            'student_name,date_of_birth,class,section,parent_name,admission_number',
            'Ali Test,19-04-2007,Class 9,Section A,Parent One,ADM-900',
            'Sara Test,15-03-2008,Class 9,Section C,Parent Two,ADM-901',
        ]);

        $this->actingAs($admin)->post(route('admin.students.import.preview'), [
            'csv_file' => UploadedFile::fake()->createWithContent('students.csv', $csv),
        ])
            ->assertOk()
            ->assertSee('Valid')
            ->assertSee('Invalid section. Only A and B are allowed.');
    }

    private function schoolAdmin(): User
    {
        $this->seed();

        return User::where('email', 'admin@example.com')->firstOrFail();
    }
}
