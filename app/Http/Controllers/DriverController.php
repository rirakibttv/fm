<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $drivers = Driver::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('vehicle_number', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('mobile_number', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('drivers.index', compact('drivers', 'search'));
    }

    public function create(): View
    {
        return view('drivers.form', ['driver' => new Driver()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $driver = Driver::create($this->validatedData($request));
        $driver->code = 'Dr'.$driver->id.'-1';
        $driver->save();

        return redirect()->route('drivers.index')->with('success', 'Driver added successfully.');
    }

    public function edit(Driver $driver): View
    {
        return view('drivers.form', compact('driver'));
    }

    public function show(Driver $driver): View
    {
        return view('drivers.show', compact('driver'));
    }

    public function update(Request $request, Driver $driver): RedirectResponse
    {
        $driver->update($this->validatedData($request));

        return redirect()->route('drivers.index')->with('success', 'Driver updated successfully.');
    }

    public function balance(Driver $driver): View
    {
        return view('drivers.balance', compact('driver'));
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'vehicle_number' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:2000'],
            'joined_at' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'mobile_number' => ['nullable', 'string', 'max:30'],
            'alternate_mobile' => ['nullable', 'string', 'max:30'],
            'opening_balance' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'is_active' => ['required', 'boolean'],
        ]);

        $data['salary'] = $data['salary'] ?? 0;
        $data['opening_balance'] = $data['opening_balance'] ?? 0;

        return $data;
    }
}
