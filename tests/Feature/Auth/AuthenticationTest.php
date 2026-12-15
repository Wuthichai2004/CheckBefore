<?php

namespace Tests\Feature\Auth;

use App\Models\Branch;
use App\Models\School;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertViewIs('auth.login');
    }

    public function test_super_admin_redirects_to_admin_dashboard_on_login(): void
    {
        $user = User::factory()->create(['username' => 'sa_test']);
        $user->assignRole('super-admin');

        $this->post(route('login.store'), [
            'username' => 'sa_test',
            'password' => 'password',
        ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_inspector_redirects_to_inspector_forms_on_login(): void
    {
        $school = School::create(['name' => 'School 1', 'is_active' => true]);
        $branch = Branch::create(['school_id' => $school->id, 'name' => 'Branch 1', 'is_active' => true]);

        $user = User::factory()->create([
            'username' => 'insp_test',
            'school_id' => $school->id,
            'branch_id' => $branch->id,
        ]);
        $user->assignRole('inspector');

        $this->post(route('login.store'), [
            'username' => 'insp_test',
            'password' => 'password',
        ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('inspector.forms'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create(['username' => 'user1']);
        $user->assignRole('super-admin');

        $this->from(route('login'))
            ->post(route('login.store'), [
                'username' => 'user1',
                'password' => 'wrong-password',
            ])
            ->assertSessionHasErrors('username')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_disabled_user_or_disabled_school_cannot_authenticate(): void
    {
        $school = School::create(['name' => 'Closed School', 'is_active' => false]);
        $user = User::factory()->create([
            'username' => 'closed_admin',
            'school_id' => $school->id,
            'is_active' => true,
        ]);
        $user->assignRole('school-admin');

        $this->from(route('login'))
            ->post(route('login.store'), [
                'username' => 'closed_admin',
                'password' => 'password',
            ])
            ->assertSessionHasErrors('username')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create(['username' => 'logout_user']);
        $user->assignRole('super-admin');

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_visiting_logout_via_get_redirects_to_login(): void
    {
        $this->get('/logout')->assertRedirect(route('login'));
    }
}
