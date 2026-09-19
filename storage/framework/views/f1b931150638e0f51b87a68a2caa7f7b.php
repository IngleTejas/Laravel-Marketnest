<?php $__env->startSection('title', $listing->title . ' - MarketNest'); ?>
<?php $__env->startSection('meta_description', substr($listing->description, 0, 160)); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 py-12">
    <nav class="mb-8 text-sm text-gray-600">
        <a href="<?php echo e(route('home')); ?>" class="hover:text-blue-600">Home</a> /
        <a href="<?php echo e(route('categories.show', $listing->category)); ?>" class="hover:text-blue-600"><?php echo e($listing->category->name); ?></a> /
        <span class="text-gray-900"><?php echo e($listing->title); ?></span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Left: Images -->
        <div class="md:col-span-2">
            <?php if($listing->images->isNotEmpty()): ?>
                <div class="mb-4">
                    <img id="mainImage" src="<?php echo e(asset('storage/' . $listing->primary_image->image_path)); ?>" alt="<?php echo e($listing->title); ?>" class="w-full h-96 object-cover rounded-lg">
                </div>
                <?php if($listing->images->count() > 1): ?>
                    <div class="flex gap-2 overflow-x-auto">
                        <?php $__currentLoopData = $listing->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <img src="<?php echo e(asset('storage/' . $image->image_path)); ?>" alt="" class="w-20 h-20 object-cover rounded cursor-pointer hover:opacity-75" onclick="document.getElementById('mainImage').src='<?php echo e(asset('storage/' . $image->image_path)); ?>'">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            <?php endif; ?>

            <!-- Description -->
            <div class="bg-white rounded-lg p-6 mt-8">
                <h2 class="text-2xl font-bold mb-4">Details</h2>
                <div class="prose prose-sm max-w-none"><?php echo e(nl2br(e($listing->description))); ?></div>
            </div>

            <!-- Related Listings -->
            <?php if($relatedListings->isNotEmpty()): ?>
                <div class="mt-12">
                    <h2 class="text-2xl font-bold mb-6">Similar Listings</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <?php $__currentLoopData = $relatedListings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if (isset($component)) { $__componentOriginal31ec1dc5dadb4835ef50de3d88e519ce = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31ec1dc5dadb4835ef50de3d88e519ce = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.listing-card','data' => ['listing' => $related]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('listing-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['listing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($related)]); ?>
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
                </div>
            <?php endif; ?>
        </div>

        <!-- Right: Details -->
        <div>
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <?php if($listing->status === 'sold'): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 font-semibold">
                        SOLD
                    </div>
                <?php endif; ?>

                <h1 class="text-3xl font-bold mb-2"><?php echo e($listing->title); ?></h1>

                <?php if($listing->price): ?>
                    <p class="text-4xl font-bold text-blue-600 mb-4">₹<?php echo e(number_format($listing->price)); ?></p>
                <?php endif; ?>

                <div class="mb-6 pb-6 border-b border-gray-200">
                    <p class="text-gray-600 mb-2">
                        <strong>📍 Location:</strong> <?php echo e($listing->city->name); ?>

                        <?php if($listing->area): ?>
                            - <?php echo e($listing->area->name); ?>

                        <?php endif; ?>
                    </p>
                    <p class="text-gray-600 mb-2"><strong>🏷️ Category:</strong> <?php echo e($listing->category->name); ?></p>
                    <p class="text-gray-600 mb-2"><strong>📅 Posted:</strong> <?php echo e($listing->created_at->format('M d, Y')); ?></p>
                    <p class="text-gray-600"><strong>👁️ Views:</strong> <?php echo e($listing->views_count); ?></p>
                </div>

                <!-- Seller Info -->
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <h3 class="font-bold mb-3">Seller Information</h3>
                    <p class="text-gray-700"><?php echo e($listing->user->name); ?></p>
                    <p class="text-gray-600 text-sm">Member since <?php echo e($listing->user->created_at->format('M Y')); ?></p>
                    <p class="text-gray-600 text-sm"><?php echo e($listing->user->listings->count()); ?> total listings</p>
                </div>

                <!-- Actions -->
                <div class="space-y-3">
                    <button class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700">
                        Contact Seller
                    </button>

                    <?php if(auth()->guard()->check()): ?>
                        <form action="<?php echo e(route('favorites.toggle', $listing)); ?>" method="POST" class="w-full">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full border-2 border-red-200 text-red-600 py-3 rounded-lg font-semibold hover:bg-red-50">
                                <?php if($isFavorited): ?>
                                    ❤️ Remove from Favorites
                                <?php else: ?>
                                    🤍 Add to Favorites
                                <?php endif; ?>
                            </button>
                        </form>

                        <?php if(auth()->user()->id === $listing->user_id): ?>
                            <a href="<?php echo e(route('listings.edit', $listing)); ?>" class="block text-center border-2 border-blue-200 text-blue-600 py-3 rounded-lg font-semibold hover:bg-blue-50">
                                Edit Listing
                            </a>

                            <form action="<?php echo e(route('listings.mark-as-sold', $listing)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <button type="submit" class="w-full border-2 border-orange-200 text-orange-600 py-3 rounded-lg font-semibold hover:bg-orange-50">
                                    Mark as Sold
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="block text-center border-2 border-blue-200 text-blue-600 py-3 rounded-lg font-semibold hover:bg-blue-50">
                            Login to Add to Favorites
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shrey\Downloads\marketnest\marketnest\resources\views/listings/show.blade.php ENDPATH**/ ?>