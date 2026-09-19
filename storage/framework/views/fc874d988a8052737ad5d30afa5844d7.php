<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-secondary-100 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="<?php echo e(route('home')); ?>" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-600 to-primary-700 rounded-xl flex items-center justify-center group-hover:shadow-lg-glow transition-all duration-300">
                    <span class="text-white font-bold text-lg">M</span>
                </div>
                <span class="text-xl font-bold bg-gradient-to-r from-primary-600 to-primary-700 bg-clip-text text-transparent hidden sm:inline">MarketNest</span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-2">
                <a href="<?php echo e(route('home')); ?>" class="navbar-link px-4 py-2">Home</a>
                <a href="<?php echo e(route('categories.index')); ?>" class="navbar-link px-4 py-2">Categories</a>
                <a href="<?php echo e(route('cities.index')); ?>" class="navbar-link px-4 py-2">Cities</a>
            </div>

            <!-- Right Side -->
            <div class="flex items-center space-x-3">
                <!-- Post Listing Button -->
                <a href="<?php echo e(route('listings.create')); ?>" class="btn btn-primary hidden sm:inline-flex text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Post Listing
                </a>

                <?php if(auth()->guard()->check()): ?>
                    <!-- Favorites -->
                    <a href="<?php echo e(route('favorites')); ?>" class="relative p-2 text-secondary-600 hover:text-primary-600 transition-colors duration-250">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"></path>
                        </svg>
                    </a>

                    <!-- User Menu -->
                    <div class="relative group">
                        <button class="flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-secondary-100 transition-colors duration-250 group">
                            <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-600 rounded-lg flex items-center justify-center text-white text-sm font-bold">
                                <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                            </div>
                            <span class="hidden sm:inline text-sm font-medium text-secondary-700"><?php echo e(Auth::user()->name); ?></span>
                            <svg class="w-4 h-4 text-secondary-600 group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0 z-50">
                            <div class="p-3 border-b border-secondary-100">
                                <p class="text-sm text-secondary-500">Logged in as</p>
                                <p class="font-semibold text-secondary-900"><?php echo e(Auth::user()->name); ?></p>
                            </div>
                            <div class="p-2 space-y-1">
                                <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center space-x-2 px-4 py-2 text-secondary-700 hover:bg-secondary-50 rounded-lg transition-colors duration-250">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 11l4-2m-9-10L9 5m0 0L5 9m4-4l7-4"></path>
                                    </svg>
                                    <span>Dashboard</span>
                                </a>
                                <a href="<?php echo e(route('my-listings')); ?>" class="flex items-center space-x-2 px-4 py-2 text-secondary-700 hover:bg-secondary-50 rounded-lg transition-colors duration-250">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <span>My Listings</span>
                                </a>
                                <div class="border-t border-secondary-100 my-2"></div>
                                <form action="<?php echo e(route('logout')); ?>" method="POST" class="block">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="w-full flex items-center space-x-2 px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-250">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="hidden sm:flex items-center space-x-3">
                        <a href="<?php echo e(route('login')); ?>" class="btn btn-ghost text-sm">Login</a>
                        <a href="<?php echo e(route('register')); ?>" class="btn btn-primary text-sm">Register</a>
                    </div>
                <?php endif; ?>

                <!-- Mobile Menu Button -->
                <button onclick="toggleMobileMenu()" class="md:hidden p-2 text-secondary-600 hover:bg-secondary-100 rounded-lg transition-colors duration-250">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden pb-4 space-y-2 animate-slide-down">
            <a href="<?php echo e(route('home')); ?>" class="block px-4 py-3 text-secondary-700 hover:bg-secondary-50 rounded-lg transition-colors duration-250">Home</a>
            <a href="<?php echo e(route('categories.index')); ?>" class="block px-4 py-3 text-secondary-700 hover:bg-secondary-50 rounded-lg transition-colors duration-250">Categories</a>
            <a href="<?php echo e(route('cities.index')); ?>" class="block px-4 py-3 text-secondary-700 hover:bg-secondary-50 rounded-lg transition-colors duration-250">Cities</a>
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('favorites')); ?>" class="block px-4 py-3 text-secondary-700 hover:bg-secondary-50 rounded-lg transition-colors duration-250">Favorites</a>
                <a href="<?php echo e(route('dashboard')); ?>" class="block px-4 py-3 text-secondary-700 hover:bg-secondary-50 rounded-lg transition-colors duration-250">Dashboard</a>
                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full text-left px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-250">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="block px-4 py-3 text-secondary-700 hover:bg-secondary-50 rounded-lg transition-colors duration-250">Login</a>
                <a href="<?php echo e(route('register')); ?>" class="block px-4 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors duration-250">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('hidden');
}
</script>
<?php /**PATH C:\Users\shrey\Downloads\marketnest\marketnest\resources\views/components/navbar.blade.php ENDPATH**/ ?>