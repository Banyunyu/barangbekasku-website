

<?php $__env->startSection('title', 'Daftar Jual Saya'); ?>
<?php $__env->startSection('page-title', 'Daftar Jual Saya'); ?>
<?php $__env->startSection('page-description', 'Kelola produk yang Anda jual'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex justify-end">
        <a href="<?php echo e(route('products.create')); ?>" class="bg-indigo-600 text-white px-4 py-2 rounded-xl hover:bg-indigo-700 transition">
            <i class="fas fa-plus mr-1"></i> Tambah Barang
        </a>
    </div>

    <?php if(isset($products) && $products->count() > 0): ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kondisi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <?php if($product->image): ?>
                                    <img src="<?php echo e(Storage::url($product->image)); ?>" class="w-10 h-10 rounded-lg object-cover">
                                <?php else: ?>
                                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-box text-gray-400"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="font-medium text-gray-800"><?php echo e($product->name); ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></td>
                        <td class="px-6 py-4 text-gray-600"><?php echo e($product->stock); ?></td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                <?php echo e($product->condition == 'baru' ? 'bg-green-100 text-green-700' : 
                                   ($product->condition == 'bekas' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700')); ?>">
                                <?php echo e(ucfirst($product->condition)); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                <?php echo e($product->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'); ?>">
                                <?php echo e($product->status == 'active' ? 'Aktif' : 'Terjual'); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="<?php echo e(route('products.edit', $product)); ?>" class="text-indigo-600 hover:text-indigo-800">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo e(route('products.destroy', $product)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            <?php echo e($products->links()); ?>

        </div>
    <?php else: ?>
        <div class="bg-white rounded-2xl shadow-sm p-12 text-center border border-gray-100">
            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Produk</h3>
            <p class="text-gray-500 mb-6">Anda belum memiliki produk yang dijual.</p>
            <a href="<?php echo e(route('products.create')); ?>" class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-xl hover:bg-indigo-700 transition">
                <i class="fas fa-plus mr-2"></i> Tambah Barang Sekarang
            </a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asus\Herd\laravel-test-2\resources\views/products/index.blade.php ENDPATH**/ ?>