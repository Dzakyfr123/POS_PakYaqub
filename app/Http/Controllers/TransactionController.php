<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('items')->latest()->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('items.product');
        return view('transactions.show', compact('transaction'));
    }

    public function store(Request $request)
    {
        // Decode JSON string to array before validation
        if (is_string($request->cart)) {
            $request->merge(['cart' => json_decode($request->cart, true)]);
        }

        $request->validate([
            'cart'        => 'required|array|min:1',
            'paid_amount' => 'required|numeric|min:0',
        ]);

        $cart  = $request->cart;
        $total = 0;

        // Hitung total dan validasi stok
        foreach ($cart as $item) {
            $product = Product::findOrFail($item['product_id']);
            if ($product->stock < $item['quantity']) {
                return back()->withErrors(['stock' => "Stok {$product->name} tidak cukup!"]);
            }
            $total += $item['price'] * $item['quantity'];
        }

        if ($request->paid_amount < $total) {
            return back()->withErrors(['paid' => 'Uang bayar kurang!']);
        }

        DB::transaction(function () use ($cart, $total, $request) {
            $transaction = Transaction::create([
                'total_amount'  => $total,
                'paid_amount'   => $request->paid_amount,
                'change_amount' => $request->paid_amount - $total,
            ]);

            foreach ($cart as $item) {
                $product = Product::find($item['product_id']);
                $transaction->items()->create([
                    'product_id'   => $item['product_id'],
                    'product_name' => $product->name,
                    'price'        => $item['price'],
                    'quantity'     => $item['quantity'],
                    'subtotal'     => $item['price'] * $item['quantity'],
                ]);
                $product->decrement('stock', $item['quantity']);
            }
        });

        return redirect()->route('transactions.index')
                         ->with('success', 'Transaksi berhasil diproses!');
    }
}