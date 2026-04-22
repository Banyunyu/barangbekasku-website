

<?php $__env->startSection('title', 'Checkout'); ?>
<?php $__env->startSection('page-title', 'Checkout'); ?>
<?php $__env->startSection('page-description', 'Konfirmasi pesanan Anda'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $cart = auth()->user()->cart ?? null;
    $cartItems = $cart ? $cart->items : collect();
?>

<?php if($cartItems->count() > 0): ?>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Items -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Detail Pesanan</h3>
            
            <div class="space-y-3">
                <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex justify-between items-center py-2 border-b">
                    <div>
                        <p class="font-semibold"><?php echo e($item->product->name); ?></p>
                        <p class="text-sm text-gray-500"><?php echo e($item->quantity); ?> x Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></p>
                    </div>
                    <p class="font-semibold">Rp <?php echo e(number_format($item->price * $item->quantity, 0, ',', '.')); ?></p>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <div class="flex justify-between mt-4 pt-3 border-t">
                <span class="text-lg font-bold">Total</span>
                <span class="text-2xl font-bold text-indigo-600">Rp <?php echo e(number_format($cart->total, 0, ',', '.')); ?></span>
            </div>
        </div>
    </div>
    
    <!-- Shipping Form -->
    <div class="lg:col-span-1">
        <form action="<?php echo e(route('transactions.process')); ?>" method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <?php echo csrf_field(); ?>
            
            <h3 class="text-lg font-bold text-gray-800 mb-4">Alamat Pengiriman</h3>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap *</label>
                <textarea name="shipping_address" rows="4" required
                          class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500"
                          placeholder="Jl. Contoh No. 123, RT 01/RW 02, Kelurahan, Kecamatan, Kota, Kode Pos"><?php echo e(old('shipping_address')); ?></textarea>
                <?php $__errorArgs = ['shipping_address'];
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
            
            <div class="flex space-x-3">
                <a href="<?php echo e(route('cart.index')); ?>" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-xl text-center hover:bg-gray-300 transition">
                    Kembali
                </a>
                <button type="submit" class="flex-1 bg-indigo-600 text-white py-2 rounded-xl hover:bg-indigo-700 transition">
                    <i class="fas fa-check-circle mr-1"></i> Konfirmasi
                </button>
            </div>
        </form>
    </div>
</div>
<?php else: ?>
<div class="bg-white rounded-2xl shadow-sm p-12 text-center border border-gray-100">
    <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
    <h3 class="text-xl font-semibold text-gray-700 mb-2">Keranjang Kosong</h3>
    <p class="text-gray-500 mb-6">Tidak ada barang untuk di-checkout.</p>
    <a href="<?php echo e(route('marketplace')); ?>" class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-xl hover:bg-indigo-700 transition">
        <i class="fas fa-store mr-2"></i> Belanja Sekarang
    </a>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asus\Herd\laravel-test-2\resources\views/transactions/checkout.blade.php ENDPATH**/ ?>