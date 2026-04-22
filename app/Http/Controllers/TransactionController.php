<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    /**
     * Menampilkan halaman checkout
     */
    public function checkout()
    {
        $cart = Auth::user()->cart;
        
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja kosong!');
        }
        
        return view('transactions.checkout', compact('cart'));
    }

    /**
     * Memproses checkout dan membuat transaksi
     */
    public function process(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|min:10'
        ]);
        
        $cart = Auth::user()->cart;
        
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja kosong!');
        }
        
        DB::beginTransaction();
        
        try {
            // Group items by seller
            $itemsBySeller = $cart->items->groupBy('product.user_id');
            
            foreach ($itemsBySeller as $sellerId => $items) {
                $totalAmount = $items->sum(function ($item) {
                    return $item->price * $item->quantity;
                });
                
                // Generate invoice number
                $invoiceNumber = 'INV/' . date('Ymd') . '/' . strtoupper(uniqid());
                
                // Create transaction
                $transaction = Transaction::create([
                    'invoice_number' => $invoiceNumber,
                    'buyer_id' => Auth::id(),
                    'seller_id' => $sellerId,
                    'total_amount' => $totalAmount,
                    'shipping_address' => $request->shipping_address,
                    'status' => 'pending'
                ]);
                
                // Create transaction items
                foreach ($items as $item) {
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->price
                    ]);
                    
                    // Update product stock
                    $product = $item->product;
                    $product->decrement('stock', $item->quantity);
                    
                    // If stock becomes 0, mark as sold
                    if ($product->stock == 0) {
                        $product->update(['status' => 'sold']);
                    }
                }
            }
            
            // Clear cart
            $cart->items()->delete();
            $cart->update(['status' => 'checked_out']);
            
            DB::commit();
            
            return redirect()->route('transactions.index')
                ->with('success', 'Checkout berhasil! Silakan lakukan pembayaran.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan daftar transaksi (sebagai pembeli dan penjual)
     */
    public function index()
    {
        $user = Auth::user();
        
        $transactionsAsBuyer = Transaction::with(['items.product', 'seller'])
            ->where('buyer_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
            
        $transactionsAsSeller = Transaction::with(['items.product', 'buyer'])
            ->where('seller_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('transactions.index', compact('transactionsAsBuyer', 'transactionsAsSeller'));
    }

    /**
     * Update status transaksi (selesai / completed / dibatalkan)
     */
    public function updateStatus(Request $request, Transaction $transaction)
    {
        // Hanya seller yang bisa mengupdate status transaksinya
        if ($transaction->seller_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke transaksi ini!');
        }

        try {
            $request->validate([
                'status' => 'required|in:pending,completed,cancelled'
            ]);

            $oldStatus = $transaction->status;
            $newStatus = $request->status;

            // Update status
            $transaction->update(['status' => $newStatus]);

            $statusMessages = [
                'pending' => 'Pending',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan'
            ];

            $message = 'Status transaksi berhasil diupdate dari ' . $statusMessages[$oldStatus] . ' menjadi ' . $statusMessages[$newStatus];

            return redirect()->route('transactions.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Error updating transaction status: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal mengupdate status: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan detail transaksi
     */
    public function show(Transaction $transaction)
    {
        // Cek apakah user terkait dengan transaksi ini (pembeli atau penjual)
        if ($transaction->buyer_id !== Auth::id() && $transaction->seller_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke transaksi ini!');
        }

        $transaction->load(['items.product', 'buyer', 'seller']);
        
        return view('transactions.show', compact('transaction'));
    }
}