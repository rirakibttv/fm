<?php

namespace App\Http\Controllers;

use App\Models\GeneralInformation;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GeneralInformationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $entries = GeneralInformation::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('main_expense', 'like', "%{$search}%")
                        ->orWhere('sub_expense', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('account_name', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%")
                        ->orWhere('type', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(50)
            ->withQueryString();

        return view('general-information.index', compact('entries', 'search'));
    }

    public function create(): View
    {
        return view('general-information.form', ['entry' => new GeneralInformation]);
    }

    public function store(Request $request): RedirectResponse
    {
        GeneralInformation::create($this->validatedData($request));

        return redirect()->route('general-information.index')->with('success', 'General information added successfully.');
    }

    public function show(GeneralInformation $generalInformation): View
    {
        return view('general-information.show', ['entry' => $generalInformation]);
    }

    public function edit(GeneralInformation $generalInformation): View
    {
        return view('general-information.form', ['entry' => $generalInformation]);
    }

    public function update(Request $request, GeneralInformation $generalInformation): RedirectResponse
    {
        $generalInformation->update($this->validatedData($request));

        return redirect()->route('general-information.index')->with('success', 'General information updated successfully.');
    }

    public function destroy(GeneralInformation $generalInformation): RedirectResponse
    {
        $generalInformation->delete();

        return redirect()->route('general-information.index')->with('success', 'General information deleted successfully.');
    }

    public function balance(GeneralInformation $generalInformation): View
    {
        $transactions = Transaction::query()
            ->where('general_information_id', $generalInformation->id)
            ->whereIn('type', ['general_income', 'general_expense'])
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();
        $balance = 0.0;
        $statement = $transactions->map(function (Transaction $transaction) use (&$balance): array {
            $delta = $transaction->type === 'general_income'
                ? (float) $transaction->total_amount
                : -1 * (float) $transaction->total_amount;
            $balance += $delta;

            return ['transaction' => $transaction, 'delta' => $delta, 'balance' => $balance];
        });

        return view('general-information.balance', ['entry' => $generalInformation, 'statement' => $statement, 'balance' => $balance]);
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'legacy_orid' => ['nullable', 'integer', 'min:0'],
            'code' => ['required', 'string', 'max:40', Rule::unique('general_information', 'code')->ignore($request->route('generalInformation'))],
            'main_expense' => ['nullable', 'string', 'max:4000'],
            'sub_expense' => ['required', 'string', 'max:4000'],
            'address' => ['nullable', 'string', 'max:4000'],
            'account_name' => ['nullable', 'string', 'max:4000'],
            'source_created_at' => ['nullable', 'date'],
            'bind_product' => ['nullable', 'string', 'max:4000'],
            'mobile' => ['nullable', 'string', 'max:40'],
            'type' => ['required', 'string', 'max:40'],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}
