<?php $__env->startSection('title', 'Dokumentasi & Artikel'); ?>
<?php $__env->startSection('meta_description', 'Kumpulan dokumentasi teknis dan artikel untuk berbagi pengetahuan'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section with Modern Gradient -->
<div class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white overflow-visible pb-20">
    <div class="absolute inset-0 bg-black opacity-10"></div>
    <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-24 md:pt-20 md:pb-32">
        <div class="text-center">
            <div class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 backdrop-blur-sm rounded-full mb-6 animate-pulse">
                <span class="text-sm font-semibold">✨ Welcome to Knowledge Hub</span>
            </div>
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 leading-tight px-4">
                Explore Our<br>
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-200 via-pink-200 to-pink-300">
                    Documentation Portal
                </span>
            </h1>
            <p class="text-lg sm:text-xl md:text-2xl text-purple-100 mb-10 max-w-3xl mx-auto px-4">
                Discover tutorials, guides, and articles to accelerate your learning journey
            </p>
            <div class="flex flex-col sm:flex-row flex-wrap justify-center gap-3 sm:gap-4 px-4 relative z-20">
                <a href="#posts" class="inline-block px-6 sm:px-8 py-3 sm:py-4 bg-white text-indigo-600 rounded-xl font-bold hover:bg-opacity-90 transform hover:scale-105 transition-all shadow-lg text-center">
                    Browse Articles
                </a>
                <a href="/admin" class="inline-block px-6 sm:px-8 py-3 sm:py-4 bg-indigo-700 bg-opacity-50 backdrop-blur-sm text-white rounded-xl font-bold hover:bg-opacity-70 transform hover:scale-105 transition-all border-2 border-white border-opacity-30 text-center">
                    Admin Panel
                </a>
            </div>
        </div>
    </div>
    
    <!-- Wave Bottom -->
    <div class="absolute bottom-0 left-0 right-0 w-full pointer-events-none">
        <svg class="w-full" style="display: block; height: 120px;" viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#F9FAFB"/>
        </svg>
    </div>
</div>

<!-- Posts Listing -->
<div id="posts" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <!-- Section Header -->
    <div class="text-center mb-8">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">All Documentation</h2>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">Browse through our collection of tutorials and documentation</p>
    </div>

    <!-- Filter & Search -->
    <div class="mb-8 bg-white rounded-xl shadow-md p-6">
        <form method="GET" action="<?php echo e(route('posts.index')); ?>" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <!-- Category Filter -->
            <div class="md:col-span-4">
                <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">📁 Filter by Category</label>
                <select name="category" id="category" onchange="this.form.submit()" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-gray-50">
                    <option value="">All Categories</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->slug); ?>" <?php echo e(request('category') == $cat->slug ? 'selected' : ''); ?>>
                            <?php echo e($cat->name); ?> (<?php echo e($cat->posts_count); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Search Box -->
            <div class="md:col-span-6">
                <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">🔍 Search Articles</label>
                <input type="text" name="search" id="search" value="<?php echo e(request('search')); ?>" placeholder="Search by title, content..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>

            <!-- Search Button -->
            <div class="md:col-span-2 flex items-end">
                <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-all shadow-md">
                    Search
                </button>
            </div>
        </form>

        <!-- Active Filters -->
        <?php if(request('category') || request('search')): ?>
            <div class="mt-4 flex flex-wrap gap-2 items-center">
                <span class="text-sm text-gray-600 font-semibold">Active filters:</span>
                <?php if(request('category')): ?>
                    <a href="<?php echo e(route('posts.index', ['search' => request('search')])); ?>" class="inline-flex items-center px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm font-medium hover:bg-indigo-200">
                        <?php echo e($categories->firstWhere('slug', request('category'))->name ?? 'Category'); ?>

                        <svg class="ml-1.5 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                <?php endif; ?>
                <?php if(request('search')): ?>
                    <a href="<?php echo e(route('posts.index', ['category' => request('category')])); ?>" class="inline-flex items-center px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-medium hover:bg-purple-200">
                        "<?php echo e(request('search')); ?>"
                        <svg class="ml-1.5 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                <?php endif; ?>
                <a href="<?php echo e(route('posts.index')); ?>" class="text-sm text-gray-500 hover:text-gray-700 underline">Clear all</a>
            </div>
        <?php endif; ?>
    </div>

    <?php if($posts->isEmpty()): ?>
        <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl shadow-sm p-16 text-center border border-purple-100">
            <div class="w-24 h-24 bg-gradient-to-br from-purple-400 to-pink-400 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="h-12 w-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">No Articles Yet</h3>
            <p class="text-gray-600 mb-8 text-lg">Start creating amazing content through the admin panel.</p>
            <a href="/admin" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl font-bold hover:from-indigo-700 hover:to-purple-700 transform hover:scale-105 transition-all shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Create First Article
            </a>
        </div>
    <?php else: ?>
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100">
                    <!-- Featured Image -->
                    <?php if($post->featured_image): ?>
                        <div class="relative h-48 overflow-hidden bg-gray-100">
                            <img src="<?php echo e(asset('storage/' . $post->featured_image)); ?>" 
                                 alt="<?php echo e($post->title); ?>" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                        </div>
                    <?php else: ?>
                        <div class="relative h-48 bg-gradient-to-br from-indigo-400 via-purple-400 to-pink-400 overflow-hidden">
                            <div class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-10 transition-all"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <svg class="w-20 h-20 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="p-6">
                        <!-- Date Badge -->
                        <div class="inline-flex items-center px-3 py-1 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium mb-4">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <?php echo e($post->published_at->format('d M Y')); ?>

                        </div>
                        
                        <!-- Post Title -->
                        <h2 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-indigo-600 transition-colors">
                            <a href="<?php echo e(route('posts.show', $post->slug)); ?>">
                                <?php echo e($post->title); ?>

                            </a>
                        </h2>
                        
                        <!-- Post Excerpt -->
                        <?php if($post->excerpt): ?>
                            <p class="text-gray-600 mb-6 line-clamp-3 leading-relaxed">
                                <?php echo e($post->excerpt); ?>

                            </p>
                        <?php endif; ?>
                        
                        <!-- Post Author & CTA -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-sm shadow-md">
                                    <?php echo e(substr($post->author->name, 0, 1)); ?>

                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-semibold text-gray-900"><?php echo e($post->author->name); ?></p>
                                    <p class="text-xs text-gray-500">Author</p>
                                </div>
                            </div>
                            
                            <a href="<?php echo e(route('posts.show', $post->slug)); ?>" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-semibold text-sm group-hover:translate-x-1 transition-transform">
                                Read
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <!-- Pagination -->
        <div class="mt-12">
            <?php echo e($posts->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/ourotech/resources/views/posts/index.blade.php ENDPATH**/ ?>