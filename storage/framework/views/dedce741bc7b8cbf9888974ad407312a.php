<?php $__env->startSection('title', 'My Listings - MarketNest'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">My Listings</h1>
        <a href="<?php echo e(route('listings.create')); ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">New Listing</a>
    </div>

    <?php if($listings->isEmpty()): ?>
        <div class="bg-white rounded-lg p-12 text-center">
            <p class="text-gray-600 mb-4">You haven't created any listings yet.</p>
            <a href="<?php echo e(route('listings.create')); ?>" class="text-blue-600 font-semibold hover:underline">Create your first listing →</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition overflow-hidden">
                    <div class="relative overflow-hidden bg-gray-200 h-40">
                        <?php if($listing->primary_image): ?>
                            <img src="<?php echo e(asset('storage/' . $listing->primary_image->image_path)); ?>" alt="<?php echo e($listing->title); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="flex items-center justify-center text-gray-400 h-full">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        <?php endif; ?>
                        <span class="absolute top-2 right-2 bg-<?php echo e($listing->status === 'published' ? 'green' : ($listing->status === 'sold' ? 'red' : 'orange')); ?>-500 text-white px-2 py-1 text-xs rounded"><?php echo e(ucfirst($listing->status)); ?></span>
                    </div>

                    <div class="p-4">
                        <a href="<?php echo e(route('listings.show', $listing)); ?>" class="font-semibold text-gray-900 hover:text-blue-600 line-clamp-2"><?php echo e($listing->title); ?></a>
                        <p class="text-sm text-gray-600 mt-1"><?php echo e($listing->category->name); ?></p>
                        <p class="text-lg font-bold text-blue-600 mt-2">₹<?php echo e($listing->price ? number_format($listing->price) : 'N/A'); ?></p>

                        <div class="mt-4 space-y-2">
                            <a href="<?php echo e(route('listings.show', $listing)); ?>" class="block text-center bg-blue-50 text-blue-600 py-2 rounded text-sm font-semibold hover:bg-blue-100">View</a>
                            <a href="<?php echo e(route('listings.edit', $listing)); ?>" class="block text-center bg-gray-50 text-gray-600 py-2 rounded text-sm font-semibold hover:bg-gray-100">Edit</a>
                            <form action="<?php echo e(route('listings.destroy', $listing)); ?>" method="POST" onsubmit="return confirm('Are you sure?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="w-full text-center bg-red-50 text-red-600 py-2 rounded text-sm font-semibold hover:bg-red-100">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-8">
            <?php echo e($listings->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shrey\Downloads\marketnest\marketnest\resources\views/my-listings.blade.php ENDPATH**/ ?>