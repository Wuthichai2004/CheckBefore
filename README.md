# Check Before — ระบบตรวจสอบสภาพรถก่อนใช้งาน

ระบบตรวจสอบสภาพรถก่อนใช้งาน (Check Before) สำหรับโรงเรียนสอนขับรถ รองรับทั้ง **รถยนต์** และ **รถจักรยานยนต์** แบบ **Multi-tenant** (หนึ่งระบบรองรับหลายโรงเรียน หลายสาขา โดยข้อมูลของแต่ละโรงเรียนแยกขาดจากกัน)

---

## เทคโนโลยีที่ใช้ (Tech Stack)

- **Backend:** PHP 8.2+, Laravel 12
- **Frontend / Reactivity:** HTML5, CSS3, JavaScript (Vanilla JS + Alpine.js), Bootstrap 5.3 + Bootstrap Icons (CDN พร้อม SRI), Livewire 4 (ไม่ต้องใช้ npm/build step)
- **Authorization:** Spatie Laravel Permission (`role` + `permission`) + Laravel Policies
- **Database:** MySQL (XAMPP / MariaDB) และ SQLite `:memory:` สำหรับ Automated Tests

---

## ความสามารถของระบบ

- **Multi-tenant & Active Control:** แยกข้อมูลอัตโนมัติตามโรงเรียน (`BelongsToSchool` Global Scope + Policy) และตัดสิทธิ์ทันทีหากบัญชี โรงเรียน หรือสาขาถูกปิดใช้งาน
- **4 บทบาทผู้ใช้ (Roles):**
  1. **Super Admin:** Dashboard ภาพรวมทุกโรงเรียน, สร้าง/แก้ไข/เปิด-ปิดโรงเรียน, สร้าง/แก้ไขบัญชี School Admin (พร้อมยืนยันรหัสผ่าน), จัดการ **แบบฟอร์มกลาง**, และดูประวัติการตรวจของทุกโรงเรียน
  2. **School Admin:** Dashboard โรงเรียน, จัดการสาขา, บัญชี Branch Admin, กำหนดแบบฟอร์มให้แต่ละสาขา, สร้าง/แก้ไข/ลบแบบฟอร์มของโรงเรียน (+ รูปประกอบข้อละ 1 รูป), ตั้งชื่อและโลโก้โรงเรียน (แสดงบน Sidebar/Topbar ของโรงเรียนตนเองและหน้าพิมพ์), รายงานรายสาขา, และประวัติการตรวจทุกสาขา
  3. **Branch Admin:** Dashboard สาขา, จัดการข้อมูลรถในสาขา, จัดการบัญชีผู้ตรวจในสาขา, ดูประวัติการตรวจของสาขา
  4. **ผู้ตรวจ (Inspector):** เลือกแบบฟอร์มที่สาขาเปิดใช้งาน, กรอกแบบตรวจบนมือถือ (เลือกรถเฉพาะที่เปิดใช้งานในสาขา, เลขไมล์, ปุ่มใหญ่กดง่ายมือเดียว, แยกปุ่มถ่ายรูปจากกล้องและเลือกจากคลังรูปภาพพร้อมย่อรูปฝั่ง JS), ดูประวัติการตรวจของตนเอง
- **ส่วนกลาง:**
  - หน้ารายละเอียดผลตรวจพร้อม Lightbox กดดูรูปขนาดใหญ่ได้ครบทั้ง 4 Role
  - หน้าพิมพ์ผลตรวจด้วย `window.print()` พร้อมหัวกระดาษแสดงชื่อและโลโก้โรงเรียน และปิดแท็บกลับหน้ารายละเอียดได้ทันที
