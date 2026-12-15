# Check Before — ระบบตรวจสอบสภาพรถก่อนใช้งาน

ระบบตรวจสอบสภาพรถก่อนใช้งาน (Check Before) สำหรับโรงเรียนสอนขับรถ รองรับทั้ง **รถยนต์** และ **รถจักรยานยนต์** แบบ **Multi-tenant** (หนึ่งระบบรองรับหลายโรงเรียน หลายสาขา โดยข้อมูลของแต่ละโรงเรียนแยกขาดจากกัน)

---

## เทคโนโลยีที่ใช้ (Tech Stack)

- **Backend:** PHP 8.2+, Laravel 12
- **Frontend / Reactivity:** HTML5, CSS3, JavaScript (Vanilla JS + Alpine.js), Bootstrap 5.3 + Bootstrap Icons (CDN), Livewire 4
- **Authorization:** Spatie Laravel Permission (`role` + `permission`)
- **Database:** MySQL (XAMPP / MariaDB) และรองรับ SQLite สำหรับ Automated Tests

---

## ความสามารถของระบบ

- **Multi-tenant & Active Control:** แยกข้อมูลอัตโนมัติตามโรงเรียน (`BelongsToSchool` Global Scope + Policy) และบล็อกการเข้าใช้งานทันทีหากบัญชี โรงเรียน หรือสาขาถูกปิดใช้งาน
- **4 บทบาทผู้ใช้ (Roles):**
  1. **Super Admin:** Dashboard ภาพรวมทุกโรงเรียน, สร้าง/แก้ไข/เปิด-ปิดโรงเรียน, สร้างบัญชี School Admin, จัดการ **แบบฟอร์มกลาง** (รถยนต์ & รถจักรยานยนต์)
  2. **School Admin:** Dashboard โรงเรียน, จัดการสาขา, บัญชี Branch Admin, กำหนดแบบฟอร์มให้แต่ละสาขา, สร้าง/แก้ไขแบบฟอร์มของโรงเรียน (+ รูปประกอบข้อตรวจ), ตั้งชื่อและโลโก้โรงเรียน, รายงานรายสาขา และประวัติการตรวจทุกสาขา
  3. **Branch Admin:** Dashboard สาขา, จัดการข้อมูลรถ (รถยนต์/รถจักรยานยนต์/รถบรรทุก/รถโดยสาร), จัดการบัญชีผู้ตรวจในสาขา, ดูประวัติการตรวจของสาขา
  4. **ผู้ตรวจ (Inspector):** เลือกแบบฟอร์มที่สาขาเปิดใช้งาน, กรอกแบบตรวจบนมือถือ (เลือกรถเฉพาะที่เปิดใช้งานในสาขา, เลขไมล์, ปุ่มใหญ่กดง่ายด้วยนิ้ว, แนบรูปถ่ายพร้อมย่อรูปฝั่ง JS ก่อนอัปโหลด), ดูประวัติการตรวจของตนเอง
- **ส่วนกลาง:**
  - กู้คืนรหัสผ่านด้วย OTP ทาง SMS ผ่านเบอร์โทรศัพท์ (`/forgot-password`) รองรับ **ThaiBulkSMS API v2** (`OTP_DRIVER=thaibulksms`), Webhook ทั่วไป (`OTP_DRIVER=webhook`) และโหมดทดสอบบนเครื่อง (`OTP_DRIVER=log`)
  - หน้ารายละเอียดผลตรวจพร้อม Lightbox กดดูรูปขนาดใหญ่ได้ทุก Role
  - หน้าพิมพ์ผลตรวจด้วย `window.print()` พร้อมหัวกระดาษแสดงชื่อและโลโก้โรงเรียน

---

## วิธีติดตั้งและใช้งานต่อ (XAMPP)

### 1. เตรียมความพร้อม
- ติดตั้ง **XAMPP** (PHP 8.2+ และ MySQL/MariaDB) และ **Composer**
- เปิด **Apache** และ **MySQL** ใน XAMPP Control Panel

### 2. ตั้งค่าโปรเจกต์
```bash
# 1. ติดตั้ง PHP dependencies
composer install

# 2. คัดลอกไฟล์ตั้งค่า (หากยังไม่มี .env)
copy .env.example .env

# 3. สร้าง Application Key
php artisan key:generate
```

### 3. ตั้งค่าฐานข้อมูล MySQL
สร้างฐานข้อมูลชื่อ `check_before` (`utf8mb4_unicode_ci`) ใน phpMyAdmin หรือ MySQL จากนั้นตรวจสอบในไฟล์ `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=check_before
DB_USERNAME=root
DB_PASSWORD=
```

จากนั้นรัน Migration, Seeder และสร้าง Storage Symlink สำหรับเก็บรูปภาพ:
```bash
php artisan migrate --seed
php artisan storage:link
```

