<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SchoolController as AdminSchoolController;
use App\Http\Controllers\Branch\DashboardController as BranchDashboardController;
use App\Http\Controllers\Branch\VehicleController as BranchVehicleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\Inspector\FormController as InspectorFormController;
use App\Http\Controllers\Inspector\InspectionController as InspectorInspectionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\School\BranchController as SchoolBranchController;
use App\Http\Controllers\School\BranchFormController as SchoolBranchFormController;
use App\Http\Controllers\School\DashboardController as SchoolDashboardController;
use App\Http\Controllers\School\ReportController as SchoolReportController;
use App\Http\Controllers\School\SettingController as SchoolSettingController;
use App\Http\Controllers\StorageFileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('media/{path}', StorageFileController::class)
        ->where('path', '(school-logos|form-items|inspection-photos)/[A-Za-z0-9._-]+')
        ->name('media.show');

    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('profile', [ProfileController::class, 'edit'])
        ->middleware('permission:password.change-own')
        ->name('profile');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])
        ->middleware('permission:password.change-own')
        ->name('profile.password');

    Route::prefix('admin')->name('admin.')->middleware('role:super-admin')->group(function () {
        Route::get('dashboard', AdminDashboardController::class)
            ->middleware('permission:dashboard.platform')->name('dashboard');
        Route::get('schools', [AdminSchoolController::class, 'index'])
            ->middleware('permission:schools.manage')->name('schools');
    });

    Route::get('users', [UserController::class, 'index'])
        ->middleware('role:super-admin|school-admin|branch-admin')
        ->name('users.index');

    Route::middleware('role:super-admin|school-admin')->group(function () {
        Route::get('forms', [FormController::class, 'index'])->name('forms.index');
        Route::get('forms/create', [FormController::class, 'create'])->name('forms.create');
        Route::get('forms/{form}/edit', [FormController::class, 'edit'])->name('forms.edit');
    });

    Route::get('forms/{form}', [FormController::class, 'show'])->name('forms.show');

    Route::prefix('school')->name('school.')->middleware('role:school-admin')->group(function () {
        Route::get('dashboard', SchoolDashboardController::class)
            ->middleware('permission:dashboard.school')->name('dashboard');
        Route::get('branches', [SchoolBranchController::class, 'index'])
            ->middleware('permission:branches.manage')->name('branches');
        Route::get('branch-forms', [SchoolBranchFormController::class, 'index'])
            ->middleware('permission:branch-forms.assign')->name('branch-forms');
        Route::get('settings', [SchoolSettingController::class, 'edit'])
            ->middleware('permission:school-settings.manage')->name('settings');
        Route::get('reports', [SchoolReportController::class, 'index'])
            ->middleware('permission:reports.school')->name('reports');
    });

    Route::prefix('branch')->name('branch.')->middleware('role:branch-admin')->group(function () {
        Route::get('dashboard', BranchDashboardController::class)
            ->middleware('permission:dashboard.branch')->name('dashboard');
        Route::get('vehicles', [BranchVehicleController::class, 'index'])
            ->middleware('permission:vehicles.manage')->name('vehicles');
    });

    Route::prefix('inspector')->name('inspector.')->middleware('role:inspector')->group(function () {
        Route::get('forms', [InspectorFormController::class, 'index'])->name('forms');
        Route::get('forms/{form}/inspect', [InspectorInspectionController::class, 'create'])
            ->middleware('permission:inspections.create')->name('inspect');
    });

    Route::get('inspections', [InspectionController::class, 'index'])
        ->middleware('role:super-admin|school-admin|branch-admin|inspector')
        ->name('inspections.index');
    Route::get('inspections/{inspection}', [InspectionController::class, 'show'])
        ->middleware('permission:inspections.view')
        ->name('inspections.show');
    Route::get('inspections/{inspection}/print', [InspectionController::class, 'print'])
        ->middleware('permission:inspections.view')
        ->name('inspections.print');
});

require __DIR__.'/auth.php';
