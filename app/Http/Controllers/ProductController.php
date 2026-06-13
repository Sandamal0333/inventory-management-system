<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $outOfStockCount = Product::where('quantity', 0)->count();
        $lowStockCount = Product::where('quantity', '<', 5)->count();

        $query = Product::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->orderBy('id', 'desc')->paginate(5);

        return view('products.index', compact('products', 'lowStockCount', 'outOfStockCount'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'description' => 'nullable'
        ]);

        Product::create($request->all());

        return redirect('/products')->with('success', 'Product added successfully');
    }

    public function edit($id)
    {
        $product = Product::find($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'description' => 'nullable'
        ]);

        $product = Product::find($id);
        $product->update($request->all());

        return redirect('/products')->with('success', 'Product updated successfully');
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        $product->delete();

        return redirect('/products')->with('success', 'Product deleted successfully');
    }

    public function stockInForm($id)
    {
        $product = Product::find($id);
        return view('products.stock-in', compact('product'));
    }

    public function stockIn(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::find($id);

        // Increase stock
        $product->quantity += $request->quantity;
        $product->save();

        // ✅ Save log
        StockLog::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'quantity' => $request->quantity,
            'type' => 'IN'
        ]);

        return redirect('/products')->with('success', 'Stock added successfully');
    }

    public function stockOutForm($id)
    {
        $product = Product::find($id);
        return view('products.stock-out', compact('product'));
    }

    public function stockOut(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::find($id);

        if ($product->quantity < $request->quantity) {
            return back()->withErrors(['quantity' => 'Not enough stock']);
        }

        // Decrease stock
        $product->quantity -= $request->quantity;
        $product->save();

        // ✅ Save log
        StockLog::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'quantity' => $request->quantity,
            'type' => 'OUT'
        ]);

        return redirect('/products')->with('success', 'Stock removed successfully');
    }
}
