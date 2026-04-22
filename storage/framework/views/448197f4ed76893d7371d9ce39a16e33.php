

<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>
<?php $__env->startSection('page-description', 'Kelola aktivitas jual beli Anda'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    
    <!-- Welcome Card -->
    <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-2xl shadow-lg p-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold">Halo, <?php echo e(Auth::user()->name); ?>! 👋</h1>
                <p class="text-indigo-100 mt-2">Selamat datang kembali di BarangBekasKu. Yuk mulai jual beli barang bekas!</p>
            </div>
            <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center">
                <i class="fas fa-hand-peace text-4xl text-white"></i>
            </div>
        </div>
    </div>
    
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Card 1 -->
        <div class="bg-white rounded-2xl shadow-sm p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Total Produk</p>
                    <p class="text-3xl font-bold text-gray-800"><?php echo e($myProducts ?? 0); ?></p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-box text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-400">
                <i class="fas fa-store"></i> Yang Anda jual
            </div>
        </div>
        
        <!-- Card 2 -->
        <div class="bg-white rounded-2xl shadow-sm p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Produk Aktif</p>
                    <p class="text-3xl font-bold text-green-600"><?php echo e($myActiveProducts ?? 0); ?></p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-400">
                <i class="fas fa-clock"></i> Sedang dijual
            </div>
        </div>
        
        <!-- Card 3 -->
        <div class="bg-white rounded-2xl shadow-sm p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Total Penjualan</p>
                    <p class="text-3xl font-bold text-purple-600"><?php echo e($mySoldProducts ?? 0); ?></p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-400">
                <i class="fas fa-trophy"></i> Produk terjual
            </div>
        </div>
        
        <!-- Card 4 -->
        <div class="bg-white rounded-2xl shadow-sm p-6 card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Pendapatan</p>
                    <p class="text-3xl font-bold text-orange-600">Rp <?php echo e(number_format($myEarnings ?? 0, 0, ',', '.')); ?></p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-orange-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-400">
                <i class="fas fa-coins"></i> Total pendapatan
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <div class="bg-white rounded-2xl shadow-sm p-6 card-hover border border-gray-100">
            <div class="flex items-start justify-between">
                <div>
                    <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-plus text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Jual Barang Bekas</h3>
                    <p class="text-gray-500 mb-4">Ubah barang bekas Anda menjadi uang dengan mudah</p>
                    <a href="<?php echo e(route('products.create')); ?>" class="inline-flex items-center bg-blue-600 text-white px-5 py-2.5 rounded-xl hover:bg-blue-700 transition">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Barang
                    </a>
                </div>
                <i class="fas fa-store text-6xl text-blue-100"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm p-6 card-hover border border-gray-100">
            <div class="flex items-start justify-between">
                <div>
                    <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-search text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Cari Barang Bekas</h3>
                    <p class="text-gray-500 mb-4">Temukan berbagai barang bekas berkualitas dengan harga terbaik</p>
                    <a href="<?php echo e(route('marketplace')); ?>" class="inline-flex items-center bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 transition">
                        <i class="fas fa-shopping-bag mr-2"></i>
                        Belanja Sekarang
                    </a>
                </div>
                <i class="fas fa-gem text-6xl text-green-100"></i>
            </div>
        </div>
    </div>
    
    <!-- Recent Products -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Produk Terbaru</h2>
                <p class="text-sm text-gray-500">Barang bekas terbaru yang tersedia</p>
            </div>
            <a href="<?php echo e(route('marketplace')); ?>" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">
                Lihat Semua →
            </a>
        </div>
        
        <?php if(isset($recentProducts) && $recentProducts->count() > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <?php $__currentLoopData = $recentProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="border rounded-xl p-4 hover:shadow-md transition">
                    <div class="bg-gray-100 h-32 rounded-lg mb-3 flex items-center justify-center">
                        <i class="fas fa-image text-4xl text-gray-400"></i>
                    </div>
                    <h4 class="font-semibold text-gray-800"><?php echo e($product->name); ?></h4>
                    <p class="text-indigo-600 font-bold mt-1">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></p>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <div class="text-center py-8">
                <i class="fas fa-box-open text-5xl text-gray-300 mb-3"></i>
                <p class="text-gray-400">Belum ada produk yang dijual</p>
                <a href="<?php echo e(route('products.create')); ?>" class="inline-block mt-3 text-indigo-600 hover:text-indigo-700 text-sm">
                    Mulai jual barang sekarang
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\asus\Herd\laravel-test-2\resources\views/dashboard.blade.php ENDPATH**/ ?>