- **มาตรฐานความปลอดภัย:**
  - เสิร์ฟไฟล์รูปที่อัปโหลดผ่าน `/media/{path}` (`StorageFileController`) ที่บังคับ Login และตรวจสิทธิ์ตาม Tenant/Policy (ไม่เปิดไฟล์สาธารณะ และไม่ต้องรัน `storage:link`)
  - บังคับตรวจสิทธิ์ทุก Livewire Request (`Livewire::addPersistentMiddleware`) และล็อกตัวแปรฝั่งเซิร์ฟเวอร์ด้วย `#[Locked]`
  - กำหนด HTTP Security Headers (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`) และ SRI (`integrity`) บน Bootstrap CDN

---

## วิธีติดตั้งและใช้งานต่อ (XAMPP)

### 1. เตรียมความพร้อม
- ติดตั้ง **XAMPP** (PHP 8.2+ และ MySQL/MariaDB) และ **Composer**
- เปิด **Apache** และ **MySQL** ใน XAMPP Control Panel

### 2. ตั้งค่าโปรเจกต์
```bash
composer install
copy .env.example .env
php artisan key:generate
```

### 3. ตั้งค่าฐานข้อมูลและ Timezone ใน `.env`
สร้างฐานข้อมูลชื่อ `check_before` (`utf8mb4_unicode_ci`) ใน phpMyAdmin หรือ MySQL แล้วตรวจสอบค่าใน `.env`:
```env
APP_TIMEZONE=Asia/Bangkok

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=check_before
DB_USERNAME=root
DB_PASSWORD=
```

จากนั้นนำเข้าฐานข้อมูล (เลือกวิธีใดวิธีหนึ่ง):
- **วิธีที่ 1 (แนะนำ — Laravel Migration & Seeder):**
  ```bash
  php artisan migrate --seed
  ```
- **วิธีที่ 2 (นำเข้าผ่าน phpMyAdmin):** Import ไฟล์ `database/sql/check_before.sql` เข้าสู่ฐานข้อมูล `check_before`

### 4. เข้าใช้งาน
- **ผ่าน XAMPP Apache:** `http://localhost/CheckBefore/public`
- **หรือผ่าน Artisan Server:**
  ```bash
  php artisan serve
  ```
  แล้วเปิด `http://127.0.0.1:8000`

---

## บัญชีทดสอบ (รหัสผ่านทุกบัญชี: `password`)

| บทบาท (Role) | Username | สังกัด |
|---|---|---|
| Super Admin | `superadmin` | แพลตฟอร์ม |
| School Admin | `school1` | โรงเรียนสอนขับรถปลอดภัย |
| Branch Admin | `branch1` | สาขาลาดพร้าว (โรงเรียนปลอดภัย) |
| ผู้ตรวจ (Inspector) | `inspector1` | สาขาลาดพร้าว (โรงเรียนปลอดภัย) |
| School Admin | `school2` | โรงเรียนสอนขับรถก้าวหน้า |
| Branch Admin | `branch2` | สาขาเชียงใหม่ (โรงเรียนก้าวหน้า) |
| ผู้ตรวจ (Inspector) | `inspector2` | สาขาเชียงใหม่ (โรงเรียนก้าวหน้า) |

---

## โครงสร้างไฟล์สำคัญ (MVC + Livewire)

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/AuthenticatedSessionController.php  # Login / Logout
│   │   ├── Admin/                                   # DashboardController, SchoolController
│   │   ├── School/                                  # Dashboard, Branch, BranchForm, Setting, Report
│   │   ├── Branch/                                  # DashboardController, VehicleController
│   │   ├── Inspector/                               # FormController, InspectionController
│   │   ├── DashboardController.php                  # Redirect ตาม Role หลัง Login
│   │   ├── FormController.php                       # รายการ/สร้าง/แก้ไข/ดูรายละเอียดฟอร์ม
│   │   ├── InspectionController.php                 # ประวัติ/รายละเอียด/หน้าพิมพ์ (window.print)
│   │   ├── ProfileController.php                    # เปลี่ยนรหัสผ่านตัวเอง
│   │   ├── StorageFileController.php                # เสิร์ฟรูปอัปโหลด (/media/...) พร้อมตรวจสิทธิ์ Tenant
│   │   └── UserController.php                       # จัดการบัญชีผู้ใช้ (ใช้ร่วม 3 Admin Roles)
│   ├── Middleware/
│   │   ├── EnsureAccountIsActive.php                # ตรวจสถานะ user/school/branch
│   │   └── SecurityHeaders.php                      # HTTP Security Headers
│   └── Requests/Auth/LoginRequest.php               # ตรวจสอบข้อมูล Login + rate limit
├── Livewire/                                        # Class-based Livewire (แยก Logic ออกจาก View)
│   ├── Admin/SchoolsTable.php
│   ├── Branch/VehicleManager.php
│   ├── Forms/FormBuilder.php, FormList.php
│   ├── Inspections/InspectionHistory.php
│   ├── Inspector/InspectionForm.php
│   ├── School/BranchFormMatrix.php, BranchManager.php, BranchReport.php, SchoolSettings.php
│   └── Users/UserManager.php
├── Models/                                          # Model + ความสัมพันธ์ Eloquent
│   ├── Concerns/BelongsToSchool.php                 # Global Scope แยกข้อมูลตาม school_id
│   ├── School.php, Branch.php, User.php, Vehicle.php
│   ├── Form.php, FormCategory.php, FormItem.php
│   └── Inspection.php, InspectionAnswer.php
├── Policies/
│   ├── FormPolicy.php                               # สิทธิ์ดู/แก้ไขฟอร์ม (ห้ามแก้ฟอร์มกลาง)
│   └── InspectionPolicy.php                         # สิทธิ์ดูผลตรวจตาม role & tenant
├── Providers/
│   └── AppServiceProvider.php                       # Bootstrap Pagination + Livewire Persistent Middleware
└── Services/                                        # Business Logic & DB Transactions
    ├── FormBuilderService.php                       # บันทึก/แก้ไขแบบฟอร์ม หมวดหมู่ ข้อตรวจ และรูปประกอบ
    └── InspectionRecorder.php                       # บันทึกผลตรวจพร้อม Snapshot ข้อมูลฟอร์มและรูปถ่าย

config/
└── checkbefore.php                                  # ประเภทรถ, จังหวัด, ชื่อ role

database/
├── migrations/
│   └── 2026_12_14_100000_create_check_before_tables.php
├── seeders/
│   ├── RolesAndPermissionsSeeder.php                # Spatie Roles & Permissions
│   └── DatabaseSeeder.php                           # ข้อมูลตัวอย่าง (รถยนต์ + รถจักรยานยนต์)
└── sql/
    └── check_before.sql                             # ไฟล์ฐานข้อมูลตั้งต้นพร้อม Import ใน phpMyAdmin

docs/
└── CheckBefore_File_Guide.xlsx                      # ตารางอธิบายหน้าที่ของทุกไฟล์ในระบบ (Excel)

public/
├── css/checkbefore.css                              # ธีมสีส้ม-เทาเข้ม และสไตล์มือถือ/พิมพ์
├── images/                                          # ไอคอนรถจักรยานยนต์และโลโก้โรงเรียนเริ่มต้น
└── js/checkbefore.js                                # ย่อรูปก่อนอัปโหลด (Canvas) + Lightbox

resources/views/                                     # Pure Blade Views
├── auth/login.blade.php
├── admin/, school/, branch/, forms/, inspector/, inspections/, users/, profile/
├── components/ui/                                   # Blade UI Components (modal, stat, badge, ...)
├── layouts/                                         # app.blade.php, guest.blade.php, partials/{menu,bottom-nav}.blade.php
└── livewire/                                        # Blade Templates ของ Livewire Components

routes/
├── web.php                                          # Routes หลักทั้งหมดชี้ไปยัง Controllers
└── auth.php                                         # Login & Logout

tests/Feature/
├── Auth/{AuthenticationTest,PasswordUpdateTest}.php # ทดสอบ Login, Logout, ยืนยันรหัสผ่าน
├── CheckBeforeTest.php                              # ทดสอบฟีเจอร์หลัก, Tenant Isolation, Security
└── TestReport35CasesTest.php                        # ชุดทดสอบครบ 35 กรณี (TC001-TC035)
```

---

## การทดสอบอัตโนมัติ (Automated Tests)

```bash
php artisan test
```
> ชุดทดสอบใช้ SQLite `:memory:` ตามค่าใน `phpunit.xml` จึงไม่กระทบข้อมูลในฐานข้อมูล MySQL

---

## แนวทางการพัฒนาต่อ (Developer Guide)

- **เพิ่มหน้าใหม่:** สร้าง Controller ใน `app/Http/Controllers/`, ประกาศ Route ใน `routes/web.php` พร้อม Middleware `role:` / `permission:`, และเพิ่มลิงก์ใน `resources/views/layouts/partials/menu.blade.php` (และ `bottom-nav.blade.php` หากต้องการบนมือถือ)
- **เพิ่มตารางที่ผูกกับโรงเรียน (Multi-tenant):** ใส่คอลัมน์ `school_id` ใน Migration และใช้ Trait `App\Models\Concerns\BelongsToSchool` ใน Model เพื่อให้ Query แยกข้อมูลตามโรงเรียนอัตโนมัติ
- **เพิ่ม Role หรือ Permission:** แก้ไข `RolesAndPermissionsSeeder::MATRIX` แล้วรัน `php artisan db:seed --class=RolesAndPermissionsSeeder`
- **เพิ่มประเภทรถหรือจังหวัด:** แก้ไขใน `config/checkbefore.php`
- **เพิ่ม Business Logic ที่ซับซ้อน (Transaction / Upload):** แยกไว้ใน `app/Services/` และล็อกตัวแปร ID ฝั่ง Livewire ด้วย `#[Locked]`
