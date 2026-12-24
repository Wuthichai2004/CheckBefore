<?php

namespace Tests\Feature;

use App\Livewire\Admin\SchoolsTable;
use App\Livewire\Branch\VehicleManager;
use App\Livewire\Forms\FormBuilder;
use App\Livewire\Forms\FormList;
use App\Livewire\Inspections\InspectionHistory;
use App\Livewire\Inspector\InspectionForm;
use App\Livewire\School\BranchFormMatrix;
use App\Livewire\School\BranchManager;
use App\Livewire\School\BranchReport;
use App\Livewire\School\SchoolSettings;
use App\Livewire\Users\UserManager;
use App\Models\Branch;
use App\Models\Form;
use App\Models\FormItem;
use App\Models\Inspection;
use App\Models\InspectionAnswer;
use App\Models\School;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class TestReport35CasesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    protected function fakePngBytes(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
    }

    protected function fakePng(string $name = 'sample.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $this->fakePngBytes());
    }

    public function test_tc001_login_redirects_correctly_for_all_four_roles(): void
    {
        $cases = [
            'superadmin' => 'admin.dashboard',
            'school1' => 'school.dashboard',
            'branch1' => 'branch.dashboard',
            'inspector1' => 'inspector.forms',
        ];

        foreach ($cases as $username => $expectedRoute) {
            $this->post(route('login.store'), [
                'username' => $username,
                'password' => 'password',
            ])->assertSessionHasNoErrors()->assertRedirect(route($expectedRoute));

            $this->post(route('logout'));
            $this->assertGuest();
        }
    }

    public function test_tc002_invalid_empty_wrong_and_disabled_login_are_rejected(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), ['username' => '', 'password' => ''])
            ->assertSessionHasErrors(['username', 'password'])
            ->assertRedirect(route('login'));

        $this->from(route('login'))
            ->post(route('login.store'), ['username' => 'school1', 'password' => 'wrong-pass'])
            ->assertSessionHasErrors('username')
            ->assertRedirect(route('login'));

        $disabled = User::where('username', 'inspector2')->firstOrFail();
        $disabled->update(['is_active' => false]);

        $this->from(route('login'))
            ->post(route('login.store'), ['username' => 'inspector2', 'password' => 'password'])
            ->assertSessionHasErrors('username')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_tc003_and_tc004_own_password_change_valid_and_invalid(): void
    {
        $user = User::where('username', 'inspector1')->firstOrFail();

        $this->actingAs($user)
            ->from(route('profile'))
            ->put(route('profile.password'), [
                'current_password' => 'wrong-current',
                'password' => 'NewPass1234',
                'password_confirmation' => 'NewPass1234',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($user)
            ->from(route('profile'))
            ->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'NewPass1234',
                'password_confirmation' => 'Mismatch9999',
            ])
            ->assertSessionHasErrors('password');

        $this->actingAs($user)
            ->from(route('profile'))
            ->put(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'NewPass1234',
                'password_confirmation' => 'NewPass1234',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('profile'));

        $this->post(route('logout'));

        $this->post(route('login.store'), [
            'username' => 'inspector1',
            'password' => 'NewPass1234',
        ])->assertRedirect(route('inspector.forms'));
    }

    public function test_tc005_and_tc006_multi_tenant_isolation_and_role_restrictions(): void
    {
        $schoolAdmin1 = User::where('username', 'school1')->firstOrFail();
        $schoolAdmin2 = User::where('username', 'school2')->firstOrFail();
        $branchAdmin1 = User::where('username', 'branch1')->firstOrFail();
        $branchAdmin2 = User::where('username', 'branch2')->firstOrFail();
        $inspector1 = User::where('username', 'inspector1')->firstOrFail();
        $inspector2 = User::where('username', 'inspector2')->firstOrFail();

        $school1Form = Form::withoutGlobalScopes()->where('school_id', $schoolAdmin1->school_id)->firstOrFail();
        $school1Inspection = Inspection::withoutGlobalScopes()->where('school_id', $schoolAdmin1->school_id)->firstOrFail();

        $this->actingAs($schoolAdmin2)
            ->get(route('school.branches'))
            ->assertOk()
            ->assertSee('สาขาเชียงใหม่')
            ->assertDontSee('สาขาลาดพร้าว');

        $this->actingAs($schoolAdmin2)->get(route('forms.show', $school1Form))->assertNotFound();
        $this->actingAs($schoolAdmin2)->get(route('forms.edit', $school1Form))->assertNotFound();
        $this->actingAs($schoolAdmin2)->get(route('inspections.show', $school1Inspection))->assertNotFound();

        $this->actingAs($branchAdmin2)
            ->get(route('branch.vehicles'))
            ->assertOk()
            ->assertDontSee('1กข 1234');
        $this->actingAs($branchAdmin2)->get(route('inspections.show', $school1Inspection))->assertNotFound();

        $this->actingAs($inspector2)->get(route('inspector.inspect', $school1Form))->assertNotFound();
        $this->actingAs($inspector2)->get(route('inspections.show', $school1Inspection))->assertNotFound();

        $this->actingAs($inspector1)
            ->get(route('inspector.forms'))
            ->assertOk()
            ->assertSee('ประวัติการตรวจของฉัน')
            ->assertDontSee(route('admin.schools'), false)
            ->assertDontSee(route('school.branches'), false);

        $this->actingAs($inspector1)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($inspector1)->get(route('school.dashboard'))->assertForbidden();
        $this->actingAs($inspector1)->get(route('branch.dashboard'))->assertForbidden();
        $this->actingAs($inspector1)->get(route('users.index'))->assertForbidden();
        $this->actingAs($inspector1)->get(route('forms.index'))->assertForbidden();

        $this->actingAs($branchAdmin1)
            ->get(route('branch.dashboard'))
            ->assertOk()
            ->assertDontSee(route('admin.schools'), false)
            ->assertDontSee(route('school.branches'), false);

        $this->actingAs($branchAdmin1)->get(route('admin.schools'))->assertForbidden();
        $this->actingAs($branchAdmin1)->get(route('school.branches'))->assertForbidden();
        $this->actingAs($branchAdmin1)->get(route('forms.index'))->assertForbidden();

        $this->actingAs($schoolAdmin1)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($schoolAdmin1)->get(route('admin.schools'))->assertForbidden();
    }

    public function test_tc007_tc008_tc009_tc010_super_admin_flows(): void
    {
        Storage::fake('public');
        $superAdmin = User::where('username', 'superadmin')->firstOrFail();

        $this->actingAs($superAdmin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('โรงเรียนสอนขับรถปลอดภัย')
            ->assertSee('โรงเรียนสอนขับรถก้าวหน้า');

        Livewire::test(SchoolsTable::class)
            ->call('create')
            ->set('name', 'โรงเรียนสอนขับรถ TC008')
            ->call('save')
            ->assertHasNoErrors();

        $school = School::where('name', 'โรงเรียนสอนขับรถ TC008')->firstOrFail();

        Livewire::test(SchoolsTable::class)
            ->call('edit', $school->id)
            ->set('name', 'โรงเรียนสอนขับรถ TC008 แก้ไขแล้ว')
            ->call('save')
            ->assertHasNoErrors();

        Livewire::test(SchoolsTable::class)->call('toggleActive', $school->id);
        $this->assertFalse($school->fresh()->is_active);

        Livewire::test(SchoolsTable::class)->call('toggleActive', $school->id);
        $this->assertTrue($school->fresh()->is_active);

        Livewire::test(UserManager::class)
            ->call('create')
            ->set('school_id', $school->id)
            ->set('name', 'แอดมิน TC009')
            ->set('username', 'tc009_admin')
            ->set('password', 'Password123')
            ->set('password_confirmation', 'Password123')
            ->call('save')
            ->assertHasNoErrors();

        $builder = Livewire::test(FormBuilder::class)
            ->set('name', 'แบบฟอร์มกลาง TC010')
            ->set('vehicle_type', 'รถยนต์')
            ->set('categories.0.name', 'หมวดกลาง TC010')
            ->set('categories.0.items.0.title', 'ตรวจไฟหน้า TC010');

        $uid = $builder->get('categories.0.items.0.uid');
        $builder
            ->set("uploads.{$uid}", $this->fakePng('tc010.png'))
            ->call('save')
            ->assertHasNoErrors();

        $centralForm = Form::withoutGlobalScopes()->whereNull('school_id')->where('name', 'แบบฟอร์มกลาง TC010')->firstOrFail();
        $centralItem = FormItem::whereHas('category', fn ($q) => $q->where('form_id', $centralForm->id))->firstOrFail();
        $this->assertNotNull($centralItem->image_path);

        Livewire::test(FormBuilder::class, ['form' => $centralForm])
            ->set('name', 'แบบฟอร์มกลาง TC010 อัปเดต')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('แบบฟอร์มกลาง TC010 อัปเดต', $centralForm->fresh()->name);

        $this->post(route('logout'));
        $this->post(route('login.store'), [
            'username' => 'tc009_admin',
            'password' => 'Password123',
        ])->assertRedirect(route('school.dashboard'));

        $this->get(route('forms.index'))
            ->assertOk()
            ->assertSee('แบบฟอร์มกลาง TC010 อัปเดต');

        $this->get($centralItem->imageUrl())
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $schoolAdmin2 = User::where('username', 'school2')->firstOrFail();
        $this->actingAs($schoolAdmin2)
            ->get(route('forms.index'))
            ->assertOk()
            ->assertSee('แบบฟอร์มกลาง TC010 อัปเดต');
    }

    public function test_tc011_tc012_tc013_tc014_school_admin_form_management_and_item_image(): void
    {
        Storage::fake('public');
        $schoolAdmin1 = User::where('username', 'school1')->firstOrFail();
        $centralForm = Form::withoutGlobalScopes()->whereNull('school_id')->firstOrFail();

        $this->actingAs($schoolAdmin1);

        $this->get(route('forms.index'))
            ->assertOk()
            ->assertSee('แบบฟอร์มกลาง')
            ->assertSee('ฟอร์มของโรงเรียน');

        $this->get(route('forms.show', $centralForm))
            ->assertOk()
            ->assertDontSee('แก้ไขแบบฟอร์ม');

        $this->get(route('forms.edit', $centralForm))
            ->assertForbidden();

        Livewire::test(FormList::class)
            ->call('deleteForm', $centralForm->id)
            ->assertForbidden();

        $builder = Livewire::test(FormBuilder::class)
            ->set('name', 'ฟอร์มโรงเรียน TC013')
            ->set('vehicle_type', 'รถยนต์')
            ->set('categories.0.name', 'หมวดทดสอบ TC013')
            ->set('categories.0.items.0.title', 'ข้อตรวจพร้อมรูป TC014');

        $uid = $builder->get('categories.0.items.0.uid');
        $builder
            ->set("uploads.{$uid}", $this->fakePng('tc014.png'))
            ->call('save')
            ->assertHasNoErrors();

        $form = Form::where('name', 'ฟอร์มโรงเรียน TC013')->firstOrFail();
        $item = FormItem::whereHas('category', fn ($q) => $q->where('form_id', $form->id))->firstOrFail();

        $this->get(route('forms.show', $form))
            ->assertOk()
            ->assertSee($item->imageUrl(), false);

        $this->get(route('forms.edit', $form))
            ->assertOk()
            ->assertSee($item->imageUrl(), false);

        $this->get($item->imageUrl())
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        Livewire::test(FormBuilder::class, ['form' => $form])
            ->set('name', 'ฟอร์มโรงเรียน TC013 แก้ไขแล้ว')
            ->set('categories.0.name', 'หมวดทดสอบ TC013 แก้ไข')
            ->set('categories.0.items.0.title', 'ข้อตรวจพร้อมรูป TC014 แก้ไข')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('ฟอร์มโรงเรียน TC013 แก้ไขแล้ว', $form->fresh()->name);

        Livewire::test(FormList::class)
            ->call('deleteForm', $form->id)
            ->assertHasNoErrors();

        $this->assertSoftDeleted('forms', ['id' => $form->id]);
    }

    public function test_tc015_to_tc021_school_admin_branches_users_assignment_logo_dashboard_reports_history(): void
    {
        Storage::fake('public');
        $schoolAdmin1 = User::where('username', 'school1')->firstOrFail();
        $this->actingAs($schoolAdmin1);

        Livewire::test(BranchManager::class)
            ->call('create')
            ->set('name', 'สาขา TC015')
            ->set('address', 'กรุงเทพ')
            ->call('save')
            ->assertHasNoErrors();

        $branch = Branch::where('name', 'สาขา TC015')->firstOrFail();

        Livewire::test(BranchManager::class)
            ->call('edit', $branch->id)
            ->set('name', 'สาขา TC015 แก้ไข')
            ->call('save')
            ->assertHasNoErrors();

        Livewire::test(UserManager::class)
            ->call('create')
            ->set('branch_id', $branch->id)
            ->set('name', 'หัวหน้าสาขา TC016')
            ->set('username', 'tc016_branch')
            ->set('password', 'Password123')
            ->set('password_confirmation', 'Password123')
            ->call('save')
            ->assertHasNoErrors();

        $branchUser = User::where('username', 'tc016_branch')->firstOrFail();

        Livewire::test(UserManager::class)
            ->call('edit', $branchUser->id)
            ->set('name', 'หัวหน้าสาขา TC016 แก้ไข')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('หัวหน้าสาขา TC016 แก้ไข', $branchUser->fresh()->name);

        Livewire::test(UserManager::class)->call('toggleActive', $branchUser->id);
        $this->assertFalse($branchUser->fresh()->is_active);

        $centralForm = Form::withoutGlobalScopes()->whereNull('school_id')->firstOrFail();
        Livewire::test(BranchFormMatrix::class)
            ->call('toggleAssignment', $branch->id, $centralForm->id);
        $this->assertTrue($branch->fresh()->forms()->whereKey($centralForm->id)->exists());

        $branchInspector = User::factory()->create([
            'school_id' => $schoolAdmin1->school_id,
            'branch_id' => $branch->id,
            'username' => 'tc017_insp',
            'is_active' => true,
        ]);
        $branchInspector->assignRole('inspector');

        $schoolOnlyForm = Form::withoutGlobalScopes()->where('school_id', $schoolAdmin1->school_id)->firstOrFail();

        $this->actingAs($branchInspector)
            ->get(route('inspector.forms'))
            ->assertOk()
            ->assertSee($centralForm->name)
            ->assertDontSee($schoolOnlyForm->name);

        $this->actingAs($branchInspector)
            ->get(route('inspector.inspect', $schoolOnlyForm))
            ->assertForbidden();

        $this->actingAs($schoolAdmin1);

        Livewire::test(BranchManager::class)->call('toggleActive', $branch->id);
        $this->assertFalse($branch->fresh()->is_active);

        Livewire::test(SchoolSettings::class)
            ->set('name', 'โรงเรียนสอนขับรถปลอดภัย TC018')
            ->set('logo', $this->fakePng('tc018-logo.png'))
            ->call('save')
            ->assertHasNoErrors();

        $school = $schoolAdmin1->school->fresh();
        $this->assertSame('โรงเรียนสอนขับรถปลอดภัย TC018', $school->name);
        $this->assertNotNull($school->logoUrl());

        $this->get(route('school.settings'))
            ->assertOk()
            ->assertSee($school->logoUrl(), false);

        $this->get(route('school.dashboard'))
            ->assertOk()
            ->assertSee('โรงเรียนสอนขับรถปลอดภัย TC018')
            ->assertSee($school->logoUrl(), false)
            ->assertDontSee('โรงเรียนสอนขับรถก้าวหน้า');

        $this->get($school->logoUrl())
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $inspector1 = User::where('username', 'inspector1')->firstOrFail();
        $expectedInspectorCount = Inspection::where('user_id', $inspector1->id)->count();

        $this->get(route('school.reports'))
            ->assertOk()
            ->assertSee('สาขาลาดพร้าว')
            ->assertSee($centralForm->name)
            ->assertSee('ครูสมชาย ใจดี')
            ->assertSee($expectedInspectorCount.' ครั้ง');

        Livewire::test(BranchReport::class)
            ->set('dateFrom', now()->toDateString())
            ->set('dateTo', now()->toDateString())
            ->assertSee('ครูสมชาย ใจดี');

        $branchA1 = Branch::where('name', 'สาขาลาดพร้าว')->firstOrFail();
        $existingInspection = Inspection::where('branch_id', $branchA1->id)->firstOrFail();

        Livewire::test(InspectionHistory::class)
            ->set('branchId', (string) $branchA1->id)
            ->set('formId', (string) $existingInspection->form_id)
            ->set('dateFrom', now()->subDay()->toDateString())
            ->set('dateTo', now()->toDateString())
            ->assertSee('1กข 1234');

        $this->get(route('inspections.show', $existingInspection))
            ->assertOk()
            ->assertSee($existingInspection->form_name);

        $this->post(route('logout'));
        $this->from(route('login'))
            ->post(route('login.store'), [
                'username' => 'tc016_branch',
                'password' => 'Password123',
            ])
            ->assertSessionHasErrors('username');
    }

    public function test_tc022_to_tc025_branch_admin_dashboard_vehicles_inspectors_and_history(): void
    {
        $branchAdmin1 = User::where('username', 'branch1')->firstOrFail();
        $otherBranch = Branch::withoutGlobalScopes()->where('school_id', $branchAdmin1->school_id)->where('id', '!=', $branchAdmin1->branch_id)->firstOrFail();
        $otherBranchInspector = User::factory()->create([
            'school_id' => $branchAdmin1->school_id,
            'branch_id' => $otherBranch->id,
            'username' => 'tc025_other_insp',
            'is_active' => true,
        ]);
        $otherBranchInspector->assignRole('inspector');
        $otherBranchVehicle = Vehicle::withoutGlobalScopes()->where('branch_id', $otherBranch->id)->firstOrFail();
        $centralForm = Form::withoutGlobalScopes()->whereNull('school_id')->firstOrFail();
        $otherBranchInspection = Inspection::withoutGlobalScopes()->create([
            'school_id' => $branchAdmin1->school_id,
            'branch_id' => $otherBranch->id,
            'form_id' => $centralForm->id,
            'vehicle_id' => $otherBranchVehicle->id,
            'user_id' => $otherBranchInspector->id,
            'form_name' => $centralForm->name,
            'mileage' => 88888,
            'pass_count' => 1,
            'fail_count' => 0,
            'inspected_at' => now(),
        ]);

        $this->actingAs($branchAdmin1);

        $this->get(route('branch.dashboard'))
            ->assertOk()
            ->assertSee('สาขาลาดพร้าว')
            ->assertDontSee($otherBranch->name);

        Livewire::test(VehicleManager::class)
            ->call('create')
            ->set('plate_no', '9กข 9023')
            ->set('province', 'กรุงเทพมหานคร')
            ->set('vehicle_type', 'รถยนต์เกียร์อัตโนมัติ')
            ->call('save')
            ->assertHasNoErrors();

        $vehicle = Vehicle::where('plate_no', '9กข 9023')->firstOrFail();

        Livewire::test(VehicleManager::class)
            ->call('edit', $vehicle->id)
            ->set('plate_no', '9กข 9024')
            ->call('save')
            ->assertHasNoErrors();

        Livewire::test(VehicleManager::class)->call('toggleActive', $vehicle->id);
        $this->assertFalse($vehicle->fresh()->is_active);
        Livewire::test(VehicleManager::class)->call('toggleActive', $vehicle->id);
        $this->assertTrue($vehicle->fresh()->is_active);

        Livewire::test(UserManager::class)
            ->call('create')
            ->set('name', 'ผู้ตรวจ TC024')
            ->set('username', 'tc024_insp')
            ->set('password', 'Password123')
            ->set('password_confirmation', 'Password123')
            ->call('save')
            ->assertHasNoErrors();

        $newInsp = User::where('username', 'tc024_insp')->firstOrFail();

        Livewire::test(UserManager::class)
            ->call('edit', $newInsp->id)
            ->set('name', 'ผู้ตรวจ TC024 แก้ไข')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('ผู้ตรวจ TC024 แก้ไข', $newInsp->fresh()->name);

        Livewire::test(UserManager::class)->call('toggleActive', $newInsp->id);
        $this->assertFalse($newInsp->fresh()->is_active);

        $ownInspection = Inspection::where('branch_id', $branchAdmin1->branch_id)->firstOrFail();

        $this->get(route('inspections.index'))
            ->assertOk()
            ->assertSee('1กข 1234')
            ->assertDontSee('88,888');

        $this->get(route('inspections.show', $ownInspection))->assertOk();
        $this->get(route('inspections.show', $otherBranchInspection))->assertForbidden();

        $this->post(route('logout'));
        $this->from(route('login'))
            ->post(route('login.store'), [
                'username' => 'tc024_insp',
                'password' => 'Password123',
            ])
            ->assertSessionHasErrors('username');
    }

    public function test_tc026_to_tc035_inspector_flow_photos_print_lightbox_and_mobile_usability(): void
    {
        Storage::fake('public');

        $superAdmin = User::where('username', 'superadmin')->firstOrFail();
        $schoolAdmin1 = User::where('username', 'school1')->firstOrFail();
        $branchAdmin1 = User::where('username', 'branch1')->firstOrFail();
        $inspector1 = User::where('username', 'inspector1')->firstOrFail();

        $this->actingAs($schoolAdmin1);
        Livewire::test(SchoolSettings::class)
            ->set('name', 'โรงเรียนสอนขับรถปลอดภัย')
            ->set('logo', $this->fakePng('school-print-logo.png'))
            ->call('save')
            ->assertHasNoErrors();

        $unassignedForm = Form::create([
            'school_id' => $schoolAdmin1->school_id,
            'name' => 'ฟอร์มที่ยังไม่ได้เปิดให้สาขา TC026',
            'vehicle_type' => 'รถยนต์',
            'is_active' => true,
        ]);

        $carForm = Form::withoutGlobalScopes()
            ->whereNull('school_id')
            ->where('vehicle_type', 'รถยนต์')
            ->with('categories.items')
            ->firstOrFail();

        $firstItem = $carForm->categories->first()->items->first();
        $firstItem->update(['image_path' => 'form-items/ref-item-tc028.png']);
        Storage::disk('public')->put('form-items/ref-item-tc028.png', $this->fakePngBytes());

        $activeCar = Vehicle::withoutGlobalScopes()
            ->where('branch_id', $inspector1->branch_id)
            ->where('plate_no', '1กข 1234')
            ->firstOrFail();

        $inactiveCar = Vehicle::withoutGlobalScopes()->create([
            'school_id' => $inspector1->school_id,
            'branch_id' => $inspector1->branch_id,
            'plate_no' => '9ปป 0000',
            'province' => 'กรุงเทพมหานคร',
            'vehicle_type' => 'รถยนต์เกียร์อัตโนมัติ',
            'is_active' => false,
        ]);

        $otherBranchCar = Vehicle::withoutGlobalScopes()
            ->where('school_id', $inspector1->school_id)
            ->where('branch_id', '!=', $inspector1->branch_id)
            ->firstOrFail();

        $this->actingAs($inspector1);

        $this->get(route('inspector.forms'))
            ->assertOk()
            ->assertSee($carForm->name)
            ->assertDontSee($unassignedForm->name)
            ->assertSee('viewport', false)
            ->assertSee('cb-bottom-nav', false)
            ->assertSee('cb-mobile-topbar', false);

        $this->get(route('inspector.inspect', $unassignedForm))->assertForbidden();

        $this->get(route('inspector.inspect', $carForm))
            ->assertOk()
            ->assertSee($activeCar->plate_no)
            ->assertDontSee($inactiveCar->plate_no)
            ->assertDontSee($otherBranchCar->plate_no)
            ->assertSee($firstItem->imageUrl(), false)
            ->assertSee('capture="environment"', false)
            ->assertSee('คลังรูปภาพ')
            ->assertSee('answer-btn', false)
            ->assertSee('inspect-sticky', false);

        $this->get($firstItem->imageUrl())
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        Livewire::test(InspectionForm::class, ['form' => $carForm])
            ->call('submit')
            ->assertHasErrors(['vehicle_id', 'mileage']);

        Livewire::test(InspectionForm::class, ['form' => $carForm])
            ->set('vehicle_id', $activeCar->id)
            ->set('mileage', '51234')
            ->set("results.{$firstItem->id}", 'pass')
            ->call('submit')
            ->assertHasErrors(['results']);

        $allItems = $carForm->categories->flatMap(fn ($c) => $c->items);
        $results = [];
        $notes = [];
        foreach ($allItems as $idx => $item) {
            $results[$item->id] = $idx === 0 ? 'fail' : 'pass';
            if ($idx === 0) {
                $notes[$item->id] = 'ยางหน้าซ้ายดอกยางเริ่มตื้น';
            }
        }

        Livewire::test(InspectionForm::class, ['form' => $carForm])
            ->set('vehicle_id', $activeCar->id)
            ->set('mileage', '51234')
            ->set('note', 'หมายเหตุรวม TC028-TC030')
            ->set('results', $results)
            ->set('itemNotes', $notes)
            ->set("photos.{$firstItem->id}", $this->fakePng('tc030-photo.png'))
            ->call('submit')
            ->assertHasNoErrors();

        $inspection = Inspection::withoutGlobalScopes()
            ->where('note', 'หมายเหตุรวม TC028-TC030')
            ->firstOrFail();

        $photoAnswer = InspectionAnswer::where('inspection_id', $inspection->id)
            ->where('form_item_id', $firstItem->id)
            ->firstOrFail();

        $noPhotoAnswer = InspectionAnswer::where('inspection_id', $inspection->id)
            ->where('form_item_id', '!=', $firstItem->id)
            ->firstOrFail();

        $this->assertNotNull($photoAnswer->photo_path);
        $this->assertNull($noPhotoAnswer->photo_path);

        $secondInspector = User::factory()->create([
            'school_id' => $inspector1->school_id,
            'branch_id' => $inspector1->branch_id,
            'username' => 'inspector1_peer',
            'is_active' => true,
        ]);
        $secondInspector->assignRole('inspector');

        $this->actingAs($secondInspector)
            ->get(route('inspections.index'))
            ->assertOk()
            ->assertDontSee('51,234');

        $this->actingAs($secondInspector)
            ->get(route('inspections.show', $inspection))
            ->assertForbidden();

        foreach ([$superAdmin, $schoolAdmin1, $branchAdmin1, $inspector1] as $roleUser) {
            $this->actingAs($roleUser)
                ->get(route('inspections.index'))
                ->assertOk()
                ->assertSee('51,234');

            $this->actingAs($roleUser)
                ->get(route('inspections.show', $inspection))
                ->assertOk()
                ->assertSee($photoAnswer->photoUrl(), false)
                ->assertSee('data-lightbox', false)
                ->assertSee('id="cb-lightbox"', false)
                ->assertSee('ยางหน้าซ้ายดอกยางเริ่มตื้น');

            $this->actingAs($roleUser)
                ->get($photoAnswer->photoUrl())
                ->assertOk()
                ->assertHeader('Content-Type', 'image/png');
        }

        $schoolLogoUrl = $schoolAdmin1->school->fresh()->logoUrl();

        $this->actingAs($schoolAdmin1)
            ->get(route('inspections.print', $inspection))
            ->assertOk()
            ->assertSee('window.print()', false)
            ->assertSee('โรงเรียนสอนขับรถปลอดภัย')
            ->assertSee($schoolLogoUrl, false)
            ->assertSee($photoAnswer->photoUrl(), false);

        $this->actingAs($schoolAdmin1)
            ->get($schoolLogoUrl)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }
}
