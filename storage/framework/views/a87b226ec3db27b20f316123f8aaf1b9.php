

<?php $__env->startSection('title', 'Tambah Barang Jualan'); ?>
<?php $__env->startSection('page-title', 'Tambah Barang'); ?>
<?php $__env->startSection('page-description', 'Isi form di bawah untuk menjual barang bekas Anda'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="<?php echo e(route('products.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            
            <!-- Nama Barang -->
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-medium mb-2">Nama Barang *</label>
                <input type="text" name="name" id="name" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                       value="<?php echo e(old('name')); ?>">
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            
            <!-- Deskripsi -->
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-medium mb-2">Deskripsi *</label>
                <textarea name="description" id="description" rows="4" required 
                          class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"><?php echo e(old('description')); ?></textarea>
                <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            
            <!-- Harga & Stok -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="price" class="block text-gray-700 font-medium mb-2">Harga (Rp) *</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                        <input type="text" name="price_display" id="price_display" 
                               class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="0" value="<?php echo e(old('price') ? number_format(old('price'), 0, ',', '.') : ''); ?>"
                               onkeyup="formatPrice(this)"
                               onchange="updatePriceValue(this)">
                        <input type="hidden" name="price" id="price" value="<?php echo e(old('price')); ?>">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Contoh: 5000000 akan ditampilkan sebagai Rp 5.000.000</p>
                    <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                
                <div>
                    <label for="stock" class="block text-gray-700 font-medium mb-2">Stok *</label>
                    <input type="number" name="stock" id="stock" required min="1"
                           class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                           value="<?php echo e(old('stock')); ?>">
                    <?php $__errorArgs = ['stock'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
            
            <!-- Kategori & Kondisi -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="category" class="block text-gray-700 font-medium mb-2">Kategori</label>
                    <select name="category" id="category"
                            class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Pilih Kategori</option>
                        <option value="Elektronik" <?php echo e(old('category') == 'Elektronik' ? 'selected' : ''); ?>> Elektronik</option>
                        <option value="Pakaian" <?php echo e(old('category') == 'Pakaian' ? 'selected' : ''); ?>> Pakaian</option>
                        <option value="Furniture" <?php echo e(old('category') == 'Furniture' ? 'selected' : ''); ?>> Furniture</option>
                        <option value="Buku" <?php echo e(old('category') == 'Buku' ? 'selected' : ''); ?>> Buku</option>
                        <option value="Olahraga" <?php echo e(old('category') == 'Olahraga' ? 'selected' : ''); ?>> Olahraga</option>
                        <option value="Lainnya" <?php echo e(old('category') == 'Lainnya' ? 'selected' : ''); ?>> Lainnya</option>
                    </select>
                </div>
                
                <div>
                    <label for="condition" class="block text-gray-700 font-medium mb-2">Kondisi *</label>
                    <select name="condition" id="condition" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="baru" <?php echo e(old('condition') == 'baru' ? 'selected' : ''); ?>> Baru</option>
                        <option value="bekas" <?php echo e(old('condition') == 'bekas' ? 'selected' : ''); ?>> Bekas</option>
                        <option value="rusak" <?php echo e(old('condition') == 'rusak' ? 'selected' : ''); ?>> Rusak</option>
                    </select>
                    <?php $__errorArgs = ['condition'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
            
            <!-- Foto Barang -->
            <div class="mb-4">
                <label for="image" class="block text-gray-700 font-medium mb-2">Foto Barang</label>
                <input type="file" name="image" id="image" accept="image/*"
                       class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500">
                <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG, JPEG (Max 2MB)</p>
                <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            
            <!-- Tombol Aksi -->
            <div class="flex justify-end space-x-3 mt-6 pt-4 border-t">
                <a href="<?php echo e(route('products.index')); ?>" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition">
                    <i class="fas fa-save"></i> Simpan Barang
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asus\Herd\laravel-test-2\resources\views/products/create.blade.php ENDPATH**/ ?>