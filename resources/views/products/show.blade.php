@extends('layouts.app')

@section('title', $product->name . ' - BarangBekasKu')
@section('page-title', 'Detail Produk')
@section('page-description', 'Informasi lengkap tentang produk')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6">
            <!-- Product Image -->
            <div class="bg-gray-100 rounded-xl h-80 flex items-center justify-center">
                @if($product->image)
                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover rounded-xl">
                @else
                    <i class="fas fa-image text-6xl text-gray-400"></i>
                @endif
            </div>
            
            <!-- Product Info -->
            <div>
                <div class="mb-4">
                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-lg 
                        {{ $product->condition == 'baru' ? 'bg-green-100 text-green-700' : 
                           ($product->condition == 'bekas' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700') }}">
                        {{ ucfirst($product->condition) }}
                    </span>
                </div>
                
                <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>
                <p class="text-gray-500 mb-4">{{ $product->description }}</p>
                
                <div class="border-t border-b py-4 my-4">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Harga</span>
                        <span class="text-2xl font-bold text-indigo-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Stok</span>
                        <span class="font-semibold {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $product->stock > 0 ? $product->stock . ' tersedia' : 'Habis' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Penjual</span>
                        <span class="font-semibold">{{ $product->seller->name ?? 'Unknown' }}</span>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                @if($product->stock > 0 && $product->user_id !== Auth::id())
                <div class="space-y-3">
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="flex items-center space-x-3">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" 
                               class="w-20 px-3 py-2 border border-gray-300 rounded-xl text-center">
                        <button type="submit" class="flex-1 bg-gray-100 text-gray-700 py-2 rounded-xl hover:bg-indigo-600 hover:text-white transition">
                            <i class="fas fa-cart-plus mr-1"></i> Tambah ke Keranjang
                        </button>
                    </form>
                    
                    <form action="{{ route('buy.now', $product) }}" method="POST">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-xl hover:bg-indigo-700 transition">
                            <i class="fas fa-bolt mr-1"></i> Beli Sekarang
                        </button>
                    </form>
                </div>
                @elseif($product->user_id === Auth::id())
                    <div class="bg-gray-100 p-4 rounded-xl text-center">
                        <p class="text-gray-600">Ini adalah produk Anda sendiri</p>
                        <a href="{{ route('products.edit', $product) }}" class="inline-block mt-2 text-indigo-600 hover:text-indigo-700">
                            <i class="fas fa-edit"></i> Edit Produk
                        </a>
                    </div>
                @else
                    <div class="bg-red-100 p-4 rounded-xl text-center">
                        <p class="text-red-600">Stok produk sedang habis</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
    <div class="mt-8">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Produk Terkait</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($relatedProducts as $related)
            <div class="bg-white rounded-xl border p-3 hover:shadow-md transition">
                <div class="bg-gray-100 h-24 rounded-lg flex items-center justify-center mb-2">
                    <i class="fas fa-image text-2xl text-gray-400"></i>
                </div>
                <h4 class="font-semibold text-sm">{{ Str::limit($related->name, 30) }}</h4>
                <p class="text-indigo-600 font-bold text-sm">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
                <a href="{{ route('products.show', $related) }}" class="text-indigo-500 text-xs hover:underline">Lihat Detail</a>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection