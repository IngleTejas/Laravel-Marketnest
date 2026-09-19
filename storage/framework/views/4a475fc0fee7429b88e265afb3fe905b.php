<?php $__env->startSection('title', 'Categories - MarketNest'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold mb-8">Browse Categories</h1>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('categories.show', $category)); ?>" class="bg-white rounded-lg p-6 hover:shadow-md transition text-center border border-gray-200">
                <div class="text-3xl mb-2"><?php echo e($category->icon ?? '📦'); ?></div>
                <h3 class="font-semibold text-gray-900 mb-1"><?php echo e($category->name); ?></h3>
                <p class="text-xs text-gray-600"><?php echo e($category->listings_count); ?> listings</p>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-8">
        <?php echo e($categories->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shrey\Downloads\marketnest\marketnest\resources\views/categories/index.blade.php ENDPATH**/ ?>