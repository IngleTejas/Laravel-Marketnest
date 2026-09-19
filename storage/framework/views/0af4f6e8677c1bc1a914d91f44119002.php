<?php $__env->startSection('title', 'Cities - MarketNest'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold mb-8">Browse Cities</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('cities.show', $city)); ?>" class="bg-white rounded-lg p-6 hover:shadow-md transition border border-gray-200">
                <h3 class="text-xl font-semibold text-gray-900 mb-2"><?php echo e($city->name); ?></h3>
                <p class="text-sm text-gray-600"><?php echo e($city->listings_count); ?> active listings</p>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-8">
        <?php echo e($cities->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shrey\Downloads\marketnest\marketnest\resources\views/cities/index.blade.php ENDPATH**/ ?>