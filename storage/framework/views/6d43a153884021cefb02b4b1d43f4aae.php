<footer class="relative bg-gradient-to-b from-secondary-900 via-secondary-900 to-black text-secondary-300 py-16 mt-24">
    <!-- Decorative background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-primary-600/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
            <!-- Brand -->
            <div class="animate-slide-up">
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center">
                        <span class="text-white font-bold">M</span>
                    </div>
                    <span class="text-xl font-bold text-white">MarketNest</span>
                </div>
                <p class="text-sm text-secondary-400 leading-relaxed">A modern marketplace where you can discover and list products and services easily.</p>
            </div>

            <!-- Browse -->
            <div class="animate-slide-up" style="animation-delay: 50ms;">
                <h3 class="text-white font-bold mb-4 flex items-center space-x-2">
                    <svg class="w-5 h-5 text-primary-500" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM15 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2h-2zM5 13a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM15 13a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2h-2z"></path>
                    </svg>
                    <span>Browse</span>
                </h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo e(route('categories.index')); ?>" class="hover:text-primary-400 transition-colors duration-250">Categories</a></li>
                    <li><a href="<?php echo e(route('cities.index')); ?>" class="hover:text-primary-400 transition-colors duration-250">Cities</a></li>
                    <li><a href="<?php echo e(route('search')); ?>" class="hover:text-primary-400 transition-colors duration-250">Search</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div class="animate-slide-up" style="animation-delay: 100ms;">
                <h3 class="text-white font-bold mb-4 flex items-center space-x-2">
                    <svg class="w-5 h-5 text-primary-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 11-2 0 1 1 0 012 0zM8 7a1 1 0 000 2h6a1 1 0 000-2H8zm0 4a1 1 0 000 2h6a1 1 0 000-2H8z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Support</span>
                </h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-primary-400 transition-colors duration-250">Help Center</a></li>
                    <li><a href="#" class="hover:text-primary-400 transition-colors duration-250">Contact Us</a></li>
                    <li><a href="#" class="hover:text-primary-400 transition-colors duration-250">Report Issues</a></li>
                </ul>
            </div>

            <!-- Legal -->
            <div class="animate-slide-up" style="animation-delay: 150ms;">
                <h3 class="text-white font-bold mb-4 flex items-center space-x-2">
                    <svg class="w-5 h-5 text-primary-500" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v2h8v-2zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-2a4 4 0 00-8 0v2a2 2 0 002 2h4a2 2 0 002-2z"></path>
                    </svg>
                    <span>Legal</span>
                </h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-primary-400 transition-colors duration-250">Terms of Service</a></li>
                    <li><a href="#" class="hover:text-primary-400 transition-colors duration-250">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-primary-400 transition-colors duration-250">Cookie Policy</a></li>
                </ul>
            </div>
        </div>

        <!-- Divider -->
        <div class="h-px bg-gradient-to-r from-transparent via-secondary-700 to-transparent mb-8"></div>

        <!-- Bottom -->
        <div class="flex flex-col md:flex-row justify-between items-center text-sm text-secondary-400">
            <p>&copy; 2024 MarketNest. All rights reserved. | Made with <span class="text-primary-400 mx-1">♥</span> for you</p>
            <p class="mt-4 md:mt-0 text-primary-400 font-semibold">Discover. List. Connect.</p>
        </div>
    </div>
</footer>
<?php /**PATH C:\Users\shrey\Downloads\marketnest\marketnest\resources\views/components/footer.blade.php ENDPATH**/ ?>