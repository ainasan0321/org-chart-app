<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\OrganizationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentHistoryController;
use App\Http\Controllers\EmployeePositionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware(['auth', 'can:view-organization'])->group(function () {
    Route::redirect('/', 'employees');
    Route::middleware('can:register-user')->group(function () {
        Route::get('/register', [AccountController::class, 'create'])->name('register');
        Route::post('/register', [AccountController::class, 'store']);
    });

    // CSV出力
    // 社員
    Route::get('/employees/export', [EmployeeController::class, 'export'])->name('employees.export');
    // 部署
    Route::get('/departments/{department}/export', [DepartmentController::class, 'export'])->name('departments.export');
    // 組織図
    Route::get('/organizations/export', [OrganizationController::class, 'export'])->name('organizations.export');

    // 社員一覧
    Route::resource('employees', EmployeeController::class);

    // 部署一覧
    Route::resource('departments', DepartmentController::class)->only(['index', 'show']);

    // 組織図一覧
    Route::get('/organization', [OrganizationController::class, 'index'])->name('organization.index');

    // 新しい所属や役職を、開始日つきで登録する・現在の所属や役職に、終了日を入れる
    Route::post('employees/{employee}/department-histories', [DepartmentHistoryController::class, 'store'])->name('employees.department-histories.store');
    Route::patch('department-histories/{departmentHistory}/end', [DepartmentHistoryController::class, 'end'])->name('department-histories.end');
    Route::post('employees/{employee}/employee-positions', [EmployeePositionController::class, 'store'])->name('employees.employee-positions.store');
    Route::patch('employee-positions/{employeePosition}/end', [EmployeePositionController::class, 'end'])->name('employee-positions.end');
});
