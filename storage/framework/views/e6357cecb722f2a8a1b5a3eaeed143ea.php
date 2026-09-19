<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'MarketNest - Discover. List. Connect.'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'A modern marketplace where you can buy and sell products and services.'); ?>">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gradient-to-br from-slate-50 via-white to-slate-50">
    <?php if (isset($component)) { $__componentOriginala591787d01fe92c5706972626cdf7231 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala591787d01fe92c5706972626cdf7231 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $attributes = $__attributesOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__attributesOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $component = $__componentOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__componentOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php if (isset($component)) { $__componentOriginal8a8716efb3c62a45938aca52e78e0322 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a8716efb3c62a45938aca52e78e0322 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $attributes = $__attributesOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $component = $__componentOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__componentOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>

    <!-- Notifications -->
    <div id="notifications" class="fixed top-20 right-4 z-50 space-y-3"></div>

    <?php if($errors->any()): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const container = document.getElementById('notifications');
                const alertDiv = document.createElement('div');
                alertDiv.className = 'animate-slide-down bg-gradient-to-r from-red-50 to-red-100 border border-red-200 text-red-800 px-6 py-4 rounded-xl shadow-lg max-w-md';
                alertDiv.innerHTML = `
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 4v2M7.08 6.06A9 9 0 1020.94 12.94M7.08 6.06A9 9 0 0120.94 12.94"></path>
                        </svg>
                        <div>
                            <h3 class="font-bold">Validation Error</h3>
                            <p class="text-sm mt-1">Please check the form and correct any errors.</p>
                        </div>
                    </div>
                `;
                container.appendChild(alertDiv);
                setTimeout(() => {
                    alertDiv.style.animation = 'slideUp 0.5s ease-out forwards';
                    setTimeout(() => alertDiv.remove(), 500);
                }, 5000);
            });
        </script>
    <?php endif; ?>

    <?php if(session('success')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const container = document.getElementById('notifications');
                const alertDiv = document.createElement('div');
                alertDiv.className = 'animate-slide-down bg-gradient-to-r from-green-50 to-green-100 border border-green-200 text-green-800 px-6 py-4 rounded-xl shadow-lg max-w-md';
                alertDiv.innerHTML = `
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="font-bold">Success</h3>
                            <p class="text-sm mt-1"><?php echo e(session('success')); ?></p>
                        </div>
                    </div>
                `;
                container.appendChild(alertDiv);
                setTimeout(() => {
                    alertDiv.style.animation = 'slideUp 0.5s ease-out forwards';
                    setTimeout(() => alertDiv.remove(), 500);
                }, 5000);
            });
        </script>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const container = document.getElementById('notifications');
                const alertDiv = document.createElement('div');
                alertDiv.className = 'animate-slide-down bg-gradient-to-r from-red-50 to-red-100 border border-red-200 text-red-800 px-6 py-4 rounded-xl shadow-lg max-w-md';
                alertDiv.innerHTML = `
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v2m0 4v2M7.08 6.06A9 9 0 1020.94 12.94M7.08 6.06A9 9 0 0120.94 12.94"></path>
                        </svg>
                        <div>
                            <h3 class="font-bold">Error</h3>
                            <p class="text-sm mt-1"><?php echo e(session('error')); ?></p>
                        </div>
                    </div>
                `;
                container.appendChild(alertDiv);
                setTimeout(() => {
                    alertDiv.style.animation = 'slideUp 0.5s ease-out forwards';
                    setTimeout(() => alertDiv.remove(), 500);
                }, 5000);
            });
        </script>
    <?php endif; ?>
</body>
</html>
<?php /**PATH C:\Users\shrey\Downloads\marketnest\marketnest\resources\views/layout.blade.php ENDPATH**/ ?>