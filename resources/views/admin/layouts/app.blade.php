<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    <link href="https://fonts.bunny.net/css?family=be-vietnam-pro:400,500,600,700" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <div class="flex">
        {{-- Overlay mobile --}}
        <div id="adminOverlay" class="fixed inset-0 bg-black/50 z-40 lg:hidden hidden" aria-hidden="true"></div>
        {{-- Sidebar: drawer mobile, static desktop --}}
        <aside id="adminSidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 min-h-screen bg-slate-800 text-white flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
            <div class="p-4 border-b border-slate-700 flex items-center justify-between">
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg">Admin</a>
                    <p class="text-slate-400 text-sm mt-1 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-amber-300">{{ auth()->user()->isAdmin() ? 'Quản trị viên' : 'Nhân viên' }}</p>
                </div>
                <button type="button" id="adminSidebarClose" class="lg:hidden p-2 -mr-2 text-slate-400 hover:text-white" aria-label="Đóng menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <nav class="p-2 space-y-1 flex-1 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-700' : '' }}">Tổng quan</a>
                <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.orders.*') ? 'bg-slate-700' : '' }}">Đơn hàng</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.categories.*') ? 'bg-slate-700' : '' }}">Danh mục</a>
                    <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.products.*') ? 'bg-slate-700' : '' }}">Sản phẩm</a>
                    <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('admin.users.*') ? 'bg-slate-700' : '' }}">Tài khoản</a>
                @endif
            </nav>
            <div class="p-4 border-t border-slate-700">
                <a href="{{ route('home') }}" class="block text-slate-400 hover:text-white text-sm">← Về trang chủ</a>
            </div>
        </aside>
        <div class="flex-1 min-w-0 flex flex-col">
            {{-- Top bar mobile: hamburger --}}
            <div class="lg:hidden sticky top-0 z-30 flex items-center gap-4 h-14 px-4 bg-white border-b border-slate-200 shadow-sm">
                <button type="button" id="adminSidebarOpen" class="p-2 -ml-2 text-slate-600 hover:bg-slate-100 rounded-lg" aria-label="Mở menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <span class="font-semibold text-slate-800">Admin</span>
            </div>
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if(session('success'))
                    <div class="mb-4 p-4 bg-emerald-100 border border-emerald-400 text-emerald-800 rounded-lg">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-800 rounded-lg">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="mb-4 p-4 bg-amber-100 border border-amber-400 text-amber-800 rounded-lg">
                        <ul class="list-disc list-inside">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
    <script>
        (function() {
            var openBtn = document.getElementById('adminSidebarOpen');
            var closeBtn = document.getElementById('adminSidebarClose');
            var overlay = document.getElementById('adminOverlay');
            var sidebar = document.getElementById('adminSidebar');
            function openMenu() {
                if (sidebar) sidebar.classList.remove('-translate-x-full');
                if (overlay) overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
            function closeMenu() {
                if (sidebar) sidebar.classList.add('-translate-x-full');
                if (overlay) overlay.classList.add('hidden');
                document.body.style.overflow = '';
            }
            if (openBtn) openBtn.addEventListener('click', openMenu);
            if (closeBtn) closeBtn.addEventListener('click', closeMenu);
            if (overlay) overlay.addEventListener('click', closeMenu);
        })();
    </script>
</body>
</html>
