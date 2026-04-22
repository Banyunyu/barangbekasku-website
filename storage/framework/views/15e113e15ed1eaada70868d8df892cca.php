

<?php $__env->startSection('title', 'Marketplace - Barang Bekas'); ?>
<?php $__env->startSection('page-title', 'Marketplace'); ?>
<?php $__env->startSection('page-description', 'Temukan berbagai barang bekas berkualitas dengan harga terbaik'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    
    <!-- Filter Section -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <form method="GET" action="<?php echo e(route('marketplace')); ?>" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cari Barang</label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>" 
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="Nama barang...">
                    </div>
                </div>
                
                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500">
                        <option value="">Semua Kategori</option>
                        <?php if(isset($categories) && $categories->count() > 0): ?>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat); ?>" <?php echo e(request('category') == $cat ? 'selected' : ''); ?>><?php echo e($cat); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </select>
                </div>
                
                <!-- Condition -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi</label>
                    <select name="condition" class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500">
                        <option value="">Semua</option>
                        <option value="baru" <?php echo e(request('condition') == 'baru' ? 'selected' : ''); ?>>✨ Baru</option>
                        <option value="bekas" <?php echo e(request('condition') == 'bekas' ? 'selected' : ''); ?>>🔄 Bekas</option>
                        <option value="rusak" <?php echo e(request('condition') == 'rusak' ? 'selected' : ''); ?>>⚠️ Rusak</option>
                    </select>
                </div>
                
                <!-- Max Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Maks (Rp)</label>
                    <input type="number" name="max_price" value="<?php echo e(request('max_price')); ?>" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500"
                           placeholder="Maksimal harga">
                </div>
            </div>
            
            <div class="flex justify-end space-x-3">
                <?php if(request()->anyFilled(['search', 'category', 'condition', 'max_price'])): ?>
                    <a href="<?php echo e(route('marketplace')); ?>" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition">
                        <i class="fas fa-times mr-1"></i> Reset Filter
                    </a>
                <?php endif; ?>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition">
                    <i class="fas fa-search mr-1"></i> Filter
                </button>
            </div>
        </form>
    </div>
    
    <!-- Products Grid -->
    <?php if(isset($products) && $products->count() > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden card-hover group transition duration-300">
                <!-- Product Image -->
                <div class="relative h-48 bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center overflow-hidden">
                    <?php if($product->image && Storage::disk('public')->exists($product->image)): ?>
                        <img src="<?php echo e(Storage::url($product->image)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center text-gray-400">
                            <i class="fas fa-image text-5xl mb-2"></i>
                            <span class="text-sm">No Image</span>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Condition Badge -->
                    <span class="absolute top-3 left-3 px-2 py-1 text-xs font-semibold rounded-lg 
                        <?php echo e($product->condition == 'baru' ? 'bg-green-500 text-white' : 
                           ($product->condition == 'bekas' ? 'bg-blue-500 text-white' : 'bg-orange-500 text-white')); ?>">
                        <?php echo e(ucfirst($product->condition)); ?>

                    </span>
                    
                    <!-- LABEL PRODUK SENDIRI -->
                    <?php if($product->user_id == Auth::id()): ?>
                        <span class="absolute top-3 right-3 px-2 py-1 text-xs font-semibold rounded-lg bg-indigo-500 text-white shadow-md">
                            <i class="fas fa-user-check mr-1"></i> Produk Saya
                        </span>
                    <?php endif; ?>
                </div>
                
                <!-- Product Info -->
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800 mb-1 line-clamp-1"><?php echo e($product->name); ?></h3>
                    <p class="text-gray-500 text-sm mb-2 line-clamp-2"><?php echo e(Str::limit($product->description, 60)); ?></p>
                    
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <span class="text-2xl font-bold text-indigo-600">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                        </div>
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-box"></i> Stok: <?php echo e($product->stock); ?>

                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                        <div>
                            <i class="fas fa-store"></i> <?php echo e($product->seller->name ?? 'Unknown'); ?>

                        </div>
                        <div>
                            <i class="fas fa-clock"></i> <?php echo e($product->created_at->diffForHumans()); ?>

                        </div>
                    </div>
                    
                    <!-- Action Buttons - BERBEDA berdasarkan pemilik produk -->
                    <?php if($product->user_id == Auth::id()): ?>
                        <!-- Tombol untuk PRODUK SENDIRI: Edit & Hapus -->
                        <div class="flex space-x-2">
                            <a href="<?php echo e(route('products.edit', $product)); ?>" class="flex-1 bg-amber-500 text-white py-2 rounded-xl hover:bg-amber-600 transition duration-200 text-center">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>
                            <form action="<?php echo e(route('products.destroy', $product)); ?>" method="POST" class="flex-1">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="w-full bg-red-500 text-white py-2 rounded-xl hover:bg-red-600 transition duration-200" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                    <i class="fas fa-trash mr-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <!-- Tombol untuk PRODUK ORANG LAIN: Keranjang & Beli -->
                        <div class="flex space-x-2">
                            <form action="<?php echo e(route('cart.add', $product)); ?>" method="POST" class="flex-1">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-full bg-gray-100 text-gray-700 py-2 rounded-xl hover:bg-indigo-600 hover:text-white transition duration-200">
                                    <i class="fas fa-cart-plus mr-1"></i> Keranjang
                                </button>
                            </form>
                            
                            <form action="<?php echo e(route('buy.now', $product)); ?>" method="POST" class="flex-1">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-xl hover:bg-indigo-700 transition duration-200">
                                    <i class="fas fa-bolt mr-1"></i> Beli
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <!-- Pagination -->
        <div class="mt-8">
            <?php echo e($products->withQueryString()->links()); ?>

        </div>
        
    <?php else: ?>
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-sm p-12 text-center border border-gray-100">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-store-slash text-4xl text-gray-400"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Produk</h3>
            <p class="text-gray-500 mb-6">
                <?php if(request()->anyFilled(['search', 'category', 'condition', 'max_price'])): ?>
                    Tidak ada produk yang sesuai dengan filter yang Anda pilih.
                <?php else: ?>
                    Belum ada produk yang tersedia saat ini.
                <?php endif; ?>
            </p>
            <?php if(request()->anyFilled(['search', 'category', 'condition', 'max_price'])): ?>
                <a href="<?php echo e(route('marketplace')); ?>" class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-xl hover:bg-indigo-700 transition">
                    <i class="fas fa-undo-alt mr-2"></i> Hapus Filter
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('products.create')); ?>" class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-xl hover:bg-indigo-700 transition">
                    <i class="fas fa-plus mr-2"></i> Jual Barang Sekarang
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- CSS untuk line-clamp -->
<style>
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asus\Herd\laravel-test-2\resources\views/marketplace.blade.php ENDPATH**/ ?>