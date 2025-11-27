<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
        $siteSetting = \App\Models\SiteSetting::first();
        $siteName = $siteSetting->site_name ?? 'Ourotech';
        $siteIcon = $siteSetting && $siteSetting->site_icon ? asset('storage/' . $siteSetting->site_icon) : null;
    ?>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Portal dokumentasi dan artikel teknis'); ?>">
    <title><?php echo $__env->yieldContent('title', $siteName); ?> - Documentation Portal</title>
    <?php if($siteIcon): ?>
        <link rel="icon" type="image/png" href="<?php echo e($siteIcon); ?>">
        <link rel="shortcut icon" href="<?php echo e($siteIcon); ?>">
        <link rel="apple-touch-icon" href="<?php echo e($siteIcon); ?>">
        <meta property="og:image" content="<?php echo e($siteIcon); ?>" />
    <?php endif; ?>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'pulse': 'pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    }
                }
            }
        }
    </script>
    
    <!-- Prism.js Syntax Highlighting -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-okaidia.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/line-numbers/prism-line-numbers.min.css" rel="stylesheet" />
    
    <!-- Custom Styles -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .content-body {
            @apply text-base leading-relaxed;
        }
        
        .content-body h1 {
            @apply text-3xl font-bold mt-8 mb-4 text-gray-900 border-b-2 border-blue-500 pb-2;
        }
        
        .content-body h2 {
            @apply text-2xl font-bold mt-6 mb-3 text-gray-800;
        }
        
        .content-body h3 {
            @apply text-xl font-semibold mt-5 mb-2 text-gray-800;
        }
        
        .content-body h4 {
            @apply text-lg font-semibold mt-4 mb-2 text-gray-700;
        }
        
        .content-body p {
            @apply mb-4 text-gray-700 leading-7 text-justify;
        }
        
        .content-body ul, .content-body ol {
            @apply mb-4 ml-8 text-gray-700 space-y-2;
        }
        
        .content-body ul {
            @apply list-disc;
            list-style-type: disc !important;
            padding-left: 2rem !important;
        }
        
        .content-body ol {
            list-style: none !important;
            padding-left: 2rem !important;
        }
        
        .content-body ol > li {
            display: block !important;
            position: relative;
        }
        
        /* Numbering will be added by JavaScript */
        .content-body ol > li:before {
            position: absolute;
            left: -2rem;
            font-weight: 600;
            width: 1.5rem;
            text-align: right;
            color: #374151;
        }
        
        /* Nested lists (sub-lists) */
        .content-body ol ol {
            padding-left: 2rem !important;
            margin-top: 0.5rem;
            list-style-type: lower-alpha !important;
        }
        
        .content-body ol ol > li:before {
            content: '' !important;
        }
        
        .content-body ol ol ol {
            list-style-type: lower-roman !important;
        }
        
        .content-body ul ul {
            list-style-type: circle !important;
        }
        
        .content-body ul ul ul {
            list-style-type: square !important;
        }
        
        .content-body ul > li {
            display: list-item !important;
            margin-bottom: 0.5rem;
        }
        
        .content-body li > ol,
        .content-body li > ul {
            margin-top: 0.5rem;
        }
        
        .content-body li {
            @apply mb-2 leading-7;
        }
        
        .content-body li > p {
            @apply mb-2;
            display: inline;
        }
        
        /* Preserve list numbering across elements */
        .content-body li > pre,
        .content-body li > code {
            margin-top: 0.5rem;
            margin-bottom: 0.5rem;
        }
        
        .content-body blockquote {
            @apply border-l-4 border-blue-500 pl-6 pr-4 py-3 italic my-4 text-gray-600 bg-blue-50 rounded-r-lg;
        }
        
        .content-body pre {
            @apply rounded-lg overflow-x-auto my-4 text-sm;
            background: #272822 !important;
            padding: 1rem;
            position: relative;
        }
        
        .content-body pre[class*="language-"] {
            @apply my-4;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .content-body code {
            @apply bg-gray-100 text-red-600 px-2 py-1 rounded text-sm font-mono;
        }
        
        .content-body pre code {
            @apply bg-transparent p-0;
            background: transparent !important;
            color: inherit !important;
        }
        
        /* Line numbers styling */
        .line-numbers .line-numbers-rows {
            border-right: 1px solid #464741;
        }
        
        .content-body table {
            @apply w-full my-6 border-collapse shadow-sm;
        }
        
        .content-body th, .content-body td {
            @apply border border-gray-300 px-4 py-3 text-left;
        }
        
        .content-body th {
            @apply bg-gradient-to-r from-blue-50 to-indigo-50 font-semibold text-gray-800;
        }
        
        .content-body tr:hover {
            @apply bg-gray-50;
        }
        
        .content-body a {
            @apply text-blue-600 hover:text-blue-800 underline decoration-2 underline-offset-2 transition-colors;
        }
        
        .content-body img {
            @apply max-w-full h-auto rounded-lg my-6 shadow-md mx-auto block;
        }
        
        .content-body strong, .content-body b {
            @apply font-semibold text-gray-900;
        }
        
        .content-body em, .content-body i {
            @apply italic;
        }
        
        .content-body hr {
            @apply my-8 border-t-2 border-gray-200;
        }
        
        /* Prose-like spacing */
        .content-body > *:first-child {
            @apply mt-0;
        }
        
        .content-body > *:last-child {
            @apply mb-0;
        }
        
        @media (max-width: 768px) {
            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            .line-clamp-3 {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        }
    </style>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col overflow-x-hidden">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="<?php echo e(route('home')); ?>" class="flex items-center group">
                        <?php
                            $siteSetting = \App\Models\SiteSetting::first();
                        ?>
                        <?php if($siteSetting && $siteSetting->site_icon): ?>
                            <div class="h-10 w-10 flex items-center justify-center transform group-hover:scale-105 transition-transform overflow-hidden rounded-lg">
                                <img src="<?php echo e(asset('storage/' . $siteSetting->site_icon)); ?>" 
                                     alt="<?php echo e($siteSetting->site_name ?? 'Site Icon'); ?>" 
                                     class="h-full w-full object-contain"
                                     onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'h-10 w-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-lg flex items-center justify-center shadow-md\'><svg class=\'h-6 w-6 text-white\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2.5\' d=\'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z\'/></svg></div>';">
                            </div>
                        <?php else: ?>
                            <div class="h-10 w-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-lg flex items-center justify-center transform group-hover:scale-105 transition-transform shadow-md">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                        <div class="ml-2.5">
                            <span class="text-xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-purple-600">
                                <?php echo e($siteSetting->site_name ?? 'Ourotech'); ?>

                            </span>
                            <p class="text-xs text-gray-500 font-medium -mt-0.5">
                                <?php echo e($siteSetting->site_tagline ?? 'Knowledge Hub'); ?>

                            </p>
                        </div>
                    </a>
                </div>
                
                <div class="hidden md:flex items-center space-x-1">
                    <a href="<?php echo e(route('home')); ?>" class="px-4 py-2 rounded-lg font-medium text-sm transition-all <?php echo e(request()->routeIs('home') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50'); ?>">
                        🏠 Home
                    </a>
                    <a href="<?php echo e(route('posts.index')); ?>" class="px-4 py-2 rounded-lg font-medium text-sm transition-all <?php echo e(request()->routeIs('posts.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50'); ?>">
                        📚 Dokumentasi
                    </a>
                    <a href="<?php echo e(route('about')); ?>" class="px-4 py-2 rounded-lg font-medium text-sm transition-all <?php echo e(request()->routeIs('about') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50'); ?>">
                        👤 About
                    </a>
                    <a href="/admin" class="ml-2 w-10 h-10 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-full font-semibold text-sm hover:from-indigo-700 hover:to-purple-700 transition-all shadow-md flex items-center justify-center" title="Admin Panel">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </a>
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="text-gray-700 hover:text-indigo-600 p-2">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-200 bg-white">
            <div class="px-4 pt-2 pb-3 space-y-1">
                <a href="<?php echo e(route('home')); ?>" class="block px-3 py-2 text-gray-700 hover:bg-indigo-50 rounded-lg <?php echo e(request()->routeIs('home') ? 'bg-indigo-50 text-indigo-700 font-medium' : ''); ?>">
                    🏠 Home
                </a>
                <a href="<?php echo e(route('posts.index')); ?>" class="block px-3 py-2 text-gray-700 hover:bg-indigo-50 rounded-lg <?php echo e(request()->routeIs('posts.*') ? 'bg-indigo-50 text-indigo-700 font-medium' : ''); ?>">
                    📚 Dokumentasi
                </a>
                <a href="<?php echo e(route('about')); ?>" class="block px-3 py-2 text-gray-700 hover:bg-indigo-50 rounded-lg <?php echo e(request()->routeIs('about') ? 'bg-indigo-50 text-indigo-700 font-medium' : ''); ?>">
                    👤 About
                </a>
                <a href="/admin" class="block px-3 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg font-medium text-center mt-2">
                    🔐 Admin Panel
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-br from-gray-900 via-indigo-900 to-purple-900 text-gray-300 mt-auto relative overflow-hidden">
        <!-- Decorative Background -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-500 rounded-full filter blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-500 rounded-full filter blur-3xl"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div class="md:col-span-2">
                    <?php
                        $footerSetting = \App\Models\SiteSetting::first();
                    ?>
                    <div class="flex items-center mb-4">
                        <?php if($footerSetting && $footerSetting->site_icon): ?>
                            <div class="h-12 w-12 flex items-center justify-center overflow-hidden rounded-xl">
                                <img src="<?php echo e(asset('storage/' . $footerSetting->site_icon)); ?>" 
                                     alt="<?php echo e($footerSetting->site_name ?? 'Site Icon'); ?>" 
                                     class="h-full w-full object-contain"
                                     onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'h-12 w-12 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center shadow-lg\'><svg class=\'h-7 w-7 text-white\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2.5\' d=\'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z\'/></svg></div>';">
                            </div>
                        <?php else: ?>
                            <div class="h-12 w-12 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center shadow-lg">
                                <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                        <span class="ml-3 text-2xl font-extrabold text-white">
                            <?php echo e($footerSetting->site_name ?? 'Ourotech'); ?>

                        </span>
                    </div>
                    <p class="text-gray-400 mb-4 max-w-md">
                        <?php echo e($footerSetting->footer_description ?? 'Portal dokumentasi dan artikel teknis untuk berbagi pengetahuan dan pengalaman dalam dunia teknologi.'); ?>

                    </p>
                    <div class="flex space-x-3">
                        <a href="#" class="h-10 w-10 bg-white bg-opacity-10 hover:bg-opacity-20 rounded-lg flex items-center justify-center transition-all">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="h-10 w-10 bg-white bg-opacity-10 hover:bg-opacity-20 rounded-lg flex items-center justify-center transition-all">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                        <a href="#" class="h-10 w-10 bg-white bg-opacity-10 hover:bg-opacity-20 rounded-lg flex items-center justify-center transition-all">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-white font-bold text-lg mb-4">Quick Links</h3>
                    <ul class="space-y-3 text-sm">
                        <li><a href="<?php echo e(route('posts.index')); ?>" class="text-gray-400 hover:text-white transition-colors flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Dokumentasi</a></li>
                        <li><a href="<?php echo e(route('about')); ?>" class="text-gray-400 hover:text-white transition-colors flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> About</a></li>
                        <li><a href="/admin" class="text-gray-400 hover:text-white transition-colors flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Admin Panel</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-white border-opacity-10 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-gray-400">
                <p>© <?php echo e(date('Y')); ?> Ourotech. All rights reserved.</p>
                <p class="mt-2 md:mt-0">Made with <span class="text-red-500">❤️</span> for knowledge sharing</p>
            </div>
        </div>
    </footer>

    <!-- Prism.js Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/line-numbers/prism-line-numbers.min.js"></script>
    <!-- Language Support -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-bash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-shell-session.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-php.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-javascript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-python.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-sql.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-yaml.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-json.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-docker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-nginx.min.js"></script>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
        
        // Auto-detect and apply syntax highlighting
        document.addEventListener('DOMContentLoaded', function() {
            // Process all pre elements in content-body
            document.querySelectorAll('.content-body pre').forEach(function(pre) {
                // Check if already has code tag
                let code = pre.querySelector('code');
                
                // If no code tag, wrap content in code tag
                if (!code) {
                    const content = pre.innerHTML;
                    code = document.createElement('code');
                    code.innerHTML = content;
                    pre.innerHTML = '';
                    pre.appendChild(code);
                }
                
                // Add line-numbers class to pre
                pre.classList.add('line-numbers');
                
                // Auto-detect language if not set
                if (!code.className || !code.className.includes('language-')) {
                    const content = code.textContent.trim();
                    let language = 'bash'; // default
                    
                    // Detect based on content
                    if (content.match(/^\$|sudo|apt-get|apt|yum|dnf|systemctl|chmod|chown/m)) {
                        language = 'bash';
                    } else if (content.includes('<' + '?php') || content.match(/namespace|use |class |function |public |private/)) {
                        language = 'php';
                    } else if (content.match(/function\s+\w+\s*\(|const\s+|let\s+|var\s+|=>|console\./)) {
                        language = 'javascript';
                    } else if (content.match(/def |import |from |print\(|class\s+\w+:/)) {
                        language = 'python';
                    } else if (content.match(/SELECT|INSERT|UPDATE|DELETE|FROM|WHERE/i)) {
                        language = 'sql';
                    } else if (content.match(/^---|\w+:/m)) {
                        language = 'yaml';
                    }
                    
                    code.className = 'language-' + language;
                }
            });
            
            // Re-run Prism highlighting
            if (typeof Prism !== 'undefined') {
                Prism.highlightAll();
            }
            
            // Manual continuous numbering for ordered lists
            const contentBody = document.querySelector('.content-body');
            if (contentBody) {
                let globalNumber = 1;
                
                // Get all ol elements in order
                const allElements = contentBody.querySelectorAll('*');
                
                allElements.forEach((element) => {
                    if (element.tagName === 'OL') {
                        // Check if this is a nested list
                        const isNested = element.closest('li') !== null;
                        
                        if (!isNested) {
                            // This is a top-level list
                            const listItems = element.querySelectorAll(':scope > li');
                            
                            listItems.forEach((li) => {
                                // Add number to :before pseudo-element via data attribute
                                li.setAttribute('data-number', globalNumber);
                                
                                // Update the :before content using inline style
                                const before = li.querySelector(':before');
                                li.style.setProperty('--list-number', '"' + globalNumber + '. "');
                                
                                // Or directly set via :before content
                                const beforeContent = window.getComputedStyle(li, ':before');
                                if (beforeContent) {
                                    li.setAttribute('data-list-num', globalNumber);
                                }
                                
                                globalNumber++;
                            });
                        }
                    }
                });
                
                // Apply the numbers via CSS content
                const style = document.createElement('style');
                style.textContent = `
                    .content-body ol:not(ol ol) > li:before {
                        content: attr(data-list-num) ". " !important;
                    }
                `;
                document.head.appendChild(style);
            }
        });
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /var/www/ourotech/resources/views/layouts/app.blade.php ENDPATH**/ ?>