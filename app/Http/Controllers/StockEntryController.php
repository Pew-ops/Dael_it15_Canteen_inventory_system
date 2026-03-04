<?php
namespace App\Http\Controllers;

use App\Models\StockEntry;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class StockEntryController extends Controller
{
    public function index()
    {
        $stockEntries = StockEntry::with(['product', 'supplier'])->get();
        return view('stock_entries.index', compact('stockEntries'));
    }

    public function create()
    {
        $products = Product::all();
        $suppliers = Supplier::all();
        return view('stock_entries.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
            'delivery_reference' => 'required|unique:stock_entries',
        ]);
        StockEntry::create($validated);
        // Update product stock
        $product = Product::find($validated['product_id']);
        $product->increment('current_stock', $validated['quantity']);
        return redirect()->route('stock_entries.index')->with('success', 'Stock entry created successfully.');
    }

    public function show(StockEntry $stockEntry)
    {
        $stockEntry->load(['product', 'supplier']);
        return view('stock_entries.show', compact('stockEntry'));
    }

    public function edit(StockEntry $stockEntry)
    {
        $products = Product::all();
        $suppliers = Supplier::all();
        return view('stock_entries.edit', compact('stockEntry', 'products', 'suppliers'));
    }

    public function update(Request $request, StockEntry $stockEntry)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
            'delivery_reference' => 'required|unique:stock_entries,delivery_reference,' . $stockEntry->id,
        ]);
        // Adjust product stock
        $product = Product::find($stockEntry->product_id);
        $product->decrement('current_stock', $stockEntry->quantity);
        $newProduct = Product::find($validated['product_id']);
        $newProduct->increment('current_stock', $validated['quantity']);
        $stockEntry->update($validated);
        return redirect()->route('stock_entries.index')->with('success', 'Stock entry updated successfully.');
    }

    public function destroy(StockEntry $stockEntry)
    {
        $product = Product::find($stockEntry->product_id);
        $product->decrement('current_stock', $stockEntry->quantity);
        $stockEntry->delete();
        return redirect()->route('stock_entries.index')->with('success', 'Stock entry deleted successfully.');
    }
}
