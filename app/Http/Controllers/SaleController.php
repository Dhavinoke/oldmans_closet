<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    /**
     * Display a listing of sales.
     */
    public function index()
    {
        $sales = Sale::with('product')->latest('sold_at')->paginate(20);
        return view('sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new sale.
     */
    public function create()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('sales.create', compact('products'));
    }

    /**
     * Store a newly created sale in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'sale_price' => 'required|integer|min:0',
            'quantity' => 'required|integer|min:1',
            'buyer_name' => 'nullable|string|max:255',
            'buyer_whatsapp' => 'nullable|string|max:50',
            'sold_at' => 'required|date',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Check if enough stock
        if ($product->stock < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Not enough stock available.'])->withInput();
        }

        // Add sold_by (admin name)
        if (Auth::guard('admin')->check()) {
            $validated['sold_by'] = Auth::guard('admin')->user()->name;
        }

        // Create sale
        Sale::create($validated);

        // Decrease product stock
        $product->decrement('stock', $validated['quantity']);

        return redirect()->route('sales.index')
            ->with('success', 'Sale recorded successfully.');
    }

    /**
     * Display the specified sale.
     */
    public function show(Sale $sale)
    {
        $sale->load('product');
        return view('sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified sale.
     */
    public function edit(Sale $sale)
    {
        $products = Product::all();
        return view('sales.edit', compact('sale', 'products'));
    }

    /**
     * Update the specified sale in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'sale_price' => 'required|integer|min:0',
            'quantity' => 'required|integer|min:1',
            'buyer_name' => 'nullable|string|max:255',
            'buyer_whatsapp' => 'nullable|string|max:50',
            'sold_at' => 'required|date',
        ]);

        // Calculate stock difference
        $oldQuantity = $sale->quantity;
        $newQuantity = $validated['quantity'];
        $quantityDiff = $newQuantity - $oldQuantity;

        $product = Product::findOrFail($validated['product_id']);

        // If changing product or increasing quantity, check stock
        if ($sale->product_id != $validated['product_id'] || $quantityDiff > 0) {
            if ($product->stock < $quantityDiff) {
                return back()->withErrors(['quantity' => 'Not enough stock available.'])->withInput();
            }
        }

        // Restore old product stock
        if ($sale->product_id != $validated['product_id']) {
            $oldProduct = Product::findOrFail($sale->product_id);
            $oldProduct->increment('stock', $oldQuantity);
        }

        // Update sale
        $sale->update($validated);

        // Adjust new product stock
        if ($sale->product_id != $validated['product_id']) {
            $product->decrement('stock', $newQuantity);
        } else {
            if ($quantityDiff > 0) {
                $product->decrement('stock', $quantityDiff);
            } else {
                $product->increment('stock', abs($quantityDiff));
            }
        }

        return redirect()->route('sales.index')
            ->with('success', 'Sale updated successfully.');
    }

    /**
     * Remove the specified sale from storage.
     */
    public function destroy(Sale $sale)
    {
        // Restore product stock
        $product = Product::findOrFail($sale->product_id);
        $product->increment('stock', $sale->quantity);

        $sale->delete();

        return redirect()->route('sales.index')
            ->with('success', 'Sale deleted and stock restored.');
    }

    /**
     * Display sales analytics.
     */
    public function analytics(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        
        $sales = Sale::with('product')
            ->whereYear('sold_at', '=', date('Y', strtotime($month)))
            ->whereMonth('sold_at', '=', date('m', strtotime($month)))
            ->get();

        $totalRevenue = $sales->sum(function ($sale) {
            return $sale->sale_price * $sale->quantity;
        });

        $totalSales = $sales->sum('quantity');

        return view('sales.analytics', compact('sales', 'totalRevenue', 'totalSales', 'month'));
    }
}