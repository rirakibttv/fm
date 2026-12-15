<?php

namespace App\Http\Controllers;

use App\Models\EmployeeDepartment;
use Illuminate\View\View;

class EmployeeDepartmentController extends Controller
{
    public function index(): View
    {
        $departments = EmployeeDepartment::query()
            ->withCount('employees')
            ->orderBy('id')
            ->get();

        return view('employees.departments', compact('departments'));
    }
}
