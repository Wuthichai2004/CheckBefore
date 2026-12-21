<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Form;
use App\Models\Inspection;
use App\Models\School;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $password = Hash::make('password');

        $superAdmin = $this->seedUser('superadmin', [
            'name' => 'ผู้ดูแลระบบหลัก',
            'phone' => '0800000001',
            'password' => $password,
            'is_active' => true,
        ], 'super-admin');

        $centralCarForm = Form::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => null, 'name' => 'แบบตรวจสภาพรถยนต์มาตรฐานก่อนใช้งาน'],
            [
                'vehicle_type' => 'รถยนต์',
                'description' => 'แบบฟอร์มกลางสำหรับตรวจสอบความพร้อมของรถยนต์สอนขับก่อนออกฝึกทุกครั้ง',
                'is_active' => true,
            ]
        );

        if ($centralCarForm->categories()->count() === 0) {
            $this->seedFormStructure($centralCarForm, [
                'ภายนอกและยางรถ' => [
                    'สภาพยางทั้ง 4 ล้อ และลมยางปกติ',
                    'ไฟหน้า ไฟเลี้ยว และไฟเบรกติดครบทุกดวง',
                    'กระจกมองข้างและกระจกมองหลังสะอาด ไม่แตกร้าว',
                ],
                'ห้องเครื่องและของเหลว' => [
                    'ระดับน้ำมันเครื่องอยู่ในเกณฑ์ปกติ',
                    'ระดับน้ำหล่อเย็นและน้ำฉีดกระจกเพียงพอ',
                ],
                'ภายในห้องโดยสารและความปลอดภัย' => [
                    'เข็มขัดนิรภัยใช้งานได้ปกติทุกที่นั่ง',
                    'เบรกมือและเบรกฝั่งครูฝึกทำงานปกติ',
                    'แตรและที่ปัดน้ำฝนใช้งานได้ปกติ',
                ],
            ]);
        }

        $centralMotoForm = Form::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => null, 'name' => 'แบบตรวจสภาพรถจักรยานยนต์มาตรฐานก่อนใช้งาน'],
            [
                'vehicle_type' => 'รถจักรยานยนต์',
                'description' => 'แบบฟอร์มกลางสำหรับตรวจสอบความพร้อมของรถจักรยานยนต์สอนขับก่อนฝึกปฏิบัติ',
                'is_active' => true,
            ]
        );

        if ($centralMotoForm->categories()->count() === 0) {
            $this->seedFormStructure($centralMotoForm, [
                'ระบบบังคับเลี้ยว เบรก และยางรถ' => [
                    'สภาพยางหน้า-หลัง ดอกยาง และลมยางปกติ',
                    'เบรกหน้าและเบรกหลังทำงานปกติ ไม่ติดขัด',
                    'แฮนด์บังคับเลี้ยวหมุนคล่อง ไม่สั่นคลอน',
                ],
                'ระบบไฟส่องสว่างและสัญญาณ' => [
                    'ไฟหน้า (สูง-ต่ำ) และไฟท้าย/ไฟเบรกติดสว่างปกติ',
                    'ไฟเลี้ยวซ้าย-ขวา และแตรทำงานปกติ',
                    'กระจกมองข้างซ้าย-ขวาครบถ้วน มองเห็นชัดเจน',
                ],
                'เครื่องยนต์ ระบบขับเคลื่อน และความปลอดภัย' => [
                    'โซ่/สายพานขับเคลื่อนตึงพอดีและสภาพพร้อมใช้งาน',
                    'ระดับน้ำมันเครื่องและเชื้อเพลิงเพียงพอ',
                    'ขาตั้งเดี่ยว-ขาตั้งคู่ และหมวกนิรภัยพร้อมใช้งาน',
                ],
            ]);
        }

        $schoolA = School::firstOrCreate(
            ['name' => 'โรงเรียนสอนขับรถปลอดภัย'],
            ['logo_path' => 'images/school-driver-logo.webp', 'is_active' => true]
        );
        if (! $schoolA->logo_path) {
            $schoolA->update(['logo_path' => 'images/school-driver-logo.webp']);
        }

        $branchA1 = Branch::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => $schoolA->id, 'name' => 'สาขาลาดพร้าว'],
            ['address' => '123 ถ.ลาดพร้าว เขตจตุจักร กรุงเทพมหานคร', 'is_active' => true]
        );

        $branchA2 = Branch::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => $schoolA->id, 'name' => 'สาขาบางนา'],
            ['address' => '456 ถ.บางนา-ตราด เขตบางนา กรุงเทพมหานคร', 'is_active' => true]
        );

        $schoolAForm = Form::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => $schoolA->id, 'name' => 'แบบตรวจรถจักรยานยนต์ฝึกหัด (เฉพาะโรงเรียน)'],
            [
                'vehicle_type' => 'รถจักรยานยนต์',
                'description' => 'แบบฟอร์มเฉพาะของโรงเรียนสำหรับตรวจเช็กรถจักรยานยนต์ก่อนเข้าสนามฝึก',
                'is_active' => true,
            ]
        );

        if ($schoolAForm->categories()->count() === 0) {
            $this->seedFormStructure($schoolAForm, [
                'ระบบพื้นฐานรถจักรยานยนต์' => [
                    'เบรกหน้า-หลังทำงานปกติ',
                    'ไฟหน้า ไฟท้าย ไฟเลี้ยว และแตรทำงานปกติ',
                    'ดอกยางและลมยางพร้อมใช้งาน',
                ],
            ]);
        }

        $branchA1->forms()->syncWithoutDetaching([$centralCarForm->id, $centralMotoForm->id, $schoolAForm->id]);
        $branchA2->forms()->syncWithoutDetaching([$centralCarForm->id, $centralMotoForm->id]);

        $schoolAdminA = $this->seedUser('school1', [
            'school_id' => $schoolA->id,
            'name' => 'ผู้ดูแลโรงเรียนปลอดภัย',
            'phone' => '0810000001',
            'password' => $password,
            'is_active' => true,
        ], 'school-admin');

        $branchAdminA1 = $this->seedUser('branch1', [
            'school_id' => $schoolA->id,
            'branch_id' => $branchA1->id,
            'name' => 'หัวหน้าสาขาลาดพร้าว',
            'phone' => '0820000001',
            'password' => $password,
            'is_active' => true,
        ], 'branch-admin');

        $inspectorA1 = $this->seedUser('inspector1', [
            'school_id' => $schoolA->id,
            'branch_id' => $branchA1->id,
            'name' => 'ครูสมชาย ใจดี',
            'phone' => '0830000001',
            'password' => $password,
            'is_active' => true,
        ], 'inspector');

        $vehicleA1 = Vehicle::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => $schoolA->id, 'plate_no' => '1กข 1234', 'province' => 'กรุงเทพมหานคร'],
            [
                'branch_id' => $branchA1->id,
                'vehicle_type' => 'รถยนต์เกียร์อัตโนมัติ',
                'is_active' => true,
            ]
        );

        Vehicle::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => $schoolA->id, 'plate_no' => '2กค 5678', 'province' => 'กรุงเทพมหานคร'],
            [
                'branch_id' => $branchA1->id,
                'vehicle_type' => 'รถยนต์เกียร์ธรรมดา',
                'is_active' => true,
            ]
        );

        $motoA1 = Vehicle::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => $schoolA->id, 'plate_no' => '1กจ 456', 'province' => 'กรุงเทพมหานคร'],
            [
                'branch_id' => $branchA1->id,
                'vehicle_type' => 'รถจักรยานยนต์เกียร์อัตโนมัติ',
                'is_active' => true,
            ]
        );

        Vehicle::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => $schoolA->id, 'plate_no' => '2กฉ 789', 'province' => 'กรุงเทพมหานคร'],
            [
                'branch_id' => $branchA1->id,
                'vehicle_type' => 'รถจักรยานยนต์เกียร์ธรรมดา',
                'is_active' => true,
            ]
        );

        Vehicle::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => $schoolA->id, 'plate_no' => '3งจ 9900', 'province' => 'กรุงเทพมหานคร'],
            [
                'branch_id' => $branchA2->id,
                'vehicle_type' => 'รถยนต์เกียร์อัตโนมัติ',
                'is_active' => true,
            ]
        );

        Vehicle::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => $schoolA->id, 'plate_no' => '4กช 321', 'province' => 'กรุงเทพมหานคร'],
            [
                'branch_id' => $branchA2->id,
                'vehicle_type' => 'รถจักรยานยนต์',
                'is_active' => true,
            ]
        );

        if (Inspection::withoutGlobalScopes()->where('school_id', $schoolA->id)->count() === 0) {
            $this->seedPassedInspection($centralCarForm, $vehicleA1, $inspectorA1, 45210, 'รถพร้อมใช้งานสำหรับรอบเช้า');
            $this->seedPassedInspection($centralMotoForm, $motoA1, $inspectorA1, 12450, 'รถจักรยานยนต์พร้อมฝึกปฏิบัติ');
        }

        $schoolB = School::firstOrCreate(
            ['name' => 'โรงเรียนสอนขับรถก้าวหน้า'],
            ['is_active' => true]
        );

        $branchB1 = Branch::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => $schoolB->id, 'name' => 'สาขาเชียงใหม่'],
            ['address' => '99 ถ.ห้วยแก้ว อ.เมือง เชียงใหม่', 'is_active' => true]
        );

        $branchB1->forms()->syncWithoutDetaching([$centralCarForm->id, $centralMotoForm->id]);

        $schoolAdminB = $this->seedUser('school2', [
            'school_id' => $schoolB->id,
            'name' => 'ผู้ดูแลโรงเรียนก้าวหน้า',
            'phone' => '0810000002',
            'password' => $password,
            'is_active' => true,
        ], 'school-admin');

        $branchAdminB1 = $this->seedUser('branch2', [
            'school_id' => $schoolB->id,
            'branch_id' => $branchB1->id,
            'name' => 'หัวหน้าสาขาเชียงใหม่',
            'phone' => '0820000002',
            'password' => $password,
            'is_active' => true,
        ], 'branch-admin');

        $inspectorB1 = $this->seedUser('inspector2', [
            'school_id' => $schoolB->id,
            'branch_id' => $branchB1->id,
            'name' => 'ครูวิชัย มั่นคง',
            'phone' => '0830000002',
            'password' => $password,
            'is_active' => true,
        ], 'inspector');

        Vehicle::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => $schoolB->id, 'plate_no' => 'กข 8888', 'province' => 'เชียงใหม่'],
            [
                'branch_id' => $branchB1->id,
                'vehicle_type' => 'รถยนต์เกียร์ธรรมดา',
                'is_active' => true,
            ]
        );

        Vehicle::withoutGlobalScopes()->firstOrCreate(
            ['school_id' => $schoolB->id, 'plate_no' => '1กต 555', 'province' => 'เชียงใหม่'],
            [
                'branch_id' => $branchB1->id,
                'vehicle_type' => 'รถจักรยานยนต์',
                'is_active' => true,
            ]
        );
    }

    protected function seedUser(string $username, array $attributes, string $role): User
    {
        $user = User::firstOrCreate(['username' => $username], $attributes);

        if (! $user->phone && ! empty($attributes['phone']) && ! User::where('phone', $attributes['phone'])->exists()) {
            $user->update(['phone' => $attributes['phone']]);
        }

        $user->syncRoles([$role]);

        return $user;
    }

    protected function seedFormStructure(Form $form, array $categories): void
    {
        $catOrder = 1;
        foreach ($categories as $catName => $items) {
            $category = $form->categories()->create([
                'name' => $catName,
                'sort_order' => $catOrder++,
            ]);

            $itemOrder = 1;
            foreach ($items as $title) {
                $category->items()->create([
                    'title' => $title,
                    'sort_order' => $itemOrder++,
                ]);
            }
        }
    }

    protected function seedPassedInspection(Form $form, Vehicle $vehicle, User $inspector, int $mileage, string $note): void
    {
        $form->load('categories.items');
        $allItems = $form->categories->flatMap(fn ($c) => $c->items->map(fn ($i) => ['cat' => $c->name, 'item' => $i]));

        $inspection = Inspection::withoutGlobalScopes()->create([
            'school_id' => $vehicle->school_id,
            'branch_id' => $vehicle->branch_id,
            'form_id' => $form->id,
            'vehicle_id' => $vehicle->id,
            'user_id' => $inspector->id,
            'form_name' => $form->name,
            'mileage' => $mileage,
            'note' => $note,
            'pass_count' => $allItems->count(),
            'fail_count' => 0,
            'inspected_at' => now()->subHours(2),
        ]);

        $order = 1;
        foreach ($allItems as $entry) {
            $inspection->answers()->create([
                'form_item_id' => $entry['item']->id,
                'category_name' => $entry['cat'],
                'item_title' => $entry['item']->title,
                'result' => 'pass',
                'sort_order' => $order++,
            ]);
        }
    }
}
