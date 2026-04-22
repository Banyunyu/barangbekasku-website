

<?php $__env->startSection('title', 'Keranjang Belanja'); ?>
<?php $__env->startSection('page-title', 'Keranjang Belanja'); ?>
<?php $__env->startSection('page-description', 'Tinjau dan kelola belanja Anda sebelum checkout'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $cart = auth()->user()->cart ?? null;
    $cartItems = $cart ? $cart->items : collect();
?>

<?php if($cartItems->count() > 0): ?>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Cart Items -->
    <div class="lg:col-span-2 space-y-4">
        <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center space-x-4">
                <!-- Product Image -->
                <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <?php if($item->product->image): ?>
                        <img src="<?php echo e(Storage::url($item->product->image)); ?>" class="w-full h-full object-cover rounded-xl">
                    <?php else: ?>
                        <i class="fas fa-image text-2xl text-gray-400"></i>
                    <?php endif; ?>
                </div>
                
                <!-- Product Info -->
                <div class="flex-1">
                    <h3 class="font-semibold text-gray-800"><?php echo e($item->product->name); ?></h3>
                    <p class="text-gray-500 text-sm">Kondisi: <?php echo e(ucfirst($item->product->condition)); ?></p>
                    <p class="text-indigo-600 font-bold mt-1">Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></p>
                </div>
                
                <!-- Quantity & Actions -->
                <div class="text-right">
                    <form action="<?php echo e(route('cart.update', $item->id)); ?>" method="POST" class="flex items-center space-x-2">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <input type="number" name="quantity" value="<?php echo e($item->quantity); ?>" min="1" max="<?php echo e($item->product->stock); ?>" 
                               class="w-16 px-2 py-1 border border-gray-300 rounded-lg text-center">
                        <button type="submit" class="text-indigo-600 hover:text-indigo-700">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </form>
                    
                    <form action="<?php echo e(route('cart.remove', $item->id)); ?>" method="POST" class="mt-2">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="text-red-500 hover:text-red-600 text-sm" onclick="return confirm('Hapus item ini?')">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
        <div class="flex justify-end">
            <form action="<?php echo e(route('cart.clear')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="text-red-500 hover:text-red-600 text-sm" onclick="return confirm('Kosongkan semua keranjang?')">
                    <i class="fas fa-trash-alt"></i> Kosongkan Keranjang
                </button>
            </form>
        </div>
    </div>
    
    <!-- Cart Summary -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-4">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Ringkasan Belanja</h3>
            
            <div class="space-y-2 mb-4">
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Item</span>
                    <span class="font-semibold"><?php echo e($cart->total_items); ?></span>
                </div>
                <div class="flex justify-between border-t pt-3">
                    <span class="text-gray-800 font-bold">Total Harga</span>
                    <span class="text-2xl font-bold text-indigo-600">Rp <?php echo e(number_format($cart->total, 0, ',', '.')); ?></span>
                </div>
            </div>
            
            <a href="<?php echo e(route('checkout')); ?>" class="block w-full bg-indigo-600 text-white text-center py-3 rounded-xl hover:bg-indigo-700 transition">
                <i class="fas fa-credit-card mr-1"></i> Checkout
            </a>
            
            <a href="<?php echo e(route('marketplace')); ?>" class="block w-full text-center mt-3 text-indigo-600 hover:text-indigo-700">
                <i class="fas fa-shopping-bag mr-1"></i> Lanjut Belanja
            </a>
        </div>
    </div>
</div>
<?php else: ?>
<div class="bg-white rounded-2xl shadow-sm p-12 text-center border border-gray-100">
    <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
    <h3 class="text-xl font-semibold text-gray-700 mb-2">Keranjang Kosong</h3>
    <p class="text-gray-500 mb-6">Belum ada barang di keranjang Anda.</p>
    <a href="<?php echo e(route('marketplace')); ?>" class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-xl hover:bg-indigo-700 transition">
        <i class="fas fa-store mr-2"></i> Mulai Belanja
    </a>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asus\Herd\laravel-test-2\resources\views/cart/index.blade.php ENDPATH**/ ?>