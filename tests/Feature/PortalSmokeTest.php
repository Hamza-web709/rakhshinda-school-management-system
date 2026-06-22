<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_landing_page_loads(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('SchoolSphere');
    }

    public function test_school_admin_login_redirects_to_admin_dashboard(): void
    {
        $this->seed();

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs(User::where('email', 'admin@example.com')->first());
    }

    public function test_student_login_redirects_to_student_dashboard(): void
    {
        $this->seed();

        $response = $this->post('/login', [
            'email' => 'student@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs(User::where('email', 'student@example.com')->first());
    }

    public function test_student_cannot_access_admin_dashboard(): void
    {
        $this->seed();

        $student = User::where('email', 'student@example.com')->firstOrFail();

        $this->actingAs($student)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}
