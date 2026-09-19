<?php $__env->startSection('title', 'Dashboard - MarketNest'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg p-6 shadow">
            <p class="text-gray-600 text-sm">Total Listings</p>
            <p class="text-3xl font-bold"><?php echo e($totalListings); ?></p>
        </div>
        <div class="bg-white rounded-lg p-6 shadow">
            <p class="text-gray-600 text-sm">Published</p>
            <p class="text-3xl font-bold text-green-600"><?php echo e($publishedListings); ?></p>
        </div>
        <div class="bg-white rounded-lg p-6 shadow">
            <p class="text-gray-600 text-sm">Sold</p>
            <p class="text-3xl font-bold text-orange-600"><?php echo e($soldListings); ?></p>
        </div>
        <div class="bg-white rounded-lg p-6 shadow">
            <p class="text-gray-600 text-sm">Inactive</p>
            <p class="text-3xl font-bold text-red-600"><?php echo e($inactiveListings); ?></p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Recent Listings</h2>
            <a href="<?php echo e(route('listings.create')); ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">New Listing</a>
        </div>

        <?php if($recentListings->isEmpty()): ?>
            <p class="text-gray-600 text-center py-8">No listings yet. <a href="<?php echo e(route('listings.create')); ?>" class="text-blue-600 font-semibold">Create your first listing</a></p>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <?php $__currentLoopData = $recentListings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shrey\Downloads\marketnest\marketnest\resources\views/dashboard.blade.php ENDPATH**/ ?>