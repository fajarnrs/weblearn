<?php $__env->startSection('title', $post->title); ?>
<?php $__env->startSection('meta_description', $post->excerpt ?? substr(strip_tags($post->content), 0, 160)); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <nav class="mb-6 text-sm">
        <ol class="flex items-center space-x-2 text-gray-600">
            <li><a href="<?php echo e(route('home')); ?>" class="hover:text-blue-600">Home</a></li>
            <li><span class="mx-2">/</span></li>
            <li><a href="<?php echo e(route('posts.index')); ?>" class="hover:text-blue-600">Dokumentasi</a></li>
            <li><span class="mx-2">/</span></li>
            <li class="text-gray-900 truncate"><?php echo e($post->title); ?></li>
        </ol>
    </nav>
    
    <!-- Post Header -->
    <article class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="p-8 md:p-12">
            <!-- Post Title -->
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                <?php echo e($post->title); ?>

            </h1>
            
            <!-- Post Meta -->
            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-8 pb-8 border-b border-gray-200">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold">
                        <?php echo e(substr($post->author->name, 0, 1)); ?>

                    </div>
                    <span class="ml-2 font-medium text-gray-900"><?php echo e($post->author->name); ?></span>
                </div>
                
                <span class="flex items-center">
                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <?php echo e($post->published_at->format('d F Y')); ?>

                </span>
                
                <span class="flex items-center">
                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <?php echo e(number_format($post->views_count)); ?> views
                </span>
            </div>
            
            <!-- Post Content -->
            <div class="content-body prose prose-lg max-w-none">
                <?php echo $post->content; ?>

            </div>
            
            <!-- References Section -->
            <?php if($post->references && is_array($post->references) && count($post->references) > 0): ?>
                <div class="mt-12 p-6 bg-gray-50 rounded-lg border border-gray-200">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="h-6 w-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Referensi
                    </h3>
                    <ol class="list-decimal list-inside space-y-3 text-sm text-gray-700">
                        <?php $__currentLoopData = $post->references; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ref): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="leading-relaxed">
                                <?php if($ref['type'] === 'web'): ?>
                                    
                                    <span class="font-medium"><?php echo e($ref['source'] ?? 'Unknown'); ?></span>
                                    <?php if(!empty($ref['year'])): ?>
                                        <span>(<?php echo e($ref['year']); ?>)</span>
                                    <?php endif; ?>
                                    <?php if(!empty($ref['url'])): ?>
                                        <a href="<?php echo e($ref['url']); ?>" target="_blank" class="text-blue-600 hover:underline ml-1">
                                            <?php echo e($ref['url']); ?>

                                        </a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    
                                    <span class="font-medium"><?php echo e($ref['author'] ?? 'Unknown'); ?></span>
                                    <?php if(!empty($ref['year'])): ?>
                                        <span>(<?php echo e($ref['year']); ?>)</span>.
                                    <?php endif; ?>
                                    <?php if(!empty($ref['title'])): ?>
                                        <em><?php echo e($ref['title']); ?></em>.
                                    <?php endif; ?>
                                    <?php if(!empty($ref['edition'])): ?>
                                        <?php echo e($ref['edition']); ?>.
                                    <?php endif; ?>
                                    <?php if(!empty($ref['city']) || !empty($ref['publisher'])): ?>
                                        <?php echo e($ref['city'] ?? ''); ?><?php echo e(!empty($ref['city']) && !empty($ref['publisher']) ? ': ' : ''); ?><?php echo e($ref['publisher'] ?? ''); ?>.
                                    <?php endif; ?>
                                    <?php if(!empty($ref['pages'])): ?>
                                        <?php echo e($ref['pages']); ?>.
                                    <?php endif; ?>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ol>
                </div>
            <?php endif; ?>
        </div>
    </article>
    
    <!-- Related Posts -->
    <?php if($relatedPosts->isNotEmpty()): ?>
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">📖 Dokumentasi Lainnya</h2>
            <div class="grid gap-6 md:grid-cols-3">
                <?php $__currentLoopData = $relatedPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('posts.show', $related->slug)); ?>" class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                        <div class="p-6">
                            <h3 class="font-bold text-gray-900 mb-2 line-clamp-2 hover:text-blue-600">
                                <?php echo e($related->title); ?>

                            </h3>
                            <?php if($related->excerpt): ?>
                                <p class="text-sm text-gray-600 line-clamp-2">
                                    <?php echo e($related->excerpt); ?>

                                </p>
                            <?php endif; ?>
                            <div class="mt-3 text-sm text-gray-500">
                                <?php echo e($related->published_at->format('d M Y')); ?>

                            </div>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Back Button -->
    <div class="mt-8">
        <a href="<?php echo e(route('posts.index')); ?>" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Dokumentasi
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/ourotech/resources/views/posts/show.blade.php ENDPATH**/ ?>