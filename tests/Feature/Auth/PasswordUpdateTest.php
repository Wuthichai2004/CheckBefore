<?php

namespace Tests\Feature\Auth;

use App\Livewire\Users\UserManager;
use App\Models\School;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_password_can_be_updated_and_old_password_stops_working(): void
    {
        $user = User::where('username', 'inspector1')->firstOrFail();

        $this->actingAs($user)
            ->from(route('profile'))
            ->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'NewPass1234',
                'password_confirmation' => 'NewPass1234',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('password_saved')
            ->assertRedirect(route('profile'));

        $this->assertTrue(Hash::check('NewPass1234', $user->refresh()->password));

        $this->post(route('logout'));

        $this->from(route('login'))
            ->post(route('login.store'), [
                'username' => 'inspector1',
                'password' => 'password',
            ])
            ->assertSessionHasErrors('username');

        $this->post(route('login.store'), [
            'username' => 'inspector1',
            'password' => 'NewPass1234',
        ])->assertRedirect(route('inspector.forms'));
    }

    public function test_own_password_change_validates_current_length_and_confirmation(): void
    {
        $user = User::where('username', 'school1')->firstOrFail();

        $this->actingAs($user)
            ->from(route('profile'))
            ->put(route('profile.password'), [
                'current_password' => 'wrong-password',
                'password' => 'NewPass1234',
                'password_confirmation' => 'NewPass1234',
            ])
            ->assertSessionHasErrors(['current_password' => 'รหัสผ่านปัจจุบันไม่ถูกต้อง'])
            ->assertRedirect(route('profile'));

        $this->actingAs($user)
            ->from(route('profile'))
            ->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'NewPass1234',
                'password_confirmation' => '',
            ])
            ->assertSessionHasErrors(['password' => 'ยืนยันรหัสผ่านใหม่ไม่ตรงกับรหัสผ่านใหม่'])
            ->assertRedirect(route('profile'));

        $this->actingAs($user)
            ->from(route('profile'))
            ->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'NewPass1234',
                'password_confirmation' => 'Mismatch9999',
            ])
            ->assertSessionHasErrors(['password' => 'ยืนยันรหัสผ่านใหม่ไม่ตรงกับรหัสผ่านใหม่'])
            ->assertRedirect(route('profile'));

        $this->actingAs($user)
            ->from(route('profile'))
            ->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => '1234567',
                'password_confirmation' => '1234567',
            ])
            ->assertSessionHasErrors('password')
            ->assertRedirect(route('profile'));

        $this->assertTrue(Hash::check('password', $user->refresh()->password));
    }

    public function test_user_manager_create_requires_matching_password_confirmation(): void
    {
        $superAdmin = User::where('username', 'superadmin')->firstOrFail();
        $school = School::firstOrFail();

        $this->actingAs($superAdmin);

        Livewire::test(UserManager::class)
            ->call('create')
            ->set('school_id', $school->id)
            ->set('name', 'ผู้ดูแลทดสอบยืนยันรหัส')
            ->set('username', 'confirm_user')
            ->set('password', 'Secret1234')
            ->set('password_confirmation', '')
            ->call('save')
            ->assertHasErrors(['password' => 'confirmed'])
            ->set('password_confirmation', 'Wrong1234')
            ->call('save')
            ->assertHasErrors(['password' => 'confirmed'])
            ->set('password', '1234567')
            ->set('password_confirmation', '1234567')
            ->call('save')
            ->assertHasErrors('password')
            ->set('password', 'Secret1234')
            ->set('password_confirmation', 'Secret1234')
            ->call('save')
            ->assertHasNoErrors();

        $created = User::where('username', 'confirm_user')->firstOrFail();
        $this->assertTrue(Hash::check('Secret1234', $created->password));

        $this->post(route('logout'));
        $this->post(route('login.store'), [
            'username' => 'confirm_user',
            'password' => 'Secret1234',
        ])->assertRedirect(route('school.dashboard'));
    }

    public function test_user_manager_edit_keeps_or_validates_password_confirmation(): void
    {
        $branchAdmin = User::where('username', 'branch1')->firstOrFail();
        $inspector = User::where('username', 'inspector1')->firstOrFail();

        $this->actingAs($branchAdmin);

        Livewire::test(UserManager::class)
            ->call('edit', $inspector->id)
            ->set('name', 'ครูสมชาย อัปเดตชื่อ')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('ครูสมชาย อัปเดตชื่อ', $inspector->fresh()->name);
        $this->assertTrue(Hash::check('password', $inspector->fresh()->password));

        Livewire::test(UserManager::class)
            ->call('edit', $inspector->id)
            ->set('password', 'Updated999')
            ->set('password_confirmation', '')
            ->call('save')
            ->assertHasErrors(['password' => 'confirmed'])
            ->set('password_confirmation', 'Different999')
            ->call('save')
            ->assertHasErrors(['password' => 'confirmed'])
            ->set('password', '')
            ->set('password_confirmation', 'OnlyConfirm999')
            ->call('save')
            ->assertHasErrors(['password' => 'required']);

        $this->assertTrue(Hash::check('password', $inspector->fresh()->password));

        Livewire::test(UserManager::class)
            ->call('edit', $inspector->id)
            ->set('password', 'Updated999')
            ->set('password_confirmation', 'Updated999')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertTrue(Hash::check('Updated999', $inspector->fresh()->password));

        $this->post(route('logout'));

        $this->from(route('login'))
            ->post(route('login.store'), [
                'username' => 'inspector1',
                'password' => 'password',
            ])
            ->assertSessionHasErrors('username');

        $this->post(route('login.store'), [
            'username' => 'inspector1',
            'password' => 'Updated999',
        ])->assertRedirect(route('inspector.forms'));
    }
}