### 4. เข้าใช้งาน
- **ผ่าน XAMPP Apache:** `http://localhost/CheckBefore/public`
- **หรือผ่าน Artisan Server:**
  ```bash
  php artisan serve
  ```
  แล้วเปิด `http://127.0.0.1:8000`

---

## บัญชีทดสอบ (รหัสผ่านทุกบัญชี: `password`)

| บทบาท (Role) | Username | เบอร์โทรศัพท์ (OTP) | สังกัด |
|---|---|---|---|
| Super Admin | `superadmin` | `0800000001` | แพลตฟอร์ม |
| School Admin | `school1` | `0810000001` | โรงเรียนสอนขับรถปลอดภัย |
| Branch Admin | `branch1` | `0820000001` | สาขาลาดพร้าว (โรงเรียนปลอดภัย) |
| ผู้ตรวจ (Inspector) | `inspector1` | `0830000001` | สาขาลาดพร้าว (โรงเรียนปลอดภัย) |
| School Admin | `school2` | `0810000002` | โรงเรียนสอนขับรถก้าวหน้า |
| Branch Admin | `branch2` | `0820000002` | สาขาเชียงใหม่ (โรงเรียนก้าวหน้า) |
| ผู้ตรวจ (Inspector) | `inspector2` | `0830000002` | สาขาเชียงใหม่ (โรงเรียนก้าวหน้า) |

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
│   │   └── UserController.php                       # จัดการบัญชีผู้ใช้ (ใช้ร่วม 3 Admin Roles)
│   ├── Middleware/EnsureAccountIsActive.php         # ตรวจสถานะ user/school/branch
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
└── Services/                                        # Business Logic & DB Transactions
    ├── FormBuilderService.php                       # บันทึก/แก้ไขแบบฟอร์ม หมวดหมู่ ข้อตรวจ และรูปประกอบ
    └── InspectionRecorder.php                       # บันทึกผลตรวจพร้อม Snapshot ข้อมูลฟอร์มและรูปถ่าย

config/
└── checkbefore.php                                  # ประเภทรถ, จังหวัด, ตัวเลือกผลตรวจ, ชื่อ role

database/
├── migrations/
│   └── 2026_12_14_100000_create_check_before_tables.php
└── seeders/
    ├── RolesAndPermissionsSeeder.php                # Spatie Roles & Permissions
    └── DatabaseSeeder.php                           # ข้อมูลตัวอย่าง (รถยนต์ + รถจักรยานยนต์)

public/
├── css/checkbefore.css                              # ธีมสีส้ม-เทาเข้ม และสไตล์มือถือ/พิมพ์
└── js/checkbefore.js                                # ย่อรูปก่อนอัปโหลด (Canvas) + Lightbox

resources/views/                                     # Pure Blade Views (HTML/CSS เท่านั้น)
├── auth/login.blade.php
├── admin/, school/, branch/, forms/, inspector/, inspections/, users/, profile/
├── components/ui/                                   # Blade UI Components (modal, stat, badge, ...)
├── layouts/                                         # app.blade.php, guest.blade.php, partials/menu.blade.php
└── livewire/                                        # Blade Templates ของ Livewire Components

routes/
├── web.php                                          # Routes หลักทั้งหมดชี้ไปยัง Controllers
└── auth.php                                         # Login & Logout
```

---

## การทดสอบอัตโนมัติ (Automated Tests)

รันคำสั่ง:
```bash
php artisan test
```
> หมายเหตุ: ชุดทดสอบใช้ SQLite `:memory:` ตามค่าใน `phpunit.xml` เพื่อไม่ให้กระทบข้อมูลจริงใน MySQL

---

## แนวทางการพัฒนาต่อ (Developer Guide)

- **เพิ่มหน้าใหม่:** สร้าง Controller ใน `app/Http/Controllers/`, ประกาศ Route ใน `routes/web.php` พร้อม Middleware `role:` / `permission:`, และเพิ่มลิงก์เมนูใน `resources/views/layouts/partials/menu.blade.php`
- **เพิ่มตารางที่ผูกกับโรงเรียน (Multi-tenant):** ใส่คอลัมน์ `school_id` ใน Migration และใช้ Trait `App\Models\Concerns\BelongsToSchool` ใน Model เพื่อให้ Query แยกข้อมูลตามโรงเรียนให้อัตโนมัติ
- **เพิ่ม Role หรือ Permission:** แก้ไข `RolesAndPermissionsSeeder::MATRIX` แล้วรัน `php artisan db:seed --class=RolesAndPermissionsSeeder`
- **เพิ่มประเภทรถหรือจังหวัด:** แก้ไขใน `config/checkbefore.php`
- **เพิ่ม Business Logic ที่ซับซ้อน (Transaction / Upload):** แยกไว้ใน `app/Services/` เพื่อให้ Controller และ Livewire Component กระชับและทดสอบแยกได้ง่าย
