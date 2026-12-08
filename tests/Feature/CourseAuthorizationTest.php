<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_application_routes_to_login(): void
    {
        foreach (['/courses', '/courses/create', '/students', '/students/create'] as $uri) {
            $this->get($uri)->assertRedirect(route('login'));
        }

        $this->post('/courses')->assertRedirect(route('login'));
        $this->post('/students')->assertRedirect(route('login'));
        $this->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_manage_course_gate_allows_admin_and_owner_only(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = $this->createAdmin();
        $course = $owner->courses()->create($this->courseAttributes('Private Course'));

        $this->assertTrue($owner->can('manage-course', $course));
        $this->assertFalse($otherUser->can('manage-course', $course));
        $this->assertTrue($admin->can('manage-course', $course));
    }

    public function test_users_only_see_their_courses_and_cannot_assign_a_different_owner(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $owner->courses()->create($this->courseAttributes('My Course'));
        $otherUser->courses()->create($this->courseAttributes('Private Course'));

        $this->actingAs($owner)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('My Course')
            ->assertDontSee('Private Course');

        $this->post(route('courses.store'), [
            ...$this->courseAttributes('Owned Course'),
            'user_id' => $otherUser->id,
        ])->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'name' => 'Owned Course',
            'user_id' => $owner->id,
        ]);
    }

    public function test_non_owner_cannot_view_edit_update_or_delete_a_course(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = $owner->courses()->create($this->courseAttributes('Private Course'));

        $this->actingAs($otherUser);

        $this->get(route('courses.show', $course))->assertForbidden();
        $this->get(route('courses.edit', $course))->assertForbidden();
        $this->put(route('courses.update', $course), $this->courseAttributes('Tampered Course'))
            ->assertForbidden();
        $this->delete(route('courses.destroy', $course))->assertForbidden();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Private Course',
            'user_id' => $owner->id,
        ]);
    }

    public function test_admin_can_manage_courses_owned_by_other_users(): void
    {
        $owner = User::factory()->create();
        $admin = $this->createAdmin();
        $course = $owner->courses()->create($this->courseAttributes('Admin Managed Course'));

        $this->actingAs($admin)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Admin Managed Course');

        $this->get(route('courses.show', $course))->assertOk();
        $this->get(route('courses.edit', $course))->assertOk();
        $this->put(route('courses.update', $course), $this->courseAttributes('Updated by Admin'))
            ->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated by Admin',
            'user_id' => $owner->id,
        ]);

        $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_students_are_shared_between_authenticated_users(): void
    {
        $creator = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($creator)->post(route('students.store'), [
            'name' => 'Shared Student',
            'email' => 'student@example.com',
            'phone' => '123456789',
            'address' => 'Institute Address',
            'date_of_birth' => '2000-01-01',
        ])->assertRedirect(route('students.index'));

        $student = Student::where('email', 'student@example.com')->firstOrFail();

        $this->actingAs($otherUser)
            ->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('Shared Student');

        $this->put(route('students.update', $student), [
            'name' => 'Updated Shared Student',
            'email' => 'student@example.com',
            'phone' => '987654321',
            'address' => 'Updated Institute Address',
            'date_of_birth' => '2000-01-01',
        ])->assertRedirect(route('students.show', $student));

        $this->assertDatabaseHas('students', ['name' => 'Updated Shared Student']);
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    /**
     * @return array{name: string, description: string, duration: int, fee: float, difficulty: string, is_active: bool}
     */
    private function courseAttributes(string $name): array
    {
        return [
            'name' => $name,
            'description' => 'Course description',
            'duration' => 8,
            'fee' => 249.50,
            'difficulty' => 'Easy',
            'is_active' => true,
        ];
    }
}
