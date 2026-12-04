<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WorkshopAuthenticationAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_open_login_and_registration_pages(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_registration_validates_input(): void
    {
        $this->from('/register')
            ->post('/register', [
                'name' => '',
                'email' => 'not-an-email',
                'password' => 'password-one',
                'password_confirmation' => 'password-two',
            ])
            ->assertRedirect('/register')
            ->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_registration_assigns_user_role_and_hashes_password(): void
    {
        $this->post('/register', [
            'name' => 'New User',
            'email' => 'new-user@example.test',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
            'role' => 'admin',
        ])->assertRedirect('/courses')
            ->assertAuthenticated();

        $user = User::where('email', 'new-user@example.test')->firstOrFail();

        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('correct-horse-battery', $user->password));
        $this->assertNotSame('correct-horse-battery', $user->password);
    }

    public function test_login_authenticates_valid_credentials_and_regenerates_session(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('valid-password'),
        ]);

        $this->get('/login');
        $sessionIdBeforeLogin = $this->app['session']->getId();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'valid-password',
        ])->assertRedirect('/courses')
            ->assertAuthenticatedAs($user);

        $this->assertNotSame($sessionIdBeforeLogin, $this->app['session']->getId());
    }

    public function test_invalid_login_returns_an_error(): void
    {
        $this->from('/login')
            ->post('/login', [
                'email' => 'missing@example.test',
                'password' => 'wrong-password',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email')
            ->assertGuest();
    }

    public function test_course_and_student_routes_require_authentication(): void
    {
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');
    }

    public function test_logout_ends_the_authenticated_session(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login')
            ->assertGuest();
    }

    public function test_new_course_is_assigned_to_the_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/courses', $this->validCourseAttributes())
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'name' => 'Owned Course',
            'user_id' => $user->id,
        ]);
    }

    public function test_users_only_see_and_manage_their_own_courses(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownedCourse = $this->createCourse($owner, 'Owner Course');
        $otherCourse = $this->createCourse($otherUser, 'Other Course');

        $this->actingAs($owner)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Owner Course')
            ->assertDontSee('Other Course');

        $this->actingAs($otherUser)
            ->get(route('courses.show', $ownedCourse))
            ->assertForbidden();

        $this->get(route('courses.edit', $ownedCourse))
            ->assertForbidden();

        $this->put(route('courses.update', $ownedCourse), [])
            ->assertForbidden();

        $this->delete(route('courses.destroy', $ownedCourse))
            ->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $otherCourse->id]);
    }

    public function test_seeded_admin_can_see_and_manage_every_users_courses(): void
    {
        $this->seed(AdminSeeder::class);
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();
        $firstCourse = $this->createCourse($firstUser, 'First User Course');
        $secondCourse = $this->createCourse($secondUser, 'Second User Course');
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);

        $this->actingAs($admin)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('First User Course')
            ->assertSee('Second User Course');

        $this->get(route('courses.show', $firstCourse))->assertOk();
        $this->get(route('courses.edit', $secondCourse))->assertOk();
    }

    /**
     * @return array<string, int|string>
     */
    private function validCourseAttributes(): array
    {
        return [
            'name' => 'Owned Course',
            'description' => 'A course description.',
            'duration' => 8,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => 1,
        ];
    }

    private function createCourse(User $owner, string $name): Course
    {
        return Course::create([
            ...$this->validCourseAttributes(),
            'name' => $name,
            'user_id' => $owner->id,
        ]);
    }
}
