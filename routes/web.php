<?php

use App\Http\Controllers\Auth\FirstAdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDepartmentController;
use App\Http\Controllers\GeneralInformationController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SiteSettingsController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'site.home')->name('home');
Route::view('/our-story', 'site.home')->name('site.about');
Route::view('/rice', 'site.home')->name('site.rice');
Route::view('/quality', 'site.home')->name('site.quality');
Route::view('/contact', 'site.home')->name('site.contact');
Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->whereNumber('employee')->name('employees.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/setup', [FirstAdminController::class, 'create'])->name('setup');
    Route::post('/setup', [FirstAdminController::class, 'store'])->middleware('throttle:3,1')->name('setup.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::view('/dashboard', 'welcome')->middleware('permission:dashboard.view')->name('dashboard');
    Route::view('/dashboard/daily-entry', 'welcome')->middleware('permission:dashboard.view')->name('dashboard.daily-entry');

    Route::middleware('permission:settings.manage')->group(function (): void {
        Route::get('/settings/site', [SiteSettingsController::class, 'editSite'])->name('site-settings.edit');
        Route::put('/settings/site', [SiteSettingsController::class, 'updateSite'])->name('site-settings.update');
        Route::get('/settings/social-media', [SiteSettingsController::class, 'editSocial'])->name('social-media-settings.edit');
        Route::put('/settings/social-media', [SiteSettingsController::class, 'updateSocial'])->name('social-media-settings.update');
    });

    Route::middleware('permission:transactions.view')->group(function (): void {
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    });
    Route::middleware('permission:transactions.manage')->group(function (): void {
        Route::get('/sales/create', [TransactionController::class, 'create'])->defaults('type', 'sale')->name('sales.create');
        Route::get('/transactions/{type}/create', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transactions/{type}', [TransactionController::class, 'store'])->name('transactions.store');
    });

    Route::middleware('permission:products.view')->group(function (): void {
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/{product}/barcode', [ProductController::class, 'barcode'])->name('products.barcode');
        Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    });
    Route::middleware('permission:products.manage')->group(function (): void {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    Route::middleware('permission:customers.view')->group(function (): void {
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{customer}/balance', [CustomerController::class, 'balance'])->name('customers.balance');
    });
    Route::middleware('permission:customers.manage')->group(function (): void {
        Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    });

    Route::middleware('permission:banks.view')->group(function (): void {
        Route::get('/banks', [BankController::class, 'index'])->name('banks.index');
        Route::get('/banks/{bank}', [BankController::class, 'show'])->name('banks.show');
        Route::get('/banks/{bank}/balance', [BankController::class, 'balance'])->name('banks.balance');
    });
    Route::middleware('permission:banks.manage')->group(function (): void {
        Route::get('/banks/create', [BankController::class, 'create'])->name('banks.create');
        Route::post('/banks', [BankController::class, 'store'])->name('banks.store');
        Route::get('/banks/{bank}/edit', [BankController::class, 'edit'])->name('banks.edit');
        Route::put('/banks/{bank}', [BankController::class, 'update'])->name('banks.update');
    });

    Route::middleware('permission:general-information.view')->group(function (): void {
        Route::get('/general-information', [GeneralInformationController::class, 'index'])->name('general-information.index');
        Route::get('/general-information/{generalInformation}', [GeneralInformationController::class, 'show'])->name('general-information.show');
        Route::get('/general-information/{generalInformation}/balance', [GeneralInformationController::class, 'balance'])->name('general-information.balance');
    });
    Route::middleware('permission:general-information.manage')->group(function (): void {
        Route::get('/general-information/create', [GeneralInformationController::class, 'create'])->name('general-information.create');
        Route::post('/general-information', [GeneralInformationController::class, 'store'])->name('general-information.store');
        Route::get('/general-information/{generalInformation}/edit', [GeneralInformationController::class, 'edit'])->name('general-information.edit');
        Route::put('/general-information/{generalInformation}', [GeneralInformationController::class, 'update'])->name('general-information.update');
        Route::delete('/general-information/{generalInformation}', [GeneralInformationController::class, 'destroy'])->name('general-information.destroy');
    });

    Route::middleware('permission:employees.view')->group(function (): void {
        Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::get('/employees/{employee}/balance', [EmployeeController::class, 'balance'])->name('employees.balance');
    });
    Route::middleware('permission:employees.manage')->group(function (): void {
        Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
        Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
    });
    Route::middleware('permission:employee-departments.view')->group(function (): void {
        Route::get('/employee-departments', [EmployeeDepartmentController::class, 'index'])->name('employee-departments.index');
    });

    Route::middleware('permission:drivers.view')->group(function (): void {
        Route::get('/drivers', [DriverController::class, 'index'])->name('drivers.index');
        Route::get('/drivers/{driver}', [DriverController::class, 'show'])->name('drivers.show');
        Route::get('/drivers/{driver}/balance', [DriverController::class, 'balance'])->name('drivers.balance');
    });
    Route::middleware('permission:drivers.manage')->group(function (): void {
        Route::get('/drivers/create', [DriverController::class, 'create'])->name('drivers.create');
        Route::post('/drivers', [DriverController::class, 'store'])->name('drivers.store');
        Route::get('/drivers/{driver}/edit', [DriverController::class, 'edit'])->name('drivers.edit');
        Route::put('/drivers/{driver}', [DriverController::class, 'update'])->name('drivers.update');
    });

    Route::middleware('permission:users.view')->group(function (): void {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
    });
    Route::middleware('permission:users.manage')->group(function (): void {
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    });

    Route::middleware('permission:roles.view')->group(function (): void {
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    });
    Route::middleware('permission:roles.manage')->group(function (): void {
        Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
    });

    Route::middleware('permission:permissions.view')->group(function (): void {
        Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    });
    Route::middleware('permission:permissions.manage')->group(function (): void {
        Route::get('/permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
        Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
        Route::get('/permissions/{permission}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
        Route::put('/permissions/{permission}', [PermissionController::class, 'update'])->name('permissions.update');
        Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');
    });
});
