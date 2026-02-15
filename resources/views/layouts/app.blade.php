<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Cửa hàng') - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=be-vietnam-pro:400,500,600,700" rel="stylesheet" />
    {{-- Tailwind qua CDN - không cần npm run build --}}
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 font-sans antialiased">
    <header class="bg-white border-b border-slate-200 shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-14 md:h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-1.5 md:gap-2 text-lg md:text-xl font-bold text-emerald-600 hover:text-emerald-700">
                    <span class="flex items-center justify-center w-8 h-8 md:w-9 md:h-9 rounded-lg bg-emerald-100 text-emerald-600">
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </span>
                    <span>{{ config('app.name') }}</span>
                </a>
                {{-- Desktop nav --}}
                <nav class="hidden md:flex items-center gap-6">
                    <a href="{{ route('home') }}" class="text-slate-600 hover:text-emerald-600 font-medium">Trang chủ</a>
                    <a href="{{ route('products.index') }}" class="text-slate-600 hover:text-emerald-600 font-medium">Sản phẩm</a>
                    <a href="{{ route('cart.index') }}" class="relative flex items-center gap-1 text-slate-600 hover:text-emerald-600 font-medium">
                        Giỏ hàng
                        @php $cartCount = array_sum(session('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="bg-emerald-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>
                    @auth
                        @if(auth()->user()->isAdminOrEmployee())
                            <a href="{{ url('/admin') }}" class="text-slate-600 hover:text-emerald-600 font-medium">Admin</a>
                        @endif
                        <a href="{{ route('orders.index') }}" class="text-slate-600 hover:text-emerald-600 font-medium">Đơn hàng</a>
                        <div class="relative inline-block" id="userMenuWrapper">
                            <button type="button" id="userMenuButton" class="flex items-center gap-1.5 text-slate-600 hover:text-emerald-600 font-medium focus:outline-none" aria-expanded="false" aria-haspopup="true">
                                <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" alt="" class="w-7 h-7 rounded-full object-cover">
                                <span>{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4 ml-0.5 transition-transform" id="userMenuChevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div id="userMenuDropdown" class="hidden absolute right-0 top-full mt-1 w-48 py-1 bg-white rounded-lg shadow-lg border border-slate-200 z-50">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-100 rounded-t-lg">Cài đặt</a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-slate-700 hover:bg-slate-100 text-red-600 hover:text-red-700 rounded-b-lg font-medium">Đăng xuất</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-600 hover:text-emerald-600 font-medium">Đăng nhập</a>
                        <a href="{{ route('register') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 font-medium">Đăng ký</a>
                    @endauth
                </nav>
                {{-- Mobile: cart icon + hamburger --}}
                <div class="flex md:hidden items-center gap-2">
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        @php $cartCount = array_sum(session('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 bg-emerald-500 text-white text-xs font-bold rounded-full w-4 h-4 flex items-center justify-center">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                        @endif
                    </a>
                    <button type="button" id="mobileMenuBtn" class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg" aria-label="Menu">
                        <svg id="mobileMenuIconOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg id="mobileMenuIconClose" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>
        {{-- Mobile menu panel --}}
        <div id="mobileMenuPanel" class="hidden md:hidden absolute top-full left-0 right-0 bg-white border-b border-slate-200 shadow-lg z-40 max-h-[calc(100vh-3.5rem)] overflow-y-auto">
            <nav class="container mx-auto px-4 py-4 space-y-1">
                <a href="{{ route('home') }}" class="block py-3 px-3 rounded-lg text-slate-700 hover:bg-slate-100 font-medium">Trang chủ</a>
                <a href="{{ route('products.index') }}" class="block py-3 px-3 rounded-lg text-slate-700 hover:bg-slate-100 font-medium">Sản phẩm</a>
                <a href="{{ route('cart.index') }}" class="flex items-center justify-between py-3 px-3 rounded-lg text-slate-700 hover:bg-slate-100 font-medium">
                    Giỏ hàng
                    @php $mCart = array_sum(session('cart', [])); @endphp
                    @if($mCart > 0)<span class="bg-emerald-500 text-white text-xs font-bold rounded-full px-2 py-0.5">{{ $mCart }}</span>@endif
                </a>
                @auth
                    @if(auth()->user()->isAdminOrEmployee())
                        <a href="{{ url('/admin') }}" class="block py-3 px-3 rounded-lg text-slate-700 hover:bg-slate-100 font-medium">Admin</a>
                    @endif
                    <a href="{{ route('orders.index') }}" class="block py-3 px-3 rounded-lg text-slate-700 hover:bg-slate-100 font-medium">Đơn hàng</a>
                    <a href="{{ route('profile.edit') }}" class="block py-3 px-3 rounded-lg text-slate-700 hover:bg-slate-100 font-medium">Cài đặt</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="block w-full text-left py-3 px-3 rounded-lg text-red-600 hover:bg-red-50 font-medium">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-3 px-3 rounded-lg text-slate-700 hover:bg-slate-100 font-medium">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="block py-3 px-3 rounded-lg bg-emerald-600 text-white text-center font-medium hover:bg-emerald-700">Đăng ký</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container mx-auto px-4 sm:px-6 py-6 md:py-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-emerald-100 border border-emerald-400 text-emerald-800 rounded-lg">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-800 rounded-lg">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-4 bg-amber-100 border border-amber-400 text-amber-800 rounded-lg">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-slate-800 text-slate-300 mt-12 py-8">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Mua sắm trực tuyến.</p>
        </div>
    </footer>
    @stack('scripts')
    <script>
        (function() {
            var wrapper = document.getElementById('userMenuWrapper');
            var button = document.getElementById('userMenuButton');
            var dropdown = document.getElementById('userMenuDropdown');
            var chevron = document.getElementById('userMenuChevron');
            if (wrapper && button && dropdown) {
                function toggle() {
                    var isOpen = !dropdown.classList.contains('hidden');
                    dropdown.classList.toggle('hidden', isOpen);
                    button.setAttribute('aria-expanded', !isOpen);
                    if (chevron) chevron.style.transform = isOpen ? '' : 'rotate(180deg)';
                }
                function close() {
                    dropdown.classList.add('hidden');
                    button.setAttribute('aria-expanded', 'false');
                    if (chevron) chevron.style.transform = '';
                }
                button.addEventListener('click', function(e) { e.stopPropagation(); toggle(); });
                document.addEventListener('click', function() { close(); });
                wrapper.addEventListener('click', function(e) { e.stopPropagation(); });
            }
            var mobileBtn = document.getElementById('mobileMenuBtn');
            var mobilePanel = document.getElementById('mobileMenuPanel');
            var iconOpen = document.getElementById('mobileMenuIconOpen');
            var iconClose = document.getElementById('mobileMenuIconClose');
            if (mobileBtn && mobilePanel) {
                mobileBtn.addEventListener('click', function() {
                    var isOpen = !mobilePanel.classList.contains('hidden');
                    mobilePanel.classList.toggle('hidden', isOpen);
                    if (iconOpen) iconOpen.classList.toggle('hidden', !isOpen);
                    if (iconClose) iconClose.classList.toggle('hidden', isOpen);
                });
            }
        })();
    </script>
</body>
</html>
