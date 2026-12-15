<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeDepartment;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $employees = Employee::query()
            ->with('department')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('designation', 'like', "%{$search}%")
                        ->orWhereHas('department', fn ($query) => $query->where('name', 'like', "%{$search}%"))
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('mobile_number', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('employees.index', compact('employees', 'search'));
    }

    public function create(): View
    {
        return view('employees.form', [
            'employee' => new Employee,
            'departments' => EmployeeDepartment::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $employee = Employee::create($this->validatedData($request));
        $employee->code = 'Em'.$employee->id.'-1';
        $employee->save();

        return redirect()->route('employees.index')->with('success', 'Employee added successfully.');
    }

    public function edit(Employee $employee): View
    {
        return view('employees.form', [
            'employee' => $employee,
            'departments' => EmployeeDepartment::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function show(Employee $employee): View
    {
        $employee->load('department');
        $siteSettings = SiteSetting::query()->find(1) ?? new SiteSetting([
            'site_name' => 'F.M Auto Rice Mill',
            'slogan' => 'Three Mango Brand',
            'address' => 'Rajshahi, Bangladesh',
        ]);

        return view('employees.show', compact('employee', 'siteSettings'));
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $employee->update($this->validatedData($request, $employee));

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function balance(Employee $employee): View
    {
        return view('employees.balance', compact('employee'));
    }

    private function validatedData(Request $request, ?Employee $employee = null): array
    {
        $data = $request->validate([
            'department_id' => ['nullable', 'integer', 'exists:employee_departments,id'],
            'name' => ['required', 'string', 'max:255'],
            'designation' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'joined_at' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'mobile_number' => ['nullable', 'string', 'max:30'],
            'alternate_mobile' => ['nullable', 'string', 'max:30'],
            'opening_balance' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'facebook_url' => ['nullable', 'url:http,https', 'max:2048'],
            'whatsapp_url' => ['nullable', 'url:http,https', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ]);

        unset($data['profile_photo']);
        if ($request->hasFile('profile_photo')) {
            if ($employee?->profile_photo_path) {
                Storage::disk('public')->delete($employee->profile_photo_path);
            }

            $data['profile_photo_path'] = $request->file('profile_photo')->store('employee-profiles', 'public');
        }

        $data['salary'] = $data['salary'] ?? 0;
        $data['opening_balance'] = $data['opening_balance'] ?? 0;

        return $data;
    }
}
