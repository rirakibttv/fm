<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $showAll = $request->boolean('show_all');

        $products = Product::query()
            ->when(! $showAll, fn ($query) => $query->where('is_active', true))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('product_code', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('brand_info', 'like', "%{$search}%")
                        ->orWhere('unit', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('products.index', compact('products', 'search', 'showAll'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('products.form', ['product' => new Product]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $product = Product::create($this->validatedData($request));
        $product->product_code = 'Pr'.$product->id.'-1';
        $product->save();

        return redirect()->route('products.index')->with('success', 'Product added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): View
    {
        $stockQuantity = DB::table('transaction_items')
            ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->where('transaction_items.product_id', $product->id)
            ->selectRaw("COALESCE(SUM(CASE WHEN transactions.type IN ('purchase', 'sale_return') THEN transaction_items.quantity WHEN transactions.type IN ('sale', 'purchase_return') THEN -transaction_items.quantity ELSE 0 END), 0) as stock_quantity")
            ->value('stock_quantity');

        return view('products.show', ['product' => $product, 'stockQuantity' => (float) $stockQuantity]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        return view('products.form', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validatedData($request));

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    public function barcode(Product $product): View
    {
        return view('products.barcode', compact('product'));
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'barcode' => ['nullable', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:120'],
            'brand_info' => ['required', 'string', 'max:2000'],
            'product_class' => ['nullable', 'string', 'max:80'],
            'sell_rate' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'p_case' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'unit' => ['required', 'string', 'max:60'],
            'sd_rate' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'in_val' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'vat' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'legacy_snid' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        return $data;
    }
}
