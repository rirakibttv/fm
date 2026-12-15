<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $customers = Customer::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('organization', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('marketing_officer', 'like', "%{$search}%")
                        ->orWhere('mobile_number', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    public function create(): View
    {
        return view('customers.form', ['customer' => new Customer]);
    }

    public function store(Request $request): RedirectResponse
    {
        $customer = Customer::create($this->validatedData($request));
        $customer->code = 'Cu'.$customer->id.'-1';
        $customer->save();

        return redirect()->route('customers.index')->with('success', 'Customer added successfully.');
    }

    public function edit(Customer $customer): View
    {
        return view('customers.form', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $customer->update($this->validatedData($request));

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function balance(Customer $customer): View
    {
        $transactions = Transaction::query()
            ->where('customer_id', $customer->id)
            ->whereIn('type', ['sale', 'sale_return', 'collection'])
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();
        $balance = (float) $customer->opening_balance;
        $statement = $transactions->map(function (Transaction $transaction) use (&$balance): array {
            $delta = match ($transaction->type) {
                'sale' => (float) $transaction->balance_amount,
                'sale_return', 'collection' => -1 * (float) $transaction->total_amount,
                default => 0,
            };
            $balance += $delta;

            return ['transaction' => $transaction, 'delta' => $delta, 'balance' => $balance];
        });

        return view('customers.balance', compact('customer', 'statement', 'balance'));
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'marketing_officer' => ['nullable', 'string', 'max:120'],
            'mobile_number' => ['nullable', 'string', 'max:30'],
            'alternate_mobile' => ['nullable', 'string', 'max:30'],
            'type' => ['nullable', 'string', 'max:80'],
            'opening_balance' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'is_active' => ['required', 'boolean'],
        ]);

        $data['opening_balance'] = $data['opening_balance'] ?? 0;

        return $data;
    }
}
