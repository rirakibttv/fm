<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $banks = Bank::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('bank_name', 'like', "%{$search}%")
                        ->orWhere('account_number', 'like', "%{$search}%")
                        ->orWhere('routing_number', 'like', "%{$search}%")
                        ->orWhere('account_name', 'like', "%{$search}%")
                        ->orWhere('mobile_number', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('type', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('banks.index', compact('banks', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('banks.form', ['bank' => new Bank]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        Bank::create($this->validatedData($request));

        return redirect()->route('banks.index')->with('success', 'Bank account added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bank $bank): View
    {
        return view('banks.show', compact('bank'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bank $bank): View
    {
        return view('banks.form', compact('bank'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bank $bank): RedirectResponse
    {
        $bank->update($this->validatedData($request));

        return redirect()->route('banks.index')->with('success', 'Bank account updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function balance(Bank $bank): View
    {
        $movements = Transaction::query()
            ->where('bank_id', $bank->id)
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();
        $inflowTypes = ['sale', 'collection', 'general_income', 'purchase_return', 'bank_deposit'];
        $outflowTypes = ['purchase', 'sale_return', 'general_expense', 'payment', 'bank_withdrawal'];
        $inflow = $movements->whereIn('type', $inflowTypes)->sum('paid_amount');
        $outflow = $movements->whereIn('type', $outflowTypes)->sum('paid_amount');
        $currentBalance = (float) $bank->opening_balance + $inflow - $outflow;

        return view('banks.balance', compact('bank', 'movements', 'inflow', 'outflow', 'currentBalance', 'inflowTypes'));
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'bank_name' => ['required', 'string', 'max:255'],
            'account_number' => ['nullable', 'string', 'max:100'],
            'routing_number' => ['nullable', 'string', 'max:100'],
            'account_name' => ['nullable', 'string', 'max:255'],
            'mobile_number' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:2000'],
            'legacy_orid' => ['nullable', 'integer', 'min:0'],
            'type' => ['nullable', 'string', 'max:80'],
            'opening_balance' => ['nullable', 'numeric', 'min:-999999999999.99', 'max:999999999999.99'],
            'is_active' => ['required', 'boolean'],
        ]);

        $data['opening_balance'] = $data['opening_balance'] ?? 0;

        return $data;
    }
}
