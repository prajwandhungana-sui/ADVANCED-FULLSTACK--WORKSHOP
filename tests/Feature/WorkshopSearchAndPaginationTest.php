<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopSearchAndPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_returns_only_the_authenticated_users_matching_courses(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $owner->courses()->create($this->courseAttributes('Laravel Foundations'));
        $owner->courses()->create($this->courseAttributes('Python Basics'));
        $otherUser->courses()->create($this->courseAttributes('Laravel Private'));

        $response = $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'Laravel']));

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Foundations'])
            ->assertJsonMissing(['name' => 'Laravel Private']);
    }

    public function test_admin_course_search_returns_matching_courses_owned_by_all_users(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $owner->courses()->create($this->courseAttributes('Laravel Foundations'));

        $response = $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Laravel']));

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Foundations']);
    }

    public function test_student_index_renders_without_initial_student_names(): void
    {
        Student::create($this->studentAttributes('Visible Only By Fetch'));
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertOk()
            ->assertDontSee('Visible Only By Fetch');
    }

    public function test_student_data_returns_first_and_second_pages_with_ten_records(): void
    {
        for ($index = 1; $index <= 12; $index++) {
            Student::create($this->studentAttributes("Student {$index}", "student{$index}@example.com"));
        }
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(10, 'students');

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 2]))
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(2, 'students');
    }

    public function test_student_search_returns_matching_records_and_page_one(): void
    {
        Student::create($this->studentAttributes('John Smith', 'john@example.com'));
        Student::create($this->studentAttributes('Jane Smith', 'jane@example.com'));
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'John', 'page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonCount(1, 'students')
            ->assertJsonFragment(['name' => 'John Smith'])
            ->assertJsonMissing(['name' => 'Jane Smith']);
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

    /**
     * @return array{name: string, email: string, phone: string, address: string, date_of_birth: string}
     */
    private function studentAttributes(string $name, ?string $email = null): array
    {
        return [
            'name' => $name,
            'email' => $email ?? 'student@example.com',
            'phone' => '123456789',
            'address' => 'Institute Address',
            'date_of_birth' => '2000-01-01',
        ];
    }
}
