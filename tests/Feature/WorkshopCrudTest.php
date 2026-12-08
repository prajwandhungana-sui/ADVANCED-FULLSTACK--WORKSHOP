<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_crud(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/students', [
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'phone' => '123456789',
            'address' => 'Test Address',
            'date_of_birth' => '2000-01-01',
        ])->assertRedirect('/students');

        $student = Student::where('email', 'test@example.com')->firstOrFail();
        $this->get("/students/{$student->id}")->assertOk()->assertSee('Test Student');

        $this->put("/students/{$student->id}", [
            'name' => 'Updated Student',
            'email' => 'test@example.com',
            'phone' => '987654321',
            'address' => 'Updated Address',
            'date_of_birth' => '2000-01-01',
        ])->assertRedirect("/students/{$student->id}");

        $this->assertDatabaseHas('students', ['name' => 'Updated Student']);
        $this->delete("/students/{$student->id}")->assertRedirect('/students');
        $this->assertDatabaseMissing('students', ['email' => 'test@example.com']);
    }

    public function test_course_crud(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/courses', [
            'name' => 'Laravel Basics',
            'description' => 'Learn Laravel',
            'duration' => 8,
            'fee' => 249.50,
            'difficulty' => 'Easy',
            'is_active' => 1,
        ])->assertRedirect('/courses');

        $course = Course::where('name', 'Laravel Basics')->firstOrFail();
        $this->get("/courses/{$course->id}")->assertOk()->assertSee('Laravel Basics');

        $this->put("/courses/{$course->id}", [
            'name' => 'Laravel Advanced',
            'description' => 'Learn advanced Laravel',
            'duration' => 12,
            'fee' => 499,
            'difficulty' => 'Hard',
            'is_active' => 1,
        ])->assertRedirect("/courses/{$course->id}");

        $this->assertDatabaseHas('courses', ['name' => 'Laravel Advanced', 'difficulty' => 'Hard']);
        $this->delete("/courses/{$course->id}")->assertRedirect('/courses');
        $this->assertDatabaseMissing('courses', ['name' => 'Laravel Advanced']);
    }

    public function test_student_validation(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/students', [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
        ])->assertSessionHasErrors(['name', 'email', 'phone']);
    }

    public function test_course_validation(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/courses', [
            'name' => '',
            'duration' => 0,
            'fee' => -1,
            'difficulty' => 'Unknown',
        ])->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);
    }
}
