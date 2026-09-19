<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MarketNest - Discover. List. Connect.')</title>
    <meta name="description" content="@yield('meta_description', 'A modern marketplace where you can buy and sell products and services.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-slate-50 via-white to-slate-50">
    <x-navbar />

    <main>
        @yield('content')
    </main>

    <x-footer />

    <!-- Notifications -->
    <div id="notifications" class="fixed top-20 right-4 z-50 space-y-3"></div>

    @if($errors->any())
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
    @endif

    @if(session('success'))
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
                            <p class="text-sm mt-1">{{ session('success') }}</p>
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
    @endif

    @if(session('error'))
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
                            <p class="text-sm mt-1">{{ session('error') }}</p>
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
    @endif
</body>
</html>
