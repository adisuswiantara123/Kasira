<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('user')->latest();
        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->payment_method) {
            $query->where('payment_method', $request->payment_method);
        }
        $transactions = $query->paginate(15);
        return view('transactions.index', compact('transactions'));
    }

    public function pos()
    {
        $products = Product::with('category')->where('stock', '>', 0)->get();
        return view('pos.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'          => 'required|array|min:1',
            'items.*.id'     => 'required|exists:products,id',
            'items.*.qty'    => 'required|integer|min:1',
            'paid_amount'    => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,qris',
        ]);

        DB::beginTransaction();
        try {
            $subtotal = 0;
            $items    = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['id']);
                if ($product->stock < $item['qty']) {
                    return response()->json([
                        'success' => false,
                        'message' => "Stok {$product->name} tidak cukup! Tersisa {$product->stock}.",
                    ], 422);
                }
                $itemSubtotal = $product->price * $item['qty'];
                $subtotal    += $itemSubtotal;
                $items[]      = [
                    'product'    => $product,
                    'qty'        => $item['qty'],
                    'subtotal'   => $itemSubtotal,
                ];
            }

            $tax         = $subtotal * 0.11; // 11% PPN
            $total       = $subtotal + $tax;
            $change      = $request->paid_amount - $total;

            if ($change < 0 && $request->payment_method === 'cash') {
                return response()->json([
                    'success' => false,
                    'message' => 'Uang pembayaran tidak cukup!',
                ], 422);
            }

            $invoice = 'INV-' . date('Ymd') . '-' . str_pad(
                Transaction::whereDate('created_at', today())->count() + 1,
                4, '0', STR_PAD_LEFT
            );

            $transaction = Transaction::create([
                'user_id'        => auth()->id(),
                'invoice_number' => $invoice,
                'subtotal'       => $subtotal,
                'tax'            => $tax,
                'total_amount'   => $total,
                'paid_amount'    => $request->paid_amount,
                'change_amount'  => max(0, $change),
                'payment_method' => $request->payment_method,
                'status'         => 'completed',
                'notes'          => $request->notes,
            ]);

            foreach ($items as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $item['product']->id,
                    'product_name'   => $item['product']->name,
                    'price'          => $item['product']->price,
                    'quantity'       => $item['qty'],
                    'subtotal'       => $item['subtotal'],
                ]);
                // Deduct stock
                $item['product']->decrement('stock', $item['qty']);
            }

            DB::commit();
            return response()->json([
                'success'        => true,
                'transaction_id' => $transaction->id,
                'invoice'        => $invoice,
                'change'         => max(0, $change),
                'message'        => 'Transaksi berhasil!',
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('details', 'user');
        return view('transactions.show', compact('transaction'));
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load('details', 'user');
        $pdf = Pdf::loadView('transactions.receipt', compact('transaction'))
            ->setPaper([0, 0, 226.77, 700], 'portrait');
        return $pdf->stream('receipt-' . $transaction->invoice_number . '.pdf');
    }
}
