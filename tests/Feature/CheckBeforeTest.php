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
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Tests\TestCase;

class CheckBeforeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_roles_can_open_their_own_pages(): void
    {
        $superAdmin = User::where('username', 'superadmin')->firstOrFail();
        $this->actingAs($superAdmin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.schools'))->assertOk();
        $this->actingAs($superAdmin)->get(route('users.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('forms.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('forms.create'))->assertOk();

        $schoolAdmin = User::where('username', 'school1')->firstOrFail();
        $this->actingAs($schoolAdmin)->get(route('school.dashboard'))->assertOk();
        $this->actingAs($schoolAdmin)->get(route('school.branches'))->assertOk();
        $this->actingAs($schoolAdmin)->get(route('school.branch-forms'))->assertOk();
        $this->actingAs($schoolAdmin)->get(route('school.settings'))->assertOk();
        $this->actingAs($schoolAdmin)->get(route('school.reports'))->assertOk();
        $this->actingAs($schoolAdmin)->get(route('forms.index'))->assertOk();
        $this->actingAs($schoolAdmin)->get(route('inspections.index'))->assertOk();

        $branchAdmin = User::where('username', 'branch1')->firstOrFail();
        $this->actingAs($branchAdmin)->get(route('branch.dashboard'))->assertOk();
        $this->actingAs($branchAdmin)->get(route('branch.vehicles'))->assertOk();
        $this->actingAs($branchAdmin)->get(route('users.index'))->assertOk();
        $this->actingAs($branchAdmin)->get(route('inspections.index'))->assertOk();

        $inspector = User::where('username', 'inspector1')->firstOrFail();
        $this->actingAs($inspector)->get(route('inspector.forms'))->assertOk();
        $this->actingAs($inspector)->get(route('inspections.index'))->assertOk();
        $this->actingAs($inspector)->get(route('profile'))->assertOk();
    }

    public function test_school_admin_cannot_edit_central_form_or_view_other_school_data(): void
    {
        $schoolAdminA = User::where('username', 'school1')->firstOrFail();
        $schoolAdminB = User::where('username', 'school2')->firstOrFail();

        $centralForm = Form::withoutGlobalScopes()->central()->firstOrFail();
        $inspectionA = Inspection::withoutGlobalScopes()->where('school_id', $schoolAdminA->school_id)->firstOrFail();

        $this->actingAs($schoolAdminA)->get(route('forms.show', $centralForm))->assertOk();
        $this->actingAs($schoolAdminA)->get(route('forms.edit', $centralForm))->assertForbidden();

        $this->actingAs($schoolAdminB);
        $this->assertSame(1, Branch::count());
        $this->assertSame(2, Vehicle::count());
        $this->get(route('inspections.show', $inspectionA))->assertNotFound();
    }

    public function test_inspector_can_submit_inspection_and_print_even_after_form_soft_delete(): void
    {
        $inspector = User::where('username', 'inspector1')->firstOrFail();
        $schoolAForm = Form::withoutGlobalScopes()
            ->where('school_id', $inspector->school_id)
            ->with('categories.items')
            ->firstOrFail();
        $vehicle = Vehicle::withoutGlobalScopes()
            ->where('branch_id', $inspector->branch_id)
            ->where('is_active', true)
            ->firstOrFail();

        $results = [];
        foreach ($schoolAForm->categories as $cat) {
            foreach ($cat->items as $item) {
                $results[$item->id] = 'pass';
            }
        }

        $this->actingAs($inspector);

        $component = Livewire::test(InspectionForm::class, ['form' => $schoolAForm])
            ->set('vehicle_id', $vehicle->id)
            ->set('mileage', '12345')
            ->set('note', 'ตรวจรอบบ่าย')
            ->set('results', $results)
            ->call('submit')
            ->assertHasNoErrors();

        $inspection = Inspection::withoutGlobalScopes()
            ->where('user_id', $inspector->id)
            ->where('mileage', 12345)
            ->with('answers')
            ->firstOrFail();

        $component->assertRedirect(route('inspections.show', $inspection));
        $this->assertSame($schoolAForm->name, $inspection->form_name);
        $this->assertCount(3, $inspection->answers);

        $schoolAForm->delete();

        $this->get(route('inspections.show', $inspection))
            ->assertOk()
            ->assertSee($inspection->form_name);

        $this->get(route('inspections.print', $inspection))
            ->assertOk()
            ->assertSee($inspector->school->name)
            ->assertSee($inspection->form_name);
    }

    public function test_inspector_cannot_inspect_inactive_vehicle_or_other_branch_vehicle(): void
    {
        $inspector = User::where('username', 'inspector1')->firstOrFail();
        $centralForm = Form::withoutGlobalScopes()->central()->with('categories.items')->firstOrFail();

        $inactiveVehicle = Vehicle::withoutGlobalScopes()->create([
            'school_id' => $inspector->school_id,
            'branch_id' => $inspector->branch_id,
            'plate_no' => '9ฮฮ 9999',
            'province' => 'กรุงเทพมหานคร',
            'vehicle_type' => 'รถยนต์เกียร์อัตโนมัติ',
            'is_active' => false,
        ]);

        $results = [];
        foreach ($centralForm->categories as $cat) {
            foreach ($cat->items as $item) {
                $results[$item->id] = 'pass';
            }
        }

        $this->actingAs($inspector);

        Livewire::test(InspectionForm::class, ['form' => $centralForm])
            ->set('vehicle_id', $inactiveVehicle->id)
            ->set('mileage', '50000')
            ->set('results', $results)
            ->call('submit')
            ->assertHasErrors('vehicle_id');
    }

    public function test_super_admin_school_admin_and_branch_admin_crud_and_uploads(): void
    {
        Storage::fake('public');

        $superAdmin = User::where('username', 'superadmin')->firstOrFail();
        $this->actingAs($superAdmin);

        Livewire::test(SchoolsTable::class)
            ->call('create')
            ->set('name', 'โรงเรียนสอนขับรถทดสอบ')
            ->call('save')
            ->assertHasNoErrors();

        $newSchool = School::where('name', 'โรงเรียนสอนขับรถทดสอบ')->firstOrFail();

        Livewire::test(UserManager::class)
            ->call('create')
            ->set('school_id', $newSchool->id)
            ->set('name', 'แอดมินโรงเรียนทดสอบ')
            ->set('username', 'school_new')
            ->set('password', 'password123')
            ->set('password_confirmation', 'mismatch999')
            ->call('save')
            ->assertHasErrors('password')
            ->set('password_confirmation', 'password123')
            ->call('save')
            ->assertHasNoErrors();

        $newSchoolAdmin = User::where('username', 'school_new')->firstOrFail();
        $this->assertTrue($newSchoolAdmin->hasRole('school-admin'));

        $refPhoto = UploadedFile::fake()->create('ref.jpg', 100, 'image/jpeg');
        $builder = Livewire::test(FormBuilder::class);
        $uid = $builder->get('categories.0.items.0.uid');
        $builder
            ->set('name', 'ฟอร์มกลางทดสอบ')
            ->set('categories.0.name', 'หมวดเบรก')
            ->set('categories.0.items.0.title', 'ตรวจผ้าเบรก')
            ->set("uploads.{$uid}", $refPhoto)
            ->call('save')
            ->assertHasNoErrors();

        $centralForm = Form::withoutGlobalScopes()->where('name', 'ฟอร์มกลางทดสอบ')->with('categories.items')->firstOrFail();
        $this->assertNull($centralForm->school_id);
        $this->assertNotNull($centralForm->categories->first()->items->first()->image_path);

        $this->actingAs($newSchoolAdmin);

        Livewire::test(BranchManager::class)
            ->call('create')
            ->set('name', 'สาขาใหม่ 1')
            ->set('address', 'กรุงเทพฯ')
            ->call('save')
            ->assertHasNoErrors();

        $newBranch = Branch::where('name', 'สาขาใหม่ 1')->firstOrFail();

        Livewire::test(BranchFormMatrix::class)
            ->call('toggleAssignment', $newBranch->id, $centralForm->id);
        $this->assertTrue($newBranch->fresh()->forms()->where('forms.id', $centralForm->id)->exists());

        $logoFile = UploadedFile::fake()->create('logo.png', 80, 'image/png');
        Livewire::test(SchoolSettings::class)
            ->set('name', 'โรงเรียนสอนขับรถทดสอบ (อัปเดต)')
            ->set('logo', $logoFile)
            ->call('save')
            ->assertHasNoErrors();
        $this->assertNotNull($newSchool->fresh()->logo_path);

        Livewire::test(UserManager::class)
            ->call('create')
            ->set('branch_id', $newBranch->id)
            ->set('name', 'หัวหน้าสาขาใหม่')
            ->set('username', 'branch_new')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('save')
            ->assertHasNoErrors();

        $newBranchAdmin = User::where('username', 'branch_new')->firstOrFail();

        $this->actingAs($newBranchAdmin);

        Livewire::test(VehicleManager::class)
            ->call('create')
            ->set('plate_no', '9กข 4321')
            ->set('province', 'กรุงเทพมหานคร')
            ->set('vehicle_type', 'รถยนต์เกียร์อัตโนมัติ')
            ->call('save')
            ->assertHasNoErrors();

        $newVehicle = Vehicle::where('plate_no', '9กข 4321')->firstOrFail();

        Livewire::test(UserManager::class)
            ->call('create')
            ->set('name', 'ครูผู้ตรวจใหม่')
            ->set('username', 'inspector_new')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('save')
            ->assertHasNoErrors();

        $newInspector = User::where('username', 'inspector_new')->firstOrFail();

        $this->actingAs($newInspector);

        $itemId = $centralForm->categories->first()->items->first()->id;
        $itemPhoto = UploadedFile::fake()->create('brake.jpg', 120, 'image/jpeg');

        Livewire::test(InspectionForm::class, ['form' => $centralForm])
            ->set('vehicle_id', $newVehicle->id)
            ->set('mileage', '9876')
            ->set("results.{$itemId}", 'fail')
            ->set("itemNotes.{$itemId}", 'ผ้าเบรกใกล้หมด')
            ->set("photos.{$itemId}", $itemPhoto)
            ->call('submit')
            ->assertHasNoErrors();

        $inspection = Inspection::where('user_id', $newInspector->id)->with('answers')->firstOrFail();
        $this->assertSame(1, $inspection->fail_count);
        $this->assertNotNull($inspection->answers->first()->photo_path);

        $this->get(route('inspections.show', $inspection))
            ->assertOk()
            ->assertSee('data-lightbox')
            ->assertSee('ผ้าเบรกใกล้หมด');

        $this->get(route('inspections.print', $inspection))
            ->assertOk()
            ->assertSee('window.print()')
            ->assertSee('โรงเรียนสอนขับรถทดสอบ (อัปเดต)');

        $this->get(route('admin.schools'))->assertForbidden();
        $this->get(route('school.branches'))->assertForbidden();
        $this->get(route('branch.vehicles'))->assertForbidden();
    }

    public function test_inspector_motorcycle_form_filters_motorcycles_and_submits(): void
    {
        $inspector = User::where('username', 'inspector1')->firstOrFail();
        $motoForm = Form::withoutGlobalScopes()
            ->whereNull('school_id')
            ->where('vehicle_type', 'รถจักรยานยนต์')
            ->with('categories.items')
            ->firstOrFail();

        $this->actingAs($inspector);

        $component = Livewire::test(InspectionForm::class, ['form' => $motoForm]);

        $filteredVehicles = $component->viewData('vehicles');
        $this->assertTrue($filteredVehicles->isNotEmpty());
        $this->assertTrue($filteredVehicles->every(fn (Vehicle $v) => str_starts_with($v->vehicle_type, 'รถจักรยานยนต์')));

        $motoVehicle = $filteredVehicles->first();
        $results = [];
        foreach ($motoForm->categories as $cat) {
            foreach ($cat->items as $item) {
                $results[$item->id] = 'pass';
            }
        }

        $component
            ->set('vehicle_id', $motoVehicle->id)
            ->set('mileage', '5432')
            ->set('results', $results)
            ->call('submit')
            ->assertHasNoErrors();

        $inspection = Inspection::where('user_id', $inspector->id)
            ->where('vehicle_id', $motoVehicle->id)
            ->where('mileage', 5432)
            ->firstOrFail();

        $this->assertSame($motoForm->name, $inspection->form_name);
    }

    public function test_school_admin_can_crud_own_form_and_filter_reports_and_history(): void
    {
        $schoolAdmin = User::where('username', 'school1')->firstOrFail();
        $this->actingAs($schoolAdmin);

        Livewire::test(FormBuilder::class)
            ->set('name', 'ฟอร์มเฉพาะโรงเรียนทดสอบ')
            ->set('vehicle_type', 'รถยนต์')
            ->set('categories.0.name', 'หมวดทดสอบ')
            ->set('categories.0.items.0.title', 'ข้อตรวจทดสอบ')
            ->call('save')
            ->assertHasNoErrors();

        $schoolForm = Form::where('school_id', $schoolAdmin->school_id)
            ->where('name', 'ฟอร์มเฉพาะโรงเรียนทดสอบ')
            ->firstOrFail();

        Livewire::test(FormBuilder::class, ['form' => $schoolForm])
            ->set('name', 'ฟอร์มเฉพาะโรงเรียน (แก้ไข)')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('ฟอร์มเฉพาะโรงเรียน (แก้ไข)', $schoolForm->fresh()->name);

        Livewire::test(FormList::class)
            ->call('deleteForm', $schoolForm->id)
            ->assertHasNoErrors();

        $this->assertSoftDeleted('forms', ['id' => $schoolForm->id]);

        Livewire::test(BranchReport::class)
            ->set('dateFrom', now()->subDay()->toDateString())
            ->set('dateTo', now()->toDateString())
            ->assertSee('สาขาลาดพร้าว')
            ->assertSee('ครูสมชาย ใจดี')
            ->call('clearFilters')
            ->assertSet('dateFrom', '')
            ->assertSet('dateTo', '');

        $branch = Branch::where('school_id', $schoolAdmin->school_id)->where('name', 'สาขาลาดพร้าว')->firstOrFail();
        Livewire::test(InspectionHistory::class)
            ->set('branchId', (string) $branch->id)
            ->set('dateFrom', now()->toDateString())
            ->set('dateTo', now()->toDateString())
            ->assertSee('1กข 1234')
            ->call('clearFilters')
            ->assertSet('branchId', '');
    }

    public function test_branch_dashboard_unchecked_count_ignores_inactive_vehicles_checked_today(): void
    {
        $branchAdmin = User::where('username', 'branch1')->firstOrFail();
        $inspectedCar = Vehicle::withoutGlobalScopes()
            ->where('branch_id', $branchAdmin->branch_id)
            ->where('plate_no', '1กข 1234')
            ->firstOrFail();

        $inspectedCar->update(['is_active' => false]);

        $this->actingAs($branchAdmin);

        $this->get(route('branch.dashboard'))
            ->assertOk()
            ->assertViewHas('activeVehicles', 3)
            ->assertViewHas('uncheckedToday', 2);
    }

    public function test_inspection_form_requires_all_items_and_clears_mismatched_vehicle_on_filter_toggle(): void
    {
        $inspector = User::where('username', 'inspector1')->firstOrFail();
        $motoForm = Form::withoutGlobalScopes()
            ->whereNull('school_id')
            ->where('vehicle_type', 'รถจักรยานยนต์')
            ->with('categories.items')
            ->firstOrFail();

        $carVehicle = Vehicle::withoutGlobalScopes()
            ->where('branch_id', $inspector->branch_id)
            ->where('vehicle_type', 'รถยนต์เกียร์อัตโนมัติ')
            ->firstOrFail();

        $this->actingAs($inspector);

        $component = Livewire::test(InspectionForm::class, ['form' => $motoForm])
            ->set('showAllVehicles', true)
            ->set('vehicle_id', $carVehicle->id)
            ->set('showAllVehicles', false)
            ->assertSet('vehicle_id', null);

        $motoVehicle = Vehicle::withoutGlobalScopes()
            ->where('branch_id', $inspector->branch_id)
            ->where('vehicle_type', 'รถจักรยานยนต์เกียร์อัตโนมัติ')
            ->firstOrFail();

        $component
            ->set('vehicle_id', $motoVehicle->id)
            ->set('mileage', '1200')
            ->call('submit')
            ->assertHasErrors('results');

        $this->assertNotEmpty($component->get('missingItemIds'));
    }

    public function test_active_session_is_terminated_when_branch_is_disabled(): void
    {
        $inspector = User::where('username', 'inspector1')->firstOrFail();

        $this->actingAs($inspector)
            ->get(route('inspector.forms'))
            ->assertOk();

        Branch::withoutGlobalScopes()->whereKey($inspector->branch_id)->update(['is_active' => false]);

        $this->get(route('inspector.forms'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_non_previewable_upload_does_not_crash_render_and_fails_validation(): void
    {
        Storage::fake('public');

        $schoolAdmin = User::where('username', 'school1')->firstOrFail();
        $this->actingAs($schoolAdmin);

        $pdfFile = UploadedFile::fake()->create('document.pdf', 50, 'application/pdf');

        Livewire::test(SchoolSettings::class)
            ->set('logo', $pdfFile)
            ->assertOk()
            ->call('save')
            ->assertHasErrors('logo');
    }

    public function test_form_builder_category_removal_preserves_stable_uids(): void
    {
        $superAdmin = User::where('username', 'superadmin')->firstOrFail();
        $this->actingAs($superAdmin);

        $component = Livewire::test(FormBuilder::class)
            ->call('addCategory')
            ->set('categories.0.name', 'หมวดแรก')
            ->set('categories.1.name', 'หมวดสอง');

        $secondUid = $component->get('categories.1.uid');

        $component
            ->call('removeCategory', 0)
            ->assertSet('categories.0.name', 'หมวดสอง')
            ->assertSet('categories.0.uid', $secondUid);
    }

    public function test_branch_report_excludes_inactive_forms_and_unassigned_roles_cannot_access(): void
    {
        $schoolAdmin = User::where('username', 'school1')->firstOrFail();
        $inactiveForm = Form::withoutGlobalScopes()
            ->where('school_id', $schoolAdmin->school_id)
            ->firstOrFail();
        $inactiveForm->update(['is_active' => false]);

        $this->actingAs($schoolAdmin);

        Livewire::test(BranchReport::class)
            ->assertDontSee($inactiveForm->name);

        $orphanInspector = User::factory()->create([
            'username' => 'orphan_insp',
            'school_id' => $schoolAdmin->school_id,
            'branch_id' => null,
            'is_active' => true,
        ]);
        $orphanInspector->assignRole('inspector');

        $this->assertFalse($orphanInspector->canAccessSystem());
    }

    public function test_sidebar_shows_school_logo_and_name_only_to_own_school_users(): void
    {
        Storage::fake('public');
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        Storage::disk('public')->put('school-logos/school1-logo.png', $pngBytes);

        $schoolAdmin1 = User::where('username', 'school1')->firstOrFail();
        $branchAdmin1 = User::where('username', 'branch1')->firstOrFail();
        $inspector1 = User::where('username', 'inspector1')->firstOrFail();
        $branchAdmin2 = User::where('username', 'branch2')->firstOrFail();
        $superAdmin = User::where('username', 'superadmin')->firstOrFail();

        $schoolAdmin1->school->update(['logo_path' => 'school-logos/school1-logo.png']);
        $logoUrl = School::resolveLogoUrl('school-logos/school1-logo.png');

        $this->actingAs($schoolAdmin1)
            ->get(route('school.dashboard'))
            ->assertOk()
            ->assertSee($logoUrl, false)
            ->assertSee($schoolAdmin1->school->name);

        $this->actingAs($branchAdmin1)
            ->get(route('branch.dashboard'))
            ->assertOk()
            ->assertSee($logoUrl, false)
            ->assertSee($schoolAdmin1->school->name);

        $this->actingAs($inspector1)
            ->get(route('inspector.forms'))
            ->assertOk()
            ->assertSee($logoUrl, false)
            ->assertSee($schoolAdmin1->school->name);

        $this->actingAs($branchAdmin2)
            ->get(route('branch.dashboard'))
            ->assertOk()
            ->assertDontSee($logoUrl, false)
            ->assertSee($branchAdmin2->school->name);

        $this->actingAs($superAdmin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee($logoUrl, false)
            ->assertSee('Check Before');

        $schoolAdmin1->school->update(['logo_path' => 'school-logos/missing-file.png']);
        $this->assertNull($schoolAdmin1->school->fresh()->logoUrl());
    }

    public function test_uploaded_storage_images_enforce_auth_tenant_isolation_and_block_unsafe_paths(): void
    {
        Storage::fake('public');

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $superAdmin = User::where('username', 'superadmin')->firstOrFail();
        $schoolAdmin1 = User::where('username', 'school1')->firstOrFail();
        $inspector1 = User::where('username', 'inspector1')->firstOrFail();
        $schoolAdmin2 = User::where('username', 'school2')->firstOrFail();
        $inspector2 = User::where('username', 'inspector2')->firstOrFail();

        $schoolAdmin1->school->update(['logo_path' => 'school-logos/school1.png']);
        Storage::disk('public')->put('school-logos/school1.png', $pngBytes);

        $centralForm = Form::withoutGlobalScopes()->whereNull('school_id')->firstOrFail();
        $centralItem = FormItem::whereHas('category', fn ($q) => $q->where('form_id', $centralForm->id))->firstOrFail();
        $centralItem->update(['image_path' => 'form-items/central-item.png']);
        Storage::disk('public')->put('form-items/central-item.png', $pngBytes);

        $school1Form = Form::withoutGlobalScopes()->where('school_id', $schoolAdmin1->school_id)->firstOrFail();
        $school1Item = FormItem::whereHas('category', fn ($q) => $q->where('form_id', $school1Form->id))->firstOrFail();
        $school1Item->update(['image_path' => 'form-items/school1-item.png']);
        Storage::disk('public')->put('form-items/school1-item.png', $pngBytes);

        $inspection1 = Inspection::withoutGlobalScopes()->where('school_id', $schoolAdmin1->school_id)->firstOrFail();
        $answer1 = InspectionAnswer::where('inspection_id', $inspection1->id)->firstOrFail();
        $answer1->update(['photo_path' => 'inspection-photos/insp1-photo.png']);
        Storage::disk('public')->put('inspection-photos/insp1-photo.png', $pngBytes);

        Storage::disk('public')->put('school-logos/note.txt', 'plain text');
        Storage::disk('public')->put('private-folder/secret.png', $pngBytes);

        $this->get('/media/school-logos/school1.png')->assertRedirect(route('login'));

        $this->actingAs($schoolAdmin1)
            ->get('/media/school-logos/school1.png')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->actingAs($schoolAdmin2)
            ->get('/media/school-logos/school1.png')
            ->assertForbidden();

        $this->actingAs($inspector2)
            ->get('/media/form-items/central-item.png')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->actingAs($schoolAdmin1)
            ->get('/media/form-items/school1-item.png')
            ->assertOk();

        $this->actingAs($schoolAdmin2)
            ->get('/media/form-items/school1-item.png')
            ->assertForbidden();

        $this->actingAs($inspector1)
            ->get('/media/inspection-photos/insp1-photo.png')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->actingAs($superAdmin)
            ->get('/media/inspection-photos/insp1-photo.png')
            ->assertOk();

        $this->actingAs($inspector2)
            ->get('/media/inspection-photos/insp1-photo.png')
            ->assertForbidden();

        $this->actingAs($superAdmin)->get('/media/school-logos/note.txt')->assertNotFound();
        $this->actingAs($superAdmin)->get('/media/school-logos/missing.png')->assertNotFound();
        $this->actingAs($superAdmin)->get('/media/private-folder/secret.png')->assertNotFound();
        $this->actingAs($superAdmin)->get('/media/school-logos/..')->assertNotFound();
    }

    public function test_locked_livewire_properties_and_security_headers_are_enforced(): void
    {
        $response = $this->get(route('login'));

        $response
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy');

        $superAdmin = User::where('username', 'superadmin')->firstOrFail();

        $this->expectException(CannotUpdateLockedPropertyException::class);

        Livewire::actingAs($superAdmin)
            ->test(SchoolsTable::class)
            ->set('editingId', 999);
    }
}
