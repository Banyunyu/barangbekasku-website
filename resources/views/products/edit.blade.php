@extends('layouts.app')

@section('title', 'Edit Barang Jualan')
@section('page-title', 'Edit Barang')
@section('page-description', 'Ubah informasi barang yang Anda jual')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Nama Barang -->
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-medium mb-2">Nama Barang *</label>
                <input type="text" name="name" id="name" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                       value="{{ old('name', $product->name) }}">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Deskripsi -->
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-medium mb-2">Deskripsi *</label>
                <textarea name="description" id="description" rows="4" required 
                          class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Harga & Stok -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="price" class="block text-gray-700 font-medium mb-2">Harga (Rp) *</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                        <input type="text" name="price_display" id="price_display" 
                               class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="0" 
                               value="{{ old('price', $product->price) ? number_format(old('price', $product->price), 0, ',', '.') : '' }}"
                               onkeyup="formatPrice(this)"
                               onchange="updatePriceValue(this)">
                        <input type="hidden" name="price" id="price" value="{{ old('price', $product->price) }}">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Contoh: 5000000 akan ditampilkan sebagai Rp 5.000.000</p>
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="stock" class="block text-gray-700 font-medium mb-2">Stok *</label>
                    <input type="number" name="stock" id="stock" required min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                           value="{{ old('stock', $product->stock) }}">
                    @error('stock')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Kategori & Kondisi -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="category" class="block text-gray-700 font-medium mb-2">Kategori</label>
                    <select name="category" id="category"
                            class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Pilih Kategori</option>
                        <option value="Elektronik" {{ old('category', $product->category) == 'Elektronik' ? 'selected' : '' }}> Elektronik</option>
                        <option value="Pakaien" {{ old('category', $product->category) == 'Pakaian' ? 'selected' : '' }}> Pakaian</option>
                        <option value="Furniture" {{ old('category', $product->category) == 'Furniture' ? 'selected' : '' }}> Furniture</option>
                        <option value="Buku" {{ old('category', $product->category) == 'Buku' ? 'selected' : '' }}> Buku</option>
                        <option value="Olahraga" {{ old('category', $product->category) == 'Olahraga' ? 'selected' : '' }}> Olahraga</option>
                        <option value="Lainnya" {{ old('category', $product->category) == 'Lainnya' ? 'selected' : '' }}> Lainnya</option>
                    </select>
                </div>
                
                <div>
                    <label for="condition" class="block text-gray-700 font-medium mb-2">Kondisi *</label>
                    <select name="condition" id="condition" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="baru" {{ old('condition', $product->condition) == 'baru' ? 'selected' : '' }}> Baru</option>
                        <option value="bekas" {{ old('condition', $product->condition) == 'bekas' ? 'selected' : '' }}> Bekas</option>
                        <option value="rusak" {{ old('condition', $product->condition) == 'rusak' ? 'selected' : '' }}> Rusak</option>
                    </select>
                    @error('condition')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Foto Saat Ini -->
            @if($product->image)
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Foto Saat Ini</label>
                <div class="flex items-center space-x-3">
                    <img src="{{ Storage::url($product->image) }}" class="h-24 w-24 object-cover rounded-lg border">
                    <div class="text-sm text-gray-500">
                        <i class="fas fa-info-circle"></i> Foto akan diganti jika upload foto baru
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Ganti Foto -->
            <div class="mb-4">
                <label for="image" class="block text-gray-700 font-medium mb-2">Ganti Foto</label>
                <input type="file" name="image" id="image" accept="image/*"
                       class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500">
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-info-circle"></i> Format: JPG, PNG, JPEG (Max 2MB). Kosongkan jika tidak ingin mengganti foto.
                </p>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Tombol Aksi -->
            <div class="flex justify-end space-x-3 mt-6 pt-4 border-t">
                <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition">
                    <i class="fas fa-times mr-1"></i> Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition">
                    <i class="fas fa-save mr-1"></i> Update Barang
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function formatPrice(input) {
        // Hapus semua karakter non-digit
        let value = input.value.replace(/\D/g, '');
        
        // Format dengan titik sebagai pemisah ribuan
        if (value) {
            value = new Intl.NumberFormat('id-ID').format(value);
        }
        
        input.value = value;
    }
    
    function updatePriceValue(input) {
        // Hapus titik dari string untuk mendapatkan nilai angka
        let rawValue = input.value.replace(/\./g, '');
        let numericValue = parseInt(rawValue) || 0;
        
        // Update hidden input dengan nilai angka
        document.getElementById('price').value = numericValue;
    }
    
    // Inisialisasi untuk nilai awal jika ada
    document.addEventListener('DOMContentLoaded', function() {
        let priceDisplay = document.getElementById('price_display');
        let priceHidden = document.getElementById('price');
        if (priceHidden.value && priceHidden.value > 0) {
            priceDisplay.value = new Intl.NumberFormat('id-ID').format(priceHidden.value);
        }
    });
</script>
@endsection