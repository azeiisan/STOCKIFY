<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('user')->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::all();
        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'transaction_code' => 'TRX-' . time(),
            'date' => now(),
            'total' => 0,
        ]);

        $total = 0;

        foreach ($request->products as $product_id => $qty) {

            if ($qty <= 0) continue;

            $product = Product::find($product_id);

            $subtotal = $product->price * $qty;
            $total += $subtotal;

            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product_id,
                'qty' => $qty,
                'price' => $product->price,
                'subtotal' => $subtotal,
            ]);
        }

        $transaction->update([
            'total' => $total
        ]);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dibuat');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('details.product');
        return view('transactions.show', compact('transaction'));
    }
}