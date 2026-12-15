<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Customer;
use App\Models\GeneralInformation;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /** @var array<string, array{title: string, short: string, items: bool, amount_label: string}> */
    private const TYPES = [
        'sale' => ['title' => 'Sell', 'short' => 'Sale', 'items' => true, 'amount_label' => 'Now pay'],
        'sale_return' => ['title' => 'Sale Return', 'short' => 'Sale return', 'items' => true, 'amount_label' => 'Refund now'],
        'purchase' => ['title' => 'Purchase', 'short' => 'Purchase', 'items' => true, 'amount_label' => 'Now pay'],
        'purchase_return' => ['title' => 'Purchase Return', 'short' => 'Purchase return', 'items' => true, 'amount_label' => 'Refund now'],
        'general_income' => ['title' => 'General Income', 'short' => 'Income', 'items' => false, 'amount_label' => 'Amount'],
        'general_expense' => ['title' => 'General Expenses', 'short' => 'Expense', 'items' => false, 'amount_label' => 'Amount'],
        'collection' => ['title' => 'Collection', 'short' => 'Collection', 'items' => false, 'amount_label' => 'Amount received'],
        'payment' => ['title' => 'Payment', 'short' => 'Payment', 'items' => false, 'amount_label' => 'Amount paid'],
        'bank_withdrawal' => ['title' => 'Bank Withdrawal', 'short' => 'Withdrawal', 'items' => false, 'amount_label' => 'Amount withdrawn'],
        'bank_deposit' => ['title' => 'Bank Deposit', 'short' => 'Deposit', 'items' => false, 'amount_label' => 'Amount deposited'],
    ];

    public function index(Request $request): View
    {
        $type = $request->string('type')->toString();
        $transactions = Transaction::query()
            ->with(['customer', 'bank', 'generalInformation'])
            ->when(isset(self::TYPES[$type]), fn (Builder $query) => $query->where('type', $type))
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(30)
            ->withQueryString();

        return view('transactions.index', [
            'transactions' => $transactions,
            'type' => isset(self::TYPES[$type]) ? $type : '',
            'typeOptions' => self::TYPES,
        ]);
    }

    public function create(string $type): View
    {
        $definition = $this->definition($type);
        $isItems = $definition['items'];
        $isAccountEntry = in_array($type, ['general_income', 'general_expense'], true);
        $needsCustomer = in_array($type, ['sale', 'sale_return', 'collection'], true);
        $customerOptions = $needsCustomer
            ? Customer::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'code', 'name', 'organization', 'address', 'mobile_number', 'alternate_mobile'])
                ->map(fn (Customer $customer): array => [
                    'id' => $customer->id,
                    'label' => $customer->organization ?: ($customer->name ?: 'Cu'.$customer->id),
                    'details' => implode(' · ', array_filter([
                        $customer->name !== $customer->organization ? $customer->name : null,
                        $customer->address,
                        $customer->code ?: 'Cu'.$customer->id,
                        $customer->mobile_number,
                    ])),
                    'search' => Str::lower(implode(' ', array_filter([
                        $customer->code,
                        $customer->name,
                        $customer->organization,
                        $customer->address,
                        $customer->mobile_number,
                        $customer->alternate_mobile,
                    ]))),
                ])
                ->values()
            : collect();
        $productOptions = $isItems
            ? Product::where('is_active', true)
                ->orderBy('brand_info')
                ->get(['id', 'product_code', 'barcode', 'brand', 'brand_info', 'unit', 'sell_rate', 'in_val'])
                ->map(fn (Product $product): array => [
                    'id' => $product->id,
                    'label' => "{$product->product_code} · {$product->brand_info}",
                    'search' => Str::lower(implode(' ', array_filter([
                        $product->product_code,
                        $product->barcode,
                        $product->brand,
                        $product->brand_info,
                    ]))),
                    'unit' => $product->unit,
                    'sell_rate' => $product->sell_rate,
                    'in_val' => $product->in_val,
                ])
                ->values()
            : collect();

        return view('transactions.form', [
            'type' => $type,
            'definition' => $definition,
            'customerOptions' => $customerOptions,
            'productOptions' => $productOptions,
            'banks' => Bank::where('is_active', true)->orderBy('bank_name')->get(),
            'accounts' => $isAccountEntry ? GeneralInformation::where('is_active', true)->orderBy('sub_expense')->get() : collect(),
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $definition = $this->definition($type);
        $isItems = $definition['items'];
        $isAccountEntry = in_array($type, ['general_income', 'general_expense'], true);
        $isBankEntry = in_array($type, ['bank_withdrawal', 'bank_deposit'], true);
        $isCollection = $type === 'collection';
        $isPartyRequired = in_array($type, ['purchase', 'purchase_return', 'payment'], true);

        $rules = [
            'transaction_date' => ['required', 'date'],
            'customer_id' => [$isCollection ? 'required' : 'nullable', 'integer', Rule::exists('customers', 'id')],
            'bank_id' => [$isBankEntry ? 'required' : 'nullable', 'integer', Rule::exists('banks', 'id')],
            'general_information_id' => [$isAccountEntry ? 'required' : 'nullable', 'integer', Rule::exists('general_information', 'id')],
            'party_name' => [$isPartyRequired ? 'required' : 'nullable', 'string', 'max:255'],
            'truck_no' => ['nullable', 'string', 'max:100'],
            'memo_no' => ['nullable', 'string', 'max:100'],
            'order_no' => ['nullable', 'string', 'max:100'],
            'do_no' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:4000'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['required', Rule::in($isBankEntry ? ['Bank'] : ($type === 'payment' ? ['Cash', 'Bank'] : ['Cash', 'Bank', 'Credit']))],
            'discount' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'other_charges' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'paid_amount' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
        ];

        if ($isItems) {
            $rules['items'] = ['required', 'array', 'min:1'];
            $rules['items.*.product_id'] = ['required', 'integer', Rule::exists('products', 'id')];
            $rules['items.*.quantity'] = ['required', 'numeric', 'gt:0', 'max:999999999.999'];
            $rules['items.*.bags'] = ['nullable', 'numeric', 'min:0', 'max:999999999.999'];
            $rules['items.*.rate'] = ['required', 'numeric', 'min:0', 'max:999999999999.99'];
        } else {
            $rules['amount'] = ['required', 'numeric', 'gt:0', 'max:999999999999.99'];
        }

        $data = $request->validate($rules);
        $items = collect($data['items'] ?? [])->map(function (array $item): array {
            $product = Product::findOrFail($item['product_id']);

            return [
                'product' => $product,
                'quantity' => (float) $item['quantity'],
                'bags' => (float) ($item['bags'] ?? 0),
                'rate' => (float) $item['rate'],
                'line_total' => round((float) $item['quantity'] * (float) $item['rate'], 2),
            ];
        });
        $subtotal = $isItems ? round($items->sum('line_total'), 2) : (float) $data['amount'];
        $discount = $isItems ? (float) ($data['discount'] ?? 0) : 0;
        $otherCharges = $isItems ? (float) ($data['other_charges'] ?? 0) : 0;
        $total = round(max(0, $subtotal - $discount + $otherCharges), 2);
        $paymentMethod = $isBankEntry ? 'Bank' : $data['payment_method'];
        $paid = $isItems
            ? (float) ($data['paid_amount'] ?? ($paymentMethod === 'Credit' ? 0 : $total))
            : $total;

        if ($paymentMethod === 'Bank' && ! $isBankEntry && empty($data['bank_id'])) {
            return back()->withInput()->withErrors(['bank_id' => 'Select the bank account used for this transaction.']);
        }

        if ($paid > $total && ! $isItems) {
            return back()->withInput()->withErrors(['paid_amount' => 'Paid amount cannot exceed the transaction total.']);
        }

        $transaction = DB::transaction(function () use ($data, $items, $type, $subtotal, $discount, $otherCharges, $total, $paid, $paymentMethod): Transaction {
            $transaction = Transaction::create([
                'transaction_no' => 'TMP-'.Str::uuid(),
                'type' => $type,
                'transaction_date' => $data['transaction_date'],
                'customer_id' => $data['customer_id'] ?? null,
                'bank_id' => $data['bank_id'] ?? null,
                'general_information_id' => $data['general_information_id'] ?? null,
                'party_name' => $data['party_name'] ?? null,
                'truck_no' => $data['truck_no'] ?? null,
                'memo_no' => $data['memo_no'] ?? null,
                'order_no' => $data['order_no'] ?? null,
                'do_no' => $data['do_no'] ?? null,
                'description' => $data['description'] ?? null,
                'payment_method' => $paymentMethod,
                'reference_number' => $data['reference_number'] ?? null,
                'discount' => $discount,
                'other_charges' => $otherCharges,
                'subtotal' => $subtotal,
                'total_amount' => $total,
                'paid_amount' => $paid,
                'balance_amount' => round($total - $paid, 2),
            ]);
            $transaction->transaction_no = 'BIN-'.now()->format('Ymd').'-'.str_pad((string) $transaction->id, 7, '0', STR_PAD_LEFT);
            $transaction->save();

            foreach ($items as $item) {
                $transaction->items()->create([
                    'product_id' => $item['product']->id,
                    'product_label' => $item['product']->brand_info,
                    'unit' => $item['product']->unit,
                    'quantity' => $item['quantity'],
                    'bags' => $item['bags'],
                    'rate' => $item['rate'],
                    'line_total' => $item['line_total'],
                ]);
            }

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction)->with('success', $definition['short'].' saved successfully.');
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['items', 'customer', 'bank', 'generalInformation']);

        return view('transactions.show', [
            'transaction' => $transaction,
            'definition' => $this->definition($transaction->type),
        ]);
    }

    /** @return array{title: string, short: string, items: bool, amount_label: string} */
    private function definition(string $type): array
    {
        abort_unless(isset(self::TYPES[$type]), 404);

        return self::TYPES[$type];
    }
}
