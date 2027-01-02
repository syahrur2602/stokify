<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny', Product::class);

        $products = Product::with('category')->paginate(10);

        return view('product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Product::class);

        $categories = Category::all();

        return view('product.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Product::class);

        $validate = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:50|unique:products,sku',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:255',
            'stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'purchase_price' => 'required|numeric|min:0|max:9999999999.99',
            'selling_price' => 'required|numeric|min:0|max:9999999999.99',
            'image' => 'nullable|string|max:255'
        ]);

        DB::transaction(function() use($validate) {
            $product = Product::create($validate);

            if($validate['stock'] > 0) {
                $product->stockTransactions()->create([
                    'user_id' => auth()->id(),
                    'type' => 'in',
                    'reason' => 'initial',
                    'quantity' => $validate['stock'],
                    'transaction_date' => now()
                ]);

                $product->increment('stock', $validate['stock']);
            }
        });

        return redirect()->route('product.index')->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);

        Gate::authorize('view', $product);

        return view('product.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        
        Gate::authorize('update', $product);

        $categories = Category::all();

        return view('product.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        Gate::authorize('update', $product);

        $validate = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:50|unique:products,sku,'. $product->id,
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:255',
            'purchase_price' => 'required|numeric|min:0|max:9999999999.99',
            'selling_price' => 'required|numeric|min:0|max:9999999999.99',
            'minimum_stock' => 'required|integer|min:0',
            'image' => 'nullable|string|max:255'
        ]);

        $product->update($validate);

        return redirect()->route('product.index')->with('success', 'Produk berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        Gate::authorize('delete', $product);

        if($product->stockTransactions()->exists()) {
            return back()->with('error', 'Produk tidak bisa dihapus karena masih punya transaksi');
        }

        $product->delete();

        return redirect()->route('product.index')->with('success', 'Produk berhasil dihapus');
    }
}
