<?php

use App\Http\Controllers\BankController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDepartmentController;
use App\Http\Controllers\GeneralInformationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
Route::get('/sales/create', [TransactionController::class, 'create'])->defaults('type', 'sale')->name('sales.create');
Route::get('/transactions/{type}/create', [TransactionController::class, 'create'])->name('transactions.create');
Route::post('/transactions/{type}', [TransactionController::class, 'store'])->name('transactions.store');
Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

Route::get('/general-information', [GeneralInformationController::class, 'index'])->name('general-information.index');
Route::get('/general-information/create', [GeneralInformationController::class, 'create'])->name('general-information.create');
Route::post('/general-information', [GeneralInformationController::class, 'store'])->name('general-information.store');
Route::get('/general-information/{generalInformation}/balance', [GeneralInformationController::class, 'balance'])->name('general-information.balance');
Route::get('/general-information/{generalInformation}/edit', [GeneralInformationController::class, 'edit'])->name('general-information.edit');
Route::put('/general-information/{generalInformation}', [GeneralInformationController::class, 'update'])->name('general-information.update');
Route::delete('/general-information/{generalInformation}', [GeneralInformationController::class, 'destroy'])->name('general-information.destroy');
Route::get('/general-information/{generalInformation}', [GeneralInformationController::class, 'show'])->name('general-information.show');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{product}/barcode', [ProductController::class, 'barcode'])->name('products.barcode');
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
Route::get('/customers/{customer}/balance', [CustomerController::class, 'balance'])->name('customers.balance');

Route::get('/banks', [BankController::class, 'index'])->name('banks.index');
Route::get('/banks/create', [BankController::class, 'create'])->name('banks.create');
Route::post('/banks', [BankController::class, 'store'])->name('banks.store');
Route::get('/banks/{bank}', [BankController::class, 'show'])->name('banks.show');
Route::get('/banks/{bank}/edit', [BankController::class, 'edit'])->name('banks.edit');
Route::put('/banks/{bank}', [BankController::class, 'update'])->name('banks.update');
Route::get('/banks/{bank}/balance', [BankController::class, 'balance'])->name('banks.balance');

Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employee-departments', [EmployeeDepartmentController::class, 'index'])->name('employee-departments.index');
Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
Route::get('/employees/{employee}/balance', [EmployeeController::class, 'balance'])->name('employees.balance');

Route::get('/drivers', [DriverController::class, 'index'])->name('drivers.index');
Route::get('/drivers/create', [DriverController::class, 'create'])->name('drivers.create');
Route::post('/drivers', [DriverController::class, 'store'])->name('drivers.store');
Route::get('/drivers/{driver}', [DriverController::class, 'show'])->name('drivers.show');
Route::get('/drivers/{driver}/edit', [DriverController::class, 'edit'])->name('drivers.edit');
Route::put('/drivers/{driver}', [DriverController::class, 'update'])->name('drivers.update');
Route::get('/drivers/{driver}/balance', [DriverController::class, 'balance'])->name('drivers.balance');
