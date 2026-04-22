@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')
@section('page-description', 'Informasi lengkap transaksi')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <!-- Header -->
        <div class="border-b pb-4 mb-4">
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">#{{ $transaction->invoice_number }}</h2>
                    <p class="text-sm text-gray-500">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    @if($transaction->status == 'completed')
                        <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-700">
                            <i class="fas fa-check-circle mr-1"></i> Selesai
                        </span>
                    @elseif($transaction->status == 'pending')
                        <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-700">
                            <i class="fas fa-clock mr-1"></i> Pending
                        </span>
                    @elseif($transaction->status == 'cancelled')
                        <span class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-700">
                            <i class="fas fa-times-circle mr-1"></i> Dibatalkan
                        </span>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Info Pengirim dan Penerima -->
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <p class="text-sm text-gray-500 mb-1">Pembeli</p>
                <p class="font-semibold">{{ $transaction->buyer->name ?? 'Unknown' }}</p>
                <p class="text-sm text-gray-600">{{ $transaction->buyer->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">Penjual</p>
                <p class="font-semibold">{{ $transaction->seller->name ?? 'Unknown' }}</p>
                <p class="text-sm text-gray-600">{{ $transaction->seller->email ?? '-' }}</p>
            </div>
        </div>
        
        <!-- Alamat Pengiriman -->
        <div class="mb-6 p-4 bg-gray-50 rounded-xl">
            <p class="text-sm text-gray-500 mb-1">Alamat Pengiriman</p>
            <p class="text-gray-800">{{ $transaction->shipping_address }}</p>
        </div>
        
        <!-- Daftar Item -->
        <div class="mb-6">
            <h3 class="font-semibold text-gray-800 mb-3">Daftar Item</h3>
            <div class="space-y-2">
                @foreach($transaction->items as $item)
                <div class="flex justify-between items-center py-2 border-b">
                    <div>
                        <p class="font-medium">{{ $item->product->name ?? 'Produk tidak tersedia' }}</p>
                        <p class="text-sm text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    </div>
                    <p class="font-semibold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                </div>
                @endforeach
            </div>
        </div>
        
        <!-- Total -->
        <div class="border-t pt-4 flex justify-between items-center">
            <span class="text-lg font-bold text-gray-800">Total</span>
            <span class="text-2xl font-bold text-indigo-600">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
        </div>
        
        <!-- Tombol Aksi -->
        <div class="mt-6 flex justify-end space-x-3">
            @if($transaction->seller_id == Auth::id() && $transaction->status == 'pending')
                <form action="{{ route('transaction.update.status', $transaction) }}" method="POST" class="inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="completed">
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-xl hover:bg-green-600 transition"
                            onclick="return confirm('Selesaikan transaksi ini?')">
                        <i class="fas fa-check mr-1"></i> Selesaikan Transaksi
                    </button>
                </form>
            @endif
            <a href="{{ route('transactions.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection