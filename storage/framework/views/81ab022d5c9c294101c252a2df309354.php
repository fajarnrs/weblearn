<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-10"></div>
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-white rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse" style="animation-delay: 1s;"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32">
        <div class="text-center">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight mb-6">
                Welcome to <span class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-200 to-pink-200">Documentation Hub</span>
            </h1>
            <p class="text-xl sm:text-2xl text-indigo-100 mb-8 max-w-3xl mx-auto">
                Discover tutorials, guides, and articles to accelerate your learning journey
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo e(route('posts.index')); ?>" class="px-8 py-4 bg-white text-indigo-600 rounded-xl font-bold text-lg hover:bg-indigo-50 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Browse Articles
                </a>
                <a href="/admin" class="px-8 py-4 bg-indigo-800 bg-opacity-50 backdrop-blur-sm text-white rounded-xl font-bold text-lg hover:bg-opacity-70 transition-all border-2 border-white border-opacity-30">
                    Admin Panel
                </a>
            </div>
        </div>
    </div>
    
    <!-- Wave separator -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
            <path d="M0,64L48,69.3C96,75,192,85,288,80C384,75,480,53,576,48C672,43,768,53,864,58.7C960,64,1056,64,1152,58.7C1248,53,1344,43,1392,37.3L1440,32L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z" fill="#F9FAFB"/>
        </svg>
    </div>
</section>

<!-- Categories Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Browse by Category</h2>
            <p class="text-gray-600 text-lg">Explore our documentation organized by topics</p>
        </div>

        <?php if($categories->count() > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('posts.index')); ?>?category=<?php echo e($category->slug); ?>" 
                       class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden group">
                        <!-- Category Header with Gradient -->
                        <div class="h-32 bg-gradient-to-br relative overflow-hidden" style="background: linear-gradient(135deg, <?php echo e($category->color); ?>99, <?php echo e($category->color); ?>dd);">
                            <div class="absolute inset-0 opacity-20">
                                <div class="absolute top-0 left-1/4 w-24 h-24 bg-white rounded-full filter blur-2xl"></div>
                                <div class="absolute bottom-0 right-1/4 w-24 h-24 bg-white rounded-full filter blur-2xl"></div>
                            </div>
                            <div class="absolute inset-0 flex items-center justify-center p-4">
                                <?php if($category->icon): ?>
                                    <img src="<?php echo e(asset('storage/' . $category->icon)); ?>" 
                                         alt="<?php echo e($category->name); ?>" 
                                         class="w-24 h-24 object-contain opacity-90 group-hover:opacity-100 group-hover:scale-110 transition-all">
                                <?php else: ?>
                                    <svg class="w-20 h-20 text-white opacity-50 group-hover:opacity-70 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Category Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition-colors">
                                <?php echo e($category->name); ?>

                            </h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                <?php echo e($category->description); ?>

                            </p>
                            
                            <!-- Read More -->
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500"><?php echo e($category->posts->count()); ?> artikel</span>
                                <span class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-semibold text-sm">
                                    View All
                                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="text-center py-16">
                <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="text-2xl font-bold text-gray-700 mb-2">No Articles Yet</h3>
                <p class="text-gray-500 mb-6">Start creating some amazing content!</p>
                <a href="/admin/posts" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition-colors">
                    Create First Article
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Featured Section (if needed) -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="text-center p-8 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50 border border-indigo-100">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-600 rounded-2xl mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Documentation</h3>
                <p class="text-gray-600">Berbagi pengetahuan melalui dokumentasi teknis</p>
            </div>

            <!-- Feature 2 -->
            <div class="text-center p-8 rounded-xl bg-gradient-to-br from-purple-50 to-pink-50 border border-purple-100">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-purple-600 rounded-2xl mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Knowledge Sharing</h3>
                <p class="text-gray-600">Membantu sesama developer untuk belajar</p>
            </div>

            <!-- Feature 3 -->
            <div class="text-center p-8 rounded-xl bg-gradient-to-br from-pink-50 to-rose-50 border border-pink-100">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-pink-600 rounded-2xl mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Continuous Learning</h3>
                <p class="text-gray-600">Terus belajar dan berkembang bersama</p>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/ourotech/resources/views/home.blade.php ENDPATH**/ ?>