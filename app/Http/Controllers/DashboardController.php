<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Statistik untuk seller (produk yang dijual user)
        $myProducts = Product::where('user_id', $user->id)->count();
        $myActiveProducts = Product::where('user_id', $user->id)->where('status', 'active')->count();
        
        // Hitung total penjualan (transaksi yang sudah completed sebagai penjual)
        $mySoldProducts = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->count();
        
        // Hitung total pendapatan dari transaksi yang sudah completed
        $myEarnings = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->sum('total_amount');
        
        // Statistik untuk buyer
        $cart = $user->cart;
        $cartItems = $cart ? $cart->items()->count() : 0;
        $myPurchases = Transaction::where('buyer_id', $user->id)
            ->where('status', 'completed')
            ->count();
        
        // Produk terbaru untuk marketplace (tampilkan 6 produk terbaru dari penjual lain)
        $recentProducts = Product::where('status', 'active')
            ->where('stock', '>', 0)
            ->where('user_id', '!=', $user->id)
            ->with('seller')
            ->latest()
            ->take(6)
            ->get();
        
        return view('dashboard', compact(
            'myProducts', 
            'myActiveProducts', 
            'mySoldProducts', 
            'myEarnings',
            'cartItems', 
            'myPurchases', 
            'recentProducts'
        ));
    }
}