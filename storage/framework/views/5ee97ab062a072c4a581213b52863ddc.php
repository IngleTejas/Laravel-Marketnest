<?php $__env->startSection('title', $category->name . ' in ' . $city->name . ' - MarketNest'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 py-12">
    <nav class="mb-8 text-sm text-gray-600">
        <a href="<?php echo e(route('home')); ?>" class="hover:text-blue-600">Home</a> /
        <a href="<?php echo e(route('cities.show', $city)); ?>" class="hover:text-blue-600"><?php echo e($city->name); ?></a> /
        <span class="text-gray-900"><?php echo e($category->name); ?></span>
    </nav>

    <h1 class="text-4xl font-bold mb-2"><?php echo e($category->name); ?> in <?php echo e($city->name); ?></h1>
    <p class="text-gray-600 mb-8"><?php echo e($listings->total()); ?> listings available</p>

    <div class="mb-8">
        <h2 class="text-lg font-semibold mb-4">Other Categories</h2>
        <div class="flex flex-wrap gap-2">
            <?php $__currentLoopData = $relatedCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('cities.show-with-category', [$city, $cat])); ?>" class="bg-white rounded px-4 py-2 border border-gray-200 text-sm font-medium hover:bg-blue-50 <?php echo e($cat->id === $category->id ? 'bg-blue-600 text-white border-blue-600' : ''); ?>">
                    <?php echo e($cat->name); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full text-center py-12">
                <p class="text-gray-600">No <?php echo e($category->name); ?> listings found in <?php echo e($city->name); ?>.</p>
                <a href="<?php echo e(route('listings.create')); ?>" class="text-blue-600 font-semibold hover:underline">Post one →</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-8">
        <?php echo e($listings->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shrey\Downloads\marketnest\marketnest\resources\views/cities/show-with-category.blade.php ENDPATH**/ ?>