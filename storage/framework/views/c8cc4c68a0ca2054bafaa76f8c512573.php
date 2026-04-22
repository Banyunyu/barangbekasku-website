<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'BarangBekasKu'); ?> - Jual Beli Barang Bekas</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        .sidebar-link {
            transition: all 0.2s ease;
        }
        .sidebar-link:hover {
            background-color: #f3f4f6;
            transform: translateX(4px);
        }
        .sidebar-link.active {
            background-color: #e0e7ff;
            color: #4f46e5;
            border-right: 3px solid #4f46e5;
        }
        .card-hover {
            transition: all 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <div class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR -->
        <aside class="w-72 bg-white shadow-lg flex flex-col fixed h-full z-10">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-store text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">BarangBekasKu</h1>
                        <p class="text-xs text-gray-500">Jual Beli Mudah & Aman</p>
                    </div>
                </div>
            </div>
            
            <!-- User Info -->
            <div class="p-4 mx-3 mt-3 bg-indigo-50 rounded-xl">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-semibold text-sm">
                            <?php echo e(substr(Auth::user()->name ?? 'U', 0, 2)); ?>

                        </span>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800"><?php echo e(Auth::user()->name ?? 'User'); ?></p>
                        <p class="text-xs text-gray-500"><?php echo e(Auth::user()->email ?? 'email@example.com'); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation Menu -->
            <nav class="flex-1 px-3 py-4 space-y-1">
                <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100 <?php if(request()->routeIs('dashboard')): ?> active <?php endif; ?>">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                <a href="<?php echo e(route('marketplace')); ?>" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100 <?php if(request()->routeIs('marketplace')): ?> active <?php endif; ?>">
                    <i class="fas fa-store w-5"></i>
                    <span class="font-medium">Marketplace</span>
                </a>
                
                <a href="<?php echo e(route('products.create')); ?>" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                    <i class="fas fa-plus-circle w-5"></i>
                    <span class="font-medium">Jual Barang</span>
                </a>
                
                <a href="<?php echo e(route('cart.index')); ?>" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100 <?php if(request()->routeIs('cart.*')): ?> active <?php endif; ?>">
                    <i class="fas fa-shopping-cart w-5"></i>
                    <span class="font-medium">Keranjang</span>
                    <?php
                        $cartCount = auth()->user() && auth()->user()->cart ? auth()->user()->cart->total_items : 0;
                    ?>
                    <?php if($cartCount > 0): ?>
                        <span class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full"><?php echo e($cartCount); ?></span>
                    <?php endif; ?>
                </a>
                
                <a href="<?php echo e(route('transactions.index')); ?>" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100 <?php if(request()->routeIs('transactions.*')): ?> active <?php endif; ?>">
                    <i class="fas fa-receipt w-5"></i>
                    <span class="font-medium">Transaksi</span>
                </a>
                
                <a href="<?php echo e(route('products.index')); ?>" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100">
                    <i class="fas fa-list w-5"></i>
                    <span class="font-medium">Daftar Jual Saya</span>
                </a>
            </nav>
            
            <div class="p-4 border-t border-gray-200">
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="flex items-center space-x-3 w-full px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 transition">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span class="font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </aside>
        
        <!-- MAIN CONTENT -->
        <main class="flex-1 ml-72 overflow-y-auto">
            
            <!-- Top Navbar -->
            <div class="bg-white shadow-sm sticky top-0 z-20">
                <div class="px-8 py-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h2>
                        <p class="text-sm text-gray-500 mt-0.5"><?php echo $__env->yieldContent('page-description', 'Kelola aktivitas jual beli Anda'); ?></p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <i class="fas fa-bell text-gray-500 text-xl cursor-pointer hover:text-gray-700"></i>
                            <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Flash Messages -->
            <?php if(session('success')): ?>
                <div class="mx-8 mt-6">
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span><?php echo e(session('success')); ?></span>
                        </div>
                        <button onclick="this.parentElement.style.display='none'" class="text-green-500 hover:text-green-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if(session('error')): ?>
                <div class="mx-8 mt-6">
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                            <span><?php echo e(session('error')); ?></span>
                        </div>
                        <button onclick="this.parentElement.style.display='none'" class="text-red-500 hover:text-red-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Content -->
            <div class="p-8">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
            
        </main>
    </div>
    
</body>
</html><?php /**PATH C:\Users\asus\Herd\laravel-test-2\resources\views/layouts/app.blade.php ENDPATH**/ ?>