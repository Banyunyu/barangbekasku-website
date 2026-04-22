<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Auth::user()->cart;
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        // Cek apakah produk milik sendiri
        if ($product->user_id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak bisa membeli produk sendiri!');
        }

        // Cek stok
        if ($product->stock < 1) {
            return redirect()->back()->with('error', 'Stok produk habis!');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->stock
        ]);

        $cart = Auth::user()->cart;
        
        // Cek apakah produk sudah ada di cart
        $cartItem = $cart->items()->where('product_id', $product->id)->first();
        
        if ($cartItem) {
            // Update quantity
            $newQuantity = $cartItem->quantity + $request->quantity;
            if ($newQuantity > $product->stock) {
                return redirect()->back()->with('error', 'Total melebihi stok yang tersedia!');
            }
            $cartItem->update([
                'quantity' => $newQuantity,
                'price' => $product->price
            ]);
        } else {
            // Tambah item baru
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Barang berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, $itemId)
    {
        $cart = Auth::user()->cart;
        $cartItem = $cart->items()->findOrFail($itemId);
        
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cartItem->product->stock
        ]);
        
        $cartItem->update(['quantity' => $request->quantity]);
        
        return redirect()->route('cart.index')
            ->with('success', 'Jumlah barang berhasil diupdate!');
    }

    public function remove($itemId)
    {
        $cart = Auth::user()->cart;
        $cartItem = $cart->items()->findOrFail($itemId);
        $cartItem->delete();
        
        return redirect()->route('cart.index')
            ->with('success', 'Barang berhasil dihapus dari keranjang!');
    }

    public function clear()
    {
        $cart = Auth::user()->cart;
        $cart->items()->delete();
        
        return redirect()->route('cart.index')
            ->with('success', 'Keranjang berhasil dikosongkan!');
    }
}