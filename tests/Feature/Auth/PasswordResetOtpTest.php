<?php

namespace Tests\Feature\Auth;

use App\Livewire\Auth\ForgotPasswordOtp;
use App\Livewire\Users\UserManager;
use App\Models\PasswordResetOtp;
use App\Models\School;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class PasswordResetOtpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        config(['app.debug' => true, 'checkbefore.otp.driver' => 'log']);
        RateLimiter::clear('otp-cooldown:0812345678');
        RateLimiter::clear('otp-burst:0812345678|127.0.0.1');
    }

    public function test_login_page_shows_forgot_password_link_and_page_renders(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('password.request'))
            ->assertSee('ลืมรหัสผ่าน?');

        $this->get(route('password.request'))
            ->assertOk()
            ->assertViewIs('auth.forgot-password')
            ->assertSeeLivewire(ForgotPasswordOtp::class);
    }

    public function test_user_can_reset_password_via_three_step_otp_flow(): void
    {
        $user = User::factory()->create([
            'username' => 'otp_user',
            'phone' => '0812345678',
            'password' => Hash::make('old-password'),
        ]);
        $user->assignRole('super-admin');

        $component = Livewire::test(ForgotPasswordOtp::class)
            ->set('phone', '081-234-5678')
            ->call('requestOtp')
            ->assertHasNoErrors()
            ->assertSet('step', 2)
            ->assertSet('maskedPhone', '081-xxx-5678');

        $debugCode = $component->get('debugOtp');
        $otpId = $component->get('otpId');

        $this->assertMatchesRegularExpression('/^\d{6}$/', (string) $debugCode);
        $this->assertNotNull($otpId);

        $wrongCode = $debugCode === '000000' ? '999999' : '000000';

        $component
            ->set('otpCode', $wrongCode)
            ->call('verifyOtp')
            ->assertHasErrors('otpCode')
            ->assertSet('step', 2);

        $this->assertSame(1, PasswordResetOtp::find($otpId)->attempts);

        $component
            ->set('otpCode', $debugCode)
            ->call('verifyOtp')
            ->assertHasNoErrors()
            ->assertSet('step', 3);

        $this->assertNotNull(PasswordResetOtp::find($otpId)->verified_at);

        $component
            ->set('password', 'NewSecret#2026')
            ->set('password_confirmation', 'NewSecret#2026')
            ->call('resetPassword')
            ->assertHasNoErrors()
            ->assertRedirect(route('login'));

        $this->assertNotNull(PasswordResetOtp::find($otpId)->used_at);
        $this->assertTrue(Hash::check('NewSecret#2026', $user->refresh()->password));

        $this->post(route('login.store'), [
            'username' => 'otp_user',
            'password' => 'NewSecret#2026',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_unknown_phone_and_disabled_user_cannot_request_otp(): void
    {
        Livewire::test(ForgotPasswordOtp::class)
            ->set('phone', '0899999999')
            ->call('requestOtp')
            ->assertHasErrors('phone')
            ->assertSet('step', 1);

        $closedSchool = School::create(['name' => 'Closed Driving School', 'is_active' => false]);
        $disabledAdmin = User::factory()->create([
            'username' => 'closed_school_admin',
            'school_id' => $closedSchool->id,
            'phone' => '0812345679',
            'is_active' => true,
        ]);
        $disabledAdmin->assignRole('school-admin');

        Livewire::test(ForgotPasswordOtp::class)
            ->set('phone', '+66812345679')
            ->call('requestOtp')
            ->assertHasErrors('phone')
            ->assertSet('step', 1);

        $this->assertDatabaseCount('password_reset_otps', 0);
    }

    public function test_expired_otp_cannot_be_verified(): void
    {
        $user = User::factory()->create([
            'username' => 'expired_user',
            'phone' => '0812345678',
        ]);
        $user->assignRole('super-admin');

        $component = Livewire::test(ForgotPasswordOtp::class)
            ->set('phone', '0812345678')
            ->call('requestOtp')
            ->assertSet('step', 2);

        $code = $component->get('debugOtp');
        $otp = PasswordResetOtp::findOrFail($component->get('otpId'));
        $otp->update(['expires_at' => now()->subMinute()]);

        $component
            ->set('otpCode', $code)
            ->call('verifyOtp')
            ->assertHasErrors('otpCode')
            ->assertSet('step', 2);
    }

    public function test_resend_cooldown_blocks_immediate_resend_and_allows_after_wait(): void
    {
        $user = User::factory()->create([
            'username' => 'resend_user',
            'phone' => '0812345678',
        ]);
        $user->assignRole('super-admin');

        $component = Livewire::test(ForgotPasswordOtp::class)
            ->set('phone', '0812345678')
            ->call('requestOtp')
            ->assertSet('step', 2);

        $firstOtpId = $component->get('otpId');

        $component
            ->call('resendOtp')
            ->assertHasErrors('phone');

        $this->travel(61)->seconds();

        $component
            ->call('resendOtp')
            ->assertHasNoErrors();

        $secondOtpId = $component->get('otpId');
        $this->assertNotSame($firstOtpId, $secondOtpId);
        $this->assertNotNull(PasswordResetOtp::find($firstOtpId)->used_at);
    }

    public function test_webhook_driver_dispatches_sms_and_hides_debug_code(): void
    {
        Http::fake([
            'https://sms.example.test/send' => Http::response(['ok' => true], 200),
        ]);

        config([
            'checkbefore.otp.driver' => 'webhook',
            'checkbefore.otp.webhook_url' => 'https://sms.example.test/send',
            'checkbefore.otp.webhook_token' => 'secret-token',
            'checkbefore.otp.sender' => 'CheckBefore',
        ]);

        $user = User::factory()->create([
            'username' => 'webhook_user',
            'phone' => '0812345678',
        ]);
        $user->assignRole('super-admin');

        Livewire::test(ForgotPasswordOtp::class)
            ->set('phone', '0812345678')
            ->call('requestOtp')
            ->assertHasNoErrors()
            ->assertSet('step', 2)
            ->assertSet('debugOtp', null);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://sms.example.test/send'
                && $request->hasHeader('Authorization', 'Bearer secret-token')
                && $request['to'] === '0812345678'
                && preg_match('/^\d{6}$/', (string) $request['otp']) === 1;
        });
    }

    public function test_thaibulksms_driver_dispatches_form_request_with_basic_auth_and_hides_debug_code(): void
    {
        Http::fake([
            'https://api-v2.thaibulksms.com/sms' => Http::response([
                'remaining_credit' => 9,
                'total_use_credit' => 1,
                'phone_number_list' => [['number' => '0812345678', 'used_credit' => 1]],
            ], 201),
        ]);

        config([
            'checkbefore.otp.driver' => 'thaibulksms',
            'checkbefore.otp.thaibulksms.endpoint' => 'https://api-v2.thaibulksms.com/sms',
            'checkbefore.otp.thaibulksms.api_key' => 'tb_key_123',
            'checkbefore.otp.thaibulksms.api_secret' => 'tb_secret_456',
            'checkbefore.otp.thaibulksms.sender' => 'Demo',
            'checkbefore.otp.thaibulksms.force' => 'standard',
        ]);

        $user = User::factory()->create([
            'username' => 'thaibulksms_user',
            'phone' => '0812345678',
        ]);
        $user->assignRole('super-admin');

        Livewire::test(ForgotPasswordOtp::class)
            ->set('phone', '081-234-5678')
            ->call('requestOtp')
            ->assertHasNoErrors()
            ->assertSet('step', 2)
            ->assertSet('debugOtp', null);

        $expectedAuth = 'Basic '.base64_encode('tb_key_123:tb_secret_456');

        Http::assertSent(function ($request) use ($expectedAuth) {
            return $request->url() === 'https://api-v2.thaibulksms.com/sms'
                && $request->isForm()
                && $request->hasHeader('Authorization', $expectedAuth)
                && $request['msisdn'] === '0812345678'
                && $request['sender'] === 'Demo'
                && $request['force'] === 'standard'
                && mb_strlen((string) $request['message']) <= 70;
        });
    }

    public function test_thaibulksms_failure_does_not_create_otp_or_lock_cooldown(): void
    {
        Http::fake([
            'https://api-v2.thaibulksms.com/sms' => Http::response([
                'code' => 401,
                'statusText' => 'Unauthorized',
            ], 401),
        ]);

        config([
            'checkbefore.otp.driver' => 'thaibulksms',
            'checkbefore.otp.thaibulksms.api_key' => 'bad_key',
            'checkbefore.otp.thaibulksms.api_secret' => 'bad_secret',
        ]);

        $user = User::factory()->create([
            'username' => 'thaibulksms_fail',
            'phone' => '0812345678',
        ]);
        $user->assignRole('super-admin');

        Livewire::test(ForgotPasswordOtp::class)
            ->set('phone', '0812345678')
            ->call('requestOtp')
            ->assertHasErrors('phone')
            ->assertSet('step', 1);

        $this->assertDatabaseCount('password_reset_otps', 0);
        $this->assertFalse(RateLimiter::tooManyAttempts('otp-cooldown:0812345678', 1));
    }

    public function test_user_can_update_phone_on_profile_and_rejects_invalid_or_duplicate(): void
    {
        $other = User::factory()->create(['username' => 'other_phone', 'phone' => '0891112222']);
        $other->assignRole('super-admin');

        $user = User::factory()->create(['username' => 'self_phone', 'phone' => null]);
        $user->assignRole('super-admin');

        $this->actingAs($user)
            ->from(route('profile'))
            ->put(route('profile.phone'), ['phone' => 'abc'])
            ->assertSessionHasErrors('phone');

        $this->actingAs($user)
            ->from(route('profile'))
            ->put(route('profile.phone'), ['phone' => '089-111-2222'])
            ->assertSessionHasErrors('phone');

        $this->actingAs($user)
            ->from(route('profile'))
            ->put(route('profile.phone'), ['phone' => '+66845556666'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('profile'));

        $this->assertSame('0845556666', $user->refresh()->phone);
    }

    public function test_admin_can_save_user_phone_via_user_manager(): void
    {
        $school = School::create(['name' => 'Phone School', 'is_active' => true]);
        $superAdmin = User::factory()->create(['username' => 'sa_phone_mgr']);
        $superAdmin->assignRole('super-admin');

        Livewire::actingAs($superAdmin)
            ->test(UserManager::class)
            ->call('create')
            ->set('school_id', $school->id)
            ->set('name', 'ผู้ดูแลทดสอบเบอร์')
            ->set('username', 'school_phone_1')
            ->set('phone', '085-777-8888')
            ->set('password', 'password123')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('users', [
            'username' => 'school_phone_1',
            'phone' => '0857778888',
        ]);
    }
}
