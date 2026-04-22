<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk milik user yang login
     */
    public function index()
    {
        $products = Product::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('products.index', compact('products'));
    }

    /**
     * Menampilkan form untuk menambah produk
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Menyimpan produk baru ke database
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'price' => 'required|numeric|min:1000',
                'stock' => 'required|integer|min:1',
                'category' => 'nullable|string|max:100',
                'condition' => 'required|in:baru,bekas,rusak',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            $data = [
                'user_id' => Auth::id(),
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock,
                'category' => $request->category,
                'condition' => $request->condition,
                'status' => 'active'
            ];

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $path = $request->file('image')->store('products', 'public');
                $data['image'] = $path;
            }

            Product::create($data);

            return redirect()->route('products.index')
                ->with('success', 'Barang berhasil ditambahkan!');

        } catch (\Exception $e) {
            Log::error('Error saving product: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Menampilkan detail produk
     */
    public function show(Product $product)
    {
        if ($product->status !== 'active' || $product->stock <= 0) {
            abort(404);
        }
        
        $relatedProducts = Product::where('status', 'active')
            ->where('stock', '>', 0)
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();
        
        return view('products.show', compact('product', 'relatedProducts'));
    }

    /**
     * Menampilkan form edit produk
     */
    public function edit(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke produk ini.');
        }
        return view('products.edit', compact('product'));
    }

    /**
     * Update produk di database
     */
    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            return redirect()->route('products.index')
                ->with('error', 'Anda tidak memiliki akses ke produk ini.');
        }

        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'price' => 'required|numeric|min:1000',
                'stock' => 'required|integer|min:0',
                'category' => 'nullable|string|max:100',
                'condition' => 'required|in:baru,bekas,rusak',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            $data = [
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock,
                'category' => $request->category,
                'condition' => $request->condition,
            ];

            // Handle image upload
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                // Delete old image
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }
                $path = $request->file('image')->store('products', 'public');
                $data['image'] = $path;
            }

            $product->update($data);

            return redirect()->route('products.index')
                ->with('success', 'Barang berhasil diupdate!');

        } catch (\Exception $e) {
            Log::error('Error updating product: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Hapus produk (HAPUS PERMANEN dari database)
     */
    public function destroy(Product $product)
    {
        // Cek apakah produk milik user yang login
        if ($product->user_id !== Auth::id()) {
            return redirect()->route('products.index')
                ->with('error', 'Anda tidak memiliki akses ke produk ini.');
        }

        try {
            // Hapus file gambar jika ada
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // Hapus data produk dari database (PERMANEN)
            $product->delete();

            return redirect()->route('products.index')
                ->with('success', 'Produk berhasil dihapus dari daftar jual!');
                
        } catch (\Exception $e) {
            Log::error('Error deleting product: ' . $e->getMessage());
            
            return redirect()->route('products.index')
                ->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }

    /**
     * Halaman Marketplace (tampilan SEMUA produk - termasuk milik sendiri)
     * Produk sendiri akan ditampilkan dengan label "Produk Saya"
     */
    public function marketplace(Request $request)
    {
        try {
            // Ambil SEMUA produk yang aktif dan stok > 0 (termasuk milik sendiri)
            $query = Product::where('status', 'active')
                ->where('stock', '>', 0)
                ->with('seller');
            
            // Filter search by name or description
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%');
                });
            }
            
            // Filter by category
            if ($request->filled('category')) {
                $query->where('category', $request->category);
            }
            
            // Filter by condition
            if ($request->filled('condition')) {
                $query->where('condition', $request->condition);
            }
            
            // Filter by max price
            if ($request->filled('max_price')) {
                $query->where('price', '<=', $request->max_price);
            }
            
            // Urutkan dari yang terbaru
            $products = $query->orderBy('created_at', 'desc')->paginate(12);
            
            // Ambil daftar kategori unik untuk filter (dari semua produk aktif)
            $categories = Product::where('status', 'active')
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->pluck('category');
            
            return view('marketplace', compact('products', 'categories'));
            
        } catch (\Exception $e) {
            Log::error('Error in marketplace: ' . $e->getMessage());
            
            return view('marketplace', [
                'products' => collect(),
                'categories' => collect()
            ])->with('error', 'Gagal memuat marketplace: ' . $e->getMessage());
        }
    }

    /**
     * Tambah ke keranjang
     */
    public function addToCart(Request $request, Product $product)
    {
        try {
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
            
            // Dapatkan atau buat cart aktif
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
                $message = 'Jumlah barang di keranjang berhasil diupdate!';
            } else {
                // Tambah item baru
                $cart->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $request->quantity,
                    'price' => $product->price
                ]);
                $message = 'Barang berhasil ditambahkan ke keranjang!';
            }
            
            return redirect()->route('marketplace')->with('success', $message);
            
        } catch (\Exception $e) {
            Log::error('Error adding to cart: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menambahkan ke keranjang: ' . $e->getMessage());
        }
    }

    /**
     * Beli Langsung (skip keranjang)
     */
    public function buyNow(Request $request, Product $product)
    {
        try {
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
            
            // Bersihkan cart lama
            $cart = Auth::user()->cart;
            $cart->items()->delete();
            
            // Tambah produk ke cart
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price
            ]);
            
            // Redirect ke halaman checkout
            return redirect()->route('checkout')->with('success', 'Silakan lanjutkan checkout!');
            
        } catch (\Exception $e) {
            Log::error('Error in buyNow: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memproses: ' . $e->getMessage());
        }
    }
}