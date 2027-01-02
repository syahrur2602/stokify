<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\StockTransaction;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Validation\ValidationException;

class StockTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stockTransactions = StockTransaction::with(['product', 'supplier', 'user'])->latest()->paginate(10);

        return view('stockTransaction.index', compact('stockTransactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        $suppliers = Supplier::all();

        return view('stockTransaction.create', compact('products', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => ['nullable', 'required_if:reason,restock', 'prohibited_unless:reason,restock', 'exists:suppliers,id'],
            'type' => 'required|in:in,out',
            'reason' => 'required|in:restock,sale,correction',
            'quantity' => 'required|integer|min:1',
            'notes' => ['nullable', 'required_if:reason,correction', 'string', 'max:255']
        ], [
            'supplier_id.required_if' => 'Supplier wajib diisi untuk restock.',
            'supplier_id.prohibited_unless' => 'Supplier cuma diisi untuk restock.'
        ]);

        if($validate['type'] === 'in' && $validate['reason'] === 'sale') {
            throw ValidationException::withMessages([
                'type' => 'Tipe transaksi dengan alasan tidak sesuai'
            ]);
        } else if($validate['type'] === 'out' && $validate['reason'] === 'restock') {
            throw ValidationException::withMessages([
                'type' => 'Tipe transaksi dengan alasan tidak sesuai'
            ]);
        }

        DB::transaction(function() use($validate) {
            $product = Product::where('id', $validate['product_id'])->lockForUpdate()->firstOrFail();

            if($validate['type'] === 'out') {
                if($product->stock < $validate['quantity']) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Stok produk tidak mencukupi'
                    ]);
                }

                $product->decrement('stock', $validate['quantity']);
            } else {
                $product->increment('stock', $validate['quantity']);
            }

            StockTransaction::create([
                'product_id' => $product->id,
                'supplier_id' => $validate['supplier_id'] ?? null,
                'user_id' => auth()->id(),
                'type' => $validate['type'],
                'reason' => $validate['reason'],
                'quantity' => $validate['quantity'],
                'notes' => $validate['notes'] ?? null,
                'transaction_date' => now()
            ]);
        });

        return redirect()->route('stockTransaction.index')->with('success', 'Transaksi berhasil ditambahlan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $stockTransaction = StockTransaction::with(['product', 'supplier', 'user'])->findOrFail($id);

        return view('stockTransaction.show', compact('stockTransaction'));
    }

}
