

<?php $__env->startSection('title', 'Detail Transaksi'); ?>
<?php $__env->startSection('page-title', 'Detail Transaksi'); ?>
<?php $__env->startSection('page-description', 'Informasi lengkap transaksi'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <!-- Header -->
        <div class="border-b pb-4 mb-4">
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">#<?php echo e($transaction->invoice_number); ?></h2>
                    <p class="text-sm text-gray-500"><?php echo e($transaction->created_at->format('d M Y, H:i')); ?></p>
                </div>
                <div>
                    <?php if($transaction->status == 'completed'): ?>
                        <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-700">
                            <i class="fas fa-check-circle mr-1"></i> Selesai
                        </span>
                    <?php elseif($transaction->status == 'pending'): ?>
                        <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-700">
                            <i class="fas fa-clock mr-1"></i> Pending
                        </span>
                    <?php elseif($transaction->status == 'cancelled'): ?>
                        <span class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-700">
                            <i class="fas fa-times-circle mr-1"></i> Dibatalkan
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Info Pengirim dan Penerima -->
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <p class="text-sm text-gray-500 mb-1">Pembeli</p>
                <p class="font-semibold"><?php echo e($transaction->buyer->name ?? 'Unknown'); ?></p>
                <p class="text-sm text-gray-600"><?php echo e($transaction->buyer->email ?? '-'); ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">Penjual</p>
                <p class="font-semibold"><?php echo e($transaction->seller->name ?? 'Unknown'); ?></p>
                <p class="text-sm text-gray-600"><?php echo e($transaction->seller->email ?? '-'); ?></p>
            </div>
        </div>
        
        <!-- Alamat Pengiriman -->
        <div class="mb-6 p-4 bg-gray-50 rounded-xl">
            <p class="text-sm text-gray-500 mb-1">Alamat Pengiriman</p>
            <p class="text-gray-800"><?php echo e($transaction->shipping_address); ?></p>
        </div>
        
        <!-- Daftar Item -->
        <div class="mb-6">
            <h3 class="font-semibold text-gray-800 mb-3">Daftar Item</h3>
            <div class="space-y-2">
                <?php $__currentLoopData = $transaction->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex justify-between items-center py-2 border-b">
                    <div>
                        <p class="font-medium"><?php echo e($item->product->name ?? 'Produk tidak tersedia'); ?></p>
                        <p class="text-sm text-gray-500"><?php echo e($item->quantity); ?> x Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></p>
                    </div>
                    <p class="font-semibold">Rp <?php echo e(number_format($item->price * $item->quantity, 0, ',', '.')); ?></p>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        
        <!-- Total -->
        <div class="border-t pt-4 flex justify-between items-center">
            <span class="text-lg font-bold text-gray-800">Total</span>
            <span class="text-2xl font-bold text-indigo-600">Rp <?php echo e(number_format($transaction->total_amount, 0, ',', '.')); ?></span>
        </div>
        
        <!-- Tombol Aksi -->
        <div class="mt-6 flex justify-end space-x-3">
            <?php if($transaction->seller_id == Auth::id() && $transaction->status == 'pending'): ?>
                <form action="<?php echo e(route('transaction.update.status', $transaction)); ?>" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <input type="hidden" name="status" value="completed">
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-xl hover:bg-green-600 transition"
                            onclick="return confirm('Selesaikan transaksi ini?')">
                        <i class="fas fa-check mr-1"></i> Selesaikan Transaksi
                    </button>
                </form>
            <?php endif; ?>
            <a href="<?php echo e(route('transactions.index')); ?>" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asus\Herd\laravel-test-2\resources\views/transactions/show.blade.php ENDPATH**/ ?>