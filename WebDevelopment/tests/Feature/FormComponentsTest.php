<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormComponentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_student_submission_is_accepted(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('students.store'), [
                'name' => 'Jamie Student',
                'email' => 'jamie@example.test',
                'phone' => '555-0100',
                'address' => '10 Example Street',
                'date_of_birth' => '2000-01-01',
            ])
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'name' => 'Jamie Student',
            'email' => 'jamie@example.test',
        ]);
    }

    public function test_invalid_course_submission_shows_error_and_preserves_old_value(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('courses.create'))
            ->post(route('courses.store'), [
                'name' => 'Preserved Course',
                'description' => 'A course description.',
                'duration' => 'not-an-integer',
                'fee' => '10',
                'difficulty' => 'Easy',
                'is_active' => '1',
            ])
            ->assertRedirect(route('courses.create'))
            ->assertSessionHasErrors('duration');

        $this->get(route('courses.create'))
            ->assertOk()
            ->assertSeeText('The duration field must be an integer.')
            ->assertSee('value="not-an-integer"', false)
            ->assertSee('text-red-600', false);
    }

    public function test_invalid_student_submission_shows_error_and_preserves_old_value(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('students.create'))
            ->post(route('students.store'), [
                'name' => 'Jamie Student',
                'email' => 'not-an-email',
                'phone' => '555-0100',
                'address' => '10 Example Street',
                'date_of_birth' => '2000-01-01',
            ])
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors('email');

        $this->get(route('students.create'))
            ->assertOk()
            ->assertSeeText('The email field must be a valid email address.')
            ->assertSee('value="not-an-email"', false)
            ->assertSee('text-red-600', false);
    }
}
