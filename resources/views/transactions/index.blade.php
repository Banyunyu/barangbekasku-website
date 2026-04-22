@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')
@section('page-description', 'Lihat dan kelola semua transaksi Anda')

@section('content')
<div class="space-y-8">
    
    <!-- Sebagai Pembeli -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-shopping-bag text-indigo-600 mr-2"></i>
            Sebagai Pembeli
        </h3>
        
        @if(isset($transactionsAsBuyer) && $transactionsAsBuyer->count() > 0)
            <div class="space-y-4">
                @foreach($transactionsAsBuyer as $trans)
                <div class="border rounded-xl p-4 hover:shadow-md transition">
                    <div class="flex flex-wrap justify-between items-start mb-3">
                        <div>
                            <p class="font-semibold text-indigo-600">#{{ $trans->invoice_number }}</p>
                            <p class="text-sm text-gray-500">{{ $trans->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <!-- Status Badge -->
                            @if($trans->status == 'completed')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                    <i class="fas fa-check-circle mr-1"></i> Selesai
                                </span>
                            @elseif($trans->status == 'pending')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                                    <i class="fas fa-clock mr-1"></i> Pending
                                </span>
                            @elseif($trans->status == 'cancelled')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                    <i class="fas fa-times-circle mr-1"></i> Dibatalkan
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">
                                    {{ ucfirst($trans->status) }}
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-gray-600">Total</span>
                            <span class="font-bold ml-2 text-indigo-600">Rp {{ number_format($trans->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('transaction.show', $trans) }}" class="text-indigo-600 hover:text-indigo-800 text-sm">
                            <i class="fas fa-eye mr-1"></i> Detail
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-receipt text-4xl mb-2 text-gray-300"></i>
                <p>Belum ada transaksi sebagai pembeli</p>
            </div>
        @endif
    </div>
    
    <!-- Sebagai Penjual -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-store text-indigo-600 mr-2"></i>
            Sebagai Penjual
        </h3>
        
        @if(isset($transactionsAsSeller) && $transactionsAsSeller->count() > 0)
            <div class="space-y-4">
                @foreach($transactionsAsSeller as $trans)
                <div class="border rounded-xl p-4 hover:shadow-md transition">
                    <div class="flex flex-wrap justify-between items-start mb-3">
                        <div>
                            <p class="font-semibold text-indigo-600">#{{ $trans->invoice_number }}</p>
                            <p class="text-sm text-gray-500">{{ $trans->created_at->format('d M Y, H:i') }}</p>
                            <p class="text-sm text-gray-500 mt-1">
                                <i class="fas fa-user mr-1"></i> Pembeli: {{ $trans->buyer->name ?? 'Unknown' }}
                            </p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <!-- Status Badge -->
                            @if($trans->status == 'completed')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                    <i class="fas fa-check-circle mr-1"></i> Selesai
                                </span>
                            @elseif($trans->status == 'pending')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                                    <i class="fas fa-clock mr-1"></i> Pending
                                </span>
                            @elseif($trans->status == 'cancelled')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                    <i class="fas fa-times-circle mr-1"></i> Dibatalkan
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">
                                    {{ ucfirst($trans->status) }}
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap justify-between items-center">
                        <div>
                            <span class="text-gray-600">Total</span>
                            <span class="font-bold ml-2 text-indigo-600">Rp {{ number_format($trans->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <!-- Tombol Aksi untuk Penjual -->
                            @if($trans->status == 'pending')
                                <form action="{{ route('transaction.update.status', $trans) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="px-3 py-1 bg-green-500 text-white text-sm rounded-lg hover:bg-green-600 transition" 
                                            onclick="return confirm('Konfirmasi selesaikan transaksi ini? Pendapatan akan masuk ke dashboard Anda.')">
                                        <i class="fas fa-check mr-1"></i> Selesai
                                    </button>
                                </form>
                                
                                <form action="{{ route('transaction.update.status', $trans) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="px-3 py-1 bg-red-500 text-white text-sm rounded-lg hover:bg-red-600 transition"
                                            onclick="return confirm('Yakin ingin membatalkan transaksi ini?')">
                                        <i class="fas fa-times mr-1"></i> Batal
                                    </button>
                                </form>
                            @endif
                            
                            <a href="{{ route('transaction.show', $trans) }}" class="px-3 py-1 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-eye mr-1"></i> Detail
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-store-slash text-4xl mb-2 text-gray-300"></i>
                <p>Belum ada transaksi sebagai penjual</p>
            </div>
        @endif
    </div>
</div>
@endsection