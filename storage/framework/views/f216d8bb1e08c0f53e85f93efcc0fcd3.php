<?php $__env->startSection('title', 'About - ' . ($profile->owner_name ?? 'Profile')); ?>
<?php $__env->startSection('meta_description', 'Profil pemilik dan informasi kontak'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<div class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">👤 About</h1>
        <p class="text-xl text-purple-100">Get to know more about us</p>
    </div>
</div>

<?php if($profile): ?>
<!-- Profile Section -->
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-lg shadow-xl overflow-hidden">
        <div class="md:flex">
            <!-- Profile Photo -->
            <div class="md:w-1/3 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center p-8">
                <?php if($profile->photo_path ?? false): ?>
                    <img src="<?php echo e(asset('storage/' . $profile->photo_path)); ?>" 
                         alt="<?php echo e($profile->owner_name); ?>" 
                         class="w-48 h-48 rounded-full object-cover border-4 border-white shadow-lg"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="w-48 h-48 rounded-full bg-white items-center justify-center border-4 border-white shadow-lg" style="display:none;">
                        <span class="text-6xl font-bold text-blue-600">
                            <?php echo e(substr($profile->owner_name ?? 'U', 0, 1)); ?>

                        </span>
                    </div>
                <?php else: ?>
                    <div class="w-48 h-48 rounded-full bg-white flex items-center justify-center border-4 border-white shadow-lg">
                        <span class="text-6xl font-bold text-blue-600">
                            <?php echo e(substr($profile->owner_name ?? 'U', 0, 1)); ?>

                        </span>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Profile Info -->
            <div class="md:w-2/3 p-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-6"><?php echo e($profile->owner_name ?? 'Owner Name'); ?></h2>
                
                <!-- Bio -->
                <div class="content-body prose max-w-none mb-6">
                    <?php echo $profile->bio ?? '<p>Bio not available yet.</p>'; ?>

                </div>
                
                <!-- Social Links -->
                <?php if(($profile->social_links ?? []) && count($profile->social_links) > 0): ?>
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">🔗 Connect With Me</h3>
                        <div class="flex flex-wrap gap-3">
                            <?php $__currentLoopData = $profile->social_links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $icons = [
                                        'email' => '📧',
                                        'website' => '🌐',
                                        'github' => '🐙',
                                        'linkedin' => '💼',
                                        'twitter' => '🐦',
                                        'instagram' => '📸',
                                        'facebook' => '📘',
                                        'youtube' => '📺',
                                    ];
                                    $icon = $icons[$link['platform']] ?? '🔗';
                                    
                                    $colors = [
                                        'email' => 'bg-red-500 hover:bg-red-600',
                                        'website' => 'bg-gray-700 hover:bg-gray-800',
                                        'github' => 'bg-gray-900 hover:bg-black',
                                        'linkedin' => 'bg-blue-700 hover:bg-blue-800',
                                        'twitter' => 'bg-sky-500 hover:bg-sky-600',
                                        'instagram' => 'bg-pink-600 hover:bg-pink-700',
                                        'facebook' => 'bg-blue-600 hover:bg-blue-700',
                                        'youtube' => 'bg-red-600 hover:bg-red-700',
                                    ];
                                    $color = $colors[$link['platform']] ?? 'bg-blue-600 hover:bg-blue-700';
                                ?>
                                
                                <a href="<?php echo e($link['url']); ?>" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center px-4 py-2 <?php echo e($color); ?> text-white rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg">
                                    <span class="mr-2"><?php echo e($icon); ?></span>
                                    <span class="font-medium capitalize"><?php echo e($link['platform']); ?></span>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Additional Info Card -->
    <div class="mt-8 grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-4xl mb-3">📚</div>
            <h3 class="font-bold text-gray-900 mb-2">Documentation</h3>
            <p class="text-gray-600 text-sm">Berbagi pengetahuan melalui dokumentasi teknis</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-4xl mb-3">💡</div>
            <h3 class="font-bold text-gray-900 mb-2">Knowledge Sharing</h3>
            <p class="text-gray-600 text-sm">Membantu sesama developer untuk belajar</p>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-4xl mb-3">🚀</div>
            <h3 class="font-bold text-gray-900 mb-2">Continuous Learning</h3>
            <p class="text-gray-600 text-sm">Terus belajar dan berkembang bersama</p>
        </div>
    </div>
    
    <!-- CTA Section -->
    <div class="mt-12 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg shadow-xl p-8 text-center text-white">
        <h3 class="text-2xl font-bold mb-4">Interested in our documentation?</h3>
        <p class="text-purple-100 mb-6">Explore our collection of technical articles and tutorials</p>
        <a href="<?php echo e(route('posts.index')); ?>" class="inline-block bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors duration-200 shadow-lg">
            View Documentation
        </a>
    </div>
</div>
<?php else: ?>
<!-- No Profile Yet -->
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl shadow-lg p-16 text-center border border-purple-100">
        <div class="w-24 h-24 bg-gradient-to-br from-indigo-400 to-purple-400 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="h-12 w-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 mb-3">Profile Not Available Yet</h3>
        <p class="text-gray-600 mb-8 text-lg">The site profile hasn't been created. Please configure it through the admin panel.</p>
        <a href="/admin" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl font-bold hover:from-indigo-700 hover:to-purple-700 transform hover:scale-105 transition-all shadow-lg">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Create Profile in Admin Panel
        </a>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/ourotech/resources/views/about.blade.php ENDPATH**/ ?>