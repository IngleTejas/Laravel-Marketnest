<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-br from-primary-50 via-white to-secondary-50 py-20 md:py-32">
    <!-- Decorative elements -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary-100 rounded-full blur-3xl opacity-50 -mr-48"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-secondary-100 rounded-full blur-3xl opacity-50 -ml-48"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 animate-slide-up">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 text-secondary-900">
                Find what you need.<br>
                <span class="gradient-text">Sell what you don't.</span>
            </h1>
            <p class="text-xl text-secondary-600 mb-8 max-w-2xl mx-auto leading-relaxed">
                A modern marketplace to discover products and services from your community
            </p>
        </div>

        <!-- Search Bar -->
        <div class="max-w-4xl mx-auto animate-slide-up" style="animation-delay: 100ms;">
            <form action="<?php echo e(route('search')); ?>" method="GET" class="flex flex-col md:flex-row gap-3 bg-white rounded-2xl shadow-xl p-2">
                <input type="text" name="q" placeholder="What are you looking for?" class="flex-1 px-6 py-4 rounded-xl border-0 focus:ring-2 focus:ring-primary-500 bg-secondary-50 focus:bg-white transition-all">
                <select name="category_id" class="px-6 py-4 rounded-xl border-0 focus:ring-2 focus:ring-primary-500 bg-secondary-50 focus:bg-white transition-all">
                    <option value="">All Categories</option>
                    <?php $__currentLoopData = $popularCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <select name="city_id" class="px-6 py-4 rounded-xl border-0 focus:ring-2 focus:ring-primary-500 bg-secondary-50 focus:bg-white transition-all">
                    <option value="">All Cities</option>
                    <?php $__currentLoopData = $popularCities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($city->id); ?>"><?php echo e($city->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit" class="btn btn-primary px-8">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Popular Categories -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 animate-slide-up">
            <h2 class="text-4xl font-bold text-secondary-900 mb-4">Popular Categories</h2>
            <p class="text-secondary-600">Explore our most popular marketplace categories</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 card-grid">
            <?php $__currentLoopData = $popularCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('categories.show', $category)); ?>" class="card group p-6 text-center hover:bg-gradient-to-br hover:from-primary-50 hover:to-primary-100">
                    <div class="text-4xl mb-3 group-hover:scale-125 transition-transform duration-300"><?php echo e($category->icon ?? '📦'); ?></div>
                    <h3 class="font-semibold text-secondary-900 mb-2 group-hover:text-primary-600 transition-colors duration-250"><?php echo e($category->name); ?></h3>
                    <p class="text-sm text-secondary-600"><?php echo e($category->listings_count); ?> listings</p>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="text-center mt-12">
            <a href="<?php echo e(route('categories.index')); ?>" class="btn btn-outline inline-flex">
                View all categories
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Latest Listings -->
<section class="py-20 bg-gradient-to-b from-secondary-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 animate-slide-up">
            <h2 class="text-4xl font-bold text-secondary-900 mb-4">Latest Listings</h2>
            <p class="text-secondary-600">Discover the newest items on our marketplace</p>
        </div>

        <?php if($latestListings->isEmpty()): ?>
            <div class="text-center py-12 card">
                <p class="text-secondary-600">No listings yet. Be the first to create one!</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 card-grid">
                <?php $__currentLoopData = $latestListings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if (isset($component)) { $__componentOriginal31ec1dc5dadb4835ef50de3d88e519ce = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31ec1dc5dadb4835ef50de3d88e519ce = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.listing-card','data' => ['listing' => $listing]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('listing-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal31ec1dc5dadb4835ef50de3d88e519ce)): ?>
<?php $attributes = $__attributesOriginal31ec1dc5dadb4835ef50de3d88e519ce; ?>
<?php unset($__attributesOriginal31ec1dc5dadb4835ef50de3d88e519ce); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal31ec1dc5dadb4835ef50de3d88e519ce)): ?>
<?php $component = $__componentOriginal31ec1dc5dadb4835ef50de3d88e519ce; ?>
<?php unset($__componentOriginal31ec1dc5dadb4835ef50de3d88e519ce); ?>
<?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Browse by City -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 animate-slide-up">
            <h2 class="text-4xl font-bold text-secondary-900 mb-4">Browse by City</h2>
            <p class="text-secondary-600">Find what's available near you</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 card-grid">
            <?php $__currentLoopData = $popularCities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('cities.show', $city)); ?>" class="card group overflow-hidden">
                    <div class="h-32 bg-gradient-to-br from-primary-400 to-primary-600 group-hover:from-primary-500 group-hover:to-primary-700 transition-all duration-300 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-lg text-secondary-900 group-hover:text-primary-600 transition-colors duration-250 mb-2"><?php echo e($city->name); ?></h3>
                        <p class="text-secondary-600 text-sm"><?php echo e($city->listings_count); ?> active listings</p>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="text-center mt-12">
            <a href="<?php echo e(route('cities.index')); ?>" class="btn btn-outline inline-flex">
                View all cities
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="relative overflow-hidden py-20 md:py-28">
    <!-- Gradient background -->
    <div class="absolute inset-0 bg-gradient-to-r from-primary-600 via-primary-700 to-primary-800"></div>
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary-400/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center animate-slide-up">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Have something to sell?</h2>
        <p class="text-xl text-primary-100 mb-10">Post your first listing today and reach thousands of buyers in your area</p>

        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('listings.create')); ?>" class="inline-flex items-center space-x-2 bg-white text-primary-600 px-8 py-4 rounded-xl font-bold hover:shadow-xl-glow transition-all duration-300 hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Post a Listing</span>
            </a>
        <?php else: ?>
            <a href="<?php echo e(route('register')); ?>" class="inline-flex items-center space-x-2 bg-white text-primary-600 px-8 py-4 rounded-xl font-bold hover:shadow-xl-glow transition-all duration-300 hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM9 19H3v-2a6 6 0 0112 0v2z"></path>
                </svg>
                <span>Get Started</span>
            </a>
        <?php endif; ?>
    </div>
</section>

<!-- Stats Section (Optional) -->
<section class="py-16 bg-white border-t border-secondary-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-3 gap-8 text-center">
            <div class="animate-slide-up">
                <p class="text-4xl font-bold text-primary-600 mb-2"><?php echo e($popularCategories->count()); ?>+</p>
                <p class="text-secondary-600">Categories</p>
            </div>
            <div class="animate-slide-up" style="animation-delay: 50ms;">
                <p class="text-4xl font-bold text-primary-600 mb-2"><?php echo e($popularCities->count()); ?>+</p>
                <p class="text-secondary-600">Cities</p>
            </div>
            <div class="animate-slide-up" style="animation-delay: 100ms;">
                <p class="text-4xl font-bold text-primary-600 mb-2"><?php echo e($latestListings->count()); ?>+</p>
                <p class="text-secondary-600">Listings</p>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shrey\Downloads\marketnest\marketnest\resources\views/home.blade.php ENDPATH**/ ?>